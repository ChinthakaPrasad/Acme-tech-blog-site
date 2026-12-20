@props(['id' => 'newsletter'])
<form action="{{ route('newsletter.subscribe') }}" method="POST" {{ $attributes->merge(['class' => 'w-full']) }}>
    @csrf
    <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
    <div class="flex flex-col gap-2 sm:flex-row">
        <label for="{{ $id }}-email" class="sr-only">Email address</label>
        <input id="{{ $id }}-email" type="email" name="email" required maxlength="120" placeholder="you@example.com" value="{{ old('email') }}" class="input flex-1">
        <button type="submit" class="btn-primary whitespace-nowrap">Subscribe <x-ico name="send" class="h-4 w-4" /></button>
    </div>
    @if (isset($errors) && $errors->has('email'))<p class="mt-2 text-sm text-rose-500">{{ $errors->first('email') }}</p>@endif
    @if (session('newsletter_status'))
        <p class="mt-2 text-sm font-medium text-emerald-600 dark:text-emerald-400" role="status">{{ session('newsletter_status') }}</p>
    @endif
</form>
