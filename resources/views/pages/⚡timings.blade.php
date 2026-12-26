<?php

use App\Support\TimingReports;
use Illuminate\View\View;
use Livewire\Component;

new class extends Component
{
    public string $key = '';

    public function rendering(View $view): void
    {
        $view->title(__('timings.title'));
    }

    public function mount(string $key): void
    {
        abort_unless(TimingReports::validKey($key) && TimingReports::raw($key) !== null, 404);

        $this->key = $key;
    }
};
?>

<div class="px-3">
    <div class="mx-auto max-w-[96rem] pt-10 pb-16">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-3 px-1">
            <span class="pill">{{ __('timings.title') }}</span>
            <a href="{{ route('timings.download', ['key' => $key]) }}" class="btn btn-ghost px-4 py-2 text-sm" download>
                <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 2v9M4.5 7.5 8 11l3.5-3.5M3 13.5h10"/></svg>
                {{ __('timings.download') }}
            </a>
        </div>

        {{-- The viewer builds everything inside this node, so Livewire must leave it alone. --}}
        <div wire:ignore data-timings-viewer data-src="{{ route('timings.data', ['key' => $key]) }}" data-strings="{{ json_encode(__('timings.viewer')) }}">
            <p class="py-24 text-center text-sm text-muted">{{ __('timings.loading') }}</p>
        </div>

        <p class="mt-12 px-1 text-xs text-muted">{{ __('timings.retention', ['days' => \App\Support\TimingReports::RETENTION_DAYS]) }}</p>
    </div>
</div>
