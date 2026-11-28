<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionRequest extends Model
{
    public const STATUSES = [
        'new_request' => 'New Request',
        'contacted' => 'Contacted',
        'in_discussion' => 'Discussion in Progress',
        'planned' => 'Campaign Planned',
        'active' => 'Campaign Active',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = ['course_id', 'teacher_name', 'phone', 'objective', 'budget', 'target_audience', 'message', 'status'];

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
