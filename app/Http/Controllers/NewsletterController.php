<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        if ($request->filled('website')) { // honeypot
            return back();
        }

        $data = $request->validate(['email' => ['required', 'email', 'max:120']]);

        $sub = NewsletterSubscriber::firstOrCreate(
            ['email' => strtolower($data['email'])],
            ['token' => Str::random(48)]
        );

        if ($sub->confirmed_at && ! $sub->unsubscribed_at) {
            return back()->with('newsletter_status', 'You are already subscribed. Thank you!');
        }

        $sub->update(['unsubscribed_at' => null]);

        try {
            Mail::raw(
                "Please confirm your subscription to the Acme Tech newsletter:\n\n".route('newsletter.confirm', $sub->token)."\n\nIf you did not request this, ignore this email.",
                fn ($m) => $m->to($sub->email)->subject('Confirm your Acme Tech newsletter subscription')
            );
        } catch (\Throwable $e) {
            Log::warning('Newsletter mail failed: '.$e->getMessage());
        }

        return back()->with('newsletter_status', 'Almost there! Check your inbox to confirm your subscription.');
    }

    public function confirm(string $token)
    {
        $sub = NewsletterSubscriber::where('token', $token)->firstOrFail();
        $sub->update(['confirmed_at' => $sub->confirmed_at ?? now(), 'unsubscribed_at' => null]);

        return view('pages.newsletter', ['title' => 'Subscription confirmed', 'message' => 'You are in! Watch your inbox for the best of Acme Tech.']);
    }

    public function unsubscribe(string $token)
    {
        NewsletterSubscriber::where('token', $token)->firstOrFail()->update(['unsubscribed_at' => now()]);

        return view('pages.newsletter', ['title' => 'You have been unsubscribed', 'message' => 'Sorry to see you go. You will no longer receive our emails.']);
    }
}
