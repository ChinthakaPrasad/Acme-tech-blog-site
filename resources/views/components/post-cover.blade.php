@props(['post', 'ratio' => 'aspect-[16/9]', 'eager' => false])
@php
    $theme = $post->category->theme();
    $f = $theme['from'];
    $t = $theme['to'];
@endphp
@if ($post->cover_image)
    <img src="{{ asset('storage/'.$post->cover_image) }}" alt="{{ $post->cover_alt ?: $post->title }}" width="1200" height="675"
         @if ($eager) fetchpriority="high" @else loading="lazy" decoding="async" @endif
         {{ $attributes->merge(['class' => "$ratio w-full object-cover"]) }}>
@else
    <div role="img" aria-label="{{ $post->title }}" {{ $attributes->merge(['class' => "$ratio relative w-full overflow-hidden bg-slate-100 dark:bg-slate-900"]) }}>
        <svg viewBox="0 0 1200 675" preserveAspectRatio="xMidYMid slice" class="absolute inset-0 h-full w-full" aria-hidden="true" focusable="false">
            <rect width="1200" height="675" fill="#f1f5f9" />
            <circle cx="1060" cy="110" r="230" fill="{{ $f }}" opacity=".14" />
            <circle cx="130" cy="600" r="190" fill="{{ $t }}" opacity=".16" />
            @switch($post->category->slug)
                @case('web-development')
                    <rect x="330" y="150" width="540" height="360" rx="24" fill="#ffffff" />
                    <path d="M330 174 a24 24 0 0 1 24 -24 H846 a24 24 0 0 1 24 24 V206 H330 Z" fill="{{ $f }}" />
                    <circle cx="366" cy="178" r="9" fill="#ffffff" opacity=".85" />
                    <circle cx="396" cy="178" r="9" fill="#ffffff" opacity=".85" />
                    <circle cx="426" cy="178" r="9" fill="#ffffff" opacity=".85" />
                    <rect x="370" y="240" width="200" height="22" rx="11" fill="{{ $t }}" />
                    <rect x="370" y="280" width="380" height="14" rx="7" fill="#cbd5e1" />
                    <rect x="370" y="308" width="320" height="14" rx="7" fill="#cbd5e1" />
                    <rect x="370" y="336" width="420" height="14" rx="7" fill="#cbd5e1" />
                    <rect x="370" y="380" width="150" height="90" rx="14" fill="{{ $f }}" opacity=".85" />
                    <rect x="540" y="380" width="190" height="90" rx="14" fill="{{ $t }}" opacity=".5" />
                    @break
                @case('programming')
                    <rect x="300" y="170" width="600" height="340" rx="24" fill="#0f172a" />
                    <circle cx="340" cy="206" r="10" fill="#f43f5e" />
                    <circle cx="372" cy="206" r="10" fill="#f59e0b" />
                    <circle cx="404" cy="206" r="10" fill="#10b981" />
                    <path d="M480 300 L400 370 L480 440" fill="none" stroke="{{ $f }}" stroke-width="24" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M720 300 L800 370 L720 440" fill="none" stroke="{{ $t }}" stroke-width="24" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M625 275 L575 465" fill="none" stroke="#ffffff" stroke-width="18" stroke-linecap="round" opacity=".8" />
                    @break
                @case('ai-machine-learning')
                    <g stroke="{{ $f }}" stroke-width="6" opacity=".6">
                        <line x1="300" y1="250" x2="600" y2="180" />
                        <line x1="300" y1="250" x2="600" y2="340" />
                        <line x1="300" y1="430" x2="600" y2="340" />
                        <line x1="300" y1="430" x2="600" y2="500" />
                        <line x1="600" y1="180" x2="900" y2="300" />
                        <line x1="600" y1="340" x2="900" y2="300" />
                        <line x1="600" y1="340" x2="900" y2="430" />
                        <line x1="600" y1="500" x2="900" y2="430" />
                    </g>
                    <circle cx="300" cy="250" r="34" fill="{{ $f }}" />
                    <circle cx="300" cy="430" r="34" fill="{{ $f }}" />
                    <circle cx="600" cy="180" r="30" fill="{{ $t }}" />
                    <circle cx="600" cy="340" r="30" fill="{{ $t }}" />
                    <circle cx="600" cy="500" r="30" fill="{{ $t }}" />
                    <circle cx="900" cy="300" r="40" fill="#ffffff" stroke="{{ $f }}" stroke-width="8" />
                    <circle cx="900" cy="430" r="40" fill="#ffffff" stroke="{{ $f }}" stroke-width="8" />
                    @break
                @case('cybersecurity')
                    <path d="M600 150 L790 220 V370 C790 480 705 555 600 590 C495 555 410 480 410 370 V220 Z" fill="{{ $f }}" />
                    <path d="M600 190 L750 246 V370 C750 452 683 512 600 542 C517 512 450 452 450 370 V246 Z" fill="{{ $t }}" opacity=".35" />
                    <path d="M530 360 L585 415 L685 305" fill="none" stroke="#ffffff" stroke-width="30" stroke-linecap="round" stroke-linejoin="round" />
                    @break
                @case('cloud-devops')
                    <path d="M430 430 H800 A90 90 0 0 0 800 250 A130 130 0 0 0 560 230 A100 100 0 0 0 430 330 A80 80 0 0 0 430 430 Z" fill="{{ $f }}" />
                    <rect x="420" y="480" width="360" height="22" rx="11" fill="{{ $t }}" />
                    <rect x="420" y="514" width="300" height="22" rx="11" fill="{{ $t }}" opacity=".7" />
                    <rect x="420" y="548" width="240" height="22" rx="11" fill="{{ $t }}" opacity=".45" />
                    @break
                @case('tech-news')
                    <rect x="360" y="150" width="480" height="380" rx="18" fill="#ffffff" />
                    <rect x="400" y="190" width="180" height="150" rx="10" fill="{{ $f }}" />
                    <rect x="610" y="190" width="190" height="22" rx="11" fill="#cbd5e1" />
                    <rect x="610" y="230" width="190" height="14" rx="7" fill="#cbd5e1" />
                    <rect x="610" y="262" width="150" height="14" rx="7" fill="#cbd5e1" />
                    <rect x="400" y="370" width="400" height="14" rx="7" fill="#cbd5e1" />
                    <rect x="400" y="400" width="360" height="14" rx="7" fill="#cbd5e1" />
                    <rect x="400" y="430" width="400" height="14" rx="7" fill="#cbd5e1" />
                    <rect x="400" y="460" width="260" height="14" rx="7" fill="#cbd5e1" />
                    <circle cx="800" cy="150" r="34" fill="{{ $t }}" />
                    @break
                @default
                    <rect x="380" y="200" width="440" height="280" rx="24" fill="#ffffff" />
                    <circle cx="600" cy="337" r="90" fill="{{ $f }}" />
                    <circle cx="600" cy="337" r="40" fill="{{ $t }}" />
            @endswitch
        </svg>
    </div>
@endif
