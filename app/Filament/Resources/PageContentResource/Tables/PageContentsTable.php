<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources\PageContentResource\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class PageContentsTable extends XotBaseResourceTable
{
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'slug' => TextColumn::make('slug')->searchable()->sortable(),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('cms::page_contents.table.empty_heading'))
            ->emptyStateDescription(__('cms::page_contents.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
