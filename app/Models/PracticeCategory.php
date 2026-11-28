<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PracticeCategory extends Model
{
    protected $fillable = ['name', 'slug', 'language', 'badge', 'description', 'sort_order'];

    public function sheets()
    {
        return $this->hasMany(PracticeSheet::class)->orderBy('sort_order');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
