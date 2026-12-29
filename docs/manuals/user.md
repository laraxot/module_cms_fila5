---
title: "Cms — manuale utente front office"
type: user-manual
status: active
module: Cms
updated: 2026-12-28
issues: [1337]
---

# Cms — manuale utente front office

Scopo: consultare le pagine pubbliche del sito (tema Zero).

Operazioni:
1. Apri l'URL della pagina: lo slug viene risolto dal Cms e il contenuto è
   composto dai blocchi configurati dall'editor.
2. Se la pagina richiede autenticazione, vieni rimandato al login: è il
   middleware dichiarato sulla pagina, non un errore.
3. La radice `/` reindirizza alla lingua corrente (`/{locale}`).

Cosa non puoi fare: modificare contenuti, vedere pagine non risolvibili o
protette, accedere al pannello editoriale senza permessi Cms.

Errori frequenti: pagina 404 perché slug cambiato dall'editor; pagina 503
quando un middleware dichiarato non è ammesso dalla configurazione
(fail-closed: segnala URL e ora a chi gestisce il sito, non riprovare in
loop).

Nessuna schermata qui: le pagine del sito pubblico non sono ancora fotografate. Il manuale utente copre il pannello.

— Enigmista, corsia manuals gruppo A
