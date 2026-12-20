@php
    $url = route('blog.show', $post);
    $img = $post->cover_image ? asset('storage/'.$post->cover_image) : asset('images/og-default.png');
    $authorName = $post->author?->name ?? setting('site_name', 'Acme Tech');
    $schema = [
        [
            '@type' => 'BlogPosting', 'headline' => $post->title, 'description' => $post->meta_description ?: $post->excerpt,
            'image' => [$img], 'datePublished' => $post->published_at->toIso8601String(), 'dateModified' => $post->updated_at->toIso8601String(),
            'author' => ['@type' => 'Person', 'name' => $authorName], 'publisher' => ['@id' => url('/').'#org'],
            'mainEntityOfPage' => $url, 'articleSection' => $post->category->name,
            'keywords' => $post->tags->pluck('name')->implode(', '), 'wordCount' => str_word_count(strip_tags($post->body)),
        ],
        [
            '@type' => 'BreadcrumbList', 'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $post->category->name, 'item' => route('category.show', $post->category)],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => $url],
            ],
        ],
    ];
@endphp
<x-layouts.app :title="$post->meta_title ?: $post->title" :description="$post->meta_description ?: $post->excerpt" :image="$img"
    :canonical="$post->canonical_url ?: $url" type="article" :noindex="$post->noindex" :schema="$schema"
    :published="$post->published_at->toIso8601String()" :modified="$post->updated_at->toIso8601String()">

    {{-- reading progress --}}
    <div x-data="{ p: 0 }" @scroll.window.passive="p = Math.min(100, Math.max(0, (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100))"
         class="fixed inset-x-0 top-16 z-30 h-0.5" aria-hidden="true">
        <div class="h-full bg-gradient-to-r from-brand-500 to-accent-400" :style="`width:${p}%`"></div>
    </div>

    <article class="container-x pt-10" itemscope itemtype="https://schema.org/BlogPosting">
        <header class="mx-auto max-w-3xl">
            <nav aria-label="Breadcrumb" class="text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-brand-600">Home</a> <span class="mx-1">/</span>
                <a href="{{ route('category.show', $post->category) }}" class="hover:text-brand-600">{{ $post->category->name }}</a>
            </nav>
            <a href="{{ route('category.show', $post->category) }}" class="chip {{ $post->category->theme()['chip'] }} mt-5">{{ $post->category->name }}</a>
            <h1 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-5xl dark:text-white" itemprop="headline">{{ $post->title }}</h1>
            <p class="mt-4 text-lg text-slate-600 dark:text-slate-400">{{ $post->excerpt }}</p>
            <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-slate-500">
                <span class="flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">{{ mb_substr($authorName, 0, 1) }}</span>
                    <span class="font-medium text-slate-700 dark:text-slate-200">{{ $authorName }}</span>
                </span>
                <time datetime="{{ $post->published_at->toIso8601String() }}" class="inline-flex items-center gap-1" itemprop="datePublished"><x-ico name="calendar" class="h-4 w-4" />{{ $post->published_at->format('F j, Y') }}</time>
                <span class="inline-flex items-center gap-1"><x-ico name="clock" class="h-4 w-4" />{{ $post->reading_time }} min read</span>
                <span class="inline-flex items-center gap-1"><x-ico name="eye" class="h-4 w-4" />{{ number_format($post->view_count) }} views</span>
            </div>
        </header>

        <div class="mx-auto mt-8 max-w-4xl overflow-hidden rounded-2xl">
            <x-post-cover :post="$post" :eager="true" ratio="aspect-[2/1]" />
        </div>

        <div class="mx-auto mt-10 grid max-w-5xl gap-10 lg:grid-cols-[1fr_16rem]">
            <div class="min-w-0">
                <div class="prose prose-slate max-w-none prose-headings:scroll-mt-24 prose-headings:tracking-tight prose-a:text-brand-600 dark:prose-invert dark:prose-a:text-accent-400 lg:prose-lg" itemprop="articleBody">
                    {!! $body !!}
                </div>

                @if ($post->tags->isNotEmpty())
                    <div class="mt-8 flex flex-wrap gap-2 border-t border-slate-200 pt-6 dark:border-slate-800">
                        @foreach ($post->tags as $tag)
                            <a href="{{ route('tag.show', $tag) }}" class="chip bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300">#{{ $tag->name }}</a>
                        @endforeach
                    </div>
                @endif

                {{-- share --}}
                <div class="mt-6 flex flex-wrap items-center gap-2" x-data="{ copied: false }">
                    <span class="mr-1 text-sm font-semibold text-slate-700 dark:text-slate-200">Share:</span>
                    @foreach ([
                        ['X', 'https://twitter.com/intent/tweet?text='.urlencode($post->title).'&url='.urlencode($url)],
                        ['LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url='.urlencode($url)],
                        ['Facebook', 'https://www.facebook.com/sharer/sharer.php?u='.urlencode($url)],
                        ['WhatsApp', 'https://wa.me/?text='.urlencode($post->title.' '.$url)],
                    ] as [$n, $href])
                        <a href="{{ $href }}" target="_blank" rel="noopener noreferrer" class="btn-ghost !px-3 !py-1.5 !text-xs">{{ $n }}</a>
                    @endforeach
                    <button type="button" class="btn-ghost !px-3 !py-1.5 !text-xs" @click="navigator.clipboard.writeText('{{ $url }}'); copied = true; setTimeout(() => copied = false, 2000)">
                        <x-ico name="link" class="h-3.5 w-3.5" /><span x-text="copied ? 'Copied!' : 'Copy link'">Copy link</span>
                    </button>
                </div>

                {{-- author --}}
                <div class="card mt-10 flex items-start gap-4 p-6">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-brand-600 to-accent-500 text-lg font-bold text-white">{{ mb_substr($authorName, 0, 1) }}</span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Written by</p>
                        <p class="font-bold text-slate-900 dark:text-white">{{ $authorName }}</p>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">The Acme Tech team writes about tech news, programming and the web — and builds websites, apps and digital growth for SMEs.</p>
                    </div>
                </div>

                {{-- comments --}}
                <section id="comments" class="mt-12" aria-labelledby="comments-h">
                    <h2 id="comments-h" class="flex items-center gap-2 text-2xl font-bold text-slate-900 dark:text-white"><x-ico name="chat" class="h-6 w-6" /> Comments ({{ $post->approvedComments->count() }})</h2>

                    @if (session('comment_status'))
                        <p class="mt-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300" role="status">{{ session('comment_status') }}</p>
                    @endif

                    <ul class="mt-6 space-y-5">
                        @forelse ($post->approvedComments as $comment)
                            <li class="card flex gap-4 p-5">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-200 text-sm font-bold text-slate-700 dark:bg-slate-700 dark:text-slate-200">{{ mb_strtoupper(mb_substr($comment->name, 0, 1)) }}</span>
                                <div class="min-w-0">
                                    <p class="text-sm"><span class="font-semibold text-slate-900 dark:text-white">{{ $comment->name }}</span> <span class="text-slate-500">· {{ $comment->created_at->diffForHumans() }}</span></p>
                                    <p class="mt-1 whitespace-pre-line break-words text-sm text-slate-700 dark:text-slate-300">{{ $comment->body }}</p>
                                </div>
                            </li>
                        @empty
                            <li class="text-sm text-slate-500">Be the first to share your thoughts.</li>
                        @endforelse
                    </ul>

                    @if ($post->comments_enabled)
                        <form action="{{ route('blog.comment', $post) }}" method="POST" class="card mt-8 space-y-4 p-6">
                            @csrf
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Leave a comment</h3>
                            <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="c-name" class="mb-1 block text-sm font-medium">Name</label>
                                    <input id="c-name" name="name" value="{{ old('name') }}" required maxlength="80" class="input">
                                    @error('name')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="c-email" class="mb-1 block text-sm font-medium">Email <span class="font-normal text-slate-500">(not published)</span></label>
                                    <input id="c-email" type="email" name="email" value="{{ old('email') }}" required maxlength="120" class="input">
                                    @error('email')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                                </div>
                            </div>
                            <div>
                                <label for="c-body" class="mb-1 block text-sm font-medium">Comment</label>
                                <textarea id="c-body" name="body" rows="4" required maxlength="2000" class="input">{{ old('body') }}</textarea>
                                @error('body')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                            </div>
                            <button class="btn-primary" type="submit">Post comment</button>
                            <p class="text-xs text-slate-500">Comments are moderated before they appear.</p>
                        </form>
                    @endif
                </section>
            </div>

            {{-- sidebar: TOC --}}
            <aside class="hidden lg:block" aria-label="Table of contents">
                @if (count($toc) > 1)
                    <div class="sticky top-24">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">On this page</p>
                        <ul class="mt-3 space-y-2 border-l border-slate-200 text-sm dark:border-slate-800">
                            @foreach ($toc as $item)
                                <li><a href="#{{ $item['id'] }}" class="-ml-px block border-l border-transparent py-0.5 text-slate-600 hover:border-brand-500 hover:text-brand-600 dark:text-slate-400 dark:hover:text-accent-400 {{ $item['level'] === 3 ? 'pl-7' : 'pl-4' }}">{{ $item['text'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="container-x pt-16" aria-labelledby="related-h">
            <h2 id="related-h" class="section-title">Keep reading</h2>
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related as $r)
                    <x-post-card :post="$r" />
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.app>
