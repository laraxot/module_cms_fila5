<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources\PageResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Filament\Schemas\Components\Section;
use Modules\Cms\Filament\Fields\PageContentBuilder;
use Modules\Cms\Filament\Traits\HasCmsSlugFields;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class PageForm extends XotBaseResourceForm
{
    use HasCmsSlugFields;

    /**
     * @return array<int|string, SchemaComponent>
     */
    public function getFormSchema(): array
    {
        return [
            ...$this->slugFields('title'),
            // Come appare la pagina su Google (vedi Cms Head): vuoti = titolo e primo testo della pagina
            'seo' => Section::make('seo')->heading(__('cms::page.fields.seo.label'))->description(__('cms::page.fields.seo.helper_text'))->schema([
                'meta_title' => TextInput::make('meta_title')->label(__('cms::page.fields.meta_title.label'))->helperText(__('cms::page.fields.meta_title.helper_text'))->maxLength(70),
                'meta_description' => Textarea::make('meta_description')->label(__('cms::page.fields.meta_description.label'))->helperText(__('cms::page.fields.meta_description.helper_text'))->rows(2)->maxLength(170),
                'schema_type' => Select::make('schema_type')->label(__('cms::page.fields.schema_type.label'))->helperText(__('cms::page.fields.schema_type.helper_text'))->options(self::schemaTypes()),
            ])->collapsible()->collapsed(),
            'content' => Section::make('Content')->schema([
                PageContentBuilder::make('content_blocks')->columnSpanFull(),
            ]),
            'sidebar' => Section::make('Sidebar')->schema([
                PageContentBuilder::make('sidebar_blocks')->columnSpanFull(),
            ]),
            'footer' => Section::make('Footer')->schema([
                PageContentBuilder::make('footer_blocks')->columnSpanFull(),
            ]),
        ];
    }

    /**
     * Tipi schema.org di pagina che il sito dichiara (Cms Head); vuoto = deciso dalla rotta.
     *
     * @return array<string, string>
     */
    public static function schemaTypes(): array
    {
        return [
            'CollectionPage' => 'CollectionPage',
            'AboutPage' => 'AboutPage',
            'ContactPage' => 'ContactPage',
            'FAQPage' => 'FAQPage',
            'ItemPage' => 'ItemPage',
        ];
    }
}
