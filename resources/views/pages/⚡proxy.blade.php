<?php

use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Basalt Proxy')] class extends Component
{
};
?>

@php
    $link = 'text-ink underline decoration-line-strong underline-offset-4 transition-colors hover:decoration-soft';
@endphp

<div>
    <section class="px-4">
        <div class="mx-auto max-w-6xl pt-10 pb-12 lg:pb-16">
            <a href="{{ route('projects') }}" wire:navigate class="mb-8 inline-flex items-center gap-2 text-sm text-muted transition-colors hover:text-ink">
                <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3 5 8l5 5"/></svg>
                {{ __('projects.all') }}
            </a>

            <div class="max-w-3xl">
                <h1 class="heading-page">Basalt Proxy</h1>
                <p class="mt-6 max-w-2xl text-lg leading-relaxed text-soft">
                    {{ __('proxy.intro') }}
                </p>

                <div class="mt-9 flex flex-wrap gap-3">
                    <a href="#downloads" class="btn btn-warped">
                        {{ __('layout.download') }}
                        <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 2v9M4.5 7.5 8 11l3.5-3.5M3 13.5h10"/></svg>
                    </a>
                    <a href="{{ route('docs.show', ['section' => 'proxy', 'slug' => 'introduction']) }}" wire:navigate class="btn btn-ghost">{{ __('layout.footer.documentation') }}</a>
                    <a href="{{ config('basalt.repos.proxy') }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost">
                        <x-icon.github />
                        {{ __('projects.repository') }}
                    </a>
                </div>

                <x-early-development product="Basalt Proxy" />
            </div>
        </div>
    </section>

    <section id="downloads" class="scroll-mt-32 px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <h2 class="heading-section">{{ __('layout.download') }}</h2>
            <p class="mt-5 max-w-2xl leading-relaxed text-soft">
                {{ __('proxy.download') }}
            </p>
            <div class="mt-9">
                <x-download-grid :repo="config('basalt.repos.proxy')" project="proxy" accent="warped" />
            </div>
        </div>
    </section>

    <section class="px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-10 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)]">
                <div class="max-w-2xl">
                    <h2 class="heading-section">{{ __('proxy.routing.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">{{ __('proxy.routing.body') }}</p>
                    <p class="mt-4 leading-relaxed text-soft">{{ __('proxy.routing.move') }}</p>
                    <p class="mt-4 leading-relaxed text-soft">{{ __('proxy.routing.health') }}</p>
                    <p class="mt-4"><a href="{{ route('docs.show', ['section' => 'proxy', 'slug' => 'backends-and-routing']) }}" wire:navigate class="{{ $link }}">{{ __('proxy.routing.docs') }}</a></p>
                </div>

                <div class="[&>.code-block]:my-0!">
                    <x-code lang="toml" file="config/servers.toml">
[routing]
try = ["lobbies"]

[forced-hosts]
"survival.example.org" = ["survival", "lobbies"]

[server-groups.lobbies]
servers = ["lobby-1", "lobby-2"]

[health]
enabled = true
mode = "status"
                    </x-code>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <h2 class="heading-section">{{ __('proxy.forwarding.title') }}</h2>
                <p class="mt-5 leading-relaxed text-soft">{{ __('proxy.forwarding.body') }}</p>
            </div>

            <table class="mt-10 w-full border-collapse text-left max-md:block">
                <thead class="max-md:sr-only">
                    <tr class="border-b border-line">
                        @foreach (['scheme', 'proof', 'servers'] as $column)
                            <th scope="col" class="py-3 pr-6 text-sm font-medium text-muted">{{ __('proxy.forwarding.columns.'.$column) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="max-md:block max-md:border-t max-md:border-line">
                    @foreach (__('proxy.forwarding.schemes') as [$scheme, $proof, $servers])
                        <tr class="border-b border-line max-md:block max-md:py-5 md:align-baseline">
                            <th scope="row" class="text-[1.1rem] font-semibold text-ink max-md:block md:py-5 md:pr-6">{{ $scheme }}</th>
                            <td class="leading-relaxed text-soft max-md:mt-2 max-md:block md:w-2/5 md:py-5 md:pr-6">
                                <span class="block text-xs text-muted md:hidden" aria-hidden="true">{{ __('proxy.forwarding.columns.proof') }}</span>
                                {{ $proof }}
                            </td>
                            <td class="leading-relaxed text-soft max-md:mt-2 max-md:block md:w-2/5 md:py-5">
                                <span class="block text-xs text-muted md:hidden" aria-hidden="true">{{ __('proxy.forwarding.columns.servers') }}</span>
                                {{ $servers }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p class="mt-8 max-w-2xl border-l-2 border-gold pl-4 leading-relaxed text-ink">{{ __('proxy.forwarding.warning') }}</p>
            <p class="mt-6"><a href="{{ route('docs.show', ['section' => 'proxy', 'slug' => 'forwarding']) }}" wire:navigate class="{{ $link }}">{{ __('proxy.forwarding.docs') }}</a></p>
        </div>
    </section>

    <section class="px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <h2 class="heading-section">{{ __('proxy.clients.title') }}</h2>

            <div class="mt-10 grid divide-y divide-line md:grid-cols-2 md:divide-x md:divide-y-0">
                <div class="pb-8 md:pr-10 md:pb-0">
                    <h3 class="text-lg font-semibold text-ink">Java Edition</h3>
                    <p class="mt-2 max-w-2xl leading-relaxed text-soft">{{ __('proxy.clients.java', ['version' => config('basalt.minecraft.current')]) }}</p>
                </div>
                <div class="pt-8 md:pt-0 md:pl-10">
                    <h3 class="text-lg font-semibold text-ink">Bedrock Edition</h3>
                    <p class="mt-2 max-w-2xl leading-relaxed text-soft">{{ __('proxy.clients.bedrock', ['version' => config('basalt.minecraft.bedrock')]) }}</p>
                </div>
            </div>

            <p class="mt-8"><a href="{{ route('docs.show', ['section' => 'proxy', 'slug' => 'bedrock-and-versions']) }}" wire:navigate class="{{ $link }}">{{ __('proxy.clients.docs') }}</a></p>
        </div>
    </section>

    <section class="px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <h2 class="heading-section">{{ __('proxy.protection.title') }}</h2>

            <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] lg:gap-16">
                <p class="max-w-2xl leading-relaxed text-soft">{{ __('proxy.protection.body') }}</p>
                <p class="max-w-2xl border-t border-line pt-6 leading-relaxed text-soft lg:border-t-0 lg:pt-0">{{ __('proxy.protection.limits') }}</p>
            </div>

            <p class="mt-6"><a href="{{ route('docs.show', ['section' => 'proxy', 'slug' => 'antibot']) }}" wire:navigate class="{{ $link }}">{{ __('proxy.protection.docs') }}</a></p>
        </div>
    </section>

    <section class="px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <h2 class="heading-section">{{ __('proxy.plugins.title') }}</h2>
                <p class="mt-5 leading-relaxed text-soft">{{ __('proxy.plugins.body') }}</p>
            </div>

            <div class="mt-10 divide-y divide-line border-y border-line">
                @foreach ([
                    'lua' => 'lang-lua',
                    'wasm' => 'plugins',
                    'java' => 'java-plugins',
                ] as $kind => $slug)
                    <div class="grid gap-3 py-6 md:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] md:gap-10">
                        <h3 class="text-lg font-semibold text-ink">{{ __('proxy.plugins.'.$kind.'.title') }}</h3>
                        <div class="max-w-2xl">
                            <p class="leading-relaxed text-soft">{{ __('proxy.plugins.'.$kind.'.body') }}</p>
                            <p class="mt-3"><a href="{{ route('docs.show', ['section' => 'proxy', 'slug' => $slug]) }}" wire:navigate class="{{ $link }}">{{ __('proxy.plugins.'.$kind.'.link') }}</a></p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <h2 class="heading-section">{{ __('proxy.config.title') }}</h2>
                <p class="mt-5 leading-relaxed text-soft">{{ __('proxy.config.body') }}</p>
            </div>

            <dl class="mt-10 divide-y divide-line border-y border-line">
                @foreach ([
                    ['proxy', 'proxy.toml', 'configuration'],
                    ['servers', 'servers.toml', 'backends-and-routing'],
                    ['antibot', 'antibot.toml', 'antibot'],
                    ['limits', 'limits.toml', 'configuration'],
                    ['groups', 'groups.toml', 'groups-and-permissions'],
                    ['commands', 'commands.toml', 'commands'],
                    ['interface', 'server_list.toml, tab_list.toml, scoreboard.toml, boss_bar.toml, animations.toml', 'interface'],
                    ['messages', 'messages.toml', 'interface'],
                    ['remote', 'remote.toml', 'remote-api'],
                ] as [$key, $file, $slug])
                    <div class="grid gap-1 py-4 md:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] md:gap-10">
                        <dt class="font-mono text-sm leading-relaxed"><a href="{{ route('docs.show', ['section' => 'proxy', 'slug' => $slug]) }}" wire:navigate class="{{ $link }}">{{ $file }}</a></dt>
                        <dd class="leading-relaxed text-soft">{{ __('proxy.config.files.'.$key) }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>
</div>
