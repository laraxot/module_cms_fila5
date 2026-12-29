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
- [Indice CMS](../../index.md)
- [README CMS](../../README.md)
- [Blocchi](../../blocks.md)
- [Componenti Blocchi Contenuto](../reference/raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c)
- [Namespace Componenti Blocchi](../reference/raccolta-interfaccia-parte-a.md#namespace-componenti-blocchi-8ec82bf836)
- [Documentazione Generale](../../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../../docs/collegamenti-documentazione.md)

#### Panoramica
I blocchi sono componenti riutilizzabili che compongono le sezioni del sito. Ogni blocco ha uno scopo specifico e può essere inserito in diverse sezioni tramite i file JSON di configurazione.

#### Blocchi Disponibili

##### Navigazione e Layout
- [Header](../../blocks/HEADER.md) - Blocco header con logo, navigazione e dropdown utente
- [Footer](../reference/raccolta-funzionalita.md#footer-1c262f5ef2) - Blocco footer con copyright, link e contatti
- [Navigation](../reference/raccolta-funzionalita.md#navigation-7de0798b0d) - Blocco di navigazione personalizzabile
- [Container](../../blocks/CONTAINER.md) - Blocco container per strutturare il layout

##### Contenuti
- [Hero](../reference/raccolta-funzionalita.md#hero-8989d2e759) - Blocco hero per sezioni in evidenza
- [Text](../../blocks/TEXT.md) - Blocco testo per contenuti testuali
- [CTA](../reference/raccolta-funzionalita.md#cta-e5e44504f0) - Blocco call-to-action per conversioni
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
- [Social](../reference/raccolta-funzionalita.md#social-20c0f6f204) - Blocco per link social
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
- [Documentazione Sistema Content Blocks](../reference/raccolta-funzionalita.md#content-blocks-system-7505df7b83)
- [Implementazione Register Disabled](../reference/raccolta-funzionalita-parte-a.md#register-disabled-implementation-5b4c88d0f7)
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
- [Architettura Content Blocks](../reference/raccolta-architettura.md#content-blocks-architecture-8bb9000a72)
- [Implementazione Register Disabled](../reference/raccolta-funzionalita-parte-a.md#register-disabled-implementation-5b4c88d0f7)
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
* [custom-404-page.md](../reference/raccolta-funzionalita.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](../reference/raccolta-funzionalita.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](../reference/raccolta-funzionalita.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](../reference/raccolta-funzionalita.md#custom-404-page-1ac71ebd26)
* [custom-404-page.md](../reference/raccolta-funzionalita.md#custom-404-page-1ac71ebd26)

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

- [Documentazione principale della homepage](../reference/raccolta-funzionalita.md#gestione-homepage-b8de97e685)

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

Testo uguale o quasi a [02 theme content to page component](../reference/raccolta-interfaccia-parte-a.md#02-theme-content-to-page-component-4987be2595). Originale: `git cat-file -p 747548a2871f4ffd641136132e12b8e1b62610ec`.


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

- [page-component-context-data.md](../reference/raccolta-interfaccia-parte-a.md#page-component-context-data-3be3150392)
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
- [page-context-data-bag.md](../reference/raccolta-interfaccia.md#page-context-data-bag-558ab07085)
- [page-component-data-contract.md](../../dominio/components/page-component-data-contract.md)
- [folio_routing_system.md](../reference/raccolta-funzionalita.md#folio-routing-system-035c977a4c)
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

- [Project Roadmap](../../../../Activity/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md#project-roadmap-505821519e)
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

- [Sistema Content Blocks](../reference/raccolta-funzionalita.md#content-blocks-system-7505df7b83)
- [Architettura Content Blocks](../reference/raccolta-architettura.md#content-blocks-architecture-8bb9000a72)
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
