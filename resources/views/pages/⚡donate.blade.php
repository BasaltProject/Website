<?php

use Illuminate\View\View;
use Livewire\Component;

new class extends Component
{
    public function rendering(View $view): void
    {
        $view->title(__('layout.donate'));
    }
};
?>

<div>
    <section class="px-4">
        <div class="mx-auto max-w-6xl pt-10 pb-16">
            <div class="grid gap-14 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)]">
                <div>
                    <h1 class="heading-page">
                        {{ __('donate.title') }}
                    </h1>
                    <p class="mt-6 text-lg leading-relaxed text-soft">
                        {{ __('donate.intro') }}
                    </p>

                </div>

                <div class="lg:sticky lg:top-24 lg:self-start">
                    <livewire:donate-amounts />
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 pb-16">
        <div class="mx-auto grid max-w-6xl gap-4 md:grid-cols-3">
            @foreach (__('donate.reasons') as $index => [$heading, $copy])
                <article class="glass card p-7">
                    <h2 class="font-semibold tracking-tight text-ink">{{ $heading }}</h2>
                    <p class="mt-3 text-sm leading-relaxed text-soft">{{ $copy }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-2">
                <div>
                    <h2 class="heading-section">{{ __('donate.other.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('donate.other.body') }}
                    </p>
                    <ul class="mt-7 space-y-3.5 text-sm text-soft">
                        @foreach (__('donate.other.points') as $point)
                            <li class="flex gap-3">
                                <x-icon.check class="mt-0.5 shrink-0 text-muted" />
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ config('basalt.github') }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost py-2.5 text-sm">
                            <x-icon.github />
                            {{ __('home.open_source.browse') }}
                        </a>
                        <a href="{{ route('docs') }}" wire:navigate class="btn btn-ghost py-2.5 text-sm">{{ __('layout.footer.documentation') }}</a>
                    </div>
                </div>

                <div>
                    <h2 class="heading-section">{{ __('donate.companies.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('donate.companies.body') }}
                    </p>
                    <p class="mt-4 leading-relaxed text-soft">
                        {{ __('donate.companies.note') }}
                    </p>
                    <a href="{{ config('basalt.donate.url') }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost mt-8 py-2.5 text-sm">
                        <x-icon.heart />
                        {{ __('donate.sponsor') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 pt-8 pb-20">
        <div class="mx-auto max-w-4xl">
            <div class="glass p-8 text-center md:p-14">
                <h2 class="heading-section">
                    {{ __('donate.thanks.title') }}
                </h2>
                <p class="mx-auto mt-5 max-w-xl leading-relaxed text-soft">
                    {{ __('donate.thanks.body') }}
                </p>
                <div class="mt-9 flex flex-wrap justify-center gap-3">
                    <a href="{{ config('basalt.donate.url') }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                        <x-icon.heart />
                        {{ __('layout.donate') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
