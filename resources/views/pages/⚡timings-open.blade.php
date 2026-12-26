<?php

use Illuminate\View\View;
use Livewire\Component;

new class extends Component
{
    public function rendering(View $view): void
    {
        $view->title(__('timings.open_title'));
    }
};
?>

<div class="px-3">
    <div class="mx-auto max-w-[96rem] pt-10 pb-16">
        <div class="mb-3 px-1">
            <span class="pill">{{ __('timings.title') }}</span>
        </div>

        <div wire:ignore data-timings-viewer data-local data-strings="{{ json_encode(__('timings.viewer')) }}"></div>
    </div>
</div>
