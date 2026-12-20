@php
    $faqs = [
        ['What is the Acme Tech blog?', 'Acme Tech is a tech news and sharing blog run by a software company. We publish clear, practical articles on technology news, programming, web development, AI and cybersecurity.'],
        ['Who writes the articles?', 'Articles are written and edited by the Acme Tech team, who work in software every day and write about what they build and learn.'],
        ['Is the blog free to read?', 'Yes. Every article is free to read. You can also subscribe to the newsletter to get new articles in your inbox.'],
        ['What topics do you cover?', 'Tech news, programming tutorials, web development guides, AI and machine learning, cybersecurity, and cloud and DevOps.'],
        ['How can I get in touch?', 'Use the contact form at the bottom of this page, or leave a comment on any article. We read every message.'],
    ];

    $schema = [
        ['@type' => 'AboutPage', '@id' => url('/about').'#aboutpage', 'url' => url('/about'), 'name' => 'About Acme Tech',
            'description' => 'About the Acme Tech tech blog: news, programming, web development, AI and cybersecurity articles from a software company.',
            'isPartOf' => ['@id' => url('/').'#website'], 'about' => ['@id' => url('/').'#org']],
        ['@type' => 'FAQPage', '@id' => url('/about').'#faq',
            'mainEntity' => collect($faqs)->map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]])->values()->all()],
    ];
@endphp
<x-layouts.app title="About Us" description="About Acme Tech: a tech news and sharing blog run by a software company. Practical articles on news, programming, web development, AI and cybersecurity." :schema="$schema">
    <section class="border-b border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-950/50">
        <div class="container-x py-16 text-center">
            <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl dark:text-white">About <span class="text-brand-600 dark:text-accent-400">Acme Tech</span></h1>
            <p class="mx-auto mt-4 max-w-2xl text-lg text-slate-600 dark:text-slate-400">{{ setting('tagline') }}</p>
        </div>
    </section>

    <div class="container-x py-14">
        <section aria-labelledby="who-h">
            <h2 id="who-h" class="section-title">Who we are</h2>
            <p class="mt-4 leading-relaxed text-slate-600 dark:text-slate-400">Acme Tech is a tech-based news sharing site, published by a software company. We share clear, practical articles on technology news, programming and the modern web, so developers and curious readers can stay current.</p>
            <p class="mt-4 leading-relaxed text-slate-600 dark:text-slate-400">Browse our categories to find what you're looking for.</p>

            <ul class="mt-8 grid gap-4 sm:grid-cols-2">
                @foreach ([['code', 'Web development', 'Front-end, back-end and the modern web'], ['shield', 'Cybersecurity', 'Threats, defences and best practices'], ['device', 'AI & machine learning', 'Practical AI tools and how to use them'], ['chart', 'Programming', 'Languages, patterns and clean code']] as [$ic, $t, $d])
                    <li class="card flex gap-3 p-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-accent-400"><x-ico :name="$ic" /></span>
                        <span><span class="block text-sm font-bold text-slate-900 dark:text-white">{{ $t }}</span><span class="text-xs text-slate-600 dark:text-slate-400">{{ $d }}</span></span>
                    </li>
                @endforeach
            </ul>

            <div class="mt-10 grid grid-cols-3 gap-4 text-center">
                <div class="card p-4">
                    <p class="text-3xl font-extrabold text-brand-600 dark:text-accent-400">{{ number_format($stats['articles']) }}</p>
                    <p class="mt-1 text-xs font-medium text-slate-600 dark:text-slate-400">Published articles</p>
                </div>
                <div class="card p-4">
                    <p class="text-3xl font-extrabold text-brand-600 dark:text-accent-400">{{ number_format($stats['topics']) }}</p>
                    <p class="mt-1 text-xs font-medium text-slate-600 dark:text-slate-400">Topic categories</p>
                </div>
                <div class="card p-4">
                    @if ($stats['readers'] > 0)
                        <p class="text-3xl font-extrabold text-brand-600 dark:text-accent-400">{{ number_format($stats['readers']) }}</p>
                        <p class="mt-1 text-xs font-medium text-slate-600 dark:text-slate-400">Newsletter readers</p>
                    @else
                        <p class="text-3xl font-extrabold text-brand-600 dark:text-accent-400">Free</p>
                        <p class="mt-1 text-xs font-medium text-slate-600 dark:text-slate-400">To read, always</p>
                    @endif
                </div>
            </div>
        </section>

        <section aria-labelledby="find-h" class="mt-20">
            <h2 id="find-h" class="section-title">What you'll find here</h2>
            <p class="mt-4 leading-relaxed text-slate-600 dark:text-slate-400">Our blog covers the topics developers, students and business owners search for most: tech news explained without the hype, step-by-step programming tutorials, modern web development guides, practical AI tools, cybersecurity basics, and cloud and DevOps know-how. Each article is written to be easy to follow, with code examples and links you can use right away.</p>
        </section>

        <section aria-labelledby="faq-h" class="mt-20">
            <h2 id="faq-h" class="section-title">Frequently asked questions</h2>
            <div class="mt-6 space-y-4">
                @foreach ($faqs as [$q, $a])
                    <details class="card group p-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900 dark:text-white">{{ $q }}<span class="text-brand-600 transition group-open:rotate-45 dark:text-accent-400" aria-hidden="true">+</span></summary>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $a }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    </div>

    <section id="contact" class="scroll-mt-24 border-t border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-950/50">
        <div class="container-x grid gap-12 py-14 lg:grid-cols-2">
            <div>
                <h2 class="section-title">Get our newsletter</h2>
                <p class="mt-4 text-sm text-slate-600 dark:text-slate-400">The best tech news and tutorials, in your inbox. No spam, and you can unsubscribe anytime.</p>
                <x-newsletter-form id="about-news" class="mt-6" />
            </div>

            <div>
                <h2 class="section-title">Get in touch</h2>
                <p class="mt-4 text-sm text-slate-600 dark:text-slate-400">Questions, feedback or a topic you'd like us to cover? Send us a message.</p>
                <ul class="mt-6 space-y-3 text-sm">
                    <li class="flex items-center gap-3"><x-ico name="mail" class="text-brand-600 dark:text-accent-400" /><a href="mailto:{{ setting('contact_email') }}" class="hover:underline">{{ setting('contact_email') }}</a></li>
                </ul>

                <form action="{{ route('contact.send') }}" method="POST" class="card mt-6 space-y-4 p-6">
                    @csrf
                    @if (session('contact_status'))
                        <p class="rounded-lg bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300" role="status">{{ session('contact_status') }}</p>
                    @endif
                    <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="ct-name" class="mb-1 block text-sm font-medium">Name</label>
                            <input id="ct-name" name="name" value="{{ old('name') }}" required maxlength="80" class="input">
                            @error('name')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="ct-email" class="mb-1 block text-sm font-medium">Email</label>
                            <input id="ct-email" type="email" name="email" value="{{ old('email') }}" required maxlength="120" class="input">
                            @error('email')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label for="ct-subject" class="mb-1 block text-sm font-medium">Subject <span class="font-normal text-slate-500">(optional)</span></label>
                        <input id="ct-subject" name="subject" value="{{ old('subject') }}" maxlength="140" class="input">
                    </div>
                    <div>
                        <label for="ct-msg" class="mb-1 block text-sm font-medium">Message</label>
                        <textarea id="ct-msg" name="message" rows="5" required minlength="10" maxlength="3000" class="input">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>
                    <button class="btn-primary" type="submit">Send message <x-ico name="send" class="h-4 w-4" /></button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
