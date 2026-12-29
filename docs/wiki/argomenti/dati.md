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
- [laravel/Modules/Xot/docs/architecture-violations-and-fixes.md](../../../../Xot/docs/wiki/reference/raccolta-architettura.md#architecture-violations-and-fixes-e4e01d4eb6)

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
- [Page Management](../reference/raccolta-funzionalita-parte-a.md#page-management-0f78c59276)
- [Menu System](../../menu_system.md)
- [SEO Optimization](../../seo_optimization.md)

##### Moduli Collegati
- [SaluteOra Module](../../../../saluteora/docs/modelli_factory_seeder_analisi.md) - Contenuti medici
- [User Module](../../../../User/docs/wiki/reference/raccolta-strumenti.md#modelli-factory-seeder-analisi-c46c4fa77f) - Pagine utente
- [Lang Module](../../../../Lang/docs/wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-c46c4fa77f) - Contenuti multilingua
- [Media Module](../../../../Media/docs/wiki/reference/raccolta-architettura-parte-a.md#modelli-factory-seeder-analisi-c46c4fa77f) - Media contenuti

*Ultimo aggiornamento: Gennaio 2025*
*Analisi completa di 9 modelli, sistema CMS completo*
