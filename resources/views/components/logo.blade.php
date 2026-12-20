@props(['tagline' => false])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <svg viewBox="0 0 64 64" class="h-9 w-9 shrink-0" aria-hidden="true">
        <defs>
            <linearGradient id="lg-{{ $tagline ? 'f' : 'h' }}" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#22d3ee"/><stop offset="1" stop-color="#2563eb"/>
            </linearGradient>
        </defs>
        <path d="M32 4 56 18v28L32 60 8 46V18z" fill="url(#lg-{{ $tagline ? 'f' : 'h' }})"/>
        <path fill-rule="evenodd" d="M32 17 46 47h-6.5l-2.4-5.5H26.9L24.5 47H18zM29 36h6l-3-7.2z" fill="#fff"/>
    </svg>
    <span class="flex flex-col leading-none">
        <span class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">Acme<span class="text-brand-600 dark:text-accent-400">Tech</span></span>
        @if ($tagline)
            <span class="mt-1 text-[11px] font-medium text-slate-500 dark:text-slate-400">{{ setting('tagline', 'Your digital future, simplified.') }}</span>
        @endif
    </span>
</span>
