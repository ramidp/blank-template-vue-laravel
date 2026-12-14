<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use App\Support\Captcha;
use App\Support\LeadNotifier;
use App\Support\LeadSource;
use App\Support\SpamGuard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    /**
     * Save a newsletter subscriber with its lead source.
     */
    public function store(Request $request): RedirectResponse
    {
        $successMessage = 'You are subscribed. Thanks for joining!';

        // Bots get the normal success response, but nothing is saved
        if (SpamGuard::isSpam($request)) {
            return back()->with('newsletter_success', $successMessage);
        }

        // Turnstile / reCAPTCHA when enabled in Settings > Site > Forms
        Captcha::validate($request);

        $request->merge([
            'newsletter_email' => mb_strtolower(trim((string) $request->input('newsletter_email'))),
        ]);

        $data = $request->validate(
            [
                'newsletter_email' => ['required', 'email', 'max:255', 'unique:subscribers,email'],
            ],
            [
                'newsletter_email.required' => 'Please enter your email.',
                'newsletter_email.email' => 'Please enter a valid email.',
                'newsletter_email.unique' => 'This email is already subscribed.',
            ],
        );

        $subscriber = Subscriber::create([
            'email' => $data['newsletter_email'],
            ...LeadSource::fromSession($request),
        ]);

        // Email to the team and webhook (never breaks the form)
        LeadNotifier::send($subscriber, 'newsletter');

        return back()->with('newsletter_success', $successMessage);
    }
}
