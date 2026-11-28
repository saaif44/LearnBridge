<a href="{{ route('handwriting.practice', $sheet) }}" class="sheet-item">
    <div style="min-width:0">
        <b style="color:var(--navy)">{{ $sheet->title }}</b><br>
        <span class="pill {{ $sheet->difficulty }}">{{ \App\Models\PracticeSheet::DIFFICULTIES[$sheet->difficulty] ?? '' }}</span>
        @if($sheet->class_level)<span class="pill">{{ $sheet->class_level }}</span>@endif
        @if($sheet->age_group)<span class="pill">{{ $sheet->age_group }}</span>@endif
    </div>
    <span class="preview">{{ implode(' ', array_slice($sheet->items(), 0, 4)) }}</span>
</a>
