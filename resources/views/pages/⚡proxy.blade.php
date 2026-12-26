<?php

use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Basalt Proxy')] class extends Component
{
};
?>

<div>
    <section class="px-4">
        <div class="mx-auto max-w-6xl pt-10 pb-16">
            <a href="{{ route('projects') }}" wire:navigate class="mb-8 inline-flex items-center gap-2 text-sm text-muted transition-colors hover:text-warped">
                <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3 5 8l5 5"/></svg>
                {{ __('projects.all') }}
            </a>

            <div class="max-w-3xl">
                <span class="pill">Basalt Proxy</span>
                <h1 class="text-crystal mt-7 text-[clamp(2.3rem,5.5vw,3.8rem)] leading-[1.06] font-semibold tracking-[-.03em]">
                    {!! strtr(e(__('proxy.hero.title')), [':highlight' => '<span class="text-warped">'.e(__('proxy.hero.title_highlight')).'</span>']) !!}
                </h1>
                <p class="mt-6 text-lg leading-relaxed text-soft">
                    {{ __('proxy.hero.body') }}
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

    <section id="downloads" class="scroll-mt-32 px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div>
                <h2 class="text-crystal text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('layout.download') }}</h2>
                <p class="mt-4 max-w-2xl leading-relaxed text-soft">
                    {{ __('proxy.download') }}
                </p>
            </div>
            <div class="mt-9">
                <x-download-grid :repo="config('basalt.repos.proxy')" project="proxy" accent="warped" />
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-2">
                <div>
                    <span class="pill">{{ __('proxy.network.pill') }}</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('proxy.network.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.network.body') }}
                    </p>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.network.routes') }}
                    </p>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.network.health') }}
                    </p>
                </div>
                <div class="self-center">
                    <dl class="glass divide-y divide-line overflow-hidden rounded-2xl">
                        @foreach (__('proxy.specs') as [$label, $value])
                            <div class="flex flex-col gap-1 px-6 py-4 sm:flex-row sm:gap-6">
                                <dt class="shrink-0 text-muted sm:w-28">{{ $label }}</dt>
                                <dd class="text-soft">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-2">
                <div>
                    <span class="pill">{{ __('layout.nav.plugins') }}</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('proxy.wasm.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.wasm.body') }}
                    </p>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.wasm.api') }}
                    </p>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.wasm.limits') }}
                    </p>
                </div>
                <div class="self-center">
                    <div class="grid gap-4">
                        <article class="glass card p-6">
                            <h3 class="font-semibold tracking-tight text-ink">{{ __('proxy.cards.api.title') }}</h3>
                            <p class="mt-2.5 leading-relaxed text-soft">{{ __('proxy.cards.api.body') }}</p>
                        </article>
                        <article class="glass card p-6">
                            <h3 class="font-semibold tracking-tight text-ink">{{ __('proxy.cards.client.title') }}</h3>
                            <p class="mt-2.5 leading-relaxed text-soft">{{ __('proxy.cards.client.body') }}</p>
                        </article>
                        <article class="glass card p-6">
                            <h3 class="font-semibold tracking-tight text-ink">{{ __('proxy.cards.packages.title') }}</h3>
                            <p class="mt-2.5 leading-relaxed text-soft">{{ __('proxy.cards.packages.body') }}</p>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="max-w-3xl">
                <span class="pill">{{ __('proxy.adapters.pill') }}</span>
                <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('proxy.adapters.title') }}</h2>
                <p class="mt-5 leading-relaxed text-soft">
                    {{ __('proxy.adapters.body') }}
                </p>
                <p class="mt-5 leading-relaxed text-soft">
                    {{ __('proxy.adapters.early') }}
                </p>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-2">
                <div>
                    <span class="pill">{{ __('proxy.routing.pill') }}</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('proxy.routing.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.routing.body') }}
                    </p>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.routing.scope') }}
                    </p>
                </div>
                <div class="self-center">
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
                    <p class="mt-5 leading-relaxed text-muted">{{ __('proxy.routing.example') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-2">
                <div>
                    <span class="pill">{{ __('proxy.forwarding.pill') }}</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('proxy.forwarding.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.forwarding.body') }}
                    </p>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.forwarding.security') }}
                    </p>
                </div>
                <div class="self-center">
                    <x-code lang="toml" file="config/servers.toml">
[servers.survival]
host = "10.0.0.12"
port = 25565
protocol = "auto"
forwarding = "velocity"
secret = "replace-with-your-backend-secret"
                    </x-code>
                    <p class="mt-5 leading-relaxed text-muted">{{ __('proxy.forwarding.match') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-2">
                <div>
                    <span class="pill">{{ __('proxy.clients.pill') }}</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('proxy.clients.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.clients.body') }}
                    </p>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.clients.translation') }}
                    </p>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.clients.bedrock') }}
                    </p>
                </div>
                <div class="self-center">
                    <dl class="glass divide-y divide-line overflow-hidden rounded-2xl">
                        <div class="px-6 py-5">
                            <dt class="font-semibold text-ink">Java Edition {{ config('basalt.minecraft.current') }}</dt>
                            <dd class="mt-2 leading-relaxed text-soft">{{ __('proxy.clients.java') }}</dd>
                        </div>
                        <div class="px-6 py-5">
                            <dt class="font-semibold text-ink">Bedrock Edition {{ config('basalt.minecraft.bedrock') }}</dt>
                            <dd class="mt-2 leading-relaxed text-soft">{{ __('proxy.clients.listener') }}</dd>
                        </div>
                    </dl>
                    <a href="{{ route('docs.show', ['section' => 'proxy', 'slug' => 'bedrock-and-versions']) }}" wire:navigate class="mt-5 inline-block text-soft underline decoration-slate underline-offset-4">{{ __('proxy.clients.link') }}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-2">
                <div>
                    <span class="pill">{{ __('proxy.protection.pill') }}</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('proxy.protection.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.protection.body') }}
                    </p>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.protection.checks') }}
                    </p>
                </div>
                <div class="self-center">
                    <div class="grid gap-4">
                        <article class="glass card p-6">
                            <h3 class="font-semibold tracking-tight text-ink">{{ __('proxy.limits.admission.title') }}</h3>
                            <p class="mt-2.5 leading-relaxed text-soft">{{ __('proxy.limits.admission.body') }}</p>
                        </article>
                        <article class="glass card p-6">
                            <h3 class="font-semibold tracking-tight text-ink">{{ __('proxy.limits.backpressure.title') }}</h3>
                            <p class="mt-2.5 leading-relaxed text-soft">{{ __('proxy.limits.backpressure.body') }}</p>
                        </article>
                        <article class="glass card p-6">
                            <h3 class="font-semibold tracking-tight text-ink">{{ __('proxy.limits.balancer.title') }}</h3>
                            <p class="mt-2.5 leading-relaxed text-soft">{{ __('proxy.limits.balancer.body') }}</p>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-2">
                <div>
                    <span class="pill">{{ __('proxy.ui.pill') }}</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('proxy.ui.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.ui.body') }}
                    </p>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.ui.relay') }}
                    </p>
                </div>
                <div class="self-center">
                    <x-code lang="toml" file="config/tab_list.toml">
enabled = true

[ui]
priority = "proxy"

[profiles.default]
default = true
header = ["<bold>MY NETWORK</bold>"]
footer = [
    "<gray>Online: <white>%basalt_server_online%</white></gray>",
    "<gray>%basalt_animation_website%</gray>",
]
                    </x-code>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-2">
                <div>
                    <span class="pill">{{ __('proxy.access.pill') }}</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('proxy.access.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.access.groups') }}
                    </p>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.access.commands') }}
                    </p>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.access.custom') }}
                    </p>
                </div>
                <div class="self-center">
                    <x-code lang="toml" file="config/groups.toml">
[groups.moderator]
inherits = "default"
permissions = [
    "basalt.command.glist",
    "basalt.command.send",
    "basalt.command.kick",
    "basalt.command.ban",
]
                    </x-code>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-2">
                <div>
                    <span class="pill">{{ __('proxy.operations.pill') }}</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('proxy.operations.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.operations.body') }}
                    </p>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.operations.api') }}
                    </p>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.operations.reload') }}
                    </p>
                </div>
                <div class="self-center">
                    <x-code lang="toml" file="config/remote.toml">
[api]
enabled = true
bind = "127.0.0.1"
port = 25590

[actions]
send = true
kick = false
reload = false
                    </x-code>
                    <p class="mt-5 leading-relaxed text-muted">{{ __('proxy.operations.token') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-12 lg:grid-cols-2">
                <div>
                    <span class="pill">{{ __('server.config.pill') }}</span>
                    <h2 class="text-crystal mt-6 text-[clamp(1.6rem,3.2vw,2.2rem)] font-semibold tracking-[-.025em]">{{ __('proxy.config.title') }}</h2>
                    <p class="mt-5 leading-relaxed text-soft">
                        {{ __('proxy.config.body') }}
                    </p>
                </div>
                <div class="self-center">
                    <x-code file="config/">
proxy.toml        {!! __('proxy.config.files.proxy') !!}
servers.toml      {!! __('proxy.config.files.servers') !!}
antibot.toml      {!! __('proxy.config.files.antibot') !!}
limits.toml       {!! __('proxy.config.files.limits') !!}
remote.toml       {!! __('proxy.config.files.remote') !!}
groups.toml       {!! __('proxy.config.files.groups') !!}
commands.toml     {!! __('proxy.config.files.commands') !!}
messages.toml     {!! __('proxy.config.files.messages') !!}
server_list.toml  {!! __('proxy.config.files.server_list') !!}
tab_list.toml     {!! __('proxy.config.files.tab_list') !!}
scoreboard.toml   {!! __('proxy.config.files.scoreboard') !!}
boss_bar.toml     {!! __('proxy.config.files.boss_bar') !!}
animations.toml   {!! __('proxy.config.files.animations') !!}
                    </x-code>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 pt-8 pb-20">
        <div class="mx-auto max-w-4xl">
            <div class="glass rounded-3xl p-8 text-center md:p-14">
                <h2 class="text-crystal text-[clamp(1.7rem,3.4vw,2.4rem)] leading-tight font-semibold tracking-[-.025em]">{{ __('proxy.cta.title') }}</h2>
                <p class="mx-auto mt-5 max-w-xl leading-relaxed text-soft">
                    {{ __('proxy.cta.body') }}
                </p>
                <div class="mt-9 flex flex-wrap justify-center gap-3">
                    <a href="#downloads" class="btn btn-warped">{{ __('projects.download_name', ['name' => 'Basalt Proxy']) }}</a>
                    <a href="{{ route('docs.show', ['section' => 'proxy', 'slug' => 'introduction']) }}" wire:navigate class="btn btn-ghost">{{ __('home.read_docs') }}</a>
                </div>
            </div>
        </div>
    </section>
</div>
