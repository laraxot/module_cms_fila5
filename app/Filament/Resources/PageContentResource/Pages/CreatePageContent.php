<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources\PageContentResource\Pages;

use Modules\Cms\Filament\Resources\PageContentResource;
use Modules\Lang\Filament\Resources\Pages\LangBaseCreateRecord;

/**
 * Pagina traducibile come le altre del modulo: senza, il form riceveva l'array delle lingue («[object Object]»).
 */
class CreatePageContent extends LangBaseCreateRecord
{
    protected static string $resource = PageContentResource::class;
}
