---
title: "index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "index"
issues: []
discussions: []
---

# Indice della Documentazione - Blocchi CMS

## Collegamenti Correlati
<<<<<<< HEAD
- [Indice CMS](../index.md)
- [README CMS](../README.md)
- [Blocchi](../blocks.md)
- [Componenti Blocchi Contenuto](../componenti-blocchi-contenuto.md)
- [Namespace Componenti Blocchi](../namespace-componenti-blocchi.md)
=======
- [Indice CMS](../../archive/docs-legacy/docs/index.md)
- [README CMS](../README.md)
- [Blocchi](../blocks.md)
- [Componenti Blocchi Contenuto](../../archive/docs-legacy/docs/componenti-blocchi-contenuto.md)
- [Namespace Componenti Blocchi](../../archive/docs-legacy/docs/namespace-componenti-blocchi.md)
>>>>>>> laraxot/dev
- [Documentazione Generale](../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../../docs/collegamenti-documentazione.md)

## Panoramica
I blocchi sono componenti riutilizzabili che compongono le sezioni del sito. Ogni blocco ha uno scopo specifico e può essere inserito in diverse sezioni tramite i file JSON di configurazione.
- [Documentazione Generale <nome progetto>](../../../../../docs/README.md)
- [Collegamenti Documentazione](../../../../../../docs/collegamenti-documentazione.md)

## Panoramica
I blocchi sono componenti riutilizzabili che compongono le sezioni del sito <nome progetto>. Ogni blocco ha uno scopo specifico e può essere inserito in diverse sezioni tramite i file JSON di configurazione.

## Blocchi Disponibili

### Navigazione e Layout
- [Header](./header.md) - Blocco header con logo, navigazione e dropdown utente
<<<<<<< HEAD
- [Footer](./footer.md) - Blocco footer con copyright, link e contatti
- [Navigation](./navigation.md) - Blocco di navigazione personalizzabile
- [Container](./container.md) - Blocco container per strutturare il layout

### Contenuti
- [Hero](./hero.md) - Blocco hero per sezioni in evidenza
- [Text](./text.md) - Blocco testo per contenuti testuali
- [CTA](./cta.md) - Blocco call-to-action per conversioni
=======
- [Footer](../../archive/docs-legacy/docs/blocks/footer.md) - Blocco footer con copyright, link e contatti
- [Navigation](../../archive/docs-legacy/docs/blocks/navigation.md) - Blocco di navigazione personalizzabile
- [Container](./container.md) - Blocco container per strutturare il layout

### Contenuti
- [Hero](../../archive/docs-legacy/docs/blocks/hero.md) - Blocco hero per sezioni in evidenza
- [Text](./text.md) - Blocco testo per contenuti testuali
- [CTA](../../archive/docs-legacy/docs/blocks/cta.md) - Blocco call-to-action per conversioni
>>>>>>> laraxot/dev
- [Features](./features.md) - Blocco per elencare caratteristiche/servizi
- [Testimonials](./testimonials.md) - Blocco per testimonianze
- [Team](./team.md) - Blocco per presentare il team
- [FAQ](./faq.md) - Blocco per domande frequenti
- [Pricing](./pricing.md) - Blocco per piani tariffari

### Media
- [Image](./image.md) - Blocco per immagini singole
- [Gallery](./gallery.md) - Blocco per gallerie di immagini
- [Video](./video.md) - Blocco per contenuti video
- [Slider](./slider.md) - Blocco per carousel/slider

### Interattivi
- [Form](./form.md) - Blocco per form di contatto
- [Map](./map.md) - Blocco per mappe
<<<<<<< HEAD
- [Social](./social.md) - Blocco per link social
=======
- [Social](../../archive/docs-legacy/docs/blocks/social.md) - Blocco per link social
>>>>>>> laraxot/dev
- [Search](./search.md) - Blocco per ricerca

## Struttura dei Blocchi

Ogni blocco segue una struttura standardizzata:

1. **View Blade**: `Modules/Cms/resources/views/blocks/[nome-blocco].blade.php`
2. **Configurazione JSON**: Definita nei file `config/local/<directory progetto>/database/content/sections/[id].json`
2. **Configurazione JSON**: Definita nei file `config/local/<nome progetto>/database/content/sections/[id].json`
3. **Stili CSS**: Definiti in `Themes/One/resources/css/blocks/[nome-blocco].css`

## Implementazione

L'implementazione di un blocco richiede:

1. Creazione della view Blade
2. Definizione della struttura JSON
3. Creazione degli stili CSS
4. Documentazione del blocco

## Best Practices

1. Mantenere i blocchi modulari e riutilizzabili
2. Evitare dipendenze tra blocchi
3. Supportare la responsività
4. Garantire l'accessibilità
5. Ottimizzare le performance
6. Documentare ogni blocco con esempi

## Note Importanti

- Ogni blocco deve essere autocontenuto e non dipendere da altri blocchi
- I blocchi devono supportare la localizzazione tramite le chiavi del file JSON
- L'implementazione deve seguire le convenzioni di naming del progetto

