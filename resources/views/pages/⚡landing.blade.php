<?php

use Illuminate\View\View;
use Livewire\Component;

new class extends Component
{
    public function rendering(View $view): void
    {
        // Set here because an attribute cannot be translated.
        $view->title(__('home.title'));
    }

    public function products(): array
    {
        return [
            [
                'name' => 'Basalt Server',
                ...__('home.products.server'),
                'route' => 'projects.server',
                'repo' => 'basalt.repos.server',
            ],
            [
                'name' => 'Basalt Proxy',
                ...__('home.products.proxy'),
                'route' => 'projects.proxy',
                'repo' => 'basalt.repos.proxy',
            ],
        ];
    }
};
?>

<div>
    <section class="px-4">
        <div class="mx-auto grid max-w-6xl items-center gap-12 pt-10 pb-20 md:pt-16 lg:grid-cols-2 lg:gap-14 lg:pb-24">
            <div class="min-w-0">
                <span class="pill">{{ __('home.hero.pill') }}</span>

                <h1 class="text-crystal mt-8 text-[clamp(2.4rem,5.6vw,4.2rem)] leading-[1.04] font-semibold tracking-[-.035em]">
                    {{ __('home.hero.title_first') }}<br>{!! strtr(e(__('home.hero.title_second')), [':highlight' => '<span class="text-crimson">'.e(__('home.hero.title_highlight')).'</span>']) !!}
                </h1>

                <p class="mt-7 max-w-xl text-[clamp(1rem,2.1vw,1.18rem)] leading-relaxed text-soft">
                    {{ __('home.hero.body') }}
                </p>

                <div class="mt-10 flex flex-wrap items-center gap-3">
                    <a href="{{ route('projects') }}" wire:navigate class="btn btn-primary">
                        {{ __('home.download') }}
                        <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 2v9M4.5 7.5 8 11l3.5-3.5M3 13.5h10"/>
                        </svg>
                    </a>
                    <a href="{{ route('docs') }}" wire:navigate class="btn btn-ghost">{{ __('home.read_docs') }}</a>
                </div>

                <div class="max-w-xl [&>div]:mt-8">
                    <x-early-development product="Basalt" />
                </div>
            </div>

            <div class="min-w-0">
                <x-terminal title="Basalt Server">
# {{ __('home.terminal.verify') }}
sha256sum --check --ignore-missing SHA256SUMS

# {{ __('home.terminal.start') }}
chmod +x BasaltServer-*
./BasaltServer-&lt;version&gt;-Linux-x64
                </x-terminal>
            </div>
        </div>
    </section>

    <section class="px-4">
        <div class="mx-auto max-w-6xl">
            <dl class="grid w-full grid-cols-2 gap-px overflow-hidden rounded-2xl border border-line bg-line sm:grid-cols-4">
                @foreach ([
                    ['Minecraft', config('basalt.minecraft.current'), __('home.stats.minecraft_note'), 'text-crimson'],
                    ['Cross-play', __('home.stats.crossplay_value'), __('home.stats.crossplay_note'), 'text-warped'],
                    [__('home.stats.platforms'), count(config('basalt.platforms')), 'macOS, Linux, Windows, Android, FreeBSD', 'text-ink'],
                    [__('home.stats.license'), 'GPL-3.0', __('home.stats.license_note'), 'text-ink'],
                ] as [$label, $value, $note, $tone])
                    <div class="bg-surface px-5 py-6">
                        <dt class="text-[.68rem] font-medium tracking-[.18em] text-muted uppercase">{{ $label }}</dt>
                        <dd class="mt-2 text-2xl font-semibold tracking-tight {{ $tone }}">{{ $value }}</dd>
                        <dd class="mt-1 text-xs text-muted">{{ $note }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section class="px-4 py-20">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <span class="pill">{{ __('home.projects.pill') }}</span>
                <h2 class="text-crystal mt-6 text-[clamp(1.9rem,4vw,2.9rem)] leading-tight font-semibold tracking-[-.025em]">
                    {!! strtr(e(__('home.projects.title')), [':server' => '<span class="text-crimson">'.e(__('home.projects.title_server')).'</span>', ':proxy' => '<span class="text-warped">'.e(__('home.projects.title_proxy')).'</span>']) !!}
                </h2>
                <p class="mt-5 text-lg leading-relaxed text-soft">
                    {!! strtr(e(__('home.projects.intro')), [':wire' => '<a href="'.e(config('basalt.repos.wire')).'" target="_blank" rel="noopener noreferrer" class="text-ink underline decoration-line-strong underline-offset-4 transition-colors hover:decoration-soft">Wire</a>']) !!}
                </p>
            </div>

            <div class="mt-14 grid gap-5 lg:grid-cols-2">
                @foreach ($this->products() as $index => $product)
                    @php
                        $proxy = $index === 1;
                    @endphp
                    <article class="glass card flex flex-col overflow-hidden p-8 md:p-10">
                        <span class="absolute inset-x-0 top-0 h-0.5 {{ $proxy ? 'bg-warped' : 'bg-crimson' }}" aria-hidden="true"></span>
                        <h3 class="text-2xl font-semibold tracking-tight text-ink">{{ $product['name'] }}</h3>
                        <p class="mt-1.5 text-sm text-muted">{{ $product['tagline'] }}</p>
                        <p class="mt-5 leading-relaxed text-soft">{{ $product['body'] }}</p>

                        <ul class="mt-7 space-y-3 text-sm text-soft">
                            @foreach ($product['points'] as $point)
                                <li class="flex gap-3">
                                    <x-icon.check class="mt-0.5 shrink-0 {{ $proxy ? 'text-warped' : 'text-crimson' }}" />
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-auto flex flex-wrap gap-3 pt-9">
                            <a href="{{ route($product['route']) }}" wire:navigate class="btn {{ $proxy ? 'btn-warped' : 'btn-primary' }} py-2.5 text-sm">{{ __('home.projects.get', ['name' => $product['name']]) }}</a>
                            <a href="{{ config($product['repo']) }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost py-2.5 text-sm">{{ __('home.projects.source') }}</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="px-4 py-20">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <span class="pill">{{ __('home.features.pill') }}</span>
                <h2 class="text-crystal mt-6 text-[clamp(1.9rem,4vw,2.9rem)] leading-tight font-semibold tracking-[-.025em]">
                    {!! strtr(e(__('home.features.title')), [':highlight' => '<span class="text-crimson">'.e(__('home.features.title_highlight')).'</span>']) !!}
                </h2>
                <p class="mt-5 text-lg leading-relaxed text-soft">
                    {{ __('home.features.intro') }}
                </p>
            </div>

            <div class="mt-14 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @php
                    // Icon by feature; the text lives in the language files.
                    $icons = [
                        'plugins' => '<path d="M8 6 3 12l5 6M16 6l5 6-5 6M14 4l-4 16"/>',
                        'editions' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>',
                        'parity' => '<path d="m5 12 4.5 4.5L19 7"/><path d="M5 20h14"/>',
                        'gc' => '<path d="M4 12h3l2-6 4 12 2-6h5"/>',
                        'bukkit' => '<path d="M12 3 3 8v8l9 5 9-5V8l-9-5Z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
                        'binary' => '<path d="M6 3h9l3 3v15H6z"/><path d="M14 3v4h4"/>',
                    ];
                @endphp

                @foreach ($icons as $key => $icon)
                    @php $feature = __('home.features.items.'.$key, ['bedrock' => config('basalt.minecraft.bedrock')]); @endphp
                    <article class="glass card p-7">
                        <span @class([
                            'mb-5 inline-flex size-10 items-center justify-center rounded-lg',
                            'bg-[#3a2229] text-crimson' => $loop->odd,
                            'bg-[#1c3739] text-warped' => $loop->even,
                        ]) aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg>
                        </span>
                        {{-- The marker is inline so it follows the last word when the title wraps. --}}
                        <h3 class="text-lg font-semibold tracking-tight text-ink">{{ $feature['title'] }}@isset($feature['info'])<x-info class="ml-2" :label="__('home.features.details', ['title' => $feature['title']])">{{ $feature['info'] }}</x-info>@endisset</h3>
                        <p class="mt-3 text-sm leading-relaxed text-soft">{{ $feature['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="px-4 py-20">
        <div class="mx-auto max-w-6xl">
            <div class="grid items-center gap-12 lg:grid-cols-2">
                <div class="min-w-0">
                    <span class="pill">{{ __('layout.nav.plugins') }}</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.7rem,3.4vw,2.5rem)] leading-tight font-semibold tracking-[-.025em]">
                        {!! strtr(e(__('home.plugins.title')), [':highlight' => '<span class="text-warped">'.e(__('home.plugins.title_highlight')).'</span>']) !!}
                    </h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('home.plugins.body') }}
                    </p>
                    <p class="mt-4 leading-relaxed text-soft">
                        {{ __('home.plugins.text') }}
                    </p>
                    <a href="{{ route('docs') }}" wire:navigate class="btn btn-ghost mt-8 py-2.5 text-sm">{{ __('home.plugins.docs') }}</a>
                </div>

                <div class="min-w-0">
                    <x-code lang="cpp" file="main.cpp">

namespace bs = basalt::server;

static void on_join(bs::core::Ctx ctx) {
    const auto player = bs::events::event_player(ctx);
    bs::players::send(player, "<gradient:aqua:green>Welcome!</gradient>");
}

void plugin_init() {
    bs::events::on("player.join", bs::core::kNormal, on_join);
}
                    </x-code>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-20">
        <div class="relative mx-auto max-w-4xl overflow-hidden rounded-2xl border border-line bg-surface px-6 py-14 text-center md:px-12">
            <span class="absolute inset-x-0 top-0 h-0.5 bg-gradient-to-r from-crimson to-warped" aria-hidden="true"></span>
            <h2 class="text-crystal text-[clamp(1.7rem,3.4vw,2.4rem)] leading-tight font-semibold tracking-[-.025em]">
                {!! strtr(e(__('home.open_source.title')), [':highlight' => '<span class="text-crimson">'.e(__('home.open_source.title_highlight')).'</span>']) !!}
            </h2>
            <p class="mx-auto mt-5 max-w-2xl leading-relaxed text-soft">
                {{ __('home.open_source.body') }}
            </p>
            <div class="mt-9 flex flex-wrap justify-center gap-3">
                <a href="{{ route('projects') }}" wire:navigate class="btn btn-primary">{{ __('home.download') }}</a>
                <a href="{{ config('basalt.github') }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost">
                    <x-icon.github />
                    {{ __('home.open_source.browse') }}
                </a>
            </div>
        </div>
    </section>
</div>
