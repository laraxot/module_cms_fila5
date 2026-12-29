<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources\AttachmentResource\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\Cms\Enums\AttachmentDiskEnum;
use Modules\Cms\Models\Attachment;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class AttachmentsTable extends XotBaseResourceTable
{
    public function getTableColumns(): array
    {
        return [
            'title' => TextColumn::make('title')->searchable()->sortable(),
            'description' => TextColumn::make('description')->limit(50),
            'slug' => TextColumn::make('slug'),
            'disk' => TextColumn::make('disk')->badge()->formatStateUsing(
                static fn (?string $state): ?string => AttachmentDiskEnum::tryFrom((string) $state)?->getLabel() ?? $state,
            ),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('cms::attachments.table.empty_heading'))
            ->emptyStateDescription(__('cms::attachments.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'disk' => SelectFilter::make('disk')
                ->label(__('cms::attachments.filters.disk.label'))
                ->options(static fn (): array => Attachment::query()->distinct()->whereNotNull('disk')->orderBy('disk')->pluck('disk', 'disk')->toArray())
                ->multiple(),
        ];
    }
}
