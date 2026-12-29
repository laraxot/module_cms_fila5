<?php

declare(strict_types=1);

use Modules\Cms\Filament\Pages\Themes;
use Modules\Cms\Tests\TestCase;
use Modules\Tenant\Actions\Config\SaveTenantConfigAction;
use PHPUnit\Framework\Assert;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

// Senza questo binding le closure di `test()`/`it()` restano legate a
// PHPUnit\Framework\TestCase, cioe' a un caso di test SENZA applicazione
// Laravel: `app()`, `config()` e le facade non si risolvono. Era la causa di
// 94 fallimenti «Target class [config] does not exist» nel modulo
// (base_quaeris_fila5#228).
uses(TestCase::class);

test('Themes page can be instantiated', function () {
    Assert::assertSame(Themes::class, (new Themes)::class);

});

test('Themes page has themes property', function () {
    $page = new Themes;
    $reflection = new ReflectionClass($page);
    $property = $reflection->getProperty('themes');
    $property->setAccessible(true);

    Assert::assertIsArray($property->getValue($page));
});

test('un tema che non esiste non si attiva e la configurazione non viene toccata', function (): void {
    $save = Mockery::mock(SaveTenantConfigAction::class);
    $save->shouldNotReceive('execute');
    app()->instance(SaveTenantConfigAction::class, $save);

    foreach (['inesistente', '../config', ''] as $name) {
        expect(static fn () => (new Themes)->changePubTheme($name))->toThrow(NotFoundHttpException::class);
    }
});

test('un tema installato si attiva col nome della sua cartella', function (): void {
    $save = Mockery::mock(SaveTenantConfigAction::class);
    $save->shouldReceive('execute')->once()->with('xra', ['pub_theme' => 'Zero']);
    app()->instance(SaveTenantConfigAction::class, $save);

    (new Themes)->changePubTheme('Zero');
});
