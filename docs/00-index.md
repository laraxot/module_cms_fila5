---
title: "00 Index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "00 INDEX"
issues: [63]
discussions: []
---

> **Indice canonico del modulo: [index.md](./index.md).** Questo file e' un indice storico tenuto per i link esistenti; i nuovi documenti vanno registrati solo in `index.md` (audit qualita', issue #64).

# Cms Module Documentation

## Overview

Il modulo Cms gestisce contenuti, composizione pagina e rendering CMS-driven dei blocchi. Nel lavoro corrente sulla parity Design Comuni, il Cms governa la struttura della homepage di test, mentre la resa visuale viene rifinita nel tema Sixteen.

## Documentazione corrente (docs/)

- [README.md](./README.md) - Panoramica del modulo e struttura
- [CHANGELOG.md](./CHANGELOG.md) - Cronologia modifiche
- [BEST_PRACTICES.md](wiki/argomenti/architettura.md#best-practices-782e283aa7) - Best practice consolidate
- [best-practices/](wiki/reference/raccolta-conoscenza.md) - Convenzioni blade, Filament, namespace, rendering
- [adr/](./adr/index.md) - Decisioni architetturali (ADR)
- [contracts/](contracts/index.md) - Contratti delle Action pubbliche
- [stories/](stories/) - Solo story attive (in-progress, in-review, planning, todo)
- [roadmap/](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#index-acff0ed550) - Stato e prossimi passi
- [bmad/](wiki/reference/raccolta-storie-e-requisiti.md#status-bce3bf3dd4) - Stato lavoro BMAD
- [wiki/](./wiki/index.md) - Wiki di dominio del modulo
- [actions/](wiki/reference/raccolta-architettura.md#page-resolution-pipeline-553d1953e7) - Pipeline di risoluzione pagine
- [architecture/](wiki/reference/raccolta-architettura.md#structure-21124eb80b) - Struttura e homepage
- [blocks/](wiki/reference/raccolta-funzionalita.md#index-212b93c342) - Blocchi di contenuto (indice)

## Guide tematiche

- [page-directory-structure.md](wiki/reference/raccolta-funzionalita-parte-a.md#page-directory-structure-2a41c8327c) - Regola directory pagine
- [page-component-architecture.md](wiki/reference/raccolta-interfaccia-parte-a.md#page-component-architecture-85c0501bba) - Architettura componenti pagina
- [content-blocks-architecture.md](wiki/reference/raccolta-architettura.md#content-blocks-architecture-38a93a2e35) - Architettura content blocks
- [json-content-system-architecture.md](wiki/reference/raccolta-architettura.md#json-content-system-architecture-f61bd22d79) - Storage JSON contenuti
- [cms-driven-pages-system.md](wiki/reference/raccolta-funzionalita.md#cms-driven-pages-system-96aaf7e84e) - Pagine CMS-driven
- [page-content-management.md](wiki/reference/raccolta-funzionalita-parte-a.md#page-content-management-930ba85d0e) - Gestione contenuti pagina
- [filament-blocks-system.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-blocks-system-6ad9b08162) - Sistema blocchi Filament
- [block-data-flow.md](wiki/reference/raccolta-architettura.md#block-data-flow-c3701bb7db) - Flusso dati dei blocchi
- [page-block-data-resolution.md](wiki/reference/raccolta-architettura-parte-a.md#page-block-data-resolution-5a027ba864) - Risoluzione dati blocco
- [layout-runtime-contract.md](wiki/reference/raccolta-interfaccia-parte-a.md#layout-runtime-contract-775793caba) - Contratto runtime layout
- [cms-theme-template-runtime-architecture.md](wiki/reference/raccolta-interfaccia.md#cms-theme-template-runtime-architecture-e84eee3177) - Runtime template tema
- [queueable-actions.md](wiki/reference/raccolta-architettura-parte-a.md#queueable-actions-c2ff2aa791) - Regole Action Queueable
- [x-page-context-data-rule.md](wiki/reference/raccolta-architettura-parte-a.md#x-page-context-data-rule-e71349fda2) - Regola X-Page context data
- [multi-step-forms.md](wiki/reference/raccolta-interfaccia-parte-a.md#multi-step-forms-46a34099c5) - Form multi-step
- [folio-routing-system.md](wiki/reference/raccolta-funzionalita.md#folio-routing-system-f3b7d2da34) - Routing Folio
- [testing-guidelines.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-guidelines-5909fc696e) - Linee guida testing
- [file-naming-rules.md](wiki/reference/raccolta-funzionalita.md#file-naming-rules-775b95674a) - Regole nomi file
- [license-renamed.md](wiki/reference/raccolta-funzionalita-parte-a.md#license-renamed-c3b8eadc7a)

## 📚 Design Comuni - Index Completo

- **[design_comuni_index.md](wiki/reference/raccolta-interfaccia.md#design-comuni-index-226914ba8b)** - **INDEX COMPLETO** con tutti i link bidirezionali

## Active design-comuni references

- [design-comuni-homepage.md](wiki/reference/raccolta-interfaccia.md#design-comuni-homepage-2a31d35a15) - Homepage di test / Coordinamento Cms per la homepage parity
- [design-comuni-faq.md](wiki/reference/raccolta-interfaccia.md#design-comuni-faq-ebd24d545b) - Pagina FAQ ✅ 90%
- [design-comuni-argomenti.md](wiki/reference/raccolta-interfaccia.md#design-comuni-argomenti-28937f14a2) - Pagina argomenti
- [design-comuni-risultati-ricerca.md](wiki/reference/raccolta-interfaccia.md#design-comuni-risultati-ricerca-23d9c3bfaa) - Pagina risultati ricerca
- [design-comuni-page-census.md](wiki/reference/raccolta-interfaccia.md#design-comuni-page-census-ac7cd8e22e) - Censimento 38 pagine
- [design-comuni-services-implementation.md](wiki/reference/raccolta-interfaccia.md#design-comuni-services-implementation-606aed2ece) - Implementazione servizi
- [design-comuni-batch-audit.md](wiki/reference/raccolta-verifiche-parte-a.md#design-comuni-batch-audit-593d1dcbcf) - Audit batch pagine
- [design-comuni-batch-parity.md](wiki/reference/raccolta-interfaccia.md#design-comuni-batch-parity-4413634b89) - Verifica parity
- [architecture/homepage-structure.md](wiki/reference/raccolta-architettura.md#homepage-structure-7686686dd9) - Flusso runtime aggiornato della homepage di test
- [page_component_architecture.md](wiki/reference/raccolta-interfaccia-parte-a.md#page-component-architecture-7485e394a1) - Architettura generale componenti pagina

## Runtime architecture

- La pagina di test e' servita da `Themes/Sixteen/resources/views/pages/tests/[slug].blade.php`.
- Il contenuto locale della homepage arriva da `config/local/fixcity/database/content/pages/tests.homepage.json`.
- Il Cms mantiene il contratto dati e la struttura dei blocchi.
- Il tema Sixteen mantiene layout, CSS e JS di parity visuale.

## Operational rule for this workstream

- Se il problema e' strutturale, verificare prima Cms JSON + routing.
- Se il problema e' visivo, lavorare nel tema e documentare i risultati anche qui.
- Mantenere collegamenti bidirezionali tra docs di modulo e docs di tema.

## Archivio

La documentazione storica (audit, report PHPStan, vecchie roadmap, cataloghi
di riferimento UI, duplicati case/underscore, file `.old`/`.mdc`) e' in
[archive/docs-legacy/docs/](../archive/docs-legacy/docs/) con README
esplicativo. I link interni dei documenti mantenuti puntano gia' li' dove il
destinatario e' stato archiviato.

## Altri riferimenti

- [common-phpstan-errors.md](wiki/reference/raccolta-verifiche-parte-a.md#common-phpstan-errors-43e6b7d1bf) - Errori PHPStan ricorrenti e soluzioni
