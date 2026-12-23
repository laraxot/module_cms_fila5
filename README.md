# Cms — contenuti per Laraxot

Modulo CMS dell’ecosistema Laraxot: pagine, sezioni, menu e contenuti dinamici gestiti da pannello Filament e serviti con routing Folio e componenti Livewire Volt.

## Perché esiste

Le applicazioni Laraxot hanno bisogno di pagine e contenuti modificabili senza toccare il codice: Cms è il mattoncino unico per questo, invece di reinventarlo in ogni base.

## Cosa fa

- Modelli verificati in `app/Models`: `Page`, `PageContent`, `Section`, `Menu`, `Conf`, `Attachment`, con basi tree/morph e traduzioni (`BaseModelLang`).
- `module.json`: “Content Management System con Laravel Folio e Livewire Volt per gestione pagine e contenuti dinamici”.
- Struttura modulo completa: `config/`, `database/`, `lang/`, `resources/`, `routes/`, `tests/`, `docs/`.

## Confini — cosa non fa

- Non è il modulo Media: file e documenti con firma vivono in Media (confine Marco 23/12/2026); qui `Attachment` è da verificare rispetto a quel confine.
- Non gestisce notifiche (Notify) né utenti/ruoli (User): li usa dall’app ospite.
- Branding e tema restano dell’applicazione ospite.

## Stack e requisiti

- Laravel con Filament 5, Folio e Volt (dichiarati in `module.json`/README).
- `composer.json`: nome ancora `laraxot/module_cms_fila3`, licenza MIT — da allineare a fila5.

## Installazione e uso

Si installa come modulo nwidart dentro una base Laraxot e si abilita nel pannello Filament dell’app ospite; pagine e menu si gestiscono da lì e vengono serviti via Folio. Dettagli da verificare in `docs/`.

## Documentazione

Documentazione in `docs/`; changelog in `CHANGELOG.md`.

## Sviluppo

- Branch di lavoro: `develop`.
- Prima di modificare: leggere `docs/` se presente e rispettare le convenzioni Laraxot (moduli grandi e chiari, niente duplicati di dominio).
- Contributi via issue e pull request su GitHub, con descrizione del cambiamento e verifica effettuata.

## Licenza

MIT (dichiarata in `composer.json` e `LICENSE.md`).
