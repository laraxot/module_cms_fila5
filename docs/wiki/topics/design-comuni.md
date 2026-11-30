---
title: "Topic design-comuni"
type: digest
status: active
qmd: "digest ceiling 100 design-comuni"
---

# Topic design-comuni

Sintesi automatica di 5 documenti (chiave `design-comuni`).

## Design Comuni Argomenti

_Fonte: `design-comuni-argomenti.md`_

# Design Comuni Argomenti

## Source Of Truth

La route `http://127.0.0.1:8000/it/tests/argomenti` passa da:

- [laravel/Themes/Sixteen/resources/views/pages/tests/[slug].blade.php](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/resources/views/pages/tests/[slug].blade.php)

La composizione CMS resta governata da:

- [laravel/config/local/fixcity/database/content/pages/tests.argomenti.json](/var/www/_bases/base_fixcity_fila5/laravel/config/local/fixcity/database/content/pages/tests.argomenti.json)

## Status

`argomenti` e' stata riallineata fino al punto in cui il gate strutturale di `main` risulta `100%` nell'audit coarse.

Questo la rende la prima pagina del batch effettivamente sbloccata per il lavoro visuale CSS/JS.

## CMS Changes Relevant To The Fix

Nel JSON sono stati allineati i blocchi a questa sequenza:

- breadcrumb con wrapper esterno `container#main-container`
- hero `argomenti`
- topics highlight
- topics grid
- feedback `faq-rating`
- contacts `faq`

## Design Comuni - Domande Frequenti (FAQ)

_Fonte: `design-comuni-faq.md`_

# Design Comuni - Domande Frequenti (FAQ)

## Panoramica

Implementazione della pagina FAQ del progetto Design Comuni Italia nel modulo Cms.

- **Pagina**: `/it/tests/domande-frequenti`
- **JSON Content**: `config/local/fixcity/database/content/pages/tests.domande-frequenti.json`
- **Componenti**: Accordion, Hero, Breadcrumb, Search
- **Stato**: ✅ 90% Completato

## Architettura

### Content Blocks

La pagina FAQ utilizza i seguenti content blocks definiti nel JSON:

```json
{
  "content_blocks": {
    "it": [
      { "type": "breadcrumb", "data": {...} },
      { "type": "hero", "data": {...} },
      { "type": "search", "data": {...} },
      { "type": "accordion", "data": {...} },
      { "type": "link-list", "data": {...} }
    ]
  }
}

## Design Comuni Homepage Parity

_Fonte: `design-comuni-homepage.md`_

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

## Design Comuni Page Census For CMS Blocks

_Fonte: `design-comuni-page-census.md`_

# Design Comuni Page Census For CMS Blocks

## Purpose
This document translates the official Design Comuni static-page catalog into CMS-oriented implementation work.

Primary source:
- <https://italia.github.io/design-comuni-pagine-statiche/>

## Implementation Rule
For each source page:
- route: `/it/tests/<slug>`
- page JSON: `config/local/fixcity/database/content/pages/tests.<slug>.json`
- renderer: `Themes/Sixteen/resources/views/pages/tests/[slug].blade.php`
- content source of truth: `content_blocks.it[]`

## Current Universal Block Families
These block families should be preferred over page-specific templates.

### Structural
- `header.*`
- `footer.*`
- `navigation.*`
- `breadcrumb.*`

### Listing
- `listing.page-header`
- `listing.featured-cards`
- `listing.search-results`
- `listing.pagination`

## Design Comuni - Risultati Ricerca

_Fonte: `design-comuni-risultati-ricerca.md`_

# Design Comuni - Risultati Ricerca

## Scope

Pagina locale: `http://127.0.0.1:8000/it/tests/risultati-ricerca`
JSON CMS: [tests.risultati-ricerca.json](/var/www/_bases/base_fixcity_fila5/laravel/config/local/fixcity/database/content/pages/tests.risultati-ricerca.json)

## Stato corrente verificato

La shell top-level del `body` e coerente con il riferimento, ma dentro `main` restano differenze strutturali rilevanti.

Differenze confermate:
- manca `h1.visually-hidden#search-container`
- il breadcrumb non e ancora incapsulato nel `div#main-container.container` del riferimento
- i blocchi finali `bg-primary`, `bg-grey-card.shadow-contacts` e `it-example-modal` non risultano nella shell locale

## Documentazione canonica nel tema

- [risultati-ricerca-parity-2026-04-03.md](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/risultati-ricerca-parity-2026-04-03.md)
- [analysis.md](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/screenshots/risultati-ricerca-parity/analysis.md)
- [reference-risultati-ricerca.png](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/screenshots/risultati-ricerca-parity/reference-risultati-ricerca.png)
- [local-risultati-ricerca.png](/var/www/_bases/base_fixcity_fila5/laravel/Themes/Sixteen/docs/design-comuni/screenshots/risultati-ricerca-parity/local-risultati-ricerca.png)

## Nota operativa

Per `risultati-ricerca` il gate strutturale non e ancora sufficiente per consid
