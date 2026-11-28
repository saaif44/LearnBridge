@extends('admin.layout')

@section('title', 'Notifications')

@section('content')
<div class="page-title">
    <div><h1>Notifications</h1><p>New enrollments, course submissions, promotion requests and messages.</p></div>
    <form method="post" action="{{ route('admin.notifications.read-all') }}">@csrf<button class="btn btn-outline">Mark all as read</button></form>
</div>
@php $icons = ['enrollment' => '🧑‍🎓', 'submission' => '📥', 'promotion' => '📣', 'message' => '💬']; @endphp
<div class="table-wrap">
    <table class="table">
        <tbody>
        @forelse($notifications as $n)
            <tr class="{{ $n->read_at ? '' : 'unread' }}">
                <td style="width:40px;font-size:1.3rem">{{ $icons[$n->data['type'] ?? ''] ?? '🔔' }}</td>
                <td><b>{{ $n->data['title'] ?? 'Notification' }}</b><br><span class="muted">{{ $n->data['summary'] ?? '' }}</span></td>
                <td class="muted" style="white-space:nowrap">{{ $n->created_at->diffForHumans() }}</td>
                <td class="actions"><a href="{{ route('admin.notifications.open', $n->id) }}" class="btn btn-outline btn-sm">Open</a></td>
            </tr>
        @empty
            <tr><td class="empty">You're all caught up.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $notifications->links('partials.pagination') }}
@endsection
