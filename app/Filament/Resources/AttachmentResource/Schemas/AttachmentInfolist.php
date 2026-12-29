<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources\AttachmentResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Illuminate\Contracts\Support\Htmlable;
use Modules\Cms\Enums\AttachmentDiskEnum;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

class AttachmentInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<int|string, Component|Htmlable|string>
     */
    public function getInfolistSchema(): array
    {
        return [
            'title' => TextEntry::make('title'),
            'description' => TextEntry::make('description'),
            'slug' => TextEntry::make('slug'),
            'disk' => TextEntry::make('disk')->badge()->formatStateUsing(
                static fn (?string $state): ?string => AttachmentDiskEnum::tryFrom((string) $state)?->getLabel() ?? $state,
            ),
            'attachment' => TextEntry::make('attachment'),
        ];
    }
}
