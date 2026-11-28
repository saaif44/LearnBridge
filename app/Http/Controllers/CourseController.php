<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Support\Notify;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::published()
            ->with('category')
            ->when($request->category, fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when($request->mode, fn ($q, $mode) => $q->where('mode', $mode))
            ->when($request->q, fn ($q, $term) => $q->where(function ($w) use ($term) {
                $w->where('title', 'like', "%{$term}%")->orWhere('instructor_name', 'like', "%{$term}%");
            }))
            ->orderByDesc('is_featured')->latest()
            ->paginate(9)->withQueryString();

        return view('courses.index', [
            'courses' => $courses,
            'categories' => Category::whereHas('courses', fn ($q) => $q->published())->orderBy('name')->get(),
        ]);
    }

    public function show(Course $course)
    {
        // Draft or unpublished courses must not be reachable by guessing the URL
        abort_unless($course->status === 'published', 404);

        $related = Course::published()->where('id', '!=', $course->id)
            ->where('category_id', $course->category_id)->take(3)->get();

        return view('courses.show', compact('course', 'related'));
    }

    public function enroll(Request $request, Course $course)
    {
        abort_unless($course->status === 'published', 404);

        $data = $request->validate([
            'student_name' => ['required', 'string', 'max:120'],
            'guardian_name' => ['nullable', 'string', 'max:120'],
            'phone' => ['required', 'regex:' . config('learnbridge.phone_regex')],
            'age_or_class' => ['nullable', 'string', 'max:60'],
            'message' => ['nullable', 'string', 'max:1000'],
        ], [
            'phone.regex' => 'Please enter a valid Bangladeshi mobile number (e.g. 01712345678).',
        ]);

        $enrollment = $course->enrollments()->create($data + [
            'status' => 'new_lead',
            'ip_address' => $request->ip(),
        ]);

        Notify::admins(
            'enrollment',
            'New enrollment request',
            "{$enrollment->student_name} ({$enrollment->phone}) wants to join \"{$course->title}\".",
            route('admin.enrollments.show', $enrollment)
        );

        return redirect()->route('courses.thanks')->with('course_title', $course->title);
    }

    public function thanks()
    {
        return view('courses.thanks');
    }
}
