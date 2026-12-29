<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Traits;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

trait HasCmsSlugFields
{
    /**
     * Keep field construction in the resource form context for automatic translations.
     *
     * @return array<string, TextInput>
     */
    protected function slugFields(string $name): array
    {
        return [
            $name => TextInput::make($name)
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(static function (Set $set, Get $get, ?string $state): void {
                    if ($state === null || $state === '' || $get('slug')) {
                        return;
                    }

                    $set('slug', Str::slug($state));
                }),
            'slug' => TextInput::make('slug')
                ->required()
                ->afterStateUpdated(static fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
        ];
    }
}
