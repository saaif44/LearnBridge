<article class="course-card">
    <a href="{{ route('courses.show', $course) }}" class="course-thumb">
        <img src="{{ $course->thumbnailUrl() }}" alt="{{ $course->title }}" loading="lazy">
        @if($course->category)<span class="tag">{{ $course->category->name }}</span>@endif
        <span class="mode">{{ \App\Models\Course::MODES[$course->mode] ?? 'Live' }}</span>
    </a>
    <div class="course-body">
        <h3><a href="{{ route('courses.show', $course) }}">{{ $course->title }}</a></h3>
        <div class="course-meta">
            <span>👤 <b>{{ $course->instructor_name }}</b></span>
            @if($course->duration)<span>⏱ {{ $course->duration }}</span>@endif
            @if($course->classes_count)<span>📚 {{ $course->classes_count }} classes</span>@endif
        </div>
        <p>{{ \Illuminate\Support\Str::limit($course->short_description, 110) }}</p>
        <div class="course-foot">
            <span class="price">{{ $course->feeLabel() }}</span>
            <div class="course-actions">
                <a href="{{ route('courses.show', $course) }}" class="btn btn-outline btn-sm">View Details</a>
                <a href="{{ route('courses.show', $course) }}#enroll" class="btn btn-primary btn-sm">Enroll Now</a>
            </div>
        </div>
    </div>
</article>
