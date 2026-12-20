@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'canonical' => null,
    'type' => 'website',
    'noindex' => false,
    'schema' => [],
    'published' => null,
    'modified' => null,
])
@php
    $site = setting('site_name', 'Acme Tech');
    $fullTitle = $title ? "$title | $site" : "$site — ".setting('tagline', 'Your digital future, simplified.');
    $desc = Str::limit($description ?: setting('site_description'), 160);
    $canon = $canonical ?: url()->current();
    $img = $image ?: asset('images/og-default.png');
    $nav = [
        ['Home', route('home'), request()->routeIs('home')],
        ['Blog', route('blog.index'), request()->routeIs('blog.*', 'category.*', 'tag.*')],
    ];
    $nav[] = ['About', route('about'), request()->routeIs('about')];

    $baseSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            ['@type' => 'Organization', '@id' => url('/').'#org', 'name' => $site, 'url' => url('/'), 'logo' => asset('images/logo.svg'),
                'email' => setting('contact_email'), 'telephone' => setting('contact_phone'),
                'sameAs' => array_values(array_filter([setting('social_twitter'), setting('social_linkedin'), setting('social_github'), setting('social_facebook')]))],
            ['@type' => 'WebSite', '@id' => url('/').'#website', 'url' => url('/'), 'name' => $site, 'publisher' => ['@id' => url('/').'#org'],
                'potentialAction' => ['@type' => 'SearchAction', 'target' => route('blog.index').'?q={search_term_string}', 'query-input' => 'required name=search_term_string']],
            ...$schema,
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-pt-20">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $desc }}">
    <link rel="canonical" href="{{ $canon }}">
    <meta name="robots" content="{{ $noindex ? 'noindex, follow' : 'index, follow, max-image-preview:large' }}">
    <meta name="theme-color" content="#2563eb">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="alternate" type="application/rss+xml" title="{{ $site }} RSS" href="{{ route('feed') }}">

    <meta property="og:site_name" content="{{ $site }}">
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:title" content="{{ $title ?: $fullTitle }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta property="og:url" content="{{ $canon }}">
    <meta property="og:image" content="{{ $img }}">
    @if ($published)<meta property="article:published_time" content="{{ $published }}">@endif
    @if ($modified)<meta property="article:modified_time" content="{{ $modified }}">@endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?: $fullTitle }}">
    <meta name="twitter:description" content="{{ $desc }}">
    <meta name="twitter:image" content="{{ $img }}">

    <script type="application/ld+json">{!! json_encode($baseSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

    <script>
        (function () {
            try {
                var t = localStorage.getItem('theme');
                if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark');
            } catch (e) {}
        })();
    </script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col" x-data="{ menu: false, search: false }" @keydown.escape.window="menu = false; search = false">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-brand-600 focus:px-4 focus:py-2 focus:text-white">Skip to content</a>

    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/85 backdrop-blur dark:border-slate-800 dark:bg-ink/85">
        <div class="container-x flex h-16 items-center justify-between gap-4">
            <a href="{{ route('home') }}" aria-label="{{ $site }} home"><x-logo /></a>

            <nav class="hidden items-center gap-1 md:flex" aria-label="Main">
                @foreach ($nav as [$label, $url, $active])
                    <a href="{{ $url }}" @if ($active) aria-current="page" @endif
                       class="rounded-lg px-3 py-2 text-sm font-medium transition {{ $active ? 'bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-accent-400' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-1" x-data="theme">
                <button type="button" @click="search = !search; $nextTick(() => $refs.q && $refs.q.focus())" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800" aria-label="Search">
                    <x-ico name="search" />
                </button>
                <button type="button" @click="toggle()" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800" aria-label="Toggle dark mode">
                    <x-ico name="moon" x-show="!dark" /><x-ico name="sun" x-show="dark" x-cloak />
                </button>
                <button type="button" @click="menu = !menu" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 md:hidden dark:text-slate-300 dark:hover:bg-slate-800" :aria-expanded="menu" aria-label="Menu">
                    <x-ico name="menu" x-show="!menu" /><x-ico name="x" x-show="menu" x-cloak />
                </button>
            </div>
        </div>

        <div x-show="search" x-cloak x-transition class="border-t border-slate-200 dark:border-slate-800">
            <form action="{{ route('blog.index') }}" method="GET" role="search" class="container-x flex gap-2 py-3">
                <input x-ref="q" type="search" name="q" placeholder="Search articles…" class="input" aria-label="Search articles">
                <button class="btn-primary" type="submit">Search</button>
            </form>
        </div>

        <nav x-show="menu" x-cloak x-transition class="border-t border-slate-200 md:hidden dark:border-slate-800" aria-label="Mobile">
            <div class="container-x flex flex-col py-2">
                @foreach ($nav as [$label, $url, $active])
                    <a href="{{ $url }}" class="rounded-lg px-3 py-3 text-sm font-medium {{ $active ? 'text-brand-600 dark:text-accent-400' : 'text-slate-700 dark:text-slate-200' }}">{{ $label }}</a>
                @endforeach
            </div>
        </nav>
    </header>

    <main id="main" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="mt-20 border-t border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-950">
        <div class="container-x grid gap-10 py-14 md:grid-cols-12">
            <div class="md:col-span-5">
                <x-logo :tagline="true" />
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ setting('site_description') }}</p>
                <div class="mt-5 flex gap-2">
                    {{-- Social links hidden for now; restore this loop to show them again. --}}
                    <a href="{{ route('feed') }}" aria-label="RSS feed" class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-300 text-slate-600 transition hover:border-brand-500 hover:text-brand-600 dark:border-slate-700 dark:text-slate-300"><x-ico name="rss" class="h-4 w-4" /></a>
                </div>
            </div>

            <div class="md:col-span-3">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Explore</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    @foreach ($nav as [$label, $url])
                        <li><a href="{{ $url }}" class="text-slate-600 hover:text-brand-600 dark:text-slate-400 dark:hover:text-accent-400">{{ $label }}</a></li>
                    @endforeach
                    <li><a href="{{ route('privacy') }}" class="text-slate-600 hover:text-brand-600 dark:text-slate-400 dark:hover:text-accent-400">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="text-slate-600 hover:text-brand-600 dark:text-slate-400 dark:hover:text-accent-400">Terms</a></li>
                </ul>
            </div>

            <div class="md:col-span-4">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Weekly tech newsletter</h2>
                <p class="mt-4 text-sm text-slate-600 dark:text-slate-400">Fresh articles in your inbox. No spam, unsubscribe anytime.</p>
                <x-newsletter-form id="footer-news" class="mt-4" />
            </div>
        </div>
        <div class="border-t border-slate-200 py-5 dark:border-slate-800">
            <div class="container-x flex flex-col items-center justify-between gap-2 text-xs text-slate-500 sm:flex-row dark:text-slate-500">
                <p>&copy; {{ date('Y') }} {{ $site }}. All rights reserved.</p>
                <p>{{ setting('tagline') }}</p>
            </div>
        </div>
    </footer>
</body>
</html>
