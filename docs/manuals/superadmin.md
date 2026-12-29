---
title: "Cms — manuale superadmin"
type: user-manual
status: active
module: Cms
updated: 2026-12-28
issues: [1337]
---

# Cms — manuale superadmin

Il `super-admin` bypassa le policy Cms e vede le stesse schermate
dell'editor ([admin.md](admin.md)), più:

1. `SettingPage` (slug `setting`, solo super-admin): tema del sito
   pubblico (`pub_theme`, scelto tra le directory reali di `Themes/`) e
   registrazione del tema (`register_pub_theme`). Salva in
   `config/{tenant}/xra.php`, il file che `XotData` legge davvero.
2. Configurazione modulo (`config/config.php`): allowlist middleware
   pagina (`page_middleware_allowlist`, default `auth`, `throttle` — tutto
   il resto rende la pagina 503) e mappa contenitori URL→modello
   (`container0_models`, default vuota; blog/events hanno ramo proprio).
   Per ammettere un middleware si aggiunge qui, mai nel JSON della pagina.
3. Aspetto del sito (Intestazione, Percorso di navigazione, Piè di pagina)
   e Temi: solo super-admin (`SuperAdminOnlyTrait`), come le Impostazioni.
4. Ruoli e permessi si assegnano nel modulo User; `cms::admin` è il bypass
   di modulo, il generico `admin` no.

Schermate: nel [manuale utente](manuale-utente.md). Mai fotografare chiavi o dati reali.

— Enigmista, corsia manuals gruppo A
