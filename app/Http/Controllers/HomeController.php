<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\PracticeCategory;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Course::published()->where('is_featured', true)->with('category')->latest()->take(6)->get();

        // If nothing is marked featured yet, show the latest published courses instead of an empty block
        if ($featured->isEmpty()) {
            $featured = Course::published()->with('category')->latest()->take(6)->get();
        }

        return view('home', [
            'featured' => $featured,
            'courseCount' => Course::published()->count(),
            'practiceCategories' => PracticeCategory::withCount(['sheets' => fn ($q) => $q->where('is_published', true)])
                ->orderBy('sort_order')->take(4)->get(),
            'testimonials' => Testimonial::where('is_published', true)->latest()->take(3)->get(),
        ]);
    }
}
