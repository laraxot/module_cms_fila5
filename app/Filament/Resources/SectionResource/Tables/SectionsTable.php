<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources\SectionResource\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class SectionsTable extends XotBaseResourceTable
{
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'slug' => TextColumn::make('slug'),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('cms::sections.table.empty_heading'))
            ->emptyStateDescription(__('cms::sections.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
