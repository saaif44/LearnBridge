@extends('admin.layout')

@section('title', 'Contact Messages')

@section('content')
<div class="page-title"><div><h1>Contact Messages</h1><p>Sent from the Contact Us page.</p></div></div>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>From</th><th>Mobile</th><th>Message</th><th>Date</th><th></th></tr></thead>
        <tbody>
        @forelse($messages as $m)
            <tr class="{{ $m->is_read ? '' : 'unread' }}">
                <td><b>{{ $m->name }}</b>@if($m->email)<br><small class="muted">{{ $m->email }}</small>@endif</td>
                <td><a href="tel:{{ $m->phone }}">{{ $m->phone }}</a></td>
                <td style="max-width:420px">{{ $m->message }}</td>
                <td class="muted">{{ $m->created_at->format('d M Y, h:i A') }}</td>
                <td class="actions">@unless($m->is_read)<form method="post" action="{{ route('admin.messages.read', $m) }}">@csrf @method('PATCH')<button class="btn btn-outline btn-sm">Mark read</button></form>@endunless</td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty">No messages.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $messages->links('partials.pagination') }}
@endsection
