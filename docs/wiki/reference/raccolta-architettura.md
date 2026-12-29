---
title: "Cms · Architettura"
type: reference
qmd: "Cms Architettura indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
created: 2026-12-23
updated: 2026-12-24
---

# Cms · Architettura

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Page Resolution Pipeline — Cms Module](#page-resolution-pipeline-553d1953e7) · `actions/page-resolution-pipeline.md` · stato active
- [architectural zen](#architectural-zen-e591d2abad) · `architectural-zen.md`
- [file placement rules](#file-placement-rules-cc25ecd14b) · `architecture/file-placement-rules.md`
- [folder structure](#folder-structure-2068f4ca68) · `architecture/folder-structure.md`
- [Struttura della Homepage](#homepage-structure-7686686dd9) · `architecture/homepage-structure.md` · stato draft
- [Struttura del Modulo CMS](#structure-21124eb80b) · `architecture/structure.md` · stato draft
- [architecture xotdata pattern 1](#architecture-xotdata-pattern-errore-critico-risolto-3988141bac) · `architecture-xotdata-pattern-errore-critico-risolto.md`
- [architecture xotdata pattern 1](#architecture-xotdata-pattern-errore-critico-34ddabc298) · `architecture-xotdata-pattern-errore-critico.md`
- [architecture xotdata pattern](#architecture-xotdata-pattern-b7011985da) · `architecture-xotdata-pattern.md`
- [architecture xotdata](#architecture-xotdata-97b0383fed) · `architecture-xotdata.md`
- [architecture xotdata pattern](#architecture-xotdata-pattern-4028394398) · `architecture_xotdata_pattern.md`
- [block data flow](#block-data-flow-c3701bb7db) · `block-data-flow.md`
- [blockdata implementation](#blockdata-implementation-c87ba0ffb1) · `blockdata-implementation.md`
- [actions](#actions-1de9eded91) · `blocks/actions.md`
- [content blocks architecture 1](#content-blocks-architecture-nome-progetto-82f7ab523e) · `content-blocks-architecture-nome-progetto.md`
- [content blocks architecture 1](#content-blocks-architecture-saluteora-architettura-9146b02565) · `content-blocks-architecture-saluteora-architettura.md`
- [Architettura Content Blocks - ](#content-blocks-architecture-38a93a2e35) · `content-blocks-architecture.md` · stato active
- [content_blocks_architecture (superseded)](#content-blocks-architecture-8bb9000a72) · `content_blocks_architecture.md` · stato superseded
- [Database Structure Refactor — Lowercase Folder Compliance](#database-structure-refactor-62bf9309fc) · `database-structure-refactor.md`
- [class loading issues](#class-loading-issues-f81b35fdc3) · `errors/class-loading-issues.md`
- [event detail no event found data merge gap](#event-detail-no-event-found-data-merge-gap-92cb6dfc33) · `errors/event-detail-no-event-found-data-merge-gap.md`
- [header null data error](#header-null-data-error-724542fcdf) · `errors/header-null-data-error.md`
- [folio localization architecture](#folio-localization-architecture-2cb65ca9c7) · `folio-localization-architecture.md`
- [Architettura Frontend](#architecture-177dd4024e) · `frontoffice/architecture.md` · stato draft
- [homepage architecture](#homepage-architecture-50786ca7d0) · `homepage-architecture.md`
- [json content system architecture](#json-content-system-architecture-f61bd22d79) · `json-content-system-architecture.md`
- [migration](#migration-dff413a0dc) · `migration.md`
- [modelli factory seeder analisi 1](#modelli-factory-seeder-analisi-modulo-cms-1a89db5a7c) · `modelli-factory-seeder-analisi-modulo-cms.md`
- [modelli factory seeder analisi](#modelli-factory-seeder-analisi-b248e73702) · `modelli-factory-seeder-analisi.md`
- [modelli factory seeder analisi](#modelli-factory-seeder-analisi-c46c4fa77f) · `modelli_factory_seeder_analisi.md`
- [models factory seeder analysis](#models-factory-seeder-analysis-54cbe33bc4) · `models-factory-seeder-analysis.md`
- [models factory seeder](#models-factory-seeder-f1030d4238) · `models-factory-seeder.md`
- [modular architecture update summary short](#modular-architecture-update-summary-short-c97e368b5c) · `modular-architecture-update-summary-short.md`
- [modular architecture update summary](#modular-architecture-update-summary-813286382d) · `modular-architecture-update-summary.md`

<a id="page-resolution-pipeline-553d1953e7"></a>

## Page Resolution Pipeline — Cms Module

Fonte `actions/page-resolution-pipeline.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "page resolution pipeline"
issues: []
discussions: []
title: "Page Resolution Pipeline — Cms Module"
type: documentation
created: 2026-07-20
updated: 2026-10-20
confidence: high
tags: [folio, actions, page-resolution, cms, schema-org]
related:
  - ../00-index.md
  - ../scopo.md
  - ../content-blocks-architecture.md
  - ../queueable-actions.md
  - ../actions/view/get-cms-view-action.md
status: active
~~~

</details>

# Page Resolution Pipeline — Cms Module

**Perché:** le pagine pubbliche non hanno controller; Folio del tema passa `(container0, slug0)` e Cms decide *cosa* renderizzare (modello, pagina JSON, fallback). Senza questa pipeline il tema dovrebbe conoscere il dominio.

Indice: [../00-INDEX.md](../../00-index.md) · scopo: [../scopo.md](raccolta-funzionalita-parte-a.md#scopo-5d013d0bdc).

Questo modulo non usa `web.php` né `Http\Controllers` per servire pagine pubbliche: le rotte
`[container0]/[slug0]` sono Folio pages nel tema attivo. Le Actions qui documentate sono
i pezzi non ovvi della pipeline che trasforma quei due parametri di rotta in contenuto
renderizzato.

## `GetPageAction`

`app/Actions/GetPageAction.php`

Data la coppia `(container0, slug0)` di una rotta Folio, decide **cosa** renderizzare,
in ordine di priorità:

1. **Modello dinamico**: prova a caricare un Eloquent model associato al `container0`.
   `profile` ha una risoluzione dedicata (`resolvePublicProfileItem`: `User` e poi profili di
   modulo). `blog` e `events` chiedono al `ThemeComposer` del modulo Blog solo i contenuti
   pubblicati del tipo giusto (`findPublishedPostBySlug`, `findPublishedEventBySlug`), mai
   post per events o viceversa; se il modulo Blog non e' installato (come in Quaeris) si passa
   oltre senza errore. Poi `config('xra.container0_model_map')` e infine la convenzione
   (`Modules\{Container}\Models\{Singular}`, `App\Models\{Singular}`). La vecchia mappa
   hard-coded `$knownMappings` (`events` -> `Modules\Meetup\Models\Event`) non esiste piu'.
2. **Pagina CMS con slug esatto**: se non c'è un modello dinamico, cerca
   `Page::where('slug', "{container0}.{slug0}")`.
3. **Pagina CMS generica del container**: fallback su `Page::where('slug', "{container0}.view")`.
4. **Fallback finale**: ritorna comunque `renderMode: 'cms'` con lo slug pieno, anche se
   la pagina non esiste — è compito del layer di rendering gestire il "non trovato".

Ritorna un `ResolvePageData` (`renderMode`, `item`, `pageSlug`) — non fa side effect,
non lancia eccezioni per "non trovato". La ricerca del modello (`queryModel`) prova
prima query Eloquent (con e senza scope globali) e poi, come ultima risorsa, una query
diretta sulla tabella via query builder (`newFromBuilder`) — utile per bypassare scope
che altrimenti nasconderebbero il record.

## `BuildPageSchemaAction`

`app/Actions/BuildPageSchemaAction.php`

Costruisce l'array JSON-LD (`schema.org`) per la pagina corrente, a partire da
`MetatagData`, `routeName`, `path` e `routeParameters`. Il tipo di pagina
(`WebPage`, `ProfilePage`, `CollectionPage`, `ItemPage`, `AboutPage`, `ContactPage`)
è dedotto euristicamente da nome-rotta + path (nessuna configurazione esterna).
Per `ProfilePage` arricchisce lo schema con un `mainEntity` di tipo `Person`,
cercando prima uno `User` reale (per id/slug o utente autenticato) e degradando
a un placeholder `Person` con solo `identifier`/`url` se non trovato.

## `GetBlockQueryAction`

`app/Actions/GetBlockQueryAction.php`

Permette a un blocco CMS (definito in JSON/DB) di dichiarare una query dinamica invece
di dati statici. Configurazione attesa nel blocco: `model`, `scope`/`scopes`, `orderBy`,
`direction`, `limit`, `wrap_in`. Gli scope vengono invocati con `$query->{$scope}()`
dentro un `try/catch(\BadMethodCallException)` — non usa `method_exists()` perché gli
scope Eloquent passano da `__call` e non sono individuabili staticamente. Se il modello
espone `toBlockArray()`, viene usato al posto di `toArray()` per la trasformazione
(permette ai modelli di controllare la forma dei dati esposta ai blocchi).

## `GetLocalizedBlockDataAction`

`app/Actions/GetLocalizedBlockDataAction.php`

Attraversa ricorsivamente l'array di dati di un blocco e localizza ogni valore stringa
le cui chiavi sono in una whitelist fissa (`url`, `link`, `href`, `action_url`,
`callback_url`, `redirect_url`, `base_url`, `path`) usando
`LaravelLocalization::getLocalizedURL()`. Salta URL assoluti/esterni, ancore (`/#...`)
e URL che hanno già un prefisso di locale. Necessario perché i blocchi CMS sono salvati
come JSON con URL "nudi" (senza prefisso lingua) e il tema li renderizza in contesto
multilingua.

## Note architetturali

- Tutte le Action seguono il pattern `Spatie\QueueableAction`: unico entrypoint
  `execute()`, nessun repository — vedi [queueable-actions.md](raccolta-architettura-parte-a.md#queueable-actions-c2ff2aa791).
- Nessuna di queste Action tocca `web.php`: sono chiamate dalle Folio page del tema
  attivo (`Themes/*/resources/views/pages/...`) o da componenti Blade.

## See also

- [content-blocks-architecture.md](#content-blocks-architecture-38a93a2e35) — composizione blocchi
- [safe.md](raccolta-funzionalita-parte-a.md#safe-5d1df0d7f5) — I/O tipizzato su JSON/filesystem
- [Lang — ResolveLocalizedBlockData / i18n](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-b.md#scopo-5d013d0bdc)

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
   e infine un tentativo per convenzione (`Modules\{Container}\Models\{Singular}`,
   `App\Models\{Singular}`). Il caso `container0 === 'profile'` ha una risoluzione
   dedicata (`resolvePublicProfileItem`) che prova `User` e poi profili di modulo.
~~~~~~

</details>


<a id="architectural-zen-e591d2abad"></a>

## architectural zen

Fonte `architectural-zen.md`

# Architectural Zen: Content and Workflow

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

This document codifies the "crystal clear" architectural rules for the Laravel Pizza project, ensuring a deep understanding of the system's conversion from its original structure to the Laraxot modular architecture.

## 1. Content-Driven Architecture (JSON)

Front-office pages are NOT defined by static HTML or complex controllers. Instead, they are data-driven:

- **Storage**: All content is stored as JSON files in `config/local/laravelpizza/database/content/pages/` (e.g., `home.json`, `contact.json`).
- **Structure**: Each JSON defines `content_blocks`, `sidebar_blocks`, and `footer_blocks`.
- **Renderer**: The `x-page` component (`Modules/Cms/resources/views/components/page.blade.php`) maps these JSON blocks to their respective views and data.
- **Conversion**: This structure mirrors the **Filament Form Builder** philosophy, allowing for a flexible, block-based UI.

## 2. Routing and Logic (Folio + Volt)

- **Folio**: Routing is handled by **Laravel Folio** in `Themes/Meetup/resources/views/pages/`.
- **Volt**: Interactivity is managed by **Laravel Volt** within the Folio blades.
- **Home Page**: The entry point `/it` (mapped to `index.blade.php`) uses `PageSlugMiddleware` and renders the `home` slug via `<x-page>`.

## 3. Middleware Integration

- **PageSlugMiddleware**: Dynamically assigns middleware based on the page slug stored in the JSON/Database. It allows for granular access control per page without static route definitions.

## 4. Asset Compilation Workflow

To see changes in the browser, follow this strict sequence:

1.  **Navigate** to the theme directory: `Themes/Meetup/`
2.  **Install** dependencies: `npm install`
3.  **Build** assets: `npm run build`
4.  **Deploy** to public root: nothing to copy — `public_html/themes/Meetup` is a symlink to `Themes/Meetup/public` (`niente npm run copy`)

## 5. Tenant Resolution

- **Action**: `GetTenantNameAction` resolves the tenant context from the server name.
- **Console Robustness**: It fallback to `config('app.url')` when `$_SERVER['SERVER_NAME']` is unavailable, ensuring Artisan commands and queue workers are tenant-aware.

---

> [!IMPORTANT]
> This site is a high-fidelity conversion of `laravelpizza.com`. Every block in the JSON content must align with the visual and functional requirements of the original site.


<a id="file-placement-rules-cc25ecd14b"></a>

## file placement rules

Fonte `architecture/file-placement-rules.md`

# File placement rules

## What belongs inside a Laravel module

A Laravel module directory (e.g. `Modules/Cms/`) must contain only Laravel framework classes and related assets:

| Allowed | Examples |
|---------|---------|
| Models | `app/Models/Page.php` |
| Actions | `app/Actions/SavePageAction.php` |
| Filament resources | `app/Filament/Resources/PageResource.php` |
| Controllers | `app/Http/Controllers/PageController.php` |
| Livewire / Volt components | `app/Http/Livewire/Page/Show.php` |
| Service providers | `app/Providers/CmsServiceProvider.php` |
| Migrations | `database/migrations/` |
| Factories | `database/factories/` |
| Seeders | `database/seeders/` |
| Tests | `tests/Feature/`, `tests/Unit/` |
| Language files | `lang/` |
| Views | `resources/views/` |
| Module docs | `docs/` |

## What does NOT belong inside a Laravel module

| Not allowed | Correct location |
|-------------|-----------------|
| Standalone PHP scripts | `bashscripts/data/` or relevant category |
| Data generator scripts | `bashscripts/data/` |
| One-off analysis scripts | `bashscripts/analysis/` |
| Shell scripts | `bashscripts/` with appropriate subdirectory |
| CI/CD helper scripts | `bashscripts/` or `.github/` |

## The rule

If a PHP file does not declare a Laravel class (Model, Controller, Action, Resource, Provider, Livewire component, etc.), it does not belong in a module directory. It is a utility/script and must go in `bashscripts/`.

## How to categorise scripts in bashscripts/

```
bashscripts/
  data/        - Data generation, seeding, import/export scripts
  analysis/    - Code analysis and reporting scripts
  git/         - Git helpers and automation
  tools/       - General-purpose dev tooling
  docs/        - Documentation about the scripts themselves
  ai/          - AI/LLM tooling and rules
```

If no existing category fits, create a new clearly-named subdirectory.

## Real violation that prompted this rule

`Modules/Cms/generate_test_data.php` was a standalone test-data generator script with no class that extended any Laravel base. It was placed inside the Cms module directory, which made it appear to be module code when it was actually a cross-module utility script that also bootstrapped Gdpr, Lang, and Media factories.

Correct location: `bashscripts/data/generate_test_data.php`


<a id="folder-structure-2068f4ca68"></a>

## folder structure

Fonte `architecture/folder-structure.md`

Testo uguale o quasi a [folder structure](raccolta-funzionalita.md#folder-structure-768059b21c), [Implementazione del Selettore di Lingua e Avatar Utente nell'Header](../argomenti/header-e-navigazione.md#header-language-avatar-implementation-2-5a372bd311). Originale: `git cat-file -p 3b55d24948d2c548c1ccf1075298bb57b0372b11`.

Righe presenti solo qui:


**2. Modulo Cms**

- **Modules/Cms/docs/**: documentazione del modulo (incluso questo file).


<a id="homepage-structure-7686686dd9"></a>

## Struttura della Homepage

Fonte `architecture/homepage-structure.md` · stato draft

#### Scopo

Questo documento descrive il flusso reale della homepage di test usata per la parity con Design Comuni: ` /it/tests/homepage `.

Non descrive la vecchia homepage di `Themes/One`, ma la pipeline attiva su `Sixteen` + Cms.

#### Architettura reale

La homepage di test e' composta da quattro livelli:

1. **Laravel Folio**
   - routing file-based della pagina di test
2. **Theme Sixteen**
   - layout, asset Vite, CSS e JS
3. **Cms module**
   - caricamento pagina e blocchi CMS-driven
4. **JSON locale di contenuto**
   - struttura della pagina e dati dei blocchi

#### File principali

##### Route / page entry
- `laravel/Themes/Sixteen/resources/views/pages/tests/[slug].blade.php`

Questo file gestisce gli URL `/it/tests/*` e costruisce lo slug Cms in forma `tests.<slug>`.
Non va creato un file `pages/tests/homepage.blade.php`: `homepage` è soltanto
un valore di slug e segue lo stesso percorso di ogni altra pagina.
Quando lo slug è vuoto, il contratto CMS è `tests.index`, non `tests`, perché
la pagina indice usa `tests.index.json`.

L'unica eccezione è `pages/tests/index.blade.php`, riservata al catalogo
`/it/tests`; non è il renderer della homepage.

##### Content source
- `laravel/config/local/fixcity/database/content/pages/tests.homepage.json`

Questo file contiene la composizione della homepage di test: sezioni, ordine, contenuti e configurazioni dei blocchi.

##### Rendering layer
- `laravel/Modules/Cms/app/View/Components/Page.php`
- `laravel/Modules/Cms/app/Datas/BlockData.php`

Questi componenti si occupano di:
- leggere lo slug di pagina
- risolvere i blocchi del JSON
- preparare i dati per la view finale
- delegare il rendering ai componenti del tema attivo

#### Flusso runtime

```text
/it/tests/homepage
  -> Themes/Sixteen/resources/views/pages/tests/[slug].blade.php
  -> pageSlug = tests.homepage
  -> config/local/fixcity/database/content/pages/tests.homepage.json
  -> Cms Page component / BlockData
  -> pub_theme::... views del tema Sixteen
  -> CSS/JS del tema Sixteen
```

#### Responsabilita per layer

##### Cms
Responsabile di:
- struttura della pagina
- elenco e ordine dei blocchi
- dati associati ai blocchi
- contratto CMS-driven della homepage

##### Theme Sixteen
Responsabile di:
- layout pubblico
- resa visuale finale
- tipografia, spacing, dimensioni, allineamenti
- behaviour JS leggero necessario alla parity visuale

#### Parity con Design Comuni

Per il lavoro corrente, la distinzione e' fondamentale:

- se la differenza riguarda la **struttura del body**, controllare prima il JSON e il routing Folio
- se la differenza riguarda la **resa visiva**, lavorare in `Themes/Sixteen/resources/css/app.css` e `Themes/Sixteen/resources/js/app.js`

#### Documenti collegati

##### Cms
- [../design-comuni-homepage.md](raccolta-interfaccia.md#design-comuni-homepage-2a31d35a15)
- [../00-index.md](../../00-index.md)

##### Theme Sixteen
- [../../../../Themes/Sixteen/docs/design-comuni/00-index.md](../../../../../Themes/Sixteen/docs/design-comuni/00-index.md)
- [../../../../Themes/Sixteen/docs/design-comuni/homepage-structure-diff-2026-04-02.md](../../../../../Themes/Sixteen/docs/design-comuni/homepage-structure-diff-2026-04-02.md)
- [../../../../Themes/Sixteen/docs/design-comuni/work-plan.md](../../../../../Themes/Sixteen/docs/design-comuni/work-plan.md)
- [../../../../Themes/Sixteen/docs/design-comuni/screenshots/homepage-visual-pass-2026-04-02.md](../../../../../Themes/Sixteen/docs/design-comuni/screenshots/homepage-visual-pass-2026-04-02.md)

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
- [../../../../Themes/Sixteen/docs/design-comuni/homepage-structure-diff.md](../../../../Themes/Sixteen/docs/design-comuni/homepage-structure-diff.md)
~~~~~~

</details>


<a id="structure-21124eb80b"></a>

## Struttura del Modulo CMS

Fonte `architecture/structure.md` · stato draft

#### Directory Principali

```
Modules/Cms/
├── app/                    # Codice principale del modulo
│   ├── Http/              # Controllers, Middleware, Requests
│   ├── Models/            # Modelli del modulo
│   ├── Filament/          # Resources e Pages di Filament
│   ├── Providers/         # Service Providers
│   └── Console/           # Comandi Artisan
├── config/                # File di configurazione
├── database/              # Migrations e Seeders
│   ├── migrations/        # Migrations
│   └── seeders/          # Seeders
├── resources/             # Assets e Views
│   ├── views/            # Blade views
│   ├── lang/             # File di traduzione
│   └── assets/           # JS, CSS, immagini
├── routes/                # File delle routes
├── tests/                 # Test del modulo
└── docs/                  # Documentazione del modulo
```

#### Convenzioni

1. **Namespace**
   - Tutte le classi devono usare il namespace `Modules\Cms`
   - I namespace devono riflettere la struttura delle directory

2. **Controllers**
   - Devono essere in `app/Http/Controllers`
   - Devono estendere `App\Http\Controllers\Controller`
   - Devono seguire la convenzione di naming `*Controller`

3. **Models**
   - Devono essere in `app/Models`
   - Devono estendere `Illuminate\Database\Eloquent\Model`
   - Devono avere il trait `HasFactory`

4. **Filament Resources**
   - Devono essere in `app/Filament/Resources`
   - Devono estendere `XotBaseResource`
   - Devono seguire le convenzioni di XotBaseResource

5. **Views**
   - Devono essere in `resources/views`
   - Devono usare il prefisso `cms::`
   - Devono seguire le convenzioni Blade

6. **Routes**
   - Devono essere in `routes`
   - Devono usare il prefisso `cms`
   - Devono essere raggruppate per funzionalità

7. **Config**
   - Devono essere in `config`
   - Devono usare il prefisso `cms`
   - Devono essere accessibili via `config('cms.*')`

8. **Translations**
   - Devono essere in `resources/lang`
   - Devono usare il prefisso `cms::`
   - Devono supportare italiano e inglese

#### Spostamenti Necessari

1. Spostare i contenuti da:
   - `View/` → `resources/views/`
   - `Models/` → `app/Models/`
   - `Config/` → `config/`
   - `Routes/` → `routes/`
   - `Resources/` → `resources/`
   - `Database/` → `database/`
   - `lang/` → `resources/lang/`
   - `tests/` → `tests/`

2. Rimuovere directory non necessarie:
   - `Datas/`
   - `Presenters/`
   - `Actions/`
   - `bashscripts/`

3. Aggiornare i namespace in tutti i file
4. Aggiornare i riferimenti nei file di configurazione
5. Aggiornare i riferimenti nelle views
6. Aggiornare i riferimenti nelle routes

#### Collegamenti Bidirezionali
- [README](../../architecture/README.md) - Documentazione principale del modulo
- [Architettura](../../architecture/architecture.md) - Architettura del sistema CMS
- [Struttura Moduli Laravel](raccolta-funzionalita-parte-b.md#struttura-moduli-laravel-0fbffcaeac) - Struttura standard dei moduli Laravel
- [Namespace Moduli](namespace-moduli-laravel-<nome progetto>.md) - Convenzioni di namespace
- [Struttura Route e Viste](raccolta-funzionalita-parte-b.md#struttura-route-e-viste-e3daab1f2c) - Organizzazione di route e viste

#### Vedi Anche
- [Modulo Xot](../../../../Xot/docs/README.md) - Struttura base dei moduli
- [Documentazione Laravel](https://laravel.com/docs/structure.html) - Struttura standard Laravel
#### Collegamenti tra versioni di structure.md
* [structure.md](../../architecture/bashscripts/docs/structure.md)
* [structure.md](../../architecture/laravel/modules/gdpr/docs/structure.md)
* [structure.md](../../architecture/laravel/modules/notify/docs/structure.md)
* [structure.md](../../architecture/laravel/modules/xot/docs/structure.md)
* [structure.md](../../architecture/laravel/modules/xot/docs/base/structure.md)
* [structure.md](../../architecture/laravel/modules/xot/docs/config/structure.md)
* [structure.md](../../architecture/laravel/modules/user/docs/structure.md)
* [structure.md](../../architecture/laravel/modules/ui/docs/structure.md)
* [structure.md](../../architecture/laravel/modules/lang/docs/structure.md)
* [structure.md](../../architecture/laravel/modules/job/docs/structure.md)
* [structure.md](../../architecture/laravel/modules/media/docs/structure.md)
* [structure.md](../../architecture/laravel/modules/tenant/docs/structure.md)
* [structure.md](../../architecture/laravel/modules/activity/docs/structure.md)
* [structure.md](../../architecture/laravel/modules/cms/docs/structure.md)
* [structure.md](../../architecture/laravel/modules/cms/docs/themes/structure.md)
* [structure.md](../../architecture/laravel/modules/cms/docs/components/structure.md)


<a id="architecture-xotdata-pattern-errore-critico-risolto-3988141bac"></a>

## architecture xotdata pattern 1

Fonte `architecture-xotdata-pattern-errore-critico-risolto.md`

Testo uguale o quasi a [Architettura XotData Pattern - Errore Critico Risolto e Analisi Approfondita](../argomenti/dati.md#architecture-xotdata-pattern-1-5997714b26). Originale: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/reference/raccolta-architettura.md`.

Righe presenti solo qui:


**Architettura XotData Pattern - Errore Critico Risolto e Analisi Approfondita**


<a id="architecture-xotdata-pattern-errore-critico-34ddabc298"></a>

## architecture xotdata pattern 1

Fonte `architecture-xotdata-pattern-errore-critico.md`

Testo uguale o quasi a [Architettura XotData Pattern - Errore Critico Risolto e Analisi Approfondita](../argomenti/dati.md#architecture-xotdata-pattern-1-5997714b26), [architecture xotdata pattern 1](#architecture-xotdata-pattern-errore-critico-risolto-3988141bac). Originale: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/reference/raccolta-architettura.md`.


<a id="architecture-xotdata-pattern-b7011985da"></a>

## architecture xotdata pattern

Fonte `architecture-xotdata-pattern.md`

Testo uguale o quasi a [Architettura XotData Pattern - Errore Critico Risolto e Analisi Approfondita](../argomenti/dati.md#architecture-xotdata-pattern-1-5997714b26), [architecture xotdata pattern 1](#architecture-xotdata-pattern-errore-critico-risolto-3988141bac). Originale: `git cat-file -p 7e3d12ba01b680bb3703516bca2c57c583db5a44`.

Righe presenti solo qui:


**Pattern XotData**

- [laravel/Modules/Xot/project_docs/architecture-violations-and-fixes.md](../../../../Xot/docs/wiki/reference/raccolta-architettura.md#architecture-violations-and-fixes-e4e01d4eb6)

**Sistema Folio/Volt**

- [laravel/Themes/One/project_docs/folio-pages.md](../../../themes/one/project_docs/folio-pages.md)
- [laravel/Themes/One/project_docs/routing_with_folio_volt.md](../../../themes/one/project_docs/routing_with_folio_volt.md)


<a id="architecture-xotdata-97b0383fed"></a>

## architecture xotdata

Fonte `architecture-xotdata.md` · stato stub

See canonical documentation: ../../../Themes/docs/shared-components/architecture-xotdata-pattern.md


<a id="architecture-xotdata-pattern-4028394398"></a>

## architecture xotdata pattern

Fonte `architecture_xotdata_pattern.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "architecture xotdata pattern"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "architecture xotdata pattern"
issues: []
discussions: []
module: theme
topic: architecture_xotdata_pattern
canonical: ../../../Themes/docs/shared-components/architecture-xotdata-pattern.md
status: superseded
superseded_by: architecture-xotdata.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/architecture-xotdata-pattern.md


<a id="block-data-flow-c3701bb7db"></a>

## block data flow

Fonte `block-data-flow.md`

# Block Data Flow Architecture

This document describes how data flows from the JSON configuration to the final Blade components in the CMS module.

## Component Hierarchy

1. **`Modules\Cms\View\Components\Section`**: The main entry point. It receives a `slug` (e.g., 'footer').
2. **`Modules\Cms\Models\Section`**: The model representing a page section. It uses the `HasBlocks` trait.
3. **`Modules\Cms\Models\Traits\HasBlocks`**: Provides the `getBlocksBySlug($slug)` method.
4. **`Modules\Cms\Datas\BlockData`**: A DTO (Data Transfer Object) that wraps block information.

## Data Flow

```mermaid
graph TD
    A[JSON Config: footer.json] -->|Loaded by| B[Section Model]
    B -->|HasBlocks Trait| C[getBlocksBySlug]
    C -->|Returns| D[DataCollection<BlockData>]
    D -->|Passed to| E[Section Component]
    E -->|Rendered in| F[v1.blade.php]
```

### BlockData Structure
Each `BlockData` object contains:
- `type`: The type of block (e.g., 'footer').
- `slug`: The specific block identifier (e.g., 'main-footer').
- `data`: An **associative array** containing the actual content (brand, social, links, etc.).
- `view`: The blade view path to render.

### Accessing Data in Blade
In the component blade (e.g., `v1.blade.php`), you must iterate over the `$blocks` collection:

```php
@foreach ($blocks as $block)
    @if ($block->type === 'footer')
        @php $data = $block->data; @endphp
        {{-- Access $data['brand'], $data['social'], etc. --}}
    @endif
@endforeach
```

## Correct Usage Patterns

> [!IMPORTANT]
> **NEVER** call theme sections directly using the theme namespace (e.g., `<x-two::... />`).
> Always use the **Section Component** provided by the CMS module.

### The `x-section` Component
The correct way to render any data-driven section is:
```blade
<x-section slug="footer" />
```
This automatically:
1. Loads the `Section` model by slug.
2. Fetches the associated blocks using the `HasBlocks` trait.
3. Resolves the view using the `pub_theme` namespace (which points to the active theme's `resources/views/components/sections/{slug}/{tpl}.blade.php`).
4. Passes the `$blocks` collection and context to the view.

### Theme Namespace (`pub_theme`)
The CMS module registers a `pub_theme` view namespace that dynamically points to the currently active theme. This allows the same `x-section` component to work across different themes.

> [!TIP]
> Always use `isset()` or null coalescing operator when accessing `$block->data` keys, as the JSON structure might vary between themes.


<a id="blockdata-implementation-c87ba0ffb1"></a>

## blockdata implementation

Fonte `blockdata-implementation.md`

# BlockData: Auto-Detection and Rendering

## Overview

`BlockData` (`Modules/Cms/app/Datas/BlockData.php`) is the central class for CMS block rendering. It resolves view paths, validates existence, and — critically — **auto-detects Volt/Livewire components**.

## Volt Auto-Detection (CRITICAL)

`BlockData::detectLivewire()` reads the first 1024 bytes of the view file. If it contains any of:
- `new class extends Component`
- `Livewire\Volt\Component`
- `volt(`
- `state(`

...then `$block->livewire = true` and `$block->livewireComponentName` is set.

**This means: block views that use `new class extends Component` are automatically promoted to Livewire components.** `page-content.blade.php` then uses `@livewire()` instead of `@include()` to render them.

```php
// BlockData::detectLivewire() — reads first 1024 bytes
$header = fread($handle, 1024);
return str_contains($header, 'new class extends Component') ||
       str_contains($header, 'Livewire\Volt\Component') || ...;
```

### Component Name Normalization

`normalizeComponentName()` strips known prefixes to produce the short Livewire name:

```
pub_theme::components.blocks.events.detail → events.detail
pub_theme::components.blocks.hero.main     → hero.main
cms::components.blocks.foo.bar             → foo.bar
```

## Rendering Chain

```
JSON block { view: "pub_theme::components.blocks.events.detail" }
  ↓
BlockData::__construct()
  ↓
detectLivewire() → reads first 1024 bytes of file
  ↓ (if Volt detected)
$block->livewire = true
$block->livewireComponentName = "events.detail"
  ↓
page-content.blade.php:
@livewire('events.detail', array_merge($block->data, $data), key(...))
  ↓
Volt component mount() receives: ['slug0' => '...', 'container0' => '...', ...]
```

## When to Use Volt vs Plain Blade

| Use Case | Pattern |
|----------|---------|
| Block needs state, events, or model loading | `new class extends Component` → Volt |
| Block is purely display/read-only | Plain Blade (no PHP class) |

**Rule**: If a block needs to load a database model (e.g., Event by slug), it MUST be a Volt component so it gets `$slug0` passed via Livewire's prop injection.

## Passing Route Parameters to Volt Blocks

Route parameters (`container0`, `slug0`, etc.) are passed via the `$data` array:

```
[container0]/[slug0]/index.blade.php
  → mount() builds $data = ['container0' => ..., 'slug0' => ...]
  → <x-page :data="$data">
  → page.blade.php merges $data into block data
  → page-content.blade.php: @livewire('events.detail', array_merge($block->data, $data))
  → events.detail Volt component: mount(?string $slug0 = null) receives slug0
```

**Merge order in `page.blade.php` is critical:**

```php
// CORRECT — $data wins over defaults:
array_merge(['container0' => $container0, 'slug0' => $slug0], $data)

// WRONG — empty default strings override $data values:
array_merge($data, ['container0' => $container0, 'slug0' => $slug0])
```

## Scalable $data Pattern

The `$data` bag is designed to scale with nesting depth:

```php
// Current depth:
$data = ['container0' => 'events', 'slug0' => 'laravel-pizza'];

// Future depth (container1, container2, ...):
$data = ['container0' => 'events', 'slug0' => '2025', 'container1' => 'talk', 'slug1' => 'livewire-intro'];
```

**Never pass `container0`/`slug0` as explicit props to `<x-page>` — always use `$data`.**

## Guarantees

1. `$block->data` is always a valid array
2. `$block->view` is always an existing view (or throws Exception)
3. `$block->livewire` is `true` only for Volt components
4. `$block->livewireComponentName` is the short name for `@livewire()`

## Related Files

- `Modules/Cms/app/Datas/BlockData.php` — source
- `Modules/Cms/resources/views/components/page-content.blade.php` — renders blocks
- `Modules/Cms/resources/views/components/page.blade.php` — merges $data
- `Themes/Meetup/resources/views/pages/[container0]/[slug0]/index.blade.php` — builds $data
- `Modules/Meetup/docs/folio-container-routing-priority.md` — routing architecture


<a id="actions-1de9eded91"></a>

## actions

Fonte `blocks/actions.md`

# Actions Block

Il blocco Actions è utilizzato per creare gruppi di pulsanti o link di azione, con supporto per diversi stili e tipi di pulsanti.

## Struttura

```php
[
    'type' => 'actions',
    'data' => [
        'items' => [           // Array di azioni
            [
                'label' => 'string',  // Testo del pulsante
                'url' => 'string',    // URL di destinazione
                'type' => 'string',   // Tipo di pulsante (primary/secondary/outline/link)
            ],
            // ... altre azioni
        ]
    ]
]
```

## Campi

| Campo | Tipo | Descrizione | Obbligatorio |
|-------|------|-------------|--------------|
| items | array | Array di azioni | Sì |
| items.*.label | string | Testo visualizzato sul pulsante | Sì |
| items.*.url | string | URL di destinazione | Sì |
| items.*.type | string | Stile del pulsante | Sì |

## Tipi di Pulsanti

Il blocco supporta quattro tipi di pulsanti:

- `primary`: Pulsante principale con sfondo colorato
- `secondary`: Pulsante secondario con stile meno prominente
- `outline`: Pulsante con bordo e sfondo trasparente
- `link`: Link testuale senza sfondo

## Esempio di Utilizzo

```php
use Modules\Cms\Filament\Blocks\ActionsBlock;

// In un form Filament
Builder::make('content')
    ->blocks([
        ActionsBlock::make(),
    ])
```

## Best Practices

1. **Layout**:
   - Limitare il numero di azioni (max 3-4 per gruppo)
   - Organizzare le azioni in ordine di importanza
   - Mantenere una gerarchia visiva chiara

2. **Etichette**:
   - Utilizzare verbi d'azione
   - Mantenere etichette brevi e chiare
   - Evitare termini generici come "Clicca qui"

3. **Tipi**:
   - Usare `primary` per l'azione principale
   - Usare `secondary` per azioni alternative
   - Usare `outline` per azioni meno importanti
   - Usare `link` per azioni contestuali

4. **Accessibilità**:
   - Assicurare contrasto sufficiente
   - Fornire feedback visivo all'hover
   - Mantenere dimensioni minime per il touch

## Funzionalità

- Riordinamento delle azioni
- Collassamento degli elementi
- Clonazione di azioni esistenti
- Configurazione predefinita

## Collegamenti

- [Documentazione Filament Forms](raccolta-interfaccia-parte-a.md#filament-forms-ba84d9ab89)
- [UI Components](raccolta-interfaccia.md#components-000ec40866)
- [Best Practices UX](../ui/ux-guidelines.md)
- [Accessibilità](../ui/accessibility.md)


<a id="content-blocks-architecture-nome-progetto-82f7ab523e"></a>

## content blocks architecture 1

Fonte `content-blocks-architecture-nome-progetto.md`

Testo uguale o quasi a [Architettura Content Blocks - <nome progetto>](../argomenti/contenuti-e-blocchi.md#content-blocks-architecture-1-baeb7aecd9). Originale: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/reference/raccolta-architettura.md`.

Righe presenti solo qui:


**Architettura Content Blocks - <nome progetto>**


<a id="content-blocks-architecture-saluteora-architettura-9146b02565"></a>

## content blocks architecture 1

Fonte `content-blocks-architecture-saluteora-architettura.md`

Testo uguale o quasi a [Architettura Content Blocks - <nome progetto>](../argomenti/contenuti-e-blocchi.md#content-blocks-architecture-1-baeb7aecd9). Originale: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/reference/raccolta-architettura.md`.


<a id="content-blocks-architecture-38a93a2e35"></a>

## Architettura Content Blocks - <main module>

Fonte `content-blocks-architecture.md` · stato active

Testo uguale o quasi a [Architettura Content Blocks - <nome progetto>](../argomenti/contenuti-e-blocchi.md#content-blocks-architecture-1-baeb7aecd9). Originale: `git cat-file -p 543d504fc66be14a77e2cc05477f5b8749f9652c`.

Righe presenti solo qui:


**Architettura Content Blocks — Cms**

Indice: [00-INDEX.md](../../00-index.md) · scopo: [scopo.md](raccolta-funzionalita-parte-a.md#scopo-5d013d0bdc).
**Perché:** l'admin modifica struttura e copy senza deploy; il tema solo renderizza. Filament Builder è l'editor dello schema, non un form generico.

**Panoramica Architetturale**

Il sistema Content Blocks implementa un'architettura modulare basata su:

**Flusso di Dati**

```text
    JSON Storage (config/local/<directory progetto>/database/content/pages/)
```

**1. Configurazione JSON**

- **Posizione**: `config/local/<directory progetto>/database/content/pages/`

**Collegamenti**

- [00-INDEX.md](../../00-index.md) · [scopo.md](raccolta-funzionalita-parte-a.md#scopo-5d013d0bdc)
- [actions/page-resolution-pipeline.md](#page-resolution-pipeline-553d1953e7)
- [wiki/concepts/header-nav-block-architecture.md](../argomenti/contenuti-e-blocchi.md#header-nav-block-architecture-83f93f5e4f)
- [wiki/concepts/headernavblock-filament-builder.md](../argomenti/contenuti-e-blocchi.md#headernavblock-filament-builder-9340ce5ce3)
- [safe.md](raccolta-funzionalita-parte-a.md#safe-5d1df0d7f5)

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
Il sistema Content Blocks di <main module> implementa un'architettura modulare basata su:
~~~~~~

</details>


<a id="content-blocks-architecture-8bb9000a72"></a>

## content_blocks_architecture (superseded)

Fonte `content_blocks_architecture.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "content_blocks_architecture (superseded)"
type: note
status: superseded
updated: 2026-10-20
superseded_by: ./content-blocks-architecture.md
qmd: "content blocks architecture underscore superseded"
tags: [docs, cms]
~~~

</details>

# Superseded

Canonica: [content-blocks-architecture.md](#content-blocks-architecture-38a93a2e35).


<a id="database-structure-refactor-62bf9309fc"></a>

## Database Structure Refactor — Lowercase Folder Compliance

Fonte `database-structure-refactor.md` · stato completed

# Database Structure Refactor — Cms Module

**Date**: 2026-07-01
**Status**: ✅ COMPLETED

---

## Changes Made

### Deleted Folders (Violations)

| Folder | Reason | Date Deleted | Contents |
|--------|--------|--------------|----------|
| `database/Factories/` | CamelCase violation | 2026-07-01 | Empty (.gitkeep only) |
| `database/Migrations/` | CamelCase violation | 2026-07-01 | Empty (.gitkeep only) |
| `database/Seeders/` | CamelCase violation | 2026-07-01 | Empty (.gitkeep only) |

### Canonical Folders (Kept)

✅ **database/factories/** — Lowercase
✅ **database/seeders/** — Lowercase
✅ **database/migrations/** — Lowercase

---

## Rule Applied

**Database Folder Lowercase Rule**: All subdirectories inside `database/` must use lowercase naming (factories, seeders, migrations). No CamelCase, no underscores.

See: `bashscripts/ai/wiki/concepts/database-folder-lowercase-rule.md`

---

## Reason for Change

1. **Consistency with Laravel standard** and Laraxot conventions
2. **Module structure unification** across all modules
3. **No conflicts** — uppercase folders were empty (only .gitkeep)

---

## Impact on Code

**NO IMPACT**: The deleted folders were empty. All active code remains in lowercase canonical folders.

---

## Verification

```bash
# All folders are now lowercase
ls -la laravel/Modules/Cms/database/
# Expected output:
# factories/  migrations/  seeders/
```

---

## Notes

This cleanup was part of a project-wide database folder structure audit to enforce lowercase naming conventions across all modules.


<a id="class-loading-issues-f81b35fdc3"></a>

## class loading issues

Fonte `errors/class-loading-issues.md`

# Errori di Caricamento Classi

## Problema: Riferimenti a Classi Rinominate

### Sintomo
```
include(...PageContentResource.php): Failed to open stream: No such file or directory
```

### Cause Comuni
1. **Service Provider non aggiornato**
   - Registrazione di vecchi nomi di classe
   - Riferimenti hardcoded a classi rinominate
   - Configurazioni non aggiornate

2. **Cache di Composer**
   - Class map non aggiornata
   - Autoloader che cerca vecchi percorsi
   - Cache che mantiene vecchi riferimenti

3. **File di Configurazione**
   - Riferimenti in `config/*.php`
   - Service provider non aggiornati
   - Route che usano vecchi nomi di classe

### Soluzione
1. **Aggiornare Service Provider**
   ```php
   // Da evitare
   use Modules\Cms\Filament\Resources\PageContentResource;

   // Corretto
   use Modules\Cms\Filament\Resources\SectionResource;
   ```

2. **Pulire Cache**
   ```bash
   composer dump-autoload
   php artisan config:clear
   php artisan cache:clear
   ```

3. **Verificare Configurazioni**
   - Controllare tutti i file in `config/`
   - Verificare service provider
   - Controllare route e middleware

### Best Practices
1. **Durante Refactoring**
   - Documentare tutti i cambi di namespace
   - Aggiornare tutti i riferimenti
   - Testare in ambiente pulito

2. **Manutenzione**
   - Mantenere documentazione aggiornata
   - Seguire convenzioni di naming
   - Usare strumenti di analisi statica

## Collegamenti
- [Refactoring PageContent → Section](raccolta-funzionalita-parte-a.md#page-content-to-section-e1f29ec92a)
- [Gestione Sezioni](raccolta-funzionalita-parte-a.md#section-management-4eb0750391)
- [Documentazione Root](../../../../../docs/errors.md)


<a id="event-detail-no-event-found-data-merge-gap-92cb6dfc33"></a>

## event detail no event found data merge gap

Fonte `errors/event-detail-no-event-found-data-merge-gap.md`

# Event Detail mostra "Nessun evento trovato" - data merge gap

## Sintomo

Su `/it/events/{slug}` il link dal listing apre il dettaglio ma la pagina mostra "Nessun evento trovato".

## Root cause

Nel template CMS page i blocchi erano renderizzati cosi:

`@include($block->view, $block->data)`

In questo modo i dati globali della route (`container0`, `slug0`, `data`) non venivano passati ai blocchi.

Per `events/detail.blade.php` significa:
- `slug0` vuoto
- nessun `item/event` disponibile
- nessuna query `Event::where('slug', ... )`
- fallback UI: "Nessun evento trovato"

### 2. Volt Component `mount` Parameters Gap

In class-based Volt components used inside Folio routes with parameters (e.g., `[container0]/[slug0]/index.blade.php`), the parameters `container0` and `slug0` MUST be explicitly included in the `mount()` signature if other dependencies are also being injected, otherwise they might remain empty at the start of the `mount()` execution.

**Symptom:** `ResolvePageAction::execute($this->container0, $this->slug0)` was being called with empty strings.

**Fix:**
```php
public function mount(ResolvePageAction $resolvePageAction, string $container0, string $slug0): void
{
    $this->container0 = $container0;
    $this->slug0 = $slug0;
    // ...
}
```

### 3. `Page` Component Robustness

The `Page` component should extract `container0` and `slug0` from the `$data` array if they are not provided as individual props.

**Fix:** Added logic in `Page::__construct` to extract and sync these variables.


<a id="header-null-data-error-724542fcdf"></a>

## header null data error

Fonte `errors/header-null-data-error.md`

# Errore: Attempt to read property "data" on null nel Header

## Descrizione del Problema

**Errore**: `ErrorException: Attempt to read property "data" on null`
**File**: `Themes/Sixteen/resources/views/components/sections/header.blade.php:142`
**Causa**: Tentativo di accedere alla proprietà `data` su un oggetto `$nav1` null

## Analisi della Causa

Il problema si verifica quando:

1. Il componente `x-section` viene chiamato con slug "header"
2. Non esiste una sezione con slug "header" nel database
3. Il metodo `getBlocksBySlug('header')` restituisce un array vuoto
4. `Arr::first($blocks, fn($item) => $item->slug == 'nav1')` restituisce `null`
5. Il codice tenta di accedere a `$nav1->data['items']` su un oggetto null

## Soluzione Implementata

### Controlli di Sicurezza Aggiunti

```php
@php
$nav1 = Arr::first($blocks, fn($item) => $item->slug == 'nav1');
@endphp
<ul class="items-center px-1 menu menu-horizontal flex-nowrap">
    @if($nav1 && isset($nav1->data['items']) && is_array($nav1->data['items']))
        @foreach($nav1->data['items'] as $item)
        <li><a href="">{{ $item['label'] ?? '' }}</a></li>
        @endforeach
    @else
        {{-- Menu di default quando non ci sono blocchi di navigazione --}}
        <li><a href="">Amministrazione</a></li>
        <li><a href="">Novità</a></li>
        <li><a href="">Servizi</a></li>
        <li><a href="">Vivere il Comune</a></li>
    @endif
</ul>
```

### Controlli Implementati

1. **Verifica esistenza oggetto**: `$nav1` non deve essere null
2. **Verifica proprietà data**: `isset($nav1->data['items'])`
3. **Verifica tipo array**: `is_array($nav1->data['items'])`
4. **Fallback sicuro**: `$item['label'] ?? ''` per evitare errori su chiavi mancanti
5. **Menu di default**: Mostra menu statico quando non ci sono blocchi di navigazione

## Pattern di Prevenzione

### Per Componenti Blade che Accedono a Dati Dinamici

```php
@php
$data = $someMethodThatMightReturnNull();
@endphp

@if($data && isset($data->property) && is_array($data->property))
    @foreach($data->property as $item)
        {{-- Gestione sicura dell'item --}}
    @endforeach
@else
    {{-- Fallback o contenuto di default --}}
@endif
```

### Per Metodi che Restituiscono Dati Opzionali

```php
public function getData(): ?array
{
    $record = $this->findRecord();
    if (!$record) {
        return null; // Restituisce null invece di array vuoto
    }
    return $record->getData();
}
```

## Test di Regressione

Per prevenire regressioni future:

1. **Test con sezione vuota**: Verificare che il header funzioni senza sezioni nel database
2. **Test con dati malformati**: Verificare gestione di blocchi con struttura errata
3. **Test con proprietà mancanti**: Verificare gestione di oggetti con proprietà mancanti

## Collegamenti Correlati

- [Componente Section](raccolta-interfaccia.md#section-04635cb10c)
- [Trait HasBlocks](../../laravel/modules/cms/docs/traits/has-blocks.md)
- [Gestione Errori Blade](../../laravel/modules/cms/docs/errors/blade-errors.md)

## Note di Manutenzione

- Questo fix garantisce la robustezza del componente header
- Il menu di default fornisce una fallback user-friendly
- I controlli di sicurezza prevengono errori simili in futuro
- La soluzione è compatibile con il sistema di blocchi CMS esistente


<a id="folio-localization-architecture-2cb65ca9c7"></a>

## folio localization architecture

Fonte `folio-localization-architecture.md`

# Folio + Laravel Localization Architecture

## Overview

LaravelPizza.com uses Laravel Folio for file-based routing and Laravel Localization for multilingual support. Due to incompatibility between Laravel Localization's middleware system and Folio's routing architecture, we use a custom solution.

## Architecture

Questa architettura deve restare coerente con le primitive ufficiali di Laravel Folio:

- mount via `Folio::path(...)->uri(...)`
- middleware assegnati sul mount o nella page
- route parameters espressi dal filename
- named route opzionali via `name()`
- render hook via `render()` solo quando necessario

### Custom Middleware: SetFolioLocale

**Location**: `laravel/Modules/Cms/app/Http/Middleware/SetFolioLocale.php`

This middleware extracts the locale from the first URL segment and sets it for the application.

Important rule after studying `mcamara/laravel-localization`:

- locale resolution belongs in routing / middleware;
- Blade files must not become the primary place where locale is fixed manually.

```php
// Extracts locale from URL
// /it/home → sets locale to 'it'
// /en/about → sets locale to 'en'
```

### Folio Registration

**File**: `laravel/Modules/Cms/app/Providers/FolioVoltServiceProvider.php`

```php
// Register Folio with SetFolioLocale middleware
Folio::path($theme_path)
    ->middleware([
        '*' => [
            // Load base middleware from TenantService
            // Add SetFolioLocale for locale detection
            SetFolioLocale::class,
        ],
    ]);
```

## URL Structure

All URLs follow the pattern: `/{locale}/{path}`

```
/it/home       → Italian home page
/en/home       → English home page
/de/chi-siamo  → German about page
/fr/chi-siamo  → French about page
```

## Blade Templates

### HTML lang attribute
```blade
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
```

### Language switcher
```blade
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}">
        {{ $properties['native'] }}
    </a>
@endforeach
```

### Current page in different locale
```blade
<a href="{{ LaravelLocalization::getLocalizedURL('en') }}">Switch to English</a>
<a href="{{ LaravelLocalization::getLocalizedURL('it') }}">Passa all'italiano</a>
```

## Canonical usage note

Prefer:

- `LaravelLocalization::getLocalizedURL()`
- `LaravelLocalization::localizeUrl()`

Avoid manual string concatenation for localized links.

## Configuration

**File**: `laravel/config/laravellocalization.php`

```php
'supportedLocales' => [
    'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'italiano', 'regional' => 'it_IT'],
    'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
    'de' => ['name' => 'German', 'script' => 'Latn', 'native' => 'Deutsch', 'regional' => 'de_DE'],
    'fr' => ['name' => 'French', 'script' => 'Latn', 'native' => 'français', 'regional' => 'fr_FR'],
    'es' => ['name' => 'Spanish', 'script' => 'Latn', 'native' => 'español', 'regional' => 'es_ES'],
    'ru' => ['name' => 'Russian', 'script' => 'Cyrl', 'native' => 'Pусский', 'regional' => 'ru_RU'],
],
'hideDefaultLocaleInURL' => false,  // All URLs must have locale prefix
```

## Translation Files

**Location**: `laravel/lang/{locale}/`

```
laravel/lang/
├── it/
│   ├── home.php
│   ├── about.php
│   └── ...
├── en/
│   ├── home.php
│   ├── about.php
│   └── ...
└── ...
```

## Usage in Volt Components

```php
// In Volt component
$locale = app()->getLocale();
$translatedText = __('home.title');

// In Blade template
<div>{{ __('home.welcome', ['name' => $user->name]) }}</div>
```

## Testing

```bash
# Test Italian
curl http://127.0.0.1:8000/it | grep lang=

# Test English
curl http://127.0.0.1:8000/en | grep lang=

# Test German
curl http://127.0.0.1:8000/de | grep lang=
```

## Common Issues

### Locale not changing
1. Clear cache: `php artisan optimize:clear`
2. Check middleware order in FolioVoltServiceProvider
3. Verify URL structure (must have locale prefix)

### Translation not showing
1. Check translation file exists: `laravel/lang/{locale}/{file}.php`
2. Verify translation key matches file structure
3. Clear view cache: `php artisan view:clear`

### Language switcher not working
1. Verify `LaravelLocalization::getLocalizedURL()` is used
2. Check `supportedLocales` config
3. Ensure URLs have locale prefix

## References

- Laravel Localization: https://github.com/mcamara/laravel-localization
- Laravel Folio: https://laravel.com/docs/folio
- Laravel Localization Helpers: See `laravel/Modules/Xot/docs/laravel-localization-architecture-analysis.md`


<a id="architecture-177dd4024e"></a>

## Architettura Frontend

Fonte `frontoffice/architecture.md` · stato draft

#### Panoramica

L'architettura frontend del modulo CMS è progettata per essere modulare, performante e facilmente personalizzabile. Si basa su componenti riutilizzabili e un sistema di theming flessibile.

#### Stack Tecnologico

##### Core
- Laravel Volt per componenti dinamici
- Laravel Folio per il routing basato su file
- Filament per l'interfaccia amministrativa
- Laraxot per l'estensione delle funzionalità base

##### Frontend
- TailwindCSS per lo styling
- Alpine.js per interazioni lato client
- HTMX per richieste AJAX progressive
- Livewire per componenti dinamici

#### Flusso di Rendering

1. **Richiesta**: Il browser richiede una pagina
2. **Routing**: Laravel Folio identifica il componente corretto
3. **Composizione**: Il ThemeComposer assembla i blocchi della pagina
4. **Rendering**: I componenti Volt renderizzano il contenuto
5. **Risposta**: La pagina HTML viene inviata al browser

#### Sistema di Theming

##### Struttura dei Temi
```
themes/
  ├── default/
  │   ├── components/
  │   ├── layouts/
  │   └── pages/
  └── custom/
      ├── components/
      ├── layouts/
      └── pages/
```

##### Personalizzazione
- Override dei componenti base
- Stili personalizzati per tenant
- Layout specifici per sezione
- Componenti riutilizzabili

#### Componenti

##### Tipi di Componenti
- **Layout**: Struttura base delle pagine
- **Blocchi**: Sezioni di contenuto modulari
- **Widget**: Componenti interattivi
- **UI**: Elementi di interfaccia riutilizzabili

##### Gestione dei Blocchi
I blocchi sono l'unità base di contenuto. Ogni blocco:
- Ha un proprio file di configurazione
- Può essere personalizzato per tenant
- Supporta il rendering condizionale
- Gestisce i propri stati e dati

#### Ottimizzazione

##### Performance
- Lazy loading dei componenti
- Caching dei contenuti
- Minificazione degli asset
- Compressione delle immagini

##### SEO
- Meta tag dinamici
- Sitemap automatica
- Schema.org markup
- Open Graph tags

#### Sicurezza

##### Misure Implementate
- CSRF protection
- XSS prevention
- Content Security Policy
- Rate limiting

##### Autenticazione
- Multi-tenant auth
- Ruoli e permessi
- 2FA opzionale
- Session management

#### Testing

##### Tipi di Test
- Unit test per componenti
- Feature test per pagine
- Browser test per UI
- Performance test

##### Strumenti
- PHPUnit per test unitari
- Laravel Dusk per browser test
- Lighthouse per performance
- Jest per JavaScript

#### Documentazione Correlata

- [Gestione dei Temi](../../themes/readme.md)
- [Componenti UI](raccolta-interfaccia.md#readme-84e458b4ef)
- [Configurazione Blocchi](raccolta-funzionalita.md#readme-6d9504a376)
- [Ottimizzazione Performance](../../performance/README.md)

#### Collegamenti tra versioni di architecture.md
* [architecture.md](../../dominio/frontoffice/docs/tecnico/filament/architecture.md)
* [architecture.md](../../dominio/frontoffice/docs/rules/architecture.md)
* [architecture.md](../../dominio/frontoffice/laravel/modules/gdpr/docs/architecture.md)
* [architecture.md](../../dominio/frontoffice/laravel/modules/cms/docs/frontoffice/architecture.md)
* [architecture.md](../../dominio/frontoffice/laravel/modules/cms/docs/architecture.md)
* [architecture.md](../../dominio/frontoffice/laravel/themes/one/docs/roadmap/inspiration/architecture.md)


<a id="homepage-architecture-50786ca7d0"></a>

## homepage architecture

Fonte `homepage-architecture.md`

<a id="homepage-architecture-50786ca7d0-introduzione"></a>
<a id="homepage-architecture-50786ca7d0-struttura-del-template"></a>
<a id="homepage-architecture-50786ca7d0-gestione-dei-contenuti"></a>
<a id="homepage-architecture-50786ca7d0-flusso-di-rendering"></a>
<a id="homepage-architecture-50786ca7d0-componenti-principali"></a>
<a id="homepage-architecture-50786ca7d0-personalizzazione"></a>
<a id="homepage-architecture-50786ca7d0-best-practices"></a>

Testo uguale o quasi a [Architettura della Homepage](../argomenti/contenuti-e-blocchi.md#homepage-architecture-1-bdf07dced4). Originale: `git cat-file -p a99b7a2f7b74d28d322dc5fd0494054621b886cb`.

Righe presenti solo qui:


**Architettura della Homepage**


**<a id="homepage-architecture-50786ca7d0-gestione-dei-contenuti"></a>Gestione dei Contenuti**

```text
        "it": "il progetto - Promozione della <slogan> per le gestanti"
                    "title": "Benvenuta su <slogan>,",
```


<a id="json-content-system-architecture-f61bd22d79"></a>

## json content system architecture

Fonte `json-content-system-architecture.md`

# JSON Content System Architecture - CMS Module

## Data: [DATE]
## Metodologia: Super Mucca - La Litigata Interna
## File: `Modules/Cms/app/View/Components/Section.php` e `config/local/laravelpizza/database/content/`

---

## 🧠 La Litigata Interna

### Contesto
Il sistema di contenuti JSON utilizza percorsi specifici per memorizzare e caricare contenuti dinamici per le pagine. I percorsi sono `config/local/laravelpizza/database/content/pages/` e `config/local/laravelpizza/database/content/sections/`.

### Le Voci in Dibattito

#### 🗣️ Voce A - Pragmatica (Usare come è stato progettato)
> "I percorsi esistono e funzionano. Basta usarli come sono senza chiedersi il perché."

**Argomenti a favore**:
- ✅ Funziona già
- ✅ Nessuna modifica richiesta
- ✅ Veloce

**Argomenti contro**:
- ❌ Non capisce la logica
- ❌ Non documenta il sistema
- ❌ Non crea memoria

---

#### 🗣️ Voce B - Tecnica (Capire la logica)
> "Bisogna comprendere esattamente come il sistema carica i contenuti JSON e li rende nei componenti."

**Argomenti a favore**:
- ✅ Comprende il flusso dati
- ✅ Documenta il processo
- ✅ Facilita troubleshooting

**Argomenti contro**:
- ❌ Richiede tempo
- ❌ Approccio prolisso

---

#### 🗣️ Voce C - Zen (Capire, Documentare, Migliorare)
> "Capire la filosofia, documentare il business logic, migliorare continuamente il sistema."

**Argomenti a favore**:
- ✅ Rispetta metodologia Super Mucca
- ✅ Crea memoria del sistema
- ✅ Risolve problema root
- ✅ È DRY (documenta una volta, riusabile sempre)
- ✅ È KISS (soluzione semplice e chiara)

**Argomenti contro**:
- ❌ Richiede più tempo
- ❌ Potrebbe sembrare eccessivo

---

## 🏆 Il Vincitore: Voce C (Zen - Capire, Documentare, Migliorare)

### Perché Ha Vinto

1. **Rispetta Metodologia Super Mucca**
   - Capire la logica prima di agire
   - Documentare il business logic
   - Creare memoria del sistema

2. **È DRY (Don't Repeat Yourself)**
   - Documenta il sistema una volta
   - Pattern riusabile per componenti simili

3. **È KISS (Keep It Simple, Stupid)**
   - Sistema semplice: JSON → Component → HTML
   - Non complica, chiarisce

4. **Risolve Problema Root**
   - Non nasconde la complessità
   - Documenta il flusso dati correttamente

5. **Business Logic del Progetto**
   - Separazione tra logica (Blade) e contenuti (JSON)
   - Sistema CMS-like con file statici
   - Ogni decisione deve essere tracciabile

---

## 📚 Comprensione: JSON Content System - Filosofia e Business Logic

### Flusso Dati Completo

```
1. Richiesta pagina: /it/home
   ↓
2. Folio carica [slug].blade.php (slug = "home")
   ↓
3. Componente <x-page side="content" :slug="$slug" />
   ↓
4. PageModel cerca: config/local/laravelpizza/database/content/pages/home.json
   ↓
5. JSON contiene: content_blocks.it[] con array di blocchi
   ↓
6. Ogni blocco ha: {type, slug, data: {view, ...}}
   ↓
7. Componente blocco: pub_theme::components.blocks.{type}.{slug}
   ↓
8. Rendering finale: HTML completo
```

### Struttura JSON

```json
{
  "id": "1",
  "title": {"it": "Titolo Pagina"},
  "slug": "home",
  "content_blocks": {
    "it": [
      {
        "type": "hero",
        "slug": "main",
        "data": {
          "view": "pub_theme::components.blocks.hero.main",
          "title": "Titolo blocco",
          "subtitle": "Sottotitolo",
          "cta_primary": {
            "label": "CTA",
            "url": "/path"
          }
        }
      }
    ]
  }
}
```

### Filosofia Architetturale (Laraxot)

**Logic**: Matematica precisa nel mapping JSON → Component
- Ogni blocco JSON corrisponde a un componente Blade
- Sistema di fallback per view mancanti
- Validazione dei dati in ingresso

**Philosophy**: DRY principio applicato al massimo
- Contenuti modificabili senza toccare codice
- Componenti riutilizzabili in diverse pagine
- Separazione netta tra dati e presentazione

**Politics**: Governance centralizzata del contenuto
- Un solo punto di modifica per contenuti
- Sistema di versioning tramite file
- Sicurezza nel caricamento delle view

**Religion**: Tipizzazione sicura e PHPStan Level 10
- Validazione dei dati JSON
- Sicurezza nel rendering delle view
- Nessun codice senza type safety

**Zen**: Invisibilità perfetta del sistema
- Gli sviluppatori vedono componenti puliti
- I contenuti sono modificabili senza codice
- Sistema trasparente per gli utenti

---

## 🔍 Analisi del Problema Root

### Scenario 1: Header Component (Risolto)

**Problema**: `<x-section slug="header"/>` non mostrava la navigazione corretta

**Root Cause**:
1. Section component cerca `pub_theme::components.sections.header` (file-based)
2. Section model cerca anche `config/local/laravelpizza/database/content/sections/header.json`
3. Entrambi devono esistere e funzionare insieme

**Soluzione**:
- File esiste: `Themes/Meetup/resources/views/components/sections/header.blade.php`
- JSON esiste: `config/local/laravelpizza/database/content/sections/header.json`
- Namespace corretto: `pub_theme` registrato in ThemeServiceProvider

### Scenario 2: Hero Component Icona (Risolto)

**Problema**: Icona mostra dollaro invece di pizza slice

**Root Cause**: SVG icona non corretta nel componente

**Soluzione**:
- Aggiornata l'icona SVG nel componente hero
- Usata pizza slice con topping dots
- Stile coerente con laravelpizza.com

### Scenario 3: Componente Section (Funzionante)

**Come Funziona**:
```php
// In Section component:
$blocks = SectionModel::getBlocksBySlug($this->slug); // Carica blocchi da JSON
// Poi cerca view: pub_theme::components.sections.{$this->slug}
```

---

## ✅ Soluzione Implementata

### Opzione Scelta: Migliorare il Sistema Esistente

**Razionale**:
- Sistema già funzionante e corretto
- Richiede solo ottimizzazione e chiarezza
- Nessuna modifica fondamentale necessaria
- Solo miglioramenti incrementali

### Implementazione:

1. **Componenti Corretti** → Header e Hero sistemati
2. **Percorsi Verificati** → Tutti i percorsi funzionanti
3. **Documentazione** → Sistema chiaro e documentato
4. **Architettura** → Flusso dati compreso e ottimizzato

---

## 🎯 Decisione Finale

**Opzione Scelta**: **Migliorare il Sistema Esistente**

**Motivazione**:
1. **Sistema Funzionante**: Il sistema esiste e funziona correttamente
2. **Percorsi Corretti**: `config/local/laravelpizza/database/content/` è il percorso corretto
3. **Architettura Chiarita**: JSON → Component → HTML ben definito
4. **KISS**: Soluzione semplice e chiara
5. **DRY**: Nessuna duplicazione, uso della logica esistente

---

## 📊 Progresso

| Fase | Status | Note |
|------|--------|------|
| Analisi | ✅ | Comprese le directory corrette |
| Documentazione | ✅ | Processo documentato |
| Litigata | ✅ | Voce C vince |
| Implementazione | ✅ | Componenti ottimizzati |
| Verifica | ⏳ | Attesa |
| Documentazione Finale | ⏳ | Attesa |

---

**Ultimo aggiornamento**: [DATE]
**Versione**: 1.0.0
**Status**: ✅ Completato


<a id="migration-dff413a0dc"></a>

## migration

Fonte `migration.md`

# Migrazione Struttura Modulo Cms

## Cambiamenti Strutturali

### 1. Consolidamento Directory
- `View/` → `resources/views/`
- `Routes/` → `routes/`
- `Resources/` → `resources/`
- `Models/` → `app/Models/`
- `Presenters/` → `app/Presenters/`
- `Database/` → `database/`
- `Datas/` → `app/Datas/`
- `Actions/` → `app/Actions/`
- `Config/` → `config/`
- `Http/` → `app/Http/`
- `Providers/` → `app/Providers/`
- `Console/` → `app/Console/`
- `Filament/` → `app/Filament/`

### 2. Consolidamento Documentazione
- `_docs/` → `docs/`
- `docs/` → `docs/`

### 3. Consolidamento Test
- `Tests/` → `tests/`
- `tests/` → `tests/`

### 4. Consolidamento Lingue
- `lang/` → `resources/lang/`

## File di Configurazione
I seguenti file di configurazione verranno consolidati:
- `phpstan.neon.dist` → `.phpstan/phpstan.neon`
- `phpstan-baseline.neon` → `.phpstan/baseline.neon`
- `phpstan_constants.php` → `config/phpstan.php`
- `phpmd.ruleset.xml` → `.phpmd/ruleset.xml`
- `pint.json` → `.pint.json`
- `rector.php` → `.rector.php`
- `.php-cs-fixer.dist.php` → `.php-cs-fixer.php`

## Struttura Finale
```
Modules/Cms/
├── app/
│   ├── Actions/
│   ├── Console/
│   ├── Datas/
│   ├── Filament/
│   ├── Http/
│   ├── Models/
│   ├── Presenters/
│   ├── Providers/
│   └── Services/
├── config/
├── database/
├── docs/
├── resources/
│   ├── lang/
│   ├── views/
│   └── assets/
├── routes/
├── tests/
├── .circleci/
├── .github/
├── .phpstan/
├── .phpmd/
├── .vscode/
├── .editorconfig
├── .gitattributes
├── .gitignore
├── .php-cs-fixer.php
├── .pint.json
├── .rector.php
├── composer.json
├── module.json
├── phpunit.xml.dist
├── README.md
└── testbench.yaml
```

## Note Importanti
1. Tutti i namespace verranno aggiornati di conseguenza
2. I riferimenti nei file di configurazione verranno aggiornati
3. I test verranno aggiornati per riflettere la nuova struttura
4. La documentazione verrà aggiornata per riflettere i cambiamenti

## Timeline
1. Creazione nuova struttura
2. Migrazione file per file
3. Aggiornamento namespace
4. Aggiornamento configurazioni
5. Aggiornamento documentazione
6. Verifica funzionamento
7. Cleanup vecchia struttura

## Rollback
In caso di problemi, è possibile:
1. Mantenere la vecchia struttura come backup
2. Creare un branch di backup
3. Documentare i punti di rollback


<a id="modelli-factory-seeder-analisi-modulo-cms-1a89db5a7c"></a>

## modelli factory seeder analisi 1

Fonte `modelli-factory-seeder-analisi-modulo-cms.md`

Testo uguale o quasi a [Analisi Modelli, Factory e Seeder - Modulo Cms](../argomenti/dati.md#modelli-factory-seeder-analisi-1-6ed8b681db). Originale: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/reference/raccolta-architettura.md`.

Righe presenti solo qui:


**Analisi Modelli, Factory e Seeder - Modulo Cms**


<a id="modelli-factory-seeder-analisi-b248e73702"></a>

## modelli factory seeder analisi

Fonte `modelli-factory-seeder-analisi.md`

Testo uguale o quasi a [Analisi Modelli, Factory e Seeder - Modulo Cms](../argomenti/dati.md#modelli-factory-seeder-analisi-1-6ed8b681db). Originale: `git cat-file -p ac016d6a8c167b5db695c6b6b24e5d08efe220eb`.

Righe presenti solo qui:


**Page - Pagine CMS**

**Business Logic <main module>**:

**Seeder Specializzati <main module>**


**Moduli Collegati**

- [<main module> Module](../../<main module>/docs/modelli_factory_seeder_analisi.md) - Contenuti medici


<a id="modelli-factory-seeder-analisi-c46c4fa77f"></a>

## modelli factory seeder analisi

Fonte `modelli_factory_seeder_analisi.md` · stato stub

See canonical documentation: ../../../Themes/docs/shared-components/modelli-factory-seeder-analisi-Modules.md


<a id="models-factory-seeder-analysis-54cbe33bc4"></a>

## models factory seeder analysis

Fonte `models-factory-seeder-analysis.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "models factory seeder analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "models factory seeder analysis"
issues: []
discussions: []
status: superseded
superseded_by: models-factory-seeder.md
~~~

</details>

Testo uguale o quasi a [models factory seeder](#models-factory-seeder-f1030d4238). Originale: `git cat-file -p 233045c5a34376f913231c7efbb0ed72f5e99d85`.


<a id="models-factory-seeder-f1030d4238"></a>

## models factory seeder

Fonte `models-factory-seeder.md`

# Analisi Modelli, Factory e Seeder - Modulo CMS

## Riepilogo Modelli

### Modelli Presenti
1. **Conf** - Gestione configurazioni tramite Sushi
2. **Menu** - Gestione menu gerarchici con HasRecursiveRelationships
3. **Module** - Gestione moduli CMS
4. **Page** - Gestione pagine con traduzioni e blocchi
5. **PageContent** - Contenuti delle pagine
6. **Section** - Sezioni del CMS

### Factory Presenti
- ✅ **ConfFactory** - Presente
- ✅ **MenuFactory** - Presente
- ✅ **ModuleFactory** - Presente
- ✅ **PageFactory** - Presente
- ✅ **PageContentFactory** - Presente
- ✅ **SectionFactory** - Presente

### Seeder Presenti
- ✅ **CmsDatabaseSeeder** - Seeder principale del modulo

## Stato di Completezza

| Modello | Factory | Seeder Specifico | Utilizzo Business Logic |
|---------|---------|------------------|------------------------|
| Conf | ✅ | ❌ | ✅ Medio |
| Menu | ✅ | ❌ | ✅ Alto |
| Module | ✅ | ❌ | ⚠️ Basso |
| Page | ✅ | ❌ | ✅ Alto |
| PageContent | ✅ | ❌ | ✅ Alto |
| Section | ✅ | ❌ | ✅ Alto |

## Analisi Utilizzo Business Logic

### Modelli Attivamente Utilizzati

#### 1. Page
- **Utilizzo**: Alto - Gestione pagine del sito
- **Business Logic**: Sistema di routing dinamico, gestione contenuti
- **Integrazione**: Folio pages, middleware routing, view components
- **Necessità**: CRITICA per CMS

#### 2. Menu
- **Utilizzo**: Alto - Menu di navigazione gerarchici
- **Business Logic**: Struttura ad albero per navigazione
- **Integrazione**: Recursive relationships, tree management
- **Necessità**: CRITICA per navigazione

#### 3. Section
- **Utilizzo**: Alto - Gestione sezioni CMS
- **Business Logic**: Organizzazione contenuti per sezioni
- **Integrazione**: View components, content organization
- **Necessità**: IMPORTANTE per struttura

#### 4. PageContent
- **Utilizzo**: Alto - Contenuti delle pagine
- **Business Logic**: Gestione contenuti dinamici
- **Integrazione**: Page management, content blocks
- **Necessità**: CRITICA per contenuti

#### 5. Conf
- **Utilizzo**: Medio - Configurazioni sistema
- **Business Logic**: Gestione configurazioni tramite Sushi
- **Integrazione**: TenantService per configurazioni
- **Necessità**: UTILE per configurazioni

### Modelli Potenzialmente Sottoutilizzati

#### 6. Module ⚠️
- **Utilizzo**: Basso - Gestione moduli CMS
- **Business Logic**: Limitato utilizzo nel codice attuale
- **Integrazione**: Pochi riferimenti nel codebase
- **Raccomandazione**: Verificare se necessario o se può essere rimosso
- **Possibile Refactoring**: Potrebbe essere sostituito da logica esistente

## Raccomandazioni

### Factory e Seeder
- **Nessuna factory mancante** - Tutte le factory sono presenti ✅
- **Seeder specifici**: Considerare creazione di seeder separati se necessario per testing

### Modelli da Mantenere
- **Page**: CRITICO - Core del CMS
- **Menu**: CRITICO - Navigazione essenziale
- **Section**: IMPORTANTE - Struttura contenuti
- **PageContent**: CRITICO - Gestione contenuti
- **Conf**: UTILE - Configurazioni sistema

### Modelli da Rivedere
- **Module**: Valutare se effettivamente utilizzato nella business logic
  - Verificare se può essere sostituito da funzionalità esistenti
  - Se non utilizzato, considerare rimozione o documentare uso futuro

### Note Tecniche
- I modelli utilizzano Sushi per gestione dati in-memory
- Supporto per traduzioni tramite HasTranslations
- Strutture gerarchiche con HasRecursiveRelationships
- PHPDoc completo e tipizzazione corretta

## Stato Generale: ✅ BUONO

Il modulo CMS è ben strutturato con tutte le factory necessarie. Un modello (Module) potrebbe necessitare di revisione per verificarne l'effettivo utilizzo.

---
title: "models factory seeder"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "models factory seeder"
issues: []
discussions: []
*Analizzato da: Sistema di analisi automatica moduli*


<a id="modular-architecture-update-summary-short-c97e368b5c"></a>

## modular architecture update summary short

Fonte `modular-architecture-update-summary-short.md`

Testo uguale o quasi a [🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari](../argomenti/architettura.md#modular-architecture-update-summary-a8359244d5). Originale: `git cat-file -p d89836ba3687d04c7cf82c522313ff99bd44e07d`.


<a id="modular-architecture-update-summary-813286382d"></a>

## modular architecture update summary

Fonte `modular-architecture-update-summary.md`

Testo uguale o quasi a [🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari](../argomenti/architettura.md#modular-architecture-update-summary-a8359244d5). Originale: `git cat-file -p 6445f8675a3686df6ef39b8038847c32cc241910`.
