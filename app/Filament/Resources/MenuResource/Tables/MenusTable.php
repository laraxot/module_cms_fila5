<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources\MenuResource\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class MenusTable extends XotBaseResourceTable
{
    public function getTableColumns(): array
    {
        return [
            'title' => TextColumn::make('title')->searchable()->sortable(),
            'parent_id' => TextColumn::make('parent_id')->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('cms::menus.table.empty_heading'))
            ->emptyStateDescription(__('cms::menus.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'parent_id' => TernaryFilter::make('parent_id')
                ->label(__('cms::menus.filters.parent_id.label'))
                ->queries(
                    true: static fn (Builder $query): Builder => $query->whereNotNull('parent_id'),
                    false: static fn (Builder $query): Builder => $query->whereNull('parent_id'),
                ),
        ];
    }
}
