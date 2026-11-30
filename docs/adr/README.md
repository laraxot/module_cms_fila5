---
<<<<<<< HEAD
title: "ADR del modulo Cms"
type: index
tags: [adr, decisioni, cms]
created: 2026-11-18
updated: 2026-11-24
---

# ADR del modulo Cms

Il **perche'** del routing delle pagine pubbliche: chi monta Folio, chi risolve lo slug, cosa puo' raggiungere un URL
`/{container0}/{slug0}`, quali protezioni puo' chiedere il JSON di una pagina. Sono decisioni di sicurezza (DCP-283) che
sembrano rigidita' inutili. Una decisione per file, con le alternative scartate; il nome del file e' l'argomento, senza date
ne' numeri (la data sta nella frontmatter).

Leggili prima di: aggiungere un provider o un percorso Folio, esporre un modello da URL, aggiungere un middleware a una pagina.

## Metodo

Scrivere un ADR solo per una scelta difficile da invertire, sorprendente o fondata su un trade-off reale; non e' un diario ne'
una spiegazione retroattiva inventata. Le decisioni si verificano contro codice e test correnti. Una modifica sostanziale crea
un nuovo ADR e segna il precedente `superseded` o `deprecated`. Regole: [action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md)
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

## Decisione
Cosa si fa, in concreto, e dove sta nel codice.

## Alternative scartate
Ogni alternativa seria, con il motivo per cui non e' stata scelta.

## Conseguenze
Pro, contro, debito che resta, cosa misurare. Chi cambia la decisione scrive un nuovo ADR e segna questo `superseded`.

## Verifica
Comandi o test che esistono e falliscono se la decisione viene violata; solo cio' che si puo' ripetere.
```

Un ADR "sostanziale" aggiunge `## Driver della decisione` e `## Conferma`.

## Decisioni

- [CMS e Folio risolvono le pagine tramite slug](cms-owns-page-resolution.md) — il Cms possiede slug, contenuto e middleware di pagina; il tema e' una shell senza logica di dominio.
- [FolioVoltServiceProvider e' l'unico owner di Folio e Volt](folio-volt-sole-owner.md) — niente `App\Providers\FolioServiceProvider`, niente `Folio::path` nei moduli.
- [Modelli da URL solo da un elenco esplicito e con la policy view](container0-model-allowlist.md) — `cms.config.container0_models`, nessuna euristica, nessun oracolo di esistenza.
- [Middleware dei JSON di pagina da un'allowlist](page-middleware-allowlist.md) — solo nomi in `cms.config.page_middleware_allowlist`; protezione incerta = 503.
=======
title: "Decisioni architetturali — Cms"
type: documentation
module: Cms
status: active
---

# Decisioni architetturali — Cms

Gli ADR registrano decisioni difficili da invertire sul modulo CMS. L'indice
è [index.md](./index.md); il modello è [0000-template.md](./0000-template.md).

Ogni decisione documenta contesto, driver, alternative scartate, scelta,
conseguenze e conferma verificabile. Le configurazioni specifiche
dell'applicazione ospitante non appartengono a questo modulo.

## Decisioni

- [0001-cms-owns-page-resolution.md](0001-cms-owns-page-resolution.md) — CMS e middleware possiedono la risoluzione delle pagine Folio.
- [0002-container0-model-allowlist.md](0002-container0-model-allowlist.md) — Le rotte `/{container0}/{slug0}` caricano un modello solo da un elenco esplicito e con la policy `view`.
- [0003-folio-volt-sole-owner.md](0003-folio-volt-sole-owner.md) — `FolioVoltServiceProvider` del modulo Cms è l'unico punto che monta Folio e Volt.
- [0004-page-middleware-allowlist.md](0004-page-middleware-allowlist.md) — I middleware dichiarati nel JSON di una pagina passano da un'allowlist di configurazione.

## Harness minimo: ownership, evidenza e recupero (2026-11-27)

Questo indice appartiene a **module_cms_fila5**: ogni decisione su codice, dominio o tema va nell'ADR del package owner; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice.

- [Confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md); [ownership root](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/adr/0001-harness-minimo-e-ownership.md).
- **BMAD**: la story owner-local conserva `scope`, `must_not_change`, `evidence`, `approval_required` nei cambi rischiosi.
- **ECC**: nessun marker di merge; distinguere la prova eseguita dal semplice riferimento a un test; se la conferma non è disponibile segnare `non eseguita`.
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR. [Runbook](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/harness/README.md) · [Rollout #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).
>>>>>>> laraxot/dev
