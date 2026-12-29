<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources\PageContentResource\Pages;

use Filament\Actions\EditAction;
use Modules\Cms\Filament\Resources\PageContentResource;
use Modules\Lang\Filament\Resources\Pages\LangBaseViewRecord;

/**
 * Pagina traducibile come le altre del modulo: senza, il form riceveva l'array delle lingue («[object Object]»).
 */
class ViewPageContent extends LangBaseViewRecord
{
    protected static string $resource = PageContentResource::class;

    protected function getHeaderActions(): array
    {
        return [...parent::getHeaderActions(), 'edit' => EditAction::make()];
    }
}
