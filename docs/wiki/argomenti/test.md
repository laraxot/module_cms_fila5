---
title: "Cms · Test"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, test]
qmd: "Cms Test"
---

# Cms · Test

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [🎯 RIEPILOGO AGGIORNAMENTO: Testing Business Behavior Rule](#testing-business-behavior-update-summary-2c2c09fbf6) · `testing_business_behavior_update_summary.md`
- [Modulo Cms e .env.testing](#env-testing-cms-tests-69b8cd9276) · `wiki/concepts/env-testing-cms-tests.md` · stato draft
- [Testing in Cms](#testing-4cb1e93da5) · `wiki/concepts/testing.md`
- [Visual Testing con Playwright e Puppeteer — Modulo Cms](#visual-testing-playwright-puppeteer-94c85d736a) · `wiki/concepts/visual-testing-playwright-puppeteer.md`

<a id="testing-business-behavior-update-summary-2c2c09fbf6"></a>

## 🎯 RIEPILOGO AGGIORNAMENTO: Testing Business Behavior Rule

Fonte `testing_business_behavior_update_summary.md`

#### REGOLA SUPREMA IMPLEMENTATA

**IL TESTING DEVE VERIFICARE IL COMPORTAMENTO BUSINESS, NON L'IMPLEMENTAZIONE!**

Ho aggiornato TUTTO il sistema di memoria e documentazione per cristallizzare questa regola fondamentale.

#### MANTRA UNIVERSALE IMPLEMENTATO

🔥 **"COMPORTAMENTO BUSINESS, NON IMPLEMENTAZIONE"** 🔥

#### AGGIORNAMENTI COMPLETATI

##### 🧠 Memoria AI
- ✅ **Memory ID: 6914055** - Aggiornata con la regola suprema
- ✅ Regola impostata come ASSOLUTA e non negoziabile

##### 📁 Laravel AI Guidelines
- ✅ `/laravel/.ai/guidelines/testing-fundamental-rule.md` - Aggiornato con priorità e mantra
- ✅ `/laravel/.ai/guidelines/testing-business-behavior.md` - Completamente riscritto
- ✅ `/laravel/.ai/guidelines/testing-priority-rule.md` - Nuovo file con priorità operative

##### 📚 Documentazione Root
- ✅ `docs/testing-priority-rule.md` - Aggiornato con regola suprema
- ✅ `docs/model-testing-philosophy.md` - Già perfettamente allineato
- ✅ `docs/testing-business-behavior-supreme-rule.md` - NUOVO file supremo
- ✅ `docs/testing-supreme-index.md` - NUOVO indice centrale

##### ⚙️ Regole Sistema
- ✅ `.windsurf/rules/testing-business-behavior-supreme.mdc` - NUOVO
- ✅ `.cursor/rules/testing-business-behavior-supreme.mdc` - NUOVO

##### 📖 Documentazione Moduli
- ✅ `Modules/<nome progetto>/docs/testing-guidelines.md` - Aggiornato con regola suprema

#### PRINCIPI IMPLEMENTATI

##### ✅ COSA TESTARE (Business Behavior)
- Regole di business e validazioni
- Flussi completi utente (input → output)
- Autorizzazioni e permessi
- Effetti collaterali business (notifiche, log)
- Risultati visibili all'utente finale
- Workflow e processi multi-step
- API endpoints dal punto di vista utente
- Interazioni UI e comportamenti interfaccia

##### ❌ COSA NON TESTARE (Implementation Details)
- Proprietà modelli ($fillable, $casts, $hidden)
- Trait utilizzati nelle classi
- Struttura interna delle classi
- Chiamate di metodi interni
- Configurazioni del framework
- Schema database (coperto dalle migrazioni)
- Relazioni Eloquent basilari

#### PRIORITÀ OPERATIVE IMPLEMENTATE

##### 1. PRIMA PRIORITÀ: Sistemare Test Esistenti
- **MAI cancellare test esistenti**
- **SEMPRE** farli funzionare correggendo l'approccio
- Convertire da test implementativi a test comportamentali
- Mantenere la copertura ma migliorarne la qualità

##### 2. SECONDA PRIORITÀ: Focus su Business Logic
- Testare solo comportamenti visibili all'utente finale
- Testare regole di business e validazioni
- Testare flussi completi (input → elaborazione → output)

#### REGOLE DI QUALITÀ IMPLEMENTATE

##### Test Resilienti
- Test devono essere **black-box**
- Devono sopravvivere ai refactor che non cambiano il comportamento business
- Devono documentare il comportamento atteso del sistema

##### Test di Valore
- Ogni test deve avere un chiaro valore business
- Deve proteggere da regressioni funzionali reali
- Deve essere comprensibile a un business analyst

#### FILOSOFIA IMPLEMENTATA

> **"Se un test si rompe quando rifattorizzi il codice SENZA cambiare il comportamento business, allora stai testando l'implementazione, non il comportamento!"**

#### RESPONSABILITÀ ASSOLUTE DEFINITE

- **MAI** cancellare test esistenti senza averli prima sistemati
- **SEMPRE** convertire test implementativi in test comportamentali
- **PRIORITÀ** ai test esistenti su quelli nuovi
- **FOCUS** sul valore business, non sulla copertura tecnica

#### STATUS FINALE

🎯 **REGOLA SUPREMA COMPLETAMENTE IMPLEMENTATA**

La regola "IL TESTING DEVE VERIFICARE IL COMPORTAMENTO BUSINESS, NON L'IMPLEMENTAZIONE!" è ora:

- ✅ Memorizzata nell'AI
- ✅ Documentata in tutti i file di guidelines
- ✅ Presente nelle regole di sistema
- ✅ Integrata nella documentazione dei moduli
- ✅ Collegata bidirezionalmente tra tutti i file
- ✅ Impostata come SUPREMA e NON NEGOZIABILE

#### PROSSIMI PASSI

Ora posso procedere a:
1. **Sistemare i test esistenti** seguendo la regola suprema
2. **Convertire test implementativi** in test comportamentali
3. **Far funzionare tutti i test** senza cancellarli
4. **Focus sulla logica business** in ogni test

**Questa regola è ora SUPREMA e ha precedenza su qualsiasi altra considerazione di testing.**

**Data implementazione**: Gennaio 2025  
**Status**: COMPLETATO  
**Applicabilità**: UNIVERSALE - tutto il progetto <nome progetto>


<a id="env-testing-cms-tests-69b8cd9276"></a>

## Modulo Cms e `.env.testing`

Fonte `wiki/concepts/env-testing-cms-tests.md` · stato draft

#### Bootstrap

`Modules\Cms\Tests\TestCase` estende `Tests\TestCase` (`laravel/tests/TestCase.php`) dal merge `c0a06773` del 2026-10-20; fino al 2026-10-08 estendeva `Modules\Xot\Tests\XotBaseTestCase`, il cui trait `CreatesApplication` carica `laravel/.env.testing` quando `APP_ENV=testing` (vale ancora per i test Auth che dichiarano `uses(Modules\Xot\Tests\TestCase::class)`). Decisione aperta: tornare a `XotBaseTestCase` come base di modulo (vedi [phpstan-test-wave-cms](../reference/raccolta-storie-e-requisiti-parte-a.md#phpstan-test-wave-cms-story-078897f10c)).

#### Contratto

1. `laravel/.env.testing` deve esistere: si scrive come nel passo «File di ambiente per i test» di `.github/workflows/test.yml` ([regola](../../../../../../docs/agenti-e-operazioni/rules/eseguire-i-test-rule.md), punto 4). Lo script `bashscripts/tools/sync-env-testing.sh` citato in passato non esiste.
2. `phpunit.xml` non sovrascrive `DB_*`
3. Test Feature usano `DatabaseTransactions` — mai `RefreshDatabase`

#### Perché per Cms

Le pagine CMS (Sushi/JSON) e i test Folio (`PageSlugMiddleware`, `GetPageAction`) girano sullo stesso stack DB del progetto. Parità MySQL evita falsi verdi su SQLite.

#### Canon

- Xot: [env-testing-parity-copy-env.md](../../../../Xot/docs/wiki/concepts/env-testing-parity-copy-env.md)
- Moduli: [TESTING-ARCHITECTURE.md](../../../../docs/TESTING-ARCHITECTURE.md)


<a id="testing-4cb1e93da5"></a>

## Testing in Cms

Fonte `wiki/concepts/testing.md`

#### Pest PHP

Test auth FO separati per scope: `LoginTest`, `LoginVoltComponentTest`, `LoginWidgetTest`, … — non duplicare con naming inconsistente.

#### PHPStan (2026-06-13)

| Fix | Dettaglio |
|-----|-----------|
| `RegisterTest` | Rimosso PHPDoc `@var $this` orfano in placeholder |
| `RegisterComponentTest` | `ReflectionClass::hasMethod('register')` al posto di `method_exists` (già narrowed) |

#### Quality gate

```bash
cd laravel
./vendor/bin/pest Modules/Cms/tests
./vendor/bin/phpstan analyse Modules/Cms
```

#### Completamento

- [ ] Implementare test Register FO reali (placeholder attuale)
- [ ] Feature test header navigation JSON ([STORY hub](../../../../docs/chat/2026-06-11-st351-phpstan-pest-hub.md))
- [ ] Verificare `<x-page>` solo data bag su pagine CMS-driven


<a id="visual-testing-playwright-puppeteer-94c85d736a"></a>

## Visual Testing con Playwright e Puppeteer — Modulo Cms

Fonte `wiki/concepts/visual-testing-playwright-puppeteer.md`

#### Panoramica

Il testing visivo (visual regression testing) permette di rilevare cambiamenti UI non intenzionali confrontando screenshot di riferimento con screenshot attuali.

Per la policy di collocazione dei test: vedi [Playwright Testing Policy](../../../../../../docs/wiki/concepts/playwright-testing-policy.md).

#### Collocazione Test

I test Playwright del modulo Cms appartengono a:

```
laravel/Modules/Cms/tests/Playwright/
```

#### Playwright vs Puppeteer

| Criterio | Playwright | Puppeteer |
|----------|-----------|-----------|
| **Browser** | Chromium, Firefox, WebKit | Chrome/Chromium |
| **Auto-wait** | Integrato | Manuale |
| **Laravel** | Pest v4 nativo | Node.js |
| **Uso consigliato** | Standard progetto | Task Chrome-only |

#### Esempio Base

```javascript
// laravel/Modules/Cms/tests/Playwright/visual-regression.spec.js
import { test, expect } from '@playwright/test';

test('Cms UI renders correctly', async ({ page }) => {
    await page.goto('/it/...');
    await page.waitForLoadState('networkidle');
    await expect(page).toHaveScreenshot('Cms-initial.png', {
        maxDiffPixelRatio: 0.02,
        animations: 'disabled'
    });
});
```

#### Best Practices

1. **Atomici**: Screenshot di singoli componenti, non pagine intere
2. **Stabile**: Usa `maxDiffPixelRatio: 0.02` per tolleranza sub-pixel
3. **Mascherare dinamici**: Usa `mask` per timestamp, avatar, dati variabili
4. **Animazioni**: Disabilita con `animations: 'disabled'`
5. **CI/CD**: Esegui in ambiente Docker consistente

#### Risorse

- [Playwright Docs](https://playwright.dev/)
- [Visual Control Mastery](../../../../../../docs/wiki/concepts/visual-control-mastery.md)
- [Playwright Testing Policy](../../../../../../docs/wiki/concepts/playwright-testing-policy.md)
