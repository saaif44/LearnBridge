<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $enrollments = $this->filtered($request)->with('course')->latest()->paginate(20)->withQueryString();

        return view('admin.enrollments.index', [
            'enrollments' => $enrollments,
            'courses' => Course::orderBy('title')->get(['id', 'title']),
            'counts' => Enrollment::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function show(Enrollment $enrollment)
    {
        $enrollment->load(['course', 'notes.user']);

        return view('admin.enrollments.show', compact('enrollment'));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Enrollment::STATUSES))]]);
        $enrollment->update($data);

        return back()->with('success', 'Status changed to ' . $enrollment->statusLabel() . '.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment request deleted.');
    }

    /** Download the current list as CSV - handy for the calling team. */
    public function export(Request $request)
    {
        $rows = $this->filtered($request)->with('course')->latest()->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Bangla correctly
            fputcsv($out, ['Date', 'Student', 'Guardian', 'Mobile', 'Age/Class', 'Course', 'Status', 'Message']);
            foreach ($rows as $r) {
                fputcsv($out, [$r->created_at->format('Y-m-d H:i'), $r->student_name, $r->guardian_name, $r->phone,
                    $r->age_or_class, $r->course?->title, $r->statusLabel(), $r->message]);
            }
            fclose($out);
        }, 'enrollments-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }

    private function filtered(Request $request)
    {
        return Enrollment::query()
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->course_id, fn ($q, $c) => $q->where('course_id', $c))
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) => $w->where('student_name', 'like', "%{$t}%")
                ->orWhere('phone', 'like', "%{$t}%")->orWhere('guardian_name', 'like', "%{$t}%")));
    }
}
