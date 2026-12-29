---
title: "Cms · Header e navigazione"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, header-e-navigazione]
qmd: "Cms Header e navigazione"
---

# Cms · Header e navigazione

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Implementazione del Selettore di Lingua e Avatar Utente nell'Header](#header-language-avatar-implementation-2-5a372bd311) · `sections/header-language-avatar-implementation_2.md`
  - variante [`sections/archive/header-language-avatar-implementation.md`](#header-language-avatar-implementation-f71f3817e5)
  - variante [`sections/header-language-avatar-implementation_1.md`](#header-language-avatar-implementation-1-381fcb7ebe)
  - variante [`sections/header-language-avatar-implementation-1.md`](#header-language-avatar-implementation-1-2e61a1b145)
- [Implementazione del Selettore di Lingua con Bandiere SVG](#header-language-selector-with-flags-2-5de78398b3) · `sections/header-language-selector-with-flags_2.md`
  - variante [`sections/archive/header-language-selector-with-flags.md`](#header-language-selector-with-flags-de00778c4d)
  - variante [`sections/header-language-selector-with-flags_1.md`](#header-language-selector-with-flags-1-550bf1ed34)
  - variante [`sections/header-language-selector-with-flags-1.md`](#header-language-selector-with-flags-1-334119fb48)
- [Implementazione del Selettore di Lingua e Dropdown Utente nell'Header](#header-language-user-dropdown-2-43fa765817) · `sections/header-language-user-dropdown_2.md`
  - variante [`sections/archive/header-language-user-dropdown.md`](#header-language-user-dropdown-4763f1467a)
  - variante [`sections/header-language-user-dropdown_1.md`](#header-language-user-dropdown-1-1ce10c3e83)
  - variante [`sections/header-language-user-dropdown-1.md`](#header-language-user-dropdown-1-a612ac0b70)
- [Header Section Component Architecture](#header-section-component-56ad8531e8) · `wiki/concepts/header-section-component.md`

<a id="header-language-avatar-implementation-2-5a372bd311"></a>

## Implementazione del Selettore di Lingua e Avatar Utente nell'Header

Fonte `sections/header-language-avatar-implementation_2.md`

#### Collegamenti correlati
- [README modulo Cms](../../sections/README.md)
- [Documentazione User](../../../User/project_docs/HEADER_LANGUAGE_AVATAR_IMPLEMENTATION.md)
- [Documentazione Sezioni](../../sections/SECTIONS_STRUCTURE.md)
- [Collegamenti Documentazione](/project_docs/collegamenti-documentazione.md)

#### Panoramica

Questo documento descrive come implementare nell'header della piattaforma:
Questo documento descrive come implementare nell'header di <main module>:
1. Un selettore di lingua
2. Un dropdown con l'avatar dell'utente contenente il link di logout

#### Struttura Attuale dell'Header

L'header è gestito tramite:
- **Componente Blade**: `/Themes/One/resources/views/components/sections/header.blade.php`
- **Configurazione JSON**: `/config/local/tenant/database/content/sections/1.json`
- **Configurazione JSON**: `/config/local/<directory progetto>/database/content/sections/1.json`

Il componente header legge i blocchi dal file JSON e li renderizza in base alla lingua corrente. Attualmente l'header contiene:
- Un logo
- Un menu di navigazione
- Un blocco di azioni con pulsanti

#### Implementazione del Selettore di Lingua

##### 1. Creazione del Componente Blade

Creare un nuovo componente per il selettore di lingua:

```php
// /Themes/One/resources/views/components/blocks/language-selector.blade.php
@props(['items' => [], 'currentLocale' => app()->getLocale()])

<div class="relative inline-block text-left" x-data="{ open: false }">
    <button
        @click="open = !open"
        @click.away="open = false"
        class="inline-flex items-center justify-center rounded-md p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500"
    >
        <span class="uppercase font-medium">{{ $currentLocale }}</span>
        <svg class="ml-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
        </svg>
    </button>
    
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 z-10 mt-2 w-40 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
    >
        <div class="py-1">
            @foreach($items as $locale => $label)
                <a
                    href="{{ '/' . $locale . request()->getPathInfo() }}"
                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ $currentLocale === $locale ? 'bg-gray-100' : '' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>
</div>
```

##### 2. Aggiornamento del File JSON

Aggiungere un nuovo blocco nel file JSON dell'header:

```json
{
    "name": {
        "it": "Selettore Lingua",
        "en": "Language Selector"
    },
    "type": "language-selector",
    "data": {
        "view": "cms::blocks.language-selector",
        "items": {
            "it": "Italiano",
            "en": "English"
        }
    }
}
```

#### Implementazione del Dropdown Avatar Utente

##### 1. Creazione del Componente Blade

Creare un nuovo componente per l'avatar utente con dropdown:

```php
// /Modules/Cms/resources/views/blocks/user-avatar.blade.php
@props(['user' => Auth::user()])

@auth
    <div class="relative ml-3" x-data="{ open: false }">
        <div>
            <button
                @click="open = !open"
                @click.away="open = false"
                class="flex rounded-full bg-white text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
            >
                <span class="sr-only">{{ __('user.dropdown.open_menu') }}</span>
                @if($user->profile_photo_path)
                    <img class="h-8 w-8 rounded-full" src="{{ Storage::url($user->profile_photo_path) }}" alt="{{ $user->name }}">
                @else
                    <div class="h-8 w-8 rounded-full bg-primary-100 flex items-center justify-center text-primary-800 font-semibold">
                        {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                    </div>
                @endif
            </button>
        </div>
        
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="transform opacity-0 scale-95"
            x-transition:enter-end="transform opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="transform opacity-100 scale-100"
            x-transition:leave-end="transform opacity-0 scale-95"
            class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
        >
            <div class="px-4 py-2 text-sm text-gray-900 border-b">
                <div class="font-medium">{{ $user->first_name }} {{ $user->last_name }}</div>
                <div class="text-gray-500 truncate">{{ $user->email }}</div>
            </div>
            
            <a href="{{ '/' . app()->getLocale() . '/profile' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                {{ __('user.profile.link') }}
            </a>
            
            <a href="{{ '/' . app()->getLocale() . '/dashboard' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                {{ __('user.dashboard.link') }}
            </a>
            
            <form action="{{ '/' . app()->getLocale() . '/auth/logout' }}" method="post" class="border-t">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                    {{ __('auth.logout') }}
                </button>
            </form>
        </div>
    </div>
@else
    <div class="flex items-center space-x-4">
        <a href="{{ '/' . app()->getLocale() . '/auth/login' }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">
            {{ __('auth.login.link') }}
        </a>
        <x-filament::button
            tag="a"
            href="{{ '/' . app()->getLocale() . '/auth/register' }}"
            size="sm"
        >
            {{ __('auth.register.link') }}
        </x-filament::button>
    </div>
@endauth
```

##### 2. Aggiornamento del File JSON

Aggiungere un nuovo blocco nel file JSON dell'header:

```json
{
    "name": {
        "it": "Avatar Utente",
        "en": "User Avatar"
    },
    "type": "user-avatar",
    "data": {
        "view": "cms::blocks.user-avatar"
    }
}
```

#### Aggiornamento Completo del File JSON

Ecco come dovrebbe apparire il file JSON completo dell'header dopo le modifiche:

```json
{
    "id": "1",
    "name": {
        "it": "Header Principale",
        "en": "Main Header"
    },
    "slug": "header",
    "blocks": {
        "it": [
            {
                "name": {
                    "it": "Logo",
                    "en": "Logo"
                },
                "type": "logo",
                "data": {
                    "view": "cms::blocks.logo",
                    "src": "patient::images/logo.svg",
                    "alt": "Logo Piattaforma",
                    "alt": "Logo <main module>",
                    "width": 150,
                    "height": 32
                }
            },
            {
                "name": {
                    "it": "Menu di Navigazione",
                    "en": "Navigation Menu"
                },
                "type": "navigation",
                "data": {
                    "view": "cms::blocks.navigation",
                    "items": [
                        {
                            "label": "Home",
                            "url": "/",
                            "type": "link"
                        },
                        {
                            "label": "Servizi",
                            "url": "/servizi",
                            "type": "link"
                        },
                        {
                            "label": "Chi Siamo",
                            "url": "/chi-siamo",
                            "type": "link"
                        },
                        {
                            "label": "Contatti",
                            "url": "/contatti",
                            "type": "link"
                        }
                    ],
                    "alignment": "start",
                    "orientation": "horizontal"
                }
            },
            {
                "name": {
                    "it": "Selettore Lingua",
                    "en": "Language Selector"
                },
                "type": "language-selector",
                "data": {
                    "view": "cms::blocks.language-selector",
                    "items": {
                        "it": "Italiano",
                        "en": "English"
                    }
                }
            },
            {
                "name": {
                    "it": "Avatar Utente",
                    "en": "User Avatar"
                },
                "type": "user-avatar",
                "data": {
                    "view": "cms::blocks.user-avatar"
                }
            }
        ],
        "en": [
            {
                "name": {
                    "it": "Logo",
                    "en": "Logo"
                },
                "type": "logo",
                "data": {
                    "view": "cms::blocks.logo",
                    "src": "patient::images/logo.svg",
                    "alt": "Platform Logo",
                    "alt": "<main module> Logo",
                    "width": 150,
                    "height": 32
                }
            },
            {
                "name": {
                    "it": "Menu di Navigazione",
                    "en": "Navigation Menu"
                },
                "type": "navigation",
                "data": {
                    "view": "cms::blocks.navigation",
                    "items": [
                        {
                            "label": "Home",
                            "url": "/",
                            "type": "link"
                        },
                        {
                            "label": "Services",
                            "url": "/services",
                            "type": "link"
                        },
                        {
                            "label": "About Us",
                            "url": "/about-us",
                            "type": "link"
                        },
                        {
                            "label": "Contact",
                            "url": "/contact",
                            "type": "link"
                        }
                    ],
                    "alignment": "start",
                    "orientation": "horizontal"
                }
            },
            {
                "name": {
                    "it": "Selettore Lingua",
                    "en": "Language Selector"
                },
                "type": "language-selector",
                "data": {
                    "view": "cms::blocks.language-selector",
                    "items": {
                        "it": "Italiano",
                        "en": "English"
                    }
                }
            },
            {
                "name": {
                    "it": "Avatar Utente",
                    "en": "User Avatar"
                },
                "type": "user-avatar",
                "data": {
                    "view": "cms::blocks.user-avatar"
                }
            }
        ]
    },
    "attributes": {
        "class": "sticky top-0 z-50 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800",
        "id": "main-header"
    }
}
```

#### Considerazioni Importanti

1. **Localizzazione degli URL**: Tutti gli URL utilizzano `app()->getLocale()` per garantire che mantengano la lingua corrente.

2. **Componenti Filament**: Utilizziamo i componenti Blade nativi di Filament per garantire coerenza con il resto dell'applicazione.

3. **Accessibilità**: I componenti includono attributi ARIA e testo per screen reader.

4. **Responsive Design**: I componenti sono progettati per funzionare sia su desktop che su dispositivi mobili.

5. **Sicurezza**: Il form di logout utilizza il metodo POST con token CSRF per prevenire attacchi CSRF.

#### Implementazione Tecnica

1. Creare i componenti Blade descritti sopra
2. Aggiornare il file JSON dell'header
3. Testare la funzionalità in diverse lingue
4. Verificare il comportamento per utenti autenticati e non autenticati

#### Collegamenti Utili

- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Filament](https://filamentphp.com/docs) - Per i componenti UI
- [Documentazione Laravel Localization](https://laravel.com/project_docs/10.x/localization) - Per la gestione delle lingue

<a id="header-language-avatar-implementation-f71f3817e5"></a>

Variante `sections/archive/header-language-avatar-implementation.md` di `sections/header-language-avatar-implementation_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language avatar implementation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language avatar implementation"
issues: []
discussions: []
~~~

</details>

<a id="header-language-avatar-implementation-1-381fcb7ebe"></a>

Variante `sections/header-language-avatar-implementation_1.md` di `sections/header-language-avatar-implementation_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language avatar implementation 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "header language avatar implementation 1"
issues: []
discussions: []
~~~

</details>

<a id="header-language-avatar-implementation-1-2e61a1b145"></a>

Variante `sections/header-language-avatar-implementation-1.md` di `sections/header-language-avatar-implementation_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language avatar implementation 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language avatar implementation 1"
issues: []
discussions: []
~~~

</details>


<a id="header-language-selector-with-flags-2-5de78398b3"></a>

## Implementazione del Selettore di Lingua con Bandiere SVG

Fonte `sections/header-language-selector-with-flags_2.md`

#### Collegamenti correlati
- [README modulo Cms](../../README.md)
- [Documentazione User](/laravel/Modules/User/project_docs/HEADER_LANGUAGE_SELECTOR_WITH_FLAGS.md)
- [Documentazione Sezioni](../../sections/SECTIONS_STRUCTURE.md)
- [Best Practices Chiavi di Traduzione](/laravel/Modules/Lang/project_docs/TRANSLATION_KEYS_BEST_PRACTICES.md)
- [Collegamenti Documentazione](/project_docs/collegamenti-documentazione.md)

#### Panoramica

Questo documento descrive come migliorare il selettore di lingua nell'header della piattaforma utilizzando le bandiere SVG disponibili nel modulo UI, rendendo il componente più visibile e accattivante.
Questo documento descrive come migliorare il selettore di lingua nell'header di <main module> utilizzando le bandiere SVG disponibili nel modulo UI, rendendo il componente più visibile e accattivante.

#### Utilizzo delle Bandiere SVG

Le bandiere SVG sono disponibili in `/laravel/Modules/UI/resources/svg/flags` e sono autoregistrate come componenti Blade tramite il sistema di registrazione delle icone di Blade. Questo avviene grazie al metodo `registerBladeIcons()` nel `XotBaseServiceProvider`.

##### Come Funziona la Registrazione

Il `XotBaseServiceProvider` registra automaticamente tutti gli SVG nella directory `/svg` di un modulo come componenti Blade con il prefisso del nome del modulo in minuscolo. Per il modulo UI, questo significa che tutte le bandiere sono accessibili con il prefisso `ui-flags`.

```php
// Nel XotBaseServiceProvider.php
public function registerBladeIcons(): void
{
    // ...
    $svgPath = module_path($this->name, $relativePath.'/../svg');
    // ...
    Config::set('blade-icons.sets.'.$this->nameLower.'.path', $svgPath);
    Config::set('blade-icons.sets.'.$this->nameLower.'.prefix', $this->nameLower);
}
```

#### Componente Selettore di Lingua Migliorato

Ecco un'implementazione migliorata del selettore di lingua che utilizza le bandiere SVG:

```php
// /Modules/Cms/resources/views/blocks/language-selector.blade.php
@props(['items' => [], 'currentLocale' => app()->getLocale()])

<div class="relative inline-block text-left" x-data="{ open: false }">
    <button
        @click="open = !open"
        @click.away="open = false"
        class="inline-flex items-center justify-center rounded-md p-2 text-gray-700 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500"
        aria-label="{{ __('common.language_selector.toggle_button') }}"
    >
        {{-- Mostra la bandiera della lingua corrente --}}
        <span class="flex items-center">
            <x-dynamic-component 
                :component="'ui-flags.' . $currentLocale" 
                class="w-6 h-6 rounded-full shadow-sm border border-gray-200"
                aria-hidden="true"
            />
            <span class="ml-2 font-medium text-sm uppercase">{{ $currentLocale }}</span>
            <svg class="ml-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </span>
    </button>
    
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
    >
        <div class="py-1">
            @foreach($items as $locale => $label)
                <a
                    href="{{ '/' . $locale . request()->getPathInfo() }}"
                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ $currentLocale === $locale ? 'bg-gray-100' : '' }}"
                >
                    <x-dynamic-component 
                        :component="'ui-flags.' . $locale" 
                        class="w-5 h-5 rounded-full mr-3"
                        aria-hidden="true"
                    />
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>
```

##### Aggiornamento del File JSON

Aggiornare il blocco del selettore di lingua nel file JSON dell'header:

```json
{
    "name": {
        "it": "Selettore Lingua",
        "en": "Language Selector"
    },
    "type": "language-selector",
    "data": {
        "view": "cms::blocks.language-selector",
        "items": {
            "it": "Italiano",
            "en": "English",
            "fr": "Français",
            "de": "Deutsch",
            "es": "Español"
        }
    }
}
```

#### Esempio Visivo

Il selettore di lingua nell'header apparirà così:

1. **Stato Chiuso**: Mostra la bandiera della lingua corrente con il codice lingua
   ```
   [🇮🇹 IT ▼]
   ```

2. **Stato Aperto**: Mostra un menu dropdown con tutte le lingue disponibili
   ```
   [🇮🇹 IT ▼]
   ┌───────────────┐
   │ 🇮🇹 Italiano   │
   │ 🇬🇧 English    │
   │ 🇫🇷 Français   │
   │ 🇩🇪 Deutsch    │
   │ 🇪🇸 Español    │
   └───────────────┘
   ```

#### Considerazioni di Accessibilità

1. **Aria Labels**: Aggiunti attributi `aria-label` e `aria-hidden` per migliorare l'accessibilità
2. **Contrasto**: Utilizzato colori con contrasto sufficiente per il testo
3. **Feedback Visivo**: Evidenziazione della lingua corrente e degli elementi al passaggio del mouse
4. **Tastiera**: Il dropdown è navigabile tramite tastiera

#### Implementazione Tecnica

1. Creare il componente Blade come descritto sopra
2. Aggiornare il file JSON dell'header per utilizzare il nuovo componente
3. Verificare che le bandiere SVG vengano caricate correttamente
4. Testare il selettore con diverse lingue

#### Vantaggi dell'Utilizzo delle Bandiere SVG

1. **Maggiore Visibilità**: Le bandiere rendono il selettore di lingua immediatamente riconoscibile
2. **Migliore UX**: Fornisce un feedback visivo chiaro sulla lingua corrente e sulle opzioni disponibili
3. **Prestazioni**: Gli SVG sono leggeri e si ridimensionano perfettamente su qualsiasi dispositivo
4. **Coerenza**: Utilizza componenti già disponibili nel sistema

#### Traduzioni Necessarie

Assicurarsi di aggiungere le seguenti chiavi di traduzione:

```php
// resources/lang/it/common.php
return [
    'language_selector' => [
        'toggle_button' => 'Cambia lingua',
        'current_language' => 'Lingua corrente: :language',
    ],
];

// resources/lang/en/common.php
return [
    'language_selector' => [
        'toggle_button' => 'Change language',
        'current_language' => 'Current language: :language',
    ],
];
```

#### Collegamenti Utili

- [Documentazione Blade Icons](https://github.com/blade-ui-kit/blade-icons)
- [Documentazione Alpine.js](https://alpinejs.dev/) - Per le interazioni dropdown
- [Documentazione Accessibilità WAI-ARIA](https://www.w3.org/WAI/ARIA/apg/patterns/menubutton/)

<a id="header-language-selector-with-flags-de00778c4d"></a>

Variante `sections/archive/header-language-selector-with-flags.md` di `sections/header-language-selector-with-flags_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language selector with flags"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "header language selector with flags"
issues: []
discussions: []
~~~

</details>

<a id="header-language-selector-with-flags-1-550bf1ed34"></a>

Variante `sections/header-language-selector-with-flags_1.md` di `sections/header-language-selector-with-flags_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language selector with flags 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language selector with flags 1"
issues: []
discussions: []
~~~

</details>

<a id="header-language-selector-with-flags-1-334119fb48"></a>

Variante `sections/header-language-selector-with-flags-1.md` di `sections/header-language-selector-with-flags_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language selector with flags 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language selector with flags 1"
issues: []
discussions: []
~~~

</details>


<a id="header-language-user-dropdown-2-43fa765817"></a>

## Implementazione del Selettore di Lingua e Dropdown Utente nell'Header

Fonte `sections/header-language-user-dropdown_2.md`

#### Collegamenti correlati
- [Documentazione centrale](/project_docs/README.md)
- [Collegamenti documentazione](/project_docs/collegamenti-documentazione.md)
- [Documentazione sezioni](/project_docs/sections.md)
- [Sezioni CMS](/laravel/Modules/Cms/project_docs/sections.md)
- [Sezioni Tema One](/laravel/Themes/One/project_docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md)
- [Implementazione Logout](/laravel/Modules/User/project_docs/LOGOUT_BLADE_IMPLEMENTATION.md)
- [Analisi Errore Logout](/laravel/Modules/User/project_docs/LOGOUT_BLADE_ERROR_ANALYSIS.md)
- [Errore Eventi Logout](/laravel/Modules/User/project_docs/LOGOUT_EVENT_ERROR.md)

#### Panoramica

Questo documento descrive l'implementazione di due nuovi componenti nell'header principale:

1. **Selettore di Lingua**: Permette all'utente di cambiare la lingua dell'interfaccia
2. **Dropdown Utente**: Mostra l'avatar dell'utente autenticato e contiene un menu con opzioni, incluso il logout

#### Architettura dei Componenti

##### Struttura dei Componenti

I componenti seguono un'architettura modulare standard:
I componenti seguono l'architettura modulare di <main module>:

1. **Definizione JSON**: I componenti sono definiti nel file JSON dell'header
2. **Componenti Blade**: Implementati come componenti Blade nel tema
3. **Integrazione**: Integrati con il sistema di autenticazione e localizzazione

##### Responsabilità del Modulo CMS

Il modulo CMS è responsabile di:

1. Caricare il file JSON dell'header
2. Renderizzare i componenti dell'header
3. Gestire la localizzazione dei contenuti
4. Integrare i componenti con il tema attivo

#### Implementazione dei Componenti Blade

##### 1. Selettore di Lingua con SVG Bandiere

```blade
@props(['languages' => []])

<div class="relative" x-data="{ open: false }">
    <button 
        @click="open = !open" 
        @click.away="open = false"
        class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-md transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary-500"
    >
        @php
            $currentLocale = app()->getLocale();
            $currentFlag = $currentLocale === 'en' ? 'gb' : $currentLocale;
        @endphp
        
        <div class="flex items-center justify-center w-6 h-6 overflow-hidden rounded-full border border-gray-200">
            <x-dynamic-component :component="'ui-flags.' . $currentFlag" class="w-7 h-7 object-cover" />
        </div>
        
        <span class="hidden md:inline">{{ $languages[$currentLocale]['name'] ?? ucfirst($currentLocale) }}</span>
        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
        </svg>
    </button>
    
    <div 
        x-show="open" 
        x-transition:enter="transition ease-out duration-100" 
        x-transition:enter-start="transform opacity-0 scale-95" 
        x-transition:enter-end="transform opacity-100 scale-100" 
        x-transition:leave="transition ease-in duration-75" 
        x-transition:leave-start="transform opacity-100 scale-100" 
        x-transition:leave-end="transform opacity-0 scale-95" 
        class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50 divide-y divide-gray-100"
    >
        <div class="py-1">
            @foreach($languages as $code => $language)
                @php
                    $flag = $code === 'en' ? 'gb' : $code;
                @endphp
                <a 
                    href="{{ url($code . substr(request()->getRequestUri(), 3)) }}" 
                    class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                >
                    <div class="flex items-center justify-center w-6 h-6 overflow-hidden rounded-full border border-gray-200">
                        <x-dynamic-component :component="'ui-flags.' . $flag" class="w-7 h-7 object-cover" />
                    </div>
                    {{ $language['name'] }}
                </a>
            @endforeach
        </div>
    </div>
</div>
```

##### 2. Dropdown Utente con Logout

```json
{
    "name": {
        "it": "Dropdown Utente",
        "en": "User Dropdown"
    },
    "type": "user-dropdown",
    "data": {
        "view": "pub_theme::components.blocks.user-dropdown",
        "guest_view": "pub_theme::components.blocks.login-buttons",
        "menu_items": [
            {
                "label": "Profilo",
                "url": "/profilo",
                "icon": "heroicon-o-user"
            },
            {
                "label": "Impostazioni",
                "url": "/impostazioni",
                "icon": "heroicon-o-cog-6-tooth"
            },
            {
                "type": "divider"
            },
            {
                "label": "Logout",
                "url": "/logout",
                "icon": "heroicon-o-arrow-left-on-rectangle",
                "method": "get"
            }
        ]
    }
}
```

#### Integrazione con il Sistema di Autenticazione

Il componente Dropdown Utente si integra con il sistema di autenticazione di Laravel:

1. Verifica se l'utente è autenticato con la direttiva `@auth`
2. Mostra l'avatar e il nome dell'utente autenticato
3. Include un link al logout che utilizza il file `logout.blade.php` corretto

#### Integrazione con il Sistema di Localizzazione

Il selettore di lingua si integra con il sistema di localizzazione:

1. Mostra la lingua corrente utilizzando `app()->getLocale()`
2. Genera URL localizzati mantenendo il percorso corrente
3. Segue la convenzione `/{locale}/{sezione}/{risorsa}` per gli URL

#### Implementazione nel File JSON dell'Header

Il file JSON dell'header (`/config/local/<directory progetto>/database/content/sections/1.json`) deve essere aggiornato per includere i nuovi blocchi:
Il file JSON dell'header (`/config/local/<directory progetto>/database/content/sections/1.json`) deve essere aggiornato per includere i nuovi blocchi:

```json
"blocks": {"it":[
    // Blocchi esistenti
    
    // Nuovo blocco Selettore Lingua
    {
        "name": {
            "it": "Selettore Lingua",
            "en": "Language Selector"
        },
        "type": "language-selector",
        "data": {
            "view": "pub_theme::components.blocks.language-selector",
            "languages": {
                "it": {
                    "name": "Italiano",
                    "flag": "it"
                },
                "en": {
                    "name": "English",
                    "flag": "gb"
                },
                "fr": {
                    "name": "Français",
                    "flag": "fr"
                },
                "de": {
                    "name": "Deutsch",
                    "flag": "de"
                },
                "es": {
                    "name": "Español",
                    "flag": "es"
                }
            }
        }
    },
    
    // Nuovo blocco Dropdown Utente
    {
        "name": {
            "it": "Dropdown Utente",
            "en": "User Dropdown"
        },
        "type": "user-dropdown",
        "data": {
            "view": "pub_theme::components.blocks.user-dropdown",
            "guest_view": "pub_theme::components.blocks.login-buttons",
            "menu_items": [
                {
                    "label": "auth.profile.link.label",
                    "url": "/profilo",
                    "icon": "heroicon-o-user"
                },
                {
                    "label": "auth.settings.link.label",
                    "url": "/impostazioni",
                    "icon": "heroicon-o-cog-6-tooth"
                },
                {
                    "type": "divider"
                },
                {
                    "label": "auth.logout.button.label",
                    "url": "/logout",
                    "icon": "heroicon-o-arrow-left-on-rectangle",
                    "method": "get"
                }
            ]
        }
    }
]}
```

#### Utilizzo dei Componenti SVG delle Bandiere

Per rendere il selettore di lingue più accattivante e visibile, utilizziamo i componenti SVG delle bandiere forniti dal modulo UI. Questi componenti sono autoregistrati e possono essere facilmente integrati nell'header.
Per rendere il selettore di lingue più accattivante e visibile, utilizziamo i componenti SVG delle bandiere forniti dal modulo UI di <main module>. Questi componenti sono autoregistrati e possono essere facilmente integrati nell'header.

##### Vantaggi dei Componenti SVG

1. **Qualità Visiva**: Gli SVG sono vettoriali e mantengono la qualità a qualsiasi dimensione
2. **Personalizzazione**: Facile da personalizzare con classi CSS
3. **Prestazioni**: Gli SVG sono leggeri e non richiedono richieste HTTP aggiuntive
4. **Accessibilità**: Possibilità di aggiungere attributi di accessibilità
5. **Coerenza**: Utilizzo di componenti nativi del sistema
5. **Coerenza**: Utilizzo di componenti nativi di <main module>

##### Sintassi di Utilizzo

```blade
<x-ui-flags.it class="h-5 w-5" />
<x-ui-flags.gb class="h-5 w-5" />
<x-ui-flags.fr class="h-5 w-5" />
```

Dove:
- `ui` è il prefisso del modulo (in minuscolo)
- `flags` è la sottodirectory all'interno della cartella `svg`
- `it`, `gb`, `fr` sono i codici ISO dei paesi

Per maggiori dettagli, consultare la [documentazione sui componenti SVG delle bandiere](/laravel/Modules/UI/project_docs/FLAGS_COMPONENTS.md).

#### Considerazioni Tecniche

##### Gestione della Sessione

Il componente Dropdown Utente deve essere compatibile con il sistema di gestione della sessione di Laravel:

1. Il link di logout deve inviare una richiesta GET al percorso `/logout`
2. Il file `logout.blade.php` deve gestire correttamente gli eventi di logout come descritto in [LOGOUT_EVENT_ERROR.md](/laravel/Modules/User/project_docs/LOGOUT_EVENT_ERROR.md)

##### Sicurezza

1. Verificare sempre se l'utente è autenticato prima di mostrare il dropdown utente
2. Utilizzare CSRF per le richieste POST (se applicabile)
3. Sanitizzare i dati dell'utente prima di visualizzarli

##### Prestazioni

1. Utilizzare Alpine.js per la gestione dei dropdown lato client
2. Caricare le immagini delle bandiere e degli avatar in modo efficiente

#### Conclusione

L'implementazione del selettore di lingua e del dropdown utente nell'header migliorerà significativamente l'esperienza utente, consentendo un facile cambio di lingua e un accesso rapido alle funzionalità relative all'utente, incluso il logout.

Questa implementazione segue le convenzioni standard per la gestione dei contenuti statici e l'integrazione con i sistemi di autenticazione e localizzazione.
Questa implementazione segue le convenzioni di <main module> per la gestione dei contenuti statici e l'integrazione con i sistemi di autenticazione e localizzazione.

Per i dettagli specifici sull'implementazione nel tema One, consultare la [documentazione del tema](/laravel/Themes/One/project_docs/sections/HEADER_LANGUAGE_USER_DROPDOWN.md).

<a id="header-language-user-dropdown-4763f1467a"></a>

Variante `sections/archive/header-language-user-dropdown.md` di `sections/header-language-user-dropdown_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language user dropdown"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language user dropdown"
issues: []
discussions: []
~~~

</details>

<a id="header-language-user-dropdown-1-1ce10c3e83"></a>

Variante `sections/header-language-user-dropdown_1.md` di `sections/header-language-user-dropdown_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language user dropdown 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language user dropdown 1"
issues: []
discussions: []
~~~

</details>

<a id="header-language-user-dropdown-1-a612ac0b70"></a>

Variante `sections/header-language-user-dropdown-1.md` di `sections/header-language-user-dropdown_2.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "header language user dropdown 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "header language user dropdown 1"
issues: []
discussions: []
~~~

</details>


<a id="header-section-component-56ad8531e8"></a>

## Header Section Component Architecture

Fonte `wiki/concepts/header-section-component.md`

#### Overview

The header is rendered via `<x-section slug="header" />` which resolves to:
- **Component**: `Modules\Cms\View\Components\Section`
- **Blade View**: `Themes\Sixteen\resources\views\components\sections\header\v1.blade.php`
- **Data Source**: `config/local/fixcity/database/content/sections/header.json`

#### Section Component Flow

```php
// 1. Blade directive
<x-section slug="header" />

// 2. Section.php __construct()
$this->blocks = SectionModel::getBlocksBySlug($this->slug);

// 3. Section.php render()
$view = 'pub_theme::components.sections.'.$this->slug.'.'.$this->tpl;
// Resolves to: pub_theme::components.sections.header.v1

// 4. View receives $blocks and $section
return view($view, ['blocks' => $this->blocks, 'section' => $this]);
```

#### JSON Configuration Structure

```json
{
  "sections": {
    "primary_nav": {
      "items": [
        {
          "id": "amministrazione",
          "label": "Amministrazione",
          "url": "/it/amministrazione",
          "nav_group": "primary",
          "order": 10,
          "enabled": true,
          "visible": true,
          "active_patterns": ["it/amministrazione*"]
        }
      ]
    }
  }
}
```

#### Blade Integration

In `v1.blade.php`:
```php
$headerNavJsonPath = \Modules\Tenant\Services\TenantService::filePath('database/content/sections/header.json');
$headerNavConfig = \Illuminate\Support\Facades\File::json($headerNavJsonPath);
$headerNavItems = array_values(array_filter($headerNavConfig['sections']['primary_nav']['items'] ?? [], 
    fn ($i) => ($i['nav_group'] ?? 'primary') === 'primary' && ($i['enabled'] ?? true)
));
```

#### Design Philosophy

1. **Single Source of Truth**: `header.json` owns navigation structure
2. **Admin-Managed**: Future Filament Builder interface will edit JSON
3. **No Hardcoding**: Navigation items NOT in Blade — only in JSON
4. **DRY/KISS**: `v1.blade.php` is orchestrator, partials under `partials/`
5. **Translation-Owned**: Labels in JSON, translation via LangServiceProvider

#### Filament Admin Interface (Planned)

Using Filament v5 Builder: https://filamentphp.com/docs/5.x/forms/builder#builder

```php
Builder::make('nav_items')
    ->blocks([
        Block::make('nav_item')
            ->schema([
                TextInput::make('label')->translatable(),
                TextInput::make('url'),
                Select::make('nav_group')->options(['primary', 'secondary']),
                TextInput::make('order')->numeric(),
                Toggle::make('enabled'),
                Toggle::make('visible'),
            ])
    ])
```

#### Related Files

- Component: `laravel/Modules/Cms/app/View/Components/Section.php`
- Blade SSoT: `laravel/Themes/Sixteen/resources/views/components/sections/header/v1.blade.php`
- Partials: `laravel/Themes/Sixteen/resources/views/components/sections/header/partials/`
- JSON Config: `laravel/config/local/fixcity/database/content/sections/header.json`
- Translations: `laravel/Themes/Sixteen/lang/{it,en}/header.php`
