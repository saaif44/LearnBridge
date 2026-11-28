<?php

namespace App\Http\Controllers;

use App\Models\PracticeCategory;
use App\Models\PracticeSheet;
use Illuminate\Http\Request;

class HandwritingController extends Controller
{
    public function index(Request $request)
    {
        $categories = PracticeCategory::with(['sheets' => fn ($q) => $q->where('is_published', true)])
            ->orderBy('sort_order')->get();

        // Optional filters for age / class based practice
        $sheets = PracticeSheet::where('is_published', true)
            ->when($request->class_level, fn ($q, $v) => $q->where('class_level', $v))
            ->when($request->age_group, fn ($q, $v) => $q->where('age_group', $v))
            ->when($request->difficulty, fn ($q, $v) => $q->where('difficulty', $v))
            ->with('category')->orderBy('sort_order')->get();

        $filtering = $request->hasAny(['class_level', 'age_group', 'difficulty']);

        return view('handwriting.index', [
            'categories' => $categories,
            'sheets' => $filtering ? $sheets : collect(),
            'filtering' => $filtering,
            'classLevels' => PracticeSheet::whereNotNull('class_level')->distinct()->pluck('class_level'),
            'ageGroups' => PracticeSheet::whereNotNull('age_group')->distinct()->pluck('age_group'),
        ]);
    }

    public function category(PracticeCategory $category)
    {
        $sheets = $category->sheets()->where('is_published', true)->get();

        return view('handwriting.category', compact('category', 'sheets'));
    }

    public function practice(PracticeSheet $sheet)
    {
        abort_unless($sheet->is_published, 404);

        $next = PracticeSheet::where('is_published', true)
            ->where('practice_category_id', $sheet->practice_category_id)
            ->where(fn ($q) => $q->where('sort_order', '>', $sheet->sort_order)
                ->orWhere(fn ($w) => $w->where('sort_order', $sheet->sort_order)->where('id', '>', $sheet->id)))
            ->orderBy('sort_order')->orderBy('id')->first();

        return view('handwriting.practice', [
            'sheet' => $sheet->load('category'),
            'items' => $sheet->items(),
            'next' => $next,
        ]);
    }

    /** Free-form practice with any text the student types (no database row). */
    public function custom(Request $request)
    {
        $text = trim((string) $request->query('text', ''));
        $lang = preg_match('/[\x{0980}-\x{09FF}]/u', $text) ? 'bn' : 'en';

        $sheet = new PracticeSheet([
            'title' => 'Custom Practice',
            'language' => $lang,
            'content_type' => mb_strlen($text) > 12 ? 'sentence' : 'word',
            'practice_text' => $text ?: 'আমার সোনার বাংলা',
            'instructions' => 'Type anything you want to practise, then trace, copy or write it freely.',
        ]);

        return view('handwriting.practice', [
            'sheet' => $sheet,
            'items' => $text ? array_values(array_filter(array_map('trim', explode("\n", str_replace(['|', ','], "\n", $text))))) : ['আমার সোনার বাংলা'],
            'next' => null,
            'isCustom' => true,
            'customText' => $text,
        ]);
    }

    public function print(PracticeSheet $sheet)
    {
        abort_unless($sheet->is_published, 404);

        return view('handwriting.print', ['sheet' => $sheet, 'items' => $sheet->items()]);
    }

    /** Counts how many times a sheet was practised (shown to the admin). */
    public function done(PracticeSheet $sheet)
    {
        $sheet->increment('practice_count');

        return response()->json(['ok' => true]);
    }
}
