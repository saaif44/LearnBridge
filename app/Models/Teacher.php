<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'background'];

    public function submissions()
    {
        return $this->hasMany(CourseSubmission::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    public function notes()
    {
        return $this->morphMany(Note::class, 'notable')->latest();
    }
}
