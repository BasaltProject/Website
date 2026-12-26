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

    /**
     * Excerpt of a real timings report recorded on 2026-11-02. Measured data: never invent or adjust it.
     * Rows are [name, depth, seconds, share %, self share %, calls].
     */
    public function timings(): array
    {
        return [
            ['tick', 0, 71.8, 100.0, 1.7, 2069],
            ['region.world', 1, 70.1, 97.6, 0.2, 2069],
            ['world.Entity tick', 2, 33.4, 46.5, 1.1, 2069],
            ['entity.cod', 3, 6.5, 9.1, 9.1, 34213],
            ['entity.pufferfish', 3, 4.1, 5.7, 5.7, 5943],
            ['entity.creeper', 3, 4.0, 5.5, 5.5, 41399],
            ['tick.tasks', 2, 13.7, 19.1, 19.1, 2069],
            ['world.Mob spawning', 2, 5.4, 7.5, 7.5, 2069],
            ['world.Fluid tick', 2, 5.3, 7.3, 7.3, 2069],
            ['world.Random block tick', 2, 4.7, 6.6, 6.6, 2069],
        ];
    }
};
?>


<div>
    @php
        $h2 = 'text-[clamp(1.75rem,3.2vw,2.4rem)] leading-tight font-semibold tracking-[-.02em] text-ink text-balance';
        $code = fn (string $text) => '<code class="font-mono text-[.9em] whitespace-nowrap text-ink">'.$text.'</code>';
        $link = 'text-ink underline decoration-line-strong underline-offset-4 transition-colors hover:decoration-soft';
    @endphp

    <section class="relative overflow-hidden">
        <div class="px-4">
            <div class="mx-auto max-w-6xl">
                <div class="relative z-10 pt-10 pb-12 md:pt-16 lg:w-1/2 lg:pb-24">
                    <h1 class="text-[clamp(2.3rem,4.8vw,3.75rem)] leading-[1.06] font-semibold tracking-[-.03em] text-ink">
                        {{ __('home.hero.title') }}
                    </h1>

                    <p class="mt-7 max-w-xl text-[clamp(1rem,2.1vw,1.18rem)] leading-relaxed text-soft">
                        {{ __('home.hero.body', ['version' => config('basalt.minecraft.current')]) }}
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
            </div>
        </div>

        <x-basalt-deltas />
    </section>

    <div class="border-y border-line bg-surface px-4">
        <dl class="mx-auto grid max-w-6xl grid-cols-2 gap-x-6 gap-y-7 py-8 sm:grid-cols-4">
            @foreach ([
                ['Minecraft', config('basalt.minecraft.current'), __('home.stats.minecraft_note')],
                ['Cross-play', __('home.stats.crossplay_value'), __('home.stats.crossplay_note')],
                [__('home.stats.platforms'), count(config('basalt.platforms')), 'macOS, Linux, Windows, Android, FreeBSD'],
                [__('home.stats.license'), 'GPL-3.0', __('home.stats.license_note')],
            ] as [$label, $value, $note])
                <div>
                    <dt class="text-sm text-muted">{{ $label }}</dt>
                    <dd class="mt-1 text-2xl font-semibold tracking-tight text-ink">{{ $value }}</dd>
                    <dd class="mt-1 text-sm text-soft">{{ $note }}</dd>
                </div>
            @endforeach
        </dl>
    </div>

    <section class="px-4 pt-16 pb-12 lg:pt-20 lg:pb-16">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <h2 class="{{ $h2 }}">{{ __('home.editions.title') }}</h2>
                <p class="mt-5 text-lg leading-relaxed text-soft">{{ __('home.editions.body') }}</p>
            </div>

            <table class="mt-10 w-full border-collapse text-left max-md:block">
                <thead class="max-md:sr-only">
                    <tr class="border-b border-line">
                        @foreach (['client', 'versions', 'port', 'how'] as $column)
                            <th scope="col" class="py-3 pr-6 text-sm font-medium text-muted">{{ __('home.editions.columns.'.$column) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="max-md:block max-md:border-t max-md:border-line">
                    @foreach ([
                        ['java', config('basalt.minecraft.current'), 'TCP 25565'],
                        ['older', __('home.editions.rows.older.versions', ['oldest' => '1.8']), 'TCP 25565'],
                        ['bedrock', __('home.editions.rows.bedrock.versions', ['version' => config('basalt.minecraft.bedrock')]), 'UDP/TCP 19132'],
                    ] as [$row, $versions, $port])
                        <tr class="border-b border-line max-md:block max-md:py-5 md:align-baseline">
                            <th scope="row" class="font-medium text-soft max-md:block md:py-5 md:pr-6">{{ __('home.editions.rows.'.$row.'.client') }}</th>
                            <td class="text-[1.1rem] font-semibold text-ink max-md:mt-1 max-md:block md:py-5 md:pr-6">{{ $versions }}</td>
                            <td class="text-sm text-soft max-md:mt-1 max-md:block md:py-5 md:pr-6 md:whitespace-nowrap">
                                <span class="text-xs text-muted md:hidden" aria-hidden="true">{{ __('home.editions.columns.port') }}</span>
                                <span class="font-mono">{{ $port }}</span>
                            </td>
                            <td class="leading-relaxed text-soft max-md:mt-2 max-md:block md:w-2/5 md:py-5">{{ __('home.editions.rows.'.$row.'.how') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p class="mt-6 max-w-2xl leading-relaxed text-soft">{{ __('home.editions.limits') }}</p>
            <p class="mt-4"><a href="{{ route('docs.show', ['section' => 'server', 'slug' => 'compatibility']) }}" wire:navigate class="{{ $link }}">{{ __('home.editions.docs') }}</a></p>
        </div>
    </section>

    <section class="px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <h2 class="{{ $h2 }}">{{ __('home.plugins.title') }}</h2>

            <div class="mt-10 grid gap-10 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)]">
                <div class="[&>.code-block]:my-0!">
                    <x-code lang="lua" file="main.lua">
basalt.on("player.join", function(event)
    local player = event.player
    local visits = (player:get_data("visits", 0) or 0) + 1
    player:set_data("visits", visits)
    player:send("<green>Welcome {name}, visit {n}", {
        name = player.name,
        n = visits,
    })
end)

basalt.command("greeter hello [times: int 1..5]", function(command)
    for _ = 1, command:arg("times") or 1 do
        command:reply("Hello, {name}", { name = command.sender })
    end
end)
                    </x-code>
                </div>

                <div class="divide-y divide-line">
                    @foreach (['lua', 'wasm', 'bukkit'] as $kind)
                        <div class="py-6 first:pt-0 last:pb-0">
                            <h3 class="text-lg font-semibold text-ink">{{ __('home.plugins.'.$kind.'_title') }}</h3>
                            <p class="mt-2 leading-relaxed text-soft">{!! strtr(e(__('home.plugins.'.$kind)), ['plugins/' => $code('plugins/')]) !!}</p>
                            @if ($kind === 'bukkit')
                                <p class="mt-3"><a href="{{ route('docs.show', ['section' => 'server', 'slug' => 'bukkit-plugins']) }}" wire:navigate class="{{ $link }}">{{ __('home.plugins.bukkit_docs') }}</a></p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <p class="mt-10 max-w-2xl leading-relaxed text-soft">{{ __('home.plugins.limits') }}</p>
            <p class="mt-4"><a href="{{ route('docs.show', ['section' => 'server', 'slug' => 'plugins']) }}" wire:navigate class="{{ $link }}">{{ __('home.plugins.docs') }}</a></p>
        </div>
    </section>

    <section class="px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <h2 class="{{ $h2 }}">{{ __('home.timings.title') }}</h2>
                <p class="mt-5 text-lg leading-relaxed text-soft">{!! strtr(e(__('home.timings.body')), ['/timings start' => $code('/timings start'), '/timings report' => $code('/timings report')]) !!}</p>
            </div>

            <figure class="mt-10">
                <div class="rounded-[.6rem] border border-line bg-[#0c0d10] px-3 py-2 sm:px-5 sm:py-3">
                    <table class="w-full border-collapse text-left font-mono text-sm">
                        <thead>
                            <tr class="border-b border-line text-xs text-muted">
                                <th scope="col" class="py-2 pr-3 font-medium">{{ __('timings.viewer.columns.name') }}</th>
                                <th scope="colgroup" colspan="2" class="py-2 font-medium">{{ __('home.timings.share') }}</th>
                                <th scope="col" class="py-2 pl-5 text-right font-medium max-sm:hidden">{{ __('timings.viewer.columns.total_time') }}</th>
                                <th scope="col" class="py-2 pl-5 text-right font-medium max-sm:hidden">{{ __('timings.viewer.columns.calls') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($this->timings() as [$name, $depth, $seconds, $share, $self, $calls])
                                <tr>
                                    <th scope="row" class="py-1.5 pr-3 font-normal text-ink">
                                        <span @class(['block', ['', 'pl-2 sm:pl-5', 'pl-4 sm:pl-10', 'pl-6 sm:pl-15'][$depth]])>{{ $name }}</span>
                                    </th>
                                    <td class="w-16 py-1.5 sm:w-1/3">
                                        <span class="block h-2 bg-line" aria-hidden="true">
                                            <span @class(['block h-2', 'bg-gold' => $self >= 8, 'bg-ash' => $self < 8]) style="width: {{ $share }}%"></span>
                                        </span>
                                    </td>
                                    <td class="py-1.5 pl-3 text-right whitespace-nowrap text-soft">{{ \Illuminate\Support\Number::format($share, precision: 1, locale: app()->getLocale()) }}%</td>
                                    <td class="py-1.5 pl-5 text-right whitespace-nowrap text-soft max-sm:hidden">{{ \Illuminate\Support\Number::format($seconds, precision: 1, locale: app()->getLocale()) }} s</td>
                                    <td class="py-1.5 pl-5 text-right whitespace-nowrap text-soft max-sm:hidden">{{ \Illuminate\Support\Number::format($calls, locale: app()->getLocale()) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <figcaption class="mt-4 text-sm text-muted">{{ __('home.timings.caption', ['seconds' => 103, 'cpu' => 'Apple M2', 'players' => 1, 'entities' => 168, 'version' => '26.2.0-dev']) }}</figcaption>
            </figure>

            <p class="mt-4"><a href="{{ route('docs.show', ['section' => 'server', 'slug' => 'operations']) }}#profiling" wire:navigate class="{{ $link }}">{{ __('home.timings.docs') }}</a></p>
        </div>
    </section>

    <section class="px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <h2 class="{{ $h2 }}">{{ __('home.projects.title') }}</h2>
                <p class="mt-5 text-lg leading-relaxed text-soft">
                    {!! strtr(e(__('home.projects.intro')), [':wire' => '<a href="'.e(config('basalt.repos.wire')).'" target="_blank" rel="noopener noreferrer" class="'.$link.'">Wire</a>']) !!}
                </p>
            </div>

            <div class="mt-12 grid divide-y divide-line lg:grid-cols-2 lg:divide-x lg:divide-y-0">
                @foreach ($this->products() as $index => $product)
                    <article class="flex flex-col py-10 first:pt-0 last:pb-0 lg:py-0 lg:pr-12 lg:last:pr-0 lg:last:pl-12">
                        <h3 class="text-2xl font-semibold tracking-tight text-ink">{{ $product['name'] }}</h3>
                        <p class="mt-1.5 text-sm text-muted">{{ $product['tagline'] }}</p>
                        <p class="mt-5 leading-relaxed text-soft">{{ $product['body'] }}</p>

                        <ul class="mt-7 divide-y divide-line border-y border-line text-sm text-soft">
                            @foreach ($product['points'] as $point)
                                <li class="py-3">{{ $point }}</li>
                            @endforeach
                        </ul>

                        <div class="mt-auto flex flex-wrap gap-3 pt-9">
                            <a href="{{ route($product['route']) }}" wire:navigate class="btn {{ $index === 1 ? 'btn-warped' : 'btn-primary' }} py-2.5 text-sm">{{ __('home.projects.get', ['name' => $product['name']]) }}</a>
                            <a href="{{ config($product['repo']) }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost py-2.5 text-sm">{{ __('home.projects.source') }}</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</div>
