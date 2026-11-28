<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SubmissionController extends Controller
{
    public function index(Request $request)
    {
        $submissions = CourseSubmission::with(['teacher', 'category'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.submissions.index', [
            'submissions' => $submissions,
            'counts' => CourseSubmission::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function show(CourseSubmission $submission)
    {
        $submission->load(['teacher', 'category', 'course', 'notes.user']);

        return view('admin.submissions.show', [
            'submission' => $submission,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /** Admin can correct the course details and/or change the review status. */
    public function update(Request $request, CourseSubmission $submission)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['required', 'string'],
            'duration' => ['required', 'string', 'max:60'],
            'classes_count' => ['required', 'integer', 'min:1'],
            'fee' => ['nullable', 'integer', 'min:0'],
            'teaching_method' => ['required', 'in:live,recorded,hybrid'],
            'status' => ['required', Rule::in(array_keys(CourseSubmission::STATUSES))],
        ]);

        // "Published" can only be reached through the Publish button, which actually creates the course
        if ($data['status'] === 'published' && ! $submission->course_id) {
            $data['status'] = $submission->status;
        }

        $submission->update($data);

        return back()->with('success', 'Submission updated.');
    }

    /**
     * Approve + publish in one step: copies the submission into the courses table,
     * links it to the teacher, and marks the submission as published.
     */
    public function publish(Request $request, CourseSubmission $submission)
    {
        if ($submission->course_id) {
            return back()->with('error', 'This submission is already published.');
        }
        if ($submission->status === 'rejected') {
            return back()->with('error', 'A rejected submission cannot be published. Change the status first.');
        }

        $course = DB::transaction(function () use ($submission) {
            $course = Course::create([
                'category_id' => $submission->category_id,
                'teacher_id' => $submission->teacher_id,
                'title' => $submission->title,
                'slug' => Course::uniqueSlug($submission->title),
                'thumbnail' => $submission->thumbnail,
                'short_description' => \Illuminate\Support\Str::limit(strip_tags($submission->description), 180),
                'description' => $submission->description,
                'duration' => $submission->duration,
                'classes_count' => $submission->classes_count,
                'fee' => $submission->fee,
                'instructor_name' => $submission->teacher->name,
                'mode' => $submission->teaching_method,
                'status' => 'published',
            ]);

            $submission->update(['status' => 'published', 'course_id' => $course->id]);

            return $course;
        });

        return redirect()->route('admin.courses.edit', $course)
            ->with('success', 'Course is live on the website. You can polish the details below.');
    }
}
