<?php

declare(strict_types=1);

?>
<x-filament::page>
    @if(count($themes))
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($themes as $theme)
        <x-filament::section :heading="$theme['info']['name']" :description="$theme['info']['description']">
            @if (config('xra.pub_theme') === $theme['folder'])
                <x-filament::badge color="success">
                    {{ __('cms::themes_page.active.label') }}
                </x-filament::badge>
            @else
                <x-filament::button wire:click="changePubTheme({{ Js::from($theme['folder']) }})">
                    {{ __('cms::themes_page.actions.activate.label') }}
                </x-filament::button>
            @endif
        </x-filament::section>
        @endforeach
    </div>
    @else
        <div>
            <div class="flex justify-center">
                <x-filament::icon icon="heroicon-o-x-circle" class="h-16 w-16 text-danger-500" />
            </div>
            <p class="text-gray-500 text-center">
                {{ __('cms::themes_page.empty.no_themes.message') }}
            </p>
        </div>
    @endif

</x-filament::page>
