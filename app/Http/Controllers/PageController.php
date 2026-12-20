<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about', [
            'stats' => [
                'articles' => Post::published()->count(),
                'topics' => Category::active()->count(),
                'readers' => NewsletterSubscriber::whereNotNull('confirmed_at')->whereNull('unsubscribed_at')->count(),
            ],
        ]);
    }

    public function contact(Request $request)
    {
        if ($request->filled('website')) { // honeypot
            return back();
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'subject' => ['nullable', 'string', 'max:140'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        $msg = ContactMessage::create($data + ['ip' => $request->ip()]);

        try {
            Mail::raw(
                "New message from {$msg->name} <{$msg->email}>\nSubject: ".($msg->subject ?: '-')."\n\n{$msg->message}",
                fn ($m) => $m->to(setting('contact_email', config('mail.from.address')))
                    ->replyTo($msg->email, $msg->name)
                    ->subject('[Acme Tech] '.($msg->subject ?: 'New contact message'))
            );
        } catch (\Throwable $e) {
            Log::warning('Contact mail failed: '.$e->getMessage());
        }

        return redirect()->to(route('about').'#contact')->with('contact_status', 'Thanks! We received your message and will reply soon.');
    }
}
