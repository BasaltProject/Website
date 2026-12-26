<?php

use Illuminate\View\View;
use Livewire\Component;

new class extends Component
{
    public function rendering(View $view): void
    {
        $view->title(__('layout.nav.projects'));
    }

    public function projects(): array
    {
        return [
            [
                'name' => 'Basalt Server',
                'tagline' => __('home.products.server.tagline'),
                'body' => __('projects.server_body'),
                'route' => 'projects.server',
                'repo' => config('basalt.repos.server'),
            ],
            [
                'name' => 'Basalt Proxy',
                'tagline' => __('home.products.proxy.tagline'),
                'body' => __('projects.proxy_body'),
                'route' => 'projects.proxy',
                'repo' => config('basalt.repos.proxy'),
            ],
        ];
    }
};
?>

<div>
    <section class="px-4">
        <div class="mx-auto max-w-6xl pt-10 pb-16">
            <div class="max-w-3xl">
                <span class="pill">{{ __('layout.nav.projects') }}</span>
                <h1 class="text-crystal mt-7 text-[clamp(2.3rem,5.5vw,3.8rem)] leading-[1.06] font-semibold tracking-[-.03em]">
                    {{ __('projects.title') }}
                </h1>
                <p class="mt-6 text-lg leading-relaxed text-soft">
                    {{ __('projects.intro') }}
                </p>
            </div>

            <div class="mt-14 grid gap-5 lg:grid-cols-2">
                @foreach ($this->projects() as $index => $project)
                    @php $proxy = $index === 1; @endphp
                    <article class="glass card flex flex-col overflow-hidden p-8 md:p-10">
                        <span class="absolute inset-x-0 top-0 h-0.5 {{ $proxy ? 'bg-warped' : 'bg-crimson' }}" aria-hidden="true"></span>
                        <h2 class="text-2xl font-semibold tracking-tight text-ink">{{ $project['name'] }}</h2>
                        <p class="mt-1.5 text-sm text-muted">{{ $project['tagline'] }}</p>
                        <p class="mt-6 leading-relaxed text-soft">{{ $project['body'] }}</p>

                        <div class="mt-auto flex flex-wrap gap-3 pt-9">
                            <a href="{{ route($project['route']) }}" wire:navigate class="btn {{ $proxy ? 'btn-warped' : 'btn-primary' }} py-2.5 text-sm">{{ __('projects.downloads') }}</a>
                            <a href="{{ $project['repo'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost py-2.5 text-sm">
                                <x-icon.github />
                                {{ __('home.projects.source') }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="px-4 py-16">
        <div class="mx-auto max-w-4xl">
            <div class="glass rounded-3xl p-8 text-center md:p-14">
                <h2 class="text-crystal text-[clamp(1.5rem,3vw,2rem)] font-semibold tracking-[-.025em]">{{ __('projects.github.title') }}</h2>
                <p class="mx-auto mt-5 max-w-xl leading-relaxed text-soft">
                    {{ __('projects.github.body') }}
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    @foreach (['server' => 'Server', 'proxy' => 'Proxy', 'wire' => 'Wire', 'documentation' => __('layout.footer.documentation')] as $key => $label)
                        <a href="{{ config("basalt.repos.$key") }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost py-2.5 text-sm">
                            <x-icon.github />
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>
