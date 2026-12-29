# wiki/04-contenuti-pagine-seo.md - wiki canonical Cms (BMAD + second brain)

17 sorgenti consolidate lossless 2026-12-29: contenuti integrali sotto heading con path originale; duplicati esatti sha256 citati senza ripetere il corpo. Backup bundle+tar fuori repo sul server Ploi.

## actions/page-resolution-pipeline.md

<!-- source: actions/page-resolution-pipeline.md -->

---
qmd: "page resolution pipeline"
issues: []
discussions: []
title: "Page Resolution Pipeline — Cms Module"
type: documentation
created: 2026-07-20
updated: 2026-07-20
confidence: high
tags: [folio, actions, page-resolution, cms, schema-org]
related:
  - ../wiki/reference/raccolta-architettura-parte-a.md#queueable-actions-c2ff2aa791
  - ../wiki/reference/raccolta-interfaccia.md#get-cms-view-action-a0460c3da6
---

# Page Resolution Pipeline — Cms Module

Questo modulo non usa `web.php` né `Http\Controllers` per servire pagine pubbliche: le rotte
`[container0]/[slug0]` sono Folio pages nel tema attivo. Le Actions qui documentate sono
i pezzi non ovvi della pipeline che trasforma quei due parametri di rotta in contenuto
renderizzato.

## `GetPageAction`

`app/Actions/GetPageAction.php`

Data la coppia `(container0, slug0)` di una rotta Folio, decide **cosa** renderizzare,
in ordine di priorità:

1. **Modello dinamico**: prova a caricare un Eloquent model associato al `container0`
   (es. `events` → `Modules\Meetup\Models\Event`). La mappa dei container noti è
   hard-coded (`$knownMappings`) più un fallback via `config('xra.container0_model_map')`
   e infine un tentativo per convenzione (`Modules\{Container}\Models\{Singular}`,
   `App\Models\{Singular}`). Il caso `container0 === 'profile'` ha una risoluzione
   dedicata (`resolvePublicProfileItem`) che prova `User` e poi profili di modulo.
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
  `execute()`, nessun repository — vedi [queueable-actions.md](../wiki/reference/raccolta-architettura-parte-a.md#queueable-actions-c2ff2aa791).
- Nessuna di queste Action tocca `web.php`: sono chiamate dalle Folio page del tema
  attivo (`Themes/*/resources/views/pages/...`) o da componenti Blade.

## admin-panel-pages.md

<!-- source: admin-panel-pages.md -->

---
title: "Pannello Cms: pagine interne"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#620
---
# Pannello Cms: pagine interne

- Aspetto → Header (`Clusters/Appearance/Pages/Headernav`): tolto `InteractsWithForms` di Filament 3, che sostituiva
  lo schema della pagina con un form senza `statePath('data')` e scriveva nella proprietà protetta `$view` (500).
  Ora è come Footer.

Default generali: `Modules/Xot/docs/back-office-internal-pages.md`.

## cms-subpages-folders.md

<!-- source: cms-subpages-folders.md -->

# Sotto-pagine CMS: una cartella per contenitore

Regola: **una pagina che sta "sotto" un contenitore è un file JSON nella cartella del contenitore**.

```
config/local/<tenant>/database/content/pages/
├── home.json                 slug "home"          -> /{lingua}
├── events.json               slug "events"        -> /{lingua}/events
├── events/
│   ├── view.json             slug "view" -> "events.view"   dettaglio di un evento (/events/{slug-evento})
│   ├── my.json               slug "my"   -> "events.my"     /{lingua}/events/my     (middleware auth)
│   └── past.json             slug "past" -> "events.past"   /{lingua}/events/past
└── profile/
    ├── view.json             slug "view" -> "profile.view"  profilo pubblico (/profile/{id-utente})
    └── edit.json             slug "edit" -> "profile.edit"  /{lingua}/profile/edit  (middleware auth)
```

Nel JSON della sottocartella `id` e `slug` sono **solo l'ultima parte** (`"slug": "edit"`): il prefisso lo aggiunge
`SushiToJsons::collectRowsFromJsonFiles()` (modulo Tenant), che legge `pages/**.json` e, per un file in
`a/b/x.json`, espone `id` e `slug` come `a.b.<valore>`. Scrivere `"slug": "profile-edit"` dentro `profile/`
produce `profile.profile-edit`, che non corrisponde a nessun URL.

## Come l'URL trova il file

| URL | Rotta Folio del tema | Pagina CMS |
|---|---|---|
| `/it/events/my` | `pages/[container0]/[slug0]/index.blade.php` | prima un evento con slug `my`; se non c'è, `events.my` (404 se manca anche quello) |
| `/it/profile/edit` | `pages/profile/[id].blade.php` | `profile.edit` se esiste; altrimenti `{id}` è un utente e la pagina è `profile.view` |
| `/it/about` | `pages/[slug].blade.php` | `about` |

`PageSlugMiddleware` applica il `middleware` dichiarato nel JSON (es. `["auth"]`). Il primo candidato che prova è
**il percorso stesso** (`/profile/edit` -> `profile.edit`): il nome della rotta Folio (`profile.view`) indica la
pagina generica del contenitore e, controllato per primo, nascondeva l'`auth` della sotto-pagina.

`Event::uniqueSlug()` non assegna mai a un evento lo slug di una sotto-pagina di `events` (`my`, `past`, `view`):
l'evento renderebbe irraggiungibile la pagina.

## Creare una sotto-pagina

1. `pages/<contenitore>/<nome>.json` con `"id": "<nome>"`, `"slug": "<nome>"`, titolo e blocchi in tutte le lingue.
2. Se serve l'accesso: `"middleware": ["auth"]`.
3. Link con `LaravelLocalization::localizeUrl('/<contenitore>/<nome>')`.
4. Un test che apre `/{lingua}/<contenitore>/<nome>` (ospite e loggato se ha `auth`).

Niente file piatti con il trattino (`events-my.json`) e niente varianti con il trattino nei resolver: una sola
convenzione. I vecchi indirizzi `/events-my` e `/events-past` reindirizzano (301) ai nuovi tramite gli alias in
`config/local/laravelpizza/seo.php`.

Perché questa regola è stata scritta: [lessons/flattened-cms-subpages-error-analysis.md](wiki/reference/raccolta-diagnostica.md#flattened-cms-subpages-error-analysis-9e37e644b3).

## content-json-mapping-1.md

<!-- source: content-json-mapping-1.md -->

---
title: "content json mapping 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "content json mapping 1"
issues: []
discussions: []
---

# Mappatura tra Slug e File JSON

## Indice
- [Introduzione](#introduzione)
- [Architettura del Sistema](#architettura-del-sistema)
- [Il Trait SushiToJsons](#il-trait-sushitojsons)
- [Flusso di Caricamento dei Contenuti](#flusso-di-caricamento-dei-contenuti)
- [Perché lo Slug "home" è Collegato al File 1.json](#perché-lo-slug-home-è-collegato-al-file-1json)
- [Vantaggi di Questa Architettura](#vantaggi-di-questa-architettura)
- [Personalizzazione e Estensione](#personalizzazione-e-estensione)

## Introduzione

In questo sistema, i contenuti delle pagine sono gestiti tramite file JSON memorizzati in una directory specifica. Questo documento spiega in dettaglio come funziona il meccanismo che collega uno slug di pagina (come "home") a un file JSON specifico (come `1.json`).

## Architettura del Sistema

Il sistema di gestione dei contenuti si basa su diversi componenti chiave:

1. **Modello Page**: Definito in `Modules/Cms/app/Models/Page.php`, rappresenta una pagina del sito
2. **Trait SushiToJsons**: Definito in `Modules/Tenant/app/Models/Traits/SushiToJsons.php`, gestisce il caricamento dei dati dai file JSON
3. **ThemeComposer**: Definito in `Modules/Cms/app/View/Composers/ThemeComposer.php`, fornisce metodi per visualizzare i contenuti delle pagine
4. **TenantService**: Definito in `Modules/Tenant/app/Services/TenantService.php`, gestisce i percorsi dei file specifici del tenant

Questa architettura implementa un pattern di "database virtuale" basato su file JSON, utilizzando la libreria [Sushi](https://github.com/calebporzio/sushi) che permette di trattare dati non-database come modelli Eloquent.

## Il Trait SushiToJsons

Il trait `SushiToJsons` è il componente centrale che gestisce la mappatura tra gli slug delle pagine e i file JSON. Ecco come funziona:

```php
trait SushiToJsons
{
    use \Sushi\Sushi;

    public function getSushiRows(): array
    {
        $tbl = $this->getTable();
        $path = TenantService::filePath('database/content/'.$tbl);
        $files = File::glob($path.'/*.json');
        $rows = [];
        foreach ($files as $id => $file) {
            $json = File::json($file);
            $item = [];
            foreach ($this->schema ?? [] as $name => $type) {
                $value = $json[$name] ?? null;
                if (is_array($value)) {
                    $value = json_encode($value, JSON_PRETTY_PRINT);
                }
                $item[$name] = $value;
            }
            $rows[] = $item;
        }

        return $rows;
    }

    public function getJsonFile(): string
    {
        Assert::string($tbl = $this->getTable());
        Assert::string($id = $this->getKey());

        $filename = 'database/content/'.$tbl.'/'.$id.'.json';

        $file = TenantService::filePath($filename);

        return $file;
    }

    // Altri metodi...
}
```

Questo trait implementa due metodi fondamentali:

1. **getSushiRows()**: Carica tutti i file JSON dalla directory corrispondente alla tabella del modello e li converte in un array di righe che Sushi può utilizzare come "database virtuale"
2. **getJsonFile()**: Determina il percorso del file JSON corrispondente a un'istanza specifica del modello

## Flusso di Caricamento dei Contenuti

Quando viene richiesta la homepage, il flusso di caricamento dei contenuti è il seguente:

1. Il template `index.blade.php` chiama `$_theme->showPageContent('home')`
2. Il metodo `showPageContent` nel `ThemeComposer` cerca una pagina con lo slug "home":
   ```php
   public function showPageContent(string $slug): Renderable
   {
       Assert::isInstanceOf($page = Page::firstOrCreate(['slug' => $slug], ['title' => $slug, 'content_blocks' => []]), Page::class, '['.__LINE__.']['.__FILE__.']');

       $blocks = $page->content_blocks;

       if (! is_array($blocks)) {
           $blocks = [];
       }
       $page = new \Modules\UI\View\Components\Render\Blocks(blocks: $blocks, model: $page);

       return $page->render();
   }
   ```
3. Il modello `Page` utilizza il trait `SushiToJsons` per caricare i dati dai file JSON
4. Il metodo `getSushiRows()` carica tutti i file JSON dalla directory `database/content/pages/`
5. Sushi converte questi dati in un "database virtuale" che il modello `Page` può interrogare
6. Quando viene eseguita la query `Page::firstOrCreate(['slug' => 'home'], ...)`, Sushi cerca tra i dati caricati una riga con lo slug "home"
7. Se trova una corrispondenza (in questo caso nel file `1.json`), restituisce quella riga come istanza del modello `Page`
8. I blocchi di contenuto vengono estratti dal modello e passati al componente `Blocks` per il rendering

## Perché lo Slug "home" è Collegato al File 1.json
Questo avviene perché il trait `SushiToJsons` carica tutti i JSON in `/config/local/saluteora/database/content/pages/`, e la query Eloquent `Page::firstOrCreate(['slug'=>'home'], ...)` cerca nello "slug" interno di ogni file. Il file `1.json` contiene `"slug": "home"`, perciò viene restituito.

Consulta anche la documentazione di riferimento in root: ../../../../../docs/gestione-homepage.md

## Vantaggi di Questa Architettura

Questa architettura offre numerosi vantaggi:

1. **Semplicità**: I contenuti sono memorizzati in file JSON facilmente modificabili
2. **Versionamento**: I file JSON possono essere versionati con Git
3. **Portabilità**: I contenuti possono essere facilmente trasferiti tra ambienti
4. **Flessibilità**: Nuove pagine possono essere aggiunte semplicemente creando nuovi file JSON
5. **Interfaccia Familiare**: Grazie a Sushi, i dati possono essere manipolati utilizzando l'API di Eloquent
6. **Multi-tenancy**: Il `TenantService` permette di avere contenuti specifici per ogni tenant

## Personalizzazione e Estensione

Per personalizzare o estendere questo sistema:

1. **Aggiungere Nuove Pagine**: Creare un nuovo file JSON nella directory `database/content/pages/` con un ID univoco e uno slug appropriato
2. **Modificare Pagine Esistenti**: Modificare il file JSON corrispondente alla pagina desiderata
3. **Estendere il Modello Page**: Aggiungere nuovi campi o metodi al modello `Page` per supportare nuove funzionalità
4. **Personalizzare il Rendering**: Modificare il componente `Blocks` o creare nuovi componenti per supportare nuovi tipi di blocchi di contenuto

## Conclusione

Il sistema di mappatura tra slug e file JSON è un esempio di un'architettura ben progettata che combina la semplicità dei file JSON con la potenza dei modelli Eloquent. Questo approccio offre un modo flessibile e manutenibile per gestire i contenuti delle pagine, consentendo agli sviluppatori di concentrarsi sulla creazione di un'esperienza utente eccellente senza doversi preoccupare della complessità del backend.

## content-json-mapping_1.md

<!-- source: content-json-mapping_1.md -->

---
title: "content json mapping 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "content json mapping 1"
issues: []
discussions: []
---

# Mappatura tra Slug e File JSON

## Indice
- [Introduzione](#introduzione)
- [Architettura del Sistema](#architettura-del-sistema)
- [Il Trait SushiToJsons](#il-trait-sushitojsons)
- [Flusso di Caricamento dei Contenuti](#flusso-di-caricamento-dei-contenuti)
- [Perché lo Slug "home" è Collegato al File 1.json](#perché-lo-slug-home-è-collegato-al-file-1json)
- [Vantaggi di Questa Architettura](#vantaggi-di-questa-architettura)
- [Personalizzazione e Estensione](#personalizzazione-e-estensione)

## Introduzione

In questo sistema, i contenuti delle pagine sono gestiti tramite file JSON memorizzati in una directory specifica. Questo documento spiega in dettaglio come funziona il meccanismo che collega uno slug di pagina (come "home") a un file JSON specifico (come `1.json`).

## Architettura del Sistema

Il sistema di gestione dei contenuti si basa su diversi componenti chiave:

1. **Modello Page**: Definito in `Modules/Cms/app/Models/Page.php`, rappresenta una pagina del sito
2. **Trait SushiToJsons**: Definito in `Modules/Tenant/app/Models/Traits/SushiToJsons.php`, gestisce il caricamento dei dati dai file JSON
3. **ThemeComposer**: Definito in `Modules/Cms/app/View/Composers/ThemeComposer.php`, fornisce metodi per visualizzare i contenuti delle pagine
4. **TenantService**: Definito in `Modules/Tenant/app/Services/TenantService.php`, gestisce i percorsi dei file specifici del tenant

Questa architettura implementa un pattern di "database virtuale" basato su file JSON, utilizzando la libreria [Sushi](https://github.com/calebporzio/sushi) che permette di trattare dati non-database come modelli Eloquent.

## Il Trait SushiToJsons

Il trait `SushiToJsons` è il componente centrale che gestisce la mappatura tra gli slug delle pagine e i file JSON. Ecco come funziona:

```php
trait SushiToJsons
{
    use \Sushi\Sushi;

    public function getSushiRows(): array
    {
        $tbl = $this->getTable();
        $path = TenantService::filePath('database/content/'.$tbl);
        $files = File::glob($path.'/*.json');
        $rows = [];
        foreach ($files as $id => $file) {
            $json = File::json($file);
            $item = [];
            foreach ($this->schema ?? [] as $name => $type) {
                $value = $json[$name] ?? null;
                if (is_array($value)) {
                    $value = json_encode($value, JSON_PRETTY_PRINT);
                }
                $item[$name] = $value;
            }
            $rows[] = $item;
        }

        return $rows;
    }

    public function getJsonFile(): string
    {
        Assert::string($tbl = $this->getTable());
        Assert::string($id = $this->getKey());

        $filename = 'database/content/'.$tbl.'/'.$id.'.json';

        $file = TenantService::filePath($filename);

        return $file;
    }
    
    // Altri metodi...
}
```

Questo trait implementa due metodi fondamentali:

1. **getSushiRows()**: Carica tutti i file JSON dalla directory corrispondente alla tabella del modello e li converte in un array di righe che Sushi può utilizzare come "database virtuale"
2. **getJsonFile()**: Determina il percorso del file JSON corrispondente a un'istanza specifica del modello

## Flusso di Caricamento dei Contenuti

Quando viene richiesta la homepage, il flusso di caricamento dei contenuti è il seguente:

1. Il template `index.blade.php` chiama `$_theme->showPageContent('home')`
2. Il metodo `showPageContent` nel `ThemeComposer` cerca una pagina con lo slug "home":
   ```php
   public function showPageContent(string $slug): Renderable
   {
       Assert::isInstanceOf($page = Page::firstOrCreate(['slug' => $slug], ['title' => $slug, 'content_blocks' => []]), Page::class, '['.__LINE__.']['.__FILE__.']');

       $blocks = $page->content_blocks;

       if (! is_array($blocks)) {
           $blocks = [];
       }
       $page = new \Modules\UI\View\Components\Render\Blocks(blocks: $blocks, model: $page);

       return $page->render();
   }
   ```
3. Il modello `Page` utilizza il trait `SushiToJsons` per caricare i dati dai file JSON
4. Il metodo `getSushiRows()` carica tutti i file JSON dalla directory `database/content/pages/`
5. Sushi converte questi dati in un "database virtuale" che il modello `Page` può interrogare
6. Quando viene eseguita la query `Page::firstOrCreate(['slug' => 'home'], ...)`, Sushi cerca tra i dati caricati una riga con lo slug "home"
7. Se trova una corrispondenza (in questo caso nel file `1.json`), restituisce quella riga come istanza del modello `Page`
8. I blocchi di contenuto vengono estratti dal modello e passati al componente `Blocks` per il rendering

## Perché lo Slug "home" è Collegato al File 1.json
Questo avviene perché il trait `SushiToJsons` carica tutti i JSON in `/config/local/<nome progetto>/database/content/pages/`, e la query Eloquent `Page::firstOrCreate(['slug'=>'home'], ...)` cerca nello "slug" interno di ogni file. Il file `1.json` contiene `"slug": "home"`, perciò viene restituito.

Consulta anche la documentazione di riferimento in root: ../../../../docs/gestione-homepage.md

## Vantaggi di Questa Architettura

Questa architettura offre numerosi vantaggi:

1. **Semplicità**: I contenuti sono memorizzati in file JSON facilmente modificabili
2. **Versionamento**: I file JSON possono essere versionati con Git
3. **Portabilità**: I contenuti possono essere facilmente trasferiti tra ambienti
4. **Flessibilità**: Nuove pagine possono essere aggiunte semplicemente creando nuovi file JSON
5. **Interfaccia Familiare**: Grazie a Sushi, i dati possono essere manipolati utilizzando l'API di Eloquent
6. **Multi-tenancy**: Il `TenantService` permette di avere contenuti specifici per ogni tenant

## Personalizzazione e Estensione

Per personalizzare o estendere questo sistema:

1. **Aggiungere Nuove Pagine**: Creare un nuovo file JSON nella directory `database/content/pages/` con un ID univoco e uno slug appropriato
2. **Modificare Pagine Esistenti**: Modificare il file JSON corrispondente alla pagina desiderata
3. **Estendere il Modello Page**: Aggiungere nuovi campi o metodi al modello `Page` per supportare nuove funzionalità
4. **Personalizzare il Rendering**: Modificare il componente `Blocks` o creare nuovi componenti per supportare nuovi tipi di blocchi di contenuto

## Conclusione

Il sistema di mappatura tra slug e file JSON è un esempio di un'architettura ben progettata che combina la semplicità dei file JSON con la potenza dei modelli Eloquent. Questo approccio offre un modo flessibile e manutenibile per gestire i contenuti delle pagine, consentendo agli sviluppatori di concentrarsi sulla creazione di un'esperienza utente eccellente senza doversi preoccupare della complessità del backend.

## custom-404-page-1.md

<!-- source: custom-404-page-1.md -->

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "custom 404 page 1"
issues: []
discussions: []
title: Custom 404 Page
description: Custom 404 pages with Jigsaw docs starter template
extends: _layouts.documentation
section: content
---

# Custom 404 Page {#custom-404-page}

This starter template includes a custom __404 Not Found__ error page, located at `/source/404.blade.php`. [To preview the 404 page](/404), you can visit `/404` in your browser.

```html
<!-- source/404.blade.php -->
@extends('_layouts.master')

@section('body')
<div class="flex flex-col items-center mt-32 text-gray-700">
    <h1 class="text-6xl leading-none mb-2">404</h1>
    <h2 class="text-3xl">Page not found</h2>

    <hr class="block w-full max-w-lg mx-auto my-8 border">

    <p class="text-xl">Need to update this page? See the <a title="404 Page Documentation" href="/docs/404"> documentation here</a>.</p>
</div>
@endsection
```

---

Depending on where your site is hosted, you may need to configure your server to use the custom 404 page. For more details, visit the [Jigsaw documentation about configuring a custom 404 page.](https://jigsaw.tighten.co/docs/custom-404-page/)

## Collegamenti tra versioni di custom-404-page.md
* [custom-404-page.md](wiki/reference/raccolta-funzionalita-parte-b.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](wiki/reference/raccolta-funzionalita-parte-b.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](wiki/reference/raccolta-funzionalita-parte-b.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](wiki/reference/raccolta-funzionalita-parte-b.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](wiki/reference/raccolta-funzionalita-parte-b.md#custom-404-page-1ac71ebd26)

## custom-404-page_1.md

<!-- source: custom-404-page_1.md -->

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "custom 404 page 1"
issues: []
discussions: []
title: Custom 404 Page
description: Custom 404 pages with Jigsaw docs starter template
extends: _layouts.documentation
section: content
---

# Custom 404 Page {#custom-404-page}

This starter template includes a custom __404 Not Found__ error page, located at `/source/404.blade.php`. [To preview the 404 page](/404), you can visit `/404` in your browser.

```html
<!-- source/404.blade.php -->
@extends('_layouts.master')

@section('body')
<div class="flex flex-col items-center mt-32 text-gray-700">
    <h1 class="text-6xl leading-none mb-2">404</h1>
    <h2 class="text-3xl">Page not found</h2>

    <hr class="block w-full max-w-lg mx-auto my-8 border">

    <p class="text-xl">Need to update this page? See the <a title="404 Page Documentation" href="/project_docs/404"> documentation here</a>.</p>
</div>
@endsection
```

---

Depending on where your site is hosted, you may need to configure your server to use the custom 404 page. For more details, visit the [Jigsaw documentation about configuring a custom 404 page.](https://jigsaw.tighten.co/project_docs/custom-404-page/)
### Versione HEAD

## Collegamenti tra versioni di custom-404-page.md
* [custom-404-page.md](../../../Gdpr/project_docs/custom-404-page.md)
* [custom-404-page.md](../../../Xot/project_docs/custom-404-page.md)
* [custom-404-page.md](../../../UI/project_docs/custom-404-page.md)
* [custom-404-page.md](../../../Tenant/project_docs/it/custom-404-page.md)
* [custom-404-page.md](../../../Cms/project_docs/custom-404-page.md)

### Versione Incoming

---
* [custom-404-page.md](wiki/reference/raccolta-funzionalita-parte-b.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](wiki/reference/raccolta-funzionalita-parte-b.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](wiki/reference/raccolta-funzionalita-parte-b.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](wiki/reference/raccolta-funzionalita-parte-b.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](wiki/reference/raccolta-funzionalita-parte-b.md#custom-404-page-1ac71ebd26)

## design-comuni-homepage.md

<!-- source: design-comuni-homepage.md -->

---
title: "design comuni homepage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "design comuni homepage"
issues: []
discussions: []
---

# Design Comuni Homepage Parity

**Last verified**: 2026-04-03
**Module**: Cms
**Theme**: Sixteen
**Scope**: coordination between Cms-driven page structure and theme-level visual parity work

## Runtime ownership

La homepage di test ` /it/tests/homepage ` e' orchestrata da due livelli distinti:

### Cms / content layer
- `config/local/fixcity/database/content/pages/tests.homepage.json`
- struttura contenuti, blocchi, ordine delle sezioni
- contratto dati per la pagina di test

### Theme / presentation layer
- `Themes/Sixteen/resources/views/pages/tests/[slug].blade.php`
- `Themes/Sixteen/resources/css/app.css`
- `Themes/Sixteen/resources/js/app.js`
- resa visuale finale, spacing, tipografia, component rhythm e normalizzazioni runtime

## Current status

- Il confronto del `body` senza script e' oltre la soglia del 90%.
- Le differenze residue piu' importanti sono visive, non di struttura CMS.
- Per questo pass il Cms non e' il punto principale di intervento: il lavoro attivo resta nel tema Sixteen.

## Active references in theme docs

- [../../../Themes/Sixteen/docs/design-comuni/00-index.md](../../../Themes/Sixteen/docs/design-comuni/00-index.md)
- [../../../Themes/Sixteen/docs/design-comuni/homepage-structure-diff-2026-04-02.md](../../../Themes/Sixteen/docs/design-comuni/homepage-structure-diff-2026-04-02.md)
- [../../../Themes/Sixteen/docs/design-comuni/work-plan.md](../../../Themes/Sixteen/docs/design-comuni/work-plan.md)
- [../../../Themes/Sixteen/docs/design-comuni/bmad-gsd-status-2026-04-03.md](../../../Themes/Sixteen/docs/design-comuni/bmad-gsd-status-2026-04-03.md)
- [../../../Themes/Sixteen/docs/design-comuni/screenshots/homepage-visual-pass-2026-04-02.md](../../../Themes/Sixteen/docs/design-comuni/screenshots/homepage-visual-pass-2026-04-02.md)

## Cms-side guidance

- Se la struttura HTML del `body` dovesse scendere sotto la soglia di parity, verificare prima il JSON della pagina di test.
- Se le differenze sono solo visive, non toccare Blade o JSON: lavorare nel tema.
- Ogni modifica alla composizione della homepage deve essere documentata sia qui sia nei docs del tema.

## Related docs

- [00-index.md](./00-index.md) - Indice del modulo Cms
- [architecture/homepage-structure.md](./architecture/homepage-structure.md) - Architettura runtime aggiornata
- [page_component_architecture.md](./page_component_architecture.md) - Architettura generale dei componenti pagina

## homepage-analysis-current.html

<!-- source: homepage-analysis-current.html -->

<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="application-name" content="Laravel">
        <meta name="csrf-token" content="Y5DGynWgVy9SN7Bj6COjQb9SWPzAhK43S1Wiv3v8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Consulenza Sicurezza Studi Professionali | Marco Sottana - SottanaLaravel</title>
                <meta name="description" content="Gestione meta tag e SEO del sito web">
        
        <style>[x-cloak] { display: none !important; }</style>

        <link
            href="http://127.0.0.1:8000/vendor/cookie-consent/css/cookie-consent.css"
            rel="stylesheet"
            data-navigate-track
        />
                <link
            href="http://127.0.0.1:8000/fonts/filament/filament/inter/index.css?v=5.2.0.0"
            rel="stylesheet"
            data-navigate-track
        />
    
<style>
    :root {
         --danger-50:oklch(0.971 0.013 17.38);  --danger-100:oklch(0.936 0.032 17.717);  --danger-200:oklch(0.885 0.062 18.334);  --danger-300:oklch(0.808 0.114 19.571);  --danger-400:oklch(0.704 0.191 22.216);  --danger-500:oklch(0.637 0.237 25.331);  --danger-600:oklch(0.577 0.245 27.325);  --danger-700:oklch(0.505 0.213 27.518);  --danger-800:oklch(0.444 0.177 26.899);  --danger-900:oklch(0.396 0.141 25.723);  --danger-950:oklch(0.258 0.092 26.042);  --gray-50:oklch(0.985 0 0);  --gray-100:oklch(0.967 0.001 286.375);  --gray-200:oklch(0.92 0.004 286.32);  --gray-300:oklch(0.871 0.006 286.286);  --gray-400:oklch(0.705 0.015 286.067);  --gray-500:oklch(0.552 0.016 285.938);  --gray-600:oklch(0.442 0.017 285.786);  --gray-700:oklch(0.37 0.013 285.805);  --gray-800:oklch(0.274 0.006 286.033);  --gray-900:oklch(0.21 0.006 285.885);  --gray-950:oklch(0.141 0.005 285.823);  --info-50:oklch(0.97 0.014 254.604);  --info-100:oklch(0.932 0.032 255.585);  --info-200:oklch(0.882 0.059 254.128);  --info-300:oklch(0.809 0.105 251.813);  --info-400:oklch(0.707 0.165 254.624);  --info-500:oklch(0.623 0.214 259.815);  --info-600:oklch(0.546 0.245 262.881);  --info-700:oklch(0.488 0.243 264.376);  --info-800:oklch(0.424 0.199 265.638);  --info-900:oklch(0.379 0.146 265.522);  --info-950:oklch(0.282 0.091 267.935);  --primary-50:oklch(0.987 0.022 95.277);  --primary-100:oklch(0.962 0.059 95.617);  --primary-200:oklch(0.924 0.12 95.746);  --primary-300:oklch(0.879 0.169 91.605);  --primary-400:oklch(0.828 0.189 84.429);  --primary-500:oklch(0.769 0.188 70.08);  --primary-600:oklch(0.666 0.179 58.318);  --primary-700:oklch(0.555 0.163 48.998);  --primary-800:oklch(0.473 0.137 46.201);  --primary-900:oklch(0.414 0.112 45.904);  --primary-950:oklch(0.279 0.077 45.635);  --success-50:oklch(0.982 0.018 155.826);  --success-100:oklch(0.962 0.044 156.743);  --success-200:oklch(0.925 0.084 155.995);  --success-300:oklch(0.871 0.15 154.449);  --success-400:oklch(0.792 0.209 151.711);  --success-500:oklch(0.723 0.219 149.579);  --success-600:oklch(0.627 0.194 149.214);  --success-700:oklch(0.527 0.154 150.069);  --success-800:oklch(0.448 0.119 151.328);  --success-900:oklch(0.393 0.095 152.535);  --success-950:oklch(0.266 0.065 152.934);  --warning-50:oklch(0.987 0.022 95.277);  --warning-100:oklch(0.962 0.059 95.617);  --warning-200:oklch(0.924 0.12 95.746);  --warning-300:oklch(0.879 0.169 91.605);  --warning-400:oklch(0.828 0.189 84.429);  --warning-500:oklch(0.769 0.188 70.08);  --warning-600:oklch(0.666 0.179 58.318);  --warning-700:oklch(0.555 0.163 48.998);  --warning-800:oklch(0.473 0.137 46.201);  --warning-900:oklch(0.414 0.112 45.904);  --warning-950:oklch(0.279 0.077 45.635);     }

    </style>
        <link rel="preload" as="style" href="http://127.0.0.1:8000/themes/Two/assets/app-DYMDJ6k8.css" /><link rel="stylesheet" href="http://127.0.0.1:8000/themes/Two/assets/app-DYMDJ6k8.css" data-navigate-track="reload" />    <script id="browser-logger-active">
(function() {
    const ENDPOINT = 'http://127.0.0.1:8000/_boost/browser-logs';
    const logQueue = [];
    let flushTimeout = null;

    console.log('🔍 Browser logger active (MCP server detected). Posting to: ' + ENDPOINT);

    // Store original console methods
    const originalConsole = {
        log: console.log,
        info: console.info,
        error: console.error,
        warn: console.warn,
        table: console.table
    };

    // Helper to safely stringify values
    function safeStringify(obj) {
        const seen = new WeakSet();
        return JSON.stringify(obj, (key, value) => {
            if (typeof value === 'object' && value !== null) {
                if (seen.has(value)) return '[Circular]';
                seen.add(value);
            }
            if (value instanceof Error) {
                return {
                    name: value.name,
                    message: value.message,
                    stack: value.stack
                };
            }
            return value;
        });
    }

    // Batch and send logs
    function flushLogs() {
        if (logQueue.length === 0) return;

        const batch = logQueue.splice(0, logQueue.length);

        fetch(ENDPOINT, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ logs: batch })
        }).catch(err => {
            // Silently fail to avoid infinite loops
            originalConsole.error('Failed to send logs:', err);
        });
    }

    // Debounced flush (100ms)
    function scheduleFlush() {
        if (flushTimeout) clearTimeout(flushTimeout);
        flushTimeout = setTimeout(flushLogs, 100);
    }

    // Intercept console methods
    ['log', 'info', 'error', 'warn', 'table'].forEach(method => {
        console[method] = function(...args) {
            // Call original method
            originalConsole[method].apply(console, args);

            // Capture log data
            try {
                logQueue.push({
                    type: method,
                    timestamp: new Date().toISOString(),
                    data: args.map(arg => {
                        try {
                            return typeof arg === 'object' ? JSON.parse(safeStringify(arg)) : arg;
                        } catch (e) {
                            return String(arg);
                        }
                    }),
                    url: window.location.href,
                    userAgent: navigator.userAgent
                });

                scheduleFlush();
            } catch (e) {
                // Fail silently
            }
        };
    });

    // Global error handlers for uncaught errors
    const originalOnError = window.onerror;
    window.onerror = function boostErrorHandler(errorMsg, url, lineNumber, colNumber, error) {
        try {
            logQueue.push({
                type: 'uncaught_error',
                timestamp: new Date().toISOString(),
                data: [{
                    message: errorMsg,
                    filename: url,
                    lineno: lineNumber,
                    colno: colNumber,
                    error: error ? {
                        name: error.name,
                        message: error.message,
                        stack: error.stack
                    } : null
                }],
                url: window.location.href,
                userAgent: navigator.userAgent
            });

            scheduleFlush();
        } catch (e) {
            // Fail silently
        }

        // Call original handler if it exists
        if (originalOnError && typeof originalOnError === 'function') {
            return originalOnError(errorMsg, url, lineNumber, colNumber, error);
        }

        // Let the error continue to propagate
        return false;
    }
    window.addEventListener('error', (event) => {
        try {
            logQueue.push({
                type: 'window_error',
                timestamp: new Date().toISOString(),
                data: [{
                    message: event.message,
                    filename: event.filename,
                    lineno: event.lineno,
                    colno: event.colno,
                    error: event.error ? {
                        name: event.error.name,
                        message: event.error.message,
                        stack: event.error.stack
                    } : null
                }],
                url: window.location.href,
                userAgent: navigator.userAgent
            });

            scheduleFlush();
        } catch (e) {
            // Fail silently
        }

        // Let the error continue to propagate
        return false;
    });
    window.addEventListener('unhandledrejection', (event) => {
        try {
            logQueue.push({
                type: 'error',
                timestamp: new Date().toISOString(),
                data: [{
                    message: 'Unhandled Promise Rejection',
                    reason: event.reason instanceof Error ? {
                        name: event.reason.name,
                        message: event.reason.message,
                        stack: event.reason.stack
                    } : event.reason
                }],
                url: window.location.href,
                userAgent: navigator.userAgent
            });

            scheduleFlush();
        } catch (e) {
            // Fail silently
        }

        // Let the rejection continue to propagate
        return false;
    });

    // Flush on page unload
    window.addEventListener('beforeunload', () => {
        if (logQueue.length > 0) {
            navigator.sendBeacon(ENDPOINT, JSON.stringify({ logs: logQueue }));
        }
    });
})();
</script>
<link rel='stylesheet' type='text/css' property='stylesheet' href='/_debugbar/assets/stylesheets?v=1769180602' data-turbolinks-eval='false' data-turbo-eval='false'><script src='/_debugbar/assets/javascript?v=1769180602' data-turbolinks-eval='false' data-turbo-eval='false'></script><script data-turbo-eval='false'>jQuery.noConflict(true);</script>
<script> Sfdump = window.Sfdump || (function (doc) { doc.documentElement.classList.add('sf-js-enabled'); var rxEsc = /([.*+?^${}()|\[\]\/\\])/g, idRx = /\bsf-dump-\d+-ref[012]\w+\b/, keyHint = 0 <= navigator.platform.toUpperCase().indexOf('MAC') ? 'Cmd' : 'Ctrl', addEventListener = function (e, n, cb) { e.addEventListener(n, cb, false); }; if (!doc.addEventListener) { addEventListener = function (element, eventName, callback) { element.attachEvent('on' + eventName, function (e) { e.preventDefault = function () {e.returnValue = false;}; e.target = e.srcElement; callback(e); }); }; } function toggle(a, recursive) { var s = a.nextSibling || {}, oldClass = s.className, arrow, newClass; if (/\bsf-dump-compact\b/.test(oldClass)) { arrow = '▼'; newClass = 'sf-dump-expanded'; } else if (/\bsf-dump-expanded\b/.test(oldClass)) { arrow = '▶'; newClass = 'sf-dump-compact'; } else { return false; } if (doc.createEvent && s.dispatchEvent) { var event = doc.createEvent('Event'); event.initEvent('sf-dump-expanded' === newClass ? 'sfbeforedumpexpand' : 'sfbeforedumpcollapse', true, false); s.dispatchEvent(event); } a.lastChild.innerHTML = arrow; s.className = s.className.replace(/\bsf-dump-(compact|expanded)\b/, newClass); if (recursive) { try { a = s.querySelectorAll('.'+oldClass); for (s = 0; s < a.length; ++s) { if (-1 == a[s].className.indexOf(newClass)) { a[s].className = newClass; a[s].previousSibling.lastChild.innerHTML = arrow; } } } catch (e) { } } return true; }; function collapse(a, recursive) { var s = a.nextSibling || {}, oldClass = s.className; if (/\bsf-dump-expanded\b/.test(oldClass)) { toggle(a, recursive); return true; } return false; }; function expand(a, recursive) { var s = a.nextSibling || {}, oldClass = s.className; if (/\bsf-dump-compact\b/.test(oldClass)) { toggle(a, recursive); return true; } return false; }; function collapseAll(root) { var a = root.querySelector('a.sf-dump-toggle'); if (a) { collapse(a, true); expand(a); return true; } return false; } function reveal(node) { var previous, parents = []; while ((node = node.parentNode || {}) && (previous = node.previousSibling) && 'A' === previous.tagName) { parents.push(previous); } if (0 !== parents.length) { parents.forEach(function (parent) { expand(parent); }); return true; } return false; } function highlight(root, activeNode, nodes) { resetHighlightedNodes(root); Array.from(nodes||[]).forEach(function (node) { if (!/\bsf-dump-highlight\b/.test(node.className)) { node.className = node.className + ' sf-dump-highlight'; } }); if (!/\bsf-dump-highlight-active\b/.test(activeNode.className)) { activeNode.className = activeNode.className + ' sf-dump-highlight-active'; } } function resetHighlightedNodes(root) { Array.from(root.querySelectorAll('.sf-dump-str, .sf-dump-key, .sf-dump-public, .sf-dump-protected, .sf-dump-private')).forEach(function (strNode) { strNode.className = strNode.className.replace(/\bsf-dump-highlight\b/, ''); strNode.className = strNode.className.replace(/\bsf-dump-highlight-active\b/, ''); }); } return function (root, x) { root = doc.getElementById(root); var indentRx = new RegExp('^('+(root.getAttribute('data-indent-pad') || ' ').replace(rxEsc, '\\$1')+')+', 'm'), options = {"maxDepth":1,"maxStringLength":160,"fileLinkFormat":false}, elt = root.getElementsByTagName('A'), len = elt.length, i = 0, s, h, t = []; while (i < len) t.push(elt[i++]); for (i in x) { options[i] = x[i]; } function a(e, f) { addEventListener(root, e, function (e, n) { if ('A' == e.target.tagName) { f(e.target, e); } else if ('A' == e.target.parentNode.tagName) { f(e.target.parentNode, e); } else { n = /\bsf-dump-ellipsis\b/.test(e.target.className) ? e.target.parentNode : e.target; if ((n = n.nextElementSibling) && 'A' == n.tagName) { if (!/\bsf-dump-toggle\b/.test(n.className)) { n = n.nextElementSibling || n; } f(n, e, true); } } }); }; function isCtrlKey(e) { return e.ctrlKey || e.metaKey; } function xpathString(str) { var parts = str.match(/[^'"]+|['"]/g).map(function (part) { if ("'" == part) { return '"\'"'; } if ('"' == part) { return "'\"'"; } return "'" + part + "'"; }); return "concat(" + parts.join(",") + ", '')"; } function xpathHasClass(className) { return "contains(concat(' ', normalize-space(@class), ' '), ' " + className +" ')"; } a('mouseover', function (a, e, c) { if (c) { e.target.style.cursor = "pointer"; } }); a('click', function (a, e, c) { if (/\bsf-dump-toggle\b/.test(a.className)) { e.preventDefault(); if (!toggle(a, isCtrlKey(e))) { var r = doc.getElementById(a.getAttribute('href').slice(1)), s = r.previousSibling, f = r.parentNode, t = a.parentNode; t.replaceChild(r, a); f.replaceChild(a, s); t.insertBefore(s, r); f = f.firstChild.nodeValue.match(indentRx); t = t.firstChild.nodeValue.match(indentRx); if (f && t && f[0] !== t[0]) { r.innerHTML = r.innerHTML.replace(new RegExp('^'+f[0].replace(rxEsc, '\\$1'), 'mg'), t[0]); } if (/\bsf-dump-compact\b/.test(r.className)) { toggle(s, isCtrlKey(e)); } } if (c) { } else if (doc.getSelection) { try { doc.getSelection().removeAllRanges(); } catch (e) { doc.getSelection().empty(); } } else { doc.selection.empty(); } } else if (/\bsf-dump-str-toggle\b/.test(a.className)) { e.preventDefault(); e = a.parentNode.parentNode; e.className = e.className.replace(/\bsf-dump-str-(expand|collapse)\b/, a.parentNode.className); } }); elt = root.getElementsByTagName('SAMP'); len = elt.length; i = 0; while (i < len) t.push(elt[i++]); len = t.length; for (i = 0; i < len; ++i) { elt = t[i]; if ('SAMP' == elt.tagName) { a = elt.previousSibling || {}; if ('A' != a.tagName) { a = doc.createElement('A'); a.className = 'sf-dump-ref'; elt.parentNode.insertBefore(a, elt); } else { a.innerHTML += ' '; } a.title = (a.title ? a.title+'\n[' : '[')+keyHint+'+click] Expand all children'; a.innerHTML += elt.className == 'sf-dump-compact' ? '<span>▶</span>' : '<span>▼</span>'; a.className += ' sf-dump-toggle'; x = 1; if ('sf-dump' != elt.parentNode.className) { x += elt.parentNode.getAttribute('data-depth')/1; } } else if (/\bsf-dump-ref\b/.test(elt.className) && (a = elt.getAttribute('href'))) { a = a.slice(1); elt.className += ' sf-dump-hover'; elt.className += ' '+a; if (/[\[{]$/.test(elt.previousSibling.nodeValue)) { a = a != elt.nextSibling.id && doc.getElementById(a); try { s = a.nextSibling; elt.appendChild(a); s.parentNode.insertBefore(a, s); if (/^[@#]/.test(elt.innerHTML)) { elt.innerHTML += ' <span>▶</span>'; } else { elt.innerHTML = '<span>▶</span>'; elt.className = 'sf-dump-ref'; } elt.className += ' sf-dump-toggle'; } catch (e) { if ('&' == elt.innerHTML.charAt(0)) { elt.innerHTML = '…'; elt.className = 'sf-dump-ref'; } } } } } if (doc.evaluate && Array.from && root.children.length > 1) { root.setAttribute('tabindex', 0); SearchState = function () { this.nodes = []; this.idx = 0; }; SearchState.prototype = { next: function () { if (this.isEmpty()) { return this.current(); } this.idx = this.idx < (this.nodes.length - 1) ? this.idx + 1 : 0; return this.current(); }, previous: function () { if (this.isEmpty()) { return this.current(); } this.idx = this.idx > 0 ? this.idx - 1 : (this.nodes.length - 1); return this.current(); }, isEmpty: function () { return 0 === this.count(); }, current: function () { if (this.isEmpty()) { return null; } return this.nodes[this.idx]; }, reset: function () { this.nodes = []; this.idx = 0; }, count: function () { return this.nodes.length; }, }; function showCurrent(state) { var currentNode = state.current(), currentRect, searchRect; if (currentNode) { reveal(currentNode); highlight(root, currentNode, state.nodes); if ('scrollIntoView' in currentNode) { currentNode.scrollIntoView(true); currentRect = currentNode.getBoundingClientRect(); searchRect = search.getBoundingClientRect(); if (currentRect.top < (searchRect.top + searchRect.height)) { window.scrollBy(0, -(searchRect.top + searchRect.height + 5)); } } } counter.textContent = (state.isEmpty() ? 0 : state.idx + 1) + ' of ' + state.count(); } var search = doc.createElement('div'); search.className = 'sf-dump-search-wrapper sf-dump-search-hidden'; search.innerHTML = ' <input type="text" class="sf-dump-search-input"> <span class="sf-dump-search-count">0 of 0<\/span> <button type="button" class="sf-dump-search-input-previous" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 1331l-166 165q-19 19-45 19t-45-19L896 965l-531 531q-19 19-45 19t-45-19l-166-165q-19-19-19-45.5t19-45.5l742-741q19-19 45-19t45 19l742 741q19 19 19 45.5t-19 45.5z"\/><\/svg> <\/button> <button type="button" class="sf-dump-search-input-next" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 808l-742 741q-19 19-45 19t-45-19L109 808q-19-19-19-45.5t19-45.5l166-165q19-19 45-19t45 19l531 531 531-531q19-19 45-19t45 19l166 165q19 19 19 45.5t-19 45.5z"\/><\/svg> <\/button> '; root.insertBefore(search, root.firstChild); var state = new SearchState(); var searchInput = search.querySelector('.sf-dump-search-input'); var counter = search.querySelector('.sf-dump-search-count'); var searchInputTimer = 0; var previousSearchQuery = ''; addEventListener(searchInput, 'keyup', function (e) { var searchQuery = e.target.value; /* Don't perform anything if the pressed key didn't change the query */ if (searchQuery === previousSearchQuery) { return; } previousSearchQuery = searchQuery; clearTimeout(searchInputTimer); searchInputTimer = setTimeout(function () { state.reset(); collapseAll(root); resetHighlightedNodes(root); if ('' === searchQuery) { counter.textContent = '0 of 0'; return; } var classMatches = [ "sf-dump-str", "sf-dump-key", "sf-dump-public", "sf-dump-protected", "sf-dump-private", ].map(xpathHasClass).join(' or '); var xpathResult = doc.evaluate('.//span[' + classMatches + '][contains(translate(child::text(), ' + xpathString(searchQuery.toUpperCase()) + ', ' + xpathString(searchQuery.toLowerCase()) + '), ' + xpathString(searchQuery.toLowerCase()) + ')]', root, null, XPathResult.ORDERED_NODE_ITERATOR_TYPE, null); while (node = xpathResult.iterateNext()) state.nodes.push(node); showCurrent(state); }, 400); }); Array.from(search.querySelectorAll('.sf-dump-search-input-next, .sf-dump-search-input-previous')).forEach(function (btn) { addEventListener(btn, 'click', function (e) { e.preventDefault(); -1 !== e.target.className.indexOf('next') ? state.next() : state.previous(); searchInput.focus(); collapseAll(root); showCurrent(state); }) }); addEventListener(root, 'keydown', function (e) { var isSearchActive = !/\bsf-dump-search-hidden\b/.test(search.className); if ((114 === e.keyCode && !isSearchActive) || (isCtrlKey(e) && 70 === e.keyCode)) { /* F3 or CMD/CTRL + F */ if (70 === e.keyCode && document.activeElement === searchInput) { /* * If CMD/CTRL + F is hit while having focus on search input, * the user probably meant to trigger browser search instead. * Let the browser execute its behavior: */ return; } e.preventDefault(); search.className = search.className.replace(/\bsf-dump-search-hidden\b/, ''); searchInput.focus(); } else if (isSearchActive) { if (27 === e.keyCode) { /* ESC key */ search.className += ' sf-dump-search-hidden'; e.preventDefault(); resetHighlightedNodes(root); searchInput.value = ''; } else if ( (isCtrlKey(e) && 71 === e.keyCode) /* CMD/CTRL + G */ || 13 === e.keyCode /* Enter */ || 114 === e.keyCode /* F3 */ ) { e.preventDefault(); e.shiftKey ? state.previous() : state.next(); collapseAll(root); showCurrent(state); } } }); } if (0 >= options.maxStringLength) { return; } try { elt = root.querySelectorAll('.sf-dump-str'); len = elt.length; i = 0; t = []; while (i < len) t.push(elt[i++]); len = t.length; for (i = 0; i < len; ++i) { elt = t[i]; s = elt.innerText || elt.textContent; x = s.length - options.maxStringLength; if (0 < x) { h = elt.innerHTML; elt[elt.innerText ? 'innerText' : 'textContent'] = s.substring(0, options.maxStringLength); elt.className += ' sf-dump-str-collapse'; elt.innerHTML = '<span class=sf-dump-str-collapse>'+h+'<a class="sf-dump-ref sf-dump-str-toggle" title="Collapse"> ◀</a></span>'+ '<span class=sf-dump-str-expand>'+elt.innerHTML+'<a class="sf-dump-ref sf-dump-str-toggle" title="'+x+' remaining characters"> ▶</a></span>'; } } } catch (e) { } }; })(document); </script><style> .sf-js-enabled .phpdebugbar pre.sf-dump .sf-dump-compact, .sf-js-enabled .sf-dump-str-collapse .sf-dump-str-collapse, .sf-js-enabled .sf-dump-str-expand .sf-dump-str-expand { display: none; } .sf-dump-hover:hover { background-color: #B729D9; color: #FFF !important; border-radius: 2px; } .phpdebugbar pre.sf-dump { display: block; white-space: pre; padding: 5px; overflow: initial !important; } .phpdebugbar pre.sf-dump:after { content: ""; visibility: hidden; display: block; height: 0; clear: both; } .phpdebugbar pre.sf-dump .sf-dump-ellipsization { display: inline-flex; } .phpdebugbar pre.sf-dump a { text-decoration: none; cursor: pointer; border: 0; outline: none; color: inherit; } .phpdebugbar pre.sf-dump img { max-width: 50em; max-height: 50em; margin: .5em 0 0 0; padding: 0; background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABAAAAAQCAAAAAA6mKC9AAAAHUlEQVQY02O8zAABilCaiQEN0EeA8QuUcX9g3QEAAjcC5piyhyEAAAAASUVORK5CYII=) #D3D3D3; } .phpdebugbar pre.sf-dump .sf-dump-ellipsis { text-overflow: ellipsis; white-space: nowrap; overflow: hidden; } .phpdebugbar pre.sf-dump .sf-dump-ellipsis-tail { flex-shrink: 0; } .phpdebugbar pre.sf-dump code { display:inline; padding:0; background:none; } .sf-dump-public.sf-dump-highlight, .sf-dump-protected.sf-dump-highlight, .sf-dump-private.sf-dump-highlight, .sf-dump-str.sf-dump-highlight, .sf-dump-key.sf-dump-highlight { background: rgba(111, 172, 204, 0.3); border: 1px solid #7DA0B1; border-radius: 3px; } .sf-dump-public.sf-dump-highlight-active, .sf-dump-protected.sf-dump-highlight-active, .sf-dump-private.sf-dump-highlight-active, .sf-dump-str.sf-dump-highlight-active, .sf-dump-key.sf-dump-highlight-active { background: rgba(253, 175, 0, 0.4); border: 1px solid #ffa500; border-radius: 3px; } .phpdebugbar pre.sf-dump .sf-dump-search-hidden { display: none !important; } .phpdebugbar pre.sf-dump .sf-dump-search-wrapper { font-size: 0; white-space: nowrap; margin-bottom: 5px; display: flex; position: -webkit-sticky; position: sticky; top: 5px; } .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > * { vertical-align: top; box-sizing: border-box; height: 21px; font-weight: normal; border-radius: 0; background: #FFF; color: #757575; border: 1px solid #BBB; } .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > input.sf-dump-search-input { padding: 3px; height: 21px; font-size: 12px; border-right: none; border-top-left-radius: 3px; border-bottom-left-radius: 3px; color: #000; min-width: 15px; width: 100%; } .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > .sf-dump-search-input-next, .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > .sf-dump-search-input-previous { background: #F2F2F2; outline: none; border-left: none; font-size: 0; line-height: 0; } .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > .sf-dump-search-input-next { border-top-right-radius: 3px; border-bottom-right-radius: 3px; } .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > .sf-dump-search-input-next > svg, .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > .sf-dump-search-input-previous > svg { pointer-events: none; width: 12px; height: 12px; } .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > .sf-dump-search-count { display: inline-block; padding: 0 5px; margin: 0; border-left: none; line-height: 21px; font-size: 12px; }.phpdebugbar pre.sf-dump, .phpdebugbar pre.sf-dump .sf-dump-default{word-wrap: break-word; white-space: pre-wrap; word-break: normal}.phpdebugbar pre.sf-dump .sf-dump-num{font-weight:bold; color:#1299DA}.phpdebugbar pre.sf-dump .sf-dump-const{font-weight:bold}.phpdebugbar pre.sf-dump .sf-dump-str{font-weight:bold; color:#3A9B26}.phpdebugbar pre.sf-dump .sf-dump-note{color:#1299DA}.phpdebugbar pre.sf-dump .sf-dump-ref{color:#7B7B7B}.phpdebugbar pre.sf-dump .sf-dump-public{color:#000000}.phpdebugbar pre.sf-dump .sf-dump-protected{color:#000000}.phpdebugbar pre.sf-dump .sf-dump-private{color:#000000}.phpdebugbar pre.sf-dump .sf-dump-meta{color:#B729D9}.phpdebugbar pre.sf-dump .sf-dump-key{color:#3A9B26}.phpdebugbar pre.sf-dump .sf-dump-index{color:#1299DA}.phpdebugbar pre.sf-dump .sf-dump-ellipsis{color:#A0A000}.phpdebugbar pre.sf-dump .sf-dump-virtual{font-style:italic}.phpdebugbar pre.sf-dump .sf-dump-ns{user-select:none;}.phpdebugbar pre.sf-dump .sf-dump-ellipsis-note{color:#1299DA}.phpdebugbar[data-theme='dark'] pre.sf-dump, pre.sf-dump .sf-dump-default{background-color:#18171B; color:#FF8400; line-height:1.2em; font:12px Menlo, Monaco, Consolas, monospace; word-wrap: break-word; white-space: pre-wrap; position:relative; z-index:99999; word-break: break-all}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-num{font-weight:bold; color:#1299DA}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-const{font-weight:bold}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-virtual{font-style:italic}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-str{font-weight:bold; color:#56DB3A}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-note{color:#1299DA}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-ref{color:#A0A0A0}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-public{color:#FFFFFF}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-protected{color:#FFFFFF}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-private{color:#FFFFFF}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-meta{color:#B729D9}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-key{color:#56DB3A}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-index{color:#1299DA}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-ellipsis{color:#FF8400}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-ns{user-select:none;}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-ellipsis-note{color:#1299DA}</style>
<!-- Livewire Styles --><style >[wire\:loading][wire\:loading], [wire\:loading\.delay][wire\:loading\.delay], [wire\:loading\.list-item][wire\:loading\.list-item], [wire\:loading\.inline-block][wire\:loading\.inline-block], [wire\:loading\.inline][wire\:loading\.inline], [wire\:loading\.block][wire\:loading\.block], [wire\:loading\.flex][wire\:loading\.flex], [wire\:loading\.table][wire\:loading\.table], [wire\:loading\.grid][wire\:loading\.grid], [wire\:loading\.inline-flex][wire\:loading\.inline-flex] {display: none;}[wire\:loading\.delay\.none][wire\:loading\.delay\.none], [wire\:loading\.delay\.shortest][wire\:loading\.delay\.shortest], [wire\:loading\.delay\.shorter][wire\:loading\.delay\.shorter], [wire\:loading\.delay\.short][wire\:loading\.delay\.short], [wire\:loading\.delay\.default][wire\:loading\.delay\.default], [wire\:loading\.delay\.long][wire\:loading\.delay\.long], [wire\:loading\.delay\.longer][wire\:loading\.delay\.longer], [wire\:loading\.delay\.longest][wire\:loading\.delay\.longest] {display: none;}[wire\:offline][wire\:offline] {display: none;}[wire\:dirty]:not(textarea):not(input):not(select) {display: none;}:root {--livewire-progress-bar-color: #2299dd;}[x-cloak] {display: none !important;}[wire\:cloak] {display: none !important;}dialog#livewire-error::backdrop {background-color: rgba(0, 0, 0, .6);}</style>
</head>
    <body class="antialiased font-sans bg-white text-gray-900">
        <header
    x-data="{
        scrolled: false,
        mobileOpen: false,
        init() {
            this.scrolled = window.scrollY > 50;
        }
    }"
    @scroll.window="scrolled = (window.scrollY > 50)"
    :class="scrolled
        ? 'bg-white shadow-xl border-b border-gray-200 text-gray-900 py-2'
        : 'bg-[#0f2b46]/95 backdrop-blur-md text-white py-4'"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
>
    <div class="container mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-16 md:h-20" :class="scrolled ? 'h-16' : 'h-20'">

            
            <a href="http://127.0.0.1:8000/it" class="flex flex-col leading-tight shrink-0 group">
                <span class="font-bold text-lg md:text-xl transition-colors" :class="scrolled ? 'text-gray-900' : 'text-white'">Marco Sottana</span>
                                    <span class="text-xs md:text-sm font-normal transition-colors" :class="scrolled ? 'text-gray-600' : 'text-white/80'">Consulenza Sicurezza</span>
                            </a>

            
            <nav class="hidden lg:flex items-center space-x-1 xl:space-x-2" aria-label="Main navigation">
                                                        <a
                        href="/it"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                         aria-current="page"                     >
                        Home
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-100"
                        ></span>
                    </a>
                                                        <a
                        href="/it/about"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        Chi Siamo
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                                                        <a
                        href="/it/services"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        Servizi
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                                                        <a
                        href="/it/blog"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        Blog
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                                                        <a
                        href="/it/faqs"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        FAQ
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                                                        <a
                        href="/it/contacts"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        Contatti
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                            </nav>

            
            <div class="hidden lg:flex items-center space-x-4">

                
                <div class="relative" x-data="{ langOpen: false }">
                    <button
                        @click="langOpen = !langOpen"
                        @click.away="langOpen = false"
                        class="flex items-center space-x-1.5 transition-colors focus:outline-none"
                        :class="scrolled ? 'text-gray-600 hover:text-gray-900' : 'text-white/80 hover:text-white'"
                        aria-label="Change language"
                    >
                        <span class="text-sm font-medium uppercase">it</span>
                        <svg class="w-3.5 h-3.5 transition-transform" :class="langOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div
                        x-show="langOpen"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-36 bg-white rounded-lg shadow-xl py-1 border border-gray-100 overflow-hidden"
                        style="display: none;"
                    >
                                                    <a
                                href="http://127.0.0.1:8000/de"
                                class="flex items-center px-4 py-2 text-sm transition-colors text-gray-700 hover:bg-gray-50"
                                hreflang="de"
                            >
                                <span class="uppercase text-xs font-bold mr-3 w-5 text-center">de</span>
                                Deutsch
                            </a>
                                                    <a
                                href="http://127.0.0.1:8000/en"
                                class="flex items-center px-4 py-2 text-sm transition-colors text-gray-700 hover:bg-gray-50"
                                hreflang="en"
                            >
                                <span class="uppercase text-xs font-bold mr-3 w-5 text-center">en</span>
                                English
                            </a>
                                                    <a
                                href="http://127.0.0.1:8000/es"
                                class="flex items-center px-4 py-2 text-sm transition-colors text-gray-700 hover:bg-gray-50"
                                hreflang="es"
                            >
                                <span class="uppercase text-xs font-bold mr-3 w-5 text-center">es</span>
                                español
                            </a>
                                                    <a
                                href="http://127.0.0.1:8000/it"
                                class="flex items-center px-4 py-2 text-sm transition-colors bg-blue-50 text-[#1E5A96] font-semibold"
                                hreflang="it"
                            >
                                <span class="uppercase text-xs font-bold mr-3 w-5 text-center">it</span>
                                italiano
                            </a>
                                            </div>
                </div>

                
                
                
                <a
                    href="/it/contatti"
                    class="inline-flex items-center px-5 py-2.5 text-sm font-semibold border rounded-lg transition-all duration-200 focus:outline-none focus:ring-2"
                    :class="scrolled 
                        ? 'text-gray-900 bg-white border-gray-300 hover:bg-gray-50 hover:border-gray-400 focus:ring-gray-300/40' 
                        : 'text-white border-white/70 hover:bg-white hover:text-[#1E5A96] focus:ring-white/40'"
                >
                    
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    Richiedi Consulenza
                </a>
            </div>

            
            <div class="flex items-center lg:hidden space-x-3">
                
                <div class="relative" x-data="{ mLang: false }">
                    <button @click="mLang = !mLang" @click.away="mLang = false" class="text-white/80 hover:text-white text-sm font-bold uppercase focus:outline-none">
                        it
                    </button>
                    <div x-show="mLang" x-transition class="absolute right-0 mt-2 w-28 bg-white rounded-lg shadow-xl py-1 border border-gray-100 overflow-hidden z-50" style="display: none;">
                                                    <a href="http://127.0.0.1:8000/de" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" hreflang="de">
                                DE - Deutsch
                            </a>
                                                    <a href="http://127.0.0.1:8000/en" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" hreflang="en">
                                EN - English
                            </a>
                                                    <a href="http://127.0.0.1:8000/es" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" hreflang="es">
                                ES - español
                            </a>
                                                    <a href="http://127.0.0.1:8000/it" class="block px-3 py-2 text-sm bg-blue-50 text-[#1E5A96] font-bold" hreflang="it">
                                IT - italiano
                            </a>
                                            </div>
                </div>

                
                <button
                    @click="mobileOpen = !mobileOpen"
                    class="p-2 rounded-md transition-colors focus:outline-none focus:ring-2"
                    :class="scrolled ? 'text-gray-700 hover:bg-gray-100 focus:ring-gray-300/30' : 'text-white hover:bg-white/10 focus:ring-white/30'"
                    aria-label="Toggle menu"
                    :aria-expanded="mobileOpen.toString()"
                >
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    
    <div
        x-show="mobileOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="lg:hidden"
                    :class="scrolled ? 'bg-white border-t border-gray-200' : 'bg-[#0f2b46]/98 backdrop-blur-xl border-t border-white/10'"
        style="display: none;"
    >
        <div class="container mx-auto px-4 py-4 space-y-1">
                                            <a
                    href="/it"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    Home
                </a>
                                            <a
                    href="/it/about"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    Chi Siamo
                </a>
                                            <a
                    href="/it/services"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    Servizi
                </a>
                                            <a
                    href="/it/blog"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    Blog
                </a>
                                            <a
                    href="/it/faqs"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    FAQ
                </a>
                                            <a
                    href="/it/contacts"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    Contatti
                </a>
            
            
            <div class="pt-3 mt-2">
                <a
                    href="/it/contatti"
                    class="flex items-center justify-center w-full px-5 py-3 text-base font-semibold text-white border border-white/70 rounded-lg hover:bg-white hover:text-[#1E5A96] transition-all"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    Richiedi Consulenza
                </a>
            </div>
        </div>
    </div>
</header>

    <div>
        <div>
                        <section class="relative h-screen flex items-center justify-center overflow-hidden">
    
    <div class="absolute inset-0 z-0 bg-gradient-to-br from-brand-blue via-brand-blue/90 to-black">
        <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.05)_1px,transparent_1px)] [background-size:24px_24px] opacity-30"></div>
                    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-40 mix-blend-overlay"
                 style="background-image: url('/themes/Two/resources/images/hero-bg.jpg');"></div>
            </div>

    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl">
                            <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold text-white mb-6 leading-tight">Consulenza Sicurezza e Conformità per Studi Professionali</h1>
            
                            <p class="text-xl md:text-2xl text-gray-200 mb-8 leading-relaxed max-w-2xl">Specialisti in radioprotezione, elettromedicali e sicurezza per studi dentistici e cliniche veterinarie. Conformità D.Lgs 101/2020 e massima tutela di pazienti e operatori.</p>
            
            
            <div class="flex flex-col sm:flex-row gap-4">
                                    <a href="/it/contatti"
                       class="inline-flex items-center justify-center font-semibold rounded-lg bg-brand-green hover:bg-brand-green/90 text-white text-lg px-8 py-4 group shadow-xl transition-all hover:-translate-y-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                        Richiedi Consulenza
                    </a>
                
                                    <a href="/it/servizi"
                       class="inline-flex items-center justify-center font-semibold rounded-lg bg-white/10 text-white hover:bg-white hover:text-brand-blue border border-white/30 text-lg px-8 py-4 backdrop-blur-sm transition-all shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        Scopri i Servizi
                    </a>
                            </div>

            
                    </div>
    </div>

    
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-gray-50 to-transparent z-10"></div>
</section>
                                <section id="servizi" class="py-20 bg-white scroll-mt-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">I Nostri Servizi</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">Soluzioni complete per la sicurezza radiologica</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                    <div class="group bg-white border border-gray-100 border-t-brand-blue border-t-4 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                
                                <div class="w-full h-48 bg-brand-blue/10 flex items-center justify-center">
                                                                                                <svg class="w-16 h-16 text-brand-blue" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
</svg>                                                            </div>
                
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Controllo Radioprotezione</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed text-sm">Verifiche periodiche e straordinarie per apparecchiature radiologiche in ambito odontoiatrico e veterinario. Garanzia di conformità al D.Lgs 101/2020.</p>

                    <a href="/it/servizi"
                       class="inline-flex items-center text-brand-blue font-semibold text-sm hover:underline group-hover:translate-x-1 transform transition-all duration-300">
                        Scopri di più
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
                                    <div class="group bg-white border border-gray-100 border-t-brand-green border-t-4 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                
                                <div class="w-full h-48 bg-brand-green/10 flex items-center justify-center">
                                                                                                <!-- Fallback icon for invalid heroicon components -->
                            <svg class="w-16 h-16 text-brand-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                                            </div>
                
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Controllo Elettromedicali</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed text-sm">Manutenzione preventiva e verifiche di sicurezza elettrica su tutti i dispositivi medici (IEC 62353), assicurando funzionalità e sicurezza per pazienti e operatori.</p>

                    <a href="/it/servizi"
                       class="inline-flex items-center text-brand-green font-semibold text-sm hover:underline group-hover:translate-x-1 transform transition-all duration-300">
                        Scopri di più
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
                                    <div class="group bg-white border border-gray-100 border-t-brand-orange border-t-4 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                
                                <div class="w-full h-48 bg-brand-orange/10 flex items-center justify-center">
                                                                                                <!-- Fallback icon for invalid heroicon components -->
                            <svg class="w-16 h-16 text-brand-orange" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                                            </div>
                
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Documentazione e Conformità</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed text-sm">Gestione completa della documentazione obbligatoria: registri di controllo, nomine esperti qualificati, relazioni tecniche e comunicazioni agli organi competenti.</p>

                    <a href="/it/servizi"
                       class="inline-flex items-center text-brand-orange font-semibold text-sm hover:underline group-hover:translate-x-1 transform transition-all duration-300">
                        Scopri di più
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
                    </div>
    </div>
</section>                                <section class="py-20 bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 text-white scroll-mt-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <p class="text-sm font-semibold uppercase tracking-widest text-brand-green mb-3">Sicurezza e Compliance</p>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Perché la Radioprotezione è Critica?</h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">Non è solo burocrazia: è la base per operare in sicurezza e legalità nel settore sanitario.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    </div>
    </div>
</section>                                <div id="settori" class="bg-white py-20 scroll-mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Settori di Specializzazione
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Competenza verticale per esigenze specifiche
            </p>
        </div>

        <!-- Sectors -->
        <div class="space-y-16">
                                    <div class="bg-gradient-to-br from-brand-blue/10 to-brand-blue/5 p-8 rounded-2xl border border-brand-blue/20">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <!-- Content -->
                    <div class="order-1">
                                                <p class="text-sm font-semibold text-brand-blue uppercase tracking-wide mb-2">
                            Precisione millimetrica per la diagnostica dentale
                        </p>
                                                
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">
                            Odontoiatria
                        </h3>
                        
                        <p class="text-lg text-gray-600 mb-6">
                            Gli studi dentistici richiedono controlli specifici per diverse tipologie di apparecchiature radiologiche, dalle RX endorali alle panoramiche e ai sistemi CBCT.
                        </p>

                                                <ul class="space-y-4">
                                                        <li class="flex items-start">
                                <span class="w-2 h-2 bg-brand-blue rounded-full mt-2.5 mr-3 flex-shrink-0"></span>
                                <span class="text-gray-700">
                                    <strong>Radiografie Endorali - Verifica tubi radiogeni per RX periapicali e bitewing</strong>
                                </span>
                            </li>
                                                        <li class="flex items-start">
                                <span class="w-2 h-2 bg-brand-blue rounded-full mt-2.5 mr-3 flex-shrink-0"></span>
                                <span class="text-gray-700">
                                    <strong>Ortopantomografia (OPT) - Controllo qualità e sicurezza per panoramiche dentali</strong>
                                </span>
                            </li>
                                                        <li class="flex items-start">
                                <span class="w-2 h-2 bg-brand-blue rounded-full mt-2.5 mr-3 flex-shrink-0"></span>
                                <span class="text-gray-700">
                                    <strong>CBCT (Cone Beam) - Protocolli avanzati per tomografia computerizzata a fascio conico</strong>
                                </span>
                            </li>
                                                    </ul>
                        
                                            </div>

                    <!-- Image -->
                    <div class="order-2 lg:order-1">
                        <div class="relative overflow-hidden rounded-2xl shadow-lg">
                            <img src="/themes/Two/resources/images/medical-equipment.jpg"
                                 alt="Odontoiatria"
                                 class="w-full h-80 object-cover hover:scale-105 transition-transform duration-500"
                                 loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
                                    <div class="bg-gradient-to-br from-brand-green/10 to-brand-green/5 p-8 rounded-2xl border border-brand-green/20">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <!-- Content -->
                    <div class="order-1 lg:order-2">
                                                <p class="text-sm font-semibold text-brand-green uppercase tracking-wide mb-2">
                            Sicurezza adattata alle esigenze cliniche animali
                        </p>
                                                
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">
                            Medicina Veterinaria
                        </h3>
                        
                        <p class="text-lg text-gray-600 mb-6">
                            Le cliniche veterinarie richiedono protocolli specifici per la radiologia veterinaria, dai sistemi portatili alle apparecchiature fisse e la fluoroscopia.
                        </p>

                                                <ul class="space-y-4">
                                                        <li class="flex items-start">
                                <span class="w-2 h-2 bg-brand-green rounded-full mt-2.5 mr-3 flex-shrink-0"></span>
                                <span class="text-gray-700">
                                    <strong>Radiologia Digitale e Analogica - Controlli su sistemi RX fissi e portatili per animali</strong>
                                </span>
                            </li>
                                                        <li class="flex items-start">
                                <span class="w-2 h-2 bg-brand-green rounded-full mt-2.5 mr-3 flex-shrink-0"></span>
                                <span class="text-gray-700">
                                    <strong>Biosicurezza Radiologica - Procedure per contenimento e protezione durante esami su animali</strong>
                                </span>
                            </li>
                                                        <li class="flex items-start">
                                <span class="w-2 h-2 bg-brand-green rounded-full mt-2.5 mr-3 flex-shrink-0"></span>
                                <span class="text-gray-700">
                                    <strong>Fluoroscopia e Arco a C - Verifiche per sistemi di radiologia interventistica veterinaria</strong>
                                </span>
                            </li>
                                                    </ul>
                        
                                            </div>

                    <!-- Image -->
                    <div class="order-2">
                        <div class="relative overflow-hidden rounded-2xl shadow-lg">
                            <img src="/themes/Two/resources/images/veterinary-radiology.jpg"
                                 alt="Medicina Veterinaria"
                                 class="w-full h-80 object-cover hover:scale-105 transition-transform duration-500"
                                 loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
                    </div>
    </div>
</div>                                <section id="controlli" class="py-20 bg-gray-50 scroll-mt-20">
    <div class="container mx-auto px-4">
        
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Cosa Controlliamo?</h2>
            <p class="text-lg text-gray-600 leading-relaxed mb-8 max-w-4xl mx-auto">Il nostro protocollo di verifica copre ogni aspetto della sicurezza radiologica. Dall&#039;efficienza delle macchine alla protezione strutturale, nulla viene lasciato al caso per garantire la totale conformità al D.Lgs 101/2020.</p>

            <div class="bg-brand-orange/10 border-l-4 border-brand-orange p-6 rounded-r-xl max-w-3xl mx-auto text-left">
                <h4 class="font-bold text-brand-orange mb-2">Perché è fondamentale?</h4>
                <p class="text-gray-700 text-sm leading-relaxed">Un controllo accurato previene guasti, sovraesposizioni e sanzioni, proteggendo il tuo investimento e la tua reputazione professionale.</p>
            </div>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                                            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 ">
                    <div class="w-12 h-12 bg-brand-blue rounded-lg flex items-center justify-center mb-6">
                                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                                            </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Dosimetria</h3>
                    <p class="text-gray-600 leading-relaxed">Monitoraggio dell&#039;esposizione alle radiazioni per il personale esposto e l&#039;ambiente.</p>
                </div>
                                            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 ">
                    <div class="w-12 h-12 bg-brand-green rounded-lg flex items-center justify-center mb-6">
                                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                            </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Schermature</h3>
                    <p class="text-gray-600 leading-relaxed">Verifica dell&#039;adeguatezza delle barriere protettive e dei DPI (camici, collari).</p>
                </div>
                                            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 ">
                    <div class="w-12 h-12 bg-brand-orange rounded-lg flex items-center justify-center mb-6">
                                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                            </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Apparecchiature Radiologiche</h3>
                    <p class="text-gray-600 leading-relaxed">Controllo di costanza, tensione, corrente e tempi di esposizione dei generatori.</p>
                </div>
                                            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 md:col-span-2 lg:col-span-2">
                    <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center mb-6">
                                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                            </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Sistemi di Protezione</h3>
                    <p class="text-gray-600 leading-relaxed">Test su interblocchi, segnaletica luminosa e acustica di sicurezza.</p>
                </div>
                                            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 ">
                    <div class="w-12 h-12 bg-gray-700 rounded-lg flex items-center justify-center mb-6">
                                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Documentazione e Registri</h3>
                    <p class="text-gray-600 leading-relaxed">Audit sulla corretta tenuta del registro macchine e delle schede dosimetriche.</p>
                </div>
                    </div>
    </div>
</section>                                <section id="testimonials" class="py-20 bg-gradient-to-br from-brand-blue via-brand-blue/90 to-brand-blue/80 text-white scroll-mt-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Dicono di Noi</h2>
            <p class="text-xl text-white/70 max-w-3xl mx-auto">La tranquillità di chi ha scelto la sicurezza certificata</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="bg-white/10 backdrop-blur-md p-8 rounded-2xl border border-white/20 hover:bg-white/15 transition-all duration-300">
                <div class="flex items-start gap-6">
                                            <div class="w-16 h-16 rounded-full bg-brand-orange flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            D
                        </div>
                                        <div class="flex-1">
                        <h3 class="text-xl font-bold mb-1">Dr. Roberto Magni</h3>
                        <p class="text-brand-orange font-medium mb-4">Centro Odontoiatrico Magni</p>
                        <p class="text-white/90 italic leading-relaxed">"La gestione della radioprotezione era un incubo burocratico. Con Marco abbiamo non solo messo tutto in regola secondo il D.Lgs 101/2020, ma dormiamo sonni tranquilli sapendo che i controlli sono precisi e puntuali."</p>
                                                    <p class="text-white/40 text-sm mt-4">15 gennaio 2026</p>
                                            </div>
                </div>
            </div>
                        <div class="bg-white/10 backdrop-blur-md p-8 rounded-2xl border border-white/20 hover:bg-white/15 transition-all duration-300">
                <div class="flex items-start gap-6">
                                            <div class="w-16 h-16 rounded-full bg-brand-orange flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            D
                        </div>
                                        <div class="flex-1">
                        <h3 class="text-xl font-bold mb-1">Dr.ssa Elena Visentin</h3>
                        <p class="text-brand-orange font-medium mb-4">Clinica Veterinaria San Marco</p>
                        <p class="text-white/90 italic leading-relaxed">"Professionalità assoluta nel controllo delle nostre apparecchiature radiologiche. Le verifiche sono meticolose e le spiegazioni chiare. Un partner indispensabile per la sicurezza del nostro staff e dei pazienti animali."</p>
                                                    <p class="text-white/40 text-sm mt-4">20 novembre 2025</p>
                                            </div>
                </div>
            </div>
                        <div class="bg-white/10 backdrop-blur-md p-8 rounded-2xl border border-white/20 hover:bg-white/15 transition-all duration-300">
                <div class="flex items-start gap-6">
                                            <div class="w-16 h-16 rounded-full bg-brand-orange flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            D
                        </div>
                                        <div class="flex-1">
                        <h3 class="text-xl font-bold mb-1">Dr. Paolo Verdi</h3>
                        <p class="text-brand-orange font-medium mb-4">Studio Odontoiatrico Verdi</p>
                        <p class="text-white/90 italic leading-relaxed">"Ho richiesto un audit completo sugli elettromedicali e la radioprotezione. Servizio eccellente, report dettagliati e piena disponibilità. La competenza tecnica di Marco è evidente."</p>
                                                    <p class="text-white/40 text-sm mt-4">5 dicembre 2025</p>
                                            </div>
                </div>
            </div>
                        <div class="bg-white/10 backdrop-blur-md p-8 rounded-2xl border border-white/20 hover:bg-white/15 transition-all duration-300">
                <div class="flex items-start gap-6">
                                            <div class="w-16 h-16 rounded-full bg-brand-orange flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            D
                        </div>
                                        <div class="flex-1">
                        <h3 class="text-xl font-bold mb-1">Dr.ssa Giulia Bianchi</h3>
                        <p class="text-brand-orange font-medium mb-4">VetLife Ambulatorio</p>
                        <p class="text-white/90 italic leading-relaxed">"Finalmente qualcuno che conosce le specificità della radiologia veterinaria. I consigli sulle schermature e le procedure di sicurezza hanno migliorato notevolmente il nostro flusso di lavoro."</p>
                                                    <p class="text-white/40 text-sm mt-4">1 febbraio 2026</p>
                                            </div>
                </div>
            </div>
                    </div>
    </div>
</section>                                <section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Risorse Utili per il Tuo Studio</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">Scarica le nostre guide gratuite per approfondire gli obblighi di radioprotezione e gestire al meglio la sicurezza.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-2xl border border-blue-200 hover:shadow-xl transition-all duration-300">
                <div class="flex items-start gap-4">
                    
                    <div class="w-16 h-16 bg-brand-blue rounded-lg flex items-center justify-center flex-shrink-0 shadow-md">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>

                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-brand-blue mb-2">Guida Radioprotezione Odontoiatrica</h3>
                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">Vademecum essenziale sugli obblighi di legge e le buone prassi per lo studio dentistico.</p>
                        <a href="#"
                           class="text-brand-blue font-semibold hover:text-brand-orange transition-colors inline-flex items-center">
                            Scarica PDF
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                    </div>
                </div>
            </div>
                                    <div class="bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-2xl border border-green-200 hover:shadow-xl transition-all duration-300">
                <div class="flex items-start gap-4">
                    
                    <div class="w-16 h-16 bg-brand-green rounded-lg flex items-center justify-center flex-shrink-0 shadow-md">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>

                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-brand-green mb-2">Guida Radioprotezione Veterinaria</h3>
                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">Manuale operativo per la gestione del rischio radiologico nelle cliniche veterinarie.</p>
                        <a href="#"
                           class="text-brand-green font-semibold hover:text-brand-orange transition-colors inline-flex items-center">
                            Scarica PDF
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                    </div>
                </div>
            </div>
                    </div>
    </div>
</section>                                <section class="py-20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-[#1E5A96] to-[#164575] rounded-3xl p-10 lg:p-16 text-center text-white shadow-xl">
            
            <div class="w-16 h-16 mx-auto mb-6 bg-white/10 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                </svg>
            </div>

                            <h2 class="text-3xl lg:text-4xl font-bold mb-4">Rimani Aggiornato</h2>
            
                            <p class="text-lg text-white/80 mb-8 max-w-2xl mx-auto">Iscriviti alla nostra newsletter per ricevere aggiornamenti normativi, consigli pratici e offerte esclusive per il tuo studio.</p>
            
            <form class="flex flex-col sm:flex-row gap-3 max-w-lg mx-auto" @submit.prevent>
                <input type="email"
                       placeholder="La tua email"
                       class="flex-1 px-5 py-4 rounded-xl bg-white border-0 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#E67E22] text-base shadow-inner"
                       required>
                <button type="submit"
                        class="px-8 py-4 bg-[#E67E22] hover:bg-[#d35400] text-white rounded-xl font-semibold transition-all duration-300 flex items-center justify-center gap-2 whitespace-nowrap shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                    Iscriviti
                </button>
            </form>

                            <p class="text-sm text-white/50 mt-5">Niente spam, solo contenuti di qualità. Puoi disiscriverti quando vuoi.</p>
                    </div>
    </div>
</section>
            </div>    </div>
   
    <footer class="text-white relative overflow-hidden" style="background: linear-gradient(135deg, #1E5A96 0%, #164575 50%, #0d2d4d 100%);">
    <div class="container mx-auto px-6 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-16">
            
            
            <div class="space-y-4">
                <h2 class="text-2xl font-bold text-white">Marco Sottana</h2>
                <p class="text-blue-200 font-semibold uppercase text-xs tracking-widest">Consulenza Sicurezza</p>
                <p class="text-blue-100/90 text-sm leading-relaxed">Specialisti in radioprotezione e sicurezza per studi dentistici e cliniche veterinarie. Partner di fiducia per la conformità normativa.</p>
                
                
                                 <div class="flex gap-3 pt-2">
                                          <a href="https://linkedin.com/in/marcosottana" target="_blank" rel="noopener" 
                        class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                                                             <a href="https://facebook.com/marcosottana" target="_blank" rel="noopener"
                        class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-blue-700 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                                                             <a href="https://instagram.com/marcosottana" target="_blank" rel="noopener"
                        class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-pink-600 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                                    </div>
                            </div>
            
            
            <div>
                <h3 class="text-lg font-bold mb-5 text-orange-400 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Normative &amp; Certificazioni
                </h3>
                <div class="space-y-4">
                                        <div class="group">
                                                    <h4 class="font-semibold text-sm text-white group-hover:text-orange-300 transition-colors">D.Lgs 101/2020</h4>
                                                        <p class="text-xs text-blue-100/80 mt-1 leading-relaxed border-l-2 border-orange-500/30 pl-3">Attuazione della direttiva 2013/59/Euratom per la sicurezza radiologica.</p>
                                                                        </div>
                                        <div class="group">
                                                    <h4 class="font-semibold text-sm text-white group-hover:text-orange-300 transition-colors">Esperti Qualificati</h4>
                                                        <p class="text-xs text-blue-100/80 mt-1 leading-relaxed border-l-2 border-orange-500/30 pl-3">Professionisti iscritti negli elenchi nominativi autorizzati.</p>
                                                                        </div>
                                        <div class="group">
                                                    <h4 class="font-semibold text-sm text-white group-hover:text-orange-300 transition-colors">IEC 62353</h4>
                                                        <p class="text-xs text-blue-100/80 mt-1 leading-relaxed border-l-2 border-orange-500/30 pl-3">Verifiche periodiche di sicurezza elettrica per apparecchi elettromedicali.</p>
                                                                        </div>
                                    </div>
            </div>
            
            
            <div>
                <h3 class="text-lg font-bold mb-5 text-white">Servizi</h3>
                <ul class="space-y-3">
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Controllo Radioprotezione</span>
                    </li>
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Verifiche Elettromedicali</span>
                    </li>
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Biosicurezza Veterinaria</span>
                    </li>
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Formazione Personale</span>
                    </li>
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Gestione Documentale</span>
                    </li>
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Consulenza Tecnica</span>
                    </li>
                                    </ul>
            </div>
            
            
            <div>
                <h3 class="text-lg font-bold mb-5 text-white">Contatti</h3>
                <ul class="space-y-4">
                                        <li class="flex items-start gap-3">
                                                                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                                        <span class="text-sm text-gray-200">Via Vanzo 86/A, 31021 Mogliano Veneto TV</span>
                    </li>
                                        <li class="flex items-start gap-3">
                                                                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                                        <span class="text-sm text-gray-200">sottanamarco@pec.it</span>
                    </li>
                                        <li class="flex items-start gap-3">
                                                                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                                        <span class="text-sm text-gray-200">+39 XXX XXX XXXX</span>
                    </li>
                                    </ul>
                
                
                                <div class="mt-6 pt-4 border-t border-white/30 text-xs text-gray-200">
                    <p class="text-gray-200">P.IVA: 05532540266</p>                    <p class="text-gray-200">REA: TV - 451911</p>                </div>
                            </div>
        </div>
    </div>
    
    
    <div class="border-t border-white/20 bg-[#0F3460]">
        <div class="container mx-auto px-6 py-5">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-gray-400">
                <p>© 2026 Marco Sottana - Consulenza Sicurezza. Tutti i diritti riservati.</p>
                                <div class="flex items-center gap-6">
                                        <a href="/it/privacy" class="hover:text-white transition-colors">Privacy Policy</a>
                                        <a href="/it/terms" class="hover:text-white transition-colors">Termini e Condizioni</a>
                                    </div>
                                
                
                <button @click="window.scrollTo({top: 0, behavior: 'smooth'})" 
                        class="p-2 rounded-full bg-white/5 hover:bg-white/10 transition-colors group border border-white/10"
                        aria-label="Back to top">
                    <svg class="w-4 h-4 text-blue-100/60 group-hover:text-white group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</footer>

        <!-- Livewire Scripts -->
<script src="http://127.0.0.1:8000/vendor/livewire/livewire.js?id=51c462b0"   data-csrf="Y5DGynWgVy9SN7Bj6COjQb9SWPzAhK43S1Wiv3v8" data-module-url="http://127.0.0.1:8000/livewire-1483a163" data-update-uri="http://127.0.0.1:8000/livewire-1483a163/update" data-navigate-once="true"></script>
        <script>
        window.filamentData = []    </script>

            
            <script
                src="http://127.0.0.1:8000/js/filament/actions/actions.js?v=5.2.0.0"
                
                
                
                
                
                
            ></script>
        
                
            <script
                src="http://127.0.0.1:8000/js/filament/notifications/notifications.js?v=5.2.0.0"
                
                
                
                
                
                
            ></script>
        
                
            <script
                src="http://127.0.0.1:8000/js/filament/schemas/schemas.js?v=5.2.0.0"
                
                
                
                
                
                
            ></script>
        
                
            <script
                src="http://127.0.0.1:8000/js/filament/support/support.js?v=5.2.0.0"
                
                
                
                
                
                
            ></script>
        
                
            <script
                src="http://127.0.0.1:8000/js/filament/tables/tables.js?v=5.2.0.0"
                
                
                
                
                
                
            ></script>
        
    
<style>
    :root {
            }

    </style>
        <link rel="modulepreload" as="script" href="http://127.0.0.1:8000/themes/Two/assets/app-l0sNRNKZ.js" /><script type="module" src="http://127.0.0.1:8000/themes/Two/assets/app-l0sNRNKZ.js" data-navigate-track="reload"></script>    
</body>
</html>

<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="application-name" content="Laravel">
        <meta name="csrf-token" content="Y5DGynWgVy9SN7Bj6COjQb9SWPzAhK43S1Wiv3v8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Consulenza Sicurezza Studi Professionali | Marco Sottana - Consulenza Sicurezza Studi Professionali | Marco Sottana - Consulenza Sicurezza Studi Professionali | Marco Sottana - SottanaLaravel</title>
                <meta name="description" content="Gestione meta tag e SEO del sito web">
        
        <style>[x-cloak] { display: none !important; }</style>

        <link
            href="http://127.0.0.1:8000/vendor/cookie-consent/css/cookie-consent.css"
            rel="stylesheet"
            data-navigate-track
        />
                <link
            href="http://127.0.0.1:8000/fonts/filament/filament/inter/index.css?v=5.2.0.0"
            rel="stylesheet"
            data-navigate-track
        />
    
<style>
    :root {
         --danger-50:oklch(0.971 0.013 17.38);  --danger-100:oklch(0.936 0.032 17.717);  --danger-200:oklch(0.885 0.062 18.334);  --danger-300:oklch(0.808 0.114 19.571);  --danger-400:oklch(0.704 0.191 22.216);  --danger-500:oklch(0.637 0.237 25.331);  --danger-600:oklch(0.577 0.245 27.325);  --danger-700:oklch(0.505 0.213 27.518);  --danger-800:oklch(0.444 0.177 26.899);  --danger-900:oklch(0.396 0.141 25.723);  --danger-950:oklch(0.258 0.092 26.042);  --gray-50:oklch(0.985 0 0);  --gray-100:oklch(0.967 0.001 286.375);  --gray-200:oklch(0.92 0.004 286.32);  --gray-300:oklch(0.871 0.006 286.286);  --gray-400:oklch(0.705 0.015 286.067);  --gray-500:oklch(0.552 0.016 285.938);  --gray-600:oklch(0.442 0.017 285.786);  --gray-700:oklch(0.37 0.013 285.805);  --gray-800:oklch(0.274 0.006 286.033);  --gray-900:oklch(0.21 0.006 285.885);  --gray-950:oklch(0.141 0.005 285.823);  --info-50:oklch(0.97 0.014 254.604);  --info-100:oklch(0.932 0.032 255.585);  --info-200:oklch(0.882 0.059 254.128);  --info-300:oklch(0.809 0.105 251.813);  --info-400:oklch(0.707 0.165 254.624);  --info-500:oklch(0.623 0.214 259.815);  --info-600:oklch(0.546 0.245 262.881);  --info-700:oklch(0.488 0.243 264.376);  --info-800:oklch(0.424 0.199 265.638);  --info-900:oklch(0.379 0.146 265.522);  --info-950:oklch(0.282 0.091 267.935);  --primary-50:oklch(0.987 0.022 95.277);  --primary-100:oklch(0.962 0.059 95.617);  --primary-200:oklch(0.924 0.12 95.746);  --primary-300:oklch(0.879 0.169 91.605);  --primary-400:oklch(0.828 0.189 84.429);  --primary-500:oklch(0.769 0.188 70.08);  --primary-600:oklch(0.666 0.179 58.318);  --primary-700:oklch(0.555 0.163 48.998);  --primary-800:oklch(0.473 0.137 46.201);  --primary-900:oklch(0.414 0.112 45.904);  --primary-950:oklch(0.279 0.077 45.635);  --success-50:oklch(0.982 0.018 155.826);  --success-100:oklch(0.962 0.044 156.743);  --success-200:oklch(0.925 0.084 155.995);  --success-300:oklch(0.871 0.15 154.449);  --success-400:oklch(0.792 0.209 151.711);  --success-500:oklch(0.723 0.219 149.579);  --success-600:oklch(0.627 0.194 149.214);  --success-700:oklch(0.527 0.154 150.069);  --success-800:oklch(0.448 0.119 151.328);  --success-900:oklch(0.393 0.095 152.535);  --success-950:oklch(0.266 0.065 152.934);  --warning-50:oklch(0.987 0.022 95.277);  --warning-100:oklch(0.962 0.059 95.617);  --warning-200:oklch(0.924 0.12 95.746);  --warning-300:oklch(0.879 0.169 91.605);  --warning-400:oklch(0.828 0.189 84.429);  --warning-500:oklch(0.769 0.188 70.08);  --warning-600:oklch(0.666 0.179 58.318);  --warning-700:oklch(0.555 0.163 48.998);  --warning-800:oklch(0.473 0.137 46.201);  --warning-900:oklch(0.414 0.112 45.904);  --warning-950:oklch(0.279 0.077 45.635);     }

    </style>
        <link rel="preload" as="style" href="http://127.0.0.1:8000/themes/Two/assets/app-DYMDJ6k8.css" /><link rel="stylesheet" href="http://127.0.0.1:8000/themes/Two/assets/app-DYMDJ6k8.css" data-navigate-track="reload" />    <script id="browser-logger-active">
(function() {
    const ENDPOINT = 'http://127.0.0.1:8000/_boost/browser-logs';
    const logQueue = [];
    let flushTimeout = null;

    console.log('🔍 Browser logger active (MCP server detected). Posting to: ' + ENDPOINT);

    // Store original console methods
    const originalConsole = {
        log: console.log,
        info: console.info,
        error: console.error,
        warn: console.warn,
        table: console.table
    };

    // Helper to safely stringify values
    function safeStringify(obj) {
        const seen = new WeakSet();
        return JSON.stringify(obj, (key, value) => {
            if (typeof value === 'object' && value !== null) {
                if (seen.has(value)) return '[Circular]';
                seen.add(value);
            }
            if (value instanceof Error) {
                return {
                    name: value.name,
                    message: value.message,
                    stack: value.stack
                };
            }
            return value;
        });
    }

    // Batch and send logs
    function flushLogs() {
        if (logQueue.length === 0) return;

        const batch = logQueue.splice(0, logQueue.length);

        fetch(ENDPOINT, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ logs: batch })
        }).catch(err => {
            // Silently fail to avoid infinite loops
            originalConsole.error('Failed to send logs:', err);
        });
    }

    // Debounced flush (100ms)
    function scheduleFlush() {
        if (flushTimeout) clearTimeout(flushTimeout);
        flushTimeout = setTimeout(flushLogs, 100);
    }

    // Intercept console methods
    ['log', 'info', 'error', 'warn', 'table'].forEach(method => {
        console[method] = function(...args) {
            // Call original method
            originalConsole[method].apply(console, args);

            // Capture log data
            try {
                logQueue.push({
                    type: method,
                    timestamp: new Date().toISOString(),
                    data: args.map(arg => {
                        try {
                            return typeof arg === 'object' ? JSON.parse(safeStringify(arg)) : arg;
                        } catch (e) {
                            return String(arg);
                        }
                    }),
                    url: window.location.href,
                    userAgent: navigator.userAgent
                });

                scheduleFlush();
            } catch (e) {
                // Fail silently
            }
        };
    });

    // Global error handlers for uncaught errors
    const originalOnError = window.onerror;
    window.onerror = function boostErrorHandler(errorMsg, url, lineNumber, colNumber, error) {
        try {
            logQueue.push({
                type: 'uncaught_error',
                timestamp: new Date().toISOString(),
                data: [{
                    message: errorMsg,
                    filename: url,
                    lineno: lineNumber,
                    colno: colNumber,
                    error: error ? {
                        name: error.name,
                        message: error.message,
                        stack: error.stack
                    } : null
                }],
                url: window.location.href,
                userAgent: navigator.userAgent
            });

            scheduleFlush();
        } catch (e) {
            // Fail silently
        }

        // Call original handler if it exists
        if (originalOnError && typeof originalOnError === 'function') {
            return originalOnError(errorMsg, url, lineNumber, colNumber, error);
        }

        // Let the error continue to propagate
        return false;
    }
    window.addEventListener('error', (event) => {
        try {
            logQueue.push({
                type: 'window_error',
                timestamp: new Date().toISOString(),
                data: [{
                    message: event.message,
                    filename: event.filename,
                    lineno: event.lineno,
                    colno: event.colno,
                    error: event.error ? {
                        name: event.error.name,
                        message: event.error.message,
                        stack: event.error.stack
                    } : null
                }],
                url: window.location.href,
                userAgent: navigator.userAgent
            });

            scheduleFlush();
        } catch (e) {
            // Fail silently
        }

        // Let the error continue to propagate
        return false;
    });
    window.addEventListener('unhandledrejection', (event) => {
        try {
            logQueue.push({
                type: 'error',
                timestamp: new Date().toISOString(),
                data: [{
                    message: 'Unhandled Promise Rejection',
                    reason: event.reason instanceof Error ? {
                        name: event.reason.name,
                        message: event.reason.message,
                        stack: event.reason.stack
                    } : event.reason
                }],
                url: window.location.href,
                userAgent: navigator.userAgent
            });

            scheduleFlush();
        } catch (e) {
            // Fail silently
        }

        // Let the rejection continue to propagate
        return false;
    });

    // Flush on page unload
    window.addEventListener('beforeunload', () => {
        if (logQueue.length > 0) {
            navigator.sendBeacon(ENDPOINT, JSON.stringify({ logs: logQueue }));
        }
    });
})();
</script>
<!-- Livewire Styles --><style >[wire\:loading][wire\:loading], [wire\:loading\.delay][wire\:loading\.delay], [wire\:loading\.list-item][wire\:loading\.list-item], [wire\:loading\.inline-block][wire\:loading\.inline-block], [wire\:loading\.inline][wire\:loading\.inline], [wire\:loading\.block][wire\:loading\.block], [wire\:loading\.flex][wire\:loading\.flex], [wire\:loading\.table][wire\:loading\.table], [wire\:loading\.grid][wire\:loading\.grid], [wire\:loading\.inline-flex][wire\:loading\.inline-flex] {display: none;}[wire\:loading\.delay\.none][wire\:loading\.delay\.none], [wire\:loading\.delay\.shortest][wire\:loading\.delay\.shortest], [wire\:loading\.delay\.shorter][wire\:loading\.delay\.shorter], [wire\:loading\.delay\.short][wire\:loading\.delay\.short], [wire\:loading\.delay\.default][wire\:loading\.delay\.default], [wire\:loading\.delay\.long][wire\:loading\.delay\.long], [wire\:loading\.delay\.longer][wire\:loading\.delay\.longer], [wire\:loading\.delay\.longest][wire\:loading\.delay\.longest] {display: none;}[wire\:offline][wire\:offline] {display: none;}[wire\:dirty]:not(textarea):not(input):not(select) {display: none;}:root {--livewire-progress-bar-color: #2299dd;}[x-cloak] {display: none !important;}[wire\:cloak] {display: none !important;}dialog#livewire-error::backdrop {background-color: rgba(0, 0, 0, .6);}</style>
</head>
    <body class="antialiased font-sans bg-white text-gray-900">
        <header
    x-data="{
        scrolled: false,
        mobileOpen: false,
        init() {
            this.scrolled = window.scrollY > 50;
        }
    }"
    @scroll.window="scrolled = (window.scrollY > 50)"
    :class="scrolled
        ? 'bg-white shadow-xl border-b border-gray-200 text-gray-900 py-2'
        : 'bg-[#0f2b46]/95 backdrop-blur-md text-white py-4'"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
>
    <div class="container mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-16 md:h-20" :class="scrolled ? 'h-16' : 'h-20'">

            
            <a href="http://127.0.0.1:8000/it" class="flex flex-col leading-tight shrink-0 group">
                <span class="font-bold text-lg md:text-xl transition-colors" :class="scrolled ? 'text-gray-900' : 'text-white'">Marco Sottana</span>
                                    <span class="text-xs md:text-sm font-normal transition-colors" :class="scrolled ? 'text-gray-600' : 'text-white/80'">Consulenza Sicurezza</span>
                            </a>

            
            <nav class="hidden lg:flex items-center space-x-1 xl:space-x-2" aria-label="Main navigation">
                                                        <a
                        href="/it"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                         aria-current="page"                     >
                        Home
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-100"
                        ></span>
                    </a>
                                                        <a
                        href="/it/about"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        Chi Siamo
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                                                        <a
                        href="/it/services"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        Servizi
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                                                        <a
                        href="/it/blog"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        Blog
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                                                        <a
                        href="/it/faqs"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        FAQ
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                                                        <a
                        href="/it/contacts"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        Contatti
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                            </nav>

            
            <div class="hidden lg:flex items-center space-x-4">

                
                <div class="relative" x-data="{ langOpen: false }">
                    <button
                        @click="langOpen = !langOpen"
                        @click.away="langOpen = false"
                        class="flex items-center space-x-1.5 transition-colors focus:outline-none"
                        :class="scrolled ? 'text-gray-600 hover:text-gray-900' : 'text-white/80 hover:text-white'"
                        aria-label="Change language"
                    >
                        <span class="text-sm font-medium uppercase">it</span>
                        <svg class="w-3.5 h-3.5 transition-transform" :class="langOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div
                        x-show="langOpen"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-36 bg-white rounded-lg shadow-xl py-1 border border-gray-100 overflow-hidden"
                        style="display: none;"
                    >
                                                    <a
                                href="http://127.0.0.1:8000/de"
                                class="flex items-center px-4 py-2 text-sm transition-colors text-gray-700 hover:bg-gray-50"
                                hreflang="de"
                            >
                                <span class="uppercase text-xs font-bold mr-3 w-5 text-center">de</span>
                                Deutsch
                            </a>
                                                    <a
                                href="http://127.0.0.1:8000/en"
                                class="flex items-center px-4 py-2 text-sm transition-colors text-gray-700 hover:bg-gray-50"
                                hreflang="en"
                            >
                                <span class="uppercase text-xs font-bold mr-3 w-5 text-center">en</span>
                                English
                            </a>
                                                    <a
                                href="http://127.0.0.1:8000/es"
                                class="flex items-center px-4 py-2 text-sm transition-colors text-gray-700 hover:bg-gray-50"
                                hreflang="es"
                            >
                                <span class="uppercase text-xs font-bold mr-3 w-5 text-center">es</span>
                                español
                            </a>
                                                    <a
                                href="http://127.0.0.1:8000/it"
                                class="flex items-center px-4 py-2 text-sm transition-colors bg-blue-50 text-[#1E5A96] font-semibold"
                                hreflang="it"
                            >
                                <span class="uppercase text-xs font-bold mr-3 w-5 text-center">it</span>
                                italiano
                            </a>
                                            </div>
                </div>

                
                
                
                <a
                    href="/it/contatti"
                    class="inline-flex items-center px-5 py-2.5 text-sm font-semibold border rounded-lg transition-all duration-200 focus:outline-none focus:ring-2"
                    :class="scrolled 
                        ? 'text-gray-900 bg-white border-gray-300 hover:bg-gray-50 hover:border-gray-400 focus:ring-gray-300/40' 
                        : 'text-white border-white/70 hover:bg-white hover:text-[#1E5A96] focus:ring-white/40'"
                >
                    
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    Richiedi Consulenza
                </a>
            </div>

            
            <div class="flex items-center lg:hidden space-x-3">
                
                <div class="relative" x-data="{ mLang: false }">
                    <button @click="mLang = !mLang" @click.away="mLang = false" class="text-white/80 hover:text-white text-sm font-bold uppercase focus:outline-none">
                        it
                    </button>
                    <div x-show="mLang" x-transition class="absolute right-0 mt-2 w-28 bg-white rounded-lg shadow-xl py-1 border border-gray-100 overflow-hidden z-50" style="display: none;">
                                                    <a href="http://127.0.0.1:8000/de" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" hreflang="de">
                                DE - Deutsch
                            </a>
                                                    <a href="http://127.0.0.1:8000/en" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" hreflang="en">
                                EN - English
                            </a>
                                                    <a href="http://127.0.0.1:8000/es" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" hreflang="es">
                                ES - español
                            </a>
                                                    <a href="http://127.0.0.1:8000/it" class="block px-3 py-2 text-sm bg-blue-50 text-[#1E5A96] font-bold" hreflang="it">
                                IT - italiano
                            </a>
                                            </div>
                </div>

                
                <button
                    @click="mobileOpen = !mobileOpen"
                    class="p-2 rounded-md transition-colors focus:outline-none focus:ring-2"
                    :class="scrolled ? 'text-gray-700 hover:bg-gray-100 focus:ring-gray-300/30' : 'text-white hover:bg-white/10 focus:ring-white/30'"
                    aria-label="Toggle menu"
                    :aria-expanded="mobileOpen.toString()"
                >
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    
    <div
        x-show="mobileOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="lg:hidden"
                    :class="scrolled ? 'bg-white border-t border-gray-200' : 'bg-[#0f2b46]/98 backdrop-blur-xl border-t border-white/10'"
        style="display: none;"
    >
        <div class="container mx-auto px-4 py-4 space-y-1">
                                            <a
                    href="/it"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    Home
                </a>
                                            <a
                    href="/it/about"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    Chi Siamo
                </a>
                                            <a
                    href="/it/services"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    Servizi
                </a>
                                            <a
                    href="/it/blog"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    Blog
                </a>
                                            <a
                    href="/it/faqs"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    FAQ
                </a>
                                            <a
                    href="/it/contacts"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    Contatti
                </a>
            
            
            <div class="pt-3 mt-2">
                <a
                    href="/it/contatti"
                    class="flex items-center justify-center w-full px-5 py-3 text-base font-semibold text-white border border-white/70 rounded-lg hover:bg-white hover:text-[#1E5A96] transition-all"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    Richiedi Consulenza
                </a>
            </div>
        </div>
    </div>
</header>

    <div wire:key="lw-1145169807-2" wire:snapshot="{&quot;data&quot;:[],&quot;memo&quot;:{&quot;id&quot;:&quot;e7TRrHFalpuv1T8mNr5F&quot;,&quot;name&quot;:&quot;volt-anonymous-fragment-eyJuYW1lIjoiaG9tZSIsInBhdGgiOiJUaGVtZXNcL1R3b1wvcmVzb3VyY2VzXC92aWV3c1wvcGFnZXNcL2luZGV4LmJsYWRlLnBocCJ9&quot;,&quot;path&quot;:&quot;it&quot;,&quot;method&quot;:&quot;GET&quot;,&quot;release&quot;:&quot;a-a-a&quot;,&quot;attributes&quot;:{&quot;lang&quot;:&quot;it&quot;,&quot;_theme&quot;:{},&quot;isMobile&quot;:false,&quot;isTablet&quot;:false,&quot;isDesktop&quot;:false,&quot;__componentOriginal5863877a5171c196453bfa0bd807e410&quot;:{&quot;componentName&quot;:&quot;layouts.app&quot;,&quot;attributes&quot;:[]}},&quot;children&quot;:[],&quot;scripts&quot;:[],&quot;assets&quot;:[],&quot;errors&quot;:[],&quot;locale&quot;:&quot;it&quot;,&quot;islands&quot;:[]},&quot;checksum&quot;:&quot;42f7dfda919bf81f9dc1658b94193a67f20756a5be6544a4b661263ab5ceba90&quot;}" wire:effects="{&quot;partials&quot;:[]}" wire:id="e7TRrHFalpuv1T8mNr5F" wire:name="volt-anonymous-fragment-eyJuYW1lIjoiaG9tZSIsInBhdGgiOiJUaGVtZXNcL1R3b1wvcmVzb3VyY2VzXC92aWV3c1wvcGFnZXNcL2luZGV4LmJsYWRlLnBocCJ9" class="min-h-screen bg-gray-100">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8">
            
            <div class="lg:col-span-3">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div>
    <!--[if BLOCK]><![endif]-->        <!--[if BLOCK]><![endif]-->            <section class="relative h-screen flex items-center justify-center overflow-hidden">
    
    <div class="absolute inset-0 z-0 bg-gradient-to-br from-brand-blue via-brand-blue/90 to-black">
        <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.05)_1px,transparent_1px)] [background-size:24px_24px] opacity-30"></div>
        <!--[if BLOCK]><![endif]-->            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-40 mix-blend-overlay"
                 style="background-image: url('/themes/Two/resources/images/hero-bg.jpg');"></div>
        <!--[if ENDBLOCK]><![endif]-->    </div>

    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl">
            <!--[if BLOCK]><![endif]-->                <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold text-white mb-6 leading-tight">Consulenza Sicurezza e Conformità per Studi Professionali</h1>
            <!--[if ENDBLOCK]><![endif]-->
            <!--[if BLOCK]><![endif]-->                <p class="text-xl md:text-2xl text-gray-200 mb-8 leading-relaxed max-w-2xl">Specialisti in radioprotezione, elettromedicali e sicurezza per studi dentistici e cliniche veterinarie. Conformità D.Lgs 101/2020 e massima tutela di pazienti e operatori.</p>
            <!--[if ENDBLOCK]><![endif]-->
            
            <div class="flex flex-col sm:flex-row gap-4">
                <!--[if BLOCK]><![endif]-->                    <a href="/it/contatti"
                       class="inline-flex items-center justify-center font-semibold rounded-lg bg-brand-green hover:bg-brand-green/90 text-white text-lg px-8 py-4 group shadow-xl transition-all hover:-translate-y-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                        Richiedi Consulenza
                    </a>
                <!--[if ENDBLOCK]><![endif]-->
                <!--[if BLOCK]><![endif]-->                    <a href="/it/servizi"
                       class="inline-flex items-center justify-center font-semibold rounded-lg bg-white/10 text-white hover:bg-white hover:text-brand-blue border border-white/30 text-lg px-8 py-4 backdrop-blur-sm transition-all shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        Scopri i Servizi
                    </a>
                <!--[if ENDBLOCK]><![endif]-->            </div>

            
            <!--[if BLOCK]><![endif]--><!--[if ENDBLOCK]><![endif]-->        </div>
    </div>

    
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-gray-50 to-transparent z-10"></div>
</section>
        <!--[if ENDBLOCK]><![endif]-->            <!--[if BLOCK]><![endif]-->            <section id="servizi" class="py-20 bg-white scroll-mt-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">I Nostri Servizi</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">Soluzioni complete per la sicurezza radiologica</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!--[if BLOCK]><![endif]-->                        <div class="group bg-white border border-gray-100 border-t-brand-blue border-t-4 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                
                <!--[if BLOCK]><![endif]-->                <div class="w-full h-48 bg-brand-blue/10 flex items-center justify-center">
                    <!--[if BLOCK]><![endif]-->                                                <!--[if BLOCK]><![endif]-->                            <svg class="w-16 h-16 text-brand-blue" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
</svg>                        <!--[if ENDBLOCK]><![endif]-->                    <!--[if ENDBLOCK]><![endif]-->                </div>
                <!--[if ENDBLOCK]><![endif]-->
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Controllo Radioprotezione</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed text-sm">Verifiche periodiche e straordinarie per apparecchiature radiologiche in ambito odontoiatrico e veterinario. Garanzia di conformità al D.Lgs 101/2020.</p>

                    <a href="/it/servizi"
                       class="inline-flex items-center text-brand-blue font-semibold text-sm hover:underline group-hover:translate-x-1 transform transition-all duration-300">
                        Scopri di più
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
                                    <div class="group bg-white border border-gray-100 border-t-brand-green border-t-4 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                
                <!--[if BLOCK]><![endif]-->                <div class="w-full h-48 bg-brand-green/10 flex items-center justify-center">
                    <!--[if BLOCK]><![endif]-->                                                <!--[if BLOCK]><![endif]-->                            <!-- Fallback icon for invalid heroicon components -->
                            <svg class="w-16 h-16 text-brand-green" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <!--[if ENDBLOCK]><![endif]-->                    <!--[if ENDBLOCK]><![endif]-->                </div>
                <!--[if ENDBLOCK]><![endif]-->
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Controllo Elettromedicali</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed text-sm">Manutenzione preventiva e verifiche di sicurezza elettrica su tutti i dispositivi medici (IEC 62353), assicurando funzionalità e sicurezza per pazienti e operatori.</p>

                    <a href="/it/servizi"
                       class="inline-flex items-center text-brand-green font-semibold text-sm hover:underline group-hover:translate-x-1 transform transition-all duration-300">
                        Scopri di più
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
                                    <div class="group bg-white border border-gray-100 border-t-brand-orange border-t-4 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                
                <!--[if BLOCK]><![endif]-->                <div class="w-full h-48 bg-brand-orange/10 flex items-center justify-center">
                    <!--[if BLOCK]><![endif]-->                                                <!--[if BLOCK]><![endif]-->                            <!-- Fallback icon for invalid heroicon components -->
                            <svg class="w-16 h-16 text-brand-orange" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <!--[if ENDBLOCK]><![endif]-->                    <!--[if ENDBLOCK]><![endif]-->                </div>
                <!--[if ENDBLOCK]><![endif]-->
                <div class="p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Documentazione e Conformità</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed text-sm">Gestione completa della documentazione obbligatoria: registri di controllo, nomine esperti qualificati, relazioni tecniche e comunicazioni agli organi competenti.</p>

                    <a href="/it/servizi"
                       class="inline-flex items-center text-brand-orange font-semibold text-sm hover:underline group-hover:translate-x-1 transform transition-all duration-300">
                        Scopri di più
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
            <!--[if ENDBLOCK]><![endif]-->        </div>
    </div>
</section>        <!--[if ENDBLOCK]><![endif]-->            <!--[if BLOCK]><![endif]-->            <section class="py-20 bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 text-white scroll-mt-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <p class="text-sm font-semibold uppercase tracking-widest text-brand-green mb-3">Sicurezza e Compliance</p>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Perché la Radioprotezione è Critica?</h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">Non è solo burocrazia: è la base per operare in sicurezza e legalità nel settore sanitario.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!--[if BLOCK]><![endif]--><!--[if ENDBLOCK]><![endif]-->        </div>
    </div>
</section>        <!--[if ENDBLOCK]><![endif]-->            <!--[if BLOCK]><![endif]-->            <div id="settori" class="bg-white py-20 scroll-mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Settori di Specializzazione
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Competenza verticale per esigenze specifiche
            </p>
        </div>

        <!-- Sectors -->
        <div class="space-y-16">
            <!--[if BLOCK]><![endif]-->                        <div class="bg-gradient-to-br from-brand-blue/10 to-brand-blue/5 p-8 rounded-2xl border border-brand-blue/20">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <!-- Content -->
                    <div class="order-1">
                        <!--[if BLOCK]><![endif]-->                        <p class="text-sm font-semibold text-brand-blue uppercase tracking-wide mb-2">
                            Precisione millimetrica per la diagnostica dentale
                        </p>
                        <!--[if ENDBLOCK]><![endif]-->                        
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">
                            Odontoiatria
                        </h3>
                        
                        <p class="text-lg text-gray-600 mb-6">
                            Gli studi dentistici richiedono controlli specifici per diverse tipologie di apparecchiature radiologiche, dalle RX endorali alle panoramiche e ai sistemi CBCT.
                        </p>

                        <!--[if BLOCK]><![endif]-->                        <ul class="space-y-4">
                            <!--[if BLOCK]><![endif]-->                            <li class="flex items-start">
                                <span class="w-2 h-2 bg-brand-blue rounded-full mt-2.5 mr-3 flex-shrink-0"></span>
                                <span class="text-gray-700">
                                    <strong>Radiografie Endorali - Verifica tubi radiogeni per RX periapicali e bitewing</strong>
                                </span>
                            </li>
                                                        <li class="flex items-start">
                                <span class="w-2 h-2 bg-brand-blue rounded-full mt-2.5 mr-3 flex-shrink-0"></span>
                                <span class="text-gray-700">
                                    <strong>Ortopantomografia (OPT) - Controllo qualità e sicurezza per panoramiche dentali</strong>
                                </span>
                            </li>
                                                        <li class="flex items-start">
                                <span class="w-2 h-2 bg-brand-blue rounded-full mt-2.5 mr-3 flex-shrink-0"></span>
                                <span class="text-gray-700">
                                    <strong>CBCT (Cone Beam) - Protocolli avanzati per tomografia computerizzata a fascio conico</strong>
                                </span>
                            </li>
                            <!--[if ENDBLOCK]><![endif]-->                        </ul>
                        <!--[if ENDBLOCK]><![endif]-->
                        <!--[if BLOCK]><![endif]--><!--[if ENDBLOCK]><![endif]-->                    </div>

                    <!-- Image -->
                    <div class="order-2 lg:order-1">
                        <div class="relative overflow-hidden rounded-2xl shadow-lg">
                            <img src="/themes/Two/resources/images/medical-equipment.jpg"
                                 alt="Odontoiatria"
                                 class="w-full h-80 object-cover hover:scale-105 transition-transform duration-500"
                                 loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
                                    <div class="bg-gradient-to-br from-brand-green/10 to-brand-green/5 p-8 rounded-2xl border border-brand-green/20">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <!-- Content -->
                    <div class="order-1 lg:order-2">
                        <!--[if BLOCK]><![endif]-->                        <p class="text-sm font-semibold text-brand-green uppercase tracking-wide mb-2">
                            Sicurezza adattata alle esigenze cliniche animali
                        </p>
                        <!--[if ENDBLOCK]><![endif]-->                        
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">
                            Medicina Veterinaria
                        </h3>
                        
                        <p class="text-lg text-gray-600 mb-6">
                            Le cliniche veterinarie richiedono protocolli specifici per la radiologia veterinaria, dai sistemi portatili alle apparecchiature fisse e la fluoroscopia.
                        </p>

                        <!--[if BLOCK]><![endif]-->                        <ul class="space-y-4">
                            <!--[if BLOCK]><![endif]-->                            <li class="flex items-start">
                                <span class="w-2 h-2 bg-brand-green rounded-full mt-2.5 mr-3 flex-shrink-0"></span>
                                <span class="text-gray-700">
                                    <strong>Radiologia Digitale e Analogica - Controlli su sistemi RX fissi e portatili per animali</strong>
                                </span>
                            </li>
                                                        <li class="flex items-start">
                                <span class="w-2 h-2 bg-brand-green rounded-full mt-2.5 mr-3 flex-shrink-0"></span>
                                <span class="text-gray-700">
                                    <strong>Biosicurezza Radiologica - Procedure per contenimento e protezione durante esami su animali</strong>
                                </span>
                            </li>
                                                        <li class="flex items-start">
                                <span class="w-2 h-2 bg-brand-green rounded-full mt-2.5 mr-3 flex-shrink-0"></span>
                                <span class="text-gray-700">
                                    <strong>Fluoroscopia e Arco a C - Verifiche per sistemi di radiologia interventistica veterinaria</strong>
                                </span>
                            </li>
                            <!--[if ENDBLOCK]><![endif]-->                        </ul>
                        <!--[if ENDBLOCK]><![endif]-->
                        <!--[if BLOCK]><![endif]--><!--[if ENDBLOCK]><![endif]-->                    </div>

                    <!-- Image -->
                    <div class="order-2">
                        <div class="relative overflow-hidden rounded-2xl shadow-lg">
                            <img src="/themes/Two/resources/images/veterinary-radiology.jpg"
                                 alt="Medicina Veterinaria"
                                 class="w-full h-80 object-cover hover:scale-105 transition-transform duration-500"
                                 loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
            <!--[if ENDBLOCK]><![endif]-->        </div>
    </div>
</div>        <!--[if ENDBLOCK]><![endif]-->            <!--[if BLOCK]><![endif]-->            <section id="controlli" class="py-20 bg-gray-50 scroll-mt-20">
    <div class="container mx-auto px-4">
        
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Cosa Controlliamo?</h2>
            <p class="text-lg text-gray-600 leading-relaxed mb-8 max-w-4xl mx-auto">Il nostro protocollo di verifica copre ogni aspetto della sicurezza radiologica. Dall&#039;efficienza delle macchine alla protezione strutturale, nulla viene lasciato al caso per garantire la totale conformità al D.Lgs 101/2020.</p>

            <div class="bg-brand-orange/10 border-l-4 border-brand-orange p-6 rounded-r-xl max-w-3xl mx-auto text-left">
                <h4 class="font-bold text-brand-orange mb-2">Perché è fondamentale?</h4>
                <p class="text-gray-700 text-sm leading-relaxed">Un controllo accurato previene guasti, sovraesposizioni e sanzioni, proteggendo il tuo investimento e la tua reputazione professionale.</p>
            </div>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!--[if BLOCK]><![endif]-->                                <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 ">
                    <div class="w-12 h-12 bg-brand-blue rounded-lg flex items-center justify-center mb-6">
                        <!--[if BLOCK]><![endif]-->                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                        <!--[if ENDBLOCK]><![endif]-->                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Dosimetria</h3>
                    <p class="text-gray-600 leading-relaxed">Monitoraggio dell&#039;esposizione alle radiazioni per il personale esposto e l&#039;ambiente.</p>
                </div>
                                            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 ">
                    <div class="w-12 h-12 bg-brand-green rounded-lg flex items-center justify-center mb-6">
                        <!--[if BLOCK]><![endif]-->                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <!--[if ENDBLOCK]><![endif]-->                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Schermature</h3>
                    <p class="text-gray-600 leading-relaxed">Verifica dell&#039;adeguatezza delle barriere protettive e dei DPI (camici, collari).</p>
                </div>
                                            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 ">
                    <div class="w-12 h-12 bg-brand-orange rounded-lg flex items-center justify-center mb-6">
                        <!--[if BLOCK]><![endif]-->                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <!--[if ENDBLOCK]><![endif]-->                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Apparecchiature Radiologiche</h3>
                    <p class="text-gray-600 leading-relaxed">Controllo di costanza, tensione, corrente e tempi di esposizione dei generatori.</p>
                </div>
                                            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 md:col-span-2 lg:col-span-2">
                    <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center mb-6">
                        <!--[if BLOCK]><![endif]-->                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <!--[if ENDBLOCK]><![endif]-->                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Sistemi di Protezione</h3>
                    <p class="text-gray-600 leading-relaxed">Test su interblocchi, segnaletica luminosa e acustica di sicurezza.</p>
                </div>
                                            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 ">
                    <div class="w-12 h-12 bg-gray-700 rounded-lg flex items-center justify-center mb-6">
                        <!--[if BLOCK]><![endif]-->                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <!--[if ENDBLOCK]><![endif]-->                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Documentazione e Registri</h3>
                    <p class="text-gray-600 leading-relaxed">Audit sulla corretta tenuta del registro macchine e delle schede dosimetriche.</p>
                </div>
            <!--[if ENDBLOCK]><![endif]-->        </div>
    </div>
</section>        <!--[if ENDBLOCK]><![endif]-->            <!--[if BLOCK]><![endif]-->            <section id="testimonials" class="py-20 bg-gradient-to-br from-brand-blue via-brand-blue/90 to-brand-blue/80 text-white scroll-mt-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Dicono di Noi</h2>
            <p class="text-xl text-white/70 max-w-3xl mx-auto">La tranquillità di chi ha scelto la sicurezza certificata</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!--[if BLOCK]><![endif]-->            <div class="bg-white/10 backdrop-blur-md p-8 rounded-2xl border border-white/20 hover:bg-white/15 transition-all duration-300">
                <div class="flex items-start gap-6">
                    <!--[if BLOCK]><![endif]-->                        <div class="w-16 h-16 rounded-full bg-brand-orange flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            D
                        </div>
                    <!--[if ENDBLOCK]><![endif]-->                    <div class="flex-1">
                        <h3 class="text-xl font-bold mb-1">Dr. Roberto Magni</h3>
                        <p class="text-brand-orange font-medium mb-4">Centro Odontoiatrico Magni</p>
                        <p class="text-white/90 italic leading-relaxed">"La gestione della radioprotezione era un incubo burocratico. Con Marco abbiamo non solo messo tutto in regola secondo il D.Lgs 101/2020, ma dormiamo sonni tranquilli sapendo che i controlli sono precisi e puntuali."</p>
                        <!--[if BLOCK]><![endif]-->                            <p class="text-white/40 text-sm mt-4">15 gennaio 2026</p>
                        <!--[if ENDBLOCK]><![endif]-->                    </div>
                </div>
            </div>
                        <div class="bg-white/10 backdrop-blur-md p-8 rounded-2xl border border-white/20 hover:bg-white/15 transition-all duration-300">
                <div class="flex items-start gap-6">
                    <!--[if BLOCK]><![endif]-->                        <div class="w-16 h-16 rounded-full bg-brand-orange flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            D
                        </div>
                    <!--[if ENDBLOCK]><![endif]-->                    <div class="flex-1">
                        <h3 class="text-xl font-bold mb-1">Dr.ssa Elena Visentin</h3>
                        <p class="text-brand-orange font-medium mb-4">Clinica Veterinaria San Marco</p>
                        <p class="text-white/90 italic leading-relaxed">"Professionalità assoluta nel controllo delle nostre apparecchiature radiologiche. Le verifiche sono meticolose e le spiegazioni chiare. Un partner indispensabile per la sicurezza del nostro staff e dei pazienti animali."</p>
                        <!--[if BLOCK]><![endif]-->                            <p class="text-white/40 text-sm mt-4">20 novembre 2025</p>
                        <!--[if ENDBLOCK]><![endif]-->                    </div>
                </div>
            </div>
                        <div class="bg-white/10 backdrop-blur-md p-8 rounded-2xl border border-white/20 hover:bg-white/15 transition-all duration-300">
                <div class="flex items-start gap-6">
                    <!--[if BLOCK]><![endif]-->                        <div class="w-16 h-16 rounded-full bg-brand-orange flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            D
                        </div>
                    <!--[if ENDBLOCK]><![endif]-->                    <div class="flex-1">
                        <h3 class="text-xl font-bold mb-1">Dr. Paolo Verdi</h3>
                        <p class="text-brand-orange font-medium mb-4">Studio Odontoiatrico Verdi</p>
                        <p class="text-white/90 italic leading-relaxed">"Ho richiesto un audit completo sugli elettromedicali e la radioprotezione. Servizio eccellente, report dettagliati e piena disponibilità. La competenza tecnica di Marco è evidente."</p>
                        <!--[if BLOCK]><![endif]-->                            <p class="text-white/40 text-sm mt-4">5 dicembre 2025</p>
                        <!--[if ENDBLOCK]><![endif]-->                    </div>
                </div>
            </div>
                        <div class="bg-white/10 backdrop-blur-md p-8 rounded-2xl border border-white/20 hover:bg-white/15 transition-all duration-300">
                <div class="flex items-start gap-6">
                    <!--[if BLOCK]><![endif]-->                        <div class="w-16 h-16 rounded-full bg-brand-orange flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            D
                        </div>
                    <!--[if ENDBLOCK]><![endif]-->                    <div class="flex-1">
                        <h3 class="text-xl font-bold mb-1">Dr.ssa Giulia Bianchi</h3>
                        <p class="text-brand-orange font-medium mb-4">VetLife Ambulatorio</p>
                        <p class="text-white/90 italic leading-relaxed">"Finalmente qualcuno che conosce le specificità della radiologia veterinaria. I consigli sulle schermature e le procedure di sicurezza hanno migliorato notevolmente il nostro flusso di lavoro."</p>
                        <!--[if BLOCK]><![endif]-->                            <p class="text-white/40 text-sm mt-4">1 febbraio 2026</p>
                        <!--[if ENDBLOCK]><![endif]-->                    </div>
                </div>
            </div>
            <!--[if ENDBLOCK]><![endif]-->        </div>
    </div>
</section>        <!--[if ENDBLOCK]><![endif]-->            <!--[if BLOCK]><![endif]-->            <section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Risorse Utili per il Tuo Studio</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">Scarica le nostre guide gratuite per approfondire gli obblighi di radioprotezione e gestire al meglio la sicurezza.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <!--[if BLOCK]><![endif]-->                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-2xl border border-blue-200 hover:shadow-xl transition-all duration-300">
                <div class="flex items-start gap-4">
                    
                    <div class="w-16 h-16 bg-brand-blue rounded-lg flex items-center justify-center flex-shrink-0 shadow-md">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>

                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-brand-blue mb-2">Guida Radioprotezione Odontoiatrica</h3>
                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">Vademecum essenziale sugli obblighi di legge e le buone prassi per lo studio dentistico.</p>
                        <a href="#"
                           class="text-brand-blue font-semibold hover:text-brand-orange transition-colors inline-flex items-center">
                            Scarica PDF
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                    </div>
                </div>
            </div>
                                    <div class="bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-2xl border border-green-200 hover:shadow-xl transition-all duration-300">
                <div class="flex items-start gap-4">
                    
                    <div class="w-16 h-16 bg-brand-green rounded-lg flex items-center justify-center flex-shrink-0 shadow-md">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>

                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-brand-green mb-2">Guida Radioprotezione Veterinaria</h3>
                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">Manuale operativo per la gestione del rischio radiologico nelle cliniche veterinarie.</p>
                        <a href="#"
                           class="text-brand-green font-semibold hover:text-brand-orange transition-colors inline-flex items-center">
                            Scarica PDF
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            <!--[if ENDBLOCK]><![endif]-->        </div>
    </div>
</section>        <!--[if ENDBLOCK]><![endif]-->            <!--[if BLOCK]><![endif]-->            <section class="py-20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-[#1E5A96] to-[#164575] rounded-3xl p-10 lg:p-16 text-center text-white shadow-xl">
            
            <div class="w-16 h-16 mx-auto mb-6 bg-white/10 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                </svg>
            </div>

            <!--[if BLOCK]><![endif]-->                <h2 class="text-3xl lg:text-4xl font-bold mb-4">Rimani Aggiornato</h2>
            <!--[if ENDBLOCK]><![endif]-->
            <!--[if BLOCK]><![endif]-->                <p class="text-lg text-white/80 mb-8 max-w-2xl mx-auto">Iscriviti alla nostra newsletter per ricevere aggiornamenti normativi, consigli pratici e offerte esclusive per il tuo studio.</p>
            <!--[if ENDBLOCK]><![endif]-->
            <form class="flex flex-col sm:flex-row gap-3 max-w-lg mx-auto" @submit.prevent>
                <input type="email"
                       placeholder="La tua email"
                       class="flex-1 px-5 py-4 rounded-xl bg-white border-0 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#E67E22] text-base shadow-inner"
                       required>
                <button type="submit"
                        class="px-8 py-4 bg-[#E67E22] hover:bg-[#d35400] text-white rounded-xl font-semibold transition-all duration-300 flex items-center justify-center gap-2 whitespace-nowrap shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                    Iscriviti
                </button>
            </form>

            <!--[if BLOCK]><![endif]-->                <p class="text-sm text-white/50 mt-5">Niente spam, solo contenuti di qualità. Puoi disiscriverti quando vuoi.</p>
            <!--[if ENDBLOCK]><![endif]-->        </div>
    </div>
</section>
        <!--[if ENDBLOCK]><![endif]-->    <!--[if ENDBLOCK]><![endif]--></div>                </div>
            </div>

            
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div>
    <!--[if BLOCK]><![endif]--><!--[if ENDBLOCK]><![endif]--></div>                </div>
            </div>
        </div>
    </div>
   
    <footer class="text-white relative overflow-hidden" style="background: linear-gradient(135deg, #1E5A96 0%, #164575 50%, #0d2d4d 100%);">
    <div class="container mx-auto px-6 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-16">
            
            
            <div class="space-y-4">
                <h2 class="text-2xl font-bold text-white">Marco Sottana</h2>
                <p class="text-blue-200 font-semibold uppercase text-xs tracking-widest">Consulenza Sicurezza</p>
                <p class="text-blue-100/90 text-sm leading-relaxed">Specialisti in radioprotezione e sicurezza per studi dentistici e cliniche veterinarie. Partner di fiducia per la conformità normativa.</p>
                
                
                                 <div class="flex gap-3 pt-2">
                                          <a href="https://linkedin.com/in/marcosottana" target="_blank" rel="noopener" 
                        class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                                                             <a href="https://facebook.com/marcosottana" target="_blank" rel="noopener"
                        class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-blue-700 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                                                             <a href="https://instagram.com/marcosottana" target="_blank" rel="noopener"
                        class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-pink-600 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                                    </div>
                            </div>
            
            
            <div>
                <h3 class="text-lg font-bold mb-5 text-orange-400 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Normative &amp; Certificazioni
                </h3>
                <div class="space-y-4">
                                        <div class="group">
                                                    <h4 class="font-semibold text-sm text-white group-hover:text-orange-300 transition-colors">D.Lgs 101/2020</h4>
                                                        <p class="text-xs text-blue-100/80 mt-1 leading-relaxed border-l-2 border-orange-500/30 pl-3">Attuazione della direttiva 2013/59/Euratom per la sicurezza radiologica.</p>
                                                                        </div>
                                        <div class="group">
                                                    <h4 class="font-semibold text-sm text-white group-hover:text-orange-300 transition-colors">Esperti Qualificati</h4>
                                                        <p class="text-xs text-blue-100/80 mt-1 leading-relaxed border-l-2 border-orange-500/30 pl-3">Professionisti iscritti negli elenchi nominativi autorizzati.</p>
                                                                        </div>
                                        <div class="group">
                                                    <h4 class="font-semibold text-sm text-white group-hover:text-orange-300 transition-colors">IEC 62353</h4>
                                                        <p class="text-xs text-blue-100/80 mt-1 leading-relaxed border-l-2 border-orange-500/30 pl-3">Verifiche periodiche di sicurezza elettrica per apparecchi elettromedicali.</p>
                                                                        </div>
                                    </div>
            </div>
            
            
            <div>
                <h3 class="text-lg font-bold mb-5 text-white">Servizi</h3>
                <ul class="space-y-3">
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Controllo Radioprotezione</span>
                    </li>
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Verifiche Elettromedicali</span>
                    </li>
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Biosicurezza Veterinaria</span>
                    </li>
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Formazione Personale</span>
                    </li>
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Gestione Documentale</span>
                    </li>
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Consulenza Tecnica</span>
                    </li>
                                    </ul>
            </div>
            
            
            <div>
                <h3 class="text-lg font-bold mb-5 text-white">Contatti</h3>
                <ul class="space-y-4">
                                        <li class="flex items-start gap-3">
                                                                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                                        <span class="text-sm text-gray-200">Via Vanzo 86/A, 31021 Mogliano Veneto TV</span>
                    </li>
                                        <li class="flex items-start gap-3">
                                                                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                                        <span class="text-sm text-gray-200">sottanamarco@pec.it</span>
                    </li>
                                        <li class="flex items-start gap-3">
                                                                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                                        <span class="text-sm text-gray-200">+39 XXX XXX XXXX</span>
                    </li>
                                    </ul>
                
                
                                <div class="mt-6 pt-4 border-t border-white/30 text-xs text-gray-200">
                    <p class="text-gray-200">P.IVA: 05532540266</p>                    <p class="text-gray-200">REA: TV - 451911</p>                </div>
                            </div>
        </div>
    </div>
    
    
    <div class="border-t border-white/20 bg-[#0F3460]">
        <div class="container mx-auto px-6 py-5">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-gray-400">
                <p>© 2026 Marco Sottana - Consulenza Sicurezza. Tutti i diritti riservati.</p>
                                <div class="flex items-center gap-6">
                                        <a href="/it/privacy" class="hover:text-white transition-colors">Privacy Policy</a>
                                        <a href="/it/terms" class="hover:text-white transition-colors">Termini e Condizioni</a>
                                    </div>
                                
                
                <button @click="window.scrollTo({top: 0, behavior: 'smooth'})" 
                        class="p-2 rounded-full bg-white/5 hover:bg-white/10 transition-colors group border border-white/10"
                        aria-label="Back to top">
                    <svg class="w-4 h-4 text-blue-100/60 group-hover:text-white group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</footer>

        
        <script>
        window.filamentData = []    </script>

            
            <script
                src="http://127.0.0.1:8000/js/filament/actions/actions.js?v=5.2.0.0"
                
                
                
                
                
                
            ></script>
        
                
            <script
                src="http://127.0.0.1:8000/js/filament/notifications/notifications.js?v=5.2.0.0"
                
                
                
                
                
                
            ></script>
        
                
            <script
                src="http://127.0.0.1:8000/js/filament/schemas/schemas.js?v=5.2.0.0"
                
                
                
                
                
                
            ></script>
        
                
            <script
                src="http://127.0.0.1:8000/js/filament/support/support.js?v=5.2.0.0"
                
                
                
                
                
                
            ></script>
        
                
            <script
                src="http://127.0.0.1:8000/js/filament/tables/tables.js?v=5.2.0.0"
                
                
                
                
                
                
            ></script>
        
    
<style>
    :root {
            }

    </style>
        <link rel="modulepreload" as="script" href="http://127.0.0.1:8000/themes/Two/assets/app-l0sNRNKZ.js" /><script type="module" src="http://127.0.0.1:8000/themes/Two/assets/app-l0sNRNKZ.js" data-navigate-track="reload"></script>    <div
    role="dialog"
    aria-labelledby="lcc-modal-alert-label"
    aria-describedby="lcc-modal-alert-desc"
    aria-modal="true"
    class="lcc-modal lcc-modal--alert js-lcc-modal js-lcc-modal-alert"
    style="display: none"
    data-cookie-key="__cookie_consent"
    data-cookie-value-analytics="2"
    data-cookie-value-marketing="3"
    data-cookie-value-both="true"
    data-cookie-value-none="false"
    data-cookie-expiration-days="365"
    data-gtm-event="cookie_refresh"
    data-ignored-paths=""
    data-session-domain=""
    data-cookie-secure=""
>
    <div class="lcc-modal__content">
        <h2 id="lcc-modal-alert-label" class="lcc-modal__title">
            cookie-consent::texts.alert_title        </h2>
        <p id="lcc-modal-alert-desc" class="lcc-text">
            cookie-consent::texts.alert_text
        </p>
    </div>
    <div class="lcc-modal__actions">
        <button type="button" class="lcc-button js-lcc-accept">
            cookie-consent::texts.alert_accept        </button>
        <button type="button" class="lcc-button js-lcc-essentials">
            cookie-consent::texts.alert_essential_only        </button>
        <button type="button" class="lcc-button lcc-button--ghost js-lcc-settings-toggle">
            cookie-consent::texts.alert_settings        </button>
    </div>
</div>

<div
    role="dialog"
    aria-labelledby="lcc-modal-settings-label"
    aria-describedby="lcc-modal-settings-desc"
    aria-modal="true"
    class="lcc-modal lcc-modal--settings js-lcc-modal js-lcc-modal-settings"
    style="display: none"
>
    <button class="lcc-modal__close js-lcc-settings-toggle" type="button">
        <span class="lcc-u-sr-only">
            cookie-consent::texts.settings_close        </span>
        &times;
    </button>
    <div class="lcc-modal__content">
        <div class="lcc-modal__content">
            <h2 id="lcc-modal-settings-label" class="lcc-modal__title">
                cookie-consent::texts.settings_title            </h2>
            <p id="lcc-modal-settings-desc" class="lcc-text">
                cookie-consent::texts.settings_text
            </p>
            <div class="lcc-modal__section lcc-u-text-center">
                <button type="button" class="lcc-button js-lcc-accept">
                    cookie-consent::texts.settings_accept_all                </button>
            </div>
            <div class="lcc-modal__section">
                <label for="lcc-checkbox-essential" class="lcc-label">
                    <input type="checkbox" id="lcc-checkbox-essential" disabled="disabled" checked="checked" />
                    <span>cookie-consent::texts.setting_essential</span>
                </label>
                <p class="lcc-text">
                    cookie-consent::texts.setting_essential_text                </p>
            </div>
            <div class="lcc-modal__section">
                <label for="lcc-checkbox-functional" class="lcc-label">
                    <input type="checkbox" id="lcc-checkbox-functional" disabled="disabled" checked="checked" />
                    <span>cookie-consent::texts.setting_functional</span>
                </label>
                <p class="lcc-text">
                    cookie-consent::texts.setting_functional_text                </p>
            </div>
            <div class="lcc-modal__section">
                <label for="lcc-checkbox-analytics" class="lcc-label">
                    <input type="checkbox" id="lcc-checkbox-analytics" />
                    <span>cookie-consent::texts.setting_analytics</span>
                </label>
                <p class="lcc-text">
                    cookie-consent::texts.setting_analytics_text                </p>
            </div>
            <div class="lcc-modal__section">
                <label for="lcc-checkbox-marketing" class="lcc-label">
                    <input type="checkbox" id="lcc-checkbox-marketing" />
                    <span>cookie-consent::texts.setting_marketing</span>
                </label>
                <p class="lcc-text">
                    cookie-consent::texts.setting_marketing_text                </p>
            </div>
        </div>
    </div>
    <div class="lcc-modal__actions lcc-modal__actions-center">
        <button type="button" class="lcc-button js-lcc-settings-save">
            cookie-consent::texts.settings_save        </button>
    </div>
</div>

<div class="lcc-backdrop js-lcc-backdrop" style="display: none"></div>
<script type="text/javascript" src="http://127.0.0.1:8000/vendor/cookie-consent/js/cookie-consent.js"></script>
<script type="text/javascript">
var phpdebugbar = new PhpDebugBar.DebugBar({"theme":"auto","hideEmptyTabs":true});
phpdebugbar.addTab("request", new PhpDebugBar.DebugBar.Tab({"icon":"tags","order":-100,"title":"Request", "widget": new PhpDebugBar.Widgets.HtmlVariableListWidget()}));
phpdebugbar.addIndicator("php_version", new PhpDebugBar.DebugBar.Indicator({"icon":"code","tooltip":"PHP Version"}), "right");
phpdebugbar.addTab("messages", new PhpDebugBar.DebugBar.Tab({"icon":"list-alt","title":"Messages", "widget": new PhpDebugBar.Widgets.MessagesWidget()}));
phpdebugbar.addIndicator("time", new PhpDebugBar.DebugBar.Indicator({"icon":"clock-o","tooltip":"Request Duration","link":"timeline"}), "right");
phpdebugbar.addTab("timeline", new PhpDebugBar.DebugBar.Tab({"icon":"tasks","title":"Timeline", "widget": new PhpDebugBar.Widgets.TimelineWidget()}));
phpdebugbar.addIndicator("memory", new PhpDebugBar.DebugBar.Indicator({"icon":"cogs","tooltip":"Memory Usage"}), "right");
phpdebugbar.addTab("exceptions", new PhpDebugBar.DebugBar.Tab({"icon":"bug","title":"Exceptions", "widget": new PhpDebugBar.Widgets.ExceptionsWidget()}));
phpdebugbar.addTab("views", new PhpDebugBar.DebugBar.Tab({"icon":"leaf","title":"Views", "widget": new PhpDebugBar.Widgets.TemplatesWidget()}));
phpdebugbar.addTab("route", new PhpDebugBar.DebugBar.Tab({"icon":"share","title":"Route", "widget": new PhpDebugBar.Widgets.HtmlVariableListWidget()}));
phpdebugbar.addTab("queries", new PhpDebugBar.DebugBar.Tab({"icon":"database","title":"Queries", "widget": new PhpDebugBar.Widgets.LaravelQueriesWidget()}));
phpdebugbar.addTab("models", new PhpDebugBar.DebugBar.Tab({"icon":"cubes","title":"Models", "widget": new PhpDebugBar.Widgets.TableVariableListWidget()}));
phpdebugbar.addTab("livewire", new PhpDebugBar.DebugBar.Tab({"icon":"bolt","title":"Livewire", "widget": new PhpDebugBar.Widgets.VariableListWidget()}));
phpdebugbar.addTab("emails", new PhpDebugBar.DebugBar.Tab({"icon":"inbox","title":"Mails", "widget": new PhpDebugBar.Widgets.MailsWidget()}));
phpdebugbar.addTab("auth", new PhpDebugBar.DebugBar.Tab({"icon":"lock","title":"Auth", "widget": new PhpDebugBar.Widgets.VariableListWidget()}));
phpdebugbar.addIndicator("auth.name", new PhpDebugBar.DebugBar.Indicator({"icon":"user","tooltip":"Auth status"}), "right");
phpdebugbar.addTab("gate", new PhpDebugBar.DebugBar.Tab({"icon":"list-alt","title":"Gate", "widget": new PhpDebugBar.Widgets.MessagesWidget()}));
phpdebugbar.addTab("session", new PhpDebugBar.DebugBar.Tab({"icon":"archive","title":"Session", "widget": new PhpDebugBar.Widgets.VariableListWidget()}));
phpdebugbar.addIndicator("currentrequest", new PhpDebugBar.DebugBar.Indicator({"icon":"share","link":"request"}), "right");
phpdebugbar.setDataMap({
"request": ["request.data", {}],
"php_version": ["php.version", ],
"messages": ["messages.messages", []],
"messages:badge": ["messages.count", null],
"time": ["time.duration_str", '0ms'],
"timeline": ["time", {}],
"memory": ["memory.peak_usage_str", '0B'],
"exceptions": ["exceptions.exceptions", []],
"exceptions:badge": ["exceptions.count", null],
"views": ["views", []],
"views:badge": ["views.nb_templates", 0],
"route": ["route", {}],
"queries": ["queries", []],
"queries:badge": ["queries.nb_statements", 0],
"models": ["models", {}],
"models:badge": ["models.count", 0],
"livewire": ["livewire.data", {}],
"livewire:badge": ["livewire.count", 0],
"emails": ["symfonymailer_mails.mails", []],
"emails:badge": ["symfonymailer_mails.count", null],
"auth": ["auth.guards", {}],
"auth.name": ["auth.names", ],
"gate": ["gate.messages", []],
"gate:badge": ["gate.count", null],
"session": ["session", {}],
"request:badge": ["request.badge", null],
"currentrequest": ["request.data.uri", ],
"currentrequest:tooltip": ["request.tooltip", {}]
});
phpdebugbar.restoreState();
phpdebugbar.enableAjaxHandlerTab();
phpdebugbar.ajaxHandler = new PhpDebugBar.AjaxHandler(phpdebugbar, undefined, true);
phpdebugbar.ajaxHandler.bindToFetch();
phpdebugbar.ajaxHandler.bindToXHR();
phpdebugbar.setOpenHandler(new PhpDebugBar.OpenHandler({"url":"http:\/\/127.0.0.1:8000\/_debugbar\/open"}));
phpdebugbar.addDataSet({"__meta":{"id":"01KGZBVHCWDJ07S32D02THRW9N","datetime":"2026-02-08 20:32:30","utime":1770579150.237035,"method":"GET","uri":"\/it","ip":"127.0.0.1"},"php":{"version":"8.3.30","interface":"cli-server"},"messages":{"count":0,"messages":[]},"time":{"count":3,"start":1770579150.108941,"end":1770579150.23705,"duration":0.12810897827148438,"duration_str":"128ms","measures":[{"label":"Booting","start":1770579150.108941,"relative_start":0,"end":1770579150.19497,"relative_end":1770579150.19497,"duration":0.0860288143157959,"duration_str":"86.03ms","memory":0,"memory_str":"0B","params":[],"collector":"time","group":null},{"label":"Application","start":1770579150.194983,"relative_start":0.08604192733764648,"end":1770579150.237052,"relative_end":1.9073486328125e-6,"duration":0.0420689582824707,"duration_str":"42.07ms","memory":0,"memory_str":"0B","params":[],"collector":"time","group":null},{"label":"Routing","start":1770579150.195786,"relative_start":0.08684492111206055,"end":1770579150.198231,"relative_end":1770579150.198231,"duration":0.0024449825286865234,"duration_str":"2.44ms","memory":0,"memory_str":"0B","params":[],"collector":null,"group":null}]},"memory":{"peak_usage":6870608,"peak_usage_str":"7MB"},"exceptions":{"count":0,"exceptions":[]},"views":{"count":38,"nb_templates":38,"templates":[{"name":"1x \/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/pages\/index.blade.php","param_count":null,"params":[],"start":1770579150.203427,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/pages\/index.blade.php\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/pages\/index.blade.php","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fpages%2Findex.blade.php\u0026line=1","ajax":false,"filename":"index.blade.php","line":"?"},"render_count":1,"name_original":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/pages\/index.blade.php"},{"name":"3x cms::components.page-content","param_count":null,"params":[],"start":1770579150.207987,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Modules\/Cms\/resources\/views\/components\/page-content.blade.phpcms::components.page-content","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FModules%2FCms%2Fresources%2Fviews%2Fcomponents%2Fpage-content.blade.php\u0026line=1","ajax":false,"filename":"page-content.blade.php","line":"?"},"render_count":3,"name_original":"cms::components.page-content"},{"name":"2x pub_theme::components.blocks.hero.simple","param_count":null,"params":[],"start":1770579150.208391,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/blocks\/hero\/simple.blade.phppub_theme::components.blocks.hero.simple","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Fblocks%2Fhero%2Fsimple.blade.php\u0026line=1","ajax":false,"filename":"simple.blade.php","line":"?"},"render_count":2,"name_original":"pub_theme::components.blocks.hero.simple"},{"name":"2x pub_theme::components.blocks.services.grid","param_count":null,"params":[],"start":1770579150.208734,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/blocks\/services\/grid.blade.phppub_theme::components.blocks.services.grid","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Fblocks%2Fservices%2Fgrid.blade.php\u0026line=1","ajax":false,"filename":"grid.blade.php","line":"?"},"render_count":2,"name_original":"pub_theme::components.blocks.services.grid"},{"name":"2x __components::3f3be516f70f19a97fd21d9c12c306ff","param_count":null,"params":[],"start":1770579150.209318,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/storage\/framework\/views\/3f3be516f70f19a97fd21d9c12c306ff.blade.php__components::3f3be516f70f19a97fd21d9c12c306ff","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2Fstorage%2Fframework%2Fviews%2F3f3be516f70f19a97fd21d9c12c306ff.blade.php\u0026line=1","ajax":false,"filename":"3f3be516f70f19a97fd21d9c12c306ff.blade.php","line":"?"},"render_count":2,"name_original":"__components::3f3be516f70f19a97fd21d9c12c306ff"},{"name":"2x __components::46220d614fee24fbce9dd8ae2d8d3966","param_count":null,"params":[],"start":1770579150.21056,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/storage\/framework\/views\/46220d614fee24fbce9dd8ae2d8d3966.blade.php__components::46220d614fee24fbce9dd8ae2d8d3966","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2Fstorage%2Fframework%2Fviews%2F46220d614fee24fbce9dd8ae2d8d3966.blade.php\u0026line=1","ajax":false,"filename":"46220d614fee24fbce9dd8ae2d8d3966.blade.php","line":"?"},"render_count":2,"name_original":"__components::46220d614fee24fbce9dd8ae2d8d3966"},{"name":"2x pub_theme::components.blocks.why-critical.grid","param_count":null,"params":[],"start":1770579150.211041,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/blocks\/why-critical\/grid.blade.phppub_theme::components.blocks.why-critical.grid","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Fblocks%2Fwhy-critical%2Fgrid.blade.php\u0026line=1","ajax":false,"filename":"grid.blade.php","line":"?"},"render_count":2,"name_original":"pub_theme::components.blocks.why-critical.grid"},{"name":"2x pub_theme::components.blocks.sectors.split","param_count":null,"params":[],"start":1770579150.211521,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/blocks\/sectors\/split.blade.phppub_theme::components.blocks.sectors.split","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Fblocks%2Fsectors%2Fsplit.blade.php\u0026line=1","ajax":false,"filename":"split.blade.php","line":"?"},"render_count":2,"name_original":"pub_theme::components.blocks.sectors.split"},{"name":"2x pub_theme::components.blocks.what-we-do.checklist","param_count":null,"params":[],"start":1770579150.2121,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/blocks\/what-we-do\/checklist.blade.phppub_theme::components.blocks.what-we-do.checklist","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Fblocks%2Fwhat-we-do%2Fchecklist.blade.php\u0026line=1","ajax":false,"filename":"checklist.blade.php","line":"?"},"render_count":2,"name_original":"pub_theme::components.blocks.what-we-do.checklist"},{"name":"2x pub_theme::components.blocks.testimonials.grid","param_count":null,"params":[],"start":1770579150.212614,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/blocks\/testimonials\/grid.blade.phppub_theme::components.blocks.testimonials.grid","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Fblocks%2Ftestimonials%2Fgrid.blade.php\u0026line=1","ajax":false,"filename":"grid.blade.php","line":"?"},"render_count":2,"name_original":"pub_theme::components.blocks.testimonials.grid"},{"name":"2x pub_theme::components.blocks.resources.grid","param_count":null,"params":[],"start":1770579150.21321,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/blocks\/resources\/grid.blade.phppub_theme::components.blocks.resources.grid","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Fblocks%2Fresources%2Fgrid.blade.php\u0026line=1","ajax":false,"filename":"grid.blade.php","line":"?"},"render_count":2,"name_original":"pub_theme::components.blocks.resources.grid"},{"name":"2x pub_theme::components.blocks.newsletter.simple","param_count":null,"params":[],"start":1770579150.213704,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/blocks\/newsletter\/simple.blade.phppub_theme::components.blocks.newsletter.simple","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Fblocks%2Fnewsletter%2Fsimple.blade.php\u0026line=1","ajax":false,"filename":"simple.blade.php","line":"?"},"render_count":2,"name_original":"pub_theme::components.blocks.newsletter.simple"},{"name":"2x components.layouts.app","param_count":null,"params":[],"start":1770579150.214297,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/layouts\/app.blade.phpcomponents.layouts.app","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Flayouts%2Fapp.blade.php\u0026line=1","ajax":false,"filename":"app.blade.php","line":"?"},"render_count":2,"name_original":"components.layouts.app"},{"name":"2x pub_theme::components.sections.header.v1","param_count":null,"params":[],"start":1770579150.216708,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/sections\/header\/v1.blade.phppub_theme::components.sections.header.v1","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Fsections%2Fheader%2Fv1.blade.php\u0026line=1","ajax":false,"filename":"v1.blade.php","line":"?"},"render_count":2,"name_original":"pub_theme::components.sections.header.v1"},{"name":"2x pub_theme::components.sections.footer.v1","param_count":null,"params":[],"start":1770579150.218636,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/sections\/footer\/v1.blade.phppub_theme::components.sections.footer.v1","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Fsections%2Ffooter%2Fv1.blade.php\u0026line=1","ajax":false,"filename":"v1.blade.php","line":"?"},"render_count":2,"name_original":"pub_theme::components.sections.footer.v1"},{"name":"2x components.layouts.main","param_count":null,"params":[],"start":1770579150.219159,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/layouts\/main.blade.phpcomponents.layouts.main","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Flayouts%2Fmain.blade.php\u0026line=1","ajax":false,"filename":"main.blade.php","line":"?"},"render_count":2,"name_original":"components.layouts.main"},{"name":"4x filament::assets","param_count":null,"params":[],"start":1770579150.219713,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/resources\/views\/vendor\/filament\/assets.blade.phpfilament::assets","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2Fresources%2Fviews%2Fvendor%2Ffilament%2Fassets.blade.php\u0026line=1","ajax":false,"filename":"assets.blade.php","line":"?"},"render_count":4,"name_original":"filament::assets"},{"name":"1x \/var\/www\/_bases\/base_restaurant_fila5\/laravel\/storage\/framework\/views\/106a6c241b8797f52e1e77317b96a201.blade.php","param_count":null,"params":[],"start":1770579150.222782,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/storage\/framework\/views\/106a6c241b8797f52e1e77317b96a201.blade.php\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/storage\/framework\/views\/106a6c241b8797f52e1e77317b96a201.blade.php","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2Fstorage%2Fframework%2Fviews%2F106a6c241b8797f52e1e77317b96a201.blade.php\u0026line=1","ajax":false,"filename":"106a6c241b8797f52e1e77317b96a201.blade.php","line":"?"},"render_count":1,"name_original":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/storage\/framework\/views\/106a6c241b8797f52e1e77317b96a201.blade.php"},{"name":"1x cookie-consent::index","param_count":null,"params":[],"start":1770579150.236622,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/resources\/views\/vendor\/cookie-consent\/index.blade.phpcookie-consent::index","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2Fresources%2Fviews%2Fvendor%2Fcookie-consent%2Findex.blade.php\u0026line=1","ajax":false,"filename":"index.blade.php","line":"?"},"render_count":1,"name_original":"cookie-consent::index"}]},"route":{"uri":"GET {fallbackPlaceholder}","uses":"Closure(Request $request) {#2314\n  class: \u0022Laravel\\Folio\\FolioManager\u0022\n  this: Laravel\\Folio\\FolioManager {#2295 \u2026}\n  file: \u0022\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/vendor\/laravel\/folio\/src\/FolioManager.php\u0022\n  line: \u002282 to 94\u0022\n}","as":"home","file":{"value":"vendor\/laravel\/folio\/src\/FolioManager.php:82-94","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2Fvendor%2Flaravel%2Ffolio%2Fsrc%2FFolioManager.php\u0026line=82","ajax":false,"filename":"FolioManager.php","line":"82"}}},"queries":{"count":1,"nb_statements":1,"nb_visible_statements":1,"nb_excluded_statements":0,"nb_failed_statements":0,"accumulated_duration":0.0029,"accumulated_duration_str":"2.9ms","memory_usage":0,"memory_usage_str":null,"statements":[{"sql":"select * from `sessions` where `id` = ? limit 1","type":"query","params":[],"bindings":["nD7bQ1vf2icimuIlSB9yW1FzWUkNibeGCDjnzaQt"],"hints":["Use \u003Ccode\u003ESELECT *\u003C\/code\u003E only if you need all columns from table","\u003Ccode\u003ELIMIT\u003C\/code\u003E without \u003Ccode\u003EORDER BY\u003C\/code\u003E causes non-deterministic results, depending on the query execution plan"],"show_copy":false,"backtrace":[{"index":15,"namespace":null,"name":"vendor\/laravel\/framework\/src\/Illuminate\/Session\/DatabaseSessionHandler.php","file":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/vendor\/laravel\/framework\/src\/Illuminate\/Session\/DatabaseSessionHandler.php","line":96},{"index":16,"namespace":null,"name":"vendor\/laravel\/framework\/src\/Illuminate\/Session\/Store.php","file":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/vendor\/laravel\/framework\/src\/Illuminate\/Session\/Store.php","line":128},{"index":17,"namespace":null,"name":"vendor\/laravel\/framework\/src\/Illuminate\/Session\/Store.php","file":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/vendor\/laravel\/framework\/src\/Illuminate\/Session\/Store.php","line":116},{"index":18,"namespace":null,"name":"vendor\/laravel\/framework\/src\/Illuminate\/Session\/Store.php","file":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/vendor\/laravel\/framework\/src\/Illuminate\/Session\/Store.php","line":100},{"index":19,"namespace":null,"name":"vendor\/laravel\/framework\/src\/Illuminate\/Session\/Middleware\/StartSession.php","file":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/vendor\/laravel\/framework\/src\/Illuminate\/Session\/Middleware\/StartSession.php","line":146}],"start":1770579150.199366,"duration":0.0029,"duration_str":"2.9ms","slow":false,"memory":0,"memory_str":null,"filename":"DatabaseSessionHandler.php:96","source":{"index":15,"namespace":null,"name":"vendor\/laravel\/framework\/src\/Illuminate\/Session\/DatabaseSessionHandler.php","file":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/vendor\/laravel\/framework\/src\/Illuminate\/Session\/DatabaseSessionHandler.php","line":96},"xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2Fvendor%2Flaravel%2Fframework%2Fsrc%2FIlluminate%2FSession%2FDatabaseSessionHandler.php\u0026line=96","ajax":false,"filename":"DatabaseSessionHandler.php","line":"96"},"connection":"restaurant_data","explain":null}]},"models":{"data":{"Modules\\Cms\\Models\\Section":{"retrieved":4,"xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FModules%2FCms%2Fapp%2FModels%2FSection.php\u0026line=1","ajax":false,"filename":"Section.php","line":"?"}},"Modules\\Cms\\Models\\Page":{"retrieved":3,"xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FModules%2FCms%2Fapp%2FModels%2FPage.php\u0026line=1","ajax":false,"filename":"Page.php","line":"?"}}},"count":7,"key_map":{"retrieved":"Retrieved","created":"Created","updated":"Updated","deleted":"Deleted"},"is_counter":true,"badges":{"retrieved":7}},"livewire":{"data":{"volt-anonymous-fragment-eyJuYW1lIjoiaG9tZSIsInBhdGgiOiJUaGVtZXNcL1R3b1wvcmVzb3VyY2VzXC92aWV3c1wvcGFnZXNcL2luZGV4LmJsYWRlLnBocCJ9 #e7TRrHFalpuv1T8mNr5F":"array:4 [\n  \u0022data\u0022 =\u003E []\n  \u0022name\u0022 =\u003E \u0022volt-anonymous-fragment-eyJuYW1lIjoiaG9tZSIsInBhdGgiOiJUaGVtZXNcL1R3b1wvcmVzb3VyY2VzXC92aWV3c1wvcGFnZXNcL2luZGV4LmJsYWRlLnBocCJ9\u0022\n  \u0022component\u0022 =\u003E \u0022Livewire\\Volt\\Component@anonymous\\x00\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/storage\/framework\/views\/7b6ecff420ce4376ac7e13de63cad9c1.php:8$5f2\u0022\n  \u0022id\u0022 =\u003E \u0022e7TRrHFalpuv1T8mNr5F\u0022\n]"},"count":1},"symfonymailer_mails":{"count":0,"mails":[]},"auth":{"guards":{"web":"null"},"names":""},"gate":{"count":0,"messages":[]},"session":{"_token":"Y5DGynWgVy9SN7Bj6COjQb9SWPzAhK43S1Wiv3v8","locale":"it"},"request":{"data":{"status":"200 OK","full_url":"http:\/\/127.0.0.1:8000\/it","action_name":"home","controller_action":"Closure","uri":"GET {fallbackPlaceholder}","file":{"value":"vendor\/laravel\/folio\/src\/FolioManager.php:82-94","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2Fvendor%2Flaravel%2Ffolio%2Fsrc%2FFolioManager.php\u0026line=82","ajax":false,"filename":"FolioManager.php","line":"82"}},"duration":"129ms","peak_memory":"8MB","response":"text\/html; charset=utf-8","request_format":"html","request_query":"\u003Cpre class=sf-dump id=sf-dump-726417735 data-indent-pad=\u0022  \u0022\u003E[]\n\u003C\/pre\u003E\u003Cscript\u003ESfdump(\u0022sf-dump-726417735\u0022, {\u0022maxDepth\u0022:0})\u003C\/script\u003E\n","request_request":"\u003Cpre class=sf-dump id=sf-dump-836161377 data-indent-pad=\u0022  \u0022\u003E[]\n\u003C\/pre\u003E\u003Cscript\u003ESfdump(\u0022sf-dump-836161377\u0022, {\u0022maxDepth\u0022:0})\u003C\/script\u003E\n","request_headers":"\u003Cpre class=sf-dump id=sf-dump-1419188776 data-indent-pad=\u0022  \u0022\u003E\u003Cspan class=sf-dump-note\u003Earray:3\u003C\/span\u003E [\u003Csamp data-depth=1 class=sf-dump-expanded\u003E\n  \u0022\u003Cspan class=sf-dump-key\u003Ehost\u003C\/span\u003E\u0022 =\u003E \u003Cspan class=sf-dump-note\u003Earray:1\u003C\/span\u003E [\u003Csamp data-depth=2 class=sf-dump-compact\u003E\n    \u003Cspan class=sf-dump-index\u003E0\u003C\/span\u003E =\u003E \u0022\u003Cspan class=sf-dump-str title=\u002214 characters\u0022\u003E127.0.0.1:8000\u003C\/span\u003E\u0022\n  \u003C\/samp\u003E]\n  \u0022\u003Cspan class=sf-dump-key\u003Euser-agent\u003C\/span\u003E\u0022 =\u003E \u003Cspan class=sf-dump-note\u003Earray:1\u003C\/span\u003E [\u003Csamp data-depth=2 class=sf-dump-compact\u003E\n    \u003Cspan class=sf-dump-index\u003E0\u003C\/span\u003E =\u003E \u0022\u003Cspan class=sf-dump-str title=\u002210 characters\u0022\u003Ecurl\/8.5.0\u003C\/span\u003E\u0022\n  \u003C\/samp\u003E]\n  \u0022\u003Cspan class=sf-dump-key\u003Eaccept\u003C\/span\u003E\u0022 =\u003E \u003Cspan class=sf-dump-note\u003Earray:1\u003C\/span\u003E [\u003Csamp data-depth=2 class=sf-dump-compact\u003E\n    \u003Cspan class=sf-dump-index\u003E0\u003C\/span\u003E =\u003E \u0022\u003Cspan class=sf-dump-str title=\u00223 characters\u0022\u003E*\/*\u003C\/span\u003E\u0022\n  \u003C\/samp\u003E]\n\u003C\/samp\u003E]\n\u003C\/pre\u003E\u003Cscript\u003ESfdump(\u0022sf-dump-1419188776\u0022, {\u0022maxDepth\u0022:0})\u003C\/script\u003E\n","request_cookies":"\u003Cpre class=sf-dump id=sf-dump-502029798 data-indent-pad=\u0022  \u0022\u003E[]\n\u003C\/pre\u003E\u003Cscript\u003ESfdump(\u0022sf-dump-502029798\u0022, {\u0022maxDepth\u0022:0})\u003C\/script\u003E\n","response_headers":"\u003Cpre class=sf-dump id=sf-dump-1952419358 data-indent-pad=\u0022  \u0022\u003E\u003Cspan class=sf-dump-note\u003Earray:3\u003C\/span\u003E [\u003Csamp data-depth=1 class=sf-dump-expanded\u003E\n  \u0022\u003Cspan class=sf-dump-key\u003Econtent-type\u003C\/span\u003E\u0022 =\u003E \u003Cspan class=sf-dump-note\u003Earray:1\u003C\/span\u003E [\u003Csamp data-depth=2 class=sf-dump-compact\u003E\n    \u003Cspan class=sf-dump-index\u003E0\u003C\/span\u003E =\u003E \u0022\u003Cspan class=sf-dump-str title=\u002224 characters\u0022\u003Etext\/html; charset=utf-8\u003C\/span\u003E\u0022\n  \u003C\/samp\u003E]\n  \u0022\u003Cspan class=sf-dump-key\u003Ecache-control\u003C\/span\u003E\u0022 =\u003E \u003Cspan class=sf-dump-note\u003Earray:1\u003C\/span\u003E [\u003Csamp data-depth=2 class=sf-dump-compact\u003E\n    \u003Cspan class=sf-dump-index\u003E0\u003C\/span\u003E =\u003E \u0022\u003Cspan class=sf-dump-str title=\u002217 characters\u0022\u003Eno-cache, private\u003C\/span\u003E\u0022\n  \u003C\/samp\u003E]\n  \u0022\u003Cspan class=sf-dump-key\u003Edate\u003C\/span\u003E\u0022 =\u003E \u003Cspan class=sf-dump-note\u003Earray:1\u003C\/span\u003E [\u003Csamp data-depth=2 class=sf-dump-compact\u003E\n    \u003Cspan class=sf-dump-index\u003E0\u003C\/span\u003E =\u003E \u0022\u003Cspan class=sf-dump-str title=\u002229 characters\u0022\u003ESun, 08 Feb 2026 19:32:30 GMT\u003C\/span\u003E\u0022\n  \u003C\/samp\u003E]\n\u003C\/samp\u003E]\n\u003C\/pre\u003E\u003Cscript\u003ESfdump(\u0022sf-dump-1952419358\u0022, {\u0022maxDepth\u0022:0})\u003C\/script\u003E\n","session_attributes":"\u003Cpre class=sf-dump id=sf-dump-664252792 data-indent-pad=\u0022  \u0022\u003E\u003Cspan class=sf-dump-note\u003Earray:2\u003C\/span\u003E [\u003Csamp data-depth=1 class=sf-dump-expanded\u003E\n  \u0022\u003Cspan class=sf-dump-key\u003E_token\u003C\/span\u003E\u0022 =\u003E \u0022\u003Cspan class=sf-dump-str title=\u002240 characters\u0022\u003EY5DGynWgVy9SN7Bj6COjQb9SWPzAhK43S1Wiv3v8\u003C\/span\u003E\u0022\n  \u0022\u003Cspan class=sf-dump-key\u003Elocale\u003C\/span\u003E\u0022 =\u003E \u0022\u003Cspan class=sf-dump-str title=\u00222 characters\u0022\u003Eit\u003C\/span\u003E\u0022\n\u003C\/samp\u003E]\n\u003C\/pre\u003E\u003Cscript\u003ESfdump(\u0022sf-dump-664252792\u0022, {\u0022maxDepth\u0022:0})\u003C\/script\u003E\n"},"tooltip":{"status":"200 OK","full_url":"http:\/\/127.0.0.1:8000\/it","action_name":"home","controller_action":"Closure"},"badge":null}}, "01KGZBVHCWDJ07S32D02THRW9N");

</script>

</body>
</html>

## homepage-management-1.md

<!-- source: homepage-management-1.md -->

---
title: "homepage management 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage management 1"
issues: []
discussions: []
---

# Gestione della Homepage

## Indice
- [Struttura dei File](#struttura-dei-file)
- [Configurazione dei Contenuti](#configurazione-dei-contenuti)
- [Tipi di Blocchi Disponibili](#tipi-di-blocchi-disponibili)
- [Personalizzazione](#personalizzazione)

## Struttura dei File

La homepage è gestita attraverso due componenti principali:

1. **File di Configurazione JSON**:
   ```
   config/local/{locale}/database/content/pages/1.json
   ```
2. **Template Blade**:
   ```
   Themes/One/resources/views/pages/index.blade.php
   ```

## Configurazione dei Contenuti

Il file `1.json` contiene la definizione completa dei contenuti della homepage:

```json
{
    "id": "1",
    "title": {"it": "Promozione della salute orale per le gestanti"},
    "slug": "home",
    "content_blocks": {"it": [ /* Blocchi di contenuto */ ]}
}
```

## Tipi di Blocchi Disponibili

1. **Hero** (`type: "hero"`):
   - Sezione principale con immagine di sfondo
   - Titolo e sottotitolo
   - Call-to-action personalizzabile

2. **Paragraph** (`type: "paragraph"`):
   - Blocchi di testo semplice
   - Supporto per contenuti formattati

3. **Feature Sections** (`type: "feature_sections"`):
   - Sezioni con icone
   - Titoli e descrizioni
   - Layout personalizzabile

4. **Stats** (`type: "stats"`):
   - Visualizzazione di statistiche
   - Numeri e label personalizzabili

5. **CTA** (`type: "cta"`):
   - Call-to-action standalone
   - Pulsanti e link personalizzabili

## Personalizzazione

### Modificare i Contenuti

Per modificare i contenuti della homepage:

1. Aprire il file `1.json`
2. Modificare i blocchi esistenti o aggiungerne di nuovi
3. Rispettare la struttura JSON e i tipi di blocchi supportati

### Aggiungere Nuovi Tipi di Blocchi

Per aggiungere un nuovo tipo di blocco:

1. Creare il componente Blade corrispondente
2. Aggiungere la logica di rendering nel ThemeComposer o nel componente `Blocks`
3. Aggiungere il nuovo blocco nel file JSON

---

title: "homepage management 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage management 1"
issues: []
discussions: []
**Documentazione Correlata**

- [Documentazione principale della homepage](../../../../../docs/gestione-homepage.md)

## homepage-management_1.md

<!-- source: homepage-management_1.md -->

---
title: "homepage management 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage management 1"
issues: []
discussions: []
---

# Gestione della Homepage

## Indice
- [Struttura dei File](#struttura-dei-file)
- [Configurazione dei Contenuti](#configurazione-dei-contenuti)
- [Tipi di Blocchi Disponibili](#tipi-di-blocchi-disponibili)
- [Personalizzazione](#personalizzazione)

## Struttura dei File

La homepage è gestita attraverso due componenti principali:

1. **File di Configurazione JSON**:
   ```
   config/local/{locale}/database/content/pages/1.json
   ```
2. **Template Blade**:
   ```
   Themes/One/resources/views/pages/index.blade.php
   ```

## Configurazione dei Contenuti

Il file `1.json` contiene la definizione completa dei contenuti della homepage:

```json
{
    "id": "1",
    "title": {"it": "Promozione della salute orale per le gestanti"},
    "slug": "home",
    "content_blocks": {"it": [ /* Blocchi di contenuto */ ]}
}
```

## Tipi di Blocchi Disponibili

1. **Hero** (`type: "hero"`):
   - Sezione principale con immagine di sfondo
   - Titolo e sottotitolo
   - Call-to-action personalizzabile

2. **Paragraph** (`type: "paragraph"`):
   - Blocchi di testo semplice
   - Supporto per contenuti formattati

3. **Feature Sections** (`type: "feature_sections"`):
   - Sezioni con icone
   - Titoli e descrizioni
   - Layout personalizzabile

4. **Stats** (`type: "stats"`):
   - Visualizzazione di statistiche
   - Numeri e label personalizzabili

5. **CTA** (`type: "cta"`):
   - Call-to-action standalone
   - Pulsanti e link personalizzabili

## Personalizzazione

### Modificare i Contenuti

Per modificare i contenuti della homepage:

1. Aprire il file `1.json`
2. Modificare i blocchi esistenti o aggiungerne di nuovi
3. Rispettare la struttura JSON e i tipi di blocchi supportati

### Aggiungere Nuovi Tipi di Blocchi

Per aggiungere un nuovo tipo di blocco:

1. Creare il componente Blade corrispondente
2. Aggiungere la logica di rendering nel ThemeComposer o nel componente `Blocks`
3. Aggiungere il nuovo blocco nel file JSON

---

title: "homepage management 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage management 1"
issues: []
discussions: []
**Documentazione Correlata**

- [Documentazione principale della homepage](wiki/reference/raccolta-funzionalita-parte-c.md#gestione-homepage-b8de97e685)

## json-content-slug-uniqueness.md

<!-- source: json-content-slug-uniqueness.md -->

---
id: cms-json-content-slug-uniqueness
title: "Contenuti JSON: unicita' dello slug e nome canonico"
type: guide
status: active
created: 2026-10-13
qmd: "cms json content collision slug duplicato sushi page tests tenant override nome canonico"
---

# Contenuti JSON: unicita' dello slug e nome canonico

`Modules\Cms\Models\Page` (e `Section`) leggono i contenuti da file JSON tramite Sushi. Lo slug identifica il record.

## Regole
1. **Una pagina = un file per slug nella stessa cartella.** Due file con lo stesso `slug` nella stessa cartella producono
   `CMS content collision: matched 2 records for slug [...]` (HTTP 500).
2. **Tenant su modulo e' un override voluto**: lo stesso slug in `laravel/config/local/<tenant>/database/content/pages/` e in
   `laravel/Modules/<Modulo>/config/database/content/pages/` non e' un conflitto.
3. **Nome canonico delle pagine di test:** `tests.<slug>.json` con `"slug": "tests.<slug>"`. Mai `homepage.json` con slug `tests.homepage`.
4. Slug vuoto della pagina `/tests`: `tests.index`.

## Incidenti del 2026-10-13
`homepage.json` + `tests.homepage.json` e `risultati-ricerca.json` + `tests.risultati-ricerca.json` nella stessa cartella: due pagine in 500.
Risolti unificando sul nome canonico. Guardia automatica prevista in `laravel/Themes/Sixteen/docs/bmad/stories/2026-10-13-dcp-09-json-content-integrity-guard.story.md`.
Contratto del tema: `laravel/Themes/Sixteen/docs/layout-runtime-contract.md`.

## Sezioni con template alternativo (`tpl`)
`<x-section slug="header" tpl="design-comuni" />` cerca la vista `pub_theme::components.sections.<slug>.<tpl>` (default `v1`; il footer del sito usa `full`). Una sezione nuova = un file `sections/<slug>.json`
con `blocks.it/en[].data` e un template `sections/<slug>/<tpl>.blade.php` che unisce i `data` dei blocchi come fanno gli altri template. Usato da `layouts/design-comuni` del tema Sixteen (2026-10-13).

## page-title-and-description.md

<!-- source: page-title-and-description.md -->

# Titolo e descrizione delle pagine (`<title>`, meta description, Open Graph)

Ogni pagina pubblica ha un `<title>` e una meta description propri. Prima del 12/11/2026 tutte le pagine
avevano lo stesso titolo ("Laravel Pizza Meetups") e la descrizione predefinita del modulo
("Gestione meta tag e SEO del sito web"): male per i motori di ricerca, per le anteprime condivise e per chi
usa un lettore di schermo (il titolo è la prima cosa che legge).

## Da dove arrivano

In ordine di priorità:

| Fonte | Chi la usa | Come |
|---|---|---|
| Attributi `title` / `description` del layout | login, registrazione, pagine password, pagine di errore | `<x-layouts.app :title="..." :description="...">` (anche come slot `<x-slot name="title">`) |
| Modello mostrato dalla pagina | dettaglio evento, profilo | `title`/`description` del modello in `$data['item']` di `<x-page>`; il profilo imposta il nome in `[id].blade.php` |
| JSON della pagina CMS | home, eventi, chi siamo, contatti, privacy… | `title` tradotto del JSON; descrizione dal primo blocco con `description` o `subtitle` |
| Default del tenant | tutte le altre | `config/local/<tenant>/metatag.php` (`title`) e `config/local/<tenant>/lang/<lingua>/metatag.php` (`description`) |

Il titolo finale è `Pagina - Sito`; se il titolo della pagina contiene già il nome del sito (i JSON del CMS
lo fanno) resta com'è. La descrizione è tagliata a 160 caratteri.

## Come funziona

- `Modules\Cms\View\Components\Page` (`<x-page>`) chiama `GetPageMetaAction::remember()` mentre rende il
  contenuto: calcola titolo e descrizione e li mette negli **attributi della richiesta**
  (`cms.meta.title`, `cms.meta.description`).
- Blade rende lo slot di un componente **prima** del componente: quando il layout arriva a `<x-metatags>`, il
  contenuto è già stato reso e gli attributi ci sono.
- `Modules\Cms\View\Components\Metatags` legge, in ordine, gli attributi espliciti del layout, quelli della
  richiesta e il default del tenant, e passa `$title` e `$description` alla vista `cms::components.metatags`
  (che li usa per `<title>`, `description`, Open Graph e Twitter Card) e al JSON-LD.

Perché gli attributi della richiesta e non `MetatagData::concatTitle()`: `MetatagData` è un singleton
statico. Nei test (molte richieste nello stesso processo) e con worker di lunga durata il titolo di una
pagina resterebbe attaccato alla successiva. Per lo stesso motivo la descrizione predefinita è tradotta al
momento del rendering: il singleton viene spesso creato prima che il middleware imposti la lingua.

## Aggiungere una pagina

- Pagina CMS: basta il `title` tradotto nel JSON; per la descrizione, un `description` o `subtitle` nel primo
  blocco (di solito l'hero).
- Pagina Folio con layout proprio: `<x-layouts.app :title="__('...')">`.
- Pagina che mostra un modello senza `<x-page>`: nel `mount()` del componente Volt,
  `request()->attributes->set(GetPageMetaAction::TITLE, $nome)`.

## Privacy nel JSON-LD

`BuildPageSchemaAction` non mette più l'email nella `Person` del profilo pubblico: il JSON-LD è letto dai
crawler come il resto della pagina.

Test: `Modules/Meetup/tests/Feature/FrontOfficePrivacyAndSeoTest.php`.

## parcheggio/app/Filament/Resources/PageResource.fabri

<!-- source: parcheggio/app/Filament/Resources/PageResource.fabri -->

<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources;

use Filament\Forms\Components\Actions\Action as FormAction;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;
use Z3d0X\FilamentFabricator\Facades\FilamentFabricator;
use Z3d0X\FilamentFabricator\Forms\Components\PageBuilder;
use Z3d0X\FilamentFabricator\Models\Contracts\Page as PageContract;
use Z3d0X\FilamentFabricator\Resources\PageResource as ResourcesPageResource;

class PageResource extends \Modules\Xot\Filament\Resources\XotBaseResourcesPageResource
{
    public static function form(Form $form): Form
    {
        return $form
            ->columns(3)
            ->schema([
                Group::make()
                    ->schema([
                        Group::make()->schema(FilamentFabricator::getSchemaSlot('blocks.before')),

                        PageBuilder::make('blocks')
                            ->label(__('filament-fabricator::page-resource.labels.blocks')),

                        Group::make()->schema(FilamentFabricator::getSchemaSlot('blocks.after')),
                    ])
                    ->columnSpan(2),

                Group::make()
                    ->columnSpan(1)
                    ->schema([
                        Group::make()->schema(FilamentFabricator::getSchemaSlot('sidebar.before')),

                        Section::make()
                            ->schema([
                                Placeholder::make('page_url')
                                    ->visible(fn (?PageContract $record) => config('filament-fabricator.routing.enabled') && filled($record))
                                    ->content(fn (?PageContract $record) => FilamentFabricator::getPageUrlFromId($record?->id)),

                                TextInput::make('title')
                                    ->label(__('filament-fabricator::page-resource.labels.title'))
                                    /*
                                    ->afterStateUpdated(function (Get $get, Set $set, ?string $state, ?PageContract $record) {
                                        if (!$get('is_slug_changed_manually') && filled($state) && blank($record)) {
                                            $set('slug', Str::slug($state));
                                        }
                                    })
                                    ->debounce('500ms')
                                    */
                                    ->required(),

                                Hidden::make('is_slug_changed_manually')
                                    ->default(false)
                                    ->dehydrated(false),

                                TextInput::make('slug')
                                    ->label(__('filament-fabricator::page-resource.labels.slug'))
                                    ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule, Get $get) => $rule->where('parent_id', $get('parent_id')))
                                    ->afterStateUpdated(function (Set $set) {
                                        $set('is_slug_changed_manually', true);
                                    })
                                    ->rule(function ($state) {
                                        return function (string $attribute, $value, \Closure $fail) use ($state) {
                                            if ('/' !== $state && (Str::startsWith($value, '/') || Str::endsWith($value, '/'))) {
                                                $fail(__('filament-fabricator::page-resource.errors.slug_starts_or_ends_with_slash'));
                                            }
                                        };
                                    })
                                    ->required(),

                                Select::make('layout')
                                    ->label(__('filament-fabricator::page-resource.labels.layout'))
                                    ->options(FilamentFabricator::getLayouts())
                                    ->default('default')
                                    ->required(),

                                Select::make('parent_id')
                                    ->label(__('filament-fabricator::page-resource.labels.parent'))
                                    ->searchable()
                                    ->preload()
                                    ->reactive()
                                    ->suffixAction(
                                        fn ($get, $context) => FormAction::make($context.'-parent')
                                            ->icon('heroicon-o-arrow-top-right-on-square')
                                            ->url(fn () => PageResource::getUrl($context, ['record' => $get('parent_id')]))
                                            ->openUrlInNewTab()
                                            ->visible(fn () => filled($get('parent_id')))
                                    )
                                    ->relationship(
                                        'parent',
                                        'title',
                                        function (Builder $query, ?PageContract $record) {
                                            if (filled($record)) {
                                                $query->where('id', '!=', $record->id);
                                            }
                                        }
                                    ),
                            ]),

                        Group::make()->schema(FilamentFabricator::getSchemaSlot('sidebar.after')),
                    ]),
            ]);
    }
}

## raw/articles/.gitkeep

<!-- source: raw/articles/.gitkeep -->

---
module: theme
topic: .gitkeep
canonical: ../../../../../Themes/docs/shared-components/.gitkeep-Modules
---

See canonical documentation: ../../../../../Themes/docs/shared-components/.gitkeep-Modules

## stories/0025-head-sixteen-parity-closeout.story.md

<!-- source: stories/0025-head-sixteen-parity-closeout.story.md -->

---
title: "[STORY] Chiusura parita' head Sixteen: D-7, sweep H-5 e gate go-live"
type: story
module: Cms
status: planning
priority: high
created: 2026-11-11
updated: 2026-11-11
tags: [bmad, ecc, seo, head, laravel-head, theme-sixteen, parity, go-live-gate]
related:
  - "0024-head-sixteen-layout-migration.story.md"
  - "../seo-head-architecture.md"
  - "../../../../Themes/Sixteen/docs/stories/0028-front-office-production-readiness-audit.story.md"
issues: []
discussions: ["https://github.com/laraxot/theme_sixteen_fila5/discussions/93"]
---

# [STORY] Chiusura parita' head Sixteen: D-7, sweep H-5 e gate go-live

## Scopo

Chiudere la migrazione del `<head>` di Sixteen su `<x-cms::head>` (story madre
`0024-head-sixteen-layout-migration.story.md`): risolvere la regressione di parita' trovata dal diff a 128 URL,
eseguire lo sweep di parita' H-5 completo e riportare verdi i cancelli `LG-03`/`LG-04` del go-live gate.

## Perche' (il senso)

La testa scritta a mano emetteva canonical e hreflang **su ogni pagina**, incluse quelle `noindex`
(`x-layouts.seo-links`). Il componente Cms le emette solo sulle pagine indicizzabili: e' SEO-coerente
(`noindex` sconsiglia la canonicalizzazione) ma e' una **divergenza non coperta da nessuna decisione approvata**
e fa fallire `LG-03`/`LG-04` (DCP-166, 12 su 48). Finche' non si decide, il gate resta rosso per questa sola
ragione e la story madre non puo' chiudersi.

## Stato misurato (2026-11-11, vedi sezione «Diff di parita'» della story madre)

- 0 differenze su `status`, `description`, `og:title`, `<html lang>`, `<title>` delle pagine interne.
- Previsto e approvato: robots `index, follow, max-image-preview:large` sulle pubbliche (D-4); separatore `|` (D-2);
  home title con ordine invertito `Titolo | FixCity` (confermare in H-5).
- **Da decidere (D-7):** canonical autoreferenziale + hreflang anche su pagine `noindex`, oppure ridurre
  `LG-03`/`LG-04` alle sole pagine indicizzabili (decisione di prodotto da registrare in DCP-166).

## Piano

| Step | Cosa | Owner | Cancello |
|------|------|-------|----------|
| C-1 | PO decide D-7 (le due opzioni sono nella story madre) | PO/utente | decisione scritta qui e nella story madre |
| C-2 | Implementazione dell'esito in `Modules/Cms` (`Head::render`, al caso `GetHreflangAlternatesAction`) + Pest | Cms | test verdi; canonical/robots coerenti |
| C-3 | H-5: diff `<head>` DOM (non solo HTML) su URL × 4 lingue + 404, anonimo e loggato; screenshot 1440/375 chiaro/scuro | Sixteen | 0 differenze oltre a quelle deliberate |
| C-4 | `go-live-gate.py --skip-pest` (poi con Pest a macchina libera): `LG-03`/`LG-04` verdi o divergenza documentata | Sixteen | gate senza FAIL riconducibili alla head |
| C-5 | Aggiornare `status` delle due story e `document-shell.md`/`seo-head-architecture.md` se serve | Cms + Sixteen | documenti coerenti col codice |

## Non-obiettivi

- I FAIL di ambiente (`ENV-*`, `NET-01`, `REPO-02`) non sono di questa story: sono del deploy e del debito documenti.
- `F-07` (dettagli blog/eventi non tradotti senza `noindex`) resta una decisione di prodotto separata.

## Accettazione

- D-7 deciso e registrato; `LG-03`/`LG-04` non falliscono piu' per la head.
- Diff di parita' senza differenze non deliberate; screenshot senza regressione visiva.

## test-smtp-page.md

<!-- source: test-smtp-page.md -->

---
title: "test smtp page"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "test smtp page"
issues: []
discussions: []
---

# Test SMTP in il progetto

> Gli screenshot di questa pagina sono stati rimossi, e non vanno rifatti.
> Mostravano il form compilato con la configurazione in uso, password SMTP compresa:
> una cattura finita in tre repository pubblici ha esposto le credenziali di un account
> Mailtrap (base_quaeris_fila5#284). Da quella issue la password non entra più nello
> stato del form, ma una pagina che mostra host, porta e utente di un server di posta
> reale non è comunque qualcosa da pubblicare in un'immagine.

È possibile testare una qualsiasi configurazione SMTP tramite questa pagina di test.

Il sistema rileverà in automatico la configurazione di default — **tranne la password**,
che va digitata ogni volta — ma si potrà benissimo cambiarla in modo da provarne altre.

Inserite le varie impostazioni, si potrà verificare il funzionamento di una determinata configurazione email.

## Test via Tinker

In alternativa alla pagina di test, è possibile utilizzare Tinker per testare rapidamente la configurazione SMTP:

```php
Mail::raw('Test email content', function($message) {
    $message->to('destinatario@example.com')
            ->subject('Test Email via Tinker');
});
```

Per maggiori dettagli, consultare la guida completa: [Test Laravel SMTP Mail via Tinker](https://medium.com/@azishapidin/test-laravel-smtp-mail-via-tinker-cec59999214)

## Troubleshooting

### Problemi comuni

1. **Errore di connessione**: Verificare che le credenziali SMTP siano corrette e che il server sia raggiungibile.
2. **Errore di autenticazione**: Controllare username e password.
3. **Timeout**: Verificare che la porta SMTP non sia bloccata dal firewall.
4. **Errore SSL/TLS**: Assicurarsi che le impostazioni di crittografia siano corrette.

### Configurazione in .env

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=username@example.com
MAIL_PASSWORD=password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="il progetto"
```
MAIL_FROM_NAME="<main module>"
```
## Collegamenti tra versioni di test-smtp-page.md
* [test-smtp-page.md](laravel/modules/notify/project_docs/test-smtp-page.md)
* [test-smtp-page.md](laravel/modules/cms/project_docs/test-smtp-page.md)
