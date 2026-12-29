<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Blocks;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Modules\Xot\Filament\Blocks\XotBaseBlock;

class CtaBlock extends XotBaseBlock
{
    public static function getBlockSchema(): array
    {
        return [
            TextInput::make('title')->label(__('cms::hardcoded_ui.title'))->required(),
            Textarea::make('description')->label(__('cms::hardcoded_ui.description'))->required(),
            TextInput::make('button_text')->label(__('cms::hardcoded_ui.button_text'))->required(),
            TextInput::make('button_link')
                ->label(__('cms::hardcoded_ui.button_link'))
                ->required()
                ->url(),
        ];
    }
}
