<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public const KEYS = [
        'hero_title', 'hero_text', 'about_text', 'handwriting_text', 'teach_text',
        'contact_phone', 'contact_email', 'contact_address', 'facebook_url', 'office_hours',
    ];

    public function edit()
    {
        return view('admin.content', [
            'values' => collect(self::KEYS)->mapWithKeys(fn ($k) => [$k => Setting::get($k)]),
            'testimonials' => Testimonial::latest()->get(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'hero_title' => ['required', 'string', 'max:150'],
            'hero_text' => ['required', 'string', 'max:400'],
            'about_text' => ['nullable', 'string', 'max:3000'],
            'handwriting_text' => ['nullable', 'string', 'max:600'],
            'teach_text' => ['nullable', 'string', 'max:600'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'contact_email' => ['nullable', 'email'],
            'contact_address' => ['nullable', 'string', 'max:200'],
            'facebook_url' => ['nullable', 'url'],
            'office_hours' => ['nullable', 'string', 'max:100'],
        ]);

        Setting::put($data);

        return back()->with('success', 'Website content updated.');
    }

    public function storeTestimonial(Request $request)
    {
        Testimonial::create($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'role' => ['nullable', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:600'],
        ]) + ['is_published' => true]);

        return back()->with('success', 'Testimonial added.');
    }

    public function destroyTestimonial(Testimonial $testimonial)
    {
        $testimonial->delete();

        return back()->with('success', 'Testimonial removed.');
    }
}
