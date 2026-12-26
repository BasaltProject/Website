@props(['mobile' => false])

@php
    $locales = config('basalt.locales');
    $current = app()->getLocale();
@endphp

{{-- Plain links on purpose: wire:navigate would keep prefetched pages in the old language. --}}
@if ($mobile)
    <ul class="flex flex-wrap gap-x-6 px-3" aria-label="{{ __('layout.language') }}">
        @foreach ($locales as $code => $locale)
            <li>
                <a href="{{ route('language', $code) }}" rel="nofollow" lang="{{ $code }}" hreflang="{{ $code }}"
                   @if ($code === $current) aria-current="true" @endif
                   @class(['block py-3 text-base', 'text-ink' => $code === $current, 'text-soft' => $code !== $current])><span @class([
                       'inline-block border-b-2 pb-1 transition-colors duration-150',
                       'border-crimson' => $code === $current,
                       'border-transparent' => $code !== $current,
                   ])>{{ $locale['name'] }}</span></a>
            </li>
        @endforeach
    </ul>
@else
    <div class="relative hidden lg:block"
         x-data="{ languageOpen: false }"
         x-on:keydown.escape.window="languageOpen = false"
         x-on:click.outside="languageOpen = false"
         x-on:livewire:navigating.window="languageOpen = false">
        <button type="button" class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg px-2 text-soft transition-colors duration-150 hover:text-ink"
                aria-controls="language-menu" aria-expanded="false" x-bind:aria-expanded="languageOpen.toString()"
                x-on:click="languageOpen = ! languageOpen">
            <svg viewBox="0 0 16 16" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="8" r="6.25"/><path d="M1.75 8h12.5M8 1.75c-4 3.5-4 9 0 12.5 4-3.5 4-9 0-12.5"/></svg>
            <span class="sr-only">{{ __('layout.language') }}</span>
            <span class="text-xs font-semibold uppercase">{{ $current }}</span>
        </button>

        <ul id="language-menu" x-show="languageOpen" x-cloak
            class="absolute top-full right-0 z-50 mt-2 min-w-40 rounded-lg border border-line-strong bg-surface p-1">
            @foreach ($locales as $code => $locale)
                <li>
                    <a href="{{ route('language', $code) }}" rel="nofollow" lang="{{ $code }}" hreflang="{{ $code }}"
                       @if ($code === $current) aria-current="true" @endif
                       @class([
                           'flex items-center justify-between gap-4 rounded-md px-3 py-2 text-sm transition-colors duration-150 hover:bg-raised hover:text-ink',
                           'text-ink' => $code === $current,
                           'text-soft' => $code !== $current,
                       ])>
                        {{ $locale['name'] }}
                        @if ($code === $current)
                            <x-icon.check class="text-crimson" />
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endif
