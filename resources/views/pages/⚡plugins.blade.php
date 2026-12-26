<?php

use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Plugins')] class extends Component
{
};
?>

<div class="px-4">
    <div class="mx-auto flex min-h-[62vh] max-w-2xl items-center justify-center py-24">
        <div class="glass w-full overflow-hidden p-10 text-center md:p-14">
            <span class="absolute inset-x-0 top-0 h-0.5 bg-crimson" aria-hidden="true"></span>
            <h1 class="heading-page">
                Plugins
            </h1>

            <p class="soon-pill mt-8">{{ __('plugins.soon') }}</p>

            <p class="mt-10 leading-relaxed text-muted">
                {{ __('plugins.body') }}
            </p>
        </div>
    </div>
</div>
