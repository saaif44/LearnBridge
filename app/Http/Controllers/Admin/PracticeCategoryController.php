<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PracticeCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PracticeCategoryController extends Controller
{
    public function index()
    {
        return view('admin.practice.categories', [
            'categories' => PracticeCategory::withCount('sheets')->orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return redirect()->route('admin.practice-categories.index');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['name']) ?: Str::random(6);
        if (PracticeCategory::where('slug', $data['slug'])->exists()) {
            $data['slug'] .= '-' . Str::lower(Str::random(4));
        }
        PracticeCategory::create($data);

        return back()->with('success', 'Practice category added.');
    }

    public function edit(PracticeCategory $practiceCategory)
    {
        return view('admin.practice.category-edit', ['category' => $practiceCategory]);
    }

    public function update(Request $request, PracticeCategory $practiceCategory)
    {
        $practiceCategory->update($this->validated($request));

        return redirect()->route('admin.practice-categories.index')->with('success', 'Category saved.');
    }

    public function destroy(PracticeCategory $practiceCategory)
    {
        $practiceCategory->delete();

        return back()->with('success', 'Category and its sheets were removed.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'language' => ['required', 'in:bn,en,mixed'],
            'badge' => ['nullable', 'string', 'max:10'],
            'description' => ['nullable', 'string', 'max:250'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]) + ['sort_order' => 0];
    }
}
