@extends('admin.layout')

@section('title', 'System Settings')

@section('content')
<div class="page-title"><div><h1>System Settings</h1><p>Your password and dashboard team members.</p></div></div>
<div class="cols-equal">
    <form method="post" action="{{ route('admin.settings.password') }}" class="card">
        @csrf @method('PUT')
        <h3>Change password</h3>
        <div class="field"><label>Current password</label><input class="input" type="password" name="current_password" required></div>
        <div class="field"><label>New password <span class="muted">(min 8, letters + numbers)</span></label><input class="input" type="password" name="password" required></div>
        <div class="field"><label>Confirm new password</label><input class="input" type="password" name="password_confirmation" required></div>
        <button class="btn btn-primary">Update password</button>
    </form>
    <div class="card">
        <h3>Team members</h3>
        @foreach($users as $u)
            <div class="list-item">
                <div><b>{{ $u->name }}</b> <span class="badge b-muted">{{ $u->role }}</span><br><small class="muted">{{ $u->email }}</small></div>
                @if($u->id !== auth()->id())
                    <form method="post" action="{{ route('admin.settings.users.toggle', $u) }}">@csrf @method('PATCH')
                        <button class="btn btn-sm {{ $u->is_active ? 'btn-danger' : 'btn-success' }}">{{ $u->is_active ? 'Deactivate' : 'Activate' }}</button></form>
                @else
                    <span class="badge b-done">You</span>
                @endif
            </div>
        @endforeach
        <form method="post" action="{{ route('admin.settings.users.store') }}" style="margin-top:16px">
            @csrf
            <h4>Add a team member</h4>
            <div class="row-2"><div class="field"><input class="input" name="name" placeholder="Name" required></div><div class="field"><input class="input" name="email" type="email" placeholder="Email" required></div></div>
            <div class="field"><input class="input" name="password" type="password" placeholder="Temporary password" required></div>
            <button class="btn btn-navy">Add member</button>
        </form>
    </div>
</div>
@endsection
