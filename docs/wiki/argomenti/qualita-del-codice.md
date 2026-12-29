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
- [Cms Module README](../../README.md)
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
