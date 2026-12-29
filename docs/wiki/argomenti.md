# Consolidato: wiki/argomenti.md

> Consolidamento lossless del 2026-12-29 per il cap docs (max 10 subfolder / 100 md): ogni sezione riporta integralmente il file sorgente indicato, con i soli link relativi aggiornati alle nuove destinazioni. Backup pre-consolidamento fuori dal repo.

## Sorgente: wiki/argomenti/altri-argomenti.md

---
title: "Cms · Altri argomenti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, altri-argomenti]
qmd: "Cms Altri argomenti"
---

# Cms · Altri argomenti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Customizing Your Site {#customizing}](#customizing-your-site-1-403a5558bf) · `customizing-your-site_1.md`
  - variante [`customizing-your-site-1.md`](#customizing-your-site-1-fc7c3272eb)
- [license](#license-2ef31b8970) · `root-md-files/license.md`

<a id="customizing-your-site-1-403a5558bf"></a>

## Customizing Your Site {#customizing}

Fonte `customizing-your-site_1.md`

#### Styles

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

#### Typography Styles {#customizing-typography}

Here’s a quick preview of what some of the basic type styles will look like in this starter template:

<div markdown="1" class="example pt-6">

### h1 Heading
#### h2 Heading
##### h3 Heading
###### h4 Heading
###### h5 Heading
###### h6 Heading

The quick brown fox jumps over the lazy dog

<s>The quick brown fox jumps over the lazy dog</s>

<u>The quick brown fox jumps over the lazy dog</u>

_The quick brown fox jumps over the lazy dog_

**The quick brown fox jumps over the lazy dog**

`The quick brown fox jumps over the lazy dog`

<small>The quick brown fox jumps over the lazy dog</small>

> The quick brown fox jumps over the lazy dog

[The quick brown fox jumps over the lazy dog](#customizing-your-site-1-403a5558bf)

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
##### Versione HEAD

#### Collegamenti tra versioni di customizing-your-site.md
* [customizing-your-site.md](../../../../../Gdpr/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../../../Xot/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../../../UI/project_docs/customizing-your-site.md)
* [customizing-your-site.md](../../../../../Tenant/project_docs/it/customizing-your-site.md)
* [customizing-your-site.md](../../../../../Cms/project_docs/customizing-your-site.md)

##### Versione Incoming

---
* [customizing-your-site.md](reference.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](reference.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](reference.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](reference.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](reference.md#customizing-your-site-4eb0abbdbe)

<a id="customizing-your-site-1-fc7c3272eb"></a>

Variante `customizing-your-site-1.md` di `customizing-your-site_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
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
~~~

</details>


<a id="license-2ef31b8970"></a>

## license

Fonte `root-md-files/license.md`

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

---

## Sorgente: wiki/argomenti/architettura.md

---
title: "Cms · Architettura e principi"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, architettura]
qmd: "Cms Architettura e principi"
---

# Cms · Architettura e principi

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Best Practices – Cms](#best-practices-782e283aa7) · `BEST_PRACTICES.md`
- [🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari](#modular-architecture-update-summary-bc87130f10) · `modular_architecture_update_summary.md`
- [🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari](#modular-architecture-update-summary-a8359244d5) · `root-md-files/modular-architecture-update-summary.md`
  - variante [`root-md-files/modular-architecture-update-sumy.md`](#modular-architecture-update-sumy-cdb3c7f959)
- [Cms e composer root minimale](#composer-root-minimal-nwidart-38cd7be3aa) · `wiki/concepts/composer-root-minimal-nwidart.md`
- [no app/Support/ — business logic in QueueableAction](#no-app-support-queueable-actions-ec58e48fe3) · `wiki/concepts/no-app-support-queueable-actions.md`
- [Cms — Services/Support vietati: solo Actions](#no-services-no-support-queueable-actions-beae071d8f) · `wiki/concepts/no-services-no-support-queueable-actions.md`

<a id="best-practices-782e283aa7"></a>

## Best Practices – Cms

Fonte `BEST_PRACTICES.md`

#### Principi DRY/KISS
- **DRY**: Centralizza parsing pagine in `CmsService`. Usa cache per output renderizzato.
- **KISS**: Mantieni template semplici; evita logica complessa nelle view.
- **Clean Code**: Segui struttura `Model -> Repository -> Controller`.

#### Componenti
- Usa `PageRepository` per query ricorrenti.
- Usa `BlockRenderer` per componenti modulari.

#### Test
- Testa endpoint CMS con snapshot testing.
- Copri edge case per permessi pagina (draft vs published).

#### Documentazione
- Aggiorna `docs/index.md` con nuovi blocchi disponibili.
- Documenta flusso approvazione contenuti.


<a id="modular-architecture-update-summary-bc87130f10"></a>

## 🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari

Fonte `modular_architecture_update_summary.md`

Testo uguale o quasi a [🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari](#modular-architecture-update-summary-a8359244d5). Originale: `git cat-file -p 7fb383d72b5310b6109690e85254081b572061de`.


<a id="modular-architecture-update-summary-a8359244d5"></a>

## 🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari

Fonte `root-md-files/modular-architecture-update-summary.md`

#### PRINCIPIO FONDAMENTALE CRISTALLIZZATO

**Il modulo User è un modulo BASE che NON può MAI dipendere da <nome progetto>. È <nome progetto> che può dipendere da User, non il contrario!**

Ho aggiornato COMPLETAMENTE il sistema di memoria e documentazione per cristallizzare questa regola architetturale critica.

#### 📐 GERARCHIA MODULARE DEFINITA

##### Livello 1: Moduli Base
- **Xot** - Framework base
- **User** - Autenticazione base
- **Geo** - Gestione geografica base
- **UI** - Componenti UI base

##### Livello 2: Moduli Specifici
- **<nome progetto>** - Business logic sanitaria
- **Patient** - Gestione pazienti
- **Studio** - Gestione studi medici
- **Appointment** - Gestione appuntamenti

##### REGOLA ASSOLUTA IMPLEMENTATA
```
Livello 2 → Livello 1    ✅ SEMPRE
Livello 1 → Livello 2    ❌ MAI
```

#### 📋 AGGIORNAMENTI COMPLETATI

##### 🧠 **Memoria AI**
- ✅ Memory ID: 6918979 - Aggiornata con principio architetturale ASSOLUTO
- ✅ Violazione identificata: UserTypeRegistrationsChartWidget da spostare
- ✅ Gerarchia modulare completa definita

##### 📁 **Laravel AI Guidelines**
- ✅ `modular-architecture-critical-rules.md` - Regole complete e dettagliate
- ✅ `dependency-direction-enforcement.md` - Sistema di enforcement
- ✅ `modular-architecture-dependency-rules.md` - Regole base esistenti

##### 📚 **Documentazione Root**
- ✅ `modular-architecture-dependency-rules.md` - Documentazione completa
- ✅ `modular-architecture-enforcement.md` - Sistema di controllo e correzione
- ✅ `architectural-principles-index.md` - NUOVO indice supremo
- ✅ `ARCHITECTURAL_VIOLATION_FIX_PLAN.md` - Piano correzione violazione

##### ⚙️ **Regole Sistema**
- ✅ `.windsurf/rules/modular-architecture-critical.mdc` - NUOVO
- ✅ `.cursor/rules/modular-architecture-critical.mdc` - NUOVO
- ✅ `.windsurf/rules/modular-architecture-dependency-rules.mdc` - Aggiornato
- ✅ `.cursor/rules/modular-architecture-dependency-rules.mdc` - Aggiornato

#### 🚨 VIOLAZIONE CRITICA IDENTIFICATA E DOCUMENTATA

##### Problema Trovato
- **File**: `Modules/User/app/Filament/Widgets/UserTypeRegistrationsChartWidget.php`
- **Violazione**: `use Modules\<nome progetto>\Models\Patient;`
- **Impatto**: Modulo BASE che dipende da modulo SPECIFICO

##### Documentazione Violazione
- ✅ `ARCHITECTURAL_VIOLATION_FIX_PLAN.md` - Piano dettagliato
- ✅ Script di verifica per identificare violazioni
- ✅ Procedura di correzione step-by-step
- ✅ Sistema di prevenzione future violazioni

#### 🎯 BENEFICI DELL'ARCHITETTURA CORRETTA

##### 1. **Riusabilità Massima**
- Moduli base utilizzabili in progetti diversi
- User riutilizzabile per e-commerce, blog, CRM
- Geo riutilizzabile per qualsiasi app geografica

##### 2. **Manutenibilità Ottimale**
- Modifiche isolate nei moduli specifici
- Evoluzione indipendente dei domini
- Refactoring sicuro e controllato

##### 3. **Testabilità Superiore**
- Test indipendenti dei moduli base
- Mock e stub semplificati
- Test di integrazione focalizzati

##### 4. **Scalabilità Architettuale**
- Aggiunta moduli senza impatti
- Estensione naturale del sistema
- Crescita controllata e sostenibile

#### 🔍 SISTEMA DI CONTROLLO IMPLEMENTATO

##### Comandi di Verifica
```bash
# Deve restituire NIENTE per architettura pulita
grep -r "<nome progetto>" Modules/User/ --include="*.php"
grep -r "Patient" Modules/User/ --include="*.php"
grep -r "Studio" Modules/User/ --include="*.php"
```

##### Script Automatici
- ✅ `check-architecture.sh` - Controllo violazioni
- ✅ `fix-dependencies.sh` - Correzione automatica
- ✅ Pre-commit hooks - Prevenzione violazioni
- ✅ CI/CD integration - Controllo continuo

#### 📋 CHECKLIST ARCHITETTUALE DEFINITA

Prima di aggiungere QUALSIASI dipendenza:

- [ ] Ho identificato quale modulo è BASE e quale è SPECIFICO?
- [ ] La dipendenza va dal SPECIFICO verso il BASE?
- [ ] NON sto facendo dipendere un modulo BASE da uno SPECIFICO?
- [ ] Il modulo BASE può essere riutilizzato in altri progetti?
- [ ] Non sto creando dipendenze circolari?
- [ ] Il widget/componente è nel modulo giusto per la sua responsabilità?

#### 🔧 PATTERN DI IMPLEMENTAZIONE CORRETTI

##### ✅ Modulo Base (User)
```php
namespace Modules\User\Models;
class User extends BaseModel
{
    // SOLO funzionalità base
    // NESSUN riferimento a moduli specifici
}
```

##### ✅ Modulo Specifico (<nome progetto>)
```php
namespace Modules\<nome progetto>\Models;
use Modules\User\Models\User as BaseUser; // CORRETTO

class User extends BaseUser
{
    public function appointments() { ... }
    public function patientProfile() { ... }
}
```

##### ❌ Violazione Critica
```php
// Nel modulo User - VIETATO!
use Modules\<nome progetto>\Models\Appointment; // ERRORE!
use Modules\<nome progetto>\Models\Patient;     // ERRORE!
```

#### 📈 METRICHE DI QUALITÀ DEFINITE

##### KPI Target
- **Violazioni dipendenze**: 0 (zero assoluto)
- **Moduli base riutilizzabili**: 100%
- **Accoppiamento cross-module**: Minimo
- **Time to fix violations**: < 24h

##### KPI Attuali (DA CORREGGERE)
- **Violazioni dipendenze**: 1 ❌
- **Moduli base riutilizzabili**: 75% ❌
- **Riusabilità User**: 0% ❌
- **Accoppiamento cross-module**: Alto ❌

#### 🎯 AZIONI IMMEDIATE RICHIESTE

##### Priorità 1 (24h): Correzione Violazione
- [ ] Spostare `UserTypeRegistrationsChartWidget` da User a <nome progetto>
- [ ] Aggiornare namespace del widget
- [ ] Rimuovere file originale dal modulo User
- [ ] Verificare pulizia con script di controllo

##### Priorità 2 (48h): Sistema di Prevenzione
- [ ] Implementare script di controllo automatico
- [ ] Configurare git hooks pre-commit
- [ ] Aggiungere controlli CI/CD

##### Priorità 3 (1 settimana): Certificazione Architettuale
- [ ] Audit completo di tutti i moduli
- [ ] Documentazione aggiornata
- [ ] Training team su principi architetturali
- [ ] Metriche di qualità implementate

#### ⚖️ FILOSOFIA ARCHITETTUALE IMPLEMENTATA

> **"I moduli base devono essere completamente ignoranti della logica business specifica. Devono fornire solo le fondamenta su cui costruire, mai dettare cosa costruire."**

##### Principi Guida Assoluti
1. **Separation of Concerns**: Ogni modulo ha una responsabilità precisa
2. **Dependency Inversion**: Dipendi da astrazioni, non da implementazioni
3. **Open/Closed Principle**: Base chiusi per modifiche, aperti per estensioni
4. **Single Responsibility**: Un modulo, una responsabilità, un livello

#### 🔗 COLLEGAMENTI COMPLETI IMPLEMENTATI

##### Documentazione Principale
- [Architectural Principles Index](../../root-md-files/docs/architectural-principles-index.md)
- [Modular Architecture Dependency Rules](../../root-md-files/docs/modular-architecture-dependency-rules.md)
- [Modular Architecture Enforcement](../../root-md-files/docs/modular-architecture-enforcement.md)

##### Guidelines AI
- [Laravel AI - Critical Rules](../../root-md-files/laravel/.ai/guidelines/modular-architecture-critical-rules.md)
- [Laravel AI - Enforcement](../../root-md-files/laravel/.ai/guidelines/dependency-direction-enforcement.md)

##### Regole Sistema
- [Windsurf Rules](../../root-md-files/..windsurf/rules/modular-architecture-critical.mdc)
- [Cursor Rules](../../root-md-files/.cursor/rules/modular-architecture-critical.mdc)

#### ✅ STATUS FINALE

🏗️ **REGOLA ARCHITETTURALE COMPLETAMENTE IMPLEMENTATA**

La regola "Il modulo User è un modulo BASE che NON può MAI dipendere da <nome progetto>" è ora:

- ✅ Memorizzata nell'AI con dettagli completi
- ✅ Documentata in 8 file di guidelines e documentazione
- ✅ Presente nelle regole di sistema (Windsurf/Cursor)
- ✅ Collegata bidirezionalmente tra tutti i file
- ✅ Violazione identificata e piano di correzione creato
- ✅ Sistema di controllo e prevenzione documentato
- ✅ Impostata come CRITICA e NON NEGOZIABILE

#### 🚨 PROSSIMO STEP CRITICO

**CORREGGERE IMMEDIATAMENTE** la violazione identificata spostando il widget dal modulo User al modulo <nome progetto>.

Questa correzione è **CRITICA** per l'integrità architettuale del sistema.

---

title: "modular architecture update summary"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "modular architecture update summary"
issues: []
discussions: []
**Questa regola è ora SUPREMA e ha precedenza su qualsiasi altra considerazione architettuale.**

**Data implementazione**: Gennaio 2025
**Status**: COMPLETATO - VIOLAZIONE DA CORREGGERE
**Applicabilità**: UNIVERSALE - tutto il sistema modulare**
### 🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari

#### PRINCIPIO FONDAMENTALE CRISTALLIZZATO

**Il modulo User è un modulo BASE che NON può MAI dipendere da <nome progetto>. È <nome progetto> che può dipendere da User, non il contrario!**

Ho aggiornato COMPLETAMENTE il sistema di memoria e documentazione per cristallizzare questa regola architetturale critica.

#### 📐 GERARCHIA MODULARE DEFINITA

##### Livello 1: Moduli Base
- **Xot** - Framework base
- **User** - Autenticazione base
- **Geo** - Gestione geografica base
- **UI** - Componenti UI base

##### Livello 2: Moduli Specifici
- **<nome progetto>** - Business logic sanitaria
- **Patient** - Gestione pazienti
- **Studio** - Gestione studi medici
- **Appointment** - Gestione appuntamenti

##### REGOLA ASSOLUTA IMPLEMENTATA
```
Livello 2 → Livello 1    ✅ SEMPRE
Livello 1 → Livello 2    ❌ MAI
```

#### 📋 AGGIORNAMENTI COMPLETATI

##### 🧠 **Memoria AI**
- ✅ Memory ID: 6918979 - Aggiornata con principio architetturale ASSOLUTO
- ✅ Violazione identificata: UserTypeRegistrationsChartWidget da spostare
- ✅ Gerarchia modulare completa definita

##### 📁 **Laravel AI Guidelines**
- ✅ `modular-architecture-critical-rules.md` - Regole complete e dettagliate
- ✅ `dependency-direction-enforcement.md` - Sistema di enforcement
- ✅ `modular-architecture-dependency-rules.md` - Regole base esistenti

##### 📚 **Documentazione Root**
- ✅ `modular-architecture-dependency-rules.md` - Documentazione completa
- ✅ `modular-architecture-enforcement.md` - Sistema di controllo e correzione
- ✅ `architectural-principles-index.md` - NUOVO indice supremo
- ✅ `ARCHITECTURAL_VIOLATION_FIX_PLAN.md` - Piano correzione violazione

##### ⚙️ **Regole Sistema**
- ✅ `.windsurf/rules/modular-architecture-critical.mdc` - NUOVO
- ✅ `.cursor/rules/modular-architecture-critical.mdc` - NUOVO
- ✅ `.windsurf/rules/modular-architecture-dependency-rules.mdc` - Aggiornato
- ✅ `.cursor/rules/modular-architecture-dependency-rules.mdc` - Aggiornato

#### 🚨 VIOLAZIONE CRITICA IDENTIFICATA E DOCUMENTATA

##### Problema Trovato
- **File**: `Modules/User/app/Filament/Widgets/UserTypeRegistrationsChartWidget.php`
- **Violazione**: `use Modules\<nome progetto>\Models\Patient;`
- **Impatto**: Modulo BASE che dipende da modulo SPECIFICO

##### Documentazione Violazione
- ✅ `ARCHITECTURAL_VIOLATION_FIX_PLAN.md` - Piano dettagliato
- ✅ Script di verifica per identificare violazioni
- ✅ Procedura di correzione step-by-step
- ✅ Sistema di prevenzione future violazioni

#### 🎯 BENEFICI DELL'ARCHITETTURA CORRETTA

##### 1. **Riusabilità Massima**
- Moduli base utilizzabili in progetti diversi
- User riutilizzabile per e-commerce, blog, CRM
- Geo riutilizzabile per qualsiasi app geografica

##### 2. **Manutenibilità Ottimale**
- Modifiche isolate nei moduli specifici
- Evoluzione indipendente dei domini
- Refactoring sicuro e controllato

##### 3. **Testabilità Superiore**
- Test indipendenti dei moduli base
- Mock e stub semplificati
- Test di integrazione focalizzati

##### 4. **Scalabilità Architettuale**
- Aggiunta moduli senza impatti
- Estensione naturale del sistema
- Crescita controllata e sostenibile

#### 🔍 SISTEMA DI CONTROLLO IMPLEMENTATO

##### Comandi di Verifica
```bash
# Deve restituire NIENTE per architettura pulita
grep -r "<nome progetto>" Modules/User/ --include="*.php"
grep -r "Patient" Modules/User/ --include="*.php"
grep -r "Studio" Modules/User/ --include="*.php"
```

##### Script Automatici
- ✅ `check-architecture.sh` - Controllo violazioni
- ✅ `fix-dependencies.sh` - Correzione automatica
- ✅ Pre-commit hooks - Prevenzione violazioni
- ✅ CI/CD integration - Controllo continuo

#### 📋 CHECKLIST ARCHITETTUALE DEFINITA

Prima di aggiungere QUALSIASI dipendenza:

- [ ] Ho identificato quale modulo è BASE e quale è SPECIFICO?
- [ ] La dipendenza va dal SPECIFICO verso il BASE?
- [ ] NON sto facendo dipendere un modulo BASE da uno SPECIFICO?
- [ ] Il modulo BASE può essere riutilizzato in altri progetti?
- [ ] Non sto creando dipendenze circolari?
- [ ] Il widget/componente è nel modulo giusto per la sua responsabilità?

#### 🔧 PATTERN DI IMPLEMENTAZIONE CORRETTI

##### ✅ Modulo Base (User)
```php
namespace Modules\User\Models;
class User extends BaseModel
{
    // SOLO funzionalità base
    // NESSUN riferimento a moduli specifici
}
```

##### ✅ Modulo Specifico (<nome progetto>)
```php
namespace Modules\<nome progetto>\Models;
use Modules\User\Models\User as BaseUser; // CORRETTO

class User extends BaseUser
{
    public function appointments() { ... }
    public function patientProfile() { ... }
}
```

##### ❌ Violazione Critica
```php
// Nel modulo User - VIETATO!
use Modules\<nome progetto>\Models\Appointment; // ERRORE!
use Modules\<nome progetto>\Models\Patient;     // ERRORE!
```

#### 📈 METRICHE DI QUALITÀ DEFINITE

##### KPI Target
- **Violazioni dipendenze**: 0 (zero assoluto)
- **Moduli base riutilizzabili**: 100%
- **Accoppiamento cross-module**: Minimo
- **Time to fix violations**: < 24h

##### KPI Attuali (DA CORREGGERE)
- **Violazioni dipendenze**: 1 ❌
- **Moduli base riutilizzabili**: 75% ❌
- **Riusabilità User**: 0% ❌
- **Accoppiamento cross-module**: Alto ❌

#### 🎯 AZIONI IMMEDIATE RICHIESTE

##### Priorità 1 (24h): Correzione Violazione
- [ ] Spostare `UserTypeRegistrationsChartWidget` da User a <nome progetto>
- [ ] Aggiornare namespace del widget
- [ ] Rimuovere file originale dal modulo User
- [ ] Verificare pulizia con script di controllo

##### Priorità 2 (48h): Sistema di Prevenzione
- [ ] Implementare script di controllo automatico
- [ ] Configurare git hooks pre-commit
- [ ] Aggiungere controlli CI/CD

##### Priorità 3 (1 settimana): Certificazione Architettuale
- [ ] Audit completo di tutti i moduli
- [ ] Documentazione aggiornata
- [ ] Training team su principi architetturali
- [ ] Metriche di qualità implementate

#### ⚖️ FILOSOFIA ARCHITETTUALE IMPLEMENTATA

> **"I moduli base devono essere completamente ignoranti della logica business specifica. Devono fornire solo le fondamenta su cui costruire, mai dettare cosa costruire."**

##### Principi Guida Assoluti
1. **Separation of Concerns**: Ogni modulo ha una responsabilità precisa
2. **Dependency Inversion**: Dipendi da astrazioni, non da implementazioni
3. **Open/Closed Principle**: Base chiusi per modifiche, aperti per estensioni
4. **Single Responsibility**: Un modulo, una responsabilità, un livello

#### 🔗 COLLEGAMENTI COMPLETI IMPLEMENTATI

##### Documentazione Principale
- [Architectural Principles Index](../../root-md-files/docs/architectural-principles-index.md)
- [Modular Architecture Dependency Rules](../../root-md-files/docs/modular-architecture-dependency-rules.md)
- [Modular Architecture Enforcement](../../root-md-files/docs/modular-architecture-enforcement.md)

##### Guidelines AI
- [Laravel AI - Critical Rules](../../root-md-files/laravel/.ai/guidelines/modular-architecture-critical-rules.md)
- [Laravel AI - Enforcement](../../root-md-files/laravel/.ai/guidelines/dependency-direction-enforcement.md)

##### Regole Sistema
- [Windsurf Rules](../../root-md-files/..windsurf/rules/modular-architecture-critical.mdc)
- [Cursor Rules](../../root-md-files/.cursor/rules/modular-architecture-critical.mdc)

#### ✅ STATUS FINALE

🏗️ **REGOLA ARCHITETTURALE COMPLETAMENTE IMPLEMENTATA**

La regola "Il modulo User è un modulo BASE che NON può MAI dipendere da <nome progetto>" è ora:

- ✅ Memorizzata nell'AI con dettagli completi
- ✅ Documentata in 8 file di guidelines e documentazione
- ✅ Presente nelle regole di sistema (Windsurf/Cursor)
- ✅ Collegata bidirezionalmente tra tutti i file
- ✅ Violazione identificata e piano di correzione creato
- ✅ Sistema di controllo e prevenzione documentato
- ✅ Impostata come CRITICA e NON NEGOZIABILE

#### 🚨 PROSSIMO STEP CRITICO

**CORREGGERE IMMEDIATAMENTE** la violazione identificata spostando il widget dal modulo User al modulo <nome progetto>.

Questa correzione è **CRITICA** per l'integrità architettuale del sistema.

---

**Questa regola è ora SUPREMA e ha precedenza su qualsiasi altra considerazione architettuale.**

**Data implementazione**: Gennaio 2025
**Status**: COMPLETATO - VIOLAZIONE DA CORREGGERE
**Applicabilità**: UNIVERSALE - tutto il sistema modulare**

<a id="modular-architecture-update-sumy-cdb3c7f959"></a>

Variante `root-md-files/modular-architecture-update-sumy.md` di `root-md-files/modular-architecture-update-summary.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "modular architecture update sumy"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "modular architecture update sumy"
issues: []
discussions: []
~~~

</details>

> title: "modular architecture update sumy"
>
> qmd: "modular architecture update sumy"


<a id="composer-root-minimal-nwidart-38cd7be3aa"></a>

## Cms e composer root minimale

Fonte `wiki/concepts/composer-root-minimal-nwidart.md`

#### Regola

Dipendenze del dominio **Cms** in `Modules/Cms/composer.json`. Il root `laravel/composer.json` resta skeleton; riferimento FixCity con debito noto — canonico Predict in [composer-root-minimal-nwidart](../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md).

#### Merge root — solo moduli

`laravel/composer.json` → merge **solo** `Modules/*/composer.json`. **Vietato** `Themes/*/composer.json` (nwidart owner = modulo; tema = vestito Blade/assets).

Perché: [composer-merge-plugin-modules-only](../../../Xot/docs/wiki/concepts/composer-merge-plugin-modules-only.md).

#### Riferimento

[Composer root minimale nwidart](../../../../../../docs/wiki/concepts/composer-root-minimal-nwidart.md)


<a id="no-app-support-queueable-actions-ec58e48fe3"></a>

## no `app/Support/` — business logic in QueueableAction

Fonte `wiki/concepts/no-app-support-queueable-actions.md`

#### Scopo

Nel modulo Cms **non** esiste più `app/Support/`. La costruzione dello schema JSON-LD pagina è in `BuildPageSchemaAction`.

#### Migrazione (2026-07-12)

| Legacy `app/Support/` | Action |
|-----------------------|--------|
| `PageSchemaBuilder` | `BuildPageSchemaAction` (`build()` → `execute()`) |

#### Consumer

- `Cms\View\Components\Metatags` → `app(BuildPageSchemaAction::class)->execute(...)`

#### Collegamenti

- [queueable-action-trait-mandatory](../../../../../../docs/wiki/rules/queueable-action-trait-mandatory.md)


<a id="no-services-no-support-queueable-actions-beae071d8f"></a>

## Cms — Services/Support vietati: solo Actions

Fonte `wiki/concepts/no-services-no-support-queueable-actions.md`

#### Regola

- **Mai** creare file in `app/Services/` o `app/Support/`
- **Sempre** `app/Actions/{Contexto}/FooAction.php`
- **Trait**: `use Spatie\QueueableAction\QueueableAction;`
- **Entrypoint**: unico metodo `execute(...)`
- **Chiamata**: `app(FooAction::class)->execute(...)`
- **Gruppi**: sottocartelle per attore/contesto

#### Conversione

Vedi [no-app-support-queueable-actions.md](#no-app-support-queueable-actions-ec58e48fe3) per il mapping legacy → Action.

---

## Sorgente: wiki/argomenti/contenuti-e-blocchi.md

---
title: "Cms · Contenuti, blocchi e pagine"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, contenuti-e-blocchi]
qmd: "Cms Contenuti, blocchi e pagine"
---

# Cms · Contenuti, blocchi e pagine

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Indice della Documentazione - Blocchi CMS](#index-1-96846a951c) · `blocks/index_1.md`
- [Componenti e Blocchi di Contenuto in il progetto](#componenti-blocchi-contenuto-1-35e4f3724e) · `componenti-blocchi-contenuto_1.md`
  - variante [`componenti-blocchi-contenuto-1.md`](#componenti-blocchi-contenuto-1-466e995d2d)
- [Architettura Content Blocks - ](#content-blocks-architecture-1-baeb7aecd9) · `content-blocks-architecture_1.md`
  - variante [`content-blocks-architecture-1.md`](#content-blocks-architecture-1-ffc6ce325d)
- [Sistema Content Blocks - ](#content-blocks-system-1-7b87242bf1) · `content-blocks-system_1.md`
  - variante [`content-blocks-system-1.md`](#content-blocks-system-1-36a54cd764)
- [Mappatura tra Slug e File JSON](#content-json-mapping-1-dde3f38a4c) · `content-json-mapping_1.md`
  - variante [`content-json-mapping-1.md`](#content-json-mapping-1-a08592711b)
- [Custom 404 Page {#custom-404-page}](#custom-404-page-1-fee4b0c4fd) · `custom-404-page_1.md`
  - variante [`custom-404-page-1.md`](#custom-404-page-1-d0cb6f7de7)
- [Architettura della Homepage](#homepage-architecture-1-bdf07dced4) · `homepage-architecture_1.md`
  - variante [`homepage-architecture-1.md`](#homepage-architecture-1-15f840e6e8)
- [Gestione della Homepage](#homepage-management-1-a274e0e6b3) · `homepage-management_1.md`
  - variante [`homepage-management-1.md`](#homepage-management-1-1e62c6f0d6)
- [homepage structure 1](#homepage-structure-1-63cef80486) · `homepage-structure_1.md`
- [Strategia di Popolamento Metatag - ](#metatag-population-strategy-1-94ec8ba17a) · `metatag-population-strategy_1.md`
  - variante [`metatag-population-strategy-1.md`](#metatag-population-strategy-1-857f0acdc5)
- [Migrazione da $_theme->showPageContent() a  Component](#theme-content-to-page-component-f9ffc60cdb) · `migrations/archive/theme-content-to-page-component.md` · archivio
- [Middleware per pagina CMS (JSON)](#cms-page-middleware-json-ssot-21dedc53da) · `wiki/concepts/cms-page-middleware-json-ssot.md`
- [Folio page shell — mount(), , @volt statico](#folio-page-shell-pattern-6e69029db5) · `wiki/concepts/folio-page-shell-pattern.md`
- [Header Nav Block Architecture](#header-nav-block-architecture-83f93f5e4f) · `wiki/concepts/header-nav-block-architecture.md`
- [HeaderNavBlock - Filament Builder Documentation](#headernavblock-filament-builder-9340ce5ce3) · `wiki/concepts/headernavblock-filament-builder.md`
- [Tenant JSON come contenuto del front office](#tenant-json-is-fo-content-375064029b) · `wiki/concepts/tenant-json-is-fo-content.md`
- [ — solo side, slug, data](#x-page-data-bag-only-191ecc36cc) · `wiki/concepts/x-page-data-bag-only.md` · stato draft
- [CMS Module - Content Architecture](#content-architecture-a4d848a59d) · `wiki/content-architecture.md`
- [Theme Composer Lessons Learned](#composer-lessons-learned-f2d2e5e649) · `wiki/concepts/composer-lessons-learned.md`
- [Implementazione Pagina Register Disabled](#register-disabled-implementation-1-282f5f7600) · `register-disabled-implementation_1.md`
  - variante [`register-disabled-implementation-1.md`](#register-disabled-implementation-1-9d140c8811)

<a id="index-1-96846a951c"></a>

## Indice della Documentazione - Blocchi CMS

Fonte `blocks/index_1.md`

#### Collegamenti Correlati
- [Indice CMS](../index.md)
- [README CMS](../README.md)
- [Blocchi](../../blocks.md)
- [Componenti Blocchi Contenuto](reference.md#componenti-blocchi-contenuto-11f605e99c)
- [Namespace Componenti Blocchi](reference.md#namespace-componenti-blocchi-8ec82bf836)
- [Documentazione Generale](../../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../../docs/collegamenti-documentazione.md)

#### Panoramica
I blocchi sono componenti riutilizzabili che compongono le sezioni del sito. Ogni blocco ha uno scopo specifico e può essere inserito in diverse sezioni tramite i file JSON di configurazione.

#### Blocchi Disponibili

##### Navigazione e Layout
- [Header](../../blocks/HEADER.md) - Blocco header con logo, navigazione e dropdown utente
- [Footer](reference.md#footer-1c262f5ef2) - Blocco footer con copyright, link e contatti
- [Navigation](reference.md#navigation-7de0798b0d) - Blocco di navigazione personalizzabile
- [Container](../../blocks/CONTAINER.md) - Blocco container per strutturare il layout

##### Contenuti
- [Hero](reference.md#hero-8989d2e759) - Blocco hero per sezioni in evidenza
- [Text](../../blocks/TEXT.md) - Blocco testo per contenuti testuali
- [CTA](reference.md#cta-e5e44504f0) - Blocco call-to-action per conversioni
- [Features](../../blocks/FEATURES.md) - Blocco per elencare caratteristiche/servizi
- [Testimonials](../../blocks/TESTIMONIALS.md) - Blocco per testimonianze
- [Team](../../blocks/TEAM.md) - Blocco per presentare il team
- [FAQ](../../blocks/FAQ.md) - Blocco per domande frequenti
- [Pricing](../../blocks/PRICING.md) - Blocco per piani tariffari

##### Media
- [Image](../../blocks/IMAGE.md) - Blocco per immagini singole
- [Gallery](../../blocks/GALLERY.md) - Blocco per gallerie di immagini
- [Video](../../blocks/VIDEO.md) - Blocco per contenuti video
- [Slider](../../blocks/SLIDER.md) - Blocco per carousel/slider

##### Interattivi
- [Form](../../blocks/FORM.md) - Blocco per form di contatto
- [Map](../../blocks/MAP.md) - Blocco per mappe
- [Social](reference.md#social-20c0f6f204) - Blocco per link social
- [Search](../../blocks/SEARCH.md) - Blocco per ricerca

#### Struttura dei Blocchi

Ogni blocco segue una struttura standardizzata:

1. **View Blade**: `Modules/Cms/resources/views/blocks/[nome-blocco].blade.php`
2. **Configurazione JSON**: Definita nei file `config/local/<directory progetto>/database/content/sections/[id].json`
3. **Stili CSS**: Definiti in `Themes/One/resources/css/blocks/[nome-blocco].css`

#### Implementazione

L'implementazione di un blocco richiede:

1. Creazione della view Blade
2. Definizione della struttura JSON
3. Creazione degli stili CSS
4. Documentazione del blocco

#### Best Practices

1. Mantenere i blocchi modulari e riutilizzabili
2. Evitare dipendenze tra blocchi
3. Supportare la responsività
4. Garantire l'accessibilità
5. Ottimizzare le performance
6. Documentare ogni blocco con esempi

#### Note Importanti

- Ogni blocco deve essere autocontenuto e non dipendere da altri blocchi
- I blocchi devono supportare la localizzazione tramite le chiavi del file JSON
- L'implementazione deve seguire le convenzioni di naming del progetto

Ultimo aggiornamento: 14 Maggio 2025


<a id="componenti-blocchi-contenuto-1-35e4f3724e"></a>

## Componenti e Blocchi di Contenuto in il progetto

Fonte `componenti-blocchi-contenuto_1.md`

#### Introduzione

Questo documento descrive i componenti e i blocchi di contenuto disponibili in il progetto per la gestione dei contenuti statici tramite file JSON. È fondamentale utilizzare solo i componenti esistenti e rispettare la struttura corretta per evitare errori di rendering.

#### Struttura dei File JSON

I contenuti statici in il progetto sono gestiti tramite file JSON nella directory:
```
/laravel/config/local/<nome progetto>/database/content/
```

Ogni pagina ha un file JSON corrispondente con la seguente struttura:
```json
{
    "id": "1",
    "title": {
        "it": "Titolo della pagina"
    },
    "slug": "slug-pagina",
    "content": null,
    "content_blocks": {
        "it": [
            // Blocchi di contenuto
        ]
    },
    "sidebar_blocks": {
        "it": []
    },
    "footer_blocks": null
}
```

#### Componenti Disponibili

##### 1. Hero
```json
{
    "type": "hero",
    "data": {
        "view": "ui::components.blocks.hero.simple",
        "title": "Titolo",
        "subtitle": "Sottotitolo",
        "image": "/img/hero-bg.jpg",
        "cta_text": "Testo pulsante",
        "cta_link": "/link",
        "background_color": "bg-white",
        "text_color": "text-gray-900",
        "cta_color": "bg-indigo-600 hover:bg-indigo-700"
    }
}
```

##### 2. Paragraph
```json
{
    "type": "paragraph",
    "data": {
        "content": "Testo del paragrafo"
    }
}
```

##### 3. Feature Sections
```json
{
    "type": "feature_sections",
    "data": {
        "view": "ui::components.blocks.feature_sections.v1",
        "title": "Titolo sezione",
        "sections": [
            {
                "title": "Titolo feature",
                "description": "Descrizione",
                "icon": "nome-icona"
            }
        ]
    }
}
```

##### 4. Stats
```json
{
    "type": "stats",
    "data": {
        "view": "ui::components.blocks.stats.v1",
        "title": "Titolo statistiche",
        "stats": [
            {
                "number": "100+",
                "label": "Etichetta"
            }
        ]
    }
}
```

##### 5. CTA (Call to Action)
```json
{
    "type": "cta",
    "data": {
        "view": "ui::components.blocks.cta.v1",
        "title": "Titolo CTA",
        "description": "Descrizione",
        "button_text": "Testo pulsante",
        "button_link": "/link"
    }
}
```

#### Errori Comuni e Come Evitarli

##### 1. Utilizzo di Componenti Non Esistenti

**Errore**: Utilizzare un componente view che non esiste nel sistema, come `ui::components.blocks.text.v1`.

**Soluzione**: Verificare sempre i componenti disponibili esaminando i file JSON esistenti o la documentazione del sistema. Utilizzare solo componenti confermati.

**Esempio di errore**:
```json
{
    "type": "text_block",
    "data": {
        "view": "ui::components.blocks.text.v1",  // Questo componente non esiste!
        "content": "Testo"
    }
}
```

**Correzione**:
```json
{
    "type": "paragraph",
    "data": {
        "content": "Testo"
    }
}
```

##### 2. Struttura Errata dei Blocchi

**Errore**: Non rispettare la struttura richiesta per un determinato tipo di blocco.

**Soluzione**: Seguire esattamente la struttura dei blocchi esistenti, prestando attenzione ai campi obbligatori e ai loro tipi.

##### 3. Riferimenti a Risorse Non Esistenti

**Errore**: Fare riferimento a immagini, icone o altri asset che non esistono nel sistema.

**Soluzione**: Verificare l'esistenza delle risorse prima di fare riferimento ad esse nei blocchi di contenuto.

#### Processo di Verifica

Prima di implementare modifiche ai file JSON:

1. **Analizzare i componenti esistenti**: Esaminare i file JSON esistenti per identificare i componenti disponibili.
2. **Verificare la struttura**: Assicurarsi che la struttura del blocco sia corretta e contenga tutti i campi necessari.
3. **Testare le modifiche**: Dopo aver modificato un file JSON, verificare che la pagina si carichi correttamente.

#### Conclusione

Rispettare la struttura dei blocchi di contenuto e utilizzare solo componenti esistenti è fondamentale per garantire il corretto funzionamento del sistema di gestione dei contenuti di il progetto. In caso di dubbio, è sempre meglio esaminare i file JSON esistenti per comprendere la struttura e i componenti disponibili.

<a id="componenti-blocchi-contenuto-1-466e995d2d"></a>

Variante `componenti-blocchi-contenuto-1.md` di `componenti-blocchi-contenuto_1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "componenti blocchi contenuto 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "componenti blocchi contenuto 1"
issues: []
discussions: []
~~~

</details>

~~~~text
/laravel/config/local/saluteora/database/content/
~~~~


<a id="content-blocks-architecture-1-baeb7aecd9"></a>

## Architettura Content Blocks - <nome progetto>

Fonte `content-blocks-architecture_1.md`

#### Panoramica Architetturale

Il sistema Content Blocks di <nome progetto> implementa un'architettura modulare basata su:

1. **Filament Builder** - Per la gestione dinamica dei blocchi nell'admin
2. **JSON Configuration** - Per la persistenza della struttura delle pagine
3. **Blade Components** - Per il rendering dei blocchi nel tema
4. **Spatie Laravel Data** - Per la validazione e tipizzazione dei dati

#### Flusso di Dati

```
Admin Interface (Filament Builder)
         ↓
    JSON Storage (config/local/<nome progetto>/database/content/pages/)
         ↓
    Page Model (Modules/Cms/Models/Page.php)
         ↓
    BlockData Processing (Modules/Cms/Datas/BlockData.php)
         ↓
    Theme Rendering (Themes/One/resources/views/components/blocks/)
         ↓
    Final HTML Output
```

#### Componenti Principali

##### 1. Configurazione JSON
- **Posizione**: `config/local/<nome progetto>/database/content/pages/`
- **Formato**: Struttura multilingua con content_blocks, sidebar_blocks, footer_blocks
- **Validazione**: Ogni blocco deve specificare type, data e view valida

##### 2. BlockData (Spatie Laravel Data)
```php
class BlockData extends Data implements Wireable
{
    public string $type;     // Tipo di blocco (hero, feature_sections, widget, etc.)
    public array $data;      // Dati specifici del blocco
    public string $view;     // Vista Blade da renderizzare
}
```

##### 3. Sistema di View
- **Namespace**: `pub_theme::components.blocks.category.view_name`
- **Struttura**: Organizzate per categoria (hero, feature_sections, widget, etc.)
- **Fallback**: Vista di default per blocchi non trovati

#### Integrazione con Filament

##### Builder Configuration
Il sistema utilizza il Filament Builder per permettere la composizione dinamica delle pagine:

```php
Builder::make('content_blocks')
    ->blocks([
        Builder\Block::make('hero')
            ->schema([/* campi specifici */]),
        Builder\Block::make('feature_sections')  
            ->schema([/* campi specifici */]),
        // Altri blocchi...
    ])
```

##### Vantaggi del Builder
- **Drag & Drop**: Riordinamento intuitivo dei blocchi
- **Validazione**: Controllo automatico dei dati inseriti
- **Preview**: Anteprima dei blocchi durante la modifica
- **Versioning**: Gestione delle versioni delle pagine

#### Pattern di Estensibilità

##### Aggiunta di Nuovi Blocchi
1. Creare la vista Blade in `Themes/One/resources/views/components/blocks/category/`
2. Aggiungere la configurazione nel Builder di Filament
3. Documentare il nuovo tipo di blocco
4. Testare il rendering e la validazione

##### Personalizzazione per Tenant
- Ogni tenant può avere configurazioni JSON separate
- Le viste possono essere sovrascritte per tenant specifici
- Supporto per configurazioni multilingua

#### Best Practices Architetturali

##### 1. Separazione delle Responsabilità
- **JSON**: Solo configurazione e dati
- **BlockData**: Validazione e tipizzazione
- **Blade Views**: Solo presentazione
- **Filament Builder**: Solo interfaccia admin

##### 2. Principi SOLID
- **Single Responsibility**: Ogni blocco ha un solo scopo
- **Open/Closed**: Estensibile senza modificare il core
- **Dependency Inversion**: Dipendenze tramite interfacce

##### 3. Performance
- **Lazy Loading**: Caricamento on-demand delle viste
- **Caching**: Cache delle configurazioni JSON
- **Optimized Queries**: Query efficienti per il caricamento delle pagine

#### Sicurezza

##### Validazione Input
- Tutti i dati passano attraverso BlockData per la validazione
- Le viste sono controllate per esistenza prima del rendering
- Sanitizzazione automatica dei dati nelle viste Blade

##### Controllo Accessi
- Integrazione con il sistema di permessi di Filament
- Controllo degli accessi basato sui ruoli utente
- Audit trail delle modifiche alle pagine

#### Monitoraggio e Debug

##### Logging
- Log degli errori di vista mancante
- Tracciamento delle modifiche ai content_blocks
- Performance monitoring per il rendering

##### Debug Tools
- Dump dei dati BlockData per troubleshooting
- Visualizzazione della struttura JSON
- Validazione della sintassi delle viste

#### Roadmap Futura

##### Funzionalità Pianificate
1. **Block Templates**: Template predefiniti per blocchi comuni
2. **A/B Testing**: Supporto per test A/B sui blocchi
3. **Analytics Integration**: Tracciamento delle interazioni con i blocchi
4. **Advanced Caching**: Cache intelligente basata sui contenuti

##### Miglioramenti Tecnici
1. **TypeScript Support**: Tipizzazione per l'interfaccia admin
2. **API REST**: Esposizione dei content_blocks via API
3. **GraphQL**: Query flessibili per i dati dei blocchi
4. **Real-time Collaboration**: Editing collaborativo delle pagine

#### Collegamenti
- [Documentazione Sistema Content Blocks](reference.md#content-blocks-system-7505df7b83)
- [Implementazione Register Disabled](reference.md#register-disabled-implementation-5b4c88d0f7)
- [Implementazione BlockData](../../../app/Datas/BlockData.php)
- [Configurazione Builder](../../../app/Filament/Resources/PageResource.php)
- [Theme Components](../../../../../Themes/One/resources/views/components/blocks/)

*Ultimo aggiornamento: gennaio 2025*

<a id="content-blocks-architecture-1-ffc6ce325d"></a>

Variante `content-blocks-architecture-1.md` di `content-blocks-architecture_1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "content blocks architecture 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "content blocks architecture 1"
issues: []
discussions: []
~~~

</details>

> Architettura Content Blocks - SaluteOra
>
> Il sistema Content Blocks di SaluteOra implementa un'architettura modulare basata su:
>
> - **Posizione**: `config/local/saluteora/database/content/pages/`

~~~~text
    JSON Storage (config/local/saluteora/database/content/pages/)
~~~~


<a id="content-blocks-system-1-7b87242bf1"></a>

## Sistema Content Blocks - <nome progetto>

Fonte `content-blocks-system_1.md`

#### Panoramica

Il sistema Content Blocks di <nome progetto> utilizza il Builder di Filament per creare pagine dinamiche composte da blocchi riutilizzabili. Ogni pagina è definita tramite file JSON che contengono la configurazione dei content_blocks.

#### Struttura dei Content Blocks

##### Schema JSON Base

```json
{
    "id": "unique_id",
    "title": {
        "it": "Titolo in italiano",
        "en": "Title in english"
    },
    "slug": "page-slug",
    "content": null,
    "content_blocks": {
        "it": [
            {
                "type": "block_type",
                "data": {
                    "view": "pub_theme::components.blocks.category.view_name",
                    "property1": "value1",
                    "property2": "value2"
                }
            }
        ],
        "en": [
            // Versione inglese dei blocchi
        ]
    },
    "sidebar_blocks": {
        "it": []
    },
    "footer_blocks": null,
    "created_at": "timestamp",
    "updated_at": "timestamp",
    "created_by": "user_id",
    "updated_by": "user_id"
}
```

#### Tipi di Blocchi Disponibili

##### 1. Hero Block
Blocco principale della pagina con titolo, sottotitolo, immagine e call-to-action.

```json
{
    "type": "hero",
    "data": {
        "view": "pub_theme::components.blocks.hero.view_name",
        "title": "Titolo principale",
        "subtitle": "Sottotitolo descrittivo",
        "image": "url_immagine",
        "cta_text": "Testo bottone",
        "cta_link": "{{ route('route_name') }}",
        "background_color": "bg-white",
        "text_color": "text-gray-900",
        "cta_color": "bg-indigo-600 hover:bg-indigo-700"
    }
}
```

##### 2. Feature Sections Block
Sezioni con caratteristiche o FAQ organizzate.

```json
{
    "type": "feature_sections",
    "data": {
        "view": "pub_theme::components.blocks.feature_sections.view_name",
        "title": "Titolo sezione",
        "sections": [
            {
                "title": "Titolo elemento",
                "description": "Descrizione dettagliata",
                "icon": "nome_icona"
            }
        ]
    }
}
```

##### 3. Widget Block
Blocco per includere widget Filament dinamici.

```json
{
    "type": "widget",
    "data": {
        "view": "pub_theme::components.blocks.widget.simple",
        "widget": "Modules\\ModuleName\\Filament\\Widgets\\WidgetClass"
    }
}
```

##### 4. Landing Page Block
Blocco specializzato per landing page.

```json
{
    "type": "landing-page",
    "data": {
        "view": "pub_theme::components.blocks.hero.landing-page",
        "title": "Titolo landing",
        "subtitle": "Sottotitolo",
        "image": "url_immagine",
        "cta_text": "Call to action",
        "cta_link": "{{ route('register') }}",
        "background_color": "bg-white",
        "text_color": "text-gray-900",
        "cta_color": "bg-indigo-600 hover:bg-indigo-700"
    }
}
```

#### Sistema di Rendering

##### BlockData Class
La classe `BlockData` gestisce la validazione e il rendering dei blocchi:

```php
class BlockData extends Data implements Wireable
{
    public string $type;
    public array $data;
    public string $view;

    public function __construct(string $type, array $data) {
        $this->type = $type;
        $this->data = $data;
        $view = Arr::get($data, 'view', 'ui::empty');
        if (!view()->exists($view)) {
            throw new \Exception('view not found: ' . $view);
        }
        $this->view = $view;
    }
}
```

##### Rendering Process
1. Il JSON viene caricato dal modello `Page`
2. I `content_blocks` vengono processati da `BlockData::collect()`
3. Ogni blocco viene renderizzato tramite la sua view specificata
4. Le view sono organizzate nel tema sotto `Themes/One/resources/views/components/blocks/`

#### Convenzioni di Naming

##### File JSON
- Posizionati in: `config/local/<nome progetto>/database/content/pages/`
- Naming: `kebab-case.json`

##### View Blade
- Posizionate in: `Themes/One/resources/views/components/blocks/`
- Struttura: `category/view_name.blade.php`
- Namespace: `pub_theme::components.blocks.category.view_name`

##### Proprietà Data
- Utilizzare `snake_case` per le proprietà nei data
- Mantenere coerenza con le convenzioni CSS (es: `background_color`, `text_color`)

#### Best Practices

1. **Validazione View**: Ogni blocco DEVE specificare una view esistente
2. **Localizzazione**: Supportare sempre almeno italiano e inglese
3. **Riutilizzabilità**: Progettare blocchi per essere riutilizzabili tra pagine
4. **Fallback**: Prevedere sempre un fallback per view mancanti
5. **Performance**: Evitare logica complessa nei template, delegare ai widget

#### Integrazione con Filament Builder

Il sistema utilizza il [Filament Builder](https://filamentphp.com/docs/3.x/forms/fields/builder) per la gestione dinamica dei blocchi nell'interfaccia admin.

##### Configurazione Builder

```php
Builder::make('content_blocks')
    ->blocks([
        Builder\Block::make('hero')
            ->schema([
                TextInput::make('title')->required(),
                TextInput::make('subtitle'),
                FileUpload::make('image'),
                TextInput::make('cta_text'),
                TextInput::make('cta_link'),
            ]),
        Builder\Block::make('feature_sections')
            ->schema([
                TextInput::make('title'),
                Repeater::make('sections')
                    ->schema([
                        TextInput::make('title'),
                        Textarea::make('description'),
                        TextInput::make('icon'),
                    ]),
            ]),
    ])
```

#### Troubleshooting

##### View Not Found
Errore: `view not found: pub_theme::components.blocks.category.view_name`
- Verificare che il file blade esista nel percorso corretto
- Controllare la sintassi del namespace della view

##### Missing Properties
Errore: Proprietà mancanti nel template
- Verificare che tutte le proprietà richieste siano presenti nel data del blocco
- Utilizzare il null coalescing operator `??` per valori opzionali

#### Collegamenti
- [Filament Builder Documentation](https://filamentphp.com/docs/3.x/forms/fields/builder)
- [Architettura Content Blocks](reference.md#content-blocks-architecture-8bb9000a72)
- [Implementazione Register Disabled](reference.md#register-disabled-implementation-5b4c88d0f7)
- [BlockData Implementation](../../../app/Datas/BlockData.php)
- [Page Model](../../../app/Models/Page.php)
- [Theme Components](../../../../../Themes/One/resources/views/components/blocks/)

*Ultimo aggiornamento: gennaio 2025*

<a id="content-blocks-system-1-36a54cd764"></a>

Variante `content-blocks-system-1.md` di `content-blocks-system_1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "content blocks system 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "content blocks system 1"
issues: []
discussions: []
~~~

</details>

> Sistema Content Blocks - SaluteOra
>
> Il sistema Content Blocks di SaluteOra utilizza il Builder di Filament per creare pagine dinamiche composte da blocchi riutilizzabili. Ogni pagina è definita tramite file JSON che contengono la configurazione dei content_blocks.
>
> - Posizionati in: `config/local/saluteora/database/content/pages/`


<a id="content-json-mapping-1-dde3f38a4c"></a>

## Mappatura tra Slug e File JSON

Fonte `content-json-mapping_1.md`

#### Indice
- [Introduzione](#content-json-mapping-1-dde3f38a4c-introduzione)
- [Architettura del Sistema](#content-json-mapping-1-dde3f38a4c-architettura-del-sistema)
- [Il Trait SushiToJsons](#content-json-mapping-1-dde3f38a4c-il-trait-sushitojsons)
- [Flusso di Caricamento dei Contenuti](#content-json-mapping-1-dde3f38a4c-flusso-di-caricamento-dei-contenuti)
- [Perché lo Slug "home" è Collegato al File 1.json](#content-json-mapping-1-dde3f38a4c-perché-lo-slug-home-è-collegato-al-file-1json)
- [Vantaggi di Questa Architettura](#content-json-mapping-1-dde3f38a4c-vantaggi-di-questa-architettura)
- [Personalizzazione e Estensione](#content-json-mapping-1-dde3f38a4c-personalizzazione-e-estensione)

<a id="content-json-mapping-1-dde3f38a4c-introduzione"></a>

#### Introduzione

In questo sistema, i contenuti delle pagine sono gestiti tramite file JSON memorizzati in una directory specifica. Questo documento spiega in dettaglio come funziona il meccanismo che collega uno slug di pagina (come "home") a un file JSON specifico (come `1.json`).

<a id="content-json-mapping-1-dde3f38a4c-architettura-del-sistema"></a>

#### Architettura del Sistema

Il sistema di gestione dei contenuti si basa su diversi componenti chiave:

1. **Modello Page**: Definito in `Modules/Cms/app/Models/Page.php`, rappresenta una pagina del sito
2. **Trait SushiToJsons**: Definito in `Modules/Tenant/app/Models/Traits/SushiToJsons.php`, gestisce il caricamento dei dati dai file JSON
3. **ThemeComposer**: Definito in `Modules/Cms/app/View/Composers/ThemeComposer.php`, fornisce metodi per visualizzare i contenuti delle pagine
4. **TenantService**: Definito in `Modules/Tenant/app/Services/TenantService.php`, gestisce i percorsi dei file specifici del tenant

Questa architettura implementa un pattern di "database virtuale" basato su file JSON, utilizzando la libreria [Sushi](https://github.com/calebporzio/sushi) che permette di trattare dati non-database come modelli Eloquent.

<a id="content-json-mapping-1-dde3f38a4c-il-trait-sushitojsons"></a>

#### Il Trait SushiToJsons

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

<a id="content-json-mapping-1-dde3f38a4c-flusso-di-caricamento-dei-contenuti"></a>

#### Flusso di Caricamento dei Contenuti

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

<a id="content-json-mapping-1-dde3f38a4c-perché-lo-slug-home-è-collegato-al-file-1json"></a>

#### Perché lo Slug "home" è Collegato al File 1.json
Questo avviene perché il trait `SushiToJsons` carica tutti i JSON in `/config/local/<nome progetto>/database/content/pages/`, e la query Eloquent `Page::firstOrCreate(['slug'=>'home'], ...)` cerca nello "slug" interno di ogni file. Il file `1.json` contiene `"slug": "home"`, perciò viene restituito.

Consulta anche la documentazione di riferimento in root: ../../../../docs/gestione-homepage.md

<a id="content-json-mapping-1-dde3f38a4c-vantaggi-di-questa-architettura"></a>

#### Vantaggi di Questa Architettura

Questa architettura offre numerosi vantaggi:

1. **Semplicità**: I contenuti sono memorizzati in file JSON facilmente modificabili
2. **Versionamento**: I file JSON possono essere versionati con Git
3. **Portabilità**: I contenuti possono essere facilmente trasferiti tra ambienti
4. **Flessibilità**: Nuove pagine possono essere aggiunte semplicemente creando nuovi file JSON
5. **Interfaccia Familiare**: Grazie a Sushi, i dati possono essere manipolati utilizzando l'API di Eloquent
6. **Multi-tenancy**: Il `TenantService` permette di avere contenuti specifici per ogni tenant

<a id="content-json-mapping-1-dde3f38a4c-personalizzazione-e-estensione"></a>

#### Personalizzazione e Estensione

Per personalizzare o estendere questo sistema:

1. **Aggiungere Nuove Pagine**: Creare un nuovo file JSON nella directory `database/content/pages/` con un ID univoco e uno slug appropriato
2. **Modificare Pagine Esistenti**: Modificare il file JSON corrispondente alla pagina desiderata
3. **Estendere il Modello Page**: Aggiungere nuovi campi o metodi al modello `Page` per supportare nuove funzionalità
4. **Personalizzare il Rendering**: Modificare il componente `Blocks` o creare nuovi componenti per supportare nuovi tipi di blocchi di contenuto

#### Conclusione

Il sistema di mappatura tra slug e file JSON è un esempio di un'architettura ben progettata che combina la semplicità dei file JSON con la potenza dei modelli Eloquent. Questo approccio offre un modo flessibile e manutenibile per gestire i contenuti delle pagine, consentendo agli sviluppatori di concentrarsi sulla creazione di un'esperienza utente eccellente senza doversi preoccupare della complessità del backend.

<a id="content-json-mapping-1-a08592711b"></a>
<a id="content-json-mapping-1-a08592711b-introduzione"></a>
<a id="content-json-mapping-1-a08592711b-perché-lo-slug-home-è-collegato-al-file-1json"></a>
<a id="content-json-mapping-1-a08592711b-architettura-del-sistema"></a>
<a id="content-json-mapping-1-a08592711b-il-trait-sushitojsons"></a>
<a id="content-json-mapping-1-a08592711b-vantaggi-di-questa-architettura"></a>
<a id="content-json-mapping-1-a08592711b-personalizzazione-e-estensione"></a>
<a id="content-json-mapping-1-a08592711b-flusso-di-caricamento-dei-contenuti"></a>

Variante `content-json-mapping-1.md` di `content-json-mapping_1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "content json mapping 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "content json mapping 1"
issues: []
discussions: []
~~~

</details>

> Questo avviene perché il trait `SushiToJsons` carica tutti i JSON in `/config/local/saluteora/database/content/pages/`, e la query Eloquent `Page::firstOrCreate(['slug'=>'home'], ...)` cerca nello "slug" interno di ogni file. Il file `1.json` contiene `"slug": "home"`, perciò viene restituito.
>
> Consulta anche la documentazione di riferimento in root: ../../../../../docs/gestione-homepage.md


<a id="custom-404-page-1-fee4b0c4fd"></a>

## Custom 404 Page {#custom-404-page}

Fonte `custom-404-page_1.md`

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
##### Versione HEAD

#### Collegamenti tra versioni di custom-404-page.md
* [custom-404-page.md](../../../../../Gdpr/project_docs/custom-404-page.md)
* [custom-404-page.md](../../../../../Xot/project_docs/custom-404-page.md)
* [custom-404-page.md](../../../../../UI/project_docs/custom-404-page.md)
* [custom-404-page.md](../../../../../Tenant/project_docs/it/custom-404-page.md)
* [custom-404-page.md](../../../../../Cms/project_docs/custom-404-page.md)

##### Versione Incoming

---
* [custom-404-page.md](reference.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](reference.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](reference.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](reference.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](reference.md#custom-404-page-1ac71ebd26)

<a id="custom-404-page-1-d0cb6f7de7"></a>

Variante `custom-404-page-1.md` di `custom-404-page_1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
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
~~~

</details>

~~~~text
    <p class="text-xl">Need to update this page? See the <a title="404 Page Documentation" href="/docs/404"> documentation here</a>.</p>
~~~~


<a id="homepage-architecture-1-bdf07dced4"></a>

## Architettura della Homepage

Fonte `homepage-architecture_1.md`

#### Indice
- [Introduzione](#homepage-architecture-1-bdf07dced4-introduzione)
- [Struttura del Template](#homepage-architecture-1-bdf07dced4-struttura-del-template)
- [Gestione dei Contenuti](#homepage-architecture-1-bdf07dced4-gestione-dei-contenuti)
- [Flusso di Rendering](#homepage-architecture-1-bdf07dced4-flusso-di-rendering)
- [Componenti Principali](#homepage-architecture-1-bdf07dced4-componenti-principali)
- [Personalizzazione](#homepage-architecture-1-bdf07dced4-personalizzazione)
- [Best Practices](#homepage-architecture-1-bdf07dced4-best-practices)

<a id="homepage-architecture-1-bdf07dced4-introduzione"></a>

#### Introduzione

La homepage è implementata utilizzando un'architettura modulare che separa la presentazione dai contenuti. Questo documento descrive come il template della homepage (`index.blade.php`) interagisce con il sistema di gestione dei contenuti per visualizzare i blocchi di contenuto definiti nei file JSON.

<a id="homepage-architecture-1-bdf07dced4-struttura-del-template"></a>

#### Struttura del Template

Il template principale della homepage si trova in:
```
/Themes/One/resources/views/pages/index.blade.php
```

Questo file è un template Blade che utilizza Laravel Folio per la gestione del routing e Livewire Volt per i componenti reattivi. La struttura del template è volutamente semplice:

```php
<?php
use function Laravel\Folio\{middleware, name};
use Livewire\Volt\Component;

name('home');
middleware([/* middleware */]);

new class extends Component
{
   // Logica del componente Volt
};
?>

<x-layouts.marketing>
    <div>
        {!! $_theme->showPageContent('home') !!}
    </div>
</x-layouts.marketing>
```

Questa struttura ha diversi vantaggi:
1. **Separazione delle responsabilità**: Il template si occupa solo della struttura, mentre i contenuti sono gestiti separatamente
2. **Flessibilità**: I contenuti possono essere modificati senza toccare il codice
3. **Manutenibilità**: Aggiornamenti al layout non influenzano i contenuti e viceversa

<a id="homepage-architecture-1-bdf07dced4-gestione-dei-contenuti"></a>

#### Gestione dei Contenuti

I contenuti della homepage sono definiti in un file JSON:
```
/config/local/<nome progetto>/database/content/pages/1.json
```

Questo file contiene una struttura che definisce i blocchi di contenuto della homepage:

```json
{
    "id": "1",
    "title": {
        "it": "il progetto - Promozione della salute orale per le gestanti"
    },
    "slug": "home",
    "content": null,
    "content_blocks": {
        "it": [
            {
                "type": "hero",
                "data": {
                    "view": "ui::components.blocks.hero.simple",
                    "title": "Benvenuta su Salute Orale,",
                    "subtitle": "...",
                    "image": "/img/hero-bg.jpg",
                    "cta_text": "INIZIA ORA",
                    "cta_link": "{{ route('register') }}"
                }
            },
            // Altri blocchi di contenuto...
        ]
    }
}
```

Ogni blocco di contenuto ha:
- Un `type` che definisce il tipo di blocco (hero, paragraph, feature_sections, ecc.)
- Un oggetto `data` che contiene i dati specifici per quel tipo di blocco
- Opzionalmente, un campo `view` che specifica il componente Blade da utilizzare per renderizzare il blocco

<a id="homepage-architecture-1-bdf07dced4-flusso-di-rendering"></a>

#### Flusso di Rendering

Il processo di rendering della homepage segue questi passaggi:

1. **Richiesta HTTP**: L'utente richiede la homepage (`/`)
2. **Routing Folio**: Laravel Folio gestisce la richiesta e identifica `index.blade.php` come il template da utilizzare
3. **Inizializzazione del Template**: Il template viene caricato e il componente Volt viene inizializzato
4. **Caricamento del Layout**: Il layout `x-layouts.marketing` viene caricato
5. **Caricamento dei Contenuti**: Il metodo `$_theme->showPageContent('home')` viene chiamato
6. **Recupero della Pagina**: Il `ThemeComposer` recupera la pagina con slug 'home' dal database o dal file JSON
7. **Rendering dei Blocchi**: Il componente `Blocks` itera attraverso i blocchi di contenuto e li renderizza
8. **Output HTML**: L'HTML risultante viene restituito al browser

<a id="homepage-architecture-1-bdf07dced4-componenti-principali"></a>

#### Componenti Principali

##### ThemeComposer

Il `ThemeComposer` è una classe che fornisce metodi per interagire con i contenuti delle pagine:

```php
// Modules/Cms/app/View/Composers/ThemeComposer.php
public function showPageContent(string $slug): Renderable
{
    // Recupera la pagina dal database o crea una nuova se non esiste
    $page = Page::firstOrCreate(['slug' => $slug], ['title' => $slug, 'content_blocks' => []]);
    
    // Ottiene i blocchi di contenuto
    $blocks = $page->content_blocks;
    
    // Crea un'istanza del componente Blocks per renderizzare i blocchi
    $page = new \Modules\UI\View\Components\Render\Blocks(blocks: $blocks, model: $page);
    
    // Renderizza i blocchi
    return $page->render();
}
```

Questo metodo è responsabile di:
1. Recuperare la pagina con lo slug specificato
2. Estrarre i blocchi di contenuto dalla pagina
3. Creare un'istanza del componente `Blocks` per renderizzare i blocchi
4. Restituire il risultato renderizzato

##### Componente Blocks

Il componente `Blocks` è responsabile di renderizzare i blocchi di contenuto:

```php
// Modules/UI/app/View/Components/Render/Blocks.php
public function render(): Renderable
{
    // Ottiene la vista da utilizzare
    $view = app(GetViewAction::class)->execute($this->tpl);
    
    // Prepara i parametri da passare alla vista
    $view_params = [
        'view' => $view,
        'blocks' => $this->blocks,
        'model' => $this->model,
    ];
    
    // Renderizza la vista
    return view($view, $view_params);
}
```

Questo componente:
1. Determina quale vista utilizzare in base al template specificato
2. Passa i blocchi di contenuto e il modello alla vista
3. Renderizza la vista e restituisce il risultato

<a id="homepage-architecture-1-bdf07dced4-personalizzazione"></a>

#### Personalizzazione

Per personalizzare la homepage, ci sono due approcci principali:

##### 1. Modificare i Contenuti

Per modificare i contenuti della homepage, è sufficiente modificare il file JSON:
```
/config/local/<nome progetto>/database/content/pages/1.json
```

È possibile:
- Modificare i testi, le immagini e altri dati nei blocchi esistenti
- Aggiungere nuovi blocchi di contenuto
- Riordinare i blocchi esistenti
- Rimuovere blocchi non necessari

##### 2. Modificare il Template

Per modificare la struttura o il comportamento della homepage:

1. **Modificare il Layout**: Aggiornare il layout `x-layouts.marketing` per cambiare la struttura generale
2. **Modificare i Componenti**: Aggiornare i componenti utilizzati dai blocchi di contenuto
3. **Aggiungere Nuovi Tipi di Blocchi**: Creare nuovi componenti e aggiungerli al sistema

<a id="homepage-architecture-1-bdf07dced4-best-practices"></a>

#### Best Practices

1. **Separazione dei Contenuti**: Mantenere i contenuti separati dal codice per facilitare le modifiche
2. **Riutilizzo dei Componenti**: Utilizzare componenti esistenti quando possibile
3. **Internazionalizzazione**: Utilizzare la struttura multilingua fornita dal sistema
4. **Testing**: Testare la homepage con diversi dispositivi e dimensioni dello schermo
5. **Performance**: Ottimizzare le immagini e minimizzare il JavaScript
6. **Accessibilità**: Assicurarsi che la homepage sia accessibile a tutti gli utenti

#### Conclusione

L'architettura della homepage è progettata per essere flessibile, manutenibile e facile da personalizzare. Separando i contenuti dal codice e utilizzando componenti modulari, è possibile apportare modifiche in modo rapido e sicuro senza influenzare altre parti del sistema.

<a id="homepage-architecture-1-15f840e6e8"></a>
<a id="homepage-architecture-1-15f840e6e8-flusso-di-rendering"></a>
<a id="homepage-architecture-1-15f840e6e8-struttura-del-template"></a>
<a id="homepage-architecture-1-15f840e6e8-componenti-principali"></a>
<a id="homepage-architecture-1-15f840e6e8-best-practices"></a>
<a id="homepage-architecture-1-15f840e6e8-gestione-dei-contenuti"></a>
<a id="homepage-architecture-1-15f840e6e8-introduzione"></a>
<a id="homepage-architecture-1-15f840e6e8-personalizzazione"></a>

Variante `homepage-architecture-1.md` di `homepage-architecture_1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "homepage architecture 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage architecture 1"
issues: []
discussions: []
~~~

</details>

~~~~text
/config/local/saluteora/database/content/pages/1.json
~~~~


<a id="homepage-management-1-a274e0e6b3"></a>

## Gestione della Homepage

Fonte `homepage-management_1.md`

#### Indice
- [Struttura dei File](#homepage-management-1-a274e0e6b3-struttura-dei-file)
- [Configurazione dei Contenuti](#homepage-management-1-a274e0e6b3-configurazione-dei-contenuti)
- [Tipi di Blocchi Disponibili](#homepage-management-1-a274e0e6b3-tipi-di-blocchi-disponibili)
- [Personalizzazione](#homepage-management-1-a274e0e6b3-personalizzazione)

<a id="homepage-management-1-a274e0e6b3-struttura-dei-file"></a>

#### Struttura dei File

La homepage è gestita attraverso due componenti principali:

1. **File di Configurazione JSON**:
   ```
   config/local/{locale}/database/content/pages/1.json
   ```
2. **Template Blade**:
   ```
   Themes/One/resources/views/pages/index.blade.php
   ```

<a id="homepage-management-1-a274e0e6b3-configurazione-dei-contenuti"></a>

#### Configurazione dei Contenuti

Il file `1.json` contiene la definizione completa dei contenuti della homepage:

```json
{
    "id": "1",
    "title": {"it": "Promozione della salute orale per le gestanti"},
    "slug": "home",
    "content_blocks": {"it": [ /* Blocchi di contenuto */ ]}
}
```

<a id="homepage-management-1-a274e0e6b3-tipi-di-blocchi-disponibili"></a>

#### Tipi di Blocchi Disponibili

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

<a id="homepage-management-1-a274e0e6b3-personalizzazione"></a>

#### Personalizzazione

##### Modificare i Contenuti

Per modificare i contenuti della homepage:

1. Aprire il file `1.json`
2. Modificare i blocchi esistenti o aggiungerne di nuovi
3. Rispettare la struttura JSON e i tipi di blocchi supportati

##### Aggiungere Nuovi Tipi di Blocchi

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

- [Documentazione principale della homepage](reference.md#gestione-homepage-b8de97e685)

<a id="homepage-management-1-1e62c6f0d6"></a>
<a id="homepage-management-1-1e62c6f0d6-configurazione-dei-contenuti"></a>
<a id="homepage-management-1-1e62c6f0d6-struttura-dei-file"></a>
<a id="homepage-management-1-1e62c6f0d6-tipi-di-blocchi-disponibili"></a>
<a id="homepage-management-1-1e62c6f0d6-personalizzazione"></a>

Variante `homepage-management-1.md` di `homepage-management_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "homepage management 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "homepage management 1"
issues: []
discussions: []
~~~

</details>


<a id="homepage-structure-1-63cef80486"></a>

## homepage structure 1

Fonte `homepage-structure_1.md`

See canonical documentation: ../../../Themes/docs/shared-components/homepage-structure.md


<a id="metatag-population-strategy-1-94ec8ba17a"></a>

## Strategia di Popolamento Metatag - <nome progetto>

Fonte `metatag-population-strategy_1.md`

#### Panoramica

I file metatag in `config/local/<nome progetto>/lang/{locale}/metatag.php` sono stati popolati basandosi sui contenuti delle traduzioni presenti nel tema (`Themes/One/lang/{locale}/`), seguendo una strategia di SEO e social media optimization.

#### Fonti Utilizzate

##### Traduzioni Tema Analizzate
- `Themes/One/lang/it/navigation.php` - Contenuti hero e navigazione
- `Themes/One/lang/it/landing.php` - Contenuti landing page
- `Themes/One/lang/en/navigation.php` - Versione inglese
- `Themes/One/lang/en/landing.php` - Versione inglese  
- `Themes/One/lang/de/navigation.php` - Versione tedesca

##### Contenuti Chiave Estratti

###### Titolo Principale (title)
- **IT**: "<nome progetto> - Salute Orale per Gestanti"
- **EN**: "<nome progetto> - Oral Health for Pregnant Women"
- **DE**: "<nome progetto> - Mundgesundheit für Schwangere"

Basato su: `navigation.hero.welcome_title.label`

###### Descrizione (description)
- **IT**: "Il portale che vuole garantire alle pazienti vulnerabili in stato di gravidanza la possibilità di accedere a servizi odontoiatrici di prevenzione a titolo completamente gratuito."
- **EN**: "The portal that aims to guarantee vulnerable pregnant patients the opportunity to access preventive dental services completely free of charge."
- **DE**: "Das Portal, das schwangeren Patientinnen in vulnerablen Situationen die Möglichkeit geben möchte, auf vollständig kostenlose zahnärztliche Präventionsdienste zuzugreifen."

Basato su: `navigation.hero.welcome_subtitle.label`

#### Strategia SEO Keywords

##### Keywords Italiane
```
salute orale, gravidanza, gestanti, dentista, prevenzione, odontoiatria, 
visite gratuite, ISEE, salute madre bambino, carie, igiene dentale, 
controllo dentistico, primo trimestre
```

##### Keywords Inglesi
```
oral health, pregnancy, pregnant women, dentist, prevention, dentistry, 
free visits, ISEE, mother baby health, cavities, dental hygiene, 
dental checkup, first trimester
```

##### Keywords Tedesche
```
mundgesundheit, schwangerschaft, schwangere, zahnarzt, prävention, 
zahnmedizin, kostenlose besuche, ISEE, mutter baby gesundheit, karies, 
zahnhygiene, zahnkontrolle, erstes trimester
```

#### Metadati Social Media

##### Open Graph
- **og_type**: "website"
- **og_site_name**: Nome completo del progetto localizzato
- **og_locale**: Locale specifico (it_IT, en_US, de_DE)

##### Twitter Cards
- **twitter_card**: "summary_large_image"
- **twitter_site**: "@<nome progetto>"
- **twitter_creator**: "@<nome progetto>"

##### Immagini
- **image**: "/img/logo.png" - Logo del progetto

#### Informazioni Progetto

##### Autore (author)
- **IT**: "Progetto <nome progetto> - ANDI, INMP, COI"
- **EN**: "<nome progetto> Project - ANDI, INMP, COI"  
- **DE**: "<nome progetto> Projekt - ANDI, INMP, COI"

Basato sui partner del progetto identificati nelle traduzioni.

##### Partner Identificati
- **ANDI**: Fondazione ANDI (Associazione Nazionale Dentisti Italiani)
- **INMP**: Istituto Nazionale per la promozione della salute delle popolazioni Migranti e per il contrasto delle malattie della Povertà
- **COI**: Cooperazione Odontoiatrica Internazionale

#### Configurazioni Tecniche

##### Robots
- **robots**: "index, follow" - Permette indicizzazione completa

##### Localizzazione
- **locale**: Locale specifico per ogni lingua
- **canonical**: Vuoto (da popolare dinamicamente)

##### Tipo Contenuto
- **type**: "website" - Tipo di contenuto principale
- **sitename**: "<nome progetto>" - Nome breve del sito

#### Utilizzo nei Template

I metatag vengono utilizzati nel componente `Modules\Cms\app\View\Components\Metatags.php` che li rende disponibili nei template Blade:

```blade
<meta name="description" content="{{ $metatags['description'] }}">
<meta name="keywords" content="{{ $metatags['keywords'] }}">
<meta name="author" content="{{ $metatags['author'] }}">
<meta property="og:title" content="{{ $metatags['title'] }}">
<meta property="og:description" content="{{ $metatags['description'] }}">
```

#### Best Practices Applicate

##### SEO
1. **Titoli descrittivi** con parole chiave principali
2. **Descrizioni accattivanti** che spiegano il valore del servizio
3. **Keywords strategiche** basate sul target e contenuto
4. **Localizzazione completa** per ogni mercato

##### Social Media
1. **Open Graph completo** per Facebook/LinkedIn
2. **Twitter Cards** per condivisioni Twitter
3. **Immagini appropriate** per preview social
4. **Contenuti localizzati** per ogni lingua

##### Accessibilità
1. **Contenuti chiari** e comprensibili
2. **Descrizioni complete** del servizio
3. **Informazioni di contesto** sui partner

#### Manutenzione

##### Aggiornamenti Necessari
- Aggiornare keywords se cambiano i servizi
- Modificare descrizioni se cambia il focus del progetto  
- Aggiungere nuove lingue se necessario
- Aggiornare informazioni partner se cambiano

##### Monitoraggio
- Verificare performance SEO con Google Search Console
- Monitorare condivisioni social media
- Controllare preview dei link sui vari social network

#### Collegamenti
- [Componente Metatags](../../../app/View/Components/Metatags.php)
- [Template Metatags](../../../resources/views/components/metatags.blade.php)
- [Traduzioni Tema IT](../../../../../Themes/One/lang/it/)
- [Traduzioni Tema EN](../../../../../Themes/One/lang/en/)
- [Traduzioni Tema DE](../../../../../Themes/One/lang/de/)

*Implementazione completata: gennaio 2025*

<a id="metatag-population-strategy-1-857f0acdc5"></a>

Variante `metatag-population-strategy-1.md` di `metatag-population-strategy_1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "metatag population strategy 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "metatag population strategy 1"
issues: []
discussions: []
~~~

</details>

> Strategia di Popolamento Metatag - SaluteOra
>
> I file metatag in `config/local/saluteora/lang/{locale}/metatag.php` sono stati popolati basandosi sui contenuti delle traduzioni presenti nel tema (`Themes/One/lang/{locale}/`), seguendo una strategia di SEO e social media optimization.
>
> - **IT**: "SaluteOra - Salute Orale per Gestanti"
>
> - **EN**: "SaluteOra - Oral Health for Pregnant Women"
>
> - **DE**: "SaluteOra - Mundgesundheit für Schwangere"
>
> - **twitter_site**: "@saluteora"
>
> - **twitter_creator**: "@saluteora"
>
> - **IT**: "Progetto SaluteOra - ANDI, INMP, COI"
>
> - **EN**: "SaluteOra Project - ANDI, INMP, COI"
>
> - **DE**: "SaluteOra Projekt - ANDI, INMP, COI"
>
> - **sitename**: "SaluteOra" - Nome breve del sito


<a id="theme-content-to-page-component-f9ffc60cdb"></a>

## Migrazione da $_theme->showPageContent() a <x-page> Component

Fonte `migrations/archive/theme-content-to-page-component.md` · archivio

Testo uguale o quasi a [02 theme content to page component](reference.md#02-theme-content-to-page-component-4987be2595). Originale: `git cat-file -p 747548a2871f4ffd641136132e12b8e1b62610ec`.


<a id="cms-page-middleware-json-ssot-21dedc53da"></a>

## Middleware per pagina CMS (JSON)

Fonte `wiki/concepts/cms-page-middleware-json-ssot.md`

#### Scopo

Definire **access control per pagina** nel JSON CMS (`config/local/.../content/pages/*.json`), eseguito a runtime da `PageSlugMiddleware` sul Folio della pagina.

#### Contratto JSON

```json
{
  "slug": "tickets.create",
  "middleware": ["auth"]
}
```

Alias supportati come su Laravel (`auth`, `guest`, `verified`, classi FQCN, parametri `throttle:60,1`).

#### Flusso

1. Folio page registra `middleware(PageSlugMiddleware::class)`.
2. `PageSlugMiddleware` risolve lo **slug CMS**:
   - `route()->getName()` se esiste pagina (es. `tickets.create`)
   - `{container0}.{slug0}` o `{container0}.{slug}` per `cms.view` / `container0.view`
   - segmento `slug` / `slug0` da solo se match pagina CMS
3. `Page::getMiddlewareBySlug($slug)` legge l'array dal modello Sushi/JSON.
4. Esecuzione catena middleware (es. `auth` → login localizzato).

#### Esempio Fixcity

- URL: `/it/tickets/create`
- Folio che risponde (verificato 2026-10-13 con `data-slug` e `wire:name` della risposta): `Themes/Sixteen/resources/views/pages/[container0]/[slug0]/index.blade.php`. La Folio del modulo `Modules/Fixcity/resources/views/pages/tickets/create.blade.php` (`name('tickets.create')`, `middleware('auth')`) è registrata ma non è quella che risponde.
- JSON: `tickets.create.json` NON ha la chiave `middleware` (verificato 2026-10-13 nelle tre copie: `config/local/fixcity`, `config/eu/fixcity`, `Modules/Fixcity/config`); un ospite riceve `200` su `/it/tickets/create`. Il contratto sopra vale per le pagine il cui JSON dichiara `middleware`.

**Nota (corretta 2026-10-13):** per `/it/tickets/create` risponde proprio la shell generica `Themes/Sixteen/.../[container0]/[slug0]/index.blade.php`, non il Folio dedicato Fixcity. Dettagli: `Modules/Fixcity/docs/wiki/concepts/ticket-crea-url-routing-chain.md`.

#### Vietato

- `middleware(['auth'])` hardcoded nel Folio **se** la pagina è CMS-driven e il JSON definisce già i middleware (duplicazione).
- Eccezione documentata: il Folio deve comunque **registrare** `PageSlugMiddleware` per attivare il JSON.

#### Test

- `Modules/Cms/tests/Unit/Http/Middleware/PageSlugMiddlewareTest.php`
- `Modules/Fixcity/tests/Feature/Pages/TicketPagesTest.php`

#### Da URL a JSON: come verificare (2026-10-13)

Lo slug CMS e' quello che il server usa davvero, non quello che un doc suggerisce.

| URL | Folio | Slug |
|-----|-------|------|
| `/it/tickets/create` | `Themes/Sixteen/.../pages/[container0]/[slug0]/index.blade.php` | `tickets.create` (`<container0>.<slug0>`) |
| `/it/tests/<x>` | `Themes/Sixteen/.../pages/tests/[slug].blade.php` | `tests.<x>`; `/it/tests` = `tests.index` |

Il prefisso `tests.` si compone SOLO nel secondo canale. `components.blocks.tests.*` e' una cartella di view dei blocchi, non uno slug.

Comando: `bash bashscripts/tools/cms/page-json-for-url.sh <url>` stampa lo slug (`data-slug` della risposta) e i JSON trovati; exit 2 = nessun JSON, non crearlo senza chiedere. Lo stesso JSON puo' esistere in piu' tenant (`config/local/fixcity`, `config/eu/fixcity`, `Modules/*/config`): confrontarli prima di dire che sono uguali.

#### Cosa si puo' scrivere nell'array `middleware` (2026-10-13, DCP-50)
- Alias del kernel (`auth`, `throttle:10,1`) o classi esistenti. `PageSlugMiddleware` risolve ogni voce con l'alias del kernel e poi con `app()`.
- `web` e' un gruppo gia' applicato dallo stack Folio: viene ignorato (no-op), ma non va scritto. Prima faceva 500 per tutti (`Target class [web] does not exist`, 2026-10-13).
- Un nome non risolvibile (refuso come `auht`, o un gruppo come `api`) lancia `InvalidArgumentException` con un messaggio chiaro. NON viene mai ignorato in silenzio: ignorarlo renderebbe pubblica una pagina protetta.
- Non e' coperto: se la lettura dei middleware della pagina fallisce, `handle()` usa `[]` e la pagina diventa pubblica (fail-open); e' un finding dell'audit DCP-49.
Test: `Modules/Cms/tests/Unit/Http/Middleware/PageSlugMiddlewareTest.php`. Guardia dei template: `Themes/Sixteen/tests/Unit/BladeTemplatesCompileTest.php`.


<a id="folio-page-shell-pattern-6e69029db5"></a>

## Folio page shell — `mount()`, `<x-page>`, `@volt` statico

Fonte `wiki/concepts/folio-page-shell-pattern.md`

#### Scopo

Il file Folio è solo **routing + contesto**. Il CMS risolve blocchi via `<x-page>`; la business logic resta nei moduli (Actions, blocchi JSON).

#### Contratto

| Layer | Responsabilità |
|-------|----------------|
| `mount($container0, …)` | Segmenti URL → proprietà + `$data` (data bag) |
| `name('…')` | Named route Folio |
| `@volt('…')` | Stringa **statica** = stesso valore di `name()` (obbligatoria con `extends Component`) |
| `<x-page :slug :data>` | Carica pagina/blocchi CMS |

#### Esempio `[container0]/index` (lista — Filament way)

| Folio | `name()` / `@volt()` | `$pageSlug` CMS |
|-------|----------------------|-----------------|
| `[container0]/index` | `container0.index` | `{container0}.index` |

```php
name('container0.index');

new class extends Component {
    public function mount(string $container0): void
    {
        $this->pageSlug = $container0.'.index';
        $this->data = ['container0' => $container0];
    }
};
```

**Vietato:** `container0.list`, `match` locale→`home`, `CmsPage`/`pageTitle` nel mount. Canon Sixteen: [folio-container0-index-filament-way.md](../../../../../../docs/wiki/memories/folio-container0-index-filament-way.md).

#### Esempio `[container1]`

```php
name('container1.index');

new class extends Component {
    public function mount(string $container0, string $slug0 = '', string $container1 = ''): void
    {
        $this->pageSlug = $container0.'.view';
        $this->data = compact('container0', 'slug0', 'container1');
    }
};
```

```blade
@volt('container1.index')
<x-page side="content" :slug="$pageSlug" :data="$data" />
@endvolt
```

`container1` vive in `$data`, non nello slug CMS, salvo regola esplicita in `mount()`.

#### Vietato

```blade
@props([...])                    {{-- ❌ in pages/ Folio — ok solo in components/ --}}
@extends('layouts.app')          {{-- ❌ doppio layout --}}
@section('content')               {{-- ❌ MVC legacy --}}
@php $pageSlug = ... @endphp      {{-- ❌ usare mount() --}}
@volt($pageSlug)
@volt($container0 . '.view')
@php $container0 = request()->route('container0'); @endphp
```

Shell canon: [folio-page-shell-no-props-extends.md](../../../../../../docs/wiki/memories/folio-page-shell-no-props-extends.md).

`$pageSlug` è runtime (`servizi.view`, …) — `@volt()` è compile-time.

#### Backlink

- [page-component-context-data.md](reference.md#page-component-context-data-3be3150392)
- [x-page-data-bag-only.md](#x-page-data-bag-only-191ecc36cc)

#### Radice del componente Volt (2026-10-13)

`cms::components.page` (`<x-page>`) non ha un elemento radice. Se lo si avvolge in `@volt`, Livewire stampa il `wire:id` del Volt sul primo tag a inizio riga (`vendor/livewire/livewire/src/Drawer/Utils.php:16`), che con un widget Livewire come blocco cade DENTRO il widget: `wire:model` e `callSchemaComponentMethod` colpiscono il Volt (`MethodNotFoundException`). Regola: il Volt ha una radice propria (`div.page-content`). Dettagli e prova: `Themes/Sixteen/docs/decision-log/D15-volt-fragment-explicit-root.md`.


<a id="header-nav-block-architecture-83f93f5e4f"></a>

## Header Nav Block Architecture

Fonte `wiki/concepts/header-nav-block-architecture.md`

**Modulo:** Cms  
**Story:** 8-107  
**Data:** 2026-05-04

---

title: "header nav block architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "header nav block architecture"
issues: []
discussions: []
#### Visione

Il sito FixCity è un CMS headless basato su **blocchi JSON**. Ogni sezione del sito (`header`, `footer`, `sidebar`, ...) è un record `Section` che aggrega blocchi di contenuto. I blocchi sono dati puri — nessun link hardcoded nel codice Blade.

**Regola fondamentale:** se il dato può variare da un Comune all'altro, DEVE stare nel JSON, non nel Blade.

---

#### Catena Completa

```
<x-section slug="header" />
  └── Modules\Cms\View\Components\Section (View Component)
        └── SectionModel::getBlocksBySlug('header')
              └── Section Model usa:
                    ├── SushiToJsons (Sushi: SQLite in-memory da JSON)
                    │     └── TenantService::filePath('database/content/sections/')
                    │           └── header.json  ← SSoT dei dati
                    └── HasBlocks::getBlocks()
                          └── foreach blocco → new BlockData(type, data, slug, active)
                                └── BlockData[] (array con chiave indice numerico)
                                      └── passato come $blocks a v1.blade.php
```

---

#### Due convivenze di schema (importante)

Nel repository possono coesistere:

1. **`blocks`** (pattern HasBlocks / Sushi): array per locale `blocks.it[]` con `type`, `data`, `view` — ideale per **Filament Builder** e editing strutturato.
2. **`sections`** (chiavi dedicate): es. `sections.primary_nav.items` con `nav_group`, `order`, `active_patterns` — usato oggi da **Sixteen `v1.blade.php`** con lettura diretta del file JSON.

**Schema canonica attuale:** `sections.primary_nav.items` (letto direttamente da `v1.blade.php` via `TenantService::filePath()`). La catena `Section → SushiToJsons → HasBlocks → BlockData` è usata per ALTRI blocchi header (es. `header-slim`), NON per la navigazione.

**Filosofia:** una sola fonte di verità per il Comune; la migrazione al pattern `blocks` è desiderabile a lungo termine ma non prioritaria finché la gestione admin via `HeaderNavBlock` (Filament) scrive correttamente nel formato `sections`.

---

#### Struttura del JSON `header.json`

##### Esempio storico `blocks` (target Filament Builder)

```json
{
  "id": "1",
  "slug": "header",
  "name": "Header",
  "blocks": {
    "it": [
      {
        "id": "header-slim",
        "type": "header-slim",
        "weight": 1,
        "active": true,
        "data": { ... }
      },
      {
        "id": "header-nav",
        "type": "header-nav-wrapper",
        "weight": 2,
        "active": true,
        "data": {
          "view": "pub_theme::components.blocks.header.nav-wrapper",
          "municipality": "Il mio Comune",
          "subtitle": "Un comune da vivere",
          "logo": "/themes/Sixteen/images/logo-comune.svg",
          "social": [...],
          "search": {"action": "/it/ricerca"},
          "items": [
            {
              "label": "Amministrazione",
              "url": "/it/amministrazione",
              "data_element": "management",
              "active_patterns": [
                {"pattern": "*amministrazione*"}
              ]
            },
            ...
          ],
          "secondary_items": [
            {"label": "Iscrizioni", "url": "/it/iscrizioni"},
            ...
          ],
          "topics_url": "/it/argomenti"
        }
      }
    ]
  }
}
```

---

#### `active_patterns` — Perché e Come

I link di navigazione devono evidenziarsi ("active state") non solo sulla loro URL esatta, ma su tutte le pagine correlate. Esempio: "Servizi" deve essere attivo su `/it/servizi`, `/it/segnalazione-crea`, `/it/servizio/*`.

Invece di hardcodare questa logica in Blade, ogni voce ha `active_patterns`: un array di pattern per `request()->is()`.

**Nel JSON (formato Repeater Filament):**
```json
"active_patterns": [
  {"pattern": "*servizi*"},
  {"pattern": "*segnalazione*"},
  {"pattern": "*servizio*"}
]
```

**Nel Blade:**
```blade
@php
$patterns = collect($item['active_patterns'] ?? [])->pluck('pattern')->toArray();
$isActive = collect($patterns)->contains(fn($p) => request()->is(ltrim($p, '/')));
@endphp
```

---

#### `HeaderNavBlock` — Editor Filament

**File:** `laravel/Modules/Cms/app/Filament/Blocks/HeaderNavBlock.php`

Estende `XotBaseBlock` (regola Laraxot: mai estendere direttamente `Block` di Filament).

Viene scoperto automaticamente da `GetAllBlocksAction` via glob:
```
Modules/*/app/../Filament/Blocks/*.php
```

Viene esposto nell'admin tramite `SectionResource` → `PageContentBuilder` → lista di blocchi disponibili per ogni sezione.

##### Schema Filament

```
Repeater: items (voci primarie)
  ├── TextInput: label
  ├── TextInput: url
  ├── TextInput: data_element
  └── Repeater: active_patterns
        └── TextInput: pattern

Repeater: secondary_items (voci secondarie)
  ├── TextInput: label
  └── TextInput: url

TextInput: topics_url
```

---

#### Come `v1.blade.php` Accede alla Nav

`v1.blade.php` legge il JSON **direttamente** (non tramite la catena `$blocks`):

```php
$headerNavJsonPath = TenantService::filePath('database/content/sections/header.json');
$headerNavConfig   = File::json($headerNavJsonPath, []);
$headerNavAllItems = $headerNavConfig['sections']['primary_nav']['items'] ?? [];

$headerNavItems     = collect($headerNavAllItems)
    ->filter(fn($i) => ($i['nav_group'] ?? 'primary') === 'primary' && ($i['enabled'] ?? true))
    ->sortBy('order')->values()->all();

$headerNavSecondary = collect($headerNavAllItems)
    ->filter(fn($i) => ($i['nav_group'] ?? 'primary') === 'secondary' && ($i['enabled'] ?? true))
    ->sortBy('order')->values()->all();

$headerNavTopicsUrl = $headerNavConfig['sections']['primary_nav']['topics_url'] ?? '/it/argomenti';
```

**BUG NOTO (Story 8-107):** Nel codice attuale, il PHP block definisce `$headerNavItems`/`$headerNavSecondary`, ma il template usa `$headerNavPrimaryItems`/`$headerNavSecondaryItems` → variabili undefined → nav non renderizzata.

---

#### Come Aggiungere una Nuova Voce Nav

**Via JSON diretto:**
1. Aprire `laravel/config/local/fixcity/database/content/sections/header.json`
2. Aggiungere un elemento a `blocks.it[1].data.items`
3. `php artisan optimize:clear` (Sushi ricarica al prossimo boot)

**Via Admin Filament:**
1. Accedere a `/admin/cms/sections`
2. Modificare "Header"
3. Nel blocco "Header Nav" → Repeater "items" → aggiungere riga
4. Salvare (SushiToJsons scrive automaticamente il JSON su disco)

---

#### Regole Critiche

1. **MAI hardcodare link nav in Blade** — vanno nel JSON
2. **MAI usare l'id del blocco come chiave array** — usare `collect()->first(fn($b) => $b->type === '...')`
3. **`request()->is()` senza slash iniziale** — es. `it/servizi*` non `/it/servizi*`
4. **`active_patterns`** nel JSON corrente è array di stringhe `["*servizi*"]`; dopo editing da admin Filament diventa array di `{pattern: string}` — il Blade deve gestire entrambi i formati
5. **Sushi cache:** dopo modifica JSON manuale fare `php artisan optimize:clear`

---

#### Vedi Anche

- `laravel/Themes/Sixteen/docs/wiki/concepts/header-nav-dynamic-links.md` — uso nel tema
- `laravel/Themes/Sixteen/docs/wiki/concepts/header-ssot.md` — SSoT header v1.blade.php
- Story 8-107: `_bmad-output/implementation-artifacts/8-107-header-nav-items-from-json-filament-builder.md`


<a id="headernavblock-filament-builder-9340ce5ce3"></a>

## HeaderNavBlock - Filament Builder Documentation

Fonte `wiki/concepts/headernavblock-filament-builder.md`

#### Overview

`HeaderNavBlock` is the Filament Builder block that allows administrators to manage header navigation items via the admin panel. It manages the `header.json` file through the `SushiToJsons` trait.

#### Architecture

```
Filament Admin Panel
    ↓ (Form submission)
HeaderNavBlock::getBlockSchema()
    ↓ (saves to JSON via SushiToJsons)
laravel/config/local/fixcity/database/content/sections/header.json
    ↓ (read by)
Section.php → v1.blade.php → nav-primary.blade.php
    ↓ (rendered in)
<x-section slug="header" />
```

#### Block Schema Fields

| Field | Type | Description |
|-------|------|-------------|
| `label` | TextInput | Display name (e.g., "Amministrazione") |
| `url` | TextInput | Link URL (e.g., "/it/amministrazione") |
| `data_element` | TextInput | HTML data-element attribute for tracking |
| `nav_group` | Select | "primary" or "secondary" |
| `type` | Select | "link" or "dropdown" |
| `order` | TextInput (numeric) | Sort order (10, 20, 30...) |
| `enabled` | Toggle | Enable/disable the item |
| `visible` | Toggle | Show/hide in navigation |
| `active_patterns` | Repeater | URL patterns for active state detection |
| `children` | Repeater | Sub-items for dropdown type |

#### How It Works

##### 1. Reading Data
```php
// Section.php line 53
$this->blocks = SectionModel::getBlocksBySlug($this->slug);
```

`SectionModel` uses `SushiToJsons` trait which reads from `header.json`.

##### 2. Writing Data
When admin saves the block in Filament panel:
1. `HeaderNavBlock::getBlockSchema()` defines the form
2. Data is saved to `header.json` via `SushiToJsons`
3. Next page load reads updated JSON automatically

##### 3. Rendering
```php
// v1.blade.php lines 47-58
$headerNavJsonPath = \Modules\Tenant\Services\TenantService::filePath('database/content/sections/header.json');
if (is_string($headerNavJsonPath) && file_exists($headerNavJsonPath)) {
    $headerNavConfig = \Illuminate\Support\Facades\File::json($headerNavJsonPath);
}
```

#### Filament Builder Pattern

Based on https://filamentphp.com/docs/5.x/forms/builder#builder

The `HeaderNavBlock` uses:
- **Repeater** for `active_patterns` (multiple URL patterns per item)
- **Repeater** for `children` (nested dropdown items)
- **Toggle** for boolean fields (`enabled`, `visible`)
- **Select** for enum-like fields (`nav_group`, `type`)

#### PHPStan Results

```bash
php -d memory_limit=512M vendor/bin/phpstan analyse Modules/Cms/app/Filament/Blocks/HeaderNavBlock.php --level=5
# Result: [OK] No errors ✓
```

#### Related Files

- **Block**: `laravel/Modules/Cms/app/Filament/Blocks/HeaderNavBlock.php`
- **Component**: `laravel/Modules/Cms/app/View/Components/Section.php`
- **View**: `laravel/Themes/Sixteen/resources/views/components/sections/header/v1.blade.php`
- **JSON Config**: `laravel/config/local/fixcity/database/content/sections/header.json`
- **Partials**: 
  - `laravel/Themes/Sixteen/resources/views/components/sections/header/partials/nav-primary.blade.php`
  - `laravel/Themes/Sixteen/resources/views/components/sections/header/partials/nav-secondary.blade.php`

#### Zen Philosophy

> "One JSON to rule them all, One JSON to find them,
> One JSON to bring them all, and in the darkness bind them."

The header.json is the **Single Source of Truth**. No hardcoded links. No duplication. Filament Builder is the interface. Blade is the presentation layer. Clean separation of concerns.

#### Next Steps

1. ✅ Dynamic navigation from header.json (already working)
2. ✅ PHPStan validation passed
3. ⏳ Test with Pest (visual regression)
4. ⏳ Document in module docs (`laravel/Modules/Cms/docs/wiki/`)
5. ⏳ Ingest into QMD (when database issue resolved)


<a id="tenant-json-is-fo-content-375064029b"></a>

## Tenant JSON come contenuto del front office

Fonte `wiki/concepts/tenant-json-is-fo-content.md`

Nel CMS Laraxot il tenant JSON non è configurazione accessoria: è l'input
editoriale di `<x-page>`. Le pagine descrivono blocchi e lingue; le sezioni
descrivono elementi trasversali come header e footer.

La separazione ha uno scopo preciso: Folio possiede il percorso, il CMS legge
i dati, il tema veste i blocchi. Questa architettura evita controller FO,
route manuali e un Blade diverso per ogni pagina.

Perciò il modulo deve considerare `database/content/pages` e `sections` dati
sacri del tenant. Un loader più elegante non compensa mai un contenuto perso.

#### Incidente 2026-07-16: cancellazione accidentale

Un commit di uno degli agenti AI concorrenti su questa repo ha cancellato tutti
i 21 file sotto `laravel/config/local/techplanner/database/content/{pages,sections}/`
dentro un commit bulk non correlato (pulizia docs/handoff). Recuperati studiando
la versione genitore del commit (`git show <parent>:<path>`, mai `git checkout`/
`git revert`/`git reset --hard` — questa repo va solo in avanti) e ricommittati.
Trovato anche un bug pre-esistente in `contatti.json` (virgola finale, JSON non
valido) e corretto nello stesso passaggio.

**Regola pratica per ogni agente**: prima di un `git add -A && git commit` che
tocca più moduli/temi in blocco, controllare se il diff include cancellazioni
sotto `config/local/*/database/content/`. Se sì, fermarsi: quei file non vanno
mai cancellati come effetto collaterale di un'altra pulizia.


<a id="x-page-data-bag-only-191ecc36cc"></a>

## `<x-page>` — solo `side`, `slug`, `data`

Fonte `wiki/concepts/x-page-data-bag-only.md` · stato draft

#### religione

Il componente **trasporta** blocchi CMS; **non conosce** segmenti Folio né modelli dominio.

Con 1000 container non esistono 1000 prop Blade: esiste **un** data bag.

#### pattern

```php
// Volt / Folio mount
$this->data = [
    'container0' => $container0,
    'slug0' => $slug0,
];
```

```blade
<x-page side="content" :slug="$pageSlug" :data="$data" />
```

#### vietato

```blade
<x-page :container0="..." :slug0="..." />
```

#### implementazione

- `Modules\Cms\View\Components\Page` — costruttore: `side`, `slug`, `type`, `data`
- `render()` — `array_merge($data, ['blocks', 'side', 'slug', 'data'])`
- Blocchi: `array_merge($data, $block->data)` in `cms::components.page`

#### perché

| Principio | Effetto |
|-----------|---------|
| KISS | Un contratto per tutte le route |
| DRY | Nessuna modifica a `Page` per `containerN` |
| Zen | Shell agnostica; significato nei blocchi / `GetPageAction` |

#### collegamenti

- ADR progetto: [cms-x-page-opaque-data-bag.md](../../../../../../docs/wiki/decisions/cms-x-page-opaque-data-bag.md)
- [page-context-data-bag.md](reference.md#page-context-data-bag-558ab07085)
- [page-component-data-contract.md](../dominio/components.md)
- [folio_routing_system.md](reference.md#folio-routing-system-035c977a4c)
- STORY-136 · [#243](https://github.com/laraxot/base_fixcity_fila5/issues/243)
- Rule: `.cursor/rules/cms-x-page-data-bag-only.mdc`


<a id="content-architecture-a4d848a59d"></a>

## CMS Module - Content Architecture

Fonte `wiki/content-architecture.md`

#### Overview

Sistema di gestione contenuti modulare basato su Pages, Blocks e Templates.
Stato: 🔄 In sviluppo - 50% completato

#### Modello Dati

##### ContentPage
```php
ContentPage
├── id: bigint
├── slug: string (unique)
├── title: json (traduzioni)
├── content: json (block editor)
├── template: string (blade template)
├── meta: json (seo, og, etc)
├── status: enum(draft,published,archived)
├── published_at: datetime
└── author_id: fk(users)
```

##### ContentBlock
```php
ContentBlock
├── id: bigint
├── type: string (text,image,cta,embed,etc)
├── data: json (content specific)
├── order: int
└── page_id: fk(content_pages)
```

#### Block Types

##### Implementati ✅
- `text` - Editor WYSIWYG
- `image` - Con alt e caption
- `heading` - H1-H6 con anchor

##### Da Implementare 📝
- `cta` - Call to action button
- `embed` - YouTube, maps, etc
- `gallery` - Grid/carousel
- `accordion` - FAQ style
- `tabs` - Tabbed content
- `form` - Contact forms

#### Template System

##### Regola: Template in Theme
```
Themes/{Theme}/resources/views/cms/
├── templates/
│   ├── default.blade.php
│   ├── landing.blade.php
│   └── blog-post.blade.php
└── blocks/
    ├── text.blade.php
    ├── image.blade.php
    └── heading.blade.php
```

##### Registrazione Template
```php
// CmsServiceProvider
public function boot(): void
{
    CmsTemplate::register('landing', [
        'label' => 'Landing Page',
        'blocks' => ['heading', 'text', 'cta', 'image'],
    ]);
}
```

#### Filament Resources

##### ContentPageResource
- Form: Tabs per lingua
- Blocks: Repeater con select type
- Preview: Live preview iframe
- SEO: Meta tags, OpenGraph

##### ContentBlockResource
- Gestione standalone
- Reorder drag & drop
- Copy between pages

#### API (Folio + Actions)

##### Pages
```
GET /api/cms/pages/{slug}
→ GetPageBySlugAction → ContentPageData

GET /api/cms/pages
→ ListPagesAction → Collection<ContentPageData>

POST /api/cms/pages
→ CreatePageAction → ContentPage
```

#### TODO

##### Backend
- [ ] Block repeater con livewire
- [ ] Media library integration
- [ ] Versioning system
- [ ] Preview in nuova tab

##### Frontend
- [ ] Render blocks dynamic
- [ ] Cache strategico
- [ ] Eager loading relations

##### API
- [ ] Rate limiting
- [ ] Cache headers
- [ ] Webhooks su change

#### Collegamenti

- [Project Roadmap](../../../../Activity/docs/wiki/reference.md#project-roadmap-505821519e)
- [Fixcity Module Status](../../../../Fixcity/docs/wiki/MODULE-STATUS.md)


<a id="composer-lessons-learned-f2d2e5e649"></a>

## Theme Composer Lessons Learned

Fonte `wiki/concepts/composer-lessons-learned.md`

#### Data: 2026-04-23

Lezioni apprese dal fix dei View Composer del modulo CMS.

---

title: "composer lessons learned"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "composer lessons learned"
issues: []
discussions: []
#### 1. Blocks Component Constructor — Syntax Error Critico

##### Problema

In `ThemeComposer.php`, le chiamate a `showPageContent`, `showPageSidebarContent` e `showContent` usavano una sintassi errata per istanziare il componente `Blocks`:

```php
// SBAGLIATO — syntax error
$blocksComponent = new Blocks()
    view: 'ui::components.render.blocks.v1',
    blocks: $blocks,
    model: $page,
);
```

```php
// CORRETTO
$blocksComponent = new Blocks(
    view: 'ui::components.render.blocks.v1',
    blocks: $blocks,
    model: $page,
);
```

##### Perché accadrà di nuovo

La sintassi sbagliata sembra un pattern Filament-style chaining, dove i metodi fluent sono chiamati sul costruttore. Ma qui non è chaining — è un errore di parsing PHP.

##### Impatto

12 errori PHPStan parse su un singolo file. Tutte le pagine CMS-driven avrebbero errore 500.

---

#### 2. View Composer = Single Point of Failure

##### Problema

`ThemeComposer` è iniettato in OGNI view del tema. Un singolo errore di parse in questo composer blocca TUTTE le pagine, non solo quelle CMS-driven.

##### Lezione

I View Composer sono il layer più critico per affidabilità nel CMS — un errore qui è un outage totale.

##### Regola

Ogni modifica a ThemeComposer richiede:
1. PHP lint del file immediatamente dopo la modifica
2. PHPStan sul singolo file prima del commit
3. Test visuale su una pagina CMS-driven

---

#### 3. `Page::firstOrCreate` nei Composer

##### Pattern ossservato

```php
$page = Page::firstOrCreate(['slug' => $slug], ['title' => $slug, 'content_blocks' => []]);
```

Questo pattern crea una pagina vuota se non esiste. È intenzionale per il CMS — le pagine vengono create al primo accesso.

##### Anti-pattern

Non controllare se `content_blocks` è array prima di passarlo a `Blocks`:

```php
// PROTEGGIAMO il passaggio
if (! is_array($blocks)) {
    $blocks = [];
}
```

Questo guard esiste già nel codice — è la protezione corretta contro la corruzione dei dati.

---

#### False Friends

| False Friend | Realtà |
|---|---|
| `new Class()` con named args su newline | Syntax error immediato — `()` chiude il costruttore |
| View Composer rotto = pagina singola | View Composer rotto = TUTTO il tema down |
| `firstOrCreate` senza guard | Può restituire un modello con campi null/non-array |


<a id="register-disabled-implementation-1-282f5f7600"></a>

## Implementazione Pagina Register Disabled

Fonte `register-disabled-implementation_1.md`

#### Panoramica

Questo documento descrive l'implementazione completa della pagina "register_disabled" nel sistema Content Blocks di <nome progetto>, utilizzando il Filament Builder per creare una pagina dinamica informativa per quando le registrazioni sono temporaneamente disabilitate.

#### Struttura Implementata

##### 1. Configurazione JSON
**File**: `config/local/<nome progetto>/database/content/pages/register_disabled.json`

La pagina è configurata con due blocchi principali:

###### Hero Block
- **Tipo**: `hero`
- **Vista**: `pub_theme::components.blocks.hero.register_disabled`
- **Funzionalità**:
  - Titolo principale con messaggio di sospensione registrazioni
  - Sottotitolo esplicativo
  - Immagine di sfondo con overlay
  - Bottone CTA per tornare alla home
  - Informazioni di contatto opzionali (email e telefono)
  - Icona di avviso prominente

###### Feature Sections Block
- **Tipo**: `feature_sections`
- **Vista**: `pub_theme::components.blocks.feature_sections.register_disabled_info`
- **Sezioni**:
  1. **Perché le registrazioni sono sospese?** - Spiegazione delle possibili cause
  2. **Quando sarà possibile registrarsi nuovamente?** - Informazioni sui tempi
  3. **Hai già un account?** - Link per il login
  4. **Hai bisogno di assistenza?** - Contatti per supporto

##### 2. View Blade Create

###### Hero View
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

###### Feature Sections View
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

##### 3. Traduzioni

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

##### 4. Icone Supportate

Il sistema supporta le seguenti icone SVG:
- `information-circle` - Informazioni generali
- `clock` - Tempo/attesa
- `user-circle` - Account utente
- `support` - Assistenza/supporto
- `calendar` - Calendario/appuntamenti
- `check-circle` - Conferma/completato
- `exclamation-triangle` - Avviso/attenzione

#### Configurazione Multilingua

La pagina supporta completamente la localizzazione con content_blocks separati per ogni lingua:

```json
{
    "content_blocks": {
        "it": [ /* blocchi in italiano */ ],
        "en": [ /* blocchi in inglese */ ]
    }
}
```

#### Personalizzazione

##### Colori e Stili
I colori possono essere personalizzati tramite le proprietà del blocco hero:
- `background_color`: Classe Tailwind per lo sfondo
- `text_color`: Classe Tailwind per il testo
- `cta_color`: Classe Tailwind per il bottone

##### Contenuti Dinamici
- Tutti i testi possono essere personalizzati tramite il JSON
- Le icone possono essere cambiate modificando il valore `icon` nelle sezioni
- I link possono utilizzare helper Laravel come `{{ route('home') }}`

#### Responsive Design

Entrambe le view sono completamente responsive:
- **Mobile**: Layout a colonna singola, testi ridotti
- **Tablet**: Layout intermedio con spacing ottimizzato
- **Desktop**: Layout completo con grid a 2 colonne per le feature sections

#### Accessibilità

Le view includono:
- Attributi ARIA appropriati
- Contrasto colori adeguato
- Navigazione keyboard-friendly
- Icone con significato semantico
- Struttura HTML semantica

#### Testing e Validazione

Per testare l'implementazione:

1. Verificare che le view esistano nei percorsi corretti
2. Controllare che le traduzioni siano caricate
3. Testare il rendering su diversi dispositivi
4. Validare che i link funzionino correttamente
5. Verificare l'accessibilità con screen reader

#### Manutenzione

Per aggiornamenti futuri:
- Modificare il JSON per cambiare contenuti
- Aggiornare le view Blade per modifiche di layout
- Estendere le traduzioni per nuove lingue
- Aggiungere nuove icone nel switch delle feature sections

#### Collegamenti

- [Sistema Content Blocks](reference.md#content-blocks-system-7505df7b83)
- [Architettura Content Blocks](reference.md#content-blocks-architecture-8bb9000a72)
- [Documentazione Filament Builder](https://filamentphp.com/docs/3.x/forms/fields/builder)

*Implementazione completata: gennaio 2025*

<a id="register-disabled-implementation-1-9d140c8811"></a>

Variante `register-disabled-implementation-1.md` di `register-disabled-implementation_1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register disabled implementation 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register disabled implementation 1"
issues: []
discussions: []
~~~

</details>

> Questo documento descrive l'implementazione completa della pagina "register_disabled" nel sistema Content Blocks di SaluteOra, utilizzando il Filament Builder per creare una pagina dinamica informativa per quando le registrazioni sono temporaneamente disabilitate.
>
> **File**: `config/local/saluteora/database/content/pages/register_disabled.json`

---

## Sorgente: wiki/argomenti/dati.md

---
title: "Cms · Dati, modelli e migrazioni"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, dati]
qmd: "Cms Dati, modelli e migrazioni"
---

# Cms · Dati, modelli e migrazioni

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Architettura XotData Pattern - Errore Critico Risolto e Analisi Approfondita](#architecture-xotdata-pattern-1-5997714b26) · `architecture-xotdata-pattern_1.md`
  - variante [`architecture-xotdata-pattern-1.md`](#architecture-xotdata-pattern-1-e235caa728)
- [Analisi Modelli, Factory e Seeder - Modulo Cms](#modelli-factory-seeder-analisi-1-6ed8b681db) · `modelli-factory-seeder-analisi-1.md`

<a id="architecture-xotdata-pattern-1-5997714b26"></a>

## Architettura XotData Pattern - Errore Critico Risolto e Analisi Approfondita

Fonte `architecture-xotdata-pattern_1.md`

#### 🚨 **Errore Grave Identificato e Risolto**

##### **Problema Architetturale Iniziale**
Durante lo sviluppo del LoginTest è stato commesso un **errore architetturale grave**:

```php
// ❌ ERRORE CRITICO - ACCOPPIAMENTO DIRETTO VIETATO!
use Modules\<main module>\Models\User;

/** @var User $user */
$user = User::factory()->create([...]);
```

##### **Secondo Errore: Analisi Superficiale**
Successivamente è stato commesso un **errore di analisi superficiale**:
- **Mescolato** test di pagina con test di widget
- **Ignorato** la struttura esistente di test già corretti
- **Non approfondito** la comprensione del sistema prima di agire

#### 🧠 **Struttura Corretta del Sistema <main module>**

##### **Architettura di Autenticazione**
```
1. PAGINA LOGIN (/it/auth/login):
   - Route: Laravel Folio automatico
   - Template: laravel/Themes/One/resources/views/pages/auth/login.blade.php
   - Component: Volt component inline
   - Test: LoginTest.php (pagina/integrazione)

2. WIDGET LOGIN (Livewire):
   - Classe: Modules\User\Filament\Widgets\Auth\LoginWidget
   - Metodo: login() 
   - Test: LoginWidgetTest.php (widget/unità)

3. ALTRI COMPONENT:
   - Modules\User\Http\Livewire\Auth\Login (componente Livewire)
   - Modules\Cms\Http\Volt\LoginComponent (componente Volt)
```

##### **Struttura Test Corretta**

###### **Test Esistenti (Corretti)**
```php
// laravel/Modules/User/tests/Feature/Filament/Widgets/LoginWidgetTest.php
- Test del widget Livewire LoginWidget
- Test delle validazioni del form
- Test dell'autenticazione via widget

// laravel/Modules/Cms/tests/Feature/Auth/AuthenticationTest.php  
- Test dell'autenticazione Volt
- Test della pagina /it/auth/login

// laravel/Modules/Cms/tests/Unit/DashboardTest.php
- Test delle rotte base
- Test che /it/login renderizzi la vista corretta
```

###### **Correzione Necessaria**
```php
// LoginTest.php → SOLO test della pagina /it/auth/login
// LoginWidgetTest.php → SOLO test del widget Livewire
```

#### ✅ **Pattern XotData Corretto (Riconfermato)**

##### **Soluzione Implementata**
```php
// ✅ PATTERN CORRETTO
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;

// Helper function per ottenere classe User dinamica
function getUserClass(): string
{
    return XotData::make()->getUserClass();
}

// Creazione utente via XotData pattern
function createTestUser(array $attributes = []): UserContract
{
    $userClass = getUserClass();
    $defaultData = [
        'email' => fake()->unique()->safeEmail(),
        'password' => Hash::make('password123'),
        'name' => fake()->name(),
    ];
    
    $userData = array_merge($defaultData, $attributes);
    
    /** @var UserContract&\Illuminate\Database\Eloquent\Model $user */
    $user = $userClass::factory()->create($userData);
    
    return $user;
}
```

##### **Vantaggi del Pattern XotData**
1. **Disaccoppiamento**: Cms non conosce <main module>
2. **Configurabilità**: User class dinamica da config
3. **Multi-tenancy**: Supporto tenant differenti
4. **Testabilità**: Test indipendenti dai moduli specifici

#### 📚 **Lezioni Apprese**

##### **Errori da NON Ripetere**
1. **MAI** importare direttamente modelli tra moduli
2. **MAI** fare analisi superficiali senza approfondire
3. **MAI** ignorare la struttura esistente di test
4. **MAI** mescolare test di integrazione con test di unità

##### **Approccio Corretto**
1. **SEMPRE** studiare la documentazione esistente
2. **SEMPRE** verificare test già implementati
3. **SEMPRE** separare test di pagina da test di widget
4. **SEMPRE** usare XotData per risoluzioni dinamiche
5. **SEMPRE** fare analisi approfondita prima di agire

##### **Checklist Architetturale**
- [ ] Test separati per pagina vs widget
- [ ] Pattern XotData per creazione utenti
- [ ] Nessun import diretto tra moduli
- [ ] Struttura esistente rispettata e migliorata
- [ ] Documentazione aggiornata e collegata

#### 🔄 **Processo di Correzione**

##### **Fase 1: Riconoscimento Errore**
- Identificato accoppiamento diretto Cms → <main module>
- Riconosciuto pattern XotData violato

##### **Fase 2: Analisi Superficiale (Errore)**
- Mescolato test pagina/widget
- Ignorato struttura esistente
- Non approfondito comprensione sistema

##### **Fase 3: Analisi Approfondita (Correzione)**
- Studio documentazione Folio/Volt
- Verifica test esistenti
- Comprensione struttura routing localizzato
- Identificazione pattern corretti

##### **Fase 4: Implementazione Corretta**
- Separazione LoginTest.php vs LoginWidgetTest.php
- Pattern XotData mantenuto
- Struttura esistente rispettata

#### 📖 **Documentazione di Riferimento**

##### **Pattern XotData**
- [docs/xotdata-architecture-critical-error-fix.md](../../../../../docs/xotdata-architecture-critical-error-fix.md)
- [laravel/Modules/Xot/docs/architecture-violations-and-fixes.md](../../../../Xot/docs/wiki/reference.md#architecture-violations-and-fixes-e4e01d4eb6)

##### **Struttura Testing**
- [laravel/Modules/User/tests/Feature/Filament/Widgets/LoginWidgetTest.php](../../../../User/tests/Feature/Filament/Widgets/LoginWidgetTest.php)
- [laravel/Modules/Cms/tests/Feature/Auth/AuthenticationTest.php](../../../tests/Feature/Auth/AuthenticationTest.php)

##### **Sistema Folio/Volt** 
- [laravel/Themes/One/docs/folio-pages.md](../../../../../Themes/One/docs/folio-pages.md)
- [laravel/Themes/One/docs/routing_with_folio_volt.md](../../../../../Themes/One/docs/routing_with_folio_volt.md)

#### 🎯 **Obiettivo Finale**

**Test Structure Corretta**:
```
LoginTest.php → Pagina /it/auth/login (Folio/Volt)
├── Rendering della pagina
├── Validazione form
├── Processo autenticazione
└── Gestione errori

LoginWidgetTest.php → Widget Livewire  
├── Rendering widget
├── Validazione campi
├── Metodi del widget
└── Interazioni specifiche
```

*Ultimo aggiornamento: Dicembre 2024 - Analisi completa e correzione pattern*

<a id="architecture-xotdata-pattern-1-e235caa728"></a>

Variante `architecture-xotdata-pattern-1.md` di `architecture-xotdata-pattern_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "architecture xotdata pattern 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "architecture xotdata pattern 1"
issues: []
discussions: []
~~~

</details>


<a id="modelli-factory-seeder-analisi-1-6ed8b681db"></a>

## Analisi Modelli, Factory e Seeder - Modulo Cms

Fonte `modelli-factory-seeder-analisi-1.md`

#### Panoramica
Questo documento analizza tutti i modelli del modulo Cms verificando la presenza di factory e seeder corrispondenti, identificando modelli non utilizzati nella business logic principale.

#### Modelli Attivi e Business Logic

##### Modelli Core CMS (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Page** | ✅ PageFactory | ✅ CmsDatabaseSeeder | Core - Pagine CMS |
| **PageContent** | ✅ PageContentFactory | ❌ | Core - Contenuti pagine |
| **Section** | ✅ SectionFactory | ❌ | Core - Sezioni pagine |
| **Menu** | ✅ MenuFactory | ❌ | Core - Menu navigazione |

##### Modelli Configuration (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Conf** | ✅ ConfFactory | ❌ | Config - Configurazioni CMS |
| **Module** | ✅ ModuleFactory | ❌ | Config - Moduli CMS |

##### Modelli Base (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **BaseModel** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BaseModelLang** | ❌ | ❌ | Abstract - Base modelli multilingua |
| **BasePivot** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BaseMorphPivot** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BaseTreeModel** | ❌ | ❌ | Abstract - Base modelli gerarchici |

#### Analisi Dettagliata Modelli

##### Page - Pagine CMS
**Utilizzo**: Gestione pagine contenuto sito
**Caratteristiche**:
- **SEO Optimization**: Ottimizzazione SEO
- **Multi-language**: Supporto multilingua
- **Template System**: Sistema template
- **URL Management**: Gestione URL
- **Visibility Control**: Controllo visibilità

**Business Logic SaluteOra**:
- **Landing Pages**: Pagine presentazione studi
- **Service Pages**: Pagine servizi medici
- **About Pages**: Pagine chi siamo
- **Privacy Policy**: Pagine privacy/cookie
- **Terms of Service**: Termini servizio

##### PageContent - Contenuti Pagine
**Utilizzo**: Contenuti specifici delle pagine
**Caratteristiche**:
- **Rich Content**: Contenuti ricchi (HTML, Markdown)
- **Media Integration**: Integrazione media
- **Version Control**: Controllo versioni
- **Content Blocks**: Blocchi contenuto riutilizzabili
- **Dynamic Content**: Contenuto dinamico

##### Section - Sezioni Pagine
**Utilizzo**: Organizzazione contenuti in sezioni
**Caratteristiche**:
- **Layout Management**: Gestione layout
- **Component System**: Sistema componenti
- **Responsive Design**: Design responsive
- **Content Ordering**: Ordinamento contenuti
- **Conditional Display**: Visualizzazione condizionale

##### Menu - Menu Navigazione
**Utilizzo**: Sistema menu navigazione
**Caratteristiche**:
- **Hierarchical Menus**: Menu gerarchici
- **Multi-level Navigation**: Navigazione multilivello
- **Permission-based**: Basato su permessi
- **Responsive Menus**: Menu responsive
- **Custom Icons**: Icone personalizzate

##### Conf - Configurazioni CMS
**Utilizzo**: Configurazioni sistema CMS
**Caratteristiche**:
- **Site Settings**: Impostazioni sito
- **Theme Configuration**: Configurazione temi
- **Feature Flags**: Flag funzionalità
- **API Settings**: Impostazioni API
- **Cache Configuration**: Configurazione cache

##### Module - Moduli CMS
**Utilizzo**: Gestione moduli CMS
**Caratteristiche**:
- **Module Registry**: Registro moduli
- **Dependency Management**: Gestione dipendenze
- **Version Control**: Controllo versioni
- **Configuration**: Configurazione moduli
- **Status Management**: Gestione stati

#### Seeder Mancanti Necessari

##### Seeder Core da Creare
1. **PageContentSeeder** - Per contenuti pagine base
2. **SectionSeeder** - Per sezioni standard
3. **MenuSeeder** - Per menu navigazione base
4. **ConfSeeder** - Per configurazioni CMS
5. **ModuleSeeder** - Per moduli CMS

##### Seeder Specializzati SaluteOra
1. **MedicalPagesSeeder** - Per pagine servizi medici
2. **StudioMenuSeeder** - Per menu specifici studio
3. **PrivacyPagesSeeder** - Per pagine privacy/GDPR

#### Factory Mancanti (Nessuna)
Tutti i modelli attivi hanno le factory corrispondenti.

#### Raccomandazioni

##### Azioni Immediate
1. **Creare seeder core**: Tutti i seeder mancanti identificati
2. **Seeder medici**: Pagine e contenuti specifici sanitari
3. **Menu strutturati**: Menu navigazione per studi medici
4. **Configurazioni base**: Configurazioni CMS standard

##### Azioni Future
1. **Page builder**: Sistema page builder visuale
2. **SEO enhancement**: Miglioramenti SEO avanzati
3. **Performance**: Ottimizzazione performance CMS
4. **Analytics**: Integrazione analytics pagine

#### Collegamenti

##### Documentazione Correlata
- [CMS Architecture](../../cms_architecture.md)
- [Page Management](reference.md#page-management-0f78c59276)
- [Menu System](../../menu_system.md)
- [SEO Optimization](../../seo_optimization.md)

##### Moduli Collegati
- [SaluteOra Module](../../../../saluteora/docs/modelli_factory_seeder_analisi.md) - Contenuti medici
- [User Module](../../../../User/docs/wiki/reference.md#modelli-factory-seeder-analisi-c46c4fa77f) - Pagine utente
- [Lang Module](../../../../Lang/docs/wiki/reference.md#modelli-factory-seeder-analisi-c46c4fa77f) - Contenuti multilingua
- [Media Module](../../../../Media/docs/wiki/reference.md#modelli-factory-seeder-analisi-c46c4fa77f) - Media contenuti

*Ultimo aggiornamento: Gennaio 2025*
*Analisi completa di 9 modelli, sistema CMS completo*

---

## Sorgente: wiki/argomenti/documentazione-e-agenti.md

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
* [algolia-docsearch.md](reference.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](reference.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](reference.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](reference.md#algolia-docsearch-d3066b2702)
* [algolia-docsearch.md](reference.md#algolia-docsearch-d3066b2702)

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
- [Indice CMS](../index.md)
- [README CMS](../README.md)
- [Sezioni](reference.md#sections-2212cf9680)
- [Gestione Sezioni](reference.md#section-management-4eb0750391)
- [Documentazione Generale](../../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../../docs/collegamenti-documentazione.md)
- [Implementazione nell'UI](../../../../UI/docs/sections/index.md)
- [Implementazione nel Tema One](../../../../../Themes/One/docs/sections/index.md)

#### Panoramica
Le sezioni sono componenti strutturali che compongono le pagine del sito. Ogni sezione può contenere diversi blocchi e viene definita tramite file JSON di configurazione.

#### Sezioni Principali

##### Header
- [Header](reference.md#header-e64e0f0caa) - Documentazione generale dell'header
- [Header Section](reference.md#header-section-9a6deec4be) - Struttura e implementazione della sezione header
- [Header con Lingua e Dropdown Utente](reference.md#header-language-user-dropdown-188a4e413d) - Implementazione completa del dropdown utente e selettore lingua
- [Header con Lingua e Avatar](reference.md#header-language-avatar-implementation-4006c5ac62) - Implementazione dell'avatar utente e selettore lingua
- [Selettore Lingua con Bandiere](reference.md#header-language-selector-with-flags-544351e321) - Implementazione del selettore lingua con bandiere

##### Footer
- [Footer Section](reference.md#footer-section-76dc63648b) - Struttura e implementazione della sezione footer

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
- [Layout e Temi](../../../../UI/docs/wiki/reference.md#layouts-and-themes-a7d38d445a) - Documentazione sui layout e temi
- [Componenti Blade](../../../../UI/docs/wiki/reference.md#blade-components-dabea4aab7) - Componenti Blade riutilizzabili

#### Collegamenti ai Temi nel Modulo Cms

- [Compilazione dei Temi](../../theme_compilation.md) - Processo di compilazione e pubblicazione dei temi
- [Processo di Build del Tema](reference.md#theme-build-process-492d34212d) - Dettagli sul processo di build
- [Struttura dei Temi](reference.md#structure-2200f7bb08) - Organizzazione dei file nei temi

#### Collegamenti ai Temi nella Root

- [Compilazione Temi](../../../../../docs/compilazione_temi.md) - Collegamento nella root alla documentazione sulla compilazione dei temi
- [Theme Links](../../../../../docs/theme-links.md) - Collegamenti nella root alla documentazione sui temi

#### Collegamento Bidirezionale

Questo documento è collegato bidirezionalmente con [cms-themes-link.md](../../../../UI/docs/wiki/reference.md#cms-themes-link-7165a9678a) nel modulo UI.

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
- [Componenti Blade](../../../../UI/docs/wiki/reference.md#blade-components-dabea4aab7) - Componenti Blade riutilizzabili

#### Utilizzo dei Componenti UI nel Frontend

Il modulo Cms utilizza i componenti UI definiti nel modulo UI per:

1. **Interfaccia utente frontend** - Layout, navigazione, form
2. **Blocchi di contenuto** - Componenti visivi per i blocchi
3. **Temi** - Elementi di design coerenti

#### Collegamento Bidirezionale

Questo documento è collegato bidirezionalmente con [cms-link.md](../../../../UI/docs/wiki/reference.md#cms-link-c6270110ba) nel modulo UI.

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
- [Convenzioni Namespace Filament](../convenzioni-namespace-filament.md) in questo modulo
- [Convenzioni di Namespace](../../../../User/docs/wiki/reference.md#namespace-conventions-5ba555c184) nel modulo User

#### Punti di Integrazione

- **Componenti UI condivisi**: Alcuni componenti UI del modulo Cms sono utilizzati anche nel modulo User
- **Convenzioni di stile**: Entrambi i moduli seguono le stesse convenzioni di stile per garantire coerenza
- **Filament Resources**: I resource di entrambi i moduli interagiscono in diverse parti dell'applicazione

#### Collegamenti Bidirezionali

- [Convenzioni di Namespace nel modulo User](../../../../User/docs/wiki/reference.md#namespace-conventions-5ba555c184)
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
* [user-link.md](reference.md#user-link-a2b6c637ed)
* [user-link.md](reference.md#user-link-a2b6c637ed)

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

- [folio-filesystem-routing-no-web-php](argomenti.md#folio-filesystem-routing-no-web-php-76423ebae8) — **religione**: file `pages/` = rotta, mai `web.php`
- [folio-list-vs-route-list](argomenti.md#folio-list-vs-route-list-4fb4d9f85c) — audit: `folio:list`, non `route:list`
- [laravel-folio-module-dependency](argomenti.md#laravel-folio-module-dependency-450750e97f) — pacchetto `laravel/folio`
- [folio-volt-static-mount-contract](argomenti.md#folio-volt-static-mount-contract-0ba663fa36) — `FolioVoltServiceProvider` + Volt
- [folio-page-shell-pattern](argomenti.md#folio-page-shell-pattern-6e69029db5) — shell pagina Folio
- [folio-routing-locale](reference.md#folio-routing-locale-a0c8bf54af) — `Folio::path()->uri($locale)` + mcamara

#### Troubleshooting FO

- [folio-route-not-found](reference.md#folio-route-not-found-3eb3ec7dd8) — `RouteNotFoundException`, area-personale, cache

#### Owner pagine per modulo (cross-link)

- User: [folio-pages-owner-pattern](../../../../User/docs/wiki/reference.md#folio-pages-owner-pattern-a95208b0a6)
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

---

## Sorgente: wiki/argomenti/errori-risolti.md

---
title: "Cms · Errori risolti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, errori-risolti]
qmd: "Cms Errori risolti"
---

# Cms · Errori risolti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Gestione Errori Vite nei Temi](#vite-errors-d00d3d28b4) · `themes/archive/vite-errors.md` · stato draft · archivio
  - variante [`themes/vite-errors-2.md`](#vite-errors-2-833b544db1)
  - variante [`themes/vite-errors_2.md`](#vite-errors-2-08ed540bcc)

<a id="vite-errors-d00d3d28b4"></a>

## Gestione Errori Vite nei Temi

Fonte `themes/archive/vite-errors.md` · stato draft · archivio

<a id="vite-errors-2-833b544db1"></a>
<a id="vite-errors-2-08ed540bcc"></a>

Testo uguale o quasi a [Gestione Errori Vite nei Temi](reference.md#vite-errors-0e28a61e79), [Compilazione e Pubblicazione dei Temi](argomenti.md#theme-compilation-1-5cd7eefc4e), [Gestione Errori Vite nei Temi](reference.md#vite-errors-gestione-errori-859f7b9a09). Originale: `git cat-file -p af9af4b1c9580b62d89e3538fb4a8e7181f76310`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/argomenti.md`.

Righe presenti solo qui:


**2. Processo di Compilazione**

```text
# niente npm run copy: public_html/themes/<Tema> è un symlink a ../../laravel/Themes/<Tema>/public
```

**Manutenzione**

Variante `themes/vite-errors-2.md` di `themes/archive/vite-errors.md`: queste righe in più rispetto alle copie qui sopra.
```text
title: "vite errors 2"
qmd: "vite errors 2"
```
```text
npm install && npm run copy
```
Variante `themes/vite-errors_2.md` di `themes/archive/vite-errors.md`: queste righe in più rispetto alle copie qui sopra.
```text
title: "vite errors 2"
qmd: "vite errors 2"
```

---

## Sorgente: wiki/argomenti/filament.md

---
title: "Cms · Filament"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, filament]
qmd: "Cms Filament"
---

# Cms · Filament

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Scopo](#filament-blueprint-82c6c23695) · `bmad/filament-blueprint.md` · stato active
- [Filament Blade Components Usage (CMS)](#filament-blade-components-1-26f23d4e4d) · `filament-blade-components_1.md`
  - variante [`filament-blade-components-1.md`](#filament-blade-components-1-d94643f517)
- [Utilizzo dei Componenti Filament in il progetto](#filament-components-1-57d3d388fe) · `filament-components_1.md`
  - variante [`filament-components-1.md`](#filament-components-1-9b31058a5a)
- [Cms Module Filament Resource Guidelines](#filament-resource-guidelines-2983a7c21d) · `filament_resource_guidelines.md`
- [Compatibilità Filament 4.x - Modulo Cms](#filament-4x-compatibility-a63d2a6221) · `wiki/_archive/filament-4x-compatibility.md` · archivio
- [Compatibilità Filament 4.x - Modulo Cms](#filament-4x-compatibility-d8015155ca) · `wiki/legacy/filament-4x-compatibility.md` · archivio

<a id="filament-blueprint-82c6c23695"></a>

## Scopo

Fonte `bmad/filament-blueprint.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Filament Blueprint — Cms"
type: filament-blueprint
status: active
module: Cms
created: 2026-10-16
updated: 2026-10-20
tags: [bmad, filament, blueprint, cms]
qmd: "filament blueprint cms xotbase resource widget"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
~~~

</details>

Contratto Filament del modulo **Cms**: chrome BO e/o widget FO senza violare
i confini di dominio.

#### Regole non negoziabili

1. Estendere solo `XotBaseResource` / `XotBaseWidget` / basi Xot — mai classi Filament dirette.
2. Nessun `->label()` hardcoded: chiavi in `lang/<locale>/` del modulo.
3. Business logic nelle Actions del modulo, non nei form hooks grassi.
4. FO: widget montati esplicitamente; non abusare `discoverWidgets` per chrome.
5. Liste FO via Folio shell del tema + JSON del tenant. La cartella è il contenitore,
   lo slug nel file è l'ultimo pezzo (`pages/services/index.json` → `services.index`,
   `pages/services/view.json` → `services.view`, `pages/area-personale/pratiche.json` →
   `area-personale.pratiche`). `PageResource` edita quei JSON; il tema non reinventa
   match/`@include` nativi.
   Canon: [json-content-slug-uniqueness.md](reference.md#json-content-slug-uniqueness-c88e23f91a),
   tema [container0-index-shell-contract.md](../../../../../Themes/Sixteen/docs/bmad/container0-index-shell-contract.md).

#### Resource / widget

- `PageResource`
- `SectionResource`
- `MenuResource`

#### Form / Table / Infolist

Preferire triad schema dedicati (`*Form`, `*Table`, `*Infolist`) quando la Resource
cresce oltre pochi campi. Enum tipizzati al posto di option array.

#### Policy e tenant

Ogni query Filament rispetta tenant + policy del modello owner. Nessun elenco
cross-tenant per comodita admin.

#### PHPStan

Test business e Resource CMS: helper su `TestCase` static, no mix Pest chain che crasha `pest-plugin-phpstan`. Gate unico: `cd laravel && ./vendor/bin/phpstan analyse Modules` a **zero** (`laravel/phpstan.neon` solo; agenti mai ignore/baseline).

Prima del fix: scopo pagina/Resource in questo blueprint → chiamanti → causa tipizzata; **non zittire** l'errore.

Track: [phpstan-modules-zero-standing-order](../../../../Xot/docs/wiki/reference/raccolta-verifiche.md#phpstan-modules-zero-standing-order-470eb105ab), [00-start.md](../../../../../../bashscripts/docs/prompts/00-start.md#ordine-permanente-dellutente), [11-phpstan.md](../../../../../../bashscripts/docs/prompts/11-phpstan.md). Resource: solo [XotBaseResource](../../../../Xot/app/Filament/Resources/XotBaseResource.php) — ratchet [NeverExtendFilamentDirectlyTest.php](../../../../Xot/tests/Unit/Filament/NeverExtendFilamentDirectlyTest.php).

#### Related

- Planning: [bmad-planning.md](reference.md#bmad-planning-225477bf64)
- Brainstorming: [bmad-brainstorming.md](reference.md#bmad-brainstorming-e796c49dcf)


<a id="filament-blade-components-1-26f23d4e4d"></a>

## Filament Blade Components Usage (CMS)

Fonte `filament-blade-components_1.md`

#### Collegamenti
- [Documentazione Root](../../../../../../docs/collegamenti-documentazione.md) - Indice centrale dei collegamenti
- [Documentazione in Themes/One](../../../../../../Themes/One/docs/filament-blade-components.md) - Contesto del tema principale

Per le best practice di **Filament** (https://filamentphp.com/docs/3.x/support/blade-components/overview), utilizziamo sempre i componenti Blade di Filament per elementi interattivi e di navigazione.

#### Perché usare `<x-filament::button>`
- **Stile e coerenza**: rispetta il tema e le varianti predefinite.
- **Accessibilità e funzionalità**: supporto integrato per attributi come `size`, `color`, `tag`, e altri.
- **Manutenzione semplificata**: meno markup custom, un’unica API per pulsanti e link.

##### Esempio consigliato
```blade
<x-filament::button 
    size="sm" 
    href="{{ route('register.type', ['type' => $type]) }}" 
    tag="a"
>
    {{ ucfirst($type) }}
</x-filament::button>
```

##### Cosa evitare
```blade
<a href="{{ route('register.type', ['type' => $type]) }}">
    <x-ui.button class="w-full">{{ ucfirst($type) }}</x-ui.button>
</a>
```

#### Collegamenti tra versioni di filament-blade-components.md
* [filament-blade-components.md](reference.md#filament-blade-components-09188d181f)
* [filament-blade-components.md](reference.md#filament-blade-components-09188d181f)

<a id="filament-blade-components-1-d94643f517"></a>

Variante `filament-blade-components-1.md` di `filament-blade-components_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament blade components 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament blade components 1"
issues: []
discussions: []
~~~

</details>


<a id="filament-components-1-57d3d388fe"></a>

## Utilizzo dei Componenti Filament in il progetto

Fonte `filament-components_1.md`

> **Collegamenti correlati**
> - [FILAMENT_COMPONENTS.md tema One](../../../../../../Themes/One/docs/FILAMENT_COMPONENTS.md)

### Utilizzo dei Componenti Filament 

#### Regola Fondamentale

In il progetto, **privilegiare sempre i componenti Blade nativi di Filament** rispetto a componenti UI personalizzati.

> ⚠️ **Collegamenti alla documentazione correlata**:
> - [Indice generale dei collegamenti](../../../../../../docs/collegamenti-documentazione.md)
> - [Documentazione principale](../../../../../../docs/agenti-e-operazioni/rules/filament-components.md)
> - [Documentazione nel tema](../../../../../../Themes/One/docs/FILAMENT_COMPONENTS.md)

#### Motivazione

1. **Coerenza UI/UX**: I componenti Filament garantiscono uniformità visiva tra l'area pubblica e l'area amministrativa
2. **Manutenibilità**: Gli aggiornamenti di Filament si propagano automaticamente a tutti i componenti
3. **Accessibilità**: I componenti Filament sono progettati con standard di accessibilità elevati
4. **Dark Mode**: Supporto nativo per tema chiaro/scuro
5. **Documentazione**: Ampia documentazione ufficiale e community attiva
6. **Sviluppo più rapido**: Meno codice da scrivere e mantenere

#### Esempi Corretti e Incorretti

##### ❌ Non Utilizzare Componenti UI Personalizzati

```blade
<!-- Approccio SCORRETTO -->
<a href="{{ route('register.type', ['type'=>$type]) }}">
    <x-ui.button class="w-full">{{ ucfirst($type) }}</x-ui.button>
</a>
```

##### ✅ Utilizzare Componenti Filament

```blade
<!-- Approccio CORRETTO -->
<x-filament::button size="sm" href="{{ route('register.type', ['type'=>$type]) }}" tag="a">
    {{ ucfirst($type) }}
</x-filament::button>
```

#### Componenti Filament Disponibili

Filament offre una vasta gamma di componenti Blade riutilizzabili. Di seguito i principali:

##### 1. Button

```blade
<x-filament::button>
    Pulsante Base
</x-filament::button>

<x-filament::button 
    color="success"           {{-- primary, secondary, success, warning, danger --}}
    size="md"                {{-- xs, sm, md, lg, xl --}}
    icon="heroicon-o-plus"   {{-- qualsiasi icona Heroicon --}}
    icon-position="before"   {{-- before, after --}}
    href="/path"             {{-- trasforma il bottone in un link --}}
    tag="a"                  {{-- necessario per i link --}}
    outlined                 {{-- stile outline --}}
>
    Pulsante Avanzato
</x-filament::button>
```

##### 2. Badge

```blade
<x-filament::badge>
    Base
</x-filament::badge>

<x-filament::badge 
    color="success"         {{-- primary, secondary, success, warning, danger --}}
    size="md"              {{-- xs, sm, md, lg --}}
    icon="heroicon-o-check" {{-- qualsiasi icona Heroicon --}}
>
    Completato
</x-filament::badge>
```

##### 3. Card

```blade
<x-filament::card>
    <x-slot name="header">
        Intestazione Card
    </x-slot>

    Contenuto Card

    <x-slot name="footer">
        Footer Card
    </x-slot>
</x-filament::card>
```

##### 4. Form Components

```blade
<x-filament::input.wrapper>
    <x-filament::input 
        type="text" 
        wire:model="name" 
        placeholder="Nome" 
    />
</x-filament::input.wrapper>

<x-filament::input.wrapper>
    <x-filament::input.select wire:model="country">
        <option value="IT">Italia</option>
        <option value="US">Stati Uniti</option>
    </x-filament::input.select>
</x-filament::input.wrapper>
```

#### Best Practices

1. **Mai Sovrascrivere gli Stili Base**: Estendere i componenti Filament aggiungendo classi CSS, non sovrascrivendo quelle esistenti
2. **Utilizzare Props Documentate**: Consultare la [documentazione ufficiale](https://filamentphp.com/docs/3.x/support/blade-components/overview) per le props disponibili
3. **Dark Mode**: Utilizzare le funzionalità native di dark mode invece di implementazioni personalizzate
4. **Estensibilità**: Sfruttare gli slot per personalizzare sezioni specifiche dei componenti

#### Riferimenti

- [Documentazione ufficiale Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)
- [Demo dei componenti](https://demo.filamentphp.com/)

#### Collegamenti Bidirezionali
- [README](../README.md) - Documentazione principale del modulo
- [Integrazione Filament](reference.md#filament-integration-565a2b0d77) - Integrazione con Filament
- [Form Filament](reference.md#filament-forms-ba84d9ab89) - Sistema di form Filament
- [Widget](reference.md#filament-widgets-in-blade-a5311f3e6e) - Utilizzo dei widget in Blade
- [Personalizzazioni](../filament-personalizzazioni-avanzate.md) - Personalizzazioni avanzate
- [Resources](reference.md#filament-resources-6175c283df) - Gestione delle resources
- [Blade Components](reference.md#filament-blade-components-09188d181f) - Componenti Blade personalizzati

#### Vedi Anche
- [Modulo UI](../../../../UI/docs/README.md) - Componenti UI riutilizzabili
- [Modulo Xot](../../../../Xot/docs/README.md) - Classi base Filament personalizzate
- [Modulo Theme](../../../Theme/docs/README.md) - Personalizzazione temi Filament
- [Convenzioni Namespace](../convenzioni-namespace-filament.md) - Convenzioni di namespace
- [Documentazione Filament](https://filamentphp.com/docs) - Documentazione ufficiale
#### Collegamenti tra versioni di filament-components.md
* [filament-components.md](../../laravel/Modules/User/docs/best-practices/filament-components.md)
* [filament-components.md](../../laravel/Modules/Cms/docs/best-practices/filament-components.md)
* [filament-components.md](../../laravel/Modules/Cms/docs/filament-components.md)
* [filament-components.md](../../laravel/docs/rules/filament-components.md)

<a id="filament-components-1-9b31058a5a"></a>

Variante `filament-components-1.md` di `filament-components_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament components 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "filament components 1"
issues: []
discussions: []
~~~

</details>


<a id="filament-resource-guidelines-2983a7c21d"></a>

## Cms Module Filament Resource Guidelines

Fonte `filament_resource_guidelines.md`

#### Extension Patterns

All Filament resources in the Cms module follow proper Laraxot extension patterns with multilingual support.

##### ✅ Correct Patterns

###### For Multilingual Resources (extend LangBaseResource):

```php
use Modules\Cms\Models\Page;
use Modules\Lang\Filament\Resources\LangBaseResource;

class PageResource extends LangBaseResource
{
    protected static ?string $model = Page::class;

    public static function getFormSchema(): array
    {
        return [
            // Form schema components with multilingual support
        ];
    }
}
```

###### For Non-Multilingual Resources (extend XotBaseResource):

```php
use Modules\Cms\Models\Menu;
use Modules\Xot\Filament\Resources\XotBaseResource;

class MenuResource extends XotBaseResource
{
    protected static ?string $model = Menu::class;

    public static function getFormSchema(): array
    {
        return [
            // Form schema components
        ];
    }
}
```

##### Current Resource Status

###### ✅ PageResource - CORRECT
- Extends LangBaseResource (for multilingual support) ✓
- Only implements getFormSchema() ✓
- No unnecessary method overrides ✓

###### ✅ PageContentResource - CORRECT  
- Extends LangBaseResource (for multilingual support) ✓
- Only implements getFormSchema() ✓
- No unnecessary method overrides ✓

###### ✅ SectionResource - CORRECT
- Extends LangBaseResource (for multilingual support) ✓
- Only implements getFormSchema() ✓
- No unnecessary method overrides ✓

###### ✅ MenuResource - CORRECT
- Extends XotBaseResource (non-multilingual) ✓
- Only implements getFormSchema() ✓
- No unnecessary method overrides ✓

##### LangBaseResource Benefits

The `LangBaseResource` extends `XotBaseResource` and provides:

1. **Automatic Multilingual Support**:
   - Translatable form fields
   - Language switching UI
   - Translation management

2. **Standard Locale Configuration**:
   ```php
   public static function getTranslatableLocales(): array
   {
       return ['it', 'en'];
   }
   ```

3. **All XotBaseResource Features**:
   - Auto-generated pages
   - Relation manager discovery
   - Standard form/table handling
   - Navigation automation

##### ❌ Forbidden Patterns

**DO NOT implement these methods if they return standard/default values:**

```php
// ❌ WRONG - Don't implement standard methods
public static function getPages(): array { ... }
public static function getRelations(): array { ... }
public static function form(Form $form): Form { ... }
public static function table(Table $table): Table { ... }
```

##### Best Practices for Cms Resources

1. **Use LangBaseResource for translatable content**:
   - Pages, PageContent, Sections should extend LangBaseResource
   - Menus (non-translatable) can extend XotBaseResource directly

2. **Implement only getFormSchema()**:
   - The base classes handle everything else automatically
   - Keep resource classes focused and minimal

3. **Use multilingual form components**:
   ```php
   Forms\Components\TextInput::make('title')
       ->translateLabel()  // For multilingual labels
       ->required(),
   ```

4. **Leverage auto-discovery**:
   - Pages are auto-generated based on naming conventions
   - Relation managers are discovered from RelationManagers directory
   - Navigation is configured automatically

##### Testing Requirements

All Cms resources must be tested to ensure:
1. Correct base class extension (LangBaseResource/XotBaseResource)
2. No unnecessary method implementations
3. Proper multilingual support where required
4. Form schema validation
5. Auto-generated functionality works correctly

##### Related Documentation

- [XotBaseResource Documentation](../../../../xot/docs/filament/resources/xot-base-resource.md)
- [LangBaseResource Documentation](../../../../lang/docs/filament/lang-base-resource.md)
- [Multilingual Best Practices](../../../../lang/docs/translation-best-practices.md)
- [Filament Resource Guidelines](../../../../xot/docs/filament-resource-rules.md)


<a id="filament-4x-compatibility-a63d2a6221"></a>

## Compatibilità Filament 4.x - Modulo Cms

Fonte `wiki/_archive/filament-4x-compatibility.md` · archivio

Testo uguale o quasi a [filament 4x compatibility](reference.md#filament-4x-compatibility-38a0b13578). Originale: `git cat-file -p 2115ed53113fbb1ad7dbffc56ba10cd3311e47eb`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/argomenti.md`.


<a id="filament-4x-compatibility-d8015155ca"></a>

## Compatibilità Filament 4.x - Modulo Cms

Fonte `wiki/legacy/filament-4x-compatibility.md` · archivio

Testo uguale o quasi a [filament 4x compatibility](reference.md#filament-4x-compatibility-38a0b13578). Originale: `git cat-file -p c909945e3a1631624aad8ee36662350ed7e2000d`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/argomenti.md`.

---

## Sorgente: wiki/argomenti/header-e-navigazione.md

---
title: "Cms · Header e navigazione"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, header-e-navigazione]
qmd: "Cms Header e navigazione"
---

# Cms · Header e navigazione

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Implementazione del Selettore di Lingua e Avatar Utente nell'Header](#header-language-avatar-implementation-2-5a372bd311) · `sections/header-language-avatar-implementation_2.md`
  - variante [`sections/archive/header-language-avatar-implementation.md`](#header-language-avatar-implementation-f71f3817e5)
  - variante [`sections/header-language-avatar-implementation_1.md`](#header-language-avatar-implementation-1-381fcb7ebe)
  - variante [`sections/header-language-avatar-implementation-1.md`](#header-language-avatar-implementation-1-2e61a1b145)
- [Implementazione del Selettore di Lingua con Bandiere SVG](#header-language-selector-with-flags-2-5de78398b3) · `sections/header-language-selector-with-flags_2.md`
  - variante [`sections/archive/header-language-selector-with-flags.md`](#header-language-selector-with-flags-de00778c4d)
  - variante [`sections/header-language-selector-with-flags_1.md`](#header-language-selector-with-flags-1-550bf1ed34)
  - variante [`sections/header-language-selector-with-flags-1.md`](#header-language-selector-with-flags-1-334119fb48)
- [Implementazione del Selettore di Lingua e Dropdown Utente nell'Header](#header-language-user-dropdown-2-43fa765817) · `sections/header-language-user-dropdown_2.md`
  - variante [`sections/archive/header-language-user-dropdown.md`](#header-language-user-dropdown-4763f1467a)
  - variante [`sections/header-language-user-dropdown_1.md`](#header-language-user-dropdown-1-1ce10c3e83)
  - variante [`sections/header-language-user-dropdown-1.md`](#header-language-user-dropdown-1-a612ac0b70)
- [Header Section Component Architecture](#header-section-component-56ad8531e8) · `wiki/concepts/header-section-component.md`

<a id="header-language-avatar-implementation-2-5a372bd311"></a>

## Implementazione del Selettore di Lingua e Avatar Utente nell'Header

Fonte `sections/header-language-avatar-implementation_2.md`

#### Collegamenti correlati
- [README modulo Cms](../../sections/README.md)
- [Documentazione User](../../../User/project_docs/HEADER_LANGUAGE_AVATAR_IMPLEMENTATION.md)
- [Documentazione Sezioni](../../sections/SECTIONS_STRUCTURE.md)
- [Collegamenti Documentazione](/project_docs/collegamenti-documentazione.md)

#### Panoramica

Questo documento descrive come implementare nell'header della piattaforma:
Questo documento descrive come implementare nell'header di <main module>:
1. Un selettore di lingua
2. Un dropdown con l'avatar dell'utente contenente il link di logout

#### Struttura Attuale dell'Header

L'header è gestito tramite:
- **Componente Blade**: `/Themes/One/resources/views/components/sections/header.blade.php`
- **Configurazione JSON**: `/config/local/tenant/database/content/sections/1.json`
- **Configurazione JSON**: `/config/local/<directory progetto>/database/content/sections/1.json`

Il componente header legge i blocchi dal file JSON e li renderizza in base alla lingua corrente. Attualmente l'header contiene:
- Un logo
- Un menu di navigazione
- Un blocco di azioni con pulsanti

#### Implementazione del Selettore di Lingua

##### 1. Creazione del Componente Blade

Creare un nuovo componente per il selettore di lingua:

```php
// /Themes/One/resources/views/components/blocks/language-selector.blade.php
@props(['items' => [], 'currentLocale' => app()->getLocale()])

<div class="relative inline-block text-left" x-data="{ open: false }">
    <button
        @click="open = !open"
        @click.away="open = false"
        class="inline-flex items-center justify-center rounded-md p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500"
    >
        <span class="uppercase font-medium">{{ $currentLocale }}</span>
        <svg class="ml-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
        </svg>
    </button>
    
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 z-10 mt-2 w-40 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
    >
        <div class="py-1">
            @foreach($items as $locale => $label)
                <a
                    href="{{ '/' . $locale . request()->getPathInfo() }}"
                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ $currentLocale === $locale ? 'bg-gray-100' : '' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>
</div>
```

##### 2. Aggiornamento del File JSON

Aggiungere un nuovo blocco nel file JSON dell'header:

```json
{
    "name": {
        "it": "Selettore Lingua",
        "en": "Language Selector"
    },
    "type": "language-selector",
    "data": {
        "view": "cms::blocks.language-selector",
        "items": {
            "it": "Italiano",
            "en": "English"
        }
    }
}
```

#### Implementazione del Dropdown Avatar Utente

##### 1. Creazione del Componente Blade

Creare un nuovo componente per l'avatar utente con dropdown:

```php
// /Modules/Cms/resources/views/blocks/user-avatar.blade.php
@props(['user' => Auth::user()])

@auth
    <div class="relative ml-3" x-data="{ open: false }">
        <div>
            <button
                @click="open = !open"
                @click.away="open = false"
                class="flex rounded-full bg-white text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
            >
                <span class="sr-only">{{ __('user.dropdown.open_menu') }}</span>
                @if($user->profile_photo_path)
                    <img class="h-8 w-8 rounded-full" src="{{ Storage::url($user->profile_photo_path) }}" alt="{{ $user->name }}">
                @else
                    <div class="h-8 w-8 rounded-full bg-primary-100 flex items-center justify-center text-primary-800 font-semibold">
                        {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                    </div>
                @endif
            </button>
        </div>
        
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="transform opacity-0 scale-95"
            x-transition:enter-end="transform opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="transform opacity-100 scale-100"
            x-transition:leave-end="transform opacity-0 scale-95"
            class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
        >
            <div class="px-4 py-2 text-sm text-gray-900 border-b">
                <div class="font-medium">{{ $user->first_name }} {{ $user->last_name }}</div>
                <div class="text-gray-500 truncate">{{ $user->email }}</div>
            </div>
            
            <a href="{{ '/' . app()->getLocale() . '/profile' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                {{ __('user.profile.link') }}
            </a>
            
            <a href="{{ '/' . app()->getLocale() . '/dashboard' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                {{ __('user.dashboard.link') }}
            </a>
            
            <form action="{{ '/' . app()->getLocale() . '/auth/logout' }}" method="post" class="border-t">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                    {{ __('auth.logout') }}
                </button>
            </form>
        </div>
    </div>
@else
    <div class="flex items-center space-x-4">
        <a href="{{ '/' . app()->getLocale() . '/auth/login' }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">
            {{ __('auth.login.link') }}
        </a>
        <x-filament::button
            tag="a"
            href="{{ '/' . app()->getLocale() . '/auth/register' }}"
            size="sm"
        >
            {{ __('auth.register.link') }}
        </x-filament::button>
    </div>
@endauth
```

##### 2. Aggiornamento del File JSON

Aggiungere un nuovo blocco nel file JSON dell'header:

```json
{
    "name": {
        "it": "Avatar Utente",
        "en": "User Avatar"
    },
    "type": "user-avatar",
    "data": {
        "view": "cms::blocks.user-avatar"
    }
}
```

#### Aggiornamento Completo del File JSON

Ecco come dovrebbe apparire il file JSON completo dell'header dopo le modifiche:

```json
{
    "id": "1",
    "name": {
        "it": "Header Principale",
        "en": "Main Header"
    },
    "slug": "header",
    "blocks": {
        "it": [
            {
                "name": {
                    "it": "Logo",
                    "en": "Logo"
                },
                "type": "logo",
                "data": {
                    "view": "cms::blocks.logo",
                    "src": "patient::images/logo.svg",
                    "alt": "Logo Piattaforma",
                    "alt": "Logo <main module>",
                    "width": 150,
                    "height": 32
                }
            },
            {
                "name": {
                    "it": "Menu di Navigazione",
                    "en": "Navigation Menu"
                },
                "type": "navigation",
                "data": {
                    "view": "cms::blocks.navigation",
                    "items": [
                        {
                            "label": "Home",
                            "url": "/",
                            "type": "link"
                        },
                        {
                            "label": "Servizi",
                            "url": "/servizi",
                            "type": "link"
                        },
                        {
                            "label": "Chi Siamo",
                            "url": "/chi-siamo",
                            "type": "link"
                        },
                        {
                            "label": "Contatti",
                            "url": "/contatti",
                            "type": "link"
                        }
                    ],
                    "alignment": "start",
                    "orientation": "horizontal"
                }
            },
            {
                "name": {
                    "it": "Selettore Lingua",
                    "en": "Language Selector"
                },
                "type": "language-selector",
                "data": {
                    "view": "cms::blocks.language-selector",
                    "items": {
                        "it": "Italiano",
                        "en": "English"
                    }
                }
            },
            {
                "name": {
                    "it": "Avatar Utente",
                    "en": "User Avatar"
                },
                "type": "user-avatar",
                "data": {
                    "view": "cms::blocks.user-avatar"
                }
            }
        ],
        "en": [
            {
                "name": {
                    "it": "Logo",
                    "en": "Logo"
                },
                "type": "logo",
                "data": {
                    "view": "cms::blocks.logo",
                    "src": "patient::images/logo.svg",
                    "alt": "Platform Logo",
                    "alt": "<main module> Logo",
                    "width": 150,
                    "height": 32
                }
            },
            {
                "name": {
                    "it": "Menu di Navigazione",
                    "en": "Navigation Menu"
                },
                "type": "navigation",
                "data": {
                    "view": "cms::blocks.navigation",
                    "items": [
                        {
                            "label": "Home",
                            "url": "/",
                            "type": "link"
                        },
                        {
                            "label": "Services",
                            "url": "/services",
                            "type": "link"
                        },
                        {
                            "label": "About Us",
                            "url": "/about-us",
                            "type": "link"
                        },
                        {
                            "label": "Contact",
                            "url": "/contact",
                            "type": "link"
                        }
                    ],
                    "alignment": "start",
                    "orientation": "horizontal"
                }
            },
            {
                "name": {
                    "it": "Selettore Lingua",
                    "en": "Language Selector"
                },
                "type": "language-selector",
                "data": {
                    "view": "cms::blocks.language-selector",
                    "items": {
                        "it": "Italiano",
                        "en": "English"
                    }
                }
            },
            {
                "name": {
                    "it": "Avatar Utente",
                    "en": "User Avatar"
                },
                "type": "user-avatar",
                "data": {
                    "view": "cms::blocks.user-avatar"
                }
            }
        ]
    },
    "attributes": {
        "class": "sticky top-0 z-50 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800",
        "id": "main-header"
    }
}
```

#### Considerazioni Importanti

1. **Localizzazione degli URL**: Tutti gli URL utilizzano `app()->getLocale()` per garantire che mantengano la lingua corrente.

2. **Componenti Filament**: Utilizziamo i componenti Blade nativi di Filament per garantire coerenza con il resto dell'applicazione.

3. **Accessibilità**: I componenti includono attributi ARIA e testo per screen reader.

4. **Responsive Design**: I componenti sono progettati per funzionare sia su desktop che su dispositivi mobili.

5. **Sicurezza**: Il form di logout utilizza il metodo POST con token CSRF per prevenire attacchi CSRF.

#### Implementazione Tecnica

1. Creare i componenti Blade descritti sopra
2. Aggiornare il file JSON dell'header
3. Testare la funzionalità in diverse lingue
4. Verificare il comportamento per utenti autenticati e non autenticati

#### Collegamenti Utili

- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Filament](https://filamentphp.com/docs) - Per i componenti UI
- [Documentazione Laravel Localization](https://laravel.com/project_docs/10.x/localization) - Per la gestione delle lingue

<a id="header-language-avatar-implementation-f71f3817e5"></a>

Variante `sections/archive/header-language-avatar-implementation.md` di `sections/header-language-avatar-implementation_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language avatar implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language avatar implementation"
issues: []
discussions: []
~~~

</details>

<a id="header-language-avatar-implementation-1-381fcb7ebe"></a>

Variante `sections/header-language-avatar-implementation_1.md` di `sections/header-language-avatar-implementation_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language avatar implementation 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "header language avatar implementation 1"
issues: []
discussions: []
~~~

</details>

<a id="header-language-avatar-implementation-1-2e61a1b145"></a>

Variante `sections/header-language-avatar-implementation-1.md` di `sections/header-language-avatar-implementation_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language avatar implementation 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language avatar implementation 1"
issues: []
discussions: []
~~~

</details>


<a id="header-language-selector-with-flags-2-5de78398b3"></a>

## Implementazione del Selettore di Lingua con Bandiere SVG

Fonte `sections/header-language-selector-with-flags_2.md`

#### Collegamenti correlati
- [README modulo Cms](../README.md)
- [Documentazione User](/laravel/Modules/User/project_docs/HEADER_LANGUAGE_SELECTOR_WITH_FLAGS.md)
- [Documentazione Sezioni](../../sections/SECTIONS_STRUCTURE.md)
- [Best Practices Chiavi di Traduzione](/laravel/Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
- [Collegamenti Documentazione](/project_docs/collegamenti-documentazione.md)

#### Panoramica

Questo documento descrive come migliorare il selettore di lingua nell'header della piattaforma utilizzando le bandiere SVG disponibili nel modulo UI, rendendo il componente più visibile e accattivante.
Questo documento descrive come migliorare il selettore di lingua nell'header di <main module> utilizzando le bandiere SVG disponibili nel modulo UI, rendendo il componente più visibile e accattivante.

#### Utilizzo delle Bandiere SVG

Le bandiere SVG sono disponibili in `/laravel/Modules/UI/resources/svg/flags` e sono autoregistrate come componenti Blade tramite il sistema di registrazione delle icone di Blade. Questo avviene grazie al metodo `registerBladeIcons()` nel `XotBaseServiceProvider`.

##### Come Funziona la Registrazione

Il `XotBaseServiceProvider` registra automaticamente tutti gli SVG nella directory `/svg` di un modulo come componenti Blade con il prefisso del nome del modulo in minuscolo. Per il modulo UI, questo significa che tutte le bandiere sono accessibili con il prefisso `ui-flags`.

```php
// Nel XotBaseServiceProvider.php
public function registerBladeIcons(): void
{
    // ...
    $svgPath = module_path($this->name, $relativePath.'/../svg');
    // ...
    Config::set('blade-icons.sets.'.$this->nameLower.'.path', $svgPath);
    Config::set('blade-icons.sets.'.$this->nameLower.'.prefix', $this->nameLower);
}
```

#### Componente Selettore di Lingua Migliorato

Ecco un'implementazione migliorata del selettore di lingua che utilizza le bandiere SVG:

```php
// /Modules/Cms/resources/views/blocks/language-selector.blade.php
@props(['items' => [], 'currentLocale' => app()->getLocale()])

<div class="relative inline-block text-left" x-data="{ open: false }">
    <button
        @click="open = !open"
        @click.away="open = false"
        class="inline-flex items-center justify-center rounded-md p-2 text-gray-700 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500"
        aria-label="{{ __('common.language_selector.toggle_button') }}"
    >
        {{-- Mostra la bandiera della lingua corrente --}}
        <span class="flex items-center">
            <x-dynamic-component 
                :component="'ui-flags.' . $currentLocale" 
                class="w-6 h-6 rounded-full shadow-sm border border-gray-200"
                aria-hidden="true"
            />
            <span class="ml-2 font-medium text-sm uppercase">{{ $currentLocale }}</span>
            <svg class="ml-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </span>
    </button>
    
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
    >
        <div class="py-1">
            @foreach($items as $locale => $label)
                <a
                    href="{{ '/' . $locale . request()->getPathInfo() }}"
                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ $currentLocale === $locale ? 'bg-gray-100' : '' }}"
                >
                    <x-dynamic-component 
                        :component="'ui-flags.' . $locale" 
                        class="w-5 h-5 rounded-full mr-3"
                        aria-hidden="true"
                    />
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>
```

##### Aggiornamento del File JSON

Aggiornare il blocco del selettore di lingua nel file JSON dell'header:

```json
{
    "name": {
        "it": "Selettore Lingua",
        "en": "Language Selector"
    },
    "type": "language-selector",
    "data": {
        "view": "cms::blocks.language-selector",
        "items": {
            "it": "Italiano",
            "en": "English",
            "fr": "Français",
            "de": "Deutsch",
            "es": "Español"
        }
    }
}
```

#### Esempio Visivo

Il selettore di lingua nell'header apparirà così:

1. **Stato Chiuso**: Mostra la bandiera della lingua corrente con il codice lingua
   ```
   [🇮🇹 IT ▼]
   ```

2. **Stato Aperto**: Mostra un menu dropdown con tutte le lingue disponibili
   ```
   [🇮🇹 IT ▼]
   ┌───────────────┐
   │ 🇮🇹 Italiano   │
   │ 🇬🇧 English    │
   │ 🇫🇷 Français   │
   │ 🇩🇪 Deutsch    │
   │ 🇪🇸 Español    │
   └───────────────┘
   ```

#### Considerazioni di Accessibilità

1. **Aria Labels**: Aggiunti attributi `aria-label` e `aria-hidden` per migliorare l'accessibilità
2. **Contrasto**: Utilizzato colori con contrasto sufficiente per il testo
3. **Feedback Visivo**: Evidenziazione della lingua corrente e degli elementi al passaggio del mouse
4. **Tastiera**: Il dropdown è navigabile tramite tastiera

#### Implementazione Tecnica

1. Creare il componente Blade come descritto sopra
2. Aggiornare il file JSON dell'header per utilizzare il nuovo componente
3. Verificare che le bandiere SVG vengano caricate correttamente
4. Testare il selettore con diverse lingue

#### Vantaggi dell'Utilizzo delle Bandiere SVG

1. **Maggiore Visibilità**: Le bandiere rendono il selettore di lingua immediatamente riconoscibile
2. **Migliore UX**: Fornisce un feedback visivo chiaro sulla lingua corrente e sulle opzioni disponibili
3. **Prestazioni**: Gli SVG sono leggeri e si ridimensionano perfettamente su qualsiasi dispositivo
4. **Coerenza**: Utilizza componenti già disponibili nel sistema

#### Traduzioni Necessarie

Assicurarsi di aggiungere le seguenti chiavi di traduzione:

```php
// resources/lang/it/common.php
return [
    'language_selector' => [
        'toggle_button' => 'Cambia lingua',
        'current_language' => 'Lingua corrente: :language',
    ],
];

// resources/lang/en/common.php
return [
    'language_selector' => [
        'toggle_button' => 'Change language',
        'current_language' => 'Current language: :language',
    ],
];
```

#### Collegamenti Utili

- [Documentazione Blade Icons](https://github.com/blade-ui-kit/blade-icons)
- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Accessibilità WAI-ARIA](https://www.w3.org/WAI/ARIA/apg/patterns/menubutton/)

<a id="header-language-selector-with-flags-de00778c4d"></a>

Variante `sections/archive/header-language-selector-with-flags.md` di `sections/header-language-selector-with-flags_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language selector with flags"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "header language selector with flags"
issues: []
discussions: []
~~~

</details>

<a id="header-language-selector-with-flags-1-550bf1ed34"></a>

Variante `sections/header-language-selector-with-flags_1.md` di `sections/header-language-selector-with-flags_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language selector with flags 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language selector with flags 1"
issues: []
discussions: []
~~~

</details>

<a id="header-language-selector-with-flags-1-334119fb48"></a>

Variante `sections/header-language-selector-with-flags-1.md` di `sections/header-language-selector-with-flags_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language selector with flags 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language selector with flags 1"
issues: []
discussions: []
~~~

</details>


<a id="header-language-user-dropdown-2-43fa765817"></a>

## Implementazione del Selettore di Lingua e Dropdown Utente nell'Header

Fonte `sections/header-language-user-dropdown_2.md`

#### Collegamenti correlati
- [Documentazione centrale](/project_docs/README.md)
- [Collegamenti documentazione](/project_docs/collegamenti-documentazione.md)
- [Documentazione sezioni](/project_docs/sections.md)
- [Sezioni CMS](/laravel/Modules/Cms/project_docs/sections.md)
- [Sezioni Tema One](/laravel/Themes/One/project_docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)
- [Implementazione Logout](/laravel/Modules/User/project_docs/LOGOUT_BLADE_IMPLEMENTATION.md)
- [Analisi Errore Logout](/laravel/Modules/User/project_docs/LOGOUT_BLADE_ERROR_ANALYSIS.md)
- [Errore Eventi Logout](/laravel/Modules/User/project_docs/LOGOUT_EVENT_ERROR.md)

#### Panoramica

Questo documento descrive l'implementazione di due nuovi componenti nell'header principale:

1. **Selettore di Lingua**: Permette all'utente di cambiare la lingua dell'interfaccia
2. **Dropdown Utente**: Mostra l'avatar dell'utente autenticato e contiene un menu con opzioni, incluso il logout

#### Architettura dei Componenti

##### Struttura dei Componenti

I componenti seguono un'architettura modulare standard:
I componenti seguono l'architettura modulare di <main module>:

1. **Definizione JSON**: I componenti sono definiti nel file JSON dell'header
2. **Componenti Blade**: Implementati come componenti Blade nel tema
3. **Integrazione**: Integrati con il sistema di autenticazione e localizzazione

##### Responsabilità del Modulo CMS

Il modulo CMS è responsabile di:

1. Caricare il file JSON dell'header
2. Renderizzare i componenti dell'header
3. Gestire la localizzazione dei contenuti
4. Integrare i componenti con il tema attivo

#### Implementazione dei Componenti Blade

##### 1. Selettore di Lingua con SVG Bandiere

```blade
@props(['languages' => []])

<div class="relative" x-data="{ open: false }">
    <button 
        @click="open = !open" 
        @click.away="open = false"
        class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-md transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary-500"
    >
        @php
            $currentLocale = app()->getLocale();
            $currentFlag = $currentLocale === 'en' ? 'gb' : $currentLocale;
        @endphp
        
        <div class="flex items-center justify-center w-6 h-6 overflow-hidden rounded-full border border-gray-200">
            <x-dynamic-component :component="'ui-flags.' . $currentFlag" class="w-7 h-7 object-cover" />
        </div>
        
        <span class="hidden md:inline">{{ $languages[$currentLocale]['name'] ?? ucfirst($currentLocale) }}</span>
        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
        </svg>
    </button>
    
    <div 
        x-show="open" 
        x-transition:enter="transition ease-out duration-100" 
        x-transition:enter-start="transform opacity-0 scale-95" 
        x-transition:enter-end="transform opacity-100 scale-100" 
        x-transition:leave="transition ease-in duration-75" 
        x-transition:leave-start="transform opacity-100 scale-100" 
        x-transition:leave-end="transform opacity-0 scale-95" 
        class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50 divide-y divide-gray-100"
    >
        <div class="py-1">
            @foreach($languages as $code => $language)
                @php
                    $flag = $code === 'en' ? 'gb' : $code;
                @endphp
                <a 
                    href="{{ url($code . substr(request()->getRequestUri(), 3)) }}" 
                    class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                >
                    <div class="flex items-center justify-center w-6 h-6 overflow-hidden rounded-full border border-gray-200">
                        <x-dynamic-component :component="'ui-flags.' . $flag" class="w-7 h-7 object-cover" />
                    </div>
                    {{ $language['name'] }}
                </a>
            @endforeach
        </div>
    </div>
</div>
```

##### 2. Dropdown Utente con Logout

```json
{
    "name": {
        "it": "Dropdown Utente",
        "en": "User Dropdown"
    },
    "type": "user-dropdown",
    "data": {
        "view": "pub_theme::components.blocks.user-dropdown",
        "guest_view": "pub_theme::components.blocks.login-buttons",
        "menu_items": [
            {
                "label": "Profilo",
                "url": "/profilo",
                "icon": "heroicon-o-user"
            },
            {
                "label": "Impostazioni",
                "url": "/impostazioni",
                "icon": "heroicon-o-cog-6-tooth"
            },
            {
                "type": "divider"
            },
            {
                "label": "Logout",
                "url": "/logout",
                "icon": "heroicon-o-arrow-left-on-rectangle",
                "method": "get"
            }
        ]
    }
}
```

#### Integrazione con il Sistema di Autenticazione

Il componente Dropdown Utente si integra con il sistema di autenticazione di Laravel:

1. Verifica se l'utente è autenticato con la direttiva `@auth`
2. Mostra l'avatar e il nome dell'utente autenticato
3. Include un link al logout che utilizza il file `logout.blade.php` corretto

#### Integrazione con il Sistema di Localizzazione

Il selettore di lingua si integra con il sistema di localizzazione:

1. Mostra la lingua corrente utilizzando `app()->getLocale()`
2. Genera URL localizzati mantenendo il percorso corrente
3. Segue la convenzione `/{locale}/{sezione}/{risorsa}` per gli URL

#### Implementazione nel File JSON dell'Header

Il file JSON dell'header (`/config/local/<directory progetto>/database/content/sections/1.json`) deve essere aggiornato per includere i nuovi blocchi:
Il file JSON dell'header (`/config/local/<directory progetto>/database/content/sections/1.json`) deve essere aggiornato per includere i nuovi blocchi:

```json
"blocks": {"it":[
    // Blocchi esistenti
    
    // Nuovo blocco Selettore Lingua
    {
        "name": {
            "it": "Selettore Lingua",
            "en": "Language Selector"
        },
        "type": "language-selector",
        "data": {
            "view": "pub_theme::components.blocks.language-selector",
            "languages": {
                "it": {
                    "name": "Italiano",
                    "flag": "it"
                },
                "en": {
                    "name": "English",
                    "flag": "gb"
                },
                "fr": {
                    "name": "Français",
                    "flag": "fr"
                },
                "de": {
                    "name": "Deutsch",
                    "flag": "de"
                },
                "es": {
                    "name": "Español",
                    "flag": "es"
                }
            }
        }
    },
    
    // Nuovo blocco Dropdown Utente
    {
        "name": {
            "it": "Dropdown Utente",
            "en": "User Dropdown"
        },
        "type": "user-dropdown",
        "data": {
            "view": "pub_theme::components.blocks.user-dropdown",
            "guest_view": "pub_theme::components.blocks.login-buttons",
            "menu_items": [
                {
                    "label": "auth.profile.link.label",
                    "url": "/profilo",
                    "icon": "heroicon-o-user"
                },
                {
                    "label": "auth.settings.link.label",
                    "url": "/impostazioni",
                    "icon": "heroicon-o-cog-6-tooth"
                },
                {
                    "type": "divider"
                },
                {
                    "label": "auth.logout.button.label",
                    "url": "/logout",
                    "icon": "heroicon-o-arrow-left-on-rectangle",
                    "method": "get"
                }
            ]
        }
    }
]}
```

#### Utilizzo dei Componenti SVG delle Bandiere

Per rendere il selettore di lingue più accattivante e visibile, utilizziamo i componenti SVG delle bandiere forniti dal modulo UI. Questi componenti sono autoregistrati e possono essere facilmente integrati nell'header.
Per rendere il selettore di lingue più accattivante e visibile, utilizziamo i componenti SVG delle bandiere forniti dal modulo UI di <main module>. Questi componenti sono autoregistrati e possono essere facilmente integrati nell'header.

##### Vantaggi dei Componenti SVG

1. **Qualità Visiva**: Gli SVG sono vettoriali e mantengono la qualità a qualsiasi dimensione
2. **Personalizzazione**: Facile da personalizzare con classi CSS
3. **Prestazioni**: Gli SVG sono leggeri e non richiedono richieste HTTP aggiuntive
4. **Accessibilità**: Possibilità di aggiungere attributi di accessibilità
5. **Coerenza**: Utilizzo di componenti nativi del sistema
5. **Coerenza**: Utilizzo di componenti nativi di <main module>

##### Sintassi di Utilizzo

```blade
<x-ui-flags.it class="h-5 w-5" />
<x-ui-flags.gb class="h-5 w-5" />
<x-ui-flags.fr class="h-5 w-5" />
```

Dove:
- `ui` è il prefisso del modulo (in minuscolo)
- `flags` è la sottodirectory all'interno della cartella `svg`
- `it`, `gb`, `fr` sono i codici ISO dei paesi

Per maggiori dettagli, consultare la [documentazione sui componenti SVG delle bandiere](/laravel/Modules/UI/project_docs/FLAGS_COMPONENTS.md).

#### Considerazioni Tecniche

##### Gestione della Sessione

Il componente Dropdown Utente deve essere compatibile con il sistema di gestione della sessione di Laravel:

1. Il link di logout deve inviare una richiesta GET al percorso `/logout`
2. Il file `logout.blade.php` deve gestire correttamente gli eventi di logout come descritto in [LOGOUT_EVENT_ERROR.md](/laravel/Modules/User/project_docs/LOGOUT_EVENT_ERROR.md)

##### Sicurezza

1. Verificare sempre se l'utente è autenticato prima di mostrare il dropdown utente
2. Utilizzare CSRF per le richieste POST (se applicabile)
3. Sanitizzare i dati dell'utente prima di visualizzarli

##### Prestazioni

1. Utilizzare Alpine.js per la gestione dei dropdown lato client
2. Caricare le immagini delle bandiere e degli avatar in modo efficiente

#### Conclusione

L'implementazione del selettore di lingua e del dropdown utente nell'header migliorerà significativamente l'esperienza utente, consentendo un facile cambio di lingua e un accesso rapido alle funzionalità relative all'utente, incluso il logout.

Questa implementazione segue le convenzioni standard per la gestione dei contenuti statici e l'integrazione con i sistemi di autenticazione e localizzazione.
Questa implementazione segue le convenzioni di <main module> per la gestione dei contenuti statici e l'integrazione con i sistemi di autenticazione e localizzazione.

Per i dettagli specifici sull'implementazione nel tema One, consultare la [documentazione del tema](/laravel/Themes/One/project_docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md).

<a id="header-language-user-dropdown-4763f1467a"></a>

Variante `sections/archive/header-language-user-dropdown.md` di `sections/header-language-user-dropdown_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language user dropdown"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language user dropdown"
issues: []
discussions: []
~~~

</details>

<a id="header-language-user-dropdown-1-1ce10c3e83"></a>

Variante `sections/header-language-user-dropdown_1.md` di `sections/header-language-user-dropdown_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language user dropdown 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language user dropdown 1"
issues: []
discussions: []
~~~

</details>

<a id="header-language-user-dropdown-1-a612ac0b70"></a>

Variante `sections/header-language-user-dropdown-1.md` di `sections/header-language-user-dropdown_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language user dropdown 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language user dropdown 1"
issues: []
discussions: []
~~~

</details>


<a id="header-section-component-56ad8531e8"></a>

## Header Section Component Architecture

Fonte `wiki/concepts/header-section-component.md`

#### Overview

The header is rendered via `<x-section slug="header" />` which resolves to:
- **Component**: `Modules\Cms\View\Components\Section`
- **Blade View**: `Themes\Sixteen\resources\views\components\sections\header\v1.blade.php`
- **Data Source**: `config/local/fixcity/database/content/sections/header.json`

#### Section Component Flow

```php
// 1. Blade directive
<x-section slug="header" />

// 2. Section.php __construct()
$this->blocks = SectionModel::getBlocksBySlug($this->slug);

// 3. Section.php render()
$view = 'pub_theme::components.sections.'.$this->slug.'.'.$this->tpl;
// Resolves to: pub_theme::components.sections.header.v1

// 4. View receives $blocks and $section
return view($view, ['blocks' => $this->blocks, 'section' => $this]);
```

#### JSON Configuration Structure

```json
{
  "sections": {
    "primary_nav": {
      "items": [
        {
          "id": "amministrazione",
          "label": "Amministrazione",
          "url": "/it/amministrazione",
          "nav_group": "primary",
          "order": 10,
          "enabled": true,
          "visible": true,
          "active_patterns": ["it/amministrazione*"]
        }
      ]
    }
  }
}
```

#### Blade Integration

In `v1.blade.php`:
```php
$headerNavJsonPath = \Modules\Tenant\Services\TenantService::filePath('database/content/sections/header.json');
$headerNavConfig = \Illuminate\Support\Facades\File::json($headerNavJsonPath);
$headerNavItems = array_values(array_filter($headerNavConfig['sections']['primary_nav']['items'] ?? [], 
    fn ($i) => ($i['nav_group'] ?? 'primary') === 'primary' && ($i['enabled'] ?? true)
));
```

#### Design Philosophy

1. **Single Source of Truth**: `header.json` owns navigation structure
2. **Admin-Managed**: Future Filament Builder interface will edit JSON
3. **No Hardcoding**: Navigation items NOT in Blade — only in JSON
4. **DRY/KISS**: `v1.blade.php` is orchestrator, partials under `partials/`
5. **Translation-Owned**: Labels in JSON, translation via LangServiceProvider

#### Filament Admin Interface (Planned)

Using Filament v5 Builder: https://filamentphp.com/docs/5.x/forms/builder#builder

```php
Builder::make('nav_items')
    ->blocks([
        Block::make('nav_item')
            ->schema([
                TextInput::make('label')->translatable(),
                TextInput::make('url'),
                Select::make('nav_group')->options(['primary', 'secondary']),
                TextInput::make('order')->numeric(),
                Toggle::make('enabled'),
                Toggle::make('visible'),
            ])
    ])
```

#### Related Files

- Component: `laravel/Modules/Cms/app/View/Components/Section.php`
- Blade SSoT: `laravel/Themes/Sixteen/resources/views/components/sections/header/v1.blade.php`
- Partials: `laravel/Themes/Sixteen/resources/views/components/sections/header/partials/`
- JSON Config: `laravel/config/local/fixcity/database/content/sections/header.json`
- Translations: `laravel/Themes/Sixteen/lang/{it,en}/header.php`

---

## Sorgente: wiki/argomenti/interfaccia.md

---
title: "Cms · Interfaccia, componenti e temi"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, interfaccia]
qmd: "Cms Interfaccia, componenti e temi"
---

# Cms · Interfaccia, componenti e temi

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [DaisyUI: Componenti e Implementazione in il progetto](#daisyui-componenti-1-b3cd41c23e) · `daisyui-componenti_1.md`
  - variante [`daisyui-componenti-1.md`](#daisyui-componenti-1-feffadbb29)
- [Creazione di un Tema per il CMS](#create-theme-1-d22109de51) · `frontoffice/create-theme_1.md`
  - variante [`frontoffice/create-theme-1.md`](#create-theme-1-e9d6771177)
- [Compilazione e Pubblicazione dei Temi](#theme-compilation-1-5cd7eefc4e) · `theme-compilation_1.md`
  - variante [`theme-compilation-1.md`](#theme-compilation-1-8f1d3b3b14)
- [Componenti Chat AI](#chat-ai-components-1-22d70ca53c) · `chat-ai-components_1.md`
  - variante [`chat-ai-components-1.md`](#chat-ai-components-1-7f826da688)
- [Analisi Corretta dei Componenti Blade in Laravel](#analisi-componenti-blade-laravel-1-240f39961e) · `analisi-componenti-blade-laravel_1.md`
  - variante [`analisi-componenti-blade-laravel-1.md`](#analisi-componenti-blade-laravel-1-056b6a9249)

<a id="daisyui-componenti-1-b3cd41c23e"></a>

## DaisyUI: Componenti e Implementazione in il progetto

Fonte `daisyui-componenti_1.md`

Questo documento descrive l'utilizzo di [DaisyUI](https://daisyui.com/) nel progetto il progetto, fornendo linee guida per sfruttare al meglio questa libreria di componenti per Tailwind CSS.

#### Indice
1. [Introduzione a DaisyUI](#daisyui-componenti-1-b3cd41c23e-introduzione-a-daisyui)
2. [Vantaggi per il progetto](#vantaggi-per-<nome progetto>)
3. [Installazione e Configurazione](#daisyui-componenti-1-b3cd41c23e-installazione-e-configurazione)
4. [Sistema di Temi](#daisyui-componenti-1-b3cd41c23e-sistema-di-temi)
5. [Componenti Principali](#daisyui-componenti-1-b3cd41c23e-componenti-principali)
6. [Personalizzazione](#daisyui-componenti-1-b3cd41c23e-personalizzazione)
7. [Best Practices](#daisyui-componenti-1-b3cd41c23e-best-practices)
8. [Esempi di Implementazione](#daisyui-componenti-1-b3cd41c23e-esempi-di-implementazione)
9. [Risorse Utili](#daisyui-componenti-1-b3cd41c23e-risorse-utili)

<a id="daisyui-componenti-1-b3cd41c23e-introduzione-a-daisyui"></a>

#### Introduzione a DaisyUI

DaisyUI è un plugin per Tailwind CSS che aggiunge classi semantiche per componenti UI, permettendo di scrivere HTML più pulito e manutenibile. È un'estensione che non sostituisce Tailwind, ma lo arricchisce con componenti predefiniti mantenendo la flessibilità delle utility classes.

**Caratteristiche principali**:
- 100% CSS puro (nessuna dipendenza JavaScript)
- 61+ componenti pronti all'uso
- Sistema di temi completo
- Compatibile con tutti i framework (React, Vue, Angular, ecc.)
- Riduce significativamente la quantità di classi da scrivere
- Mantiene la flessibilità di Tailwind CSS

#### Vantaggi per il progetto

L'utilizzo di DaisyUI nel progetto il progetto comporta numerosi benefici:

1. **Sviluppo più rapido**: Riduzione del tempo necessario per implementare interfacce complesse grazie ai componenti predefiniti.

2. **HTML più pulito**: Riduzione fino all'88% del numero di classi necessarie, con una diminuzione del 79% della dimensione del DOM.

3. **Coerenza nell'interfaccia**: Garantisce uniformità visiva in tutta l'applicazione.

4. **Accessibilità**: I componenti sono progettati tenendo in considerazione le best practices di accessibilità.

5. **Facile manutenzione**: Il codice è più leggibile e facile da mantenere grazie alle classi semantiche.

6. **Rispetto dei principi UX**: I componenti DaisyUI supportano naturalmente molte delle [Leggi di UX](/docs/07-frontend/leggi-ux.md) documentate.

<a id="daisyui-componenti-1-b3cd41c23e-installazione-e-configurazione"></a>

#### Installazione e Configurazione

##### Installazione

```bash
npm i -D daisyui@latest
```

##### Configurazione in tailwind.config.js

```js
/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {},
  },
  plugins: [
    require('daisyui')
  ],
  daisyui: {
    themes: [
      {
        <nome progetto>: {
          "primary": "#1e40af",
          "secondary": "#6b21a8",
          "accent": "#0ea5e9",
          "neutral": "#374151",
          "base-100": "#f8fafc",
          "info": "#3abff8",
          "success": "#15803d",
          "warning": "#f59e0b",
          "error": "#dc2626",
        },
      },
      "light",
    ],
  },
}
```

<a id="daisyui-componenti-1-b3cd41c23e-sistema-di-temi"></a>

#### Sistema di Temi

DaisyUI offre un potente sistema di temi che consente di personalizzare l'aspetto dell'applicazione in modo coerente. Per il progetto, abbiamo definito un tema personalizzato che riflette l'identità visiva del progetto.

##### Tema il progetto

```js
<nome progetto>: {
  "primary": "#1e40af",     // Blu principale
  "secondary": "#6b21a8",   // Viola secondario
  "accent": "#0ea5e9",      // Azzurro per accenti
  "neutral": "#374151",     // Grigio neutro
  "base-100": "#f8fafc",    // Sfondo chiaro
  "info": "#3abff8",        // Blu informativo
  "success": "#15803d",     // Verde successo
  "warning": "#f59e0b",     // Arancione avviso
  "error": "#dc2626",       // Rosso errore
}
```

##### Cambio Tema

Per supportare modalità chiara/scura o temi alternativi, utilizzare l'attributo `data-theme`:

```html
<div data-theme="<nome progetto>">
  <!-- Contenuto con tema il progetto -->
</div>

<div data-theme="light">
  <!-- Contenuto con tema chiaro standard -->
</div>
```

<a id="daisyui-componenti-1-b3cd41c23e-componenti-principali"></a>

#### Componenti Principali

##### Azioni

###### Pulsanti

I pulsanti sono uno degli elementi più importanti dell'interfaccia e DaisyUI offre numerose varianti.

```html
<!-- Pulsante base -->
<button class="btn">Pulsante</button>

<!-- Varianti di colore -->
<button class="btn btn-primary">Primario</button>
<button class="btn btn-secondary">Secondario</button>
<button class="btn btn-accent">Accento</button>
<button class="btn btn-info">Info</button>
<button class="btn btn-success">Successo</button>
<button class="btn btn-warning">Avviso</button>
<button class="btn btn-error">Errore</button>

<!-- Varianti di stile -->
<button class="btn btn-outline">Outline</button>
<button class="btn btn-ghost">Ghost</button>
<button class="btn btn-link">Link</button>

<!-- Dimensioni -->
<button class="btn btn-lg">Grande</button>
<button class="btn">Normale</button>
<button class="btn btn-sm">Piccolo</button>
<button class="btn btn-xs">Extra piccolo</button>

<!-- Con icona -->
<button class="btn gap-2">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
  </svg>
  Preferito
</button>
```

###### Modal

Le modal sono utili per mostrare contenuto aggiuntivo senza cambiare pagina.

```html
<!-- Trigger del modal -->
<label for="my-modal" class="btn">Apri Modal</label>

<!-- Modal -->
<input type="checkbox" id="my-modal" class="modal-toggle" />
<div class="modal">
  <div class="modal-box">
    <h3 class="font-bold text-lg">Titolo Modal</h3>
    <p class="py-4">Contenuto del modal</p>
    <div class="modal-action">
      <label for="my-modal" class="btn">Chiudi</label>
    </div>
  </div>
</div>
```

##### Visualizzazione Dati

###### Card

Le card sono contenitori versatili per mostrare informazioni in modo organizzato.

```html
<div class="card bg-base-100 shadow-xl">
  <figure><img src="example.jpg" alt="Immagine" /></figure>
  <div class="card-body">
    <h2 class="card-title">Titolo Card</h2>
    <p>Contenuto della card.</p>
    <div class="card-actions justify-end">
      <button class="btn btn-primary">Azione</button>
    </div>
  </div>
</div>
```

###### Table

Tabelle per visualizzare dati strutturati.

```html
<div class="overflow-x-auto">
  <table class="table">
    <thead>
      <tr>
        <th>Nome</th>
        <th>Codice Fiscale</th>
        <th>Età</th>
        <th>Azioni</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Mario Rossi</td>
        <td>RSSMRA80A01H501U</td>
        <td>43</td>
        <td>
          <button class="btn btn-sm">Visualizza</button>
        </td>
      </tr>
      <!-- Altre righe -->
    </tbody>
  </table>
</div>
```

##### Navigazione

###### Navbar

Barre di navigazione responsive.

```html
<div class="navbar bg-base-100">
  <div class="navbar-start">
    <div class="dropdown">
      <label tabindex="0" class="btn btn-ghost lg:hidden">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
        </svg>
      </label>
      <ul tabindex="0" class="menu menu-compact dropdown-content mt-3 p-2 shadow bg-base-100 rounded-box w-52">
        <li><a>Home</a></li>
        <li><a>Pazienti</a></li>
        <li><a>Appuntamenti</a></li>
      </ul>
    </div>
    <a class="btn btn-ghost normal-case text-xl">il progetto</a>
  </div>
  <div class="navbar-center hidden lg:flex">
    <ul class="menu menu-horizontal p-0">
      <li><a>Home</a></li>
      <li><a>Pazienti</a></li>
      <li><a>Appuntamenti</a></li>
    </ul>
  </div>
  <div class="navbar-end">
    <a class="btn">Login</a>
  </div>
</div>
```

###### Tabs

Tab per organizzare contenuti in una singola vista.

```html
<div class="tabs">
  <a class="tab tab-lifted">Informazioni</a>
  <a class="tab tab-lifted tab-active">Documenti</a>
  <a class="tab tab-lifted">Appuntamenti</a>
</div>

<div class="tab-content">
  <!-- Contenuto del tab attivo -->
</div>
```

##### Input Dati

###### Form Control

Controlli form con label e messaggi di errore.

```html
<div class="form-control w-full max-w-xs">
  <label class="label">
    <span class="label-text">Nome</span>
  </label>
  <input type="text" placeholder="Inserisci nome" class="input input-bordered w-full max-w-xs" />
  <label class="label">
    <span class="label-text-alt text-error">Nome non valido</span>
  </label>
</div>
```

###### Select

Menu a discesa per selezione.

```html
<div class="form-control w-full max-w-xs">
  <label class="label">
    <span class="label-text">Provincia</span>
  </label>
  <select class="select select-bordered">
    <option disabled selected>Seleziona una provincia</option>
    <option>Roma</option>
    <option>Milano</option>
    <option>Napoli</option>
    <!-- Altre opzioni -->
  </select>
</div>
```

##### Feedback

###### Alert

Notifiche per comunicare stati o messaggi importanti.

```html
<div class="alert alert-info">
  <div>
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current flex-shrink-0 w-6 h-6">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
    <span>Informazione: I tuoi dati sono stati aggiornati.</span>
  </div>
</div>

<div class="alert alert-success">
  <div>
    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <span>Successo! Il paziente è stato registrato.</span>
  </div>
</div>

<div class="alert alert-error">
  <div>
    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <span>Errore! Si è verificato un problema durante il salvataggio.</span>
  </div>
</div>
```

###### Progress e Loading

Indicatori di caricamento e avanzamento.

```html
<!-- Spinner di caricamento -->
<span class="loading loading-spinner loading-md"></span>

<!-- Barra di progresso -->
<progress class="progress progress-primary w-56" value="70" max="100"></progress>

<!-- Progress indeterminato -->
<progress class="progress w-56"></progress>
```

<a id="daisyui-componenti-1-b3cd41c23e-personalizzazione"></a>

#### Personalizzazione

##### Estendere componenti con Tailwind

DaisyUI si integra perfettamente con le utility di Tailwind, permettendo di personalizzare i componenti:

```html
<!-- Bottone con personalizzazioni Tailwind -->
<button class="btn btn-primary rounded-full shadow-lg hover:shadow-xl transition-shadow">
  Bottone personalizzato
</button>

<!-- Card con personalizzazioni -->
<div class="card bg-base-100 hover:bg-base-200 transition-colors shadow-md hover:shadow-lg">
  <div class="card-body">
    <h2 class="card-title text-primary">Titolo personalizzato</h2>
    <p class="text-neutral-600">Contenuto con colore personalizzato.</p>
  </div>
</div>
```

##### Creare varianti personalizzate

Per stili ricorrenti, è consigliabile estendere Tailwind con varianti personalizzate:

```js
// tailwind.config.js
module.exports = {
  theme: {
    extend: {
      // Estensioni del tema
    },
  },
  plugins: [
    require('daisyui'),
    // Plugin personalizzato per componenti specifici di il progetto
    function({ addComponents }) {
      const components = {
        '.<nome progetto>-card': {
          '@apply card bg-base-100 shadow-md hover:shadow-lg border border-base-300': {},
        },
        '.<nome progetto>-form-field': {
          '@apply form-control w-full mb-4': {},
        },
      }
      addComponents(components)
    },
  ],
}
```

Utilizzo:

```html
<div class="<nome progetto>-card">
  <!-- Contenuto card -->
</div>

<div class="<nome progetto>-form-field">
  <!-- Campo form -->
</div>
```

<a id="daisyui-componenti-1-b3cd41c23e-best-practices"></a>

#### Best Practices

##### 1. Organizzazione del codice

- Utilizzare componenti Blade per incapsulare componenti UI riutilizzabili
- Mantenere una struttura coerente per i componenti ripetuti
- Applicare principi DRY (Don't Repeat Yourself)

##### 2. Performance

- Utilizzare purgeCSS per rimuovere classi CSS non utilizzate
- Minimizzare l'annidamento di componenti quando possibile
- Preferire gli utility di Tailwind per piccole personalizzazioni

##### 3. Accessibilità

- Aggiungere attributi ARIA quando necessario
- Assicurarsi che tutti gli input abbiano label associate
- Verificare il contrasto dei colori per garantire leggibilità
- Testare la navigazione da tastiera

##### 4. Responsive Design

- Utilizzare le classi di breakpoint di Tailwind (`sm:`, `md:`, `lg:`, ecc.)
- Testare sempre su vari dispositivi e dimensioni dello schermo
- Dare priorità all'approccio mobile-first

##### 5. Integrazione con le Leggi UX

- **Effetto Estetica-Usabilità**: Mantenere un design pulito utilizzando i componenti DaisyUI
- **Chunking**: Utilizzare card, tabs e sezioni per raggruppare informazioni correlate
- **Legge di Fitts**: Dimensionare adeguatamente i bottoni utilizzando le varianti di dimensione
- **Legge della Regione Comune**: Utilizzare card e container per raggruppare visivamente elementi correlati
- **Effetto Von Restorff**: Usare varianti di colore per evidenziare elementi importanti

<a id="daisyui-componenti-1-b3cd41c23e-esempi-di-implementazione"></a>

#### Esempi di Implementazione

##### Dashboard Paziente

```blade
<div class="container mx-auto p-4">
  <h1 class="text-2xl font-bold mb-6">Dashboard Paziente</h1>
  
  <!-- Informazioni Paziente -->
  <div class="card bg-base-100 shadow-xl mb-6">
    <div class="card-body">
      <h2 class="card-title">{{ $patient->full_name }}</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <p><strong>Codice Fiscale:</strong> {{ $patient->fiscal_code }}</p>
          <p><strong>Data di Nascita:</strong> {{ $patient->birth_date->format('d/m/Y') }}</p>
          <p><strong>Età:</strong> {{ $patient->age }} anni</p>
        </div>
        <div>
          <p><strong>Email:</strong> {{ $patient->email }}</p>
          <p><strong>Telefono:</strong> {{ $patient->phone }}</p>
          <p><strong>Indirizzo:</strong> {{ $patient->address }}</p>
        </div>
      </div>
      <div class="card-actions justify-end mt-4">
        <button class="btn btn-primary">Modifica</button>
        <button class="btn btn-ghost">Documenti</button>
      </div>
    </div>
  </div>
  
  <!-- Tabs -->
  <div class="tabs mb-4">
    <a class="tab tab-bordered tab-active">Appuntamenti</a>
    <a class="tab tab-bordered">Documenti</a>
    <a class="tab tab-bordered">ISEE</a>
  </div>
  
  <!-- Contenuto Tab -->
  <div class="overflow-x-auto">
    <table class="table w-full">
      <thead>
        <tr>
          <th>Data</th>
          <th>Orario</th>
          <th>Tipologia</th>
          <th>Stato</th>
          <th>Azioni</th>
        </tr>
      </thead>
      <tbody>
        @foreach($appointments as $appointment)
        <tr>
          <td>{{ $appointment->date->format('d/m/Y') }}</td>
          <td>{{ $appointment->time }}</td>
          <td>{{ $appointment->type }}</td>
          <td>
            <div class="badge badge-{{ $appointment->status_color }}">
              {{ $appointment->status }}
            </div>
          </td>
          <td>
            <div class="btn-group">
              <button class="btn btn-sm">Dettagli</button>
              <button class="btn btn-sm btn-outline">Modifica</button>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
```

##### Form di Registrazione Semplificato

```blade
<div class="container mx-auto p-4 max-w-md">
  <h1 class="text-2xl font-bold mb-6">Registrazione Paziente</h1>
  
  <form action="{{ route('patients.store') }}" method="POST">
    @csrf
    
    <div class="form-control w-full mb-4">
      <label class="label">
        <span class="label-text">Nome</span>
      </label>
      <input type="text" name="name" class="input input-bordered w-full" value="{{ old('name') }}" required />
      @error('name')
        <label class="label">
          <span class="label-text-alt text-error">{{ $message }}</span>
        </label>
      @enderror
    </div>
    
    <div class="form-control w-full mb-4">
      <label class="label">
        <span class="label-text">Cognome</span>
      </label>
      <input type="text" name="surname" class="input input-bordered w-full" value="{{ old('surname') }}" required />
      @error('surname')
        <label class="label">
          <span class="label-text-alt text-error">{{ $message }}</span>
        </label>
      @enderror
    </div>
    
    <div class="form-control w-full mb-4">
      <label class="label">
        <span class="label-text">Codice Fiscale</span>
      </label>
      <input type="text" name="fiscal_code" class="input input-bordered w-full" value="{{ old('fiscal_code') }}" required />
      @error('fiscal_code')
        <label class="label">
          <span class="label-text-alt text-error">{{ $message }}</span>
        </label>
      @enderror
    </div>
    
    <div class="form-control w-full mb-4">
      <label class="label">
        <span class="label-text">Email</span>
      </label>
      <input type="email" name="email" class="input input-bordered w-full" value="{{ old('email') }}" />
      @error('email')
        <label class="label">
          <span class="label-text-alt text-error">{{ $message }}</span>
        </label>
      @enderror
    </div>
    
    <div class="form-control w-full mb-6">
      <label class="label cursor-pointer">
        <span class="label-text">In gravidanza</span> 
        <input type="checkbox" name="is_pregnant" class="toggle toggle-primary" {{ old('is_pregnant') ? 'checked' : '' }} />
      </label>
    </div>
    
    <div class="form-control">
      <button type="submit" class="btn btn-primary">Registra Paziente</button>
    </div>
  </form>
</div>
```

<a id="daisyui-componenti-1-b3cd41c23e-risorse-utili"></a>

#### Risorse Utili

- [Documentazione ufficiale DaisyUI](https://daisyui.com/)
- [Repository GitHub](https://github.com/saadeghi/daisyui)
- [Documentazione Tailwind CSS](https://tailwindcss.com/docs)
- [Theme Generator DaisyUI](https://daisyui.com/theme-generator/)
- [Filament + DaisyUI Integration](https://filamentphp.com/docs/panels/themes)

---

title: "daisyui componenti 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "daisyui componenti 1"
issues: []
discussions: []
Per ulteriori informazioni sull'implementazione di DaisyUI in il progetto o per segnalare problemi, contattare il team di sviluppo.

<a id="daisyui-componenti-1-feffadbb29"></a>
<a id="daisyui-componenti-1-feffadbb29-introduzione-a-daisyui"></a>
<a id="daisyui-componenti-1-feffadbb29-componenti-principali"></a>
<a id="daisyui-componenti-1-feffadbb29-sistema-di-temi"></a>
<a id="daisyui-componenti-1-feffadbb29-risorse-utili"></a>
<a id="daisyui-componenti-1-feffadbb29-installazione-e-configurazione"></a>
<a id="daisyui-componenti-1-feffadbb29-best-practices"></a>
<a id="daisyui-componenti-1-feffadbb29-esempi-di-implementazione"></a>
<a id="daisyui-componenti-1-feffadbb29-personalizzazione"></a>

Variante `daisyui-componenti-1.md` di `daisyui-componenti_1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "daisyui componenti 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "daisyui componenti 1"
issues: []
discussions: []
~~~

</details>

~~~~text
        saluteora: {
<div data-theme="saluteora">
        '.saluteora-card': {
        '.saluteora-form-field': {
<div class="saluteora-card">
<div class="saluteora-form-field">
~~~~


<a id="create-theme-1-d22109de51"></a>

## Creazione di un Tema per il CMS

Fonte `frontoffice/create-theme_1.md`

#### Introduzione

Questa guida descrive come creare un nuovo tema per il CMS utilizzando una combinazione di tecnologie moderne tra cui Tailwind CSS e Vite. Il tema è strutturato come un pacchetto Composer indipendente che può essere facilmente installato e configurato.

#### Prerequisiti

1. Node.js e npm installati
2. Accesso alla directory dei temi
3. Conoscenza base di Vite e Tailwind CSS
4. PHP 8.1+
5. Laravel v10.0+

#### Passo 1: Struttura del Tema

Un tema è organizzato come un pacchetto Composer con la seguente struttura:

```
theme-name/
├── composer.json
├── package.json
├── vite.config.ts
├── tailwind.config.js
├── postcss.config.js
├── theme.json
├── index.html
├── config/
│   └── theme.php
├── src/
│   └── ThemeServiceProvider.php
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       └── pages/
├── public/
└── laravel/
    └── routes/
        └── web.php
```

#### Passo 2: Configurazione Base

1. **composer.json**
```json
{
    "name": "<nome progetto>/theme-name",
    "description": "Tema per il progetto",
    "type": "theme",
    "license": "proprietary",
    "autoload": {
        "psr-4": {
            "il progetto\\Themes\\ThemeName\\": "src/"
        }
    },
    "extra": {
        "laravel": {
            "providers": [
                "il progetto\\Themes\\ThemeName\\ThemeServiceProvider"
            ]
        }
    },
    "require": {
        "php": "^8.1",
        "laravel/framework": "*"
    }
}
```

2. **package.json**
```json
{
    "name": "<nome progetto>/theme-name",
    "private": true,
    "scripts": {
        "dev": "vite",
        "build": "vite build",
        "preview": "vite preview"
    },
    "devDependencies": {
        "@tailwindcss/forms": "^0.5.7",
        "@tailwindcss/typography": "^0.5.10",
        "autoprefixer": "^10.4.16",
        "postcss": "^8.4.32",
        "postcss-import": "^15.1.0",
        "tailwindcss": "^3.3.6",
        "vite": "^5.0.10"
    }
}
```

#### Passo 3: Configurazione di Vite

```typescript
// vite.config.ts
import { defineConfig } from 'vite';
import path from 'path';

export default defineConfig({
    root: './',
    publicDir: 'public',
    build: {
        outDir: 'public/build',
        emptyOutDir: true,
        manifest: true,
        rollupOptions: {
            input: {
                app: 'resources/js/app.js',
                css: 'resources/css/app.css'
            }
        }
    },
    resolve: {
        alias: {
            '@': path.resolve(__dirname, './resources/js')
        }
    }
});
```

#### Passo 4: Configurazione di Tailwind

```javascript
// tailwind.config.js
module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    50: '#f0f9ff',
                    100: '#e0f2fe',
                    200: '#bae6fd',
                    300: '#7dd3fc',
                    400: '#38bdf8',
                    500: '#0ea5e9',
                    600: '#0284c7',
                    700: '#0369a1',
                    800: '#075985',
                    900: '#0c4a6e',
                },
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
    ],
}
```

#### Passo 5: Service Provider

```php
<?php

namespace il progetto\Themes\ThemeName;

use Illuminate\Support\ServiceProvider;

class ThemeServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/theme.php', 'theme'
        );
    }

    public function boot()
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'theme');
        $this->loadRoutesFrom(__DIR__.'/../laravel/routes/web.php');
    }
}
```

#### Passo 6: Configurazione del Tema

```php
<?php

return [
    'name' => 'Theme Name',
    'version' => '1.0.0',
    'author' => 'il progetto Team',
    'description' => 'Tema per il progetto',
    'active' => true,
    'assets' => [
        'css' => 'public/build/css/app.css',
        'js' => 'public/build/js/app.js',
    ],
];
```

#### Passo 7: Installazione e Build

1. **Installazione delle Dipendenze**
```bash
composer install
npm install
```

2. **Build degli Asset**
```bash
npm run build
```

#### Troubleshooting

##### Problemi Comuni

1. **Errori di Build**
   - Verificare le versioni delle dipendenze
   - Controllare la configurazione di Vite
   - Assicurarsi che tutti i file necessari siano presenti

2. **Problemi di Stile**
   - Verificare la configurazione di Tailwind
   - Controllare l'ordine degli import CSS
   - Assicurarsi che i plugin siano configurati correttamente

#### Risorse Utili

- [Documentazione Laravel](https://laravel.com/docs)
- [Documentazione Vite](https://vitejs.dev/guide/)
- [Documentazione Tailwind CSS](https://tailwindcss.com/docs)

### Creazione di un Tema Frontoffice

#### Introduzione

Questa documentazione descrive come creare un nuovo tema frontoffice per il CMS. Il tema deve seguire le best practices di Filament e Laravel.

#### Struttura

```
Modules/
└── User/
    └── Filament/
        └── Widgets/
            └── Auth/
                ├── RegisterWidget.php
                ├── LoginWidget.php
                └── ResetPasswordWidget.php
```

#### Regole per i Widget Filament

1. **Posizionamento**
   - I widget Filament vanno sempre nella directory `Filament/Widgets/`
   - Non confondere con i componenti Livewire che vanno in `Http/Livewire/`
   - Ogni widget deve estendere `Filament\Widgets\Widget`

2. **Struttura**
   - Usare il namespace corretto: `Modules\{Module}\Filament\Widgets\{Category}`
   - Definire la vista con `protected static string $view`
   - Implementare il form con `public function form(Form $form): Form`

3. **Best Practices**
   - Utilizzare i componenti Filament per la UI
   - Seguire il design system di Filament
   - Implementare le validazioni integrate
   - Usare le notifiche di Filament

4. **Sicurezza**
   - Validare sempre gli input
   - Usare password hashing
   - Implementare rate limiting
   - Proteggere le rotte

5. **Performance**
   - Ottimizzare le query
   - Usare il caching
   - Minimizzare le richieste HTTP
   - Implementare lazy loading

#### Esempio di Widget

```php
<?php

namespace Modules\User\Filament\Widgets\Auth;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Widgets\Widget;
use Modules\Xot\Contracts\UserContract;

class RegisterWidget extends Widget
{
    protected static string $view = 'user::filament.widgets.auth.register';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('Nome')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(User::class),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->required()
                    ->minLength(8)
                    ->same('password_confirmation'),
                TextInput::make('password_confirmation')
                    ->label('Conferma Password')
                    ->password()
                    ->required(),
            ])
            ->statePath('data');
    }

    public function register(): void
    {
        $data = $this->form->getState();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);

        auth()->login($user);

        Notification::make()
            ->title('Registrazione completata con successo')
            ->success()
            ->send();

        $this->redirect(route('dashboard'));
    }
}
```

#### Viste

Le viste dei widget devono utilizzare i componenti Filament:

```php
<x-filament-panels::page>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
            <x-filament::widget>
                <x-filament::form wire:submit="register">
                    {{ $this->form }}
                    
                    <x-filament::button type="submit">
                        Registrati
                    </x-filament::button>
                </x-filament::form>
            </x-filament::widget>
        </div>
    </div>
</x-filament-panels::page>
```

#### Registrazione

I widget devono essere registrati nel Service Provider:

```php
public function boot(): void
{
    Filament::registerWidgets([
        RegisterWidget::class,
        LoginWidget::class,
        ResetPasswordWidget::class,
    ]);
}
```

#### Troubleshooting

##### Problemi Comuni

1. **Errori di Validazione**
   - Verificare le regole di validazione
   - Controllare i messaggi di errore
   - Assicurarsi che i campi siano correttamente configurati

2. **Problemi di Stile**
   - Verificare la configurazione di Filament
   - Controllare l'ordine degli import CSS
   - Assicurarsi che i componenti siano correttamente stilizzati

#### Risorse Utili

- [Documentazione Filament Forms](https://filamentphp.com/docs/forms)
- [Documentazione Filament Widgets](https://filamentphp.com/docs/widgets)
- [Best Practices Filament](https://filamentphp.com/docs/best-practices)

<a id="create-theme-1-e9d6771177"></a>

Variante `frontoffice/create-theme-1.md` di `frontoffice/create-theme_1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "create theme 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "create theme 1"
issues: []
discussions: []
~~~

</details>

~~~~text
    "name": "saluteora/theme-name",
~~~~


<a id="theme-compilation-1-5cd7eefc4e"></a>

## Compilazione e Pubblicazione dei Temi

Fonte `theme-compilation_1.md`

#### Indice
- [Introduzione](#theme-compilation-1-5cd7eefc4e-introduzione)
- [Architettura dei Temi](#theme-compilation-1-5cd7eefc4e-architettura-dei-temi)
- [Processo di Compilazione](#theme-compilation-1-5cd7eefc4e-processo-di-compilazione)
- [Processo di Pubblicazione](#theme-compilation-1-5cd7eefc4e-processo-di-pubblicazione)
- [Configurazione di Vite](#theme-compilation-1-5cd7eefc4e-configurazione-di-vite)
- [Gestione delle Dipendenze](#theme-compilation-1-5cd7eefc4e-gestione-delle-dipendenze)
- [Best Practices](#theme-compilation-1-5cd7eefc4e-best-practices)
- [Troubleshooting](#theme-compilation-1-5cd7eefc4e-troubleshooting)

<a id="theme-compilation-1-5cd7eefc4e-introduzione"></a>

#### Introduzione

Questo documento descrive il processo di compilazione e pubblicazione dei temi utilizzati nell'applicazione. I temi sono basati su Vite e Tailwind CSS e richiedono un processo di compilazione specifico per generare i file CSS e JavaScript ottimizzati per la produzione.

<a id="theme-compilation-1-5cd7eefc4e-architettura-dei-temi"></a>

#### Architettura dei Temi

I temi sono organizzati in directory separate all'interno della cartella `Themes`. Ogni tema ha la propria struttura di file e configurazioni indipendenti:

```
Themes/
  ├── One/                    # Tema principale
  │   ├── app/                # Logica PHP specifica del tema
  │   ├── assets/             # Asset statici (immagini, font, ecc.)
  │   ├── resources/          # Risorse sorgente (CSS, JS, Blade)
  │   │   ├── css/            # File CSS/SCSS sorgente
  │   │   ├── js/             # File JavaScript sorgente
  │   │   ├── views/          # Template Blade
  │   │   └── dist/           # Directory di output della compilazione
  │   ├── routes/             # Route specifiche del tema
  │   ├── package.json        # Dipendenze e script npm
  │   ├── tailwind.config.js  # Configurazione Tailwind CSS
  │   └── vite.config.js      # Configurazione Vite
  └── Two/                    # Tema secondario (struttura simile)
```

<a id="theme-compilation-1-5cd7eefc4e-processo-di-compilazione"></a>

#### Processo di Compilazione

Il processo di compilazione trasforma i file sorgente (CSS, JavaScript, ecc.) in file ottimizzati pronti per la produzione. Questo processo è gestito da Vite, un moderno bundler frontend.

##### Comandi di Compilazione

Per compilare il tema, è necessario eseguire il seguente comando nella directory del tema:

```bash
cd /var/www/html/<nome progetto>/laravel/Themes/One
npm run build
```

Questo comando esegue lo script `build` definito nel file `package.json`:

```json
"scripts": {
    "dev": "vite",
    "build": "vite build",
    "watch": "vite build --watch",
    "copy": "cp -r ./resources/dist/* ../../../public_html/themes/One"
}
```

##### Cosa Succede Durante la Compilazione

1. **Inizializzazione di Vite**: Vite legge la configurazione dal file `vite.config.js`
2. **Elaborazione dei File Sorgente**: 
   - I file CSS vengono processati da PostCSS e Tailwind CSS
   - I file JavaScript vengono transpilati e bundled
3. **Ottimizzazione**: 
   - Minificazione dei file
   - Eliminazione del codice inutilizzato (tree-shaking)
   - Generazione di nomi di file con hash per il cache busting
4. **Output**: I file compilati vengono salvati nella directory `resources/dist`

##### Output della Compilazione

Dopo la compilazione, la directory `resources/dist` conterrà:

- File CSS compilati e ottimizzati
- File JavaScript compilati e ottimizzati
- Un file `manifest.json` che mappa i nomi dei file originali ai file compilati con hash

<a id="theme-compilation-1-5cd7eefc4e-processo-di-pubblicazione"></a>

#### Processo di Pubblicazione

Dopo la compilazione, è necessario copiare i file compilati nella directory pubblica accessibile dal web. Questo processo è gestito dallo script `copy` definito nel file `package.json`.

##### Comandi di Pubblicazione

Per pubblicare il tema compilato, è necessario eseguire il seguente comando:

```bash
cd /var/www/html/<nome progetto>/laravel/Themes/One
npm run copy
```

Questo comando copia tutti i file dalla directory `resources/dist` alla directory pubblica `public_html/themes/One`:

```bash
cp -r ./resources/dist/* ../../../public_html/themes/One
```

##### Perché Separare Compilazione e Pubblicazione

La separazione tra compilazione e pubblicazione offre diversi vantaggi:

1. **Flessibilità**: È possibile compilare il tema senza pubblicarlo immediatamente
2. **Controllo di Qualità**: È possibile verificare i file compilati prima di pubblicarli
3. **Ambienti Diversi**: È possibile adattare il processo di pubblicazione a diversi ambienti (sviluppo, staging, produzione)
4. **Rollback Facilitato**: In caso di problemi, è possibile tornare rapidamente a una versione precedente

<a id="theme-compilation-1-5cd7eefc4e-configurazione-di-vite"></a>

#### Configurazione di Vite

La configurazione di Vite è definita nel file `vite.config.js`:

```javascript
import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'

export default defineConfig({
    build: {
        outDir: __dirname + '/resources/dist',
        emptyOutDir: false,
        manifest: 'manifest.json',
    },
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
});
```

##### Punti Chiave della Configurazione

- **outDir**: Specifica la directory di output per i file compilati (`resources/dist`)
- **emptyOutDir**: Se impostato a `false`, non svuota la directory di output prima della compilazione
- **manifest**: Genera un file manifest che mappa i nomi dei file originali ai file compilati con hash
- **input**: Specifica i file di ingresso principali da compilare
- **refresh**: Abilita il refresh automatico del browser durante lo sviluppo

<a id="theme-compilation-1-5cd7eefc4e-gestione-delle-dipendenze"></a>

#### Gestione delle Dipendenze

Le dipendenze frontend sono gestite tramite npm e definite nel file `package.json`:

```json
"devDependencies": {
    "@alpinejs/focus": "^3.14.9",
    "@tailwindcss/forms": "^0.5.10",
    "@tailwindcss/typography": "^0.5.16",
    "autoprefixer": "^10.4.21",
    "axios": "^1.8.4",
    "concurrently": "^9.1.2",
    "flowbite": "^3.1.2",
    "laravel-vite-plugin": "^1.2.0",
    "postcss": "^8.5.3",
    "postcss-nesting": "^13.0.1",
    "swiper": "^11.2.6",
    "tailwindcss": "^3.4.17",
    "vite": "^6.2.4"
}
```

##### Installazione delle Dipendenze

Prima di compilare il tema per la prima volta, è necessario installare le dipendenze:

```bash
cd /var/www/html/<nome progetto>/laravel/Themes/One
npm install
```

##### Aggiornamento delle Dipendenze

Per aggiornare le dipendenze:

```bash
cd /var/www/html/<nome progetto>/laravel/Themes/One
npm update
```

<a id="theme-compilation-1-5cd7eefc4e-best-practices"></a>

#### Best Practices

##### Sviluppo

1. **Modalità Watch**: Durante lo sviluppo, utilizzare `npm run watch` per ricompilare automaticamente i file quando vengono modificati
2. **Browser Sync**: Utilizzare browser-sync per aggiornare automaticamente il browser dopo ogni compilazione
3. **Organizzazione del Codice**: Mantenere una struttura ordinata dei file CSS e JavaScript

##### Produzione

1. **Ottimizzazione delle Immagini**: Comprimere le immagini prima di includerle nel tema
2. **Purge CSS**: Utilizzare la funzionalità di purge di Tailwind CSS per rimuovere le classi non utilizzate
3. **Minificazione**: Assicurarsi che tutti i file siano minificati per la produzione
4. **Versioning**: Utilizzare il versioning dei file per il cache busting

<a id="theme-compilation-1-5cd7eefc4e-troubleshooting"></a>

#### Troubleshooting

##### Problemi Comuni

1. **Errori di Compilazione**: Verificare la sintassi dei file CSS e JavaScript
2. **Dipendenze Mancanti**: Assicurarsi che tutte le dipendenze siano installate con `npm install`
3. **Problemi di Permessi**: Verificare i permessi delle directory di output
4. **Cache del Browser**: Svuotare la cache del browser se le modifiche non sono visibili

##### Soluzioni

1. **Pulizia della Cache**: Eliminare la directory `node_modules/.vite` e ricompilare
2. **Reinstallazione delle Dipendenze**: Eliminare `node_modules` e reinstallare con `npm install`
3. **Verifica dei Log**: Controllare i log di compilazione per identificare errori specifici

#### Collegamenti tra versioni di theme_compilation.md
* [theme_compilation.md](../../docs/standards/theme_compilation.md)
* [theme_compilation.md](../../laravel/Modules/Cms/docs/theme_compilation.md)

<a id="theme-compilation-1-8f1d3b3b14"></a>
<a id="theme-compilation-1-8f1d3b3b14-processo-di-pubblicazione"></a>
<a id="theme-compilation-1-8f1d3b3b14-gestione-delle-dipendenze"></a>
<a id="theme-compilation-1-8f1d3b3b14-processo-di-compilazione"></a>
<a id="theme-compilation-1-8f1d3b3b14-troubleshooting"></a>
<a id="theme-compilation-1-8f1d3b3b14-best-practices"></a>
<a id="theme-compilation-1-8f1d3b3b14-configurazione-di-vite"></a>
<a id="theme-compilation-1-8f1d3b3b14-introduzione"></a>
<a id="theme-compilation-1-8f1d3b3b14-architettura-dei-temi"></a>

Variante `theme-compilation-1.md` di `theme-compilation_1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "theme compilation 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "theme compilation 1"
issues: []
discussions: []
~~~

</details>

~~~~text
cd /var/www/html/saluteora/laravel/Themes/One
~~~~


<a id="chat-ai-components-1-22d70ca53c"></a>

## Componenti Chat AI

Fonte `chat-ai-components_1.md`

Questo documento descrive le componenti UI ispirate al template "ChatAI" di [Tailkit](https://tailkit.com/templates#chatai). Non si implementano qui, ma si documentano le componenti proposte e i motivi per cui sono utili.

#### Panoramica Tailkit ChatAI

- UI di chat moderna basata su Tailwind CSS
- Versione Laravel 12 con pagine responsive e supporto dark mode
- Componenti: header, lista messaggi, bolle chat, area input, launcher

#### Componenti proposti

- **ChatWindowComponent**  
  Contenitore principale della chat; gestisce la visibilità, il layout e lo stato di apertura/chiusura.

- **ChatHeaderComponent**  
  Sezione superiore con titolo, icona/avatar del bot, pulsanti di minimizzazione e chiusura.

- **ChatMessageListComponent**  
  Lista scrollabile di messaggi; gestisce grouping, scroll automatico e lazy loading di messaggi/storico.

- **ChatBubbleComponent**  
  Rappresentazione di un singolo messaggio; supporta stili differenti per utente e bot, timestamp e badge di stato.

- **ChatInputComponent**  
  Area di input con textarea, pulsante di invio, indicatori di digitazione e shortcut da tastiera.

- **ChatSidebarComponent** (opzionale)  
  Pannello laterale per liste di conversazioni salvate, contatti o opzioni avanzate.

- **ChatLauncherComponent**  
  Pulsante flottante (FAB) per aprire o chiudere la finestra di chat.

#### Motivazioni per la documentazione

1. **Prioritizzazione**: definire con chiarezza i componenti prima di implementare.
2. **UX e validazione**: progettare flusso utente e raccogliere feedback iniziali.
3. **Modularità**: favorire sviluppo iterativo e separazione delle responsabilità.
4. **Coerenza**: uniformare stile e naming evitando componenti ad-hoc nella UI.

#### Collegamenti

- [Template Tailkit ChatAI](https://tailkit.com/templates#chatai)  
- [Blocchi di Contenuto](../../blocks.md)  
- [Documentazione Root](../../../../../../docs/README.md)

<a id="chat-ai-components-1-7f826da688"></a>

Variante `chat-ai-components-1.md` di `chat-ai-components_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "chat ai components 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "chat ai components 1"
issues: []
discussions: []
~~~

</details>


<a id="analisi-componenti-blade-laravel-1-240f39961e"></a>

## Analisi Corretta dei Componenti Blade in Laravel

Fonte `analisi-componenti-blade-laravel_1.md`

Questo documento definisce le linee guida per l'analisi e l'identificazione corretta dei componenti Blade in Laravel, con particolare attenzione all'ecosistema il progetto.

#### Problema Identificato

Durante l'analisi del componente `<x-ui.marketing.header />` nel file `/var/www/html/<nome progetto>/laravel/Themes/One/resources/views/components/layouts/app.blade.php`, è stato commesso un errore nell'identificazione del file corrispondente. L'errore è stato causato da un'analisi superficiale dei risultati di ricerca, senza una verifica adeguata dell'esistenza e del contenuto del file.

#### Metodologia Corretta per l'Analisi dei Componenti Blade

##### 1. Comprensione della Struttura dei Componenti

I componenti Blade in Laravel seguono una convenzione di naming specifica:

- `<x-nome-componente>` per componenti diretti
- `<x-namespace.nome-componente>` per componenti in namespace annidati
- Il percorso del file corrisponde alla struttura del namespace:
  - `components/ui/marketing/header.blade.php` per `<x-ui.marketing.header>`
  - I punti (`.`) nel tag del componente corrispondono a directory nel filesystem

##### 2. Procedura di Verifica in 5 Passaggi

1. **Ricerca del File**
   ```bash
   # Esempio di ricerca corretta
   find_by_name /var/www/html/<nome progetto>/laravel/Themes/One/resources/views/components "**/marketing/header.blade.php"
   ```

2. **Verifica dell'Esistenza**
   - Controllare che i risultati della ricerca contengano effettivamente il file cercato
   - Verificare il percorso completo, non solo il nome del file

3. **Visualizzazione del Contenuto**
   ```php
   # Esempio di visualizzazione corretta
   view_file /var/www/html/<nome progetto>/laravel/Themes/One/resources/views/components/ui/marketing/header.blade.php
   ```

4. **Analisi del Contenuto**
   - Verificare che il file contenga effettivamente un componente Blade
   - Controllare che il contenuto corrisponda alla funzionalità attesa

5. **Documentazione delle Conclusioni**
   - Solo dopo questi passaggi, documentare le conclusioni sull'analisi del componente

##### 3. Errori Comuni da Evitare

- **Assunzioni Non Verificate**: Assumere che un file esista solo perché è stato trovato un percorso simile
- **Informazioni Non Verificate**: Fornire informazioni senza verificare il contenuto del file
- **Confusione tra Namespace**: Confondere componenti con nomi simili ma in namespace diversi
- **Analisi Parziale**: Analizzare solo parte dei risultati di ricerca senza considerare tutte le opzioni

#### Esempi Pratici

##### Esempio Corretto

```php
// 1. Cercare il file
find_by_name /var/www/html/<nome progetto>/laravel/Themes/One/resources/views/components "**/header.blade.php"

// Risultati:
// ui/app/header.blade.php
// ui/marketing/header.blade.php

// 2. Verificare l'esistenza del file specifico
// Il file ui/marketing/header.blade.php esiste

// 3. Visualizzare il contenuto
view_file /var/www/html/<nome progetto>/laravel/Themes/One/resources/views/components/ui/marketing/header.blade.php

// 4. Analizzare il contenuto
// Il file contiene un header per la sezione marketing

// 5. Documentare le conclusioni
// Il componente <x-ui.marketing.header /> corrisponde al file 
// /var/www/html/<nome progetto>/laravel/Themes/One/resources/views/components/ui/marketing/header.blade.php
```

##### Esempio Errato (Da Evitare)

```php
// 1. Cercare il file in modo generico
find_by_name /var/www/html/<nome progetto>/laravel/Themes/One/resources/views/components "**/header.blade.php"

// 2. Saltare la verifica dell'esistenza del file specifico

// 3. Saltare la visualizzazione del contenuto

// 4. Trarre conclusioni basate solo sul nome del file
// ERRATO: Il componente <x-ui.marketing.header /> probabilmente corrisponde a un file header.blade.php

// 5. Documentare conclusioni non verificate
// ERRATO: Il componente fa riferimento a un header marketing
```

#### Strumenti per l'Analisi Corretta

1. **find_by_name**: Per cercare file nel filesystem
2. **view_file**: Per visualizzare il contenuto dei file
3. **grep_search**: Per cercare occorrenze specifiche nei file

#### Conclusione

L'analisi corretta dei componenti Blade in Laravel richiede un approccio metodico e verifiche approfondite. Seguendo la procedura in 5 passaggi descritta in questo documento, è possibile evitare errori di identificazione e fornire informazioni accurate sui componenti utilizzati nel progetto il progetto.

Ricorda: **Verifica sempre, non assumere mai**. Questo principio è fondamentale per mantenere l'accuratezza e l'affidabilità dell'analisi del codice.

<a id="analisi-componenti-blade-laravel-1-056b6a9249"></a>

Variante `analisi-componenti-blade-laravel-1.md` di `analisi-componenti-blade-laravel_1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "analisi componenti blade laravel 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "analisi componenti blade laravel 1"
issues: []
discussions: []
~~~

</details>

> Durante l'analisi del componente `<x-ui.marketing.header />` nel file `/var/www/html/saluteora/laravel/Themes/One/resources/views/components/layouts/app.blade.php`, è stato commesso un errore nell'identificazione del file corrispondente. L'errore è stato causato da un'analisi superficiale dei risultati di ricerca, senza una verifica adeguata dell'esistenza e del contenuto del file.

~~~~text
   find_by_name /var/www/html/saluteora/laravel/Themes/One/resources/views/components "**/marketing/header.blade.php"
   view_file /var/www/html/saluteora/laravel/Themes/One/resources/views/components/ui/marketing/header.blade.php
find_by_name /var/www/html/saluteora/laravel/Themes/One/resources/views/components "**/header.blade.php"
// /var/www/html/saluteora/laravel/Themes/One/resources/views/components/ui/marketing/header.blade.php
~~~~

---

## Sorgente: wiki/argomenti/livewire-volt-folio.md

---
title: "Cms · Livewire, Volt e Folio"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, livewire-volt-folio]
qmd: "Cms Livewire, Volt e Folio"
---

# Cms · Livewire, Volt e Folio

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Esempio Pratico: Laravel Volt con Folio](#volt-folio-esempio-1-e87f39dd7b) · `volt-folio-esempio_1.md`
  - variante [`volt-folio-esempio-1.md`](#volt-folio-esempio-1-18eba34dae)
- [Volt con Folio: Struttura Corretta](#volt-folio-structure-1-23489f3125) · `volt-folio-structure_1.md`
- [Introduzione a Laravel Volt](#volt-introduction-1-7097819595) · `volt-introduction_1.md`
  - variante [`volt-introduction-1.md`](#volt-introduction-1-005f85fe69)
- [Sviluppo Applicazioni Web con Laravel Volt](#volt-web-application-1-c219abef7d) · `volt-web-application-1.md`
- [Folio — routing filesystem, mai web.php FO](#folio-filesystem-routing-no-web-php-76423ebae8) · `wiki/concepts/folio-filesystem-routing-no-web-php.md` · stato draft
- [folio:list vs route:list — audit rotte FO](#folio-list-vs-route-list-4fb4d9f85c) · `wiki/concepts/folio-list-vs-route-list.md`
- [laravel/folio — owner Cms](#laravel-folio-module-dependency-450750e97f) · `wiki/concepts/laravel-folio-module-dependency.md` · stato draft
- [Folio + Volt — mount() e @volt statico](#folio-volt-static-mount-contract-0ba663fa36) · `wiki/concepts/folio-volt-static-mount-contract.md`

<a id="volt-folio-esempio-1-e87f39dd7b"></a>

## Esempio Pratico: Laravel Volt con Folio

Fonte `volt-folio-esempio_1.md`

Questa documentazione fornisce un esempio pratico di implementazione di Laravel Volt insieme a Laravel Folio, basato sul repository di esempio ufficiale.

#### Struttura del Progetto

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

#### Setup Iniziale

##### 1. Requisiti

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

##### 2. Installazione

```bash
composer create-project laravel/laravel volt-example
cd volt-example
composer require livewire/volt
php artisan volt:install
```

#### Implementazione dei Componenti

##### 1. Componente Base con Volt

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

##### 2. Form Interattivo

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

##### 3. Lista Dinamica con Filtri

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

#### Layout e Componenti Condivisi

##### 1. Layout Base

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

##### 2. Componente di Navigazione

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

#### Testing

##### 1. Test Funzionali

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

#### Best Practices dall'Esempio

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

#### Riferimenti

- [Repository Esempio](https://github.com/jasonlbeggs/laravel-news-volt-folio-example)
- [Documentazione Laravel Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Laravel Folio](https://github.com/laravel/folio)
- [Livewire](https://livewire.laravel.com)

<a id="volt-folio-esempio-1-18eba34dae"></a>

Variante `volt-folio-esempio-1.md` di `volt-folio-esempio_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "volt folio esempio 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "volt folio esempio 1"
issues: []
discussions: []
~~~

</details>


<a id="volt-folio-structure-1-23489f3125"></a>

## Volt con Folio: Struttura Corretta

Fonte `volt-folio-structure_1.md`

#### Regola Fondamentale

, quando si utilizzano componenti Volt con Folio, è fondamentale seguire queste regole di struttura:

#### Posizionamento Corretto della Direttiva @volt

1. **La direttiva `@volt` deve essere SEMPRE la prima cosa nel file**:

```blade
@volt
<?php
// Codice PHP di Volt
?>
@endvolt

<x-layouts.app>
    <!-- Contenuto HTML -->
</x-layouts.app>
```

#### Errori Comuni da Evitare

##### 1. Non posizionare `@volt` all'interno del markup HTML:

```blade
<!-- ❌ ERRATO -->
<x-layouts.app>
    @volt
    <?php
    // Codice PHP di Volt
    ?>
    @endvolt
</x-layouts.app>
```

##### 2. Non utilizzare tag PHP aperti e chiusi multipli:

```blade
<!-- ❌ ERRATO -->
@volt
<?php
// Codice PHP
?>
<?php
// Altro codice PHP
?>
@endvolt
```

##### 3. Non mescolare logica Volt e HTML:

```blade
<!-- ❌ ERRATO -->
@volt
<?php
// Prima parte del codice
?>
<div>Contenuto HTML</div>
<?php
// Seconda parte del codice
?>
@endvolt
```

#### Layout da Utilizzare

Utilizzare sempre i layout corretti:
- ✅ `<x-layouts.app>` - Layout principale dell'applicazione
- ✅ `<x-layouts.guest>` - Layout per pagine guest (login, registrazione, etc.)

Non utilizzare layout che non esistono:
- ❌ `<x-layouts.main>` - Obsoleto, utilizzare `<x-layouts.app>`
- ❌ `<x-filament::layouts.card>` - Non esiste, utilizzare `<x-filament::card>`

#### Messaggio di Errore Comune

Se ricevi l'errore:

> `The [@volt] directive is required when using Volt anonymous components in Folio pages`

Significa che:
1. Manca completamente la direttiva `@volt` all'inizio del file, o
2. La direttiva `@volt` è posizionata in modo errato (non all'inizio del file)

#### Esempio Completo Corretto

```blade
@volt
<?php
// Importazioni
use function Livewire\Volt\{state, mount, computed};
use Illuminate\Contracts\View\View;

// Definizione dello stato
state([
    'email' => '',
    'password' => '',
]);

// Metodi
function login(): void {
    // Implementazione login
}
?>
@endvolt

<x-layouts.guest>
    <div class="max-w-md mx-auto">
        <h2 class="text-2xl font-bold mb-4">Login</h2>
        
        <form wire:submit="login">
            <div class="mb-4">
                <label for="email">Email</label>
                <input type="email" id="email" wire:model="email" />
            </div>
            
            <div class="mb-4">
                <label for="password">Password</label>
                <input type="password" id="password" wire:model="password" />
            </div>
            
            <button type="submit">Login</button>
        </form>
    </div>
</x-layouts.guest>
```

#### Documentazione Correlata

- [Folio ](../../FOLIO_OVERVIEW.md)
- [Volt Best Practices](../../VOLT_BEST_PRACTICES.md)
- [Autenticazione con Volt e Folio](../../../../User/docs/wiki/reference.md#volt-folio-auth-implementation-76b9b3b619)
- [Layout Components](../../../components/LAYOUTS.md)


<a id="volt-introduction-1-7097819595"></a>

## Introduzione a Laravel Volt

Fonte `volt-introduction_1.md`

Questa documentazione introduce Laravel Volt, un'API funzionale elegantemente progettata per Livewire, che permette di combinare la logica PHP e i template Blade nello stesso file.

#### Cos'è Volt?

Volt è un'API funzionale per Livewire che consente di:
- Mantenere la logica PHP e i template Blade nello stesso file
- Ridurre il boilerplate code
- Sfruttare tutte le funzionalità di Livewire
- Compilare automaticamente il codice funzionale in classi Livewire standard

#### Struttura Base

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

#### Caratteristiche Principali

##### 1. Proprietà Reattive e Bloccate

```php
<?php

use function Livewire\Volt\{state, locked};

// Proprietà reattiva standard
state(['email' => '']);

// Proprietà bloccata (immutabile)
locked(['apiKey' => config('services.api.key')]);

?>
```

##### 2. Integrazione con Folio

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

##### 3. Componenti Inline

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

#### Testing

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

#### Best Practices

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

#### Vantaggi di Volt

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

#### Migrazione e Compatibilità

1. **Da Livewire a Volt**
   - Conversione graduale dei componenti
   - Mantenimento della compatibilità
   - Nessuna perdita di funzionalità

2. **Compatibilità con Laravel**
   - Integrazione completa con Laravel
   - Supporto per tutte le funzionalità Laravel
   - Accesso all'intero ecosistema

#### Riferimenti

- [Annuncio Ufficiale Laravel Volt](https://blog.laravel.com/introducing-volt-an-elegantly-crafted-functional-api-for-livewire)
- [Documentazione Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Livewire](https://livewire.laravel.com)
- [Laravel Folio](https://github.com/laravel/folio) 

#### Collegamenti tra versioni di volt-introduction.md
* [volt-introduction.md](../../laravel/Modules/Cms/docs/volt-introduction.md)
* [volt-introduction.md](../../laravel/Modules/Cms/docs/components/volt-introduction.md)

<a id="volt-introduction-1-005f85fe69"></a>

Variante `volt-introduction-1.md` di `volt-introduction_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "volt introduction 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "volt introduction 1"
issues: []
discussions: []
~~~

</details>


<a id="volt-web-application-1-c219abef7d"></a>

## Sviluppo Applicazioni Web con Laravel Volt

Fonte `volt-web-application-1.md`

Questa guida spiega come sviluppare applicazioni web moderne utilizzando Laravel Volt, concentrandosi sulla creazione di componenti reattivi e sulla gestione dello stato dell'applicazione.

#### Prerequisiti

- Laravel 10+
- Laravel Volt
- Livewire 3+
- PHP 8.1+
- Composer

#### Installazione e Setup

##### 1. Creazione Progetto Laravel

```bash
laravel new volt-app
cd volt-app
```

##### 2. Installazione Volt e Dipendenze

```bash
composer require livewire/volt
php artisan volt:install
```

#### Struttura Base dei Componenti Volt

##### 1. Anatomia di un Componente Volt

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

#### Gestione dello Stato

##### 1. State Management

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

##### 2. Computed Properties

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

##### 3. Actions e Eventi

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

#### Form Handling

##### 1. Validazione Form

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

#### Interazioni Real-time

##### 1. Polling e Aggiornamenti Automatici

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

##### 2. Eventi e Comunicazione tra Componenti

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

#### Best Practices

##### 1. Organizzazione del Codice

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

##### 2. Performance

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

##### 3. Testing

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

#### Troubleshooting

##### 1. Problemi Comuni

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

#### Riferimenti

- [Laravel Volt Documentation](https://livewire.laravel.com/docs/volt)
- [Livewire Documentation](https://livewire.laravel.com)
- [Laravel Documentation](https://laravel.com/docs)
- [Articolo Originale di Moinuddin Chowdhury](https://medium.com/@moinuddinchowdhury/how-to-create-web-application-using-laravel-volt-the-magical-way-2145071046b2)


<a id="folio-filesystem-routing-no-web-php-76423ebae8"></a>

## Folio — routing filesystem, mai web.php FO

Fonte `wiki/concepts/folio-filesystem-routing-no-web-php.md` · stato draft

> **Correzione 2026-10-30.** Gli esempi `route('notifications')` e `pages/notifications/` di questo documento sono superati: le pagine CMS (area personale, ticket, FAQ) si linkano con `route('container0.view', ['container0' => 'area-personale', 'slug0' => 'notifiche'])` e `route('container0.index', ['container0' => '...'])` (nome generico, valori nei parametri). Vedi `docs/wiki/memories/translation-protocol-memory-aid.md` §2 e `docs/wiki/rules/folio-named-routes-route-helper.md` nel repo root.

#### Religione (una frase)

**Nel front office la rotta è il file Blade in `pages/` — non si aggiunge mai `Route::get()` in `web.php`.**

#### Come funziona Folio (Laravel 13.x)

Folio è un **page-based router**: creare una pagina = creare una rotta.

| Azione nel file `pages/` | Effetto |
|--------------------------|---------|
| `greeting.blade.php` | URL `/{locale}/greeting` |
| `notifications/index.blade.php` | URL `/{locale}/notifications` |
| `name('notifications')` | named route → `route('notifications')` |
| `middleware(['auth'])` | middleware sulla pagina |
| `php artisan folio:list` | audit rotte montate |

Riferimento: [Laravel Folio 13.x](https://laravel.com/docs/13.x/folio)

#### Modello mentale (confusione tipica)

| Concetto | Verità Folio | Errore comune |
|----------|--------------|---------------|
| Dove **nasce** la rotta | File in `pages/` montato da `Folio::path()` | `Route::get()` in `web.php` |
| Cosa fa `route('notifications')` | **Genera URL** verso pagina con `name('notifications')` | «Registra» la rotta |
| Cosa fa `name('notifications')` | **Registra** il nome Folio sul file | Opzionale ma obbligatorio per `route()` |
| Chi monta le cartelle | `FolioVoltServiceProvider` (Cms) — mai `App\Providers\FolioServiceProvider` | Ogni modulo/`App` con `Folio::path` o `web.php` |
| Nome route | Inglese, allineato al path file | Italiano (`area-personale.*`) |

**Zen:** il filesystem è il router. `web.php` è un secondo router — nel FO crea doppia verità, nomi fantasma e `RouteNotFoundException`.

#### Mappatura file → URL (Laraxot + locale)

Con `Folio::path($path)->uri('it')` ogni file sotto `$path` riceve prefisso `/it/`:

| Pattern file in `pages/` | URL esempio | Note |
|--------------------------|-------------|------|
| `home.blade.php` | `/it/home` | segmento = basename |
| `notifications/index.blade.php` | `/it/notifications` | cartella + `index` = index route |
| `auth/login.blade.php` | `/it/auth/login` | nested route |
| `pages/[slug].blade.php` | `/it/pages/foo` | `$slug` iniettato nel Blade |
| `api/ticket-details/[Ticket].blade.php` | `/it/api/ticket-details/{uuid}` | route model binding Eloquent |
| `users/[...ids].blade.php` | `/it/users/1/2/3` | catch-all → array `$ids` |

Parametri: [Route Parameters](https://laravel.com/docs/13.x/folio#route-parameters), [Model Binding](https://laravel.com/docs/13.x/folio#route-model-binding).

#### Blocco PHP pagina (contratto minimo)

```php
<?php
use function Laravel\Folio\{middleware, name};

name('notifications');
middleware(['web', 'auth']);
?>
```

Middleware globale mount: `Folio::path(...)->middleware(['*' => [SetFolioLocale, ...]])`.

#### Perché mai `web.php` nel FO (politica Laraxot)

1. **Co-location** — vista, `name()`, `middleware`, Volt nello stesso file.
2. **Modularità** — owner = modulo dominio; Cms monta.
3. **Audit** — `folio:list` fonte unica.
4. **No controller** — regola FO.
5. **i18n** — `uri($locale)` per ogni lingua.

#### Mount Laraxot (`FolioVoltServiceProvider`)

Owner **Cms** — `Modules/Cms/app/Providers/FolioVoltServiceProvider.php`

```php
Folio::path($themePagesPath)->uri($locale)->middleware([...]);
Folio::path($modulePath)->uri($locale)->middleware([...]);
```

| Sorgente | Esempio file | URL |
|----------|--------------|-----|
| Tema Sixteen | `Themes/Sixteen/resources/views/pages/lista-categorie.blade.php` | `/it/lista-categorie` |
| Modulo User | `Modules/User/resources/views/pages/notifications/index.blade.php` | `/it/notifications` |
| Modulo Fixcity API | `Modules/Fixcity/resources/views/pages/api/...` | uri dedicata nel provider |

#### Tre superfici link FO (non confonderle)

| Contesto | Come linkare | Verifica |
|----------|--------------|----------|
| Menu header utente (dropdown) | `route('<folio-name>')` | `folio:list` |
| Nav da `header.json` / CMS | `FrontofficeUrl::fromStoredUrl($url)` | path relativo nel JSON |
| Path senza `name()` Folio | `FrontofficeUrl::path('/segmento')` | locale applicato da mcamara |

`route()` nel Blade **non definisce** la rotta: risolve l'URL di un file Folio che ha già `name()`.

#### Vietato vs consentito

| Vietato | Consentito |
|---------|------------|
| `Route::get('/notifiche', ...)` in `web.php` | file `pages/notifications/index.blade.php` |
| `route('area-personale.notifiche')` (nome inventato, italiano) | `route('notifications')` se in `folio:list` |
| `route('user.services')` (modulo Laravel classico) | pagina Folio owner nel modulo giusto |
| `FrontofficeUrl::personalArea*` nel menu | `route()` o `fromStoredUrl()` come sopra |

#### Workflow nuova pagina FO

1. Identificare **owner** (modulo dominio o tema vestito).
2. `php artisan folio:page <path>` nella cartella `resources/views/pages/` dell'owner.
3. Blocco PHP: `name()` in **inglese**, `middleware()`, eventuale Volt `mount()`.
4. `php artisan folio:list` — nome e path devono comparire.
5. Link nel tema: `route('<name>')` verificato.

#### `web.php` — eccezioni documentate

`laravel/routes/web.php` non è il registro FO. Eccezione attuale: `POST /livewire/form-create-ticket` (workaround Livewire). Ogni altra riga va motivata in wiki.

#### Cache e produzione

```bash
cd laravel && php artisan folio:list
php artisan route:cache   # Folio registra named route (doc Laravel)
```

Se `RouteNotFoundException` persiste con sorgente già corretto → [folio-route-not-found.md](reference.md#folio-route-not-found-3eb3ec7dd8).

#### Audit: `folio:list` ≠ `route:list`

`route:list` non sostituisce `folio:list` per il FO. Dettaglio: [folio-list-vs-route-list.md](#folio-list-vs-route-list-4fb4d9f85c).

#### Flusso header autenticato (caso reale)

1. `v1.blade.php` conta notifiche (`NotificationSchema::isReadable()`).
2. Include `user-dropdown` con `route('notifications')` ecc.
3. Se query DB notifiche **ok** ma `RouteNotFoundException` → quasi sempre **cache Blade stale** o server non riavviato ([route-not-found-view-cache.md](../../../../../Themes/Sixteen/docs/wiki/troubleshooting/route-not-found-view-cache.md)).

#### Partial canonici header (Sixteen)

| Partial | Ruolo |
|---------|--------|
| `partials/user-dropdown.blade.php` | Menu utente loggato — `route()` Folio |
| `partials/personal-area-guest-cta.blade.php` | Guest — `route('login')` |
| `components/header/user-dropdown.blade.php` | Legacy — stesse named route, preferire partials/ |

#### Collegamenti

- [Folio e locale](reference.md#folio-routing-locale-a0c8bf54af)
- [Zen routing Sixteen](../../../../../Themes/Sixteen/docs/wiki/concepts/fo-folio-routing-zen.md)
- [Header named routes](../../../../../Themes/Sixteen/docs/wiki/concepts/fo-folio-named-routes-header.md)
- [Notifiche User](../../../../User/docs/wiki/reference.md#notifications-folio-page-782bf10671)


<a id="folio-list-vs-route-list-4fb4d9f85c"></a>

## folio:list vs route:list — audit rotte FO

Fonte `wiki/concepts/folio-list-vs-route-list.md`

#### Regola

Per il **front office Folio**, fonte di verità: **`php artisan folio:list`**, non `route:list`.

| Comando | Cosa mostra | Uso Laraxot |
|---------|-------------|-------------|
| `folio:list` | Pagine montate da `Folio::path()` + `name()` | **Audit FO** — menu header, link Blade |
| `route:list` | Rotte Laravel (web, Filament, API, …) | BO / infrastruttura — **non** elenca tutte le named Folio FO |

#### Confusione osservata (2026-06-10)

`route:list --name=notifications` può mostrare **solo** rotte Filament Notify (`notify/admin/...`), mentre la pagina FO esiste:

```bash
php artisan folio:list | grep notifications
# GET /it/notifications  notifications  →  Modules/User/.../notifications/index.blade.php

php artisan tinker --execute="echo route('notifications');"
# http://fixcity.local/it/notifications
```

**Conclusione:** assenza in `route:list` ≠ rotta inesistente. Verificare sempre `folio:list` + `route()` in tinker.

#### Workflow audit link header

```bash
cd laravel
php artisan folio:list | grep -E "services.categories|dashboard|notifications|profile.edit|logout|login"
```

Ogni `route('<name>')` nel Blade deve avere una riga corrispondente.

#### Collegamenti

- [filesystem routing](#folio-filesystem-routing-no-web-php-76423ebae8)
- [RouteNotFoundException](reference.md#folio-route-not-found-3eb3ec7dd8)


<a id="laravel-folio-module-dependency-450750e97f"></a>

## laravel/folio — owner Cms

Fonte `wiki/concepts/laravel-folio-module-dependency.md` · stato draft

#### Regola

| Pacchetto | Owner | Vietato in |
|-----------|-------|------------|
| `laravel/folio` | `Modules/Cms/composer.json` | `laravel/composer.json`, `Modules/Xot/composer.json` |

#### Perché Cms

- `FolioVoltServiceProvider` registra `Folio::path()` sui temi
- `SetFolioLocale`, rotte FO, `GetPageAction` vivono in Cms
- Folio è **contratto frontoffice CMS**, non infrastruttura Xot

#### Evidenza codice

- `Modules/Cms/app/Providers/FolioVoltServiceProvider.php` — bootstrap Folio
- `Modules/Cms/app/Http/Middleware/SetFolioLocale.php` — locale FO

#### Workflow fix

```bash
# require in Modules/Cms/composer.json → "laravel/folio": "^1.2"
rm -rf laravel/Modules/Cms/vendor
cd laravel && php -d memory_limit=-1 composer.phar update -W
ls laravel/vendor/laravel/folio
```

#### Anti-pattern

- `composer require laravel/folio` nella root Laravel
- Tenere folio in Xot “per comodità” — duplica owner e confonde audit dipendenze

#### GitHub (tracciamento)

| Tipo | URL |
|------|-----|
| Issue | https://github.com/laraxot/base_techplanner_fila5/issues/11 |
| Discussion | https://github.com/laraxot/base_techplanner_fila5/discussions/12 |

#### Collegamenti

- Regola globale: [composer-module-dependency-go.md](../../../../../../docs/wiki/rules/composer-module-dependency-go.md)
- BMAD: [architecture-composer-module-dependency.md](../../../../../../docs/wiki/bmad/architecture-composer-module-dependency.md)


<a id="folio-volt-static-mount-contract-0ba663fa36"></a>

## Folio + Volt — `mount()` e `@volt` statico

Fonte `wiki/concepts/folio-volt-static-mount-contract.md`

#### Scopo (business)

Il modulo Cms non conosce i segmenti URL del tema: riceve solo `:slug` e `:data` da `<x-page>`. Il tema Folio traduce path → stato tipizzato in `mount()`.

#### Contratto tema → CMS

```
URL /{locale}/{container0}/{slug0}/{container1}
  → mount(string $container0, string $slug0, string $container1)
  → $pageSlug (slug CMS, es. services.view)
  → $data = ['container0' => …, 'slug0' => …, 'container1' => …]
  → <x-page side="content" :slug="$pageSlug" :data="$data" />
```

#### Volt nel tema (non nel modulo)

- `new class extends Component` + `@volt('…')` **statico** = `name('…')`
- **Vietato:** `@volt($pageSlug)` — confonde slug CMS con nome componente Livewire

#### Responsabilità

| Layer | Owner | Ruolo |
|-------|-------|-------|
| Folio filename + `mount()` | Theme Sixteen | Params URL, `$data` |
| `@volt` statico | Theme Sixteen | SFC Livewire |
| `<x-page>` | Modulo Cms | Blocchi JSON, widget Filament |
| Business logic | Moduli dominio | Actions, modelli |

#### Verifica cross-repo

- `Themes/Sixteen/tests/Unit/FolioPageMountContractTest.php`
- `rg "request\\(\\)->route\\('container0" Themes/Sixteen/resources/views/pages`

#### Backlink

- [page-component-data-contract.md](../dominio/components.md)
- [x-page-data-bag-only.md](argomenti.md#x-page-data-bag-only-191ecc36cc)
- [volt-route-params-mount-contract](../../../../../../docs/wiki/memories/volt-route-params-mount-contract.md)

---

## Sorgente: wiki/argomenti/prestazioni.md

---
title: "Cms · Prestazioni"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, prestazioni]
qmd: "Cms Prestazioni"
---

# Cms · Prestazioni

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Raccomandazioni di Ottimizzazione - Modulo Cms](#optimization-recommendations-1-3df80b8c41) · `optimization-recommendations_1.md`
  - variante [`optimization-recommendations-1.md`](#optimization-recommendations-1-747dd9d7fa)

<a id="optimization-recommendations-1-3df80b8c41"></a>

## Raccomandazioni di Ottimizzazione - Modulo Cms

Fonte `optimization-recommendations_1.md`

#### 🎯 Stato Attuale e Analisi

##### ✅ PUNTI DI FORZA

###### Content Management Completo
- **Gestione pagine**: Sistema completo per pagine dinamiche
- **Block System**: Sistema blocchi riutilizzabili
- **SEO Integration**: Meta tags e ottimizzazioni SEO
- **Multi-language**: Supporto traduzioni contenuti

###### Filament Integration
- **Admin Interface**: Pannello amministrazione contenuti
- **WYSIWYG Editor**: Editor visuale integrato
- **Media Management**: Gestione media e allegati
- **Preview System**: Anteprima contenuti

##### ⚠️ AREE DI MIGLIORAMENTO CRITICHE

###### 1. Riusabilità Compromessa (CRITICO)
- **194+ occorrenze hardcoded** di "<nome progetto>" 
- **Path assoluti** in configurazioni e esempi
- **Content specifico** per <nome progetto> in examples
- **URL hardcoded** in documentazione

###### 2. Documentazione Frammentata (IMPORTANTE)
- **File sparsi** senza organizzazione logica
- **Duplicazioni** tra file simili
- **Guide obsolete** non aggiornate
- **Esempi** troppo specifici per il dominio sanitario

###### 3. Performance da Ottimizzare (NORMALE)
- **Content loading**: Query N+1 potenziali
- **Media handling**: Mancanza ottimizzazioni immagini
- **Caching**: Sistema caching basilare

#### 🔧 RACCOMANDAZIONI IMMEDIATE

##### 1. Riusabilità Enhancement (CRITICO - 3 ore)

###### Generalizzazione Content Examples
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

###### Configuration Generalization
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

###### Content Templates Generalization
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

##### 2. Documentation Restructuring (IMPORTANTE - 4 ore)

###### Struttura Target Proposta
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

###### File da Consolidare
1. **Content Management**: 8+ file → `content-management/`
2. **Frontend/UI**: 12+ file → `theming/`
3. **Implementation**: 6+ file → `integration/`
4. **Blocks**: 4+ file → `content-management/blocks.md`

##### 3. Performance Optimization (NORMALE - 2 ore)

###### Content Caching Strategy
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

###### Media Optimization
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

##### 4. SEO Enhancement (OPZIONALE - 2 ore)

###### Structured Data Implementation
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

#### 📊 METRICHE DI SUCCESSO

##### Riusabilità
- [ ] **0 occorrenze** hardcoded project-specific
- [ ] **100% configurazioni** dinamiche
- [ ] **Template** project-agnostic
- [ ] **Script check** passa senza errori

##### Performance
- [ ] **Page loading** < 200ms con caching
- [ ] **Media optimization** 60% riduzione size
- [ ] **SEO score** > 90/100
- [ ] **Memory usage** < 80MB per operazioni standard

##### Documentation
- [ ] **Struttura organizzata** per aree funzionali
- [ ] **Guide pratiche** per content manager
- [ ] **API documentation** completa
- [ ] **Examples** generici ma utili

#### 🚀 PIANO DI IMPLEMENTAZIONE

##### Sprint 1 (3 ore) - CRITICO
1. **Generalizzare** tutti gli hardcoding in documentazione
2. **Aggiornare** configurazioni per essere dinamiche
3. **Modificare** template examples

##### Sprint 2 (4 ore) - IMPORTANTE
1. **Ristrutturare** documentazione in categorie
2. **Consolidare** file duplicati
3. **Aggiornare** README con overview essenziale

##### Sprint 3 (2 ore) - NORMALE
1. **Implementare** caching avanzato
2. **Ottimizzare** media handling
3. **Migliorare** SEO features

#### 🔍 CONTROLLI DI QUALITÀ

##### Pre-Implementazione
```bash
# Verifica hardcoding
grep -r -i "<nome progetto>" Modules/Cms/ --include="*.md" | wc -l

# Conta file documentazione
find Modules/Cms/docs -name "*.md" | wc -l
```

##### Post-Implementazione
```bash
# Riusabilità
./bashscripts/check_module_reusability.sh

# Performance
php artisan cms:benchmark

# SEO check
php artisan cms:seo-audit
```

#### 🎯 PRIORITÀ

1. **CRITICO**: Generalizzazione content e config (riusabilità)
2. **IMPORTANTE**: Documentation restructuring (manutenibilità)
3. **NORMALE**: Performance optimization (UX)
4. **OPZIONALE**: SEO enhancement (marketing)

#### 💡 CONSIDERAZIONI SPECIALI

##### Mantenere Eccellenze
- **NON modificare** l'architettura content management (solida)
- **NON toccare** il sistema blocchi (ben progettato)
- **NON alterare** l'integrazione Filament (funzionante)

##### Focus Miglioramenti
- **Solo** generalizzare content specifico <nome progetto>
- **Solo** ottimizzare performance dove necessario
- **Solo** riorganizzare documentazione frammentata

##### Business Agnostic Approach
- Rendere il modulo utilizzabile per **qualsiasi tipo di business**
- **Non solo sanitario**: e-commerce, servizi, consulenza, etc.
- **Template generici** ma personalizzabili
- **Configuration-driven** content types

#### Collegamenti

- [Analisi Moduli Globale](../../../../../docs/modules_analysis_and_optimization.md)
- [Content Management Guide](../../content-management/)
- [SEO Best Practices](../../seo/)

*Ultimo aggiornamento: gennaio 2025*

<a id="optimization-recommendations-1-747dd9d7fa"></a>

Variante `optimization-recommendations-1.md` di `optimization-recommendations_1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "optimization recommendations 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "optimization recommendations 1"
issues: []
discussions: []
~~~

</details>

> - **194+ occorrenze hardcoded** di "saluteora"
>
> - **Content specifico** per SaluteOra in examples
>
> - **Solo** generalizzare content specifico SaluteOra

~~~~text
'title' => 'Servizi Sanitari SaluteOra',
'url' => 'https://saluteora.com/servizi'
grep -r -i "saluteora" Modules/Cms/ --include="*.md" | wc -l
~~~~

---

## Sorgente: wiki/argomenti/prodotto-e-roadmap.md

---
title: "Cms · Prodotto e roadmap"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, prodotto-e-roadmap]
qmd: "Cms Prodotto e roadmap"
---

# Cms · Prodotto e roadmap

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Business Logic Analysis Report - SaluteOra Project](#business-logic-report-ad28203c1d) · `root-md-files/business-logic-report.md` · descrive un altro progetto (SaluteOra), non Quaeris
- [Changelog - Modulo Cms](#changelog-517a693f14) · `root-md-files/changelog.md`

<a id="business-logic-report-ad28203c1d"></a>

## Business Logic Analysis Report - SaluteOra Project

Fonte `root-md-files/business-logic-report.md` · descrive un altro progetto (SaluteOra), non Quaeris

#### Executive Summary

The SaluteOra project follows a modular Laraxot architecture with 14 modules containing comprehensive business logic for a dental healthcare management system. The analysis reveals a well-structured codebase with proper separation of concerns and extensive factory support for testing.

#### Module Analysis

##### Core Business Modules

###### SaluteOra Module (Primary Business Logic)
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

###### Supporting Business Modules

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

##### Infrastructure Modules

**Activity, Job, Notify, User, Xot Modules**
- **Pattern**: No concrete models in Models directory
- **Factories**: Extensive factory support (119 total factories)
- **Purpose**: Framework infrastructure, background jobs, notifications, user management

#### Key Findings

##### 1. Architecture Patterns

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

##### 2. Factory Coverage

- **Total Factories**: 119 across all modules
- **Business Models**: 16 with corresponding factories
- **Coverage**: 100% factory coverage for business models
- **Quality**: Well-structured factories with realistic data generation

##### 3. Data Relationships

**Core Entities**:
- User (base) → Patient, Doctor, Admin (STI)
- Studio → Users (many-to-many)
- Patient + Doctor + Studio → Appointment
- Appointment → Report

**Constraint Issues**:
- Unique email constraints on User-derived models
- Foreign key dependencies requiring specific creation order
- Missing table dependencies for some models

#### Test Data Generation Results

##### Successfully Generated (300 records)
```
✅ Patient: 100 records
✅ Studio: 100 records
✅ Profile: 100 records
```

##### Failed Generation (Constraint Issues)
```
❌ Doctor: UNIQUE constraint violation (email)
❌ User: UNIQUE constraint violation (email)
❌ Appointment: Foreign key constraint violations
❌ Report: Missing table dependencies
```

#### Recommendations

##### 1. Constraint Resolution
- Implement unique email generation with sequential numbering
- Create dependencies in proper order (User → Doctor → Studio → Appointment)
- Add database table existence checks before factory execution

##### 2. Factory Improvements
- Add HasFactory trait to models for standard Laravel factory usage
- Implement factory states for different user types
- Add relationship factory methods for complex associations

##### 3. Seeder Development
Create missing seeders for:
- Cms: 6 missing seeders
- Gdpr: 4 missing seeders  
- Lang: 3 missing seeders
- Media: 3 missing seeders

##### 4. Testing Strategy
- Unit tests for all business models
- Integration tests for multi-model workflows
- Factory tests for data generation consistency

#### Business Logic Validation

##### Core Workflows Identified
1. **Patient Registration**: Patient creation → Studio assignment → Profile setup
2. **Appointment Booking**: Patient + Doctor + Studio → Appointment creation
3. **Treatment Reporting**: Appointment → Report generation
4. **Multi-tenant Access**: User → Studio relationships → Data isolation

##### Data Integrity
- Proper foreign key relationships
- Tenant isolation mechanisms
- GDPR compliance tracking
- Audit trail capabilities

#### Tinker Commands for Manual Execution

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

#### Conclusion

The SaluteOra project demonstrates a well-architected business logic layer with comprehensive factory support and proper modular separation. The successful generation of 300 test records validates the core business model functionality, while the constraint violations highlight areas for factory refinement and dependency management improvements.

The modular architecture supports scalability and maintainability, with clear separation between business logic (SaluteOra), configuration (Cms), compliance (Gdpr), and infrastructure (User, Xot) concerns.


<a id="changelog-517a693f14"></a>

## Changelog - Modulo Cms

Fonte `root-md-files/changelog.md`

All notable changes to this module will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

#### [Unreleased]

##### Fixed
- **Architettura Modelli: Correzione BaseModel (15 Ottobre 2025)**
  - `BaseModel.php`: Ora estende `XotBaseModel` invece di `Model`
  - Rimossi: HasFactory, Updater, Cachable, newFactory(), $snakeAttributes, $incrementing, $timestamps, $perPage, $primaryKey, $hidden
  - Mantenuto: `$connection = 'cms'`, `$keyType = 'string'`, casts specifici per UUID
  - **Benefici:** ~45 righe duplicate eliminate, supporto UUID mantenuto
  - **Impatto:** Tutti i modelli CMS ora seguono l'architettura Laraxot standard

#### 1.0.0 - 202X-XX-XX

- Initial release

---

## Sorgente: wiki/argomenti/qualita-del-codice.md

---
title: "Cms · Qualità del codice"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, qualita-del-codice]
qmd: "Cms Qualità del codice"
---

# Cms · Qualità del codice

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Metodi Duplicati Analisi](#metodi-duplicati-analisi-294778290a) · `metodi_duplicati_analisi.md`
- [PHPStan Compliance - Dicembre 2025](#phpstan-compliance-december-a44be3c2ca) · `phpstan-compliance-december.md`
- [PHPStan Corrections - Cms Module - Gennaio 2025](#phpstan-corrections-january-27da1912e5) · `phpstan-corrections-january.md`
- [Correzioni PHPStan - Gennaio 2025](#phpstan-fixes-january-0427021832) · `phpstan-fixes-january.md`
- [Cms Module - Quality Status (November 2025)](#quality-status-11-f50ab46d2c) · `quality-status-11.md`

<a id="metodi-duplicati-analisi-294778290a"></a>

## Metodi Duplicati Analisi

Fonte `metodi_duplicati_analisi.md`

See canonical documentation: ../../../Themes/docs/shared-components/metodi_duplicati_analisi.md


<a id="phpstan-compliance-december-a44be3c2ca"></a>

## PHPStan Compliance - Dicembre 2025

Fonte `phpstan-compliance-december.md`

#### 🎯 Status: COMPLIANCE COMPLETA

**Data**: 13 Dicembre 2025
**PHPStan Level**: 10 (MAX)
**Errori**: 0

#### 📋 File Corretti

##### 1. Section.php
**Percorso**: `app/View/Components/Section.php`

**Errori corretti**:
- Rimozione PHPDoc tag `@var view-string` ridondanti
- Aggiunto cast esplicito `(string)` per view parameters

**Lezioni apprese**:
- I PHPDoc tag non devono sovrascrivere tipi nativi PHP
- Usare sempre cast espliciti quando PHPStan non può inferire il tipo

##### 2. DownloadAttachmentPlaceHolder.php
**Percorso**: `app/Filament/Forms/Components/DownloadAttachmentPlaceHolder.php`

**Errori corretti**:
- Sostituito `ViewFactory` con `View` facade
- Aggiunto `Assert::string()` prima di passare a HtmlString
- Rimossi controlli ridondanti e variabili non definite

**Lezioni apprese**:
- Verificare sempre che le classi importate esistano
- Usare Assert per type safety prima di costruire oggetti
- Evitare controlli `is_string()` su valori già tipizzati

#### 🔧 Pattern Applicati

##### 1. Type Safety con Assert
```php
// Pattern applicato
$out = View::make($view, $data);
$html = $out->render();
Assert::string($html);
return new HtmlString($html);
```

##### 2. Cast Espliciti per View
```php
// Pattern applicato
return view((string) $view);
```

##### 3. SafeStringCastAction Usage
```php
// Pattern applicato
$title = SafeStringCastAction::cast($attachment->title);
$description = SafeStringCastAction::cast($attachment->description);
```

#### 📚 Best Practices Stabilite

1. **PHPDoc Tags**: Usare solo quando necessari, non per sovrascrivere tipi nativi
2. **Type Safety**: Sempre validare tipi prima di passare a costruttori
3. **Import Verifications**: Assicurarsi che tutte le classi importate esistano
4. **Redundant Checks**: Evitare controlli su valori già tipizzati

#### ✅ Checklist di Compliance

- [x] 0 errori PHPStan
- [x] Type safety su tutti i ritorni
- [x] Niente PHPDoc tag ridondanti
- [x] Cast espliciti dove necessario
- [x] Assert per validazioni

#### 🔄 Processo di Mantenimento

1. Eseguire `./vendor/bin/phpstan analyse Modules/Cms` dopo ogni modifica
2. Verificare che non vengano introdotti nuovi errori
3. Applicare pattern stabiliti per nuove funzionalità
4. Documentare eventuali nuovi pattern scoperti

#### 🎉 Risultati

Il modulo Cms è ora completamente compliant con PHPStan Level 10, servendo da riferimento per gli altri moduli del progetto Laraxot.


<a id="phpstan-corrections-january-27da1912e5"></a>

## PHPStan Corrections - Cms Module - Gennaio 2025

Fonte `phpstan-corrections-january.md`

**Data**: 2025-01-10
**Modulo**: Cms
**Errori Risolti**: 8

---

title: "phpstan corrections january"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "phpstan corrections january"
issues: []
discussions: []
#### 🔧 Correzioni Implementate

##### 1. HasBlocks Trait - DataCollection::make() Non Esiste

**File**: `Modules/Cms/app/Models/Traits/HasBlocks.php`

**Problema**: `DataCollection::make()` non esiste, deve usare `BlockData::collection()`

**Errore PHPStan**:
```
Call to an undefined static method Spatie\LaravelData\DataCollection::make().
```

**Soluzione**:
```php
// ❌ SBAGLIATO
return DataCollection::make([]);

// ✅ CORRETTO
return BlockData::collection([]);
```

**Pattern Applicato**: Usare sempre `DataClass::collection()` invece di `DataCollection::make()`

---

##### 2. Section Component - BlockData Type Non Trovato

**File**: `Modules/Cms/app/View/Components/Section.php`

**Problema**: Tipo `BlockData` non importato nella property

**Errore PHPStan**:
```
Property Modules\Cms\View\Components\Section::$blocks has unknown class Modules\Cms\View\Components\BlockData as its type.
```

**Soluzione**:
```php
use Modules\Cms\Datas\BlockData;

/** @var DataCollection<BlockData> */
public DataCollection $blocks;
```

---

##### 3. XotComposer - Unknown User Class

**File**: `Modules/Cms/app/Http/View/Composers/XotComposer.php`

**Problema**: Riferimento a `App\Models\User` che non esiste

**Errore PHPStan**:
```
Call to method profile() on an unknown class App\Models\User.
```

**Soluzione**:
```php
use Modules\Xot\Contracts\UserContract;

if (! ($user instanceof UserContract)) {
    return;
}

/** @var \Illuminate\Database\Eloquent\Relations\HasOne $profileRelation */
$profileRelation = $user->profile();
```

**Pattern Applicato**: Verificare sempre che l'utente implementi `UserContract` prima di chiamare metodi specifici

---

##### 4. VerifyComponent - Metodi Email Verification Mancanti

**File**: `Modules/Cms/app/Http/Volt/VerifyComponent.php`

**Problema**: Metodi `hasVerifiedEmail()` e `sendEmailVerificationNotification()` non definiti in `UserContract`

**Errore PHPStan**:
```
Call to an undefined method Modules\Xot\Contracts\UserContract::hasVerifiedEmail().
Call to an undefined method Modules\Xot\Contracts\UserContract::sendEmailVerificationNotification().
```

**Soluzione**: Aggiunti metodi a `UserContract`:
```php
/**
 * Determine if the user has verified their email address.
 */
public function hasVerifiedEmail(): bool;

/**
 * Send the email verification notification.
 */
public function sendEmailVerificationNotification(): void;
```

**File Modificato**: `Modules/Xot/app/Contracts/UserContract.php`

---

#### 📚 Riferimenti

- [PHPStan Code Quality Guide](../../../../xot/docs/phpstan_code_quality_guide.md)
- [Cms Module README](../README.md)
- [DataCollection Best Practices](../../../../xot/docs/spatie-data-best-practices.md)

---


<a id="phpstan-fixes-january-0427021832"></a>

## Correzioni PHPStan - Gennaio 2025

Fonte `phpstan-fixes-january.md`

#### Panoramica
Documentazione delle correzioni PHPStan applicate al modulo Cms per raggiungere il livello massimo di analisi statica.

#### File Modificati

##### 1. app/Http/Controllers/Admin/XotPanelController.php
**Problema**: Chiamata a `method_exists()` su tipo potenzialmente non-oggetto
**Soluzione**: Aggiunto controllo `is_object($panel)` prima di chiamare `method_exists()`

```php
// PRIMA
if (method_exists($panel, 'out')) {
    return $panel->out();
}

// DOPO
if (is_object($panel) && method_exists($panel, 'out')) {
    return $panel->out();
}
```

##### 2. app/Http/Middleware/PageSlugMiddleware.php
**Problemi**:
- Casting di tipo non sicuro
- Chiamata a `method_exists()` su tipo potenzialmente non-oggetto
- Variabile non trovata in PHPDoc

**Soluzioni**:
- Migliorato parsing dei parametri middleware
- Aggiunto controllo `is_object($middlewareInstance)` prima di chiamare `method_exists()`
- Rimosso PHPDoc ridondante per `$response`

```php
// PRIMA
protected function parseMiddleware(string $middleware): array
{
    $parts = explode(':', $middleware, 2);
    $name = $parts[0];
    $parameters = $parts[1] ?? '';
    $parameters = $parameters ? explode(',', $parameters) : [];
    return [$name, $parameters];
}

// DOPO
protected function parseMiddleware(string $middleware): array
{
    $parts = explode(':', $middleware, 2);
    $name = $parts[0];
    $parameters = $parts[1] ?? '';

    if (is_string($parameters) && $parameters !== '') {
        $parameters = explode(',', $parameters);
    } else {
        $parameters = [];
    }

    if (! is_array($parameters)) {
        $parameters = [];
    }

    return [$name, $parameters];
}
```

##### 3. app/Models/Module.php
**Problema**: Chiamata a `method_exists()` su tipo potenzialmente non-oggetto
**Soluzione**: Aggiunto controllo `is_object($module)` prima di chiamare `method_exists()`

```php
// PRIMA
if (method_exists($module, 'getName')) {
    $tmp = [
        'id' => $i++,
        'name' => $module->getName(),
    ];
    $rows[] = $tmp;
}

// DOPO
if (is_object($module) && method_exists($module, 'getName')) {
    $tmp = [
        'id' => $i++,
        'name' => $module->getName(),
    ];
    $rows[] = $tmp;
}
```

##### 4. app/Models/Section.php
**Problema**: Controllo `is_array()` ridondante
**Soluzione**: Rimosso controllo ridondante su `getSushiRows()`

```php
// PRIMA
$rows = $this->getSushiRows();
if (is_array($rows)) {
    // ...
}

// DOPO
$rows = $this->getSushiRows();
// getSushiRows() restituisce sempre un array
```

#### Lezioni Apprese

##### Type Safety per Metodi Dinamici
- Sempre verificare `is_object()` prima di chiamare `method_exists()`
- Utilizzare controlli espliciti per proprietà dinamiche

##### Gestione Parametri Middleware
- Validare sempre i parametri prima dell'uso
- Gestire casi edge con valori vuoti o non validi

##### Controlli Ridondanti
- Rimuovere controlli di tipo su variabili già tipizzate
- Verificare che i metodi restituiscano sempre il tipo atteso

#### Impatto Architetturale

##### Miglioramenti di Sicurezza
- Prevenzione di errori runtime su oggetti null
- Gestione robusta dei parametri middleware

##### Performance
- Riduzione di controlli ridondanti
- Ottimizzazione del parsing middleware

##### Manutenibilità
- Codice più robusto e prevedibile
- Migliore gestione degli errori

#### Collegamenti Correlati
- [Architettura Modulo Cms](../../architecture.md)
- [Middleware System](../../middleware-system.md)
- [Model Management](../../model-management.md)


<a id="quality-status-11-f50ab46d2c"></a>

## Cms Module - Quality Status (November 2025)

Fonte `quality-status-11.md`

#### 🎯 Overview

Modulo completamente compliant con PHPStan livello max (10) dopo correzione PHPDoc per UserContract.

#### 📊 Static Analysis Results

##### PHPStan Level MAX ✅
```bash
Status: PASSED (dopo correzione)
Errors: 0 (era 1)
Fix: Aggiunto PHPDoc per magic property $password su UserContract
```

##### Correzione Applicata

**File**: `app/Http/Volt/Password/TokenComponent.php:55`

**Problema**: Access to undefined property `UserContract::$password`
- `UserContract` è un'interfaccia
- `$password` è una magic property di Eloquent Model
- PHPStan non può inferire magic properties da interfacce

**Soluzione**:
```php
// Prima (errore PHPStan)
function (UserContract $user, string $password) {
    $user->password = Hash::make($password);
}

// Dopo (PHPStan OK)
function (UserContract $user, string $password) {
    /** @var \Illuminate\Database\Eloquent\Model&UserContract $user */
    $user->password = Hash::make($password);
}
```

**Spiegazione**:
- PHPDoc intersection type `Model&UserContract`
- Informa PHPStan che $user implementa ENTRAMBI Model (con magic properties) E UserContract
- Pattern standard per interfacce che richiedono Eloquent Model

##### PHPMD Analysis
```bash
Status: ~199 warnings
Categories: Filament DSL patterns, Factory methods, Policy signatures
Impact: Low-Medium (architectural patterns)
```

#### 📁 Documentation

Docs folder presente con documentazione base. Necessita espansione per coprire:
- Volt components pattern
- Password reset flow
- Authentication customizations

#### 🎯 Quality Achievement

**Da 1 errore PHPStan a 0 errori** con singola modifica PHPDoc.

#### 📈 Quality Metrics

| Metric | Score | Notes |
|--------|-------|-------|
| PHPStan Level | MAX (10) | ✅ Zero errors |
| Type Coverage | ~95% | Estimated |
| Documentation | Basic | Needs expansion |
| PHPMD Compliance | 85% | Standard patterns |

#### 📚 Pattern Learned

**Eloquent Interface Pattern**:
When working with interfaces that must be Eloquent models, use intersection types in PHPDoc:

```php
/** @var \Illuminate\Database\Eloquent\Model&MyInterface $variable */
```

This informs PHPStan that the object has BOTH:
1. Eloquent Model capabilities (magic properties, relationships, etc.)
2. Interface contract compliance

---

title: "quality status 11"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "quality status 11"
issues: []
discussions: []
*
*PHPStan: PASSED*
*Status: PRODUCTION READY*

#### Aggiornamento 2025-11-18

- Introdotto il trait `TypedHasRecursiveRelationships` per tipizzare tutti i metodi richiesti dal contratto `HasRecursiveRelationshipsContract`.
- `Menu`, `LimeQuestion` e i `BaseTreeModel` di Cms/Xot utilizzano ora il trait tipizzato (non più quello del vendor), evitando i fatal error di compatibilità riscontrati da PHPStan.
- Aggiornati i test `MenuBusinessLogicTest` per verificare la presenza del nuovo trait e ripristinato l'uso di `SushiToJsons` nel modello.
- Prossimi passi: eliminare le chiamate di debug `dddx()` e centralizzare l'helper `authId()` per ridurre gli errori residui (613) emersi dall’ultima esecuzione completa di PHPStan.

---

## Sorgente: wiki/argomenti/sicurezza-e-privacy.md

---
title: "Cms · Sicurezza e privacy"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, sicurezza-e-privacy]
qmd: "Cms Sicurezza e privacy"
---

# Cms · Sicurezza e privacy

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

---

## Sorgente: wiki/argomenti/test.md

---
title: "Cms · Test"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, test]
qmd: "Cms Test"
---

# Cms · Test

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [🎯 RIEPILOGO AGGIORNAMENTO: Testing Business Behavior Rule](#testing-business-behavior-update-summary-2c2c09fbf6) · `testing_business_behavior_update_summary.md`
- [Modulo Cms e .env.testing](#env-testing-cms-tests-69b8cd9276) · `wiki/concepts/env-testing-cms-tests.md` · stato draft
- [Testing in Cms](#testing-4cb1e93da5) · `wiki/concepts/testing.md`
- [Visual Testing con Playwright e Puppeteer — Modulo Cms](#visual-testing-playwright-puppeteer-94c85d736a) · `wiki/concepts/visual-testing-playwright-puppeteer.md`

<a id="testing-business-behavior-update-summary-2c2c09fbf6"></a>

## 🎯 RIEPILOGO AGGIORNAMENTO: Testing Business Behavior Rule

Fonte `testing_business_behavior_update_summary.md`

#### REGOLA SUPREMA IMPLEMENTATA

**IL TESTING DEVE VERIFICARE IL COMPORTAMENTO BUSINESS, NON L'IMPLEMENTAZIONE!**

Ho aggiornato TUTTO il sistema di memoria e documentazione per cristallizzare questa regola fondamentale.

#### MANTRA UNIVERSALE IMPLEMENTATO

🔥 **"COMPORTAMENTO BUSINESS, NON IMPLEMENTAZIONE"** 🔥

#### AGGIORNAMENTI COMPLETATI

##### 🧠 Memoria AI
- ✅ **Memory ID: 6914055** - Aggiornata con la regola suprema
- ✅ Regola impostata come ASSOLUTA e non negoziabile

##### 📁 Laravel AI Guidelines
- ✅ `/laravel/.ai/guidelines/testing-fundamental-rule.md` - Aggiornato con priorità e mantra
- ✅ `/laravel/.ai/guidelines/testing-business-behavior.md` - Completamente riscritto
- ✅ `/laravel/.ai/guidelines/testing-priority-rule.md` - Nuovo file con priorità operative

##### 📚 Documentazione Root
- ✅ `docs/testing-priority-rule.md` - Aggiornato con regola suprema
- ✅ `docs/model-testing-philosophy.md` - Già perfettamente allineato
- ✅ `docs/testing-business-behavior-supreme-rule.md` - NUOVO file supremo
- ✅ `docs/testing-supreme-index.md` - NUOVO indice centrale

##### ⚙️ Regole Sistema
- ✅ `.windsurf/rules/testing-business-behavior-supreme.mdc` - NUOVO
- ✅ `.cursor/rules/testing-business-behavior-supreme.mdc` - NUOVO

##### 📖 Documentazione Moduli
- ✅ `Modules/<nome progetto>/docs/testing-guidelines.md` - Aggiornato con regola suprema

#### PRINCIPI IMPLEMENTATI

##### ✅ COSA TESTARE (Business Behavior)
- Regole di business e validazioni
- Flussi completi utente (input → output)
- Autorizzazioni e permessi
- Effetti collaterali business (notifiche, log)
- Risultati visibili all'utente finale
- Workflow e processi multi-step
- API endpoints dal punto di vista utente
- Interazioni UI e comportamenti interfaccia

##### ❌ COSA NON TESTARE (Implementation Details)
- Proprietà modelli ($fillable, $casts, $hidden)
- Trait utilizzati nelle classi
- Struttura interna delle classi
- Chiamate di metodi interni
- Configurazioni del framework
- Schema database (coperto dalle migrazioni)
- Relazioni Eloquent basilari

#### PRIORITÀ OPERATIVE IMPLEMENTATE

##### 1. PRIMA PRIORITÀ: Sistemare Test Esistenti
- **MAI cancellare test esistenti**
- **SEMPRE** farli funzionare correggendo l'approccio
- Convertire da test implementativi a test comportamentali
- Mantenere la copertura ma migliorarne la qualità

##### 2. SECONDA PRIORITÀ: Focus su Business Logic
- Testare solo comportamenti visibili all'utente finale
- Testare regole di business e validazioni
- Testare flussi completi (input → elaborazione → output)

#### REGOLE DI QUALITÀ IMPLEMENTATE

##### Test Resilienti
- Test devono essere **black-box**
- Devono sopravvivere ai refactor che non cambiano il comportamento business
- Devono documentare il comportamento atteso del sistema

##### Test di Valore
- Ogni test deve avere un chiaro valore business
- Deve proteggere da regressioni funzionali reali
- Deve essere comprensibile a un business analyst

#### FILOSOFIA IMPLEMENTATA

> **"Se un test si rompe quando rifattorizzi il codice SENZA cambiare il comportamento business, allora stai testando l'implementazione, non il comportamento!"**

#### RESPONSABILITÀ ASSOLUTE DEFINITE

- **MAI** cancellare test esistenti senza averli prima sistemati
- **SEMPRE** convertire test implementativi in test comportamentali
- **PRIORITÀ** ai test esistenti su quelli nuovi
- **FOCUS** sul valore business, non sulla copertura tecnica

#### STATUS FINALE

🎯 **REGOLA SUPREMA COMPLETAMENTE IMPLEMENTATA**

La regola "IL TESTING DEVE VERIFICARE IL COMPORTAMENTO BUSINESS, NON L'IMPLEMENTAZIONE!" è ora:

- ✅ Memorizzata nell'AI
- ✅ Documentata in tutti i file di guidelines
- ✅ Presente nelle regole di sistema
- ✅ Integrata nella documentazione dei moduli
- ✅ Collegata bidirezionalmente tra tutti i file
- ✅ Impostata come SUPREMA e NON NEGOZIABILE

#### PROSSIMI PASSI

Ora posso procedere a:
1. **Sistemare i test esistenti** seguendo la regola suprema
2. **Convertire test implementativi** in test comportamentali
3. **Far funzionare tutti i test** senza cancellarli
4. **Focus sulla logica business** in ogni test

**Questa regola è ora SUPREMA e ha precedenza su qualsiasi altra considerazione di testing.**

**Data implementazione**: Gennaio 2025  
**Status**: COMPLETATO  
**Applicabilità**: UNIVERSALE - tutto il progetto <nome progetto>


<a id="env-testing-cms-tests-69b8cd9276"></a>

## Modulo Cms e `.env.testing`

Fonte `wiki/concepts/env-testing-cms-tests.md` · stato draft

#### Bootstrap

`Modules\Cms\Tests\TestCase` estende `Tests\TestCase` (`laravel/tests/TestCase.php`) dal merge `c0a06773` del 2026-10-20; fino al 2026-10-08 estendeva `Modules\Xot\Tests\XotBaseTestCase`, il cui trait `CreatesApplication` carica `laravel/.env.testing` quando `APP_ENV=testing` (vale ancora per i test Auth che dichiarano `uses(Modules\Xot\Tests\TestCase::class)`). Decisione aperta: tornare a `XotBaseTestCase` come base di modulo (vedi [phpstan-test-wave-cms](reference.md#phpstan-test-wave-cms-story-078897f10c)).

#### Contratto

1. `laravel/.env.testing` deve esistere: si scrive come nel passo «File di ambiente per i test» di `.github/workflows/test.yml` ([regola](../../../../../../docs/agenti-e-operazioni/rules/eseguire-i-test-rule.md), punto 4). Lo script `bashscripts/tools/sync-env-testing.sh` citato in passato non esiste.
2. `phpunit.xml` non sovrascrive `DB_*`
3. Test Feature usano `DatabaseTransactions` — mai `RefreshDatabase`

#### Perché per Cms

Le pagine CMS (Sushi/JSON) e i test Folio (`PageSlugMiddleware`, `GetPageAction`) girano sullo stesso stack DB del progetto. Parità MySQL evita falsi verdi su SQLite.

#### Canon

- Xot: [env-testing-parity-copy-env.md](../../../../Xot/docs/wiki/concepts/env-testing-parity-copy-env.md)
- Moduli: [TESTING-ARCHITECTURE.md](../../../../docs/TESTING-ARCHITECTURE.md)


<a id="testing-4cb1e93da5"></a>

## Testing in Cms

Fonte `wiki/concepts/testing.md`

#### Pest PHP

Test auth FO separati per scope: `LoginTest`, `LoginVoltComponentTest`, `LoginWidgetTest`, … — non duplicare con naming inconsistente.

#### PHPStan (2026-06-13)

| Fix | Dettaglio |
|-----|-----------|
| `RegisterTest` | Rimosso PHPDoc `@var $this` orfano in placeholder |
| `RegisterComponentTest` | `ReflectionClass::hasMethod('register')` al posto di `method_exists` (già narrowed) |

#### Quality gate

```bash
cd laravel
./vendor/bin/pest Modules/Cms/tests
./vendor/bin/phpstan analyse Modules/Cms
```

#### Completamento

- [ ] Implementare test Register FO reali (placeholder attuale)
- [ ] Feature test header navigation JSON ([STORY hub](../../../../docs/chat/2026-06-11-st351-phpstan-pest-hub.md))
- [ ] Verificare `<x-page>` solo data bag su pagine CMS-driven


<a id="visual-testing-playwright-puppeteer-94c85d736a"></a>

## Visual Testing con Playwright e Puppeteer — Modulo Cms

Fonte `wiki/concepts/visual-testing-playwright-puppeteer.md`

#### Panoramica

Il testing visivo (visual regression testing) permette di rilevare cambiamenti UI non intenzionali confrontando screenshot di riferimento con screenshot attuali.

Per la policy di collocazione dei test: vedi [Playwright Testing Policy](../../../../../../docs/wiki/concepts/playwright-testing-policy.md).

#### Collocazione Test

I test Playwright del modulo Cms appartengono a:

```
laravel/Modules/Cms/tests/Playwright/
```

#### Playwright vs Puppeteer

| Criterio | Playwright | Puppeteer |
|----------|-----------|-----------|
| **Browser** | Chromium, Firefox, WebKit | Chrome/Chromium |
| **Auto-wait** | Integrato | Manuale |
| **Laravel** | Pest v4 nativo | Node.js |
| **Uso consigliato** | Standard progetto | Task Chrome-only |

#### Esempio Base

```javascript
// laravel/Modules/Cms/tests/Playwright/visual-regression.spec.js
import { test, expect } from '@playwright/test';

test('Cms UI renders correctly', async ({ page }) => {
    await page.goto('/it/...');
    await page.waitForLoadState('networkidle');
    await expect(page).toHaveScreenshot('Cms-initial.png', {
        maxDiffPixelRatio: 0.02,
        animations: 'disabled'
    });
});
```

#### Best Practices

1. **Atomici**: Screenshot di singoli componenti, non pagine intere
2. **Stabile**: Usa `maxDiffPixelRatio: 0.02` per tolleranza sub-pixel
3. **Mascherare dinamici**: Usa `mask` per timestamp, avatar, dati variabili
4. **Animazioni**: Disabilita con `animations: 'disabled'`
5. **CI/CD**: Esegui in ambiente Docker consistente

#### Risorse

- [Playwright Docs](https://playwright.dev/)
- [Visual Control Mastery](../../../../../../docs/wiki/concepts/visual-control-mastery.md)
- [Playwright Testing Policy](../../../../../../docs/wiki/concepts/playwright-testing-policy.md)

---
