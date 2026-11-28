<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PracticeCategory;
use App\Models\PracticeSheet;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PracticeSheetController extends Controller
{
    public function index(Request $request)
    {
        $sheets = PracticeSheet::with('category')
            ->when($request->category, fn ($q, $c) => $q->where('practice_category_id', $c))
            ->orderBy('practice_category_id')->orderBy('sort_order')->paginate(25)->withQueryString();

        return view('admin.practice.sheets', [
            'sheets' => $sheets,
            'categories' => PracticeCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.practice.sheet-form', [
            'sheet' => new PracticeSheet(['language' => 'bn', 'content_type' => 'letter', 'difficulty' => 'easy', 'is_published' => true]),
            'categories' => PracticeCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->slugFor($data['title']);
        PracticeSheet::create($data);

        return redirect()->route('admin.practice-sheets.index')->with('success', 'Practice sheet created.');
    }

    public function edit(PracticeSheet $practiceSheet)
    {
        return view('admin.practice.sheet-form', [
            'sheet' => $practiceSheet,
            'categories' => PracticeCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, PracticeSheet $practiceSheet)
    {
        $practiceSheet->update($this->validated($request));

        return redirect()->route('admin.practice-sheets.index')->with('success', 'Practice sheet saved.');
    }

    public function destroy(PracticeSheet $practiceSheet)
    {
        $practiceSheet->delete();

        return back()->with('success', 'Practice sheet deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'practice_category_id' => ['required', 'exists:practice_categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'language' => ['required', 'in:bn,en'],
            'content_type' => ['required', 'in:' . implode(',', array_keys(PracticeSheet::TYPES))],
            'practice_text' => ['required', 'string', 'max:5000'],
            'tracing_text' => ['nullable', 'string', 'max:5000'],
            'instructions' => ['nullable', 'string', 'max:250'],
            'age_group' => ['nullable', 'string', 'max:30'],
            'class_level' => ['nullable', 'string', 'max:30'],
            'difficulty' => ['required', 'in:easy,medium,hard'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    private function slugFor(string $title): string
    {
        // Bangla titles produce an empty slug, so fall back to a short random one
        $base = Str::slug($title) ?: 'sheet-' . Str::lower(Str::random(5));
        $slug = $base;
        $i = 2;
        while (PracticeSheet::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
