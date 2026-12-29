<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Blocks;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Modules\Xot\Filament\Blocks\XotBaseBlock;

class NavigationBlock extends XotBaseBlock
{
    public static function getBlockSchema(): array
    {
        return [
            Repeater::make('items')
                ->label(__('cms::hardcoded_ui.menu_items'))
                ->schema([
                    TextInput::make('label')->label(__('cms::hardcoded_ui.label'))->required(),
                    TextInput::make('url')->label(__('cms::hardcoded_ui.url'))->required(),
                    Select::make('type')
                        ->label(__('cms::hardcoded_ui.type'))
                        ->options([
                            'link' => 'Link',
                            'button' => 'Pulsante',
                            'dropdown' => 'Menu a tendina',
                        ])
                        ->default('link')
                        ->live(),
                    Select::make('style')
                        ->label(__('cms::hardcoded_ui.style'))
                        ->options([
                            'default' => 'Default',
                            'primary' => 'Primario',
                            'secondary' => 'Secondario',
                        ])
                        ->default('default')
                        ->visible(fn (Get $get) => $get('type') === 'button'),
                    Repeater::make('children')
                        ->label(__('cms::hardcoded_ui.submenu'))
                        ->schema([
                            TextInput::make('label')->label(__('cms::hardcoded_ui.label'))->required(),
                            TextInput::make('url')->label(__('cms::hardcoded_ui.url'))->required(),
                            Select::make('type')
                                ->label(__('cms::hardcoded_ui.type'))
                                ->options([
                                    'link' => 'Link',
                                    'button' => 'Pulsante',
                                ])
                                ->default('link'),
                        ])
                        ->visible(fn (Get $get) => $get('type') === 'dropdown')
                        ->collapsible(),
                ])
                ->collapsible()
                ->reorderable(),
            Select::make('alignment')
                ->label(__('cms::hardcoded_ui.alignment'))
                ->options([
                    'start' => 'Sinistra',
                    'center' => 'Centro',
                    'end' => 'Destra',
                ])
                ->default('start'),
            Select::make('orientation')
                ->label(__('cms::hardcoded_ui.orientation'))
                ->options([
                    'horizontal' => 'Orizzontale',
                    'vertical' => 'Verticale',
                ])
                ->default('horizontal'),
        ];
    }

    public static function getBlockLabel(): string
    {
        return \trans_string('cms::blocks.navigation.label') ?: 'Navigation Block';
    }
}
