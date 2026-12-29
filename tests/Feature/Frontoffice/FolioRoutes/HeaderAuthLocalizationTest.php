<?php

declare(strict_types=1);

use Modules\Cms\Tests\TestCase;

uses(TestCase::class);

beforeEach(function (): void {
    config(['auth.registration_enabled' => true]);
});

/*
 * Un ospite vede "accedi" e "registrati" nella lingua dell'URL, con link localizzati. Le parole si leggono dalla pagina: se la
 * lingua ricadesse sull'italiano i due testi sarebbero uguali, ed e' proprio il difetto che il test deve vedere.
 */
it('localizes the guest auth links', function (string $page): void {
    $locales = array_keys(config()->array('laravellocalization.supportedLocales'));
    expect($locales)->toContain('it')->and(count($locales))->toBeGreaterThan(1);

    $texts = [];
    foreach ($locales as $locale) {
        $html = (string) cmsGet('/'.$locale.$page)->assertOk()->assertSee('lang="'.$locale.'"', false)->getContent();
        $texts[$locale] = TestCase::localizedLinkText($html, (string) $locale, 'auth/register');
    }

    foreach (array_diff($locales, ['it']) as $locale) {
        expect($texts[$locale])->not->toBe($texts['it'], "`{$locale}` ricade sull'italiano");
    }
})->with(['home' => [''], 'login' => ['/auth/login']]);
