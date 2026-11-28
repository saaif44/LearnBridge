<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    public const STATUSES = [
        'new_lead' => 'New Lead',
        'contacted' => 'Contacted',
        'interested' => 'Interested',
        'confirmed' => 'Enrollment Confirmed',
        'enrolled' => 'Enrolled',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = ['course_id', 'student_name', 'guardian_name', 'phone', 'age_or_class', 'message', 'status', 'ip_address'];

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
