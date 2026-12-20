@php
    $tag = $tag ?? null;
    $heading = $tag ? "#{$tag->name}" : ($category?->name ?? 'All articles');
    $pageTitle = $tag ? "Articles tagged {$tag->name}" : ($category ? ($category->meta_title ?: $category->name.' articles') : 'Blog — all articles');
    $desc = $category?->meta_description ?: ($category?->description ?: 'Browse all Acme Tech articles on tech news, programming, web development, AI, security and cloud.');
    $page = $posts->currentPage();
@endphp
<x-layouts.app :title="$pageTitle.($page > 1 ? ' — Page '.$page : '')" :description="$desc" :noindex="$q !== ''"
    :canonical="$q === '' ? ($page > 1 ? $posts->url($page) : $posts->url(1)) : null"
    :schema="[['@type' => 'CollectionPage', 'name' => $pageTitle, 'url' => url()->current(), 'isPartOf' => ['@id' => url('/').'#website']]]">

    <section class="border-b border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-950/50">
        <div class="container-x py-12">
            <nav aria-label="Breadcrumb" class="text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-brand-600">Home</a> <span class="mx-1">/</span>
                @if ($category || $tag)
                    <a href="{{ route('blog.index') }}" class="hover:text-brand-600">Blog</a> <span class="mx-1">/</span>
                    <span aria-current="page">{{ $heading }}</span>
                @else
                    <span aria-current="page">Blog</span>
                @endif
            </nav>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                @if ($q !== '') Results for “{{ $q }}” @else {{ $heading }} @endif
            </h1>
            @if ($category?->description && $q === '')
                <p class="mt-2 max-w-2xl text-slate-600 dark:text-slate-400">{{ $category->description }}</p>
            @endif

            <form action="{{ $category ? route('category.show', $category) : route('blog.index') }}" method="GET" role="search" class="mt-6 flex max-w-xl gap-2">
                <label for="blog-q" class="sr-only">Search articles</label>
                <input id="blog-q" type="search" name="q" value="{{ $q }}" placeholder="Search {{ $category ? 'in '.$category->name : 'all articles' }}…" class="input">
                <button class="btn-primary" type="submit"><x-ico name="search" class="h-4 w-4" /> Search</button>
            </form>

            <div class="mt-6 flex flex-wrap gap-2" aria-label="Filter by category">
                <a href="{{ route('blog.index', array_filter(['q' => $q])) }}" class="chip {{ ! $category ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:ring-brand-400 dark:bg-slate-900 dark:text-slate-300 dark:ring-slate-700' }}">All</a>
                @foreach ($categories as $c)
                    <a href="{{ route('category.show', [$c] + array_filter(['q' => $q])) }}"
                       class="chip {{ $category?->id === $c->id ? 'bg-brand-600 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:ring-brand-400 dark:bg-slate-900 dark:text-slate-300 dark:ring-slate-700' }}">{{ $c->name }}</a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="container-x py-12">
        @if ($posts->isEmpty())
            <div class="card mx-auto max-w-lg p-10 text-center">
                <x-ico name="search" class="mx-auto h-10 w-10 text-slate-400" />
                <h2 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">No articles found</h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Try a different keyword or browse another category.</p>
                <a href="{{ route('blog.index') }}" class="btn-primary mt-5">Clear filters</a>
            </div>
        @else
            <p class="mb-6 text-sm text-slate-500">{{ $posts->total() }} {{ Str::plural('article', $posts->total()) }}</p>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>
            <div class="mt-10">{{ $posts->links() }}</div>
        @endif
    </section>
</x-layouts.app>
