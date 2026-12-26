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
@endphp

<div>
    <section class="px-4">
        <div class="mx-auto max-w-6xl pt-10 pb-16">
            <a href="{{ route('projects') }}" wire:navigate class="mb-8 inline-flex items-center gap-2 text-sm text-muted transition-colors hover:text-crimson">
                <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3 5 8l5 5"/></svg>
                {{ __('projects.all') }}
            </a>

            <div class="max-w-3xl">
                <span class="pill">Basalt Server</span>
                <h1 class="text-crystal mt-7 text-[clamp(2.3rem,5.5vw,3.8rem)] leading-[1.06] font-semibold tracking-[-.03em]">
                    {!! strtr(e(__('server.hero.title')), [':highlight' => '<span class="text-crimson">'.e(__('server.hero.title_highlight')).'</span>']) !!}
                </h1>
                <p class="mt-6 text-lg leading-relaxed text-soft">
                    {{ __('server.hero.body') }}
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

    <section id="downloads" class="scroll-mt-32 px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div>
                <h2 class="text-crystal text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('layout.download') }}</h2>
                <p class="mt-4 max-w-2xl leading-relaxed text-soft">
                    {{ __('server.download') }}
                </p>
            </div>
            <div class="mt-9">
                <x-download-grid :repo="config('basalt.repos.server')" project="server" accent="crimson" />
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)]">
                <div>
                    <h2 class="text-crystal text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('server.parity.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('server.parity.body') }}
                    </p>
                    <p class="mt-4 leading-relaxed text-soft">
                        {{ __('server.parity.opt_in') }}
                    </p>
                    <h3 class="mt-10 text-xl font-semibold tracking-tight text-ink">{{ __('server.clients.title') }}</h3>
                    <p class="mt-4 leading-relaxed text-soft">
                        {{ __('server.clients.body') }}
                    </p>

                    <div class="glass mt-7 overflow-hidden rounded-2xl">
                        <ul class="divide-y divide-line text-sm">
                            @foreach (__('server.clients.list') as [$client, $how])
                                <li class="flex items-center gap-4 px-6 py-3.5">
                                    <span class="text-soft">{{ $client }}</span>
                                    <span class="ml-auto text-muted">{{ $how }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <dl class="glass divide-y divide-line self-start overflow-hidden rounded-2xl text-sm">
                    @foreach (__('server.specs', ['java' => config('basalt.minecraft.current'), 'bedrock' => config('basalt.minecraft.bedrock')]) as [$label, $value])
                        <div class="flex flex-col gap-1 px-6 py-4 sm:flex-row sm:items-baseline sm:gap-6">
                            <dt class="shrink-0 text-muted sm:w-36">{{ $label }}</dt>
                            <dd class="text-soft">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div>
                <div class="grid gap-12 md:grid-cols-2">
                    <div>
                        <span class="pill">{{ __('layout.nav.plugins') }}</span>
                        <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('server.wasm.title') }}</h2>
                        <p class="mt-5 leading-relaxed text-soft">
                            {!! strtr(e(__('server.wasm.body')), [':bspkg' => $code('.bspkg', 'text-[.8em]')]) !!}
                        </p>
                        <p class="mt-4 leading-relaxed text-soft">
                            {{ __('server.wasm.kiln') }}
                        </p>
                    </div>

                    <div class="self-center">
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
                        <p class="mt-5 text-sm leading-relaxed text-muted">
                            {{ __('home.plugins.text') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)]">
                <div>
                    <span class="pill">Bukkit</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('server.bukkit.title') }}<x-info class="ml-3" :label="__('server.bukkit.info_label')">{{ __('server.bukkit.info') }}</x-info></h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('server.bukkit.body') }}
                    </p>
                    <p class="mt-4 leading-relaxed text-soft">
                        {{ __('server.bukkit.no_java') }}
                    </p>
                    <a href="{{ route('docs.show', ['section' => 'server', 'slug' => 'bukkit-plugins']) }}" wire:navigate class="btn btn-ghost mt-8 py-2.5 text-sm">{{ __('server.bukkit.how') }}</a>
                </div>

                <div class="self-center">
                    <x-code file="plugins/">
plugins/
  my-plugin/
  other.bspkg
  WorldEdit.jar
                    </x-code>
                    <div class="glass mt-4 overflow-hidden rounded-2xl">
                        <ul class="divide-y divide-line text-sm">
                            @foreach (__('server.bukkit.choices') as [$want, $use])
                                <li class="flex flex-col gap-1 px-6 py-4 sm:flex-row sm:items-center sm:gap-6">
                                    <span class="text-soft">{{ $want }}</span>
                                    <span class="text-ink sm:ml-auto sm:text-right">{{ $use }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">
                <div>
                    <span class="pill">{{ __('server.worlds.pill') }}</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('server.worlds.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {!! strtr(e(__('server.worlds.body')), [':is' => '<em class="text-soft not-italic">'.e(__('server.worlds.is')).'</em>']) !!}
                    </p>
                    <p class="mt-4 leading-relaxed text-soft">
                        {!! strtr(e(__('server.worlds.file')), [':file' => $code('worlds.toml', 'text-[.8em]')]) !!}
                    </p>

                    <ul class="mt-7 space-y-3.5 text-sm text-soft">
                        @foreach (__('server.worlds.points') as $point)
                            <li class="flex gap-3">
                                <x-icon.check class="mt-0.5 shrink-0 text-crimson" />
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="self-center">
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

[worlds.creative]
type = "flat"
seed = 42
                    </x-code>
                    <p class="mt-5 text-sm leading-relaxed text-muted">
                        {!! strtr(e(__('server.worlds.example')), [':normal' => $code('normal', 'text-[.85em]'), ':flat' => $code('flat', 'text-[.85em]'), ':void' => $code('void', 'text-[.85em]')]) !!}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div>
                <div class="grid gap-12 md:grid-cols-2">
                    <div>
                        <span class="pill">{{ __('server.players.pill') }}</span>
                        <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('server.players.title') }}</h2>
                        <p class="mt-5 leading-relaxed text-soft">
                            {!! strtr(e(__('server.players.body')), [':dat' => $code('playerdata/<uuid>.dat', 'text-[.8em]'), ':db' => $code('players.db', 'text-[.8em]'), ':worlds' => $code('worlds/', 'text-[.8em]')]) !!}
                        </p>
                        <p class="mt-4 leading-relaxed text-soft">
                            {{ __('server.players.reset') }}
                        </p>
                    </div>

                    <div class="self-center">
                        <div class="mb-6 rounded-2xl border border-line bg-raised p-6">
                            <p class="text-[.68rem] font-semibold tracking-[.16em] text-muted uppercase">{{ __('server.players.rule_label') }}</p>
                            <p class="mt-3 text-lg leading-snug text-ink">
                                {{ __('server.players.rule') }}
                            </p>
                        </div>
                        <ul class="space-y-3.5 text-sm text-soft">
                            @foreach (__('server.players.points') as $point)
                                <li class="flex gap-3">
                                    <x-icon.check class="mt-0.5 shrink-0 text-crimson" />
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <span class="pill">{{ __('server.ui.pill') }}</span>
                <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">
                    {{ __('server.ui.title') }}
                </h2>
                <p class="mt-5 text-lg leading-relaxed text-soft">
                    {!! strtr(e(__('server.ui.body')), [':config' => $code('config/', 'text-[.85em]')]) !!}
                </p>
            </div>

            <div class="mt-12 grid gap-12 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,1fr)]">
                <div>
                    <x-code lang="toml" file="config/tab_list.toml">
[profiles.default]
default = true
header = [
    "<bold><gradient:gray:white>BASALT</gradient></bold>",
    "<gray>%basalt_animation_website%</gray>",
]
footer = [
    "<gray>TPS <white>%basalt_server_tps%</white></gray>",
    "<gray>Players <white>%basalt_server_online%</white></gray>",
]

[profiles.staff]
priority = 10
when = ["%basalt_player_is_op% = true"]
header = ["<red>STAFF</red>"]
                    </x-code>
                    <p class="mt-5 text-sm leading-relaxed text-muted">
                        {{ __('server.ui.profiles') }}
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
                    @foreach (__('server.ui.cards') as $index => [$heading, $copy])
                        <article class="glass card p-6">
                            <h3 class="font-semibold tracking-tight text-ink">{{ $heading }}</h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-soft">{{ $copy }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="glass mt-5 rounded-2xl p-7">
                <p class="text-sm leading-relaxed text-soft">
                    <span class="font-medium text-ink">{{ __('server.ui.defaults_title') }}</span>
                    {{ __('server.ui.defaults') }}
                </p>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">
                <div>
                    <span class="pill">{{ __('server.permissions.pill') }}</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('server.permissions.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {!! strtr(e(__('server.permissions.body')), [':star' => $code('*', 'text-[.8em]'), ':minus' => $code('-', 'text-[.8em]')]) !!}
                    </p>
                    <p class="mt-4 leading-relaxed text-soft">
                        {{ __('server.permissions.ranking') }}
                    </p>
                </div>

                <div class="self-center">
                    <x-code lang="toml" file="config/groups.toml">
[groups.moderator]
inherits = "default"
permissions = [
    "basalt.command.kick",
    "basalt.command.teleport",
    "-basalt.command.seed",
]
                    </x-code>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-2xl">
                <span class="pill">{{ __('server.commands.pill') }}</span>
                <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('server.commands.title') }}</h2>
                <p class="mt-5 text-lg leading-relaxed text-soft">
                    {{ __('server.commands.body') }}
                </p>
            </div>

            <div class="mt-12 grid gap-12 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,1fr)]">
                <div>
                    <x-code lang="toml" file="config/commands.toml">
[commands.teleport]
permission = "basalt.command.moderator"
aliases = ["tpa"]

[commands.kill]
enabled = false

[messages]
"commands.seed.success" = "<gray>Seed: %1%</gray>"
                    </x-code>
                </div>

                <ul class="space-y-3.5 self-center text-sm text-soft">
                    @foreach (__('server.commands.points') as [$heading, $copy])
                        <li class="flex gap-3">
                            <x-icon.check class="mt-0.5 shrink-0 text-crimson" />
                            <span><span class="text-ink">{{ $heading }}.</span> {{ $copy }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="glass mt-5 rounded-2xl p-7">
                <p class="text-sm leading-relaxed text-soft">
                    <span class="font-medium text-ink">{{ __('server.commands.note_title') }}</span>
                    {{ __('server.commands.note') }}
                </p>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-2">
                <div>
                    <span class="pill">{{ __('server.config.pill') }}</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('server.config.title') }}</h2>
                    <div class="mt-6">
                        <x-code>
config/
  server.toml        {!! __('server.config.files.server') !!}
  worlds.toml        {!! __('server.config.files.worlds') !!}
  groups.toml        {!! __('server.config.files.groups') !!}
  commands.toml      {!! __('server.config.files.commands') !!}
  server_list.toml   {!! __('server.config.files.server_list') !!}
  tab_list.toml      {!! __('server.config.files.tab_list') !!}
  scoreboard.toml    {!! __('server.config.files.scoreboard') !!}
  boss_bar.toml      {!! __('server.config.files.boss_bar') !!}
  animations.toml    {!! __('server.config.files.animations') !!}
                        </x-code>
                    </div>
                    <p class="mt-5 leading-relaxed text-soft">
                        {!! strtr(e(__('server.config.body')), [':properties' => $code('server.properties', 'text-[.8em]')]) !!}
                    </p>
                </div>

                <div>
                    <span class="pill">{{ __('server.port.pill') }}</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('server.port.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('server.port.body') }}
                    </p>
                    <p class="mt-4 leading-relaxed text-soft">
                        {{ __('server.port.defaults') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-3xl">
                <span class="pill">{{ __('server.assets.pill') }}</span>
                <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('server.assets.title') }}</h2>
                <p class="mt-5 leading-relaxed text-soft">
                    {{ __('server.assets.body') }}
                </p>
                <p class="mt-4 leading-relaxed text-soft">
                    {!! strtr(e(__('server.assets.eula')), [':eula' => '<a href="https://www.minecraft.net/en-us/eula" target="_blank" rel="noopener noreferrer" class="text-soft underline decoration-slate underline-offset-4 transition-colors hover:decoration-soft">'.e(__('components.minecraft_eula')).'</a>']) !!}
                </p>
            </div>
        </div>
    </section>
    <section class="px-4 pt-8 pb-20">
        <div class="mx-auto max-w-4xl">
            {{-- Same panel as the call to action on the projects page. --}}
            <div class="glass rounded-3xl p-8 text-center md:p-14">
                <h2 class="text-crystal text-[clamp(1.7rem,3.4vw,2.4rem)] leading-tight font-semibold tracking-[-.025em]">
                    {{ __('server.cta.title') }}
                </h2>
                <p class="mx-auto mt-5 max-w-xl leading-relaxed text-soft">
                    {{ __('server.cta.body') }}
                </p>
                <div class="mt-9 flex flex-wrap justify-center gap-3">
                    {{-- Back up to the downloads rather than straight to a file: the arrow
                         points the way it actually goes. --}}
                    <a href="#downloads" class="btn btn-primary">
                        <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 13V4M4.5 7.5 8 4l3.5 3.5"/>
                        </svg>
                        {{ __('projects.download_name', ['name' => 'Basalt Server']) }}
                    </a>
                    <a href="{{ route('docs.show', ['section' => 'server', 'slug' => 'introduction']) }}" wire:navigate class="btn btn-ghost">{{ __('home.read_docs') }}</a>
                </div>
            </div>
        </div>
    </section>
</div>
