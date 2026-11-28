{{-- Internal notes & follow-up. Expects $model and $type (enrollment|submission|promotion|teacher) --}}
<div class="card">
    <h3>Internal notes &amp; follow-up</h3>
    <form method="post" action="{{ route('admin.notes.store') }}" style="margin-bottom:16px">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">
        <input type="hidden" name="id" value="{{ $model->id }}">
        <div class="field"><textarea class="input" name="body" placeholder="e.g. Called the guardian, will confirm after Friday" required></textarea></div>
        <div style="display:flex;gap:8px;align-items:end;flex-wrap:wrap">
            <div class="field" style="margin:0"><label>Follow up on <span class="muted">(optional)</span></label><input class="input" type="date" name="follow_up_on"></div>
            <button class="btn btn-navy">Add note</button>
        </div>
    </form>
    @forelse($model->notes as $note)
        <div class="note">
            <div class="meta">
                <span><b>{{ $note->user?->name ?? 'Team' }}</b> · {{ $note->created_at->format('d M Y, h:i A') }}
                    @if($note->follow_up_on) · <span class="badge b-orange">Follow up {{ $note->follow_up_on->format('d M') }}</span>@endif
                </span>
                <form method="post" action="{{ route('admin.notes.destroy', $note) }}" onsubmit="return confirm('Delete this note?')">@csrf @method('DELETE')<button class="btn btn-sm" style="background:none;color:#b91c1c;padding:0">remove</button></form>
            </div>
            <p>{{ $note->body }}</p>
        </div>
    @empty
        <p class="muted">No notes yet.</p>
    @endforelse
</div>
