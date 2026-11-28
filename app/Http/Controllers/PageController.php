<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Support\Notify;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function sendMessage(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:' . config('learnbridge.phone_regex')],
            'email' => ['nullable', 'email', 'max:150'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ], ['phone.regex' => 'Please enter a valid Bangladeshi mobile number.']);

        ContactMessage::create($data);

        Notify::admins('message', 'New contact message', "{$data['name']} sent a message from the contact page.", route('admin.messages.index'));

        return back()->with('success', 'Thanks for reaching out. We will get back to you soon.');
    }

    public function privacy()
    {
        return view('pages.legal', ['title' => 'Privacy Policy', 'type' => 'privacy']);
    }

    public function terms()
    {
        return view('pages.legal', ['title' => 'Terms & Conditions', 'type' => 'terms']);
    }
}
