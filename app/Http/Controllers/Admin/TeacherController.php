<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $teachers = Teacher::withCount(['submissions', 'courses'])
            ->when($request->q, fn ($q, $t) => $q->where('name', 'like', "%{$t}%")->orWhere('phone', 'like', "%{$t}%"))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.teachers.index', compact('teachers'));
    }

    public function show(Teacher $teacher)
    {
        $teacher->load(['submissions.category', 'courses', 'notes.user']);

        return view('admin.teachers.show', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $teacher->update($request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:' . config('learnbridge.phone_regex')],
            'email' => ['nullable', 'email'],
            'background' => ['nullable', 'string', 'max:1500'],
        ]));

        return back()->with('success', 'Teacher information saved.');
    }
}
