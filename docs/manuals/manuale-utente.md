---
title: "Manuale utente — Pannello Cms"
document_type: guide
type: user-manual
status: active
module: Cms
updated: 2026-12-28
qmd: "manuale utente cms pannello admin pagine sezioni contenuti menu allegati temi aspetto"
---

# Manuale utente — Pannello Cms

Questo manuale descrive il pannello del modulo **Cms**, su `/cms/admin`. Ogni schermata è una cattura reale, con data
e rotta nella didascalia e la sua impronta in `screenshots.json`.

## Scopo

Il pannello serve a scrivere le pagine del sito pubblico: testi, sezioni ripetute (testata, piè di pagina), menu e
allegati. Il super-admin sceglie anche il tema e l'aspetto. Il sito pubblico legge questi contenuti dallo slug,
cioè dall'ultima parte dell'indirizzo della pagina.

## Accesso

1. Apri `/cms/admin/login`.
2. Scrivi **Email** e **Password**. **Mostra password** fa vedere quello che scrivi.
3. Spunta **Ricordami** solo su un computer tuo.
4. Premi **Accedi**.

Se non ricordi la password, premi **Hai smarrito la password?**.

![Pagina di accesso al pannello Cms](assets/cms-admin-login.webp)

*Figura: pagina di accesso al pannello Cms — schermata reale del 28 dicembre 2026 (`/cms/admin/login`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Entrare non basta per modificare: servono i permessi descritti in [Attori e capacita'](#attori-e-capacita).

## Dashboard

Rotta: `/cms/admin`. Il riquadro **Panoramica pannello** elenca le sezioni che puoi aprire: premi quella che ti serve.
Il menu a sinistra ha tre gruppi: **Aspetto**, **Contenuti** e **Configurazione**.

![Dashboard del pannello Cms con la panoramica delle sezioni](assets/cms-admin-dashboard.webp)

*Figura: dashboard del pannello Cms con la panoramica delle sezioni — schermata reale del 28 dicembre 2026 (`/cms/admin`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Ogni elenco funziona allo stesso modo: **Cerca** filtra le righe, l'occhio apre il dettaglio, la matita la modifica, il
cestino elimina. I pulsanti compaiono solo se hai il permesso.

## Pagine

Rotta: `/cms/admin/pages`. L'elenco mostra **Titolo**, **Indirizzo (slug)** e **Descrizione**. In alto a destra si
sceglie la lingua dei contenuti.

![Elenco delle pagine del sito](assets/cms-admin-pages.webp)

*Figura: elenco delle pagine del sito — schermata reale del 28 dicembre 2026 (`/cms/admin/pages`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

### Creare una pagina

1. Premi **Crea pagina**.
2. Scrivi **Titolo** e **Indirizzo (slug)**, tutti e due obbligatori. Lo slug si ricava dal titolo se è vuoto.
3. Se vuoi, apri **Come appare su Google** e scrivi titolo e descrizione per i risultati di ricerca.
4. In **Contenuto** premi **Aggiungi blocco** e scegli il tipo di blocco. **Barra laterale** e **Piè di pagina**
   funzionano allo stesso modo.
5. Premi **Salva**. **Salva & nuovo** salva e apre un altro modulo vuoto; **Annulla** esce senza salvare.

![Modulo per creare una pagina](assets/cms-admin-pages-create.webp)

*Figura: modulo per creare una pagina — schermata reale del 28 dicembre 2026 (`/cms/admin/pages/create`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Se manca un campo obbligatorio, la pagina non si salva e il campo viene segnalato.

### Modificare una pagina

1. Nell'elenco premi la matita.
2. Scegli la lingua in alto a destra, cambia i campi e premi **Salva**.
3. Apri la pagina sul sito e controlla il risultato.

![Modifica di una pagina esistente](assets/cms-admin-pages-edit.webp)

*Figura: modifica di una pagina esistente — schermata reale del 28 dicembre 2026 (`/cms/admin/pages/{id}/edit`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Cambiare lo slug cambia l'indirizzo: i vecchi link non funzionano più.

## Sezioni

Rotta: `/cms/admin/sections`. Una sezione è un pezzo di sito che si ripete, per esempio la testata o il piè di pagina.

![Elenco delle sezioni del sito](assets/cms-admin-sections.webp)

*Figura: elenco delle sezioni del sito — schermata reale del 28 dicembre 2026 (`/cms/admin/sections`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Per cambiarne una premi la matita. In **Contenuto** ogni blocco porta il suo nome (Paragrafo, Titolo…). Le frecce
spostano il blocco, il cestino lo toglie, la freccia a destra lo chiude. **Aggiungi blocco** ne mette uno nuovo.
Il campo **Modello** di un blocco sceglie la vista con cui il sito lo disegna. Alla fine premi **Salva**.

![Modifica di una sezione con due blocchi, un paragrafo e un titolo](assets/cms-admin-sections-edit.webp)

*Figura: modifica di una sezione con due blocchi, un paragrafo e un titolo — schermata reale del 28 dicembre 2026 (`/cms/admin/sections/{id}/edit`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

## Contenuti di pagina

Rotta: `/cms/admin/page-contents`. Sono testi a blocchi con un **Nome** e un **Indirizzo (slug)**. Si creano con
**Crea contenuto** e si modificano come le sezioni.

![Elenco dei contenuti di pagina](assets/cms-admin-page-contents.webp)

*Figura: elenco dei contenuti di pagina — schermata reale del 28 dicembre 2026 (`/cms/admin/page-contents`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

## Menu

Rotta: `/cms/admin/menus`. Un menu ha un **Titolo** e un elenco di voci.

1. Apri un menu con la matita, o premi il pulsante di creazione.
2. Per ogni voce scrivi **Titolo** e **Indirizzo (URL)**, tutti e due obbligatori. **Aggiungi voce** ne aggiunge una.
3. Sposta le voci con le frecce, toglile con il cestino.
4. Scegli se il link si apre nella **Scheda corrente** o in una **Nuova scheda o finestra**. L'**Icona** è facoltativa.
5. Premi **Salva**.

![Modifica di un menu con due voci](assets/cms-admin-menus-edit.webp)

*Figura: modifica di un menu con due voci — schermata reale del 28 dicembre 2026 (`/cms/admin/menus/{id}/edit`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

## Allegati

Rotta: `/cms/admin/attachments`. L'elenco mostra **Titolo**, **Descrizione**, **Indirizzo (slug)** e **Archivio**, cioè
dove sta il file. Per aggiungerne uno premi **Crea allegato**, compila **Titolo**, **Indirizzo (slug)** e **Archivio**
(obbligatori), carica il file e premi **Salva**. Il caricamento di un file non è stato provato per questo manuale.

![Elenco degli allegati](assets/cms-admin-attachments.webp)

*Figura: elenco degli allegati — schermata reale del 28 dicembre 2026 (`/cms/admin/attachments`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Gli allegati li gestiscono solo `cms::admin` e super-admin: per gli altri la policy nega ogni azione.

## Aspetto del sito e temi

Solo per il **super-admin**.

- **Aspetto del sito → Intestazione** (`/cms/admin/appearance/headernav`): sfondo, modello, classe CSS e stile della
  testata.
- **Aspetto del sito → Percorso di navigazione** (`/cms/admin/appearance/breadcrumb`): classe CSS e stile.
- **Aspetto del sito → Piè di pagina** (`/cms/admin/appearance/footer`): sfondo e modello.
- **Temi** (`/cms/admin/themes`): i temi installati; quello attivo ha l'etichetta **In uso**.

Cambia i campi e premi **Salva modifiche**. L'effetto sul sito pubblico non è stato provato per questo manuale.

![Aspetto dell'intestazione del sito: sfondo, modello e stile](assets/cms-admin-headernav.webp)

*Figura: aspetto dell'intestazione del sito: sfondo, modello e stile — schermata reale del 28 dicembre 2026 (`/cms/admin/appearance/headernav`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

## Impostazioni

Rotta: `/cms/admin/setting`. Solo per il **super-admin**. Due campi: **Tema del sito pubblico** (obbligatorio) e
**Registra viste e traduzioni del tema**. Premi **Salva** per confermare. Un tema sbagliato cambia tutto il sito:
controllalo subito dopo.

![Impostazioni del modulo Cms con la scelta del tema](assets/cms-admin-setting.webp)

*Figura: impostazioni del modulo Cms con la scelta del tema — schermata reale del 28 dicembre 2026 (`/cms/admin/setting`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

## Attori e capacita'

| Attore | Capacita' verificata | Verifica |
|---|---|---|
| Ospite | Consulta contenuti risolvibili solo se le protezioni della pagina e della rotta lo consentono; non ha accesso editoriale. | [PageSlugMiddleware](../../app/Http/Middleware/PageSlugMiddleware.php) e [test fail-closed](../../tests/Unit/Http/Middleware/PageSlugMiddlewareFailClosedTest.php). |
| Utente normale autenticato | Puo' operare sulle risorse solo con il relativo permesso (`page.*`, `page_content.*`, `section.*`, `menu.*`), quando il pannello consente l'accesso. | [PagePolicy](../../app/Models/Policies/PagePolicy.php#L15-L65) e policy analoghe. |
| Utente in gruppo/ruolo | I permessi assegnati al ruolo determinano le azioni; il solo ruolo non bypassa le policy, salvo `cms::admin` o `super-admin`. | [CmsBasePolicy](../../app/Models/Policies/CmsBasePolicy.php#L14-L25). |
| Admin | Il ruolo `cms::admin` ha bypass verificato su tutte le policy Cms che estendono `CmsBasePolicy`; il solo ruolo generico `admin` non costituisce bypass Cms. | [CmsBasePolicy](../../app/Models/Policies/CmsBasePolicy.php#L14-L25). |
| Super-admin | Bypass verificato su tutte le policy Cms che estendono `CmsBasePolicy`. | [CmsBasePolicy](../../app/Models/Policies/CmsBasePolicy.php#L14-L25). |
| Operatore/moderatore | N/A verificato, salvo permessi granulari o ruolo `cms::admin` esplicitamente assegnati. | Nessun ruolo speciale Cms trovato. |

## Prerequisiti e limiti

- Il ruolo generico `admin` non basta: servono `cms::admin`, `super-admin` o il permesso della singola azione.
- Una pagina con un middleware non ammesso risponde 503, non diventa pubblica.
- Il bypass vale per le policy che estendono `CmsBasePolicy`; non va esteso a classi non verificate.
- Le schermate sono di un super-admin: gli altri ruoli non sono stati provati a video.
- La pagina pubblica non è fotografata qui: questo manuale copre solo il pannello.

## Riferimenti owner

- [README](../README.md)
- [CmsBasePolicy](../../app/Models/Policies/CmsBasePolicy.php)
- [PagePolicy](../../app/Models/Policies/PagePolicy.php)
- [PageContentPolicy](../../app/Models/Policies/PageContentPolicy.php)
- [SectionPolicy](../../app/Models/Policies/SectionPolicy.php)
- [MenuPolicy](../../app/Models/Policies/MenuPolicy.php)
- [ModulePolicy](../../app/Models/Policies/ModulePolicy.php) (modello)
- [AttachmentPolicy](../../app/Models/Policies/AttachmentPolicy.php)
- [PageForm](../../app/Filament/Resources/PageResource/Schemas/PageForm.php)
- [GetPageAction](../../app/Actions/GetPageAction.php)
- [PageSlugMiddleware](../../app/Http/Middleware/PageSlugMiddleware.php)
- [ValidatePageMiddlewareAction](../../app/Actions/ValidatePageMiddlewareAction.php)
- [Test fail-closed](../../tests/Unit/Http/Middleware/PageSlugMiddlewareFailClosedTest.php)
- [test gestione pagine](../../tests/Feature/PageManagementBusinessLogicTest.php)
- [test policy](../../tests/Unit/Models/Policies/PoliciesTest.php)

## Configurazione

`config/config.php` del modulo dichiara: `page_middleware_allowlist`
(default `auth`, `throttle`; un middleware fuori allowlist rende la pagina
503, classi incluse) e `container0_models` (mappa contenitore URL→modello,
default vuota; il modello è mostrato solo se la policy `view` lo consente
anche a un ospite). Il tema pubblico si cambia dalla `SettingPage`
super-admin (`pub_theme`, `register_pub_theme`, salvati in
`config/{tenant}/xra.php`). Le altre cartelle `config/*.php` (badge,
button, form, input, navbar, panel, std, xra) sono definizioni di
componenti, non leve operative per l'editor.

## Accessibilità, performance, sicurezza

- Titoli, slug e metadati SEO sono responsabilità editoriale: uno slug
  cambiato rompe i link esistenti (404), verificalo sul front office.
- La risoluzione slug è fail-closed: middleware non ammesso = 503, mai
  pagina pubblica per errore.
- Un titolo per ogni sezione, un testo alternativo per le immagini che danno informazioni, link che dicono dove portano (mai
  «clicca qui»).
- Dopo il salvataggio guarda la pagina anche dal telefono.
- Non inserire nei blocchi dati personali reali: le pagine pubbliche sono
  indicizzabili e gli screenshot del manuale restano nella storia Git.

## Da telefono

Da telefono il menu si apre dalle tre righe in alto a sinistra.

![Elenco delle pagine da telefono, senza pagine create](assets/cms-admin-pages-mobile.webp)

*Figura: elenco delle pagine da telefono, ancora vuoto — schermata reale del 28 dicembre 2026 (`/cms/admin/pages`, 390x844), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

## Troubleshooting

| Sintomo | Causa verificabile | Azione |
|---|---|---|
| Pagina pubblica 503 | Middleware dichiarato fuori allowlist | Super-admin: correggi pagina o allowlist in config |
| Pagina 404 | Slug cambiato o contenuto non risolvibile | Verifica slug in PageResource |
| Editor senza voci Cms | Permessi granulari assenti; `admin` generico non basta | Assegnare `page.*` ecc. o `cms::admin` |
| Allegati non modificabili | AttachmentPolicy nega azioni ordinarie | Solo bypass `cms::admin`/`super-admin` |
| Cambio tema senza effetto | Tema non registrato o directory assente | SettingPage: `pub_theme` + `register_pub_theme` |

Guide per figura: [user.md](user.md), [admin.md](admin.md), [superadmin.md](superadmin.md), indice [README.md](index.md).
