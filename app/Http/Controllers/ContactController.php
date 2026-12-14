<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Support\Captcha;
use App\Support\LeadNotifier;
use App\Support\LeadSource;
use App\Support\SpamGuard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Save a contact message with its lead source.
     */
    public function store(Request $request): RedirectResponse
    {
        $successMessage = 'Thanks for your message. We will get back to you soon.';

        // Bots get the normal success response, but nothing is saved
        if (SpamGuard::isSpam($request)) {
            return back()->with('contact_success', $successMessage);
        }

        // Turnstile / reCAPTCHA when enabled in Settings > Site > Forms
        Captcha::validate($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $message = ContactMessage::create([
            ...$data,
            'email' => mb_strtolower($data['email']),
            ...LeadSource::fromSession($request),
        ]);

        // Email to the team, webhook and optional auto-reply (never breaks the form)
        LeadNotifier::send($message, 'contact');

        return back()->with('contact_success', $successMessage);
    }
}
