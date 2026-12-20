<x-layouts.app :title="$title" :noindex="true">
    <div class="container-x py-24 text-center">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-500/15"><x-ico name="check" class="h-7 w-7" /></span>
        <h1 class="mt-5 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $title }}</h1>
        <p class="mt-3 text-slate-600 dark:text-slate-400">{{ $message }}</p>
        <a href="{{ route('home') }}" class="btn-primary mt-6">Back to home</a>
    </div>
</x-layouts.app>
