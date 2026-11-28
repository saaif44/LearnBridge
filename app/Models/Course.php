<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Course extends Model
{
    public const MODES = ['live' => 'Live', 'recorded' => 'Recorded', 'hybrid' => 'Hybrid'];
    public const STATUSES = ['draft' => 'Draft', 'published' => 'Published', 'unpublished' => 'Unpublished'];

    protected $fillable = [
        'category_id', 'teacher_id', 'title', 'slug', 'thumbnail', 'short_description', 'description',
        'duration', 'classes_count', 'schedule', 'fee', 'instructor_name', 'mode', 'status', 'is_featured',
    ];

    protected $casts = ['is_featured' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function promotionRequests()
    {
        return $this->hasMany(PromotionRequest::class);
    }

    public function scopePublished($q)
    {
        return $q->where('status', 'published');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** A course published from a teacher's submission can be promoted. */
    public function canBePromoted(): bool
    {
        return $this->status === 'published' && $this->teacher_id !== null;
    }

    public function thumbnailUrl(): string
    {
        return $this->thumbnail ? asset($this->thumbnail) : asset('images/course-placeholder.svg');
    }

    public function feeLabel(): string
    {
        return $this->fee ? '৳' . number_format($this->fee) : 'Contact us';
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'course';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
