<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources\PageContentResource\Pages;

use Filament\Actions\ViewAction;
use Modules\Cms\Filament\Resources\PageContentResource;
use Modules\Lang\Filament\Resources\Pages\LangBaseEditRecord;

/**
 * Pagina traducibile come le altre del modulo: senza, il form riceveva l'array delle lingue («[object Object]»).
 */
class EditPageContent extends LangBaseEditRecord
{
    protected static string $resource = PageContentResource::class;

    protected function getHeaderActions(): array
    {
        return ['view' => ViewAction::make(), ...parent::getHeaderActions()];
    }
}
