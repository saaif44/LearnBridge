<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PracticeSheet extends Model
{
    public const TYPES = ['stroke' => 'Basic Strokes', 'letter' => 'Letters', 'number' => 'Numbers', 'word' => 'Words', 'sentence' => 'Sentences'];
    public const DIFFICULTIES = ['easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard'];

    protected $fillable = [
        'practice_category_id', 'title', 'slug', 'language', 'content_type', 'practice_text', 'tracing_text',
        'instructions', 'age_group', 'class_level', 'difficulty', 'is_published', 'sort_order',
    ];

    protected $casts = ['is_published' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(PracticeCategory::class, 'practice_category_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Each non-empty line of the practice text is one "item" the child practises. */
    public function items(): array
    {
        $source = $this->tracing_text ?: $this->practice_text;
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $source))));
    }
}
