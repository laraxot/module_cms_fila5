<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources\PageContentResource\Schemas;

use Filament\Schemas\Components\Component as SchemaComponent;
use Filament\Schemas\Components\Section;
use Modules\Cms\Filament\Fields\PageContentBuilder;
use Modules\Cms\Filament\Traits\HasCmsSlugFields;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class PageContentForm extends XotBaseResourceForm
{
    use HasCmsSlugFields;

    /**
     * @return array<int|string, SchemaComponent>
     */
    public function getFormSchema(): array
    {
        return [
            ...$this->slugFields('name'),
            'content' => Section::make('Content')->schema([
                PageContentBuilder::make('blocks')->columnSpanFull(),
            ]),
        ];
    }
}
