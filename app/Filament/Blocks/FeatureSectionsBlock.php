<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Blocks;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Modules\Xot\Filament\Blocks\XotBaseBlock;

class FeatureSectionsBlock extends XotBaseBlock
{
    public static function getBlockSchema(): array
    {
        return [
            TextInput::make('title')->label(__('cms::hardcoded_ui.title'))->required(),
            Repeater::make('sections')
                ->label(__('cms::hardcoded_ui.sections'))
                ->schema([
                    TextInput::make('title')->label(__('cms::hardcoded_ui.title'))->required(),
                    TextInput::make('description')->label(__('cms::hardcoded_ui.description'))->required(),
                    Select::make('icon')
                        ->label(__('cms::hardcoded_ui.icon'))
                        ->options([
                            'heroicon-o-shield-check' => 'Scudo',
                            'heroicon-o-heart' => 'Cuore',
                            'heroicon-o-hand-raised' => 'Mano',
                            'heroicon-o-star' => 'Stella',
                            'heroicon-o-lightbulb' => 'Lampadina',
                            'heroicon-o-academic-cap' => 'Laurea',
                            'heroicon-o-clock' => 'Orologio',
                            'heroicon-o-chart-bar' => 'Grafico',
                            'heroicon-o-cog' => 'Ingranaggio',
                            'heroicon-o-users' => 'Utenti',
                        ])
                        ->required(),
                ])
                ->defaultItems(3)
                ->reorderable()
                ->collapsible()
                ->grid(3),
        ];
    }
}
