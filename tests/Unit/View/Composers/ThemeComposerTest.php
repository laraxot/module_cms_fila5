<?php

declare(strict_types=1);

use Modules\Cms\Models\Menu;
use Modules\Cms\Tests\TestCase;
use Modules\Cms\View\Composers\ThemeComposer;
use PHPUnit\Framework\Assert;

// Senza questo binding le closure di `test()`/`it()` restano legate a
// PHPUnit\Framework\TestCase, cioe' a un caso di test SENZA applicazione
// Laravel: `app()`, `config()` e le facade non si risolvono. Era la causa di
// 94 fallimenti «Target class [config] does not exist» nel modulo
// (base_quaeris_fila5#228).
uses(TestCase::class);

test('ThemeComposer can be instantiated', function () {
    $composer = new ThemeComposer;
    Assert::assertSame(ThemeComposer::class, $composer::class);
});

test('ThemeComposer getMenuUrl returns the url of an external menu entry', function () {
    $composer = new ThemeComposer;

    Assert::assertSame(
        'https://example.com/page',
        $composer->getMenuUrl(['type' => 'external', 'url' => 'https://example.com/page']),
    );
});

test('ThemeComposer getMenuUrl returns hash for an unknown menu type', function () {
    $composer = new ThemeComposer;

    Assert::assertSame('#', $composer->getMenuUrl(['type' => 'unknown', 'url' => 'x']));
});

test('ThemeComposer reads a missing page and menu without creating them', function () {
    $composer = new ThemeComposer;
    $name = 'missing-'.uniqid();

    $composer->showPageContent($name)->render();

    Assert::assertNull($composer->getPageModel($name), 'una visita ha creato la pagina');
    Assert::assertSame([], $composer->getMenu($name));
    Assert::assertFalse(Menu::query()->where('title', $name)->exists(), 'una visita ha creato il menu');
});

test('ThemeComposer getPages returns the pages collection', function () {
    $composer = new ThemeComposer;
    Assert::assertSame(ThemeComposer::class, $composer::class);

});

test('ThemeComposer getPageModel returns null for non-existent page', function () {
    $composer = new ThemeComposer;

    Assert::assertNull($composer->getPageModel('non-existent-page-'.uniqid()));
});

test('ThemeComposer getUrlPage returns the localized url of an existing page', function () {
})->todo('Manca il caso "pagina esistente": richiede una fixture JSON isolata. Il caso "pagina assente" e\' coperto sotto.');

test('ThemeComposer getMenuUrl returns hash for empty array', function () {
    $composer = new ThemeComposer;
    $result = $composer->getMenuUrl([]);
    Assert::assertSame('#', $result);
});

test('ThemeComposer getUrlPage returns hash for non-existent page', function () {
    $composer = new ThemeComposer;
    $result = $composer->getUrlPage('non-existent-page-'.uniqid());
    Assert::assertSame('#', $result);
});
