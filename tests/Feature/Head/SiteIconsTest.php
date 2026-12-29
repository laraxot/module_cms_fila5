<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Modules\Cms\Tests\TestCase;
use Modules\Xot\Datas\MetatagData;

uses(TestCase::class);

/*
 * Cms\View\Components\Head linka le icone dichiarate dal tenant (metatag.php: favicon, favicon_svg, apple_touch_icon,
 * web_manifest) prima di quelle del tema e del public root. ADR Cms 0005-tenant-site-icons.
 */

/** @param array<string, mixed> $overrides */
function cmsUseMetatag(array $overrides): void
{
    $data = MetatagData::make()->toArray();
    $instance = new ReflectionProperty(MetatagData::class, 'instance');
    $instance->setValue(null, MetatagData::from([...$data, ...$overrides]));
}

/** Il componente che emette le icone: quale layout lo usa dipende dal tema del progetto. */
function cmsHeadHtml(): string
{
    return Blade::render('<x-cms::head />');
}

afterEach(function (): void {
    File::deleteDirectory(public_path('assets').'/cms-site-icons-test');
    (new ReflectionProperty(MetatagData::class, 'instance'))->setValue(null, null);
});

test('the head links the icons the tenant declares, the SVG one included', function (): void {
    // Le icone si linkano solo se il file esiste nel public root.
    foreach (['favicon.ico', 'favicon.svg', 'apple-touch-icon.png', 'site.webmanifest'] as $icon) {
        File::ensureDirectoryExists(public_path('assets').'/cms-site-icons-test');
        File::put(public_path('assets').'/cms-site-icons-test/'.$icon, 'x');
    }

    cmsUseMetatag([
        'favicon' => '/assets/cms-site-icons-test/favicon.ico',
        'favicon_svg' => '/assets/cms-site-icons-test/favicon.svg',
        'apple_touch_icon' => '/assets/cms-site-icons-test/apple-touch-icon.png',
        'web_manifest' => '/assets/cms-site-icons-test/site.webmanifest',
    ]);

    expect(cmsHeadHtml())
        ->toContain('<link rel="icon" href="'.asset('assets/cms-site-icons-test/favicon.ico').'" sizes="32x32">')
        ->toContain('<link rel="icon" href="'.asset('assets/cms-site-icons-test/favicon.svg').'" type="image/svg+xml">')
        ->toContain('<link rel="apple-touch-icon" href="'.asset('assets/cms-site-icons-test/apple-touch-icon.png').'" sizes="180x180">')
        ->toContain('<link rel="manifest" href="'.asset('assets/cms-site-icons-test/site.webmanifest').'">');
});

test('without tenant icons the head falls back to the public root favicon, as before', function (): void {
    cmsUseMetatag(['favicon' => 'xot::img/favicon.ico', 'favicon_svg' => null, 'apple_touch_icon' => null, 'web_manifest' => null]);

    $html = cmsHeadHtml();

    expect($html)->toContain('<link rel="icon" href="'.asset('favicon.ico').'">')
        ->and($html)->not->toContain('<link rel="icon" href="'.asset('assets/cms-site-icons-test/favicon.svg'))
        ->and($html)->not->toContain('/assets/cms-site-icons-test/');
});

test('a declared icon that does not exist, or leaves the public root, is never linked', function (string $path): void {
    cmsUseMetatag(['favicon_svg' => $path]);

    expect(cmsHeadHtml())->not->toContain('type="image/svg+xml">');
})->with([
    'missing file' => ['/assets/cms-site-icons-test/missing.svg'],
    'module asset notation' => ['xot::img/favicon.svg'],
    'path traversal' => ['/img/../../laravel/.env'],
]);
