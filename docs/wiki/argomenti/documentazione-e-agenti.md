---
title: "Cms · Documentazione, wiki e strumenti per agenti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, documentazione-e-agenti]
qmd: "Cms Documentazione, wiki e strumenti per agenti"
---

# Cms · Documentazione, wiki e strumenti per agenti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Algolia DocSearch {#algolia-docsearch}](#algolia-docsearch-1-ed91e9b5f1) · `algolia-docsearch_1.md`
  - variante [`algolia-docsearch-1.md`](#algolia-docsearch-1-05b27b461c)
- [CRITICAL: DOCS DIRECTORY ARCHITECTURAL VIOLATION](#docs-directory-violation-reminder-317bd74c75) · `root-md-files/docs-directory-violation-reminder.md`
- [Indice della Documentazione - Sezioni CMS](#index-1-d611912cd9) · `sections/index_1.md`
- [Collegamenti ai Temi e UI](#themes-ui-link-1-fcbb81ed7f) · `themes-ui-link_1.md`
  - variante [`themes-ui-link-1.md`](#themes-ui-link-1-b9c61d24a5)
- [Collegamenti al Modulo UI](#ui-link-1-42937caf2f) · `ui-link_1.md`
  - variante [`ui-link-1.md`](#ui-link-1-29a8069f94)
- [Collegamento al Modulo User](#user-link-1-3ce4974988) · `user-link_1.md`
  - variante [`user-link-1.md`](#user-link-1-0731848722)
- [Risoluzione conflitti CMS - 2026-04-21](#cms-d977e96d79) · `wiki/cms.md`
- [concepts Index — Cms](#index-235094c751) · `wiki/concepts/index.md`
- [Contratto wiki locale — stub Cms](#second-brain-local-discipline-762c90e5f2) · `wiki/concepts/second-brain-local-discipline.md`

<a id="algolia-docsearch-1-ed91e9b5f1"></a>

## Algolia DocSearch {#algolia-docsearch}

Fonte `algolia-docsearch_1.md`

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

#### Adding Custom Styles {#algolia-adding-custom-styles}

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
##### Versione HEAD

#### Collegamenti tra versioni di algolia-docsearch.md
* [algolia-docsearch.md](../../../../../Chart/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../../../Gdpr/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../../../Xot/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../../../UI/project_docs/algolia-docsearch.md)
* [algolia-docsearch.md](../../../../../Cms/project_docs/algolia-docsearch.md)

##### Versione Incoming

---
* [algolia-docsearch.md](../reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](../reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](../reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](../reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](../reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)

<a id="algolia-docsearch-1-05b27b461c"></a>

Variante `algolia-docsearch-1.md` di `algolia-docsearch_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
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
~~~

</details>


<a id="docs-directory-violation-reminder-317bd74c75"></a>

## CRITICAL: DOCS DIRECTORY ARCHITECTURAL VIOLATION

Fonte `root-md-files/docs-directory-violation-reminder.md`

#### VIOLATION DETAILS
- **Location**: `/var/www/html/_bases/base_saluteora/docs`
- **Status**: ❌ PROHIBITED DIRECTORY
- **Severity**: HIGH - Architectural violation

#### REASON FOR PROHIBITION
1. **Modular Architecture Violation**: Documentation should be organized within module-specific directories (`Modules/*/docs/`)
2. **Duplication**: Creates conflict with proper documentation location at `/var/www/html/_bases/base_saluteora/laravel/docs_project/`
3. **Maintenance Issues**: Out-of-structure documentation becomes outdated and unmaintained
4. **Discovery Problems**: Developers cannot find documentation when it's outside standard locations
5. **Version Control Issues**: Documentation outside main structure may not be properly versioned

#### CORRECT DOCUMENTATION STRUCTURE
- Module-specific docs: `Modules/{ModuleName}/docs/`
- Project-wide docs: `laravel/docs_project/`
- Architecture docs: `laravel/.ai/guidelines/`

#### PERMANENT REMINDER
This file serves as a permanent architectural reminder. The `docs` directory at this level should NEVER exist.

#### ACTION REQUIRED
If this directory exists, it should be:
1. Analyzed for any unique content
2. Migrated to appropriate module-specific documentation directories
3. DELETED after migration completion

Last verified: 2025-08-22


<a id="index-1-d611912cd9"></a>

## Indice della Documentazione - Sezioni CMS

Fonte `sections/index_1.md`

#### Collegamenti Correlati
- [Indice CMS](../../index.md)
- [README CMS](../../README.md)
- [Sezioni](../reference/raccolta-funzionalita-parte-b.md#sections-2212cf9680)
- [Gestione Sezioni](../reference/raccolta-funzionalita-parte-a.md#section-management-4eb0750391)
- [Documentazione Generale](../../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../../docs/collegamenti-documentazione.md)
- [Implementazione nell'UI](../../../../UI/docs/sections/index.md)
- [Implementazione nel Tema One](../../../../../Themes/One/docs/sections/index.md)

#### Panoramica
Le sezioni sono componenti strutturali che compongono le pagine del sito. Ogni sezione può contenere diversi blocchi e viene definita tramite file JSON di configurazione.

#### Sezioni Principali

##### Header
- [Header](../reference/raccolta-funzionalita-parte-b.md#header-e64e0f0caa) - Documentazione generale dell'header
- [Header Section](../reference/raccolta-funzionalita-parte-b.md#header-section-9a6deec4be) - Struttura e implementazione della sezione header
- [Header con Lingua e Dropdown Utente](../reference/raccolta-funzionalita-parte-b.md#header-language-user-dropdown-188a4e413d) - Implementazione completa del dropdown utente e selettore lingua
- [Header con Lingua e Avatar](../reference/raccolta-funzionalita-parte-a.md#header-language-avatar-implementation-4006c5ac62) - Implementazione dell'avatar utente e selettore lingua
- [Selettore Lingua con Bandiere](../reference/raccolta-funzionalita-parte-a.md#header-language-selector-with-flags-544351e321) - Implementazione del selettore lingua con bandiere

##### Footer
- [Footer Section](../reference/raccolta-funzionalita-parte-a.md#footer-section-76dc63648b) - Struttura e implementazione della sezione footer

#### Struttura delle Sezioni

Ogni sezione segue una struttura standardizzata:

1. **File di Configurazione**: `config/local/<directory progetto>/database/content/sections/[id].json`
2. **Blocchi**: Componenti riutilizzabili che compongono la sezione
3. **Stili**: Definiti nei file CSS del tema

#### Implementazione JSON

La struttura JSON tipica di una sezione include:

```json
{
  "id": 1,
  "name": {
    "it": "Nome Sezione",
    "en": "Section Name"
  },
  "slug": "nome-sezione",
  "blocks": [
    {
      "name": "Blocco 1",
      "type": "blocco1",
      "view": "cms::blocks.blocco1",
      "data": {
        "it": {
          // Contenuti in italiano
        },
        "en": {
          // Contenuti in inglese
        }
      }
    }
  ],
  "attributes": {
    "class": "classe-css",
    "id": "id-html"
  }
}
```

#### Best Practices

1. **Localizzazione**: Raggruppare i contenuti per lingua usando le chiavi di lingua (it, en)
2. **Struttura Coerente**: Mantenere una struttura coerente tra le sezioni
3. **Blocchi Riutilizzabili**: Utilizzare blocchi riutilizzabili per massimizzare l'efficienza
4. **Validazione**: Validare i file JSON prima dell'utilizzo
5. **Performance**: Ottimizzare le prestazioni limitando la complessità delle sezioni

#### Note Importanti

- Le sezioni vengono caricate dinamicamente in base alla richiesta
- La lingua corrente viene utilizzata per filtrare i contenuti visibili
- I blocchi devono esistere come view Blade nella directory `Modules/Cms/resources/views/blocks`
- Tutte le modifiche alle strutture JSON devono essere documentate

#### Regole di Implementazione

- **MAI utilizzare percorsi assoluti** nei file JSON
- Utilizzare sempre percorsi relativi per i collegamenti
- I riferimenti ai blocchi devono sempre utilizzare la notazione `cms::blocks.nome-blocco`
- I valori tradotti devono essere organizzati per lingua come nell'esempio sopra

Ultimo aggiornamento: 14 Maggio 2025


<a id="themes-ui-link-1-fcbb81ed7f"></a>

## Collegamenti ai Temi e UI

Fonte `themes-ui-link_1.md`

Questo documento fornisce collegamenti bidirezionali tra il modulo Cms e il modulo UI per quanto riguarda i temi.

#### Documentazione dei Temi

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms
- La documentazione dei temi è distribuita tra entrambi i moduli

#### Collegamenti ai Temi nel Modulo UI

- [Componenti UI](../../../../UI/docs/README.md) - Panoramica dei componenti UI disponibili
- [Layout e Temi](../../../../UI/docs/wiki/reference/raccolta-interfaccia.md#layouts-and-themes-a7d38d445a) - Documentazione sui layout e temi
- [Componenti Blade](../../../../UI/docs/wiki/reference/raccolta-interfaccia.md#blade-components-dabea4aab7) - Componenti Blade riutilizzabili

#### Collegamenti ai Temi nel Modulo Cms

- [Compilazione dei Temi](../../theme_compilation.md) - Processo di compilazione e pubblicazione dei temi
- [Processo di Build del Tema](../reference/raccolta-interfaccia-parte-a.md#theme-build-process-492d34212d) - Dettagli sul processo di build
- [Struttura dei Temi](../reference/raccolta-interfaccia-parte-a.md#structure-2200f7bb08) - Organizzazione dei file nei temi

#### Collegamenti ai Temi nella Root

- [Compilazione Temi](../../../../../docs/compilazione_temi.md) - Collegamento nella root alla documentazione sulla compilazione dei temi
- [Theme Links](../../../../../docs/theme-links.md) - Collegamenti nella root alla documentazione sui temi

#### Collegamento Bidirezionale

Questo documento è collegato bidirezionalmente con [cms-themes-link.md](../../../../UI/docs/wiki/reference/raccolta-interfaccia.md#cms-themes-link-7165a9678a) nel modulo UI.

> Aggiorna entrambi i riferimenti se modifichi la documentazione dei temi o aggiungi nuove sezioni.

<a id="themes-ui-link-1-b9c61d24a5"></a>

Variante `themes-ui-link-1.md` di `themes-ui-link_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "themes ui link 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "themes ui link 1"
issues: []
discussions: []
~~~

</details>


<a id="ui-link-1-42937caf2f"></a>

## Collegamenti al Modulo UI

Fonte `ui-link_1.md`

Questo documento fornisce collegamenti bidirezionali tra il modulo Cms e il modulo UI.

#### Componenti UI nel Frontend

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms

#### Collegamenti Principali

- [Componenti UI](../../../../UI/docs/README.md) - Panoramica dei componenti UI disponibili
- [Componenti Filament](../../../../UI/docs/wiki/reference/raccolta-interfaccia-parte-f.md#filament-components-2eb98a4284) - Componenti personalizzati per Filament
- [Componenti Blade](../../../../UI/docs/wiki/reference/raccolta-interfaccia.md#blade-components-dabea4aab7) - Componenti Blade riutilizzabili

#### Utilizzo dei Componenti UI nel Frontend

Il modulo Cms utilizza i componenti UI definiti nel modulo UI per:

1. **Interfaccia utente frontend** - Layout, navigazione, form
2. **Blocchi di contenuto** - Componenti visivi per i blocchi
3. **Temi** - Elementi di design coerenti

#### Collegamento Bidirezionale

Questo documento è collegato bidirezionalmente con [cms-link.md](../../../../UI/docs/wiki/reference/raccolta-funzionalita.md#cms-link-c6270110ba) nel modulo UI.

> Aggiorna entrambi i riferimenti se modifichi l'utilizzo dei componenti UI nel frontend o aggiungi nuove integrazioni.

<a id="ui-link-1-29a8069f94"></a>

Variante `ui-link-1.md` di `ui-link_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ui link 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ui link 1"
issues: []
discussions: []
~~~

</details>


<a id="user-link-1-3ce4974988"></a>

## Collegamento al Modulo User

Fonte `user-link_1.md`

Questo documento descrive le relazioni e i collegamenti tra il modulo Cms e il modulo User per quanto riguarda i componenti Filament e le convenzioni di namespace.

#### Convenzioni di Namespace

Sia il modulo Cms che il modulo User seguono le stesse convenzioni di namespace per i componenti Filament:

- Il namespace corretto è sempre `Modules\<NomeModulo>\Filament`, anche se i file si trovano in `app/Filament`
- Non va mai aggiunto `App` nel namespace

Per dettagli specifici, consulta:
- [Convenzioni Namespace Filament](../../convenzioni-namespace-filament.md) in questo modulo
- [Convenzioni di Namespace](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#namespace-conventions-5ba555c184) nel modulo User

#### Punti di Integrazione

- **Componenti UI condivisi**: Alcuni componenti UI del modulo Cms sono utilizzati anche nel modulo User
- **Convenzioni di stile**: Entrambi i moduli seguono le stesse convenzioni di stile per garantire coerenza
- **Filament Resources**: I resource di entrambi i moduli interagiscono in diverse parti dell'applicazione

#### Collegamenti Bidirezionali

- [Convenzioni di Namespace nel modulo User](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#namespace-conventions-5ba555c184)
- [Best Practices Filament nel modulo User](../../../../User/docs/FILAMENT_BEST_PRACTICES.md)

---

title: "user link 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "user link 1"
issues: []
discussions: []
##### Nota Importante
Quando aggiungi nuovi componenti Filament, assicurati di:
1. Utilizzare il namespace corretto
2. Seguire le convenzioni di stile condivise
3. Mantenere aggiornata la documentazione in entrambi i moduli

#### Collegamenti tra versioni di user-link.md
* [user-link.md](../reference/raccolta-funzionalita-parte-b.md#user-link-a2b6c637ed)
* [user-link.md](../reference/raccolta-funzionalita-parte-b.md#user-link-a2b6c637ed)

<a id="user-link-1-0731848722"></a>

Variante `user-link-1.md` di `user-link_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "user link 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "user link 1"
issues: []
discussions: []
~~~

</details>


<a id="cms-d977e96d79"></a>

## Risoluzione conflitti CMS - 2026-04-21

Fonte `wiki/cms.md`

#### Contesto

Nel modulo `Cms` erano presenti marker di conflitto Git in file PHP, test e documentazione. Alcuni file PHP contenevano anche frammenti sintatticamente non validi generati da una risoluzione precedente incompleta.

#### Decisioni applicate

- Rimossi i marker di conflitto Git dai file tracciati del modulo.
- Per i blocchi conflittuali corrotti e non compilabili e' stata mantenuta la versione tracciata pulita da `HEAD`, senza usare `checkout` o reset distruttivi.
- Corrette due sintassi residue nei test auth CMS.
- Corretto il type conflict delle pagine Appearance CMS: `XotBasePage::$data` e' `array`, quindi anche le classi figlie devono dichiarare `public array $data = []`.

#### File con fix manuale finale

- `app/Filament/Clusters/Appearance/Pages/Breadcrumb.php`
- `app/Filament/Clusters/Appearance/Pages/Footer.php`
- `app/Filament/Clusters/Appearance/Pages/Headernav.php`
- `tests/Feature/Auth/RegisterTest.php`
- `tests/Feature/Auth/registertypetest.php`

#### Validazioni

- `rg` non trova marker residui nel modulo; restano solo eventuali documenti storici che descrivono il problema.
- `php -l` passa sui PHP che avevano marker di conflitto.
- PHPStan mirato passa sui file con fix manuale finale.

#### Nota

`git diff --check -- laravel/Modules/Cms` segnala ancora whitespace in documenti gia' modificati e non collegati alla risoluzione dei conflitti. Per evitare di toccare lavoro non correlato, non sono stati normalizzati in questo intervento.


<a id="index-235094c751"></a>

## concepts Index — Cms

Fonte `wiki/concepts/index.md`

Concetti Cms. On-demand: `qmd search` · [trigger map](/docs/wiki/rules/00-TRIGGER_MAP.md).

#### Folio FO (routing) — canon

- [folio-filesystem-routing-no-web-php](livewire-volt-folio.md#folio-filesystem-routing-no-web-php-76423ebae8) — **religione**: file `pages/` = rotta, mai `web.php`
- [folio-list-vs-route-list](livewire-volt-folio.md#folio-list-vs-route-list-4fb4d9f85c) — audit: `folio:list`, non `route:list`
- [laravel-folio-module-dependency](livewire-volt-folio.md#laravel-folio-module-dependency-450750e97f) — pacchetto `laravel/folio`
- [folio-volt-static-mount-contract](livewire-volt-folio.md#folio-volt-static-mount-contract-0ba663fa36) — `FolioVoltServiceProvider` + Volt
- [folio-page-shell-pattern](contenuti-e-blocchi.md#folio-page-shell-pattern-6e69029db5) — shell pagina Folio
- [folio-routing-locale](../reference/raccolta-funzionalita.md#folio-routing-locale-a0c8bf54af) — `Folio::path()->uri($locale)` + mcamara

#### Troubleshooting FO

- [folio-route-not-found](../reference/raccolta-diagnostica.md#folio-route-not-found-3eb3ec7dd8) — `RouteNotFoundException`, area-personale, cache

#### Owner pagine per modulo (cross-link)

- User: [folio-pages-owner-pattern](../../../../User/docs/wiki/reference/raccolta-strumenti.md#folio-pages-owner-pattern-a95208b0a6)
- Sixteen header: [fo-folio-named-routes-header](../../../../../Themes/Sixteen/docs/wiki/concepts/fo-folio-named-routes-header.md)


<a id="second-brain-local-discipline-762c90e5f2"></a>

## Contratto wiki locale — stub Cms

Fonte `wiki/concepts/second-brain-local-discipline.md`

| Risorsa | Link |
|---------|------|
| **Canon** | [Xot second-brain-local-discipline.md](../../../../Xot/docs/wiki/concepts/second-brain-local-discipline.md) |
| **Harness moduli** | [ai-harness-module-discipline.md](../../../../docs/wiki/concepts/ai-harness-module-discipline.md) |
| **Tips 001–022** | [hackernoon map](../../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md) |
| **Prompt router** | [llm-wiki.txt](../../../../../../bashscripts/tools/prompts/llm-wiki.txt) |

Solo decisioni specifiche di **Cms** in `docs/wiki/`; contratto generico in Xot.
