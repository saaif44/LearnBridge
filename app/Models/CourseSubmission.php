<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseSubmission extends Model
{
    public const STATUSES = [
        'pending_review' => 'Pending Review',
        'contacted' => 'Contacted',
        'under_discussion' => 'Under Discussion',
        'approved' => 'Approved',
        'published' => 'Published',
        'rejected' => 'Rejected',
    ];

    protected $fillable = [
        'teacher_id', 'category_id', 'course_id', 'title', 'description', 'duration', 'classes_count',
        'fee', 'teaching_method', 'thumbnail', 'additional_info', 'status',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function notes()
    {
        return $this->morphMany(Note::class, 'notable')->latest();
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
