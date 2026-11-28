{{-- Status change box. Expects $action (url), $statuses (array), $current --}}
<div class="card">
    <h3>Status</h3>
    <form method="post" action="{{ $action }}" style="display:flex;gap:8px">
        @csrf @method('PATCH')
        <select name="status" class="input">
            @foreach($statuses as $k => $v)
                <option value="{{ $k }}" @selected($current === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
