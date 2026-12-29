---
title: "Pacchetti latest compatibili e sicuri"
status: done
date: 2026-12-28
agent: Enigmista-Pacchetti
---

# Pacchetti latest compatibili e sicuri

Regola Marco: sempre versione piu aggiornata possibile compatibile e sicura,
nuove funzionalita ufficiali studiate, census latest/advisory/breaking/
compatibilita/licenza, niente major ciechi o prerelease senza approvazione,
lockfile/test/rollback. Stack Quaeris PHP/Laravel/Filament/Livewire/Blade/
Tailwind/Alpine: nessun nuovo framework frontend.

## Census

- Runtime zorin PHP 8.4.28, Composer 2.11.4, Node 22.22.1, npm 9.2.0.
  Latest rilevati PHP 8.6.1 (ramo 8.4: 8.4.29), Node LTS 26.15.1
  (ramo 22: 22.24.0): upgrade runtime con compatibilita/test/sudo resta aperto.
- Composer 382 pacchetti. Laravel 13.49.0, Filament 5.12.7, Livewire 4.4.13
  gia latest stable rilevati. Advisory high egulias/email-validator 4.0.5
  PKSA-q5t3-8g8c-p7t9 e PKSA-vkg8-98zx-4wms; TCPDF medium ignorata fino
  2027-03-16; symplify/rule-doc-generator-contracts abandoned senza sostituto.
- npm app e 18 moduli + tema Zero: audit 0 vulnerabilita in tutti i lock.
  Diretti app gia latest. Residui moduli/tema: Tailwind 3 in Activity/Gdpr/
  Geo/Zero, dotenv-expand dist-tag 1000.0.0 da non seguire alla cieca,
  sass 2 e flowbite 5 major, postcss-import 17 major.

## Aggiornato

25 update Composer, 0 rimozioni: egulias 4.0.7, ide-helper 3.9.0, entropy
0.4.44, google services 0.472.0, Guzzle 7.19.2/promises 2.6.5/psr7 2.13.9,
FCM 6.2.1, Passport 13.15.0, nette/utils 4.1.7, debugbar 3.8.4,
multipart-stream-builder 1.5.0, type-resolver 2.1.1, PhpSpreadsheet 5.14.0,
php-code-coverage 14.7.2, global-state 9.0.3, Browsershot 5.6.0,
activitylog 5.1.9, health 1.44.0, model-states 2.14.7, laravel-pdf 2.14.1,
permission 8.6.7, portable-ascii 2.1.2. Major diretti studiati su uso reale:
laravel/head ^0.4 (0.4.0) e SocialiteProviders Microsoft ^5.0 (5.0.0).

FFmpeg 9.2.0 non applicato: rewrite breaking, binari 9.0+ richiesti, zorin
8.0.1, API v8 usata in Media. Major transitivi e semver bloccati da vincoli
genitori restano dichiarati: Guzzle 8, php-qrcode 6, mobiledetect 4,
mustache 3, openspout 5, tcpdf 7, portable-ascii 3, php_codesniffer 4,
sql-parser 0.8, rector 2.9.8, paratest 7.31, phpunit 13.5.6, slevomat 8.32.

Lezione: mai composer update senza vendor/merge-plugin attivo, rimuove le
dipendenze dei moduli. Prima composer install dal lock, poi update mirato.

## Prove

Snapshot origin fuori checkout divergente, WIP preservato, MariaDB usa-e-getta
database *_test: Pest Head/Socialite 168 passati/331 asserzioni, PHPStan
mirato Head 0 errori, Pint PASS, composer validate/audit puliti salvo TCPDF
ignorata, npm ci/build Vite 8.4.6 OK, browser Chromium home /it 200 e
screenshot reale staging. PHPStan Modules completo timeout worker 600s sotto
load zorin 95: resta da rieseguire serializzato a carico rientrato, come CI
runner e suite completa.

## Percentuali e rollback

Sviluppo pacchetti compatibili 100% sul perimetro applicabile ora;
Verificato 80%: mancano PHPStan Modules completo, suite Pest completa e CI
su HEAD integrato. Cosa manca sopra. Rollback: revert di questo commit e
composer install dal lock precedente; nessuna migrazione dati.
