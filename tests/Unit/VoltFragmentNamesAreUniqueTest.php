<?php

declare(strict_types=1);

use Modules\Cms\Tests\TestCase;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\preg_match_all;

uses(TestCase::class);

/*
 * Il nome di un frammento `@volt('...')` e' globale. Se una pagina Folio di un modulo usa lo stesso nome di quella
 * del tema, il frammento del modulo prende il posto di quello del tema anche sulla pagina del tema: il login di
 * FixCity mostrava il ripiego di User (senza limite ai tentativi, senza controllo sugli account cancellati, senza
 * «Crea un account») invece del LoginWidget (laraxot/base_fixcity_fila5#783).
 *
 * Si controlla tema per tema: due temi diversi possono usare lo stesso nome, perche' ne e' attivo uno solo.
 *
 * @see Modules/Cms/docs/README.md
 */

/**
 * @return array<string, list<string>> nome del frammento => file che lo dichiarano
 */
function voltFragmentNames(string $pagesDirectory): array
{
    $names = [];
    if (! is_dir($pagesDirectory)) {
        return $names;
    }

    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($pagesDirectory, FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        if (! $file instanceof SplFileInfo || ! str_ends_with($file->getFilename(), '.blade.php')) {
            continue;
        }
        $content = file_get_contents($file->getPathname());
        if (preg_match_all("/@volt\\('([^']+)'\\)/", $content, $matches) < 1) {
            continue;
        }
        foreach ($matches[1] as $name) {
            $names[$name][] = str_replace(base_path().'/', '', $file->getPathname());
        }
    }

    return $names;
}

test('nessun nome di frammento Volt e\' usato due volte tra le pagine di un tema e quelle dei moduli', function (): void {
    $modulePages = array_filter(glob(base_path('Modules/*/resources/views/pages'), GLOB_ONLYDIR), is_string(...));
    $themes = array_filter(glob(base_path('Themes/*/resources/views/pages'), GLOB_ONLYDIR), is_string(...));
    expect($themes)->not->toBeEmpty();

    $duplicates = [];
    foreach ($themes as $themePages) {
        $names = voltFragmentNames($themePages);
        foreach ($modulePages as $pages) {
            foreach (voltFragmentNames($pages) as $name => $files) {
                $names[$name] = [...($names[$name] ?? []), ...$files];
            }
        }
        foreach ($names as $name => $files) {
            if (count($files) > 1) {
                $duplicates[] = $name.': '.implode(', ', $files);
            }
        }
    }

    expect(array_values(array_unique($duplicates)))->toBe([]);
});
