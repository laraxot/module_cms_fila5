<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Modules\Cms\Providers\CmsServiceProvider;
use Modules\Cms\Tests\TestCase;

uses(TestCase::class);

/*
 * Domini con e senza tema pubblico condividono la cartella delle viste compilate: con lo stesso nome di file il
 * layout scelto dal primo dominio valeva per tutti e il sito rispondeva 500 (#1315).
 */
test('il nome delle viste compilate dipende dal tema registrato', function (): void {
    expect(CmsServiceProvider::compiledViewExtension(false, 'Zero'))->toBe('php')
        ->and(CmsServiceProvider::compiledViewExtension(true, 'Zero'))->toBe('zero.php')
        ->and(CmsServiceProvider::compiledViewExtension(true, 'Altro Tema'))->toBe('altro-tema.php');
});

test('il compilatore usa davvero il nome legato al tema del dominio', function (): void {
    $extension = config()->string('view.compiled_extension');

    expect($extension)->toEndWith('php')
        ->and(Blade::getCompiledPath('/percorso/sintetico.blade.php'))->toEndWith('.'.$extension);
});
