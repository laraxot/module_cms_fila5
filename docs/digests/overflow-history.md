---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 11 file oltre target 100.

### `TESTING_BUSINESS_BEHAVIOR_UPDATE_SUMMARY.md` — Documento unificato


# Documento unificato

Questo file era un duplicato esatto che differiva solo per maiuscole/minuscole, in violazione della regola no-case-only-variations. Il contenuto canonico si trova in [testing_business_behavior_update_summary.md](raw/root-import/testing-business-behavior-update-summary.md).

### `actions/view/get-cms-view-action.md` — GetCmsViewAction Action


# GetCmsViewAction Action

## Obiettivo

L'azione `GetCmsViewAction` è stata introdotta nel modulo Cms per fornire un meccanismo robusto e PHPStan-compliant per la risoluzione dei nomi delle viste. La sua funzione principale è quella di incapsulare la logica di verifica dell'esistenza di una vista e di garantire che il nome della vista restituito sia riconosciuto da PHPStan come un `view-string`. Questo approccio rispetta i principi della metodologia "Super Mucca" centralizzando la logica di risoluzione delle viste e garantendo la type safety.

## Gerarchia di Ereditarietà

L'azione estende `Spatie\QueueableAction\QueueableAction`, seguendo il pattern delle azioni queueable.

## Implementazione

L'azione `GetCmsViewAction` prende un nome di vista come input, verifica la sua esistenza tram

### `best-practices/conventions/namespaces.md` — Convenzioni Namespace


# Convenzioni Namespace

## Struttura Base
Nonostante i file possano trovarsi nella cartella `app/`, il namespace base per tutti i moduli è:
```php
Modules\<NomeModulo>\
```

### Esempio Corretto
File in: `laravel/Modules/Cms/app/Filament/Resources/SectionResource.php`
```php
namespace Modules\Cms\Filament\Resources;
```

### Esempio Errato ❌
```php
namespace Modules\Cms\App\Filament\Resources;
```


### `best-practices/conventions/path-naming.md` — Convenzioni dei Percorsi nei Moduli


# Convenzioni dei Percorsi nei Moduli

## Case Sensitivity nei Percorsi

### Regola Fondamentale
In Laravel e nei moduli, alcune directory DEVONO essere in lowercase:
- `app/`
- `resources/`
- `config/`
- `database/`
- `routes/`
- `tests/`

### Errori Comuni
```
❌ /Modules/Cms/Resources/views/  (ERRATO)
✅ /Modules/Cms/resources/views/  (CORRETTO)

❌ /Modules/Cms/Config/          (ERRATO)

### `best-practices/filament-components.md` — Best Practices per l'Utilizzo dei Componenti Filament


# Best Practices per l'Utilizzo dei Componenti Filament

## Principio Fondamentale

Utilizziamo Filament come starterkit sia per il backend che per il frontend. È fondamentale mantenere la coerenza utilizzando i componenti Filament invece di creare componenti personalizzati quando possibile.

## Componenti da Utilizzare

### 1. Links e Buttons

❌ **ERRATO**:
```blade
<!-- Non usare componenti custom -->
<x-one::link href="/example">
    Link Example
</x-one::link>

<!-- Non usare x-filament::link (non esiste) -->
<x-filament::link href="/example">

### `best-practices/namespace-conventions.md` — Convenzioni dei Namespace


# Convenzioni dei Namespace

## Struttura Base dei Namespace

La struttura corretta dei namespace nel progetto segue questo pattern:

```php
Modules\{ModuleName}\{Tipo}
```

### Esempi Corretti

✅ **CORRETTO**:
```php
namespace Modules\UI\Components\Layout;
namespace Modules\UI\ViewModels;
namespace Modules\UI\Services;
```


### `best-practices/theme-reusability.md` — Best Practices per la Riusabilità dei Temi


# Best Practices per la Riusabilità dei Temi

## Errori Comuni da Evitare

### 1. Hard-coding dei Nomi delle Applicazioni

❌ **ERRATO**:
```blade
<span class="self-center text-2xl font-semibold">il progetto</span>
```

✅ **CORRETTO**:
```blade
<span class="self-center text-2xl font-semibold">{{ config('app.name') }}</span>
```

### 2. Riferimenti Diretti al Business Logic

❌ **ERRATO**:

### `cms-theme-template-runtime-architecture.md` — CMS Theme Template Runtime Architecture


# CMS Theme Template Runtime Architecture

## Scope

This document describes the **actual runtime path** used today by LaravelPizza for frontoffice page rendering (Folio + Theme + CMS JSON blocks), based on source inspection.

Reference date: 2026-03-02.

## Runtime Pipeline (Request -> HTML)

1. Request enters Laravel and is matched by **Folio** pages.
2. `Modules\Cms\Providers\FolioVoltServiceProvider` registers Folio paths:
   - `Themes/{xra.pub_theme}/resources/views/pages` (theme pages)
   - `Modules/*/resources/views/pages` (module pages)
   - Per ogni locale supportato: `Folio::path($theme_path)->uri($locale)`
3. Theme Folio page files (Volt) call `<x-layouts.app>` and `<x-page ...>`.
4. `<x-page>` resolves to `Modules\Cms\View\Components\Page`.
5. `Page` component loads blocks usi

### `json-content-system-architecture.md` — JSON Content System Architecture - CMS Module


# JSON Content System Architecture - CMS Module

## Data: [DATE]
## Metodologia: Super Mucca - La Litigata Interna
## File: `Modules/Cms/app/View/Components/Section.php` e `config/local/laravelpizza/database/content/`

---

title: "json content system architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "json content system architecture"
issues: []
discussions: []
## 🧠 La Litigata Interna

### Contesto

### `serializable-closure-error-resolution.md` — Storico unito da `serializable-closure-error-resolution.md`


See canonical documentation: ../../../Themes/docs/shared-components/serializable-closure-error-resolution.md


## Storico unito da `serializable-closure-error-resolution.md`

### Serializable Closure Error Resolution - Complete Guide

> 
> **Error Type**: Laravel Serializable Closure TypeError  
> **Severity**: Critical (blocks page access)  
> **Status**: RESOLVED ✅

## 🚨 Error Description

```
Cannot access offset of type Laravel\SerializableClosure\Serializers\Native in isset or empty
```

### Stack Trace Key Points

### `themes/vite-errors-gestione-errori.md` — Gestione Errori Vite nei Temi


# Gestione Errori Vite nei Temi

## Perché
I temi sono una componente fondamentale del modulo CMS e la loro corretta compilazione attraverso Vite è essenziale per il funzionamento dell'interfaccia utente. Gli errori di compilazione Vite possono bloccare la visualizzazione del tema e devono essere gestiti in modo sistematico.

## Errore Comune: Manifest non trovato

### Descrizione dell'Errore
```
Illuminate\Foundation\ViteException
Unable to locate file in Vite manifest: resources/css/app.css
```

Questo errore si verifica quando il sistema non trova il manifest Vite necessario per la corretta distribuzione degli asset del tema.

### Impatto
- Blocco del rendering del tema
- Mancata visualizzazione degli stili CSS
- Possibile compromissione dell'esperienza utente
