<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Support\Uploads;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::with('category')->withCount('enrollments')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $t) => $q->where('title', 'like', "%{$t}%"))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.form', ['course' => new Course(['mode' => 'live', 'status' => 'draft']), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Course::uniqueSlug($data['title']);
        $data['thumbnail'] = Uploads::image($request->file('thumbnail'), 'courses');

        Course::create($data);

        return redirect()->route('admin.courses.index')->with('success', 'Course created.');
    }

    public function edit(Course $course)
    {
        $course->load(['enrollments' => fn ($q) => $q->latest()->take(10)]);

        return view('admin.courses.form', ['course' => $course, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Course $course)
    {
        $data = $this->validated($request);

        if ($data['title'] !== $course->title) {
            $data['slug'] = Course::uniqueSlug($data['title'], $course->id);
        }

        if ($request->hasFile('thumbnail')) {
            Uploads::delete($course->thumbnail);
            $data['thumbnail'] = Uploads::image($request->file('thumbnail'), 'courses');
        }

        $course->update($data);

        return redirect()->route('admin.courses.edit', $course)->with('success', 'Course updated.');
    }

    public function destroy(Course $course)
    {
        Uploads::delete($course->thumbnail);
        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Course deleted.');
    }

    public function toggleStatus(Course $course)
    {
        $course->update(['status' => $course->status === 'published' ? 'unpublished' : 'published']);

        return back()->with('success', "\"{$course->title}\" is now " . $course->status . '.');
    }

    public function toggleFeatured(Course $course)
    {
        $course->update(['is_featured' => ! $course->is_featured]);

        return back()->with('success', $course->is_featured ? 'Marked as featured.' : 'Removed from featured.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'short_description' => ['required', 'string', 'max:300'],
            'description' => ['nullable', 'string'],
            'duration' => ['nullable', 'string', 'max:60'],
            'classes_count' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'schedule' => ['nullable', 'string', 'max:150'],
            'fee' => ['nullable', 'integer', 'min:0'],
            'instructor_name' => ['required', 'string', 'max:120'],
            'mode' => ['required', 'in:live,recorded,hybrid'],
            'status' => ['required', 'in:draft,published,unpublished'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        unset($data['thumbnail']);
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }
}
