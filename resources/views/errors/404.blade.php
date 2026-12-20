<x-layouts.app title="Page not found" :noindex="true">
    <div class="container-x py-24 text-center">
        <p class="font-mono text-7xl font-extrabold text-brand-600 dark:text-accent-400">404</p>
        <h1 class="mt-4 text-3xl font-extrabold text-slate-900 dark:text-white">Page not found</h1>
        <p class="mt-3 text-slate-600 dark:text-slate-400">The page you are looking for does not exist or has moved.</p>
        <form action="{{ route('blog.index') }}" method="GET" class="mx-auto mt-6 flex max-w-md gap-2">
            <input type="search" name="q" placeholder="Search articles…" class="input" aria-label="Search articles">
            <button class="btn-primary">Search</button>
        </form>
        <a href="{{ route('home') }}" class="mt-6 inline-block text-sm font-semibold text-brand-600 hover:underline dark:text-accent-400">← Back to home</a>
    </div>
</x-layouts.app>
