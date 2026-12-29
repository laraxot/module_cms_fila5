---
title: "Index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "index"
issues: []
discussions: []
status: draft
---

# Indice documentazione modulo Cms

> Nota 2026-10-14: questo e' il catalogo per argomento, non l'ingresso operativo. L'ingresso e' [00-index.md](./00-index.md); lo stato verificato del modulo (come si servono le pagine, cosa non esiste) e' in [README.md](./README.md). I documenti descritti sotto come "architettura" o "servizi" possono citare classi che non esistono (`PageService`, `BlockService`, modello `Block`): nel dubbio, controllare il codice. 24 link a file inesistenti sono annotati come mancanti.

## Panoramica

Il modulo Cms gestisce contenuti, composizione pagina e rendering CMS-driven dei blocchi (Content Blocks, Sections, Homepage dinamica). Nel lavoro in corso sulla parity "Design Comuni", il Cms governa la struttura della homepage di test, mentre la resa visuale viene rifinita nel tema Sixteen. Vedi [00-index.md](./00-index.md) per il dettaglio operativo di questo workstream.

Questo file e' l'indice di navigazione di `docs/`: organizza per argomento i file `.md` presenti nella radice di `docs/` e nelle sue sottocartelle, senza spostare, rinominare o cancellare nulla.

## Come usare questo indice

- Le sezioni tematiche qui sotto riportano un solo riferimento "pulito" per ogni contenuto quando esistono piu' varianti dello stesso file (case diverso, `_` al posto di `-`, suffissi `-1`/`-old`/`-renamed`, date nel nome).
- Tutte le varianti scartate sono elencate, senza perdita, nella sezione [Storico / da consolidare](#storico--da-consolidare) con una nota sul motivo.
- Le sottocartelle con un proprio indice interno sono linkate direttamente; quelle senza indice sono elencate con conteggio file e primo documento di riferimento.

## Collegamenti tema e workspace attivo

- [../../../Themes/Sixteen/docs/00-index.md](../../../Themes/Sixteen/docs/00-index.md) - Indice docs del tema Sixteen
- [../../../Themes/Sixteen/docs/design-comuni/00-index.md](../../../Themes/Sixteen/docs/design-comuni/00-index.md) - Workspace attivo parity homepage
- [../../../Themes/Sixteen/docs/design-comuni/ALL_PAGES_ANALYSIS.md](../../../Themes/Sixteen/docs/design-comuni/ALL_PAGES_ANALYSIS.md) - Analisi 54 pagine
- [../../../Themes/Sixteen/docs/design-comuni/PROGRESS_REPORT.md](../../../Themes/Sixteen/docs/design-comuni/PROGRESS_REPORT.md) - Report progresso
- [../../../docs/design-comuni/MASTER_INDEX.md](../../../../docs/design-comuni/MASTER_INDEX.md) - Master Index globale
- [design_comuni_index.md](wiki/reference/raccolta-interfaccia.md#design-comuni-index-9313031e37) - Index Design Comuni con link bidirezionali (vedi anche variante [design_comuni_index.md](wiki/reference/raccolta-interfaccia.md#design-comuni-index-9313031e37) in Storico)

## Documenti in radice di docs/, per argomento

### Design Comuni (parity homepage) (11)

- [design-comuni-argomenti.md](wiki/reference/raccolta-interfaccia.md#design-comuni-argomenti-28937f14a2)
- [design-comuni-argomento.md](wiki/reference/raccolta-interfaccia.md#design-comuni-argomento-80c75e579e)
- [design-comuni-batch-audit.md](wiki/reference/raccolta-verifiche-parte-a.md#design-comuni-batch-audit-593d1dcbcf)
- [design-comuni-batch-parity.md](wiki/reference/raccolta-interfaccia.md#design-comuni-batch-parity-4413634b89)
- [design-comuni-faq.md](wiki/reference/raccolta-interfaccia.md#design-comuni-faq-ebd24d545b)
- [design-comuni-homepage.md](wiki/reference/raccolta-interfaccia.md#design-comuni-homepage-2a31d35a15)
- [design-comuni-page-census.md](wiki/reference/raccolta-interfaccia.md#design-comuni-page-census-ac7cd8e22e)
- [design-comuni-risultati-ricerca.md](wiki/reference/raccolta-interfaccia.md#design-comuni-risultati-ricerca-23d9c3bfaa)
- [design-comuni-segnalazioni-elenco.md](wiki/reference/raccolta-interfaccia.md#design-comuni-segnalazioni-elenco-d43ff022c8)
- [design-comuni-services-implementation.md](wiki/reference/raccolta-interfaccia.md#design-comuni-services-implementation-606aed2ece)
- [design_comuni_index.md](wiki/reference/raccolta-interfaccia.md#design-comuni-index-9313031e37)

### Homepage, contenuti e blocchi CMS (59)

- [block-data-flow.md](wiki/reference/raccolta-architettura.md#block-data-flow-c3701bb7db)
- [blockdata-implementation.md](wiki/reference/raccolta-architettura.md#blockdata-implementation-c87ba0ffb1)
- [cms-driven-pages-system.md](wiki/reference/raccolta-funzionalita.md#cms-driven-pages-system-96aaf7e84e)
- [cms-theme-template-runtime-architecture.md](wiki/reference/raccolta-interfaccia.md#cms-theme-template-runtime-architecture-e84eee3177)
- [cms-theme-template-runtime-reference.md](wiki/reference/raccolta-interfaccia.md#cms-theme-template-runtime-reference-6f0d5033a0)
- [cms.md](wiki/reference/raccolta-funzionalita.md#cms-33e08b144e)
- [component-page-alias-rule.md](wiki/reference/raccolta-interfaccia.md#component-page-alias-rule-342fafd8df)
- [component-page-runtime.md](wiki/reference/raccolta-interfaccia.md#component-page-runtime-2b9fe66c0f)
- [componenti-blocchi-contenuto.md](wiki/reference/raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c)
- [componenti-footer.md](wiki/reference/raccolta-interfaccia.md#componenti-footer-b2e7391bf8)
- [componenti-header.md](wiki/reference/raccolta-interfaccia.md#componenti-header-d4ac2e86cf)
- [components.md](wiki/reference/raccolta-interfaccia.md#components-000ec40866)
- [content-blocks-architecture.md](wiki/reference/raccolta-architettura.md#content-blocks-architecture-38a93a2e35)
- [content-blocks-system.md](wiki/reference/raccolta-funzionalita.md#content-blocks-system-402f18952b)
- [content-json-mapping.md](wiki/reference/raccolta-funzionalita.md#content-json-mapping-7cadfc02b0)
- [content-management-strategy.md](wiki/reference/raccolta-funzionalita.md#content-management-strategy-2a0be725f7)
- [content-management.md](wiki/reference/raccolta-funzionalita.md#content-management-3600db2496)
- [content-storage.md](wiki/reference/raccolta-funzionalita.md#content-storage-d04d121a76)
- [content.md](wiki/reference/raccolta-funzionalita.md#content-c59e650e3b)
- [footer-blocks.md](wiki/reference/raccolta-funzionalita.md#footer-blocks-89924717fe)
- [footer-error-resolution.md](wiki/reference/raccolta-diagnostica.md#footer-error-resolution-a39b76fa67)
- [footer-target-implementation.md](wiki/reference/raccolta-funzionalita.md#footer-target-implementation-7c349d6745)
- [footer-ui-ux-analysis.md](wiki/reference/raccolta-interfaccia-parte-a.md#footer-ui-ux-analysis-bede5ff1e1)
- [footer-ui-ux-correction-sumy.md](wiki/reference/raccolta-interfaccia-parte-a.md#footer-ui-ux-correction-sumy-c9dc48d7c2)
- [footer-ui-ux-fixes-applied.md](wiki/reference/raccolta-interfaccia-parte-a.md#footer-ui-ux-fixes-applied-4d6205a11f)
- [gestione-homepage.md](wiki/reference/raccolta-funzionalita.md#gestione-homepage-b8de97e685)
- [homepage-architecture.md](wiki/reference/raccolta-architettura.md#homepage-architecture-50786ca7d0)
- [homepage-contenuti.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-contenuti-8f5775291d)
- [homepage-errori-comuni.md](wiki/reference/raccolta-diagnostica.md#homepage-errori-comuni-9f7c853ece)
- [homepage-management.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-management-7bb3906a91)
- [homepage-parity-notes.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-parity-notes-14d08db236)
- [homepage-structure.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-structure-556ad5757a)
- [homepage-struttura-corretta.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-struttura-corretta-49c2d8762b)
- [homepage.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-d16f4b8f21)
- [implementation-pagina-servizi.md](wiki/reference/raccolta-interfaccia-parte-a.md#implementation-pagina-servizi-c0b2810552)
- [implementazione-pagina-servizi.md](wiki/reference/raccolta-interfaccia-parte-a.md#implementazione-pagina-servizi-bb5062441c)
- [json-content-system-architecture.md](wiki/reference/raccolta-architettura.md#json-content-system-architecture-f61bd22d79)
- [layout-runtime-contract.md](wiki/reference/raccolta-interfaccia-parte-a.md#layout-runtime-contract-775793caba)
- [legal-pages-json-rule.md](wiki/reference/raccolta-funzionalita-parte-a.md#legal-pages-json-rule-cacd3b27ea)
- [namespace-componenti-blocchi.md](wiki/reference/raccolta-interfaccia-parte-a.md#namespace-componenti-blocchi-8ec82bf836)
- [page-block-data-resolution.md](wiki/reference/raccolta-architettura-parte-a.md#page-block-data-resolution-5a027ba864)
- [page-component-context-data.md](wiki/reference/raccolta-interfaccia-parte-a.md#page-component-context-data-3be3150392)
- [page-component-data-context-scaling.md](wiki/reference/raccolta-interfaccia-parte-a.md#page-component-data-context-scaling-7dc1e591c2)
- [page-content-management.md](wiki/reference/raccolta-funzionalita-parte-a.md#page-content-management-930ba85d0e)
- [page-directory-structure.md](wiki/reference/raccolta-funzionalita-parte-a.md#page-directory-structure-2a41c8327c)
- [page-management.md](wiki/reference/raccolta-funzionalita-parte-a.md#page-management-58adb0869a)
- [page-resource.md](wiki/reference/raccolta-funzionalita-parte-a.md#page-resource-660de593a1)
- [page-translation-strategy.md](wiki/reference/raccolta-funzionalita-parte-a.md#page-translation-strategy-1254d29434)
- [page_component_architecture.md](wiki/reference/raccolta-interfaccia-parte-a.md#page-component-architecture-85c0501bba)
- [pages-content-strategy.md](wiki/reference/raccolta-funzionalita-parte-a.md#pages-content-strategy-0bc33fa3eb)
- [register-disabled-implementation.md](wiki/reference/raccolta-funzionalita-parte-a.md#register-disabled-implementation-db307d1705)
- [schema-org-web-pages.md](wiki/reference/raccolta-funzionalita-parte-a.md#schema-org-web-pages-83e71742ff)
- [section-management.md](wiki/reference/raccolta-funzionalita-parte-a.md#section-management-4eb0750391)
- [sections.md](wiki/reference/raccolta-funzionalita-parte-b.md#sections-2212cf9680)
- [testing-homepage-content-management-fix.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-homepage-content-management-fix-e7b279e69c)
- [tests-pages-block-bridge.md](wiki/reference/raccolta-verifiche-parte-a.md#tests-pages-block-bridge-e670adb54b)
- [webpage-profilepage-rollout.md](wiki/reference/raccolta-funzionalita-parte-b.md#webpage-profilepage-rollout-9a9fcbbb60)
- [webpage-schema-governance.md](wiki/reference/raccolta-funzionalita-parte-b.md#webpage-schema-governance-2772ce59ff)
- [x-page-context-data-rule.md](wiki/reference/raccolta-architettura-parte-a.md#x-page-context-data-rule-e71349fda2)

### Filament (resource, form, widget, componenti) (17)

- [filament-4x-compatibility.md](wiki/reference/raccolta-interfaccia.md#filament-4x-compatibility-535cd21325)
- [filament-5x-compatibility.md](wiki/reference/raccolta-interfaccia.md#filament-5x-compatibility-cacb8a85f4)
- [filament-architecture-principles.md](wiki/reference/raccolta-interfaccia.md#filament-architecture-principles-2d42b7cbcf)
- [filament-blade-components.md](wiki/reference/raccolta-interfaccia.md#filament-blade-components-09188d181f)
- [filament-blocks-system.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-blocks-system-6ad9b08162)
- [filament-components.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-components-2eb98a4284)
- [filament-form-sopra-tabella.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-form-sopra-tabella-c9cf93f7c4)
- [filament-forms.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-forms-ba84d9ab89)
- [filament-integration.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-integration-565a2b0d77)
- [filament-nesting-opportunities.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-nesting-opportunities-237c999233)
- [filament-personalizzazioni-avanzate.md](./filament-personalizzazioni-avanzate.md)
- [filament-plugin-pattern-analysis.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-plugin-pattern-analysis-159fc0e736)
- [filament-resource-guidelines.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-resource-guidelines-cacbc45fe3)
- [filament-resources.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-resources-6175c283df)
- [filament-widget-registrazione.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-widget-registrazione-fe651c62fb)
- [filament-widgets-in-blade.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-widgets-in-blade-a5311f3e6e)
- [filament.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-d8de7d19cd)

### Folio, Volt e routing (22)

- [folio-localization-architecture.md](wiki/reference/raccolta-architettura.md#folio-localization-architecture-2cb65ca9c7)
- [folio-pages.md](wiki/reference/raccolta-funzionalita.md#folio-pages-7d0a2357d1)
- [folio-routing-locale.md](wiki/reference/raccolta-funzionalita.md#folio-routing-locale-a0c8bf54af)
- [folio-routing-system.md](wiki/reference/raccolta-funzionalita.md#folio-routing-system-f3b7d2da34)
- [folio-runtime-governance.md](wiki/reference/raccolta-funzionalita.md#folio-runtime-governance-bb8c0f49e7)
- [folio-volt-best-practices.md](wiki/reference/raccolta-conoscenza.md#folio-volt-best-practices-c484da2994)
- [frontoffice-flow.md](wiki/reference/raccolta-funzionalita.md#frontoffice-flow-925fd2c3e3)
- [frontoffice.md](wiki/reference/raccolta-funzionalita.md#frontoffice-7cbe5b69bf)
- [gestione-route-folio.md](wiki/reference/raccolta-funzionalita-parte-a.md#gestione-route-folio-4349bcaf65)
- [laravel-folio-governance.md](wiki/reference/raccolta-funzionalita-parte-a.md#laravel-folio-governance-9b641a7e69)
- [laravel-folio-operational-rules.md](wiki/reference/raccolta-funzionalita-parte-a.md#laravel-folio-operational-rules-5b8fc4b254)
- [locale-prefix-e2e-rule.md](wiki/reference/raccolta-diagnostica.md#locale-prefix-e2e-rule-1935d4389e)
- [multi-step-forms.md](wiki/reference/raccolta-interfaccia-parte-a.md#multi-step-forms-46a34099c5)
- [profile-public-route-resolution.md](wiki/reference/raccolta-diagnostica.md#profile-public-route-resolution-79a52d4b7b)
- [routing-frontoffice.md](wiki/reference/raccolta-funzionalita-parte-a.md#routing-frontoffice-5d1c689dc9)
- [todo-application.md](wiki/reference/raccolta-funzionalita-parte-b.md#todo-application-cc5dad2065)
- [volt-folio-esempio.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-folio-esempio-60c00921a5)
- [volt-folio-structure.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-folio-structure-4601417f17)
- [volt-introduction.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-introduction-0fb19f3a80)
- [volt-livewire-component-boundaries.md](wiki/reference/raccolta-interfaccia-parte-a.md#volt-livewire-component-boundaries-a16a884737)
- [volt-single-root-element.md](./volt-single-root-element.md) _(target mancante, verificato 2026-10-14)_
- [volt-web-application.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-web-application-5a220def24)

### Localizzazione e namespace (10)

- [case-sensitivity-percorsi-moduli.md](wiki/reference/raccolta-funzionalita.md#case-sensitivity-percorsi-moduli-0558c5095c)
- [convenzioni-namespace-filament.md](./convenzioni-namespace-filament.md)
- [lang-link.md](wiki/reference/raccolta-funzionalita-parte-a.md#lang-link-321cd99265)
- [laravel-localization-governance.md](wiki/reference/raccolta-funzionalita-parte-a.md#laravel-localization-governance-b0e409696c)
- [laravel-localization-guide.md](wiki/reference/raccolta-conoscenza.md#laravel-localization-guide-b482214d71)
- [localization.md](wiki/reference/raccolta-funzionalita-parte-a.md#localization-737a3cc793)
- [namespace-modules.md](wiki/reference/raccolta-funzionalita-parte-a.md#namespace-modules-53934bcf84)
- [namespace-moduli-laravel-saluteora.md](wiki/reference/raccolta-funzionalita-parte-a.md#namespace-moduli-laravel-saluteora-27e10a25b8)
- [struttura-layout-componenti-blade-saluteora.md](wiki/reference/raccolta-interfaccia-parte-a.md#struttura-layout-componenti-blade-saluteora-8770fe4c8d)
- [utilizzo-modelli-user-in-saluteora.md](wiki/reference/raccolta-architettura-parte-a.md#utilizzo-modelli-user-in-saluteora-09304e9dd8)

### Collegamenti incrociati tra moduli (7)

- [links.md](wiki/reference/raccolta-funzionalita-parte-a.md#links-53870392a0)
- [prompt-rules-link.md](wiki/reference/raccolta-strumenti.md#prompt-rules-link-71d9abed53)
- [root-links.md](./root-links.md) _(target mancante, verificato 2026-10-14)_
- [themes-ui-link.md](wiki/reference/raccolta-interfaccia-parte-a.md#themes-ui-link-2507d84f3c)
- [ui-link.md](wiki/reference/raccolta-funzionalita-parte-b.md#ui-link-b30d0fded1)
- [user-link.md](wiki/reference/raccolta-funzionalita-parte-b.md#user-link-a2b6c637ed)
- [xot-link.md](wiki/reference/raccolta-funzionalita-parte-b.md#xot-link-21ea538bef)

### PHPStan e qualita del codice (61)

- [analisi-metodi-duplicati.md](wiki/reference/raccolta-funzionalita.md#analisi-metodi-duplicati-bba67f4a6b)
- [bottlenecks.md](wiki/reference/raccolta-funzionalita.md#bottlenecks-162feaeb51)
- [code-quality-analysis-legacy.md](./code-quality-analysis-legacy.md) _(target mancante, verificato 2026-10-14)_
- [code-quality-analysis.md](wiki/reference/raccolta-verifiche-parte-a.md#code-quality-analysis-b338575519)
- [code-quality-improvement-report.md](wiki/reference/raccolta-verifiche-parte-a.md#code-quality-improvement-report-60ee276c3c)
- [code-quality-report.md](wiki/reference/raccolta-verifiche-parte-a.md#code-quality-report-8a6fa1e0a7)
- [code-quality.md](wiki/reference/raccolta-verifiche-parte-a.md#code-quality-ff51408f0b)
- [copilot-redundancy-audit-2026-05-25.md](./copilot-redundancy-audit-2026-05-25.md) _(target mancante, verificato 2026-10-14)_
- [coverage.md](wiki/reference/raccolta-verifiche-parte-a.md#coverage-24dc28a0db)
- [cyclomatic-complexity-report.md](wiki/reference/raccolta-funzionalita.md#cyclomatic-complexity-report-021c74e22e)
- [dependency-intelligence.md](wiki/reference/raccolta-funzionalita.md#dependency-intelligence-535a24e29f)
- [dry-kiss-analysis.md](wiki/reference/raccolta-funzionalita.md#dry-kiss-analysis-91afb28b93)
- [duplicate-methods-analysis.md](wiki/reference/raccolta-funzionalita.md#duplicate-methods-analysis-2ce5b65c3c)
- [factory-coverage-report.md](wiki/reference/raccolta-verifiche-parte-a.md#factory-coverage-report-7f4ca4332f)
- [metodi-duplicati-analisi.md](wiki/reference/raccolta-funzionalita-parte-a.md#metodi-duplicati-analisi-aba23186d4)
- [missing-features-analysis.md](wiki/reference/raccolta-funzionalita-parte-a.md#missing-features-analysis-582b8a7ddc)
- [model-factory-seeder-audit.md](wiki/reference/raccolta-verifiche-parte-a.md#model-factory-seeder-audit-4aea3aa282)
- [modelli-factory-seeder-analisi.md](wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-b248e73702)
- [models-factory-seeder-analysis.md](wiki/reference/raccolta-architettura.md#models-factory-seeder-analysis-54cbe33bc4)
- [models-factory-seeder.md](wiki/reference/raccolta-architettura.md#models-factory-seeder-f1030d4238)
- [models-migrations-coverage.md](wiki/reference/raccolta-verifiche-parte-a.md#models-migrations-coverage-ae85d748b4)
- [optimization-analysis.md](wiki/reference/raccolta-funzionalita-parte-a.md#optimization-analysis-ef2845b0e8)
- [optimization-recommendations.md](wiki/reference/raccolta-funzionalita-parte-a.md#optimization-recommendations-da7f8ff3b4)
- [performance-optimization.md](wiki/reference/raccolta-interfaccia-parte-a.md#performance-optimization-8c37e64ed5)
- [phpinsights-report.md](wiki/reference/raccolta-verifiche-parte-a.md#phpinsights-report-0dce719ee2)
- [phpmd-report.md](wiki/reference/raccolta-verifiche-parte-a.md#phpmd-report-b9a8e18816)
- [phpstan-analysis-cms.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-analysis-cms-1c73bb9abc)
- [phpstan-analysis.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-analysis-0fdc760a17)
- [phpstan-cluster.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-cluster-1896ad54c0)
- [phpstan-compliance-status.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-compliance-status-b169b42b5a)
- [phpstan-compliance.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-compliance-75fe8cc31c)
- [phpstan-corrections.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-corrections-3ef7eac5bd)
- [phpstan-errors-roadmap.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#phpstan-errors-roadmap-8e16333f1e)
- [phpstan-errors.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-errors-f03c9ffdca)
- [phpstan-fix-plan.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-fix-plan-eb6c7bce24)
- [phpstan-fixes-plan.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-fixes-plan-3f702f2e80)
- [phpstan-fixes-roadmap.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#phpstan-fixes-roadmap-ef4e7c3339)
- [phpstan-fixes-summary.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-fixes-summary-d5cfb7116f)
- [phpstan-fixes.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-fixes-90094e7873)
- [phpstan-incremental.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-incremental-fc2ae31d50)
- [phpstan-issues.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-issues-cc3b604ba3)
- [phpstan-level-10-achievement.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-level-10-achievement-5b5405cdb3)
- [phpstan-level-10-compliance.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-level-10-compliance-fcaad64dff)
- [phpstan-level-10-fixes.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-level-10-fixes-19b74219ee)
- [phpstan-remediation.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-remediation-29714b153b)
- [phpstan-roadmap.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#phpstan-roadmap-e804b07b50)
- [phpstan-scripts-fixes.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-scripts-fixes-374891272e)
- [phpstan-scripts-roadmap.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#phpstan-scripts-roadmap-5ea251a641)
- [phpstan-session.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-session-99d5332235)
- [phpstan-standards.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-standards-b09486b978)
- [phpstan-syntax-blockers.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-syntax-blockers-47fa33a47d)
- [phpstan-view-string-resolution.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-view-string-resolution-6369b011c3)
- [phpstan.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-5f25bad4ca)
- [ponytail-audit-over-engineering.md](wiki/reference/raccolta-verifiche-parte-a.md#ponytail-audit-over-engineering-3b0962b141)
- [quality-status.md](wiki/reference/raccolta-verifiche-parte-a.md#quality-status-ffc3f94bc5)
- [quality-tooling.md](wiki/reference/raccolta-verifiche-parte-a.md#quality-tooling-7f6c02b06e)
- [quality.md](wiki/reference/raccolta-verifiche-parte-a.md#quality-a8cc8c1f40)
- [redundancy-audit-2026-05-21.md](./redundancy-audit-2026-05-21.md) _(target mancante, verificato 2026-10-14)_
- [redundancy-report.md](wiki/reference/raccolta-funzionalita-parte-a.md#redundancy-report-89e175d77a)
- [redundancy_analysis.md](wiki/reference/raccolta-funzionalita-parte-a.md#redundancy-analysis-47194aee1d)
- [safe.md](wiki/reference/raccolta-funzionalita-parte-a.md#safe-5d1df0d7f5)

### Testing (14)

- [rules-testing-no-migrate-fresh.md](wiki/reference/raccolta-verifiche-parte-a.md#rules-testing-no-migrate-fresh-3afe183566)
- [test-smtp-page.md](wiki/reference/raccolta-verifiche-parte-a.md#test-smtp-page-70fb088dcd)
- [test.md](wiki/reference/raccolta-verifiche-parte-a.md#test-6aea4492e9)
- [test111.md](wiki/reference/raccolta-verifiche-parte-a.md#test111-c535409d34)
- [test2.md](wiki/reference/raccolta-verifiche-parte-a.md#test2-61415855ea)
- [test2025-08-28.md](./test2025-08-28.md) _(target mancante, verificato 2026-10-14)_
- [test222.md](wiki/reference/raccolta-verifiche-parte-a.md#test222-f757fbf681)
- [test3.md](wiki/reference/raccolta-verifiche-parte-a.md#test3-c30dbff4e5)
- [testing-business-behavior-update-summary.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-business-behavior-update-summary-3a89484664)
- [testing-guidelines.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-guidelines-5909fc696e)
- [testing-individual-folio-routes-fix.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-individual-folio-routes-fix-e0d5b003b6)
- [testing-registration-widget.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-registration-widget-bcb0fe35be)
- [testing-rules.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-rules-8ae8bc8cc1)
- [testing.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-c7f6993de0)

### Prodotto, roadmap e strategia (19)

- [gitignore-organization-strategy.md](wiki/reference/raccolta-funzionalita-parte-a.md#gitignore-organization-strategy-c95421d45d)
- [launch.md](wiki/reference/raccolta-funzionalita-parte-a.md#launch-e7929b0285)
- [metatag-population-strategy.md](wiki/reference/raccolta-funzionalita-parte-a.md#metatag-population-strategy-960a1495d6)
- [module-implementation-roadmap.md](wiki/reference/raccolta-storie-e-requisiti.md#module-implementation-roadmap-a8062b7b38)
- [prd.md](wiki/reference/raccolta-funzionalita-parte-a.md#prd-6e41214146)
- [product-launch-plan.md](wiki/reference/raccolta-funzionalita-parte-a.md#product-launch-plan-bcc5aa03ad)
- [product-management.md](wiki/reference/raccolta-funzionalita-parte-a.md#product-management-208452d861)
- [product-roadmap.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#product-roadmap-9f2205f37a)
- [product-strategy.md](wiki/reference/raccolta-funzionalita-parte-a.md#product-strategy-cf7b020e8f)
- [research.md](wiki/reference/raccolta-funzionalita-parte-a.md#research-dbfe57c901)
- [roadmap-and-issues.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#roadmap-and-issues-94626972c0)
- [roadmap-complete.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#roadmap-complete-8c9cb78d53)
- [roadmap-q1-alternative.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#roadmap-q1-alternative-bb4611d975)
- [roadmap.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#roadmap-51abe96bc4)
- [sprint-planning.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#sprint-planning-cea677b2e9)
- [sprint.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#sprint-dc14018838)
- [strategy.md](wiki/reference/raccolta-funzionalita-parte-b.md#strategy-1c10ef2578)
- [task-versioning-pagine.md](wiki/reference/raccolta-funzionalita-parte-b.md#task-versioning-pagine-1e7754a302)
- [user-research.md](wiki/reference/raccolta-funzionalita-parte-b.md#user-research-5e269cacf7)

### UX, web design e riferimenti visuali (15)

- [algolia-docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)
- [daisyui-componenti.md](wiki/reference/raccolta-interfaccia.md#daisyui-componenti-01143eb5d1)
- [daisyui-pro-contro-metriche.md](wiki/reference/raccolta-funzionalita.md#daisyui-pro-contro-metriche-b13bc457f3)
- [guida-implementation-ux.md](wiki/reference/raccolta-conoscenza.md#guida-implementation-ux-b99034ced8)
- [guida-implementazione-ux.md](wiki/reference/raccolta-conoscenza.md#guida-implementazione-ux-562194b241)
- [icon-design.md](wiki/reference/raccolta-interfaccia-parte-a.md#icon-design-6f17e44aaa)
- [leggi-ux.md](wiki/reference/raccolta-funzionalita-parte-a.md#leggi-ux-1a70b4a077)
- [mcp-ui-ux.md](wiki/reference/raccolta-strumenti.md#mcp-ui-ux-147c41118b)
- [risorse-ui-ux.md](wiki/reference/raccolta-funzionalita-parte-a.md#risorse-ui-ux-d1355d35df)
- [siti-ispirazioni-web-design.md](wiki/reference/raccolta-interfaccia-parte-a.md#siti-ispirazioni-web-design-de5002d004)
- [siti-referenza-ui-ux.md](wiki/reference/raccolta-funzionalita-parte-b.md#siti-referenza-ui-ux-3d0fd0d4ec)
- [standard-ui-components.md](wiki/reference/raccolta-interfaccia-parte-a.md#standard-ui-components-990629f0c9)
- [ux-wizard-registrazione-paziente.md](wiki/reference/raccolta-interfaccia-parte-a.md#ux-wizard-registrazione-paziente-411272de64)
- [web-design-rules.md](wiki/reference/raccolta-interfaccia-parte-a.md#web-design-rules-116971f295)
- [webdesign.md](wiki/reference/raccolta-interfaccia-parte-a.md#webdesign-cbe065b2da)

### Governance docs, regole root e naming (18)

- [bashscripts-script-location.md](wiki/reference/raccolta-strumenti.md#bashscripts-script-location-fac492f8b6)
- [case-conflicts.md](wiki/reference/raccolta-funzionalita.md#case-conflicts-77a9201d7e)
- [case-variant-collisions.md](wiki/reference/raccolta-funzionalita.md#case-variant-collisions-c048a665e8)
- [cleanup-log.md](wiki/reference/raccolta-funzionalita.md#cleanup-log-0334513bdd)
- [docs-directory-violation-reminder.md](wiki/reference/raccolta-funzionalita.md#docs-directory-violation-reminder-9c5fb2d702)
- [file-naming-rules.md](wiki/reference/raccolta-funzionalita.md#file-naming-rules-775b95674a)
- [file-structure-cleanup.md](wiki/reference/raccolta-funzionalita.md#file-structure-cleanup-49acfbe35d)
- [link-relativi-regole.md](wiki/reference/raccolta-funzionalita-parte-a.md#link-relativi-regole-c9f0aeab09)
- [module-root-hygiene.md](./module-root-hygiene.md) _(target mancante, verificato 2026-10-14)_
- [no-ai-tool-scaffold-dirs.md](wiki/reference/raccolta-strumenti.md#no-ai-tool-scaffold-dirs-00691c6c10)
- [on-demand-pattern.md](wiki/reference/raccolta-architettura-parte-a.md#on-demand-pattern-1df90351a0)
- [root-file-policy.md](./root-file-policy.md) _(target mancante, verificato 2026-10-14)_
- [root-files-hygiene.md](./root-files-hygiene.md) _(target mancante, verificato 2026-10-14)_
- [rules-index.md](wiki/reference/raccolta-funzionalita-parte-a.md#rules-index-f0aca9f681)
- [script-placement-governance.md](wiki/reference/raccolta-strumenti.md#script-placement-governance-e365e4abcd)
- [script-placement-rules.md](wiki/reference/raccolta-strumenti.md#script-placement-rules-96f053d88f)
- [task-consolidare-documentazione.md](wiki/reference/raccolta-funzionalita-parte-b.md#task-consolidare-documentazione-1646e9da81)
- [validate-links.md](wiki/reference/raccolta-funzionalita-parte-b.md#validate-links-75c6c1be01)

### Conflitti git e merge (7)

- [conflict-resolution.md](wiki/reference/raccolta-diagnostica.md#conflict-resolution-a4141ba3a2)
- [git-conflict-resolution-2026-07-31.md](./git-conflict-resolution-2026-07-31.md) _(target mancante, verificato 2026-10-14)_
- [git-conflicts-list.md](wiki/reference/raccolta-strumenti.md#git-conflicts-list-069505b2cc)
- [git-conflicts-resolution-impact.md](wiki/reference/raccolta-strumenti.md#git-conflicts-resolution-impact-38c5ae831e)
- [merge-conflict-files-list.md](wiki/reference/raccolta-funzionalita-parte-a.md#merge-conflict-files-list-28bba57276)
- [merge-conflict-marker-cleanup.md](wiki/reference/raccolta-funzionalita-parte-a.md#merge-conflict-marker-cleanup-1ebd594740)
- [merge-conflicts-list.md](wiki/reference/raccolta-funzionalita-parte-a.md#merge-conflicts-list-f2fe391da4)

### Chaos engineering e resilienza (4)

- [chaos-monkey-checklist.md](wiki/reference/raccolta-funzionalita.md#chaos-monkey-checklist-1f225bb66d)
- [chaos-monkey-deep-dive.md](wiki/reference/raccolta-funzionalita.md#chaos-monkey-deep-dive-382276c7a4)
- [chaos-monkey-recovery-playbook.md](wiki/reference/raccolta-funzionalita.md#chaos-monkey-recovery-playbook-bf225f879b)
- [chaos-readiness-toolkit.md](wiki/reference/raccolta-strumenti.md#chaos-readiness-toolkit-f56e15c882)

### Architettura modulo e struttura codice (36)

- [analisi-componenti-blade-laravel.md](wiki/reference/raccolta-interfaccia.md#analisi-componenti-blade-laravel-350d3d9784)
- [analysis-componenti-blade-laravel.md](wiki/reference/raccolta-interfaccia.md#analysis-componenti-blade-laravel-ca1886c267)
- [architectural-zen.md](wiki/reference/raccolta-architettura.md#architectural-zen-e591d2abad)
- [architecture-xotdata-pattern.md](wiki/reference/raccolta-architettura.md#architecture-xotdata-pattern-b7011985da)
- [architecture-xotdata.md](wiki/reference/raccolta-architettura.md#architecture-xotdata-97b0383fed)
- [backoffice.md](wiki/reference/raccolta-funzionalita.md#backoffice-a76e14eb02)
- [best-practices.md](wiki/reference/raccolta-conoscenza.md#best-practices-85c42c903f)
- [blade-logic-separation.md](wiki/reference/raccolta-interfaccia.md#blade-logic-separation-dd5e099f57)
- [business-logic-overview.md](wiki/reference/raccolta-interfaccia.md#business-logic-overview-08162978a7)
- [business-logic-report.md](wiki/reference/raccolta-funzionalita.md#business-logic-report-dafd0c67ec)
- [chat-ai-components.md](wiki/reference/raccolta-interfaccia.md#chat-ai-components-e9c583ba03)
- [database-structure-refactor.md](wiki/reference/raccolta-architettura.md#database-structure-refactor-62bf9309fc)
- [dependencies.md](wiki/reference/raccolta-funzionalita.md#dependencies-1bdc56ae5b)
- [folder-structure.md](wiki/reference/raccolta-funzionalita.md#folder-structure-768059b21c)
- [mcp-configuration.md](wiki/reference/raccolta-strumenti.md#mcp-configuration-c715fd125d)
- [mcp-server-recommended.md](wiki/reference/raccolta-strumenti.md#mcp-server-recommended-f8a928a871)
- [modular-architecture-update-summary.md](wiki/reference/raccolta-architettura.md#modular-architecture-update-summary-813286382d)
- [modular-architecture-update-sumy.md](wiki/reference/raccolta-architettura-parte-a.md#modular-architecture-update-sumy-371c9b677d)
- [module-analysis-complete.md](wiki/reference/raccolta-funzionalita-parte-a.md#module-analysis-complete-2cc1702eeb)
- [module-analysis.md](wiki/reference/raccolta-funzionalita-parte-a.md#module-analysis-987766f69c)
- [module-guidelines.md](wiki/reference/raccolta-conoscenza.md#module-guidelines-55018405ef)
- [modules-integration-reference.md](wiki/reference/raccolta-conoscenza.md#modules-integration-reference-d3e4311202)
- [nested-resources.md](wiki/reference/raccolta-funzionalita-parte-a.md#nested-resources-86d5902fb4)
- [nestedset-migration-best-practices.md](wiki/reference/raccolta-architettura-parte-a.md#nestedset-migration-best-practices-fa92d045a3)
- [package-dependency-chaos-map.md](wiki/reference/raccolta-funzionalita-parte-a.md#package-dependency-chaos-map-726eb1c339)
- [packages.md](wiki/reference/raccolta-funzionalita-parte-a.md#packages-e143b3a947)
- [patient-tests-deletion-reasoning.md](wiki/reference/raccolta-verifiche-parte-a.md#patient-tests-deletion-reasoning-0b761bee03)
- [project-structure.md](wiki/reference/raccolta-funzionalita-parte-a.md#project-structure-a57cabbf6c)
- [psr4-autoload-cleanup.md](wiki/reference/raccolta-funzionalita-parte-a.md#psr4-autoload-cleanup-78dedbfe63)
- [psr4-autoload-remediation.md](wiki/reference/raccolta-funzionalita-parte-a.md#psr4-autoload-remediation-bc807a5057)
- [queueable-actions.md](wiki/reference/raccolta-architettura-parte-a.md#queueable-actions-c2ff2aa791)
- [struttura-moduli-laravel.md](wiki/reference/raccolta-funzionalita-parte-b.md#struttura-moduli-laravel-0fbffcaeac)
- [struttura-route-e-viste.md](wiki/reference/raccolta-funzionalita-parte-b.md#struttura-route-e-viste-e3daab1f2c)
- [task-completare-sistema-blocks.md](wiki/reference/raccolta-funzionalita-parte-b.md#task-completare-sistema-blocks-39b6018bad)
- [task-ridurre-phpstan-suppressioni.md](wiki/reference/raccolta-verifiche-parte-a.md#task-ridurre-phpstan-suppressioni-b2ae9a8331)
- [task-test-folio-volt-routing.md](wiki/reference/raccolta-verifiche-parte-a.md#task-test-folio-volt-routing-6c77de31bb)

### Tema, build e frontend tooling (7)

- [create-theme.md](wiki/reference/raccolta-interfaccia.md#create-theme-7183f8959b)
- [temi.md](wiki/reference/raccolta-funzionalita-parte-b.md#temi-3a6f165c75)
- [template-theme-cms-reference.md](wiki/reference/raccolta-interfaccia-parte-a.md#template-theme-cms-reference-2ac81afc57)
- [template-theme-cms-runtime-architecture.md](wiki/reference/raccolta-interfaccia-parte-a.md#template-theme-cms-runtime-architecture-d57dbc84ee)
- [theme-build-process.md](wiki/reference/raccolta-interfaccia-parte-a.md#theme-build-process-492d34212d)
- [theme-compilation.md](wiki/reference/raccolta-interfaccia-parte-a.md#theme-compilation-07dd532a5b)
- [theme-vite-manifest-workflow.md](wiki/reference/raccolta-interfaccia-parte-a.md#theme-vite-manifest-workflow-215e541da8)

### Guide generiche / boilerplate starter-kit (Jigsaw, verificarne l'utilita) (15)

- [configuration.md](wiki/reference/raccolta-strumenti.md#configuration-ab78ec9b49)
- [custom-404-page.md](wiki/reference/raccolta-funzionalita.md#custom-404-page-1ac71ebd26)
- [custom-components.md](wiki/reference/raccolta-interfaccia.md#custom-components-e914f4e01e)
- [customizing-your-site.md](wiki/reference/raccolta-funzionalita.md#customizing-your-site-4eb0abbdbe)
- [first-blog-post.md](wiki/reference/raccolta-funzionalita.md#first-blog-post-1c26d003ed)
- [getting-started.md](wiki/reference/raccolta-funzionalita-parte-a.md#getting-started-f007f6cb65)
- [glossary.md](wiki/reference/raccolta-conoscenza.md#glossary-69341bc40c)
- [introduction.md](wiki/reference/raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [introduzione.md](wiki/reference/raccolta-funzionalita-parte-a.md#introduzione-920b926ecd)
- [migration.md](wiki/reference/raccolta-architettura.md#migration-dff413a0dc)
- [my-first-blog-post.md](wiki/reference/raccolta-funzionalita-parte-a.md#my-first-blog-post-f3d0a860cd)
- [navigation.md](wiki/reference/raccolta-funzionalita-parte-a.md#navigation-5486d0e353)
- [philosophy.md](wiki/reference/raccolta-conoscenza.md#philosophy-7b0270b522)
- [technologies.md](wiki/reference/raccolta-funzionalita-parte-b.md#technologies-c73726d242)
- [upgrade.md](wiki/reference/raccolta-funzionalita-parte-b.md#upgrade-c5833a281e)

### Documenti generali del modulo (10)

- [00-index.md](./00-index.md)
- [CHANGELOG.md](./CHANGELOG.md)
- [license-renamed.md](wiki/reference/raccolta-funzionalita-parte-a.md#license-renamed-c3b8eadc7a)
- [README.md](./README.md)
- [aggiornamenti.md](wiki/reference/raccolta-funzionalita.md#aggiornamenti-43e6c72d27)
- [agid-compliance.md](wiki/reference/raccolta-funzionalita.md#agid-compliance-3776935a24)
- [ai-methodologies.md](wiki/reference/raccolta-funzionalita.md#ai-methodologies-10cbe47840)
- [docs-health.md](wiki/reference/raccolta-funzionalita.md#docs-health-886fe905e7)
- [qmd-setup.md](wiki/reference/raccolta-strumenti.md#qmd-setup-aae4857211)
- [readme-en.md](wiki/reference/raccolta-funzionalita-parte-a.md#readme-en-38825943c4)

### Fix e risoluzioni puntuali (7)

- [codex-error-fix.md](wiki/reference/raccolta-diagnostica.md#codex-error-fix-f27ee691d0)
- [common-phpstan-errors.md](wiki/reference/raccolta-verifiche-parte-a.md#common-phpstan-errors-43e6b7d1bf)
- [logging-performance.md](wiki/reference/raccolta-interfaccia-parte-a.md#logging-performance-976f8f3e58)
- [seo-keting-integration.md](wiki/reference/raccolta-funzionalita-parte-b.md#seo-keting-integration-47513f5adc)
- [serializable-closure-error-resolution.md](wiki/reference/raccolta-diagnostica.md#serializable-closure-error-resolution-c10c3c9740)
- [site-replication-report.md](wiki/reference/raccolta-funzionalita-parte-b.md#site-replication-report-e5283326ea)
- [workflow-improvements.md](wiki/reference/raccolta-funzionalita-parte-b.md#workflow-improvements-420d3843f2)


## Sottocartelle di docs/

Sottocartelle con indice interno proprio (usarlo come punto di ingresso):

| Cartella | File .md | Indice / riferimento |
|---|---|---|
| [blocks/](wiki/reference/raccolta-funzionalita.md) | 28 | [blocks/README.md](wiki/reference/raccolta-funzionalita.md#readme-6d9504a376), [blocks/index.md](wiki/reference/raccolta-funzionalita.md#index-212b93c342) |
| [components/](dominio/components/) | 43 | [components/README.md](wiki/reference/raccolta-interfaccia.md#readme-84e458b4ef) |
| [content/](wiki/reference/raccolta-funzionalita.md) | 1 | [content/README.md](wiki/reference/raccolta-funzionalita.md#readme-81696727e7) |
| [frontend-architecture/](wiki/reference/raccolta-interfaccia-parte-a.md) | 3 | [frontend-architecture/index.md](wiki/reference/raccolta-interfaccia-parte-a.md#index-50027bac47) |
| [frontoffice/](dominio/frontoffice/) | 23 | [frontoffice/README.md](wiki/reference/raccolta-funzionalita.md#readme-036d95de51) |
| [outputs/](wiki/reference/raccolta-funzionalita-parte-a.md) | 1 | [outputs/README.md](wiki/reference/raccolta-funzionalita-parte-a.md#readme-24a8b54a77) (stub canonico verso Themes) |
| [raw/](./raw/) | 25 | [raw/README.md](./raw/README.md), [raw/index.md](./raw/index.md) (stub canonico verso Themes) |
| [roadmap/](wiki/reference/raccolta-storie-e-requisiti-parte-a.md) | 41 | [roadmap/README.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#readme-c274e4859c) — contiene anche 00-index.md/00-index.md/index.md duplicati, vedi Storico |
| [sections/](wiki/argomenti/header-e-navigazione.md) | 31 | [sections/index.md](wiki/reference/raccolta-funzionalita-parte-b.md#index-65a2d38802) |
| [standards/](wiki/reference/raccolta-funzionalita-parte-b.md) | 1 | [standards/README.md](wiki/reference/raccolta-funzionalita-parte-b.md#readme-5aa908a6af) |
| [wiki/](./wiki/) | 53 | [wiki/README.md](./wiki/README.md), [wiki/index.md](./wiki/index.md) — LLM wiki del modulo |

Sottocartelle senza indice interno (elenco file diretto consigliato per chi le apre; riferimento sotto e' il primo documento trovato):

| Cartella | File .md | Primo documento (riferimento) |
|---|---|---|
| [actions/](wiki/reference/raccolta-interfaccia.md) | 2 | [actions/page-resolution-pipeline.md](wiki/reference/raccolta-architettura.md#page-resolution-pipeline-553d1953e7) |
| [advanced/](wiki/reference/raccolta-interfaccia.md) | 1 | [advanced/echarts.md](wiki/reference/raccolta-interfaccia.md#echarts-b050192684) |
| [architecture/](wiki/reference/raccolta-architettura.md) | 6 | [architecture/file-placement-rules.md](wiki/reference/raccolta-architettura.md#file-placement-rules-cc25ecd14b), [architecture/homepage-structure.md](wiki/reference/raccolta-architettura.md#homepage-structure-7686686dd9) |
| [best-practices/](wiki/reference/raccolta-conoscenza.md) | 7 | [best-practices/blade-components.md](wiki/reference/raccolta-interfaccia.md#blade-components-227bc49412) |
| [concepts/](wiki/reference/raccolta-interfaccia.md) | 1 | [concepts/xotbase-never-extend-filament.md](wiki/reference/raccolta-interfaccia.md#xotbase-never-extend-filament-3208a4e383) |
| [data/](wiki/reference/raccolta-funzionalita.md) | 2 | [data/block-data.md](wiki/reference/raccolta-funzionalita.md#block-data-0bd4456480) |
| [design-comuni/](wiki/reference/raccolta-verifiche-parte-a.md) | 3 | (solo file, nessun heading di primo livello — vedi elenco cartella) |
| [development/](wiki/reference/raccolta-storie-e-requisiti.md) | 7 | [development/roadmap.md](wiki/reference/raccolta-storie-e-requisiti.md#roadmap-9733d1b51b) |
| [errors/](wiki/reference/raccolta-interfaccia.md) | 8 | [errors/404.md](wiki/reference/raccolta-diagnostica.md#404-0105047345) |
| [filament/](dominio/filament/) | 2 | [filament/class-extension-rules.md](wiki/reference/raccolta-interfaccia.md#class-extension-rules-e8aa703ecb) |
| [filament-resources/](wiki/reference/raccolta-interfaccia.md) | 1 | [filament-resources/attachment-resource.md](wiki/reference/raccolta-interfaccia.md#attachment-resource-7442da4889) |
| [folio/](wiki/reference/raccolta-funzionalita.md) | 1 | [folio/routing-system.md](wiki/reference/raccolta-funzionalita.md#routing-system-97751b1cec) |
| [html/](wiki/reference/raccolta-funzionalita-parte-a.md) | 1 | [html/semantic.md](wiki/reference/raccolta-funzionalita-parte-a.md#semantic-45dbe5d969) |
| [_integration/](wiki/reference/raccolta-funzionalita.md) | 1 | [_integration/links.md](wiki/reference/raccolta-funzionalita.md#links-1062bd1ac3) |
| [it/](wiki/reference/raccolta-funzionalita-parte-a.md) | 1 | [it/trait-method-implementation.md](wiki/reference/raccolta-funzionalita-parte-a.md#trait-method-implementation-596212ef46) |
| [livewire/](wiki/reference/raccolta-interfaccia-parte-a.md) | 1 | [livewire/page-show.md](wiki/reference/raccolta-interfaccia-parte-a.md#page-show-5b70889cce) |
| [llm-wiki/](wiki/llm-wiki/) | 2 | [llm-wiki/AGENTS.md](wiki/llm-wiki/AGENTS.md) |
| [localization/](wiki/reference/raccolta-strumenti.md) | 1 | [localization/localization-setup.md](wiki/reference/raccolta-strumenti.md#localization-setup-69bb19b765) |
| [localizzazione/](wiki/reference/raccolta-funzionalita-parte-a.md) | 1 | [localizzazione/gestione-rotte-localizzate.md](wiki/reference/raccolta-funzionalita-parte-a.md#gestione-rotte-localizzate-2510b99219) |
| [migrations/](wiki/reference/raccolta-interfaccia-parte-a.md) | 8 | [migrations/01-theme-to-components.md](wiki/reference/raccolta-interfaccia-parte-a.md#01-theme-to-components-071e6ffa2f) |
| [packages/](wiki/reference/raccolta-funzionalita-parte-a.md) | 4 | [packages/analytics.md](wiki/reference/raccolta-funzionalita-parte-a.md#analytics-7468344231) |
| [patterns/](wiki/reference/raccolta-architettura-parte-a.md) | 2 | [patterns/state.md](wiki/reference/raccolta-architettura-parte-a.md#state-c3b0f832ef) |
| [prompts/](wiki/reference/raccolta-strumenti.md) | 5 | [prompts/01.md](wiki/reference/raccolta-strumenti.md#01-02b0eb4941) |
| [refactoring/](wiki/reference/raccolta-funzionalita-parte-a.md) | 1 | [refactoring/page-content-to-section.md](wiki/reference/raccolta-funzionalita-parte-a.md#page-content-to-section-e1f29ec92a) |
| [responsive/](wiki/reference/raccolta-conoscenza.md) | 1 | [responsive/guidelines.md](wiki/reference/raccolta-conoscenza.md#guidelines-ff5806c39c) |
| [screenshots/](./screenshots/) | 9 | (note su screenshot, nessun heading) |
| [stories/](stories/) | 2 | [stories/0010-seo-head-component.story.md](bmad/stories/0010-seo-head-component.story.md), [stories/0024-head-sixteen-layout-migration.story.md](stories/0024-head-sixteen-layout-migration.story.md), [stories/0025-head-sixteen-parity-closeout.story.md](stories/0025-head-sixteen-parity-closeout.story.md), [stories/0027-untranslated-detail-pages-indexing.story.md](stories/0027-untranslated-detail-pages-indexing.story.md), [stories/0001-phpstan-paramtype-coverage.story.md](bmad/stories/0001-phpstan-paramtype-coverage.story.md) |
| [tasks/](./tasks/) _(target mancante, verificato 2026-10-14)_ | 11 | [tasks/001-content-management-system.md](./tasks/001-content-management-system.md) _(target mancante, verificato 2026-10-14)_ |
| [testing/](wiki/reference/raccolta-verifiche-parte-a.md) | 1 | [testing/naming-conventions.md](wiki/reference/raccolta-verifiche-parte-a.md#naming-conventions-fe596465ba) |
| [tests/](wiki/reference/raccolta-verifiche-parte-a.md) | 11 | [tests/architecture-aration-rules.md](wiki/reference/raccolta-verifiche-parte-a.md#architecture-aration-rules-9ac085d2c1) |
| [themes/](wiki/reference/raccolta-interfaccia-parte-a.md) | 13 | [themes/assets.md](wiki/reference/raccolta-interfaccia-parte-a.md#assets-836e38be65) |
| [ui/](wiki/reference/raccolta-funzionalita-parte-b.md) | 2 | [ui/integration-strategy.md](wiki/reference/raccolta-funzionalita-parte-b.md#integration-strategy-cd17cf0582) |
| [webdesign/](wiki/reference/raccolta-interfaccia-parte-a.md) | 3 | [webdesign/responsive-design.md](wiki/reference/raccolta-interfaccia-parte-a.md#responsive-design-562d9197a6) |

Cartelle vuote o senza file `.md` diretti: `risorse/examples/`, `root-code-workspace-files/`, `raw/source/` (verificare se vanno rimosse o popolate).


## Storico / da consolidare

Questi file non sono stati toccati (nessuna cancellazione o rinomina), ma sono raggruppati qui perche' palesemente duplicati o superati. Per ciascuna riga il primo link e' il riferimento consigliato; gli altri sono le varianti storiche.

- **[00-index.md](./00-index.md)** — contenuto identico duplicato per case del filename. Varianti storiche: [00-index.md](./00-index.md)
- **[algolia-docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [algolia-docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-adding-custom-90fbd5cdc2), [algolia-docsearch-old.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-old-8f76f62710), [algolia-docsearch-old2.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-old2-8ebaf042c1), [algolia-docsearch_1.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-adding-custom-90fbd5cdc2), [algolia_docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-015f8ca3b4)
- **[algolia-docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-d3066b2702)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [algolia-docsearch-1.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-adding-custom-90fbd5cdc2), [algolia-docsearch-old.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-old-8f76f62710), [algolia-docsearch-old2.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-old2-8ebaf042c1), [algolia-docsearch_1.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-adding-custom-90fbd5cdc2), [algolia_docsearch.md](wiki/reference/raccolta-funzionalita.md#algolia-docsearch-015f8ca3b4)
- **[analisi-componenti-blade-laravel.md](wiki/reference/raccolta-interfaccia.md#analisi-componenti-blade-laravel-350d3d9784)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [analisi-componenti-blade-laravel-1.md](wiki/reference/raccolta-interfaccia.md#analisi-componenti-blade-laravel-corretta-877da92ce5), [analisi-componenti-blade-laravel_1.md](wiki/reference/raccolta-interfaccia.md#analisi-componenti-blade-laravel-problema-identificato-9549be87da), [analisi_componenti_blade_laravel.md](wiki/reference/raccolta-interfaccia.md#analisi-componenti-blade-laravel-26591334d1)
- **[architecture-xotdata-pattern.md](wiki/reference/raccolta-architettura.md#architecture-xotdata-pattern-b7011985da)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [architecture-xotdata-pattern-1.md](wiki/reference/raccolta-architettura.md#architecture-xotdata-pattern-errore-critico-34ddabc298), [architecture-xotdata-pattern_1.md](wiki/reference/raccolta-architettura.md#architecture-xotdata-pattern-errore-critico-risolto-3988141bac), [architecture_xotdata_pattern.md](wiki/reference/raccolta-architettura.md#architecture-xotdata-pattern-4028394398)
- **[best-practices.md](wiki/reference/raccolta-conoscenza.md#best-practices-85c42c903f)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [best-practices.md](wiki/reference/raccolta-conoscenza.md#best-practices-85c42c903f)
- **[business-logic-report.md](wiki/reference/raccolta-funzionalita.md#business-logic-report-dafd0c67ec)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [business_logic_report.md](wiki/reference/raccolta-funzionalita.md#business-logic-report-9813be4ce3)
- **[case-sensitivity-percorsi-moduli.md](wiki/reference/raccolta-funzionalita.md#case-sensitivity-percorsi-moduli-0558c5095c)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [case_sensitivity_percorsi_moduli.md](wiki/reference/raccolta-funzionalita.md#case-sensitivity-percorsi-moduli-dab51d1573)
- **[CHANGELOG.md](./CHANGELOG.md)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [CHANGELOG.md](./CHANGELOG.md)
- **[chat-ai-components.md](wiki/reference/raccolta-interfaccia.md#chat-ai-components-e9c583ba03)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [chat-ai-components-1.md](wiki/reference/raccolta-interfaccia.md#chat-ai-components-componenti-92ebd2bdc2), [chat-ai-components_1.md](wiki/reference/raccolta-interfaccia.md#chat-ai-components-componenti-92ebd2bdc2), [chat_ai_components.md](wiki/reference/raccolta-interfaccia.md#chat-ai-components-3df91dede9)
- **[cleanup-log.md](wiki/reference/raccolta-funzionalita.md#cleanup-log-0334513bdd)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [cleanup_log.md](wiki/reference/raccolta-funzionalita.md#cleanup-log-562467d90e)
- **[code-quality-analysis.md](wiki/reference/raccolta-verifiche-parte-a.md#code-quality-analysis-b338575519)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [code-quality-analysis-.md](wiki/reference/raccolta-verifiche-parte-a.md#code-quality-analysis-dfa3b65614), [code-quality-analysis-2025-11-24.md](wiki/reference/raccolta-verifiche-parte-a.md#code-quality-analysis-november-cms-88defdcc1f), [code-quality-analysis-november.md](wiki/reference/raccolta-verifiche-parte-a.md#code-quality-analysis-november-6621f5e15e), [code-quality-analysis-renamed.md](wiki/reference/raccolta-verifiche-parte-a.md#code-quality-analysis-renamed-f0a025dbbb)
- **[componenti-blocchi-contenuto.md](wiki/reference/raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [componenti-blocchi-contenuto-1.md](wiki/reference/raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c), [componenti-blocchi-contenuto_1.md](wiki/reference/raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c), [componenti_blocchi_contenuto.md](wiki/reference/raccolta-interfaccia.md#componenti-blocchi-contenuto-1192aad462)
- **[componenti-footer.md](wiki/reference/raccolta-interfaccia.md#componenti-footer-b2e7391bf8)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [componenti_footer.md](wiki/reference/raccolta-interfaccia.md#componenti-footer-21b287b341)
- **[componenti-header.md](wiki/reference/raccolta-interfaccia.md#componenti-header-d4ac2e86cf)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [componenti_header.md](wiki/reference/raccolta-interfaccia.md#componenti-header-25f962ea02)
- **[content-blocks-architecture.md](wiki/reference/raccolta-architettura.md#content-blocks-architecture-38a93a2e35)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [content-blocks-architecture-1.md](wiki/reference/raccolta-architettura.md#content-blocks-architecture-saluteora-architettura-9146b02565), [content-blocks-architecture_1.md](wiki/reference/raccolta-architettura.md#content-blocks-architecture-nome-progetto-82f7ab523e), [content_blocks_architecture.md](wiki/reference/raccolta-architettura.md#content-blocks-architecture-8bb9000a72)
- **[content-blocks-system.md](wiki/reference/raccolta-funzionalita.md#content-blocks-system-402f18952b)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [content-blocks-system-1.md](wiki/reference/raccolta-funzionalita.md#content-blocks-system-saluteora-sistema-9374b110ad), [content-blocks-system_1.md](wiki/reference/raccolta-funzionalita.md#content-blocks-system-saluteora-sistema-9374b110ad), [content_blocks_system.md](wiki/reference/raccolta-funzionalita.md#content-blocks-system-7505df7b83)
- **[content-json-mapping.md](wiki/reference/raccolta-funzionalita.md#content-json-mapping-7cadfc02b0)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [content-json-mapping-1.md](wiki/reference/raccolta-funzionalita.md#content-json-mapping-7cadfc02b0), [content-json-mapping_1.md](wiki/reference/raccolta-funzionalita.md#content-json-mapping-7cadfc02b0)
- **[content-management.md](wiki/reference/raccolta-funzionalita.md#content-management-3600db2496)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [content_management.md](wiki/reference/raccolta-funzionalita.md#content-management-9398baa64d)
- **[content-management-strategy.md](wiki/reference/raccolta-funzionalita.md#content-management-strategy-2a0be725f7)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [content_management_strategy.md](wiki/reference/raccolta-funzionalita.md#content-management-strategy-daff946948)
- **[content-storage.md](wiki/reference/raccolta-funzionalita.md#content-storage-d04d121a76)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [content_storage.md](wiki/reference/raccolta-funzionalita.md#content-storage-f0bf41c310)
- **[convenzioni-namespace-filament.md](./convenzioni-namespace-filament.md)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [convenzioni_namespace_filament.md](wiki/reference/raccolta-interfaccia.md#convenzioni-namespace-filament-2be8e5cbbe)
- **[create-theme.md](wiki/reference/raccolta-interfaccia.md#create-theme-7183f8959b)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [create_theme.md](wiki/reference/raccolta-interfaccia.md#create-theme-fcb628f5ce)
- **[custom-404-page.md](wiki/reference/raccolta-funzionalita.md#custom-404-page-1ac71ebd26)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [custom-404-page-1.md](wiki/reference/raccolta-funzionalita.md#custom-404-page-collegamenti-versioni-96ef7eae9b), [custom-404-page_1.md](wiki/reference/raccolta-funzionalita.md#custom-404-page-versione-head-e67bcf8bb5), [custom_404_page.md](wiki/reference/raccolta-funzionalita.md#custom-404-page-a87230b72f)
- **[custom-components.md](wiki/reference/raccolta-interfaccia.md#custom-components-e914f4e01e)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [custom_components.md](wiki/reference/raccolta-interfaccia.md#custom-components-7b04775efd)
- **[customizing-your-site.md](wiki/reference/raccolta-funzionalita.md#customizing-your-site-4eb0abbdbe)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [customizing-your-site-1.md](wiki/reference/raccolta-funzionalita.md#customizing-your-site-4eb0abbdbe), [customizing-your-site_1.md](wiki/reference/raccolta-interfaccia.md#customizing-your-site-styles-dc3a2b506d), [customizing_your_site.md](wiki/reference/raccolta-funzionalita.md#customizing-your-site-89c1819554)
- **[daisyui-componenti.md](wiki/reference/raccolta-interfaccia.md#daisyui-componenti-01143eb5d1)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [daisyui-componenti-1.md](wiki/reference/raccolta-interfaccia.md#daisyui-componenti-01143eb5d1), [daisyui-componenti_1.md](wiki/reference/raccolta-interfaccia.md#daisyui-componenti-01143eb5d1), [daisyui_componenti.md](wiki/reference/raccolta-interfaccia.md#daisyui-componenti-9f91ac0f2e)
- **[design_comuni_index.md](wiki/reference/raccolta-interfaccia.md#design-comuni-index-9313031e37)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [design_comuni_index.md](wiki/reference/raccolta-interfaccia.md#design-comuni-index-9313031e37)
- **[docs-directory-violation-reminder.md](wiki/reference/raccolta-funzionalita.md#docs-directory-violation-reminder-9c5fb2d702)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [.docs-directory-violation-reminder.md](wiki/reference/raccolta-funzionalita.md#docs-directory-violation-reminder-163977799d), [.docs-directory-violation-reminder.md](wiki/reference/raccolta-funzionalita.md#docs-directory-violation-reminder-163977799d)
- **[filament-4x-compatibility.md](wiki/reference/raccolta-interfaccia.md#filament-4x-compatibility-535cd21325)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [filament_4x_compatibility.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-4x-compatibility-38a0b13578)
- **[filament-5x-compatibility.md](wiki/reference/raccolta-interfaccia.md#filament-5x-compatibility-cacb8a85f4)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [filament_5x_compatibility.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-5x-compatibility-b67b1b757c)
- **[filament-blade-components.md](wiki/reference/raccolta-interfaccia.md#filament-blade-components-09188d181f)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [filament-blade-components-1.md](wiki/reference/raccolta-interfaccia.md#filament-blade-components-usage-cms-6a3e40e111), [filament-blade-components_1.md](wiki/reference/raccolta-interfaccia.md#filament-blade-components-collegamenti-b0f278eff1), [filament_blade_components.md](wiki/reference/raccolta-interfaccia.md#filament-blade-components-8241399f2d)
- **[filament-components.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-components-2eb98a4284)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [filament-components-1.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-components-utilizzo-componenti-70180ba549), [filament-components_1.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-components-utilizzo-componenti-progetto-b7bb0b87d4), [filament_components.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-components-c2e39ba9e5)
- **[filament-form-sopra-tabella.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-form-sopra-tabella-c9cf93f7c4)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [filament_form_sopra_tabella.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-form-sopra-tabella-6d56047714)
- **[filament-forms.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-forms-ba84d9ab89)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [filament_forms.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-forms-f407b13dc1)
- **[filament-integration.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-integration-565a2b0d77)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [filament_integration.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-integration-823720d051)
- **[filament-personalizzazioni-avanzate.md](./filament-personalizzazioni-avanzate.md)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [filament_personalizzazioni_avanzate.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-personalizzazioni-avanzate-f458b5cac5)
- **[filament-resource-guidelines.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-resource-guidelines-cacbc45fe3)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [filament-resource-guidelines.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-resource-guidelines-cacbc45fe3), [FILAMENT_RESOURCE_GUIDELINES.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-resource-guidelines-cacbc45fe3), [filament-resourcelines.md](wiki/reference/raccolta-interfaccia.md#filament-resourcelines-4406bd11a5), [filament_resource_guidelines-renamed.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-resource-guidelines-renamed-1c89d95313), [filament_resource_guidelines.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-resource-guidelines-cacbc45fe3)
- **[filament-resources.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-resources-6175c283df)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [filament_resources.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-resources-0ed1a2ce53)
- **[filament-widget-registrazione.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-widget-registrazione-fe651c62fb)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [filament_widget_registrazione.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-widget-registrazione-948cde704d)
- **[filament-widgets-in-blade.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-widgets-in-blade-a5311f3e6e)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [filament_widgets_in_blade.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-widgets-in-blade-d7bafb8812)
- **[first-blog-post.md](wiki/reference/raccolta-funzionalita.md#first-blog-post-1c26d003ed)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [first_blog_post.md](wiki/reference/raccolta-funzionalita.md#first-blog-post-9846456117)
- **[folder-structure.md](wiki/reference/raccolta-funzionalita.md#folder-structure-768059b21c)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [folder_structure.md](wiki/reference/raccolta-funzionalita.md#folder-structure-73ddab1902)
- **[folio-pages.md](wiki/reference/raccolta-funzionalita.md#folio-pages-7d0a2357d1)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [folio_pages.md](wiki/reference/raccolta-funzionalita.md#folio-pages-8d57a7ff8a)
- **[folio-routing-system.md](wiki/reference/raccolta-funzionalita.md#folio-routing-system-f3b7d2da34)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [folio_routing_system.md](wiki/reference/raccolta-funzionalita.md#folio-routing-system-035c977a4c)
- **[footer-error-resolution.md](wiki/reference/raccolta-diagnostica.md#footer-error-resolution-a39b76fa67)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [footer-error-resolution-.md](wiki/reference/raccolta-diagnostica.md#footer-error-resolution-818a869924)
- **[footer-ui-ux-analysis.md](wiki/reference/raccolta-interfaccia-parte-a.md#footer-ui-ux-analysis-bede5ff1e1)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [footer-ui-ux-analysis-.md](wiki/reference/raccolta-interfaccia-parte-a.md#footer-ui-ux-analysis-41c9a79c49)
- **[footer-ui-ux-correction-sumy.md](wiki/reference/raccolta-interfaccia-parte-a.md#footer-ui-ux-correction-sumy-c9dc48d7c2)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [footer-ui-ux-correction-sumy-.md](wiki/reference/raccolta-interfaccia-parte-a.md#footer-ui-ux-correction-sumy-6160d7ef18)
- **[footer-ui-ux-fixes-applied.md](wiki/reference/raccolta-interfaccia-parte-a.md#footer-ui-ux-fixes-applied-4d6205a11f)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [footer-ui-ux-fixes-applied-.md](wiki/reference/raccolta-interfaccia-parte-a.md#footer-ui-ux-fixes-applied-23c6686bb6)
- **[frontoffice-flow.md](wiki/reference/raccolta-funzionalita.md#frontoffice-flow-925fd2c3e3)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [frontoffice_flow.md](wiki/reference/raccolta-funzionalita.md#frontoffice-flow-26fb550a0e)
- **[gestione-homepage.md](wiki/reference/raccolta-funzionalita.md#gestione-homepage-b8de97e685)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [gestione_homepage.md](wiki/reference/raccolta-funzionalita.md#gestione-homepage-43aadbf7c3)
- **[gestione-route-folio.md](wiki/reference/raccolta-funzionalita-parte-a.md#gestione-route-folio-4349bcaf65)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [gestione_route_folio.md](wiki/reference/raccolta-funzionalita.md#gestione-route-folio-874dd98afc)
- **[getting-started.md](wiki/reference/raccolta-funzionalita-parte-a.md#getting-started-f007f6cb65)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [getting_started.md](wiki/reference/raccolta-funzionalita.md#getting-started-21db5afce9)
- **[git-conflicts-resolution-impact.md](wiki/reference/raccolta-strumenti.md#git-conflicts-resolution-impact-38c5ae831e)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [git_conflicts_resolution_impact.md](wiki/reference/raccolta-diagnostica.md#git-conflicts-resolution-impact-41f1235d02), [gits-resolution-impact.md](wiki/reference/raccolta-diagnostica.md#gits-resolution-impact-e423ee1078)
- **[gitignore-organization-strategy.md](wiki/reference/raccolta-funzionalita-parte-a.md#gitignore-organization-strategy-c95421d45d)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [gitignore_organization_strategy.md](wiki/reference/raccolta-funzionalita-parte-a.md#gitignore-organization-strategy-c8efa3f854)
- **[guida-implementazione-ux.md](wiki/reference/raccolta-conoscenza.md#guida-implementazione-ux-562194b241)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [guida_implementazione_ux.md](wiki/reference/raccolta-conoscenza.md#guida-implementazione-ux-562133745e)
- **[homepage-architecture.md](wiki/reference/raccolta-architettura.md#homepage-architecture-50786ca7d0)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [homepage-architecture-1.md](wiki/reference/raccolta-architettura.md#homepage-architecture-50786ca7d0), [homepage-architecture_1.md](wiki/reference/raccolta-architettura.md#homepage-architecture-50786ca7d0)
- **[homepage-contenuti.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-contenuti-8f5775291d)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [homepage_contenuti.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-contenuti-a42f8dfac0)
- **[homepage-errori-comuni.md](wiki/reference/raccolta-diagnostica.md#homepage-errori-comuni-9f7c853ece)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [homepage_errori_comuni.md](wiki/reference/raccolta-diagnostica.md#homepage-errori-comuni-db95209855), [homepagei-comuni.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepagei-comuni-f0e9ecf6e5)
- **[homepage-management.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-management-7bb3906a91)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [homepage-management-1.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-management-gestione-937e6fe9c5), [homepage-management_1.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-management-gestione-937e6fe9c5)
- **[homepage-structure.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-structure-556ad5757a)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [homepage-structure-1.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-structure-556ad5757a), [homepage-structure_1.md](wiki/reference/raccolta-interfaccia-parte-a.md#homepage-structure-documentation-themes-d04989802e), [homepage_structure.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-structure-e4f18cc13c)
- **[homepage-struttura-corretta.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-struttura-corretta-49c2d8762b)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [homepage_struttura_corretta.md](wiki/reference/raccolta-funzionalita-parte-a.md#homepage-struttura-corretta-cd7a33c2cc)
- **[icon-design.md](wiki/reference/raccolta-interfaccia-parte-a.md#icon-design-6f17e44aaa)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [iconesign.md](wiki/reference/raccolta-funzionalita-parte-a.md#iconesign-38bf7ff8d7)
- **[implementazione-pagina-servizi.md](wiki/reference/raccolta-interfaccia-parte-a.md#implementazione-pagina-servizi-bb5062441c)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [implementazione_pagina_servizi.md](wiki/reference/raccolta-interfaccia-parte-a.md#implementazione-pagina-servizi-0ba0ae66bb)
- **[index.md](./index.md)** — index.md e' ora il presente indice principale; index.md resta come stub segnaposto superato. Varianti storiche: [index.md](./index.md)
- **[lang-link.md](wiki/reference/raccolta-funzionalita-parte-a.md#lang-link-321cd99265)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [lang_link.md](wiki/reference/raccolta-funzionalita-parte-a.md#lang-link-26a01fd54d)
- **[leggi-ux.md](wiki/reference/raccolta-funzionalita-parte-a.md#leggi-ux-1a70b4a077)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [leggi_ux.md](wiki/reference/raccolta-funzionalita-parte-a.md#leggi-ux-f6ea7d9472)
- **[license-renamed.md](wiki/reference/raccolta-funzionalita-parte-a.md#license-renamed-c3b8eadc7a)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [license-renamed.md](wiki/reference/raccolta-funzionalita-parte-a.md#license-renamed-c3b8eadc7a), [license-renamed.md](wiki/reference/raccolta-funzionalita-parte-a.md#license-renamed-c3b8eadc7a)
- **[mcp-server-recommended.md](wiki/reference/raccolta-strumenti.md#mcp-server-recommended-f8a928a871)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [mcp_server_recommended.md](wiki/reference/raccolta-strumenti.md#mcp-server-recommended-1a40b1adf4)
- **[metatag-population-strategy.md](wiki/reference/raccolta-funzionalita-parte-a.md#metatag-population-strategy-960a1495d6)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [metatag-population-strategy-1.md](wiki/reference/raccolta-funzionalita-parte-a.md#metatag-population-strategy-saluteora-strategia-17d56cd55e), [metatag-population-strategy_1.md](wiki/reference/raccolta-funzionalita-parte-a.md#metatag-population-strategy-nome-progetto-0652e4ef6e), [metatag_population_strategy.md](wiki/reference/raccolta-funzionalita-parte-a.md#metatag-population-strategy-3c2539dada)
- **[metodi-duplicati-analisi.md](wiki/reference/raccolta-funzionalita-parte-a.md#metodi-duplicati-analisi-aba23186d4)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [metodi-duplicati-analisi.md](wiki/reference/raccolta-funzionalita-parte-a.md#metodi-duplicati-analisi-aba23186d4), [metodi_duplicati_analisi.md](wiki/reference/raccolta-funzionalita-parte-a.md#metodi-duplicati-analisi-aba23186d4), [metodi_duplicati_analisi.md](wiki/reference/raccolta-funzionalita-parte-a.md#metodi-duplicati-analisi-aba23186d4), [metodiuplicati-analisi.md](wiki/reference/raccolta-funzionalita-parte-a.md#metodiuplicati-analisi-4b754ac0c5)
- **[modelli-factory-seeder-analisi.md](wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-b248e73702)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [modelli-factory-seeder-analisi-1.md](wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-modulo-cms-1a89db5a7c), [modelli_factory_seeder_analisi.md](wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-c46c4fa77f)
- **[modular-architecture-update-summary.md](wiki/reference/raccolta-architettura.md#modular-architecture-update-summary-813286382d)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [MODULAR_ARCHITECTURE_UPDATE_SUMMARY.md](wiki/reference/raccolta-architettura.md#modular-architecture-update-summary-813286382d), [modular_architecture_update_summary.md](wiki/reference/raccolta-architettura.md#modular-architecture-update-summary-813286382d)
- **[module-guidelines.md](wiki/reference/raccolta-conoscenza.md#module-guidelines-55018405ef)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [module_guidelines.md](wiki/reference/raccolta-conoscenza.md#module-guidelines-0cdbe3ac06), [modulelines.md](wiki/reference/raccolta-funzionalita-parte-a.md#modulelines-b3324c7079)
- **[multi-step-forms.md](wiki/reference/raccolta-interfaccia-parte-a.md#multi-step-forms-46a34099c5)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [multi_step_forms.md](wiki/reference/raccolta-interfaccia-parte-a.md#multi-step-forms-1212b71fe0)
- **[my-first-blog-post.md](wiki/reference/raccolta-funzionalita-parte-a.md#my-first-blog-post-f3d0a860cd)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [my_first_blog_post.md](wiki/reference/raccolta-funzionalita-parte-a.md#my-first-blog-post-17514f90a9)
- **[namespace-componenti-blocchi.md](wiki/reference/raccolta-interfaccia-parte-a.md#namespace-componenti-blocchi-8ec82bf836)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [namespace_componenti_blocchi.md](wiki/reference/raccolta-interfaccia-parte-a.md#namespace-componenti-blocchi-320ba90828)
- **[namespace-modules.md](wiki/reference/raccolta-funzionalita-parte-a.md#namespace-modules-53934bcf84)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [namespace_modules.md](wiki/reference/raccolta-funzionalita-parte-a.md#namespace-modules-9c32fadc08)
- **[namespace-moduli-laravel-saluteora.md](wiki/reference/raccolta-funzionalita-parte-a.md#namespace-moduli-laravel-saluteora-27e10a25b8)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [namespace_moduli_laravel_saluteora.md](wiki/reference/raccolta-funzionalita-parte-a.md#namespace-moduli-laravel-saluteora-f24f563f05)
- **[on-demand-pattern.md](wiki/reference/raccolta-architettura-parte-a.md#on-demand-pattern-1df90351a0)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [on-demand-pattern.md](wiki/reference/raccolta-architettura-parte-a.md#on-demand-pattern-1df90351a0)
- **[optimization-recommendations.md](wiki/reference/raccolta-funzionalita-parte-a.md#optimization-recommendations-da7f8ff3b4)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [optimization-recommendations-1.md](wiki/reference/raccolta-funzionalita-parte-a.md#optimization-recommendations-modulo-cms-200cb41595), [optimization-recommendations_1.md](wiki/reference/raccolta-funzionalita-parte-a.md#optimization-recommendations-da7f8ff3b4), [optimization_recommendations.md](wiki/reference/raccolta-funzionalita-parte-a.md#optimization-recommendations-1270c30e3d)
- **[page_component_architecture.md](wiki/reference/raccolta-interfaccia-parte-a.md#page-component-architecture-85c0501bba)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [page_component_architecture.md](wiki/reference/raccolta-interfaccia-parte-a.md#page-component-architecture-85c0501bba)
- **[page-content-management.md](wiki/reference/raccolta-funzionalita-parte-a.md#page-content-management-930ba85d0e)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [page_content_management.md](wiki/reference/raccolta-funzionalita-parte-a.md#page-content-management-3a9308ec58)
- **[page-management.md](wiki/reference/raccolta-funzionalita-parte-a.md#page-management-58adb0869a)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [page_management.md](wiki/reference/raccolta-funzionalita-parte-a.md#page-management-0f78c59276)
- **[page-resource.md](wiki/reference/raccolta-funzionalita-parte-a.md#page-resource-660de593a1)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [page_resource.md](wiki/reference/raccolta-funzionalita-parte-a.md#page-resource-2c0c289240)
- **[pages-content-strategy.md](wiki/reference/raccolta-funzionalita-parte-a.md#pages-content-strategy-0bc33fa3eb)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [pages-content-strategy.md](wiki/reference/raccolta-funzionalita-parte-a.md#pages-content-strategy-0bc33fa3eb)
- **[performance-optimization.md](wiki/reference/raccolta-interfaccia-parte-a.md#performance-optimization-8c37e64ed5)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [performance-optimization.md](wiki/reference/raccolta-interfaccia-parte-a.md#performance-optimization-8c37e64ed5)
- **[phpstan.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-5f25bad4ca)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [phpstanes.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstanes-ee172355ed)
- **[phpstan-compliance.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-compliance-75fe8cc31c)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [phpstan-compliance-dec.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-compliance-dec-afd181bdc4), [phpstan-compliance-max-level.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-compliance-max-level-6b6b1e6d5f)
- **[phpstan-corrections.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-corrections-3ef7eac5bd)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [phpstan-corrections-.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-corrections-190b3b4d40), [phpstan-corrections-cms-module.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-corrections-cms-module-082033519c)
- **[phpstan-fixes.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-fixes-90094e7873)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [phpstan-fixes-.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-fixes-9c9c7e8451), [phpstan-fixes-january.md](wiki/argomenti/qualita-del-codice.md#phpstan-fixes-january-0427021832), [phpstan-fixes-gennaio.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-fixes-gennaio-f4676c61a0), [phpstan-fixes-cms-module.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-fixes-cms-module-26d17bdf99), [phpstan-fixes-sumy.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-fixes-sumy-2c356aacbb), [phpstan_fixes.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-fixes-56486402f0)
- **[phpstan-incremental.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-incremental-fc2ae31d50)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [phpstan_incremental.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-incremental-9200e733b6)
- **[phpstan-remediation.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-remediation-29714b153b)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [phpstan-remediation-.md](wiki/reference/raccolta-verifiche-parte-a.md#phpstan-remediation-387ed032cd)
- **[prd.md](wiki/reference/raccolta-funzionalita-parte-a.md#prd-6e41214146)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [prd-corporate.md](wiki/reference/raccolta-funzionalita-parte-a.md#prd-corporate-0990f7b51d)
- **[product-launch-plan.md](wiki/reference/raccolta-funzionalita-parte-a.md#product-launch-plan-bcc5aa03ad)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [product_launch_plan.md](wiki/reference/raccolta-funzionalita-parte-a.md#product-launch-plan-bcc5aa03ad), [product_launch_plan.md](wiki/reference/raccolta-funzionalita-parte-a.md#product-launch-plan-bcc5aa03ad)
- **[product-management.md](wiki/reference/raccolta-funzionalita-parte-a.md#product-management-208452d861)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [product_management.md](wiki/reference/raccolta-funzionalita-parte-a.md#product-management-5cffb0ef64)
- **[product-roadmap.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#product-roadmap-9f2205f37a)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [product_roadmap.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#product-roadmap-9f2205f37a), [product_roadmap.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#product-roadmap-9f2205f37a)
- **[product-strategy.md](wiki/reference/raccolta-funzionalita-parte-a.md#product-strategy-cf7b020e8f)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [product-strategy-corporate.md](wiki/reference/raccolta-funzionalita-parte-a.md#product-strategy-corporate-e591b64836), [product-strategy-corporate.md](wiki/reference/raccolta-funzionalita-parte-a.md#product-strategy-corporate-e591b64836)
- **[project-structure.md](wiki/reference/raccolta-funzionalita-parte-a.md#project-structure-a57cabbf6c)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [project-structure.md](wiki/reference/raccolta-funzionalita-parte-a.md#project-structure-a57cabbf6c)
- **[psr4-autoload-cleanup.md](wiki/reference/raccolta-funzionalita-parte-a.md#psr4-autoload-cleanup-78dedbfe63)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [psr4-autoload-cleanup-2026-03-09.md](wiki/reference/raccolta-funzionalita-parte-a.md#psr4-autoload-cleanup-78dedbfe63)
- **[psr4-autoload-remediation.md](wiki/reference/raccolta-funzionalita-parte-a.md#psr4-autoload-remediation-bc807a5057)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [psr4-autoload-remediation-2026-03-09.md](wiki/reference/raccolta-funzionalita-parte-a.md#psr4-autoload-remediation-bc807a5057)
- **[qmd-setup.md](wiki/reference/raccolta-strumenti.md#qmd-setup-aae4857211)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [qmd-setup.md](wiki/reference/raccolta-strumenti.md#qmd-setup-aae4857211)
- **[quality-status.md](wiki/reference/raccolta-verifiche-parte-a.md#quality-status-ffc3f94bc5)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [quality-status-.md](wiki/reference/raccolta-verifiche-parte-a.md#quality-status-63e8df6bcb), [quality-status-11.md](wiki/reference/raccolta-verifiche-parte-a.md#quality-status-ffc3f94bc5), [quality-status-2025-11.md](./quality-status-activity-module-november.md) _(target mancante, verificato 2026-10-14)_
- **[redundancy_analysis.md](wiki/reference/raccolta-funzionalita-parte-a.md#redundancy-analysis-47194aee1d)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [redundancy_analysis.md](wiki/reference/raccolta-funzionalita-parte-a.md#redundancy-analysis-47194aee1d)
- **[register-disabled-implementation.md](wiki/reference/raccolta-funzionalita-parte-a.md#register-disabled-implementation-db307d1705)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [register-disabled-implementation-1.md](wiki/reference/raccolta-funzionalita-parte-a.md#register-disabled-implementation-db307d1705), [register-disabled-implementation_1.md](wiki/reference/raccolta-funzionalita-parte-a.md#register-disabled-implementation-db307d1705), [register_disabled_implementation.md](wiki/reference/raccolta-funzionalita-parte-a.md#register-disabled-implementation-5b4c88d0f7), [registerisabled-implementation.md](wiki/reference/raccolta-funzionalita-parte-a.md#registerisabled-implementation-47f0e3fc5e)
- **[risorse-ui-ux.md](wiki/reference/raccolta-funzionalita-parte-a.md#risorse-ui-ux-d1355d35df)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [risorse_ui_ux.md](wiki/reference/raccolta-funzionalita-parte-a.md#risorse-ui-ux-91042e59d6)
- **[roadmap.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#roadmap-51abe96bc4)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [roadmap--renamed.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#roadmap-renamed-99eba845fa), [roadmap-.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#roadmap-9a77e01e49), [roadmap-q1.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#roadmap-q1-fe90a38842)
- **[root-links.md](./root-links.md) _(target mancante, verificato 2026-10-14)_** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [root_links.md](./root_links.md) _(target mancante, verificato 2026-10-14)_
- **[script-placement-rules.md](wiki/reference/raccolta-strumenti.md#script-placement-rules-96f053d88f)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [script_placement_rules.md](wiki/reference/raccolta-strumenti.md#script-placement-rules-96f053d88f), [script_placement_rules.md](wiki/reference/raccolta-strumenti.md#script-placement-rules-96f053d88f)
- **[section-management.md](wiki/reference/raccolta-funzionalita-parte-a.md#section-management-4eb0750391)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [section_management.md](wiki/reference/raccolta-funzionalita-parte-a.md#section-management-96cd95d75a)
- **[serializable-closure-error-resolution.md](wiki/reference/raccolta-diagnostica.md#serializable-closure-error-resolution-c10c3c9740)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [serializable-closure-error-resolution-.md](wiki/reference/raccolta-diagnostica.md#serializable-closure-error-resolution-b88f232caf)
- **[siti-ispirazioni-web-design.md](wiki/reference/raccolta-interfaccia-parte-a.md#siti-ispirazioni-web-design-de5002d004)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [siti-ispirazioni-webesign.md](wiki/reference/raccolta-funzionalita-parte-b.md#siti-ispirazioni-webesign-00defcd6ee), [siti_ispirazioni_web_design.md](wiki/reference/raccolta-interfaccia-parte-a.md#siti-ispirazioni-web-design-fa54231171)
- **[siti-referenza-ui-ux.md](wiki/reference/raccolta-funzionalita-parte-b.md#siti-referenza-ui-ux-3d0fd0d4ec)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [siti_referenza_ui_ux.md](wiki/reference/raccolta-funzionalita-parte-b.md#siti-referenza-ui-ux-b2915d1aca)
- **[sprint-planning.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#sprint-planning-cea677b2e9)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [sprint_planning.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#sprint-planning-cea677b2e9), [sprint_planning.md](wiki/reference/raccolta-storie-e-requisiti-parte-a.md#sprint-planning-cea677b2e9)
- **[struttura-layout-componenti-blade-saluteora.md](wiki/reference/raccolta-interfaccia-parte-a.md#struttura-layout-componenti-blade-saluteora-8770fe4c8d)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [struttura_layout_componenti_blade_saluteora.md](wiki/reference/raccolta-interfaccia-parte-a.md#struttura-layout-componenti-blade-saluteora-d57c57f650)
- **[struttura-moduli-laravel.md](wiki/reference/raccolta-funzionalita-parte-b.md#struttura-moduli-laravel-0fbffcaeac)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [struttura_moduli_laravel.md](wiki/reference/raccolta-funzionalita-parte-b.md#struttura-moduli-laravel-36f43bb07a)
- **[struttura-route-e-viste.md](wiki/reference/raccolta-funzionalita-parte-b.md#struttura-route-e-viste-e3daab1f2c)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [struttura_route_e_viste.md](wiki/reference/raccolta-funzionalita-parte-b.md#struttura-route-e-viste-35fe0c12d2)
- **[test-smtp-page.md](wiki/reference/raccolta-verifiche-parte-a.md#test-smtp-page-70fb088dcd)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [test_smtp_page.md](wiki/reference/raccolta-verifiche-parte-a.md#test-smtp-page-fc22225caf)
- **[testing.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-c7f6993de0)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [testing.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-c7f6993de0), [testing-renamed.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-renamed-a04f4ebf76)
- **[testing-business-behavior-update-summary.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-business-behavior-update-summary-3a89484664)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [TESTING_BUSINESS_BEHAVIOR_UPDATE_SUMMARY.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-business-behavior-update-summary-3a89484664), [testing_business_behavior_update_summary.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-business-behavior-update-summary-3a89484664)
- **[testing-registration-widget.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-registration-widget-bcb0fe35be)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [testing_registration_widget.md](wiki/reference/raccolta-verifiche-parte-a.md#testing-registration-widget-fdd9062136)
- **[theme-build-process.md](wiki/reference/raccolta-interfaccia-parte-a.md#theme-build-process-492d34212d)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [theme_build_process.md](wiki/reference/raccolta-interfaccia-parte-a.md#theme-build-process-7342b9d21b)
- **[theme-compilation.md](wiki/reference/raccolta-interfaccia-parte-a.md#theme-compilation-07dd532a5b)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [theme-compilation-1.md](wiki/reference/raccolta-interfaccia-parte-a.md#theme-compilation-07dd532a5b), [theme-compilation_1.md](wiki/reference/raccolta-interfaccia-parte-a.md#theme-compilation-07dd532a5b)
- **[themes-ui-link.md](wiki/reference/raccolta-interfaccia-parte-a.md#themes-ui-link-2507d84f3c)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [themes-ui-link-1.md](wiki/reference/raccolta-interfaccia-parte-a.md#themes-ui-link-collegamenti-ai-fc0e5c467c), [themes-ui-link_1.md](wiki/reference/raccolta-interfaccia-parte-a.md#themes-ui-link-collegamenti-ai-temi-05c7d73292), [themes_ui_link.md](wiki/reference/raccolta-interfaccia-parte-a.md#themes-ui-link-7e39f18d8c)
- **[todo-application.md](wiki/reference/raccolta-funzionalita-parte-b.md#todo-application-cc5dad2065)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [todo_application.md](wiki/reference/raccolta-funzionalita-parte-b.md#todo-application-293a42f780)
- **[ui-link.md](wiki/reference/raccolta-funzionalita-parte-b.md#ui-link-b30d0fded1)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [ui-link-1.md](./ui-link-collegamenti-al.md), [ui-link_1.md](wiki/reference/raccolta-funzionalita-parte-b.md#ui-link-collegamenti-al-modulo-edb9578801), [ui_link.md](wiki/reference/raccolta-funzionalita-parte-a.md#ui-link-a224ab0433)
- **[user-link.md](wiki/reference/raccolta-funzionalita-parte-b.md#user-link-a2b6c637ed)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [user-link-1.md](wiki/reference/raccolta-funzionalita-parte-b.md#user-link-collegamento-al-1aa4bd714d), [user-link_1.md](wiki/reference/raccolta-funzionalita-parte-b.md#user-link-collegamento-al-modulo-64d2b596a0), [user_link.md](wiki/reference/raccolta-funzionalita-parte-b.md#user-link-c480eea8e3)
- **[user-research.md](wiki/reference/raccolta-funzionalita-parte-b.md#user-research-5e269cacf7)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [user_research.md](wiki/reference/raccolta-funzionalita-parte-b.md#user-research-5e269cacf7), [user_research.md](wiki/reference/raccolta-funzionalita-parte-b.md#user-research-5e269cacf7)
- **[utilizzo-modelli-user-in-saluteora.md](wiki/reference/raccolta-architettura-parte-a.md#utilizzo-modelli-user-in-saluteora-09304e9dd8)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [utilizzo_modelli_user_in_saluteora.md](wiki/reference/raccolta-architettura-parte-a.md#utilizzo-modelli-user-in-saluteora-c84cf7fc41)
- **[ux-wizard-registrazione-paziente.md](wiki/reference/raccolta-interfaccia-parte-a.md#ux-wizard-registrazione-paziente-411272de64)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [ux_wizard_registrazione_paziente.md](wiki/reference/raccolta-funzionalita-parte-b.md#ux-wizard-registrazione-paziente-12ccc613a0)
- **[volt-folio-esempio.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-folio-esempio-60c00921a5)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [volt-folio-esempio-1.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-folio-esempio-60c00921a5), [volt-folio-esempio_1.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-folio-esempio-60c00921a5), [volt_folio_esempio.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-folio-esempio-aa57315b5e)
- **[volt-folio-structure.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-folio-structure-4601417f17)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [volt-folio-structure-1.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-folio-structure-4601417f17), [volt-folio-structure_1.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-folio-structure-struttura-corretta-7f4d75daba), [volt_folio_structure.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-folio-structure-314ecd1721)
- **[volt-introduction.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-introduction-0fb19f3a80)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [volt-introduction-1.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-introduction-introduzione-laravel-8c3b4d0f89), [volt-introduction_1.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-introduction-introduzione-laravel-8c3b4d0f89), [volt_introduction.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-introduction-bc9ec03047)
- **[volt-single-root-element.md](./volt-single-root-element.md) _(target mancante, verificato 2026-10-14)_** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [volt-single-root-element-1.md](./volt-single-root-element-1.md) _(target mancante, verificato 2026-10-14)_, [volt-single-root-element_1.md](./volt-single-root-element_1.md) _(target mancante, verificato 2026-10-14)_, [volt_single_root_element.md](./volt_single_root_element.md) _(target mancante, verificato 2026-10-14)_
- **[volt-web-application.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-web-application-5a220def24)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [volt-web-application-1.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-web-application-5a220def24), [volt-web-application-1.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-web-application-5a220def24), [volt_web_application.md](wiki/reference/raccolta-funzionalita-parte-b.md#volt-web-application-8284c5f464)
- **[web-design-rules.md](wiki/reference/raccolta-interfaccia-parte-a.md#web-design-rules-116971f295)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [web_design_rules.md](wiki/reference/raccolta-interfaccia-parte-a.md#web-design-rules-5ca5d22ee9), [webesign.md](wiki/reference/raccolta-funzionalita-parte-b.md#webesign-2074926a61)
- **[xot-link.md](wiki/reference/raccolta-funzionalita-parte-b.md#xot-link-21ea538bef)** — varianti dello stesso contenuto per case/underscore-trattino/suffisso numerico (-1, _1, -old, -renamed) o data di redazione. Varianti storiche: [xot_link.md](wiki/reference/raccolta-funzionalita-parte-b.md#xot-link-d828e26699)

### Cartelle-archivio (contenuto storico, non indicizzato per singolo file)

- [archive/](./archive/) _(target mancante, verificato 2026-10-14)_ — 184 file `.md`, dump storico di documentazione superata (es. varianti vecchie di algolia-docsearch e altri doc gia' presenti anche in radice). Consultare solo per ricostruire la storia di una decisione.
- [raw/](./raw/) — 25 file, materiale grezzo/non rifinito, con stub `README.md`/`index.md` che puntano a `Themes/docs/shared-components/`.
- [historical/](./historical/) _(target mancante, verificato 2026-10-14)_ — 4 file, snapshot storici (es. code-quality-analysis datata novembre 2025).
- [root-md-files/](wiki/argomenti/architettura.md) — 31 file, altro deposito di `.md` spaiati (es. `business-logic-report-dup-16529.md`, il nome stesso segnala un duplicato).
- [root-txt-files/](./root-txt-files/) _(target mancante, verificato 2026-10-14)_ — 6 file (es. `test111.md`), materiale di scarto spostato dalla root del modulo.
- [root-code-workspace-files/](./root-code-workspace-files/) _(target mancante, verificato 2026-10-14)_ — cartella presente ma senza file `.md` diretti.

### File di scratch/test in radice docs/ (probabile materiale di prova, verificarne l'utilita')

- [test.md](wiki/reference/raccolta-verifiche-parte-a.md#test-6aea4492e9), [test2.md](wiki/reference/raccolta-verifiche-parte-a.md#test2-61415855ea), [test3.md](wiki/reference/raccolta-verifiche-parte-a.md#test3-c30dbff4e5), [test111.md](wiki/reference/raccolta-verifiche-parte-a.md#test111-c535409d34), [test222.md](wiki/reference/raccolta-verifiche-parte-a.md#test222-f757fbf681), [test2025-08-28.md](./test2025-08-28.md) _(target mancante, verificato 2026-10-14)_ — file senza contenuto strutturato riconoscibile dal nome, verosimilmente scratchpad.

### Nomi file corrotti/mangled ricondotti al cluster corretto

Durante l'audit sono stati individuati alcuni file con nome chiaramente corrotto (probabile bug di uno script di rinomina/dedup passato: lettere mancanti). Sono stati inclusi come varianti storiche nei cluster sopra invece che lasciati come voci a se stanti:

- `filament-resourcelines.md` -> variante di `filament-resource-guidelines.md`
- `modulelines.md` -> variante di `module-guidelines.md`
- `registerisabled-implementation.md` -> variante di `register-disabled-implementation.md`
- `metodiuplicati-analisi.md` -> variante di `metodi-duplicati-analisi.md`
- `homepagei-comuni.md` -> variante di `homepage-errori-comuni.md`
- `iconesign.md` -> variante di `icon-design.md`
- `webesign.md` -> variante di `web-design-rules.md`
- `siti-ispirazioni-webesign.md` -> variante di `siti-ispirazioni-web-design.md`
- `gits-resolution-impact.md` -> variante di `git-conflicts-resolution-impact.md`
- `phpstanes.md` -> variante di `phpstan.md`
- `footer-ui-ux-correction-sumy.md` / `footer-ui-ux-correction-sumy-.md` -> variante di `footer-ui-ux-correction.md` (documento base non presente separatamente)


## Manutenzione di questo indice

- Story BMAD collegata: [stories/0002-docs-index-audit.story.md](bmad/stories/0002-docs-index-audit.story.md).
- Questo indice copre tutti i file `.md` sotto `docs/` (radice + sottocartelle) al 2026-09-03: 570 file in radice, ~596 nelle sottocartelle, totale 1166.
- Non sono stati creati, rinominati o cancellati file `.md` esistenti in questo audit.
- Prossimo passo suggerito (non eseguito qui): valutare con l'owner del modulo la cancellazione/consolidamento reale dei cluster in "Storico / da consolidare" e delle cartelle-archivio.
- [Contenuti JSON: unicita' dello slug](wiki/reference/raccolta-funzionalita-parte-a.md#json-content-slug-uniqueness-c88e23f91a): collisioni, override tenant, nome canonico `tests.<slug>.json` (2026-10-13).
