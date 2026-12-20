<x-layouts.app>
    {{-- Hero --}}
    <section class="relative isolate overflow-hidden border-b border-slate-200 dark:border-slate-800">
        <div class="hero-grid absolute inset-0 -z-10"></div>
        <div class="absolute -top-32 left-1/2 -z-10 h-72 w-[40rem] -translate-x-1/2 rounded-full bg-brand-500/20 blur-3xl dark:bg-brand-500/25"></div>
        <div class="container-x py-16 text-center sm:py-24">
            <span class="chip bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-accent-400"><x-ico name="flame" class="mr-1 h-3.5 w-3.5" /> Tech news · Programming · Web</span>
            <h1 class="mx-auto mt-5 max-w-3xl text-4xl font-extrabold tracking-tight text-slate-900 sm:text-6xl dark:text-white">
                Tech stories that <span class="bg-gradient-to-r from-brand-600 to-accent-500 bg-clip-text text-transparent">illuminate</span> the way forward
            </h1>
            <p class="mx-auto mt-5 max-w-2xl text-lg text-slate-600 dark:text-slate-400">
                Clear, practical articles on tech news, programming and the modern web — from the team at Acme Tech.
            </p>
            <form action="{{ route('blog.index') }}" method="GET" role="search" class="mx-auto mt-8 flex max-w-xl gap-2">
                <label for="hero-q" class="sr-only">Search articles</label>
                <input id="hero-q" type="search" name="q" placeholder="Search Laravel, AI, security…" class="input !py-3">
                <button class="btn-primary !py-3" type="submit"><x-ico name="search" class="h-4 w-4" /> Search</button>
            </form>
            <div class="mx-auto mt-6 flex max-w-2xl flex-wrap justify-center gap-2">
                @foreach ($categories as $c)
                    <a href="{{ route('category.show', $c) }}" class="chip {{ $c->theme()['chip'] }} hover:opacity-80">{{ $c->name }}</a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured --}}
    @if ($featured->isNotEmpty())
        <section class="container-x pt-14" aria-labelledby="featured-h">
            <div class="mb-6 flex items-end justify-between">
                <h2 id="featured-h" class="section-title flex items-center gap-2"><x-ico name="star" class="h-6 w-6 text-amber-500" /> Featured</h2>
                <a href="{{ route('blog.index') }}" class="hidden text-sm font-semibold text-brand-600 hover:underline sm:block dark:text-accent-400">All articles →</a>
            </div>
            @php($lead = $featured->first())
            <div class="grid gap-6 lg:grid-cols-5">
                <article class="card card-hover group overflow-hidden lg:col-span-3">
                    <a href="{{ route('blog.show', $lead) }}" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
                        <x-post-cover :post="$lead" :eager="true" class="transition duration-500 group-hover:scale-105" />
                    </a>
                    <div class="p-6">
                        <a href="{{ route('category.show', $lead->category) }}" class="chip {{ $lead->category->theme()['chip'] }}">{{ $lead->category->name }}</a>
                        <h3 class="mt-3 text-2xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-3xl dark:text-white">
                            <a href="{{ route('blog.show', $lead) }}" class="hover:text-brand-600 dark:hover:text-accent-400">{{ $lead->title }}</a>
                        </h3>
                        <p class="mt-3 text-slate-600 dark:text-slate-400">{{ $lead->excerpt }}</p>
                        <div class="mt-4 flex items-center gap-4 text-xs text-slate-500">
                            <time datetime="{{ $lead->published_at->toIso8601String() }}">{{ $lead->published_at->format('M j, Y') }}</time>
                            <span class="inline-flex items-center gap-1"><x-ico name="clock" class="h-3.5 w-3.5" />{{ $lead->reading_time }} min read</span>
                        </div>
                    </div>
                </article>
                <div class="grid gap-6 lg:col-span-2">
                    @foreach ($featured->skip(1) as $post)
                        <x-post-card :post="$post" :compact="true" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Latest + Trending --}}
    <section class="container-x pt-16">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-8" aria-labelledby="latest-h">
                <div class="mb-6 flex items-end justify-between">
                    <h2 id="latest-h" class="section-title">Latest articles</h2>
                    <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-brand-600 hover:underline dark:text-accent-400">View all →</a>
                </div>
                <div class="grid gap-6 sm:grid-cols-2">
                    @foreach ($latest as $post)
                        <x-post-card :post="$post" />
                    @endforeach
                </div>
                <div class="mt-8 text-center">
                    <a href="{{ route('blog.index') }}" class="btn-ghost">Browse all articles <x-ico name="arrow-right" class="h-4 w-4" /></a>
                </div>
            </div>

            <aside class="space-y-8 lg:col-span-4" aria-label="Sidebar">
                <section class="card p-6" aria-labelledby="trending-h">
                    <h2 id="trending-h" class="flex items-center gap-2 text-lg font-bold text-slate-900 dark:text-white"><x-ico name="flame" class="h-5 w-5 text-rose-500" /> Trending now</h2>
                    <ol class="mt-5 space-y-5">
                        @foreach ($trending as $i => $post)
                            <li class="flex gap-4">
                                <span class="font-mono text-3xl font-bold leading-none text-slate-300 dark:text-slate-700">{{ $i + 1 }}</span>
                                <div class="min-w-0">
                                    <a href="{{ route('blog.show', $post) }}" class="font-semibold leading-snug text-slate-900 hover:text-brand-600 dark:text-slate-100 dark:hover:text-accent-400">{{ $post->title }}</a>
                                    <p class="mt-1 flex items-center gap-3 text-xs text-slate-500">
                                        <span>{{ $post->category->name }}</span>
                                        <span class="inline-flex items-center gap-1"><x-ico name="eye" class="h-3.5 w-3.5" />{{ number_format($post->view_count) }}</span>
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>

                <section class="rounded-2xl bg-gradient-to-br from-brand-600 to-accent-500 p-6 text-white">
                    <h2 class="text-lg font-bold">Get the weekly digest</h2>
                    <p class="mt-2 text-sm text-white/85">The best tech stories and tutorials, straight to your inbox.</p>
                    <x-newsletter-form id="side-news" class="mt-4 [&_.input]:border-transparent [&_.btn-primary]:bg-slate-900 [&_.btn-primary:hover]:bg-slate-800 [&_p]:!text-white" />
                </section>
            </aside>
        </div>
    </section>

    {{-- Categories --}}
    <section class="container-x pt-16" aria-labelledby="cats-h">
        <h2 id="cats-h" class="section-title">Explore by topic</h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($categories as $c)
                <a href="{{ route('category.show', $c) }}" class="card card-hover relative flex items-start gap-4 overflow-hidden p-5">
                    <span class="mt-0.5 h-10 w-10 shrink-0 rounded-xl" style="background: linear-gradient(135deg, {{ $c->theme()['from'] }}, {{ $c->theme()['to'] }});"></span>
                    <span>
                        <span class="block font-bold text-slate-900 dark:text-white">{{ $c->name }}</span>
                        <span class="mt-1 block text-sm text-slate-600 dark:text-slate-400">{{ Str::limit($c->description, 70) }}</span>
                        <span class="mt-2 block text-xs font-medium text-slate-500">{{ $c->posts_count }} {{ Str::plural('article', $c->posts_count) }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Contact CTA --}}
    <section class="container-x pt-16">
        <div class="relative overflow-hidden rounded-3xl bg-slate-900 px-6 py-12 text-center sm:px-12 dark:border dark:border-slate-800">
            <div class="hero-grid absolute inset-0 opacity-40"></div>
            <div class="relative">
                <h2 class="text-2xl font-extrabold text-white sm:text-3xl">Have a question or a topic to suggest?</h2>
                <p class="mx-auto mt-3 max-w-2xl text-slate-300">We'd love to hear from you. Send us a message and we'll get back to you.</p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('about') }}#contact" class="btn-primary">Contact us</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
