---
title: "Cms — manuale editor/admin"
type: user-manual
status: active
module: Cms
updated: 2026-12-28
issues: [1337]
---

# Cms — manuale editor/admin

Accesso: pannello Filament con permessi granulari `page.*`,
`page_content.*`, `section.*`, `menu.*` (abilità `viewAny`, `view`,
`create`, `update`, `delete`, `restore`, `forceDelete` secondo policy),
oppure ruolo `cms::admin` con bypass. Il solo ruolo generico `admin` non
costituisce bypass Cms.

Operazioni (risorse reali, `app/Filament/Resources/`):
1. Pagine (`PageResource`): titolo e slug richiesti; lo slug si ricava dal
   titolo se vuoto. Configura blocchi di contenuto, sidebar, footer e
   metadati SEO, poi salva.
2. Contenuti (`PageContentResource`), sezioni (`SectionResource`), menu
   (`MenuResource`): compongono le pagine; verifica sempre il risultato
   sul front office con lingua e utente di prova.
3. Allegati (`AttachmentResource`): azioni ordinarie negate dalla policy;
   vale solo il bypass `cms::admin`/`super-admin`.
4. Aspetto (cluster Appearance: Breadcrumb, Footer, Headernav), pagina
   Themes e Impostazioni: solo super-admin (`SuperAdminOnlyTrait`);
   `cms::admin` e gli editor con permessi granulari non le aprono.

Attenzione: un middleware dichiarato sulla pagina ma non ammesso dalla
allowlist di configurazione rende la pagina 503 (fail-closed), non
pubblica. Non duplicare una pagina CMS con un alias Folio nel tema.

Schermate: nel [manuale utente](manuale-utente.md). Mai fotografare chiavi o dati reali.

— Enigmista, corsia manuals gruppo A
