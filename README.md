---
<<<<<<< HEAD
id: module-cms-readme
title: "CMS — Content Management e Pagine Componibili"
type: module-readme
category: module-documentation
module: Cms
status: active
tags: [cms, cms, pages, builder, folio, content]
created: 2026-09-14
updated: 2026-09-14
qmd: "cms pages builder blocks folio content localization module documentation"
issues:
  - "https://github.com/laraxot/module_cms_fila5/issues/53"
discussions:
  - "https://github.com/laraxot/module_cms_fila5/discussions/54"
related:
  - "./docs/"
sources: []
---

# 🧱 CMS

> **Content management e pagine componibili.**

Gestisce pagine, Builder Blocks, localizzazione e rendering Folio/Blade.

## Cosa offre

- **Pagine pubblicabili** – CRUD per contenuti
- **Builder Blocks** – componenti riutilizzabili
- **Contenuti JSON** – dati strutturati
- **Folio e temi** – tematiche e layout

## Confini architetturali

This module publishes contracts usable by other modules. Logic resides in `Actions`; admin UI follows Laraxot/XotBase.

## Integrazione rapida

```bash
cd laravel
php artisan module:list
./vendor/bin/phpstan analyse Modules/Cms
```

See local docs for integration patterns.

## Documentazione

The technical map is in [docs/README.md](./docs/README.md).

- [Story BMAD del modulo](./docs/stories/)
- [Regole del progetto](../../../docs/wiki/)
- [README del progetto](../../README.md)

## Qualità e manutenzione

Maintain `declare(strict_types=1);` in PHP, adhere to project PHPStan config, and update docs when contracts change.

---

**Modulo** `cms` · **Laraxot ecosystem** · **Project-agnostic**
=======
title: "CMS"
type: module-readme
status: active
created: 2026-12-05
updated: 2026-12-05
tags: [cms, pages, builder, folio, content]
---

# CMS

**Content management e pagine componibili per applicazioni Laravel**

[![PHP](https://img.shields.io/badge/PHP-%5E8.4-777BB4.svg)](https://php.net)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20.svg)](https://laravel.com)
[![Filament](https://img.shields.io/badge/Filament-5.x-FFAB00.svg)](https://filamentphp.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](#contribuire)

Modulo Laravel per il **content management**: pagine pubblicabili, blocchi builder riutilizzabili, contenuti JSON strutturati e rendering verso tema e front office.

È un package standalone: l'applicazione ospite decide branding, tema, ruoli e configurazione dei contenuti. Il modulo espone contratti riusabili agli altri moduli; la logica applicativa vive nelle Action (`app/Actions/`).

## Cosa fa

- **Gestione pagine** con CRUD e pubblicazione in pannello Filament
- **Builder Blocks**: componenti riutilizzabili per comporre le pagine
- **Contenuti JSON** strutturati e persistiti in modo efficiente
- **Rendering** tramite Folio e componenti Blade del tema ospite
- **Supporto multi-lingua** dei contenuti
- Sanificazione HTML dei contenuti (`ezyang/htmlpurifier`, `laravel/head`)

## Documentazione

| Risorsa | Link |
|---|---|
| Mappa operativa | [docs/00-INDEX.md](docs/00-INDEX.md) |
| Panoramica del modulo | [docs/README.md](docs/README.md) |
| Decisioni architetturali (ADR) | [docs/adr/](docs/adr/) |
| Contratti | [docs/contracts/](docs/contracts/) |
| Changelog | [CHANGELOG.md](CHANGELOG.md) |
| Leggi del repository | [.github/README.md](.github/README.md) |

## Sviluppo

- Branch di lavoro: `dev` (mai creare branch aggiuntivi)
- Stack: PHP ^8.1, Laravel 13, Filament 5
- PHPStan con la configurazione dell'applicazione ospite; i test girano nel contesto Laravel host
- Documentazione in `docs/`: massimo 100 file `.md`, nomi in kebab-case senza date nel filename

## Contribuire

1. Apri una issue su [GitHub](https://github.com/laraxot/module_cms_fila5/issues) per proporre modifiche
2. Commit con [Conventional Commits](https://www.conventionalcommits.org/) citando l'issue: `docs(readme): ... (#N)`
3. I test vengono eseguiti nell'applicazione Laravel ospite
4. Le decisioni architetturali vanno registrate in `docs/adr/`; i contratti in `docs/contracts/`

---

**Modulo** `cms` · **Laraxot ecosystem** · MIT
>>>>>>> laraxot/dev
