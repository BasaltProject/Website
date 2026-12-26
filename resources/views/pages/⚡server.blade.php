<?php

use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Basalt Server')] class extends Component
{
};
?>

@php
    // Inline code inside translated sentences. The size is passed whole so Tailwind sees it.
    $code = fn (string $text, string $size) => '<code class="rounded border border-line bg-raised px-1.5 py-0.5 font-mono '.$size.' text-soft">'.e($text).'</code>';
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
                <h1 class="heading-page">Basalt Server</h1>
                <p class="mt-6 max-w-2xl text-lg leading-relaxed text-soft">
                    {{ __('server.intro') }}
                </p>

                <div class="mt-9 flex flex-wrap gap-3">
                    <a href="#downloads" class="btn btn-primary">
                        {{ __('layout.download') }}
                        <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 2v9M4.5 7.5 8 11l3.5-3.5M3 13.5h10"/></svg>
                    </a>
                    <a href="{{ route('docs.show', ['section' => 'server', 'slug' => 'introduction']) }}" wire:navigate class="btn btn-ghost">{{ __('layout.footer.documentation') }}</a>
                    <a href="{{ config('basalt.repos.server') }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost">
                        <x-icon.github />
                        {{ __('projects.repository') }}
                    </a>
                </div>

                <x-early-development product="Basalt Server" />
            </div>
        </div>
    </section>

    <section id="downloads" class="scroll-mt-32 px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <h2 class="heading-section">{{ __('layout.download') }}</h2>
            <p class="mt-5 max-w-2xl leading-relaxed text-soft">
                {{ __('server.download') }}
            </p>
            <div class="mt-9">
                <x-download-grid :repo="config('basalt.repos.server')" project="server" accent="crimson" />
            </div>
        </div>
    </section>

    <section class="px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-10 lg:grid-cols-2 lg:gap-16">
                <div class="max-w-2xl">
                    <h2 class="heading-section">{{ __('server.parity.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">{{ __('server.parity.body') }}</p>
                    <p class="mt-4 leading-relaxed text-soft">{{ __('server.parity.opt_in') }}</p>
                    <p class="mt-4"><a href="{{ route('docs.show', ['section' => 'server', 'slug' => 'compatibility']) }}" wire:navigate class="{{ $link }}">{{ __('home.editions.docs') }}</a></p>
                </div>

                <dl class="divide-y divide-line self-start border-y border-line">
                    @foreach (__('server.specs', ['java' => config('basalt.minecraft.current'), 'bedrock' => config('basalt.minecraft.bedrock')]) as [$label, $value])
                        <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-baseline sm:gap-6">
                            <dt class="shrink-0 text-sm text-muted sm:w-36">{{ $label }}</dt>
                            <dd class="min-w-0 leading-relaxed text-soft">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    <section class="px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-10 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">
                <div class="max-w-2xl">
                    <h2 class="heading-section">{{ __('server.worlds.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">{!! strtr(e(__('server.worlds.body')), [':file' => $code('worlds.toml', 'text-[.85em]')]) !!}</p>
                </div>

                <div class="[&>.code-block]:my-0!">
                    <x-code lang="toml" file="config/worlds.toml">
[worlds.world]
default = true
type = "normal"
dimension = "overworld"

[worlds.world_nether]
type = "normal"
dimension = "nether"
linked_to = "world"

[worlds.lobby]
type = "void"
                    </x-code>
                </div>
            </div>

            <div class="mt-10 grid gap-8 md:grid-cols-2 md:gap-10">
                <div class="border-t border-line pt-6">
                    <h3 class="text-lg font-semibold text-ink">{{ __('server.worlds.convert_title') }}</h3>
                    <p class="mt-2 max-w-2xl leading-relaxed text-soft">{{ __('server.worlds.convert') }}</p>
                </div>
                <div class="border-t border-line pt-6">
                    <h3 class="text-lg font-semibold text-ink">{{ __('server.worlds.players_title') }}</h3>
                    <p class="mt-2 max-w-2xl leading-relaxed text-soft">{!! strtr(e(__('server.worlds.players')), [':db' => $code('players.db', 'text-[.85em]')]) !!}</p>
                </div>
            </div>

            <p class="mt-8"><a href="{{ route('docs.show', ['section' => 'server', 'slug' => 'worlds']) }}" wire:navigate class="{{ $link }}">{{ __('server.worlds.docs') }}</a></p>
        </div>
    </section>

    <section class="px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <h2 class="heading-section">{{ __('server.plugins.title') }}</h2>
                <p class="mt-5 leading-relaxed text-soft">{!! strtr(e(__('server.plugins.body')), ['plugins/' => $code('plugins/', 'text-[.85em]')]) !!}</p>
            </div>

            <div class="mt-10 divide-y divide-line border-y border-line">
                @foreach ([
                    'lua' => 'lang-lua',
                    'wasm' => 'lua-or-wasm',
                    'bukkit' => 'bukkit-plugins',
                ] as $kind => $slug)
                    <div class="grid gap-3 py-6 md:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] md:gap-10">
                        <h3 class="text-lg font-semibold text-ink">{{ __('server.plugins.'.$kind.'.title') }}</h3>
                        <div class="max-w-2xl">
                            <p class="leading-relaxed text-soft">{{ __('server.plugins.'.$kind.'.body') }}</p>
                            <p class="mt-3"><a href="{{ route('docs.show', ['section' => 'server', 'slug' => $slug]) }}" wire:navigate class="{{ $link }}">{{ __('server.plugins.'.$kind.'.link') }}</a></p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <h2 class="heading-section">{{ __('server.config.title') }}</h2>
                <p class="mt-5 leading-relaxed text-soft">{!! strtr(e(__('server.config.body')), [':properties' => $code('server.properties', 'text-[.85em]')]) !!}</p>
            </div>

            <dl class="mt-10 divide-y divide-line border-y border-line">
                @foreach ([
                    ['server', 'server.toml', 'server-settings'],
                    ['worlds', 'worlds.toml', 'worlds'],
                    ['groups', 'groups.toml', 'groups-and-permissions'],
                    ['commands', 'commands.toml', 'commands'],
                    ['interface', 'server_list.toml, tab_list.toml, scoreboard.toml, boss_bar.toml, animations.toml', 'interface'],
                    ['messages', 'messages.toml', 'interface'],
                    ['limits', 'limits.toml', 'server-settings'],
                ] as [$key, $file, $slug])
                    <div class="grid gap-1 py-4 md:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] md:gap-10">
                        <dt class="font-mono text-sm leading-relaxed"><a href="{{ route('docs.show', ['section' => 'server', 'slug' => $slug]) }}" wire:navigate class="{{ $link }}">{{ $file }}</a></dt>
                        <dd class="leading-relaxed text-soft">{{ __('server.config.files.'.$key) }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section class="px-4 py-12 lg:py-16">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-3xl">
                <h2 class="heading-section">{{ __('server.assets.title') }}</h2>
                <p class="mt-5 leading-relaxed text-soft">
                    {!! strtr(e(__('server.assets.body')), [':eula' => '<a href="https://www.minecraft.net/en-us/eula" target="_blank" rel="noopener noreferrer" class="'.$link.'">'.e(__('components.minecraft_eula')).'</a>']) !!}
                </p>
            </div>
        </div>
    </section>
</div>
