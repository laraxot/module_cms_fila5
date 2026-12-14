---
tags: [documentation]
qmd: "7.1.phpstan paramtype coverage.story"
issues: []
discussions: []
title: "CMS-7.1: PHPStan — dichiarare i param type mancanti (gate typeCoverage 99 % full-tree)"
type: story
module: Cms
epic: "7 - PHPStan contracts"
story_id: "CMS-7.1"
slug: phpstan-paramtype-coverage
status: ready-for-dev
points: 2
created: 2026-09-03
updated: 2026-09-03
repository: git@github.com:laraxot/module_cms_fila5.git
related:
  - "../../../Xot/docs/stories/17.17.phpstan-modules-typecoverage-zero.story.md"
  - "../../../../../bashscripts/ai/wiki/memories/typecoverage-global-threshold-full-tree-only.md"
---

# CMS-7.1 — Param type mancanti nel modulo Cms

## GitHub (tracciamento)

| Artefatto | URL |
|---|---|
| Issue (base) | https://github.com/laraxot/base_techplanner_fila5/issues/55 |
| Issue (module_cms_fila5) | https://github.com/laraxot/module_cms_fila5/issues/51 |

## User story

Come **maintainer del modulo Cms**,
voglio **ogni parametro di metodo e closure tipizzato nativamente**,
così che **il gate full-tree `phpstan analyse Modules` torni verde senza toccare i `.neon`**.

## Contesto

Story coordinatrice: `Modules/Xot/docs/stories/17.17.phpstan-modules-typecoverage-zero.story.md`.

`typeCoverage.paramTypeCoverage` è una **soglia di progetto**, non di modulo:
`tomasvotruba/type-coverage` calcola la percentuale sull'albero passato al comando.
`phpstan analyse Modules/Cms` può dire zero errori mentre l'albero intero è sotto il 99 %.
Il gate di modulo va quindi sempre accoppiato al re-run full-tree.

Errori posseduti da questo modulo nel run full-tree del 2026-09-03 (11):

```
Modules/Cms/app/Providers/RouteServiceProvider.php:103	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Feature/CmsContentManagementTest.php:110	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Feature/CmsContentManagementTest.php:128	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Feature/CmsContentManagementTest.php:401	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Feature/HeaderNavJsonTest.php:58	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Feature/HomepageFilamentBlocksArchitectureTest.php:95	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Feature/HomepageFilamentBlocksArchitectureTest.php:97	typeCoverage.paramTypeCoverage
Modules/Cms/tests/TestHelper.php:53	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Unit/View/Components/PageComponentTest.php:27	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Unit/View/Components/PageComponentTest.php:35	typeCoverage.paramTypeCoverage
Modules/Cms/tests/Unit/View/Components/PageComponentTest.php:42	typeCoverage.paramTypeCoverage
```

## Vincoli

- Nessuna modifica a `phpstan.neon` o a qualunque altro `.neon`.
- Nessun `@phpstan-ignore`. Nessun `mixed` di comodo: usarlo solo dove la firma del parent
  lo impone.
- Parametri che sovrascrivono firme parent non tipizzate o implementano interfacce di terze
  parti restano non tipizzati per LSP — verificare leggendo la firma del parent prima di
  dichiararli non fixabili.
- Lock `bashscripts/lock/lock.sh` su ogni file prima dell'edit, `unlock.sh` a fine task.

## Acceptance Criteria

- [ ] AC1 — Ogni riga della lista sopra non compare più nel run full-tree.
- [ ] AC2 — `./vendor/bin/phpstan analyse Modules/Cms --memory-limit=-1` exit code 0.
- [ ] AC3 — `./vendor/bin/pest Modules/Cms` non introduce fallimenti nuovi rispetto al baseline
      pre-modifica (un tipo sbagliato su una closure Filament o Eloquent esplode solo a runtime).
- [ ] AC4 — `git diff --name-only` non contiene file `.neon`.
- [ ] AC5 — Modulo committato e pushato su tutti i remote di `laravel/Modules/Cms/.git`.

## Tasks / Subtasks

- [ ] T1 (AC1) — Tipizzare i parametri della lista, uno per file, leggendo il contesto d'uso
      reale (non indovinando dal nome).
- [ ] T2 (AC2, AC3) — Gate di modulo: PHPStan + Pest sul modulo intero.
- [ ] T3 (AC1) — Re-run full-tree e verifica che le righe siano sparite.
- [ ] T4 (AC5) — Commit e push su tutti i remote.

## Owned File/Module Scope

Solo i file elencati sopra, tutti dentro `laravel/Modules/Cms/`.

## Testing

- `./vendor/bin/phpstan analyse Modules/Cms --memory-limit=-1`
- `./vendor/bin/pest Modules/Cms`
- Gate finale (posseduto dalla story coordinatrice): `./vendor/bin/phpstan analyse Modules`

## Esito della lane PHPStan, segnalazioni residue nei test (10 su 4 file)

Le righe elencate in "Contesto" sono state chiuse da lavori precedenti. Il run su `Modules` intero ha poi segnalato
altre 10 closure senza tipo nativo, tutte in `tests/`. Famiglie e tipo scelto:

| File | Closure | Tipo reale | Fix |
|---|---|---|---|
| `tests/Feature/FilamentBuilderBlocksTest.php` (2), `tests/Feature/HomepageFilamentBlocksArchitectureTest.php` (1) | `filter(fn ($block) => $block->module === 'Cms')` su `collect($allBlocks)` | `Modules\Xot\Datas\ComponentFileData` | `collect($allBlocks->items())->filter(fn (ComponentFileData $block) => ...)` |
| `tests/TestHelper.php` (3) | `filter` su utenti, `map` e `filter` su voci di navigazione | `?UserContract`, `Filament\Navigation\NavigationItem`, `?string` | tipi nativi sui parametri |
| `tests/Unit/Filament/ResourceExtensionTest.php` (4) | `contains(fn ($field) => ...getName()...)` | `Filament\Schemas\Components\Component` (`XotBaseResourceForm::getFormSchema()` ritorna `array<string, Component>`) | `fn (Component $field) => method_exists($field, 'getName') && ...`; `is_object()` tolto perche' sempre vero |

Causa radice trovata nella famiglia `$block`: `GetAllBlocksAction::execute()` ritorna una `DataCollection`, che e'
`Arrayable`. `collect($dataCollection)` chiama `toArray()` e consegna alla closure **array**, non oggetti `Data`: il test
falliva gia' prima con `Attempt to read property "module" on array`. Tipizzare `$block` come `ComponentFileData` senza
cambiare l'origine avrebbe solo spostato l'errore in un `TypeError`, quindi l'origine e' `->items()` (array di
`ComponentFileData`). Effetto collaterale voluto: tre test prima rossi per questo motivo ora sono verdi
(`xot base block pattern is followed by cms blocks`, `cms module blocks extend xot base block correctly`,
`cms blocks discovery system works correctly`).

Verifica:

- `php -l` sui 4 file: ok. Pint sui 4 file: passed.
- `phpstan analyse <4 file> -c <neon privato>`: exit 0, `[OK] No errors`.
- Pest sui 3 file di test toccati: da 9 falliti + 24 passati a 6 falliti + 27 passati. I 6 rimasti sono precedenti e
  non toccati (302 invece di 200 su `/` e HTML della homepage senza `<body>` o `side="content"` nel tenant di test).
- `TestHelper.php` e' una classe astratta senza chiamanti: tipizzata comunque, nessun test la esercita.
- `typeCoverage.paramTypeCoverage` si vede solo nel run `Modules` intero: lo esegue il coordinatore.
