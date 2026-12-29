<?php

declare(strict_types=1);

namespace Modules\Cms\Tests\Unit\Support;

use Laravel\Folio\FolioManager;
use Laravel\Folio\MountPath;
use Modules\Cms\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\parse_url;

uses(TestCase::class);

/**
 * DCP-123: le rotte Folio hanno lo stesso nome in ogni lingua e vinceva l'ultima registrata (`it`),
 * quindi `route('container0.view')` rimandava a `/it/...` anche da `/en`, `/de`, `/es`.
 *
 * @return list<string>
 */
function localizedFolioLocales(): array
{
    $supported = config('laravellocalization.supportedLocales');
    Assert::assertIsArray($supported);

    return array_values(array_map(strval(...), array_keys($supported)));
}

/** @return list<string> */
function mountedFolioUris(): array
{
    return array_values(array_unique(array_map(
        static fn (MountPath $path): string => $path->baseUri,
        app(FolioManager::class)->mountPaths(),
    )));
}

test('un sito senza front office non monta nessuna pagina di lingua', function (): void {
    Assert::assertContains('/it', mountedFolioUris());

    TestCase::remountFolioPages(true);

    foreach (localizedFolioLocales() as $locale) {
        Assert::assertNotContains('/'.$locale, mountedFolioUris());
    }
});

describe('Localized Folio named routes', function (): void {
    test('una rotta con parametro usa il prefisso della lingua corrente', function (): void {
        $original = app()->getLocale();

        foreach (localizedFolioLocales() as $locale) {
            app()->setLocale($locale);

            $url = route('password.reset', ['token' => 'abc'], false);

            Assert::assertSame('/'.$locale.'/auth/password/abc', $url, "locale {$locale}");
        }

        app()->setLocale($original);
    });

    test('una rotta senza parametri usa il prefisso della lingua corrente', function (): void {
        $original = app()->getLocale();

        foreach (localizedFolioLocales() as $locale) {
            app()->setLocale($locale);

            Assert::assertSame('/'.$locale.'/auth/password/reset', route('password.request', [], false), "locale {$locale}");
        }

        app()->setLocale($original);
    });

    test('l\'URL assoluto mantiene host e cambia solo il prefisso lingua', function (): void {
        $original = app()->getLocale();
        app()->setLocale('en');

        $url = route('password.reset', ['token' => 'abc']);

        Assert::assertSame('/en/auth/password/abc', parse_url($url, PHP_URL_PATH));
        Assert::assertSame(parse_url(url('/'), PHP_URL_HOST), parse_url($url, PHP_URL_HOST));

        app()->setLocale($original);
    });
});
