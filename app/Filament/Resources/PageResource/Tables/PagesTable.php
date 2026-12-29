<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources\PageResource\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\Cms\Models\Page;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class PagesTable extends XotBaseResourceTable
{
    public function getTableColumns(): array
    {
        return [
            'title' => TextColumn::make('title')->searchable()->sortable(),
            'slug' => TextColumn::make('slug'),
            'description' => TextColumn::make('description')->limit(50),
            'middleware' => TextColumn::make('middleware')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('cms::pages.table.empty_heading'))
            ->emptyStateDescription(__('cms::pages.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'middleware' => SelectFilter::make('middleware')
                ->label(__('cms::pages.filters.middleware.label'))
                ->options(static fn (): array => Page::query()->distinct()->whereNotNull('middleware')->orderBy('middleware')->pluck('middleware', 'middleware')->toArray())
                ->multiple(),
        ];
    }
}
