@extends('admin.layout')

@section('title', 'Follow-ups')

@section('content')
<div class="page-title"><div><h1>Follow-up &amp; Notes</h1><p>Every note that has a follow-up date, oldest first.</p></div></div>
@php
    $link = function ($n) {
        return match (true) {
            $n->notable instanceof \App\Models\Enrollment => [route('admin.enrollments.show', $n->notable), 'Enrollment · ' . $n->notable->student_name],
            $n->notable instanceof \App\Models\CourseSubmission => [route('admin.submissions.show', $n->notable), 'Submission · ' . $n->notable->title],
            $n->notable instanceof \App\Models\PromotionRequest => [route('admin.promotions.show', $n->notable), 'Promotion · ' . $n->notable->teacher_name],
            $n->notable instanceof \App\Models\Teacher => [route('admin.teachers.show', $n->notable), 'Teacher · ' . $n->notable->name],
            default => ['#', 'Deleted record'],
        };
    };
@endphp
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Follow up</th><th>About</th><th>Note</th><th>By</th></tr></thead>
        <tbody>
        @forelse($notes as $n)
            @php [$url, $label] = $link($n); @endphp
            <tr>
                <td><span class="badge {{ $n->follow_up_on->isPast() && !$n->follow_up_on->isToday() ? 'b-bad' : ($n->follow_up_on->isToday() ? 'b-orange' : 'b-muted') }}">{{ $n->follow_up_on->format('d M Y') }}</span></td>
                <td><a href="{{ $url }}">{{ $label }}</a></td>
                <td>{{ \Illuminate\Support\Str::limit($n->body, 90) }}</td>
                <td class="muted">{{ $n->user?->name }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="empty">No follow-ups scheduled.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $notes->links('partials.pagination') }}
@endsection
