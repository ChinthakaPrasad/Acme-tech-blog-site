@props(['post', 'compact' => false])
<article {{ $attributes->merge(['class' => 'card card-hover group flex h-full flex-col overflow-hidden']) }}>
    <a href="{{ route('blog.show', $post) }}" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
        <x-post-cover :post="$post" class="transition duration-500 group-hover:scale-105" />
    </a>
    <div class="flex flex-1 flex-col p-5">
        <a href="{{ route('category.show', $post->category) }}" class="chip {{ $post->category->theme()['chip'] }} self-start">{{ $post->category->name }}</a>
        <h3 class="mt-3 text-lg font-bold leading-snug tracking-tight text-slate-900 dark:text-white">
            <a href="{{ route('blog.show', $post) }}" class="hover:text-brand-600 dark:hover:text-accent-400">{{ $post->title }}</a>
        </h3>
        @unless ($compact)
            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $post->excerpt }}</p>
        @endunless
        <div class="mt-auto flex items-center gap-4 pt-4 text-xs text-slate-500 dark:text-slate-400">
            <time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->format('M j, Y') }}</time>
            <span class="inline-flex items-center gap-1"><x-ico name="clock" class="h-3.5 w-3.5" />{{ $post->reading_time }} min read</span>
        </div>
    </div>
</article>
