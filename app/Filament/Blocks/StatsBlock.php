<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Blocks;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Modules\Xot\Filament\Blocks\XotBaseBlock;

class StatsBlock extends XotBaseBlock
{
    public static function getBlockSchema(): array
    {
        return [
            TextInput::make('title')->label(__('cms::hardcoded_ui.title'))->required(),
            Repeater::make('stats')
                ->label(__('cms::hardcoded_ui.statistics'))
                ->schema([
                    TextInput::make('number')->label(__('cms::hardcoded_ui.number'))->required(),
                    TextInput::make('label')->label(__('cms::hardcoded_ui.label'))->required(),
                ])
                ->defaultItems(3)
                ->reorderable()
                ->collapsible()
                ->grid(3)
                ->maxItems(6),
        ];
    }
}
