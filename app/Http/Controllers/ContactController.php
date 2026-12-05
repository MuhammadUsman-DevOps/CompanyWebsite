<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // Send the visitor back to the form they used (#book on pages with the inline form).
        $previous = url()->previous();
        $back = str_contains($previous, '/contact-us') ? $previous : strtok($previous, '#') . '#book';

        // The inline form sends a single "name"; the contact page sends first and last name.
        if ($request->filled('name') && !$request->filled('first_name')) {
            $parts = preg_split('/\s+/', trim($request->input('name')), 2);
            $request->merge(['first_name' => $parts[0], 'last_name' => $parts[1] ?? '']);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:100',
            'last_name'  => 'nullable|string|max:100',
            'email'      => 'required|email|max:200',
            'phone'      => 'nullable|string|max:50',
            'company'    => 'nullable|string|max:200',
            'industry'   => 'nullable|string|max:50',
            'message'    => 'required|string|max:5000',
        ], [
            'first_name.required' => 'Please add your name.',
            'email.required' => 'Please add your email.',
            'email.email' => 'That email address does not look right.',
            'message.required' => 'Please tell us a little about what takes the most time.',
        ]);

        if ($validator->fails()) {
            return redirect()->to($back)->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        // Always keep a copy of the lead, so nothing is lost if email delivery fails.
        Log::info('Website enquiry', $validated);

        try {
            Mail::to('info@devlints.com')->send(new ContactFormMail($validated));
        } catch (\Throwable $e) {
            Log::error('Website enquiry email failed: ' . $e->getMessage(), $validated);
        }

        return redirect()->to($back)->with('success', 'Your message has been sent successfully!');
    }
}
