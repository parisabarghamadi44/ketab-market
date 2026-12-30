<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10',
        ], [
            'name.required' => 'نام خود را وارد کنید.',
            'email.required' => 'ایمیل خود را وارد کنید.',
            'email.email' => 'ایمیل وارد شده معتبر نیست.',
            'subject.max' => 'موضوع پیام نباید بیشتر از ۲۵۵ کاراکتر باشد.',
            'message.required' => 'متن پیام را وارد کنید.',
            'message.min' => 'متن پیام باید حداقل ۱۰ کاراکتر باشد.',
        ]);

        ContactMessage::create($validated);

        return redirect()
            ->route('contact')
            ->with('success', 'پیام شما با موفقیت ارسال شد.');
    }
}