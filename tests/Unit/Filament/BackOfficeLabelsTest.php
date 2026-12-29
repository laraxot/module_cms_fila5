<?php

declare(strict_types=1);

use Modules\Cms\Filament\Clusters\Appearance;
use Modules\Cms\Filament\Fields\PageContentBuilder;
use Modules\Cms\Filament\Resources\MenuResource;
use Modules\Cms\Filament\Resources\PageContentResource;
use Modules\Cms\Filament\Resources\PageContentResource\Pages\CreatePageContent;
use Modules\Cms\Filament\Resources\PageContentResource\Pages\EditPageContent;
use Modules\Cms\Filament\Resources\PageContentResource\Pages\ViewPageContent;
use Modules\Cms\Filament\Resources\PageResource;
use Modules\Cms\Filament\Resources\SectionResource;
use Modules\Cms\Tests\TestCase;
use Modules\Lang\Filament\Resources\Pages\LangBaseCreateRecord;
use Modules\Lang\Filament\Resources\Pages\LangBaseEditRecord;
use Modules\Lang\Filament\Resources\Pages\LangBaseViewRecord;

use function Safe\class_parents;

uses(TestCase::class);

it('names the resources in Italian, singular in the cards and plural in the lists', function (): void {
    app()->setLocale('it');

    expect(PageResource::getModelLabel())->toBe('pagina')
        ->and(PageResource::getPluralModelLabel())->toBe('Pagine')
        ->and(SectionResource::getModelLabel())->toBe('sezione')
        ->and(PageContentResource::getModelLabel())->toBe('contenuto di pagina')
        ->and(MenuResource::getPluralModelLabel())->toBe('Menu')
        ->and(Appearance::getClusterBreadcrumb())->toBe('Aspetto del sito');
});

/*
 * `name` e `blocks` sono traducibili: con le pagine base di Xot il form riceveva l'array delle lingue,
 * mostrava «[object Object]» e lo salvava al posto del nome.
 */
it('opens page contents with the translatable pages', function (): void {
    expect(class_parents(CreatePageContent::class))->toContain(LangBaseCreateRecord::class)
        ->and(class_parents(EditPageContent::class))->toContain(LangBaseEditRecord::class)
        ->and(class_parents(ViewPageContent::class))->toContain(LangBaseViewRecord::class);
});

it('shows saved blocks by name, never as raw json', function (): void {
    app()->setLocale('it');

    expect(PageContentBuilder::blockLabels([['type' => 'paragraph', 'data' => []], ['type' => 'tipo_ignoto'], 'x']))
        ->toBe(['Paragrafo', 'Tipo Ignoto'])
        ->and(PageContentBuilder::blockLabels(null))->toBe([]);
});
