<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromotionRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        $promotions = PromotionRequest::with('course')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.promotions.index', [
            'promotions' => $promotions,
            'counts' => PromotionRequest::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function show(PromotionRequest $promotion)
    {
        $promotion->load(['course.teacher', 'notes.user']);

        return view('admin.promotions.show', compact('promotion'));
    }

    public function update(Request $request, PromotionRequest $promotion)
    {
        $promotion->update($request->validate([
            'status' => ['required', Rule::in(array_keys(PromotionRequest::STATUSES))],
        ]));

        return back()->with('success', 'Status changed to ' . $promotion->statusLabel() . '.');
    }
}
