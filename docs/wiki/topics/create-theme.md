---
title: "Topic create-theme"
type: digest
status: active
qmd: "digest ceiling 100 create-theme"
---

# Topic create-theme

Sintesi automatica di 3 documenti (chiave `create-theme`).

## Creazione di un Tema con React

_Fonte: `frontoffice/create-theme-react.md`_

# Creazione di un Tema con React

## Introduzione

Questa guida descrive come creare un nuovo tema per il CMS utilizzando React come framework frontend. Il tema utilizza una combinazione di tecnologie moderne tra cui Flowbite, Tailwind CSS, React, Inertia.js e Laravel.

## Prerequisiti

1. Node.js e npm installati
2. Accesso alla directory dei temi
3. Conoscenza base di Vite e Tailwind CSS
4. PHP 8.1+
5. Laravel v10.0+
6. React 18.0+
7. Inertia.js
8. Flowbite v2.0+

## Passo 1: Installazione e Configurazione Base

```bash
# Installare il pacchetto Flowbite Laravel
composer require flowbite/flowbite-laravel

# Installare Inertia.js
composer require inertiajs/inertia-laravel

# Installare React e dipendenze
npm install @inertiajs/react react react-dom @vitejs/plugin-react

## Creazione di un Tema con Volt, Folio e Filament

_Fonte: `frontoffice/create-theme-volt-folio-filament.md`_

# Creazione di un Tema con Volt, Folio e Filament

## Introduzione

Questa guida descrive come creare un nuovo tema per il CMS utilizzando una combinazione di tecnologie moderne tra cui Volt, Folio, Filament, Flowbite e Tailwind CSS. Questa soluzione offre un approccio full-stack Laravel con componenti reattivi e un'interfaccia amministrativa potente.

## Prerequisiti

1. Node.js e npm installati
2. Accesso alla directory dei temi
3. Conoscenza base di Vite e Tailwind CSS
4. PHP 8.1+
5. Laravel v10.0+
6. Flowbite v2.0+

## Passo 1: Installazione e Configurazione Base

```bash
# Installare il pacchetto Flowbite Laravel
composer require flowbite/flowbite-laravel

# Installare Folio
composer require livewire/folio

# Installare Volt
composer require livewire/volt

# Installare Filament
composer require filament/filament

## Creazione di un Tema con Vue

_Fonte: `frontoffice/create-theme-vue.md`_

# Creazione di un Tema con Vue

## Introduzione

Questa guida descrive come creare un nuovo tema per il CMS utilizzando Vue.js come framework frontend. Il tema utilizza una combinazione di tecnologie moderne tra cui Flowbite, Tailwind CSS, Vue.js e Laravel.

## Prerequisiti

1. Node.js e npm installati
2. Accesso alla directory dei temi
3. Conoscenza base di Vite e Tailwind CSS
4. PHP 8.1+
5. Laravel v10.0+
6. Vue 3.0+
7. Flowbite v2.0+

## Passo 1: Installazione e Configurazione Base

```bash
# Installare il pacchetto Flowbite Laravel
composer require flowbite/flowbite-laravel

# Installare Vue e dipendenze
npm install vue@next @vitejs/plugin-vue

# Pubblicare le migrazioni
php artisan vendor:publish --tag="flowbite-laravel-migrations"
php artisan migrate
