# wiki/08-varie-frammenti.md - wiki canonical Cms (BMAD + second brain)

79 sorgenti consolidate lossless 2026-12-29: contenuti integrali sotto heading con path originale; duplicati esatti sha256 citati senza ripetere il corpo. Backup bundle+tar fuori repo sul server Ploi.

## .gitignore

<!-- source: .gitignore -->


# Fonti locali già escluse dal versionamento
/wiki/reference/raccolta-locale.md

## _integration/links.md

<!-- source: _integration/links.md -->

---
title: "links"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "links"
issues: []
discussions: []
---

# links

<!-- Contenuto migrato da _docs/links.txt -->

//---- making documentation

https://github.com/42coders/document-templates

https://phpdox.net/getting-started.html

https://docusaurus.io/docs/installation

https://demos.themeselection.com/sneat-bootstrap-html-admin-template/documentation/laravel-introduction.html

https://github.com/FriendsOfPHP/Sami

https://larecipe.saleem.dev/docs/2.2/installation

https://docs.readthedocs.io/en/stable/tutorial/

https://www.atlantis-cms.com/docs

https://beyondco.de/docs/laravel-apidoc-generator/getting-started/documenting-your-api

https://scribe.knuckles.wtf/laravel/reference/html

mpociot/laravel-apidoc-generator

//---- competitors

https://docs.botble.com/

https://docs.getstisla.com/#/en/2.2.0/javascript/modal

https://infyom.com/open-source/

https://lavalite.org/docs/master/theme

https://filamentphp.com/

https://gohugo.io/

//--- bootstrap component
https://laravel-bootstrap-components.com/themes/liara/features

## algolia-docsearch-1.md

<!-- source: algolia-docsearch-1.md -->

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "algolia docsearch 1"
issues: []
discussions: []
title: Algolia DocSearch
description: Configure Algolia DocSearch with the Jigsaw docs starter template
extends: _layouts.documentation
section: content
---

# Algolia DocSearch {#algolia-docsearch}

This starter template includes support for [DocSearch](https://community.algolia.com/docsearch/), a documentation indexing and search tool provided by Algolia for free. To configure this tool, you’ll need to sign up with Algolia and set your API Key and index name in `config.php`. Algolia will then crawl your documentation regularly, and index all your content.

[Get your DocSearch credentials here.](https://community.algolia.com/docsearch/#join-docsearch-program)

```php
// config.php
return [
    'docsearchApiKey' => '',
    'docsearchIndexName' => '',
];
```

Once the `docsearchApiKey` and `docsearchIndexName` values are set in `config.php`, the search field at the top of the page is ready to use.

<img class="block m-auto" src="/assets/img/docsearch.png" alt="Screenshot of search results" />

To help Algolia index your pages correctly, it's good practice to add a unique `id` or `name` attribute to each heading tag (`<h1>`, `<h2>`, etc.). By doing so, a user will be taken directly to the appropriate section of the page when they click a search result.

---

## Adding Custom Styles {#algolia-adding-custom-styles}

If you'd like to customize the styling of the search results, Algolia exposes custom CSS classes that you can modify:

```css
/* Main dropdown wrapper */
.algolia-autocomplete .ds-dropdown-menu {
  width: 500px;
}

/* Main category (eg. Getting Started) */
.algolia-autocomplete .algolia-docsearch-suggestion--category-header {
  color: darkgray;
  border: 1px solid gray;
}

/* Category (eg. Downloads) */
.algolia-autocomplete .algolia-docsearch-suggestion--subcategory-column {
  color: gray;
}

/* Title (eg. Bootstrap CDN) */
.algolia-autocomplete .algolia-docsearch-suggestion--title {
  font-weight: bold;
  color: black;
}

/* Description description (eg. Bootstrap currently works...) */
.algolia-autocomplete .algolia-docsearch-suggestion--text {
  font-size: 0.8rem;
  color: gray;
}

/* Highlighted text */
.algolia-autocomplete .algolia-docsearch-suggestion--highlight {
  color: blue;
}
```

---

For more details, visit the [official Algolia DocSearch documentation.](https://community.algolia.com/docsearch/what-is-docsearch.html)

## Collegamenti tra versioni di algolia-docsearch.md
* [algolia-docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)

## algolia-docsearch_1.md

<!-- source: algolia-docsearch_1.md -->

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "algolia docsearch 1"
issues: []
discussions: []
title: Algolia DocSearch
description: Configure Algolia DocSearch with the Jigsaw docs starter template
extends: _layouts.documentation
section: content
---

# Algolia DocSearch {#algolia-docsearch}

This starter template includes support for [DocSearch](https://community.algolia.com/docsearch/), a documentation indexing and search tool provided by Algolia for free. To configure this tool, you’ll need to sign up with Algolia and set your API Key and index name in `config.php`. Algolia will then crawl your documentation regularly, and index all your content.

[Get your DocSearch credentials here.](https://community.algolia.com/docsearch/#join-docsearch-program)

```php
// config.php
return [
    'docsearchApiKey' => '',
    'docsearchIndexName' => '',
];
```

Once the `docsearchApiKey` and `docsearchIndexName` values are set in `config.php`, the search field at the top of the page is ready to use.

<img class="block m-auto" src="/assets/img/docsearch.png" alt="Screenshot of search results" />

To help Algolia index your pages correctly, it's good practice to add a unique `id` or `name` attribute to each heading tag (`<h1>`, `<h2>`, etc.). By doing so, a user will be taken directly to the appropriate section of the page when they click a search result.

---

## Adding Custom Styles {#algolia-adding-custom-styles}

If you'd like to customize the styling of the search results, Algolia exposes custom CSS classes that you can modify:

```css
/* Main dropdown wrapper */
.algolia-autocomplete .ds-dropdown-menu {
  width: 500px;
}

/* Main category (eg. Getting Started) */
.algolia-autocomplete .algolia-docsearch-suggestion--category-header {
  color: darkgray;
  border: 1px solid gray;
}

/* Category (eg. Downloads) */
.algolia-autocomplete .algolia-docsearch-suggestion--subcategory-column {
  color: gray;
}

/* Title (eg. Bootstrap CDN) */
.algolia-autocomplete .algolia-docsearch-suggestion--title {
  font-weight: bold;
  color: black;
}

/* Description description (eg. Bootstrap currently works...) */
.algolia-autocomplete .algolia-docsearch-suggestion--text {
  font-size: 0.8rem;
  color: gray;
}

/* Highlighted text */
.algolia-autocomplete .algolia-docsearch-suggestion--highlight {
  color: blue;
}
```

---

For more details, visit the [official Algolia DocSearch documentation.](https://community.algolia.com/docsearch/what-is-docsearch.html)
### Versione HEAD

## Collegamenti tra versioni di algolia-docsearch.md
* [algolia-docsearch.md](../../../Chart/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../Gdpr/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../Xot/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../UI/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../Cms/project_docs/algolia-docsearch.md)

### Versione Incoming

---
* [algolia-docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)

## analysis-religion-zen.md

<!-- source: analysis-religion-zen.md -->

---
title: "analysis religion zen"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "analysis religion zen"
issues: []
discussions: []
---

# Cms Module: Complete Analysis (Religion, Philosophy, Politics, Zen)

---

title: "analysis religion zen"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "analysis religion zen"
issues: []
discussions: []
## Analisi del modulo

Il modulo Cms è il cuore del content management del progetto Laraxot. Gestisce pagine, sezioni e blocchi di contenuto con un approccio headless: il CMS si occupa della struttura e dei dati, il tema della presentazione. Utilizza Filament per l'interfaccia admin, Folio per il routing front-end, e Volt per l'interattivita.

**Modelli principali**: Page, Section, PageContent, Block, Attachment, Menu, Conf
**Actions**: BuildPageSchemaAction, GetBlockQueryAction, GetViewThemeByViewAction, GetPageAction, ecc.
**Dipendenze**: Xot, UI, Tenant, Lang (tutte interne, zero pacchetti esterni)

---

## Religione

1. **Nessun dipendenza esterna** — Il Cms non richiede pacchetti Packagist. Tutto e costruito con classi interne e Filament nativo.
2. **Content is blocks** — Ogni contenuto e un array di blocchi, mai HTML inline nei dati.
3. **Separation of Concerns** — CMS gestisce struttura/dati, tema gestisce layout/CSS/JS.
4. **Schema-driven validation** — Ogni blocco definisce il proprio schema di validazione.
5. **JSON persistence** — I blocchi sono memorizzati come array JSON nel DB.
6. **Zero magic** — Niente nesting automatico, niente interpolazione segreta. Un blocco e un oggetto con type + data + view.
7. **Block registration via UI** — I blocchi sono scoperti dinamicamente dal modulo UI, non hardcoded nel CMS.
8. **XotBaseResource** — Mai estendere Filament direttamente.
9. **`declare(strict_types=1)`** — Obbligatorio.
10. **No Controllers FO** — Solo Filament + Folio + Volt.

---

## Filosofia

**"Content is blocks. Blocks are registered by UI. Cms orchestrates them."**

Il CMS non e un page builder visuale. E un sistema di composizione di contenuti basato su blocchi atomici. Ogni blocco ha:
- `type`: identificatore del tipo di blocco
- `data`: dati eterogenei (JSON)
- `view`: riferimento al componente Blade/Volt che lo renderizza
- `active`: flag di visibilita

La filosofia e **data-first**: i dati sono neutri, la presentazione e decisa dal tema. Questo permette:
- Cambiare tema senza toccare contenuto
- Cambiare implementazione blocco senza migrare dati
- Multi-tenancy con stesso modello CMS

---

## Politica

- **Nessun draft/publish nativo** — Tutti i record DB sono considerati live. Usa policy Filament per controllare chi puo editare.
- **Middleware a livello di pagina** — Non per singolo blocco.
- **Niente HTML nei dati** — Solo dati strutturati, mai markup.
- **Query resolution per data fetching** — Non per business logic.
- **Traduzioni via Spatie Translatable** — Un record, molte lingue, non duplicati.
- **Niente media library integrata** — URL immagini come stringhe, gestito dal tema.
- **Niente WYSIWYG** — Admin usa form strutturati Filament, non editor visuale.

---

## Scopo

Abilitare la gestione dei contenuti per il FixCity platform e per tutti i comuni del progetto Design Comuni. Risolve:
- Non hardcodare 50+ pagine comunali in Blade
- Permettere a non-sviluppatori di editare contenuti via Filament
- Separare CSS/layout (tema) da struttura contenuto (CMS)
- Routing per homepage, FAQ, pagine servizi senza controller statici

---

## Perché [perché]

**Perché non usare Fabricator?**
Fabricator e un page builder a blocchi per Filament che gestisce PageResource e routing front-end. Il Cms ha scelto di NON usarlo perche:
1. **Controllo totale** — Custom PageContentBuilder wrapper offre schema-driven validation per blocco
2. **Registrazione dinamica** — I blocchi sono scoperti via UI::GetAllBlocksAction, non registrati staticamente
3. **Persistenza JSON** — I blocchi vivono come array JSON, non come tabelle separate
4. **Separation of Concerns** — CMS non sa nulla del rendering; il tema decide come ogni blocco viene visualizzato
5. **Zero dipendenze esterne** — Nessun package di terze parti da mantenere/aggiornare
6. **Flessibilita** — Ogni blocco puo avere schema diverso, validazione propria, query resolution custom

**Perche non altri page builder?**
- Statamic: monolitico, non modulare Laravel
- WordPress/Gutenberg: UI-first, non data-first
- Strapi: servizio standalone, non embedded Laravel

---

## Zen

**"Semplicita sposata a potenza."**

Il CMS raggiunge lo zen attraverso:
1. **Single Source of Truth** — JSON (dev) o DB (prod). Niente dual-sync.
2. **Composability Without Constraint** — I blocchi sono oggetti. Nessun widget registry, nessuna validazione a livello DB.
3. **Separation of Concerns** — CMS struttura, tema bellezza. Mai mescolati.
4. **Reversibility** — JSON blocks leggibili/modificabili senza perdita di intento.
5. **Clarity** — Una pagina e una lista di blocchi + metadata. Niente magia.

**Lo zen si rompe quando**:
- I blocchi sono accoppiati ai view (type string + view reference = fragile)
- Middleware complessa cresce senza per-blocco guards
- Query resolution e usata per business logic invece che data fetching

---

## Competitors

| Competitor | Approccio | Differenza | Perche noi no |
|---|---|---|---|
| **z3d0x/filament-fabricator** | Block-based page builder skeleton con PageResource & frontend routing | Usa tabelle separate per blocchi, registro statico | Noi: JSON storage, dynamic block discovery via UI module |
| **statamic/laravel** | Flat-file CMS con field-driven forms | Monolitico, non modulare | Noi: modulare all'interno di Laravel |
| **oakmont/laravel-cms** | CMS generico Laravel | Piuttosto basico, poco estensibile | Noi: sistema a blocchi composabili |
| **orchid/platform** | Admin dashboard + CMS | Piuttosto un admin dashboard che CMS | Noi: focus puro su content management |
| **strapi** | Headless CMS standalone | Servizio separato, non embedded | Noi: embedded in Laravel, stesso deployment |
| **wordpress + gutenberg** | Block-based editing UI-first | UI-first vs data-first | Noi: data-first, piu prevedibile |
| **sanity.io** | Headless CMS cloud | Cloud service vs self-hosted | Noi: on-premise, privacy, controllo |
| **prismic** | Headless CMS con API | Sempre cloud-based | Noi: dati locali, nessun lock-in |
| **directus** | Headless CMS open source | Richiede DB separate + setup | Noi: usa stesso DB dell'app |
| **tina-cloud** | Git-based CMS | Git ops vs DB | Noi: DB per content editing workflow |
| **payload-cms** | Headless CMS Node.js | Tech stack diverso | Noi: Laravel-native |
| **keystone** | Headless CMS GraphQL | Node.js, diverso ecosistema | Noi: PHP/Laravel |
| **nova** | Admin UI Laravel (paid) | Ecessivamente opinionato | Noi: open source, Filament-based |

---

## Dove ispirarsi

| Ispirazione | Cosa prendere |
|---|---|
| **filament-fabricator** | Concetto di blocchi riutilizzabili, PageResource con routing, frontend rendering blocks |
| **statamic** | Philosophy: flat-file content, field-driven forms, tag syntax |
| **gutenberg (WP)** | Nested blocks concept (valutare per future versioni), block variation system |
| **sanity.io** | Schema-as-code, portable text model, API-first |
| **strapi** | Permission matrix (field-level, user-role), admin UX |
| **filament builder component** | Filament\Forms\Components\Builder come base per composizione blocchi |
| **spatie/laravel-translatable** | I18n approach per contenuti multilingua |
| **spatie/laravel-data** | DTOs per type-safe transfer objects (BlockData) |
| **laravel/folio** | Routing basato su filesystem per pagine front-end |
| **laravel/volt** | Single-file components per interactivity nei blocchi |
| **headless-cms pattern** | Separazione content/presentation, API-first approach |
| **atomic design** | Blocchi atomici (atomi/molecole/organismi) per composizione |
| **design-comuni** | Template comuni per comuni italiani, CMS come governance tool |

---

## Librerie da installare

### Gia incluse (interne)
- **Spatie Translatable** — I18n per campi modello
- **Spatie Data** — DTO type-safe (BlockData, ResolvePageData)
- **Spatie QueueableAction** — Per operazioni lunghe (import massivo)
- **Sushi** — In-memory models da closures (modello Conf virtuale)
- **Filament** — Admin panel per gestione Cms

### Consigliate da installare (mancanti)

**1. laravel/head — ALTA PRIORITA**
```bash
composer require laravel/head
```
**Perche**: Il CMS genera pagine HTML. laravel/head fornisce API fluente per gestire `<title>`, meta tags, Open Graph, canonical URLs, robots directives, structured data. Essenziale per:
- SEO per pagine comunali (municipio, servizi, contatti)
- Open Graph per condivisione social
- Canonical URLs per evitare duplicate content
- Robots meta per indicizzazione search engine

**Uso nel Cms**: In ogni blade template che renderizza una pagina, aggiungere:
```blade
@php
    Head::title($page->seo_title ?? $page->title);
    Head::description($page->seo_description);
    Head::canonical(route('page', ['container' => $page->container, 'slug' => $page->slug]));
    Head::og('title', $page->title);
    Head::og('description', $page->description);
    Head::og('type', 'article');
    Head::twitter('card', 'summary_large_image');
@endphp
```

**2. spatie/laravel-sitemap**
```bash
composer require spatie/laravel-sitemap
```
**Perche**: Generazione automatica sitemap XML per tutte le pagine CMS. Critico per SEO municipal sites.

**3. spatie/laravel-feed**
```bash
composer require spatie/laravel-feed
```
**Perche**: RSS feed per pagine di tipo news/eventi. Utile per comuni che pubblicano bandi, avvisi, news.

**4. spatie/laravel-medialibrary** (valutare)
```bash
composer require spatie/laravel-medialibrary
```
**Perche**: Gestione immagini/documenti allegati a pagine e blocchi. CDN proxying, resizing. Piu complesso del necessario per immagini statiche del tema, ma da valutare per blocchi content-driven.

**5. spatie/laravel-schemaless-attributes** (già in Xot, usare)
**Perche**: Per meta dati extra per pagina senza migrazione.

**6. spatie/laravel-searchable** (valutare)
```bash
composer require spatie/laravel-searchable
```
**Perche**: Full-text search across pages e sections. Alternativa a Scout/Meilisearch/Algolia per semplicita.

**7. meilisearch/meilisearch-php** o **algolia/algoliasearch-client-php**
```bash
composer require meilisearch/meilisearch-php
# oppure
composer require algolia/algoliasearch-client-php
```
**Perche**: Ricerca full-text performante su pagine CMS. Critico per siti comunali con molte pagine.

**8. laravel/scout** (se non gia presente)
```bash
composer require laravel/scout
```
**Perche**: Driver per Meilisearch/Algolia. Integrazione con Eloquent.

**9. livewire/flux** (già in Xot, usare)
**Perche**: Componenti UI per form Filament.

**10. filament/forms** (già in Xot, usare)
**Perche**: Builder component per schema blocchi.

### Da evitare (false amici)
- **TinyMCE/Markdown editor in Filament** — Non serve. Blocchi sono dati strutturati, non WYSIWYG.
- **WordPress Gutenberg approach** — Troppo complesso per uso headless. No nesting profondi.
- **Page builder visuale drag-and-drop** — Non necessario per municipal sites. Contenuto strutturato > libero.

---

## Future implementazioni

1. **Draft/Published States** — Aggiungere `status` column (draft, published, archived). Middleware filtra per published.
2. **Versioning** — Tabella `page_revisions` con snapshot JSON. Filament modal "View Changes" con diff.
3. **Scheduled Publishing** — Column `published_at` per publishing futuro.
4. **Rollback** — Version history enables revert.
5. **Block Revision History** — Tracciamento modifiche per singolo blocco.
6. **CDN Asset Pipeline** — Immagini blocchi su S3/Cloudinary. Resize via query params.
7. **Permission-Based Block Visibility** — Campo `visibility` (public, authenticated, role-based).
8. **A/B Testing Blocks** — Campo `variant_id`, `variant_percentage`. Traffic split hash-based.
9. **API Endpoints** — REST API per headless consumption (Filament API o Laravel API Resources).
10. **Full-Text Search** — Scout integration per cercare nelle pagine.
11. **Block Validation Schema** — JSON Schema validation per dati blocchi.
12. **Audit Trail UI** — Esporre created_by/updated_by in Filament.
13. **Media Library** — Media picker per blocchi con upload drag-and-drop.
14. **Nested Blocks** — Colonne > righe > blocchi. Valutare solo se serve.
15. **Block Templates** — Template predefiniti per tipi comuni di pagina.
16. **Multi-language blocks** — Traduzione a livello di blocco (non solo campo).
17. **Caching Strategy** — Cache per page rendering, invalidazione su edit.
18. **Preview Mode** — Anteprima prima di pubblicare.

---

## Cosa fare per renderlo perfetto

1. **Installare laravel/head** — Gestione meta tags per SEO. Senza questo, le pagine CMS non hanno title/meta corretti.
2. **Testare ogni tipo di blocco** — Pest tests per ogni blocco con vari configurazioni.
3. **PHPStan Level 10** su tutti i nuovi files.
4. **Coverage 85%+** con Pest per tutti i nuovi Action.
5. **Performance**: Profile block queries con DB::listen() nei test. Evitare N+1.
6. **SEO audit** — Verificare title, meta description, OG tags, canonical su tutte le pagine.
7. **Mobile-first** — Testare rendering blocchi su mobile.
8. **Accessibility** — Verificare WCAG 2.1 AA sui blocchi (alt immagini, heading hierarchy).
9. **Speed** — Lazy-load immagini, minimificare CSS/JS blocchi.
10. **Cache** — Implementare cache per page rendering (5-10 min TTL).
11. **Documentazione API** — Se si espone API headless, documentare con OpenAPI/Swagger.
12. **Tests end-to-end** — Folio render completo con pagina + blocchi + tema.

---

## Consigli, dubbi, perplessità

- **Nesting blocks**: Gutenberg usa nesting profondo (columns > rows > blocks). Noi usiamo array piatto. Da valutare se nesting e necessario per qualche use case (es. hero con colonne).
- **laravel/head integration**: Come si integra con Folio routing? Head tags sono per pagina, non per blocco. Serve un modo per impostare head a livello di pagina.
- **Block data validation**: Attualmente nessuna validazione schema per blocchi. Se un blocco ha `data: { heading: 123 }` (numero invece di stringa), non viene bloccato. Da aggiungere validazione.
- **SEO per pagine comunali**: Ogni comune ha SEO diverso. Come gestire title/meta per ogni comune? Current approach: template + variabili. Da migliorare con laravel/head.
- **Performance su molte pagine**: Se un comune ha 100+ pagine, il menu di navigazione diventa lento. Da implementare caching.
- **Multi-tenant**: Ogni tenant ha le proprie pagine? Current approach: sì, ma da verificare con test.
- **Versioning**: Quanto storage occupa una versione? Se le pagine hanno molti blocchi, le versioni possono diventare grandi.
- **Backup**: Come backup delle pagine? Esportazione JSON? Database backup standard?
- **Content staging**: Ambienti dev/staging/prod con pagine diverse. Come sincronizzare?
- **Editorial workflow**: Chi puo editare cosa? Workflow di approvazione?

---

## Best practices

1. **Nome slug consistente**: kebab-case, namespace `container.slug`. Es: `comuni.homepage`, `comuni.faq`, `events.detail`.
2. **Dati immutabili nei blocchi**: Preferisci `query` a copie statiche. Se un evento cambia data, fetch live.
3. **Schema block piccolo**: Una responsabilita per blocco. Hero blocco: heading, subheading, image, CTA. Non una pagina intera.
4. **Traduci a livello campo, non blocco**: Spatie Translatable gestisce i18n. Non duplicare blocchi per lingua.
5. **Volt per blocchi interattivi**: Se blocco ha stato (filtri, paginazione), usa Volt. Blade per rendering statico.
6. **Filament repeaters per array blocchi**: Admin crea 10 blocchi in un form; Filament serializza a JSON automaticamente.
7. **Test block resolution con factories**: Pest tests per pagine con vari configurazioni blocchi.
8. **Profile block queries**: DB::listen() nei test per evitare N+1.
9. **Versiona schema blocco**: Se cambi struttura dati blocco, documenta migrazione.
10. **Middleware con parsimonia**: Guarda pagine con auth, non singoli blocchi.
11. **Niente HTML in block data**: Solo dati strutturati. Markup nei componenti Blade/Volt.
12. **Niente logica in block data**: Query per data fetching, non business logic.
13. **Non duplicare contenuto tra lingue**: Un record, molte lingue via Spatie Translatable.
14. **Non hardcodare tipi blocco nel controller**: Delega a BlockData->view e dispatch Blade/Volt.
15. **Non mixare CMS content con theme variables**: CSS class nel contesto Blade, non nei dati.

---

## Bad practices

1. **Memorizzare logica in block data** ❌
   ```json
   { "type": "filter", "data": { "query_builder_code": "...PHP..." } }
   ```
   ✅ `{ "type": "filter", "data": { "query": { "model": "Event", "method": "upcoming" } } }`

2. **Duplicare contenuto tra lingue nel DB** ❌
   Creare record Page separati per lingua.
   ✅ Spatie Translatable JSON columns (un record, molte lingue).

3. **Hardcodare tipi blocco nel controller** ❌
   `if ($block['type'] === 'hero') { ... }`
   ✅ Delegare a `BlockData->view` e dispatch Blade/Volt.

4. **Memorizzare HTML in block data** ❌
   `{ "data": { "content": "<p>Escaped HTML...</p>" } }`
   ✅ `{ "data": { "content": "Plain text o Markdown", "view": "..." } }`

5. **Ignorare N+1 queries in block resolution** ❌
   `foreach ($blocks as $block) { $block->query(); }` (10 queries per pagina)
   ✅ Batch-load via eager loading o single query con limit.

6. **Mixare CMS content con theme variables** ❌
   Passare `$tailwind_classes` da block data a Blade.
   ✅ CSS classes in contesto Blade/componente, non nei dati.

7. **Creare "god blocks" che fanno tutto** ❌
   Un singolo blocco tipo per hero, features, testimonials.
   ✅ Un blocco per tipo UI pattern.

8. **Non validare block data nelle factories** ❌
   Creare factory records con `view` reference invalidi.
   ✅ Assert view esiste in factory e tests.

9. **Nesting profondo senza ragione** ❌
   Colonne > righe > blocchi > coloni > ...
   ✅ Array piatto. Aggiungere nesting solo se clear use case.

10. **Per-block middleware** ❌
    ```json
    { "type": "...", "middleware": ["verified"] }
    ```
    ✅ Gate a livello di pagina, non blocco.

---

## False friends

- **Fabricator e Cms**: Fabricator e un page builder a blocchi con tabelle separate. Cms usa JSON storage e discovery dinamico. Non sono intercambiabili.
- **Page e Section**: Page ha routing, Section no. Page e la pagina stessa, Section e un contenitore riutilizzabile.
- **Block e Widget**: Block e contenuto (data + view), Widget e UI component (interattivita). Non confonderli.
- **JSON storage e SQL storage**: Fabricator usa SQL per blocchi (tabelle separate). Noi usiamo JSON column. Trade-off: flessibilita vs query flexibility.
- **Static content e Dynamic content**: Block con `query` e per data fetching, non per business logic. Non confondere con blocchi statici.
- **Headless CMS e Traditional CMS**: Headless (noi) separa content da presentation. Traditional (WP) li mescola. Non usare approach WP in Cms.
- **Gutenberg e Noi**: Gutenberg ha nesting profondo e UI drag-drop. Noi abbiamo array piatto e form Filament. Non replicare Gutenberg.
- **WYSIWYG e Structured content**: WYSIWYG (TinyMCE) e per markup libero. Noi e per contenuto strutturato. Non usare WYSIWYG nei blocchi.
- **Spatie Translatable e Translation files**: Translatable e per campi DB, lang files sono per UI strings. Non confonderli.
- **Filament Builder e Custom Builder**: Filament Builder e generico. Il nostro PageContentBuilder e specifico per CMS. Non usare Builder direttamente.

---

## Come usare il modulo

### Step 1: Creare una pagina via Filament
1. Naviga in **Admin > CMS > Pages**
2. Click **Create Page**
3. Compila:
   - **Title** (translatable): "Richieste di Intervento"
   - **Slug**: `comuni.richieste`
   - **Description**: "Segnalate le problematiche della citta"
   - **Middleware** (JSON array): `["auth", "verified"]` (opzionale)
4. **Content Blocks** (repeater):
   - Add block 1: Type = `hero`, View = `pub_theme::components.blocks.hero`, Data = `{ "heading": "...", "subheading": "..." }`
   - Add block 2: Type = `cta`, View = `pub_theme::components.blocks.cta`, Data = `{ "text": "Inizia", "url": "/report" }`
5. **Sidebar Blocks** (repeater): (opzionale, stessa struttura)
6. **Footer Blocks** (repeater): (opzionale, stessa struttura)
7. Click **Save**

### Step 2: Creare un Block Component nel tema
In `Themes/Sixteen/resources/views/components/blocks/hero.blade.php`:
```blade
@props(['block'])
<section class="bg-gradient-to-r from-blue-600 to-blue-800 py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold text-white mb-4">
            {{ $block->data['heading'] ?? '' }}
        </h1>
        <p class="text-xl text-blue-100 mb-8">
            {{ $block->data['subheading'] ?? '' }}
        </p>
        @if(isset($block->data['cta']))
            <a href="{{ $block->data['cta']['url'] }}" class="btn btn-primary">
                {{ $block->data['cta']['text'] }}
            </a>
        @endif
    </div>
</section>
```

### Step 3: Renderizzare la pagina in Folio template
In `Themes/Sixteen/resources/views/pages/[container]/[slug].blade.php`:
```blade
<?php use function Laravel\Folio\{name, middleware};
use Modules\Cms\Actions\GetPageAction;
name('page');
middleware(\Modules\Cms\Http\Middleware\PageSlugMiddleware::class);
@endphp
<x-layouts.app>
    @php
        $page = app(GetPageAction::class)->execute(request()->route('container'), request()->route('slug'));
    @endphp
    @if ($page->renderMode === 'cms')
        <x-cms::page :slug="$page->pageSlug" />
    @else
        <!-- Handle model rendering -->
    @endif
</x-layouts.app>
```

### Step 4: Test rendering
Visita `/it/comuni/richieste` nel browser. Middleware guards applicati, blocchi risolti, tema renderizzato.

---

## Come installarlo

### Prerequisiti
- Laravel 13+ con struttura modulare Laraxot
- Filament 5+ installato
- Migrazioni DB eseguite
- Spatie packages gia installati (Translatable, Data)

### Installation Steps
```bash
# Il modulo e gia nel monorepo
# Non richiede installazione aggiuntiva

# Pubblicare config (se necessario)
php artisan vendor:publish --tag=cms-config

# Run migrations
php artisan migrate

# Publish Filament resources (auto-registered via service provider)
# Se non auto-registrato, aggiungere a config Filament:
# 'resources' => [Modules\Cms\Filament\Resources\PageResource::class, ...]

# Seed sample data (opzionale)
php artisan db:seed --class=Modules\\Cms\\Database\\Seeders\\CmsSeeder

# Create theme o usa esistente
# Assicurati che block components esistano in theme views
# Es: Themes/Sixteen/resources/views/components/blocks/hero.blade.php

# Set up Folio routes
# Crea Folio page template: Themes/Sixteen/resources/views/pages/[container]/[slug].blade.php
# Usa middleware: PageSlugMiddleware

# Test
php artisan tinker
>>> $page = \Modules\Cms\Models\Page::first();
>>> $page->getBlocks(); # Should return BlockData instances
```

### Configurazione
- **Multi-tenancy**: Se usi tenant, seed per-tenant pages in seeder o migrate con `--tenant` flag
- **Locales**: Configura primary language in `config('xot.primary_lang')` (default: 'it')
- **Asset URLs**: Aggiorna block view paths per matching struttura tema

---

## Meta

- **Generated**: 2026-09-06
- **Verified Against**: laravel/Modules/Cms/ full codebase review
- **Error Correction**: Aggiunto fabricator come competitor con confronto, laravel/head come pacchetto consigliato
- **Author**: Visionary analysis (corrected)

## best-practices.md

<!-- source: best-practices.md -->

---
title: "best practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "best practices"
issues: []
discussions: []
---

# Best Practices – Cms

## Principi DRY/KISS
- **DRY**: Centralizza parsing pagine in `CmsService`. Usa cache per output renderizzato.
- **KISS**: Mantieni template semplici; evita logica complessa nelle view.
- **Clean Code**: Segui struttura `Model -> Repository -> Controller`.

## Componenti
- Usa `PageRepository` per query ricorrenti.
- Usa `BlockRenderer` per componenti modulari.

## Test
- Testa endpoint CMS con snapshot testing.
- Copri edge case per permessi pagina (draft vs published).

## Documentazione
- Aggiorna `docs/index.md` con nuovi blocchi disponibili.
- Documenta flusso approvazione contenuti.

## BEST_PRACTICES.md

<!-- source: BEST_PRACTICES.md -->

---
title: "BEST PRACTICES"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "BEST PRACTICES"
issues: []
discussions: []
---

# Best Practices – Cms

## Principi DRY/KISS
- **DRY**: Centralizza parsing pagine in `CmsService`. Usa cache per output renderizzato.
- **KISS**: Mantieni template semplici; evita logica complessa nelle view.
- **Clean Code**: Segui struttura `Model -> Repository -> Controller`.

## Componenti
- Usa `PageRepository` per query ricorrenti.
- Usa `BlockRenderer` per componenti modulari.

## Test
- Testa endpoint CMS con snapshot testing.
- Copri edge case per permessi pagina (draft vs published).

## Documentazione
- Aggiorna `docs/index.md` con nuovi blocchi disponibili.
- Documenta flusso approvazione contenuti.

## bottlenecks.md

<!-- source: bottlenecks.md -->

---
title: "bottlenecks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bottlenecks"
issues: []
discussions: []
---

# Colli di Bottiglia e Soluzioni - Modulo Cms

## Panoramica
Questo documento identifica i principali colli di bottiglia nel modulo Cms e fornisce soluzioni dettagliate passo per passo per risolverli.

## 1. Rendering Inefficiente dei Template

### Problema
Il modulo Cms esegue il rendering completo dei template per ogni richiesta, inclusi componenti e sezioni che potrebbero essere cachati.

### Impatto
- Tempi di risposta elevati per pagine complesse
- Utilizzo eccessivo di CPU per il rendering
- Esperienze utente inconsistenti con tempi di caricamento variabili

### Soluzione Passo-Passo

1. **Implementare Fragment Caching**

```php
// Crea un nuovo helper per il caching dei frammenti
namespace Modules\Cms\Helpers;

use Illuminate\Support\Facades\Cache;

class FragmentCache
{
    public static function remember(string $key, int $ttl, callable $callback)
    {
        if (config('app.debug') && request()->has('no-cache')) {
            return $callback();
        }

        return Cache::remember("fragment_{$key}", $ttl, $callback);
    }
}
```

2. **Creare una Blade Directive per il Fragment Caching**

```php
// In CmsServiceProvider.php
use Illuminate\Support\Facades\Blade;
use Modules\Cms\Helpers\FragmentCache;

public function boot()
{
    // ...
    Blade::directive('cache', function ($expression) {
        return "<?php if (! function_exists('cacheFragmentStart')) { function cacheFragmentStart(\$key, \$ttl) { \$__cache_key = \$key; \$__cache_ttl = \$ttl; ob_start(); } } ?>";
    });

    Blade::directive('endcache', function () {
        return "<?php if (! function_exists('cacheFragmentEnd')) { function cacheFragmentEnd() { \$content = ob_get_clean(); echo FragmentCache::remember(\$__cache_key, \$__cache_ttl, function() use (\$content) { return \$content; }); } } cacheFragmentEnd(); ?>";
    });
}
```

3. **Utilizzare il Fragment Caching nei Template**

```blade
{{-- In resources/views/components/navigation.blade.php --}}
@cache('navigation_'.app()->getLocale(), 3600)
    <nav>
        {{-- Contenuto complesso della navigazione --}}
        @foreach($menuItems as $item)
            <a href="{{ $item->url }}">{{ $item->title }}</a>
        @endforeach
    </nav>
@endcache

{{-- In resources/views/components/footer.blade.php --}}
@cache('footer_'.app()->getLocale(), 3600)
    <footer>
        {{-- Contenuto complesso del footer --}}
    </footer>
@endcache
```

4. **Implementare Invalidazione Selettiva della Cache**

```php
// In Modules\Cms\Models\MenuItem.php
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected static function boot()
    {
        parent::boot();

        static::saved(function () {
            // Invalida solo la cache della navigazione quando un elemento del menu cambia
            Cache::forget('fragment_navigation_'.app()->getLocale());
        });

        static::deleted(function () {
            Cache::forget('fragment_navigation_'.app()->getLocale());
        });
    }
}
```

5. **Aggiungere Supporto per Versioning della Cache**

```php
// Modifica FragmentCache.php
public static function remember(string $key, int $ttl, callable $callback)
{
    $versionKey = "version_{$key}";
    $version = Cache::get($versionKey, 1);

    $cacheKey = "fragment_{$key}_v{$version}";

    if (config('app.debug') && request()->has('no-cache')) {
        return $callback();
    }

    return Cache::remember($cacheKey, $ttl, $callback);
}

public static function invalidate(string $key)
{
    $versionKey = "version_{$key}";
    $version = Cache::get($versionKey, 1);

    // Incrementa la versione invece di eliminare la cache
    Cache::forever($versionKey, $version + 1);
}
```

6. **Misurare i Miglioramenti**

```php
// Crea un middleware per misurare il tempo di rendering
namespace Modules\Cms\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;

class MeasureRenderTime
{
    public function handle($request, Closure $next)
    {
        $start = microtime(true);

        $response = $next($request);

        $time = microtime(true) - $start;

        if ($request->has('debug-time')) {
            $response->setContent($response->getContent() . "<!-- Render time: {$time}s -->");
        }

        Log::info("Render time for {$request->path()}: {$time}s");

        return $response;
    }
}
```

## 2. Query Inefficienti per Contenuti Multilingua

### Problema
Il modulo Cms esegue query inefficienti per recuperare contenuti multilingua, spesso con join multipli o query separate per ogni lingua.

### Impatto
- Performance degradate per siti multilingua
- Carico eccessivo sul database
- Scalabilità limitata con l'aumento dei contenuti

### Soluzione Passo-Passo

1. **Implementare JSON Columns per Traduzioni**

```php
// Modifica della migrazione
Schema::create('contents', function (Blueprint $table) {
    $table->id();
    $table->string('type');
    $table->json('title');
    $table->json('slug');
    $table->json('content');
    $table->boolean('published')->default(false);
    $table->timestamps();

    // Indice per ricerche efficienti
    $table->index('type');
    $table->index('published');
});
```

2. **Creare un Trait per Gestire le Traduzioni**

```php
// In Modules\Cms\Traits\HasTranslations.php
namespace Modules\Cms\Traits;

trait HasTranslations
{
    public function getTranslation($key, $locale = null, $fallback = true)
    {
        $locale = $locale ?: app()->getLocale();

        $value = $this->getAttributeValue($key);

        if (!is_array($value) && !is_object($value)) {
            return $value;
        }

        $value = (array) $value;

        if (isset($value[$locale])) {
            return $value[$locale];
        }

        if ($fallback && config('app.fallback_locale')) {
            return $value[config('app.fallback_locale')] ?? null;
        }

        return null;
    }

    public function setTranslation($key, $locale, $value)
    {
        $translations = $this->getAttributeValue($key) ?: [];

        if (!is_array($translations) && !is_object($translations)) {
            $translations = [];
        }

        $translations = (array) $translations;
        $translations[$locale] = $value;

        $this->attributes[$key] = json_encode($translations);

        return $this;
    }
}
```

3. **Implementare il Trait nei Modelli**

```php
// In Modules\Cms\Models\Content.php
namespace Modules\Cms\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Cms\Traits\HasTranslations;

class Content extends Model
{
    use HasTranslations;

    protected $casts = [
        'title' => 'array',
        'slug' => 'array',
        'content' => 'array',
    ];

    protected $fillable = [
        'type', 'title', 'slug', 'content', 'published'
    ];

    public function getTitleAttribute($value)
    {
        return json_decode($value, true);
    }

    public function getSlugAttribute($value)
    {
        return json_decode($value, true);
    }

    public function getContentAttribute($value)
    {
        return json_decode($value, true);
    }
}
```

4. **Ottimizzare le Query per Ricerche Multilingua**

```php
// Crea un nuovo scope per ricerche efficienti
// In Modules\Cms\Models\Content.php

public function scopeWhereTranslationLike($query, $key, $value, $locale = null)
{
    $locale = $locale ?: app()->getLocale();

    return $query->where(function ($q) use ($key, $value, $locale) {
        // Cerca nella lingua corrente
        $q->whereRaw("JSON_EXTRACT({$key}, '$.{$locale}') LIKE ?", ["%{$value}%"]);

        // Se non trova nella lingua corrente, cerca nella lingua di fallback
        if ($locale !== config('app.fallback_locale')) {
            $q->orWhereRaw("JSON_EXTRACT({$key}, '$.".config('app.fallback_locale')."') LIKE ?", ["%{$value}%"]);
        }
    });
}
```

5. **Creare Indici per JSON Columns**

```php
// Aggiungi alla migrazione
$table->rawIndex("(json_extract(title, '$.it'))", 'contents_title_it_index');
$table->rawIndex("(json_extract(title, '$.en'))", 'contents_title_en_index');
$table->rawIndex("(json_extract(slug, '$.it'))", 'contents_slug_it_index');
$table->rawIndex("(json_extract(slug, '$.en'))", 'contents_slug_en_index');
```

6. **Implementare un Repository Ottimizzato**

```php
// In Modules\Cms\Repositories\ContentRepository.php
namespace Modules\Cms\Repositories;

use Modules\Cms\Models\Content;

class ContentRepository
{
    public function findBySlug($slug, $type = null, $locale = null)
    {
        $locale = $locale ?: app()->getLocale();

        $query = Content::where('published', true);

        if ($type) {
            $query->where('type', $type);
        }

        // Utilizza JSON_EXTRACT per query efficiente
        return $query->whereRaw("JSON_EXTRACT(slug, '$.{$locale}') = ?", [$slug])
            ->orWhereRaw("JSON_EXTRACT(slug, '$.".config('app.fallback_locale')."') = ?", [$slug])
            ->first();
    }

    public function search($term, $type = null, $locale = null)
    {
        $locale = $locale ?: app()->getLocale();

        $query = Content::where('published', true);

        if ($type) {
            $query->where('type', $type);
        }

        return $query->where(function ($q) use ($term, $locale) {
            $q->whereTranslationLike('title', $term, $locale)
              ->orWhereTranslationLike('content', $term, $locale);
        })->paginate(15);
    }
}
```

## 3. Caricamento Lento di Media e Assets

### Problema
Il modulo Cms carica tutti i media e gli assets in modo sincrono, causando tempi di caricamento pagina elevati.

### Impatto
- Tempi di caricamento pagina elevati
- First Contentful Paint (FCP) ritardato
- Esperienze utente degradate su connessioni lente

### Soluzione Passo-Passo

1. **Implementare Lazy Loading per Immagini**

```html
<!-- Prima -->
<img src="/storage/media/large-image.jpg" alt="Description">

<!-- Dopo -->
<img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 3 2'%3E%3C/svg%3E"
     data-src="/storage/media/large-image.jpg"
     alt="Description"
     class="lazyload">
```

2. **Creare un Helper per Generare Tag Immagine Ottimizzati**

```php
// In Modules\Cms\Helpers\MediaHelper.php
namespace Modules\Cms\Helpers;

class MediaHelper
{
    public static function image($path, $alt = '', $options = [])
    {
        $lazy = $options['lazy'] ?? true;
        $class = $options['class'] ?? '';
        $width = $options['width'] ?? null;
        $height = $options['height'] ?? null;

        $class .= $lazy ? ' lazyload' : '';

        $attributes = '';
        if ($width) $attributes .= " width=\"{$width}\"";
        if ($height) $attributes .= " height=\"{$height}\"";

        if ($lazy) {
            return "<img src=\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 3 2'%3E%3C/svg%3E\" data-src=\"{$path}\" alt=\"{$alt}\" class=\"{$class}\"{$attributes}>";
        }

        return "<img src=\"{$path}\" alt=\"{$alt}\" class=\"{$class}\"{$attributes}>";
    }
}
```

3. **Creare una Blade Directive per Immagini Ottimizzate**

```php
// In CmsServiceProvider.php
use Illuminate\Support\Facades\Blade;
use Modules\Cms\Helpers\MediaHelper;

public function boot()
{
    // ...
    Blade::directive('image', function ($expression) {
        return "<?php echo MediaHelper::image({$expression}); ?>";
    });
}
```

4. **Implementare Generazione di Srcset per Immagini Responsive**

```php
// Estendi MediaHelper.php
public static function responsiveImage($path, $alt = '', $options = [])
{
    $lazy = $options['lazy'] ?? true;
    $class = $options['class'] ?? '';
    $sizes = $options['sizes'] ?? '100vw';

    $class .= $lazy ? ' lazyload' : '';

    // Genera varianti dell'immagine
    $srcset = self::generateSrcset($path);

    if ($lazy) {
        return "<img src=\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 3 2'%3E%3C/svg%3E\" data-srcset=\"{$srcset}\" data-sizes=\"{$sizes}\" data-src=\"{$path}\" alt=\"{$alt}\" class=\"{$class}\">";
    }

    return "<img src=\"{$path}\" srcset=\"{$srcset}\" sizes=\"{$sizes}\" alt=\"{$alt}\" class=\"{$class}\">";
}

protected static function generateSrcset($path)
{
    $widths = [320, 640, 960, 1280, 1920];
    $srcset = [];

    foreach ($widths as $width) {
        $resizedPath = self::getResizedImagePath($path, $width);
        $srcset[] = "{$resizedPath} {$width}w";
    }

    return implode(', ', $srcset);
}

protected static function getResizedImagePath($path, $width)
{
    // Logica per generare o recuperare l'immagine ridimensionata
    // Esempio: /storage/media/image.jpg -> /storage/media/image-320w.jpg
    $pathInfo = pathinfo($path);
    return "{$pathInfo['dirname']}/{$pathInfo['filename']}-{$width}w.{$pathInfo['extension']}";
}
```

5. **Aggiungere Script per Lazy Loading**

```html
<!-- In layouts/app.blade.php -->
<script src="https://cdn.jsdelivr.net/npm/lazysizes@5.3.2/lazysizes.min.js" async></script>
```

6. **Implementare Preloading per Risorse Critiche**

```php
// Crea un helper per gestire il preloading
namespace Modules\Cms\Helpers;

class PreloadHelper
{
    protected static $preloads = [];

    public static function add($url, $as = 'image', $media = null)
    {
        self::$preloads[] = [
            'url' => $url,
            'as' => $as,
            'media' => $media,
        ];
    }

    public static function render()
    {
        $html = '';

        foreach (self::$preloads as $preload) {
            $media = $preload['media'] ? " media=\"{$preload['media']}\"" : '';
            $html .= "<link rel=\"preload\" href=\"{$preload['url']}\" as=\"{$preload['as']}\"{$media}>\n";
        }

        return $html;
    }
}
```

7. **Utilizzare il Preloading nel Layout**

```blade
{{-- In layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {!! PreloadHelper::render() !!}

    {{-- Altri meta tag e CSS --}}
</head>
<body>
    {{-- Contenuto della pagina --}}
</body>
</html>
```

## 4. Gestione Inefficiente delle Revisioni dei Contenuti

### Problema
Il modulo Cms memorizza tutte le revisioni dei contenuti nella stessa tabella dei contenuti principali, causando un aumento delle dimensioni della tabella e query più lente.

### Impatto
- Performance degradate con l'aumentare dei contenuti
- Backup e manutenzione database più complessi
- Query più lente per i contenuti attuali

### Soluzione Passo-Passo

1. **Separare le Tabelle per Contenuti e Revisioni**

```php
// Crea una nuova migrazione
php artisan make:migration create_content_revisions_table

// Implementazione
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContentRevisionsTable extends Migration
{
    public function up()
    {
        Schema::create('content_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_id')->constrained()->onDelete('cascade');
            $table->string('type');
            $table->json('title');
            $table->json('slug');
            $table->json('content');
            $table->unsignedInteger('version');
            $table->string('created_by');
            $table->text('change_summary')->nullable();
            $table->timestamps();

            // Indici per query efficienti
            $table->index(['content_id', 'version']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('content_revisions');
    }
}
```

2. **Creare un Modello per le Revisioni**

```php
// In Modules\Cms\Models\ContentRevision.php
namespace Modules\Cms\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Cms\Traits\HasTranslations;

class ContentRevision extends Model
{
    use HasTranslations;

    protected $casts = [
        'title' => 'array',
        'slug' => 'array',
        'content' => 'array',
    ];

    protected $fillable = [
        'content_id', 'type', 'title', 'slug', 'content', 'version', 'created_by', 'change_summary'
    ];

    public function content()
    {
        return $this->belongsTo(Content::class);
    }
}
```

3. **Aggiungere Relazione nel Modello Content**

```php
// In Modules\Cms\Models\Content.php
public function revisions()
{
    return $this->hasMany(ContentRevision::class)->orderBy('version', 'desc');
}

public function latestRevision()
{
    return $this->hasOne(ContentRevision::class)->latest('version');
}
```

4. **Implementare un Observer per Gestire le Revisioni**

```php
// In Modules\Cms\Observers\ContentObserver.php
namespace Modules\Cms\Observers;

use Modules\Cms\Models\Content;
use Modules\Cms\Models\ContentRevision;

class ContentObserver
{
    public function saving(Content $content)
    {
        // Se il contenuto esiste già, crea una nuova revisione
        if ($content->exists) {
            $latestRevision = $content->latestRevision;
            $version = $latestRevision ? $latestRevision->version + 1 : 1;

            ContentRevision::create([
                'content_id' => $content->id,
                'type' => $content->type,
                'title' => $content->title,
                'slug' => $content->slug,
                'content' => $content->content,
                'version' => $version,
                'created_by' => auth()->user()->name ?? 'System',
                'change_summary' => request('change_summary'),
            ]);
        }
    }

    public function created(Content $content)
    {
        // Crea la prima revisione
        ContentRevision::create([
            'content_id' => $content->id,
            'type' => $content->type,
            'title' => $content->title,
            'slug' => $content->slug,
            'content' => $content->content,
            'version' => 1,
            'created_by' => auth()->user()->name ?? 'System',
            'change_summary' => 'Initial version',
        ]);
    }
}
```

5. **Registrare l'Observer**

```php
// In CmsServiceProvider.php
use Modules\Cms\Models\Content;
use Modules\Cms\Observers\ContentObserver;

public function boot()
{
    // ...
    Content::observe(ContentObserver::class);
}
```

6. **Implementare un Repository per Gestire le Revisioni**

```php
// In Modules\Cms\Repositories\ContentRevisionRepository.php
namespace Modules\Cms\Repositories;

use Modules\Cms\Models\Content;
use Modules\Cms\Models\ContentRevision;

class ContentRevisionRepository
{
    public function getRevisions($contentId, $perPage = 15)
    {
        return ContentRevision::where('content_id', $contentId)
            ->orderBy('version', 'desc')
            ->paginate($perPage);
    }

    public function getRevision($contentId, $version)
    {
        return ContentRevision::where('content_id', $contentId)
            ->where('version', $version)
            ->first();
    }

    public function restoreRevision($contentId, $version)
    {
        $revision = $this->getRevision($contentId, $version);

        if (!$revision) {
            return false;
        }

        $content = Content::find($contentId);

        if (!$content) {
            return false;
        }

        $content->title = $revision->title;
        $content->slug = $revision->slug;
        $content->content = $revision->content;
        $content->save();

        return true;
    }

    public function compareRevisions($contentId, $versionA, $versionB)
    {
        $revisionA = $this->getRevision($contentId, $versionA);
        $revisionB = $this->getRevision($contentId, $versionB);

        if (!$revisionA || !$revisionB) {
            return null;
        }

        // Implementa la logica di confronto
        // ...

        return [
            'title' => $this->compareField($revisionA->title, $revisionB->title),
            'slug' => $this->compareField($revisionA->slug, $revisionB->slug),
            'content' => $this->compareField($revisionA->content, $revisionB->content),
        ];
    }

    protected function compareField($a, $b)
    {
        // Implementa la logica di confronto per campi specifici
        // ...
    }
}
```

## 5. Indicizzazione Inefficiente per Ricerca Full-Text

### Problema
Il modulo Cms utilizza query LIKE per la ricerca full-text, che diventano inefficienti con l'aumentare dei contenuti.

### Impatto
- Ricerche lente su grandi volumi di contenuti
- Utilizzo elevato di CPU per query di ricerca
- Risultati di ricerca di bassa qualità

### Soluzione Passo-Passo

1. **Implementare Full-Text Search con MySQL**

```php
// Aggiorna la migrazione per contents
Schema::table('contents', function (Blueprint $table) {
    // Aggiungi indici FULLTEXT
    $table->fullText(['title', 'content']);
});
```

2. **Creare un Trait per Supportare Full-Text Search**

```php
// In Modules\Cms\Traits\SupportsFullTextSearch.php
namespace Modules\Cms\Traits;

trait SupportsFullTextSearch
{
    public function scopeSearch($query, $term)
    {
        $columns = implode(',', $this->searchable);

        return $query->whereRaw("MATCH ({$columns}) AGAINST (? IN BOOLEAN MODE)", [$term]);
    }
}
```

3. **Implementare il Trait nel Modello Content**

```php
// In Modules\Cms\Models\Content.php
use Modules\Cms\Traits\SupportsFullTextSearch;

class Content extends Model
{
    use HasTranslations, SupportsFullTextSearch;

    protected $searchable = [
        'title', 'content'
    ];

    // ...
}
```

4. **Ottimizzare per Ricerca Multilingua**

```php
// Estendi il trait SupportsFullTextSearch
public function scopeSearchInLocale($query, $term, $locale = null)
{
    $locale = $locale ?: app()->getLocale();

    // Per ogni colonna searchable, estrai il valore nella lingua corrente
    $searchConditions = [];

    foreach ($this->searchable as $column) {
        $searchConditions[] = "JSON_EXTRACT({$column}, '$.{$locale}')";
    }

    $columns = implode(',', $searchConditions);

    return $query->whereRaw("MATCH ({$columns}) AGAINST (? IN BOOLEAN MODE)", [$term]);
}
```

5. **Implementare un Servizio di Ricerca Avanzato**

```php
// In Modules\Cms\Services\SearchService.php
namespace Modules\Cms\Services;

use Modules\Cms\Models\Content;

class SearchService
{
    public function search($term, $options = [])
    {
        $type = $options['type'] ?? null;
        $locale = $options['locale'] ?? app()->getLocale();
        $perPage = $options['perPage'] ?? 15;

        $query = Content::where('published', true);

        if ($type) {
            $query->where('type', $type);
        }

        // Utilizza la ricerca full-text
        $query->searchInLocale($term, $locale);

        return $query->paginate($perPage);
    }

    public function searchWithHighlighting($term, $options = [])
    {
        $results = $this->search($term, $options);

        // Aggiungi highlighting ai risultati
        foreach ($results as $result) {
            $result->highlightedTitle = $this->highlight($result->getTranslation('title', $options['locale'] ?? app()->getLocale()), $term);
            $result->highlightedContent = $this->highlight($result->getTranslation('content', $options['locale'] ?? app()->getLocale()), $term);
        }

        return $results;
    }

    protected function highlight($text, $term)
    {
        return preg_replace("/($term)/i", '<mark>$1</mark>', $text);
    }
}
```

6. **Creare un Controller per la Ricerca**

```php
// In Modules\Cms\Http\Controllers\SearchController.php
namespace Modules\Cms\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Cms\Services\SearchService;

class SearchController extends Controller
{
    protected $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    public function index(Request $request)
    {
        $term = $request->input('q');

        if (empty($term)) {
            return view('cms::search.index');
        }

        $results = $this->searchService->searchWithHighlighting($term, [
            'type' => $request->input('type'),
            'locale' => app()->getLocale(),
            'perPage' => 15,
        ]);

        return view('cms::search.results', compact('results', 'term'));
    }
}
```

## Conclusione

Implementando queste soluzioni, il modulo Cms potrà superare i principali colli di bottiglia e migliorare significativamente le performance dell'applicazione. È consigliabile implementare le soluzioni in modo incrementale, misurando l'impatto di ciascuna modifica per garantire miglioramenti effettivi.

## Collegamenti
- [Roadmap Principale](./roadmap.md)
- [Convenzioni Namespace Filament](./convenzioni-namespace-filament.md)
- [Best Practices](best-practices.md)
- [Struttura Moduli](../xot/docs/module_structure.md)

## Collegamenti tra versioni di BOTTLENECKS.md
* [BOTTLENECKS.md](laravel/modules/xot/docs/bottlenecks.md)
* [BOTTLENECKS.md](laravel/modules/user/docs/bottlenecks.md)
* [BOTTLENECKS.md](laravel/modules/media/docs/bottlenecks.md)
* [BOTTLENECKS.md](laravel/modules/cms/docs/bottlenecks.md)

## Collegamenti tra versioni di bottlenecks.md
* [bottlenecks.md](../../../../bashscripts/docs/bottlenecks.md)
* [bottlenecks.md](../../chart/docs/bottlenecks.md)
* [bottlenecks.md](../../Chart/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-a.md#bottlenecks-162feaeb51)
* [bottlenecks.md](../../Gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../dental/docs/bottlenecks.md)
* [bottlenecks.md](../../User/docs/bottlenecks.md)
* [bottlenecks.md](../../User/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../ui/docs/bottlenecks.md)
* [bottlenecks.md](../../ui/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../Lang/docs/bottlenecks.md)
* [bottlenecks.md](../../Lang/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Job/docs/wiki/reference/raccolta-interfaccia.md#bottlenecks-47e430327f)
* [bottlenecks.md](../../Media/docs/bottlenecks.md)
* [bottlenecks.md](../../Media/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Activity/docs/bottlenecks.md)
* [bottlenecks.md](../../patient/docs/roadmap/bottlenecks.md)

## CHANGELOG.md

<!-- source: CHANGELOG.md -->

---
title: "Changelog"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "changelog"
issues: []
discussions: []
---

# Changelog - Modulo Cms

All notable changes to this module will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Fixed
- **Architettura Modelli: Correzione BaseModel (15 Ottobre 2025)**
  - `BaseModel.php`: Ora estende `XotBaseModel` invece di `Model`
  - Rimossi: HasFactory, Updater, Cachable, newFactory(), $snakeAttributes, $incrementing, $timestamps, $perPage, $primaryKey, $hidden
  - Mantenuto: `$connection = 'cms'`, `$keyType = 'string'`, casts specifici per UUID
  - **Benefici:** ~45 righe duplicate eliminate, supporto UUID mantenuto
  - **Impatto:** Tutti i modelli CMS ora seguono l'architettura Laraxot standard

## 1.0.0 - 202X-XX-XX

- Initial release

## chaos-monkey-deep-dive.md

<!-- source: chaos-monkey-deep-dive.md -->

---
title: "chaos monkey deep dive"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "chaos monkey deep dive"
issues: []
discussions: []
---

# Chaos Monkey - Deep Dive Tecnico

Analisi approfondita della catena di rendering per debugging sistematico.

## 1. Risoluzione Tenant e Path

### GetTenantNameAction

- **Input**: `$_SERVER['SERVER_NAME']` o `config('app.url')`
- **Output**: es. `local/laravelpizza` (config_path deve esistere)
- **Fallback**: `localhost` se nessun config trovato
- **Test**: `isRunningTestBench()` → path diverso (`Config/`)

### GetTenantFilePathAction

- **Path**: `base_path('config/'.$tenantName.'/'.$filename)`
- **Esempio**: `database/content/pages` → `config/local/laravelpizza/database/content/pages`
- **SushiToJsons**: `filePath('database/content/pages')` = directory, poi `File::glob($path.'/*.json')`

### Config xra.php

- **Path**: `config/local/laravelpizza/xra.php`
- **Chiavi critiche**: `pub_theme`, `register_pub_theme`, `primary_lang`
- **Se mancante**: XotData::make() può fallire

## 2. SushiToJsons - Caricamento JSON

### Flusso Page

1. `Page::getRows()` → `getSushiRows()`
2. `$path = TenantService::filePath('database/content/pages')`
3. `$files = File::glob($path.'/*.json')`
4. Per ogni file: estrae campi dallo `schema` del model
5. **Slug**: letto da `$json['slug']` nel file, NON dal nome file
6. **Naming**: `events_view.json` → slug nel JSON = `events.view`

### Schema Page

```php
'id', 'title', 'slug', 'middleware', 'content', 'description',
'content_blocks', 'sidebar_blocks', 'footer_blocks', 'created_at', ...
```

## 3. Propagazione container0/slug0

### Catena

1. `[container0]/[slug0]/index.blade.php` → Volt con `$container0`, `$slug0` da Folio
2. `$data = ['container0' => ..., 'slug0' => ...]`
3. `<x-page :data="$data" />` → Page component
4. Page::render() passa `view_params`: `container0`, `slug0`, `blocks`, `data`, ...
5. `page.blade.php` riceve `$container0`, `$slug0` (scope)
6. `@include($block->view, $block->data)` → le view incluse **ereditano** lo scope parent
7. **events/detail.blade.php** ha accesso a `$container0`, `$slug0` dallo scope

### Critico

Se `page.blade.php` non riceve `container0`/`slug0` (es. da `[slug].blade.php`), le view incluse non le hanno. Per `[slug].blade.php` il Page è chiamato senza `:data` → `$data = []` → `container0` e `slug0` vuoti.

## 4. BlockData e GetBlockQueryAction

### BlockData constructor

1. Merge `data.query` → `GetBlockQueryAction::execute()` → merge risultato in `$data`
2. `$data['view']` obbligatorio
3. Se view non esiste → `throw new \Exception('view not found: '.$view)`
4. **wrap_in**: default `items`; events.json usa `events` → merge `['events' => [...]]`

### GetBlockQueryAction

- **model** inesistente → ritorna `[]`
- **scope** inesistente → `BadMethodCallException` catchata, skip
- **toBlockArray()**: se model ce l'ha, usa quello; altrimenti `toArray()`

## 5. events/list - Doppia sorgente dati

### Path A: BlockData (preferito)

- `data.query` in JSON → GetBlockQueryAction in BlockData
- Merge `['events' => $transformedItems]` (wrap_in: events)
- View riceve `$data['events']` popolato

### Path B: Fallback nella view

- Se `$data['events']` vuoto E `$data['query']` presente
- List esegue query manualmente (duplicazione logica)
- **Rischio**: divergenza tra BlockData e fallback (orderBy, scope, limit)

## 6. Event::toBlockArray() - Contratto

### Campi obbligatori per events/list

- `id`, `slug`, `status`, `title`, `description`, `date`, `time`, `location`
- **`url`**: `LaravelLocalization::localizeUrl('/events/'.$this->slug)` - CRITICO
- `attendees_current`, `attendees_max`, `image`

### events/detail - Props

- `$event`, `$item`, `$container0`, `$slug0` (da scope Blade)
- Se `slug0` presente: `Event::where('slug', $this->slug0)->first()`

## 7. Punti di rottura ad alta probabilità

| Rottura | Sintomo | Fix |
|---------|---------|-----|
| Tenant path errato | Page non carica, Sushi vuoto | GetTenantNameAction, APP_URL, config/local |
| pub_theme non registrato | view not found pub_theme:: | CmsServiceProvider, register_pub_theme |
| data.view inesistente | Exception in BlockData | Verificare file Blade nel tema |
| wrap_in sbagliato | events list vuota | wrap_in: "events" in JSON, list cerca $data['events'] |
| toBlockArray senza url | Link senza locale | Aggiungere url in Event::toBlockArray() |
| slug0 non propagato | Detail 404 | Page deve ricevere :data con container0, slug0 |
| events.view mancante | /events/slug 500 | Creare events/view.json con slug events.view |

## 8. File canonici (ordine debug)

1. `config/local/{tenant}/xra.php` - pub_theme, register_pub_theme
2. `GetTenantNameAction`, `GetTenantFilePathAction`
3. `FolioVoltServiceProvider` - path tema, uri locale
4. `CmsServiceProvider` - registerNamespaces pub_theme
5. `ThemeServiceProvider` - loadViewsFrom, loadTranslationsFrom
6. `config/local/{tenant}/database/content/pages/*.json`
7. `Page`, `HasBlocks`, `BlockData`, `GetBlockQueryAction`
8. `Event::toBlockArray()`
9. `events/list.blade.php`, `events/detail.blade.php`

## Collegamenti

- [template-theme-cms-reference](wiki/reference/raccolta-interfaccia-parte-c.md#template-theme-cms-reference-2ac81afc57)
- [chaos-monkey-recovery-playbook](wiki/reference/raccolta-funzionalita-parte-a.md#chaos-monkey-recovery-playbook-bf225f879b)
- [chaos-monkey-event-rendering-playbook](../../Meetup/docs/chaos-monkey-event-rendering-playbook.md)

## config.php

<!-- source: config.php -->

---
module: theme
topic: config
canonical: ../../../Themes/docs/shared-components/config-Modules.php
---

See canonical documentation: ../../../Themes/docs/shared-components/config-Modules.php

## configuration.md

<!-- source: configuration.md -->

---
title: "configuration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "configuration"
issues: []
discussions: []
---

# Configurazione

Questo documento descrive le opzioni di configurazione disponibili per il modulo CMS.

## File di Configurazione

Il file di configurazione principale è `config/cms.php`. Tutte le opzioni possono essere sovrascritte tramite variabili d'ambiente.

## Opzioni Principali

### Cache

```php
'cache' => [
    // Abilita/disabilita la cache
    'enabled' => env('CMS_CACHE_ENABLED', true),

    // Tempo di vita della cache in secondi
    'ttl' => env('CMS_CACHE_TTL', 3600),

    // Driver della cache
    'driver' => env('CMS_CACHE_DRIVER', 'redis'),

    // Prefisso per le chiavi di cache
    'prefix' => env('CMS_CACHE_PREFIX', 'cms'),
],
```

### Media

```php
'media' => [
    // Disco di storage predefinito
    'disk' => env('CMS_MEDIA_DISK', 'public'),

    // Tipi di file permessi
    'allowed_types' => [
        'jpg', 'jpeg', 'png', 'gif', 'pdf',
        'doc', 'docx', 'xls', 'xlsx',
    ],

    // Dimensione massima in KB
    'max_size' => env('CMS_MEDIA_MAX_SIZE', 10240),

    // Conversioni automatiche
    'conversions' => [
        'thumb' => [
            'width' => 100,
            'height' => 100,
            'fit' => 'crop',
        ],
        'preview' => [
            'width' => 400,
            'height' => 300,
            'fit' => 'contain',
        ],
    ],
],
```

### API

```php
'api' => [
    // Prefisso per le route API
    'prefix' => env('CMS_API_PREFIX', 'api/cms'),

    // Middleware predefiniti
    'middleware' => [
        'api',
        'auth:sanctum',
    ],

    // Rate limiting
    'throttle' => [
        'enabled' => true,
        'attempts' => 60,
        'minutes' => 1,
    ],
],
```

### Database

```php
'database' => [
    // Prefisso per le tabelle
    'prefix' => env('CMS_DB_PREFIX', 'cms_'),

    // Connection predefinita
    'connection' => env('CMS_DB_CONNECTION', null),

    // Soft deletes
    'soft_deletes' => true,
],
```

### Views

```php
'views' => [
    // Namespace predefinito
    'namespace' => 'cms',

    // Path delle views
    'path' => resource_path('views/vendor/cms'),

    // Cache delle views
    'cache' => [
        'enabled' => env('CMS_VIEW_CACHE', true),
        'path' => storage_path('framework/views'),
    ],
],
```

## Personalizzazione

### Override delle Configurazioni

Per sovrascrivere le configurazioni predefinite:

1. Pubblicare il file di configurazione:
```bash
php artisan vendor:publish --tag=cms-config
```

2. Modificare il file `config/cms.php`

3. Utilizzare variabili d'ambiente nel `.env`

### Estensione delle Configurazioni

Per estendere le configurazioni esistenti:

```php
Config::set('cms.custom_option', [
    'key' => 'value',
]);
```

## Validazione

Il modulo include validatori per le configurazioni:

```php
use Modules\Cms\Support\ConfigValidator;

$validator = new ConfigValidator();
$result = $validator->validate();

if (!$result->isValid()) {
    $errors = $result->getErrors();
}
```

## Collegamenti

- [Installazione](installation.md)
- [Architettura](architecture.md)
- [API](api.md)
- [Cache](cache.md)

## Collegamenti tra versioni di configuration.md
* [configuration.md](docs/configuration.md)
* [configuration.md](laravel/modules/xot/docs/configuration.md)
* [configuration.md](laravel/modules/cms/docs/configuration.md)

## copilot-redundancy-audit.md

<!-- source: copilot-redundancy-audit.md -->

---
title: "copilot redundancy audit 2026 05 25"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "copilot redundancy audit 2026 05 25"
issues: []
discussions: []
---

# Copilot audit stub — non usare come SSoT

Analisi operativa e triage classificato: [`redundancy-report.md`](wiki/reference/raccolta-funzionalita-parte-e.md#redundancy-report-89e175d77a) (agg. **2026-05-26**, §5 ThemeComposer) + hub cross-modulo [**`audit-profondo-ridondanze-holistic`**](../../Xot/docs/wiki/redundancy/audit-profondo-ridondanze-holistic.md) (modulo **Xot**).

Questo nome file resta come promemoria storico “Copilot CLI”; non duplicare contenuti qui.

## coverage.md

<!-- source: coverage.md -->

---
title: "coverage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "coverage"
issues: []
discussions: []
---

# Cms Module Test Coverage

## Overview
This module has comprehensive test coverage with various test types implemented.

## Test Results
- **Tests Passed**: 0
- **Assertions**: 0
- **Test Types**: Unit, Feature, Integration tests

## Coverage Statistics
- **Files**: 0
- **Lines of Code**: 0
- **Classes**: 0
- **Methods**: 0
- **Coverage Rate**: 0%

## Test Categories
- Unit Tests
- Feature Tests
- Integration Tests

## Status
All tests are passing and coverage is being maintained.

## customizing-your-site-1.md

<!-- source: customizing-your-site-1.md -->

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "customizing your site 1"
issues: []
discussions: []
title: Customizing Your Site
description: Customizing your Jigsaw docs site
extends: _layouts.documentation
section: content
---
# Customizing Your Site {#customizing}

## Styles

This starter template comes pre-loaded with [Tailwind CSS](https://tailwindcss.com), a utility CSS framework that allows you to customize and build complex designs without touching a line of CSS. There are also a few base Sass files in the `/source/_assets/sass` folder, set up with the expectation that you can add any custom CSS into `_documentation.scss`.

> You can re-work the architecture of the Sass includes any way you’d like; just make sure to keep the `@tailwind` references in your final files.

```scss
// source/_assets/sass/main.scss

@tailwind preflight;
@tailwind components;

// Code syntax highlighting,
// powered by https://highlightjs.org
@import '~highlight.js/styles/a11y-light.css';

@import 'base';
@import 'navigation';
@import 'documentation';

@tailwind utilities;
```

---

## Typography Styles {#customizing-typography}

Here’s a quick preview of what some of the basic type styles will look like in this starter template:

<div markdown="1" class="example pt-6">

# h1 Heading
## h2 Heading
### h3 Heading
#### h4 Heading
##### h5 Heading
###### h6 Heading

The quick brown fox jumps over the lazy dog

<s>The quick brown fox jumps over the lazy dog</s>

<u>The quick brown fox jumps over the lazy dog</u>

_The quick brown fox jumps over the lazy dog_

**The quick brown fox jumps over the lazy dog**

`The quick brown fox jumps over the lazy dog`

<small>The quick brown fox jumps over the lazy dog</small>

> The quick brown fox jumps over the lazy dog

[The quick brown fox jumps over the lazy dog](#)

```php
class Foo extends bar
{
    public function fooBar()
    {
        //
    }
}
```

</div>

## Collegamenti tra versioni di customizing-your-site.md
* [customizing-your-site.md](wiki/reference/raccolta-funzionalita-parte-b.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](wiki/reference/raccolta-funzionalita-parte-b.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](wiki/reference/raccolta-funzionalita-parte-b.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](wiki/reference/raccolta-funzionalita-parte-b.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](wiki/reference/raccolta-funzionalita-parte-b.md#customizing-your-site-4eb0abbdbe)

## customizing-your-site_1.md

<!-- source: customizing-your-site_1.md -->

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "customizing your site 1"
issues: []
discussions: []
title: Customizing Your Site
description: Customizing your Jigsaw docs site
extends: _layouts.documentation
section: content
---
# Customizing Your Site {#customizing}

## Styles

This starter template comes pre-loaded with [Tailwind CSS](https://tailwindcss.com), a utility CSS framework that allows you to customize and build complex designs without touching a line of CSS. There are also a few base Sass files in the `/source/_assets/sass` folder, set up with the expectation that you can add any custom CSS into `_documentation.scss`.

> You can re-work the architecture of the Sass includes any way you’d like; just make sure to keep the `@tailwind` references in your final files.

```scss
// source/_assets/sass/main.scss

@tailwind preflight;
@tailwind components;

// Code syntax highlighting,
// powered by https://highlightjs.org
@import '~highlight.js/styles/a11y-light.css';

@import 'base';
@import 'navigation';
@import 'documentation';

@tailwind utilities;
```

---

## Typography Styles {#customizing-typography}

Here’s a quick preview of what some of the basic type styles will look like in this starter template:

<div markdown="1" class="example pt-6">

# h1 Heading
## h2 Heading
### h3 Heading
#### h4 Heading
##### h5 Heading
###### h6 Heading

The quick brown fox jumps over the lazy dog

<s>The quick brown fox jumps over the lazy dog</s>

<u>The quick brown fox jumps over the lazy dog</u>

_The quick brown fox jumps over the lazy dog_

**The quick brown fox jumps over the lazy dog**

`The quick brown fox jumps over the lazy dog`

<small>The quick brown fox jumps over the lazy dog</small>

> The quick brown fox jumps over the lazy dog

[The quick brown fox jumps over the lazy dog](#)

```php
class Foo extends bar
{
    public function fooBar()
    {
        //
    }
}
```

</div>
### Versione HEAD


## Collegamenti tra versioni di customizing-your-site.md
* [customizing-your-site.md](../../../Gdpr/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../Xot/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../UI/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../Tenant/project_docs/it/customizing-your-site.md)
* [customizing-your-site.md](../../../Cms/project_docs/customizing-your-site.md)


### Versione Incoming


---
* [customizing-your-site.md](wiki/reference/raccolta-funzionalita-parte-b.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](wiki/reference/raccolta-funzionalita-parte-b.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](wiki/reference/raccolta-funzionalita-parte-b.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](wiki/reference/raccolta-funzionalita-parte-b.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](wiki/reference/raccolta-funzionalita-parte-b.md#customizing-your-site-4eb0abbdbe)

## design-comuni-argomento.md

<!-- source: design-comuni-argomento.md -->

---
title: "design comuni argomento"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "design comuni argomento"
issues: []
discussions: []
---

# Design Comuni Argomento

## Source Of Truth

La route `http://127.0.0.1:8000/it/tests/argomento` passa da:

- [laravel/Themes/Sixteen/resources/views/pages/tests/[slug].blade.php](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/resources/views/pages/tests/[slug].blade.php)

Il contenuto CMS e la composizione blocchi arrivano da:

- [laravel/config/local/fixcity/database/content/pages/tests.argomento.json](/var/www/_bases/base_fixcity_fila5/laravel/config/local/fixcity/database/content/pages/tests.argomento.json)

## Current Structure From JSON

Blocchi dichiarati:

- `pub_theme::components.blocks.breadcrumb.default`
- `pub_theme::components.blocks.hero.default`
- `pub_theme::components.blocks.cards.grid`
- `pub_theme::components.blocks.links.list`

## Why Parity Is Not Reached

La reference `argomento.html` non e' costruita come semplice `breadcrumb + hero + cards-grid + links-list`.

La reference usa invece una pagina molto piu' articolata con:

- hero wrapper con immagine di sfondo
- card hero sovrapposta
- blocco laterale `gestito da`
- piu' sezioni editoriali sotto la piega

Quindi il mismatch e' prima di tutto di composizione CMS e non di styling.

## Linked Theme Report

- [laravel/Themes/Sixteen/docs/design-comuni/argomento-parity-2026-04-02.md](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/argomento-parity-2026-04-02.md)

## design-comuni-batch-audit.md

<!-- source: design-comuni-batch-audit.md -->

---
title: "design comuni batch audit"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "design comuni batch audit"
issues: []
discussions: []
---

# Design Comuni Batch CMS Audit

Questo report riassume quali pagine `tests.<slug>` sono pronte per parity visuale e quali sono bloccate a livello di struttura CMS/rendering.

- homepage: json=yes, runtime=ok, overall=38%, gate=BLOCK
- domande-frequenti: json=yes, runtime=ok, overall=40%, gate=BLOCK
- risultati-ricerca: json=yes, runtime=ok, overall=42%, gate=BLOCK
- argomenti: json=yes, runtime=ok, overall=50%, gate=BLOCK
- argomento: json=yes, runtime=ok, overall=27%, gate=BLOCK
- lista-risorse: json=yes, runtime=ok, overall=13%, gate=BLOCK
- lista-categorie: json=yes, runtime=error, overall=0%, gate=BLOCK
- lista-risorse-categorie: json=yes, runtime=error, overall=0%, gate=BLOCK
- mappa-sito: json=yes, runtime=ok, overall=27%, gate=BLOCK
- amministrazione: json=yes, runtime=ok, overall=27%, gate=BLOCK
- aree-amministrative: json=no, runtime=ok, overall=70%, gate=BLOCK
- area-amministrativa-dettaglio: json=no, runtime=ok, overall=70%, gate=BLOCK
- organo: json=no, runtime=ok, overall=70%, gate=BLOCK
- persona: json=no, runtime=ok, overall=70%, gate=BLOCK
- persona-dettaglio: json=no, runtime=ok, overall=70%, gate=BLOCK
- ufficio: json=no, runtime=ok, overall=70%, gate=BLOCK
- ufficio-dettaglio: json=no, runtime=ok, overall=70%, gate=BLOCK
- enti-e-fondazioni: json=no, runtime=ok, overall=70%, gate=BLOCK
- ente-dettaglio: json=no, runtime=ok, overall=70%, gate=BLOCK
- documenti-dati: json=yes, runtime=error, overall=0%, gate=BLOCK
- documento-dettaglio: json=no, runtime=ok, overall=70%, gate=BLOCK
- dataset-dettaglio: json=no, runtime=ok, overall=70%, gate=BLOCK
- novita: json=yes, runtime=error, overall=0%, gate=BLOCK
- novita-dettaglio: json=yes, runtime=ok, overall=9%, gate=BLOCK
- servizi: json=yes, runtime=error, overall=0%, gate=BLOCK
- servizi-categoria: json=yes, runtime=ok, overall=11%, gate=BLOCK
- servizio-dettaglio: json=yes, runtime=error, overall=0%, gate=BLOCK
- eventi: json=yes, runtime=error, overall=0%, gate=BLOCK
- evento-dettaglio: json=yes, runtime=ok, overall=5%, gate=BLOCK
- luoghi: json=no, runtime=ok, overall=70%, gate=BLOCK
- luogo-dettaglio: json=no, runtime=ok, overall=70%, gate=BLOCK
- contatti: json=no, runtime=ok, overall=70%, gate=BLOCK
- pagamento: json=no, runtime=ok, overall=70%, gate=BLOCK
- pagamento-dettaglio: json=no, runtime=ok, overall=70%, gate=BLOCK
- prenotazione-appuntamento: json=no, runtime=ok, overall=70%, gate=BLOCK
- appuntamento-01-ufficio: json=yes, runtime=ok, overall=14%, gate=BLOCK
- appuntamento-01-ufficio-luogo: json=yes, runtime=ok, overall=14%, gate=BLOCK
- appuntamento-02-data-orario: json=yes, runtime=ok, overall=13%, gate=BLOCK
- appuntamento-03-dettagli: json=yes, runtime=ok, overall=11%, gate=BLOCK
- appuntamento-04-richiedente: json=yes, runtime=ok, overall=11%, gate=BLOCK
- appuntamento-04-richiedente-autenticato: json=yes, runtime=ok, overall=11%, gate=BLOCK
- appuntamento-05-riepilogo: json=yes, runtime=ok, overall=11%, gate=BLOCK
- appuntamento-06-conferma: json=yes, runtime=error, overall=0%, gate=BLOCK
- richiesta-assistenza: json=no, runtime=ok, overall=70%, gate=BLOCK
- assistenza-01-dati: json=yes, runtime=error, overall=0%, gate=BLOCK
- assistenza-02-conferma: json=yes, runtime=ok, overall=13%, gate=BLOCK
- segnalazione-disservizio: json=no, runtime=ok, overall=70%, gate=BLOCK
- segnalazione-dettaglio: json=yes, runtime=ok, overall=10%, gate=BLOCK
- ticket-list: json=yes, runtime=ok, overall=11%, gate=BLOCK
- segnalazione-01-privacy: json=yes, runtime=ok, overall=27%, gate=BLOCK
- segnalazione-02-dati: json=yes, runtime=ok, overall=11%, gate=BLOCK
- segnalazione-03-riepilogo: json=yes, runtime=ok, overall=11%, gate=BLOCK
- segnalazione-04-conferma: json=yes, runtime=ok, overall=11%, gate=BLOCK
- segnalazione-area-personale: json=yes, runtime=ok, overall=6%, gate=BLOCK

- Theme summary: [laravel/Themes/Sixteen/docs/design-comuni/batch-structure-audit-2026-04-03.md](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/batch-structure-audit-2026-04-03.md)

## design-comuni-batch-parity.md

<!-- source: design-comuni-batch-parity.md -->

---
title: "design comuni batch parity"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "design comuni batch parity"
issues: []
discussions: []
---

# Design Comuni Batch Parity

## Scopo

Documento di coordinamento Cms per l'audit batch delle pagine Design Comuni servite da `Themes/Sixteen/resources/views/pages/tests/[slug].blade.php` e dai JSON `config/local/fixcity/database/content/pages/tests.<slug>.json`.

Il report dettagliato vive nel tema, perche' e' il tema il punto dove convergono parity HTML del body, screenshot e successivi fix CSS/JS.

## Report attivo

- [../../../Themes/Sixteen/docs/design-comuni/batch-body-parity-2026-04-03.md](../../../Themes/Sixteen/docs/design-comuni/batch-body-parity-2026-04-03.md)
- [../../../Themes/Sixteen/docs/design-comuni/batch-body-parity](../../../Themes/Sixteen/docs/design-comuni/batch-body-parity)

## Script correlato

- [../../../bashscripts/design-comuni/batch-body-parity.sh](../../../bashscripts/design-comuni/batch-body-parity.sh)
- [../../../bashscripts/docs/design-comuni-batch-body-parity.md](../../../bashscripts/docs/design-comuni-batch-body-parity.md)

## Regola operativa

- Se una pagina risulta `READY_FOR_CSS_JS`, il lavoro successivo va nel tema Sixteen.
- Se una pagina risulta `HTML_DELTA`, prima va riallineata la struttura o il JSON Cms.
- Se una pagina risulta `LOCAL_500`, la priorita' e' sbloccare il rendering locale prima di parlare di parity visiva.

## dry-kiss-analysis.md

<!-- source: dry-kiss-analysis.md -->

---
title: "dry kiss analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dry kiss analysis"
issues: []
discussions: []
---

# 🐄 DRY & KISS Analysis - Cms

**Data:** [DATE] | **Status:** ✅

## 📊 Struttura
Models: 13 | Resources: 5 | Actions: 5 | Docs: 210 🟡

**Ruolo:** 📄 Content Management + Themes

## 🎯 Score
DRY: 7/10 🟢 | KISS: 6/10 🟡 | **Overall: 6.5/10 🟡**

## ✅ PUNTI DI FORZA
- BaseModel refactorato: 70→37 LOC (47%!)
- Theme integration ben strutturata
- Service/Action bilanciati

## ⚠️ MIGLIORAMENTI
1. **210 Docs**: Consolidare (target 150)
2. **Resources** (5): Usare helpers (~100 LOC)
3. **Theme Logic**: Verificare DRY con Theme modules

## 🚀 PIANO
1. Resources refactoring (3 giorni)
2. Docs cleanup (1 settimana)
3. Theme integration audit (1 settimana)

**Status:** 🟡 BUONO, docs eccessive

## factories.md

<!-- source: factories.md -->

---
title: "Cms: factory dei modelli"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#623
---
# Cms: factory dei modelli

Test di guardia: `tests/Feature/Factories/MenuFactoryTest.php`.

## `Menu` (Sushi su `database/content/menus/*.json`)

- **Problema**: `Menu::factory()->create()` falliva con `table menus has no column named name`.
- **Causa**: `Menu` non usa la tabella `menus` della migrazione (`name`, `items`): e' un modello Sushi + `SushiToJsons`,
  le colonne sono quelle di `Menu::$schema` (`id`, `title`, `parent_id`, date e autori). La factory scriveva `name`
  e `items`.
- **Correzione**: la factory usa `title` (univoco) e `parent_id`.
- **Attenzione**: `create()` scrive davvero `database/content/menus/<id>.json` nella cartella del tenant, *prima*
  dell'insert; se l'insert fallisce il file resta. Chi usa la factory in un test cancella il record (`delete()` toglie
  il file), come fa il test.
- La modifica di un menu andava in 500 per un `SpatieMediaLibraryFileUpload` su un modello non `HasMedia`: qui era gia'
  corretta (`IconPicker`, l'icona e' un nome); in LaravelPizza il campo e' stato tolto (da allineare all'`IconPicker`).
- **Aperto**: `items` e' fillable, castato ad array e modificato dal form del pannello (`Repeater::make('items')`), ma
  non e' in `Menu::$schema`: alla creazione non viene salvato e `ThemeComposer::getMenu()` lo legge sempre vuoto.

## Seeder: non lanciarli su un tenant vero

`CmsDatabaseSeeder` crea con le factory un record per ogni modello Sushi (allegati, menu, pagine, contenuti,
sezioni): ognuno diventa un file JSON nella cartella *versionata* del tenant (`config/local/<tenant>/database/content`),
quindi pagine finte sul sito. Inoltre `ConfSeeder` fallisce (`table confs has no column named key`): `Conf` e' l'elenco
di sola lettura dei file di configurazione del tenant (`name`), non una tabella chiave/valore. Da rivedere (seeder
solo per tenant di test, o niente seeder per i modelli Sushi): aperto in #623.

## git-conflict-resolution.md

<!-- source: git-conflict-resolution.md -->

---
title: "git conflict resolution 2026 07 31"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "git conflict resolution 2026 07 31"
issues: []
discussions: []
---

# Audit collisioni Git committate in bashscripts

Risoluzione deterministica per singolo blocco: lato non vuoto, superset, metadata `updated` più recente, quindi HEAD come spareggio conservativo.

| File | Blocchi | Decisioni | SHA-256 prima → dopo |
|---|---:|---|---|
| `laravel/Modules/Cms/docs/wiki/_archive/filament-4x-compatibility.md` | 1 | shorter_tiebreak=1 | `ad4d86c76511` → `81b15ed04b66` |

## glossary.md

<!-- source: glossary.md -->

---
title: "glossary"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "glossary"
issues: []
discussions: []
---

# Glossario Tecnico

## Elementi Strutturali

### Header
L'header è la sezione iniziale di una pagina web, posizionata sopra il corpo (body). È la prima regione ad essere visualizzata dall'utente e contiene gli elementi distintivi del sito come:
- Logo
- Menu di navigazione
- Elementi grafici
- Motto aziendale

### Footer
Il footer è la sezione finale della pagina web (piè di pagina) posizionata sotto il corpo (body). Contiene tipicamente:
- Dati e informazioni importanti
- Indirizzi e recapiti
- Numero di partita IVA
- Copyright
- Link utili

### Body
Il body rappresenta la sezione centrale della pagina web che contiene i contenuti principali:
- Testo
- Immagini
- Collegamenti
- Altri elementi visualizzati dal browser

### Layout
Il layout definisce la struttura e la veste grafica del sito web, includendo:
- Impaginazione
- Caratteristiche grafiche-estetiche
- Disposizione degli elementi
- Stile visivo complessivo

## Elementi di Navigazione

### Menu
Lista delle pagine web o sezioni del sito che permette:
- Accesso ai contenuti tramite click
- Visualizzazione di sottomenu
- Navigazione tra le diverse sezioni

### Carousel
Pannello orizzontale che contiene elementi multipli che scorrono ciclicamente:
- Visualizzazione simultanea di più elementi
- Rotazione automatica
- Ideale per thumbnail, loghi, anteprime

### Slider
Pannello per la presentazione di immagini scorrevoli:
- Scorrimento automatico
- Forte impatto visivo
- Singola immagine per volta

## Elementi di Design

### Responsive
Tecnica di web design che permette alle pagine di:
- Riadattarsi automaticamente al dispositivo
- Ottimizzare la visualizzazione
- Ridurre lo scorrimento orizzontale
- Adattarsi a diverse risoluzioni

### Template
Modello base che definisce:
- Struttura del sito
- Stile grafico
- Font e colori
- Layout delle sezioni

## Elementi Funzionali

### Widget
Componente grafico dell'interfaccia che:
- Facilita l'interazione utente
- Fornisce funzionalità specifiche
- Si integra nel design complessivo

### Toggle
Elemento interattivo che:
- Funziona come interruttore
- Mostra/nasconde contenuti
- Ottimizza lo spazio della pagina

## Best Practices

### Accessibilità
- Utilizzare contrasto adeguato
- Fornire alternative testuali
- Supportare la navigazione da tastiera
- Seguire le linee guida WCAG

### Performance
- Ottimizzare le risorse
- Implementare lazy loading
- Minimizzare CSS/JS
- Gestire il caching

### SEO
- Ottimizzare per i motori di ricerca
- Strutturare correttamente i contenuti
- Utilizzare meta tag appropriati
- Gestire le performance

## Collegamenti
- [Documentazione Componenti](./components/README.md)
- [Guida allo Stile](./style/README.md)
- [Convenzioni Layout](./layout/README.md)

[Fonte: sopralerighe.org](https://www.sopralerighe.org/sito-web-glossario-tecnico/)

## introduction.md

<!-- source: introduction.md -->

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "introduction"
issues: []
discussions: []
title: Introducendo Cms
description: Introduzione a Module Cms
extends: _layouts.documentation
section: content
---

# Introducendo Cms {#introducendo-cms}

Il modulo "module_cms" è un pacchetto aggiuntivo per Laravel che fornisce funzionalità per creare e gestire un sistema di gestione dei contenuti (CMS).
## Collegamenti tra versioni di introduction.md
* [introduction.md](laravel/vendor/spatie/laravel-event-sourcing/docs/getting-familiar-with-event-sourcing/introduction.md)
* [introduction.md](laravel/vendor/spatie/laravel-event-sourcing/docs/introduction.md)
* [introduction.md](laravel/vendor/spatie/laravel-data/docs/introduction.md)
* [introduction.md](laravel/vendor/spatie/laravel-data/docs/validation/introduction.md)
* [introduction.md](laravel/modules/lang/docs/introduction.md)
* [introduction.md](laravel/modules/cms/docs/introduction.md)

## lang-link.md

<!-- source: lang-link.md -->

---
title: "lang link"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang link"
issues: []
discussions: []
---

# Collegamento alle Traduzioni del Modulo Cms

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/project_docs/).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../lang/project_docs/introduction.md)
- [Struttura delle Traduzioni](../../lang/project_docs/structure.md)
- [Gestione dei File di Lingua](../../lang/project_docs/module_lang.md)
- [Traduzioni in Filament](../../lang/project_docs/filament-translations.md) - **IMPORTANTE**: Regole per l'uso delle traduzioni nei componenti Filament

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/project_docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](laravel/modules/chart/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/reporting/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/gdpr/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/notify/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/xot/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/dental/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/user/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/ui/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/job/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/media/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/tenant/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/activity/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/patient/project_docs/lang-link.md)
* [lang-link.md](laravel/modules/cms/project_docs/lang-link.md)

## license-renamed.md

<!-- source: license-renamed.md -->

---
title: "license renamed"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "license renamed"
issues: []
discussions: []
---

The MIT License (MIT)

Copyright (c) :vendor_name <author@domain.com>

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in
all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.

## license.md

<!-- source: license.md -->

---
title: "license"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "license"
issues: []
discussions: []
---

The MIT License (MIT)

Copyright (c) :vendor_name <author@domain.com>

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in
all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.
The MIT License (MIT)

Copyright (c) :vendor_name <author@domain.com>

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in
all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.

## links.md

<!-- source: links.md -->

---
title: "links"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "links"
issues: []
discussions: []
---

//---- making documentation

https://github.com/42coders/document-templates

https://phpdox.net/getting-started.html

https://docusaurus.io/docs/installation

https://demos.themeselection.com/sneat-bootstrap-html-admin-template/documentation/laravel-introduction.html

https://github.com/FriendsOfPHP/Sami

https://larecipe.saleem.dev/docs/2.2/installation


https://docs.readthedocs.io/en/stable/tutorial/

https://www.atlantis-cms.com/docs

https://beyondco.de/docs/laravel-apidoc-generator/getting-started/documenting-your-api

https://scribe.knuckles.wtf/laravel/reference/html

mpociot/laravel-apidoc-generator


//---- competitors

https://docs.botble.com/

https://docs.getstisla.com/#/en/2.2.0/javascript/modal

https://infyom.com/open-source/

https://lavalite.org/docs/master/theme

https://filamentphp.com/

https://gohugo.io/


//--- bootstrap component
https://laravel-bootstrap-components.com/themes/liara/features










## Contenuto originale (txt)

---
title: "links"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "links"
issues: []
discussions: []
module: theme
topic: links
canonical: ../../../Themes/docs/shared-components/links-Modules.md
---

See canonical documentation: ../../../Themes/docs/shared-components/links-Modules.md

## manuale-uso-attori.md

<!-- source: manuale-uso-attori.md -->

# Manuale d'uso per attori

## Scopo

Cms gestisce pagine, contenuti, sezioni, menu e moduli tramite modelli e risorse Filament, con blocchi e rendering front office. Le policy distinguono il bypass dei ruoli di modulo dai permessi granulari.

## Attori e capacita'

| Attore | Capacita' verificata | Verifica |
|---|---|---|
| Ospite | Puo' raggiungere una pagina front office solo quando la pagina/configurazione non impone middleware di autenticazione; capacita' amministrative N/A verificato. | [PageManagementBusinessLogicTest](../tests/Feature/PageManagementBusinessLogicTest.php#L248-L258); [README](README.md). |
| Utente normale autenticato | Puo' operare sulle risorse solo con il relativo permesso (`page.*`, `page_content.*`, `section.*`, `menu.*`, `module.*`). | [PagePolicy](../app/Models/Policies/PagePolicy.php#L15-L65) e policy analoghe. |
| Utente in gruppo/ruolo | I permessi assegnati al ruolo determinano le azioni; il solo ruolo non bypassa le policy, salvo `cms::admin` o `super-admin`. | [CmsBasePolicy](../app/Models/Policies/CmsBasePolicy.php#L14-L25). |
| Admin | Il ruolo `cms::admin` ha bypass verificato su tutte le policy Cms che estendono `CmsBasePolicy`; un ruolo generico `admin` e' N/A verificato. | [CmsBasePolicy](../app/Models/Policies/CmsBasePolicy.php#L14-L25). |
| Super-admin | Bypass verificato su tutte le policy Cms che estendono `CmsBasePolicy`. | [CmsBasePolicy](../app/Models/Policies/CmsBasePolicy.php#L14-L25). |
| Operatore/moderatore | N/A verificato, salvo permessi granulari o ruolo `cms::admin` esplicitamente assegnati. | Nessun ruolo speciale Cms trovato. |

## Flussi principali

1. Un editor autorizzato apre una risorsa Cms nel pannello Filament.
2. La policy verifica `viewAny`, `view`, `create`, `update`, `delete`, `restore` o `forceDelete` per la risorsa interessata.
3. La pagina e' composta con blocchi/contenuti e puo' essere pubblicata per il rendering front office.
4. Il front office risolve la pagina e applica i middleware dichiarati dalla configurazione della pagina.

## Prerequisiti

- Modulo Cms e relative risorse/modelli disponibili.
- Utente autenticato con `cms::admin`, `super-admin` oppure permesso granulare appropriato per l'azione.
- Per una pagina pubblica: contenuto risolvibile e middleware coerente con il pubblico previsto.

## Limiti e casi non supportati

- Il ruolo generico `admin` non e' un bypass verificato.
- Un ospite non puo' essere considerato editor Cms; l'accesso front office dipende dai middleware della singola pagina.
- Un operatore/moderatore non ha capacita' Cms implicite.
- Il bypass vale per le policy che estendono `CmsBasePolicy`; non va esteso a classi non verificate.

## Riferimenti owner

- [README](README.md)
- [CmsBasePolicy](../app/Models/Policies/CmsBasePolicy.php)
- [PagePolicy](../app/Models/Policies/PagePolicy.php)
- [PageContentPolicy](../app/Models/Policies/PageContentPolicy.php)
- [SectionPolicy](../app/Models/Policies/SectionPolicy.php)
- [MenuPolicy](../app/Models/Policies/MenuPolicy.php)
- [ModulePolicy](../app/Models/Policies/ModulePolicy.php)
- [test gestione pagine](../tests/Feature/PageManagementBusinessLogicTest.php)
- [test policy](../tests/Unit/Models/Policies/PoliciesTest.php)

## mcp-configuration.md

<!-- source: mcp-configuration.md -->

---
title: "mcp configuration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "mcp configuration"
issues: []
discussions: []
---

# MCP Server Configuration - Cms Module


**Status**: ✅ Configured
**MCP Servers**: Asana, ClickUp, Filesystem, Database, Redmine (Planned)

---

title: "mcp configuration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "mcp configuration"
issues: []
discussions: []
## 📋 Overview

The Cms module's MCP configuration enables AI assistants to interact with:
- **Asana Work Graph** - Task and project management
- **ClickUp Workspace** - Advanced task workflows and time tracking
- **Redmine** - Project management (planned, requires self-hosted instance)
- **Filesystem** - Direct file access
- **Database** - SQLite queries for data inspection

---

## 🔧 Configuration

### Active MCP Servers

```json
{
  "mcpServers": {
    "asana": {
      "command": "npx",
      "args": ["mcp-remote", "https://mcp.asana.com/sse"],
      "description": "Asana Work Graph integration"
    },
    "clickup": {
      "command": "npx",
      "args": ["-y", "mcp-remote", "https://mcp.clickup.com/mcp"],
      "description": "ClickUp workspace integration"
    },
    "filesystem": {
      "command": "npx",
      "args": ["-y", "@modelcontextprotocol/server-filesystem", "./laravel"],
      "description": "Access to Cms module files"
    },
    "database": {
      "command": "npx",
      "args": ["-y", "@bytebase/dbhub"],
      "env": {
        "DATABASE_URL": "sqlite://./laravel/database/database.sqlite"
      },
      "description": "SQLite database queries"
    }
  }
}
```

---

## 🚀 Usage Examples

### Asana Integration
```bash
# Create task
"Create task in 'LaravelPizza - Cms Module' project: 'Complete blocks system implementation'"

# Update status
"Update task 'Implement page versioning' status to 'In Progress'"

# Log time
"Log 4 hours on task 'Complete blocks system implementation'"
```

### ClickUp Integration
```bash
# Create task
"Create task in 'Cms Development' space: 'Complete blocks system implementation'"

# Update status
"Update task 'Implement page versioning' status to 'In Progress'"

# Log time
"Log 4 hours on task 'Complete blocks system implementation'"
```

### Redmine Integration (Planned)
```bash
# Create issue
"Create issue in project 'Cms Module': task 'Complete blocks system implementation' (Priority: High)"
```

---

## 📊 MCP Servers Comparison

| Server | Status | Auth | Best For |
|--------|--------|------|----------|
| **Asana** | ✅ Active | OAuth | Established workflows |
| **ClickUp** | ✅ Active | OAuth | Time tracking, reports |
| **Redmine** | 🔄 Planned | API Key | Self-hosted, custom workflows |
| **Filesystem** | ✅ Active | N/A | Direct file access |
| **Database** | ✅ Active | N/A | Schema inspection |

---

## 📝 Best Practices

1. **Task Naming Convention**: Include module prefix `[Cms]`
2. **Tagging**: Use consistent tags across platforms
3. **Use Asana for**: Established workflows, team collaboration
4. **Use ClickUp for**: Time tracking, executive reports
5. **Use Redmine for**: Self-hosted requirements (when implemented)

---

## 📚 Related Documentation

- [Asana MCP Configuration](../../../../docs/mcp-asana-configuration.md)
- [ClickUp MCP Configuration](../../../../docs/mcp-clickup-configuration.md)
- [Redmine MCP Configuration](../../../../docs/mcp-redmine-configuration.md)
- [Cms Module Roadmap](./roadmap-[date].md)

---

## 🔄 Updates

- **[DATE]**: Added ClickUp support
- **[DATE]**: Planned Redmine integration
- **Servers Active**: 4 (Asana, ClickUp, Filesystem, Database)

---

**Module**: Cms (Content Management)
**MCP Version**: 2.0.0
**Last Review**: 31 Gennaio 2026

## mcp-server-recommended.md

<!-- source: mcp-server-recommended.md -->

---
title: "mcp server recommended"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "mcp server recommended"
issues: []
discussions: []
---

# MCP Server Consigliati per il Modulo Cms

## Scopo del Modulo
Gestione contenuti, pagine, menu e asset digitali del sito.

## Server MCP Consigliati
- `filesystem`: Per gestione asset, immagini, file e media.
- `fetch`: Per integrazione con API esterne (es. import/export contenuti).
- `memory`: Per caching temporaneo dei contenuti durante l'editing.

## Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] }
  }
}
```

## Note
- Estendi la configurazione se il CMS gestisce workflow avanzati o automazioni.

## metatag-population-strategy-1.md

<!-- source: metatag-population-strategy-1.md -->

---
title: "metatag population strategy 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "metatag population strategy 1"
issues: []
discussions: []
---

# Strategia di Popolamento Metatag - SaluteOra

## Panoramica

I file metatag in `config/local/saluteora/lang/{locale}/metatag.php` sono stati popolati basandosi sui contenuti delle traduzioni presenti nel tema (`Themes/One/lang/{locale}/`), seguendo una strategia di SEO e social media optimization.

## Fonti Utilizzate

### Traduzioni Tema Analizzate
- `Themes/One/lang/it/navigation.php` - Contenuti hero e navigazione
- `Themes/One/lang/it/landing.php` - Contenuti landing page
- `Themes/One/lang/en/navigation.php` - Versione inglese
- `Themes/One/lang/en/landing.php` - Versione inglese
- `Themes/One/lang/de/navigation.php` - Versione tedesca

### Contenuti Chiave Estratti

#### Titolo Principale (title)
- **IT**: "SaluteOra - Salute Orale per Gestanti"
- **EN**: "SaluteOra - Oral Health for Pregnant Women"
- **DE**: "SaluteOra - Mundgesundheit für Schwangere"

Basato su: `navigation.hero.welcome_title.label`

#### Descrizione (description)
- **IT**: "Il portale che vuole garantire alle pazienti vulnerabili in stato di gravidanza la possibilità di accedere a servizi odontoiatrici di prevenzione a titolo completamente gratuito."
- **EN**: "The portal that aims to guarantee vulnerable pregnant patients the opportunity to access preventive dental services completely free of charge."
- **DE**: "Das Portal, das schwangeren Patientinnen in vulnerablen Situationen die Möglichkeit geben möchte, auf vollständig kostenlose zahnärztliche Präventionsdienste zuzugreifen."

Basato su: `navigation.hero.welcome_subtitle.label`

## Strategia SEO Keywords

### Keywords Italiane
```
salute orale, gravidanza, gestanti, dentista, prevenzione, odontoiatria,
visite gratuite, ISEE, salute madre bambino, carie, igiene dentale,
controllo dentistico, primo trimestre
```

### Keywords Inglesi
```
oral health, pregnancy, pregnant women, dentist, prevention, dentistry,
free visits, ISEE, mother baby health, cavities, dental hygiene,
dental checkup, first trimester
```

### Keywords Tedesche
```
mundgesundheit, schwangerschaft, schwangere, zahnarzt, prävention,
zahnmedizin, kostenlose besuche, ISEE, mutter baby gesundheit, karies,
zahnhygiene, zahnkontrolle, erstes trimester
```

## Metadati Social Media

### Open Graph
- **og_type**: "website"
- **og_site_name**: Nome completo del progetto localizzato
- **og_locale**: Locale specifico (it_IT, en_US, de_DE)

### Twitter Cards
- **twitter_card**: "summary_large_image"
- **twitter_site**: "@saluteora"
- **twitter_creator**: "@saluteora"

### Immagini
- **image**: "/img/logo.png" - Logo del progetto

## Informazioni Progetto

### Autore (author)
- **IT**: "Progetto SaluteOra - ANDI, INMP, COI"
- **EN**: "SaluteOra Project - ANDI, INMP, COI"
- **DE**: "SaluteOra Projekt - ANDI, INMP, COI"

Basato sui partner del progetto identificati nelle traduzioni.

### Partner Identificati
- **ANDI**: Fondazione ANDI (Associazione Nazionale Dentisti Italiani)
- **INMP**: Istituto Nazionale per la promozione della salute delle popolazioni Migranti e per il contrasto delle malattie della Povertà
- **COI**: Cooperazione Odontoiatrica Internazionale

## Configurazioni Tecniche

### Robots
- **robots**: "index, follow" - Permette indicizzazione completa

### Localizzazione
- **locale**: Locale specifico per ogni lingua
- **canonical**: Vuoto (da popolare dinamicamente)

### Tipo Contenuto
- **type**: "website" - Tipo di contenuto principale
- **sitename**: "SaluteOra" - Nome breve del sito

## Utilizzo nei Template

I metatag vengono utilizzati nel componente `Modules\Cms\app\View\Components\Metatags.php` che li rende disponibili nei template Blade:

```blade
<meta name="description" content="{{ $metatags['description'] }}">
<meta name="keywords" content="{{ $metatags['keywords'] }}">
<meta name="author" content="{{ $metatags['author'] }}">
<meta property="og:title" content="{{ $metatags['title'] }}">
<meta property="og:description" content="{{ $metatags['description'] }}">
```

## Best Practices Applicate

### SEO
1. **Titoli descrittivi** con parole chiave principali
2. **Descrizioni accattivanti** che spiegano il valore del servizio
3. **Keywords strategiche** basate sul target e contenuto
4. **Localizzazione completa** per ogni mercato

### Social Media
1. **Open Graph completo** per Facebook/LinkedIn
2. **Twitter Cards** per condivisioni Twitter
3. **Immagini appropriate** per preview social
4. **Contenuti localizzati** per ogni lingua

### Accessibilità
1. **Contenuti chiari** e comprensibili
2. **Descrizioni complete** del servizio
3. **Informazioni di contesto** sui partner

## Manutenzione

### Aggiornamenti Necessari
- Aggiornare keywords se cambiano i servizi
- Modificare descrizioni se cambia il focus del progetto
- Aggiungere nuove lingue se necessario
- Aggiornare informazioni partner se cambiano

### Monitoraggio
- Verificare performance SEO con Google Search Console
- Monitorare condivisioni social media
- Controllare preview dei link sui vari social network

## Collegamenti
- [Componente Metatags](../app/View/Components/Metatags.php)
- [Template Metatags](../resources/views/components/metatags.blade.php)
- [Traduzioni Tema IT](../../../Themes/One/lang/it/)
- [Traduzioni Tema EN](../../../Themes/One/lang/en/)
- [Traduzioni Tema DE](../../../Themes/One/lang/de/)

*Implementazione completata: gennaio 2025*

## metatag-population-strategy_1.md

<!-- source: metatag-population-strategy_1.md -->

---
title: "metatag population strategy 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "metatag population strategy 1"
issues: []
discussions: []
---

# Strategia di Popolamento Metatag - <nome progetto>

## Panoramica

I file metatag in `config/local/<nome progetto>/lang/{locale}/metatag.php` sono stati popolati basandosi sui contenuti delle traduzioni presenti nel tema (`Themes/One/lang/{locale}/`), seguendo una strategia di SEO e social media optimization.

## Fonti Utilizzate

### Traduzioni Tema Analizzate
- `Themes/One/lang/it/navigation.php` - Contenuti hero e navigazione
- `Themes/One/lang/it/landing.php` - Contenuti landing page
- `Themes/One/lang/en/navigation.php` - Versione inglese
- `Themes/One/lang/en/landing.php` - Versione inglese  
- `Themes/One/lang/de/navigation.php` - Versione tedesca

### Contenuti Chiave Estratti

#### Titolo Principale (title)
- **IT**: "<nome progetto> - Salute Orale per Gestanti"
- **EN**: "<nome progetto> - Oral Health for Pregnant Women"
- **DE**: "<nome progetto> - Mundgesundheit für Schwangere"

Basato su: `navigation.hero.welcome_title.label`

#### Descrizione (description)
- **IT**: "Il portale che vuole garantire alle pazienti vulnerabili in stato di gravidanza la possibilità di accedere a servizi odontoiatrici di prevenzione a titolo completamente gratuito."
- **EN**: "The portal that aims to guarantee vulnerable pregnant patients the opportunity to access preventive dental services completely free of charge."
- **DE**: "Das Portal, das schwangeren Patientinnen in vulnerablen Situationen die Möglichkeit geben möchte, auf vollständig kostenlose zahnärztliche Präventionsdienste zuzugreifen."

Basato su: `navigation.hero.welcome_subtitle.label`

## Strategia SEO Keywords

### Keywords Italiane
```
salute orale, gravidanza, gestanti, dentista, prevenzione, odontoiatria, 
visite gratuite, ISEE, salute madre bambino, carie, igiene dentale, 
controllo dentistico, primo trimestre
```

### Keywords Inglesi
```
oral health, pregnancy, pregnant women, dentist, prevention, dentistry, 
free visits, ISEE, mother baby health, cavities, dental hygiene, 
dental checkup, first trimester
```

### Keywords Tedesche
```
mundgesundheit, schwangerschaft, schwangere, zahnarzt, prävention, 
zahnmedizin, kostenlose besuche, ISEE, mutter baby gesundheit, karies, 
zahnhygiene, zahnkontrolle, erstes trimester
```

## Metadati Social Media

### Open Graph
- **og_type**: "website"
- **og_site_name**: Nome completo del progetto localizzato
- **og_locale**: Locale specifico (it_IT, en_US, de_DE)

### Twitter Cards
- **twitter_card**: "summary_large_image"
- **twitter_site**: "@<nome progetto>"
- **twitter_creator**: "@<nome progetto>"

### Immagini
- **image**: "/img/logo.png" - Logo del progetto

## Informazioni Progetto

### Autore (author)
- **IT**: "Progetto <nome progetto> - ANDI, INMP, COI"
- **EN**: "<nome progetto> Project - ANDI, INMP, COI"  
- **DE**: "<nome progetto> Projekt - ANDI, INMP, COI"

Basato sui partner del progetto identificati nelle traduzioni.

### Partner Identificati
- **ANDI**: Fondazione ANDI (Associazione Nazionale Dentisti Italiani)
- **INMP**: Istituto Nazionale per la promozione della salute delle popolazioni Migranti e per il contrasto delle malattie della Povertà
- **COI**: Cooperazione Odontoiatrica Internazionale

## Configurazioni Tecniche

### Robots
- **robots**: "index, follow" - Permette indicizzazione completa

### Localizzazione
- **locale**: Locale specifico per ogni lingua
- **canonical**: Vuoto (da popolare dinamicamente)

### Tipo Contenuto
- **type**: "website" - Tipo di contenuto principale
- **sitename**: "<nome progetto>" - Nome breve del sito

## Utilizzo nei Template

I metatag vengono utilizzati nel componente `Modules\Cms\app\View\Components\Metatags.php` che li rende disponibili nei template Blade:

```blade
<meta name="description" content="{{ $metatags['description'] }}">
<meta name="keywords" content="{{ $metatags['keywords'] }}">
<meta name="author" content="{{ $metatags['author'] }}">
<meta property="og:title" content="{{ $metatags['title'] }}">
<meta property="og:description" content="{{ $metatags['description'] }}">
```

## Best Practices Applicate

### SEO
1. **Titoli descrittivi** con parole chiave principali
2. **Descrizioni accattivanti** che spiegano il valore del servizio
3. **Keywords strategiche** basate sul target e contenuto
4. **Localizzazione completa** per ogni mercato

### Social Media
1. **Open Graph completo** per Facebook/LinkedIn
2. **Twitter Cards** per condivisioni Twitter
3. **Immagini appropriate** per preview social
4. **Contenuti localizzati** per ogni lingua

### Accessibilità
1. **Contenuti chiari** e comprensibili
2. **Descrizioni complete** del servizio
3. **Informazioni di contesto** sui partner

## Manutenzione

### Aggiornamenti Necessari
- Aggiornare keywords se cambiano i servizi
- Modificare descrizioni se cambia il focus del progetto  
- Aggiungere nuove lingue se necessario
- Aggiornare informazioni partner se cambiano

### Monitoraggio
- Verificare performance SEO con Google Search Console
- Monitorare condivisioni social media
- Controllare preview dei link sui vari social network

## Collegamenti
- [Componente Metatags](../app/View/Components/Metatags.php)
- [Template Metatags](../resources/views/components/metatags.blade.php)
- [Traduzioni Tema IT](../../../Themes/One/lang/it/)
- [Traduzioni Tema EN](../../../Themes/One/lang/en/)
- [Traduzioni Tema DE](../../../Themes/One/lang/de/)

*Implementazione completata: gennaio 2025*

## metodi-duplicati-analisi.md

<!-- source: metodi-duplicati-analisi.md -->

---
title: "Metodi Duplicati Analisi"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "Metodi Duplicati Analisi"
issues: []
discussions: []
module: theme
topic: METODI-DUPLICATI-ANALISI
canonical: ../../../Themes/docs/shared-components/metodi_duplicati_analisi.md
---

See canonical documentation: ../../../Themes/docs/shared-components/metodi_duplicati_analisi.md

## metodi_duplicati_analisi.md

<!-- source: metodi_duplicati_analisi.md -->

---
title: "Metodi Duplicati Analisi"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "Metodi Duplicati Analisi"
issues: []
discussions: []
module: theme
topic: METODI_DUPLICATI_ANALISI
canonical: ../../../Themes/docs/shared-components/metodi_duplicati_analisi.md
---

See canonical documentation: ../../../Themes/docs/shared-components/metodi_duplicati_analisi.md

## optimization-recommendations-1.md

<!-- source: optimization-recommendations-1.md -->

---
title: "optimization recommendations 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "optimization recommendations 1"
issues: []
discussions: []
---

# Raccomandazioni di Ottimizzazione - Modulo Cms

## 🎯 Stato Attuale e Analisi

### ✅ PUNTI DI FORZA

#### Content Management Completo
- **Gestione pagine**: Sistema completo per pagine dinamiche
- **Block System**: Sistema blocchi riutilizzabili
- **SEO Integration**: Meta tags e ottimizzazioni SEO
- **Multi-language**: Supporto traduzioni contenuti

#### Filament Integration
- **Admin Interface**: Pannello amministrazione contenuti
- **WYSIWYG Editor**: Editor visuale integrato
- **Media Management**: Gestione media e allegati
- **Preview System**: Anteprima contenuti

### ⚠️ AREE DI MIGLIORAMENTO CRITICHE

#### 1. Riusabilità Compromessa (CRITICO)
- **194+ occorrenze hardcoded** di "saluteora"
- **Path assoluti** in configurazioni e esempi
- **Content specifico** per SaluteOra in examples
- **URL hardcoded** in documentazione

#### 2. Documentazione Frammentata (IMPORTANTE)
- **File sparsi** senza organizzazione logica
- **Duplicazioni** tra file simili
- **Guide obsolete** non aggiornate
- **Esempi** troppo specifici per il dominio sanitario

#### 3. Performance da Ottimizzare (NORMALE)
- **Content loading**: Query N+1 potenziali
- **Media handling**: Mancanza ottimizzazioni immagini
- **Caching**: Sistema caching basilare

## 🔧 RACCOMANDAZIONI IMMEDIATE

### 1. Riusabilità Enhancement (CRITICO - 3 ore)

#### Generalizzazione Content Examples
```php
// ❌ PROBLEMI ATTUALI
'title' => 'Servizi Sanitari SaluteOra',
'content' => 'Benvenuti nel nostro studio medico...',
'url' => 'https://saluteora.com/servizi'

// ✅ SOLUZIONI
'title' => 'Servizi {{business_type}} {{app_name}}',
'content' => 'Benvenuti nella nostra {{organization_type}}...',
'url' => 'https://{{app_domain}}/servizi'
```

#### Configuration Generalization
```php
// config/cms.php - Configurazioni dinamiche
return [
    'site' => [
        'name' => config('app.name'),
        'domain' => config('app.domain'),
        'business_type' => config('app.business_type', 'organization'),
    ],

    'content' => [
        'default_templates' => [
            'homepage' => 'cms::templates.homepage',
            'services' => 'cms::templates.services',
            'about' => 'cms::templates.about',
        ],
    ],

    'seo' => [
        'default_meta' => [
            'title' => config('app.name') . ' - {{page_title}}',
            'description' => 'Servizi di qualità da {{app_name}}',
        ],
    ],
];
```

#### Content Templates Generalization
```blade
{{-- templates/services.blade.php --}}
<x-cms::page>
    <x-cms::hero
        title="I nostri servizi"
        subtitle="Scopri tutti i servizi offerti da {{ config('app.name') }}"
    />

    <x-cms::services-grid
        :services="$services"
        business-type="{{ config('app.business_type', 'organization') }}"
    />
</x-cms::page>
```

### 2. Documentation Restructuring (IMPORTANTE - 4 ore)

#### Struttura Target Proposta
```
Cms/docs/
├── README.md (overview, max 100 righe)
├── content-management/
│   ├── README.md
│   ├── pages.md
│   ├── blocks.md
│   ├── templates.md
│   └── media.md
├── admin-interface/
│   ├── README.md
│   ├── filament-resources.md
│   ├── wysiwyg-editor.md
│   └── content-preview.md
├── seo/
│   ├── README.md
│   ├── meta-tags.md
│   ├── sitemap.md
│   └── structured-data.md
├── theming/
│   ├── README.md
│   ├── template-system.md
│   ├── blade-components.md
│   └── css-framework.md
├── integration/
│   ├── README.md
│   ├── media-integration.md
│   ├── user-integration.md
│   └── notification-integration.md
└── troubleshooting/
    ├── README.md
    ├── common-errors.md
    ├── performance.md
    └── deployment.md
```

#### File da Consolidare
1. **Content Management**: 8+ file → `content-management/`
2. **Frontend/UI**: 12+ file → `theming/`
3. **Implementation**: 6+ file → `integration/`
4. **Blocks**: 4+ file → `content-management/blocks.md`

### 3. Performance Optimization (NORMALE - 2 ore)

#### Content Caching Strategy
```php
/**
 * Enhanced content caching system
 */
class ContentCacheService
{
    protected int $defaultTtl = 3600; // 1 ora
    protected string $cachePrefix = 'cms_content_';

    public function getCachedPage(string $slug): ?Page
    {
        $cacheKey = $this->cachePrefix . 'page_' . $slug;

        return cache()->remember($cacheKey, $this->defaultTtl, function () use ($slug) {
            return Page::with(['blocks', 'media', 'seo'])
                ->where('slug', $slug)
                ->where('is_published', true)
                ->first();
        });
    }

    public function invalidatePageCache(string $slug): void
    {
        cache()->forget($this->cachePrefix . 'page_' . $slug);
    }

    public function warmupCache(): void
    {
        Page::published()->chunk(50, function ($pages) {
            foreach ($pages as $page) {
                $this->getCachedPage($page->slug);
            }
        });
    }
}
```

#### Media Optimization
```php
/**
 * Media optimization service
 */
class MediaOptimizationService
{
    public function optimizeImage(string $path): string
    {
        // Implementare ottimizzazione immagini
        return $this->resizeAndCompress($path);
    }

    public function generateResponsiveImages(string $path): array
    {
        // Generare immagini responsive
        return $this->createBreakpoints($path);
    }
}
```

### 4. SEO Enhancement (OPZIONALE - 2 ore)

#### Structured Data Implementation
```php
/**
 * Enhanced SEO service with structured data
 */
class SeoService
{
    public function generateStructuredData(Page $page): array
    {
        $businessType = config('app.business_type', 'Organization');

        return [
            '@context' => 'https://schema.org',
            '@type' => $businessType,
            'name' => config('app.name'),
            'url' => config('app.url'),
            'description' => $page->meta_description,
            'mainEntity' => [
                '@type' => 'WebPage',
                'name' => $page->title,
                'description' => $page->meta_description,
                'url' => url($page->slug),
            ],
        ];
    }
}
```

## 📊 METRICHE DI SUCCESSO

### Riusabilità
- [ ] **0 occorrenze** hardcoded project-specific
- [ ] **100% configurazioni** dinamiche
- [ ] **Template** project-agnostic
- [ ] **Script check** passa senza errori

### Performance
- [ ] **Page loading** < 200ms con caching
- [ ] **Media optimization** 60% riduzione size
- [ ] **SEO score** > 90/100
- [ ] **Memory usage** < 80MB per operazioni standard

### Documentation
- [ ] **Struttura organizzata** per aree funzionali
- [ ] **Guide pratiche** per content manager
- [ ] **API documentation** completa
- [ ] **Examples** generici ma utili

## 🚀 PIANO DI IMPLEMENTAZIONE

### Sprint 1 (3 ore) - CRITICO
1. **Generalizzare** tutti gli hardcoding in documentazione
2. **Aggiornare** configurazioni per essere dinamiche
3. **Modificare** template examples

### Sprint 2 (4 ore) - IMPORTANTE
1. **Ristrutturare** documentazione in categorie
2. **Consolidare** file duplicati
3. **Aggiornare** README con overview essenziale

### Sprint 3 (2 ore) - NORMALE
1. **Implementare** caching avanzato
2. **Ottimizzare** media handling
3. **Migliorare** SEO features

## 🔍 CONTROLLI DI QUALITÀ

### Pre-Implementazione
```bash
# Verifica hardcoding
grep -r -i "saluteora" Modules/Cms/ --include="*.md" | wc -l

# Conta file documentazione
find Modules/Cms/docs -name "*.md" | wc -l
```

### Post-Implementazione
```bash
# Riusabilità
./bashscripts/check_module_reusability.sh

# Performance
php artisan cms:benchmark

# SEO check
php artisan cms:seo-audit
```

## 🎯 PRIORITÀ

1. **CRITICO**: Generalizzazione content e config (riusabilità)
2. **IMPORTANTE**: Documentation restructuring (manutenibilità)
3. **NORMALE**: Performance optimization (UX)
4. **OPZIONALE**: SEO enhancement (marketing)

## 💡 CONSIDERAZIONI SPECIALI

### Mantenere Eccellenze
- **NON modificare** l'architettura content management (solida)
- **NON toccare** il sistema blocchi (ben progettato)
- **NON alterare** l'integrazione Filament (funzionante)

### Focus Miglioramenti
- **Solo** generalizzare content specifico SaluteOra
- **Solo** ottimizzare performance dove necessario
- **Solo** riorganizzare documentazione frammentata

### Business Agnostic Approach
- Rendere il modulo utilizzabile per **qualsiasi tipo di business**
- **Non solo sanitario**: e-commerce, servizi, consulenza, etc.
- **Template generici** ma personalizzabili
- **Configuration-driven** content types

## Collegamenti

- [Analisi Moduli Globale](../../../../docs/modules_analysis_and_optimization.md)
- [Content Management Guide](content-management/)
- [SEO Best Practices](seo/)

*

## optimization-recommendations.md

<!-- source: optimization-recommendations.md -->

---
title: "optimization recommendations"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "optimization recommendations"
issues: []
discussions: []
---

# Raccomandazioni di Ottimizzazione - Modulo Cms

## 🎯 Stato Attuale e Analisi

### ✅ PUNTI DI FORZA

#### Content Management Completo
- **Gestione pagine**: Sistema completo per pagine dinamiche
- **Block System**: Sistema blocchi riutilizzabili
- **SEO Integration**: Meta tags e ottimizzazioni SEO
- **Multi-language**: Supporto traduzioni contenuti

#### Filament Integration
- **Admin Interface**: Pannello amministrazione contenuti
- **WYSIWYG Editor**: Editor visuale integrato
- **Media Management**: Gestione media e allegati
- **Preview System**: Anteprima contenuti

### ⚠️ AREE DI MIGLIORAMENTO CRITICHE

#### 1. Riusabilità Compromessa (CRITICO)
- **194+ occorrenze hardcoded** di "<nome progetto>" 
- **Path assoluti** in configurazioni e esempi
- **Content specifico** per <main module> in examples
- **URL hardcoded** in documentazione

#### 2. Documentazione Frammentata (IMPORTANTE)
- **File sparsi** senza organizzazione logica
- **Duplicazioni** tra file simili
- **Guide obsolete** non aggiornate
- **Esempi** troppo specifici per il dominio sanitario

#### 3. Performance da Ottimizzare (NORMALE)
- **Content loading**: Query N+1 potenziali
- **Media handling**: Mancanza ottimizzazioni immagini
- **Caching**: Sistema caching basilare

## 🔧 RACCOMANDAZIONI IMMEDIATE

### 1. Riusabilità Enhancement (CRITICO - 3 ore)

#### Generalizzazione Content Examples
```php
// ❌ PROBLEMI ATTUALI
'title' => 'Servizi Sanitari <main module>',
'content' => 'Benvenuti nel nostro studio medico...',
'url' => 'https://<nome progetto>.com/servizi'

// ✅ SOLUZIONI
'title' => 'Servizi {{business_type}} {{app_name}}',
'content' => 'Benvenuti nella nostra {{organization_type}}...',
'url' => 'https://{{app_domain}}/servizi'
```

#### Configuration Generalization
```php
// config/cms.php - Configurazioni dinamiche
return [
    'site' => [
        'name' => config('app.name'),
        'domain' => config('app.domain'),
        'business_type' => config('app.business_type', 'organization'),
    ],
    
    'content' => [
        'default_templates' => [
            'homepage' => 'cms::templates.homepage',
            'services' => 'cms::templates.services',
            'about' => 'cms::templates.about',
        ],
    ],
    
    'seo' => [
        'default_meta' => [
            'title' => config('app.name') . ' - {{page_title}}',
            'description' => 'Servizi di qualità da {{app_name}}',
        ],
    ],
];
```

#### Content Templates Generalization
```blade
{{-- templates/services.blade.php --}}
<x-cms::page>
    <x-cms::hero 
        title="I nostri servizi"
        subtitle="Scopri tutti i servizi offerti da {{ config('app.name') }}"
    />
    
    <x-cms::services-grid 
        :services="$services"
        business-type="{{ config('app.business_type', 'organization') }}"
    />
</x-cms::page>
```

### 2. Documentation Restructuring (IMPORTANTE - 4 ore)

#### Struttura Target Proposta
```
Cms/docs/
├── README.md (overview, max 100 righe)
├── content-management/
│   ├── README.md
│   ├── pages.md
│   ├── blocks.md
│   ├── templates.md
│   └── media.md
├── admin-interface/
│   ├── README.md
│   ├── filament-resources.md
│   ├── wysiwyg-editor.md
│   └── content-preview.md
├── seo/
│   ├── README.md
│   ├── meta-tags.md
│   ├── sitemap.md
│   └── structured-data.md
├── theming/
│   ├── README.md
│   ├── template-system.md
│   ├── blade-components.md
│   └── css-framework.md
├── integration/
│   ├── README.md
│   ├── media-integration.md
│   ├── user-integration.md
│   └── notification-integration.md
└── troubleshooting/
    ├── README.md
    ├── common-errors.md
    ├── performance.md
    └── deployment.md
```

#### File da Consolidare
1. **Content Management**: 8+ file → `content-management/`
2. **Frontend/UI**: 12+ file → `theming/`
3. **Implementation**: 6+ file → `integration/`
4. **Blocks**: 4+ file → `content-management/blocks.md`

### 3. Performance Optimization (NORMALE - 2 ore)

#### Content Caching Strategy
```php
/**
 * Enhanced content caching system
 */
class ContentCacheService
{
    protected int $defaultTtl = 3600; // 1 ora
    protected string $cachePrefix = 'cms_content_';

    public function getCachedPage(string $slug): ?Page
    {
        $cacheKey = $this->cachePrefix . 'page_' . $slug;
        
        return cache()->remember($cacheKey, $this->defaultTtl, function () use ($slug) {
            return Page::with(['blocks', 'media', 'seo'])
                ->where('slug', $slug)
                ->where('is_published', true)
                ->first();
        });
    }

    public function invalidatePageCache(string $slug): void
    {
        cache()->forget($this->cachePrefix . 'page_' . $slug);
    }

    public function warmupCache(): void
    {
        Page::published()->chunk(50, function ($pages) {
            foreach ($pages as $page) {
                $this->getCachedPage($page->slug);
            }
        });
    }
}
```

#### Media Optimization
```php
/**
 * Media optimization service
 */
class MediaOptimizationService
{
    public function optimizeImage(string $path): string
    {
        // Implementare ottimizzazione immagini
        return $this->resizeAndCompress($path);
    }

    public function generateResponsiveImages(string $path): array
    {
        // Generare immagini responsive
        return $this->createBreakpoints($path);
    }
}
```

### 4. SEO Enhancement (OPZIONALE - 2 ore)

#### Structured Data Implementation
```php
/**
 * Enhanced SEO service with structured data
 */
class SeoService
{
    public function generateStructuredData(Page $page): array
    {
        $businessType = config('app.business_type', 'Organization');
        
        return [
            '@context' => 'https://schema.org',
            '@type' => $businessType,
            'name' => config('app.name'),
            'url' => config('app.url'),
            'description' => $page->meta_description,
            'mainEntity' => [
                '@type' => 'WebPage',
                'name' => $page->title,
                'description' => $page->meta_description,
                'url' => url($page->slug),
            ],
        ];
    }
}
```

## 📊 METRICHE DI SUCCESSO

### Riusabilità
- [ ] **0 occorrenze** hardcoded project-specific
- [ ] **100% configurazioni** dinamiche
- [ ] **Template** project-agnostic
- [ ] **Script check** passa senza errori

### Performance
- [ ] **Page loading** < 200ms con caching
- [ ] **Media optimization** 60% riduzione size
- [ ] **SEO score** > 90/100
- [ ] **Memory usage** < 80MB per operazioni standard

### Documentation
- [ ] **Struttura organizzata** per aree funzionali
- [ ] **Guide pratiche** per content manager
- [ ] **API documentation** completa
- [ ] **Examples** generici ma utili

## 🚀 PIANO DI IMPLEMENTAZIONE

### Sprint 1 (3 ore) - CRITICO
1. **Generalizzare** tutti gli hardcoding in documentazione
2. **Aggiornare** configurazioni per essere dinamiche
3. **Modificare** template examples

### Sprint 2 (4 ore) - IMPORTANTE
1. **Ristrutturare** documentazione in categorie
2. **Consolidare** file duplicati
3. **Aggiornare** README con overview essenziale

### Sprint 3 (2 ore) - NORMALE
1. **Implementare** caching avanzato
2. **Ottimizzare** media handling
3. **Migliorare** SEO features

## 🔍 CONTROLLI DI QUALITÀ

### Pre-Implementazione
```bash
# Verifica hardcoding
grep -r -i "<nome progetto>" Modules/Cms/ --include="*.md" | wc -l

# Conta file documentazione
find Modules/Cms/docs -name "*.md" | wc -l
```

### Post-Implementazione
```bash
# Riusabilità
./bashscripts/check_module_reusability.sh

# Performance
php artisan cms:benchmark

# SEO check
php artisan cms:seo-audit
```

## 🎯 PRIORITÀ

1. **CRITICO**: Generalizzazione content e config (riusabilità)
2. **IMPORTANTE**: Documentation restructuring (manutenibilità)
3. **NORMALE**: Performance optimization (UX)
4. **OPZIONALE**: SEO enhancement (marketing)

## 💡 CONSIDERAZIONI SPECIALI

### Mantenere Eccellenze
- **NON modificare** l'architettura content management (solida)
- **NON toccare** il sistema blocchi (ben progettato)
- **NON alterare** l'integrazione Filament (funzionante)

### Focus Miglioramenti
- **Solo** generalizzare content specifico <main module>
- **Solo** ottimizzare performance dove necessario
- **Solo** riorganizzare documentazione frammentata

### Business Agnostic Approach
- Rendere il modulo utilizzabile per **qualsiasi tipo di business**
- **Non solo sanitario**: e-commerce, servizi, consulenza, etc.
- **Template generici** ma personalizzabili
- **Configuration-driven** content types

## Collegamenti

- [Analisi Moduli Globale](../../../../docs/modules_analysis_and_optimization.md)
- [Content Management Guide](content-management/)
- [SEO Best Practices](seo/)

## optimization-recommendations_1.md

<!-- source: optimization-recommendations_1.md -->

---
title: "optimization recommendations 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "optimization recommendations 1"
issues: []
discussions: []
---

# Raccomandazioni di Ottimizzazione - Modulo Cms

## 🎯 Stato Attuale e Analisi

### ✅ PUNTI DI FORZA

#### Content Management Completo
- **Gestione pagine**: Sistema completo per pagine dinamiche
- **Block System**: Sistema blocchi riutilizzabili
- **SEO Integration**: Meta tags e ottimizzazioni SEO
- **Multi-language**: Supporto traduzioni contenuti

#### Filament Integration
- **Admin Interface**: Pannello amministrazione contenuti
- **WYSIWYG Editor**: Editor visuale integrato
- **Media Management**: Gestione media e allegati
- **Preview System**: Anteprima contenuti

### ⚠️ AREE DI MIGLIORAMENTO CRITICHE

#### 1. Riusabilità Compromessa (CRITICO)
- **194+ occorrenze hardcoded** di "<nome progetto>" 
- **Path assoluti** in configurazioni e esempi
- **Content specifico** per <nome progetto> in examples
- **URL hardcoded** in documentazione

#### 2. Documentazione Frammentata (IMPORTANTE)
- **File sparsi** senza organizzazione logica
- **Duplicazioni** tra file simili
- **Guide obsolete** non aggiornate
- **Esempi** troppo specifici per il dominio sanitario

#### 3. Performance da Ottimizzare (NORMALE)
- **Content loading**: Query N+1 potenziali
- **Media handling**: Mancanza ottimizzazioni immagini
- **Caching**: Sistema caching basilare

## 🔧 RACCOMANDAZIONI IMMEDIATE

### 1. Riusabilità Enhancement (CRITICO - 3 ore)

#### Generalizzazione Content Examples
```php
// ❌ PROBLEMI ATTUALI
'title' => 'Servizi Sanitari <nome progetto>',
'content' => 'Benvenuti nel nostro studio medico...',
'url' => 'https://<nome progetto>.com/servizi'

// ✅ SOLUZIONI
'title' => 'Servizi {{business_type}} {{app_name}}',
'content' => 'Benvenuti nella nostra {{organization_type}}...',
'url' => 'https://{{app_domain}}/servizi'
```

#### Configuration Generalization
```php
// config/cms.php - Configurazioni dinamiche
return [
    'site' => [
        'name' => config('app.name'),
        'domain' => config('app.domain'),
        'business_type' => config('app.business_type', 'organization'),
    ],
    
    'content' => [
        'default_templates' => [
            'homepage' => 'cms::templates.homepage',
            'services' => 'cms::templates.services',
            'about' => 'cms::templates.about',
        ],
    ],
    
    'seo' => [
        'default_meta' => [
            'title' => config('app.name') . ' - {{page_title}}',
            'description' => 'Servizi di qualità da {{app_name}}',
        ],
    ],
];
```

#### Content Templates Generalization
```blade
{{-- templates/services.blade.php --}}
<x-cms::page>
    <x-cms::hero 
        title="I nostri servizi"
        subtitle="Scopri tutti i servizi offerti da {{ config('app.name') }}"
    />
    
    <x-cms::services-grid 
        :services="$services"
        business-type="{{ config('app.business_type', 'organization') }}"
    />
</x-cms::page>
```

### 2. Documentation Restructuring (IMPORTANTE - 4 ore)

#### Struttura Target Proposta
```
Cms/docs/
├── README.md (overview, max 100 righe)
├── content-management/
│   ├── README.md
│   ├── pages.md
│   ├── blocks.md
│   ├── templates.md
│   └── media.md
├── admin-interface/
│   ├── README.md
│   ├── filament-resources.md
│   ├── wysiwyg-editor.md
│   └── content-preview.md
├── seo/
│   ├── README.md
│   ├── meta-tags.md
│   ├── sitemap.md
│   └── structured-data.md
├── theming/
│   ├── README.md
│   ├── template-system.md
│   ├── blade-components.md
│   └── css-framework.md
├── integration/
│   ├── README.md
│   ├── media-integration.md
│   ├── user-integration.md
│   └── notification-integration.md
└── troubleshooting/
    ├── README.md
    ├── common-errors.md
    ├── performance.md
    └── deployment.md
```

#### File da Consolidare
1. **Content Management**: 8+ file → `content-management/`
2. **Frontend/UI**: 12+ file → `theming/`
3. **Implementation**: 6+ file → `integration/`
4. **Blocks**: 4+ file → `content-management/blocks.md`

### 3. Performance Optimization (NORMALE - 2 ore)

#### Content Caching Strategy
```php
/**
 * Enhanced content caching system
 */
class ContentCacheService
{
    protected int $defaultTtl = 3600; // 1 ora
    protected string $cachePrefix = 'cms_content_';

    public function getCachedPage(string $slug): ?Page
    {
        $cacheKey = $this->cachePrefix . 'page_' . $slug;
        
        return cache()->remember($cacheKey, $this->defaultTtl, function () use ($slug) {
            return Page::with(['blocks', 'media', 'seo'])
                ->where('slug', $slug)
                ->where('is_published', true)
                ->first();
        });
    }

    public function invalidatePageCache(string $slug): void
    {
        cache()->forget($this->cachePrefix . 'page_' . $slug);
    }

    public function warmupCache(): void
    {
        Page::published()->chunk(50, function ($pages) {
            foreach ($pages as $page) {
                $this->getCachedPage($page->slug);
            }
        });
    }
}
```

#### Media Optimization
```php
/**
 * Media optimization service
 */
class MediaOptimizationService
{
    public function optimizeImage(string $path): string
    {
        // Implementare ottimizzazione immagini
        return $this->resizeAndCompress($path);
    }

    public function generateResponsiveImages(string $path): array
    {
        // Generare immagini responsive
        return $this->createBreakpoints($path);
    }
}
```

### 4. SEO Enhancement (OPZIONALE - 2 ore)

#### Structured Data Implementation
```php
/**
 * Enhanced SEO service with structured data
 */
class SeoService
{
    public function generateStructuredData(Page $page): array
    {
        $businessType = config('app.business_type', 'Organization');
        
        return [
            '@context' => 'https://schema.org',
            '@type' => $businessType,
            'name' => config('app.name'),
            'url' => config('app.url'),
            'description' => $page->meta_description,
            'mainEntity' => [
                '@type' => 'WebPage',
                'name' => $page->title,
                'description' => $page->meta_description,
                'url' => url($page->slug),
            ],
        ];
    }
}
```

## 📊 METRICHE DI SUCCESSO

### Riusabilità
- [ ] **0 occorrenze** hardcoded project-specific
- [ ] **100% configurazioni** dinamiche
- [ ] **Template** project-agnostic
- [ ] **Script check** passa senza errori

### Performance
- [ ] **Page loading** < 200ms con caching
- [ ] **Media optimization** 60% riduzione size
- [ ] **SEO score** > 90/100
- [ ] **Memory usage** < 80MB per operazioni standard

### Documentation
- [ ] **Struttura organizzata** per aree funzionali
- [ ] **Guide pratiche** per content manager
- [ ] **API documentation** completa
- [ ] **Examples** generici ma utili

## 🚀 PIANO DI IMPLEMENTAZIONE

### Sprint 1 (3 ore) - CRITICO
1. **Generalizzare** tutti gli hardcoding in documentazione
2. **Aggiornare** configurazioni per essere dinamiche
3. **Modificare** template examples

### Sprint 2 (4 ore) - IMPORTANTE
1. **Ristrutturare** documentazione in categorie
2. **Consolidare** file duplicati
3. **Aggiornare** README con overview essenziale

### Sprint 3 (2 ore) - NORMALE
1. **Implementare** caching avanzato
2. **Ottimizzare** media handling
3. **Migliorare** SEO features

## 🔍 CONTROLLI DI QUALITÀ

### Pre-Implementazione
```bash
# Verifica hardcoding
grep -r -i "<nome progetto>" Modules/Cms/ --include="*.md" | wc -l

# Conta file documentazione
find Modules/Cms/docs -name "*.md" | wc -l
```

### Post-Implementazione
```bash
# Riusabilità
./bashscripts/check_module_reusability.sh

# Performance
php artisan cms:benchmark

# SEO check
php artisan cms:seo-audit
```

## 🎯 PRIORITÀ

1. **CRITICO**: Generalizzazione content e config (riusabilità)
2. **IMPORTANTE**: Documentation restructuring (manutenibilità)
3. **NORMALE**: Performance optimization (UX)
4. **OPZIONALE**: SEO enhancement (marketing)

## 💡 CONSIDERAZIONI SPECIALI

### Mantenere Eccellenze
- **NON modificare** l'architettura content management (solida)
- **NON toccare** il sistema blocchi (ben progettato)
- **NON alterare** l'integrazione Filament (funzionante)

### Focus Miglioramenti
- **Solo** generalizzare content specifico <nome progetto>
- **Solo** ottimizzare performance dove necessario
- **Solo** riorganizzare documentazione frammentata

### Business Agnostic Approach
- Rendere il modulo utilizzabile per **qualsiasi tipo di business**
- **Non solo sanitario**: e-commerce, servizi, consulenza, etc.
- **Template generici** ma personalizzabili
- **Configuration-driven** content types

## Collegamenti

- [Analisi Moduli Globale](../../../docs/modules_analysis_and_optimization.md)
- [Content Management Guide](content-management/)
- [SEO Best Practices](seo/)

*Ultimo aggiornamento: gennaio 2025*

## package.json

<!-- source: package.json -->

---
module: theme
topic: package
canonical: ../../../Themes/docs/shared-components/package.json.stub
---

See canonical documentation: ../../../Themes/docs/shared-components/package.json.stub

## packages.md

<!-- source: packages.md -->

---
title: "packages"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "packages"
issues: []
discussions: []
---

# Pacchetti del Modulo Cms

## Pacchetti Utilizzati

### Core
- [laraxot/module_xot_fila5](../xot/docs/packages.md) - Modulo base per funzionalità comuni
- [laraxot/module_ui](../ui/docs/packages.md) - Componenti UI e temi
- [laraxot/module_tenant_fila5](../../Tenant/docs/packages.md) - Gestione multi-tenant
- [laraxot/module_user_fila5](../../User/docs/wiki/reference/raccolta-funzionalita.md#packages-e143b3a947) - Gestione utenti e permessi
- [laraxot/module_lang_fila5](../../Lang/docs/packages.md) - Gestione lingue e traduzioni

### Development
- [spatie/laravel-package-tools](https://github.com/spatie/laravel-package-tools) - Strumenti per lo sviluppo di pacchetti Laravel
- [laravel/pint](https://github.com/laravel/pint) - Formattatore di codice PHP
- [larastan/larastan](https://github.com/larastan/larastan) - Analisi statica del codice
- [pestphp/pest](https://pestphp.com/) - Framework di testing PHP

## Pacchetti di Riferimento

### CMS
- [statamic/cms](https://statamic.com/) - CMS headless moderno
- [craftcms/cms](https://craftcms.com/) - CMS flessibile e potente
- [octobercms/october](https://octobercms.com/) - CMS basato su Laravel

### Gestione Contenuti
- [spatie/laravel-medialibrary](https://github.com/spatie/laravel-medialibrary) - Gestione file e media
- [spatie/laravel-tags](https://github.com/spatie/laravel-tags) - Sistema di tagging
- [spatie/laravel-sitemap](https://github.com/spatie/laravel-sitemap) - Generazione sitemap

## Pacchetti Potenziali

### Performance
- [spatie/laravel-responsecache](https://github.com/spatie/laravel-responsecache) - Caching delle risposte
- [spatie/laravel-image-optimizer](https://github.com/spatie/laravel-image-optimizer) - Ottimizzazione immagini

### SEO
- [spatie/laravel-sitemap](https://github.com/spatie/laravel-sitemap) - Generazione sitemap
- [spatie/laravel-seo](https://github.com/spatie/laravel-seo) - Gestione SEO

### Analytics
- [spatie/laravel-analytics](https://github.com/spatie/laravel-analytics) - Integrazione Google Analytics

## Pacchetti da Non Utilizzare

### CMS
- [wordpress/core](https://wordpress.org/) - Troppo pesante e non adatto a Laravel
- [joomla/joomla-cms](https://www.joomla.org/) - Non compatibile con l'architettura del progetto

### Gestione Contenuti
- [laravel/nova](https://nova.laravel.com/) - Non compatibile con Filament
- [laravel-admin](https://github.com/z-song/laravel-admin) - Non più mantenuto attivamente

## Documentazione Collegata

- [Gestione Contenuti](wiki/reference/raccolta-funzionalita-parte-d.md#content-management-99f710c4b8)
- [Performance](packages/performance.md)
- [SEO](wiki/reference/raccolta-funzionalita-parte-d.md#seo-8761a3ae58)
- [Analytics](wiki/reference/raccolta-funzionalita-parte-d.md#analytics-7468344231)

## philosophy.md

<!-- source: philosophy.md -->

---
title: "Philosophy"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "PHILOSOPHY"
issues: []
discussions: []
---

# CMS Module Philosophy

## Religione: Core Dogmas

The Cms module rests on three immutable pillars:

### 1. Pages
- Single-routable content documents with optional middleware guards
- Slug-based identity: `container.slug` or `container.view` fallback
- Multi-zone block composition: `content_blocks`, `sidebar_blocks`, `footer_blocks`
- Translatable fields: title, blocks, description (language switching at query time)
- Primary use: civic/structural pages (homepage, about, contact, FAQ)

### 2. Sections
- Reusable block containers without routing
- Single `blocks` zone (not subdivided into sidebar/footer)
- Slug-referenced from Pages or embedded in inline block data
- Primary use: shared content fragments (hero sections, testimonial grids, CTAs)

### 3. Blocks
- Atomic rendering units with type + data + view mapping
- Each block instance: `{type, data, view, slug?, side?, active?}`
- Data is heterogeneous JSON, validated only at render time
- Views are Blade or Volt components (auto-detection of Livewire reactivity)
- Single responsibility: render one piece of UI given structured input

**Why this matters**: The trinity ensures flexibility without collapse. Pages set structure, Sections enable reuse, Blocks enable composition. Each layer is independent—missing a section doesn't break the page; swapping a block type doesn't require migration.

## Filosofia: Headless CMS Principles

### Content and Presentation are Divorced

The CMS owns **data structure and semantics**. The Theme owns **layout, CSS, and JavaScript**.

```
┌─────────────────────────────────────────┐
│ CMS (Cms Module)                        │
│ ├─ JSON schema (blocks, fields, zones)  │
│ ├─ Translation layers                   │
│ ├─ Database models (Page, Section)      │
│ └─ Admin UI (Filament)                  │
└──────────────────┬──────────────────────┘
                   │ JSON payload
                   ▼
┌─────────────────────────────────────────┐
│ Theme (e.g., Themes/Sixteen)            │
│ ├─ Blade/Volt components for blocks     │
│ ├─ Tailwind CSS for styling             │
│ ├─ Alpine/Livewire for interactivity    │
│ └─ Responsive grid, typography, UX      │
└─────────────────────────────────────────┘
```

This split means:
- Swap themes without touching content.
- Swap block implementations without migrating data.
- Multiple tenants, one CMS model.

### Block-Based Composition

Every page is an **array of blocks**, not a monolithic template.

Each block is a **form-like data object** describing: *what* it displays and *how* to fetch it.

```json
{
  "type": "hero",
  "data": {
    "heading": "Benvenuti a FixCity",
    "subheading": "Segnalate i problemi, risolvete la città",
    "image": "hero.jpg",
    "cta": { "text": "Inizia", "url": "/report" }
  },
  "view": "pub_theme::components.blocks.hero",
  "active": true
}
```

No Blade hardcoding. No controller logic polluting content. Data in, HTML out.

### Dynamic Query Resolution

Blocks can fetch **live data** at render time via a `query` key:

```json
{
  "type": "recent_events",
  "data": {
    "query": {
      "model": "Modules\\Meetup\\Models\\Event",
      "method": "published",
      "limit": 5
    }
  },
  "view": "pub_theme::components.blocks.event_list"
}
```

The `GetBlockQueryAction` executes the query and merges results into `data`. This keeps content static while binding to live database content. **Static structure, dynamic payload.**

### Translation and Localization

Pages, Sections, and PageContent use **Spatie Translatable** pattern:

- Fields marked `translatable = ['title', 'blocks', ...]` store JSON-per-locale.
- Reads auto-detect active locale via `XotData::primary_lang`.
- Blade rendering: `{{ $page->getTranslation('blocks', 'it') }}` or implicit via `getBlocks()`.
- Admin edits multi-language in a single Filament tab.

**Single source of truth per locale**, no duplication logic.

---

## Politica: Publishing, Drafting, Versioning

### Current State

**No native draft/published distinction exists yet.** All records in the database are treated as live.

- Soft deletes (`deleted_at`) provide removal history.
- `created_by`, `updated_by`, `deleted_by` track audit trail.
- Middleware can gate pages: `middleware: ['auth', 'verified']` stored in JSON.

### Future Road

1. **Draft/Published States**: Add `status` column (draft, published, archived) and filter on render.
2. **Versioning**: Store version snapshots in JSON history or separate `PageVersion` table.
3. **Scheduled Publishing**: Add `published_at` datetime for future releases.
4. **Rollback**: Version history enables revert to prior state.

For now, **assume all database records are live**. Use Filament policies to control who edits.

---

## Scopo: FixCity Content Governance

The Cms module enables **content-driven governance** for the FixCity platform, specifically for civic pages (Design Comuni parity).

**What it solves:**
- Avoid hardcoding 50+ municipal pages in Blade files.
- Allow non-developers to edit page content via Filament without touching code.
- Separate Design Comuni CSS/layout (Theme) from content structure (CMS).
- Route homepage, FAQs, and service pages without static controller code.

**What it doesn't do:**
- Provide a WYSIWYG page builder UI (admin uses structured Filament forms).
- Support media library management (relies on Theme for image paths).
- Handle comments or user-generated content (out of scope).

---

## Zen: The Essence of Content Freedom

**Zen is simplicity married to power.**

The CMS achieves zen through:

1. **Single Source of Truth**: JSON (local dev) or database (production). No dual-sync nightmare.
2. **Composability Without Constraint**: Blocks are just objects. No widget registry, no schema validation at DB layer. Freedom to experiment.
3. **Separation of Concerns**: CMS owns structure; Theme owns beauty. Neither bleeds into the other.
4. **Reversibility**: JSON-stored blocks can be read, modified, or regenerated by migrations or actions without losing intent.
5. **Clarity**: A page is literally just a list of blocks and some metadata. No magic, no hidden nesting.

The zen breaks when:
- Blocks are tightly coupled to views (type string + view reference = fragile).
- Middleware complexity grows without per-block guards.
- Query resolution is misused for business logic instead of data fetching.

---

## Librerie Da Installare

### Already Included

- **Spatie Translatable**: I18n for model fields.
- **Spatie Data**: Type-safe DTOs (`BlockData`, `ResolvePageData`).
- **Spatie QueueableAction**: Long-running operations (not yet used heavily; ready for future import of large datasets).
- **Sushi**: In-memory models from closures (used for virtual `Conf` model).
- **Filament**: Admin panel for Cms resource management.

### Recommended for Future Enhancement

1. **Spatie Ignition / Filament Debugbar**
   - Enhanced debug views in Filament.
   - Helps diagnose block resolution failures.

2. **Laravel Scout + Meilisearch / Algolia**
   - Full-text search across pages and sections.
   - Critical for municipal site search (e.g., finding service pages by keyword).

3. **Spatie Sluggable**
   - Auto-generate slug from title (currently manual).
   - Prevents slug collisions.

4. **Spatie MediaLibrary** (Optional)
   - Attach images/documents to Pages and Blocks.
   - Handles CDN proxying, resizing.
   - More complex than needed for static theme images; worth evaluating.

5. **TinyMCE / Markdown Editor in Filament**
   - Rich-text editing for block data (currently plain JSON input).
   - UX win for content teams.

6. **Laravel Horizon / Telescope**
   - Monitor QueueableAction jobs and block query resolution.
   - Essential in production.

---

## Future Implementazioni

### Multilingual Content (Scheduled)
- Extend `translatable` fields to all block zones.
- Admin UI: separate tab per language with full block builder.
- Runtime: route-based locale detection in Folio middleware.

### Content Scheduling
- Add `published_at` (datetime) to Pages and Sections.
- Filament action: "Schedule Publish".
- Middleware: `whereDate('published_at', '<=', now())` before render.
- Bonus: `expired_at` for archive.

### Block Revision History
- Store JSON snapshots in `page_revisions` table on each save.
- Filament modal: "View Changes" showing before/after diffs.
- Revert capability for accidental deletions.

### CDN Asset Pipeline
- Move block images to CDN (S3, Cloudinary).
- Query parameters in Filament: `?resize=400x300&quality=80`.
- Lazy-load images in Theme with Alpine.

### Permission-Based Block Visibility
- Add `visibility` field: public, authenticated, role-based.
- BlockData honors visibility at render time.
- Filament select: "Show to: Public / Staff / Admins".

### A/B Testing Blocks
- Variant field: `variant_id`, `variant_percentage`.
- HashId-based traffic split in Session/Cookie.
- Metrics: clicks, conversions per variant.

---

## Competitors & Inspirations

### Statamic
- **Philosophy match**: File-based content, field-driven forms.
- **Differs**: Statamic is monolithic; Cms is modular within Laravel.
- **Lesson**: Statamic's tag syntax is powerful; Cms uses Data objects instead.

### Filament
- **Philosophy match**: Admin UI as a first-class concern.
- **Differs**: Filament manages models; Cms is one use case of Filament.
- **Lesson**: Form field composition (repeaters, builders) informs block structure.

### Strapi
- **Philosophy match**: Headless CMS, JSON REST API, multi-tenant.
- **Differs**: Strapi is a standalone service; Cms is embedded in Laravel app.
- **Lesson**: Strapi's permission matrix (field-level, user-role) should inspire future Cms policies.

### Sanity
- **Philosophy match**: Portable text (nested blocks), single schema per type.
- **Lesson**: Schema as code (TS/JSON) beats UI-driven schema definition.

### WordPress with Gutenberg
- **Philosophy match**: Block-based content editing.
- **Differs**: Gutenberg is UI-first; Cms is data-first.
- **Lesson**: Gutenberg's nested blocks (columns > paragraphs) vs. Cms flat array. Evaluate nesting for future.

### Laravel Nova
- **Philosophy match**: Admin UI built on Laravel models.
- **Differs**: Nova resource-centric; Cms is content-centric.
- **Lesson**: Nova's field validation could replace current lenient JSON approach.

**Synthesis**: The Cms module is a **Laravel-native headless CMS** inspired by Statamic's content philosophy and Filament's admin UX, with a flat block model (not Gutenberg's nesting yet) and QueueableAction integration for data fetching.

---

## Best Practices

1. **Name slugs consistently**: Use kebab-case, namespace them (`container.slug`). Example: `comuni.homepage`, `comuni.faq`, `events.detail`.

2. **Store immutable data in blocks**: Prefer `query` over static copies. If an event date changes, fetch live. If branding changes, fetch live.

3. **Keep block data schemas small**: One responsibility per block. A `hero` block should only hold heading, subheading, image, CTA. Not a full page.

4. **Translate at the field level, not the block level**: Let Spatie Translatable handle i18n. Don't store duplicate blocks per language.

5. **Use Volt components for interactive blocks**: If a block needs state (filters, pagination), use Volt. Blade is for static rendering.

6. **Leverage Filament repeaters for block arrays**: Admin creates 10 blocks in one form; Filament serializes to JSON automatically.

7. **Test block resolution with factories**: Write Pest tests for Pages with various block configurations. Catch missing views early.

8. **Profile block queries**: Use `DB::listen()` in tests to ensure block queries don't N+1.

9. **Version your block schema**: If you change a block's data structure, document the migration (future: add to `page_versions`).

10. **Use middleware sparingly**: Guard pages with auth, not individual blocks. Blocks should be theme-agnostic; access control belongs to the Page.

---

## Bad Practices

1. **Storing logic in block data**
   - ❌ `{ "type": "filter", "data": { "query_builder_code": "...PHP..." } }`
   - ✅ `{ "type": "filter", "data": { "query": { "model": "Event", "method": "upcoming" } } }`

2. **Duplicating content across languages in the DB**
   - ❌ Creating separate Page records per language.
   - ✅ Using Spatie Translatable JSON columns (one record, multiple languages).

3. **Hardcoding block types in the controller**
   - ❌ `if ($block['type'] === 'hero') { ... }`
   - ✅ Delegating to `BlockData->view` and Blade/Volt dispatch.

4. **Storing HTML in block data**
   - ❌ `{ "data": { "content": "<p>Escaped HTML...</p>" } }`
   - ✅ `{ "data": { "content": "Plain text or Markdown", "view": "..." } }`

5. **Ignoring N+1 queries in block resolution**
   - ❌ `foreach ($blocks as $block) { $block->query(); }` (10 queries per page).
   - ✅ Batch-load via eager loading or single query with `take()` limits.

6. **Mixing CMS content with theme variables**
   - ❌ Passing `$tailwind_classes` from block data to Blade.
   - ✅ CSS classes in Blade/component context, not data.

7. **Creating "god blocks" that do everything**
   - ❌ A single block type for hero, features, testimonials.
   - ✅ One block type per UI pattern.

8. **Not validating block data in factories**
   - ❌ Creating factory records with invalid `view` references.
   - ✅ Assert view exists in factory and tests.

---

## False Friends: Common Pitfalls

### N+1 Queries in Block Rendering

**Trap**: `foreach ($page->getBlocks() as $block)` and inside loop, `$block->query()` fires separately.

```php
// ❌ N+1 disaster
$page = Page::first();
foreach ($page->getBlocks() as $block) {
    if ($block->data['query']) {
        app(GetBlockQueryAction::class)->execute($block->data['query']);
    }
}
```

**Fix**: Resolve all queries in bulk or cache them.

```php
// ✅ Eagerly resolved during BlockData construction
$blocks = $page->getBlocks(); // All queries resolved in constructor
```

### Nested Blocks Complexity

Current design is **flat arrays** of blocks. Adding nesting (columns > rows > blocks) will require:
- New schema validation.
- Recursive rendering in Blade.
- Filament builder UI becomes complex.

**Don't introduce nesting unless you have a clear use case.** It sounds elegant but compounds admin UX and query resolution.

### Middleware Per-Block

Pages store middleware at the page level; blocks don't have individual guards. Attempting to add per-block middleware:

```php
// ❌ Tempting but complicates resolution
$page->blocks = [
    { "type": "..." },
    { "type": "...", "middleware": ["verified"] } // Blocks can't gate themselves
];
```

**Keep it simple**: If a block should only appear for verified users, gate the page. If you need conditional visibility, use `BlockData->active` flag set by controller logic, not configuration.

### Dynamic Queries as Business Logic

The `query` system is for **data fetching**, not **computation**.

```php
// ❌ Misusing query for business logic
"query": {
    "code": "return Event::where('user_id', auth()->id())->get();"
}

// ✅ Query for simple model lookups
"query": {
    "model": "Event",
    "method": "published",
    "limit": 10
}
```

If you need conditional filtering (user-specific data), resolve it in the controller and pass to the block view, not in block JSON.

### Over-Translating

Spatie Translatable is powerful but don't translate every field:

```php
// ❌ Excessive translatable fields
translatable = [
    'title', 'description', 'blocks', 'sidebar_blocks', 'footer_blocks',
    'metadata', 'seo_title', 'seo_description', 'og_image'
];

// ✅ Translate user-visible content only
translatable = ['title', 'description', 'blocks'];
// Store SEO metadata separately in config or use XotData
```

Large translatable payloads bloat the JSON column. Keep it focused on content.

---

## Come Usarlo: Creating Pages and Blocks

### Step 1: Create a Page via Filament

1. Navigate to **Admin > CMS > Pages**.
2. Click **Create Page**.
3. Fill in:
   - **Title** (translatable): "Richieste di Intervento"
   - **Slug**: `comuni.richieste`
   - **Description**: "Segnalate le problematiche della città"
   - **Middleware** (JSON array): `["auth", "verified"]` (optional)
4. **Content Blocks** (repeater):
   - Add block 1: Type = `hero`, View = `pub_theme::components.blocks.hero`, Data = `{ "heading": "...", "subheading": "..." }`
   - Add block 2: Type = `cta`, View = `pub_theme::components.blocks.cta`, Data = `{ "text": "Inizia", "url": "/report" }`
5. **Sidebar Blocks** (repeater): (optional, same structure)
6. **Footer Blocks** (repeater): (optional, same structure)
7. Click **Save**.

### Step 2: Create a Block Component in Theme

In `Themes/Sixteen/resources/views/components/blocks/hero.blade.php`:

```blade
@props(['block'])

<section class="bg-gradient-to-r from-blue-600 to-blue-800 py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold text-white mb-4">
            {{ $block->data['heading'] ?? '' }}
        </h1>
        <p class="text-xl text-blue-100 mb-8">
            {{ $block->data['subheading'] ?? '' }}
        </p>
        @if(isset($block->data['cta']))
            <a href="{{ $block->data['cta']['url'] }}" class="btn btn-primary">
                {{ $block->data['cta']['text'] }}
            </a>
        @endif
    </div>
</section>
```

### Step 3: Render the Page in a Folio Template

In `Themes/Sixteen/resources/views/pages/tests/[slug].blade.php`:

```blade
<?php use function Laravel\Folio\{name, middleware};
use Modules\Cms\Actions\GetPageAction;

name('page');
middleware(\Modules\Cms\Http\Middleware\PageSlugMiddleware::class);
?>

<x-layouts.app>
    @php
        $page = app(GetPageAction::class)->execute(request()->route('container'), request()->route('slug'));
        // $page->pageSlug, $page->renderMode, $page->item
    @endphp

    @if ($page->renderMode === 'cms')
        <x-cms::page :slug="$page->pageSlug" />
    @else
        <!-- Handle model rendering -->
    @endif
</x-layouts.app>
```

The `x-cms::page` component iterates blocks and dispatches to their views.

### Step 4: Test Rendering

Visit `/it/comuni/richieste` in the browser. The middleware guards are applied, blocks are resolved, and the theme renders them.

---

## Come Installarlo

### Prerequisites

- Laravel 13+ application with Laraxot module structure.
- Filament 5+ installed.
- Database migrations run.
- Spatie packages already installed (Translatable, Data).

### Installation Steps

1. **Publish module config** (if needed):
   ```bash
   php artisan vendor:publish --tag=cms-config
   ```

2. **Run migrations**:
   ```bash
   php artisan migrate
   ```

3. **Publish Filament resources**:
   ```bash
   php artisan filament:install
   ```

4. **Register Filament resource** (should auto-register via service provider):
   - If not auto-registered, add to your Filament config:
   ```php
   'resources' => [
       Modules\Cms\Filament\Resources\PageResource::class,
       Modules\Cms\Filament\Resources\SectionResource::class,
   ],
   ```

5. **Seed sample data** (optional):
   ```bash
   php artisan db:seed --class=Modules\\Cms\\Database\\Seeders\\CmsSeeder
   ```

6. **Create a theme or use existing**:
   - Ensure block components exist in theme views.
   - Example: `Themes/Sixteen/resources/views/components/blocks/hero.blade.php`.

7. **Set up Folio routes**:
   - Create Folio page template: `Themes/Sixteen/resources/views/pages/[container]/[slug].blade.php`.
   - Use middleware: `PageSlugMiddleware`.

8. **Test**:
   ```bash
   php artisan tinker
   >>> $page = \Modules\Cms\Models\Page::first();
   >>> $page->getBlocks(); // Should return BlockData instances
   ```

### Configuration

- **Multi-tenancy**: If using tenants, seed per-tenant pages in seeder or migrate with `--tenant` flag.
- **Locales**: Configure primary language in `config('xot.primary_lang')` (default: 'it').
- **Asset URLs**: Update block view paths to match your theme structure.

---

## Coverage Analysis

### What's Well-Covered

- **Models**: Page, Section, PageContent, Conf, Menu, Module, Attachment—all defined with factories.
- **Actions**: 10+ actions for resolving pages, blocks, queries, and theme metadata.
- **Traits**: `HasBlocks` (core block interface), `SushiToJsons` (virtual JSON models), `BaseTreeModel` (hierarchical support).
- **Data Classes**: BlockData, ResolvePageData, BlockData, ThemeData—fully typed DTOs.
- **Filament Resources**: Page, Section, PageContent, Menu, Module, Conf—all have admin panels.

### What's Missing or Under-Implemented

1. **Draft/Published States**: No published_at or status enum. All DB records are live.
2. **Versioning**: No `page_revisions` table or rollback capability.
3. **API Endpoints**: No REST API for headless consumption (could use Filament API or Laravel API Resources).
4. **Full-Text Search**: No Scout integration; search across pages would require raw LIKE queries.
5. **Block Validation Schema**: No JSON schema validation; block data is accepted as-is.
6. **Audit Trail UI**: Audit fields (`created_by`, `updated_by`) exist but not exposed in Filament.
7. **Media Library**: No built-in media picker; image URLs stored as strings in block data.
8. **Test Coverage**: Story files mention 0% coverage; needs Pest test suite expansion.

### Recommended Coverage Priorities

1. Write Pest tests for `GetPageAction` with various slug fallback scenarios.
2. Add block resolution tests: missing views, malformed queries.
3. Test translatable field switching (locale detection).
4. Integration test: Folio render end-to-end.
5. Admin tests: Filament form submission, validation, and policy enforcement.

---

## Summary

The Cms module is a **lean, composable content management system** embedded in Laravel. It separates content (JSON data) from presentation (Theme components) and enables non-developers to compose pages from reusable blocks via Filament.

**Strength**: Simplicity. A page is a list of blocks; a block is type + data + view. No magical nesting, no rigid schema.

**Weakness**: Lacks versioning, drafting, and API layer for headless consumption. Future iterations should add these.

**Best suited for**: Municipal websites (Design Comuni), landing pages, and content-driven sites where SEO and multi-language are critical.

**Not suited for**: E-commerce product pages (use catalog models), user-generated content (no comment systems), or real-time collaborative editing (no CRDT or conflict resolution).

---

**Author**: CMS Module Analysis  
**Date**: 2026-09-06  
**Status**: Production-ready (draft/versioning pending)

## Filosofia, religione, politica, zen (versione italiana)

### 🎯 Panoramica

Il modulo Cms è il sistema di gestione dei contenuti per l'architettura Laraxot, responsabile della gestione di pagine, menu, sezioni e blocchi di contenuto. La sua filosofia è incentrata sulla **flessibilità, la modularità e la type safety**, garantendo che i contenuti siano facilmente gestibili, traducibili e renderizzabili in modo coerente.

### 🏛️ Filosofia: Contenuto Strutturato e Modulare

#### Principio: Il Contenuto è un Sistema di Blocchi Compositi

La filosofia di Cms si basa sull'idea che il contenuto web debba essere strutturato in blocchi modulari e componibili, piuttosto che in pagine monolitiche. Questo approccio permette la massima flessibilità nella creazione e gestione dei contenuti, facilitando la riusabilità e la manutenzione.

- **Blocchi Compositi**: Ogni contenuto è composto da blocchi (`BlockData`) che possono essere combinati in modo flessibile.
- **Separazione Contenuto/Presentazione**: Il contenuto è separato dalla sua presentazione, permettendo cambiamenti di design senza modificare i dati.
- **Multi-Localizzazione**: Supporto nativo per contenuti multi-lingua attraverso `BaseModelLang` e il trait `HasTranslations`.
- **Sushi Models**: Utilizzo di modelli Sushi (`SushiToJsons`) per configurazioni leggere e performanti.

### 📜 Religione: La Sacra Gerarchia dei Contenuti

#### Principio: Ogni Contenuto ha il Suo Posto nella Gerarchia

La "religione" di Cms si manifesta nella rigorosa aderenza a una gerarchia ben definita dei contenuti, dove ogni elemento ha un ruolo preciso e relazioni chiare con gli altri.

- **Gerarchia Pagine**: `Page` è l'entità principale, contenente `content_blocks`, `sidebar_blocks` e `footer_blocks`.
- **Menu Gerarchici**: `Menu` utilizza `HasRecursiveRelationshipsContract` e il trait vendor `HasRecursiveRelationships` per gestire strutture ad albero complesse.
- **Sezioni e Blocchi**: `Section` contiene `blocks`, che a loro volta sono composti da `BlockData`.
- **BaseTreeModel**: Modello astratto per entità gerarchiche, garantendo coerenza nell'implementazione delle relazioni ricorsive.

#### Esempio: Struttura Gerarchica di `Menu`

```php
// Modules/Cms/app/Models/Menu.php
namespace Modules\Cms\Models;

use Modules\Xot\Contracts\HasRecursiveRelationshipsContract;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;

class Menu extends BaseModel implements HasRecursiveRelationshipsContract
{
    use HasRecursiveRelationships;
    
    // Menu può avere parent e children, formando una struttura ad albero
    // Utilizza i metodi del contratto: parent(), children(), ancestors(), descendants()
}
```
Questa implementazione garantisce che i menu seguano una struttura gerarchica rigorosa e type-safe, un pilastro della "religione" di Cms.

### ⚖️ Politica: Type Safety e Compilazione Sicura (PHPStan Livello 10)

#### Principio: Ogni Blocco è Type-Safe, Ogni View è Verificata

La "politica" di Cms è l'applicazione rigorosa della type safety, specialmente nella gestione dei blocchi di contenuto e nella compilazione delle view. Ogni blocco deve essere validato e ogni view deve esistere prima del rendering.

- **PHPStan Livello 10**: Tutti i componenti del modulo Cms devono passare l'analisi statica al livello massimo.
- **`BlockData` Type Safety**: La classe `BlockData` garantisce che ogni blocco abbia un `type`, `data` e `view` validi, verificando l'esistenza della view prima dell'istanziazione.
- **`HasBlocks` Trait**: Il trait `HasBlocks` gestisce la compilazione sicura dei blocchi, supportando Blade rendering e traduzioni.
- **`SushiToJsons`**: I modelli Sushi garantiscono che i dati JSON siano sempre validi e type-safe.

#### Esempio: `BlockData` e Validazione View

```php
// Modules/Cms/app/Datas/BlockData.php
namespace Modules\Cms\Datas;

use Spatie\LaravelData\Data;
use Webmozart\Assert\Assert;

class BlockData extends Data implements Wireable
{
    public string $type;
    public array $data;
    public string $view;

    public function __construct(string $type, array $data)
    {
        $this->type = $type;
        $this->data = $data;
        Assert::string($view = Arr::get($data, 'view', 'ui::empty'));
        if (! view()->exists($view)) {
            throw new Exception('view not found: '.$view);
        }
        $this->view = $view;
    }
}
```
Questo approccio garantisce che ogni blocco sia sempre valido e che la sua view esista prima del rendering, un aspetto cruciale della "politica" di Cms.

### 🧘 Zen: Semplicità e Auto-Scoperta

#### Principio: Il Contenuto si Auto-Organizza

Lo "zen" di Cms si manifesta nella preferenza per l'auto-scoperta e le convenzioni rispetto alla configurazione esplicita. Il modulo mira a rendere la gestione dei contenuti il più intuitiva possibile.

- **Auto-Scoping per Slug**: Le pagine e le sezioni sono identificate automaticamente tramite `slug`, eliminando la necessità di configurazioni complesse.
- **Blade Compilation Automatica**: Il trait `HasBlocks` compila automaticamente le espressioni Blade nei blocchi, senza intervento manuale.
- **Traduzione Automatica**: I modelli `BaseModelLang` gestiscono automaticamente le traduzioni, utilizzando la lingua primaria come fallback.
- **View Components**: I componenti Blade (`Page`, `PageContent`) gestiscono automaticamente il rendering dei blocchi, senza configurazione esplicita.

#### Esempio: `PageContent` Component

```php
// Modules/Cms/app/View/Components/PageContent.php
namespace Modules\Cms\View\Components;

use Modules\Cms\Models\Page as PageModel;
use Modules\Cms\Datas\BlockData;

class PageContent extends Component
{
    public function __construct(string $slug)
    {
        $page = PageModel::firstOrCreate(
            ['slug' => $slug],
            ['title' => $slug, 'content_blocks' => []]
        );
        $blocks = $page->content_blocks;
        if (! is_array($blocks)) {
            $primary_lang = XotData::make()->primary_lang;
            $blocks = $page->getTranslation('content_blocks', $primary_lang);
        }
        $this->blocks = BlockData::collect($blocks);
    }
}
```
Questo componente incarna lo zen dell'auto-scoperta, creando automaticamente la pagina se non esiste e gestendo le traduzioni senza configurazione esplicita.

### 📚 Riferimenti Interni

- [Documentazione Master del Progetto](../../../../docs/project-master-analysis.md)
- [Filosofia Completa Laraxot](../../xot/docs/philosophy-complete.md)
- [Regole Critiche di Architettura](../../xot/docs/critical-architecture-rules.md)
- [Relazioni Ricorsive (Contratto)](../../xot/docs/recursive-relationships-contract.md)
- [Documentazione Cms Blocks System](wiki/reference/raccolta-funzionalita-parte-a.md#content-blocks-system-402f18952b)
- [Documentazione Cms Architecture](./architecture/)

## prd.json

<!-- source: prd.json -->

{
  "name": "Cms",
  "type": "module",
  "status": "baseline",
  "purpose": "Gestire pagine, block rendering e composizione di contenuti strutturati per il frontoffice.",
  "goals": [
    "Rendere blocchi e layout riusabili",
    "Stabilizzare i contratti tra dati pagina e tema",
    "Supportare percorsi guest e landing page"
  ],
  "nonGoals": [
    "Sostituire il dominio editoriale di Blog",
    "Gestire pricing o order book"
  ],
  "dependencies": [
    "UI",
    "Xot"
  ],
  "qualityGates": [
    "./vendor/bin/phpstan analyse Modules/Cms",
    "./vendor/bin/phpinsights analyse Modules/Cms --min-quality=0 --min-complexity=0 --min-architecture=0 --min-style=0"
  ],
  "suiteVersion": "baseline-v1",
  "sourceFramework": "Notion product template family adapted to repository governance",
  "companionDocs": [
    "product-roadmap.md",
    "product-launch-plan.md",
    "product-strategy.md",
    "user-research.md",
    "sprint-planning-meeting.md"
  ],
  "implementationPattern": "action-first",
  "actionStandard": "spatie/laravel-queueable-action",
  "architectureRule": "No generic Services for business logic; use Action classes with execute()"
}

## prd.md

<!-- source: prd.md -->

---
title: "PRD"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "PRD"
issues: []
discussions: []
---

# Product Requirements Document (PRD) - Cms Module

**Module**: Cms
**Version**: 1.0
**Status**: Draft
**Author**: Product Team

## Document Control

| Version | Date | Author | Changes |
|---------|------|--------|---------|
| 1.0 | 2026-03-12 | Product Team | Initial draft |

---

## 1. Executive Summary

### 1.1 Problem Statement
> Modern websites require flexible content management with visual page building, component-based architecture, and seamless integration with other content modules. Without a dedicated CMS module, creating and managing static pages, landing pages, and custom layouts requires developer intervention, slowing down content teams and limiting marketing agility. The platform needs a user-friendly CMS that empowers non-technical users to build and manage pages visually.

### 1.2 Proposed Solution
> The Cms module provides a comprehensive content management system with visual page building using Laravel Folio and Livewire Volt, component-based architecture, template system, and integration with Media and Seo modules. It enables marketers and content creators to build custom pages visually, manage site navigation, create landing pages, and maintain consistent branding across the platform without developer assistance.

### 1.3 Business Value Proposition
- **Primary Value**: Empower non-technical users to create and manage web pages independently
- **Secondary Value**: Faster time-to-market for campaigns, consistent branding
- **Strategic Alignment**: Marketing agility, reduced developer dependency, improved content velocity

### 1.4 Success Metrics (High-Level)
| Metric | Current | Target | Timeline |
|--------|---------|--------|----------|
| Page Creation Time | N/A | <30 minutes | Q3 2026 |
| Non-Technical Usage | N/A | 80% of pages | Q3 2026 |
| Template Adoption | N/A | 90% compliance | Q3 2026 |
| SEO Performance | N/A | 85+ average score | Q3 2026 |

---

## 2. Goals & Objectives

### 2.1 Primary Goals (SMART)
1. **Specific**: Build visual page builder with drag-and-drop components using Folio/Volt
2. **Measurable**: Enable 80% of pages to be created by non-technical users in <30 minutes
3. **Achievable**: Leverage Laravel Folio, Livewire Volt, and Filament components
4. **Relevant**: Critical for marketing agility and content operations
5. **Time-bound**: Core page builder by Q2 2026, advanced features by Q3 2026

### 2.2 Secondary Goals
- Implement A/B testing for pages
- Build page analytics and heatmaps
- Create version control and rollback
- Develop multi-variant testing

### 2.3 Non-Goals
> What this module will NOT do (scope boundaries)
- Blog article management (handled by Blog module)
- E-commerce product pages (handled by commerce modules)
- Complex web applications (requires custom development)

### 2.4 Key Results (OKRs)
| Objective | Key Result | Target | Status |
|-----------|------------|--------|--------|
| Page Building Excellence | Pages created/month | 20+ | Pending |
| User Empowerment | Non-dev created pages | 80% | Pending |
| Performance | Page load speed | <2s | Pending |
| SEO Quality | Average SEO score | 85+ | Pending |

---

## 3. Target Users

### 3.1 User Personas

#### Persona 1: Marketing Manager
| Attribute | Details |
|-----------|---------|
| Role | Marketing Lead |
| Goals | Create landing pages quickly for campaigns |
| Pain Points | Developer dependency, slow turnaround |
| Technical Level | Basic |
| Usage Frequency | Weekly |

**User Story**:
> As a Marketing Manager, I want to create landing pages visually without coding, so that I can launch campaigns quickly without waiting for developers.

#### Persona 2: Content Editor
| Attribute | Details |
|-----------|---------|
| Role | Content Team Member |
| Goals | Update website content, manage static pages |
| Pain Points | Complex CMS interfaces, technical barriers |
| Technical Level | Basic |
| Usage Frequency | Daily |

**User Story**:
> As a Content Editor, I want an intuitive page editor with preview, so that I can update content confidently and see changes in real-time.

#### Persona 3: Web Administrator
| Attribute | Details |
|-----------|---------|
| Role | Site Administrator |
| Goals | Manage site structure, navigation, templates |
| Pain Points | Inconsistent pages, broken links, SEO issues |
| Technical Level | Intermediate |
| Usage Frequency | Daily |

**User Story**:
> As a Web Administrator, I want to manage templates and navigation centrally, so that I can maintain site consistency and quality.

### 3.2 Use Cases
| ID | Use Case | Actor | Trigger | Outcome |
|----|----------|-------|---------|---------|
| UC-001 | Create landing page | Marketing Manager | New campaign | Page created |
| UC-002 | Edit static page | Content Editor | Content update | Page updated |
| UC-003 | Manage navigation | Web Admin | Site structure change | Navigation updated |
| UC-004 | Create template | Web Admin | New layout needed | Template available |
| UC-005 | Preview page | Any User | Before publishing | Preview shown |
| UC-006 | Publish page | Authorized User | Page ready | Page goes live |

### 3.3 Pain Points Addressed
| Pain Point | Severity | How Solved |
|------------|----------|------------|
| Developer dependency | High | Visual page builder |
| Slow content updates | High | Real-time editing |
| Inconsistent design | Medium | Template system |
| Poor SEO implementation | Medium | Built-in SEO tools |
| No preview capability | Low | Live preview |

---

## 4. Functional Requirements

### 4.1 Requirements Matrix

| ID | Requirement | Description | Priority | Acceptance Criteria |
|----|-------------|-------------|----------|---------------------|
| FR-001 | Visual Page Builder | Drag-and-drop page building | P0 | Folio/Volt integration |
| FR-002 | Component Library | Reusable page components | P0 | 20+ components |
| FR-003 | Template System | Page templates and layouts | P0 | Template management |
| FR-004 | Navigation Manager | Menu and navigation management | P1 | Hierarchical menus |
| FR-005 | Media Integration | Embed images, videos | P0 | Media module integration |
| FR-006 | SEO Tools | Meta tags, structured data | P1 | Seo module integration |
| FR-007 | Version Control | Page revisions and rollback | P2 | Revision history |
| FR-008 | Multi-language | Content localization | P1 | Lang module integration |
| FR-009 | Publishing Workflow | Draft, preview, publish | P1 | Workflow enforcement |
| FR-010 | Page Analytics | View tracking, heatmaps | P2 | Analytics integration |
| FR-011 | A/B Testing | Page variant testing | P3 | Testing framework |
| FR-012 | Form Builder | Custom form creation | P2 | Form components |

### 4.2 Priority Definitions
- **P0 (Critical)**: Must have for launch - page builder, components, templates
- **P1 (High)**: Should have - navigation, SEO, publishing
- **P2 (Medium)**: Nice to have - versioning, analytics, forms
- **P3 (Low)**: Future consideration - A/B testing

### 4.3 Feature Details

#### Feature 1: Visual Page Builder
**Description**: Drag-and-drop page builder using Laravel Folio and Livewire Volt for visual page construction with real-time preview.

**User Flow**:
```
1. User selects "Create Page"
2. Chooses template or blank canvas
3. Drags components from library
4. Drops components onto page canvas
5. Configures component properties
6. Preview in real-time
7. Publish or save as draft
```

**Acceptance Criteria**:
- [ ] Drag-and-drop interface
- [ ] Real-time preview
- [ ] Component library panel
- [ ] Property editor for components
- [ ] Mobile/desktop preview toggle
- [ ] Undo/redo functionality

**Dependencies**: Laravel Folio, Livewire Volt, Filament

#### Feature 2: Component Library
**Description**: Reusable component library with text blocks, images, videos, forms, CTAs, grids, and custom components.

**Acceptance Criteria**:
- [ ] 20+ pre-built components
- [ ] Custom component creation
- [ ] Component categories
- [ ] Component search
- [ ] Component preview
- [ ] Component configuration options

**Dependencies**: Media Module

#### Feature 3: Template System
**Description**: Template management for consistent page layouts with header, footer, and content area definitions.

**Acceptance Criteria**:
- [ ] Create, edit, delete templates
- [ ] Template preview
- [ ] Template assignment to pages
- [ ] Global template updates
- [ ] Template versioning

**Dependencies**: Filament Admin

---

## 5. Non-Functional Requirements

### 5.1 Performance Requirements
| Metric | Requirement | Measurement |
|--------|-------------|-------------|
| Page Load Time | <2s | Public pages |
| Builder Response | <500ms | Admin operations |
| Preview Generation | <1s | Preview rendering |
| Concurrent Builders | 50+ | Simultaneous users |
| Availability | 99.9% | Monthly uptime |

### 5.2 Security Requirements
- [x] Authentication for admin functions
- [x] Authorization for publishing
- [x] XSS protection (content sanitization)
- [x] CSRF protection
- [x] Template validation
- [x] Audit logging

### 5.3 Scalability Requirements
- Support for 1000+ pages
- Efficient caching strategy
- CDN integration for assets
- Component lazy loading

### 5.4 Compliance Requirements
- [x] GDPR (content removal)
- [x] Accessibility (WCAG 2.1 AA)
- [x] SEO best practices

---

## 6. User Experience

### 6.1 User Flows
```mermaid
graph TD
    A[Create Page] --> B[Select Template]
    B --> C[Add Components]
    C --> D[Configure Content]
    D --> E[Preview]
    E --> F{Satisfied?}
    F -->|No| C
    F -->|Yes| G[SEO Settings]
    G --> H[Publish]
    H --> I[Page Live]
```

### 6.2 Wireframes
> [Links to Figma/Sketch wireframes - to be created]

### 6.3 Design Principles
- Intuitive drag-and-drop interface
- Real-time visual feedback
- Mobile-first responsive design
- Accessible page building

### 6.4 Interaction Specifications
| Interaction | Behavior | Feedback |
|-------------|----------|----------|
| Drag Component | Move from library | Ghost image follows cursor |
| Drop Component | Place on canvas | Snap to grid, highlight |
| Configure | Edit properties | Live preview update |
| Preview | View page | Modal/new tab preview |

---

## 7. Technical Considerations

### 7.1 Architecture Overview
```
┌─────────────────────────────────────────────────────────┐
│                    Cms Module                           │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  │
│  │ Page         │  │ Component    │  │ Template     │  │
│  │ Builder      │  │ Library      │  │ System       │  │
│  └──────────────┘  └──────────────┘  └──────────────┘  │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  │
│  │ Navigation   │  │ Publishing   │  │ SEO          │  │
│  │ Manager      │  │ Workflow     │  │ Integration  │  │
│  └──────────────┘  └──────────────┘  └──────────────┘  │
└─────────────────────────────────────────────────────────┘
              │              │              │
              ▼              ▼              ▼
    ┌─────────────┐ ┌─────────────┐ ┌─────────────┐
    │   Media     │ │    Seo      │ │   Lang      │
    │   Module    │ │   Module    │ │   Module    │
    └─────────────┘ └─────────────┘ └─────────────┘
```

### 7.2 Dependencies
| Dependency | Type | Version | Criticality |
|------------|------|---------|-------------|
| Laravel | Framework | 12.x | Critical |
| Laravel Folio | Package | 1.x | Critical |
| Livewire Volt | Package | 1.x | Critical |
| Filament | UI Framework | 5.x | Critical |

### 7.3 Integration Points
| System | Integration Type | Data Flow | Frequency |
|--------|------------------|-----------|-----------|
| Media Module | Asset Management | Inbound | Per page |
| Seo Module | SEO Optimization | Outbound | Per page |
| Lang Module | Localization | Inbound | Per page |
| Blog Module | Content Integration | Optional | As needed |

### 7.4 Technical Constraints
- PHP 8.3+ required
- Laravel 12+ required
- Laravel Folio compatibility
- Livewire Volt compatibility
- Filament v5 compatibility

### 7.5 Database Schema
```sql
CREATE TABLE cms_pages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    slug VARCHAR(255) UNIQUE,
    template_id BIGINT UNSIGNED,
    content JSON,
    meta_title VARCHAR(255),
    meta_description TEXT,
    status ENUM('draft', 'published', 'archived'),
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_slug (slug),
    INDEX idx_status (status)
);

CREATE TABLE cms_templates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE,
    layout TEXT,
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE cms_navigation (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    parent_id BIGINT UNSIGNED NULL,
    url VARCHAR(255),
    page_id BIGINT UNSIGNED NULL,
    order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (parent_id) REFERENCES cms_navigation(id)
);
```

---

## 8. Analytics & Metrics

### 8.1 Success Metrics (KPIs)
| KPI | Definition | Target | Measurement Method |
|-----|------------|--------|-------------------|
| Pages Created | Count per month | 20+ | Database count |
| Non-Dev Usage | % by non-developers | 80% | User tracking |
| Page Load Speed | Average load time | <2s | Analytics |
| SEO Score | Average SEO rating | 85+ | Seo module |

### 8.2 Tracking Requirements
- Page views, unique visitors
- Builder usage metrics
- Component usage statistics
- Template adoption rates

### 8.3 Reporting Dashboards
- Page performance overview
- Builder usage statistics
- Template effectiveness
- SEO performance

---

## 9. Go-to-Market

### 9.1 Launch Criteria
- [x] All P0 features complete
- [ ] Page builder tested with users
- [ ] Template library populated
- [ ] Documentation complete
- [ ] Training materials ready

### 9.2 Marketing Requirements
- [ ] Internal demo
- [ ] User training sessions
- [ ] Template showcase
- [ ] Best practices guide

### 9.3 Sales Enablement
- N/A (Internal tool)

### 9.4 Customer Support Needs
- [ ] User guide
- [ ] Video tutorials
- [ ] FAQ
- [ ] Template documentation

---

## 10. Timeline & Milestones

### 10.1 Key Dates
| Milestone | Date | Status |
|-----------|------|--------|
| Requirements Complete | 2026-03-12 | Complete |
| Design Complete | 2026-03-26 | Pending |
| Development Start | 2026-03-27 | Pending |
| Core Features (P0) | 2026-04-17 | Pending |
| Beta Launch | 2026-04-24 | Pending |
| GA Launch | 2026-05-08 | Pending |

### 10.2 Phase Breakdown
**Phase 1: Discovery** (Weeks 1-2)
- Page builder research
- Competitive analysis
- User interviews

**Phase 2: Design** (Weeks 3-4)
- Builder UX design
- Component design
- Template design

**Phase 3: Development** (Weeks 5-10)
- Sprint 1-2: Page builder, components
- Sprint 3-4: Templates, navigation
- Sprint 5: SEO, polish

**Phase 4: Testing** (Weeks 11-12)
- QA testing
- User acceptance testing
- Performance testing

**Phase 5: Launch** (Week 13)
- Beta with marketing team
- GA launch

### 10.3 Dependencies
| Dependency | On Whom | Due Date | Status |
|------------|---------|----------|--------|
| Laravel Folio | Framework | 2026-03-20 | Pending |
| Livewire Volt | Framework | 2026-03-20 | Pending |
| Media Module | Media Team | 2026-04-01 | Pending |

### 10.4 Risk Mitigation
| Risk | Probability | Impact | Mitigation |
|------|-------------|--------|------------|
| Complex builder UX | Medium | High | User testing, iteration |
| Performance issues | Low | High | Caching, optimization |
| Low adoption | Medium | Medium | Training, support |

---

## 11. Open Questions

| ID | Question | Owner | Due Date | Status |
|----|----------|-------|----------|--------|
| Q-001 | Should we support custom HTML components? | Tech Lead | 2026-03-20 | Open |
| Q-002 | What is the template approval workflow? | Product | 2026-03-20 | Open |
| Q-003 | Should we implement multi-variant testing? | Product | 2026-04-01 | Open |

---

## 12. Appendix

### 12.1 Glossary
| Term | Definition |
|------|------------|
| Page Builder | Visual tool for creating pages |
| Component | Reusable page element |
| Template | Pre-designed page layout |
| Navigation | Site menu structure |
| Folio | Laravel page routing package |
| Volt | Livewire functional API |

### 12.2 References
- [Laravel Folio Documentation](https://github.com/laravel/folio)
- [Livewire Volt Documentation](https://github.com/livewire/volt)
- [Filament Documentation](https://filamentphp.com/docs)

### 12.3 Related PRDs
- [Blog Module PRD](../../Blog/docs/PRD.md)
- [Media Module PRD](../../Media/docs/prd.md)
- [Seo Module PRD](../../Seo/docs/PRD.md)
- [Lang Module PRD](../../Lang/docs/prd.md)

---

## Approval

| Role | Name | Signature | Date |
|------|------|-----------|------|
| Product Manager | | | |
| Engineering Lead | | | |
| Design Lead | | | |
| Stakeholder | | | |

## PRD sintetico (documento vivente)

> Documento vivente. Modulo Content Management System.

### 1. Purpose & Vision

Il modulo **Cms** gestisce pagine e contenuti dinamici tramite Laravel Folio, Livewire Volt e blocchi JSON. È il cuore del front-office: nessuna pagina pubblica esiste senza passare dal Cms.

**Visione**: Pagine 100% CMS-driven — contenuti in JSON, rendering via blocchi, zero controller tradizionali.

### 2. Problem Statement

Senza Cms:
- Ogni pagina richiederebbe Blade hardcoded e route manuali
- Nessuna separazione tra contenuto e presentazione
- Impossibile gestire pagine da admin senza deploy

### 3. Target Users

| User | Ruolo | Bisogni |
|------|-------|---------|
| **Content editor** | Gestisce contenuti | Modificare pagine da Filament |
| **Sviluppatore** | Crea blocchi | Componenti blocchi riutilizzabili |
| **Admin** | Configurazione | PageResource, sezioni, header/footer |

### 4. Scope

#### In Scope
- PageResource Filament per gestione pagine
- JSON content blocks (config/local/{tenant}/database/content/)
- Folio catch-all per route pubbliche
- Block components per hero, sezioni, footer
- Integrazione con modulo Lang per localizzazione

#### Out of Scope
- E-commerce o carrello
- Blog con commenti
- Versioning avanzato contenuti (audit)

### 5. Functional Requirements (Prioritized)

#### P0: Core
- **FR-001**: Pagine pubbliche via JSON + Folio
- **FR-002**: Admin Filament per gestione pagine e contenuti
- **FR-003**: Blocchi contenuto modulari (hero, block, section)
- **FR-004**: Localizzazione contenuti (locale in JSON)

#### P1: Enhancement
- **FR-005**: Sezioni globali (header, footer)
- **FR-006**: Metatag e SEO per pagina

### 6. Non-Functional Requirements

- **NFR-001**: PHPStan Level 10
- **NFR-002**: Nessun controller tradizionale per front-office
- **NFR-003**: Contenuti JSON in config/local/{tenant}/

### 7. Technical Architecture

- **Dipendenze**: Xot, Lang, UI, Folio, Volt
- **Storage**: JSON in `config/local/{tenant}/database/content/pages/`
- **Rendering**: Folio + Volt, blocchi in `Themes/{Theme}/resources/views/components/blocks/`

### 8. Risks & Assumptions

- Assunzione: tutti i contenuti pubblici passano da JSON
- Rischio: JSON troppo grandi — valutare migrazione DB per contenuti

### 9. References

- [PRD Progetto](../../../../docs/prd.md)
- [Content Blocks System](wiki/reference/raccolta-funzionalita-parte-a.md#content-blocks-system-402f18952b)
- [Folio Routing](wiki/reference/raccolta-funzionalita-parte-b.md#folio-routing-locale-a0c8bf54af)

### Testing & Coverage

Il modulo $(basename $(dirname $(dirname "$prd"))) segue la **Metodologia "Super Mucca" (Laraxot Zen)**:
- **XotBaseTestCase**: Tutti i test estendono `Modules\Xot\Tests\XotBaseTestCase`.
- **MySQL Only**: Test eseguiti contro MySQL (.env.testing).
- **No RefreshDatabase**: Utilizzo di `DatabaseTransactions`.
- **Obiettivo**: 100% di coverage. Se un test fallisce, va sistemato o eliminato se il sito è funzionale.

## product-launch-plan.md

<!-- source: product-launch-plan.md -->

---
title: "product launch plan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product launch plan"
issues: []
discussions: []
module: theme
topic: product-launch-plan
canonical: ../../../Themes/docs/shared-components/PRODUCT_LAUNCH_PLAN-Modules.md
---

See canonical documentation: ../../../Themes/docs/shared-components/PRODUCT_LAUNCH_PLAN-Modules.md

## product-strategy.md

<!-- source: product-strategy.md -->

---
title: "product strategy"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product strategy"
issues: []
discussions: []
---

# Cms - Product Strategy

> Strategia prodotto. Modulo.
> Allineamento strategico stimato: 74%.

## Missione

Portare **Cms** a uno stato in cui il progetto ottiene un vantaggio netto e misurabile su questa area: gestione pagine, blocchi e routing CMS-driven.

## Problema da risolvere

- chiarire il ruolo del componente nel sistema
- evitare sovrapposizioni con altri moduli o temi
- rendere il valore del componente esplicito e verificabile

## Principi strategici

- DRY: riuso prima di duplicare
- KISS: superfici semplici e veritiere
- truth over demo: nessuna feature solo apparente
- docs come interscambio tra agenti AI

## Scelte strategiche

- concentrare gli investimenti sui gap P0 e P1
- misurare il progresso con percentuali e quality gates
- collegare ogni evoluzione a issue, discussion e test

## Cosa non fare

- aggiungere feature cosmetiche prima del core
- introdurre stack o dipendenze senza ownership chiara
- lasciare zone grigie tra codice reale e documento di prodotto

## Metriche strategiche

| Area | Target |
|------|--------|
| Chiarezza di scope | 100% |
| Aderenza docs-codice | > 90% |
| Gap P0 aperti | < 10% |

## Collegamenti

- [PRD](prd.md)
- [Product Roadmap](product-roadmap.md)
- [Indice centrale](../../../../docs/project/PRODUCT_DOCS_INDEX_2026_03_12.md)

## Regola architetturale

- Action-first: niente generic `Services` per la business logic
- Standard operativo: `spatie/laravel-queueable-action`
- Convenzione: Action con metodo `execute()` e dispatch tramite container

## product_launch_plan.md

<!-- source: product_launch_plan.md -->

---
title: "Product Launch Plan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "product launch plan"
issues: []
discussions: []
---

# Cms Module - Product Launch Plan

**Module:** Cms  
**Version:** 1.0.0  
**Owner:** Product Team

## Launch Objectives

1. **Product:** Launch page builder for marketing team
2. **User:** Enable 10 non-technical content creators
3. **Business:** Reduce developer content requests by 50%
4. **Technical:** Page load <2 seconds

---

## Pre-Launch Checklist

### T-8 Weeks
- [ ] Requirements gathered from marketing
- [ ] Content types defined
- [ ] UX design approved

### T-6 Weeks
- [ ] Page builder implemented
- [ ] Media integration complete
- [ ] Publishing workflow working

### T-4 Weeks
- [ ] User training materials created
- [ ] Pilot users identified
- [ ] Documentation complete

### T-2 Weeks
- [ ] Pilot training completed
- [ ] Go/No-Go decision
- [ ] Support plan ready

### T-1 Week
- [ ] Production deployment verified
- [ ] Final smoke tests

---

## Launch Day Activities

| Time | Activity |
|------|----------|
| 9:00 AM | Enable CMS access |
| 10:00 AM | Training session |
| 2:00 PM | First content creation |
| 4:00 PM | Feedback collection |

---

## Post-Launch Activities

### T+1 Week
- [ ] Gather user feedback
- [ ] Address usability issues
- [ ] Plan additional training

### T+4 Weeks
- [ ] Month 1 review
- [ ] Adoption metrics analysis
- [ ] Feature prioritization

---

## Success Criteria

| Metric | Target |
|--------|--------|
| **Active Users** | 10+ |
| **Pages Created** | 20+ |
| **Developer Requests** | -50% |
| **User Satisfaction** | 4.0/5.0 |

---

## product_strategy.md

<!-- source: product_strategy.md -->

---
title: "Product Strategy"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "Product Strategy"
issues: []
discussions: []
---

# Cms Module - Product Strategy

**Module:** Cms  
**Version:** 1.0.0  
**Owner:** Product Team

## Executive Summary

The CMS module enables business users to manage content independently, reducing developer burden and accelerating content operations.

---

## Market Analysis

### TAM / SAM / SOM

| Segment | TAM | SAM | SOM (2028) |
|---------|-----|-----|------------|
| **CMS Platforms** | $30B | $3B | $150M |
| **Headless CMS** | $5B | $500M | $25M |
| **Total** | $35B | $3.5B | $175M |

---

## Strategic Pillars

### Pillar 1: Self-Service
Empower non-technical users.

### Pillar 2: Flexibility
Support diverse content needs.

### Pillar 3: Governance
Maintain quality and compliance.

### Pillar 4: Performance
Fast content delivery.

---

## Go-to-Market Strategy

### Phase 1: Internal (Q1-Q2 2026)
- Marketing team adoption
- Support content management

### Phase 2: External (Q3-Q4 2026)
- Customer-facing content
- Partner portals

---

## Financial Projections

| Year | Efficiency Gain | External Revenue | Total |
|------|-----------------|------------------|-------|
| 2026 | $200K | $0 | $200K |
| 2027 | $500K | $100K | $600K |
| 2028 | $1M | $500K | $1.5M |

---

## Risks and Mitigation

| Risk | Mitigation |
|------|------------|
| **Low adoption** | Training, intuitive UX |
| **Content quality** | Approval workflows |
| **Performance** | Caching, CDN |

---

## Success Criteria

| Metric | 12-Month Target |
|--------|-----------------|
| **Active Content Creators** | 50+ |
| **Pages Published/Month** | 200+ |
| **Developer Time Saved** | 20 hours/week |
| **User Satisfaction** | 4.5/5.0 |

---

## qmd-setup.md

<!-- source: qmd-setup.md -->

---
qmd: "Qmd Setup"
issues: []
discussions: []
title: "Qmd Setup"
type: documentation
created: 2026-05-11
updated: 2026-12-24
tags: [qmd, search, docs, performance]
related:
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
---

# QMD Setup per Module **Cms**

## Configurazione QMD per Questo Module

### Collection Configuration

Il progetto usa una collection QMD centralizzata in  che include:

```yaml
collection:
  name: fixcity
  source: docs/wiki  # Include tutti i moduli
  
paths:
  include:
    - docs/wiki/rules/**/*.md
    - docs/wiki/skills/**/*.md
    - docs/wiki/commands/**/*.md
    - docs/wiki/memories/**/*.md
    - ./laravel/Modules/Cms/docs/wiki/**/*.md  # ← Questo modulo
```

### Ricerca Locale vs Globale

**Ricerca locale** (solo questo modulo):
```bash
qmd search "<topic>" -c Cms
# Cerca solo in ./laravel/Modules/Cms/docs/wiki/
```

**Ricerca globale** (tutto il progetto):
```bash
qmd search "<topic>"
# Cerca in docs/wiki/ + tutti i moduli
```

### Cache Location

- **Cache path**: ${HOME}/.cache/qmd-cache/
- **Fuori dal repo**: ✅ OK — non committata
- **Pulizia cache**: `rm -rf ~/.cache/qmd-cache/`

### Performance Tips

1. **Rebuild index dopo modifiche**:
```bash
qmd index rebuild --force
```

2. **Usa -c per limitare scope**:
```bash
qmd search "form" -c Cms   # Solo questo modulo
```

3. **Evita query troppo generiche** — più specifico = risultati migliori

## Integrazione con l'On-Demand Pattern

```mermaid
graph TD
    A[Task Trigger] --> B{Consult<br/>Trigger Map}
    B -->|Match| C[Load Specific File]
    B -->|No Match| D[qmd Search]
    D --> E[BM25 Retrieval]
    E --> C
    C --> F[Apply Rule/Skill]
```

## Troubleshooting

| Problema | Soluzione |
|----------|-----------|
| Risultati non aggiornati | `qmd index rebuild --force` |
| Ricerca lenta | Limita con `-c Cms` |
| Cache corrotta | `rm -rf ~/.cache/qmd-cache/` |

## Riferimenti

- [Global QMD Config](../qmd.md) (root docs)
- [Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [On-Demand Pattern](./on-demand-pattern.md)

---
*Cache: ~/.cache/qmd-cache/ | Index: ~/.cache/qmd-cache/index*

## raw/comparisons/.gitkeep

<!-- source: raw/comparisons/.gitkeep -->

Duplicato esatto di raw/articles/.gitkeep (stesso sha256).

## raw/concepts/.gitkeep

<!-- source: raw/concepts/.gitkeep -->

Duplicato esatto di raw/articles/.gitkeep (stesso sha256).

## raw/entities/.gitkeep

<!-- source: raw/entities/.gitkeep -->

Duplicato esatto di raw/articles/.gitkeep (stesso sha256).

## raw/papers/.gitkeep

<!-- source: raw/papers/.gitkeep -->

Duplicato esatto di raw/articles/.gitkeep (stesso sha256).

## raw/summaries/.gitkeep

<!-- source: raw/summaries/.gitkeep -->

Duplicato esatto di raw/articles/.gitkeep (stesso sha256).

## redundancy-analysis.md

<!-- source: redundancy-analysis.md -->

---
title: "redundancy analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "redundancy analysis"
issues: []
discussions: []
module: theme
topic: REDUNDANCY_ANALYSIS
canonical: ../../../Themes/docs/shared-components/REDUNDANCY_ANALYSIS.md
---

See canonical documentation: ../../../Themes/docs/shared-components/redundancy_analysis.md

## redundancy-audit.md

<!-- source: redundancy-audit.md -->

---
updated: 2026-09-26
qmd: "redundancy audit 2026 05 21"
issues: []
discussions: []
title: "Cms redundancy audit 2026-05-21"
type: audit
module: Cms
tags: [redundancy, duplicate-code, docs, views]
created: 2026-05-21
related:
  - https://github.com/laraxot/base_fixcity_fila5/issues/89
---

# Cms redundancy audit 2026-05-21

High-risk findings:
- Duplicate FQCN `Modules\Cms\View\Composers\ThemeComposer` in `app/View/Composers/ThemeComposer.php` and `resources/views/Composers/ThemeComposer.php`.
- Docs/source Blade files are mirrored under `app/docs/source/...` and `docs/source/...`.
- Footer and header components are duplicated between `components/...` and `components/blocks/...`.
- Docs contain case-only duplicates: `index.md`/`index.md`, `PRD.md`/`prd.md`, `metodi_duplicati_analisi.md` variants, and more.

Risk:
- A PHP class under `resources/views` is structurally suspicious and can be included by mistake.
- Mirrored docs/source paths make generated docs hard to trust.
- Footer/header duplicated blocks can drift in UI behavior.

Suggested cleanup order:
1. Move PHP classes out of view/resource trees; keep one Composer class under `app/`.
2. Decide whether `docs/source` or `app/docs/source` is canonical.
3. Consolidate component block aliases after checking Blade include names.

## redundancy_analysis.md

<!-- source: redundancy_analysis.md -->

---
title: "Redundancy Analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "redundancy analysis"
issues: []
discussions: []
module: theme
topic: REDUNDANCY_ANALYSIS
canonical: ../../../Themes/docs/shared-components/redundancy_analysis.md
---

See canonical documentation: ../../../Themes/docs/shared-components/redundancy_analysis.md

## register-disabled-implementation-1.md

<!-- source: register-disabled-implementation-1.md -->

---
title: "register disabled implementation 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register disabled implementation 1"
issues: []
discussions: []
---

# Implementazione Pagina Register Disabled

## Panoramica

Questo documento descrive l'implementazione completa della pagina "register_disabled" nel sistema Content Blocks di SaluteOra, utilizzando il Filament Builder per creare una pagina dinamica informativa per quando le registrazioni sono temporaneamente disabilitate.

## Struttura Implementata

### 1. Configurazione JSON
**File**: `config/local/saluteora/database/content/pages/register_disabled.json`

La pagina è configurata con due blocchi principali:

#### Hero Block
- **Tipo**: `hero`
- **Vista**: `pub_theme::components.blocks.hero.register_disabled`
- **Funzionalità**:
  - Titolo principale con messaggio di sospensione registrazioni
  - Sottotitolo esplicativo
  - Immagine di sfondo con overlay
  - Bottone CTA per tornare alla home
  - Informazioni di contatto opzionali (email e telefono)
  - Icona di avviso prominente

#### Feature Sections Block
- **Tipo**: `feature_sections`
- **Vista**: `pub_theme::components.blocks.feature_sections.register_disabled_info`
- **Sezioni**:
  1. **Perché le registrazioni sono sospese?** - Spiegazione delle possibili cause
  2. **Quando sarà possibile registrarsi nuovamente?** - Informazioni sui tempi
  3. **Hai già un account?** - Link per il login
  4. **Hai bisogno di assistenza?** - Contatti per supporto

### 2. View Blade Create

#### Hero View
**File**: `Themes/One/resources/views/components/blocks/hero/register_disabled.blade.php`

**Caratteristiche**:
- Layout responsive con design moderno
- Icona di avviso centrale con sfondo colorato
- Supporto per immagine di sfondo con overlay
- Sezione informazioni di contatto condizionale
- Link di ritorno alla home
- Personalizzazione completa di colori e stili

**Proprietà supportate**:
- `title` - Titolo principale
- `subtitle` - Sottotitolo descrittivo
- `image` - URL immagine di sfondo
- `cta_text` - Testo bottone principale
- `cta_link` - Link bottone principale
- `background_color` - Colore di sfondo
- `text_color` - Colore del testo
- `cta_color` - Colore del bottone
- `show_contact_info` - Mostra sezione contatti
- `contact_email` - Email di contatto
- `contact_phone` - Telefono di contatto

#### Feature Sections View
**File**: `Themes/One/resources/views/components/blocks/feature_sections/register_disabled_info.blade.php`

**Caratteristiche**:
- Grid responsive (1 colonna su mobile, 2 su desktop)
- Card design con shadow e hover effects
- Supporto icone SVG personalizzate per ogni sezione
- Call-to-action opzionali per sezione
- Sezione informativa aggiuntiva in evidenza

**Proprietà supportate**:
- `title` - Titolo della sezione
- `description` - Descrizione opzionale
- `sections` - Array di sezioni con:
  - `title` - Titolo sezione
  - `description` - Descrizione (supporta HTML)
  - `icon` - Nome icona SVG
  - `cta_text` - Testo link opzionale
  - `cta_link` - URL link opzionale

### 3. Traduzioni

Create traduzioni complete per italiano, inglese e tedesco:

**File**:
- `Themes/One/lang/it/register_disabled.php`
- `Themes/One/lang/en/register_disabled.php`
- `Themes/One/lang/de/register_disabled.php`

**Chiavi tradotte**:
- `contact_info.title` - Titolo sezione contatti
- `back_to_home` - Testo link ritorno home
- `additional_info.title` - Titolo informazioni aggiuntive
- `additional_info.description` - Descrizione informazioni aggiuntive

### 4. Icone Supportate

Il sistema supporta le seguenti icone SVG:
- `information-circle` - Informazioni generali
- `clock` - Tempo/attesa
- `user-circle` - Account utente
- `support` - Assistenza/supporto
- `calendar` - Calendario/appuntamenti
- `check-circle` - Conferma/completato
- `exclamation-triangle` - Avviso/attenzione

## Configurazione Multilingua

La pagina supporta completamente la localizzazione con content_blocks separati per ogni lingua:

```json
{
    "content_blocks": {
        "it": [ /* blocchi in italiano */ ],
        "en": [ /* blocchi in inglese */ ]
    }
}
```

## Personalizzazione

### Colori e Stili
I colori possono essere personalizzati tramite le proprietà del blocco hero:
- `background_color`: Classe Tailwind per lo sfondo
- `text_color`: Classe Tailwind per il testo
- `cta_color`: Classe Tailwind per il bottone

### Contenuti Dinamici
- Tutti i testi possono essere personalizzati tramite il JSON
- Le icone possono essere cambiate modificando il valore `icon` nelle sezioni
- I link possono utilizzare helper Laravel come `{{ route('home') }}`

## Responsive Design

Entrambe le view sono completamente responsive:
- **Mobile**: Layout a colonna singola, testi ridotti
- **Tablet**: Layout intermedio con spacing ottimizzato
- **Desktop**: Layout completo con grid a 2 colonne per le feature sections

## Accessibilità

Le view includono:
- Attributi ARIA appropriati
- Contrasto colori adeguato
- Navigazione keyboard-friendly
- Icone con significato semantico
- Struttura HTML semantica

## Testing e Validazione

Per testare l'implementazione:

1. Verificare che le view esistano nei percorsi corretti
2. Controllare che le traduzioni siano caricate
3. Testare il rendering su diversi dispositivi
4. Validare che i link funzionino correttamente
5. Verificare l'accessibilità con screen reader

## Manutenzione

Per aggiornamenti futuri:
- Modificare il JSON per cambiare contenuti
- Aggiornare le view Blade per modifiche di layout
- Estendere le traduzioni per nuove lingue
- Aggiungere nuove icone nel switch delle feature sections

## Collegamenti

- [Sistema Content Blocks](wiki/reference/raccolta-funzionalita-parte-b.md#content-blocks-system-7505df7b83)
- [Architettura Content Blocks](./content_blocks_architecture.md)
- [Documentazione Filament Builder](https://filamentphp.com/docs/3.x/forms/fields/builder)

*Implementazione completata: gennaio 2025*

## register-disabled-implementation_1.md

<!-- source: register-disabled-implementation_1.md -->

---
title: "register disabled implementation 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register disabled implementation 1"
issues: []
discussions: []
---

# Implementazione Pagina Register Disabled

## Panoramica

Questo documento descrive l'implementazione completa della pagina "register_disabled" nel sistema Content Blocks di <nome progetto>, utilizzando il Filament Builder per creare una pagina dinamica informativa per quando le registrazioni sono temporaneamente disabilitate.

## Struttura Implementata

### 1. Configurazione JSON
**File**: `config/local/<nome progetto>/database/content/pages/register_disabled.json`

La pagina è configurata con due blocchi principali:

#### Hero Block
- **Tipo**: `hero`
- **Vista**: `pub_theme::components.blocks.hero.register_disabled`
- **Funzionalità**:
  - Titolo principale con messaggio di sospensione registrazioni
  - Sottotitolo esplicativo
  - Immagine di sfondo con overlay
  - Bottone CTA per tornare alla home
  - Informazioni di contatto opzionali (email e telefono)
  - Icona di avviso prominente

#### Feature Sections Block
- **Tipo**: `feature_sections`
- **Vista**: `pub_theme::components.blocks.feature_sections.register_disabled_info`
- **Sezioni**:
  1. **Perché le registrazioni sono sospese?** - Spiegazione delle possibili cause
  2. **Quando sarà possibile registrarsi nuovamente?** - Informazioni sui tempi
  3. **Hai già un account?** - Link per il login
  4. **Hai bisogno di assistenza?** - Contatti per supporto

### 2. View Blade Create

#### Hero View
**File**: `Themes/One/resources/views/components/blocks/hero/register_disabled.blade.php`

**Caratteristiche**:
- Layout responsive con design moderno
- Icona di avviso centrale con sfondo colorato
- Supporto per immagine di sfondo con overlay
- Sezione informazioni di contatto condizionale
- Link di ritorno alla home
- Personalizzazione completa di colori e stili

**Proprietà supportate**:
- `title` - Titolo principale
- `subtitle` - Sottotitolo descrittivo
- `image` - URL immagine di sfondo
- `cta_text` - Testo bottone principale
- `cta_link` - Link bottone principale
- `background_color` - Colore di sfondo
- `text_color` - Colore del testo
- `cta_color` - Colore del bottone
- `show_contact_info` - Mostra sezione contatti
- `contact_email` - Email di contatto
- `contact_phone` - Telefono di contatto

#### Feature Sections View
**File**: `Themes/One/resources/views/components/blocks/feature_sections/register_disabled_info.blade.php`

**Caratteristiche**:
- Grid responsive (1 colonna su mobile, 2 su desktop)
- Card design con shadow e hover effects
- Supporto icone SVG personalizzate per ogni sezione
- Call-to-action opzionali per sezione
- Sezione informativa aggiuntiva in evidenza

**Proprietà supportate**:
- `title` - Titolo della sezione
- `description` - Descrizione opzionale
- `sections` - Array di sezioni con:
  - `title` - Titolo sezione
  - `description` - Descrizione (supporta HTML)
  - `icon` - Nome icona SVG
  - `cta_text` - Testo link opzionale
  - `cta_link` - URL link opzionale

### 3. Traduzioni

Create traduzioni complete per italiano, inglese e tedesco:

**File**:
- `Themes/One/lang/it/register_disabled.php`
- `Themes/One/lang/en/register_disabled.php`
- `Themes/One/lang/de/register_disabled.php`

**Chiavi tradotte**:
- `contact_info.title` - Titolo sezione contatti
- `back_to_home` - Testo link ritorno home
- `additional_info.title` - Titolo informazioni aggiuntive
- `additional_info.description` - Descrizione informazioni aggiuntive

### 4. Icone Supportate

Il sistema supporta le seguenti icone SVG:
- `information-circle` - Informazioni generali
- `clock` - Tempo/attesa
- `user-circle` - Account utente
- `support` - Assistenza/supporto
- `calendar` - Calendario/appuntamenti
- `check-circle` - Conferma/completato
- `exclamation-triangle` - Avviso/attenzione

## Configurazione Multilingua

La pagina supporta completamente la localizzazione con content_blocks separati per ogni lingua:

```json
{
    "content_blocks": {
        "it": [ /* blocchi in italiano */ ],
        "en": [ /* blocchi in inglese */ ]
    }
}
```

## Personalizzazione

### Colori e Stili
I colori possono essere personalizzati tramite le proprietà del blocco hero:
- `background_color`: Classe Tailwind per lo sfondo
- `text_color`: Classe Tailwind per il testo
- `cta_color`: Classe Tailwind per il bottone

### Contenuti Dinamici
- Tutti i testi possono essere personalizzati tramite il JSON
- Le icone possono essere cambiate modificando il valore `icon` nelle sezioni
- I link possono utilizzare helper Laravel come `{{ route('home') }}`

## Responsive Design

Entrambe le view sono completamente responsive:
- **Mobile**: Layout a colonna singola, testi ridotti
- **Tablet**: Layout intermedio con spacing ottimizzato
- **Desktop**: Layout completo con grid a 2 colonne per le feature sections

## Accessibilità

Le view includono:
- Attributi ARIA appropriati
- Contrasto colori adeguato
- Navigazione keyboard-friendly
- Icone con significato semantico
- Struttura HTML semantica

## Testing e Validazione

Per testare l'implementazione:

1. Verificare che le view esistano nei percorsi corretti
2. Controllare che le traduzioni siano caricate
3. Testare il rendering su diversi dispositivi
4. Validare che i link funzionino correttamente
5. Verificare l'accessibilità con screen reader

## Manutenzione

Per aggiornamenti futuri:
- Modificare il JSON per cambiare contenuti
- Aggiornare le view Blade per modifiche di layout
- Estendere le traduzioni per nuove lingue
- Aggiungere nuove icone nel switch delle feature sections

## Collegamenti

- [Sistema Content Blocks](wiki/reference/raccolta-funzionalita-parte-b.md#content-blocks-system-7505df7b83)
- [Architettura Content Blocks](./content_blocks_architecture.md)
- [Documentazione Filament Builder](https://filamentphp.com/docs/3.x/forms/fields/builder)

*Implementazione completata: gennaio 2025*

## research.md

<!-- source: research.md -->

---
title: "research"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "research"
issues: []
discussions: []
---

# User Research - Cms Module

## Insights
- Gli sviluppatori preferiscono pattern consistenti basati su XotBase.
- La mancanza di tipi forti aumenta il tempo di debug del 30%.

## root-md-files/business-logic-report.md

<!-- source: root-md-files/business-logic-report.md -->

---
title: "business logic report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "business logic report"
issues: []
discussions: []
---

# Business Logic Analysis Report - SaluteOra Project

## Executive Summary

The SaluteOra project follows a modular Laraxot architecture with 14 modules containing comprehensive business logic for a dental healthcare management system. The analysis reveals a well-structured codebase with proper separation of concerns and extensive factory support for testing.

## Module Analysis

### Core Business Modules

#### SaluteOra Module (Primary Business Logic)
- **Models**: Patient, Doctor, Admin, Studio, Appointment, Report, Profile, User
- **Factories**: 16 factories (100% coverage)
- **Seeders**: 15 seeders
- **Test Data Generated**: 300 records successfully created
  - ✅ Patient: 100 records
  - ✅ Studio: 100 records  
  - ✅ Profile: 100 records
  - ❌ Doctor: Constraint violations (unique email conflicts)
  - ❌ Appointment: Foreign key constraints
  - ❌ Report: Missing table dependencies
  - ❌ User: Unique constraint violations

#### Supporting Business Modules

**Cms Module**
- **Models**: 6 (Conf, Menu, Module, Page, PageContent, Section)
- **Pattern**: Uses Sushi trait for static configuration data
- **Factories**: 7 factories available
- **Note**: Models use array-based data sources, not traditional database tables

**Gdpr Module**
- **Models**: 4 (Consent, Event, Profile, Treatment)
- **Factories**: 4 factories (100% coverage)
- **Purpose**: GDPR compliance and consent management

**Lang Module**
- **Models**: 3 (Post, Translation, TranslationFile)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: Multi-language support and translation management

**Media Module**
- **Models**: 3 (Media, MediaConvert, TemporaryUpload)
- **Factories**: 3 factories (100% coverage)
- **Purpose**: File and media management

### Infrastructure Modules

**Activity, Job, Notify, User, Xot Modules**
- **Pattern**: No concrete models in Models directory
- **Factories**: Extensive factory support (119 total factories)
- **Purpose**: Framework infrastructure, background jobs, notifications, user management

## Key Findings

### 1. Architecture Patterns

**Sushi Models**: Many modules use the Sushi trait for static data management
- Configuration models (Conf, Menu)
- Reference data models
- No database persistence required

**Parental STI**: User types implemented using Single Table Inheritance
- Patient, Doctor, Admin extend base User model
- Type differentiation through `type` column

**Multi-Tenant**: Tenant-aware models with proper isolation
- Studio-based tenancy
- User-studio relationships through pivot tables

### 2. Factory Coverage

- **Total Factories**: 119 across all modules
- **Business Models**: 16 with corresponding factories
- **Coverage**: 100% factory coverage for business models
- **Quality**: Well-structured factories with realistic data generation

### 3. Data Relationships

**Core Entities**:
- User (base) → Patient, Doctor, Admin (STI)
- Studio → Users (many-to-many)
- Patient + Doctor + Studio → Appointment
- Appointment → Report

**Constraint Issues**:
- Unique email constraints on User-derived models
- Foreign key dependencies requiring specific creation order
- Missing table dependencies for some models

## Test Data Generation Results

### Successfully Generated (300 records)
```
✅ Patient: 100 records
✅ Studio: 100 records
✅ Profile: 100 records
```

### Failed Generation (Constraint Issues)
```
❌ Doctor: UNIQUE constraint violation (email)
❌ User: UNIQUE constraint violation (email)
❌ Appointment: Foreign key constraint violations
❌ Report: Missing table dependencies
```

## Recommendations

### 1. Constraint Resolution
- Implement unique email generation with sequential numbering
- Create dependencies in proper order (User → Doctor → Studio → Appointment)
- Add database table existence checks before factory execution

### 2. Factory Improvements
- Add HasFactory trait to models for standard Laravel factory usage
- Implement factory states for different user types
- Add relationship factory methods for complex associations

### 3. Seeder Development
Create missing seeders for:
- Cms: 6 missing seeders
- Gdpr: 4 missing seeders  
- Lang: 3 missing seeders
- Media: 3 missing seeders

### 4. Testing Strategy
- Unit tests for all business models
- Integration tests for multi-model workflows
- Factory tests for data generation consistency

## Business Logic Validation

### Core Workflows Identified
1. **Patient Registration**: Patient creation → Studio assignment → Profile setup
2. **Appointment Booking**: Patient + Doctor + Studio → Appointment creation
3. **Treatment Reporting**: Appointment → Report generation
4. **Multi-tenant Access**: User → Studio relationships → Data isolation

### Data Integrity
- Proper foreign key relationships
- Tenant isolation mechanisms
- GDPR compliance tracking
- Audit trail capabilities

## Tinker Commands for Manual Execution

```php
// Core business models (run in order)
\Modules\SaluteOra\Models\User::factory()->count(50)->create();
\Modules\SaluteOra\Models\Doctor::factory()->count(25)->create();
\Modules\SaluteOra\Models\Appointment::factory()->count(100)->create();
\Modules\SaluteOra\Models\Report::factory()->count(50)->create();

// Supporting models
\Modules\Gdpr\Models\Consent::factory()->count(100)->create();
\Modules\Lang\Models\Translation::factory()->count(100)->create();
\Modules\Media\Models\Media::factory()->count(100)->create();
```

## Conclusion

The SaluteOra project demonstrates a well-architected business logic layer with comprehensive factory support and proper modular separation. The successful generation of 300 test records validates the core business model functionality, while the constraint violations highlight areas for factory refinement and dependency management improvements.

The modular architecture supports scalability and maintainability, with clear separation between business logic (SaluteOra), configuration (Cms), compliance (Gdpr), and infrastructure (User, Xot) concerns.

## root-md-files/changelog.md

<!-- source: root-md-files/changelog.md -->

---
title: "changelog"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "changelog"
issues: []
discussions: []
---

# Changelog - Modulo Cms

All notable changes to this module will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Fixed
- **Architettura Modelli: Correzione BaseModel (15 Ottobre 2025)**
  - `BaseModel.php`: Ora estende `XotBaseModel` invece di `Model`
  - Rimossi: HasFactory, Updater, Cachable, newFactory(), $snakeAttributes, $incrementing, $timestamps, $perPage, $primaryKey, $hidden
  - Mantenuto: `$connection = 'cms'`, `$keyType = 'string'`, casts specifici per UUID
  - **Benefici:** ~45 righe duplicate eliminate, supporto UUID mantenuto
  - **Impatto:** Tutti i modelli CMS ora seguono l'architettura Laraxot standard

## 1.0.0 - 202X-XX-XX

- Initial release

## root-md-files/docs-directory-violation-reminder.md

<!-- source: root-md-files/docs-directory-violation-reminder.md -->

---
title: ".docs directory violation reminder"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: ".docs directory violation reminder"
issues: []
discussions: []
---

# CRITICAL: DOCS DIRECTORY ARCHITECTURAL VIOLATION

## VIOLATION DETAILS
- **Location**: `/var/www/html/_bases/base_saluteora/docs`
- **Status**: ❌ PROHIBITED DIRECTORY
- **Severity**: HIGH - Architectural violation

## REASON FOR PROHIBITION
1. **Modular Architecture Violation**: Documentation should be organized within module-specific directories (`Modules/*/docs/`)
2. **Duplication**: Creates conflict with proper documentation location at `/var/www/html/_bases/base_saluteora/laravel/docs_project/`
3. **Maintenance Issues**: Out-of-structure documentation becomes outdated and unmaintained
4. **Discovery Problems**: Developers cannot find documentation when it's outside standard locations
5. **Version Control Issues**: Documentation outside main structure may not be properly versioned

## CORRECT DOCUMENTATION STRUCTURE
- Module-specific docs: `Modules/{ModuleName}/docs/`
- Project-wide docs: `laravel/docs_project/`
- Architecture docs: `laravel/.ai/guidelines/`

## PERMANENT REMINDER
This file serves as a permanent architectural reminder. The `docs` directory at this level should NEVER exist.

## ACTION REQUIRED
If this directory exists, it should be:
1. Analyzed for any unique content
2. Migrated to appropriate module-specific documentation directories
3. DELETED after migration completion

Last verified: 2025-08-22

## root-md-files/license.md

<!-- source: root-md-files/license.md -->

---
title: "license"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "license"
issues: []
discussions: []
---

The MIT License (MIT)

Copyright (c) :vendor_name <author@domain.com>

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in
all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.

## safe.md

<!-- source: safe.md -->

---
title: "safe"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "safe"
issues: []
discussions: []
---

# Utilizzo di Safe nel Progetto il progetto

## Introduzione

[Safe](https://github.com/thecodingmachine/safe) è una libreria che fornisce versioni sicure delle funzioni PHP native. Queste funzioni lanciano eccezioni anziché restituire `false` in caso di errore, rendendo il codice più sicuro e più facile da leggere.

## Installazione

Per installare Safe nel progetto, eseguire:

```bash
composer require thecodingmachine/safe
```

## Utilizzo Base

### Prima (senza Safe)

```php
$content = file_get_contents('file.txt');
if ($content === false) {
    throw new Exception('Impossibile leggere il file file.txt');
}

$data = json_decode($content, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    throw new Exception('JSON non valido: ' . json_last_error_msg());
}
```

### Dopo (con Safe)

```php
use function Safe\file_get_contents;
use function Safe\json_decode;

$content = file_get_contents('file.txt'); // Lancia un'eccezione se il file non esiste
$data = json_decode($content, true); // Lancia un'eccezione se il JSON non è valido
```

## Integrazione con PHPStan

Per garantire che tutte le funzioni PHP siano utilizzate in modo sicuro, è possibile installare la regola PHPStan di Safe:

```bash
composer require --dev thecodingmachine/phpstan-safe-rule
```

Aggiungere poi al file `phpstan.neon.dist`:

```neon
includes:
    - vendor/thecodingmachine/phpstan-safe-rule/phpstan-safe-rule.neon
```

## Migrazione Automatica

Per convertire automaticamente tutte le funzioni PHP nelle loro varianti safe, utilizzare Rector:

```bash
composer require --dev rector/rector
vendor/bin/rector process Modules/Cms/app --config vendor/thecodingmachine/safe/rector-migrate.php
```

## Funzioni Supportate

Safe supporta tutte le funzioni PHP principali che restituiscono `false` in caso di errore, tra cui:

- File system (`file_get_contents`, `file_put_contents`, `mkdir`, ...)
- JSON (`json_decode`, `json_encode`, ...)
- Stringhe (`substr`, `strpos`, ...)
- Array (`array_merge`, `array_search`, ...)
- Date (`date`, `date_create`, ...)
- cURL (`curl_init`, `curl_exec`, ...)
- E molte altre...

## Gestione delle Eccezioni

Tutte le funzioni Safe lanciano eccezioni specifiche per ciascun gruppo di funzioni:

```php
try {
    $content = Safe\file_get_contents('file.txt');
} catch (Safe\Exceptions\FilesystemException $e) {
    // Gestire l'errore specifico del file system
}

try {
    $data = Safe\json_decode($content);
} catch (Safe\Exceptions\JsonException $e) {
    // Gestire l'errore specifico del JSON
}
```

## Performance

L'impatto sulle performance è minimo, circa 700μs per richiesta. Questo è un compromesso accettabile rispetto al miglioramento della sicurezza e della leggibilità del codice.

## sprint-planning.md

<!-- source: sprint-planning.md -->

---
title: "sprint planning"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "sprint planning"
issues: []
discussions: []
module: theme
topic: sprint-planning
canonical: ../../../Themes/docs/shared-components/SPRINT_PLANNING-Modules.md
---

See canonical documentation: ../../../Themes/docs/shared-components/SPRINT_PLANNING-Modules.md

## sprint_planning.md

<!-- source: sprint_planning.md -->

---
title: "Sprint Planning"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "sprint planning"
issues: []
discussions: []
---

# Cms Module - Sprint Planning

**Module:** Cms  
**Sprint:** Sprint 1 (March 12-25, 2026)  
**Version:** 1.0.0

## Sprint Goal

Launch core CMS page builder with content creation and publishing capabilities.

**Success Criteria:**
- ✅ Pages can be created and edited
- ✅ Rich text editor integrated
- ✅ Media library accessible
- ✅ Publishing workflow working
- ✅ Test coverage >80%

---

## Sprint Backlog

### User Stories

| ID | Story | Points |
|----|-------|--------|
| CMS-101 | Page CRUD | 8 |
| CMS-102 | Rich text editor | 5 |
| CMS-103 | Media integration | 5 |
| CMS-104 | Publishing workflow | 5 |
| CMS-105 | Page templates | 3 |
| CMS-106 | CMS tests | 5 |

---

## Capacity Planning

| Role | Availability |
|------|--------------|
| Backend | 100% |
| Frontend | 100% |
| QA | 50% |

**Capacity:** 28 story points

---

## Definition of Done

- Acceptance criteria met
- Code reviewed
- Tests passing
- Documentation updated

---

## Risks

| Risk | Mitigation |
|------|------------|
| Editor complexity | Use proven library |
| Performance | Lazy loading, caching |

---

## ui-link-1.md

<!-- source: ui-link-1.md -->

---
title: "ui link 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ui link 1"
issues: []
discussions: []
---

# Collegamenti al Modulo UI

Questo documento fornisce collegamenti bidirezionali tra il modulo Cms e il modulo UI.

## Componenti UI nel Frontend

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms

## Collegamenti Principali

- [Componenti UI](../../UI/docs/README.md) - Panoramica dei componenti UI disponibili
- [Componenti Filament](../../ui/docs/filament-components.md) - Componenti personalizzati per Filament
- [Componenti Blade](../../ui/docs/blade-components.md) - Componenti Blade riutilizzabili

## Utilizzo dei Componenti UI nel Frontend

Il modulo Cms utilizza i componenti UI definiti nel modulo UI per:

1. **Interfaccia utente frontend** - Layout, navigazione, form
2. **Blocchi di contenuto** - Componenti visivi per i blocchi
3. **Temi** - Elementi di design coerenti

## Collegamento Bidirezionale

Questo documento è collegato bidirezionalmente con [cms-link.md](../../ui/docs/cms-link.md) nel modulo UI.

> Aggiorna entrambi i riferimenti se modifichi l'utilizzo dei componenti UI nel frontend o aggiungi nuove integrazioni.

## ui-link_1.md

<!-- source: ui-link_1.md -->

---
title: "ui link 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ui link 1"
issues: []
discussions: []
---

# Collegamenti al Modulo UI

Questo documento fornisce collegamenti bidirezionali tra il modulo Cms e il modulo UI.

## Componenti UI nel Frontend

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms

## Collegamenti Principali

- [Componenti UI](../../UI/docs/README.md) - Panoramica dei componenti UI disponibili
- [Componenti Filament](../../UI/docs/wiki/reference/raccolta-interfaccia-parte-c.md#filament-components-2eb98a4284) - Componenti personalizzati per Filament
- [Componenti Blade](../../UI/docs/wiki/reference/raccolta-interfaccia.md#blade-components-dabea4aab7) - Componenti Blade riutilizzabili

## Utilizzo dei Componenti UI nel Frontend

Il modulo Cms utilizza i componenti UI definiti nel modulo UI per:

1. **Interfaccia utente frontend** - Layout, navigazione, form
2. **Blocchi di contenuto** - Componenti visivi per i blocchi
3. **Temi** - Elementi di design coerenti

## Collegamento Bidirezionale

Questo documento è collegato bidirezionalmente con [cms-link.md](../../UI/docs/wiki/reference/raccolta-funzionalita.md#cms-link-c6270110ba) nel modulo UI.

> Aggiorna entrambi i riferimenti se modifichi l'utilizzo dei componenti UI nel frontend o aggiungi nuove integrazioni.

## upgrade.md

<!-- source: upgrade.md -->

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "upgrade"
issues: []
discussions: []
title: Aggiornamenti
description: Aggiornamenti
extends: _layouts.documentation
section: content
---

# Aggiornamenti {#aggiornamenti}

Cms onsiste in un pacchetto PHP.

Quindi per aggiornare basta dare il comando in console:

composer update laraxot/module_cms

Assicurarsi di cancellare la cache delle viste di Laravel dopo l'aggiornamento:

```console
php artisan view:clear
```

Infine, se si sono pubblicati il file di configurazione o i modelli Blade, assicurarsi che le personalizzazioni siano aggiornate con i valori predefiniti.

### Verifica dei pacchetti installati

È possibile utilizzare il comando Artisan incorporato per visualizzare le versioni installate dei pacchetti:

```console
php artisan module_cms:show-versions
```
## Collegamenti tra versioni di upgrade.md
* [upgrade.md](laravel/modules/lang/docs/upgrade.md)
* [upgrade.md](laravel/modules/cms/docs/upgrade.md)

## user-link-1.md

<!-- source: user-link-1.md -->

---
title: "user link 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "user link 1"
issues: []
discussions: []
---

# Collegamento al Modulo User

Questo documento descrive le relazioni e i collegamenti tra il modulo Cms e il modulo User per quanto riguarda i componenti Filament e le convenzioni di namespace.

## Convenzioni di Namespace

Sia il modulo Cms che il modulo User seguono le stesse convenzioni di namespace per i componenti Filament:

- Il namespace corretto è sempre `Modules\<NomeModulo>\Filament`, anche se i file si trovano in `app/Filament`
- Non va mai aggiunto `App` nel namespace

Per dettagli specifici, consulta:
- [Convenzioni Namespace Filament](./convenzioni-namespace-filament.md) in questo modulo
- [Convenzioni di Namespace](../../User/docs/wiki/reference/raccolta-funzionalita.md#namespace-conventions-5ba555c184) nel modulo User

## Punti di Integrazione

- **Componenti UI condivisi**: Alcuni componenti UI del modulo Cms sono utilizzati anche nel modulo User
- **Convenzioni di stile**: Entrambi i moduli seguono le stesse convenzioni di stile per garantire coerenza
- **Filament Resources**: I resource di entrambi i moduli interagiscono in diverse parti dell'applicazione

## Collegamenti Bidirezionali

- [Convenzioni di Namespace nel modulo User](../../User/docs/wiki/reference/raccolta-funzionalita.md#namespace-conventions-5ba555c184)
- [Best Practices Filament nel modulo User](../../user/docs/filament_best_practices.md)

---

title: "user link 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "user link 1"
issues: []
discussions: []
### Nota Importante
Quando aggiungi nuovi componenti Filament, assicurati di:
1. Utilizzare il namespace corretto
2. Seguire le convenzioni di stile condivise
3. Mantenere aggiornata la documentazione in entrambi i moduli

## Collegamenti tra versioni di user-link.md
* [user-link.md](wiki/reference/raccolta-funzionalita-parte-f.md#user-link-a2b6c637ed)
* [user-link.md](wiki/reference/raccolta-funzionalita-parte-f.md#user-link-a2b6c637ed)

## user-link_1.md

<!-- source: user-link_1.md -->

---
title: "user link 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "user link 1"
issues: []
discussions: []
---

# Collegamento al Modulo User

Questo documento descrive le relazioni e i collegamenti tra il modulo Cms e il modulo User per quanto riguarda i componenti Filament e le convenzioni di namespace.

## Convenzioni di Namespace

Sia il modulo Cms che il modulo User seguono le stesse convenzioni di namespace per i componenti Filament:

- Il namespace corretto è sempre `Modules\<NomeModulo>\Filament`, anche se i file si trovano in `app/Filament`
- Non va mai aggiunto `App` nel namespace

Per dettagli specifici, consulta:
- [Convenzioni Namespace Filament](./convenzioni-namespace-filament.md) in questo modulo
- [Convenzioni di Namespace](../../User/docs/wiki/reference/raccolta-funzionalita.md#namespace-conventions-5ba555c184) nel modulo User

## Punti di Integrazione

- **Componenti UI condivisi**: Alcuni componenti UI del modulo Cms sono utilizzati anche nel modulo User
- **Convenzioni di stile**: Entrambi i moduli seguono le stesse convenzioni di stile per garantire coerenza
- **Filament Resources**: I resource di entrambi i moduli interagiscono in diverse parti dell'applicazione

## Collegamenti Bidirezionali

- [Convenzioni di Namespace nel modulo User](../../User/docs/wiki/reference/raccolta-funzionalita.md#namespace-conventions-5ba555c184)
- [Best Practices Filament nel modulo User](../../User/docs/FILAMENT_BEST_PRACTICES.md)

---

title: "user link 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "user link 1"
issues: []
discussions: []
### Nota Importante
Quando aggiungi nuovi componenti Filament, assicurati di:
1. Utilizzare il namespace corretto
2. Seguire le convenzioni di stile condivise
3. Mantenere aggiornata la documentazione in entrambi i moduli

## Collegamenti tra versioni di user-link.md
* [user-link.md](wiki/reference/raccolta-funzionalita-parte-f.md#user-link-a2b6c637ed)
* [user-link.md](wiki/reference/raccolta-funzionalita-parte-f.md#user-link-a2b6c637ed)

## user-research.md

<!-- source: user-research.md -->

---
title: "user research"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "user research"
issues: []
discussions: []
module: theme
topic: user-research
canonical: ../../../Themes/docs/shared-components/USER_RESEARCH-Modules.md
---

See canonical documentation: ../../../Themes/docs/shared-components/USER_RESEARCH-Modules.md

## user_research.md

<!-- source: user_research.md -->

---
title: "User Research"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "user research"
issues: []
discussions: []
---

# Cms Module - User Research

**Module:** Cms  
**Version:** 1.0.0  
**Owner:** Product Team

## Research Goals

1. Understand content creator workflows
2. Identify pain points with current process
3. Validate CMS UX
4. Determine training needs

---

## Research Questions

| ID | Question | Priority |
|----|----------|----------|
| RQ1 | What content do teams create? | P0 |
| RQ2 | What are current pain points? | P0 |
| RQ3 | What features are essential? | P1 |
| RQ4 | What training is needed? | P1 |

---

## Methodology

- **Interviews:** 10 content creators
- **Workflow Analysis:** Current process mapping
- **Usability Testing:** CMS prototype testing
- **Surveys:** 50+ potential users

---

## Participant Profiles

### Marketing Manager
- **Needs:** Campaign pages, landing pages
- **Frequency:** Weekly
- **Technical Level:** Low

### Content Writer
- **Needs:** Article creation, editing
- **Frequency:** Daily
- **Technical Level:** Medium

### Support Lead
- **Needs:** Help documentation, FAQs
- **Frequency:** Weekly
- **Technical Level:** Low

---

## Key Findings

### Finding 1: Speed Important
Users want to publish content quickly.

### Finding 2: Preview Critical
Users need to see content before publishing.

### Finding 3: Collaboration Needed
Multiple users often work on same content.

### Finding 4: Training Essential
Non-technical users need onboarding.

---

## Recommendations

### Immediate
- Create intuitive page builder
- Add real-time preview
- Implement basic workflows

### Long-Term
- Build collaboration features
- Create video training library
- Add content analytics

---

## validate-links.md

<!-- source: validate-links.md -->

---
title: "validate links"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "validate links"
issues: []
discussions: []
---

# Sistema di Validazione Link Relativi

## 🔍 **Controlli Automatici**

### **Script di Validazione**

```bash
#!/bin/bash
# validate-links.sh - Sistema controllo link relativi

echo "🔍 CONTROLLO LINK ASSOLUTI VIETATI"
echo "=================================="

# Controllo 1: Path assoluti /var/www/html
echo "❌ Cercando path assoluti /var/www/html..."
ABSOLUTE_PATHS=$(grep -r "/var/www/html" Modules/*/docs/ --include="*.md" | wc -l)
if [ $ABSOLUTE_PATHS -gt 0 ]; then
    echo "🚨 ERRORE: Trovati $ABSOLUTE_PATHS link assoluti VIETATI!"
    grep -r "/var/www/html" Modules/*/docs/ --include="*.md"
else
    echo "✅ Nessun path assoluto trovato"
fi

# Controllo 2: Link relativi errati ../../laravel/
echo -e "\n❌ Cercando link relativi errati ../../laravel/..."
WRONG_RELATIVE=$(grep -r "\.\./\.\./laravel/" Modules/*/docs/ --include="*.md" | wc -l)
if [ $WRONG_RELATIVE -gt 0 ]; then
    echo "🚨 ERRORE: Trovati $WRONG_RELATIVE link relativi errati!"
    grep -r "\.\./\.\./laravel/" Modules/*/docs/ --include="*.md"
else
    echo "✅ Nessun link relativo errato trovato"
fi

# Controllo 3: Progetti vecchi base_<nome progetto>
echo -e "\n❌ Cercando riferimenti progetti vecchi..."
OLD_PROJECTS=$(grep -r "base_<nome progetto>" Modules/*/docs/ --include="*.md" | wc -l)
if [ $OLD_PROJECTS -gt 0 ]; then
    echo "🚨 ERRORE: Trovati $OLD_PROJECTS riferimenti a progetti vecchi!"
    grep -r "base_<nome progetto>" Modules/*/docs/ --include="*.md"
else
    echo "✅ Nessun riferimento a progetti vecchi trovato"
fi

echo -e "\n📊 RIEPILOGO CONTROLLI"
echo "======================"
echo "Path assoluti: $ABSOLUTE_PATHS"
echo "Link errati: $WRONG_RELATIVE"
echo "Progetti vecchi: $OLD_PROJECTS"

TOTAL_ERRORS=$((ABSOLUTE_PATHS + WRONG_RELATIVE + OLD_PROJECTS))
if [ $TOTAL_ERRORS -eq 0 ]; then
    echo "🎉 TUTTI I CONTROLLI SUPERATI!"
    exit 0
else
    echo "🚨 ERRORI TOTALI: $TOTAL_ERRORS"
    exit 1
fi
```

### **Utilizzo Script**

```bash
# Rendere eseguibile
chmod +x validate-links.sh

# Eseguire controlli
./validate-links.sh

# Integrazione in CI/CD
# Aggiungere al pipeline per bloccare merge con errori
```

## 🛡️ **Regole di Prevenzione**

### **Pre-commit Hook**
```bash
#!/bin/bash
# .git/hooks/pre-commit

# Controlla link assoluti prima del commit
if grep -r "/var/www/html" Modules/*/docs/ --include="*.md" >/dev/null 2>&1; then
    echo "🚨 COMMIT BLOCCATO: Link assoluti trovati nella documentazione!"
    echo "Correggi i link usando percorsi relativi prima del commit."
    exit 1
fi
```

### **Controlli IDE**
- **VSCode**: Estensione "Markdown All in One" per validazione link
- **PHPStorm**: Plugin "Markdown Navigator" con controllo link
- **Vim**: Plugin "markdown-preview" con validazione

### **Controlli Automatici GitHub Actions**
```yaml
name: Validate Documentation Links
on: [push, pull_request]
jobs:
  validate-links:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - name: Check for absolute paths
        run: |
          if grep -r "/var/www/html" Modules/*/docs/ --include="*.md"; then
            echo "::error::Absolute paths found in documentation"
            exit 1
          fi
```

## 📋 **Checklist Validazione**

### **Prima di Commit**
- [ ] Eseguire `validate-links.sh`
- [ ] Controllare che tutti i link siano relativi
- [ ] Verificare che i percorsi puntino ai file corretti
- [ ] Testare almeno 3 link random manualmente

### **Prima di Merge**
- [ ] Pipeline CI/CD passa tutti i controlli
- [ ] Nessun link assoluto in tutta la documentazione
- [ ] Nessun riferimento a progetti vecchi
- [ ] Documentazione README aggiornata

### **Manutenzione Periodica**
- [ ] Controllo mensile con script validazione
- [ ] Aggiornamento regole se necessario
- [ ] Training team su regole link relativi
- [ ] Review documentazione nuovi moduli

## 🎯 **Obiettivi di Qualità**

### **Target Metriche**
- **Link assoluti**: 0 (zero tolleranza)
- **Link relativi errati**: 0 (zero tolleranza)
- **Link rotti**: < 1% (controllo manuale)
- **Copertura documentazione**: > 90%

### **SLA Correzioni**
- **Link assoluti**: Correzione immediata (blocca deploy)
- **Link rotti**: Correzione entro 24h
- **Documentazione mancante**: Entro 1 settimana

## 🧠 **Memoria e Apprendimento**

### **Pattern Comuni Errori**
1. Copy-paste da documentazione esterna
2. Path assoluti in esempi di codice
3. Riferimenti hardcoded a ambienti specifici
4. Link a documentazione esterna non relative

### **Soluzioni Automatiche**
- Snippet IDE per link relativi
- Template documentazione con esempi corretti
- Script di conversione automatica path assoluti
- Linter personalizzato per documentazione

---

title: "validate links"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "validate links"
issues: []
discussions: []
**Ultimo aggiornamento**: Gennaio 2025
**Versione**: 1.0
**Integrazione**: Sistema CI/CD e pre-commit hooks

## volt-folio-esempio-1.md

<!-- source: volt-folio-esempio-1.md -->

---
title: "volt folio esempio 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "volt folio esempio 1"
issues: []
discussions: []
---

# Esempio Pratico: Laravel Volt con Folio

Questa documentazione fornisce un esempio pratico di implementazione di Laravel Volt insieme a Laravel Folio, basato sul repository di esempio ufficiale.

## Struttura del Progetto

```
laravel-news-volt-folio-example/
├── app/
├── resources/
│   ├── views/
│   │   └── components/
│   └── pages/
├── routes/
└── tests/
```

## Setup Iniziale

### 1. Requisiti

```json
{
    "require": {
        "php": "^8.1",
        "laravel/framework": "^10.0",
        "livewire/volt": "^1.0",
        "livewire/livewire": "^3.0"
    }
}
```

### 2. Installazione

```bash
composer create-project laravel/laravel volt-example
cd volt-example
composer require livewire/volt
php artisan volt:install
```

## Implementazione dei Componenti

### 1. Componente Base con Volt

```php
<?php
// resources/views/pages/index.blade.php

use function Livewire\Volt\{state, computed};

state(['title' => 'Benvenuto in Volt']);

$welcomeMessage = computed(function () {
    return "Ciao! {$this->title}";
});

?>

<x-layout>
    <div>
        <h1>{{ $welcomeMessage }}</h1>
    </div>
</x-layout>
```

### 2. Form Interattivo

```php
<?php
// resources/views/pages/contact.blade.php

use function Livewire\Volt\{state, rules};

state([
    'name' => '',
    'email' => '',
    'message' => ''
]);

rules([
    'name' => 'required|min:3',
    'email' => 'required|email',
    'message' => 'required|min:10'
]);

$submit = function () {
    $this->validate();

    // Logica di invio
    session()->flash('success', 'Messaggio inviato con successo!');

    $this->reset();
};

?>

<x-layout>
    <form wire:submit="submit">
        <div>
            <label>Nome</label>
            <input type="text" wire:model="name">
            @error('name') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <label>Email</label>
            <input type="email" wire:model="email">
            @error('email') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <label>Messaggio</label>
            <textarea wire:model="message"></textarea>
            @error('message') <span>{{ $message }}</span> @enderror
        </div>

        <button type="submit">Invia</button>
    </form>
</x-layout>
```

### 3. Lista Dinamica con Filtri

```php
<?php
// resources/views/pages/users.blade.php

use function Livewire\Volt\{state, computed};
use App\Models\User;

state(['search' => '']);

$users = computed(function () {
    return User::query()
        ->when($this->search, fn($query) =>
            $query->where('name', 'like', "%{$this->search}%")
        )
        ->latest()
        ->get();
});

?>

<div>
    <input type="text"
           wire:model.live="search"
           placeholder="Cerca utenti...">

    <ul>
        @foreach($users as $user)
            <li>{{ $user->name }}</li>
        @endforeach
    </ul>
</div>
```

## Layout e Componenti Condivisi

### 1. Layout Base

```php
// resources/views/components/layout.blade.php

<!DOCTYPE html>
<html>
<head>
    <title>{{ $title ?? 'Volt Example' }}</title>
    @livewireStyles
</head>
<body>
    <nav>
        <!-- Navigazione -->
    </nav>

    <main>
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
```

### 2. Componente di Navigazione

```php
<?php
// resources/views/components/nav.blade.php

use function Livewire\Volt\{state};

state(['isOpen' => false]);

$toggle = fn () => $this->isOpen = !$this->isOpen;

?>

<nav>
    <button wire:click="toggle">
        Menu
    </button>

    <div x-show="isOpen">
        <a href="/">Home</a>
        <a href="/contact">Contatti</a>
        <a href="/users">Utenti</a>
    </div>
</nav>
```

## Testing

### 1. Test Funzionali

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use Livewire\Volt\Volt;

class ContactFormTest extends TestCase
{
    /** @test */
    public function it_validates_form_fields()
    {
        Volt::test('contact')
            ->set('name', '')
            ->set('email', 'invalid-email')
            ->set('message', '')
            ->call('submit')
            ->assertHasErrors(['name', 'email', 'message']);
    }

    /** @test */
    public function it_submits_valid_form()
    {
        Volt::test('contact')
            ->set('name', 'Mario Rossi')
            ->set('email', 'mario@example.com')
            ->set('message', 'Messaggio di test')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSessionHas('success');
    }
}
```

## Best Practices dall'Esempio

1. **Organizzazione File**
   - Separare i componenti per funzionalità
   - Utilizzare sottocartelle per organizzare i componenti
   - Mantenere i layout separati dai componenti

2. **Gestione Stato**
   - Utilizzare `state()` per proprietà reattive
   - Implementare `computed()` per dati derivati
   - Gestire validazioni con `rules()`

3. **Performance**
   - Utilizzare `wire:model.live` con debounce per ricerche
   - Implementare paginazione per liste lunghe
   - Ottimizzare query del database

4. **Testing**
   - Testare validazioni form
   - Verificare comportamenti interattivi
   - Testare computed properties

## Riferimenti

- [Repository Esempio](https://github.com/jasonlbeggs/laravel-news-volt-folio-example)
- [Documentazione Laravel Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Laravel Folio](https://github.com/laravel/folio)
- [Livewire](https://livewire.laravel.com)

## volt-folio-esempio_1.md

<!-- source: volt-folio-esempio_1.md -->

---
title: "volt folio esempio 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "volt folio esempio 1"
issues: []
discussions: []
---

# Esempio Pratico: Laravel Volt con Folio

Questa documentazione fornisce un esempio pratico di implementazione di Laravel Volt insieme a Laravel Folio, basato sul repository di esempio ufficiale.

## Struttura del Progetto

```
laravel-news-volt-folio-example/
├── app/
├── resources/
│   ├── views/
│   │   └── components/
│   └── pages/
├── routes/
└── tests/
```

## Setup Iniziale

### 1. Requisiti

```json
{
    "require": {
        "php": "^8.1",
        "laravel/framework": "^10.0",
        "livewire/volt": "^1.0",
        "livewire/livewire": "^3.0"
    }
}
```

### 2. Installazione

```bash
composer create-project laravel/laravel volt-example
cd volt-example
composer require livewire/volt
php artisan volt:install
```

## Implementazione dei Componenti

### 1. Componente Base con Volt

```php
<?php
// resources/views/pages/index.blade.php

use function Livewire\Volt\{state, computed};

state(['title' => 'Benvenuto in Volt']);

$welcomeMessage = computed(function () {
    return "Ciao! {$this->title}";
});

?>

<x-layout>
    <div>
        <h1>{{ $welcomeMessage }}</h1>
    </div>
</x-layout>
```

### 2. Form Interattivo

```php
<?php
// resources/views/pages/contact.blade.php

use function Livewire\Volt\{state, rules};

state([
    'name' => '',
    'email' => '',
    'message' => ''
]);

rules([
    'name' => 'required|min:3',
    'email' => 'required|email',
    'message' => 'required|min:10'
]);

$submit = function () {
    $this->validate();
    
    // Logica di invio
    session()->flash('success', 'Messaggio inviato con successo!');
    
    $this->reset();
};

?>

<x-layout>
    <form wire:submit="submit">
        <div>
            <label>Nome</label>
            <input type="text" wire:model="name">
            @error('name') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <label>Email</label>
            <input type="email" wire:model="email">
            @error('email') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <label>Messaggio</label>
            <textarea wire:model="message"></textarea>
            @error('message') <span>{{ $message }}</span> @enderror
        </div>

        <button type="submit">Invia</button>
    </form>
</x-layout>
```

### 3. Lista Dinamica con Filtri

```php
<?php
// resources/views/pages/users.blade.php

use function Livewire\Volt\{state, computed};
use App\Models\User;

state(['search' => '']);

$users = computed(function () {
    return User::query()
        ->when($this->search, fn($query) => 
            $query->where('name', 'like', "%{$this->search}%")
        )
        ->latest()
        ->get();
});

?>

<div>
    <input type="text" 
           wire:model.live="search" 
           placeholder="Cerca utenti...">

    <ul>
        @foreach($users as $user)
            <li>{{ $user->name }}</li>
        @endforeach
    </ul>
</div>
```

## Layout e Componenti Condivisi

### 1. Layout Base

```php
// resources/views/components/layout.blade.php

<!DOCTYPE html>
<html>
<head>
    <title>{{ $title ?? 'Volt Example' }}</title>
    @livewireStyles
</head>
<body>
    <nav>
        <!-- Navigazione -->
    </nav>

    <main>
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
```

### 2. Componente di Navigazione

```php
<?php
// resources/views/components/nav.blade.php

use function Livewire\Volt\{state};

state(['isOpen' => false]);

$toggle = fn () => $this->isOpen = !$this->isOpen;

?>

<nav>
    <button wire:click="toggle">
        Menu
    </button>

    <div x-show="isOpen">
        <a href="/">Home</a>
        <a href="/contact">Contatti</a>
        <a href="/users">Utenti</a>
    </div>
</nav>
```

## Testing

### 1. Test Funzionali

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use Livewire\Volt\Volt;

class ContactFormTest extends TestCase
{
    /** @test */
    public function it_validates_form_fields()
    {
        Volt::test('contact')
            ->set('name', '')
            ->set('email', 'invalid-email')
            ->set('message', '')
            ->call('submit')
            ->assertHasErrors(['name', 'email', 'message']);
    }

    /** @test */
    public function it_submits_valid_form()
    {
        Volt::test('contact')
            ->set('name', 'Mario Rossi')
            ->set('email', 'mario@example.com')
            ->set('message', 'Messaggio di test')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSessionHas('success');
    }
}
```

## Best Practices dall'Esempio

1. **Organizzazione File**
   - Separare i componenti per funzionalità
   - Utilizzare sottocartelle per organizzare i componenti
   - Mantenere i layout separati dai componenti

2. **Gestione Stato**
   - Utilizzare `state()` per proprietà reattive
   - Implementare `computed()` per dati derivati
   - Gestire validazioni con `rules()`

3. **Performance**
   - Utilizzare `wire:model.live` con debounce per ricerche
   - Implementare paginazione per liste lunghe
   - Ottimizzare query del database

4. **Testing**
   - Testare validazioni form
   - Verificare comportamenti interattivi
   - Testare computed properties

## Riferimenti

- [Repository Esempio](https://github.com/jasonlbeggs/laravel-news-volt-folio-example)
- [Documentazione Laravel Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Laravel Folio](https://github.com/laravel/folio)
- [Livewire](https://livewire.laravel.com)

## volt-introduction-1.md

<!-- source: volt-introduction-1.md -->

---
title: "volt introduction 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "volt introduction 1"
issues: []
discussions: []
---

# Introduzione a Laravel Volt

Questa documentazione introduce Laravel Volt, un'API funzionale elegantemente progettata per Livewire, che permette di combinare la logica PHP e i template Blade nello stesso file.

## Cos'è Volt?

Volt è un'API funzionale per Livewire che consente di:
- Mantenere la logica PHP e i template Blade nello stesso file
- Ridurre il boilerplate code
- Sfruttare tutte le funzionalità di Livewire
- Compilare automaticamente il codice funzionale in classi Livewire standard

## Struttura Base

Un componente Volt base ha questa struttura:

```php
<?php

use function Livewire\Volt\{state};

state(['count' => 0]);

$increment = function () {
    $this->count++;
};

?>

<div>
    <h1>{{ $count }}</h1>
    <button wire:click="increment">+</button>
</div>
```

## Caratteristiche Principali

### 1. Proprietà Reattive e Bloccate

```php
<?php

use function Livewire\Volt\{state, locked};

// Proprietà reattiva standard
state(['email' => '']);

// Proprietà bloccata (immutabile)
locked(['apiKey' => config('services.api.key')]);

?>
```

### 2. Integrazione con Folio

Volt si integra perfettamente con Laravel Folio per creare pagine interattive. Esempio di una pagina counter:

```php
<?php

use function Livewire\Volt\{state};

state(['count' => 0]);

$increment = function () {
    $this->count++;
};

?>

<x-layout>
    @volt('counter')
        <div>
            <h1>{{ $count }}</h1>
            <button wire:click="increment">+</button>
        </div>
    @endvolt
</x-layout>
```

### 3. Componenti Inline

È possibile utilizzare componenti Volt direttamente nelle pagine Blade senza necessità di file separati:

```php
<div>
    @volt
    <div>
        <h1>{{ $count }}</h1>
        <button wire:click="increment">+</button>
    </div>
    @endvolt
</div>
```

## Testing

I componenti Volt possono essere testati come qualsiasi altro componente Livewire:

```php
<?php

use Tests\TestCase;
use Livewire\Volt\Volt;

class CounterTest extends TestCase
{
    /** @test */
    public function it_can_increment_count()
    {
        Volt::test('counter')
            ->assertSee('0')
            ->call('increment')
            ->assertSee('1');
    }
}
```

## Best Practices

1. **Organizzazione del Codice**
   - Mantenere i componenti piccoli e focalizzati
   - Utilizzare computed properties per logica derivata
   - Separare le responsabilità

2. **Performance**
   - Utilizzare proprietà bloccate per dati immutabili
   - Evitare computazioni pesanti nelle proprietà computed
   - Implementare caching dove necessario

3. **Testing**
   - Testare ogni componente in isolamento
   - Verificare gli stati e le transizioni
   - Testare le interazioni utente

## Vantaggi di Volt

1. **Riduzione del Boilerplate**
   - Meno codice ripetitivo
   - Sintassi più concisa
   - Maggiore leggibilità

2. **Colocazione del Codice**
   - Logica e template nello stesso file
   - Migliore manutenibilità
   - Più facile da comprendere

3. **Compatibilità Livewire**
   - Accesso a tutte le funzionalità Livewire
   - Compatibilità con l'ecosistema esistente
   - Facile migrazione da/verso componenti Livewire standard

## Migrazione e Compatibilità

1. **Da Livewire a Volt**
   - Conversione graduale dei componenti
   - Mantenimento della compatibilità
   - Nessuna perdita di funzionalità

2. **Compatibilità con Laravel**
   - Integrazione completa con Laravel
   - Supporto per tutte le funzionalità Laravel
   - Accesso all'intero ecosistema

## Riferimenti

- [Annuncio Ufficiale Laravel Volt](https://blog.laravel.com/introducing-volt-an-elegantly-crafted-functional-api-for-livewire)
- [Documentazione Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Livewire](https://livewire.laravel.com)
- [Laravel Folio](https://github.com/laravel/folio)

## Collegamenti tra versioni di volt-introduction.md
* [volt-introduction.md](laravel/modules/cms/docs/volt-introduction.md)
* [volt-introduction.md](laravel/modules/cms/docs/components/volt-introduction.md)

## volt-introduction_1.md

<!-- source: volt-introduction_1.md -->

---
title: "volt introduction 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "volt introduction 1"
issues: []
discussions: []
---

# Introduzione a Laravel Volt

Questa documentazione introduce Laravel Volt, un'API funzionale elegantemente progettata per Livewire, che permette di combinare la logica PHP e i template Blade nello stesso file.

## Cos'è Volt?

Volt è un'API funzionale per Livewire che consente di:
- Mantenere la logica PHP e i template Blade nello stesso file
- Ridurre il boilerplate code
- Sfruttare tutte le funzionalità di Livewire
- Compilare automaticamente il codice funzionale in classi Livewire standard

## Struttura Base

Un componente Volt base ha questa struttura:

```php
<?php

use function Livewire\Volt\{state};

state(['count' => 0]);

$increment = function () {
    $this->count++;
};

?>

<div>
    <h1>{{ $count }}</h1>
    <button wire:click="increment">+</button>
</div>
```

## Caratteristiche Principali

### 1. Proprietà Reattive e Bloccate

```php
<?php

use function Livewire\Volt\{state, locked};

// Proprietà reattiva standard
state(['email' => '']);

// Proprietà bloccata (immutabile)
locked(['apiKey' => config('services.api.key')]);

?>
```

### 2. Integrazione con Folio

Volt si integra perfettamente con Laravel Folio per creare pagine interattive. Esempio di una pagina counter:

```php
<?php

use function Livewire\Volt\{state};

state(['count' => 0]);

$increment = function () {
    $this->count++;
};

?>

<x-layout>
    @volt('counter')
        <div>
            <h1>{{ $count }}</h1>
            <button wire:click="increment">+</button>
        </div>
    @endvolt
</x-layout>
```

### 3. Componenti Inline

È possibile utilizzare componenti Volt direttamente nelle pagine Blade senza necessità di file separati:

```php
<div>
    @volt
    <div>
        <h1>{{ $count }}</h1>
        <button wire:click="increment">+</button>
    </div>
    @endvolt
</div>
```

## Testing

I componenti Volt possono essere testati come qualsiasi altro componente Livewire:

```php
<?php

use Tests\TestCase;
use Livewire\Volt\Volt;

class CounterTest extends TestCase
{
    /** @test */
    public function it_can_increment_count()
    {
        Volt::test('counter')
            ->assertSee('0')
            ->call('increment')
            ->assertSee('1');
    }
}
```

## Best Practices

1. **Organizzazione del Codice**
   - Mantenere i componenti piccoli e focalizzati
   - Utilizzare computed properties per logica derivata
   - Separare le responsabilità

2. **Performance**
   - Utilizzare proprietà bloccate per dati immutabili
   - Evitare computazioni pesanti nelle proprietà computed
   - Implementare caching dove necessario

3. **Testing**
   - Testare ogni componente in isolamento
   - Verificare gli stati e le transizioni
   - Testare le interazioni utente

## Vantaggi di Volt

1. **Riduzione del Boilerplate**
   - Meno codice ripetitivo
   - Sintassi più concisa
   - Maggiore leggibilità

2. **Colocazione del Codice**
   - Logica e template nello stesso file
   - Migliore manutenibilità
   - Più facile da comprendere

3. **Compatibilità Livewire**
   - Accesso a tutte le funzionalità Livewire
   - Compatibilità con l'ecosistema esistente
   - Facile migrazione da/verso componenti Livewire standard

## Migrazione e Compatibilità

1. **Da Livewire a Volt**
   - Conversione graduale dei componenti
   - Mantenimento della compatibilità
   - Nessuna perdita di funzionalità

2. **Compatibilità con Laravel**
   - Integrazione completa con Laravel
   - Supporto per tutte le funzionalità Laravel
   - Accesso all'intero ecosistema

## Riferimenti

- [Annuncio Ufficiale Laravel Volt](https://blog.laravel.com/introducing-volt-an-elegantly-crafted-functional-api-for-livewire)
- [Documentazione Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Livewire](https://livewire.laravel.com)
- [Laravel Folio](https://github.com/laravel/folio) 

## Collegamenti tra versioni di volt-introduction.md
* [volt-introduction.md](laravel/Modules/Cms/docs/volt-introduction.md)
* [volt-introduction.md](laravel/Modules/Cms/docs/components/volt-introduction.md)

## volt-web-application-1.md

<!-- source: volt-web-application-1.md -->

---
title: "volt web application 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "volt web application 1"
issues: []
discussions: []
---

# Sviluppo Applicazioni Web con Laravel Volt

Questa guida spiega come sviluppare applicazioni web moderne utilizzando Laravel Volt, concentrandosi sulla creazione di componenti reattivi e sulla gestione dello stato dell'applicazione.

## Prerequisiti

- Laravel 10+
- Laravel Volt
- Livewire 3+
- PHP 8.1+
- Composer

## Installazione e Setup

### 1. Creazione Progetto Laravel

```bash
laravel new volt-app
cd volt-app
```

### 2. Installazione Volt e Dipendenze

```bash
composer require livewire/volt
php artisan volt:install
```

## Struttura Base dei Componenti Volt

### 1. Anatomia di un Componente Volt

```php
<?php

use function Livewire\Volt\{state, computed, mount, rules};

// Definizione dello stato
state([
    'name' => '',
    'email' => '',
    'isSubscribed' => false
]);

// Regole di validazione
rules([
    'name' => 'required|min:3',
    'email' => 'required|email'
]);

// Computed properties
$fullName = computed(function () {
    return "{$this->name} (Subscriber: " . ($this->isSubscribed ? 'Yes' : 'No') . ")";
});

// Lifecycle hooks
$mount = function ($initialName = '') {
    $this->name = $initialName;
};

// Metodi
$save = function () {
    $this->validate();

    // Logica di salvataggio
};
?>

<div>
    <form wire:submit="save">
        <div>
            <label>Nome</label>
            <input type="text" wire:model="name">
            @error('name') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div>
            <label>Email</label>
            <input type="email" wire:model="email">
            @error('email') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div>
            <label>
                <input type="checkbox" wire:model="isSubscribed">
                Iscriviti alla newsletter
            </label>
        </div>

        <button type="submit">Salva</button>
    </form>

    <div>
        Nome Completo: {{ $this->fullName }}
    </div>
</div>
```

## Gestione dello Stato

### 1. State Management

```php
state([
    // Stato primitivo
    'counter' => 0,

    // Array
    'items' => [],

    // Oggetti
    'user' => [
        'name' => '',
        'email' => ''
    ]
]);
```

### 2. Computed Properties

```php
$filteredItems = computed(function () {
    return collect($this->items)
        ->filter(fn ($item) => $item['active'])
        ->values()
        ->all();
});

$totalCount = computed(function () {
    return count($this->filteredItems);
});
```

### 3. Actions e Eventi

```php
$increment = function () {
    $this->counter++;
    $this->dispatch('counter-updated', counter: $this->counter);
};

$addItem = function (string $name) {
    $this->items[] = [
        'id' => uniqid(),
        'name' => $name,
        'active' => true
    ];
};
```

## Form Handling

### 1. Validazione Form

```php
<?php

use function Livewire\Volt\{state, rules};

state([
    'form' => [
        'title' => '',
        'content' => '',
        'category_id' => null
    ]
]);

rules([
    'form.title' => 'required|min:3|max:255',
    'form.content' => 'required|min:10',
    'form.category_id' => 'required|exists:categories,id'
]);

$save = function () {
    $validated = $this->validate();

    $post = Post::create($validated['form']);

    session()->flash('message', 'Post creato con successo!');

    return redirect()->route('posts.show', $post);
};
?>

<form wire:submit="save">
    <div>
        <label>Titolo</label>
        <input type="text" wire:model="form.title">
        @error('form.title') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div>
        <label>Contenuto</label>
        <textarea wire:model="form.content"></textarea>
        @error('form.content') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div>
        <label>Categoria</label>
        <select wire:model="form.category_id">
            <option value="">Seleziona categoria</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        @error('form.category_id') <span class="error">{{ $message }}</span> @enderror
    </div>

    <button type="submit">Salva Post</button>
</form>
```

## Interazioni Real-time

### 1. Polling e Aggiornamenti Automatici

```php
<?php

use function Livewire\Volt\{state, computed};

state([
    'notifications' => []
]);

// Aggiornamento automatico ogni 30 secondi
$polling = 30000;

$fetchNotifications = function () {
    $this->notifications = auth()->user()
        ->notifications()
        ->latest()
        ->take(5)
        ->get();
};

?>

<div wire:poll.30s="fetchNotifications">
    @foreach($notifications as $notification)
        <div class="notification">
            {{ $notification->data['message'] }}
        </div>
    @endforeach
</div>
```

### 2. Eventi e Comunicazione tra Componenti

```php
<?php

// Componente Emittente
$notifyParent = function () {
    $this->dispatch('item-selected', item: $this->selectedItem);
};

// Componente Ricevente
$listeners = [
    'item-selected' => 'handleItemSelected'
];

$handleItemSelected = function ($item) {
    $this->currentItem = $item;
};
?>
```

## Best Practices

### 1. Organizzazione del Codice

- Separare la logica in metodi piccoli e focalizzati
- Utilizzare computed properties per dati derivati
- Mantenere lo stato minimo necessario

```php
// Buona pratica
$filteredUsers = computed(function () {
    return $this->users
        ->filter(fn ($user) => $user->isActive())
        ->values();
});

// Da evitare
$getFilteredUsers = function () {
    $this->filteredUsers = $this->users
        ->filter(fn ($user) => $user->isActive())
        ->values();
};
```

### 2. Performance

- Utilizzare lazy loading per dati pesanti
- Implementare debounce per input frequenti
- Ottimizzare le query del database

```php
// Input con debounce
<input
    type="text"
    wire:model.live.debounce.300ms="search"
    placeholder="Cerca..."
>

// Lazy loading di relazioni
$users = computed(function () {
    return User::with('profile', 'posts')
        ->when($this->search, fn($query) =>
            $query->where('name', 'like', "%{$this->search}%")
        )
        ->paginate(10);
});
```

### 3. Testing

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use Livewire\Volt\Volt;

class UserFormTest extends TestCase
{
    /** @test */
    public function it_validates_required_fields()
    {
        Volt::test('user-form')
            ->set('form.name', '')
            ->set('form.email', '')
            ->call('save')
            ->assertHasErrors(['form.name', 'form.email']);
    }

    /** @test */
    public function it_creates_user_successfully()
    {
        Volt::test('user-form')
            ->set('form.name', 'Mario Rossi')
            ->set('form.email', 'mario@example.com')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'name' => 'Mario Rossi',
            'email' => 'mario@example.com'
        ]);
    }
}
```

## Troubleshooting

### 1. Problemi Comuni

1. **Aggiornamenti UI non riflessi**
   - Verificare wire:model
   - Controllare computed properties
   - Debug eventi Livewire

2. **Errori di Validazione**
   - Controllare regole di validazione
   - Verificare nomi dei campi
   - Debug messaggi di errore

3. **Performance**
   - Ottimizzare query
   - Implementare caching
   - Ridurre payload

## Riferimenti

- [Laravel Volt Documentation](https://livewire.laravel.com/docs/volt)
- [Livewire Documentation](https://livewire.laravel.com)
- [Laravel Documentation](https://laravel.com/docs)
- [Articolo Originale di Moinuddin Chowdhury](https://medium.com/@moinuddinchowdhury/how-to-create-web-application-using-laravel-volt-the-magical-way-2145071046b2)
