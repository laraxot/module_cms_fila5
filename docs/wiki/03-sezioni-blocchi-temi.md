# wiki/03-sezioni-blocchi-temi.md - wiki canonical Cms (BMAD + second brain)

63 sorgenti consolidate lossless 2026-12-29: contenuti integrali sotto heading con path originale; duplicati esatti sha256 citati senza ripetere il corpo. Backup bundle+tar fuori repo sul server Ploi.

## analisi-componenti-blade-laravel-1.md

<!-- source: analisi-componenti-blade-laravel-1.md -->

---
title: "analisi componenti blade laravel 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "analisi componenti blade laravel 1"
issues: []
discussions: []
---

# Analisi Corretta dei Componenti Blade in Laravel

Questo documento definisce le linee guida per l'analisi e l'identificazione corretta dei componenti Blade in Laravel, con particolare attenzione all'ecosistema il progetto.

## Problema Identificato

Durante l'analisi del componente `<x-ui.marketing.header />` nel file `/var/www/html/saluteora/laravel/Themes/One/resources/views/components/layouts/app.blade.php`, è stato commesso un errore nell'identificazione del file corrispondente. L'errore è stato causato da un'analisi superficiale dei risultati di ricerca, senza una verifica adeguata dell'esistenza e del contenuto del file.

## Metodologia Corretta per l'Analisi dei Componenti Blade

### 1. Comprensione della Struttura dei Componenti

I componenti Blade in Laravel seguono una convenzione di naming specifica:

- `<x-nome-componente>` per componenti diretti
- `<x-namespace.nome-componente>` per componenti in namespace annidati
- Il percorso del file corrisponde alla struttura del namespace:
  - `components/ui/marketing/header.blade.php` per `<x-ui.marketing.header>`
  - I punti (`.`) nel tag del componente corrispondono a directory nel filesystem

### 2. Procedura di Verifica in 5 Passaggi

1. **Ricerca del File**
   ```bash
   # Esempio di ricerca corretta
   find_by_name /var/www/html/saluteora/laravel/Themes/One/resources/views/components "**/marketing/header.blade.php"
   ```

2. **Verifica dell'Esistenza**
   - Controllare che i risultati della ricerca contengano effettivamente il file cercato
   - Verificare il percorso completo, non solo il nome del file

3. **Visualizzazione del Contenuto**
   ```php
   # Esempio di visualizzazione corretta
   view_file /var/www/html/saluteora/laravel/Themes/One/resources/views/components/ui/marketing/header.blade.php
   ```

4. **Analisi del Contenuto**
   - Verificare che il file contenga effettivamente un componente Blade
   - Controllare che il contenuto corrisponda alla funzionalità attesa

5. **Documentazione delle Conclusioni**
   - Solo dopo questi passaggi, documentare le conclusioni sull'analisi del componente

### 3. Errori Comuni da Evitare

- **Assunzioni Non Verificate**: Assumere che un file esista solo perché è stato trovato un percorso simile
- **Informazioni Non Verificate**: Fornire informazioni senza verificare il contenuto del file
- **Confusione tra Namespace**: Confondere componenti con nomi simili ma in namespace diversi
- **Analisi Parziale**: Analizzare solo parte dei risultati di ricerca senza considerare tutte le opzioni

## Esempi Pratici

### Esempio Corretto

```php
// 1. Cercare il file
find_by_name /var/www/html/saluteora/laravel/Themes/One/resources/views/components "**/header.blade.php"

// Risultati:
// ui/app/header.blade.php
// ui/marketing/header.blade.php

// 2. Verificare l'esistenza del file specifico
// Il file ui/marketing/header.blade.php esiste

// 3. Visualizzare il contenuto
view_file /var/www/html/saluteora/laravel/Themes/One/resources/views/components/ui/marketing/header.blade.php

// 4. Analizzare il contenuto
// Il file contiene un header per la sezione marketing

// 5. Documentare le conclusioni
// Il componente <x-ui.marketing.header /> corrisponde al file
// /var/www/html/saluteora/laravel/Themes/One/resources/views/components/ui/marketing/header.blade.php
```

### Esempio Errato (Da Evitare)

```php
// 1. Cercare il file in modo generico
find_by_name /var/www/html/saluteora/laravel/Themes/One/resources/views/components "**/header.blade.php"

// 2. Saltare la verifica dell'esistenza del file specifico

// 3. Saltare la visualizzazione del contenuto

// 4. Trarre conclusioni basate solo sul nome del file
// ERRATO: Il componente <x-ui.marketing.header /> probabilmente corrisponde a un file header.blade.php

// 5. Documentare conclusioni non verificate
// ERRATO: Il componente fa riferimento a un header marketing
```

## Strumenti per l'Analisi Corretta

1. **find_by_name**: Per cercare file nel filesystem
2. **view_file**: Per visualizzare il contenuto dei file
3. **grep_search**: Per cercare occorrenze specifiche nei file

## Conclusione

L'analisi corretta dei componenti Blade in Laravel richiede un approccio metodico e verifiche approfondite. Seguendo la procedura in 5 passaggi descritta in questo documento, è possibile evitare errori di identificazione e fornire informazioni accurate sui componenti utilizzati nel progetto il progetto.

Ricorda: **Verifica sempre, non assumere mai**. Questo principio è fondamentale per mantenere l'accuratezza e l'affidabilità dell'analisi del codice.

## analisi-componenti-blade-laravel_1.md

<!-- source: analisi-componenti-blade-laravel_1.md -->

---
title: "analisi componenti blade laravel 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "analisi componenti blade laravel 1"
issues: []
discussions: []
---

# Analisi Corretta dei Componenti Blade in Laravel

Questo documento definisce le linee guida per l'analisi e l'identificazione corretta dei componenti Blade in Laravel, con particolare attenzione all'ecosistema il progetto.

## Problema Identificato

Durante l'analisi del componente `<x-ui.marketing.header />` nel file `/var/www/html/<nome progetto>/laravel/Themes/One/resources/views/components/layouts/app.blade.php`, è stato commesso un errore nell'identificazione del file corrispondente. L'errore è stato causato da un'analisi superficiale dei risultati di ricerca, senza una verifica adeguata dell'esistenza e del contenuto del file.

## Metodologia Corretta per l'Analisi dei Componenti Blade

### 1. Comprensione della Struttura dei Componenti

I componenti Blade in Laravel seguono una convenzione di naming specifica:

- `<x-nome-componente>` per componenti diretti
- `<x-namespace.nome-componente>` per componenti in namespace annidati
- Il percorso del file corrisponde alla struttura del namespace:
  - `components/ui/marketing/header.blade.php` per `<x-ui.marketing.header>`
  - I punti (`.`) nel tag del componente corrispondono a directory nel filesystem

### 2. Procedura di Verifica in 5 Passaggi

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

### 3. Errori Comuni da Evitare

- **Assunzioni Non Verificate**: Assumere che un file esista solo perché è stato trovato un percorso simile
- **Informazioni Non Verificate**: Fornire informazioni senza verificare il contenuto del file
- **Confusione tra Namespace**: Confondere componenti con nomi simili ma in namespace diversi
- **Analisi Parziale**: Analizzare solo parte dei risultati di ricerca senza considerare tutte le opzioni

## Esempi Pratici

### Esempio Corretto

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

### Esempio Errato (Da Evitare)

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

## Strumenti per l'Analisi Corretta

1. **find_by_name**: Per cercare file nel filesystem
2. **view_file**: Per visualizzare il contenuto dei file
3. **grep_search**: Per cercare occorrenze specifiche nei file

## Conclusione

L'analisi corretta dei componenti Blade in Laravel richiede un approccio metodico e verifiche approfondite. Seguendo la procedura in 5 passaggi descritta in questo documento, è possibile evitare errori di identificazione e fornire informazioni accurate sui componenti utilizzati nel progetto il progetto.

Ricorda: **Verifica sempre, non assumere mai**. Questo principio è fondamentale per mantenere l'accuratezza e l'affidabilità dell'analisi del codice.

## blockdata-implementation.mdc

<!-- source: blockdata-implementation.mdc -->

# Implementazione BlockData

## Panoramica

`BlockData` è una classe fondamentale del sistema di gestione dei blocchi di contenuto. Fornisce type safety e gestione automatica delle viste per i blocchi di contenuto.

## Garanzie Principali

1. **Type Safety**
   - `$block->data` è SEMPRE un array valido
   - `$block->view` è SEMPRE una vista esistente
   - `$block->type` è SEMPRE una stringa valida

2. **Validazione Automatica**
   - Verifica l'esistenza delle viste
   - Fornisce fallback automatico a `ui::empty`
   - Gestisce gli errori in modo elegante

## Best Practices

### ✅ Cosa Fare

```php
// Creazione di un singolo blocco
try {
    $block = new BlockData('hero', [
        'title' => 'Titolo',
        'view' => 'cms::blocks.hero'
    ]);
} catch (\Exception $e) {
    Log::error($e->getMessage());
}

// Creazione multipla da array
$blocks = BlockData::fromArray([
    [
        'type' => 'hero',
        'data' => [
            'title' => 'Titolo',
            'view' => 'cms::blocks.hero'
        ]
    ]
]);

// In Blade
@foreach($blocks as $block)
    @include($block->view, $block->data)
@endforeach
```

### ❌ Cosa NON Fare

```php
// ❌ Controlli ridondanti
if(isset($block->data) && is_array($block->data)) { ... }

// ❵ Type casting inutile
$data = (array) $block->data;

// ❵ Validazione ridondante
if(view()->exists($block->view)) { ... }

// ❵ Controllo null non necessario
$data = $block->data ?? [];
```

## Integrazione con i Componenti

### Page Component

```blade
{{-- CORRETTO: Fiducia totale --}}
@include($block->view, $block->data)

{{-- ERRATO: Controlli ridondanti --}}
@if($block->view && view()->exists($block->view))
    @include($block->view, (array)($block->data ?? []))
@endif
```

### Nei Controller

```php
public function show($slug)
{
    $pageData = $this->getPageData($slug);
    $blocks = BlockData::fromArray($pageData['blocks'] ?? []);
    return view('page.show', compact('blocks'));
}
```

## Gestione Errori

1. **Livello Costruttore**
   - Type hints PHP per `array $data`
   - Validazione vista con eccezione

2. **Livello fromArray**
   - Gestione graceful degli errori
   - Fallback a `ui::empty`
   - Filtraggio automatico di blocchi non validi

3. **Livello Rendering**
   - Nessun controllo aggiuntivo necessario
   - Codice Blade pulito e leggibile

## Vantaggi

- **Performance**: Nessun controllo ridondante
- **Manutenibilità**: Logica centralizzata
- **Affidabilità**: Type safety garantita
- **Flessibilità**: Facile da estendere

## Collegamenti Correlati

- [Documentazione BlockData](../data/blockdata.md)
- [Guida ai Componenti](../components_guidelines.md)
- [Best Practice Frontend](../frontend-best-practices.md)

## chat-ai-components-1.md

<!-- source: chat-ai-components-1.md -->

---
title: "chat ai components 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "chat ai components 1"
issues: []
discussions: []
---

# Componenti Chat AI

Questo documento descrive le componenti UI ispirate al template "ChatAI" di [Tailkit](https://tailkit.com/templates#chatai). Non si implementano qui, ma si documentano le componenti proposte e i motivi per cui sono utili.

## Panoramica Tailkit ChatAI

- UI di chat moderna basata su Tailwind CSS
- Versione Laravel 12 con pagine responsive e supporto dark mode
- Componenti: header, lista messaggi, bolle chat, area input, launcher

## Componenti proposti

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

## Motivazioni per la documentazione

1. **Prioritizzazione**: definire con chiarezza i componenti prima di implementare.
2. **UX e validazione**: progettare flusso utente e raccogliere feedback iniziali.
3. **Modularità**: favorire sviluppo iterativo e separazione delle responsabilità.
4. **Coerenza**: uniformare stile e naming evitando componenti ad-hoc nella UI.

## Collegamenti

- [Template Tailkit ChatAI](https://tailkit.com/templates#chatai)
- [Blocchi di Contenuto](blocks.md)
- [Documentazione Root](../../../../docs/README.md)

## chat-ai-components_1.md

<!-- source: chat-ai-components_1.md -->

---
title: "chat ai components 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "chat ai components 1"
issues: []
discussions: []
---

# Componenti Chat AI

Questo documento descrive le componenti UI ispirate al template "ChatAI" di [Tailkit](https://tailkit.com/templates#chatai). Non si implementano qui, ma si documentano le componenti proposte e i motivi per cui sono utili.

## Panoramica Tailkit ChatAI

- UI di chat moderna basata su Tailwind CSS
- Versione Laravel 12 con pagine responsive e supporto dark mode
- Componenti: header, lista messaggi, bolle chat, area input, launcher

## Componenti proposti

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

## Motivazioni per la documentazione

1. **Prioritizzazione**: definire con chiarezza i componenti prima di implementare.
2. **UX e validazione**: progettare flusso utente e raccogliere feedback iniziali.
3. **Modularità**: favorire sviluppo iterativo e separazione delle responsabilità.
4. **Coerenza**: uniformare stile e naming evitando componenti ad-hoc nella UI.

## Collegamenti

- [Template Tailkit ChatAI](https://tailkit.com/templates#chatai)  
- [Blocchi di Contenuto](blocks.md)  
- [Documentazione Root](../../../../docs/README.md)

## componenti-blocchi-contenuto-1.md

<!-- source: componenti-blocchi-contenuto-1.md -->

---
title: "componenti blocchi contenuto 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "componenti blocchi contenuto 1"
issues: []
discussions: []
---

# Componenti e Blocchi di Contenuto in il progetto

## Introduzione

Questo documento descrive i componenti e i blocchi di contenuto disponibili in il progetto per la gestione dei contenuti statici tramite file JSON. È fondamentale utilizzare solo i componenti esistenti e rispettare la struttura corretta per evitare errori di rendering.

## Struttura dei File JSON

I contenuti statici in il progetto sono gestiti tramite file JSON nella directory:
```
/laravel/config/local/saluteora/database/content/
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

## Componenti Disponibili

### 1. Hero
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

### 2. Paragraph
```json
{
    "type": "paragraph",
    "data": {
        "content": "Testo del paragrafo"
    }
}
```

### 3. Feature Sections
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

### 4. Stats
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

### 5. CTA (Call to Action)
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

## Errori Comuni e Come Evitarli

### 1. Utilizzo di Componenti Non Esistenti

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

### 2. Struttura Errata dei Blocchi

**Errore**: Non rispettare la struttura richiesta per un determinato tipo di blocco.

**Soluzione**: Seguire esattamente la struttura dei blocchi esistenti, prestando attenzione ai campi obbligatori e ai loro tipi.

### 3. Riferimenti a Risorse Non Esistenti

**Errore**: Fare riferimento a immagini, icone o altri asset che non esistono nel sistema.

**Soluzione**: Verificare l'esistenza delle risorse prima di fare riferimento ad esse nei blocchi di contenuto.

## Processo di Verifica

Prima di implementare modifiche ai file JSON:

1. **Analizzare i componenti esistenti**: Esaminare i file JSON esistenti per identificare i componenti disponibili.
2. **Verificare la struttura**: Assicurarsi che la struttura del blocco sia corretta e contenga tutti i campi necessari.
3. **Testare le modifiche**: Dopo aver modificato un file JSON, verificare che la pagina si carichi correttamente.

## Conclusione

Rispettare la struttura dei blocchi di contenuto e utilizzare solo componenti esistenti è fondamentale per garantire il corretto funzionamento del sistema di gestione dei contenuti di il progetto. In caso di dubbio, è sempre meglio esaminare i file JSON esistenti per comprendere la struttura e i componenti disponibili.

## componenti-blocchi-contenuto_1.md

<!-- source: componenti-blocchi-contenuto_1.md -->

---
title: "componenti blocchi contenuto 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "componenti blocchi contenuto 1"
issues: []
discussions: []
---

# Componenti e Blocchi di Contenuto in il progetto

## Introduzione

Questo documento descrive i componenti e i blocchi di contenuto disponibili in il progetto per la gestione dei contenuti statici tramite file JSON. È fondamentale utilizzare solo i componenti esistenti e rispettare la struttura corretta per evitare errori di rendering.

## Struttura dei File JSON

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

## Componenti Disponibili

### 1. Hero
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

### 2. Paragraph
```json
{
    "type": "paragraph",
    "data": {
        "content": "Testo del paragrafo"
    }
}
```

### 3. Feature Sections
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

### 4. Stats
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

### 5. CTA (Call to Action)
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

## Errori Comuni e Come Evitarli

### 1. Utilizzo di Componenti Non Esistenti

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

### 2. Struttura Errata dei Blocchi

**Errore**: Non rispettare la struttura richiesta per un determinato tipo di blocco.

**Soluzione**: Seguire esattamente la struttura dei blocchi esistenti, prestando attenzione ai campi obbligatori e ai loro tipi.

### 3. Riferimenti a Risorse Non Esistenti

**Errore**: Fare riferimento a immagini, icone o altri asset che non esistono nel sistema.

**Soluzione**: Verificare l'esistenza delle risorse prima di fare riferimento ad esse nei blocchi di contenuto.

## Processo di Verifica

Prima di implementare modifiche ai file JSON:

1. **Analizzare i componenti esistenti**: Esaminare i file JSON esistenti per identificare i componenti disponibili.
2. **Verificare la struttura**: Assicurarsi che la struttura del blocco sia corretta e contenga tutti i campi necessari.
3. **Testare le modifiche**: Dopo aver modificato un file JSON, verificare che la pagina si carichi correttamente.

## Conclusione

Rispettare la struttura dei blocchi di contenuto e utilizzare solo componenti esistenti è fondamentale per garantire il corretto funzionamento del sistema di gestione dei contenuti di il progetto. In caso di dubbio, è sempre meglio esaminare i file JSON esistenti per comprendere la struttura e i componenti disponibili.

## components.md

<!-- source: components.md -->

---
title: "components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "components"
issues: []
discussions: []
---

# Componenti del CMS

## Introduzione

Il CMS utilizza un sistema di componenti modulare per gestire il rendering delle pagine e dei contenuti. Questa documentazione fornisce una panoramica dei componenti principali e delle best practices per il loro utilizzo.

## Componenti Principali

### Page Component

Il componente Page è uno dei componenti fondamentali del CMS. Per una documentazione dettagliata sulle best practices di implementazione e utilizzo, consultare:

- [Best Practices per il Rendering delle Pagine](wiki/reference/raccolta-conoscenza.md#page-rendering-361188c973)

#### Utilizzo Base
```blade
<x-page slug="home" />
```

### Altri Componenti Chiave

- Layout Components
- Block Components
- Navigation Components
- Form Components

## Best Practices Generali

1. **Utilizzare Componenti Blade**
   - Preferire i componenti Blade rispetto alle variabili globali
   - Sfruttare il sistema di componenti di Laravel
   - Mantenere una chiara separazione delle responsabilità

2. **Documentazione**
   - Documentare tutti i componenti pubblici
   - Includere esempi di utilizzo
   - Mantenere aggiornati i riferimenti tra i file di documentazione

3. **Testing**
   - Scrivere test per ogni componente
   - Verificare casi d'uso comuni e edge case
   - Mantenere una buona copertura del codice

## Collegamenti Bidirezionali

- [README](README.md) - Documentazione principale del modulo
- [DaisyUI Componenti](wiki/reference/raccolta-interfaccia-parte-a.md#daisyui-componenti-01143eb5d1) - Componenti basati su DaisyUI
- [Componenti Blocchi](wiki/reference/raccolta-interfaccia.md#componenti-blocchi-contenuto-11f605e99c) - Componenti per i blocchi di contenuto
- [Componenti Header](wiki/reference/raccolta-interfaccia.md#componenti-header-d4ac2e86cf) - Componenti per l'header
- [Componenti Footer](wiki/reference/raccolta-interfaccia.md#componenti-footer-b2e7391bf8) - Componenti per il footer
- [Filament Components](wiki/reference/raccolta-interfaccia-parte-b.md#filament-components-2eb98a4284) - Componenti Filament
- [Custom Components](wiki/reference/raccolta-interfaccia-parte-a.md#custom-components-e914f4e01e) - Creazione di componenti personalizzati

## Vedi Anche
- [Modulo UI](../../UI/docs/README.md) - Componenti UI riutilizzabili
- [Namespace Componenti](wiki/reference/raccolta-interfaccia-parte-c.md#namespace-componenti-blocchi-8ec82bf836) - Convenzioni di namespace
- [Standard UI](standard_ui_components.md) - Standard per i componenti UI

## Riferimenti ai File di Implementazione

- `laravel/Modules/Cms/View/Components/`
- `laravel/Modules/Cms/resources/views/components/`
- `laravel/Themes/*/resources/views/components/`

---
title: "components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "components"
issues: []
discussions: []
@see laravel/Modules/Cms/docs/best-practices/page-rendering.md

## Collegamenti tra versioni di components.md
* [components.md](laravel/modules/ui/docs/components.md)
* [components.md](laravel/modules/ui/docs/themes/components.md)
* [components.md](laravel/modules/cms/docs/components.md)
* [components.md](laravel/themes/one/docs/components.md)

## content-blocks-system-1.md

<!-- source: content-blocks-system-1.md -->

---
title: "content blocks system 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "content blocks system 1"
issues: []
discussions: []
---

# Sistema Content Blocks - SaluteOra

## Panoramica

Il sistema Content Blocks di SaluteOra utilizza il Builder di Filament per creare pagine dinamiche composte da blocchi riutilizzabili. Ogni pagina è definita tramite file JSON che contengono la configurazione dei content_blocks.

## Struttura dei Content Blocks

### Schema JSON Base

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

## Tipi di Blocchi Disponibili

### 1. Hero Block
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

### 2. Feature Sections Block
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

### 3. Widget Block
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

### 4. Landing Page Block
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

## Sistema di Rendering

### BlockData Class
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

### Rendering Process
1. Il JSON viene caricato dal modello `Page`
2. I `content_blocks` vengono processati da `BlockData::collect()`
3. Ogni blocco viene renderizzato tramite la sua view specificata
4. Le view sono organizzate nel tema sotto `Themes/One/resources/views/components/blocks/`

## Convenzioni di Naming

### File JSON
- Posizionati in: `config/local/saluteora/database/content/pages/`
- Naming: `kebab-case.json`

### View Blade
- Posizionate in: `Themes/One/resources/views/components/blocks/`
- Struttura: `category/view_name.blade.php`
- Namespace: `pub_theme::components.blocks.category.view_name`

### Proprietà Data
- Utilizzare `snake_case` per le proprietà nei data
- Mantenere coerenza con le convenzioni CSS (es: `background_color`, `text_color`)

## Best Practices

1. **Validazione View**: Ogni blocco DEVE specificare una view esistente
2. **Localizzazione**: Supportare sempre almeno italiano e inglese
3. **Riutilizzabilità**: Progettare blocchi per essere riutilizzabili tra pagine
4. **Fallback**: Prevedere sempre un fallback per view mancanti
5. **Performance**: Evitare logica complessa nei template, delegare ai widget

## Integrazione con Filament Builder

Il sistema utilizza il [Filament Builder](https://filamentphp.com/docs/3.x/forms/fields/builder) per la gestione dinamica dei blocchi nell'interfaccia admin.

### Configurazione Builder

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

## Troubleshooting

### View Not Found
Errore: `view not found: pub_theme::components.blocks.category.view_name`
- Verificare che il file blade esista nel percorso corretto
- Controllare la sintassi del namespace della view

### Missing Properties
Errore: Proprietà mancanti nel template
- Verificare che tutte le proprietà richieste siano presenti nel data del blocco
- Utilizzare il null coalescing operator `??` per valori opzionali

## Collegamenti
- [Filament Builder Documentation](https://filamentphp.com/docs/3.x/forms/fields/builder)
- [Architettura Content Blocks](./content_blocks_architecture.md)
- [Implementazione Register Disabled](wiki/reference/raccolta-funzionalita-parte-e.md#register-disabled-implementation-5b4c88d0f7)
- [BlockData Implementation](../app/Datas/BlockData.php)
- [Page Model](../app/Models/Page.php)
- [Theme Components](../../../Themes/One/resources/views/components/blocks/)

*Ultimo aggiornamento: gennaio 2025*

## content-blocks-system_1.md

<!-- source: content-blocks-system_1.md -->

---
title: "content blocks system 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "content blocks system 1"
issues: []
discussions: []
---

# Sistema Content Blocks - <nome progetto>

## Panoramica

Il sistema Content Blocks di <nome progetto> utilizza il Builder di Filament per creare pagine dinamiche composte da blocchi riutilizzabili. Ogni pagina è definita tramite file JSON che contengono la configurazione dei content_blocks.

## Struttura dei Content Blocks

### Schema JSON Base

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

## Tipi di Blocchi Disponibili

### 1. Hero Block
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

### 2. Feature Sections Block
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

### 3. Widget Block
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

### 4. Landing Page Block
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

## Sistema di Rendering

### BlockData Class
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

### Rendering Process
1. Il JSON viene caricato dal modello `Page`
2. I `content_blocks` vengono processati da `BlockData::collect()`
3. Ogni blocco viene renderizzato tramite la sua view specificata
4. Le view sono organizzate nel tema sotto `Themes/One/resources/views/components/blocks/`

## Convenzioni di Naming

### File JSON
- Posizionati in: `config/local/<nome progetto>/database/content/pages/`
- Naming: `kebab-case.json`

### View Blade
- Posizionate in: `Themes/One/resources/views/components/blocks/`
- Struttura: `category/view_name.blade.php`
- Namespace: `pub_theme::components.blocks.category.view_name`

### Proprietà Data
- Utilizzare `snake_case` per le proprietà nei data
- Mantenere coerenza con le convenzioni CSS (es: `background_color`, `text_color`)

## Best Practices

1. **Validazione View**: Ogni blocco DEVE specificare una view esistente
2. **Localizzazione**: Supportare sempre almeno italiano e inglese
3. **Riutilizzabilità**: Progettare blocchi per essere riutilizzabili tra pagine
4. **Fallback**: Prevedere sempre un fallback per view mancanti
5. **Performance**: Evitare logica complessa nei template, delegare ai widget

## Integrazione con Filament Builder

Il sistema utilizza il [Filament Builder](https://filamentphp.com/docs/3.x/forms/fields/builder) per la gestione dinamica dei blocchi nell'interfaccia admin.

### Configurazione Builder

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

## Troubleshooting

### View Not Found
Errore: `view not found: pub_theme::components.blocks.category.view_name`
- Verificare che il file blade esista nel percorso corretto
- Controllare la sintassi del namespace della view

### Missing Properties
Errore: Proprietà mancanti nel template
- Verificare che tutte le proprietà richieste siano presenti nel data del blocco
- Utilizzare il null coalescing operator `??` per valori opzionali

## Collegamenti
- [Filament Builder Documentation](https://filamentphp.com/docs/3.x/forms/fields/builder)
- [Architettura Content Blocks](./content_blocks_architecture.md)
- [Implementazione Register Disabled](wiki/reference/raccolta-funzionalita-parte-e.md#register-disabled-implementation-5b4c88d0f7)
- [BlockData Implementation](../app/Datas/BlockData.php)
- [Page Model](../app/Models/Page.php)
- [Theme Components](../../../Themes/One/resources/views/components/blocks/)

*Ultimo aggiornamento: gennaio 2025*

## daisyui-componenti-1.md

<!-- source: daisyui-componenti-1.md -->

---
title: "daisyui componenti 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "daisyui componenti 1"
issues: []
discussions: []
---

# DaisyUI: Componenti e Implementazione in il progetto

Questo documento descrive l'utilizzo di [DaisyUI](https://daisyui.com/) nel progetto il progetto, fornendo linee guida per sfruttare al meglio questa libreria di componenti per Tailwind CSS.

## Indice
1. [Introduzione a DaisyUI](#introduzione-a-daisyui)
2. [Vantaggi per il progetto](#vantaggi-per-saluteora)
3. [Installazione e Configurazione](#installazione-e-configurazione)
4. [Sistema di Temi](#sistema-di-temi)
5. [Componenti Principali](#componenti-principali)
6. [Personalizzazione](#personalizzazione)
7. [Best Practices](#best-practices)
8. [Esempi di Implementazione](#esempi-di-implementazione)
9. [Risorse Utili](#risorse-utili)

## Introduzione a DaisyUI

DaisyUI è un plugin per Tailwind CSS che aggiunge classi semantiche per componenti UI, permettendo di scrivere HTML più pulito e manutenibile. È un'estensione che non sostituisce Tailwind, ma lo arricchisce con componenti predefiniti mantenendo la flessibilità delle utility classes.

**Caratteristiche principali**:
- 100% CSS puro (nessuna dipendenza JavaScript)
- 61+ componenti pronti all'uso
- Sistema di temi completo
- Compatibile con tutti i framework (React, Vue, Angular, ecc.)
- Riduce significativamente la quantità di classi da scrivere
- Mantiene la flessibilità di Tailwind CSS

## Vantaggi per il progetto

L'utilizzo di DaisyUI nel progetto il progetto comporta numerosi benefici:

1. **Sviluppo più rapido**: Riduzione del tempo necessario per implementare interfacce complesse grazie ai componenti predefiniti.

2. **HTML più pulito**: Riduzione fino all'88% del numero di classi necessarie, con una diminuzione del 79% della dimensione del DOM.

3. **Coerenza nell'interfaccia**: Garantisce uniformità visiva in tutta l'applicazione.

4. **Accessibilità**: I componenti sono progettati tenendo in considerazione le best practices di accessibilità.

5. **Facile manutenzione**: Il codice è più leggibile e facile da mantenere grazie alle classi semantiche.

6. **Rispetto dei principi UX**: I componenti DaisyUI supportano naturalmente molte delle [Leggi di UX](/docs/07-frontend/leggi-ux.md) documentate.

## Installazione e Configurazione

### Installazione

```bash
npm i -D daisyui@latest
```

### Configurazione in tailwind.config.js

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
        saluteora: {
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

## Sistema di Temi

DaisyUI offre un potente sistema di temi che consente di personalizzare l'aspetto dell'applicazione in modo coerente. Per il progetto, abbiamo definito un tema personalizzato che riflette l'identità visiva del progetto.

### Tema il progetto

```js
saluteora: {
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

### Cambio Tema

Per supportare modalità chiara/scura o temi alternativi, utilizzare l'attributo `data-theme`:

```html
<div data-theme="saluteora">
  <!-- Contenuto con tema il progetto -->
</div>

<div data-theme="light">
  <!-- Contenuto con tema chiaro standard -->
</div>
```

## Componenti Principali

### Azioni

#### Pulsanti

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

#### Modal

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

### Visualizzazione Dati

#### Card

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

#### Table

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

### Navigazione

#### Navbar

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

#### Tabs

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

### Input Dati

#### Form Control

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

#### Select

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

### Feedback

#### Alert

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

#### Progress e Loading

Indicatori di caricamento e avanzamento.

```html
<!-- Spinner di caricamento -->
<span class="loading loading-spinner loading-md"></span>

<!-- Barra di progresso -->
<progress class="progress progress-primary w-56" value="70" max="100"></progress>

<!-- Progress indeterminato -->
<progress class="progress w-56"></progress>
```

## Personalizzazione

### Estendere componenti con Tailwind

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

### Creare varianti personalizzate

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
        '.saluteora-card': {
          '@apply card bg-base-100 shadow-md hover:shadow-lg border border-base-300': {},
        },
        '.saluteora-form-field': {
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
<div class="saluteora-card">
  <!-- Contenuto card -->
</div>

<div class="saluteora-form-field">
  <!-- Campo form -->
</div>
```

## Best Practices

### 1. Organizzazione del codice

- Utilizzare componenti Blade per incapsulare componenti UI riutilizzabili
- Mantenere una struttura coerente per i componenti ripetuti
- Applicare principi DRY (Don't Repeat Yourself)

### 2. Performance

- Utilizzare purgeCSS per rimuovere classi CSS non utilizzate
- Minimizzare l'annidamento di componenti quando possibile
- Preferire gli utility di Tailwind per piccole personalizzazioni

### 3. Accessibilità

- Aggiungere attributi ARIA quando necessario
- Assicurarsi che tutti gli input abbiano label associate
- Verificare il contrasto dei colori per garantire leggibilità
- Testare la navigazione da tastiera

### 4. Responsive Design

- Utilizzare le classi di breakpoint di Tailwind (`sm:`, `md:`, `lg:`, ecc.)
- Testare sempre su vari dispositivi e dimensioni dello schermo
- Dare priorità all'approccio mobile-first

### 5. Integrazione con le Leggi UX

- **Effetto Estetica-Usabilità**: Mantenere un design pulito utilizzando i componenti DaisyUI
- **Chunking**: Utilizzare card, tabs e sezioni per raggruppare informazioni correlate
- **Legge di Fitts**: Dimensionare adeguatamente i bottoni utilizzando le varianti di dimensione
- **Legge della Regione Comune**: Utilizzare card e container per raggruppare visivamente elementi correlati
- **Effetto Von Restorff**: Usare varianti di colore per evidenziare elementi importanti

## Esempi di Implementazione

### Dashboard Paziente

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

### Form di Registrazione Semplificato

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

## Risorse Utili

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

## daisyui-componenti_1.md

<!-- source: daisyui-componenti_1.md -->

---
title: "daisyui componenti 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "daisyui componenti 1"
issues: []
discussions: []
---

# DaisyUI: Componenti e Implementazione in il progetto

Questo documento descrive l'utilizzo di [DaisyUI](https://daisyui.com/) nel progetto il progetto, fornendo linee guida per sfruttare al meglio questa libreria di componenti per Tailwind CSS.

## Indice
1. [Introduzione a DaisyUI](#introduzione-a-daisyui)
2. [Vantaggi per il progetto](#vantaggi-per-<nome progetto>)
3. [Installazione e Configurazione](#installazione-e-configurazione)
4. [Sistema di Temi](#sistema-di-temi)
5. [Componenti Principali](#componenti-principali)
6. [Personalizzazione](#personalizzazione)
7. [Best Practices](#best-practices)
8. [Esempi di Implementazione](#esempi-di-implementazione)
9. [Risorse Utili](#risorse-utili)

## Introduzione a DaisyUI

DaisyUI è un plugin per Tailwind CSS che aggiunge classi semantiche per componenti UI, permettendo di scrivere HTML più pulito e manutenibile. È un'estensione che non sostituisce Tailwind, ma lo arricchisce con componenti predefiniti mantenendo la flessibilità delle utility classes.

**Caratteristiche principali**:
- 100% CSS puro (nessuna dipendenza JavaScript)
- 61+ componenti pronti all'uso
- Sistema di temi completo
- Compatibile con tutti i framework (React, Vue, Angular, ecc.)
- Riduce significativamente la quantità di classi da scrivere
- Mantiene la flessibilità di Tailwind CSS

## Vantaggi per il progetto

L'utilizzo di DaisyUI nel progetto il progetto comporta numerosi benefici:

1. **Sviluppo più rapido**: Riduzione del tempo necessario per implementare interfacce complesse grazie ai componenti predefiniti.

2. **HTML più pulito**: Riduzione fino all'88% del numero di classi necessarie, con una diminuzione del 79% della dimensione del DOM.

3. **Coerenza nell'interfaccia**: Garantisce uniformità visiva in tutta l'applicazione.

4. **Accessibilità**: I componenti sono progettati tenendo in considerazione le best practices di accessibilità.

5. **Facile manutenzione**: Il codice è più leggibile e facile da mantenere grazie alle classi semantiche.

6. **Rispetto dei principi UX**: I componenti DaisyUI supportano naturalmente molte delle [Leggi di UX](/docs/07-frontend/leggi-ux.md) documentate.

## Installazione e Configurazione

### Installazione

```bash
npm i -D daisyui@latest
```

### Configurazione in tailwind.config.js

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

## Sistema di Temi

DaisyUI offre un potente sistema di temi che consente di personalizzare l'aspetto dell'applicazione in modo coerente. Per il progetto, abbiamo definito un tema personalizzato che riflette l'identità visiva del progetto.

### Tema il progetto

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

### Cambio Tema

Per supportare modalità chiara/scura o temi alternativi, utilizzare l'attributo `data-theme`:

```html
<div data-theme="<nome progetto>">
  <!-- Contenuto con tema il progetto -->
</div>

<div data-theme="light">
  <!-- Contenuto con tema chiaro standard -->
</div>
```

## Componenti Principali

### Azioni

#### Pulsanti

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

#### Modal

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

### Visualizzazione Dati

#### Card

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

#### Table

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

### Navigazione

#### Navbar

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

#### Tabs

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

### Input Dati

#### Form Control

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

#### Select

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

### Feedback

#### Alert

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

#### Progress e Loading

Indicatori di caricamento e avanzamento.

```html
<!-- Spinner di caricamento -->
<span class="loading loading-spinner loading-md"></span>

<!-- Barra di progresso -->
<progress class="progress progress-primary w-56" value="70" max="100"></progress>

<!-- Progress indeterminato -->
<progress class="progress w-56"></progress>
```

## Personalizzazione

### Estendere componenti con Tailwind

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

### Creare varianti personalizzate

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

## Best Practices

### 1. Organizzazione del codice

- Utilizzare componenti Blade per incapsulare componenti UI riutilizzabili
- Mantenere una struttura coerente per i componenti ripetuti
- Applicare principi DRY (Don't Repeat Yourself)

### 2. Performance

- Utilizzare purgeCSS per rimuovere classi CSS non utilizzate
- Minimizzare l'annidamento di componenti quando possibile
- Preferire gli utility di Tailwind per piccole personalizzazioni

### 3. Accessibilità

- Aggiungere attributi ARIA quando necessario
- Assicurarsi che tutti gli input abbiano label associate
- Verificare il contrasto dei colori per garantire leggibilità
- Testare la navigazione da tastiera

### 4. Responsive Design

- Utilizzare le classi di breakpoint di Tailwind (`sm:`, `md:`, `lg:`, ecc.)
- Testare sempre su vari dispositivi e dimensioni dello schermo
- Dare priorità all'approccio mobile-first

### 5. Integrazione con le Leggi UX

- **Effetto Estetica-Usabilità**: Mantenere un design pulito utilizzando i componenti DaisyUI
- **Chunking**: Utilizzare card, tabs e sezioni per raggruppare informazioni correlate
- **Legge di Fitts**: Dimensionare adeguatamente i bottoni utilizzando le varianti di dimensione
- **Legge della Regione Comune**: Utilizzare card e container per raggruppare visivamente elementi correlati
- **Effetto Von Restorff**: Usare varianti di colore per evidenziare elementi importanti

## Esempi di Implementazione

### Dashboard Paziente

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

### Form di Registrazione Semplificato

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

## Risorse Utili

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

## data/blockdata.md

<!-- source: data/blockdata.md -->

---
title: "blockdata"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "blockdata"
issues: []
discussions: []
---

# BlockData - Cuore del Sistema di Gestione Blocchi

## Introduzione

La classe `BlockData` è il componente fondamentale del sistema di rendering dei blocchi di contenuto del modulo CMS. Questa classe implementa una strategia di validazione rigorosa con fallback graceful, garantendo robustezza e performance ottimali.

## Architettura e Responsabilità

### Responsabilità Principali

1. **Validazione Rigorosa**: Verifica l'esistenza delle viste nel costruttore
2. **Type Safety**: Garantisce che ogni blocco abbia tipo, dati e vista validi
3. **Array Garantito**: `$data` è SEMPRE un array valido (mai null, mai undefined)
4. **Gestione Fallback**: Implementa fallback automatico con `ui::empty`
5. **Immutabilità**: Una volta creato, l'oggetto è immutabile

### Struttura della Classe

```php
class BlockData extends Data implements Wireable
{
    public string $type;    // Sempre stringa valida
    public array $data;     // SEMPRE array valido
    public string $view;    // Sempre vista esistente

    public function __construct(string $type, array $data) {
        $this->type = $type;
        $this->data = $data;  // Type hint garantisce array
        $view = Arr::get($data, 'view', 'ui::empty');
        if(!view()->exists($view)){
            throw new \Exception('view not found: '.$view);
        }
        $this->view = $view;
    }
}
```

## Garanzie di Type Safety

### Cosa BlockData Garantisce SEMPRE

1. **`$this->view`**: Stringa di una vista che esiste nel filesystem
2. **`$this->data`**: Array valido (il type hint `array $data` lo garantisce)
3. **`$this->type`**: Stringa valida del tipo di blocco

### Controlli Completamente Inutili

Questi controlli sono **ridondanti** perché BlockData li garantisce già:

```php
// ❌ INUTILE: BlockData garantisce già che $data sia array
$blockData = (array) ($block->data ?? []);

// ❌ INUTILE: BlockData garantisce già che view esista
if(view()->exists($block->view)) { ... }

// ❌ INUTILE: BlockData garantisce già che le proprietà esistano
if(isset($block->data)) { ... }

// ✅ CORRETTO: Fiducia totale
@include($block->view, $block->data)
```

## Flusso di Validazione

### Livello 1: Costruttore (Validazione Rigorosa)

```php
public function __construct(string $type, array $data) {
    // 1. Type hint garantisce che $data sia array
    $this->data = $data;  // SEMPRE array valido

    // 2. Estrae la vista dai dati o usa 'ui::empty' come default
    $view = Arr::get($data, 'view', 'ui::empty');

    // 3. Verifica che la vista esista
    if(!view()->exists($view)){
        throw new \Exception('view not found: '.$view);
    }

    // 4. Assegna la vista validata
    $this->view = $view;  // SEMPRE vista esistente
}
```

### Livello 2: fromArray (Gestione Graceful)

```php
public static function fromArray(array $blocks): Collection
{
    return collect($blocks)->map(function ($block) {
        if (!is_array($block)) {
            return null;
        }

        $type = Arr::get($block, 'type', 'unknown');
        $data = Arr::get($block, 'data', []);  // Garantisce array

        try {
            return new self($type, $data);  // $data è già array
        } catch (\Exception $e) {
            // Se la vista non esiste, usa una vista di fallback
            $data['view'] = 'ui::empty';
            return new self($type, $data);  // $data è ancora array
        }
    })->filter();
}
```

### Livello 3: Componente Page (Rendering Diretto o Livewire)

Se nel `data` del blocco è presente la chiave **`livewire`** (stringa con il nome del componente Livewire/Volt), il componente `page-content` (Cms) renderizza il blocco con `@livewire($name, $merged)` invece di `@include($block->view, ...)`. Il nome deve corrispondere a un componente Volt montato (es. tema: `resources/views/livewire/` → nome `blocks.events.detail`). Vedi documentazione tema (volt-components-usage) per path montati e standard [container0]/[slug0]/index.

```blade
@php
    $merged = array_merge($block->data, $this->data);
    $useLivewire = isset($merged['livewire']) && is_string($merged['livewire']);
@endphp
@if($useLivewire)
    @livewire($merged['livewire'], $merged)
@else
    @include($block->view, $merged)
@endif
```

## Utilizzo Corretto

### Creazione Singola (Con Gestione Eccezioni)

```php
try {
    $block = new BlockData('hero', [  // Array garantito dal type hint
        'title' => 'Titolo Hero',
        'view' => 'cms::blocks.hero'
    ]);
} catch (\Exception $e) {
    // Gestire l'errore appropriatamente
    Log::error('Vista non trovata: ' . $e->getMessage());
}
```

### Creazione da Array (Raccomandato)

```php
$blocksConfig = [
    [
        'type' => 'hero',
        'data' => [  // Questo diventerà $block->data (sempre array)
            'title' => 'Titolo Hero',
            'view' => 'cms::blocks.hero'
        ]
    ],
    [
        'type' => 'features',
        'data' => [  // Questo diventerà $block->data (sempre array)
            'items' => [...],
            'view' => 'cms::blocks.features'
        ]
    ]
];

// Questo metodo gestisce automaticamente i fallback
$blocks = BlockData::fromArray($blocksConfig);
// Ogni $block->data è GARANTITO essere un array valido
```

## Best Practices

### ✅ Cosa Fare

1. **Usare fromArray()**: Per la conversione di array in oggetti BlockData
2. **Fidarsi della Type Safety**: `$block->data` è SEMPRE un array
3. **Rendering diretto**: `@include($block->view, $block->data)`
4. **Gestire le Eccezioni**: Solo quando si crea manualmente un'istanza

### ❌ Cosa NON Fare

1. **Non fare type casting**: `(array) $block->data` è inutile
2. **Non controllare null**: `$block->data ?? []` è ridondante
3. **Non validare viste**: `view()->exists($block->view)` è già fatto
4. **Non modificare dopo la creazione**: L'oggetto è immutabile

## Integrazione con il Sistema

### Con il Componente Page

Il componente `page.blade.php` si fida completamente della type safety di BlockData:

```blade
{{-- CORRETTO: Fiducia totale nell'architettura --}}
@include($block->view, $block->data)

{{-- ERRATO: Sfiducia inutile --}}
@include($block->view, (array) ($block->data ?? []))
```

### Con i Controller

```php
class PageController extends Controller
{
    public function show($slug)
    {
        $pageData = $this->getPageData($slug);

        // BlockData gestisce automaticamente la validazione e type safety
        $blocks = BlockData::fromArray($pageData['blocks'] ?? []);

        // Ogni $block->data è garantito essere un array valido
        return view('cms::pages.show', compact('blocks'));
    }
}
```

## Gestione Errori Multi-Livello

Il sistema implementa una strategia di gestione errori a tre livelli:

1. **Costruttore**: Type safety garantita + validazione rigorosa con eccezioni
2. **fromArray**: Gestione graceful con fallback a `ui::empty`
3. **Componente**: Rendering diretto senza controlli aggiuntivi

Questa architettura garantisce:
- **Type Safety**: `$data` è sempre array, `$view` è sempre stringa di vista esistente
- **Performance**: Nessun controllo ridondante
- **Manutenibilità**: Separazione chiara delle responsabilità

## Vantaggi dell'Architettura

- **Type Safety Garantita**: Type hints + validazione nel costruttore
- **Performance Ottimale**: Nessun controllo `view()->exists()` o type casting ripetuto
- **Robustezza**: Fallback automatico per viste mancanti
- **Semplicità**: Componenti Blade minimali
- **Manutenibilità**: Logica centralizzata in BlockData

## Collegamenti correlati

- [Architettura CMS](/laravel/modules/cms/docs/architecture.md)
- [Blocks Documentation](/laravel/modules/cms/docs/blocks.md)
- [Page Component](/laravel/Modules/Cms/docs/components/page.md)
- [Best Practices](/laravel/Modules/Cms/docs/best-practices/)
- [Blade Components Rules](/laravel/Modules/Cms/docs/best-practices/blade-components.md)

## errors/git-conflicts-themes-resolution.md

<!-- source: errors/git-conflicts-themes-resolution.md -->

---
title: "git conflicts themes resolution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "git conflicts themes resolution"
issues: []
discussions: []
---

# Risoluzione Conflitti Git nei Temi

## Descrizione del Problema

Durante il processo di sviluppo e merge dei branch, si sono verificati conflitti Git in diversi file del tema Sixteen. Questi conflitti si manifestavano con marcatori `=======`, `<<<<<<<`, e `>>>>>>>` che impedivano il corretto funzionamento del tema.

## File Interessati

Sono stati identificati e risolti conflitti nei seguenti file:

1. **`Themes/Sixteen/lang/it/ui.php`** - File di traduzione UI
2. **`Themes/Sixteen/resources/views/filament/widgets/auth/login.blade.php`** - Widget di login
3. **`Themes/Sixteen/resources/views/components/layouts/main.blade.php`** - Layout principale
4. **`Themes/Sixteen/resources/views/components/sections/header.blade.php`** - Componente header
5. **`Themes/Sixteen/resources/views/pages/homepage.blade.php`** - Pagina homepage

## Strategia di Risoluzione

### Principi Applicati

1. **Analisi Manuale**: Ogni conflitto è stato analizzato manualmente per comprendere il contesto
2. **Preservazione Funzionalità**: Mantenute tutte le funzionalità presenti in entrambe le versioni
3. **Coerenza Architetturale**: Rispettata l'architettura modulare del progetto
4. **Qualità del Codice**: Mantenuti standard di qualità e leggibilità

### Metodologia di Risoluzione

Per ogni file con conflitti:

1. **Identificazione**: Localizzazione dei marcatori di conflitto
2. **Analisi**: Comprensione delle differenze tra le versioni
3. **Valutazione**: Determinazione della soluzione migliore
4. **Implementazione**: Applicazione della soluzione scelta
5. **Verifica**: Controllo della correttezza della risoluzione

## Soluzioni Implementate

### 1. File di Traduzione (`ui.php`)

**Problema**: Conflitto tra traduzioni esistenti e nuove traduzioni per controlli UI.

**Soluzione**: Unione delle traduzioni mantenendo entrambe le sezioni:
```php
// PRIMA (conflitto)
'Informazione' => 'Informazione',

'dark_mode_toggle' => 'Cambia modalità scura',
// ... altre traduzioni

// DOPO (risolto)
'Informazione' => 'Informazione',

// Dark mode and UI controls
'dark_mode_toggle' => 'Cambia modalità scura',
'light_mode' => 'Modalità chiara',
'dark_mode' => 'Modalità scura',
// ... altre traduzioni
```

### 2. Widget di Login (`login.blade.php`)

**Problema**: Conflitti multipli nella struttura del widget di autenticazione.

**Soluzioni**:
- Rimossi marcatori di conflitto duplicati
- Mantenuta struttura HTML coerente
- Preservate funzionalità di traduzione
- Aggiunti controlli di sicurezza per proprietà null

### 3. Layout Principale (`main.blade.php`)

**Problema**: Conflitto tra script Vite e script personalizzati per dark mode.

**Soluzione**: Integrazione degli script mantenendo entrambe le funzionalità:
```blade
@filamentScripts
@vite(['resources/js/app.js'], 'themes/Sixteen')

{{-- Dark Mode Toggle Script --}}
<script>
    // Script per gestione dark mode
    document.addEventListener('DOMContentLoaded', function() {
        // ... logica dark mode
    });
</script>
```

### 4. Componente Header (`header.blade.php`)

**Problema**: Conflitti nella struttura del menu di navigazione e gestione dei blocchi CMS.

**Soluzioni**:
- Unificata la struttura del menu
- Mantenuti controlli di sicurezza per oggetti null
- Preservata compatibilità con sistema CMS
- Aggiunto menu di fallback per navigazione

### 5. Pagina Homepage (`homepage.blade.php`)

**Problema**: Conflitti tra componenti button standard e componenti Bootstrap Italia.

**Soluzione**: Standardizzazione sui componenti Bootstrap Italia:
```blade
{{-- PRIMA (conflitto) --}}
<x-button variant="outline-primary" href="/servizi">
    Esplora i servizi
</x-button>

{{-- DOPO (risolto) --}}
<x-bootstrap-italia.button
    variant="outline-primary"
    href="/servizi"
    class="bg-white text-primary-600 hover:bg-primary-50">
    Esplora i servizi
</x-bootstrap-italia.button>
```

## Verifica delle Soluzioni

### Controlli Eseguiti

1. **Sintassi**: Verificata la correttezza sintattica di tutti i file
2. **Funzionalità**: Testate le funzionalità principali del tema
3. **Traduzioni**: Verificata la coerenza delle traduzioni
4. **Layout**: Controllata la corretta visualizzazione delle pagine

### Comandi di Verifica

```bash
# Verifica file con conflitti residui
find . -name "*.php" -o -name "*.blade.php" | xargs grep -l "======="

# Verifica sintassi PHP
php -l file.php

# Verifica sintassi Blade
php artisan view:clear
```

## Impatto delle Soluzioni

### Benefici Ottenuti

1. **Stabilità**: Eliminati tutti i conflitti Git che causavano errori
2. **Coerenza**: Unificata l'architettura dei componenti
3. **Manutenibilità**: Migliorata la leggibilità e struttura del codice
4. **Funzionalità**: Preservate tutte le funzionalità esistenti

### Rischi Mitigati

1. **Errori di Sintassi**: Prevenuti errori di parsing
2. **Perdita di Funzionalità**: Evitata la perdita di caratteristiche
3. **Inconsistenze**: Eliminate discrepanze tra versioni
4. **Problemi di Merge**: Facilitati futuri merge

## Best Practices per Prevenzione

### Durante lo Sviluppo

1. **Branch Strategy**: Utilizzare branch feature brevi e specifici
2. **Merge Frequenti**: Eseguire merge regolari per evitare conflitti complessi
3. **Comunicazione**: Coordinare modifiche ai file condivisi
4. **Testing**: Testare sempre prima del merge

### Durante la Risoluzione

1. **Analisi Completa**: Comprendere sempre il contesto del conflitto
2. **Preservazione**: Mantenere funzionalità di entrambe le versioni quando possibile
3. **Documentazione**: Documentare le decisioni prese
4. **Verifica**: Testare sempre dopo la risoluzione

## Collegamenti Correlati

- [Documentazione Temi](../wiki/reference/raccolta-funzionalita-parte-f.md#temi-3a6f165c75)
- [Gestione Conflitti Git](../../../../docs/git-conflicts-management.md)
- [Architettura CMS](../../architecture.md)
- [Best Practices Sviluppo](../best-practices.md)

## Changelog

- **2025-01-06**: Risoluzione completa di tutti i conflitti Git nel tema Sixteen
- **2025-01-06**: Documentazione delle soluzioni implementate
- **2025-01-06**: Standardizzazione sui componenti Bootstrap Italia

---

title: "git conflicts themes resolution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "git conflicts themes resolution"
issues: []
discussions: []
*Autore: Sistema di Risoluzione Conflitti Git*

## examples/blocks.json

<!-- source: examples/blocks.json -->

{
    "blocks": [
        {
            "name": "Logo",
            "type": "logo",
            "data": {
                "view": "pub_theme::components.blocks.logo",
                "src": "<nome progetto>::images/logo.svg",
                "alt": "{{ config('app.name') }}",
                "width": 150,
                "height": 32
            }
        },
        {
            "name": "Menu di Navigazione",
            "type": "navigation",
            "data": {
                "view": "pub_theme::components.blocks.navigation",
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
            "name": "Dropdown Utente",
            "type": "user-dropdown",
            "data": {
                "view": "pub_theme::components.blocks.navigation.user-dropdown",
                "guest_view": "pub_theme::components.blocks.navigation.login-buttons",
                "menu_items": [
                    {
                        "label": "Profilo",
                        "url": "/profilo-paziente",
                        "icon": "heroicon-o-user"
                    },
                    {
                        "type": "divider"
                    },
                    {
                        "label": "Logout",
                        "url": "/logout",
                        "icon": "heroicon-o-arrow-left-on-rectangle"
                    }
                ]
            }
        }
    ]
}

## filament-blade-components-1.md

<!-- source: filament-blade-components-1.md -->

---
title: "filament blade components 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament blade components 1"
issues: []
discussions: []
---

# Filament Blade Components Usage (CMS)

## Collegamenti
- [Documentazione Root](../../../../../docs/collegamenti-documentazione.md) - Indice centrale dei collegamenti
- [Documentazione in Themes/One](../../../../themes/one/docs/filament-blade-components.md) - Contesto del tema principale

Per le best practice di **Filament** (https://filamentphp.com/docs/3.x/support/blade-components/overview), utilizziamo sempre i componenti Blade di Filament per elementi interattivi e di navigazione.

## Perché usare `<x-filament::button>`
- **Stile e coerenza**: rispetta il tema e le varianti predefinite.
- **Accessibilità e funzionalità**: supporto integrato per attributi come `size`, `color`, `tag`, e altri.
- **Manutenzione semplificata**: meno markup custom, un’unica API per pulsanti e link.

### Esempio consigliato
```blade
<x-filament::button
    size="sm"
    href="{{ route('register.type', ['type' => $type]) }}"
    tag="a"
>
    {{ ucfirst($type) }}
</x-filament::button>
```

### Cosa evitare
```blade
<a href="{{ route('register.type', ['type' => $type]) }}">
    <x-ui.button class="w-full">{{ ucfirst($type) }}</x-ui.button>
</a>
```

## Collegamenti tra versioni di filament-blade-components.md
* [filament-blade-components.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-blade-components-09188d181f)
* [filament-blade-components.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-blade-components-09188d181f)

## filament-blade-components_1.md

<!-- source: filament-blade-components_1.md -->

---
title: "filament blade components 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament blade components 1"
issues: []
discussions: []
---

# Filament Blade Components Usage (CMS)

## Collegamenti
- [Documentazione Root](../../../../docs/collegamenti-documentazione.md) - Indice centrale dei collegamenti
- [Documentazione in Themes/One](../../../../Themes/One/docs/filament-blade-components.md) - Contesto del tema principale

Per le best practice di **Filament** (https://filamentphp.com/docs/3.x/support/blade-components/overview), utilizziamo sempre i componenti Blade di Filament per elementi interattivi e di navigazione.

## Perché usare `<x-filament::button>`
- **Stile e coerenza**: rispetta il tema e le varianti predefinite.
- **Accessibilità e funzionalità**: supporto integrato per attributi come `size`, `color`, `tag`, e altri.
- **Manutenzione semplificata**: meno markup custom, un’unica API per pulsanti e link.

### Esempio consigliato
```blade
<x-filament::button 
    size="sm" 
    href="{{ route('register.type', ['type' => $type]) }}" 
    tag="a"
>
    {{ ucfirst($type) }}
</x-filament::button>
```

### Cosa evitare
```blade
<a href="{{ route('register.type', ['type' => $type]) }}">
    <x-ui.button class="w-full">{{ ucfirst($type) }}</x-ui.button>
</a>
```

## Collegamenti tra versioni di filament-blade-components.md
* [filament-blade-components.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-blade-components-09188d181f)
* [filament-blade-components.md](wiki/reference/raccolta-interfaccia-parte-a.md#filament-blade-components-09188d181f)

## filament-components-1.md

<!-- source: filament-components-1.md -->

---
title: "filament components 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "filament components 1"
issues: []
discussions: []
---

# Utilizzo dei Componenti Filament in il progetto
> **Collegamenti correlati**
> - [FILAMENT_COMPONENTS.md tema One](../../../../themes/one/docs/filament_components.md)

# Utilizzo dei Componenti Filament

## Regola Fondamentale

In il progetto, **privilegiare sempre i componenti Blade nativi di Filament** rispetto a componenti UI personalizzati.

> ⚠️ **Collegamenti alla documentazione correlata**:
> - [Indice generale dei collegamenti](../../../../../docs/collegamenti-documentazione.md)
> - [Documentazione principale](../../../../../docs/rules/filament-components.md)
> - [Documentazione nel tema](../../../../themes/one/docs/filament_components.md)

## Motivazione

1. **Coerenza UI/UX**: I componenti Filament garantiscono uniformità visiva tra l'area pubblica e l'area amministrativa
2. **Manutenibilità**: Gli aggiornamenti di Filament si propagano automaticamente a tutti i componenti
3. **Accessibilità**: I componenti Filament sono progettati con standard di accessibilità elevati
4. **Dark Mode**: Supporto nativo per tema chiaro/scuro
5. **Documentazione**: Ampia documentazione ufficiale e community attiva
6. **Sviluppo più rapido**: Meno codice da scrivere e mantenere

## Esempi Corretti e Incorretti

### ❌ Non Utilizzare Componenti UI Personalizzati

```blade
<!-- Approccio SCORRETTO -->
<a href="{{ route('register.type', ['type'=>$type]) }}">
    <x-ui.button class="w-full">{{ ucfirst($type) }}</x-ui.button>
</a>
```

### ✅ Utilizzare Componenti Filament

```blade
<!-- Approccio CORRETTO -->
<x-filament::button size="sm" href="{{ route('register.type', ['type'=>$type]) }}" tag="a">
    {{ ucfirst($type) }}
</x-filament::button>
```

## Componenti Filament Disponibili

Filament offre una vasta gamma di componenti Blade riutilizzabili. Di seguito i principali:

### 1. Button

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

### 2. Badge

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

### 3. Card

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

### 4. Form Components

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

## Best Practices

1. **Mai Sovrascrivere gli Stili Base**: Estendere i componenti Filament aggiungendo classi CSS, non sovrascrivendo quelle esistenti
2. **Utilizzare Props Documentate**: Consultare la [documentazione ufficiale](https://filamentphp.com/docs/3.x/support/blade-components/overview) per le props disponibili
3. **Dark Mode**: Utilizzare le funzionalità native di dark mode invece di implementazioni personalizzate
4. **Estensibilità**: Sfruttare gli slot per personalizzare sezioni specifiche dei componenti

## Riferimenti

- [Documentazione ufficiale Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)
- [Demo dei componenti](https://demo.filamentphp.com/)

## Collegamenti Bidirezionali
- [README](README.md) - Documentazione principale del modulo
- [Integrazione Filament](filament-integration.md) - Integrazione con Filament
- [Form Filament](wiki/reference/raccolta-interfaccia-parte-b.md#filament-forms-ba84d9ab89) - Sistema di form Filament
- [Widget](wiki/reference/raccolta-interfaccia-parte-b.md#filament-widgets-in-blade-a5311f3e6e) - Utilizzo dei widget in Blade
- [Personalizzazioni](filament-personalizzazioni-avanzate.md) - Personalizzazioni avanzate
- [Resources](wiki/reference/raccolta-interfaccia-parte-b.md#filament-resources-6175c283df) - Gestione delle resources
- [Blade Components](wiki/reference/raccolta-interfaccia-parte-a.md#filament-blade-components-09188d181f) - Componenti Blade personalizzati

## Vedi Anche
- [Modulo UI](../../UI/docs/README.md) - Componenti UI riutilizzabili
- [Modulo Xot](../../Xot/docs/README.md) - Classi base Filament personalizzate
- [Modulo Theme](../theme/docs/readme.md) - Personalizzazione temi Filament
- [Convenzioni Namespace](convenzioni-namespace-filament.md) - Convenzioni di namespace
- [Documentazione Filament](https://filamentphp.com/docs) - Documentazione ufficiale
## Collegamenti tra versioni di filament-components.md
* [filament-components.md](laravel/modules/user/docs/best-practices/filament-components.md)
* [filament-components.md](laravel/modules/cms/docs/best-practices/filament-components.md)
* [filament-components.md](laravel/modules/cms/docs/filament-components.md)
* [filament-components.md](laravel/docs/rules/filament-components.md)

## filament-components_1.md

<!-- source: filament-components_1.md -->

---
title: "filament components 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament components 1"
issues: []
discussions: []
---

# Utilizzo dei Componenti Filament in il progetto
> **Collegamenti correlati**
> - [FILAMENT_COMPONENTS.md tema One](../../../../Themes/One/docs/FILAMENT_COMPONENTS.md)

# Utilizzo dei Componenti Filament 

## Regola Fondamentale

In il progetto, **privilegiare sempre i componenti Blade nativi di Filament** rispetto a componenti UI personalizzati.

> ⚠️ **Collegamenti alla documentazione correlata**:
> - [Indice generale dei collegamenti](../../../../docs/collegamenti-documentazione.md)
> - [Documentazione principale](../../../../docs/rules/filament-components.md)
> - [Documentazione nel tema](../../../../Themes/One/docs/FILAMENT_COMPONENTS.md)

## Motivazione

1. **Coerenza UI/UX**: I componenti Filament garantiscono uniformità visiva tra l'area pubblica e l'area amministrativa
2. **Manutenibilità**: Gli aggiornamenti di Filament si propagano automaticamente a tutti i componenti
3. **Accessibilità**: I componenti Filament sono progettati con standard di accessibilità elevati
4. **Dark Mode**: Supporto nativo per tema chiaro/scuro
5. **Documentazione**: Ampia documentazione ufficiale e community attiva
6. **Sviluppo più rapido**: Meno codice da scrivere e mantenere

## Esempi Corretti e Incorretti

### ❌ Non Utilizzare Componenti UI Personalizzati

```blade
<!-- Approccio SCORRETTO -->
<a href="{{ route('register.type', ['type'=>$type]) }}">
    <x-ui.button class="w-full">{{ ucfirst($type) }}</x-ui.button>
</a>
```

### ✅ Utilizzare Componenti Filament

```blade
<!-- Approccio CORRETTO -->
<x-filament::button size="sm" href="{{ route('register.type', ['type'=>$type]) }}" tag="a">
    {{ ucfirst($type) }}
</x-filament::button>
```

## Componenti Filament Disponibili

Filament offre una vasta gamma di componenti Blade riutilizzabili. Di seguito i principali:

### 1. Button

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

### 2. Badge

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

### 3. Card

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

### 4. Form Components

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

## Best Practices

1. **Mai Sovrascrivere gli Stili Base**: Estendere i componenti Filament aggiungendo classi CSS, non sovrascrivendo quelle esistenti
2. **Utilizzare Props Documentate**: Consultare la [documentazione ufficiale](https://filamentphp.com/docs/3.x/support/blade-components/overview) per le props disponibili
3. **Dark Mode**: Utilizzare le funzionalità native di dark mode invece di implementazioni personalizzate
4. **Estensibilità**: Sfruttare gli slot per personalizzare sezioni specifiche dei componenti

## Riferimenti

- [Documentazione ufficiale Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)
- [Demo dei componenti](https://demo.filamentphp.com/)

## Collegamenti Bidirezionali
- [README](README.md) - Documentazione principale del modulo
- [Integrazione Filament](filament-integration.md) - Integrazione con Filament
- [Form Filament](wiki/reference/raccolta-interfaccia-parte-b.md#filament-forms-ba84d9ab89) - Sistema di form Filament
- [Widget](wiki/reference/raccolta-interfaccia-parte-b.md#filament-widgets-in-blade-a5311f3e6e) - Utilizzo dei widget in Blade
- [Personalizzazioni](filament-personalizzazioni-avanzate.md) - Personalizzazioni avanzate
- [Resources](wiki/reference/raccolta-interfaccia-parte-b.md#filament-resources-6175c283df) - Gestione delle resources
- [Blade Components](wiki/reference/raccolta-interfaccia-parte-a.md#filament-blade-components-09188d181f) - Componenti Blade personalizzati

## Vedi Anche
- [Modulo UI](../../UI/docs/README.md) - Componenti UI riutilizzabili
- [Modulo Xot](../../Xot/docs/README.md) - Classi base Filament personalizzate
- [Modulo Theme](../Theme/docs/README.md) - Personalizzazione temi Filament
- [Convenzioni Namespace](convenzioni-namespace-filament.md) - Convenzioni di namespace
- [Documentazione Filament](https://filamentphp.com/docs) - Documentazione ufficiale
## Collegamenti tra versioni di filament-components.md
* [filament-components.md](laravel/Modules/User/docs/best-practices/filament-components.md)
* [filament-components.md](laravel/Modules/Cms/docs/best-practices/filament-components.md)
* [filament-components.md](laravel/Modules/Cms/docs/filament-components.md)
* [filament-components.md](laravel/docs/rules/filament-components.md)

## filament/componenti-blade.md

<!-- source: filament/componenti-blade.md -->

---
title: "componenti blade"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "componenti blade"
issues: []
discussions: []
---

# Componenti Blade di Filament

## Introduzione

In il progetto, utilizziamo i componenti Blade di Filament PHP come standard per la costruzione dell'interfaccia utente. Questo approccio garantisce:

1. **Consistenza**: I componenti Filament seguono un design system coerente
2. **Manutenibilità**: I componenti sono ben documentati e mantenuti dalla comunità
3. **Accessibilità**: I componenti sono progettati seguendo le best practice di accessibilità
4. **Performance**: I componenti sono ottimizzati per le performance

## Perché preferire i componenti Filament

### Esempio da evitare ❌

```blade
<a href="{{ route('register.type', ['type'=>$type]) }}">
    <x-ui.button class="w-full">{{ ucfirst($type) }}</x-ui.button>
</a>
```

Questo approccio presenta diversi problemi:
- Utilizza un componente personalizzato (`x-ui.button`)
- Richiede stili personalizzati
- Non è coerente con il design system di Filament
- Potrebbe non essere accessibile
- Richiede manutenzione aggiuntiva

### Esempio corretto ✅

```blade
<x-filament::button
    size="sm"
    href="{{ route('register.type', ['type'=>$type]) }}"
    tag="a"
>
    {{ ucfirst($type) }}
</x-filament::button>
```

Questo approccio offre:
- Componente ufficiale Filament
- Stili predefiniti e coerenti
- Accessibilità garantita
- Documentazione ufficiale
- Supporto della comunità

## Componenti disponibili

I principali componenti Filament che dovremmo utilizzare sono:

1. **Bottoni**
   - `<x-filament::button>`
   - `<x-filament::icon-button>`
   - `<x-filament::link>`

2. **Form**
   - `<x-filament::input>`
   - `<x-filament::select>`
   - `<x-filament::checkbox>`
   - `<x-filament::radio>`

3. **Card e Contenitori**
   - `<x-filament::card>`
   - `<x-filament::section>`
   - `<x-filament::grid>`

4. **Feedback**
   - `<x-filament::alert>`
   - `<x-filament::badge>`
   - `<x-filament::notification>`

## Documentazione ufficiale

Per la documentazione completa dei componenti, consultare:
- [Documentazione ufficiale Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)
- [Componenti Blade di Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)

## Best Practices

1. **Sempre preferire i componenti Filament** ai componenti personalizzati
2. **Utilizzare i nomi corretti** dei componenti (es. `x-filament::button` invece di `x-ui.button`)
3. **Seguire la documentazione ufficiale** per le proprietà e gli attributi
4. **Mantenere la consistenza** nell'uso dei componenti in tutto il progetto
5. **Testare l'accessibilità** dei componenti utilizzati

## Esempi pratici

### Bottoni

```blade
<!-- Bottone primario -->
<x-filament::button>
    Salva
</x-filament::button>

<!-- Bottone secondario -->
<x-filament::button color="secondary">
    Annulla
</x-filament::button>

<!-- Bottone come link -->
<x-filament::button
    href="{{ route('dashboard') }}"
    tag="a"
>
    Vai alla Dashboard
</x-filament::button>
```

### Form

```blade
<!-- Input di testo -->
<x-filament::input
    label="Nome"
    name="name"
    required
/>

<!-- Select -->
<x-filament::select
    label="Ruolo"
    name="role"
    :options="['admin' => 'Amministratore', 'user' => 'Utente']"
/>
```

## Migrazione dai componenti personalizzati

Se stai migrando da componenti personalizzati a Filament:

1. Identifica i componenti personalizzati utilizzati
2. Trova l'equivalente Filament nella documentazione
3. Aggiorna il codice mantenendo la stessa funzionalità
4. Verifica che tutto funzioni correttamente
5. Rimuovi i componenti personalizzati non più utilizzati

## Supporto

Per domande o problemi con i componenti Filament:
- Consultare la documentazione ufficiale
- Aprire una issue nel repository del progetto
- Chiedere supporto nel canale Slack del team

## Collegamenti correlati

- [Regole per l'uso dei componenti Filament](../../../../../docs/rules/filament-components.mdc)
- [Documentazione Filament nel CMS](../../../../../docs/filament/componenti-blade.md)
- [Convenzioni namespace Filament](../convenzioni-namespace-filament.md)
- [Personalizzazioni avanzate Filament](../filament-personalizzazioni-avanzate.md)

## Collegamenti tra versioni di componenti-blade.md
* [componenti-blade.md](docs/filament/componenti-blade.md)
* [componenti-blade.md](laravel/modules/cms/docs/filament/componenti-blade.md)

## filament_components.md

<!-- source: filament_components.md -->

---
title: "filament components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament components"
issues: []
discussions: []
module: theme
topic: filament_components
canonical: ../../../Themes/docs/shared-components/filament-components.md
---

See canonical documentation: ../../../Themes/docs/shared-components/filament-components.md

## footer-analysis-current.html

<!-- source: footer-analysis-current.html -->

<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="application-name" content="Laravel">
        <meta name="csrf-token" content="79nvjjhHEaxlKt5cRaMbrk0JEFZV8Sfxs9yhCi19">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Termini e Condizioni - SottanaLaravel</title>
                <meta name="description" content="Gestione meta tag e SEO del sito web">
        
        <style>[x-cloak] { display: none !important; }</style>

        <link
            href="http://127.0.0.1:8000/vendor/cookie-consent/css/cookie-consent.css"
            rel="stylesheet"
            data-navigate-track
        />
                <link
            href="http://127.0.0.1:8000/fonts/filament/filament/inter/index.css?v=5.2.0.0"
            rel="stylesheet"
            data-navigate-track
        />
    
<style>
    :root {
         --danger-50:oklch(0.971 0.013 17.38);  --danger-100:oklch(0.936 0.032 17.717);  --danger-200:oklch(0.885 0.062 18.334);  --danger-300:oklch(0.808 0.114 19.571);  --danger-400:oklch(0.704 0.191 22.216);  --danger-500:oklch(0.637 0.237 25.331);  --danger-600:oklch(0.577 0.245 27.325);  --danger-700:oklch(0.505 0.213 27.518);  --danger-800:oklch(0.444 0.177 26.899);  --danger-900:oklch(0.396 0.141 25.723);  --danger-950:oklch(0.258 0.092 26.042);  --gray-50:oklch(0.985 0 0);  --gray-100:oklch(0.967 0.001 286.375);  --gray-200:oklch(0.92 0.004 286.32);  --gray-300:oklch(0.871 0.006 286.286);  --gray-400:oklch(0.705 0.015 286.067);  --gray-500:oklch(0.552 0.016 285.938);  --gray-600:oklch(0.442 0.017 285.786);  --gray-700:oklch(0.37 0.013 285.805);  --gray-800:oklch(0.274 0.006 286.033);  --gray-900:oklch(0.21 0.006 285.885);  --gray-950:oklch(0.141 0.005 285.823);  --info-50:oklch(0.97 0.014 254.604);  --info-100:oklch(0.932 0.032 255.585);  --info-200:oklch(0.882 0.059 254.128);  --info-300:oklch(0.809 0.105 251.813);  --info-400:oklch(0.707 0.165 254.624);  --info-500:oklch(0.623 0.214 259.815);  --info-600:oklch(0.546 0.245 262.881);  --info-700:oklch(0.488 0.243 264.376);  --info-800:oklch(0.424 0.199 265.638);  --info-900:oklch(0.379 0.146 265.522);  --info-950:oklch(0.282 0.091 267.935);  --primary-50:oklch(0.987 0.022 95.277);  --primary-100:oklch(0.962 0.059 95.617);  --primary-200:oklch(0.924 0.12 95.746);  --primary-300:oklch(0.879 0.169 91.605);  --primary-400:oklch(0.828 0.189 84.429);  --primary-500:oklch(0.769 0.188 70.08);  --primary-600:oklch(0.666 0.179 58.318);  --primary-700:oklch(0.555 0.163 48.998);  --primary-800:oklch(0.473 0.137 46.201);  --primary-900:oklch(0.414 0.112 45.904);  --primary-950:oklch(0.279 0.077 45.635);  --success-50:oklch(0.982 0.018 155.826);  --success-100:oklch(0.962 0.044 156.743);  --success-200:oklch(0.925 0.084 155.995);  --success-300:oklch(0.871 0.15 154.449);  --success-400:oklch(0.792 0.209 151.711);  --success-500:oklch(0.723 0.219 149.579);  --success-600:oklch(0.627 0.194 149.214);  --success-700:oklch(0.527 0.154 150.069);  --success-800:oklch(0.448 0.119 151.328);  --success-900:oklch(0.393 0.095 152.535);  --success-950:oklch(0.266 0.065 152.934);  --warning-50:oklch(0.987 0.022 95.277);  --warning-100:oklch(0.962 0.059 95.617);  --warning-200:oklch(0.924 0.12 95.746);  --warning-300:oklch(0.879 0.169 91.605);  --warning-400:oklch(0.828 0.189 84.429);  --warning-500:oklch(0.769 0.188 70.08);  --warning-600:oklch(0.666 0.179 58.318);  --warning-700:oklch(0.555 0.163 48.998);  --warning-800:oklch(0.473 0.137 46.201);  --warning-900:oklch(0.414 0.112 45.904);  --warning-950:oklch(0.279 0.077 45.635);     }

    </style>
        <link rel="preload" as="style" href="http://127.0.0.1:8000/themes/Two/assets/app-DYMDJ6k8.css" /><link rel="stylesheet" href="http://127.0.0.1:8000/themes/Two/assets/app-DYMDJ6k8.css" data-navigate-track="reload" />    <script id="browser-logger-active">
(function() {
    const ENDPOINT = 'http://127.0.0.1:8000/_boost/browser-logs';
    const logQueue = [];
    let flushTimeout = null;

    console.log('🔍 Browser logger active (MCP server detected). Posting to: ' + ENDPOINT);

    // Store original console methods
    const originalConsole = {
        log: console.log,
        info: console.info,
        error: console.error,
        warn: console.warn,
        table: console.table
    };

    // Helper to safely stringify values
    function safeStringify(obj) {
        const seen = new WeakSet();
        return JSON.stringify(obj, (key, value) => {
            if (typeof value === 'object' && value !== null) {
                if (seen.has(value)) return '[Circular]';
                seen.add(value);
            }
            if (value instanceof Error) {
                return {
                    name: value.name,
                    message: value.message,
                    stack: value.stack
                };
            }
            return value;
        });
    }

    // Batch and send logs
    function flushLogs() {
        if (logQueue.length === 0) return;

        const batch = logQueue.splice(0, logQueue.length);

        fetch(ENDPOINT, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ logs: batch })
        }).catch(err => {
            // Silently fail to avoid infinite loops
            originalConsole.error('Failed to send logs:', err);
        });
    }

    // Debounced flush (100ms)
    function scheduleFlush() {
        if (flushTimeout) clearTimeout(flushTimeout);
        flushTimeout = setTimeout(flushLogs, 100);
    }

    // Intercept console methods
    ['log', 'info', 'error', 'warn', 'table'].forEach(method => {
        console[method] = function(...args) {
            // Call original method
            originalConsole[method].apply(console, args);

            // Capture log data
            try {
                logQueue.push({
                    type: method,
                    timestamp: new Date().toISOString(),
                    data: args.map(arg => {
                        try {
                            return typeof arg === 'object' ? JSON.parse(safeStringify(arg)) : arg;
                        } catch (e) {
                            return String(arg);
                        }
                    }),
                    url: window.location.href,
                    userAgent: navigator.userAgent
                });

                scheduleFlush();
            } catch (e) {
                // Fail silently
            }
        };
    });

    // Global error handlers for uncaught errors
    const originalOnError = window.onerror;
    window.onerror = function boostErrorHandler(errorMsg, url, lineNumber, colNumber, error) {
        try {
            logQueue.push({
                type: 'uncaught_error',
                timestamp: new Date().toISOString(),
                data: [{
                    message: errorMsg,
                    filename: url,
                    lineno: lineNumber,
                    colno: colNumber,
                    error: error ? {
                        name: error.name,
                        message: error.message,
                        stack: error.stack
                    } : null
                }],
                url: window.location.href,
                userAgent: navigator.userAgent
            });

            scheduleFlush();
        } catch (e) {
            // Fail silently
        }

        // Call original handler if it exists
        if (originalOnError && typeof originalOnError === 'function') {
            return originalOnError(errorMsg, url, lineNumber, colNumber, error);
        }

        // Let the error continue to propagate
        return false;
    }
    window.addEventListener('error', (event) => {
        try {
            logQueue.push({
                type: 'window_error',
                timestamp: new Date().toISOString(),
                data: [{
                    message: event.message,
                    filename: event.filename,
                    lineno: event.lineno,
                    colno: event.colno,
                    error: event.error ? {
                        name: event.error.name,
                        message: event.error.message,
                        stack: event.error.stack
                    } : null
                }],
                url: window.location.href,
                userAgent: navigator.userAgent
            });

            scheduleFlush();
        } catch (e) {
            // Fail silently
        }

        // Let the error continue to propagate
        return false;
    });
    window.addEventListener('unhandledrejection', (event) => {
        try {
            logQueue.push({
                type: 'error',
                timestamp: new Date().toISOString(),
                data: [{
                    message: 'Unhandled Promise Rejection',
                    reason: event.reason instanceof Error ? {
                        name: event.reason.name,
                        message: event.reason.message,
                        stack: event.reason.stack
                    } : event.reason
                }],
                url: window.location.href,
                userAgent: navigator.userAgent
            });

            scheduleFlush();
        } catch (e) {
            // Fail silently
        }

        // Let the rejection continue to propagate
        return false;
    });

    // Flush on page unload
    window.addEventListener('beforeunload', () => {
        if (logQueue.length > 0) {
            navigator.sendBeacon(ENDPOINT, JSON.stringify({ logs: logQueue }));
        }
    });
})();
</script>
<link rel='stylesheet' type='text/css' property='stylesheet' href='/_debugbar/assets/stylesheets?v=1769180602' data-turbolinks-eval='false' data-turbo-eval='false'><script src='/_debugbar/assets/javascript?v=1769180602' data-turbolinks-eval='false' data-turbo-eval='false'></script><script data-turbo-eval='false'>jQuery.noConflict(true);</script>
<script> Sfdump = window.Sfdump || (function (doc) { doc.documentElement.classList.add('sf-js-enabled'); var rxEsc = /([.*+?^${}()|\[\]\/\\])/g, idRx = /\bsf-dump-\d+-ref[012]\w+\b/, keyHint = 0 <= navigator.platform.toUpperCase().indexOf('MAC') ? 'Cmd' : 'Ctrl', addEventListener = function (e, n, cb) { e.addEventListener(n, cb, false); }; if (!doc.addEventListener) { addEventListener = function (element, eventName, callback) { element.attachEvent('on' + eventName, function (e) { e.preventDefault = function () {e.returnValue = false;}; e.target = e.srcElement; callback(e); }); }; } function toggle(a, recursive) { var s = a.nextSibling || {}, oldClass = s.className, arrow, newClass; if (/\bsf-dump-compact\b/.test(oldClass)) { arrow = '▼'; newClass = 'sf-dump-expanded'; } else if (/\bsf-dump-expanded\b/.test(oldClass)) { arrow = '▶'; newClass = 'sf-dump-compact'; } else { return false; } if (doc.createEvent && s.dispatchEvent) { var event = doc.createEvent('Event'); event.initEvent('sf-dump-expanded' === newClass ? 'sfbeforedumpexpand' : 'sfbeforedumpcollapse', true, false); s.dispatchEvent(event); } a.lastChild.innerHTML = arrow; s.className = s.className.replace(/\bsf-dump-(compact|expanded)\b/, newClass); if (recursive) { try { a = s.querySelectorAll('.'+oldClass); for (s = 0; s < a.length; ++s) { if (-1 == a[s].className.indexOf(newClass)) { a[s].className = newClass; a[s].previousSibling.lastChild.innerHTML = arrow; } } } catch (e) { } } return true; }; function collapse(a, recursive) { var s = a.nextSibling || {}, oldClass = s.className; if (/\bsf-dump-expanded\b/.test(oldClass)) { toggle(a, recursive); return true; } return false; }; function expand(a, recursive) { var s = a.nextSibling || {}, oldClass = s.className; if (/\bsf-dump-compact\b/.test(oldClass)) { toggle(a, recursive); return true; } return false; }; function collapseAll(root) { var a = root.querySelector('a.sf-dump-toggle'); if (a) { collapse(a, true); expand(a); return true; } return false; } function reveal(node) { var previous, parents = []; while ((node = node.parentNode || {}) && (previous = node.previousSibling) && 'A' === previous.tagName) { parents.push(previous); } if (0 !== parents.length) { parents.forEach(function (parent) { expand(parent); }); return true; } return false; } function highlight(root, activeNode, nodes) { resetHighlightedNodes(root); Array.from(nodes||[]).forEach(function (node) { if (!/\bsf-dump-highlight\b/.test(node.className)) { node.className = node.className + ' sf-dump-highlight'; } }); if (!/\bsf-dump-highlight-active\b/.test(activeNode.className)) { activeNode.className = activeNode.className + ' sf-dump-highlight-active'; } } function resetHighlightedNodes(root) { Array.from(root.querySelectorAll('.sf-dump-str, .sf-dump-key, .sf-dump-public, .sf-dump-protected, .sf-dump-private')).forEach(function (strNode) { strNode.className = strNode.className.replace(/\bsf-dump-highlight\b/, ''); strNode.className = strNode.className.replace(/\bsf-dump-highlight-active\b/, ''); }); } return function (root, x) { root = doc.getElementById(root); var indentRx = new RegExp('^('+(root.getAttribute('data-indent-pad') || ' ').replace(rxEsc, '\\$1')+')+', 'm'), options = {"maxDepth":1,"maxStringLength":160,"fileLinkFormat":false}, elt = root.getElementsByTagName('A'), len = elt.length, i = 0, s, h, t = []; while (i < len) t.push(elt[i++]); for (i in x) { options[i] = x[i]; } function a(e, f) { addEventListener(root, e, function (e, n) { if ('A' == e.target.tagName) { f(e.target, e); } else if ('A' == e.target.parentNode.tagName) { f(e.target.parentNode, e); } else { n = /\bsf-dump-ellipsis\b/.test(e.target.className) ? e.target.parentNode : e.target; if ((n = n.nextElementSibling) && 'A' == n.tagName) { if (!/\bsf-dump-toggle\b/.test(n.className)) { n = n.nextElementSibling || n; } f(n, e, true); } } }); }; function isCtrlKey(e) { return e.ctrlKey || e.metaKey; } function xpathString(str) { var parts = str.match(/[^'"]+|['"]/g).map(function (part) { if ("'" == part) { return '"\'"'; } if ('"' == part) { return "'\"'"; } return "'" + part + "'"; }); return "concat(" + parts.join(",") + ", '')"; } function xpathHasClass(className) { return "contains(concat(' ', normalize-space(@class), ' '), ' " + className +" ')"; } a('mouseover', function (a, e, c) { if (c) { e.target.style.cursor = "pointer"; } }); a('click', function (a, e, c) { if (/\bsf-dump-toggle\b/.test(a.className)) { e.preventDefault(); if (!toggle(a, isCtrlKey(e))) { var r = doc.getElementById(a.getAttribute('href').slice(1)), s = r.previousSibling, f = r.parentNode, t = a.parentNode; t.replaceChild(r, a); f.replaceChild(a, s); t.insertBefore(s, r); f = f.firstChild.nodeValue.match(indentRx); t = t.firstChild.nodeValue.match(indentRx); if (f && t && f[0] !== t[0]) { r.innerHTML = r.innerHTML.replace(new RegExp('^'+f[0].replace(rxEsc, '\\$1'), 'mg'), t[0]); } if (/\bsf-dump-compact\b/.test(r.className)) { toggle(s, isCtrlKey(e)); } } if (c) { } else if (doc.getSelection) { try { doc.getSelection().removeAllRanges(); } catch (e) { doc.getSelection().empty(); } } else { doc.selection.empty(); } } else if (/\bsf-dump-str-toggle\b/.test(a.className)) { e.preventDefault(); e = a.parentNode.parentNode; e.className = e.className.replace(/\bsf-dump-str-(expand|collapse)\b/, a.parentNode.className); } }); elt = root.getElementsByTagName('SAMP'); len = elt.length; i = 0; while (i < len) t.push(elt[i++]); len = t.length; for (i = 0; i < len; ++i) { elt = t[i]; if ('SAMP' == elt.tagName) { a = elt.previousSibling || {}; if ('A' != a.tagName) { a = doc.createElement('A'); a.className = 'sf-dump-ref'; elt.parentNode.insertBefore(a, elt); } else { a.innerHTML += ' '; } a.title = (a.title ? a.title+'\n[' : '[')+keyHint+'+click] Expand all children'; a.innerHTML += elt.className == 'sf-dump-compact' ? '<span>▶</span>' : '<span>▼</span>'; a.className += ' sf-dump-toggle'; x = 1; if ('sf-dump' != elt.parentNode.className) { x += elt.parentNode.getAttribute('data-depth')/1; } } else if (/\bsf-dump-ref\b/.test(elt.className) && (a = elt.getAttribute('href'))) { a = a.slice(1); elt.className += ' sf-dump-hover'; elt.className += ' '+a; if (/[\[{]$/.test(elt.previousSibling.nodeValue)) { a = a != elt.nextSibling.id && doc.getElementById(a); try { s = a.nextSibling; elt.appendChild(a); s.parentNode.insertBefore(a, s); if (/^[@#]/.test(elt.innerHTML)) { elt.innerHTML += ' <span>▶</span>'; } else { elt.innerHTML = '<span>▶</span>'; elt.className = 'sf-dump-ref'; } elt.className += ' sf-dump-toggle'; } catch (e) { if ('&' == elt.innerHTML.charAt(0)) { elt.innerHTML = '…'; elt.className = 'sf-dump-ref'; } } } } } if (doc.evaluate && Array.from && root.children.length > 1) { root.setAttribute('tabindex', 0); SearchState = function () { this.nodes = []; this.idx = 0; }; SearchState.prototype = { next: function () { if (this.isEmpty()) { return this.current(); } this.idx = this.idx < (this.nodes.length - 1) ? this.idx + 1 : 0; return this.current(); }, previous: function () { if (this.isEmpty()) { return this.current(); } this.idx = this.idx > 0 ? this.idx - 1 : (this.nodes.length - 1); return this.current(); }, isEmpty: function () { return 0 === this.count(); }, current: function () { if (this.isEmpty()) { return null; } return this.nodes[this.idx]; }, reset: function () { this.nodes = []; this.idx = 0; }, count: function () { return this.nodes.length; }, }; function showCurrent(state) { var currentNode = state.current(), currentRect, searchRect; if (currentNode) { reveal(currentNode); highlight(root, currentNode, state.nodes); if ('scrollIntoView' in currentNode) { currentNode.scrollIntoView(true); currentRect = currentNode.getBoundingClientRect(); searchRect = search.getBoundingClientRect(); if (currentRect.top < (searchRect.top + searchRect.height)) { window.scrollBy(0, -(searchRect.top + searchRect.height + 5)); } } } counter.textContent = (state.isEmpty() ? 0 : state.idx + 1) + ' of ' + state.count(); } var search = doc.createElement('div'); search.className = 'sf-dump-search-wrapper sf-dump-search-hidden'; search.innerHTML = ' <input type="text" class="sf-dump-search-input"> <span class="sf-dump-search-count">0 of 0<\/span> <button type="button" class="sf-dump-search-input-previous" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 1331l-166 165q-19 19-45 19t-45-19L896 965l-531 531q-19 19-45 19t-45-19l-166-165q-19-19-19-45.5t19-45.5l742-741q19-19 45-19t45 19l742 741q19 19 19 45.5t-19 45.5z"\/><\/svg> <\/button> <button type="button" class="sf-dump-search-input-next" tabindex="-1"> <svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg"><path d="M1683 808l-742 741q-19 19-45 19t-45-19L109 808q-19-19-19-45.5t19-45.5l166-165q19-19 45-19t45 19l531 531 531-531q19-19 45-19t45 19l166 165q19 19 19 45.5t-19 45.5z"\/><\/svg> <\/button> '; root.insertBefore(search, root.firstChild); var state = new SearchState(); var searchInput = search.querySelector('.sf-dump-search-input'); var counter = search.querySelector('.sf-dump-search-count'); var searchInputTimer = 0; var previousSearchQuery = ''; addEventListener(searchInput, 'keyup', function (e) { var searchQuery = e.target.value; /* Don't perform anything if the pressed key didn't change the query */ if (searchQuery === previousSearchQuery) { return; } previousSearchQuery = searchQuery; clearTimeout(searchInputTimer); searchInputTimer = setTimeout(function () { state.reset(); collapseAll(root); resetHighlightedNodes(root); if ('' === searchQuery) { counter.textContent = '0 of 0'; return; } var classMatches = [ "sf-dump-str", "sf-dump-key", "sf-dump-public", "sf-dump-protected", "sf-dump-private", ].map(xpathHasClass).join(' or '); var xpathResult = doc.evaluate('.//span[' + classMatches + '][contains(translate(child::text(), ' + xpathString(searchQuery.toUpperCase()) + ', ' + xpathString(searchQuery.toLowerCase()) + '), ' + xpathString(searchQuery.toLowerCase()) + ')]', root, null, XPathResult.ORDERED_NODE_ITERATOR_TYPE, null); while (node = xpathResult.iterateNext()) state.nodes.push(node); showCurrent(state); }, 400); }); Array.from(search.querySelectorAll('.sf-dump-search-input-next, .sf-dump-search-input-previous')).forEach(function (btn) { addEventListener(btn, 'click', function (e) { e.preventDefault(); -1 !== e.target.className.indexOf('next') ? state.next() : state.previous(); searchInput.focus(); collapseAll(root); showCurrent(state); }) }); addEventListener(root, 'keydown', function (e) { var isSearchActive = !/\bsf-dump-search-hidden\b/.test(search.className); if ((114 === e.keyCode && !isSearchActive) || (isCtrlKey(e) && 70 === e.keyCode)) { /* F3 or CMD/CTRL + F */ if (70 === e.keyCode && document.activeElement === searchInput) { /* * If CMD/CTRL + F is hit while having focus on search input, * the user probably meant to trigger browser search instead. * Let the browser execute its behavior: */ return; } e.preventDefault(); search.className = search.className.replace(/\bsf-dump-search-hidden\b/, ''); searchInput.focus(); } else if (isSearchActive) { if (27 === e.keyCode) { /* ESC key */ search.className += ' sf-dump-search-hidden'; e.preventDefault(); resetHighlightedNodes(root); searchInput.value = ''; } else if ( (isCtrlKey(e) && 71 === e.keyCode) /* CMD/CTRL + G */ || 13 === e.keyCode /* Enter */ || 114 === e.keyCode /* F3 */ ) { e.preventDefault(); e.shiftKey ? state.previous() : state.next(); collapseAll(root); showCurrent(state); } } }); } if (0 >= options.maxStringLength) { return; } try { elt = root.querySelectorAll('.sf-dump-str'); len = elt.length; i = 0; t = []; while (i < len) t.push(elt[i++]); len = t.length; for (i = 0; i < len; ++i) { elt = t[i]; s = elt.innerText || elt.textContent; x = s.length - options.maxStringLength; if (0 < x) { h = elt.innerHTML; elt[elt.innerText ? 'innerText' : 'textContent'] = s.substring(0, options.maxStringLength); elt.className += ' sf-dump-str-collapse'; elt.innerHTML = '<span class=sf-dump-str-collapse>'+h+'<a class="sf-dump-ref sf-dump-str-toggle" title="Collapse"> ◀</a></span>'+ '<span class=sf-dump-str-expand>'+elt.innerHTML+'<a class="sf-dump-ref sf-dump-str-toggle" title="'+x+' remaining characters"> ▶</a></span>'; } } } catch (e) { } }; })(document); </script><style> .sf-js-enabled .phpdebugbar pre.sf-dump .sf-dump-compact, .sf-js-enabled .sf-dump-str-collapse .sf-dump-str-collapse, .sf-js-enabled .sf-dump-str-expand .sf-dump-str-expand { display: none; } .sf-dump-hover:hover { background-color: #B729D9; color: #FFF !important; border-radius: 2px; } .phpdebugbar pre.sf-dump { display: block; white-space: pre; padding: 5px; overflow: initial !important; } .phpdebugbar pre.sf-dump:after { content: ""; visibility: hidden; display: block; height: 0; clear: both; } .phpdebugbar pre.sf-dump .sf-dump-ellipsization { display: inline-flex; } .phpdebugbar pre.sf-dump a { text-decoration: none; cursor: pointer; border: 0; outline: none; color: inherit; } .phpdebugbar pre.sf-dump img { max-width: 50em; max-height: 50em; margin: .5em 0 0 0; padding: 0; background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABAAAAAQCAAAAAA6mKC9AAAAHUlEQVQY02O8zAABilCaiQEN0EeA8QuUcX9g3QEAAjcC5piyhyEAAAAASUVORK5CYII=) #D3D3D3; } .phpdebugbar pre.sf-dump .sf-dump-ellipsis { text-overflow: ellipsis; white-space: nowrap; overflow: hidden; } .phpdebugbar pre.sf-dump .sf-dump-ellipsis-tail { flex-shrink: 0; } .phpdebugbar pre.sf-dump code { display:inline; padding:0; background:none; } .sf-dump-public.sf-dump-highlight, .sf-dump-protected.sf-dump-highlight, .sf-dump-private.sf-dump-highlight, .sf-dump-str.sf-dump-highlight, .sf-dump-key.sf-dump-highlight { background: rgba(111, 172, 204, 0.3); border: 1px solid #7DA0B1; border-radius: 3px; } .sf-dump-public.sf-dump-highlight-active, .sf-dump-protected.sf-dump-highlight-active, .sf-dump-private.sf-dump-highlight-active, .sf-dump-str.sf-dump-highlight-active, .sf-dump-key.sf-dump-highlight-active { background: rgba(253, 175, 0, 0.4); border: 1px solid #ffa500; border-radius: 3px; } .phpdebugbar pre.sf-dump .sf-dump-search-hidden { display: none !important; } .phpdebugbar pre.sf-dump .sf-dump-search-wrapper { font-size: 0; white-space: nowrap; margin-bottom: 5px; display: flex; position: -webkit-sticky; position: sticky; top: 5px; } .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > * { vertical-align: top; box-sizing: border-box; height: 21px; font-weight: normal; border-radius: 0; background: #FFF; color: #757575; border: 1px solid #BBB; } .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > input.sf-dump-search-input { padding: 3px; height: 21px; font-size: 12px; border-right: none; border-top-left-radius: 3px; border-bottom-left-radius: 3px; color: #000; min-width: 15px; width: 100%; } .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > .sf-dump-search-input-next, .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > .sf-dump-search-input-previous { background: #F2F2F2; outline: none; border-left: none; font-size: 0; line-height: 0; } .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > .sf-dump-search-input-next { border-top-right-radius: 3px; border-bottom-right-radius: 3px; } .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > .sf-dump-search-input-next > svg, .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > .sf-dump-search-input-previous > svg { pointer-events: none; width: 12px; height: 12px; } .phpdebugbar pre.sf-dump .sf-dump-search-wrapper > .sf-dump-search-count { display: inline-block; padding: 0 5px; margin: 0; border-left: none; line-height: 21px; font-size: 12px; }.phpdebugbar pre.sf-dump, .phpdebugbar pre.sf-dump .sf-dump-default{word-wrap: break-word; white-space: pre-wrap; word-break: normal}.phpdebugbar pre.sf-dump .sf-dump-num{font-weight:bold; color:#1299DA}.phpdebugbar pre.sf-dump .sf-dump-const{font-weight:bold}.phpdebugbar pre.sf-dump .sf-dump-str{font-weight:bold; color:#3A9B26}.phpdebugbar pre.sf-dump .sf-dump-note{color:#1299DA}.phpdebugbar pre.sf-dump .sf-dump-ref{color:#7B7B7B}.phpdebugbar pre.sf-dump .sf-dump-public{color:#000000}.phpdebugbar pre.sf-dump .sf-dump-protected{color:#000000}.phpdebugbar pre.sf-dump .sf-dump-private{color:#000000}.phpdebugbar pre.sf-dump .sf-dump-meta{color:#B729D9}.phpdebugbar pre.sf-dump .sf-dump-key{color:#3A9B26}.phpdebugbar pre.sf-dump .sf-dump-index{color:#1299DA}.phpdebugbar pre.sf-dump .sf-dump-ellipsis{color:#A0A000}.phpdebugbar pre.sf-dump .sf-dump-virtual{font-style:italic}.phpdebugbar pre.sf-dump .sf-dump-ns{user-select:none;}.phpdebugbar pre.sf-dump .sf-dump-ellipsis-note{color:#1299DA}.phpdebugbar[data-theme='dark'] pre.sf-dump, pre.sf-dump .sf-dump-default{background-color:#18171B; color:#FF8400; line-height:1.2em; font:12px Menlo, Monaco, Consolas, monospace; word-wrap: break-word; white-space: pre-wrap; position:relative; z-index:99999; word-break: break-all}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-num{font-weight:bold; color:#1299DA}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-const{font-weight:bold}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-virtual{font-style:italic}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-str{font-weight:bold; color:#56DB3A}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-note{color:#1299DA}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-ref{color:#A0A0A0}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-public{color:#FFFFFF}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-protected{color:#FFFFFF}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-private{color:#FFFFFF}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-meta{color:#B729D9}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-key{color:#56DB3A}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-index{color:#1299DA}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-ellipsis{color:#FF8400}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-ns{user-select:none;}.phpdebugbar[data-theme='dark'] pre.sf-dump .sf-dump-ellipsis-note{color:#1299DA}</style>
<!-- Livewire Styles --><style >[wire\:loading][wire\:loading], [wire\:loading\.delay][wire\:loading\.delay], [wire\:loading\.list-item][wire\:loading\.list-item], [wire\:loading\.inline-block][wire\:loading\.inline-block], [wire\:loading\.inline][wire\:loading\.inline], [wire\:loading\.block][wire\:loading\.block], [wire\:loading\.flex][wire\:loading\.flex], [wire\:loading\.table][wire\:loading\.table], [wire\:loading\.grid][wire\:loading\.grid], [wire\:loading\.inline-flex][wire\:loading\.inline-flex] {display: none;}[wire\:loading\.delay\.none][wire\:loading\.delay\.none], [wire\:loading\.delay\.shortest][wire\:loading\.delay\.shortest], [wire\:loading\.delay\.shorter][wire\:loading\.delay\.shorter], [wire\:loading\.delay\.short][wire\:loading\.delay\.short], [wire\:loading\.delay\.default][wire\:loading\.delay\.default], [wire\:loading\.delay\.long][wire\:loading\.delay\.long], [wire\:loading\.delay\.longer][wire\:loading\.delay\.longer], [wire\:loading\.delay\.longest][wire\:loading\.delay\.longest] {display: none;}[wire\:offline][wire\:offline] {display: none;}[wire\:dirty]:not(textarea):not(input):not(select) {display: none;}:root {--livewire-progress-bar-color: #2299dd;}[x-cloak] {display: none !important;}[wire\:cloak] {display: none !important;}dialog#livewire-error::backdrop {background-color: rgba(0, 0, 0, .6);}</style>
</head>
    <body class="antialiased font-sans bg-white text-gray-900">
        <header
    x-data="{
        scrolled: false,
        mobileOpen: false,
        init() {
            this.scrolled = window.scrollY > 50;
        }
    }"
    @scroll.window="scrolled = (window.scrollY > 50)"
    :class="scrolled
        ? 'bg-white shadow-xl border-b border-gray-200 text-gray-900 py-2'
        : 'bg-[#0f2b46]/95 backdrop-blur-md text-white py-4'"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
>
    <div class="container mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-16 md:h-20" :class="scrolled ? 'h-16' : 'h-20'">

            
            <a href="http://127.0.0.1:8000/it" class="flex flex-col leading-tight shrink-0 group">
                <span class="font-bold text-lg md:text-xl transition-colors" :class="scrolled ? 'text-gray-900' : 'text-white'">Marco Sottana</span>
                                    <span class="text-xs md:text-sm font-normal transition-colors" :class="scrolled ? 'text-gray-600' : 'text-white/80'">Consulenza Sicurezza</span>
                            </a>

            
            <nav class="hidden lg:flex items-center space-x-1 xl:space-x-2" aria-label="Main navigation">
                                                        <a
                        href="/it"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        Home
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                                                        <a
                        href="/it/about"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        Chi Siamo
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                                                        <a
                        href="/it/services"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        Servizi
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                                                        <a
                        href="/it/blog"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        Blog
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                                                        <a
                        href="/it/faqs"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        FAQ
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                                                        <a
                        href="/it/contacts"
                        class="relative px-3 py-2 text-sm font-medium transition-colors hover:opacity-80"
                        :class="scrolled ? 'text-gray-700 hover:text-gray-900' : 'text-white/90 hover:text-white'"
                                            >
                        Contatti
                        <span class="absolute bottom-0 left-3 right-3 h-0.5 rounded-full transition-all duration-200"
                              :class="scrolled ? 'bg-[#1E5A96]' : 'bg-white'"
                              class="opacity-0"
                        ></span>
                    </a>
                            </nav>

            
            <div class="hidden lg:flex items-center space-x-4">

                
                <div class="relative" x-data="{ langOpen: false }">
                    <button
                        @click="langOpen = !langOpen"
                        @click.away="langOpen = false"
                        class="flex items-center space-x-1.5 transition-colors focus:outline-none"
                        :class="scrolled ? 'text-gray-600 hover:text-gray-900' : 'text-white/80 hover:text-white'"
                        aria-label="Change language"
                    >
                        <span class="text-sm font-medium uppercase">it</span>
                        <svg class="w-3.5 h-3.5 transition-transform" :class="langOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div
                        x-show="langOpen"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-36 bg-white rounded-lg shadow-xl py-1 border border-gray-100 overflow-hidden"
                        style="display: none;"
                    >
                                                    <a
                                href="http://127.0.0.1:8000/de/termini"
                                class="flex items-center px-4 py-2 text-sm transition-colors text-gray-700 hover:bg-gray-50"
                                hreflang="de"
                            >
                                <span class="uppercase text-xs font-bold mr-3 w-5 text-center">de</span>
                                Deutsch
                            </a>
                                                    <a
                                href="http://127.0.0.1:8000/en/termini"
                                class="flex items-center px-4 py-2 text-sm transition-colors text-gray-700 hover:bg-gray-50"
                                hreflang="en"
                            >
                                <span class="uppercase text-xs font-bold mr-3 w-5 text-center">en</span>
                                English
                            </a>
                                                    <a
                                href="http://127.0.0.1:8000/es/termini"
                                class="flex items-center px-4 py-2 text-sm transition-colors text-gray-700 hover:bg-gray-50"
                                hreflang="es"
                            >
                                <span class="uppercase text-xs font-bold mr-3 w-5 text-center">es</span>
                                español
                            </a>
                                                    <a
                                href="http://127.0.0.1:8000/it/termini"
                                class="flex items-center px-4 py-2 text-sm transition-colors bg-blue-50 text-[#1E5A96] font-semibold"
                                hreflang="it"
                            >
                                <span class="uppercase text-xs font-bold mr-3 w-5 text-center">it</span>
                                italiano
                            </a>
                                            </div>
                </div>

                
                
                
                <a
                    href="/it/contatti"
                    class="inline-flex items-center px-5 py-2.5 text-sm font-semibold border rounded-lg transition-all duration-200 focus:outline-none focus:ring-2"
                    :class="scrolled 
                        ? 'text-gray-900 bg-white border-gray-300 hover:bg-gray-50 hover:border-gray-400 focus:ring-gray-300/40' 
                        : 'text-white border-white/70 hover:bg-white hover:text-[#1E5A96] focus:ring-white/40'"
                >
                    
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    Richiedi Consulenza
                </a>
            </div>

            
            <div class="flex items-center lg:hidden space-x-3">
                
                <div class="relative" x-data="{ mLang: false }">
                    <button @click="mLang = !mLang" @click.away="mLang = false" class="text-white/80 hover:text-white text-sm font-bold uppercase focus:outline-none">
                        it
                    </button>
                    <div x-show="mLang" x-transition class="absolute right-0 mt-2 w-28 bg-white rounded-lg shadow-xl py-1 border border-gray-100 overflow-hidden z-50" style="display: none;">
                                                    <a href="http://127.0.0.1:8000/de/termini" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" hreflang="de">
                                DE - Deutsch
                            </a>
                                                    <a href="http://127.0.0.1:8000/en/termini" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" hreflang="en">
                                EN - English
                            </a>
                                                    <a href="http://127.0.0.1:8000/es/termini" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" hreflang="es">
                                ES - español
                            </a>
                                                    <a href="http://127.0.0.1:8000/it/termini" class="block px-3 py-2 text-sm bg-blue-50 text-[#1E5A96] font-bold" hreflang="it">
                                IT - italiano
                            </a>
                                            </div>
                </div>

                
                <button
                    @click="mobileOpen = !mobileOpen"
                    class="p-2 rounded-md transition-colors focus:outline-none focus:ring-2"
                    :class="scrolled ? 'text-gray-700 hover:bg-gray-100 focus:ring-gray-300/30' : 'text-white hover:bg-white/10 focus:ring-white/30'"
                    aria-label="Toggle menu"
                    :aria-expanded="mobileOpen.toString()"
                >
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    
    <div
        x-show="mobileOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="lg:hidden"
                    :class="scrolled ? 'bg-white border-t border-gray-200' : 'bg-[#0f2b46]/98 backdrop-blur-xl border-t border-white/10'"
        style="display: none;"
    >
        <div class="container mx-auto px-4 py-4 space-y-1">
                                            <a
                    href="/it"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    Home
                </a>
                                            <a
                    href="/it/about"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    Chi Siamo
                </a>
                                            <a
                    href="/it/services"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    Servizi
                </a>
                                            <a
                    href="/it/blog"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    Blog
                </a>
                                            <a
                    href="/it/faqs"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    FAQ
                </a>
                                            <a
                    href="/it/contacts"
                    class="block px-4 py-3 rounded-lg text-base font-medium transition-colors"
                    :class="scrolled 
                        ? ($isActive ? 'text-gray-900 bg-gray-100' : 'text-gray-700 hover:text-gray-900 hover:bg-gray-50') 
                        : ($isActive ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/5')"
                >
                    Contatti
                </a>
            
            
            <div class="pt-3 mt-2">
                <a
                    href="/it/contatti"
                    class="flex items-center justify-center w-full px-5 py-3 text-base font-semibold text-white border border-white/70 rounded-lg hover:bg-white hover:text-[#1E5A96] transition-all"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    Richiedi Consulenza
                </a>
            </div>
        </div>
    </div>
</header>

    <div wire:key="lw-1903352557-2" wire:snapshot="{&quot;data&quot;:{&quot;slug&quot;:&quot;termini&quot;},&quot;memo&quot;:{&quot;id&quot;:&quot;8ik8HJUiOmAin5vAGBGZ&quot;,&quot;name&quot;:&quot;volt-anonymous-fragment-eyJuYW1lIjoicGFnZXMudmlldyIsInBhdGgiOiJUaGVtZXNcL1R3b1wvcmVzb3VyY2VzXC92aWV3c1wvcGFnZXNcL3BhZ2VzXC9bc2x1Z10uYmxhZGUucGhwIn0=&quot;,&quot;path&quot;:&quot;it\/pages\/termini&quot;,&quot;method&quot;:&quot;GET&quot;,&quot;release&quot;:&quot;a-a-a&quot;,&quot;attributes&quot;:{&quot;lang&quot;:&quot;it&quot;,&quot;_theme&quot;:{},&quot;isMobile&quot;:false,&quot;isTablet&quot;:false,&quot;isDesktop&quot;:false},&quot;children&quot;:[],&quot;scripts&quot;:[],&quot;assets&quot;:[],&quot;errors&quot;:[],&quot;locale&quot;:&quot;it&quot;,&quot;islands&quot;:[]},&quot;checksum&quot;:&quot;33ba1309ad144dafb773ab3600f14f61654f527392c9ae12d48be727262fbab1&quot;}" wire:effects="{&quot;partials&quot;:[]}" wire:id="8ik8HJUiOmAin5vAGBGZ" wire:name="volt-anonymous-fragment-eyJuYW1lIjoicGFnZXMudmlldyIsInBhdGgiOiJUaGVtZXNcL1R3b1wvcmVzb3VyY2VzXC92aWV3c1wvcGFnZXNcL3BhZ2VzXC9bc2x1Z10uYmxhZGUucGhwIn0=">
        <div>
    <!--[if BLOCK]><![endif]-->        <!--[if BLOCK]><![endif]-->            <section class="relative h-screen flex items-center justify-center overflow-hidden">
    
    <div class="absolute inset-0 z-0 bg-gradient-to-br from-brand-blue via-brand-blue/90 to-black">
        <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.05)_1px,transparent_1px)] [background-size:24px_24px] opacity-30"></div>
        <!--[if BLOCK]><![endif]--><!--[if ENDBLOCK]><![endif]-->    </div>

    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl">
            <!--[if BLOCK]><![endif]-->                <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold text-white mb-6 leading-tight">Termini e Condizioni</h1>
            <!--[if ENDBLOCK]><![endif]-->
            <!--[if BLOCK]><![endif]-->                <p class="text-xl md:text-2xl text-gray-200 mb-8 leading-relaxed max-w-2xl">Termini generali di utilizzo del sito web e dei servizi offerti</p>
            <!--[if ENDBLOCK]><![endif]-->
            
            <div class="flex flex-col sm:flex-row gap-4">
                <!--[if BLOCK]><![endif]-->                    <a href="/it/contatti"
                       class="inline-flex items-center justify-center font-semibold rounded-lg bg-brand-green hover:bg-brand-green/90 text-white text-lg px-8 py-4 group shadow-xl transition-all hover:-translate-y-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                        Contattaci
                    </a>
                <!--[if ENDBLOCK]><![endif]-->
                <!--[if BLOCK]><![endif]--><!--[if ENDBLOCK]><![endif]-->            </div>

            
            <!--[if BLOCK]><![endif]--><!--[if ENDBLOCK]><![endif]-->        </div>
    </div>

    
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-gray-50 to-transparent z-10"></div>
</section>
        <!--[if ENDBLOCK]><![endif]-->            <!--[if BLOCK]><![endif]-->            <div class="bg-white py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto prose prose-lg text-gray-700">
        <h2>1. Accettazione dei Termini</h2><p>Utilizzando questo sito web, accetti i presenti termini e condizioni. Se non sei d'accordo, ti preghiamo di non utilizzare questo sito.</p><h2>2. Servizi Offerti</h2><p>Marco Sottana offre servizi di consulenza specializzata in sicurezza e igiene per studi dentistici e cliniche veterinarie. I servizi includono:</p><ul><li>Consulenza in radioprotezione e sicurezza radiologica</li><li>Controllo elettromedicali</li><li>Gestione documentale e conformità normativa</li><li>Formazione del personale</li></ul><h2>3. Obblighi dell'Utente</h2><p>L'utente si impegna a:</p><ul><li>Fornire informazioni accurate e veritiere</li><li>Utilizzare i servizi in conformità con le normative vigenti</li><li>Rispettare la proprietà intellettuale del contenuto</li><li>Non utilizzare il sito per attività illegali</li></ul><h2>4. Proprietà Intellettuale</h2><p>Tutto il contenuto del sito (testi, immagini, loghi) è di proprietà di Marco Sottana ed è protetto dalle leggi sul copyright.</p><h2>5. Limitazione di Responsabilità</h2><p>Marcò Sottana non è responsabile per danni diretti o indiretti derivanti dall'utilizzo del sito web o dei servizi offerti.</p><h2>6. Modifiche ai Termini</h2><p>Ci riserviamo il diritto di modificare i presenti termini in qualsiasi momento. L'utilizzo continuato del sito dopo le modifiche costituisce accettazione dei nuovi termini.</p><h2>7. Legge Applicabile</h2><p>I presenti termini sono regolati dalla legge italiana e dalle normative europee in materia di commercio elettronico e protezione dei dati personali.</p><h2>8. Contatti</h2><p>Per domande relative ai termini e condizioni, contattaci:</p><p><strong>Email:</strong> sottanamarco@pec.it</p>
    </div>
</div>        <!--[if ENDBLOCK]><![endif]-->    <!--[if ENDBLOCK]><![endif]--></div>    </div>
   
    <footer class="text-white relative overflow-hidden" style="background: linear-gradient(135deg, #1E5A96 0%, #164575 50%, #0d2d4d 100%);">
    <div class="container mx-auto px-6 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-16">
            
            
            <div class="space-y-4">
                <h2 class="text-2xl font-bold text-white">Marco Sottana</h2>
                <p class="text-blue-200 font-semibold uppercase text-xs tracking-widest">Consulenza Sicurezza</p>
                <p class="text-blue-100/90 text-sm leading-relaxed">Specialisti in radioprotezione e sicurezza per studi dentistici e cliniche veterinarie. Partner di fiducia per la conformità normativa.</p>
                
                
                                 <div class="flex gap-3 pt-2">
                                          <a href="https://linkedin.com/in/marcosottana" target="_blank" rel="noopener" 
                        class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                                                             <a href="https://facebook.com/marcosottana" target="_blank" rel="noopener"
                        class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-blue-700 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                                                             <a href="https://instagram.com/marcosottana" target="_blank" rel="noopener"
                        class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-pink-600 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                                    </div>
                            </div>
            
            
            <div>
                <h3 class="text-lg font-bold mb-5 text-orange-400 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Normative &amp; Certificazioni
                </h3>
                <div class="space-y-4">
                                        <div class="group">
                                                    <h4 class="font-semibold text-sm text-white group-hover:text-orange-300 transition-colors">D.Lgs 101/2020</h4>
                                                        <p class="text-xs text-blue-100/80 mt-1 leading-relaxed border-l-2 border-orange-500/30 pl-3">Attuazione della direttiva 2013/59/Euratom per la sicurezza radiologica.</p>
                                                                        </div>
                                        <div class="group">
                                                    <h4 class="font-semibold text-sm text-white group-hover:text-orange-300 transition-colors">Esperti Qualificati</h4>
                                                        <p class="text-xs text-blue-100/80 mt-1 leading-relaxed border-l-2 border-orange-500/30 pl-3">Professionisti iscritti negli elenchi nominativi autorizzati.</p>
                                                                        </div>
                                        <div class="group">
                                                    <h4 class="font-semibold text-sm text-white group-hover:text-orange-300 transition-colors">IEC 62353</h4>
                                                        <p class="text-xs text-blue-100/80 mt-1 leading-relaxed border-l-2 border-orange-500/30 pl-3">Verifiche periodiche di sicurezza elettrica per apparecchi elettromedicali.</p>
                                                                        </div>
                                    </div>
            </div>
            
            
            <div>
                <h3 class="text-lg font-bold mb-5 text-white">Servizi</h3>
                <ul class="space-y-3">
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Controllo Radioprotezione</span>
                    </li>
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Verifiche Elettromedicali</span>
                    </li>
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Biosicurezza Veterinaria</span>
                    </li>
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Formazione Personale</span>
                    </li>
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Gestione Documentale</span>
                    </li>
                                        <li class="flex items-center gap-2 group">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full group-hover:scale-150 transition-transform"></span>
                        <span class="text-sm text-blue-100/90 group-hover:text-white transition-colors">Consulenza Tecnica</span>
                    </li>
                                    </ul>
            </div>
            
            
            <div>
                <h3 class="text-lg font-bold mb-5 text-white">Contatti</h3>
                <ul class="space-y-4">
                                        <li class="flex items-start gap-3">
                                                                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                                        <span class="text-sm text-gray-200">Via Vanzo 86/A, 31021 Mogliano Veneto TV</span>
                    </li>
                                        <li class="flex items-start gap-3">
                                                                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                                        <span class="text-sm text-gray-200">sottanamarco@pec.it</span>
                    </li>
                                        <li class="flex items-start gap-3">
                                                                                <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                                        <span class="text-sm text-gray-200">+39 XXX XXX XXXX</span>
                    </li>
                                    </ul>
                
                
                                <div class="mt-6 pt-4 border-t border-white/30 text-xs text-gray-200">
                    <p class="text-gray-200">P.IVA: 05532540266</p>                    <p class="text-gray-200">REA: TV - 451911</p>                </div>
                            </div>
        </div>
    </div>
    
    
    <div class="border-t border-white/20 bg-[#0F3460]">
        <div class="container mx-auto px-6 py-5">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-gray-400">
                <p>© 2026 Marco Sottana - Consulenza Sicurezza. Tutti i diritti riservati.</p>
                                <div class="flex items-center gap-6">
                                        <a href="/it/privacy" class="hover:text-white transition-colors">Privacy Policy</a>
                                        <a href="/it/terms" class="hover:text-white transition-colors">Termini e Condizioni</a>
                                    </div>
                                
                
                <button @click="window.scrollTo({top: 0, behavior: 'smooth'})" 
                        class="p-2 rounded-full bg-white/5 hover:bg-white/10 transition-colors group border border-white/10"
                        aria-label="Back to top">
                    <svg class="w-4 h-4 text-blue-100/60 group-hover:text-white group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</footer>

        <!-- Livewire Scripts -->
<script src="http://127.0.0.1:8000/vendor/livewire/livewire.js?id=51c462b0"   data-csrf="79nvjjhHEaxlKt5cRaMbrk0JEFZV8Sfxs9yhCi19" data-module-url="http://127.0.0.1:8000/livewire-1483a163" data-update-uri="http://127.0.0.1:8000/livewire-1483a163/update" data-navigate-once="true"></script>
        <script>
        window.filamentData = []    </script>

            
            <script
                src="http://127.0.0.1:8000/js/filament/actions/actions.js?v=5.2.0.0"
                
                
                
                
                
                
            ></script>
        
                
            <script
                src="http://127.0.0.1:8000/js/filament/notifications/notifications.js?v=5.2.0.0"
                
                
                
                
                
                
            ></script>
        
                
            <script
                src="http://127.0.0.1:8000/js/filament/schemas/schemas.js?v=5.2.0.0"
                
                
                
                
                
                
            ></script>
        
                
            <script
                src="http://127.0.0.1:8000/js/filament/support/support.js?v=5.2.0.0"
                
                
                
                
                
                
            ></script>
        
                
            <script
                src="http://127.0.0.1:8000/js/filament/tables/tables.js?v=5.2.0.0"
                
                
                
                
                
                
            ></script>
        
    
<style>
    :root {
            }

    </style>
        <link rel="modulepreload" as="script" href="http://127.0.0.1:8000/themes/Two/assets/app-l0sNRNKZ.js" /><script type="module" src="http://127.0.0.1:8000/themes/Two/assets/app-l0sNRNKZ.js" data-navigate-track="reload"></script>    <div
    role="dialog"
    aria-labelledby="lcc-modal-alert-label"
    aria-describedby="lcc-modal-alert-desc"
    aria-modal="true"
    class="lcc-modal lcc-modal--alert js-lcc-modal js-lcc-modal-alert"
    style="display: none"
    data-cookie-key="__cookie_consent"
    data-cookie-value-analytics="2"
    data-cookie-value-marketing="3"
    data-cookie-value-both="true"
    data-cookie-value-none="false"
    data-cookie-expiration-days="365"
    data-gtm-event="cookie_refresh"
    data-ignored-paths=""
    data-session-domain=""
    data-cookie-secure=""
>
    <div class="lcc-modal__content">
        <h2 id="lcc-modal-alert-label" class="lcc-modal__title">
            cookie-consent::texts.alert_title        </h2>
        <p id="lcc-modal-alert-desc" class="lcc-text">
            cookie-consent::texts.alert_text
        </p>
    </div>
    <div class="lcc-modal__actions">
        <button type="button" class="lcc-button js-lcc-accept">
            cookie-consent::texts.alert_accept        </button>
        <button type="button" class="lcc-button js-lcc-essentials">
            cookie-consent::texts.alert_essential_only        </button>
        <button type="button" class="lcc-button lcc-button--ghost js-lcc-settings-toggle">
            cookie-consent::texts.alert_settings        </button>
    </div>
</div>

<div
    role="dialog"
    aria-labelledby="lcc-modal-settings-label"
    aria-describedby="lcc-modal-settings-desc"
    aria-modal="true"
    class="lcc-modal lcc-modal--settings js-lcc-modal js-lcc-modal-settings"
    style="display: none"
>
    <button class="lcc-modal__close js-lcc-settings-toggle" type="button">
        <span class="lcc-u-sr-only">
            cookie-consent::texts.settings_close        </span>
        &times;
    </button>
    <div class="lcc-modal__content">
        <div class="lcc-modal__content">
            <h2 id="lcc-modal-settings-label" class="lcc-modal__title">
                cookie-consent::texts.settings_title            </h2>
            <p id="lcc-modal-settings-desc" class="lcc-text">
                cookie-consent::texts.settings_text
            </p>
            <div class="lcc-modal__section lcc-u-text-center">
                <button type="button" class="lcc-button js-lcc-accept">
                    cookie-consent::texts.settings_accept_all                </button>
            </div>
            <div class="lcc-modal__section">
                <label for="lcc-checkbox-essential" class="lcc-label">
                    <input type="checkbox" id="lcc-checkbox-essential" disabled="disabled" checked="checked" />
                    <span>cookie-consent::texts.setting_essential</span>
                </label>
                <p class="lcc-text">
                    cookie-consent::texts.setting_essential_text                </p>
            </div>
            <div class="lcc-modal__section">
                <label for="lcc-checkbox-functional" class="lcc-label">
                    <input type="checkbox" id="lcc-checkbox-functional" disabled="disabled" checked="checked" />
                    <span>cookie-consent::texts.setting_functional</span>
                </label>
                <p class="lcc-text">
                    cookie-consent::texts.setting_functional_text                </p>
            </div>
            <div class="lcc-modal__section">
                <label for="lcc-checkbox-analytics" class="lcc-label">
                    <input type="checkbox" id="lcc-checkbox-analytics" />
                    <span>cookie-consent::texts.setting_analytics</span>
                </label>
                <p class="lcc-text">
                    cookie-consent::texts.setting_analytics_text                </p>
            </div>
            <div class="lcc-modal__section">
                <label for="lcc-checkbox-marketing" class="lcc-label">
                    <input type="checkbox" id="lcc-checkbox-marketing" />
                    <span>cookie-consent::texts.setting_marketing</span>
                </label>
                <p class="lcc-text">
                    cookie-consent::texts.setting_marketing_text                </p>
            </div>
        </div>
    </div>
    <div class="lcc-modal__actions lcc-modal__actions-center">
        <button type="button" class="lcc-button js-lcc-settings-save">
            cookie-consent::texts.settings_save        </button>
    </div>
</div>

<div class="lcc-backdrop js-lcc-backdrop" style="display: none"></div>
<script type="text/javascript" src="http://127.0.0.1:8000/vendor/cookie-consent/js/cookie-consent.js"></script>
<script type="text/javascript">
var phpdebugbar = new PhpDebugBar.DebugBar({"theme":"auto","hideEmptyTabs":true});
phpdebugbar.addTab("request", new PhpDebugBar.DebugBar.Tab({"icon":"tags","order":-100,"title":"Request", "widget": new PhpDebugBar.Widgets.HtmlVariableListWidget()}));
phpdebugbar.addIndicator("php_version", new PhpDebugBar.DebugBar.Indicator({"icon":"code","tooltip":"PHP Version"}), "right");
phpdebugbar.addTab("messages", new PhpDebugBar.DebugBar.Tab({"icon":"list-alt","title":"Messages", "widget": new PhpDebugBar.Widgets.MessagesWidget()}));
phpdebugbar.addIndicator("time", new PhpDebugBar.DebugBar.Indicator({"icon":"clock-o","tooltip":"Request Duration","link":"timeline"}), "right");
phpdebugbar.addTab("timeline", new PhpDebugBar.DebugBar.Tab({"icon":"tasks","title":"Timeline", "widget": new PhpDebugBar.Widgets.TimelineWidget()}));
phpdebugbar.addIndicator("memory", new PhpDebugBar.DebugBar.Indicator({"icon":"cogs","tooltip":"Memory Usage"}), "right");
phpdebugbar.addTab("exceptions", new PhpDebugBar.DebugBar.Tab({"icon":"bug","title":"Exceptions", "widget": new PhpDebugBar.Widgets.ExceptionsWidget()}));
phpdebugbar.addTab("views", new PhpDebugBar.DebugBar.Tab({"icon":"leaf","title":"Views", "widget": new PhpDebugBar.Widgets.TemplatesWidget()}));
phpdebugbar.addTab("route", new PhpDebugBar.DebugBar.Tab({"icon":"share","title":"Route", "widget": new PhpDebugBar.Widgets.HtmlVariableListWidget()}));
phpdebugbar.addTab("queries", new PhpDebugBar.DebugBar.Tab({"icon":"database","title":"Queries", "widget": new PhpDebugBar.Widgets.LaravelQueriesWidget()}));
phpdebugbar.addTab("models", new PhpDebugBar.DebugBar.Tab({"icon":"cubes","title":"Models", "widget": new PhpDebugBar.Widgets.TableVariableListWidget()}));
phpdebugbar.addTab("livewire", new PhpDebugBar.DebugBar.Tab({"icon":"bolt","title":"Livewire", "widget": new PhpDebugBar.Widgets.VariableListWidget()}));
phpdebugbar.addTab("emails", new PhpDebugBar.DebugBar.Tab({"icon":"inbox","title":"Mails", "widget": new PhpDebugBar.Widgets.MailsWidget()}));
phpdebugbar.addTab("auth", new PhpDebugBar.DebugBar.Tab({"icon":"lock","title":"Auth", "widget": new PhpDebugBar.Widgets.VariableListWidget()}));
phpdebugbar.addIndicator("auth.name", new PhpDebugBar.DebugBar.Indicator({"icon":"user","tooltip":"Auth status"}), "right");
phpdebugbar.addTab("gate", new PhpDebugBar.DebugBar.Tab({"icon":"list-alt","title":"Gate", "widget": new PhpDebugBar.Widgets.MessagesWidget()}));
phpdebugbar.addTab("session", new PhpDebugBar.DebugBar.Tab({"icon":"archive","title":"Session", "widget": new PhpDebugBar.Widgets.VariableListWidget()}));
phpdebugbar.addIndicator("currentrequest", new PhpDebugBar.DebugBar.Indicator({"icon":"share","link":"request"}), "right");
phpdebugbar.setDataMap({
"request": ["request.data", {}],
"php_version": ["php.version", ],
"messages": ["messages.messages", []],
"messages:badge": ["messages.count", null],
"time": ["time.duration_str", '0ms'],
"timeline": ["time", {}],
"memory": ["memory.peak_usage_str", '0B'],
"exceptions": ["exceptions.exceptions", []],
"exceptions:badge": ["exceptions.count", null],
"views": ["views", []],
"views:badge": ["views.nb_templates", 0],
"route": ["route", {}],
"queries": ["queries", []],
"queries:badge": ["queries.nb_statements", 0],
"models": ["models", {}],
"models:badge": ["models.count", 0],
"livewire": ["livewire.data", {}],
"livewire:badge": ["livewire.count", 0],
"emails": ["symfonymailer_mails.mails", []],
"emails:badge": ["symfonymailer_mails.count", null],
"auth": ["auth.guards", {}],
"auth.name": ["auth.names", ],
"gate": ["gate.messages", []],
"gate:badge": ["gate.count", null],
"session": ["session", {}],
"request:badge": ["request.badge", null],
"currentrequest": ["request.data.uri", ],
"currentrequest:tooltip": ["request.tooltip", {}]
});
phpdebugbar.restoreState();
phpdebugbar.enableAjaxHandlerTab();
phpdebugbar.ajaxHandler = new PhpDebugBar.AjaxHandler(phpdebugbar, undefined, true);
phpdebugbar.ajaxHandler.bindToFetch();
phpdebugbar.ajaxHandler.bindToXHR();
phpdebugbar.setOpenHandler(new PhpDebugBar.OpenHandler({"url":"http:\/\/127.0.0.1:8000\/_debugbar\/open"}));
phpdebugbar.addDataSet({"__meta":{"id":"01KGZBTBZX7G6KHAQ591VWF82A","datetime":"2026-02-08 20:31:51","utime":1770579111.933222,"method":"GET","uri":"\/it\/pages\/termini","ip":"127.0.0.1"},"php":{"version":"8.3.30","interface":"cli-server"},"messages":{"count":0,"messages":[]},"time":{"count":3,"start":1770579111.808366,"end":1770579111.933246,"duration":0.12487983703613281,"duration_str":"125ms","measures":[{"label":"Booting","start":1770579111.808366,"relative_start":0,"end":1770579111.907752,"relative_end":1770579111.907752,"duration":0.09938597679138184,"duration_str":"99.39ms","memory":0,"memory_str":"0B","params":[],"collector":"time","group":null},{"label":"Application","start":1770579111.907774,"relative_start":0.09940791130065918,"end":1770579111.933249,"relative_end":3.0994415283203125e-6,"duration":0.025475025177001953,"duration_str":"25.48ms","memory":0,"memory_str":"0B","params":[],"collector":"time","group":null},{"label":"Routing","start":1770579111.908526,"relative_start":0.10015988349914551,"end":1770579111.911508,"relative_end":1770579111.911508,"duration":0.0029821395874023438,"duration_str":"2.98ms","memory":0,"memory_str":"0B","params":[],"collector":null,"group":null}]},"memory":{"peak_usage":6674104,"peak_usage_str":"6MB"},"exceptions":{"count":0,"exceptions":[]},"views":{"count":12,"nb_templates":12,"templates":[{"name":"1x \/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/pages\/pages\/[slug].blade.php","param_count":null,"params":[],"start":1770579111.918261,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/pages\/pages\/[slug].blade.php\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/pages\/pages\/[slug].blade.php","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fpages%2Fpages%2F%5Bslug%5D.blade.php\u0026line=1","ajax":false,"filename":"[slug].blade.php","line":"?"},"render_count":1,"name_original":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/pages\/pages\/[slug].blade.php"},{"name":"1x \/var\/www\/_bases\/base_restaurant_fila5\/laravel\/storage\/framework\/views\/2a46e0b4b0f72d4a64a883e85bb77c05.blade.php","param_count":null,"params":[],"start":1770579111.919987,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/storage\/framework\/views\/2a46e0b4b0f72d4a64a883e85bb77c05.blade.php\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/storage\/framework\/views\/2a46e0b4b0f72d4a64a883e85bb77c05.blade.php","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2Fstorage%2Fframework%2Fviews%2F2a46e0b4b0f72d4a64a883e85bb77c05.blade.php\u0026line=1","ajax":false,"filename":"2a46e0b4b0f72d4a64a883e85bb77c05.blade.php","line":"?"},"render_count":1,"name_original":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/storage\/framework\/views\/2a46e0b4b0f72d4a64a883e85bb77c05.blade.php"},{"name":"1x cms::components.page-content","param_count":null,"params":[],"start":1770579111.924108,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Modules\/Cms\/resources\/views\/components\/page-content.blade.phpcms::components.page-content","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FModules%2FCms%2Fresources%2Fviews%2Fcomponents%2Fpage-content.blade.php\u0026line=1","ajax":false,"filename":"page-content.blade.php","line":"?"},"render_count":1,"name_original":"cms::components.page-content"},{"name":"1x pub_theme::components.blocks.hero.simple","param_count":null,"params":[],"start":1770579111.924519,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/blocks\/hero\/simple.blade.phppub_theme::components.blocks.hero.simple","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Fblocks%2Fhero%2Fsimple.blade.php\u0026line=1","ajax":false,"filename":"simple.blade.php","line":"?"},"render_count":1,"name_original":"pub_theme::components.blocks.hero.simple"},{"name":"1x pub_theme::components.blocks.content.simple","param_count":null,"params":[],"start":1770579111.92495,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/blocks\/content\/simple.blade.phppub_theme::components.blocks.content.simple","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Fblocks%2Fcontent%2Fsimple.blade.php\u0026line=1","ajax":false,"filename":"simple.blade.php","line":"?"},"render_count":1,"name_original":"pub_theme::components.blocks.content.simple"},{"name":"1x components.layouts.app","param_count":null,"params":[],"start":1770579111.925997,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/layouts\/app.blade.phpcomponents.layouts.app","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Flayouts%2Fapp.blade.php\u0026line=1","ajax":false,"filename":"app.blade.php","line":"?"},"render_count":1,"name_original":"components.layouts.app"},{"name":"1x pub_theme::components.sections.header.v1","param_count":null,"params":[],"start":1770579111.927882,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/sections\/header\/v1.blade.phppub_theme::components.sections.header.v1","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Fsections%2Fheader%2Fv1.blade.php\u0026line=1","ajax":false,"filename":"v1.blade.php","line":"?"},"render_count":1,"name_original":"pub_theme::components.sections.header.v1"},{"name":"1x pub_theme::components.sections.footer.v1","param_count":null,"params":[],"start":1770579111.929199,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/sections\/footer\/v1.blade.phppub_theme::components.sections.footer.v1","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Fsections%2Ffooter%2Fv1.blade.php\u0026line=1","ajax":false,"filename":"v1.blade.php","line":"?"},"render_count":1,"name_original":"pub_theme::components.sections.footer.v1"},{"name":"1x components.layouts.main","param_count":null,"params":[],"start":1770579111.929719,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/components\/layouts\/main.blade.phpcomponents.layouts.main","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FThemes%2FTwo%2Fresources%2Fviews%2Fcomponents%2Flayouts%2Fmain.blade.php\u0026line=1","ajax":false,"filename":"main.blade.php","line":"?"},"render_count":1,"name_original":"components.layouts.main"},{"name":"2x filament::assets","param_count":null,"params":[],"start":1770579111.930325,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/resources\/views\/vendor\/filament\/assets.blade.phpfilament::assets","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2Fresources%2Fviews%2Fvendor%2Ffilament%2Fassets.blade.php\u0026line=1","ajax":false,"filename":"assets.blade.php","line":"?"},"render_count":2,"name_original":"filament::assets"},{"name":"1x cookie-consent::index","param_count":null,"params":[],"start":1770579111.932639,"type":"blade","hash":"blade\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/resources\/views\/vendor\/cookie-consent\/index.blade.phpcookie-consent::index","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2Fresources%2Fviews%2Fvendor%2Fcookie-consent%2Findex.blade.php\u0026line=1","ajax":false,"filename":"index.blade.php","line":"?"},"render_count":1,"name_original":"cookie-consent::index"}]},"route":{"uri":"GET {fallbackPlaceholder}","uses":"Closure(Request $request) {#2314\n  class: \u0022Laravel\\Folio\\FolioManager\u0022\n  this: Laravel\\Folio\\FolioManager {#2295 \u2026}\n  file: \u0022\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/vendor\/laravel\/folio\/src\/FolioManager.php\u0022\n  line: \u002282 to 94\u0022\n}","as":"pages.view","file":{"value":"vendor\/laravel\/folio\/src\/FolioManager.php:82-94","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2Fvendor%2Flaravel%2Ffolio%2Fsrc%2FFolioManager.php\u0026line=82","ajax":false,"filename":"FolioManager.php","line":"82"}}},"queries":{"count":1,"nb_statements":1,"nb_visible_statements":1,"nb_excluded_statements":0,"nb_failed_statements":0,"accumulated_duration":0.0030499999999999998,"accumulated_duration_str":"3.05ms","memory_usage":0,"memory_usage_str":null,"statements":[{"sql":"select * from `sessions` where `id` = ? limit 1","type":"query","params":[],"bindings":["XhcNGmUZTWw7ueGVIEnzhEOCY7V3xINXb9PEjG9P"],"hints":["Use \u003Ccode\u003ESELECT *\u003C\/code\u003E only if you need all columns from table","\u003Ccode\u003ELIMIT\u003C\/code\u003E without \u003Ccode\u003EORDER BY\u003C\/code\u003E causes non-deterministic results, depending on the query execution plan"],"show_copy":false,"backtrace":[{"index":15,"namespace":null,"name":"vendor\/laravel\/framework\/src\/Illuminate\/Session\/DatabaseSessionHandler.php","file":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/vendor\/laravel\/framework\/src\/Illuminate\/Session\/DatabaseSessionHandler.php","line":96},{"index":16,"namespace":null,"name":"vendor\/laravel\/framework\/src\/Illuminate\/Session\/Store.php","file":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/vendor\/laravel\/framework\/src\/Illuminate\/Session\/Store.php","line":128},{"index":17,"namespace":null,"name":"vendor\/laravel\/framework\/src\/Illuminate\/Session\/Store.php","file":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/vendor\/laravel\/framework\/src\/Illuminate\/Session\/Store.php","line":116},{"index":18,"namespace":null,"name":"vendor\/laravel\/framework\/src\/Illuminate\/Session\/Store.php","file":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/vendor\/laravel\/framework\/src\/Illuminate\/Session\/Store.php","line":100},{"index":19,"namespace":null,"name":"vendor\/laravel\/framework\/src\/Illuminate\/Session\/Middleware\/StartSession.php","file":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/vendor\/laravel\/framework\/src\/Illuminate\/Session\/Middleware\/StartSession.php","line":146}],"start":1770579111.91364,"duration":0.0030499999999999998,"duration_str":"3.05ms","slow":false,"memory":0,"memory_str":null,"filename":"DatabaseSessionHandler.php:96","source":{"index":15,"namespace":null,"name":"vendor\/laravel\/framework\/src\/Illuminate\/Session\/DatabaseSessionHandler.php","file":"\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/vendor\/laravel\/framework\/src\/Illuminate\/Session\/DatabaseSessionHandler.php","line":96},"xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2Fvendor%2Flaravel%2Fframework%2Fsrc%2FIlluminate%2FSession%2FDatabaseSessionHandler.php\u0026line=96","ajax":false,"filename":"DatabaseSessionHandler.php","line":"96"},"connection":"restaurant_data","explain":null}]},"models":{"data":{"Modules\\Cms\\Models\\Section":{"retrieved":2,"xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FModules%2FCms%2Fapp%2FModels%2FSection.php\u0026line=1","ajax":false,"filename":"Section.php","line":"?"}},"Modules\\Cms\\Models\\Page":{"retrieved":1,"xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2FModules%2FCms%2Fapp%2FModels%2FPage.php\u0026line=1","ajax":false,"filename":"Page.php","line":"?"}}},"count":3,"key_map":{"retrieved":"Retrieved","created":"Created","updated":"Updated","deleted":"Deleted"},"is_counter":true,"badges":{"retrieved":3}},"livewire":{"data":{"volt-anonymous-fragment-eyJuYW1lIjoicGFnZXMudmlldyIsInBhdGgiOiJUaGVtZXNcL1R3b1wvcmVzb3VyY2VzXC92aWV3c1wvcGFnZXNcL3BhZ2VzXC9bc2x1Z10uYmxhZGUucGhwIn0= #8ik8HJUiOmAin5vAGBGZ":"array:4 [\n  \u0022data\u0022 =\u003E array:1 [\n    \u0022slug\u0022 =\u003E \u0022termini\u0022\n  ]\n  \u0022name\u0022 =\u003E \u0022volt-anonymous-fragment-eyJuYW1lIjoicGFnZXMudmlldyIsInBhdGgiOiJUaGVtZXNcL1R3b1wvcmVzb3VyY2VzXC92aWV3c1wvcGFnZXNcL3BhZ2VzXC9bc2x1Z10uYmxhZGUucGhwIn0=\u0022\n  \u0022component\u0022 =\u003E \u0022Livewire\\Volt\\Component@anonymous\\x00\/var\/www\/_bases\/base_restaurant_fila5\/laravel\/Themes\/Two\/resources\/views\/pages\/pages\/[slug].blade.php:8$5f4\u0022\n  \u0022id\u0022 =\u003E \u00228ik8HJUiOmAin5vAGBGZ\u0022\n]"},"count":1},"symfonymailer_mails":{"count":0,"mails":[]},"auth":{"guards":{"web":"null"},"names":""},"gate":{"count":0,"messages":[]},"session":{"_token":"79nvjjhHEaxlKt5cRaMbrk0JEFZV8Sfxs9yhCi19","locale":"it"},"request":{"data":{"status":"200 OK","full_url":"http:\/\/127.0.0.1:8000\/it\/pages\/termini","action_name":"pages.view","controller_action":"Closure","uri":"GET {fallbackPlaceholder}","file":{"value":"vendor\/laravel\/folio\/src\/FolioManager.php:82-94","xdebug_link":{"url":"phpstorm:\/\/open?file=%2Fvar%2Fwww%2F_bases%2Fbase_restaurant_fila5%2Flaravel%2Fvendor%2Flaravel%2Ffolio%2Fsrc%2FFolioManager.php\u0026line=82","ajax":false,"filename":"FolioManager.php","line":"82"}},"duration":"126ms","peak_memory":"8MB","response":"text\/html; charset=utf-8","request_format":"html","request_query":"\u003Cpre class=sf-dump id=sf-dump-1748564816 data-indent-pad=\u0022  \u0022\u003E[]\n\u003C\/pre\u003E\u003Cscript\u003ESfdump(\u0022sf-dump-1748564816\u0022, {\u0022maxDepth\u0022:0})\u003C\/script\u003E\n","request_request":"\u003Cpre class=sf-dump id=sf-dump-778536509 data-indent-pad=\u0022  \u0022\u003E[]\n\u003C\/pre\u003E\u003Cscript\u003ESfdump(\u0022sf-dump-778536509\u0022, {\u0022maxDepth\u0022:0})\u003C\/script\u003E\n","request_headers":"\u003Cpre class=sf-dump id=sf-dump-1030075799 data-indent-pad=\u0022  \u0022\u003E\u003Cspan class=sf-dump-note\u003Earray:3\u003C\/span\u003E [\u003Csamp data-depth=1 class=sf-dump-expanded\u003E\n  \u0022\u003Cspan class=sf-dump-key\u003Ehost\u003C\/span\u003E\u0022 =\u003E \u003Cspan class=sf-dump-note\u003Earray:1\u003C\/span\u003E [\u003Csamp data-depth=2 class=sf-dump-compact\u003E\n    \u003Cspan class=sf-dump-index\u003E0\u003C\/span\u003E =\u003E \u0022\u003Cspan class=sf-dump-str title=\u002214 characters\u0022\u003E127.0.0.1:8000\u003C\/span\u003E\u0022\n  \u003C\/samp\u003E]\n  \u0022\u003Cspan class=sf-dump-key\u003Euser-agent\u003C\/span\u003E\u0022 =\u003E \u003Cspan class=sf-dump-note\u003Earray:1\u003C\/span\u003E [\u003Csamp data-depth=2 class=sf-dump-compact\u003E\n    \u003Cspan class=sf-dump-index\u003E0\u003C\/span\u003E =\u003E \u0022\u003Cspan class=sf-dump-str title=\u002210 characters\u0022\u003Ecurl\/8.5.0\u003C\/span\u003E\u0022\n  \u003C\/samp\u003E]\n  \u0022\u003Cspan class=sf-dump-key\u003Eaccept\u003C\/span\u003E\u0022 =\u003E \u003Cspan class=sf-dump-note\u003Earray:1\u003C\/span\u003E [\u003Csamp data-depth=2 class=sf-dump-compact\u003E\n    \u003Cspan class=sf-dump-index\u003E0\u003C\/span\u003E =\u003E \u0022\u003Cspan class=sf-dump-str title=\u00223 characters\u0022\u003E*\/*\u003C\/span\u003E\u0022\n  \u003C\/samp\u003E]\n\u003C\/samp\u003E]\n\u003C\/pre\u003E\u003Cscript\u003ESfdump(\u0022sf-dump-1030075799\u0022, {\u0022maxDepth\u0022:0})\u003C\/script\u003E\n","request_cookies":"\u003Cpre class=sf-dump id=sf-dump-381517966 data-indent-pad=\u0022  \u0022\u003E[]\n\u003C\/pre\u003E\u003Cscript\u003ESfdump(\u0022sf-dump-381517966\u0022, {\u0022maxDepth\u0022:0})\u003C\/script\u003E\n","response_headers":"\u003Cpre class=sf-dump id=sf-dump-618910446 data-indent-pad=\u0022  \u0022\u003E\u003Cspan class=sf-dump-note\u003Earray:3\u003C\/span\u003E [\u003Csamp data-depth=1 class=sf-dump-expanded\u003E\n  \u0022\u003Cspan class=sf-dump-key\u003Econtent-type\u003C\/span\u003E\u0022 =\u003E \u003Cspan class=sf-dump-note\u003Earray:1\u003C\/span\u003E [\u003Csamp data-depth=2 class=sf-dump-compact\u003E\n    \u003Cspan class=sf-dump-index\u003E0\u003C\/span\u003E =\u003E \u0022\u003Cspan class=sf-dump-str title=\u002224 characters\u0022\u003Etext\/html; charset=utf-8\u003C\/span\u003E\u0022\n  \u003C\/samp\u003E]\n  \u0022\u003Cspan class=sf-dump-key\u003Ecache-control\u003C\/span\u003E\u0022 =\u003E \u003Cspan class=sf-dump-note\u003Earray:1\u003C\/span\u003E [\u003Csamp data-depth=2 class=sf-dump-compact\u003E\n    \u003Cspan class=sf-dump-index\u003E0\u003C\/span\u003E =\u003E \u0022\u003Cspan class=sf-dump-str title=\u002217 characters\u0022\u003Eno-cache, private\u003C\/span\u003E\u0022\n  \u003C\/samp\u003E]\n  \u0022\u003Cspan class=sf-dump-key\u003Edate\u003C\/span\u003E\u0022 =\u003E \u003Cspan class=sf-dump-note\u003Earray:1\u003C\/span\u003E [\u003Csamp data-depth=2 class=sf-dump-compact\u003E\n    \u003Cspan class=sf-dump-index\u003E0\u003C\/span\u003E =\u003E \u0022\u003Cspan class=sf-dump-str title=\u002229 characters\u0022\u003ESun, 08 Feb 2026 19:31:51 GMT\u003C\/span\u003E\u0022\n  \u003C\/samp\u003E]\n\u003C\/samp\u003E]\n\u003C\/pre\u003E\u003Cscript\u003ESfdump(\u0022sf-dump-618910446\u0022, {\u0022maxDepth\u0022:0})\u003C\/script\u003E\n","session_attributes":"\u003Cpre class=sf-dump id=sf-dump-577291907 data-indent-pad=\u0022  \u0022\u003E\u003Cspan class=sf-dump-note\u003Earray:2\u003C\/span\u003E [\u003Csamp data-depth=1 class=sf-dump-expanded\u003E\n  \u0022\u003Cspan class=sf-dump-key\u003E_token\u003C\/span\u003E\u0022 =\u003E \u0022\u003Cspan class=sf-dump-str title=\u002240 characters\u0022\u003E79nvjjhHEaxlKt5cRaMbrk0JEFZV8Sfxs9yhCi19\u003C\/span\u003E\u0022\n  \u0022\u003Cspan class=sf-dump-key\u003Elocale\u003C\/span\u003E\u0022 =\u003E \u0022\u003Cspan class=sf-dump-str title=\u00222 characters\u0022\u003Eit\u003C\/span\u003E\u0022\n\u003C\/samp\u003E]\n\u003C\/pre\u003E\u003Cscript\u003ESfdump(\u0022sf-dump-577291907\u0022, {\u0022maxDepth\u0022:0})\u003C\/script\u003E\n"},"tooltip":{"status":"200 OK","full_url":"http:\/\/127.0.0.1:8000\/it\/pages\/termini","action_name":"pages.view","controller_action":"Closure"},"badge":null}}, "01KGZBTBZX7G6KHAQ591VWF82A");

</script>

</body>
</html>

## frontoffice/create-theme-1.md

<!-- source: frontoffice/create-theme-1.md -->

---
title: "create theme 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "create theme 1"
issues: []
discussions: []
---

# Creazione di un Tema per il CMS

## Introduzione

Questa guida descrive come creare un nuovo tema per il CMS utilizzando una combinazione di tecnologie moderne tra cui Tailwind CSS e Vite. Il tema è strutturato come un pacchetto Composer indipendente che può essere facilmente installato e configurato.

## Prerequisiti

1. Node.js e npm installati
2. Accesso alla directory dei temi
3. Conoscenza base di Vite e Tailwind CSS
4. PHP 8.1+
5. Laravel v10.0+

## Passo 1: Struttura del Tema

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

## Passo 2: Configurazione Base

1. **composer.json**
```json
{
    "name": "saluteora/theme-name",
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
    "name": "saluteora/theme-name",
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

## Passo 3: Configurazione di Vite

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

## Passo 4: Configurazione di Tailwind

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

## Passo 5: Service Provider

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

## Passo 6: Configurazione del Tema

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

## Passo 7: Installazione e Build

1. **Installazione delle Dipendenze**
```bash
composer install
npm install
```

2. **Build degli Asset**
```bash
npm run build
```

## Troubleshooting

### Problemi Comuni

1. **Errori di Build**
   - Verificare le versioni delle dipendenze
   - Controllare la configurazione di Vite
   - Assicurarsi che tutti i file necessari siano presenti

2. **Problemi di Stile**
   - Verificare la configurazione di Tailwind
   - Controllare l'ordine degli import CSS
   - Assicurarsi che i plugin siano configurati correttamente

## Risorse Utili

- [Documentazione Laravel](https://laravel.com/docs)
- [Documentazione Vite](https://vitejs.dev/guide/)
- [Documentazione Tailwind CSS](https://tailwindcss.com/docs)

# Creazione di un Tema Frontoffice

## Introduzione

Questa documentazione descrive come creare un nuovo tema frontoffice per il CMS. Il tema deve seguire le best practices di Filament e Laravel.

## Struttura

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

## Regole per i Widget Filament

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

## Esempio di Widget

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

## Viste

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

## Registrazione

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

## Troubleshooting

### Problemi Comuni

1. **Errori di Validazione**
   - Verificare le regole di validazione
   - Controllare i messaggi di errore
   - Assicurarsi che i campi siano correttamente configurati

2. **Problemi di Stile**
   - Verificare la configurazione di Filament
   - Controllare l'ordine degli import CSS
   - Assicurarsi che i componenti siano correttamente stilizzati

## Risorse Utili

- [Documentazione Filament Forms](https://filamentphp.com/docs/forms)
- [Documentazione Filament Widgets](https://filamentphp.com/docs/widgets)
- [Best Practices Filament](https://filamentphp.com/docs/best-practices)

## frontoffice/create-theme_1.md

<!-- source: frontoffice/create-theme_1.md -->

---
title: "create theme 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "create theme 1"
issues: []
discussions: []
---

# Creazione di un Tema per il CMS

## Introduzione

Questa guida descrive come creare un nuovo tema per il CMS utilizzando una combinazione di tecnologie moderne tra cui Tailwind CSS e Vite. Il tema è strutturato come un pacchetto Composer indipendente che può essere facilmente installato e configurato.

## Prerequisiti

1. Node.js e npm installati
2. Accesso alla directory dei temi
3. Conoscenza base di Vite e Tailwind CSS
4. PHP 8.1+
5. Laravel v10.0+

## Passo 1: Struttura del Tema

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

## Passo 2: Configurazione Base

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

## Passo 3: Configurazione di Vite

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

## Passo 4: Configurazione di Tailwind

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

## Passo 5: Service Provider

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

## Passo 6: Configurazione del Tema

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

## Passo 7: Installazione e Build

1. **Installazione delle Dipendenze**
```bash
composer install
npm install
```

2. **Build degli Asset**
```bash
npm run build
```

## Troubleshooting

### Problemi Comuni

1. **Errori di Build**
   - Verificare le versioni delle dipendenze
   - Controllare la configurazione di Vite
   - Assicurarsi che tutti i file necessari siano presenti

2. **Problemi di Stile**
   - Verificare la configurazione di Tailwind
   - Controllare l'ordine degli import CSS
   - Assicurarsi che i plugin siano configurati correttamente

## Risorse Utili

- [Documentazione Laravel](https://laravel.com/docs)
- [Documentazione Vite](https://vitejs.dev/guide/)
- [Documentazione Tailwind CSS](https://tailwindcss.com/docs)

# Creazione di un Tema Frontoffice

## Introduzione

Questa documentazione descrive come creare un nuovo tema frontoffice per il CMS. Il tema deve seguire le best practices di Filament e Laravel.

## Struttura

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

## Regole per i Widget Filament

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

## Esempio di Widget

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

## Viste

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

## Registrazione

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

## Troubleshooting

### Problemi Comuni

1. **Errori di Validazione**
   - Verificare le regole di validazione
   - Controllare i messaggi di errore
   - Assicurarsi che i campi siano correttamente configurati

2. **Problemi di Stile**
   - Verificare la configurazione di Filament
   - Controllare l'ordine degli import CSS
   - Assicurarsi che i componenti siano correttamente stilizzati

## Risorse Utili

- [Documentazione Filament Forms](https://filamentphp.com/docs/forms)
- [Documentazione Filament Widgets](https://filamentphp.com/docs/widgets)
- [Best Practices Filament](https://filamentphp.com/docs/best-practices)

## frontoffice/frameworks.md

<!-- source: frontoffice/frameworks.md -->

---
title: "frameworks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "frameworks"
issues: []
discussions: []
---

# Framework Frontend

## Introduzione

Il modulo CMS supporta l'integrazione con i principali framework frontend moderni. Questa sezione descrive come configurare e utilizzare Vue.js, React, Inertia.js e Livewire nel contesto del CMS.

## Vue.js

### Installazione
```bash
npm install vue@next @vitejs/plugin-vue
```

### Configurazione Vite
```javascript
// vite.config.js
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.js'],
            refresh: true,
        }),
        vue(),
    ],
});
```

### Esempio di Componente
```vue
<template>
    <div class="cms-content">
        <h1>{{ title }}</h1>
        <div v-html="content"></div>
    </div>
</template>

<script>
export default {
    props: {
        title: String,
        content: String
    }
}
</script>
```

## React

### Installazione
```bash
npm install react react-dom @vitejs/plugin-react
```

### Configurazione Vite
```javascript
// vite.config.js
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.jsx'],
            refresh: true,
        }),
        react(),
    ],
});
```

### Esempio di Componente
```jsx
import React from 'react';

export default function CmsContent({ title, content }) {
    return (
        <div className="cms-content">
            <h1>{title}</h1>
            <div dangerouslySetInnerHTML={{ __html: content }} />
        </div>
    );
}
```

## Inertia.js

### Installazione
```bash
npm install @inertiajs/vue3 @inertiajs/progress
```

### Configurazione
```javascript
// resources/js/app.js
import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers'

createInertiaApp({
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el)
    },
})
```

### Esempio di Pagina
```vue
<template>
    <Layout>
        <div class="cms-content">
            <h1>{{ page.title }}</h1>
            <div v-html="page.content"></div>
        </div>
    </Layout>
</template>

<script>
import Layout from '@/Layouts/AppLayout.vue'

export default {
    components: {
        Layout,
    },
    props: {
        page: Object,
    },
}
</script>
```

## Livewire

### Installazione
```bash
composer require livewire/livewire
```

### Configurazione
```php
// config/livewire.php
return [
    'asset_url' => env('APP_URL'),
    'view_path' => resource_path('views'),
    'class_namespace' => 'App\\Livewire',
];
```

### Esempio di Componente
```php
<?php

namespace App\Livewire;

use Livewire\Component;

class CmsContent extends Component
{
    public $title;
    public $content;

    public function mount($title, $content)
    {
        $this->title = $title;
        $this->content = $content;
    }

    public function render()
    {
        return view('livewire.cms-content');
    }
}
```

## Risorse Utili

- [Documentazione Vue](https://vuejs.org/)
- [Documentazione React](https://reactjs.org/)
- [Documentazione Inertia](https://inertiajs.com/)
- [Documentazione Livewire](https://livewire.laravel.com/)

## Best Practices

1. **Performance**
   - Utilizzare il code splitting
   - Implementare il lazy loading
   - Ottimizzare i bundle

2. **Sicurezza**
   - Sanitizzare l'input
   - Implementare CSRF protection
   - Validare i dati

3. **SEO**
   - Utilizzare meta tags dinamici
   - Implementare SSR dove necessario
   - Ottimizzare per i motori di ricerca

## Troubleshooting

### Errori Comuni

1. **Problemi di Routing**
   - Verificare le configurazioni di Laravel
   - Controllare i middleware
   - Aggiornare le dipendenze

2. **Problemi di Hot Reload**
   - Verificare la configurazione Vite
   - Controllare i file di configurazione
   - Riavviare il server di sviluppo

3. **Problemi di Build**
   - Aggiornare le dipendenze
   - Verificare la compatibilità
   - Controllare i log di errore

## frontoffice/performance.md

<!-- source: frontoffice/performance.md -->

---
title: "performance"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "performance"
issues: []
discussions: []
---

# Performance e Ottimizzazione

## Introduzione

Il modulo CMS include diverse funzionalità per ottimizzare le performance del frontend. Questa sezione descrive le best practices e le tecniche per migliorare la velocità e l'efficienza del sito.

## Ottimizzazione degli Asset

### Code Splitting
```javascript
// vite.config.js
export default defineConfig({
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    'vendor': ['vue', 'react'],
                    'utils': ['./src/utils'],
                }
            }
        }
    }
});
```

### Lazy Loading
```javascript
// Componente Vue
const LazyComponent = () => import('./LazyComponent.vue');

// Componente React
const LazyComponent = React.lazy(() => import('./LazyComponent'));
```

### Ottimizzazione Immagini
```javascript
// vite.config.js
import { imagetools } from 'vite-imagetools';

export default defineConfig({
    plugins: [
        imagetools({
            defaultDirectives: new URLSearchParams({
                format: 'avif;webp;png',
                quality: '80',
            }),
        }),
    ],
});
```

## Caching e CDN

### Configurazione Cache
```php
// config/cache.php
return [
    'default' => env('CACHE_DRIVER', 'file'),
    'stores' => [
        'file' => [
            'driver' => 'file',
            'path' => storage_path('framework/cache/data'),
        ],
        'redis' => [
            'driver' => 'redis',
            'connection' => 'cache',
        ],
    ],
];
```

### Middleware Cache
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CacheResponse
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($request->isMethod('GET')) {
            $response->setPublic();
            $response->setMaxAge(3600);
            $response->setSharedMaxAge(3600);
        }

        return $response;
    }
}
```

### Configurazione CDN
```php
// config/filesystems.php
return [
    'disks' => [
        'cdn' => [
            'driver' => 's3',
            'key' => env('CDN_KEY'),
            'secret' => env('CDN_SECRET'),
            'region' => env('CDN_REGION'),
            'bucket' => env('CDN_BUCKET'),
            'url' => env('CDN_URL'),
        ],
    ],
];
```

## Best Practices

1. **Asset Optimization**
   - Minificare CSS e JavaScript
   - Comprimere le immagini
   - Utilizzare formati moderni (WebP, AVIF)

2. **Caching Strategy**
   - Implementare cache HTTP
   - Utilizzare cache del browser
   - Configurare cache del server

3. **Performance Monitoring**
   - Utilizzare strumenti di analisi
   - Monitorare le metriche chiave
   - Ottimizzare regolarmente

## Risorse Utili

- [Laravel Performance Guide](https://laravel.com/docs/12.x/performance)
- [Vite Performance Optimization](https://vitejs.dev/guide/performance.html)
- [Web Performance Best Practices](https://web.dev/fast/)

## Troubleshooting

### Errori Comuni

1. **Problemi di Cache**
   - Verificare le configurazioni
   - Pulire la cache
   - Controllare i permessi

2. **Problemi di CDN**
   - Verificare le credenziali
   - Controllare la configurazione
   - Monitorare gli errori

3. **Problemi di Performance**
   - Analizzare le metriche
   - Identificare i colli di bottiglia
   - Implementare soluzioni

## Collegamenti tra versioni di performance.md
* [performance.md](laravel/vendor/spatie/laravel-data/docs/advanced-usage/performance.md)
* [performance.md](laravel/modules/xot/docs/features/performance.md)
* [performance.md](laravel/modules/xot/docs/packages/performance.md)
* [performance.md](laravel/modules/xot/docs/roadmap/architecture/performance.md)
* [performance.md](laravel/modules/ui/docs/standards/performance.md)
* [performance.md](laravel/modules/lang/docs/packages/performance.md)
* [performance.md](laravel/modules/job/docs/packages/performance.md)
* [performance.md](laravel/modules/cms/docs/frontoffice/performance.md)

## frontoffice/security.md

<!-- source: frontoffice/security.md -->

---
title: "security"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "security"
issues: []
discussions: []
---

# Sicurezza Frontend

## Introduzione

Questa sezione descrive le best practices e le tecniche per garantire la sicurezza del frontend del CMS.

## Protezione CSRF

### Configurazione Laravel
```php
// config/csrf.php
return [
    'except' => [
        'stripe/*',
        'http://example.com/foo/bar',
    ],
];
```

### Token CSRF in JavaScript
```javascript
// resources/js/app.js
axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
```

## Sanitizzazione Input

### Sanitizzazione in Vue
```vue
<template>
    <div v-html="sanitizedContent"></div>
</template>

<script>
import DOMPurify from 'dompurify';

export default {
    computed: {
        sanitizedContent() {
            return DOMPurify.sanitize(this.content);
        }
    }
}
</script>
```

### Sanitizzazione in React
```jsx
import DOMPurify from 'dompurify';

function SanitizedContent({ content }) {
    return <div dangerouslySetInnerHTML={{ __html: DOMPurify.sanitize(content) }} />;
}
```

## Protezione XSS

### Headers di Sicurezza
```php
// app/Http/Middleware/SecurityHeaders.php
public function handle($request, Closure $next)
{
    $response = $next($request);

    $response->headers->set('X-XSS-Protection', '1; mode=block');
    $response->headers->set('X-Content-Type-Options', 'nosniff');
    $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
    $response->headers->set('Content-Security-Policy', "default-src 'self'");

    return $response;
}
```

## Validazione Input

### Validazione in JavaScript
```javascript
// resources/js/validation.js
export function validateForm(data) {
    const errors = {};

    if (!data.email || !isValidEmail(data.email)) {
        errors.email = 'Email non valida';
    }

    if (!data.password || data.password.length < 8) {
        errors.password = 'Password troppo corta';
    }

    return errors;
}
```

## Best Practices

1. **Validazione**
   - Validare sia lato client che server
   - Utilizzare librerie di validazione affidabili
   - Sanitizzare tutti gli input

2. **Sicurezza**
   - Implementare CSP
   - Utilizzare HTTPS
   - Proteggere le API

3. **Monitoraggio**
   - Log degli errori
   - Monitoraggio delle intrusioni
   - Audit regolari

## Risorse Utili

- [OWASP Security Guidelines](https://owasp.org/www-project-top-ten/)
- [Laravel Security Documentation](https://laravel.com/docs/12.x/security)
- [Content Security Policy Guide](https://content-security-policy.com/)

## Troubleshooting

### Errori Comuni

1. **Problemi CSRF**
   - Verificare i token
   - Controllare le configurazioni
   - Aggiornare le dipendenze

2. **Problemi XSS**
   - Sanitizzare l'output
   - Implementare CSP
   - Monitorare gli attacchi

3. **Problemi di Validazione**
   - Verificare le regole
   - Controllare i messaggi
   - Testare gli input

## Collegamenti tra versioni di SECURITY.md
* [SECURITY.md](laravel/modules/gdpr/docs/packages/SECURITY.md)
* [SECURITY.md](laravel/modules/cms/docs/frontoffice/SECURITY.md)
* [SECURITY.md](laravel/themes/one/docs/SECURITY.md)

## frontoffice/testing.md

<!-- source: frontoffice/testing.md -->

---
title: "testing"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "testing"
issues: []
discussions: []
---

# Testing Frontend

## Introduzione

Questa sezione descrive le strategie e gli strumenti per il testing del frontend del CMS.

## Test Unitari

### Jest con Vue
```javascript
// tests/unit/ExampleComponent.spec.js
import { mount } from '@vue/test-utils'
import ExampleComponent from '@/components/ExampleComponent.vue'

describe('ExampleComponent', () => {
    it('renders correctly', () => {
        const wrapper = mount(ExampleComponent, {
            props: {
                title: 'Test Title'
            }
        })
        expect(wrapper.text()).toContain('Test Title')
    })
})
```

### Jest con React
```javascript
// tests/unit/ExampleComponent.test.js
import { render, screen } from '@testing-library/react'
import ExampleComponent from '@/components/ExampleComponent'

test('renders correctly', () => {
    render(<ExampleComponent title="Test Title" />)
    expect(screen.getByText('Test Title')).toBeInTheDocument()
})
```

## Test di Integrazione

### Cypress
```javascript
// cypress/e2e/example.cy.js
describe('Example Test', () => {
    it('visits the app', () => {
        cy.visit('/')
        cy.contains('Welcome').should('be.visible')
    })
})
```

### Laravel Dusk
```php
// tests/Browser/ExampleTest.php
public function testBasicExample()
{
    $this->browse(function (Browser $browser) {
        $browser->visit('/')
                ->assertSee('Welcome');
    });
}
```

## Test di Performance

### Lighthouse
```javascript
// package.json
{
    "scripts": {
        "test:performance": "lighthouse http://localhost:8000 --view"
    }
}
```

### Web Vitals
```javascript
// resources/js/web-vitals.js
import { getCLS, getFID, getLCP } from 'web-vitals';

function sendToAnalytics(metric) {
    console.log(metric);
}

getCLS(sendToAnalytics);
getFID(sendToAnalytics);
getLCP(sendToAnalytics);
```

## Test di Accessibilità

### Axe Core
```javascript
// tests/accessibility/axe.test.js
import { axe, toHaveNoViolations } from 'jest-axe'

expect.extend(toHaveNoViolations)

it('should demonstrate this matcher`s usage', async () => {
    const render = () => '<img src="#"/>'
    const html = render()
    expect(await axe(html)).toHaveNoViolations()
})
```

## Best Practices

1. **Copertura**
   - Testare tutti i componenti
   - Verificare gli edge cases
   - Mantenere alta la copertura

2. **Performance**
   - Testare il rendering
   - Verificare i tempi di risposta
   - Ottimizzare i bundle

3. **Accessibilità**
   - Testare con screen reader
   - Verificare la navigazione
   - Controllare i contrasti

## Risorse Utili

- [Jest Documentation](https://jestjs.io/)
- [Cypress Documentation](https://docs.cypress.io/)
- [Laravel Dusk Documentation](https://laravel.com/docs/12.x/dusk)

## Troubleshooting

### Errori Comuni

1. **Problemi di Configurazione**
   - Verificare le impostazioni
   - Controllare le dipendenze
   - Aggiornare i pacchetti

2. **Problemi di Performance**
   - Ottimizzare i test
   - Utilizzare test paralleli
   - Monitorare i tempi

3. **Problemi di Accessibilità**
   - Aggiornare gli strumenti
   - Verificare le regole
   - Documentare i problemi

## Collegamenti tra versioni di testing.md
* [testing.md](laravel/modules/xot/docs/packages/testing.md)
* [testing.md](laravel/modules/xot/docs/development/testing.md)
* [testing.md](laravel/modules/cms/docs/frontoffice/testing.md)
* [testing.md](laravel/themes/one/docs/testing.md)

## migrations/archive/theme-content-to-page-component.md

<!-- source: migrations/archive/theme-content-to-page-component.md -->

---
title: "theme content to page component"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "theme content to page component"
issues: []
discussions: []
---

# Migrazione da $_theme->showPageContent() a <x-page> Component

## Panoramica

Questa guida documenta il processo di migrazione dal vecchio metodo `$_theme->showPageContent()` e `$_theme->showPageSidebarContent()` al nuovo componente Blade `<x-page>` con supporto per sezioni di contenuto specifiche.

## Motivazione della Migrazione

Il vecchio approccio utilizzando `$_theme->showPageContent()` presentava diverse limitazioni:

1. **Accoppiamento stretto**: Dipendenza diretta dal ThemeComposer
2. **Flessibilità limitata**: Impossibilità di specificare quali parti del contenuto visualizzare
3. **Difficoltà nei test**: Complesso da testare in isolamento
4. **Obsolescenza**: Approccio non allineato con le moderne pratiche di Laravel

Il nuovo componente `<x-page>` risolve questi problemi offrendo:

1. **Disaccoppiamento**: Indipendenza dal ThemeComposer
2. **Maggiore flessibilità**: Possibilità di specificare sezioni di contenuto specifiche
3. **Facilità di test**: Componente isolabile e testabile
4. **Modernità**: Allineamento con le best practices di Laravel e l'approccio a componenti

## Guida alla Migrazione

### 1. Identificare i Punti di Utilizzo

Cerca tutte le occorrenze del vecchio pattern nei file Blade:

```bash
# Cerca showPageContent
grep -r "showPageContent" --include="*.blade.php" /var/www/html/_bases/base_predict_fila5_mono/laravel

# Cerca showPageSidebarContent
grep -r "showPageSidebarContent" --include="*.blade.php" /var/www/html/_bases/base_predict_fila5_mono/laravel
```

### 2. Pattern di Migrazione

#### Pattern Principali da Sostituire:

| Vecchio Pattern | Nuovo Pattern |
|----------------|---------------|
| `{{ $_theme->showPageContent('articles') }}` | `<x-page side="content" slug="articles" />` |
| `{{ $_theme->showPageSidebarContent('articles') }}` | `<x-page side="sidebar" slug="articles" />` |
| `{!! $_theme->showPageContent('home') !!}` | `<x-page side="content" slug="home" />` |

### 3. Parametri del Nuovo Componente

Il componente `<x-page>` supporta i seguenti parametri:

| Parametro | Descrizione | Valori Possibili | Default |
|-----------|-------------|------------------|---------|
| `slug` | Identificatore della pagina | Qualsiasi slug valido | (Richiesto) |
| `side` | Sezione di contenuto da visualizzare | `content`, `sidebar`, `header`, `footer` | `content` |
| `lazy` | Caricamento lazy del contenuto | `true`, `false` | `false` |
| `debug` | Mostra informazioni di debug | `true`, `false` | `false` |
| `cache` | Abilita la cache del contenuto | `true`, `false` | `true` |

### 4. Esempi di Migrazione

#### Esempio 1: Contenuto Principale

**Prima:**
```blade
<div class="main-content">
    {{ $_theme->showPageContent('articles') }}
</div>
```

**Dopo:**
```blade
<div class="main-content">
    <x-page side="content" slug="articles" />
</div>
```

#### Esempio 2: Sidebar

**Prima:**
```blade
<aside class="sidebar">
    {{ $_theme->showPageSidebarContent('articles') }}
</aside>
```

**Dopo:**
```blade
<aside class="sidebar">
    <x-page side="sidebar" slug="articles" />
</aside>
```

#### Esempio 3: Layout Completo con Condizioni

**Prima:**
```blade
@if(!empty($page->sidebar_blocks))
    <div class="grid grid-cols-1 lg:grid-cols-[21.25rem,1fr] gap-4">
        <div class="space-y-6">
            {{ $_theme->showPageSidebarContent($page->slug) }}
        </div>
        {{ $_theme->showPageContent($page->slug) }}
    </div>
@else
    <div>
        {{ $_theme->showPageContent($page->slug) }}
    </div>
@endif
```

**Dopo:**
```blade
@if(!empty($page->sidebar_blocks))
    <div class="grid grid-cols-1 lg:grid-cols-[21.25rem,1fr] gap-4">
        <div class="space-y-6">
            <x-page side="sidebar" :slug="$page->slug" />
        </div>
        <x-page side="content" :slug="$page->slug" />
    </div>
@else
    <div>
        <x-page side="content" :slug="$page->slug" />
    </div>
@endif
```

### 5. File che Richiedono Migrazione

I seguenti file contengono ancora il vecchio pattern e devono essere aggiornati:

#### Temi:
- `laravel/Themes/TwentyOne/resources/views/home.blade.php`
- `laravel/Themes/TwentyOne/resources/views/pages/index.blade.php`
- `laravel/Themes/TwentyOne/resources/views/pages/pages/[slug].blade.php`
- `laravel/Themes/TwentyOne/resources/views/pages/show.blade.php`
- `laravel/Themes/Sixteen/resources/views/pages/pages/[slug].blade.php`
- `laravel/Themes/Sixteen/Resources_old*/views/pages/**/*.blade.php`

#### Moduli:
- `laravel/Modules/Blog/resources/views/articles/index.blade.php`
- `laravel/Modules/Blog/app/resources/views/articles/index.blade.php`
- `laravel/Modules/User/resources/views/pages/pages/[slug].blade.php`

### 6. Funzionalità Avanzate

Il componente `<x-page>` offre funzionalità avanzate non disponibili nel vecchio approccio:

#### Caricamento Lazy

```blade
<x-page side="content" slug="articles" lazy />
```

#### Debugging

```blade
<x-page side="content" slug="articles" :debug="true" />
```

#### Binding Dinamico dello Slug

```blade
<x-page side="content" :slug="$page->slug" />
```

### 7. Gestione della Retrocompatibilità

Per garantire una transizione graduale, i metodi `showPageContent()` e `showPageSidebarContent()` sono stati deprecati ma continuano a funzionare, generando un avviso di deprecazione nei log:

```php
/**
 * @deprecated Use <x-page side="content" /> component instead
 */
public function showPageContent(string $slug): Renderable
{
    trigger_deprecation('cms', '2.0', 'Use <x-page side="content" /> component instead.');
    // Implementazione esistente...
}

/**
 * @deprecated Use <x-page side="sidebar" /> component instead
 */
public function showPageSidebarContent(string $slug): Renderable
{
    trigger_deprecation('cms', '2.0', 'Use <x-page side="sidebar" /> component instead.');
    // Implementazione esistente...
}
```

## Vantaggi della Migrazione

1. **Codice più pulito e leggibile**: Sintassi dichiarativa dei componenti Blade
2. **Maggiore flessibilità**: Possibilità di specificare quale parte del contenuto visualizzare
3. **Migliore testabilità**: Componenti isolabili per test unitari
4. **Prestazioni migliori**: Supporto per caricamento lazy e caching
5. **Manutenibilità**: Allineamento con le moderne pratiche di Laravel
6. **Debug migliorato**: Informazioni di debug integrate nel componente

## Conclusione

La migrazione da `$_theme->showPageContent()` e `$_theme->showPageSidebarContent()` a `<x-page>` rappresenta un significativo miglioramento nell'architettura del progetto, allineandolo alle moderne pratiche di Laravel e offrendo maggiore flessibilità, manutenibilità e prestazioni.

Si raccomanda di completare questa migrazione in tutti i file del progetto per garantire coerenza e sfruttare appieno i vantaggi del nuovo approccio basato su componenti.

## Riferimenti

- [Documentazione Componenti Blade Laravel](https://laravel.com/docs/blade#components)
- [Componente Page](../../wiki/reference/raccolta-interfaccia-parte-a.md#page-953406614f)
- [Best Practices per il Rendering delle Pagine](../../wiki/reference/raccolta-conoscenza.md#page-rendering-361188c973)

## parcheggio/app/Filament/Blocks/Block.php.up

<!-- source: parcheggio/app/Filament/Blocks/Block.php.up -->

<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Blocks;

use Filament\Forms\Components\Builder\Block as FilamentBlock;
use Illuminate\Support\Str;

abstract class Block extends FilamentBlock
{
    protected static ?string $view = null;

    public static function make(?string $name = null): static
    {
        $name = $name ?? static::getDefaultName();

        return parent::make($name)
            ->schema(static::getSchema())
            ->view(static::getView());
    }

    abstract protected function getSchema(): array;

    protected static function getDefaultName(): string
    {
        return Str::snake(class_basename(static::class));
    }

    protected static function getView(): string
    {
        if (static::$view !== null) {
            return static::$view;
        }

        $name = Str::snake(class_basename(static::class));
        $name = str_replace('_block', '', $name);

        return "cms::components.blocks.{$name}";
    }

    protected static function getTranslationKeyPrefix(): string
    {
        $name = Str::snake(class_basename(static::class));
        $name = str_replace('_block', '', $name);

        return "cms::blocks.{$name}";
    }

    protected static function getLabel(): string
    {
        return __(static::getTranslationKeyPrefix() . '.label');
    }

    protected static function getFieldLabel(string $field): string
    {
        return __(static::getTranslationKeyPrefix() . '.fields.' . $field);
    }
}

## parcheggio/app/Filament/Blocks/block.php.up.variante-minuscola

<!-- source: parcheggio/app/Filament/Blocks/block.php.up.variante-minuscola -->

<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Blocks;

use Illuminate\Support\Str;
use Modules\Xot\Filament\Blocks\XotBaseBlock;

abstract class Block extends XotBaseBlock
{
    protected static ?string $view = null;

    public static function make(?string $name = null): static
    {
        $name = $name ?? static::getDefaultName();

        return parent::make($name)
            ->schema(static::getSchema())
            ->view(static::getView());
    }

    abstract protected function getSchema(): array;

    protected static function getDefaultName(): string
    {
        return Str::snake(class_basename(static::class));
    }

    protected static function getView(): string
    {
        if (static::$view !== null) {
            return static::$view;
        }

        $name = Str::snake(class_basename(static::class));
        $name = str_replace('_block', '', $name);

        return "cms::components.blocks.{$name}";
    }

    protected static function getTranslationKeyPrefix(): string
    {
        $name = Str::snake(class_basename(static::class));
        $name = str_replace('_block', '', $name);

        return "cms::blocks.{$name}";
    }

    protected static function getLabel(): string
    {
        return __(static::getTranslationKeyPrefix() . '.label');
    }

    protected static function getFieldLabel(string $field): string
    {
        return __(static::getTranslationKeyPrefix() . '.fields.' . $field);
    }
}

## prompts/theme.md

<!-- source: prompts/theme.md -->

---
title: "theme"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "theme"
issues: []
discussions: []
status: draft
---

# Theme

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

per sapere quale tema utilizza questo progetto devi leggere laravel/.env  la variabile APP_URL  vedi un dominio , devi togliere http:// o https:// , togliere anche wwww. e lasciare solo il dominio, poi explodere la stringa da "."  poi invertire l'array e poi unire con "/"  questo e' il nome della configurazione percio' devi andare a leggere base_path('config/<nome>/xra.php');
e qui trovi la variabile pub_theme  e qui c'e' scritto il nome del tema, che corrisponde al nome della cartella del tema in laravel/Themes/
aggiorna le cartelle docs dentro i moduli e dentro i temi, le tue rules, le tue memories, le tue skills, utilizzando gli indici in ottica dry + kiss, utilizza openviking installato globalmente, bmad, gsd , ralph loop e notebooklm


questo errore Vite manifest not found at: /var/www/_bases/base_fixcity_fila5/public_html/themes/<nome tema>/manifest.json 
si risolve andando in 
cd laravel/Themes/<nome tem>
composer update -W 
npm install
npm run build
# public_html/themes/<Tema> è un symlink a laravel/Themes/<Tema>/public: niente npm run copy (Modules/Xot/docs/wiki/concepts/public-html-symlink-assets.md)
capisci te i perche' 
utilizza openviking installato globalmente, bmad, gsd , ralph loop e notebooklm

## raw/overviews/.gitkeep

<!-- source: raw/overviews/.gitkeep -->

Duplicato esatto di raw/articles/.gitkeep (stesso sha256).

## routing-frontoffice.md

<!-- source: routing-frontoffice.md -->

---
title: "routing frontoffice"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "routing frontoffice"
issues: []
discussions: []
---

# Routing Frontoffice (Cms)

- Tutte le rotte pubbliche (homepage, pagine, login, prediction markets, ecc.) sono gestite tramite Folio e Volt.
- Non inserire MAI rotte frontoffice in routes/web.php.
- Per le regole generali vedere anche ../Xot/docs/routing-best-practices.mdc.

## routing-frontoffice.mdc

<!-- source: routing-frontoffice.mdc -->

---
module: theme
topic: routing-frontoffice
canonical: ../../../Themes/docs/shared-components/routing-frontoffice.md
---

See canonical documentation: ../../../Themes/docs/shared-components/routing-frontoffice.md

## sections/archive/header-language-avatar-implementation.md

<!-- source: sections/archive/header-language-avatar-implementation.md -->

---
title: "header language avatar implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language avatar implementation"
issues: []
discussions: []
---

# Implementazione del Selettore di Lingua e Avatar Utente nell'Header

## Collegamenti correlati
- [README modulo Cms](./readme.md)
- [Documentazione User](../../user/project_docs/header-language-avatar-implementation.md)
- [Documentazione Sezioni](./sections_structure.md)
- [Collegamenti Documentazione](/project_docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive come implementare nell'header della piattaforma:
Questo documento descrive come implementare nell'header di <main module>:
1. Un selettore di lingua
2. Un dropdown con l'avatar dell'utente contenente il link di logout

## Struttura Attuale dell'Header

L'header è gestito tramite:
- **Componente Blade**: `/Themes/One/resources/views/components/sections/header.blade.php`
- **Configurazione JSON**: `/config/local/tenant/database/content/sections/1.json`
- **Configurazione JSON**: `/config/local/<directory progetto>/database/content/sections/1.json`

Il componente header legge i blocchi dal file JSON e li renderizza in base alla lingua corrente. Attualmente l'header contiene:
- Un logo
- Un menu di navigazione
- Un blocco di azioni con pulsanti

## Implementazione del Selettore di Lingua

### 1. Creazione del Componente Blade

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

### 2. Aggiornamento del File JSON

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

## Implementazione del Dropdown Avatar Utente

### 1. Creazione del Componente Blade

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

### 2. Aggiornamento del File JSON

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

## Aggiornamento Completo del File JSON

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

## Considerazioni Importanti

1. **Localizzazione degli URL**: Tutti gli URL utilizzano `app()->getLocale()` per garantire che mantengano la lingua corrente.

2. **Componenti Filament**: Utilizziamo i componenti Blade nativi di Filament per garantire coerenza con il resto dell'applicazione.

3. **Accessibilità**: I componenti includono attributi ARIA e testo per screen reader.

4. **Responsive Design**: I componenti sono progettati per funzionare sia su desktop che su dispositivi mobili.

5. **Sicurezza**: Il form di logout utilizza il metodo POST con token CSRF per prevenire attacchi CSRF.

## Implementazione Tecnica

1. Creare i componenti Blade descritti sopra
2. Aggiornare il file JSON dell'header
3. Testare la funzionalità in diverse lingue
4. Verificare il comportamento per utenti autenticati e non autenticati

## Collegamenti Utili

- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Filament](https://filamentphp.com/docs) - Per i componenti UI
- [Documentazione Laravel Localization](https://laravel.com/project_docs/10.x/localization) - Per la gestione delle lingue

## sections/archive/header-language-selector-with-flags.md

<!-- source: sections/archive/header-language-selector-with-flags.md -->

---
title: "header language selector with flags"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "header language selector with flags"
issues: []
discussions: []
---

# Implementazione del Selettore di Lingua con Bandiere SVG

## Collegamenti correlati
- [README modulo Cms](../../README.md)
- [Documentazione User](/laravel/modules/user/project_docs/header-language-selector-with-flags.md)
- [Documentazione Sezioni](./sections_structure.md)
- [Best Practices Chiavi di Traduzione](/laravel/modules/lang/project_docs/translation_keys_best_practices.md)
- [Collegamenti Documentazione](/project_docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive come migliorare il selettore di lingua nell'header della piattaforma utilizzando le bandiere SVG disponibili nel modulo UI, rendendo il componente più visibile e accattivante.
Questo documento descrive come migliorare il selettore di lingua nell'header di <main module> utilizzando le bandiere SVG disponibili nel modulo UI, rendendo il componente più visibile e accattivante.

## Utilizzo delle Bandiere SVG

Le bandiere SVG sono disponibili in `/laravel/Modules/UI/resources/svg/flags` e sono autoregistrate come componenti Blade tramite il sistema di registrazione delle icone di Blade. Questo avviene grazie al metodo `registerBladeIcons()` nel `XotBaseServiceProvider`.

### Come Funziona la Registrazione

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

## Componente Selettore di Lingua Migliorato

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

### Aggiornamento del File JSON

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

## Esempio Visivo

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

## Considerazioni di Accessibilità

1. **Aria Labels**: Aggiunti attributi `aria-label` e `aria-hidden` per migliorare l'accessibilità
2. **Contrasto**: Utilizzato colori con contrasto sufficiente per il testo
3. **Feedback Visivo**: Evidenziazione della lingua corrente e degli elementi al passaggio del mouse
4. **Tastiera**: Il dropdown è navigabile tramite tastiera

## Implementazione Tecnica

1. Creare il componente Blade come descritto sopra
2. Aggiornare il file JSON dell'header per utilizzare il nuovo componente
3. Verificare che le bandiere SVG vengano caricate correttamente
4. Testare il selettore con diverse lingue

## Vantaggi dell'Utilizzo delle Bandiere SVG

1. **Maggiore Visibilità**: Le bandiere rendono il selettore di lingua immediatamente riconoscibile
2. **Migliore UX**: Fornisce un feedback visivo chiaro sulla lingua corrente e sulle opzioni disponibili
3. **Prestazioni**: Gli SVG sono leggeri e si ridimensionano perfettamente su qualsiasi dispositivo
4. **Coerenza**: Utilizza componenti già disponibili nel sistema

## Traduzioni Necessarie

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

## Collegamenti Utili

- [Documentazione Blade Icons](https://github.com/blade-ui-kit/blade-icons)
- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Accessibilità WAI-ARIA](https://www.w3.org/WAI/ARIA/apg/patterns/menubutton/)

## sections/archive/header-language-user-dropdown.md

<!-- source: sections/archive/header-language-user-dropdown.md -->

---
title: "header language user dropdown"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language user dropdown"
issues: []
discussions: []
---

# Implementazione del Selettore di Lingua e Dropdown Utente nell'Header

## Collegamenti correlati
- [Documentazione centrale](/project_docs/readme.md)
- [Collegamenti documentazione](/project_docs/collegamenti-documentazione.md)
- [Documentazione sezioni](/project_docs/sections.md)
- [Sezioni CMS](/laravel/modules/cms/project_docs/sections.md)
- [Sezioni Tema One](/laravel/themes/one/project_docs/sections/header-language-user-dropdown.md)
- [Implementazione Logout](/laravel/modules/user/project_docs/logout_blade_implementation.md)
- [Analisi Errore Logout](/laravel/modules/user/project_docs/logout_blade_error_analysis.md)
- [Errore Eventi Logout](/laravel/modules/user/project_docs/logout_event_error.md)

## Panoramica

Questo documento descrive l'implementazione di due nuovi componenti nell'header principale:

1. **Selettore di Lingua**: Permette all'utente di cambiare la lingua dell'interfaccia
2. **Dropdown Utente**: Mostra l'avatar dell'utente autenticato e contiene un menu con opzioni, incluso il logout

## Architettura dei Componenti

### Struttura dei Componenti

I componenti seguono un'architettura modulare standard:
I componenti seguono l'architettura modulare di <main module>:

1. **Definizione JSON**: I componenti sono definiti nel file JSON dell'header
2. **Componenti Blade**: Implementati come componenti Blade nel tema
3. **Integrazione**: Integrati con il sistema di autenticazione e localizzazione

### Responsabilità del Modulo CMS

Il modulo CMS è responsabile di:

1. Caricare il file JSON dell'header
2. Renderizzare i componenti dell'header
3. Gestire la localizzazione dei contenuti
4. Integrare i componenti con il tema attivo

## Implementazione dei Componenti Blade

### 1. Selettore di Lingua con SVG Bandiere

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

### 2. Dropdown Utente con Logout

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

## Integrazione con il Sistema di Autenticazione

Il componente Dropdown Utente si integra con il sistema di autenticazione di Laravel:

1. Verifica se l'utente è autenticato con la direttiva `@auth`
2. Mostra l'avatar e il nome dell'utente autenticato
3. Include un link al logout che utilizza il file `logout.blade.php` corretto

## Integrazione con il Sistema di Localizzazione

Il selettore di lingua si integra con il sistema di localizzazione:

1. Mostra la lingua corrente utilizzando `app()->getLocale()`
2. Genera URL localizzati mantenendo il percorso corrente
3. Segue la convenzione `/{locale}/{sezione}/{risorsa}` per gli URL

## Implementazione nel File JSON dell'Header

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

## Utilizzo dei Componenti SVG delle Bandiere

Per rendere il selettore di lingue più accattivante e visibile, utilizziamo i componenti SVG delle bandiere forniti dal modulo UI. Questi componenti sono autoregistrati e possono essere facilmente integrati nell'header.
Per rendere il selettore di lingue più accattivante e visibile, utilizziamo i componenti SVG delle bandiere forniti dal modulo UI di <main module>. Questi componenti sono autoregistrati e possono essere facilmente integrati nell'header.

### Vantaggi dei Componenti SVG

1. **Qualità Visiva**: Gli SVG sono vettoriali e mantengono la qualità a qualsiasi dimensione
2. **Personalizzazione**: Facile da personalizzare con classi CSS
3. **Prestazioni**: Gli SVG sono leggeri e non richiedono richieste HTTP aggiuntive
4. **Accessibilità**: Possibilità di aggiungere attributi di accessibilità
5. **Coerenza**: Utilizzo di componenti nativi del sistema
5. **Coerenza**: Utilizzo di componenti nativi di <main module>

### Sintassi di Utilizzo

```blade
<x-ui-flags.it class="h-5 w-5" />
<x-ui-flags.gb class="h-5 w-5" />
<x-ui-flags.fr class="h-5 w-5" />
```

Dove:
- `ui` è il prefisso del modulo (in minuscolo)
- `flags` è la sottodirectory all'interno della cartella `svg`
- `it`, `gb`, `fr` sono i codici ISO dei paesi

Per maggiori dettagli, consultare la [documentazione sui componenti SVG delle bandiere](/laravel/modules/ui/project_docs/flags_components.md).

## Considerazioni Tecniche

### Gestione della Sessione

Il componente Dropdown Utente deve essere compatibile con il sistema di gestione della sessione di Laravel:

1. Il link di logout deve inviare una richiesta GET al percorso `/logout`
2. Il file `logout.blade.php` deve gestire correttamente gli eventi di logout come descritto in [LOGOUT_EVENT_ERROR.md](/laravel/modules/user/project_docs/logout_event_error.md)

### Sicurezza

1. Verificare sempre se l'utente è autenticato prima di mostrare il dropdown utente
2. Utilizzare CSRF per le richieste POST (se applicabile)
3. Sanitizzare i dati dell'utente prima di visualizzarli

### Prestazioni

1. Utilizzare Alpine.js per la gestione dei dropdown lato client
2. Caricare le immagini delle bandiere e degli avatar in modo efficiente

## Conclusione

L'implementazione del selettore di lingua e del dropdown utente nell'header migliorerà significativamente l'esperienza utente, consentendo un facile cambio di lingua e un accesso rapido alle funzionalità relative all'utente, incluso il logout.

Questa implementazione segue le convenzioni standard per la gestione dei contenuti statici e l'integrazione con i sistemi di autenticazione e localizzazione.
Questa implementazione segue le convenzioni di <main module> per la gestione dei contenuti statici e l'integrazione con i sistemi di autenticazione e localizzazione.

Per i dettagli specifici sull'implementazione nel tema One, consultare la [documentazione del tema](/laravel/themes/one/project_docs/sections/header-language-user-dropdown.md).

## sections/header-language-avatar-implementation-1.md

<!-- source: sections/header-language-avatar-implementation-1.md -->

---
title: "header language avatar implementation 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language avatar implementation 1"
issues: []
discussions: []
---

# Implementazione del Selettore di Lingua e Avatar Utente nell'Header

## Collegamenti correlati
- [README modulo Cms](./readme.md)
- [Documentazione User](../../../User/docs/wiki/reference/raccolta-funzionalita.md#header-language-avatar-implementation-4edbe7348a)
- [Documentazione Sezioni](./sections_structure.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive come implementare nell'header della piattaforma:
1. Un selettore di lingua
2. Un dropdown con l'avatar dell'utente contenente il link di logout

## Struttura Attuale dell'Header

L'header è gestito tramite:
- **Componente Blade**: `/Themes/One/resources/views/components/sections/header.blade.php`
- **Configurazione JSON**: `/config/local/tenant/database/content/sections/1.json`

Il componente header legge i blocchi dal file JSON e li renderizza in base alla lingua corrente. Attualmente l'header contiene:
- Un logo
- Un menu di navigazione
- Un blocco di azioni con pulsanti

## Implementazione del Selettore di Lingua

### 1. Creazione del Componente Blade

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

### 2. Aggiornamento del File JSON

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

## Implementazione del Dropdown Avatar Utente

### 1. Creazione del Componente Blade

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

### 2. Aggiornamento del File JSON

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

## Aggiornamento Completo del File JSON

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

## Considerazioni Importanti

1. **Localizzazione degli URL**: Tutti gli URL utilizzano `app()->getLocale()` per garantire che mantengano la lingua corrente.

2. **Componenti Filament**: Utilizziamo i componenti Blade nativi di Filament per garantire coerenza con il resto dell'applicazione.

3. **Accessibilità**: I componenti includono attributi ARIA e testo per screen reader.

4. **Responsive Design**: I componenti sono progettati per funzionare sia su desktop che su dispositivi mobili.

5. **Sicurezza**: Il form di logout utilizza il metodo POST con token CSRF per prevenire attacchi CSRF.

## Implementazione Tecnica

1. Creare i componenti Blade descritti sopra
2. Aggiornare il file JSON dell'header
3. Testare la funzionalità in diverse lingue
4. Verificare il comportamento per utenti autenticati e non autenticati

## Collegamenti Utili

- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Filament](https://filamentphp.com/docs) - Per i componenti UI
- [Documentazione Laravel Localization](https://laravel.com/docs/10.x/localization) - Per la gestione delle lingue

## sections/header-language-avatar-implementation.md

<!-- source: sections/header-language-avatar-implementation.md -->

---
title: "header language avatar implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "header language avatar implementation"
issues: []
discussions: []
---

# Implementazione del Selettore di Lingua e Avatar Utente nell'Header

## Collegamenti correlati
- [README modulo Cms](./README.md)
- [Documentazione User](../wiki/reference/raccolta-funzionalita-parte-f.md#header-language-avatar-implementation-4006c5ac62)
- [Documentazione Sezioni](./sections_structure.md)
- [Collegamenti Documentazione](/project_docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive come implementare nell'header della piattaforma:
Questo documento descrive come implementare nell'header di <main module>:
1. Un selettore di lingua
2. Un dropdown con l'avatar dell'utente contenente il link di logout

## Struttura Attuale dell'Header

L'header è gestito tramite:
- **Componente Blade**: `/Themes/One/resources/views/components/sections/header.blade.php`
- **Configurazione JSON**: `/config/local/tenant/database/content/sections/1.json`
- **Configurazione JSON**: `/config/local/<directory progetto>/database/content/sections/1.json`

Il componente header legge i blocchi dal file JSON e li renderizza in base alla lingua corrente. Attualmente l'header contiene:
- Un logo
- Un menu di navigazione
- Un blocco di azioni con pulsanti

## Implementazione del Selettore di Lingua

### 1. Creazione del Componente Blade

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

### 2. Aggiornamento del File JSON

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

## Implementazione del Dropdown Avatar Utente

### 1. Creazione del Componente Blade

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

### 2. Aggiornamento del File JSON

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

## Aggiornamento Completo del File JSON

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

## Considerazioni Importanti

1. **Localizzazione degli URL**: Tutti gli URL utilizzano `app()->getLocale()` per garantire che mantengano la lingua corrente.

2. **Componenti Filament**: Utilizziamo i componenti Blade nativi di Filament per garantire coerenza con il resto dell'applicazione.

3. **Accessibilità**: I componenti includono attributi ARIA e testo per screen reader.

4. **Responsive Design**: I componenti sono progettati per funzionare sia su desktop che su dispositivi mobili.

5. **Sicurezza**: Il form di logout utilizza il metodo POST con token CSRF per prevenire attacchi CSRF.

## Implementazione Tecnica

1. Creare i componenti Blade descritti sopra
2. Aggiornare il file JSON dell'header
3. Testare la funzionalità in diverse lingue
4. Verificare il comportamento per utenti autenticati e non autenticati

## Collegamenti Utili

- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Filament](https://filamentphp.com/docs) - Per i componenti UI
- [Documentazione Laravel Localization](https://laravel.com/project_docs/10.x/localization) - Per la gestione delle lingue

## sections/header-language-avatar-implementation_1.md

<!-- source: sections/header-language-avatar-implementation_1.md -->

---
title: "header language avatar implementation 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "header language avatar implementation 1"
issues: []
discussions: []
---

# Implementazione del Selettore di Lingua e Avatar Utente nell'Header

## Collegamenti correlati
- [README modulo Cms](./README.md)
- [Documentazione User](../../../User/docs/wiki/reference/raccolta-funzionalita.md#header-language-avatar-implementation-4edbe7348a)
- [Documentazione Sezioni](./SECTIONS_STRUCTURE.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive come implementare nell'header della piattaforma:
1. Un selettore di lingua
2. Un dropdown con l'avatar dell'utente contenente il link di logout

## Struttura Attuale dell'Header

L'header è gestito tramite:
- **Componente Blade**: `/Themes/One/resources/views/components/sections/header.blade.php`
- **Configurazione JSON**: `/config/local/tenant/database/content/sections/1.json`

Il componente header legge i blocchi dal file JSON e li renderizza in base alla lingua corrente. Attualmente l'header contiene:
- Un logo
- Un menu di navigazione
- Un blocco di azioni con pulsanti

## Implementazione del Selettore di Lingua

### 1. Creazione del Componente Blade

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

### 2. Aggiornamento del File JSON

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

## Implementazione del Dropdown Avatar Utente

### 1. Creazione del Componente Blade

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

### 2. Aggiornamento del File JSON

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

## Aggiornamento Completo del File JSON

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

## Considerazioni Importanti

1. **Localizzazione degli URL**: Tutti gli URL utilizzano `app()->getLocale()` per garantire che mantengano la lingua corrente.

2. **Componenti Filament**: Utilizziamo i componenti Blade nativi di Filament per garantire coerenza con il resto dell'applicazione.

3. **Accessibilità**: I componenti includono attributi ARIA e testo per screen reader.

4. **Responsive Design**: I componenti sono progettati per funzionare sia su desktop che su dispositivi mobili.

5. **Sicurezza**: Il form di logout utilizza il metodo POST con token CSRF per prevenire attacchi CSRF.

## Implementazione Tecnica

1. Creare i componenti Blade descritti sopra
2. Aggiornare il file JSON dell'header
3. Testare la funzionalità in diverse lingue
4. Verificare il comportamento per utenti autenticati e non autenticati

## Collegamenti Utili

- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Filament](https://filamentphp.com/docs) - Per i componenti UI
- [Documentazione Laravel Localization](https://laravel.com/docs/10.x/localization) - Per la gestione delle lingue

## sections/header-language-avatar-implementation_2.md

<!-- source: sections/header-language-avatar-implementation_2.md -->

---
title: "header language avatar implementation 2"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "header language avatar implementation 2"
issues: []
discussions: []
---

# Implementazione del Selettore di Lingua e Avatar Utente nell'Header

## Collegamenti correlati
- [README modulo Cms](./README.md)
- [Documentazione User](../../User/project_docs/HEADER_LANGUAGE_AVATAR_IMPLEMENTATION.md)
- [Documentazione Sezioni](./SECTIONS_STRUCTURE.md)
- [Collegamenti Documentazione](/project_docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive come implementare nell'header della piattaforma:
Questo documento descrive come implementare nell'header di <main module>:
1. Un selettore di lingua
2. Un dropdown con l'avatar dell'utente contenente il link di logout

## Struttura Attuale dell'Header

L'header è gestito tramite:
- **Componente Blade**: `/Themes/One/resources/views/components/sections/header.blade.php`
- **Configurazione JSON**: `/config/local/tenant/database/content/sections/1.json`
- **Configurazione JSON**: `/config/local/<directory progetto>/database/content/sections/1.json`

Il componente header legge i blocchi dal file JSON e li renderizza in base alla lingua corrente. Attualmente l'header contiene:
- Un logo
- Un menu di navigazione
- Un blocco di azioni con pulsanti

## Implementazione del Selettore di Lingua

### 1. Creazione del Componente Blade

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

### 2. Aggiornamento del File JSON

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

## Implementazione del Dropdown Avatar Utente

### 1. Creazione del Componente Blade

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

### 2. Aggiornamento del File JSON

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

## Aggiornamento Completo del File JSON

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

## Considerazioni Importanti

1. **Localizzazione degli URL**: Tutti gli URL utilizzano `app()->getLocale()` per garantire che mantengano la lingua corrente.

2. **Componenti Filament**: Utilizziamo i componenti Blade nativi di Filament per garantire coerenza con il resto dell'applicazione.

3. **Accessibilità**: I componenti includono attributi ARIA e testo per screen reader.

4. **Responsive Design**: I componenti sono progettati per funzionare sia su desktop che su dispositivi mobili.

5. **Sicurezza**: Il form di logout utilizza il metodo POST con token CSRF per prevenire attacchi CSRF.

## Implementazione Tecnica

1. Creare i componenti Blade descritti sopra
2. Aggiornare il file JSON dell'header
3. Testare la funzionalità in diverse lingue
4. Verificare il comportamento per utenti autenticati e non autenticati

## Collegamenti Utili

- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Filament](https://filamentphp.com/docs) - Per i componenti UI
- [Documentazione Laravel Localization](https://laravel.com/project_docs/10.x/localization) - Per la gestione delle lingue

## sections/header-language-selector-with-flags-1.md

<!-- source: sections/header-language-selector-with-flags-1.md -->

---
title: "header language selector with flags 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language selector with flags 1"
issues: []
discussions: []
---

# Implementazione del Selettore di Lingua con Bandiere SVG

## Collegamenti correlati
- [README modulo Cms](../README.md)
- [Documentazione User](/laravel/Modules/User/docs/header_language_selector_with_flags.md)
- [Documentazione Sezioni](./sections_structure.md)
- [Best Practices Chiavi di Traduzione](/laravel/Modules/Lang/docs/translation_keys_best_practices.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive come migliorare il selettore di lingua nell'header della piattaforma utilizzando le bandiere SVG disponibili nel modulo UI, rendendo il componente più visibile e accattivante.

## Utilizzo delle Bandiere SVG

Le bandiere SVG sono disponibili in `/laravel/Modules/UI/resources/svg/flags` e sono autoregistrate come componenti Blade tramite il sistema di registrazione delle icone di Blade. Questo avviene grazie al metodo `registerBladeIcons()` nel `XotBaseServiceProvider`.

### Come Funziona la Registrazione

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

## Componente Selettore di Lingua Migliorato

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

### Aggiornamento del File JSON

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

## Esempio Visivo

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

## Considerazioni di Accessibilità

1. **Aria Labels**: Aggiunti attributi `aria-label` e `aria-hidden` per migliorare l'accessibilità
2. **Contrasto**: Utilizzato colori con contrasto sufficiente per il testo
3. **Feedback Visivo**: Evidenziazione della lingua corrente e degli elementi al passaggio del mouse
4. **Tastiera**: Il dropdown è navigabile tramite tastiera

## Implementazione Tecnica

1. Creare il componente Blade come descritto sopra
2. Aggiornare il file JSON dell'header per utilizzare il nuovo componente
3. Verificare che le bandiere SVG vengano caricate correttamente
4. Testare il selettore con diverse lingue

## Vantaggi dell'Utilizzo delle Bandiere SVG

1. **Maggiore Visibilità**: Le bandiere rendono il selettore di lingua immediatamente riconoscibile
2. **Migliore UX**: Fornisce un feedback visivo chiaro sulla lingua corrente e sulle opzioni disponibili
3. **Prestazioni**: Gli SVG sono leggeri e si ridimensionano perfettamente su qualsiasi dispositivo
4. **Coerenza**: Utilizza componenti già disponibili nel sistema

## Traduzioni Necessarie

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

## Collegamenti Utili

- [Documentazione Blade Icons](https://github.com/blade-ui-kit/blade-icons)
- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Accessibilità WAI-ARIA](https://www.w3.org/WAI/ARIA/apg/patterns/menubutton/)

## sections/header-language-selector-with-flags.md

<!-- source: sections/header-language-selector-with-flags.md -->

---
title: "header language selector with flags"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "header language selector with flags"
issues: []
discussions: []
---

# Implementazione del Selettore di Lingua con Bandiere SVG

## Collegamenti correlati
- [README modulo Cms](../README.md)
- [Documentazione User](/laravel/modules/user/project_docs/header_language_selector_with_flags.md)
- [Documentazione Sezioni](./sections_structure.md)
- [Best Practices Chiavi di Traduzione](/laravel/modules/lang/project_docs/translation_keys_best_practices.md)
- [Collegamenti Documentazione](/project_docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive come migliorare il selettore di lingua nell'header della piattaforma utilizzando le bandiere SVG disponibili nel modulo UI, rendendo il componente più visibile e accattivante.
Questo documento descrive come migliorare il selettore di lingua nell'header di <main module> utilizzando le bandiere SVG disponibili nel modulo UI, rendendo il componente più visibile e accattivante.

## Utilizzo delle Bandiere SVG

Le bandiere SVG sono disponibili in `/laravel/Modules/UI/resources/svg/flags` e sono autoregistrate come componenti Blade tramite il sistema di registrazione delle icone di Blade. Questo avviene grazie al metodo `registerBladeIcons()` nel `XotBaseServiceProvider`.

### Come Funziona la Registrazione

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

## Componente Selettore di Lingua Migliorato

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

### Aggiornamento del File JSON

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

## Esempio Visivo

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

## Considerazioni di Accessibilità

1. **Aria Labels**: Aggiunti attributi `aria-label` e `aria-hidden` per migliorare l'accessibilità
2. **Contrasto**: Utilizzato colori con contrasto sufficiente per il testo
3. **Feedback Visivo**: Evidenziazione della lingua corrente e degli elementi al passaggio del mouse
4. **Tastiera**: Il dropdown è navigabile tramite tastiera

## Implementazione Tecnica

1. Creare il componente Blade come descritto sopra
2. Aggiornare il file JSON dell'header per utilizzare il nuovo componente
3. Verificare che le bandiere SVG vengano caricate correttamente
4. Testare il selettore con diverse lingue

## Vantaggi dell'Utilizzo delle Bandiere SVG

1. **Maggiore Visibilità**: Le bandiere rendono il selettore di lingua immediatamente riconoscibile
2. **Migliore UX**: Fornisce un feedback visivo chiaro sulla lingua corrente e sulle opzioni disponibili
3. **Prestazioni**: Gli SVG sono leggeri e si ridimensionano perfettamente su qualsiasi dispositivo
4. **Coerenza**: Utilizza componenti già disponibili nel sistema

## Traduzioni Necessarie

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

## Collegamenti Utili

- [Documentazione Blade Icons](https://github.com/blade-ui-kit/blade-icons)
- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Accessibilità WAI-ARIA](https://www.w3.org/WAI/ARIA/apg/patterns/menubutton/)

## sections/header-language-selector-with-flags_1.md

<!-- source: sections/header-language-selector-with-flags_1.md -->

---
title: "header language selector with flags 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language selector with flags 1"
issues: []
discussions: []
---

# Implementazione del Selettore di Lingua con Bandiere SVG

## Collegamenti correlati
- [README modulo Cms](../README.md)
- [Documentazione User](/laravel/Modules/User/docs/header_language_selector_with_flags.md)
- [Documentazione Sezioni](./SECTIONS_STRUCTURE.md)
- [Best Practices Chiavi di Traduzione](/laravel/Modules/Lang/docs/translation_keys_best_practices.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive come migliorare il selettore di lingua nell'header della piattaforma utilizzando le bandiere SVG disponibili nel modulo UI, rendendo il componente più visibile e accattivante.

## Utilizzo delle Bandiere SVG

Le bandiere SVG sono disponibili in `/laravel/Modules/UI/resources/svg/flags` e sono autoregistrate come componenti Blade tramite il sistema di registrazione delle icone di Blade. Questo avviene grazie al metodo `registerBladeIcons()` nel `XotBaseServiceProvider`.

### Come Funziona la Registrazione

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

## Componente Selettore di Lingua Migliorato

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

### Aggiornamento del File JSON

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

## Esempio Visivo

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

## Considerazioni di Accessibilità

1. **Aria Labels**: Aggiunti attributi `aria-label` e `aria-hidden` per migliorare l'accessibilità
2. **Contrasto**: Utilizzato colori con contrasto sufficiente per il testo
3. **Feedback Visivo**: Evidenziazione della lingua corrente e degli elementi al passaggio del mouse
4. **Tastiera**: Il dropdown è navigabile tramite tastiera

## Implementazione Tecnica

1. Creare il componente Blade come descritto sopra
2. Aggiornare il file JSON dell'header per utilizzare il nuovo componente
3. Verificare che le bandiere SVG vengano caricate correttamente
4. Testare il selettore con diverse lingue

## Vantaggi dell'Utilizzo delle Bandiere SVG

1. **Maggiore Visibilità**: Le bandiere rendono il selettore di lingua immediatamente riconoscibile
2. **Migliore UX**: Fornisce un feedback visivo chiaro sulla lingua corrente e sulle opzioni disponibili
3. **Prestazioni**: Gli SVG sono leggeri e si ridimensionano perfettamente su qualsiasi dispositivo
4. **Coerenza**: Utilizza componenti già disponibili nel sistema

## Traduzioni Necessarie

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

## Collegamenti Utili

- [Documentazione Blade Icons](https://github.com/blade-ui-kit/blade-icons)
- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Accessibilità WAI-ARIA](https://www.w3.org/WAI/ARIA/apg/patterns/menubutton/)

## sections/header-language-selector-with-flags_2.md

<!-- source: sections/header-language-selector-with-flags_2.md -->

---
title: "header language selector with flags 2"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "header language selector with flags 2"
issues: []
discussions: []
---

# Implementazione del Selettore di Lingua con Bandiere SVG

## Collegamenti correlati
- [README modulo Cms](../README.md)
- [Documentazione User](/laravel/Modules/User/project_docs/HEADER_LANGUAGE_SELECTOR_WITH_FLAGS.md)
- [Documentazione Sezioni](./SECTIONS_STRUCTURE.md)
- [Best Practices Chiavi di Traduzione](/laravel/Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
- [Collegamenti Documentazione](/project_docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive come migliorare il selettore di lingua nell'header della piattaforma utilizzando le bandiere SVG disponibili nel modulo UI, rendendo il componente più visibile e accattivante.
Questo documento descrive come migliorare il selettore di lingua nell'header di <main module> utilizzando le bandiere SVG disponibili nel modulo UI, rendendo il componente più visibile e accattivante.

## Utilizzo delle Bandiere SVG

Le bandiere SVG sono disponibili in `/laravel/Modules/UI/resources/svg/flags` e sono autoregistrate come componenti Blade tramite il sistema di registrazione delle icone di Blade. Questo avviene grazie al metodo `registerBladeIcons()` nel `XotBaseServiceProvider`.

### Come Funziona la Registrazione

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

## Componente Selettore di Lingua Migliorato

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

### Aggiornamento del File JSON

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

## Esempio Visivo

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

## Considerazioni di Accessibilità

1. **Aria Labels**: Aggiunti attributi `aria-label` e `aria-hidden` per migliorare l'accessibilità
2. **Contrasto**: Utilizzato colori con contrasto sufficiente per il testo
3. **Feedback Visivo**: Evidenziazione della lingua corrente e degli elementi al passaggio del mouse
4. **Tastiera**: Il dropdown è navigabile tramite tastiera

## Implementazione Tecnica

1. Creare il componente Blade come descritto sopra
2. Aggiornare il file JSON dell'header per utilizzare il nuovo componente
3. Verificare che le bandiere SVG vengano caricate correttamente
4. Testare il selettore con diverse lingue

## Vantaggi dell'Utilizzo delle Bandiere SVG

1. **Maggiore Visibilità**: Le bandiere rendono il selettore di lingua immediatamente riconoscibile
2. **Migliore UX**: Fornisce un feedback visivo chiaro sulla lingua corrente e sulle opzioni disponibili
3. **Prestazioni**: Gli SVG sono leggeri e si ridimensionano perfettamente su qualsiasi dispositivo
4. **Coerenza**: Utilizza componenti già disponibili nel sistema

## Traduzioni Necessarie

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

## Collegamenti Utili

- [Documentazione Blade Icons](https://github.com/blade-ui-kit/blade-icons)
- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Accessibilità WAI-ARIA](https://www.w3.org/WAI/ARIA/apg/patterns/menubutton/)

## sections/header-language-user-dropdown-1.md

<!-- source: sections/header-language-user-dropdown-1.md -->

---
title: "header language user dropdown 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language user dropdown 1"
issues: []
discussions: []
---

# Implementazione del Selettore di Lingua e Dropdown Utente nell'Header

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Documentazione sezioni](/docs/sections.md)
- [Sezioni CMS](/laravel/Modules/Cms/docs/sections.md)
- [Sezioni Tema One](/laravel/themes/one/docs/sections/header_language_user_dropdown.md)
- [Implementazione Logout](/laravel/Modules/User/docs/logout_blade_implementation.md)
- [Analisi Errore Logout](/laravel/Modules/User/docs/logout_blade_error_analysis.md)
- [Errore Eventi Logout](/laravel/Modules/User/docs/logout_event_error.md)

## Panoramica

Questo documento descrive l'implementazione di due nuovi componenti nell'header principale:

1. **Selettore di Lingua**: Permette all'utente di cambiare la lingua dell'interfaccia
2. **Dropdown Utente**: Mostra l'avatar dell'utente autenticato e contiene un menu con opzioni, incluso il logout

## Architettura dei Componenti

### Struttura dei Componenti

I componenti seguono un'architettura modulare standard:

1. **Definizione JSON**: I componenti sono definiti nel file JSON dell'header
2. **Componenti Blade**: Implementati come componenti Blade nel tema
3. **Integrazione**: Integrati con il sistema di autenticazione e localizzazione

### Responsabilità del Modulo CMS

Il modulo CMS è responsabile di:

1. Caricare il file JSON dell'header
2. Renderizzare i componenti dell'header
3. Gestire la localizzazione dei contenuti
4. Integrare i componenti con il tema attivo

## Implementazione dei Componenti Blade

### 1. Selettore di Lingua con SVG Bandiere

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

### 2. Dropdown Utente con Logout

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

## Integrazione con il Sistema di Autenticazione

Il componente Dropdown Utente si integra con il sistema di autenticazione di Laravel:

1. Verifica se l'utente è autenticato con la direttiva `@auth`
2. Mostra l'avatar e il nome dell'utente autenticato
3. Include un link al logout che utilizza il file `logout.blade.php` corretto

## Integrazione con il Sistema di Localizzazione

Il selettore di lingua si integra con il sistema di localizzazione:

1. Mostra la lingua corrente utilizzando `app()->getLocale()`
2. Genera URL localizzati mantenendo il percorso corrente
3. Segue la convenzione `/{locale}/{sezione}/{risorsa}` per gli URL

## Implementazione nel File JSON dell'Header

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

## Utilizzo dei Componenti SVG delle Bandiere

Per rendere il selettore di lingue più accattivante e visibile, utilizziamo i componenti SVG delle bandiere forniti dal modulo UI. Questi componenti sono autoregistrati e possono essere facilmente integrati nell'header.

### Vantaggi dei Componenti SVG

1. **Qualità Visiva**: Gli SVG sono vettoriali e mantengono la qualità a qualsiasi dimensione
2. **Personalizzazione**: Facile da personalizzare con classi CSS
3. **Prestazioni**: Gli SVG sono leggeri e non richiedono richieste HTTP aggiuntive
4. **Accessibilità**: Possibilità di aggiungere attributi di accessibilità
5. **Coerenza**: Utilizzo di componenti nativi del sistema

### Sintassi di Utilizzo

```blade
<x-ui-flags.it class="h-5 w-5" />
<x-ui-flags.gb class="h-5 w-5" />
<x-ui-flags.fr class="h-5 w-5" />
```

Dove:
- `ui` è il prefisso del modulo (in minuscolo)
- `flags` è la sottodirectory all'interno della cartella `svg`
- `it`, `gb`, `fr` sono i codici ISO dei paesi

Per maggiori dettagli, consultare la [documentazione sui componenti SVG delle bandiere](/laravel/modules/ui/docs/flags_components.md).

## Considerazioni Tecniche

### Gestione della Sessione

Il componente Dropdown Utente deve essere compatibile con il sistema di gestione della sessione di Laravel:

1. Il link di logout deve inviare una richiesta GET al percorso `/logout`
2. Il file `logout.blade.php` deve gestire correttamente gli eventi di logout come descritto in [LOGOUT_EVENT_ERROR.md](/laravel/Modules/User/docs/logout_event_error.md)

### Sicurezza

1. Verificare sempre se l'utente è autenticato prima di mostrare il dropdown utente
2. Utilizzare CSRF per le richieste POST (se applicabile)
3. Sanitizzare i dati dell'utente prima di visualizzarli

### Prestazioni

1. Utilizzare Alpine.js per la gestione dei dropdown lato client
2. Caricare le immagini delle bandiere e degli avatar in modo efficiente

## Conclusione

L'implementazione del selettore di lingua e del dropdown utente nell'header migliorerà significativamente l'esperienza utente, consentendo un facile cambio di lingua e un accesso rapido alle funzionalità relative all'utente, incluso il logout.

Questa implementazione segue le convenzioni standard per la gestione dei contenuti statici e l'integrazione con i sistemi di autenticazione e localizzazione.

Per i dettagli specifici sull'implementazione nel tema One, consultare la [documentazione del tema](/laravel/themes/one/docs/sections/header_language_user_dropdown.md).

## sections/header-language-user-dropdown_1.md

<!-- source: sections/header-language-user-dropdown_1.md -->

---
title: "header language user dropdown 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language user dropdown 1"
issues: []
discussions: []
---

# Implementazione del Selettore di Lingua e Dropdown Utente nell'Header

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Documentazione sezioni](/docs/sections.md)
- [Sezioni CMS](/laravel/Modules/Cms/docs/sections.md)
- [Sezioni Tema One](/laravel/Themes/One/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)
- [Implementazione Logout](/laravel/Modules/User/docs/logout_blade_implementation.md)
- [Analisi Errore Logout](/laravel/Modules/User/docs/logout_blade_error_analysis.md)
- [Errore Eventi Logout](/laravel/Modules/User/docs/logout_event_error.md)

## Panoramica

Questo documento descrive l'implementazione di due nuovi componenti nell'header principale:

1. **Selettore di Lingua**: Permette all'utente di cambiare la lingua dell'interfaccia
2. **Dropdown Utente**: Mostra l'avatar dell'utente autenticato e contiene un menu con opzioni, incluso il logout

## Architettura dei Componenti

### Struttura dei Componenti

I componenti seguono un'architettura modulare standard:

1. **Definizione JSON**: I componenti sono definiti nel file JSON dell'header
2. **Componenti Blade**: Implementati come componenti Blade nel tema
3. **Integrazione**: Integrati con il sistema di autenticazione e localizzazione

### Responsabilità del Modulo CMS

Il modulo CMS è responsabile di:

1. Caricare il file JSON dell'header
2. Renderizzare i componenti dell'header
3. Gestire la localizzazione dei contenuti
4. Integrare i componenti con il tema attivo

## Implementazione dei Componenti Blade

### 1. Selettore di Lingua con SVG Bandiere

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

### 2. Dropdown Utente con Logout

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

## Integrazione con il Sistema di Autenticazione

Il componente Dropdown Utente si integra con il sistema di autenticazione di Laravel:

1. Verifica se l'utente è autenticato con la direttiva `@auth`
2. Mostra l'avatar e il nome dell'utente autenticato
3. Include un link al logout che utilizza il file `logout.blade.php` corretto

## Integrazione con il Sistema di Localizzazione

Il selettore di lingua si integra con il sistema di localizzazione:

1. Mostra la lingua corrente utilizzando `app()->getLocale()`
2. Genera URL localizzati mantenendo il percorso corrente
3. Segue la convenzione `/{locale}/{sezione}/{risorsa}` per gli URL

## Implementazione nel File JSON dell'Header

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

## Utilizzo dei Componenti SVG delle Bandiere

Per rendere il selettore di lingue più accattivante e visibile, utilizziamo i componenti SVG delle bandiere forniti dal modulo UI. Questi componenti sono autoregistrati e possono essere facilmente integrati nell'header.

### Vantaggi dei Componenti SVG

1. **Qualità Visiva**: Gli SVG sono vettoriali e mantengono la qualità a qualsiasi dimensione
2. **Personalizzazione**: Facile da personalizzare con classi CSS
3. **Prestazioni**: Gli SVG sono leggeri e non richiedono richieste HTTP aggiuntive
4. **Accessibilità**: Possibilità di aggiungere attributi di accessibilità
5. **Coerenza**: Utilizzo di componenti nativi del sistema

### Sintassi di Utilizzo

```blade
<x-ui-flags.it class="h-5 w-5" />
<x-ui-flags.gb class="h-5 w-5" />
<x-ui-flags.fr class="h-5 w-5" />
```

Dove:
- `ui` è il prefisso del modulo (in minuscolo)
- `flags` è la sottodirectory all'interno della cartella `svg`
- `it`, `gb`, `fr` sono i codici ISO dei paesi

Per maggiori dettagli, consultare la [documentazione sui componenti SVG delle bandiere](/laravel/Modules/UI/docs/FLAGS_COMPONENTS.md).

## Considerazioni Tecniche

### Gestione della Sessione

Il componente Dropdown Utente deve essere compatibile con il sistema di gestione della sessione di Laravel:

1. Il link di logout deve inviare una richiesta GET al percorso `/logout`
2. Il file `logout.blade.php` deve gestire correttamente gli eventi di logout come descritto in [LOGOUT_EVENT_ERROR.md](/laravel/Modules/User/docs/logout_event_error.md)

### Sicurezza

1. Verificare sempre se l'utente è autenticato prima di mostrare il dropdown utente
2. Utilizzare CSRF per le richieste POST (se applicabile)
3. Sanitizzare i dati dell'utente prima di visualizzarli

### Prestazioni

1. Utilizzare Alpine.js per la gestione dei dropdown lato client
2. Caricare le immagini delle bandiere e degli avatar in modo efficiente

## Conclusione

L'implementazione del selettore di lingua e del dropdown utente nell'header migliorerà significativamente l'esperienza utente, consentendo un facile cambio di lingua e un accesso rapido alle funzionalità relative all'utente, incluso il logout.

Questa implementazione segue le convenzioni standard per la gestione dei contenuti statici e l'integrazione con i sistemi di autenticazione e localizzazione.

Per i dettagli specifici sull'implementazione nel tema One, consultare la [documentazione del tema](/laravel/Themes/One/docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md).

## sections/header-language-user-dropdown_2.md

<!-- source: sections/header-language-user-dropdown_2.md -->

---
title: "header language user dropdown 2"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "header language user dropdown 2"
issues: []
discussions: []
---

# Implementazione del Selettore di Lingua e Dropdown Utente nell'Header

## Collegamenti correlati
- [Documentazione centrale](/project_docs/README.md)
- [Collegamenti documentazione](/project_docs/collegamenti-documentazione.md)
- [Documentazione sezioni](/project_docs/sections.md)
- [Sezioni CMS](/laravel/Modules/Cms/project_docs/sections.md)
- [Sezioni Tema One](/laravel/Themes/One/project_docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)
- [Implementazione Logout](/laravel/Modules/User/project_docs/LOGOUT_BLADE_IMPLEMENTATION.md)
- [Analisi Errore Logout](/laravel/Modules/User/project_docs/LOGOUT_BLADE_ERROR_ANALYSIS.md)
- [Errore Eventi Logout](/laravel/Modules/User/project_docs/LOGOUT_EVENT_ERROR.md)

## Panoramica

Questo documento descrive l'implementazione di due nuovi componenti nell'header principale:

1. **Selettore di Lingua**: Permette all'utente di cambiare la lingua dell'interfaccia
2. **Dropdown Utente**: Mostra l'avatar dell'utente autenticato e contiene un menu con opzioni, incluso il logout

## Architettura dei Componenti

### Struttura dei Componenti

I componenti seguono un'architettura modulare standard:
I componenti seguono l'architettura modulare di <main module>:

1. **Definizione JSON**: I componenti sono definiti nel file JSON dell'header
2. **Componenti Blade**: Implementati come componenti Blade nel tema
3. **Integrazione**: Integrati con il sistema di autenticazione e localizzazione

### Responsabilità del Modulo CMS

Il modulo CMS è responsabile di:

1. Caricare il file JSON dell'header
2. Renderizzare i componenti dell'header
3. Gestire la localizzazione dei contenuti
4. Integrare i componenti con il tema attivo

## Implementazione dei Componenti Blade

### 1. Selettore di Lingua con SVG Bandiere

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

### 2. Dropdown Utente con Logout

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

## Integrazione con il Sistema di Autenticazione

Il componente Dropdown Utente si integra con il sistema di autenticazione di Laravel:

1. Verifica se l'utente è autenticato con la direttiva `@auth`
2. Mostra l'avatar e il nome dell'utente autenticato
3. Include un link al logout che utilizza il file `logout.blade.php` corretto

## Integrazione con il Sistema di Localizzazione

Il selettore di lingua si integra con il sistema di localizzazione:

1. Mostra la lingua corrente utilizzando `app()->getLocale()`
2. Genera URL localizzati mantenendo il percorso corrente
3. Segue la convenzione `/{locale}/{sezione}/{risorsa}` per gli URL

## Implementazione nel File JSON dell'Header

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

## Utilizzo dei Componenti SVG delle Bandiere

Per rendere il selettore di lingue più accattivante e visibile, utilizziamo i componenti SVG delle bandiere forniti dal modulo UI. Questi componenti sono autoregistrati e possono essere facilmente integrati nell'header.
Per rendere il selettore di lingue più accattivante e visibile, utilizziamo i componenti SVG delle bandiere forniti dal modulo UI di <main module>. Questi componenti sono autoregistrati e possono essere facilmente integrati nell'header.

### Vantaggi dei Componenti SVG

1. **Qualità Visiva**: Gli SVG sono vettoriali e mantengono la qualità a qualsiasi dimensione
2. **Personalizzazione**: Facile da personalizzare con classi CSS
3. **Prestazioni**: Gli SVG sono leggeri e non richiedono richieste HTTP aggiuntive
4. **Accessibilità**: Possibilità di aggiungere attributi di accessibilità
5. **Coerenza**: Utilizzo di componenti nativi del sistema
5. **Coerenza**: Utilizzo di componenti nativi di <main module>

### Sintassi di Utilizzo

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

## Considerazioni Tecniche

### Gestione della Sessione

Il componente Dropdown Utente deve essere compatibile con il sistema di gestione della sessione di Laravel:

1. Il link di logout deve inviare una richiesta GET al percorso `/logout`
2. Il file `logout.blade.php` deve gestire correttamente gli eventi di logout come descritto in [LOGOUT_EVENT_ERROR.md](/laravel/Modules/User/project_docs/LOGOUT_EVENT_ERROR.md)

### Sicurezza

1. Verificare sempre se l'utente è autenticato prima di mostrare il dropdown utente
2. Utilizzare CSRF per le richieste POST (se applicabile)
3. Sanitizzare i dati dell'utente prima di visualizzarli

### Prestazioni

1. Utilizzare Alpine.js per la gestione dei dropdown lato client
2. Caricare le immagini delle bandiere e degli avatar in modo efficiente

## Conclusione

L'implementazione del selettore di lingua e del dropdown utente nell'header migliorerà significativamente l'esperienza utente, consentendo un facile cambio di lingua e un accesso rapido alle funzionalità relative all'utente, incluso il logout.

Questa implementazione segue le convenzioni standard per la gestione dei contenuti statici e l'integrazione con i sistemi di autenticazione e localizzazione.
Questa implementazione segue le convenzioni di <main module> per la gestione dei contenuti statici e l'integrazione con i sistemi di autenticazione e localizzazione.

Per i dettagli specifici sull'implementazione nel tema One, consultare la [documentazione del tema](/laravel/Themes/One/project_docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md).

## source/_layouts/master.blade.php

<!-- source: source/_layouts/master.blade.php -->

---
module: theme
topic: master.blade
canonical: ../../../../../Themes/docs/shared-components/master.blade.php.stub
---

See canonical documentation: ../../../../../Themes/docs/shared-components/master.blade.php.stub

## source/_nav/menu-item-tree.blade.php

<!-- source: source/_nav/menu-item-tree.blade.php -->

---
module: theme
topic: menu-item-tree.blade
canonical: ../../../../../Themes/docs/shared-components/menu-item-tree.blade.php.stub
---

See canonical documentation: ../../../../../Themes/docs/shared-components/menu-item-tree.blade.php.stub

## source/_nav/menu-tree.blade.php

<!-- source: source/_nav/menu-tree.blade.php -->

---
module: theme
topic: menu-tree.blade
canonical: ../../../../../Themes/docs/shared-components/menu-tree.blade.php.stub
---

See canonical documentation: ../../../../../Themes/docs/shared-components/menu-tree.blade.php.stub

## stories/0024-head-sixteen-layout-migration.story.md

<!-- source: stories/0024-head-sixteen-layout-migration.story.md -->

---
title: "[STORY] Head SEO del tema Sixteen sul componente Cms"
type: story
module: Cms
status: in-progress
priority: high
created: 2026-11-11
updated: 2026-11-26
tags: [bmad, ecc, seo, head, laravel-head, theme-sixteen, migration, parity]
related:
  - "0025-head-sixteen-parity-closeout.story.md"
  - "../seo-head-architecture.md"
  - "seo-head-component.story.md"
  - "../../../../Themes/Sixteen/docs/stories/0037-auth-components-regression-restore.story.md"
issues: []
discussions: ["https://github.com/laraxot/theme_sixteen_fila5/discussions/93", "https://github.com/laraxot/theme_sixteen_fila5/discussions/95"]
---

# [STORY] Head SEO del tema Sixteen sul componente Cms

**Discussioni:** [#93](https://github.com/laraxot/theme_sixteen_fila5/discussions/93) (decisioni D-1..D-7 della migrazione) · [#95](https://github.com/laraxot/theme_sixteen_fila5/discussions/95) (diff di parità misurato su 128 URL e decisioni dell'audit anonimo; la D-7 resta aperta lì e qui).

## Scopo

Sostituire l'`<head>` HTML scritto a mano nel layout principale del tema Sixteen
con il componente `<x-cms::head>` (modulo Cms, già basato su `laravel/head`),
mantenendo **la stessa visualizzazione** e senza perdere nessuna funzionalità SEO
o di boot già presente. Il layout resta responsabile solo del body e degli stack;
tutto il markup `<head>` diventa responsabilità del modulo Cms, come già avviene
per il tema Two (`Themes/Two/resources/views/layouts/base.blade.php`).

Richiesta utente: «al posto di [head inline] dobbiamo utilizzare il componente
Head del modulo Cms, e dentro il componente Head del modulo Cms dobbiamo
utilizzare al meglio laravel/head, mantenere la stessa visualizzazione».

## Perché (il senso)

Oggi il FO ha **quattro teste diverse** e la SEO è duplicata:

| File | Stato | Note |
|---|---|---|
| `Themes/Sixteen/resources/views/components/layouts/main.blade.php` | da migrare | head completo: meta, OG, Twitter, JSON-LD home, canonical/hreflang via `x-layouts.seo-links`, FOUC guard, bootstrap Alpine `mobileMenu`, dark-mode, Vite, Livewire/Filament styles |
| `components/layouts/auth.blade.php` | da valutare | head AGID diverso (theme-color `#0066CC`, `noindex,nofollow`, CSS custom) — prop `themeColor` esiste, robots noindex coperto dalla policy Cms per path `auth/*` |
| `mobile/layout.blade.php` | da valutare | head minimale PWA (theme-color, apple-mobile-web-app) — shell mobile, probabilmente fuori scope |
| `offline.blade.php` | da escludere | deve funzionare offline: usa `asset()` e non può dipendere dal rendering Vite/Cms |

Tutti i layout pubblici convergono su `layouts.main` (`components/layouts/app`,
`app01`, `test`, `design-comuni-bare`, `layouts/app` lo wrappano), quindi
**un solo punto di cambiamento** copre home, pagine CMS, listing, area
personale e test.

Il tema ha anche una action SEO propria, `ResolvePageHeadAction`
(DCP-288: titolo con brand, `noindex` su path privati, `og:locale` regionale)
usata solo da `main.blade.php`. Il modulo Cms ha già i resolver equivalenti e
più ricchi (`ComposeDocumentTitleAction`, `GetRobotsPolicyAction`,
`GetHreflangAlternatesAction`, `GetPageDescriptionAction`,
`BuildHeadSchemaAction`). La migrazione elimina una seconda verità SEO.

### Decisione superata da rivedere

`Themes/Sixteen/docs/wiki/concepts/document-shell.md` (decision, 2026-11-09)
recita: «Sixteen **non usa** `<x-cms::head />` / `<x-cms::foot />`: è un tema
autonomo con document shell proprio». La richiesta utente ribalta questa
decisione: Sixteen converge su `cms::head` come TwentyOne, mantenendo body e
stack propri. In fase 4 il doc va riscritto come decisione revisionata
(motivazione: SSoT SEO in Cms, `laravel/head`, parità già garantita dai
resolver del modulo) — non cancellato: la storia delle decisioni resta.

## Cosa fa il componente Cms oggi (verificato nel codice)

`Modules/Cms/app/View/Components/Head.php` + `resources/views/components/head.blade.php`:

- titolo con brand (`ComposeDocumentTitleAction`), description (prop → pagina CMS → sito → meta), robots policy, OG/Twitter (`summary_large_image` se immagine social), canonical, hreflang alternates, JSON-LD (`Organization`+`WebSite` home, entità pagina+`BreadcrumbList` interne), favicon/apple-touch/manifest, theme-color (prop `themeColor`, default `#0f2b46`), `@head` di laravel/head, csrf-token, `[x-cloak]`, dark-mode boot, `@livewireStyles`/`@filamentStyles`, `@vite` theme-aware (`themes/{pubTheme}`), `@stack('head')`/`@stack('styles')`.
- Registrato come `<x-cms::head>` (`CmsServiceProvider`).

## Gap di parità da chiudere prima/durante l'implementazione

1. **`?page=N` nel canonical/hreflang** — REGRESSIONE reale: `x-layouts.seo-links`
   preserva `?page=2` nel canonical e nelle alternate (FO-6-25, DCP-288: ogni
   pagina di elenco è una pagina a sé). `Head::canonicalUrl()` usa solo
   `request()->path()` e perde la query. → Estendere il resolver Cms
   (`canonicalUrl`/`GetHreflangAlternatesAction`) per conservare il solo
   parametro `page` (intero ≥2), oppure verificare che `GetCmsPageAction`
   copra già il caso. Cambia codice del modulo Cms: serve story/test nel modulo.
2. **theme-color** — Sixteen usa `#007a52` (main/mobile) vs default Cms
   `#0f2b46`. → passare `theme-color="#007a52"` (prop esistente).
3. **FOUC guard `#sixteen-critical-fouc`** — CSS critico anti-trasparenza
   hero, specifico del tema. → spostare in `@push('head')` (lo stack esiste
   nella view `cms::components.head`, dopo Vite: le regole `!important`
   restano efficaci).
4. **Bootstrap Alpine `mobileMenu`** — listener `alpine:init` inline nel
   `<head>`; deve restare dentro `<head>` prima del body. → `@push('head')`.
5. **Dark-mode script e `[x-cloak]`** — già duplicati nella view Cms: rimuovere
   le copie dal layout Sixteen (DRY).
6. **Title/description/robots** — verificare parità output tra
   `ResolvePageHeadAction` e i resolver Cms su: home, pagina CMS, `auth/*`,
   `area-personale/*`, `tests/*`, `tickets/*`, `?page=2`. Se il Cms produce
   titoli/robots diversi ma corretti, la SSoT diventa il Cms (documentare la
   divergenza nel report). `ResolvePageHeadAction` + `PageHeadData` +
   `ResolvePageHeadActionTest` diventano dead code → rimozione in fase 2
   (forward-only, con test aggiornati).
7. **`auth.blade.php`** — head AGID distinto; valutare se `<x-cms::head>` con
   prop appropriate basta o se il layout resta custom (è `noindex` comunque).
   Decisione registrata nella story, non bloccante per la fase 1.
8. **`mobile/layout` / `offline`** — fuori scope fase 1 (documentare perché).

## Piano di implementazione (fasi)

- **Fase 0 — docs (questa story)**: inventario, gap, criteri di parità.
- **Fase 1 — Cms**: estendere canonical/hreflang con `?page` (se serve) + test
  Pest nel modulo; nessuna breaking change per Two.
- **Fase 2 — Sixteen**: `layouts/main.blade.php` emette
  `<x-layouts.main>` → dentro, `<x-cms::head :title="$title" :description="$description" :homepage="$bodyPage === 'homepage'" theme-color="#007a52" />`
  + `@push('head')` per FOUC guard e bootstrap Alpine; rimozione del markup SEO
  duplicato e di `ResolvePageHeadAction` se dead.
- **Fase 3 — verifica parità**: screenshot/DOM diff di `<head>` prima/dopo su
  pagine rappresentative via Playwright/Puppeteer; curl sweep status code;
  Pest mirati; `view:cache` exit 0; PHPStan zero.
- **Fase 4 — docs**: aggiornare `seo-head-architecture.md` (sezione adozione
  Sixteen), docs del tema (`document-shell.md`, wiki concepts), README modulare
  se richiesto; registrare nel report le divergenze volute.

## Verifica (acceptance)

- [ ] `php artisan view:cache` exit 0
- [ ] `curl` 200 su: `/it`, `/it/accessibilita`, una pagina CMS interna,
      una listing `?page=2`, `/it/auth/login`, `/it/tests`, una pagina
      `area-personale` (login)
- [ ] `<head>` renderizzato contiene: un solo title, description, robots
      corretti per path privato, canonical + hreflang (con `?page` preservato),
      OG/Twitter, theme-color `#007a52`, JSON-LD homepage, favicon/manifest se presenti
- [ ] Nessun tag SEO duplicato (`canonical`, `og:*`, `twitter:*`, `title`)
- [ ] Dark mode, FOUC guard, menu mobile Alpine funzionanti (Playwright)
- [ ] Pest: test Cms per `?page` canonical; test Sixteen aggiornati;
      PHPStan zero errori
- [ ] Parità visiva: nessuna differenza di rendering body (solo `<head>` cambia)
- [ ] `Themes/Sixteen/docs/wiki/concepts/document-shell.md` aggiornato come
      decisione revisionata; `seo-head-architecture.md` con sezione adozione
      Sixteen

## Non-obiettivi

- Non si toccano `offline.blade.php` e `mobile/layout.blade.php` in fase 1.
- Non si installano pacchetti nuovi (`laravel/head` è già nel composer.lock).
- Non si cambia il design/visualizzazione: solo la provenienza del markup head.
- Non si migra il backoffice Filament (ha il suo head).

## Contesto agenti

- BMAD: questa story in `Modules/Cms/docs/stories/` (owner del componente).
- ECC: gate PTVX — Pest mirati + PHPStan zero + `view:cache` exit 0; lock sulle
  cartelle `Modules/Cms` e `Themes/Sixteen` durante l'implementazione.
- Second brain: initiative Hindsight `kp-8acd5914cdc14a178e18f52d8f8540d8`
  (audit FO produzione) — questo lavoro è un item dell'audit.

## Decisione layout asset Filament

`Head` e `Foot` non espongono più `panelAssets`: nessun caller valorizzava la prop
e il layout front office richiede sempre `@filamentStyles`, notifications e
`@filamentScripts`. La condizione `@if ($panelAssets)` introduceva una variante
non usata e poteva nascondere asset obbligatori. Il contratto canonico è quindi
sempre quello documentato in `../bmad/filament-layout-styles-scripts.md`. Per la prop `panelAssets` la decisione è in parte
superata: vedi «Aggiornamento 2026-11-26» più sotto.

## Verifica 2026-11-23

La verifica ha trovato marcatori di conflitto nelle due Blade Cms e nel test
del contratto. Sono stati risolti mantenendo il contratto canonico: notifiche,
`@filamentStyles` e `@filamentScripts` sono sempre emessi, in ordine, e la
prop `panelAssets` è stata rimossa anche dai componenti perché nessun caller la
valorizza. `FilamentLayoutDirectivesTest` passa e PHPStan su `Modules/Cms` e
`Modules/Fixcity` è a zero.

### Risoluzione conflitti nested (2026-11-23)

Marker nested in `head.blade.php`, `foot.blade.php` e
`tests/Unit/Views/FilamentLayoutDirectivesTest.php` risolti a favore del
contratto «sempre emesso» (niente guard `$panelAssets`): allinea Blade, test e
questa decisione. Fonte: `../bmad/filament-layout-styles-scripts.md`.

### Aggiornamento 2026-11-26 (merge con `laraxot/dev`)

Il modulo Cms è condiviso con altri progetti e la punta di `laraxot/dev` ha reintrodotto `panelAssets` (su `Head` e `Foot`)
e la prop `stylesheet` (su `Head`), per un sito che serve un foglio più leggero ai visitatori anonimi (vedi
`../bmad/filament-layout-styles-scripts.md`). I default lasciano invariato il front office FixCity: `panelAssets = true` e
`stylesheet = resources/css/app.css`; nessun caller FixCity le valorizza, quindi notifiche, `@filamentStyles` e
`@filamentScripts` restano sempre emessi, in ordine. La riga «prop rimossa» della decisione del 2026-11-23 è superata
per le prop, non per il comportamento di FixCity. `FilamentLayoutDirectivesTest` descrive il contratto con la guardia.

---

## Verifica indipendente e misure (seconda sessione, 2026-11-11)

> Sezione aggiunta da una seconda sessione che ha lavorato in parallelo sullo stesso repo. La parte sopra è dell'altra
> sessione e non è stata riscritta: qui si **verifica sul codice e si misura**. Nessun file del repo è stato modificato
> per ottenere queste misure.

**Metodo.** Baseline live (`curl` su `:8000`, 8 URL: `/it`, `/en`, `/it/tickets`, `/it/tickets?page=2`, `/it/auth/login`,
`/it/domande-frequenti`, `/it/tests`, `/it/tickets/track`) → `<head>` estratto e ridotto a una riga per tag. Stesso URL reso
**in-process** con `<x-cms::head>` (titolo e descrizione presi dalla pagina live, `theme-color="#007a52"`, `homepage` su `/it` e
`/en`) e confronto tag per tag. Le regole pure (robots) sono confrontate sugli stessi percorsi, senza HTTP. Script e output grezzi
stanno nello scratchpad della sessione, non versionati.

**Limiti dichiarati.** Il render in-process non ha sessione né route: `request()->route()` è nullo, quindi le regole che
scattano per *nome di rotta* o per slug non si vedono (`HIDDEN_SLUGS`); `csrf-token` esce vuoto; l'host è `fixcity.local` invece
di `:8000` (differenza solo di harness, ignorata nei confronti).

### Cosa la story dice e il codice conferma

- `?page=N` perso dal canonical: **misurato**, `/it/tickets?page=2` → canonical `/it/tickets` (alternate comprese). Regressione reale.
- `theme-color`: con la prop `#007a52` nessuna differenza.
- FOUC guard e `mobileMenu` assenti nel Cms (attesi): lo `<style>` del Cms è di 39 caratteri, solo `[x-cloak]`.
- `og:locale`, `viewport`, `twitter:card`, `og:type`, `og:url`, Vite/Livewire/Filament styles: **identici** sui 4 URL confrontati
  tag per tag (`/it`, `/it/tickets?page=2`, `/it/auth/login`, `/it/tests`). Gli altri 4 baseline (`/en`, `/it/tickets`,
  `/it/domande-frequenti`, `/it/tickets/track`) sono stati resi e usati solo per robots e titolo: il diff completo per tag va
  ripetuto in Fase 3 su tutto il set e sulle 4 lingue.

### Divergenze misurate che la story non elenca

| # | Cosa | Oggi (Sixteen) | Con `cms::head` | Si vede? | Gravità |
|---|------|----------------|-----------------|----------|---------|
| 1 | **Brand «Test»** | `FixCity` | `… — Test` in `<title>`, `og:site_name`, `application-name`, JSON-LD `Organization` | sì, nella scheda del browser | **bloccante** |
| 2 | Separatore del titolo | `Elenco segnalazioni \| FixCity` | `Elenco segnalazioni — FixCity` | sì, nella scheda | alta |
| 3 | Pagine private | `tickets/create`, `tickets/confirmation`, `tickets/track` → `noindex` | indicizzabili a livello di percorso; `tickets/track` confermato `index, follow, max-image-preview:large` nel render completo | no | **alta (privacy/SEO)** |
| 4 | Stringa robots | `noindex,follow`; nessun meta sulle pagine pubbliche | `noindex, follow`; `index, follow, max-image-preview:large` sulle pubbliche | no | media |
| 5 | hreflang | sempre 4 lingue + `x-default` | solo le lingue «scritte» (`/it/tickets`: solo it/en) | no | media |
| 6 | Tag nuovi | — | `link rel=icon`, `application-name`, `csrf-token`, JSON-LD `Organization` (home), `BreadcrumbList` + `WebPage` (interne) | no | bassa |
| 7 | Fallback description | `$description ?: nome app` (`FixCity` su 404 e `/it/tests`) | omessa o descrizione del sito | no | bassa |

**Non è una divergenza ma un buco comune (sweep anonimo, 2026-11-11).** I dettagli di blog ed eventi in `en/de/es`
(12 pagine misurate) hanno il corpo in italiano, `<html lang>` della lingua dell'URL, nessun `robots` e canonical su sé stessi:
sono indicizzabili come duplicati dell'italiano. Con `cms::head` **resterebbe uguale**: `Head.php:67-68` calcola `translated`
solo se la pagina è un `Page` del CMS (`GetWrittenLocalesAction`); un dettaglio da modello ha `writtenLocales = null` e quindi
`translated = true`. Non rientra nel criterio «stessa visualizzazione», quindi non si corregge in questa migrazione; va deciso a
parte (tradurre i contenuti, oppure far valutare «tradotto» anche ai dettagli da modello). Nel frattempo il corpo italiano dentro
una pagina `lang="en"` non è marcato `lang="it"` (WCAG 3.1.2, livello AA).

Cause verificate nel codice:

1. `Head::resolveBrand()` prova `pub_theme::header.brand.name` (chiave **assente** in `Themes/Sixteen/lang`), poi
   `MetatagData::getBrandName()` che legge `config/local/fixcity/metatag.php:33` → `'title' => 'Test'` (segnaposto lasciato nel
   tenant). `config('app.name')` è solo il terzo ripiego e non viene raggiunto, perché «Test» non è una stringa vuota. Il layout
   attuale ignora `metatag.php` e usa `config('app.name')` con ripiego `FixCity`. Verificato in CLI (`getBrandName=[Test]`,
   `Lang::has('pub_theme::header.brand.name')=false`); il tenant letto in una richiesta servita è lo stesso `local/fixcity`, ma la
   conferma sotto HTTP resta da fare in Fase 3.
2. `ComposeDocumentTitleAction::SEPARATOR = ' — '`: toglie il brand con qualunque separatore e lo ricompone con `—`.
3. `GetRobotsPolicyAction::HIDDEN_SEGMENTS` = `area-personale, auth, coming-soon, dashboard, notifications, preview-content, profile`;
   `HIDDEN_SLUGS` = `tickets.confirmation, segnalazione-dettaglio, segnalazioni.index`. Non ci sono `tickets/create|track`. Matrice
   (percorso → decisione, Sixteen | Cms): `tickets/create` NOINDEX | index; `tickets/confirmation` NOINDEX | index (a livello di
   percorso; il nome rotta potrebbe coprirlo in HTTP, **da verificare**); `tickets/track` NOINDEX | index (**confermato**);
   inverso: `profile/edit` e `dashboard` index | NOINDEX (Cms più prudente, accettabile). Nota: nel Cms sono codificati nomi di un
   dominio specifico (tickets) dentro un modulo generico: l'elenco va reso configurabile, non esteso a mano.

### Rischi tecnici (misurati)

- **R-1 — `@push` dopo `@stack` si perde.** Prova: `@stack('h')` seguito da `@push('h')…` → output vuoto; `@push` prima di
  `@stack` → presente. Nel layout i `@push('head')` per FOUC guard e `mobileMenu` vanno scritti **prima** del tag `<x-cms::head>`.
  I `@push('styles')` fatti dalle pagine nello slot non sono toccati (lo slot si rende prima del layout).
- **R-2 — Più teste, non una.** `layouts/base`, `layouts/guest`, `layouts/test` e `components/layouts/auth` hanno un `<head>` proprio e
  **non** passano da `layouts.main` (grep: 0 occorrenze di `layouts.main`). Resta da misurare quali pagine servite le usano
  (`design-comuni/pages/homepage` estende `layouts.base`, `pages/[container0]/[slug0]` usa `layouts.test` in un ramo). «Tutti i
  layout pubblici convergono su `layouts.main`» è quindi **non provato**; il perimetro va deciso (D-6).
- **R-3 — Riferimento a un tema che non c'è.** Qui i temi sono `Barthelemy`, `Meetup`, `Sixteen`, `TwentyOne`: `Themes/Two` non
  esiste. Il precedente di adozione di `cms::head` è **TwentyOne** (`layouts/base.blade.php:3`, `components/layouts/app.blade.php:5`).
  Lo stesso errore è in `seo-head-architecture.md` e nella story `seo-head-component` (copiate da un altro repo).
- **R-4 — Stesso titolo in tre posti.** `og:title` e `twitter:title` ereditano il separatore: D-2 li cambia tutti insieme.

### Cancelli di verifica: stato misurato (prima di qualunque modifica)

- `ResolvePageHeadActionTest` (unit): **25 verdi**.
- `Feature/Pages/SeoHeadTest` (HTTP, DCP-288, già esistente e **non citato sopra**): **21 rossi / 3 verdi** in baseline. 20 sono
  `404 invece di 200`: le pagine non si risolvono nel kernel di test (ipotesi non verificata: tenant `localhost` di Pest diverso da
  `local/fixcity`); 1 è un'asserzione di stringa. Quindi **non è oggi un cancello di parità utilizzabile**, e non va «aggiustato»
  per far passare il piano. Fissa comunque il contratto da rispettare: titolo con `|`, `noindex,follow` esatto, nessun meta robots
  e nessun `link rel~=icon` sulle pagine pubbliche, `?page` nel canonical.
- Cancello scelto: confronto HTTP reale su `:8000` (diff per tag, più `view:cache` e `curl` 200 sul set sotto) + Pest nel modulo Cms
  con `Blade::render('<x-cms::head …>')` per le regole pure (robots, titolo, canonical con `?page`). I test del tema che pinnano
  la forma vecchia si aggiornano **solo dopo** la decisione corrispondente, mai per convenienza.

### Decisioni aperte (proposta in grassetto; decide il PO/utente)

| ID | Decisione | Proposta |
|----|-----------|----------|
| D-1 | Origine del brand | **Chiave `header.brand.name` = `FixCity` in `Themes/Sixteen/lang/{it,en,de,es}/header.php` + correggere `'Test'` in `config/local/fixcity/metatag.php`** (prerequisito di ogni altra fase) |
| D-2 | Separatore titolo | **Tenere `\|` (richiesta: «stessa visualizzazione»; pinnato dai test)**, reso configurabile nel Cms; `—` solo se il PO lo vuole |
| D-3 | Percorsi `noindex` del progetto | **Elenco configurabile** (config del tenant o prop del componente), default invariato; niente nomi di dominio nel codice generico del Cms |
| D-4 | Robots sulle pagine pubbliche | **Accettare `index, follow, max-image-preview:large`** (più informativo) e aggiornare `SeoHeadTest` solo dopo il sì; alternativa: prop per ometterlo |
| D-5 | hreflang | **«Solo lingue scritte»** (Cms): corretto per la SEO, ma cambia l'output e il test |
| D-6 | Perimetro layout | **Fase 1 solo `layouts.main`**; `base`/`guest`/`test`/`auth` dopo averne misurato l'uso reale |

### Piano rivisto

- **Fase 0 — docs e misure:** fatta (questa sezione, più documenti collegati sotto).
- **Fase 1 — prerequisiti** (nel modulo Cms e nei dati del tema, con test Pest nel modulo): D-1, canonical/hreflang con `?page`, D-2, D-3.
  Nessuna modifica ai layout finché i test Cms non sono verdi.
- **Fase 2 — `layouts/main.blade.php`:** `@push('head')` **prima** di `<x-cms::head>` (R-1); props `title`, `description`,
  `homepage`, `theme-color`; rimozione dei duplicati; `ResolvePageHeadAction`, `PageHeadData` e il suo test si ritirano solo quando
  esiste l'equivalente nel Cms.
- **Fase 3 — parità:** diff dei `<head>` su 8+ URL × 4 lingue + 404; screenshot prima/dopo con Puppeteer (desktop e mobile, tema
  chiaro e scuro) e confronto; console senza errori; Livewire e `mobileMenu` funzionanti; `view:cache` exit 0; PHPStan zero.
- **Fase 4 — docs:** `document-shell.md` (decisione rivista, non cancellata), `seo-head-architecture.md` (adozione per tema,
  «Two» → TwentyOne), indice docs del tema e del modulo.

**Criterio di accettazione aggiuntivo:** l'unica differenza ammessa nel diff dei `<head>` è l'insieme delle decisioni D-1…D-6
approvate; qualunque altra differenza è un difetto.

---

## Decisioni del PO (2026-11-11, seconda sessione)

| ID | Decisione | Esito |
|----|-----------|-------|
| D-1 | Origine del brand | **Approvata**: `header.brand.name` = `FixCity` in `Themes/Sixteen/lang/{it,en,de,es}/header.php` **e** fix `'Test'` → `FixCity` in `config/local/fixcity/metatag.php` |
| D-2 | Separatore titolo | **Approvato `|`**: reso configurabile nel Cms (config/prop), Sixteen lo imposta a `|`; i test pinnati restano validi |
| D-3 | Percorsi `noindex` | **Approvato elenco configurabile**: niente nomi di dominio nel codice generico; gli slug `tickets.*` del progetto vanno in config del tenant/prop |
| D-4 | Robots pubbliche | **Approvato output Cms** (`index, follow, max-image-preview:large`); `SeoHeadTest` si aggiorna dopo, documentando la divergenza |
| D-5 | hreflang | **Approvato «solo lingue scritte»**; aggiornamento test dopo |
| D-6 | Perimetro | **Esteso: TUTTI i layout con `<head>` proprio** (`layouts.main`, `layouts.base`, `layouts/guest`, `layouts/test`, `components/layouts/auth` e valutazione `mobile/layout`); `offline.blade.php` resta escluso per definizione (funziona offline) |

---

## Studio di `laravel/head` v0.2.2 e piano a story (terza sessione, 2026-11-11)

> Sezione aggiunta in coda, senza riscrivere le due sopra. Fonte: lettura di `vendor/laravel/head/src` (il README rimanda alla
> documentazione online, non c'è altro in locale). Nessun file di codice è stato modificato. Dove il comportamento dipende da come
> la libreria fonde i valori, la voce dice «da provare»: si prova con un test prima di adottarla.

### Cosa offre `laravel/head` e il componente Cms non sfrutta (ancora)

| API `Head::` | Che cosa fa (dal sorgente) | Uso proposto |
|---|---|---|
| `title($t, prefix:, suffix:, exact:)` | non `exact`: rende `prefix . $t . suffix`; `exact: true` rende il valore tal quale. `asDefaults()` rende esatto il titolo di default e lascia a prefix/suffix il compito di decorare i soli titoli di pagina | **D-2 senza codice nostro:** suffisso `' \| FixCity'` nativo. Oggi il Cms usa `exact: true` e ricompone il titolo con `ComposeDocumentTitleAction` (separatore fisso `—`). Da provare: `Head::defaults()` con suffisso del tema + titolo di pagina non esatto; se regge, l'Action si riduce a decidere il suffisso |
| `paginate(Paginator)` | `rel=prev` / `rel=next` in una chiave separata (`links.pagination`) | Chiamata di **pagina** sulle liste con paginator Laravel: non confligge col componente. **Non** sostituisce il canonical con `?page` (gap 1): `canonical()` prende la stringa che gli si dà |
| `canonical($url, forceHttps:, trailingSlash:)` | emette l'URL ricevuto | Il fix della `?page` è in `Head::canonicalUrl()` del Cms, non nella libreria |
| `hiddenFromRobots()` / `searchableByRobots()` | direttive robots semantiche | Candidate al posto di `GetRobotsPolicyAction::directive()` quando D-3 rende configurabile l'elenco `noindex` |
| `preload` / `preconnect` / `dnsPrefetch` / `prefetch` | hint di rete | `preload` dei woff2 critici (font self-hosted, DCP-183) può migliorare LCP: **da misurare** (Lighthouse prima/dopo), non adottare a priori |
| `themeColor`, `manifest`, `pwa()` | PWA | `themeColor` già in uso (`#007a52`); `pwa()` solo per il tema mobile, fuori fase 1 |
| `defaults()`, attributi di rotta (`fromRouteAttribute`) | valori per gruppo di rotte | Non usati: il Cms scrive a runtime sullo strato più alto. Opzione per D-3 (noindex per gruppo di rotte invece di costanti nel codice): **non verificato** il funzionamento con Folio, valutare in H-3 |

### Cosa la libreria non offre (e perché la Fase 2 resta come scritta)

Nessun tag `<script>` / `<style>` generico: `src/Tags` contiene solo AlternateLinks, Canonical, Description, FeedLinks, GenericLinks,
GroupedTagBuilder, MetaTags, OpenGraph, PaginationLinks, PerformanceLinks, Robots, Schemas, StringTagBuilder, TagBuilder, Title,
Twitter. Quindi FOUC guard `#sixteen-critical-fouc`, bootstrap Alpine `mobileMenu` e boot del dark mode restano `@push('head')`
del layout (prima di `<x-cms::head>`, R-1): non è un limite del componente ma la divisione corretta fra «dati SEO» (libreria) e
«comportamento del tema» (layout). Requisiti della libreria: PHP ^8.3, `illuminate/*` ^13.17 (installata v0.2.2, nessun pacchetto nuovo).

### Piano di esecuzione: story figlie con perimetri di file disgiunti

Si materializzano come file in `Modules/Cms/docs/stories/` o `Themes/Sixteen/docs/stories/` solo quando partono (claim nella story, poi
lock su cartella): nessuna scaffolding anticipata.

| ID | Cosa | Owner | Perimetro di file | Dipende da | Cancello di uscita |
|---|---|---|---|---|---|
| H-1 | Brand: `header.brand.name` = `FixCity` in 4 lingue e `'Test'` fuori da `config/local/fixcity/metatag.php` (D-1) | Sixteen (lang) + dati del tenant | `Themes/Sixteen/lang/{it,en,de,es}/header.php`, `config/local/fixcity/metatag.php` | — | test lang a 4 lingue; `Lang::has` vero; nessun «Test» in `<title>` |
| H-2 | Canonical e hreflang conservano `?page=N` (N ≥ 2) | Cms | `Head::canonicalUrl()`, `GetHreflangAlternatesAction`, test Pest nel modulo | — | Pest Cms mirato verde; TwentyOne invariato |
| H-3 | Titolo con `\|` (D-2) e percorsi `noindex` configurabili (D-3), senza nomi di dominio nel codice del Cms | Cms | `ComposeDocumentTitleAction`, `GetRobotsPolicyAction`, config | H-1 | Pest Cms; matrice robots della story invariata o approvata |
| H-4 | `layouts/main` adotta `<x-cms::head>`; ritiro di `ResolvePageHeadAction`, `PageHeadData` e del suo test | Sixteen | `components/layouts/main.blade.php`, `app/Actions/Seo/ResolvePageHeadAction.php`, `tests/Unit/ResolvePageHeadActionTest.php` | H-1…H-3 | `view:cache` exit 0; parità (H-5) |
| H-5 | Verifica di parità: diff del `<head>` per tag e screenshot prima/dopo | Sixteen `tests/` | strumento di sweep, fuori da `app/` | H-4 | vedi sotto |
| H-6 | Docs: `document-shell.md` (decisione rivista), `seo-head-architecture.md`, indici | Cms + Sixteen | `docs/` dei due | H-4 | link rotti = 0 sui file toccati |

H-1 e H-2 sono indipendenti e possono andare in parallelo (file diversi). Ordine di rischio: H-1 è un dato, H-2 è codice nel Cms
con test, H-4 è l'unico che cambia il rendering di ogni pagina.

### Piano di verifica della parità (H-5)

1. **Prima** di H-4: catturare la baseline sull'albero attuale e conservarla fuori dal repo (testo del solo `<head>` per tag, più
   screenshot a 1440 px e 375 px, tema chiaro e scuro) su: `/it`, `/en`, `/de`, `/es`, `/it/tickets`, `/it/tickets?page=2`,
   un dettaglio ticket, `/it/blog`, un articolo, `/it/auth/login`, `/it/tests`, `/it/area-personale/pratiche` (anonimo = redirect),
   una 404. Le misure della seconda sessione sono un punto di partenza, non la baseline: erano su 4 URL con diff completo.
2. **Dopo** H-4: stesso insieme, diff per tag. Ammesse solo le differenze D-1…D-6 approvate.
3. **Strumenti:** Playwright (script di sweep con Chrome di sistema `--no-sandbox`), Puppeteer come secondo parere per lo schermo,
   Pest nel modulo Cms con `Blade::render('<x-cms::head …>')` per le regole pure, `view:cache` e `curl` 200. Il browser Playwright
   MCP è unico e condiviso fra le sessioni: se risponde «Browser is already in use» non si forza, si usa uno script con il
   pacchetto `playwright` del repo.
4. **Cosa non si può dedurre dal render in-process:** rotte per nome, sessione, `csrf-token`. Servono richieste HTTP reali sul
   server di sviluppo (`:8081`) e, da loggato, la fixture isolata `bashscripts/tools/visual/scratch-auth-fixture.sh`.

### Confidenza e limiti di questa sezione

Alta: API elencate (lette nel sorgente), assenza di tag script/style, requisiti di versione. Media: il comportamento di fusione di
`Head::defaults()` col titolo non esatto, e gli attributi di rotta con Folio (voci «da provare»). Non misurato in questa sessione:
nessun render del componente; la baseline di H-5 va presa a macchina libera (load average > 30 durante questa sessione, misure
di tempo e timeout non affidabili).

---

## Dev Agent Record — implementazione Fasi 1-2 (sessione corrente)

**Fatto:**

- **H-1/D-1:** `header.brand.name` = `FixCity` in `Themes/Sixteen/lang/{it,en}/header.php` (de/es ereditano da en); `metatag.php`:
  `title` e `sitename` → `FixCity` in `config/local/fixcity/` e `config/localhost/` (prima `Test`/`foodfriendfinder`).
- **H-2:** `Head::canonicalUrl()` e `GetHreflangAlternatesAction` conservano `?page=N` (N ≥ 2, intero); `build()` accetta `$query` opzionale (BC).
- **H-3/D-2/D-3:** separatore titolo e liste `noindex` leggibili da `config/{tenant}/fixcity/head.php` via
  `GetTenantConfigArrayAction('head')` in `ComposeDocumentTitleAction` e `GetRobotsPolicyAction`
  (`title_separator`, `noindex_paths`, `noindex_slugs`; file assente o container non bootstrappato → default del modulo).
  Creati `config/local/fixcity/head.php` e `config/localhost/head.php` con `title_separator = ' | '`,
  `noindex_paths = ['tests','tickets/create','tickets/confirmation','tickets/track']` (parita' con `ResolvePageHeadAction::NOINDEX_PATHS`).
- **H-4 parziale:** migrati a `<x-cms::head>`: `components/layouts/main` (props title/description/homepage, `theme-color="#007a52"`,
  Alpine `mobileMenu` e FOUC guard in `@push('head')`/`@push('styles')`), `components/layouts/auth` (AGID styles in `@push('styles')`,
  `theme-color="#0066CC"`, js tema a fine body), `components/layouts/guest`, `layouts/base`, `layouts/guest`, `mobile/layout`.
  Rimosso `<x-layouts.seo-links />` da main (canonical/hreflang ora del Cms).

**Esclusi di proposito (da registrare):** `offline.blade.php` (funziona offline, niente CMS/Vite),
`livewire/auth/logout.blade.php` (documento HTML standalone del logout), `layouts/test.blade.php` (carica `app-test.css`,
solo test interni frontend). `ResolvePageHeadAction`/`PageHeadData` NON ancora ritirati: verificare che nessun caller resti
prima del ritiro (H-4 completo).

**Verificato live (server :8092):** `/it` → `<title>Segnala un problema, segui la soluzione | FixCity</title>`,
robots `index, follow, max-image-preview:large`, un solo canonical, hreflang de/en/es/it/x-default, 2 JSON-LD;
`/it/auth/login` → `noindex, follow`, titolo `Accedi a FixCity`; `/it/blog?page=2` → canonical e hreflang con `?page=2`.
`view:cache` exit 0; Pest `Modules/Cms/tests/Unit/Actions/Head` 79/80 (1 fallimento preesistente:
`MetatagData::make()` in test puro, non toccato); PHPStan zero sui file toccati; Pint eseguito.

**Da fare:** H-5 parita' completa (diff `<head>` su URL×lingue, screenshot), ritiro `ResolvePageHeadAction` se orfano,
H-6 docs (`document-shell.md`, `seo-head-architecture.md`, indici), audit FO guest+autenticato.

### Diff di parità misurato (sessione 85, 2026-11-11 ~21:25 UTC, sola lettura, 128 URL anonimi)

Prima = sweep browser di questa sessione **con l'`<head>` inline** (eseguito prima delle 21:13, quando `main.blade.php` è passato a `<x-cms::head>`);
ora = HTML grezzo servito da `:8081`. Strumento: `head-parity-diff.py` nello scratchpad della sessione 85 (non versionato). Nessun cambio a `status`,
`<meta name="description">`, `og:title`, `<html lang>` e `<title>` delle pagine interne: **0 differenze** su questi campi.

| # | Campo | Prima → ora | Pagine | Giudizio |
|---|-------|-------------|--------|----------|
| 1 | `robots` pubbliche | nessun meta → `index, follow, max-image-preview:large` | 84 | previsto da **D-4** (approvato) |
| 2 | `<title>` della home | `FixCity — Segnala un problema…` → `Segnala un problema… \| FixCity` | 4 (it/en/de/es) | coerente col separatore `\|` di **D-2**, ma **cambia l'ordine** marchio/titolo solo sulla home: da confermare |
| 3 | `canonical` e `hreflang` sulle pagine `noindex` | presenti (1 canonical, hreflang) → **assenti** | 36 URL = 16 pagine distinte (`auth/login`, `auth/register`, `tickets/confirmation`, `tickets/track` × 4 lingue) + 20 che per l'anonimo reindirizzano al login (`area-personale/*`, `tickets/create`) | **non coperto da nessuna decisione**: regressione di parità e fa fallire il cancello `LG-03`/`LG-04` (DCP-166, «canonical e hreflang su ogni pagina», 4.3.9) |

Il cancello completo (`go-live-gate.py --base http://127.0.0.1:8081 --skip-pest`, 2026-11-11 ~21:20) lo conferma: `LG-03` e `LG-04` **FAIL, 12 su 48**
(le tre pagine che il suo elenco misura — `auth/login`, `auth/register`, `tickets/track` — × 4 lingue). Il mio sweep precedente riportava «0 canonical
mancanti»: era vero con l'`<head>` di prima, non lo è più dopo la migrazione.

**D-7 (nuova, decide il PO).** Cause: `GetRobotsPolicyAction` dà `noindex` e il componente `Head` non emette canonical/hreflang per le pagine `noindex`.
Proposta (parità, nessun cambio di comportamento rispetto a prima): **canonical autoreferenziale e hreflang anche sulle pagine `noindex`** (il vecchio head
li emetteva, il cancello DCP-166 li pretende, per Google `noindex` + canonical su sé stessi è coerente). Alternativa: restare con l'output attuale e
**ridurre** il cancello `LG-03`/`LG-04` alle pagine indicizzabili (decisione di prodotto da scrivere in DCP-166). Va deciso prima di H-5 e di chiudere H-4:
finché non lo è, il cancello resta rosso per questa ragione e l'esito «NON pubblicabile» non dipende solo dal dev.
Corollario per **H-5**: il diff va rifatto in browser (DOM) oltre che sull'HTML grezzo, e sulle pagine da utente loggato.

## theme-compilation-1.md

<!-- source: theme-compilation-1.md -->

---
title: "theme compilation 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "theme compilation 1"
issues: []
discussions: []
---

# Compilazione e Pubblicazione dei Temi

## Indice
- [Introduzione](#introduzione)
- [Architettura dei Temi](#architettura-dei-temi)
- [Processo di Compilazione](#processo-di-compilazione)
- [Processo di Pubblicazione](#processo-di-pubblicazione)
- [Configurazione di Vite](#configurazione-di-vite)
- [Gestione delle Dipendenze](#gestione-delle-dipendenze)
- [Best Practices](#best-practices)
- [Troubleshooting](#troubleshooting)

## Introduzione

Questo documento descrive il processo di compilazione e pubblicazione dei temi utilizzati nell'applicazione. I temi sono basati su Vite e Tailwind CSS e richiedono un processo di compilazione specifico per generare i file CSS e JavaScript ottimizzati per la produzione.

## Architettura dei Temi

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

## Processo di Compilazione

Il processo di compilazione trasforma i file sorgente (CSS, JavaScript, ecc.) in file ottimizzati pronti per la produzione. Questo processo è gestito da Vite, un moderno bundler frontend.

### Comandi di Compilazione

Per compilare il tema, è necessario eseguire il seguente comando nella directory del tema:

```bash
cd /var/www/html/saluteora/laravel/Themes/One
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

### Cosa Succede Durante la Compilazione

1. **Inizializzazione di Vite**: Vite legge la configurazione dal file `vite.config.js`
2. **Elaborazione dei File Sorgente**:
   - I file CSS vengono processati da PostCSS e Tailwind CSS
   - I file JavaScript vengono transpilati e bundled
3. **Ottimizzazione**:
   - Minificazione dei file
   - Eliminazione del codice inutilizzato (tree-shaking)
   - Generazione di nomi di file con hash per il cache busting
4. **Output**: I file compilati vengono salvati nella directory `resources/dist`

### Output della Compilazione

Dopo la compilazione, la directory `resources/dist` conterrà:

- File CSS compilati e ottimizzati
- File JavaScript compilati e ottimizzati
- Un file `manifest.json` che mappa i nomi dei file originali ai file compilati con hash

## Processo di Pubblicazione

Dopo la compilazione, è necessario copiare i file compilati nella directory pubblica accessibile dal web. Questo processo è gestito dallo script `copy` definito nel file `package.json`.

### Comandi di Pubblicazione

Per pubblicare il tema compilato, è necessario eseguire il seguente comando:

```bash
cd /var/www/html/saluteora/laravel/Themes/One
npm run copy
```

Questo comando copia tutti i file dalla directory `resources/dist` alla directory pubblica `public_html/themes/One`:

```bash
cp -r ./resources/dist/* ../../../public_html/themes/One
```

### Perché Separare Compilazione e Pubblicazione

La separazione tra compilazione e pubblicazione offre diversi vantaggi:

1. **Flessibilità**: È possibile compilare il tema senza pubblicarlo immediatamente
2. **Controllo di Qualità**: È possibile verificare i file compilati prima di pubblicarli
3. **Ambienti Diversi**: È possibile adattare il processo di pubblicazione a diversi ambienti (sviluppo, staging, produzione)
4. **Rollback Facilitato**: In caso di problemi, è possibile tornare rapidamente a una versione precedente

## Configurazione di Vite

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

### Punti Chiave della Configurazione

- **outDir**: Specifica la directory di output per i file compilati (`resources/dist`)
- **emptyOutDir**: Se impostato a `false`, non svuota la directory di output prima della compilazione
- **manifest**: Genera un file manifest che mappa i nomi dei file originali ai file compilati con hash
- **input**: Specifica i file di ingresso principali da compilare
- **refresh**: Abilita il refresh automatico del browser durante lo sviluppo

## Gestione delle Dipendenze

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

### Installazione delle Dipendenze

Prima di compilare il tema per la prima volta, è necessario installare le dipendenze:

```bash
cd /var/www/html/saluteora/laravel/Themes/One
npm install
```

### Aggiornamento delle Dipendenze

Per aggiornare le dipendenze:

```bash
cd /var/www/html/saluteora/laravel/Themes/One
npm update
```

## Best Practices

### Sviluppo

1. **Modalità Watch**: Durante lo sviluppo, utilizzare `npm run watch` per ricompilare automaticamente i file quando vengono modificati
2. **Browser Sync**: Utilizzare browser-sync per aggiornare automaticamente il browser dopo ogni compilazione
3. **Organizzazione del Codice**: Mantenere una struttura ordinata dei file CSS e JavaScript

### Produzione

1. **Ottimizzazione delle Immagini**: Comprimere le immagini prima di includerle nel tema
2. **Purge CSS**: Utilizzare la funzionalità di purge di Tailwind CSS per rimuovere le classi non utilizzate
3. **Minificazione**: Assicurarsi che tutti i file siano minificati per la produzione
4. **Versioning**: Utilizzare il versioning dei file per il cache busting

## Troubleshooting

### Problemi Comuni

1. **Errori di Compilazione**: Verificare la sintassi dei file CSS e JavaScript
2. **Dipendenze Mancanti**: Assicurarsi che tutte le dipendenze siano installate con `npm install`
3. **Problemi di Permessi**: Verificare i permessi delle directory di output
4. **Cache del Browser**: Svuotare la cache del browser se le modifiche non sono visibili

### Soluzioni

1. **Pulizia della Cache**: Eliminare la directory `node_modules/.vite` e ricompilare
2. **Reinstallazione delle Dipendenze**: Eliminare `node_modules` e reinstallare con `npm install`
3. **Verifica dei Log**: Controllare i log di compilazione per identificare errori specifici

## Collegamenti tra versioni di theme_compilation.md
* [theme_compilation.md](docs/standards/theme_compilation.md)
* [theme_compilation.md](laravel/modules/cms/docs/theme_compilation.md)

## theme-compilation_1.md

<!-- source: theme-compilation_1.md -->

---
title: "theme compilation 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "theme compilation 1"
issues: []
discussions: []
---

# Compilazione e Pubblicazione dei Temi

## Indice
- [Introduzione](#introduzione)
- [Architettura dei Temi](#architettura-dei-temi)
- [Processo di Compilazione](#processo-di-compilazione)
- [Processo di Pubblicazione](#processo-di-pubblicazione)
- [Configurazione di Vite](#configurazione-di-vite)
- [Gestione delle Dipendenze](#gestione-delle-dipendenze)
- [Best Practices](#best-practices)
- [Troubleshooting](#troubleshooting)

## Introduzione

Questo documento descrive il processo di compilazione e pubblicazione dei temi utilizzati nell'applicazione. I temi sono basati su Vite e Tailwind CSS e richiedono un processo di compilazione specifico per generare i file CSS e JavaScript ottimizzati per la produzione.

## Architettura dei Temi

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

## Processo di Compilazione

Il processo di compilazione trasforma i file sorgente (CSS, JavaScript, ecc.) in file ottimizzati pronti per la produzione. Questo processo è gestito da Vite, un moderno bundler frontend.

### Comandi di Compilazione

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

### Cosa Succede Durante la Compilazione

1. **Inizializzazione di Vite**: Vite legge la configurazione dal file `vite.config.js`
2. **Elaborazione dei File Sorgente**: 
   - I file CSS vengono processati da PostCSS e Tailwind CSS
   - I file JavaScript vengono transpilati e bundled
3. **Ottimizzazione**: 
   - Minificazione dei file
   - Eliminazione del codice inutilizzato (tree-shaking)
   - Generazione di nomi di file con hash per il cache busting
4. **Output**: I file compilati vengono salvati nella directory `resources/dist`

### Output della Compilazione

Dopo la compilazione, la directory `resources/dist` conterrà:

- File CSS compilati e ottimizzati
- File JavaScript compilati e ottimizzati
- Un file `manifest.json` che mappa i nomi dei file originali ai file compilati con hash

## Processo di Pubblicazione

Dopo la compilazione, è necessario copiare i file compilati nella directory pubblica accessibile dal web. Questo processo è gestito dallo script `copy` definito nel file `package.json`.

### Comandi di Pubblicazione

Per pubblicare il tema compilato, è necessario eseguire il seguente comando:

```bash
cd /var/www/html/<nome progetto>/laravel/Themes/One
npm run copy
```

Questo comando copia tutti i file dalla directory `resources/dist` alla directory pubblica `public_html/themes/One`:

```bash
cp -r ./resources/dist/* ../../../public_html/themes/One
```

### Perché Separare Compilazione e Pubblicazione

La separazione tra compilazione e pubblicazione offre diversi vantaggi:

1. **Flessibilità**: È possibile compilare il tema senza pubblicarlo immediatamente
2. **Controllo di Qualità**: È possibile verificare i file compilati prima di pubblicarli
3. **Ambienti Diversi**: È possibile adattare il processo di pubblicazione a diversi ambienti (sviluppo, staging, produzione)
4. **Rollback Facilitato**: In caso di problemi, è possibile tornare rapidamente a una versione precedente

## Configurazione di Vite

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

### Punti Chiave della Configurazione

- **outDir**: Specifica la directory di output per i file compilati (`resources/dist`)
- **emptyOutDir**: Se impostato a `false`, non svuota la directory di output prima della compilazione
- **manifest**: Genera un file manifest che mappa i nomi dei file originali ai file compilati con hash
- **input**: Specifica i file di ingresso principali da compilare
- **refresh**: Abilita il refresh automatico del browser durante lo sviluppo

## Gestione delle Dipendenze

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

### Installazione delle Dipendenze

Prima di compilare il tema per la prima volta, è necessario installare le dipendenze:

```bash
cd /var/www/html/<nome progetto>/laravel/Themes/One
npm install
```

### Aggiornamento delle Dipendenze

Per aggiornare le dipendenze:

```bash
cd /var/www/html/<nome progetto>/laravel/Themes/One
npm update
```

## Best Practices

### Sviluppo

1. **Modalità Watch**: Durante lo sviluppo, utilizzare `npm run watch` per ricompilare automaticamente i file quando vengono modificati
2. **Browser Sync**: Utilizzare browser-sync per aggiornare automaticamente il browser dopo ogni compilazione
3. **Organizzazione del Codice**: Mantenere una struttura ordinata dei file CSS e JavaScript

### Produzione

1. **Ottimizzazione delle Immagini**: Comprimere le immagini prima di includerle nel tema
2. **Purge CSS**: Utilizzare la funzionalità di purge di Tailwind CSS per rimuovere le classi non utilizzate
3. **Minificazione**: Assicurarsi che tutti i file siano minificati per la produzione
4. **Versioning**: Utilizzare il versioning dei file per il cache busting

## Troubleshooting

### Problemi Comuni

1. **Errori di Compilazione**: Verificare la sintassi dei file CSS e JavaScript
2. **Dipendenze Mancanti**: Assicurarsi che tutte le dipendenze siano installate con `npm install`
3. **Problemi di Permessi**: Verificare i permessi delle directory di output
4. **Cache del Browser**: Svuotare la cache del browser se le modifiche non sono visibili

### Soluzioni

1. **Pulizia della Cache**: Eliminare la directory `node_modules/.vite` e ricompilare
2. **Reinstallazione delle Dipendenze**: Eliminare `node_modules` e reinstallare con `npm install`
3. **Verifica dei Log**: Controllare i log di compilazione per identificare errori specifici

## Collegamenti tra versioni di theme_compilation.md
* [theme_compilation.md](docs/standards/theme_compilation.md)
* [theme_compilation.md](laravel/Modules/Cms/docs/theme_compilation.md)

## themes-ui-link-1.md

<!-- source: themes-ui-link-1.md -->

---
title: "themes ui link 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "themes ui link 1"
issues: []
discussions: []
---

# Collegamenti ai Temi e UI

Questo documento fornisce collegamenti bidirezionali tra il modulo Cms e il modulo UI per quanto riguarda i temi.

## Documentazione dei Temi

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms
- La documentazione dei temi è distribuita tra entrambi i moduli

## Collegamenti ai Temi nel Modulo UI

- [Componenti UI](../../UI/docs/README.md) - Panoramica dei componenti UI disponibili
- [Layout e Temi](../../ui/docs/layouts-and-themes.md) - Documentazione sui layout e temi
- [Componenti Blade](../../ui/docs/blade-components.md) - Componenti Blade riutilizzabili

## Collegamenti ai Temi nel Modulo Cms

- [Compilazione dei Temi](./theme_compilation.md) - Processo di compilazione e pubblicazione dei temi
- [Processo di Build del Tema](wiki/reference/raccolta-interfaccia-parte-c.md#theme-build-process-492d34212d) - Dettagli sul processo di build
- [Struttura dei Temi](./themes/structure.md) - Organizzazione dei file nei temi

## Collegamenti ai Temi nella Root

- [Compilazione Temi](../../../../docs/compilazione_temi.md) - Collegamento nella root alla documentazione sulla compilazione dei temi
- [Theme Links](../../../../docs/theme-links.md) - Collegamenti nella root alla documentazione sui temi

## Collegamento Bidirezionale

Questo documento è collegato bidirezionalmente con [cms-themes-link.md](../../ui/docs/cms-themes-link.md) nel modulo UI.

> Aggiorna entrambi i riferimenti se modifichi la documentazione dei temi o aggiungi nuove sezioni.

## themes-ui-link_1.md

<!-- source: themes-ui-link_1.md -->

---
title: "themes ui link 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "themes ui link 1"
issues: []
discussions: []
---

# Collegamenti ai Temi e UI

Questo documento fornisce collegamenti bidirezionali tra il modulo Cms e il modulo UI per quanto riguarda i temi.

## Documentazione dei Temi

Secondo le regole di organizzazione della documentazione:
- La documentazione dei componenti UI va nel modulo UI
- La documentazione del frontend va nel modulo Cms
- La documentazione dei temi è distribuita tra entrambi i moduli

## Collegamenti ai Temi nel Modulo UI

- [Componenti UI](../../UI/docs/README.md) - Panoramica dei componenti UI disponibili
- [Layout e Temi](../../UI/docs/wiki/reference/raccolta-interfaccia-parte-e.md#layouts-and-themes-a7d38d445a) - Documentazione sui layout e temi
- [Componenti Blade](../../UI/docs/wiki/reference/raccolta-interfaccia.md#blade-components-dabea4aab7) - Componenti Blade riutilizzabili

## Collegamenti ai Temi nel Modulo Cms

- [Compilazione dei Temi](./theme_compilation.md) - Processo di compilazione e pubblicazione dei temi
- [Processo di Build del Tema](wiki/reference/raccolta-interfaccia-parte-c.md#theme-build-process-492d34212d) - Dettagli sul processo di build
- [Struttura dei Temi](./themes/structure.md) - Organizzazione dei file nei temi

## Collegamenti ai Temi nella Root

- [Compilazione Temi](../../../docs/compilazione_temi.md) - Collegamento nella root alla documentazione sulla compilazione dei temi
- [Theme Links](../../../docs/theme-links.md) - Collegamenti nella root alla documentazione sui temi

## Collegamento Bidirezionale

Questo documento è collegato bidirezionalmente con [cms-themes-link.md](../../UI/docs/cms-themes-link.md) nel modulo UI.

> Aggiorna entrambi i riferimenti se modifichi la documentazione dei temi o aggiungi nuove sezioni.

## themes/archive/vite-errors.md

<!-- source: themes/archive/vite-errors.md -->

---
title: "vite errors"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "vite errors"
issues: []
discussions: []
status: draft
---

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

### Struttura Standard di un Tema
```
ThemeName/
├── resources/
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
├── dist/
├── package.json
└── vite.config.js
```

## Risoluzione

### 1. Verifica Preliminare
```bash
cd /var/www/html/_bases/base_predict_fila5_mono/laravel/Themes/[NomeTema]
```

### 2. Processo di Compilazione
```bash
# Installazione dipendenze
npm install

# Compilazione tema
# niente npm run copy: public_html/themes/<Tema> è un symlink a ../../laravel/Themes/<Tema>/public
```

### 3. Verifica Post-Compilazione
```bash
# Controllo manifest
cat dist/manifest.json

# Verifica permessi
ls -la dist/
```

## Prevenzione

### Integrazione nel Workflow di Sviluppo
1. Aggiungere controlli pre-commit per la compilazione dei temi
2. Implementare test automatici per la verifica degli asset
3. Documentare le modifiche alla struttura del tema

### Monitoraggio
- Log degli errori di compilazione
- Controlli periodici dei manifest
- Verifica dell'integrità dei file compilati

## Collegamenti Correlati
- [Documentazione Generale Errori](/project_docs/errors/README.md)
- [Gestione Temi CMS](../themes/README.md)
- [Processo di Deploy](../../wiki/reference/raccolta-interfaccia-parte-b.md#themes-03a1b484c7)

## Note Tecniche
- La compilazione deve essere eseguita per ogni tema individualmente
- I manifest sono specifici per tema
- La configurazione Vite deve essere allineata con la struttura Laravel

## Troubleshooting

### Configurazione Vite
```javascript
// vite.config.js
export default defineConfig({
    build: {
        outDir: 'dist',
        manifest: true,
        rollupOptions: {
            input: [
                'resources/css/app.css',
                'resources/js/app.js'
            ]
        }
    }
});
```

### Comandi di Debug
```bash
# Verifica Node.js e npm
node -v
npm -v

# Pulizia cache
npm cache clean --force

# Ricompilazione forzata
rm -rf dist/ node_modules/
npm install
```

## Manutenzione
- Aggiornare regolarmente le dipendenze npm
- Verificare la compatibilità con le versioni Laravel
- Mantenere backup dei file di configurazione

## themes/assets.md

<!-- source: themes/assets.md -->

---
title: "assets"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "assets"
issues: []
discussions: []
status: draft
---

# Gestione degli Assets dei Temi

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

## Documentazione Dettagliata

- [Tema One - Gestione Assets](../../../themes/one/docs/theme-assets.md)
- [Tema One - Processo di Build](../../../themes/one/docs/build-process.md)
- [Tema One - Assets](../../../themes/one/docs/assets.md)

## Punti Critici

1. **Script di Build**
   - Lo script `copy` è FONDAMENTALE per il funzionamento dei temi
   - Non deve mai essere rimosso o modificato senza comprensione completa
   - È necessario per la sincronizzazione degli assets

2. **Struttura delle Directory**
   - Gli assets compilati devono essere in `public_html/themes/{ThemeName}`
   - La struttura deve essere mantenuta per il corretto funzionamento
   - I permessi devono essere configurati correttamente

3. **Processo di Build**
   - Seguire sempre il processo documentato
   - Verificare la corretta esecuzione degli script
   - Testare il caricamento degli assets

## Best Practices

1. **Sviluppo**
   - Utilizzare `npm run dev` (il symlink `public_html/themes/<Tema>` rende visibile la build, niente copia)

   - Verificare il corretto caricamento degli assets
   - Mantenere la documentazione aggiornata

2. **Produzione**
   - Eseguire `npm run build` (niente `npm run copy`: `public_html/themes/<Tema>` è un symlink)

   - Verificare la presenza e l'accessibilità degli assets
   - Testare il funzionamento completo del tema

3. **Manutenzione**
   - Controllare regolarmente gli assets
   - Aggiornare la documentazione quando necessario
   - Mantenere i collegamenti tra i documenti

## Integrazione con il CMS

1. **Struttura degli Assets**
   - Gli assets dei temi devono essere in `public_html/themes/{ThemeName}`
   - Il CMS cerca gli assets in questa posizione
   - Lo script `copy` è FONDAMENTALE per mantenere questa struttura

2. **Caricamento degli Assets**
   - Il CMS utilizza i percorsi relativi per caricare gli assets
   - La struttura delle directory deve essere mantenuta
   - Gli assets devono essere accessibili via web

3. **Gestione dei Temi**
   - Ogni tema ha la sua pipeline di build
   - Gli assets vengono compilati separatamente
   - Lo script `copy` sincronizza gli assets con la directory pubblica

## Best Practices per il CMS

1. **Sviluppo Temi**
   - Seguire la struttura documentata
   - Utilizzare gli script di build corretti
   - Mantenere la sincronizzazione degli assets

2. **Integrazione**
   - Verificare i percorsi degli assets
   - Testare il caricamento nel CMS
   - Controllare la compatibilità

3. **Manutenzione**
   - Aggiornare regolarmente gli assets
   - Verificare l'integrità dei file
   - Mantenere la documentazione aggiornata

## Troubleshooting

1. **Assets non trovati**
   - Verificare l'esecuzione dello script `copy`
   - Controllare i permessi delle directory
   - Verificare i percorsi nel CMS

2. **Errori di Caricamento**
   - Controllare la struttura delle directory
   - Verificare la compilazione degli assets
   - Testare l'accessibilità via web

3. **Problemi di Cache**
   - Pulire la cache del browser
   - Aggiornare la cache del CMS
   - Verificare i timestamp dei file

## Collegamenti tra versioni di assets.md
* [assets.md](laravel/modules/xot/docs/assets.md)
* [assets.md](laravel/modules/cms/docs/themes/assets.md)
* [assets.md](laravel/themes/one/docs/assets.md)

## themes/vite-errors-2.md

<!-- source: themes/vite-errors-2.md -->

---
title: "vite errors 2"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "vite errors 2"
issues: []
discussions: []
---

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

### Struttura Standard di un Tema
```
ThemeName/
├── resources/
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
├── dist/
├── package.json
└── vite.config.js
```

## Risoluzione

### 1. Verifica Preliminare
```bash
cd /var/www/html/_bases/base_predict_fila5_mono/laravel/Themes/[NomeTema]
```

### 2. Processo di Compilazione
```bash
# Installazione dipendenze
npm install

# Compilazione tema
npm run copy
```

### 3. Verifica Post-Compilazione
```bash
# Controllo manifest
cat dist/manifest.json

# Verifica permessi
ls -la dist/
```

## Prevenzione

### Integrazione nel Workflow di Sviluppo
1. Aggiungere controlli pre-commit per la compilazione dei temi
2. Implementare test automatici per la verifica degli asset
3. Documentare le modifiche alla struttura del tema

### Monitoraggio
- Log degli errori di compilazione
- Controlli periodici dei manifest
- Verifica dell'integrità dei file compilati

## Collegamenti Correlati
- [Documentazione Generale Errori](/docs/errors/README.md)
- [Gestione Temi CMS](../themes/README.md)
- [Processo di Deploy](../../../docs/deployment/themes.md)

## Note Tecniche
- La compilazione deve essere eseguita per ogni tema individualmente
- I manifest sono specifici per tema
- La configurazione Vite deve essere allineata con la struttura Laravel

## Troubleshooting

### Configurazione Vite
```javascript
// vite.config.js
export default defineConfig({
    build: {
        outDir: 'dist',
        manifest: true,
        rollupOptions: {
            input: [
                'resources/css/app.css',
                'resources/js/app.js'
            ]
        }
    }
});
```

### Comandi di Debug
```bash
# Verifica Node.js e npm
node -v
npm -v

# Pulizia cache
npm cache clean --force

# Ricompilazione forzata
rm -rf dist/ node_modules/
npm install && npm run copy
```

## Manutenzione
- Aggiornare regolarmente le dipendenze npm
- Verificare la compatibilità con le versioni Laravel
- Mantenere backup dei file di configurazione

## themes/vite-errors-gestione-errori.md

<!-- source: themes/vite-errors-gestione-errori.md -->

---
title: "vite errors 2"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "vite errors 2"
issues: []
discussions: []
status: draft
---

# Gestione Errori Vite nei Temi

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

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

### Struttura Standard di un Tema
```
ThemeName/
├── resources/
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
├── dist/
├── package.json
└── vite.config.js
```

## Risoluzione

### 1. Verifica Preliminare
```bash
cd /var/www/html/_bases/base_predict_fila3_mono/laravel/Themes/[NomeTema]
```

### 2. Processo di Compilazione
```bash
# Installazione dipendenze
npm install

# Compilazione tema
# public_html/themes/<Tema> è un symlink a laravel/Themes/<Tema>/public: niente npm run copy (Modules/Xot/docs/wiki/concepts/public-html-symlink-assets.md)
```

### 3. Verifica Post-Compilazione
```bash
# Controllo manifest
cat dist/manifest.json

# Verifica permessi
ls -la dist/
```

## Prevenzione

### Integrazione nel Workflow di Sviluppo
1. Aggiungere controlli pre-commit per la compilazione dei temi
2. Implementare test automatici per la verifica degli asset
3. Documentare le modifiche alla struttura del tema

### Monitoraggio
- Log degli errori di compilazione
- Controlli periodici dei manifest
- Verifica dell'integrità dei file compilati

## Collegamenti Correlati
- [Documentazione Generale Errori](/docs/errors/README.md)
- [Gestione Temi CMS](../../../../Themes/README.md)
- [Processo di Deploy](../wiki/reference/raccolta-interfaccia-parte-b.md#themes-03a1b484c7)

## Note Tecniche
- La compilazione deve essere eseguita per ogni tema individualmente
- I manifest sono specifici per tema
- La configurazione Vite deve essere allineata con la struttura Laravel

## Troubleshooting

### Configurazione Vite
```javascript
// vite.config.js
export default defineConfig({
    build: {
        outDir: 'dist',
        manifest: true,
        rollupOptions: {
            input: [
                'resources/css/app.css',
                'resources/js/app.js'
            ]
        }
    }
});
```

### Comandi di Debug
```bash
# Verifica Node.js e npm
node -v
npm -v

# Pulizia cache
npm cache clean --force

# Ricompilazione forzata
rm -rf dist/ node_modules/
npm install

npm install && npm run build
```

## Manutenzione
- Aggiornare regolarmente le dipendenze npm
- Verificare la compatibilità con le versioni Laravel
- Mantenere backup dei file di configurazione

## themes/vite-errors.md

<!-- source: themes/vite-errors.md -->

---
title: "vite errors"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "vite errors"
issues: []
discussions: []
status: draft
---

# Gestione Errori Vite nei Temi

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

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

### Struttura Standard di un Tema
```
ThemeName/
├── resources/
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
├── dist/
├── package.json
└── vite.config.js
```

## Risoluzione

### 1. Verifica Preliminare
```bash
cd /var/www/html/_bases/base_predict_fila5_mono/laravel/Themes/[NomeTema]
```

### 2. Processo di Compilazione
```bash
# Installazione dipendenze
npm install

# Compilazione tema
# public_html/themes/<Tema> è un symlink a laravel/Themes/<Tema>/public: niente copia (Modules/Xot/docs/wiki/concepts/public-html-symlink-assets.md)

```

### 3. Verifica Post-Compilazione
```bash
# Controllo manifest
cat dist/manifest.json

# Verifica permessi
ls -la dist/
```

## Prevenzione

### Integrazione nel Workflow di Sviluppo
1. Aggiungere controlli pre-commit per la compilazione dei temi
2. Implementare test automatici per la verifica degli asset
3. Documentare le modifiche alla struttura del tema

### Monitoraggio
- Log degli errori di compilazione
- Controlli periodici dei manifest
- Verifica dell'integrità dei file compilati

## Collegamenti Correlati
- [Documentazione Generale Errori](/project_docs/errors/README.md)
- [Documentazione del modulo Cms](../README.md)
- [Gestione dei temi](../../../../Themes/README.md)
- [Processo di Deploy](../../project_docs/deployment/themes.md)
- [Workflow del manifest Vite](../wiki/reference/raccolta-interfaccia-parte-c.md#theme-vite-manifest-workflow-215e541da8)

## Note Tecniche
- La compilazione deve essere eseguita per ogni tema individualmente
- I manifest sono specifici per tema
- La configurazione Vite deve essere allineata con la struttura Laravel

## Troubleshooting

### Configurazione Vite
```javascript
// vite.config.js
export default defineConfig({
    build: {
        outDir: 'dist',
        manifest: true,
        rollupOptions: {
            input: [
                'resources/css/app.css',
                'resources/js/app.js'
            ]
        }
    }
});
```

### Comandi di Debug
```bash
# Verifica Node.js e npm
node -v
npm -v

# Pulizia cache
npm cache clean --force

# Ricompilazione forzata
rm -rf dist/ node_modules/
npm install

npm install && npm run build
```

## Manutenzione
- Aggiornare regolarmente le dipendenze npm
- Verificare la compatibilità con le versioni Laravel
- Mantenere backup dei file di configurazione

## themes/vite-errors_2.md

<!-- source: themes/vite-errors_2.md -->

---
title: "vite errors 2"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "vite errors 2"
issues: []
discussions: []
---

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

### Struttura Standard di un Tema
```
ThemeName/
├── resources/
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
├── dist/
├── package.json
└── vite.config.js
```

## Risoluzione

### 1. Verifica Preliminare
```bash
cd /var/www/html/_bases/base_predict_fila3_mono/laravel/Themes/[NomeTema]
```

### 2. Processo di Compilazione
```bash
# Installazione dipendenze
npm install

# Compilazione tema
npm run copy
```

### 3. Verifica Post-Compilazione
```bash
# Controllo manifest
cat dist/manifest.json

# Verifica permessi
ls -la dist/
```

## Prevenzione

### Integrazione nel Workflow di Sviluppo
1. Aggiungere controlli pre-commit per la compilazione dei temi
2. Implementare test automatici per la verifica degli asset
3. Documentare le modifiche alla struttura del tema

### Monitoraggio
- Log degli errori di compilazione
- Controlli periodici dei manifest
- Verifica dell'integrità dei file compilati

## Collegamenti Correlati
- [Documentazione Generale Errori](/docs/errors/README.md)
- [Gestione Temi CMS](../themes/README.md)
- [Processo di Deploy](../../docs/deployment/THEMES.md)

## Note Tecniche
- La compilazione deve essere eseguita per ogni tema individualmente
- I manifest sono specifici per tema
- La configurazione Vite deve essere allineata con la struttura Laravel

## Troubleshooting

### Configurazione Vite
```javascript
// vite.config.js
export default defineConfig({
    build: {
        outDir: 'dist',
        manifest: true,
        rollupOptions: {
            input: [
                'resources/css/app.css',
                'resources/js/app.js'
            ]
        }
    }
});
```

### Comandi di Debug
```bash
# Verifica Node.js e npm
node -v
npm -v

# Pulizia cache
npm cache clean --force

# Ricompilazione forzata
rm -rf dist/ node_modules/
npm install && npm run copy
```

## Manutenzione
- Aggiornare regolarmente le dipendenze npm
- Verificare la compatibilità con le versioni Laravel
- Mantenere backup dei file di configurazione
