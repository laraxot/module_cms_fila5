---
title: "ADR del modulo Cms"
type: index
tags: [adr, decisioni, cms]
created: 2026-11-18
module: Cms
updated: 2026-12-29
---

# adr/README.md - wiki canonical Cms (BMAD + second brain)

13 sorgenti consolidate lossless 2026-12-29: contenuti integrali sotto heading con path originale; duplicati esatti sha256 citati senza ripetere il corpo. Backup bundle+tar fuori repo sul server Ploi.

## adr/0000-template.md

<!-- source: adr/0000-template.md -->

---
status: proposed
date: YYYY-MM-DD
decision-makers: []
---

# ADR — <decisione in una riga>

## Contesto e problema

Quale fatto verificato rende necessaria la decisione? Chiudi con la domanda a cui risponde.

## Driver della decisione

- <vincolo, rischio o obiettivo>

## Alternative considerate

- <opzione e motivo per cui è seria>
- <opzione e motivo per cui è seria>

## Decisione

Scelta: **<opzione>**, perché <driver principale>.

## Conseguenze

- Positiva: <effetto>
- Negativa/debito: <effetto>

## Conferma

Indica test, static check o controllo ripetibile che dimostra il rispetto della decisione.

## adr/0001-cms-owns-page-resolution.md

<!-- source: adr/0001-cms-owns-page-resolution.md -->

---
title: "ADR — CMS e middleware possiedono la risoluzione delle pagine Folio"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-26
decision-makers: [team Laraxot]
module: Cms
---

# CMS e Folio risolvono le pagine tramite slug

## Contesto

Il front office usa pagine Folio sottili e blocchi configurati nei contenuti CMS (JSON di pagina).
Le rotte con un identificativo applicativo (`/tickets/{id}`, `/events/{slug}`, `/profile/{uuid}`) non sono però slug CMS
distinti: usano una pagina contenitore (`<container0>.view`) e delegano la visibilità del record al modulo owner. Il Cms è un
modulo condiviso: può essere installato senza conoscere quei moduli applicativi (Fixcity, Ticket, Blog, Meetup).

Domanda: chi decide che cosa mostra un URL pubblico e dove vive questa logica: il tema, la pagina Folio, il Cms o il modulo
applicativo?

## Driver della decisione

- Evitare duplicazioni tra CMS, Folio e temi: la stessa struttura deve valere per Sixteen e Design Comuni.
- Il Cms deve restare riutilizzabile senza Fixcity/Ticket: i domini applicativi si agganciano dal proprio service provider.
- Non divulgazione: una rotta legacy (`profile`, `user`, `users`) non può diventare un fallback pubblico né rivelare se un
  record esiste.
- La shell Folio del tema deve restare priva di logica di dominio (test statici sulle pagine, vedi Conferma).

## Alternative scartate

- Duplicare ogni pagina CMS in una view del tema.
- Spostare il routing applicativo nei componenti visuali.
- Usare `render()` nelle pagine Folio per fare redirect o fallback CMS.
- Considerare ogni segmento numerico una pagina CMS autonoma: così si perde il contenitore del dominio e si duplica la
  politica di visibilità del modulo owner.

## Decisione

CMS possiede risoluzione dello slug, contenuto e middleware pagina; il tema fornisce shell e viste dei blocchi senza creare
alias semantici.

- `Modules\Cms\Http\Middleware\PageSlugMiddleware` governa la protezione dichiarata dal JSON: contratto in
  [page-slug-middleware.md](../contracts/page-slug-middleware.md). Le route legacy `profile`, `user` e `users` non possono
  diventare un fallback pubblico: il middleware applica `GetPageAction` e risponde 404 quando non esiste un contenuto
  autorizzato (`rejectLegacyProfileRoutes()`, `PageSlugMiddleware.php:43-64`).
- Il tema passa solo i segmenti ricevuti da Folio e il data bag a `<x-page>`; non risolve `Page`, non calcola metadata, non
  sceglie layout e non introduce rami per login, ticket, blog o eventi.
- `Modules\Cms\View\Components\Page` risolve il contenitore CMS per le rotte dinamiche (`resolveDynamicContext()`) e mantiene
  gli identificativi applicativi nel data bag. Non trasforma gli identificativi in slug e non decide la visibilità dei
  record: la decide l'Action o la policy del modulo owner (vedi [0002](0002-container0-model-allowlist.md)). I metadati
  dinamici vanno negli attributi della richiesta prima del rendering dell'head; `Head` li considera prima dei fallback del
  CMS e del tenant ([page-meta-resolution-action.md](../contracts/page-meta-resolution-action.md)).
- I redirect di dominio non appartengono al Cms: il modulo owner li dichiara nel proprio middleware tramite il JSON della
  pagina. Il Cms resta riutilizzabile senza Fixcity/Ticket e il tema resta una shell generica.
- L'allowlist dei middleware è un punto di estensione: un modulo applicativo può aggiungere la propria classe dal proprio
  service provider (lo fa `FixcityServiceProvider::registerPageMiddleware()`). La validazione resta fail-closed, ma il Cms non
  elenca classi di domini opzionali nella propria configurazione o nel proprio codice
  ([0004](0004-page-middleware-allowlist.md)).

## Conseguenze

- Positive: la stessa struttura è riusabile tra temi; gli slug e la configurazione tenant diventano parte del contratto di
  pagina. Un contenitore CMS fornisce il blocco e i metadati comuni a molti record dinamici, mentre l'Action del modulo owner
  mantiene la privacy del record.
- Negative: la protezione di una pagina vale solo se il file Folio attacca `middleware(PageSlugMiddleware::class)`; una
  pagina che non lo fa ignora il campo `middleware` del suo JSON. Il data bag di `<x-page>` diventa un contratto implicito tra
  temi e Cms.
- Quando si alleggerisce una shell, i test feature devono verificare che le funzionalità precedenti siano ancora fornite dal
  middleware, dal JSON CMS, dall'Action o dalla route del modulo owner.

## Stato attuale

Il codice di oggi contraddice due frasi della decisione ("il Cms non elenca domini opzionali", "riutilizzabile senza
Fixcity/Ticket"). Misurato il 2026-11-26:

- `Modules/Cms/app/View/Components/Page.php:102` calcola `$isDynamicTicket = $container0 === 'tickets' && ctype_digit($slug0)`
  e, alle righe 115-123, costruisce un blocco `ticket_detail` con la view `pub_theme::components.pages.ticket-detail` e
  `header_active => 'all-services'`; alle righe 127-129 esce prima dei due `abort(404)` (righe 132 e 136). È un ramo di
  dominio Fixcity dentro il Cms. Da decidere (lead): spostarlo in un hook registrato da Fixcity oppure aggiornare questa
  decisione ammettendo l'eccezione.
- `Modules/Cms/app/Actions/Head/GetRobotsPolicyAction.php:38` elenca slug di pagine Fixcity
  (`HIDDEN_SLUGS = ['tickets.confirmation', 'segnalazione-dettaglio', 'segnalazioni.index']`): stessa natura, stesso esito da
  decidere.
- Il resto della decisione è rispettato: `PageSlugMiddleware.php` non nomina Ticket né Fixcity, e Fixcity estende
  l'allowlist da `FixcityServiceProvider.php:51-63`.

## Conferma

- Unit: `cd laravel && vendor/bin/pest Modules/Cms/tests/Unit/Http/Middleware/PageSlugMiddlewareFailClosedTest.php`: il
  middleware risponde 503 se la protezione non è determinabile, applica `auth` e `throttle`, lascia passare se nessuna pagina
  CMS corrisponde (invarianti `CMS-PAGE-SLUG-INV-1` ... `-INV-3`, `-INV-5`, `-INV-7`, `-INV-8`, `-INV-9` del
  [contratto](../contracts/page-slug-middleware.md); `-INV-6` e `-INV-10` non sono dimostrate).
- `Modules/Cms/tests/Unit/Actions/ResolvePageActionTest.php`: ordine di risoluzione dello slug (`CMS-RESOLVE-PAGE-INV-6`).
- `Modules/Cms/tests/Unit/Views/PageComponentDataMergeTest.php`: `<x-page>` unisce il contesto di rotta nel data bag dei
  blocchi senza trasformare gli identificativi in slug.
- `Modules/Cms/tests/Feature/ResolvePageModelExposureTest.php`: `profile`, `user` e `users` non diventano un fallback pubblico
  (`CMS-PAGE-SLUG-INV-4`, `CMS-RESOLVE-PAGE-INV-1`).
- `Modules/Cms/tests/Feature/IndividualFolioRoutesTest.php`: le pagine Folio rispondono sulle rotte attese.
- Shell del tema senza logica di dominio: `cd laravel && vendor/bin/pest Themes/Sixteen/tests/Unit/FolioPageMountContractTest.php`
  (group `SIXTEEN-FOLIO-INV-4`) vieta rami `blog`/`events`, `@include('pub_theme::components.pages.` e `Auth::check` in
  `[container0]/index.blade.php`. Non esiste oggi un test statico che vieti `render()` o query nelle Blade di tutte le pagine
  Folio: da scrivere.
- Revisione: nessun ramo di dominio nuovo in `Modules/Cms/app` (`rg -n -i "ticket|fixcity" Modules/Cms/app` oggi trova
  `Page.php` e `GetRobotsPolicyAction.php`, le due eccezioni note sopra, più commenti).

## adr/0002-container0-model-allowlist.md

<!-- source: adr/0002-container0-model-allowlist.md -->

---
title: "ADR — Le rotte /{container0}/{slug0} caricano un modello solo da un elenco esplicito e con la policy view"
type: decision
module: Cms
tags: [adr, cms, sicurezza, folio, routing, policy, dcp-283]
created: 2026-11-24
updated: 2026-11-26
status: accepted
decision-makers: [team Laraxot]
related:
  - ../../app/Actions/GetPageAction.php
  - ../../config/config.php
  - ../contracts/page-resolution-action.md
---

# ADR: le rotte `/{container0}/{slug0}` caricano un modello solo da un elenco esplicito e con la policy `view`

## Contesto

- La pagina Folio del tema `[container0]/[slug0]` chiede a `GetPageAction` cosa mostrare. In origine l'Action ricavava
  un modello Eloquent dal primo segmento (ramo `profile`, euristica del singolare: `users` -> `User`).
- Misurato (DCP-283, C-04): `/it/profile/<uuid>` e `/it/user/<uuid>` rispondevano 200 per un utente reale, anche a un ospite,
  e 404 per uno inesistente (oracolo di esistenza); lo snapshot Livewire portava classe e chiave del modello.

Domanda: quali modelli può raggiungere un URL pubblico, e a quali condizioni?

## Driver della decisione

- Un URL pubblico non deve poter nominare un modello qualsiasi dell'applicazione (superficie esplicita, default negato).
- Nessun oracolo di esistenza: un record vietato deve essere indistinguibile da uno inesistente.
- Gli scope globali e la policy `view` del modello devono continuare a valere: l'Action non ne reimplementa la logica.
- Il Cms è condiviso con altri progetti: la mappa contenitore -> modello è configurazione del progetto ospite, non codice del
  Cms.

## Alternative scartate

- Euristica sul nome del contenitore: ogni modello dell'applicazione diventa raggiungibile da un URL.
- Denylist dei modelli sensibili (User, ...): un modello nuovo è esposto per default.
- 403 per un record negato: distingue "esiste ma non puoi" da "non esiste", cioè l'oracolo che si voleva chiudere.

## Decisione

In `app/Actions/GetPageAction.php` (`loadDynamicModel()`, righe 81-93):

- `blog` ed `events` passano solo dai finder dei contenuti pubblicati del modulo Blog (`findPublishedPostBySlug`,
  `findPublishedEventBySlug`), se il modulo è installato: un post non si legge come evento e viceversa.
- Ogni altro contenitore carica un modello solo se elencato in `cms.config.container0_models` (alias storico
  `xra.container0_model_map`, righe 101-113) e la classe è un `Model`. Default (`config/config.php:29`): mappa vuota, nessun
  modello.
- Il record si legge con `resolveRouteBinding()` (chiave di rotta e scope globali) ed è esposto solo se
  `Gate::allows('view', $item)` per chi guarda, ospite compreso (righe 122-136). Negato, assente o senza policy = `null`, come
  non trovato.

## Conseguenze

- Pro: superficie esplicita; gli scope dei modelli valgono; nessun oracolo di esistenza.
- Contro: un progetto che voleva pagine-modello deve elencarle in config e scrivere la policy `view`.
- Chi aggiunge un contenitore non scrive codice in `GetPageAction`: aggiunge la voce di config e la policy.
- In FixCity la mappa non è vuota: `config/local/fixcity/xra.php:17` elenca `tickets => Ticket` e
  `FixcityServiceProvider.php:78-82` lo impone anche se il tenant non lo dichiara; `/tickets/{id}` passa quindi da questa
  allowlist e dalla `TicketPolicy::view` (`Modules/Fixcity/app/Policies/TicketPolicy.php:22`). Un altro tenant parte da vuoto.
- Se `xra.container0_model_map` e `cms.config.container0_models` elencano lo stesso contenitore con classi diverse vince la
  prima chiave valida (`cms.config.container0_models`, riga 103).

## Conferma

- `cd laravel && vendor/bin/pest Modules/Cms/tests/Feature/ResolvePageModelExposureTest.php --group=CMS-RESOLVE-PAGE-INV-1`
  (e `-INV-2` ... `-INV-5`): contenitore non elencato, `profile`/`user`/`users` senza modello, policy che nega o assente,
  scope globale, voce non-modello ignorata, finder Blog. I casi con utenti reali richiedono il DB del modulo User: in sviluppo
  si lancia con `bash bashscripts/tools/pest-scratch-db.sh Modules/Cms/tests/Feature/ResolvePageModelExposureTest.php` dalla
  radice del repo, per non scrivere sul DB di sviluppo.
- Contratto con le invarianti: [page-resolution-action.md](../contracts/page-resolution-action.md).
- Revisione: un nuovo contenitore nel tenant richiede la voce di config e una policy `view` nello stesso commit; nessuna
  voce nuova in `GetPageAction`.

## adr/0003-folio-volt-sole-owner.md

<!-- source: adr/0003-folio-volt-sole-owner.md -->

---
title: "ADR — FolioVoltServiceProvider del modulo Cms e' l'unico punto che monta Folio e Volt"
type: decision
module: Cms
tags: [adr, cms, folio, volt, routing, provider]
created: 2026-11-24
updated: 2026-11-26
status: accepted
decision-makers: [team Laraxot]
related:
  - ../../app/Providers/FolioVoltServiceProvider.php
  - ../bmad/folio-volt-sole-owner.md
---

# ADR: `FolioVoltServiceProvider` del modulo Cms e' l'unico punto che monta Folio e Volt

## Contesto

- Le pagine del front office arrivano da più sorgenti: `resources/views/pages` del tema attivo (`pub_theme`, per ogni
  locale), `resources/views/pages` di ogni modulo abilitato, `pages/api` con prefisso `/api`.
- L'installer di Laravel Folio genera `app/Providers/FolioServiceProvider.php`; documenti vecchi lo citavano come owner.
  Due provider che montano Folio = rotte duplicate o in ordine diverso a seconda dell'ordine di boot (vedi
  [folio-volt-sole-owner](../../archive/docs-legacy/docs/bmad/folio-volt-sole-owner.md)).

Domanda: chi registra i percorsi Folio e Volt?

## Driver della decisione

- Un solo posto per ordine di registrazione, locali e middleware: Folio registra una rotta catch-all `fallback` e Laravel, tra
  più fallback, sceglie la prima registrata; il provider rimanda la registrazione a `booted()` perché la fallback di Folio
  finisca in coda (commento a `FolioVoltServiceProvider.php:42-50`, caso della home di un pannello Filament multi-tenant).
- Le pagine sono montate una volta per lingua con `SetFolioLocale` e il gruppo `web`: un secondo montaggio senza questi
  middleware serve le stesse pagine in modo diverso. È già successo: il vecchio `App\Providers\FolioServiceProvider`
  rimontava le pagine del tema senza il gruppo `web` ed è stato rimosso dal commit `1205c31d49` (2026-11-11).
- Il Cms deve restare l'unico modulo che sa come si monta il front office (le pagine dei moduli sono solo cartelle).

## Alternative scartate

- Provider Folio dell'applicazione (default dell'installer): un secondo cervello di routing fuori dai moduli, ignaro di tema
  e locali.
- Un `Folio::path` in ogni modulo: stessa logica di locale e middleware ripetuta N volte.

## Decisione

- Solo `Modules\Cms\Providers\FolioVoltServiceProvider` (`app/Providers/FolioVoltServiceProvider.php`), registrato dal
  modulo Cms: in `booted()` (`registerFolioPaths()`, righe 96-220) monta le pagine del tema per ogni locale, le pagine dei
  moduli abilitati per ogni locale e `pages/api` dei moduli con prefisso `/api` e solo `web`; fa `Volt::mount` sui percorsi
  delle pagine (tema, `livewire/` e `components/blocks` del tema, moduli). Aggiunge anche il middleware globale
  `RedirectUnlocalizedPath` (riga 57).
- Non esiste `App\Providers\FolioServiceProvider`; i provider dei moduli non chiamano `Folio::path`.

## Conseguenze

- Pro: un solo posto per ordine, locali e middleware delle pagine.
- Contro: Folio dipende dal modulo Cms; senza Cms non ci sono pagine.
- Chi aggiunge pagine a un modulo le mette in `resources/views/pages` del modulo, senza toccare provider.
- Il file dell'installer può ricomparire (è già successo, vedi Stato attuale): la decisione regge solo finché il test di
  Conferma resta in `Modules/Cms/tests`.

## Stato attuale

Il codice di oggi contraddice la decisione in due punti. Misurato il 2026-11-26, senza eseguire Pest:

1. `laravel/app/Providers/FolioServiceProvider.php` esiste (29 righe: `Folio::path(resource_path('views/pages'))->middleware(...)`
   alle righe 23-27, middleware vuoto). È tracciato dal commit `2f184dec3d` (2026-11-19, autore `marco76tv`, messaggio «.»,
   cioè un commit di sync) e identico al file nel working tree. Il file era già stato tolto da `1205c31d49` (2026-11-11) e
   la sua storia ha altre aggiunte (`14c648dc5d` 2026-01-20, `cd32814db4` 2026-05-13): ricompare. Oggi è dormiente, non viene avviato: `bootstrap/providers.php` elenca solo
   `AppServiceProvider`, e `config/app.php:217` nomina `Laravel\Folio\FolioServiceProvider` del vendor (import alla riga 27),
   non la classe dell'applicazione. `resources/views/pages` di `laravel/` contiene solo `.gitkeep`. Conseguenza: il test
   `Modules/Cms/tests/Unit/Providers/FolioVoltSoleOwnerTest.php` fallisce alla riga 26 (`assertFileDoesNotExist`), mentre
   `Modules/Xot/tests/Unit/Bootstrap/FolioProviderNotRegisteredTest.php` passa (controlla solo `bootstrap/providers.php`).
   Un altro test, `Modules/User/tests/Unit/NoCmsPhantomFolioImportsTest.php:5,12`, importa la classe e la chiama «stub no-op»:
   i due test oggi si contraddicono. Decisione che spetta al lead: rimuovere il file (ripristina ADR e test, nessun effetto a
   runtime perché non è registrato) oppure ammettere lo stub nell'ADR e correggere il test del Cms.
2. `Modules/Fixcity/app/Providers/FixcityServiceProvider.php:120` chiama `Folio::path($apiPages)->uri('/api')` da
   `registerFolioApiRoutes()` (chiamata alla riga 89), quindi `rg -n "Folio::path" Modules/*/app/Providers` trova oltre al
   Cms anche Fixcity. Il ramo oggi è morto: `$apiPages = dirname($this->module_dir, 3).'/resources/views/pages/api'` (riga
   114) con `module_dir = Modules/Fixcity/app/Providers` dà `laravel/Modules/resources/views/pages/api`, che non esiste, e il
   metodo esce alla riga 117. Le pagine `Modules/Fixcity/resources/views/pages/api` sono montate lo stesso, da
   `FolioVoltServiceProvider.php:193-199`. Da decidere: togliere `registerFolioApiRoutes()` dal Fixcity.

3. Corretto (laraxot/module_fixcity_fila5#283, verificato con Pest e col server locale): il middleware globale
   `RedirectUnlocalizedPath` (aggiunto il 2026-11-26) mandava `/api/...` a `/it/api/...` (404) perche' la pagina
   pigliatutto del tema `[container0]/[slug0]` sotto `/it` combacia con quasi tutto. Rotte rotte: mappa e API pubbliche
   (`/api/tickets/list`, `/api/tickets/geojson`, `/api/app-manifest`). Ora `RedirectUnlocalizedPathAction` non tocca i
   percorsi sotto una cartella montata senza lingua (l'`/api` di questo ADR) ne' quelli il cui primo segmento e' di rotte
   vere; test `Modules/Cms/tests/Unit/Actions/RedirectUnlocalizedPathActionTest.php` (group `CMS-REDIRECT-UNLOCALIZED-INV-1`).
   Resta: `/livewire/zzz` va ancora a `/it/livewire/zzz` (404 del tema), perche' Livewire 4 usa il prefisso
   `livewire-<hash>`; il test `ThemedNotFoundPageTest` lo segnala.

Inoltre il test e il riferimento `related` citavano `../bmad/0003-folio-volt-sole-owner.md`, che non esiste: il documento
vero è [docs/bmad/folio-volt-sole-owner.md](../../archive/docs-legacy/docs/bmad/folio-volt-sole-owner.md) (qui corretto; il docblock del test, riga 9,
resta da correggere).

## Conferma

- `cd laravel && vendor/bin/pest Modules/Cms/tests/Unit/Providers/FolioVoltSoleOwnerTest.php`: `app/Providers/FolioServiceProvider.php`
  non esiste e `FolioVoltServiceProvider` c'è. Oggi fallisce per il punto 1 di Stato attuale.
- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Bootstrap/FolioProviderNotRegisteredTest.php`: `bootstrap/providers.php`
  non registra il provider dell'applicazione.
- Solo revisione: `rg -n "Folio::path" laravel/Modules/*/app/Providers` deve trovare solo `FolioVoltServiceProvider.php`
  (oggi trova anche `FixcityServiceProvider.php:120`, punto 2). Nessun test automatico lo verifica: proposta, un test Arch
  in `Modules/Xot/tests/Arch/`.

## adr/0004-page-middleware-allowlist.md

<!-- source: adr/0004-page-middleware-allowlist.md -->

---
title: "ADR — I middleware dichiarati nel JSON di una pagina passano da un'allowlist di configurazione"
type: decision
module: Cms
tags: [adr, cms, sicurezza, middleware, folio, dcp-283]
created: 2026-11-24
updated: 2026-11-26
status: accepted
decision-makers: [team Laraxot]
related:
  - ../../app/Actions/ValidatePageMiddlewareAction.php
  - ../../app/Http/Middleware/PageSlugMiddleware.php
  - ../../config/config.php
  - ../contracts/validate-page-middleware-action.md
---

# ADR: i middleware dichiarati nel JSON di una pagina passano da un'allowlist di configurazione

## Contesto

- Ogni pagina CMS è un JSON (`config/<tenant>/database/content/pages/*.json`) con un campo `middleware`, che
  `PageSlugMiddleware` applica alla richiesta (es. `auth`, `throttle:10,1`).
- Il JSON è un dato modificabile (editor, import, merge): senza un controllo, chi lo scrive farebbe eseguire qualunque
  classe con un metodo `handle` come middleware (DCP-283, punto C-03).
- Misurato all'epoca: i JSON del repository usano solo `auth` e `throttle` (più `web`, già applicato dallo stack Folio).

Domanda: come lasciare ai JSON la scelta della protezione senza dar loro il potere di eseguire codice arbitrario?

## Driver della decisione

- Un dato modificabile non deve poter nominare codice da eseguire (stessa famiglia di DCP-283 C-04, vedi
  [0002](0002-container0-model-allowlist.md)).
- Un errore su una pagina protetta deve chiudere la pagina, mai aprirla: un refuso (`auht`) non rende pubblica una pagina
  pensata per `auth`.
- Nessuna risposta 500 con dettagli per una protezione incerta; il log non deve contenere dati personali.
- Il Cms non conosce i domini applicativi: i moduli aggiungono i propri middleware da configurazione, non da codice del Cms
  ([0001](0001-cms-owns-page-resolution.md)).

## Alternative scartate

- Fidarsi del JSON: esecuzione di classi arbitrarie da un dato.
- Denylist (vietare `guest`, `api`, classi FQCN): ogni middleware nuovo del framework o di un modulo diventerebbe
  ammesso per default.
- Ammettere i nomi registrati nel Kernel (alias): includono `guest` (bloccherebbe i loggati) e alias di moduli pensati per
  altre rotte.
- In caso di errore servire la pagina senza protezione: una pagina pensata per `auth` diventerebbe pubblica.

## Decisione

- `ValidatePageMiddlewareAction` (`execute()`, righe 34-49) confronta il nome prima dei due punti con
  `cms.config.page_middleware_allowlist` (`config/config.php:18`, default `['auth', 'throttle']`); `web` passa sempre
  (`FOLIO_APPLIED_GROUPS`, riga 26) e non fa nulla.
- Un solo nome fuori elenco rifiuta l'intera lista (`InvalidArgumentException`).
- `PageSlugMiddleware::middlewaresOrRefuse()` (`PageSlugMiddleware.php:76-116`) tratta qualsiasi errore nel determinare la
  protezione (ricerca dello slug, lettura del campo, validazione, risolvibilità) come **503** con log di slug, nomi dei
  middleware e tipo di errore: una pagina con protezione incerta non si serve, né aperta né con un 500 che espone dettagli.
- L'allowlist si estende solo da configurazione, mai dal JSON.

## Conseguenze

- Pro: il JSON sceglie tra protezioni note; un errore di battitura (`auht`) chiude la pagina invece di aprirla.
- Contro: un middleware nuovo richiede di aggiornare la config del modulo o del tenant (o il service provider del modulo
  applicativo).
- Chi aggiunge una pagina con un middleware nuovo deve prima estendere l'allowlist; il test sui JSON lo segnala.
- L'allowlist effettiva di FixCity non è quella di default: `FixcityServiceProvider::registerPageMiddleware()`
  (`Modules/Fixcity/app/Providers/FixcityServiceProvider.php:51-63`) aggiunge in `booted()` il FQCN
  `Modules\Fixcity\Http\Middleware\RedirectTicketTrackCodeMiddleware`, usato da `tickets/track.json`. Quindi l'elenco può
  contenere anche classi, ma solo per mano di un provider, mai del JSON.
- La protezione di una pagina vale solo dove il file Folio attacca `middleware(PageSlugMiddleware::class)` (vedi
  [0001](0001-cms-owns-page-resolution.md)).
- `web` nel JSON non dà più 500: prima del fix D17 (2026-10-13) la catena risolveva `web` come classe e falliva con `Target
  class [web] does not exist`; oggi `web` è un no-op in validazione e in catena (`PageSlugMiddleware.php:97,263`). `guest`
  invece resta rifiutato: bloccherebbe i loggati.

## Stato attuale

Il codice di oggi contraddice il «Misurato» del Contesto e la decisione su `guest`. Misurato il 2026-11-26 leggendo i JSON
del repository:

- `laravel/config/local/fixcity/database/content/pages/auth/login.json:10` e
  `laravel/Modules/Fixcity/config/database/content/pages/auth/login.json:10` dichiarano `"middleware": ["guest"]`. `guest`
  non è in allowlist: `ValidatePageMiddlewareAction` lo rifiuta (dataset `guest bloccherebbe i loggati`,
  `ValidatePageMiddlewareActionTest.php:47`) e `PageJsonMiddlewareAllowlistTest.php` (`Assert::fail` alla riga 83) è rosso
  finché resta. Ultima modifica che tocca la voce nel tenant: commit `59054b8b09` (2026-11-23, «.»). Effetto a runtime non
  verificato in questa passata (il server di sviluppo non era raggiungibile): se `PageSlugMiddleware` trova la pagina per lo
  slug (il JSON dichiara `"slug": "login"`, il middleware cerca prima `auth.login`), `/it/auth/login` risponde 503 a tutti.
  Da decidere (lead): togliere `guest` dai due JSON, oppure ammettere `guest` e gestire i loggati (decisione D17 dice di no).
  **Risolto (laraxot/module_fixcity_fila5#283):** `guest` tolto dai due `login.json`, coerente con D17. Verificato con Pest su
  database isolato: `/it/auth/login` rispondeva 503 (log `Middleware CMS 'guest' non ammesso`). Il loggato non resta sulla pagina:
  la pagina Folio `Themes/Sixteen/resources/views/pages/auth/login.blade.php` lo manda all'URL post-login con
  `GetPostLoginUrlAction` (non usa `guest`, che punterebbe a `route('dashboard')`, 404 nel front office).
- Limite del test `PageJsonMiddlewareAllowlistTest`: le voci con un backslash (FQCN) sono tolte prima di chiamare
  `ValidatePageMiddlewareAction` (righe 75-79) e controllate solo con `class_exists` (riga 92). Un FQCN nel JSON passa il test
  anche se nessun provider l'ha aggiunto alla allowlist; a runtime, invece, viene rifiutato (503).

## Conferma

- `cd laravel && vendor/bin/pest Modules/Cms/tests/Unit/Actions/ValidatePageMiddlewareActionTest.php` (group
  `CMS-PAGE-MIDDLEWARE-INV-1` ... `-INV-5`): nomi fuori elenco, maiuscole, spazi, prefissi, `guest`, `api`, FQCN rifiutati;
  `web` ammesso; elenco solo da config; la lista valida torna invariata.
- `cd laravel && vendor/bin/pest Modules/Cms/tests/Unit/Http/Middleware/PageSlugMiddlewareFailClosedTest.php` (group
  `CMS-PAGE-SLUG-INV-1`, `-INV-2`, `-INV-3`, `-INV-5`, `-INV-7`, `-INV-8`): 503 se la protezione non è determinabile,
  nessun middleware fuori allowlist viene eseguito, log senza dati personali, `auth` e `throttle` girano davvero.
- `Modules/Cms/tests/Unit/Content/PageJsonMiddlewareAllowlistTest.php`: ogni JSON di pagina del repository dichiara solo
  middleware in allowlist.
- Contratto: [validate-page-middleware-action.md](../contracts/validate-page-middleware-action.md).

## adr/0005-tenant-site-icons.md

<!-- source: adr/0005-tenant-site-icons.md -->

---
title: "ADR - Le icone del sito (favicon, icona iOS, manifest) sono configurazione del tenant"
type: decision
module: Cms
tags: [adr, cms, head, favicon, tenant, branding]
created: 2026-12-14
updated: 2026-12-14
status: "accepted"
date: 2026-12-14
decision-makers:
related:
  - ../../app/View/Components/Head.php
  - ../../../Xot/app/Datas/MetatagData.php
  - ../../../../config/local/techplanner/metatag.php
  - ../../tests/Feature/Head/SiteIconsTest.php
  - ../../../TechPlanner/tests/Unit/Content/SiteIconsContractTest.php
qmd: "ADR 0005 tenant site icons quaeris"
---

# ADR: le icone del sito sono configurazione del tenant

## Context and Problem Statement

- Moduli e temi sono condivisi fra più siti. `Head::applyIcons` cercava le icone solo nel tema (`Themes/<T>/public`) e,
  per il favicon, nel `favicon.ico` del public root: nessun sito poteva avere le proprie icone senza toccare un file
  condiviso con gli altri.
- Risultato su sottana.com (2026-12-14): favicon = elmo di Iron Man (il `public_html/favicon.ico` di default, marchio di
  terzi), apple-touch-icon del tema Two corrotto da una conversione CRLF→LF fin dal commit che l'ha aggiunto, pannelli
  Filament con il favicon di Xot.

Domanda: dove si dichiara l'identità visiva di un sito?

## Decision Drivers

- Moduli e temi condivisi: nessuna identità di un sito dentro codice o asset comuni.
- Configurazione di un sito solo nel tenant (`config/<tenant>`), letta a runtime senza `config:cache`.
- Gli altri tenant non devono cambiare comportamento.
- Mai linkare un file che non esiste o che sta fuori dal public root.

## Considered Options

- Icone nel tema (`Themes/Two/public`): il tema è condiviso, l'elefantino comparirebbe su ogni sito che lo usa.
- Sostituire `public_html/favicon.ico`: file tracciato e condiviso dai checkout dello stesso repository.
- **Icone dichiarate dal tenant in `metatag.php`, file nel modulo cliente del sito** (scelta).

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Scelta: **icone dichiarate dal tenant**, perché tenant e modulo cliente sono gli unici posti che appartengono a un solo sito.


- Il tenant dichiara le icone in `config/<tenant>/metatag.php`: `favicon` (ICO 16/32/48), `favicon_svg`,
  `apple_touch_icon` (PNG 180 pieno), `web_manifest`. Proprietà nullable di `Xot\Datas\MetatagData`, null di default.
- `Head::applyIcons` usa per ciascuna, in ordine: icona del tenant → icona del tema → `favicon.ico` del public root. Un
  percorso del tenant vale solo se inizia con `/`, non contiene `..` e il file esiste non vuoto sotto il public root.
  ICO con `sizes="32x32"` accanto all'SVG con `type`, così i browser moderni prendono l'SVG.
- I pannelli Filament leggono lo stesso `metatag.favicon` (`ApplyMetatagToPanelAction`).
- I file stanno nel **modulo cliente** del sito (per sottana.com `Modules/TechPlanner/public/icons`, logo in `.../public/brand`),
  pubblicati dal symlink standard `public_html/assets/<modulo>`. Il modulo cliente è l'unico modulo di un solo sito: può avere
  tutte le personalizzazioni; Cms, Xot, i temi e gli altri moduli servono molti progetti e restano neutri.
- `MetatagData` legge il file del tenant a ogni richiesta (`GetTenantConfigArrayAction`): non serve `config:cache`.

### Consequences

- Positiva: ogni sito ha la sua identità senza toccare codice condiviso; gli altri tenant non cambiano (proprietà null).
- Negativa/debito: i file del modulo cliente in `public/` vanno versionati con `git add -f` (`public/` è in `.gitignore`).
- `public_html/favicon.ico` resta raggiungibile a `/favicon.ico` per i client che non leggono i `<link>`.

### Confirmation

- `Modules/Cms/tests/Feature/Head/SiteIconsTest.php`: icone del tenant linkate (SVG compreso), ripiego invariato senza,
  percorsi mancanti / `modulo::` / con `..` mai linkati.
- `Modules/TechPlanner/tests/Unit/Content/SiteIconsContractTest.php`: file dichiarati esistenti, PNG con firma valida e misura
  giusta, ICO 16/32/48, SVG, logo, manifest con icone esistenti e maskable, file nel modulo cliente.

## adr/0006-module-scope.md

<!-- source: adr/0006-module-scope.md -->

---
title: "Scope modulo Cms"
status: "accepted"
date: 2026-11-27
decision-makers:
qmd: "ADR 0006 module scope quaeris"
---

# Scope modulo Cms

## Context and Problem Statement

Decisioni tecniche registrate il 2026-11-27: il testo originale e' conservato sotto Decision Outcome.

## Decision Drivers

Non dichiarati in forma separata nel testo originale (ADR portato al template MADR il 2026-12-18 senza riscriverne il contenuto).

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo sotto Decision Outcome riporta la decisione adottata.

## Decision Outcome

Chosen option: "le decisioni elencate di seguito", because ogni voce dichiara la scelta adottata e il testo originale e' conservato senza modifiche.

Contenuti e route pubbliche; ordini via contract Restaurant/signed routes.

### Consequences

Non dichiarate in forma separata nel testo originale.

### Confirmation

Non dichiarata in forma separata nel testo originale.

## adr/cms-owns-page-resolution.md

<!-- source: adr/cms-owns-page-resolution.md -->

---
title: "ADR — CMS e middleware possiedono la risoluzione delle pagine Folio"
type: stub
status: superseded
module: Cms
updated: 2026-11-23
superseded_by: ./0001-cms-owns-page-resolution.md
---

Superseded da [0001-cms-owns-page-resolution.md](0001-cms-owns-page-resolution.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# CMS e Folio risolvono le pagine tramite slug

## Contesto

Il front office usa pagine Folio sottili e blocchi configurati nei contenuti CMS.
Le rotte con un identificativo applicativo non sono però slug CMS distinti:
usano una pagina contenitore e delegano la visibilità del record al modulo
owner. Il Cms può essere installato senza conoscere quei moduli applicativi.

## Decisione

CMS possiede risoluzione dello slug, contenuto e middleware pagina; il tema fornisce shell e viste dei blocchi senza creare alias semantici.

Le route legacy `profile`, `user` e `users` non possono diventare un fallback pubblico:
il middleware applica la risoluzione dell'Action e restituisce 404 quando non esiste
un contenuto autorizzato. Questo mantiene il contratto di non divulgazione anche quando
la shell Folio è volutamente priva di logica di dominio.

`PageSlugMiddleware` governa la protezione dichiarata dal JSON. Il tema passa
solo i segmenti ricevuti da Folio e il data bag a `<x-page>`; non deve risolvere
direttamente `Page`, calcolare metadata, scegliere layout o introdurre rami per
login, ticket, blog o eventi.

`Modules\\Cms\\View\\Components\\Page` risolve il contenitore CMS per le rotte
dinamiche e mantiene gli identificativi applicativi nel data bag. Non trasforma
gli identificativi in slug e non decide la visibilità dei record: il blocco o
l'Action del modulo owner applica la propria policy. I metadati dinamici vengono
scritti negli attributi della richiesta prima del rendering dell'head; `Head` li
considera prima dei fallback del CMS e del tenant.

I redirect di dominio non appartengono al Cms: il modulo owner li dichiara nel
proprio middleware tramite il JSON della pagina. In questo modo il Cms resta
riutilizzabile senza Fixcity/Ticket e il tema resta una shell generica.

L'allowlist dei middleware è un punto di estensione: un modulo applicativo può
aggiungere la propria classe dal proprio service provider. La validazione resta
fail-closed, ma il Cms non deve elencare classi di domini opzionali nella
propria configurazione o nel proprio codice.

## Driver della decisione

- Evitare duplicazioni tra CMS, Folio e temi.

## Alternative scartate

- Duplicare ogni pagina CMS in una view del tema.
- Spostare il routing applicativo nei componenti visuali.
- Usare `render()` nelle pagine Folio per fare redirect o fallback CMS.
- Considerare ogni segmento numerico una pagina CMS autonoma: così si perde il
  contenitore del dominio e si duplica la politica di visibilità del modulo owner.

## Conseguenze

La stessa struttura è riusabile tra temi; gli slug e la configurazione tenant diventano parte del contratto di pagina.
Un contenitore CMS può quindi fornire il blocco e i metadati comuni a molti
record dinamici, mentre l'Action del modulo owner mantiene la privacy del record.
Quando si alleggerisce una shell, i test feature devono verificare che le
funzionalità precedenti siano ancora fornite dal middleware, dal JSON CMS,
dall'Action o dalla route del modulo owner. I test statici devono inoltre
impedire il ritorno di `render()`, query nella Blade e `@include` speciali.

## Conferma

Verificare middleware, resolver CMS e test Folio prima di aggiungere una nuova pagina.
Il contratto operativo è [page-slug-middleware.md](../contracts/page-slug-middleware.md).

## Verifica

- `cd laravel && vendor/bin/pest Modules/Cms/tests/Unit/Middleware/PageSlugMiddlewareTest.php` (`Modules/Cms/tests/Unit/Middleware/PageSlugMiddlewareTest.php`):
  il middleware lascia passare la richiesta se nessuna pagina CMS corrisponde e applica la protezione dichiarata dal JSON.
- `Modules/Cms/tests/Unit/Actions/ResolvePageActionTest.php`: risoluzione dello slug da parte dell'Action.
- `Modules/Cms/tests/Unit/Views/PageComponentDataMergeTest.php`: `<x-page>` unisce il contesto di rotta nel data bag dei blocchi
  senza trasformare gli identificativi in slug.
- `Modules/Cms/tests/Feature/ResolvePageModelExposureTest.php`: `profile`, `user` e `users` non diventano un fallback pubblico
  (vedi [container0-model-allowlist](container0-model-allowlist.md)).
- `Modules/Cms/tests/Feature/IndividualFolioRoutesTest.php`: le pagine Folio rispondono sulle rotte attese.
- Non documentato: il test statico che, secondo le Conseguenze, deve impedire il ritorno di `render()`, query nella Blade e
  `@include` speciali nelle pagine Folio non e' stato individuato nel modulo al momento di questa revisione: da ritrovare o scrivere.

## adr/container0-model-allowlist.md

<!-- source: adr/container0-model-allowlist.md -->

---
title: "ADR — Le rotte /{container0}/{slug0} caricano un modello solo da un elenco esplicito e con la policy view"
type: stub
module: Cms
tags: [adr, cms, sicurezza, folio, routing, policy, dcp-283]
created: 2026-11-24
updated: 2026-11-24
status: superseded
related:
  - ../../app/Actions/GetPageAction.php
  - ../../config/config.php
  - ../contracts/get-page-action.md
superseded_by: ./0002-container0-model-allowlist.md
---

Superseded da [0002-container0-model-allowlist.md](0002-container0-model-allowlist.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: le rotte `/{container0}/{slug0}` caricano un modello solo da un elenco esplicito e con la policy `view`

## Contesto

- La pagina Folio del tema `[container0]/[slug0]` chiede a `GetPageAction` cosa mostrare. In origine l'Action ricavava
  un modello Eloquent dal primo segmento (ramo `profile`, euristica del singolare: `users` -> `User`).
- Misurato (DCP-283, C-04): `/it/profile/<uuid>` e `/it/user/<uuid>` rispondevano 200 per un utente reale, anche a un ospite,
  e 404 per uno inesistente (oracolo di esistenza); lo snapshot Livewire portava classe e chiave del modello.

Domanda: quali modelli puo' raggiungere un URL pubblico, e a quali condizioni?

## Decisione

In `app/Actions/GetPageAction.php`:

- `blog` ed `events` passano solo dai finder dei contenuti pubblicati del modulo Blog (`findPublishedPostBySlug`,
  `findPublishedEventBySlug`), se il modulo e' installato: un post non si legge come evento e viceversa.
- Ogni altro contenitore carica un modello solo se elencato in `cms.config.container0_models` (alias storico
  `xra.container0_model_map`) e la classe e' un `Model`. Default: mappa vuota, nessun modello.
- Il record si legge con `resolveRouteBinding()` (chiave di rotta e scope globali) ed e' esposto solo se
  `Gate::allows('view', $item)` per chi guarda, ospite compreso. Negato, assente o senza policy = `null`, come non trovato.

## Alternative scartate

- Euristica sul nome del contenitore: ogni modello dell'applicazione diventa raggiungibile da un URL.
- Denylist dei modelli sensibili (User, ...): un modello nuovo e' esposto per default.
- 403 per un record negato: distingue "esiste ma non puoi" da "non esiste", cioe' l'oracolo che si voleva chiudere.

## Conseguenze

- Pro: superficie esplicita; gli scope dei modelli valgono; nessun oracolo di esistenza.
- Contro: un progetto che voleva pagine-modello deve elencarle in config e scrivere la policy `view`.
- Chi aggiunge un contenitore non scrive codice in `GetPageAction`: aggiunge la voce di config e la policy.

## Verifica

- `Modules/Cms/tests/Feature/ResolvePageModelExposureTest.php` (group `CMS-RESOLVE-PAGE-INV-1` ... `-INV-5`): contenitore non
  elencato, `profile`/`user`/`users` senza modello, policy che nega o assente, scope globale, voce non-modello ignorata,
  finder Blog. I casi con utenti reali richiedono il DB del modulo User.

## adr/folio-volt-sole-owner.md

<!-- source: adr/folio-volt-sole-owner.md -->

---
title: "ADR — FolioVoltServiceProvider del modulo Cms e' l'unico punto che monta Folio e Volt"
type: stub
module: Cms
tags: [adr, cms, folio, volt, routing, provider]
created: 2026-11-24
updated: 2026-11-24
status: superseded
related:
  - ../../app/Providers/FolioVoltServiceProvider.php
  - ../bmad/folio-volt-sole-owner.md
superseded_by: ./0003-folio-volt-sole-owner.md
---

Superseded da [0003-folio-volt-sole-owner.md](0003-folio-volt-sole-owner.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: `FolioVoltServiceProvider` del modulo Cms e' l'unico punto che monta Folio e Volt

## Contesto

- Le pagine del front office arrivano da piu' sorgenti: `resources/views/pages` del tema attivo (`pub_theme`, per ogni
  locale), `resources/views/pages` di ogni modulo abilitato, `pages/api` con prefisso `/api`.
- L'installer di Laravel Folio genera `app/Providers/FolioServiceProvider.php`; documenti vecchi lo citavano come owner.
  Due provider che montano Folio = rotte duplicate o in ordine diverso a seconda dell'ordine di boot (vedi
  `../bmad/folio-volt-sole-owner.md`).

Domanda: chi registra i percorsi Folio e Volt?

## Decisione

- Solo `Modules\Cms\Providers\FolioVoltServiceProvider` (`app/Providers/FolioVoltServiceProvider.php`), registrato dal
  modulo Cms: monta in `booted()` le pagine del tema per locale, quelle dei moduli e `pages/api`, e fa `Volt::mount` sugli
  stessi percorsi.
- Non esiste `App\Providers\FolioServiceProvider`; i provider dei moduli non chiamano `Folio::path`.

## Alternative scartate

- Provider Folio dell'applicazione (default dell'installer): un secondo cervello di routing fuori dai moduli, ignaro di tema
  e locali.
- Un `Folio::path` in ogni modulo: stessa logica di locale e middleware ripetuta N volte.

## Conseguenze

- Pro: un solo posto per ordine, locali e middleware delle pagine.
- Contro: Folio dipende dal modulo Cms; senza Cms non ci sono pagine.
- Chi aggiunge pagine a un modulo le mette in `resources/views/pages` del modulo, senza toccare provider.
- Violazione aperta (misurata il 2026-11-24): `laravel/app/Providers/FolioServiceProvider.php` esiste (monta
  `resources/views/pages`) anche se non e' elencato in `bootstrap/providers.php`; il test qui sotto e' rosso finche' non
  viene rimosso.

## Verifica

- `Modules/Cms/tests/Unit/Providers/FolioVoltSoleOwnerTest.php`: `app/Providers/FolioServiceProvider.php` non esiste e
  `FolioVoltServiceProvider` c'e'.
- Solo revisione: `grep -rn "Folio::path" laravel/Modules/*/app/Providers` trova solo `FolioVoltServiceProvider`.

## adr/index.md

<!-- source: adr/index.md -->

# Cms ADR index

Inventario canonico delle decisioni architetturali del modulo **Cms**: ogni file
`NNNN-slug.md` di questa cartella e' elencato con numero, titolo, stato e link.

Un ADR registra una scelta difficile da invertire con un trade-off reale: contesto,
driver, alternative considerate, decisione, conseguenze e una conferma ripetibile.
Una nuova decisione supera la vecchia (`status: superseded` + `superseded_by:`),
non riscrive la storia.

## Decisioni

| N. | Titolo | Stato | File |
|---|---|---|---|
| 0001 | CMS e middleware possiedono la risoluzione delle pagine Folio | accepted | [0001-cms-owns-page-resolution.md](0001-cms-owns-page-resolution.md) |
| 0002 | Le rotte /{container0}/{slug0} caricano un modello solo da un elenco esplicito e con la policy view | accepted | [0002-container0-model-allowlist.md](0002-container0-model-allowlist.md) |
| 0003 | FolioVoltServiceProvider del modulo Cms e' l'unico punto che monta Folio e Volt | accepted | [0003-folio-volt-sole-owner.md](0003-folio-volt-sole-owner.md) |
| 0004 | I middleware dichiarati nel JSON di una pagina passano da un'allowlist di configurazione | accepted | [0004-page-middleware-allowlist.md](0004-page-middleware-allowlist.md) |
| 0005 | Le icone del sito (favicon, icona iOS, manifest) sono configurazione del tenant | accepted | [0005-tenant-site-icons.md](0005-tenant-site-icons.md) |

Motivi, stato e contratti collegati: [README](../../archive/docs-legacy/docs/adr/README.md).

## Authoring

Use the shared template [0000-template.md](0000-template.md) and the rules in
[Xot ADR standards](../../../Xot/docs/adr/README.md). Do not create an ADR for a
local implementation detail or an unverified hypothesis.

## adr/page-middleware-allowlist.md

<!-- source: adr/page-middleware-allowlist.md -->

---
title: "ADR — I middleware dichiarati nel JSON di una pagina passano da un'allowlist di configurazione"
type: stub
module: Cms
tags: [adr, cms, sicurezza, middleware, folio, dcp-283]
created: 2026-11-24
updated: 2026-11-24
status: superseded
related:
  - ../../app/Actions/ValidatePageMiddlewareAction.php
  - ../../app/Http/Middleware/PageSlugMiddleware.php
  - ../../config/config.php
superseded_by: ./0004-page-middleware-allowlist.md
---

Superseded da [0004-page-middleware-allowlist.md](0004-page-middleware-allowlist.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: i middleware dichiarati nel JSON di una pagina passano da un'allowlist di configurazione

## Contesto

- Ogni pagina CMS e' un JSON (`config/<tenant>/database/content/pages/*.json`) con un campo `middleware`, che
  `PageSlugMiddleware` applica alla richiesta (es. `auth`, `throttle:10,1`).
- Il JSON e' un dato modificabile (editor, import, merge): senza un controllo, chi lo scrive farebbe eseguire qualunque
  classe con un metodo `handle` come middleware (DCP-283, punto C-03).
- Misurato: i JSON del repository usano solo `auth` e `throttle` (piu' `web`, gia' applicato dallo stack Folio).

Domanda: come lasciare ai JSON la scelta della protezione senza dar loro il potere di eseguire codice arbitrario?

## Decisione

- `ValidatePageMiddlewareAction` confronta il nome prima dei due punti con `cms.config.page_middleware_allowlist`
  (`config/config.php`, oggi `['auth', 'throttle']`); `web` passa sempre (`FOLIO_APPLIED_GROUPS`) e non fa nulla.
- Un solo nome fuori elenco rifiuta l'intera lista (`InvalidArgumentException`).
- `PageSlugMiddleware` tratta qualsiasi errore nel determinare la protezione come **503** con log: una pagina con protezione
  incerta non si serve, ne' aperta ne' con un 500 che espone dettagli.
- L'allowlist si estende solo da configurazione, mai dal JSON.

## Alternative scartate

- Fidarsi del JSON: esecuzione di classi arbitrarie da un dato.
- Denylist (vietare `guest`, `api`, classi FQCN): ogni middleware nuovo del framework o di un modulo diventerebbe
  ammesso per default.
- Ammettere i nomi registrati nel Kernel (alias): includono `guest` (bloccherebbe i loggati) e alias di moduli pensati per
  altre rotte.
- In caso di errore servire la pagina senza protezione: una pagina pensata per `auth` diventerebbe pubblica.

## Conseguenze

- Pro: il JSON sceglie tra protezioni note; un errore di battitura (`auht`) chiude la pagina invece di aprirla.
- Contro: un middleware nuovo richiede di aggiornare la config del modulo o del tenant.
- Chi aggiunge una pagina con un middleware nuovo deve prima estendere l'allowlist; il test sui JSON lo segnala.

## Verifica

- `Modules/Cms/tests/Unit/Actions/ValidatePageMiddlewareActionTest.php` (group `CMS-PAGE-MIDDLEWARE-INV-1` ... `-INV-4`):
  nomi fuori elenco, maiuscole, spazi, prefissi, `guest`, `api`, FQCN rifiutati; `web` ammesso; elenco solo da config.
- `Modules/Cms/tests/Unit/Content/PageJsonMiddlewareAllowlistTest.php`: ogni JSON di pagina del repository dichiara solo
  middleware in allowlist.

## adr/README.md

<!-- source: adr/README.md -->

---
title: "ADR del modulo Cms"
type: index
tags: [adr, decisioni, cms]
created: 2026-11-18
updated: 2026-12-08
---

# ADR del modulo Cms

Il **perche'** del routing delle pagine pubbliche: chi monta Folio, chi risolve lo slug, cosa puo' raggiungere un URL
`/{container0}/{slug0}`, quali protezioni puo' chiedere il JSON di una pagina. Sono decisioni di sicurezza (DCP-283) che
sembrano rigidita' inutili. Una decisione per file, con le alternative scartate; il nome del file e' `NNNN-argomento.md`,
senza date (la data sta nella frontmatter).

Leggili prima di: aggiungere un provider o un percorso Folio, esporre un modello da URL, aggiungere un middleware a una pagina.

## Metodo

Scrivere un ADR solo per una scelta difficile da invertire, sorprendente o fondata su un trade-off reale; non e' un diario ne'
una spiegazione retroattiva inventata. Le decisioni si verificano contro codice e test correnti. Una modifica sostanziale crea
un nuovo ADR e segna il precedente `superseded` o `deprecated`. Regole: [action-behavioral-contract](../../../Xot/docs/adr/rules/action-behavioral-contract.md)
e [ADR di Xot](../../../Xot/docs/adr/README.md).

## Formato

```markdown
---
title: "ADR - <decisione in una riga>"
type: decision
status: proposed | accepted | superseded | deprecated
created: AAAA-MM-GG
updated: AAAA-MM-GG
---

# ADR: <decisione>

## Contesto
Fatti e vincoli che hanno reso necessaria la scelta (misure, norme, policy, incidenti).

## Driver della decisione
Le forze che pesano sulla scelta.

## Alternative scartate
Ogni alternativa seria, con il motivo per cui non e' stata scelta.

## Decisione
Cosa si fa, in concreto, e dove sta nel codice.

## Conseguenze
Pro, contro, debito che resta, cosa misurare. Chi cambia la decisione scrive un nuovo ADR e segna questo `superseded`.

## Conferma
Comandi o test che esistono e falliscono se la decisione viene violata; solo cio' che si puo' ripetere.
```

Se il codice di oggi contraddice la decisione si aggiunge `## Stato attuale`. Gli ADR piu' vecchi chiudono con `## Verifica`.

## Decisioni

- [CMS e Folio risolvono le pagine tramite slug](0001-cms-owns-page-resolution.md) — il Cms possiede slug, contenuto e middleware di pagina; il tema e' una shell senza logica di dominio.
- [FolioVoltServiceProvider e' l'unico owner di Folio e Volt](0003-folio-volt-sole-owner.md) — niente `App\Providers\FolioServiceProvider`, niente `Folio::path` nei moduli.
- [Modelli da URL solo da un elenco esplicito e con la policy view](0002-container0-model-allowlist.md) — `cms.config.container0_models`, nessuna euristica, nessun oracolo di esistenza.
- [Middleware dei JSON di pagina da un'allowlist](0004-page-middleware-allowlist.md) — solo nomi in `cms.config.page_middleware_allowlist`; protezione incerta = 503.
- [Scope modulo Cms](0006-module-scope.md) — contenuti e route pubbliche; ordini via contract Restaurant e signed routes.
- [Le icone del sito sono configurazione del tenant](0005-tenant-site-icons.md) — favicon, SVG, icona iOS e manifest in `config/<tenant>/metatag.php`; tema e public root solo come ripiego.

Copie con path senza numero (`status: accepted`; il canonico resta il numerato):

- [cms-owns-page-resolution](cms-owns-page-resolution.md) — 0001.
- [container0-model-allowlist](container0-model-allowlist.md) — 0002.
- [folio-volt-sole-owner](folio-volt-sole-owner.md) — 0003.
- [page-middleware-allowlist](page-middleware-allowlist.md) — 0004.

L'indice machine-readable con stato e titoli e' in [index.md](index.md); il modello e' [0000-template.md](0000-template.md).

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Cms** (repository Git `module_cms_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](../contracts/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.
