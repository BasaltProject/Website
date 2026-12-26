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

    /** What resources/js/worlds.js reads from data-strings. */
    public function worldStrings(): array
    {
        return [
            'sees' => __('home.worlds.sees'),
            'placed' => __('home.worlds.placed'),
            'blocks' => __('home.worlds.blocks'),
            'clients' => [
                'java' => __('home.worlds.clients.java', ['version' => config('basalt.minecraft.current')]),
                'legacy' => __('home.worlds.clients.legacy'),
                'bedrock' => __('home.worlds.clients.bedrock', ['version' => config('basalt.minecraft.bedrock')]),
            ],
        ];
    }
};
?>


<div>
    @php
        $link = 'text-ink underline decoration-line-strong underline-offset-4 transition-colors hover:decoration-soft';
        $docs = fn (string $slug, string $anchor = '') => route('docs.show', ['section' => 'server', 'slug' => $slug]).$anchor;
    @endphp

    <section class="relative overflow-hidden">
        <div class="px-4">
            <div class="mx-auto max-w-6xl">
                <div class="relative z-10 pt-10 pb-12 md:pt-16 lg:w-1/2 lg:pb-24">
                    <h1 class="heading-page">{{ __('home.hero.title') }}</h1>

                    <p class="mt-7 max-w-xl text-[clamp(1rem,2.1vw,1.18rem)] leading-relaxed text-soft">{{ __('home.hero.body') }}</p>

                    <div class="mt-10 flex flex-wrap items-center gap-3">
                        <a href="{{ route('projects') }}" wire:navigate class="btn btn-primary">
                            {{ __('home.download') }}
                            <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M8 2v9M4.5 7.5 8 11l3.5-3.5M3 13.5h10"/>
                            </svg>
                        </a>
                        <a href="{{ route('docs') }}" wire:navigate class="btn btn-ghost">{{ __('home.read_docs') }}</a>
                    </div>

                    <p class="mt-5 max-w-xl text-sm text-muted">{{ __('home.hero.facts', ['version' => config('basalt.minecraft.current')]) }}</p>

                    <div class="max-w-xl [&>div]:mt-8">
                        <x-early-development product="Basalt" />
                    </div>
                </div>
            </div>
        </div>

        <x-basalt-deltas />
    </section>

    @php
        $strings = $this->worldStrings();
    @endphp

    <section class="border-t border-line px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <h2 class="heading-section">{{ __('home.worlds.title') }}</h2>
            <p class="mt-5 max-w-2xl text-lg leading-relaxed text-soft">{{ __('home.worlds.body') }}</p>

            <div class="mt-8" data-worlds data-strings="{{ json_encode($strings) }}" wire:ignore>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-2" role="group" aria-label="{{ __('home.worlds.choose') }}">
                        @foreach (['basalt' => 'bg-[#55565b]', 'cherry' => 'bg-[#dca3a6]', 'glowstone' => 'bg-[#e0ab5c]'] as $block => $swatch)
                            <button type="button" data-block="{{ $block }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" class="flex min-h-10 cursor-pointer items-center gap-2 rounded-lg border border-line px-3 text-sm text-soft transition-colors hover:text-ink aria-pressed:border-line-strong aria-pressed:bg-raised aria-pressed:text-ink">
                                <span class="size-3.5 rounded-xs {{ $swatch }}" aria-hidden="true"></span>
                                {{ $strings['blocks'][$block] }}
                            </button>
                        @endforeach
                    </div>
                    <div class="flex items-center gap-4 max-sm:w-full max-sm:justify-between">
                        <button type="button" data-reset class="min-h-10 cursor-pointer text-sm text-muted transition-colors hover:text-ink">{{ __('home.worlds.reset') }}</button>
                        <button type="button" data-place class="btn btn-ghost cursor-pointer px-4 py-2 text-sm">{{ __('home.worlds.place') }}</button>
                    </div>
                </div>

                {{-- worlds.js moves data-main to the window being watched. --}}
                <div class="mt-4 grid grid-cols-2 gap-3 lg:grid-flow-dense lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)] lg:grid-rows-2 lg:gap-4">
                    @foreach ([
                        ['java', 'border-t-crimson', 'basalt'],
                        ['legacy', 'border-t-gold', 'stone'],
                        ['bedrock', 'border-t-warped', 'basalt'],
                    ] as [$client, $colour, $sees])
                        <figure data-client="{{ $client }}" @if ($loop->first) data-main @endif class="flex min-w-0 flex-col overflow-hidden rounded-panel border border-line bg-[#0c0d10] data-main:-order-1 max-lg:data-main:col-span-2 lg:data-main:col-start-1 lg:data-main:row-span-2 lg:data-main:row-start-1">
                            <figcaption class="flex flex-wrap items-center justify-between gap-x-3 border-t-2 {{ $colour }} px-3 py-2 text-sm">
                                <span class="font-semibold text-ink">{{ $strings['clients'][$client] }}</span>
                                <span data-sees class="text-soft">{{ str_replace(':block', $strings['blocks'][$sees], $strings['sees']) }}</span>
                            </figcaption>
                            <canvas class="my-auto block aspect-[508/398] w-full touch-manipulation" role="img" aria-label="{{ __('home.worlds.canvas', ['client' => $strings['clients'][$client]]) }}"></canvas>
                            <button type="button" data-look @if ($loop->first) hidden @endif class="min-h-10 cursor-pointer border-t border-line px-3 text-sm text-soft transition-colors hover:bg-raised hover:text-ink">{{ __('home.worlds.look') }}</button>
                        </figure>
                    @endforeach
                </div>

                <p data-status role="status" class="mt-3 min-h-5 text-sm text-muted"></p>
            </div>

            <p class="mt-4 max-w-3xl leading-relaxed text-soft">{{ __('home.worlds.note') }}</p>
            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-muted">{{ __('home.worlds.limits') }}</p>
            <p class="mt-3"><a href="{{ $docs('compatibility') }}" wire:navigate class="{{ $link }}">{{ __('home.worlds.docs') }}</a></p>
        </div>
    </section>

    <section class="px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <h2 class="heading-section">{{ __('home.bring.title') }}</h2>
                <p class="mt-5 text-lg leading-relaxed text-soft">{{ __('home.bring.body') }}</p>
            </div>

            <div class="mt-10 grid gap-8 lg:grid-cols-[minmax(0,2fr)_minmax(0,3fr)] lg:gap-10"
                 x-data="{
                    selected: 'world',
                    move(event) {
                        const tabs = [...this.$refs.tree.querySelectorAll('[role=tab]')];
                        const current = tabs.indexOf(event.target);
                        const next = {
                            ArrowDown: current + 1, ArrowRight: current + 1,
                            ArrowUp: current - 1, ArrowLeft: current - 1,
                            Home: 0, End: tabs.length - 1,
                        }[event.key];
                        if (current < 0 || next === undefined) return;
                        event.preventDefault();
                        const tab = tabs[(next + tabs.length) % tabs.length];
                        this.selected = tab.dataset.item;
                        tab.focus();
                    },
                 }">
                @php
                    // [item or null for a folder, label, indentation]
                    $tree = [
                        [null, 'my-server/', 'pl-3'],
                        ['world', 'world/', 'pl-7'],
                        ['properties', 'server.properties', 'pl-7'],
                        [null, 'plugins/', 'pl-7'],
                        ['jar', 'your-plugin.jar', 'pl-11'],
                        ['lua', 'greeter/main.lua', 'pl-11'],
                        ['wasm', 'minigame.bspkg', 'pl-11'],
                    ];
                @endphp
                <div x-ref="tree" x-on:keydown="move($event)" role="tablist" aria-orientation="vertical" aria-label="{{ __('home.bring.tree') }}" class="self-start rounded-panel border border-line bg-[#0c0d10] py-3 font-mono text-sm">
                    @foreach ($tree as [$item, $label, $indent])
                        @if ($item === null)
                            <div role="presentation" class="border-l-2 border-transparent py-2 pr-3 text-muted {{ $indent }}">{{ $label }}</div>
                        @else
                            <button type="button" role="tab" id="bring-tab-{{ $item }}" data-item="{{ $item }}" aria-controls="bring-panel-{{ $item }}"
                                    aria-selected="{{ $item === 'world' ? 'true' : 'false' }}" tabindex="{{ $item === 'world' ? '0' : '-1' }}"
                                    x-bind:aria-selected="(selected === '{{ $item }}').toString()" x-bind:tabindex="selected === '{{ $item }}' ? 0 : -1"
                                    x-on:click="selected = '{{ $item }}'"
                                    class="block min-h-10 w-full cursor-pointer border-l-2 border-transparent py-2 pr-3 text-left text-soft transition-colors hover:text-ink aria-selected:border-crimson aria-selected:bg-raised aria-selected:text-ink {{ $indent }}">{{ $label }}</button>
                        @endif
                    @endforeach
                </div>

                <div class="lg:min-h-[30rem]">
                    @foreach ([
                        'world' => $docs('worlds', '#importing-a-world'),
                        'properties' => $docs('installation', '#first-start'),
                        'jar' => $docs('bukkit-plugins'),
                        'lua' => $docs('lang-lua'),
                        'wasm' => $docs('lua-or-wasm'),
                    ] as $item => $href)
                        {{-- Without JavaScript every panel stays readable; with it, the others wait hidden until Alpine takes over. --}}
                        <div role="tabpanel" id="bring-panel-{{ $item }}" aria-labelledby="bring-tab-{{ $item }}" tabindex="0"
                             x-show="selected === '{{ $item }}'" x-bind:data-live="true"
                             @class(['not-data-live:[@media(scripting:enabled)]:hidden' => $item !== 'world'])>
                            <h3 class="text-xl font-semibold text-ink">{{ __('home.bring.items.'.$item.'.title') }}</h3>
                            <p class="mt-3 max-w-2xl leading-relaxed text-soft">{{ __('home.bring.items.'.$item.'.body') }}</p>

                            @if ($item === 'world')
                                <div class="mt-5 [&>.code-block]:my-0!">
                                    <x-code lang="toml" file="config/worlds.toml">
[worlds.world]
default = true
dimension = "overworld"

[worlds.world_nether]
dimension = "nether"
linked_to = "world"
                                    </x-code>
                                </div>
                            @elseif ($item === 'properties')
                                <div class="mt-5 space-y-3 [&>.code-block]:my-0!">
                                    <x-code file="server.properties">
max-players=50
                                    </x-code>
                                    <x-code lang="toml" file="config/server.toml">
[server]
max-players = 50
                                    </x-code>
                                </div>
                            @elseif ($item === 'lua')
                                <div class="mt-5 [&>.code-block]:my-0!">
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
                                    </x-code>
                                </div>
                            @elseif ($item === 'wasm')
                                <div class="mt-5 [&>.code-block]:my-0!">
                                    <x-code lang="rust" file="src/lib.rs">
fn on_join(ctx: Ctx) {
    let player = events::player(ctx);
    if player == 0 {
        return;
    }
    let name = players::name(player).unwrap_or_default();
    players::send(player, "<green>Welcome, {name}!", &Args::new().add("name", &name));
}
                                    </x-code>
                                </div>
                            @endif

                            <p class="mt-4"><a href="{{ $href }}" wire:navigate class="{{ $link }}">{{ __('home.bring.items.'.$item.'.link') }}</a></p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 pt-12 pb-16 lg:pt-16 lg:pb-20">
        <div class="mx-auto max-w-6xl">
            <h2 class="heading-section">{{ __('home.projects.title') }}</h2>

            <div class="mt-10 grid divide-y divide-line lg:grid-cols-2 lg:divide-x lg:divide-y-0">
                @foreach ([
                    ['server', 'Basalt Server', 'projects.server', 'btn-primary'],
                    ['proxy', 'Basalt Proxy', 'projects.proxy', 'btn-warped'],
                ] as [$key, $name, $route, $button])
                    <div class="flex flex-col items-start py-8 first:pt-0 last:pb-0 lg:py-0 lg:pr-12 lg:last:pr-0 lg:last:pl-12">
                        <h3 class="text-2xl font-semibold tracking-tight text-ink">{{ $name }}</h3>
                        <p class="mt-3 leading-relaxed text-soft">{{ __('home.projects.'.$key) }}</p>
                        <div class="mt-auto pt-6">
                            <a href="{{ route($route) }}" wire:navigate class="btn {{ $button }} py-2.5 text-sm">{{ __('home.projects.get', ['name' => $name]) }}</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
