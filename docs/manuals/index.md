---
title: "Manuale Cms"
type: manuals-index
status: active
module: Cms
audience: utente, amministratore, super-admin, agente AI
created: 2026-12-26
updated: 2026-12-28
issues: [1337, 1290]
qmd: "manuale cms indice ingresso pannello ruoli menu problemi"
---

# Manuale Cms

Cms gestisce **pagine, contenuti, sezioni e menu** del sito pubblico.

## In breve

- **Dove**: pannello `/cms/admin`, accesso da `/cms/admin/login`
- **Per chi**: chi scrive e pubblica i contenuti
- **Non fa**: non decide l'aspetto grafico, che è del tema Zero

## Cosa vuoi fare?

| Voglio… | Vai a |
|---|---|
| Pubblicare una pagina | [Creare una pagina](manuale-utente.md#creare-una-pagina) |
| Risolvere un errore su una pagina | [Troubleshooting](manuale-utente.md#troubleshooting) |
| Cambiare il tema pubblico | [Guida super-admin](superadmin.md) |

## Chi può fare cosa

| Chi sei | Cosa puoi fare |
|---|---|
| Visitatore | Legge le pagine pubbliche: [guida](user.md) |
| Chi ha i permessi `page.*`, `page_content.*`, `section.*`, `menu.*` | Le sole azioni corrispondenti: [guida](admin.md) |
| `cms::admin` | Entra nel pannello e supera le policy del modulo, allegati compresi. Non vede Temi, Aspetto e Impostazioni |
| `super-admin` | Tutto: [guida](superadmin.md) |

## Voci del pannello

| Voce del menu | A cosa serve | Codice |
|---|---|---|
| Pagine | Titolo, indirizzo e blocchi di una pagina | [PageResource](../../app/Filament/Resources/PageResource.php) |
| Contenuti di pagina | Contenuti riutilizzabili | [PageContentResource](../../app/Filament/Resources/PageContentResource.php) |
| Sezioni | Parti comuni delle pagine | [SectionResource](../../app/Filament/Resources/SectionResource.php) |
| Menu | Voci di navigazione | [MenuResource](../../app/Filament/Resources/MenuResource.php) |
| Allegati | Solo `cms::admin` e super-admin | [AttachmentResource](../../app/Filament/Resources/AttachmentResource.php) |
| Temi; Intestazione, Piè di pagina, Percorso di navigazione | Aspetto del sito. Solo super-admin | [cluster Appearance](../../app/Filament/Clusters/Appearance/Pages) |
| Impostazioni | Tema pubblico e sua registrazione. Solo super-admin | [SettingPage](../../app/Filament/Pages/SettingPage.php) |

## Se qualcosa non va

| Cosa vedi | Perché | Cosa fare |
|---|---|---|
| Pagina 404 | Indirizzo cambiato o inesistente | Controlla lo slug della pagina |
| Pagina 503 | La pagina dichiara un middleware non ammesso dalla configurazione | Super-admin: correggi `page_middleware_allowlist` |
| Vai al login | La pagina richiede l'accesso | È voluto |

## Limiti e stato delle prove

- 13 schermate reali del 28 dicembre 2026, con dati sintetici, nel [manuale completo](manuale-utente.md). Provano che le pagine si aprono, non che salvataggi e invii riescano. Una è da telefono.
- La pagina pubblica non è ancora fotografata; caricamento degli allegati non provato.
- Le schermate sono state fatte solo da super-admin: prova con gli altri ruoli e prova di accessibilità non ancora eseguite.

## Altre pagine

- [Attori e permessi](../manuale-uso-attori.md)

## Dove guardare nel codice

Percorsi dalla radice del repository, utili anche agli agenti AI.

- `laravel/Modules/Cms/app/Models/Policies/CmsBasePolicy.php`: chi supera i permessi
- `laravel/Modules/Cms/config/config.php`: middleware ammessi sulle pagine

## PDF derivato

`manuale-utente.pdf` in questa cartella e' rigenerato il 2026-12-28 da `manuale-utente.md` con `bin/build-manuals-pdf.py` (base dev 383b461ce3, sha256 fonte: 1aaf153912385cc73ab178c27e02ee5153536eaddd304fb61cbcc3f92e7dfeb4); la fonte canonica resta il Markdown.

## Pagine confluite qui

Il 2026-12-28 (#1337) i contenuti ancora validi di `README.md`, `user-manual.md` sono stati riuniti in questa pagina. I testi originali si leggono con
`git show 383b461ce3:<percorso del file>`.

---

[Tutti i manuali](../../../../../docs/manuals/index.md) · [Regole dei file Markdown](../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md)
