<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // The homepage form sends a single "name"; the contact page sends first and last name.
        if ($request->filled('name') && !$request->filled('first_name')) {
            $parts = preg_split('/\s+/', trim($request->input('name')), 2);
            $request->merge(['first_name' => $parts[0], 'last_name' => $parts[1] ?? '']);
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'nullable|string|max:100',
            'email'      => 'required|email|max:200',
            'phone'      => 'nullable|string|max:50',
            'company'    => 'nullable|string|max:200',
            'industry'   => 'nullable|string|max:50',
            'message'    => 'required|string|max:5000',
        ]);

        Mail::to('thebilalkhancs@gmail.com')->send(new ContactFormMail($validated));

        return back()->with('success', 'Your message has been sent successfully!');
    }
}
