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

Testo uguale o quasi a [Gestione Errori Vite nei Temi](../reference/raccolta-interfaccia-parte-a.md#vite-errors-0e28a61e79), [Compilazione e Pubblicazione dei Temi](interfaccia.md#theme-compilation-1-5cd7eefc4e), [Gestione Errori Vite nei Temi](../reference/raccolta-interfaccia-parte-a.md#vite-errors-gestione-errori-859f7b9a09). Originale: `git cat-file -p af9af4b1c9580b62d89e3538fb4a8e7181f76310`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/argomenti/errori-risolti.md`.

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
