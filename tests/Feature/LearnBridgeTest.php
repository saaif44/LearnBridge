<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\CourseSubmission;
use App\Models\Enrollment;
use App\Models\PracticeCategory;
use App\Models\PracticeSheet;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearnBridgeTest extends TestCase
{
    use RefreshDatabase;

    private function course(array $attrs = []): Course
    {
        return Course::create($attrs + [
            'title' => 'Spoken English',
            'slug' => 'spoken-english',
            'short_description' => 'Speak with confidence',
            'instructor_name' => 'Farhana',
            'mode' => 'live',
            'status' => 'published',
        ]);
    }

    /** Public forms need the time stamp, otherwise the spam filter thinks it is a bot. */
    private function formTime(): array
    {
        return ['_ts' => time() - 10];
    }

    public function test_home_page_loads(): void
    {
        $this->course(['is_featured' => true]);
        $this->get('/')->assertOk()->assertSee('Spoken English');
    }

    public function test_student_can_send_enrollment_request(): void
    {
        $course = $this->course();
        User::create(['name' => 'Admin', 'email' => 'a@a.com', 'password' => 'secret123']);

        $this->post("/courses/{$course->slug}/enroll", [
            'student_name' => 'Tasnim', 'phone' => '01712345678',
        ] + $this->formTime())->assertRedirect(route('courses.thanks'));

        $this->assertDatabaseHas('enrollments', ['student_name' => 'Tasnim', 'status' => 'new_lead', 'course_id' => $course->id]);
        $this->assertDatabaseCount('notifications', 1); // admin got notified
    }

    public function test_invalid_phone_number_is_rejected(): void
    {
        $course = $this->course();
        $this->post("/courses/{$course->slug}/enroll", ['student_name' => 'X', 'phone' => '12345'] + $this->formTime())
            ->assertSessionHasErrors('phone');
        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_honeypot_blocks_bots(): void
    {
        $course = $this->course();
        $this->post("/courses/{$course->slug}/enroll", ['student_name' => 'Bot', 'phone' => '01712345678', 'website' => 'spam.com'] + $this->formTime());
        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_draft_course_is_not_public(): void
    {
        $course = $this->course(['status' => 'draft']);
        $this->get("/courses/{$course->slug}")->assertNotFound();
        $this->get('/courses')->assertDontSee('Spoken English');
    }

    public function test_teacher_submission_is_not_published_automatically(): void
    {
        $cat = Category::create(['name' => 'Academic', 'slug' => 'academic']);

        $this->post('/teach/publish', [
            'name' => 'Arif', 'phone' => '01812345678', 'title' => 'Web Dev', 'category_id' => $cat->id,
            'description' => str_repeat('Learn HTML and CSS. ', 3), 'duration' => '2 Months',
            'classes_count' => 16, 'teaching_method' => 'live',
        ] + $this->formTime())->assertRedirect(route('teach'));

        $this->assertDatabaseHas('course_submissions', ['title' => 'Web Dev', 'status' => 'pending_review']);
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_admin_pages_need_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/enrollments')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_approve_and_publish_submission(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'a@a.com', 'password' => 'secret123']);
        $teacher = Teacher::create(['name' => 'Arif', 'phone' => '01812345678']);
        $sub = CourseSubmission::create([
            'teacher_id' => $teacher->id, 'title' => 'Web Dev', 'description' => 'Learn web', 'duration' => '2 Months',
            'classes_count' => 16, 'teaching_method' => 'hybrid', 'status' => 'approved',
        ]);

        $this->actingAs($admin)->post(route('admin.submissions.publish', $sub))->assertRedirect();

        $course = Course::firstOrFail();
        $this->assertSame('published', $course->status);
        $this->assertSame($teacher->id, $course->teacher_id);
        $this->assertSame('published', $sub->fresh()->status);
        $this->assertTrue($course->canBePromoted());
    }

    public function test_promote_button_only_for_published_teacher_courses(): void
    {
        $adminCourse = $this->course();
        $this->get("/courses/{$adminCourse->slug}/promote")->assertNotFound();

        $teacher = Teacher::create(['name' => 'Arif', 'phone' => '01812345678']);
        $teacherCourse = $this->course(['title' => 'Web', 'slug' => 'web', 'teacher_id' => $teacher->id]);
        $this->get("/courses/{$teacherCourse->slug}/promote")->assertOk();
    }

    public function test_admin_can_update_enrollment_status(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'a@a.com', 'password' => 'secret123']);
        $e = Enrollment::create(['course_id' => $this->course()->id, 'student_name' => 'Mim', 'phone' => '01712345678']);

        $this->actingAs($admin)->patch(route('admin.enrollments.update', $e), ['status' => 'contacted']);
        $this->assertSame('contacted', $e->fresh()->status);
    }

    public function test_handwriting_sheet_opens_without_account(): void
    {
        $cat = PracticeCategory::create(['name' => 'Bangla', 'slug' => 'bangla', 'language' => 'bn']);
        $sheet = PracticeSheet::create([
            'practice_category_id' => $cat->id, 'title' => 'Vowels', 'slug' => 'vowels',
            'language' => 'bn', 'content_type' => 'letter', 'practice_text' => "অ\nআ\nই",
        ]);

        $this->get('/handwriting')->assertOk()->assertSee('Bangla');
        $this->get("/handwriting/{$sheet->slug}")->assertOk()->assertSee('practice-app', false);
        $this->assertSame(['অ', 'আ', 'ই'], $sheet->items());
    }
}
