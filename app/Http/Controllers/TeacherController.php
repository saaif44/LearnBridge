<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\CourseSubmission;
use App\Models\Teacher;
use App\Support\Notify;
use App\Support\Uploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function landing()
    {
        $teacherCourses = Course::published()->whereNotNull('teacher_id')->count();

        return view('teach.landing', compact('teacherCourses'));
    }

    public function create()
    {
        return view('teach.create', ['categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:' . config('learnbridge.phone_regex')],
            'email' => ['nullable', 'email', 'max:150'],
            'background' => ['nullable', 'string', 'max:1500'],
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'min:30', 'max:6000'],
            'duration' => ['required', 'string', 'max:60'],
            'classes_count' => ['required', 'integer', 'min:1', 'max:500'],
            'fee' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'teaching_method' => ['required', 'in:live,recorded,hybrid'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'additional_info' => ['nullable', 'string', 'max:2000'],
        ], [
            'phone.regex' => 'Please enter a valid Bangladeshi mobile number (e.g. 01712345678).',
            'description.min' => 'Please describe the course in a bit more detail (at least 30 characters).',
        ]);

        $submission = DB::transaction(function () use ($data, $request) {
            // Same phone number = same teacher. Keeps the teacher list clean when someone submits twice.
            $teacher = Teacher::firstOrNew(['phone' => $data['phone']]);
            $teacher->fill([
                'name' => $data['name'],
                'email' => $data['email'] ?? $teacher->email,
                'background' => $data['background'] ?? $teacher->background,
            ])->save();

            return $teacher->submissions()->create([
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'description' => $data['description'],
                'duration' => $data['duration'],
                'classes_count' => $data['classes_count'],
                'fee' => $data['fee'] ?? null,
                'teaching_method' => $data['teaching_method'],
                'thumbnail' => Uploads::image($request->file('thumbnail'), 'submissions'),
                'additional_info' => $data['additional_info'] ?? null,
                'status' => 'pending_review',
            ]);
        });

        Notify::admins(
            'submission',
            'New course submitted for review',
            "{$submission->teacher->name} submitted \"{$submission->title}\".",
            route('admin.submissions.show', $submission)
        );

        return redirect()->route('teach')->with('success',
            'Thank you! Your course has been submitted for review. Our team will call you after checking the details.');
    }

    /** Teachers search their own published course here, then open the promote form. */
    public function promoteIndex(Request $request)
    {
        $courses = collect();
        if ($request->filled('phone')) {
            $courses = Course::published()
                ->whereHas('teacher', fn ($q) => $q->where('phone', $request->phone))
                ->get();
        }

        return view('teach.promote-index', compact('courses'));
    }

    public function promoteForm(Course $course)
    {
        abort_unless($course->canBePromoted(), 404);

        return view('teach.promote', compact('course'));
    }

    public function promoteStore(Request $request, Course $course)
    {
        abort_unless($course->canBePromoted(), 404);

        $data = $request->validate([
            'teacher_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:' . config('learnbridge.phone_regex')],
            'objective' => ['nullable', 'string', 'max:200'],
            'budget' => ['nullable', 'string', 'max:60'],
            'target_audience' => ['nullable', 'string', 'max:200'],
            'message' => ['nullable', 'string', 'max:1500'],
        ], [
            'phone.regex' => 'Please enter a valid Bangladeshi mobile number (e.g. 01712345678).',
        ]);

        $promotion = $course->promotionRequests()->create($data + ['status' => 'new_request']);

        Notify::admins(
            'promotion',
            'New promotion request',
            "{$promotion->teacher_name} wants to promote \"{$course->title}\".",
            route('admin.promotions.show', $promotion)
        );

        return redirect()->route('courses.show', $course)->with('success',
            'Your promotion request has been received. The LearnBridge marketing team will contact you to discuss the plan.');
    }
}
