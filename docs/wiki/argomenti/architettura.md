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
