---
title: "Cms · Livewire, Volt e Folio"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, livewire-volt-folio]
qmd: "Cms Livewire, Volt e Folio"
---

# Cms · Livewire, Volt e Folio

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Esempio Pratico: Laravel Volt con Folio](#volt-folio-esempio-1-e87f39dd7b) · `volt-folio-esempio_1.md`
  - variante [`volt-folio-esempio-1.md`](#volt-folio-esempio-1-18eba34dae)
- [Volt con Folio: Struttura Corretta](#volt-folio-structure-1-23489f3125) · `volt-folio-structure_1.md`
- [Introduzione a Laravel Volt](#volt-introduction-1-7097819595) · `volt-introduction_1.md`
  - variante [`volt-introduction-1.md`](#volt-introduction-1-005f85fe69)
- [Sviluppo Applicazioni Web con Laravel Volt](#volt-web-application-1-c219abef7d) · `volt-web-application-1.md`
- [Folio — routing filesystem, mai web.php FO](#folio-filesystem-routing-no-web-php-76423ebae8) · `wiki/concepts/folio-filesystem-routing-no-web-php.md` · stato draft
- [folio:list vs route:list — audit rotte FO](#folio-list-vs-route-list-4fb4d9f85c) · `wiki/concepts/folio-list-vs-route-list.md`
- [laravel/folio — owner Cms](#laravel-folio-module-dependency-450750e97f) · `wiki/concepts/laravel-folio-module-dependency.md` · stato draft
- [Folio + Volt — mount() e @volt statico](#folio-volt-static-mount-contract-0ba663fa36) · `wiki/concepts/folio-volt-static-mount-contract.md`

<a id="volt-folio-esempio-1-e87f39dd7b"></a>

## Esempio Pratico: Laravel Volt con Folio

Fonte `volt-folio-esempio_1.md`

Questa documentazione fornisce un esempio pratico di implementazione di Laravel Volt insieme a Laravel Folio, basato sul repository di esempio ufficiale.

#### Struttura del Progetto

```
laravel-news-volt-folio-example/
├── app/
├── resources/
│   ├── views/
│   │   └── components/
│   └── pages/
├── routes/
└── tests/
```

#### Setup Iniziale

##### 1. Requisiti

```json
{
    "require": {
        "php": "^8.1",
        "laravel/framework": "^10.0",
        "livewire/volt": "^1.0",
        "livewire/livewire": "^3.0"
    }
}
```

##### 2. Installazione

```bash
composer create-project laravel/laravel volt-example
cd volt-example
composer require livewire/volt
php artisan volt:install
```

#### Implementazione dei Componenti

##### 1. Componente Base con Volt

```php
<?php
// resources/views/pages/index.blade.php

use function Livewire\Volt\{state, computed};

state(['title' => 'Benvenuto in Volt']);

$welcomeMessage = computed(function () {
    return "Ciao! {$this->title}";
});

?>

<x-layout>
    <div>
        <h1>{{ $welcomeMessage }}</h1>
    </div>
</x-layout>
```

##### 2. Form Interattivo

```php
<?php
// resources/views/pages/contact.blade.php

use function Livewire\Volt\{state, rules};

state([
    'name' => '',
    'email' => '',
    'message' => ''
]);

rules([
    'name' => 'required|min:3',
    'email' => 'required|email',
    'message' => 'required|min:10'
]);

$submit = function () {
    $this->validate();
    
    // Logica di invio
    session()->flash('success', 'Messaggio inviato con successo!');
    
    $this->reset();
};

?>

<x-layout>
    <form wire:submit="submit">
        <div>
            <label>Nome</label>
            <input type="text" wire:model="name">
            @error('name') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <label>Email</label>
            <input type="email" wire:model="email">
            @error('email') <span>{{ $message }}</span> @enderror
        </div>

        <div>
            <label>Messaggio</label>
            <textarea wire:model="message"></textarea>
            @error('message') <span>{{ $message }}</span> @enderror
        </div>

        <button type="submit">Invia</button>
    </form>
</x-layout>
```

##### 3. Lista Dinamica con Filtri

```php
<?php
// resources/views/pages/users.blade.php

use function Livewire\Volt\{state, computed};
use App\Models\User;

state(['search' => '']);

$users = computed(function () {
    return User::query()
        ->when($this->search, fn($query) => 
            $query->where('name', 'like', "%{$this->search}%")
        )
        ->latest()
        ->get();
});

?>

<div>
    <input type="text" 
           wire:model.live="search" 
           placeholder="Cerca utenti...">

    <ul>
        @foreach($users as $user)
            <li>{{ $user->name }}</li>
        @endforeach
    </ul>
</div>
```

#### Layout e Componenti Condivisi

##### 1. Layout Base

```php
// resources/views/components/layout.blade.php

<!DOCTYPE html>
<html>
<head>
    <title>{{ $title ?? 'Volt Example' }}</title>
    @livewireStyles
</head>
<body>
    <nav>
        <!-- Navigazione -->
    </nav>

    <main>
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
```

##### 2. Componente di Navigazione

```php
<?php
// resources/views/components/nav.blade.php

use function Livewire\Volt\{state};

state(['isOpen' => false]);

$toggle = fn () => $this->isOpen = !$this->isOpen;

?>

<nav>
    <button wire:click="toggle">
        Menu
    </button>

    <div x-show="isOpen">
        <a href="/">Home</a>
        <a href="/contact">Contatti</a>
        <a href="/users">Utenti</a>
    </div>
</nav>
```

#### Testing

##### 1. Test Funzionali

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use Livewire\Volt\Volt;

class ContactFormTest extends TestCase
{
    /** @test */
    public function it_validates_form_fields()
    {
        Volt::test('contact')
            ->set('name', '')
            ->set('email', 'invalid-email')
            ->set('message', '')
            ->call('submit')
            ->assertHasErrors(['name', 'email', 'message']);
    }

    /** @test */
    public function it_submits_valid_form()
    {
        Volt::test('contact')
            ->set('name', 'Mario Rossi')
            ->set('email', 'mario@example.com')
            ->set('message', 'Messaggio di test')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSessionHas('success');
    }
}
```

#### Best Practices dall'Esempio

1. **Organizzazione File**
   - Separare i componenti per funzionalità
   - Utilizzare sottocartelle per organizzare i componenti
   - Mantenere i layout separati dai componenti

2. **Gestione Stato**
   - Utilizzare `state()` per proprietà reattive
   - Implementare `computed()` per dati derivati
   - Gestire validazioni con `rules()`

3. **Performance**
   - Utilizzare `wire:model.live` con debounce per ricerche
   - Implementare paginazione per liste lunghe
   - Ottimizzare query del database

4. **Testing**
   - Testare validazioni form
   - Verificare comportamenti interattivi
   - Testare computed properties

#### Riferimenti

- [Repository Esempio](https://github.com/jasonlbeggs/laravel-news-volt-folio-example)
- [Documentazione Laravel Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Laravel Folio](https://github.com/laravel/folio)
- [Livewire](https://livewire.laravel.com)

<a id="volt-folio-esempio-1-18eba34dae"></a>

Variante `volt-folio-esempio-1.md` di `volt-folio-esempio_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "volt folio esempio 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "volt folio esempio 1"
issues: []
discussions: []
~~~

</details>


<a id="volt-folio-structure-1-23489f3125"></a>

## Volt con Folio: Struttura Corretta

Fonte `volt-folio-structure_1.md`

#### Regola Fondamentale

, quando si utilizzano componenti Volt con Folio, è fondamentale seguire queste regole di struttura:

#### Posizionamento Corretto della Direttiva @volt

1. **La direttiva `@volt` deve essere SEMPRE la prima cosa nel file**:

```blade
@volt
<?php
// Codice PHP di Volt
?>
@endvolt

<x-layouts.app>
    <!-- Contenuto HTML -->
</x-layouts.app>
```

#### Errori Comuni da Evitare

##### 1. Non posizionare `@volt` all'interno del markup HTML:

```blade
<!-- ❌ ERRATO -->
<x-layouts.app>
    @volt
    <?php
    // Codice PHP di Volt
    ?>
    @endvolt
</x-layouts.app>
```

##### 2. Non utilizzare tag PHP aperti e chiusi multipli:

```blade
<!-- ❌ ERRATO -->
@volt
<?php
// Codice PHP
?>
<?php
// Altro codice PHP
?>
@endvolt
```

##### 3. Non mescolare logica Volt e HTML:

```blade
<!-- ❌ ERRATO -->
@volt
<?php
// Prima parte del codice
?>
<div>Contenuto HTML</div>
<?php
// Seconda parte del codice
?>
@endvolt
```

#### Layout da Utilizzare

Utilizzare sempre i layout corretti:
- ✅ `<x-layouts.app>` - Layout principale dell'applicazione
- ✅ `<x-layouts.guest>` - Layout per pagine guest (login, registrazione, etc.)

Non utilizzare layout che non esistono:
- ❌ `<x-layouts.main>` - Obsoleto, utilizzare `<x-layouts.app>`
- ❌ `<x-filament::layouts.card>` - Non esiste, utilizzare `<x-filament::card>`

#### Messaggio di Errore Comune

Se ricevi l'errore:

> `The [@volt] directive is required when using Volt anonymous components in Folio pages`

Significa che:
1. Manca completamente la direttiva `@volt` all'inizio del file, o
2. La direttiva `@volt` è posizionata in modo errato (non all'inizio del file)

#### Esempio Completo Corretto

```blade
@volt
<?php
// Importazioni
use function Livewire\Volt\{state, mount, computed};
use Illuminate\Contracts\View\View;

// Definizione dello stato
state([
    'email' => '',
    'password' => '',
]);

// Metodi
function login(): void {
    // Implementazione login
}
?>
@endvolt

<x-layouts.guest>
    <div class="max-w-md mx-auto">
        <h2 class="text-2xl font-bold mb-4">Login</h2>
        
        <form wire:submit="login">
            <div class="mb-4">
                <label for="email">Email</label>
                <input type="email" id="email" wire:model="email" />
            </div>
            
            <div class="mb-4">
                <label for="password">Password</label>
                <input type="password" id="password" wire:model="password" />
            </div>
            
            <button type="submit">Login</button>
        </form>
    </div>
</x-layouts.guest>
```

#### Documentazione Correlata

- [Folio ](../../FOLIO_OVERVIEW.md)
- [Volt Best Practices](../../VOLT_BEST_PRACTICES.md)
- [Autenticazione con Volt e Folio](../../../../User/docs/wiki/reference/raccolta-strumenti.md#volt-folio-auth-implementation-76b9b3b619)
- [Layout Components](../../../components/LAYOUTS.md)


<a id="volt-introduction-1-7097819595"></a>

## Introduzione a Laravel Volt

Fonte `volt-introduction_1.md`

Questa documentazione introduce Laravel Volt, un'API funzionale elegantemente progettata per Livewire, che permette di combinare la logica PHP e i template Blade nello stesso file.

#### Cos'è Volt?

Volt è un'API funzionale per Livewire che consente di:
- Mantenere la logica PHP e i template Blade nello stesso file
- Ridurre il boilerplate code
- Sfruttare tutte le funzionalità di Livewire
- Compilare automaticamente il codice funzionale in classi Livewire standard

#### Struttura Base

Un componente Volt base ha questa struttura:

```php
<?php

use function Livewire\Volt\{state};

state(['count' => 0]);

$increment = function () {
    $this->count++;
};

?>

<div>
    <h1>{{ $count }}</h1>
    <button wire:click="increment">+</button>
</div>
```

#### Caratteristiche Principali

##### 1. Proprietà Reattive e Bloccate

```php
<?php

use function Livewire\Volt\{state, locked};

// Proprietà reattiva standard
state(['email' => '']);

// Proprietà bloccata (immutabile)
locked(['apiKey' => config('services.api.key')]);

?>
```

##### 2. Integrazione con Folio

Volt si integra perfettamente con Laravel Folio per creare pagine interattive. Esempio di una pagina counter:

```php
<?php

use function Livewire\Volt\{state};

state(['count' => 0]);

$increment = function () {
    $this->count++;
};

?>

<x-layout>
    @volt('counter')
        <div>
            <h1>{{ $count }}</h1>
            <button wire:click="increment">+</button>
        </div>
    @endvolt
</x-layout>
```

##### 3. Componenti Inline

È possibile utilizzare componenti Volt direttamente nelle pagine Blade senza necessità di file separati:

```php
<div>
    @volt
    <div>
        <h1>{{ $count }}</h1>
        <button wire:click="increment">+</button>
    </div>
    @endvolt
</div>
```

#### Testing

I componenti Volt possono essere testati come qualsiasi altro componente Livewire:

```php
<?php

use Tests\TestCase;
use Livewire\Volt\Volt;

class CounterTest extends TestCase
{
    /** @test */
    public function it_can_increment_count()
    {
        Volt::test('counter')
            ->assertSee('0')
            ->call('increment')
            ->assertSee('1');
    }
}
```

#### Best Practices

1. **Organizzazione del Codice**
   - Mantenere i componenti piccoli e focalizzati
   - Utilizzare computed properties per logica derivata
   - Separare le responsabilità

2. **Performance**
   - Utilizzare proprietà bloccate per dati immutabili
   - Evitare computazioni pesanti nelle proprietà computed
   - Implementare caching dove necessario

3. **Testing**
   - Testare ogni componente in isolamento
   - Verificare gli stati e le transizioni
   - Testare le interazioni utente

#### Vantaggi di Volt

1. **Riduzione del Boilerplate**
   - Meno codice ripetitivo
   - Sintassi più concisa
   - Maggiore leggibilità

2. **Colocazione del Codice**
   - Logica e template nello stesso file
   - Migliore manutenibilità
   - Più facile da comprendere

3. **Compatibilità Livewire**
   - Accesso a tutte le funzionalità Livewire
   - Compatibilità con l'ecosistema esistente
   - Facile migrazione da/verso componenti Livewire standard

#### Migrazione e Compatibilità

1. **Da Livewire a Volt**
   - Conversione graduale dei componenti
   - Mantenimento della compatibilità
   - Nessuna perdita di funzionalità

2. **Compatibilità con Laravel**
   - Integrazione completa con Laravel
   - Supporto per tutte le funzionalità Laravel
   - Accesso all'intero ecosistema

#### Riferimenti

- [Annuncio Ufficiale Laravel Volt](https://blog.laravel.com/introducing-volt-an-elegantly-crafted-functional-api-for-livewire)
- [Documentazione Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Livewire](https://livewire.laravel.com)
- [Laravel Folio](https://github.com/laravel/folio) 

#### Collegamenti tra versioni di volt-introduction.md
* [volt-introduction.md](../../laravel/Modules/Cms/docs/volt-introduction.md)
* [volt-introduction.md](../../laravel/Modules/Cms/docs/components/volt-introduction.md)

<a id="volt-introduction-1-005f85fe69"></a>

Variante `volt-introduction-1.md` di `volt-introduction_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "volt introduction 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "volt introduction 1"
issues: []
discussions: []
~~~

</details>


<a id="volt-web-application-1-c219abef7d"></a>

## Sviluppo Applicazioni Web con Laravel Volt

Fonte `volt-web-application-1.md`

Questa guida spiega come sviluppare applicazioni web moderne utilizzando Laravel Volt, concentrandosi sulla creazione di componenti reattivi e sulla gestione dello stato dell'applicazione.

#### Prerequisiti

- Laravel 10+
- Laravel Volt
- Livewire 3+
- PHP 8.1+
- Composer

#### Installazione e Setup

##### 1. Creazione Progetto Laravel

```bash
laravel new volt-app
cd volt-app
```

##### 2. Installazione Volt e Dipendenze

```bash
composer require livewire/volt
php artisan volt:install
```

#### Struttura Base dei Componenti Volt

##### 1. Anatomia di un Componente Volt

```php
<?php

use function Livewire\Volt\{state, computed, mount, rules};

// Definizione dello stato
state([
    'name' => '',
    'email' => '',
    'isSubscribed' => false
]);

// Regole di validazione
rules([
    'name' => 'required|min:3',
    'email' => 'required|email'
]);

// Computed properties
$fullName = computed(function () {
    return "{$this->name} (Subscriber: " . ($this->isSubscribed ? 'Yes' : 'No') . ")";
});

// Lifecycle hooks
$mount = function ($initialName = '') {
    $this->name = $initialName;
};

// Metodi
$save = function () {
    $this->validate();

    // Logica di salvataggio
};
?>

<div>
    <form wire:submit="save">
        <div>
            <label>Nome</label>
            <input type="text" wire:model="name">
            @error('name') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div>
            <label>Email</label>
            <input type="email" wire:model="email">
            @error('email') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div>
            <label>
                <input type="checkbox" wire:model="isSubscribed">
                Iscriviti alla newsletter
            </label>
        </div>

        <button type="submit">Salva</button>
    </form>

    <div>
        Nome Completo: {{ $this->fullName }}
    </div>
</div>
```

#### Gestione dello Stato

##### 1. State Management

```php
state([
    // Stato primitivo
    'counter' => 0,

    // Array
    'items' => [],

    // Oggetti
    'user' => [
        'name' => '',
        'email' => ''
    ]
]);
```

##### 2. Computed Properties

```php
$filteredItems = computed(function () {
    return collect($this->items)
        ->filter(fn ($item) => $item['active'])
        ->values()
        ->all();
});

$totalCount = computed(function () {
    return count($this->filteredItems);
});
```

##### 3. Actions e Eventi

```php
$increment = function () {
    $this->counter++;
    $this->dispatch('counter-updated', counter: $this->counter);
};

$addItem = function (string $name) {
    $this->items[] = [
        'id' => uniqid(),
        'name' => $name,
        'active' => true
    ];
};
```

#### Form Handling

##### 1. Validazione Form

```php
<?php

use function Livewire\Volt\{state, rules};

state([
    'form' => [
        'title' => '',
        'content' => '',
        'category_id' => null
    ]
]);

rules([
    'form.title' => 'required|min:3|max:255',
    'form.content' => 'required|min:10',
    'form.category_id' => 'required|exists:categories,id'
]);

$save = function () {
    $validated = $this->validate();

    $post = Post::create($validated['form']);

    session()->flash('message', 'Post creato con successo!');

    return redirect()->route('posts.show', $post);
};
?>

<form wire:submit="save">
    <div>
        <label>Titolo</label>
        <input type="text" wire:model="form.title">
        @error('form.title') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div>
        <label>Contenuto</label>
        <textarea wire:model="form.content"></textarea>
        @error('form.content') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div>
        <label>Categoria</label>
        <select wire:model="form.category_id">
            <option value="">Seleziona categoria</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        @error('form.category_id') <span class="error">{{ $message }}</span> @enderror
    </div>

    <button type="submit">Salva Post</button>
</form>
```

#### Interazioni Real-time

##### 1. Polling e Aggiornamenti Automatici

```php
<?php

use function Livewire\Volt\{state, computed};

state([
    'notifications' => []
]);

// Aggiornamento automatico ogni 30 secondi
$polling = 30000;

$fetchNotifications = function () {
    $this->notifications = auth()->user()
        ->notifications()
        ->latest()
        ->take(5)
        ->get();
};

?>

<div wire:poll.30s="fetchNotifications">
    @foreach($notifications as $notification)
        <div class="notification">
            {{ $notification->data['message'] }}
        </div>
    @endforeach
</div>
```

##### 2. Eventi e Comunicazione tra Componenti

```php
<?php

// Componente Emittente
$notifyParent = function () {
    $this->dispatch('item-selected', item: $this->selectedItem);
};

// Componente Ricevente
$listeners = [
    'item-selected' => 'handleItemSelected'
];

$handleItemSelected = function ($item) {
    $this->currentItem = $item;
};
?>
```

#### Best Practices

##### 1. Organizzazione del Codice

- Separare la logica in metodi piccoli e focalizzati
- Utilizzare computed properties per dati derivati
- Mantenere lo stato minimo necessario

```php
// Buona pratica
$filteredUsers = computed(function () {
    return $this->users
        ->filter(fn ($user) => $user->isActive())
        ->values();
});

// Da evitare
$getFilteredUsers = function () {
    $this->filteredUsers = $this->users
        ->filter(fn ($user) => $user->isActive())
        ->values();
};
```

##### 2. Performance

- Utilizzare lazy loading per dati pesanti
- Implementare debounce per input frequenti
- Ottimizzare le query del database

```php
// Input con debounce
<input
    type="text"
    wire:model.live.debounce.300ms="search"
    placeholder="Cerca..."
>

// Lazy loading di relazioni
$users = computed(function () {
    return User::with('profile', 'posts')
        ->when($this->search, fn($query) =>
            $query->where('name', 'like', "%{$this->search}%")
        )
        ->paginate(10);
});
```

##### 3. Testing

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use Livewire\Volt\Volt;

class UserFormTest extends TestCase
{
    /** @test */
    public function it_validates_required_fields()
    {
        Volt::test('user-form')
            ->set('form.name', '')
            ->set('form.email', '')
            ->call('save')
            ->assertHasErrors(['form.name', 'form.email']);
    }

    /** @test */
    public function it_creates_user_successfully()
    {
        Volt::test('user-form')
            ->set('form.name', 'Mario Rossi')
            ->set('form.email', 'mario@example.com')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'name' => 'Mario Rossi',
            'email' => 'mario@example.com'
        ]);
    }
}
```

#### Troubleshooting

##### 1. Problemi Comuni

1. **Aggiornamenti UI non riflessi**
   - Verificare wire:model
   - Controllare computed properties
   - Debug eventi Livewire

2. **Errori di Validazione**
   - Controllare regole di validazione
   - Verificare nomi dei campi
   - Debug messaggi di errore

3. **Performance**
   - Ottimizzare query
   - Implementare caching
   - Ridurre payload

#### Riferimenti

- [Laravel Volt Documentation](https://livewire.laravel.com/docs/volt)
- [Livewire Documentation](https://livewire.laravel.com)
- [Laravel Documentation](https://laravel.com/docs)
- [Articolo Originale di Moinuddin Chowdhury](https://medium.com/@moinuddinchowdhury/how-to-create-web-application-using-laravel-volt-the-magical-way-2145071046b2)


<a id="folio-filesystem-routing-no-web-php-76423ebae8"></a>

## Folio — routing filesystem, mai web.php FO

Fonte `wiki/concepts/folio-filesystem-routing-no-web-php.md` · stato draft

> **Correzione 2026-10-30.** Gli esempi `route('notifications')` e `pages/notifications/` di questo documento sono superati: le pagine CMS (area personale, ticket, FAQ) si linkano con `route('container0.view', ['container0' => 'area-personale', 'slug0' => 'notifiche'])` e `route('container0.index', ['container0' => '...'])` (nome generico, valori nei parametri). Vedi `docs/wiki/memories/translation-protocol-memory-aid.md` §2 e `docs/wiki/rules/folio-named-routes-route-helper.md` nel repo root.

#### Religione (una frase)

**Nel front office la rotta è il file Blade in `pages/` — non si aggiunge mai `Route::get()` in `web.php`.**

#### Come funziona Folio (Laravel 13.x)

Folio è un **page-based router**: creare una pagina = creare una rotta.

| Azione nel file `pages/` | Effetto |
|--------------------------|---------|
| `greeting.blade.php` | URL `/{locale}/greeting` |
| `notifications/index.blade.php` | URL `/{locale}/notifications` |
| `name('notifications')` | named route → `route('notifications')` |
| `middleware(['auth'])` | middleware sulla pagina |
| `php artisan folio:list` | audit rotte montate |

Riferimento: [Laravel Folio 13.x](https://laravel.com/docs/13.x/folio)

#### Modello mentale (confusione tipica)

| Concetto | Verità Folio | Errore comune |
|----------|--------------|---------------|
| Dove **nasce** la rotta | File in `pages/` montato da `Folio::path()` | `Route::get()` in `web.php` |
| Cosa fa `route('notifications')` | **Genera URL** verso pagina con `name('notifications')` | «Registra» la rotta |
| Cosa fa `name('notifications')` | **Registra** il nome Folio sul file | Opzionale ma obbligatorio per `route()` |
| Chi monta le cartelle | `FolioVoltServiceProvider` (Cms) — mai `App\Providers\FolioServiceProvider` | Ogni modulo/`App` con `Folio::path` o `web.php` |
| Nome route | Inglese, allineato al path file | Italiano (`area-personale.*`) |

**Zen:** il filesystem è il router. `web.php` è un secondo router — nel FO crea doppia verità, nomi fantasma e `RouteNotFoundException`.

#### Mappatura file → URL (Laraxot + locale)

Con `Folio::path($path)->uri('it')` ogni file sotto `$path` riceve prefisso `/it/`:

| Pattern file in `pages/` | URL esempio | Note |
|--------------------------|-------------|------|
| `home.blade.php` | `/it/home` | segmento = basename |
| `notifications/index.blade.php` | `/it/notifications` | cartella + `index` = index route |
| `auth/login.blade.php` | `/it/auth/login` | nested route |
| `pages/[slug].blade.php` | `/it/pages/foo` | `$slug` iniettato nel Blade |
| `api/ticket-details/[Ticket].blade.php` | `/it/api/ticket-details/{uuid}` | route model binding Eloquent |
| `users/[...ids].blade.php` | `/it/users/1/2/3` | catch-all → array `$ids` |

Parametri: [Route Parameters](https://laravel.com/docs/13.x/folio#route-parameters), [Model Binding](https://laravel.com/docs/13.x/folio#route-model-binding).

#### Blocco PHP pagina (contratto minimo)

```php
<?php
use function Laravel\Folio\{middleware, name};

name('notifications');
middleware(['web', 'auth']);
?>
```

Middleware globale mount: `Folio::path(...)->middleware(['*' => [SetFolioLocale, ...]])`.

#### Perché mai `web.php` nel FO (politica Laraxot)

1. **Co-location** — vista, `name()`, `middleware`, Volt nello stesso file.
2. **Modularità** — owner = modulo dominio; Cms monta.
3. **Audit** — `folio:list` fonte unica.
4. **No controller** — regola FO.
5. **i18n** — `uri($locale)` per ogni lingua.

#### Mount Laraxot (`FolioVoltServiceProvider`)

Owner **Cms** — `Modules/Cms/app/Providers/FolioVoltServiceProvider.php`

```php
Folio::path($themePagesPath)->uri($locale)->middleware([...]);
Folio::path($modulePath)->uri($locale)->middleware([...]);
```

| Sorgente | Esempio file | URL |
|----------|--------------|-----|
| Tema Sixteen | `Themes/Sixteen/resources/views/pages/lista-categorie.blade.php` | `/it/lista-categorie` |
| Modulo User | `Modules/User/resources/views/pages/notifications/index.blade.php` | `/it/notifications` |
| Modulo Fixcity API | `Modules/Fixcity/resources/views/pages/api/...` | uri dedicata nel provider |

#### Tre superfici link FO (non confonderle)

| Contesto | Come linkare | Verifica |
|----------|--------------|----------|
| Menu header utente (dropdown) | `route('<folio-name>')` | `folio:list` |
| Nav da `header.json` / CMS | `FrontofficeUrl::fromStoredUrl($url)` | path relativo nel JSON |
| Path senza `name()` Folio | `FrontofficeUrl::path('/segmento')` | locale applicato da mcamara |

`route()` nel Blade **non definisce** la rotta: risolve l'URL di un file Folio che ha già `name()`.

#### Vietato vs consentito

| Vietato | Consentito |
|---------|------------|
| `Route::get('/notifiche', ...)` in `web.php` | file `pages/notifications/index.blade.php` |
| `route('area-personale.notifiche')` (nome inventato, italiano) | `route('notifications')` se in `folio:list` |
| `route('user.services')` (modulo Laravel classico) | pagina Folio owner nel modulo giusto |
| `FrontofficeUrl::personalArea*` nel menu | `route()` o `fromStoredUrl()` come sopra |

#### Workflow nuova pagina FO

1. Identificare **owner** (modulo dominio o tema vestito).
2. `php artisan folio:page <path>` nella cartella `resources/views/pages/` dell'owner.
3. Blocco PHP: `name()` in **inglese**, `middleware()`, eventuale Volt `mount()`.
4. `php artisan folio:list` — nome e path devono comparire.
5. Link nel tema: `route('<name>')` verificato.

#### `web.php` — eccezioni documentate

`laravel/routes/web.php` non è il registro FO. Eccezione attuale: `POST /livewire/form-create-ticket` (workaround Livewire). Ogni altra riga va motivata in wiki.

#### Cache e produzione

```bash
cd laravel && php artisan folio:list
php artisan route:cache   # Folio registra named route (doc Laravel)
```

Se `RouteNotFoundException` persiste con sorgente già corretto → [folio-route-not-found.md](../reference/raccolta-diagnostica.md#folio-route-not-found-3eb3ec7dd8).

#### Audit: `folio:list` ≠ `route:list`

`route:list` non sostituisce `folio:list` per il FO. Dettaglio: [folio-list-vs-route-list.md](#folio-list-vs-route-list-4fb4d9f85c).

#### Flusso header autenticato (caso reale)

1. `v1.blade.php` conta notifiche (`NotificationSchema::isReadable()`).
2. Include `user-dropdown` con `route('notifications')` ecc.
3. Se query DB notifiche **ok** ma `RouteNotFoundException` → quasi sempre **cache Blade stale** o server non riavviato ([route-not-found-view-cache.md](../../../../../Themes/Sixteen/docs/wiki/troubleshooting/route-not-found-view-cache.md)).

#### Partial canonici header (Sixteen)

| Partial | Ruolo |
|---------|--------|
| `partials/user-dropdown.blade.php` | Menu utente loggato — `route()` Folio |
| `partials/personal-area-guest-cta.blade.php` | Guest — `route('login')` |
| `components/header/user-dropdown.blade.php` | Legacy — stesse named route, preferire partials/ |

#### Collegamenti

- [Folio e locale](../reference/raccolta-funzionalita.md#folio-routing-locale-a0c8bf54af)
- [Zen routing Sixteen](../../../../../Themes/Sixteen/docs/wiki/concepts/fo-folio-routing-zen.md)
- [Header named routes](../../../../../Themes/Sixteen/docs/wiki/concepts/fo-folio-named-routes-header.md)
- [Notifiche User](../../../../User/docs/wiki/reference/raccolta-conoscenza.md#notifications-folio-page-782bf10671)


<a id="folio-list-vs-route-list-4fb4d9f85c"></a>

## folio:list vs route:list — audit rotte FO

Fonte `wiki/concepts/folio-list-vs-route-list.md`

#### Regola

Per il **front office Folio**, fonte di verità: **`php artisan folio:list`**, non `route:list`.

| Comando | Cosa mostra | Uso Laraxot |
|---------|-------------|-------------|
| `folio:list` | Pagine montate da `Folio::path()` + `name()` | **Audit FO** — menu header, link Blade |
| `route:list` | Rotte Laravel (web, Filament, API, …) | BO / infrastruttura — **non** elenca tutte le named Folio FO |

#### Confusione osservata (2026-06-10)

`route:list --name=notifications` può mostrare **solo** rotte Filament Notify (`notify/admin/...`), mentre la pagina FO esiste:

```bash
php artisan folio:list | grep notifications
# GET /it/notifications  notifications  →  Modules/User/.../notifications/index.blade.php

php artisan tinker --execute="echo route('notifications');"
# http://fixcity.local/it/notifications
```

**Conclusione:** assenza in `route:list` ≠ rotta inesistente. Verificare sempre `folio:list` + `route()` in tinker.

#### Workflow audit link header

```bash
cd laravel
php artisan folio:list | grep -E "services.categories|dashboard|notifications|profile.edit|logout|login"
```

Ogni `route('<name>')` nel Blade deve avere una riga corrispondente.

#### Collegamenti

- [filesystem routing](#folio-filesystem-routing-no-web-php-76423ebae8)
- [RouteNotFoundException](../reference/raccolta-diagnostica.md#folio-route-not-found-3eb3ec7dd8)


<a id="laravel-folio-module-dependency-450750e97f"></a>

## laravel/folio — owner Cms

Fonte `wiki/concepts/laravel-folio-module-dependency.md` · stato draft

#### Regola

| Pacchetto | Owner | Vietato in |
|-----------|-------|------------|
| `laravel/folio` | `Modules/Cms/composer.json` | `laravel/composer.json`, `Modules/Xot/composer.json` |

#### Perché Cms

- `FolioVoltServiceProvider` registra `Folio::path()` sui temi
- `SetFolioLocale`, rotte FO, `GetPageAction` vivono in Cms
- Folio è **contratto frontoffice CMS**, non infrastruttura Xot

#### Evidenza codice

- `Modules/Cms/app/Providers/FolioVoltServiceProvider.php` — bootstrap Folio
- `Modules/Cms/app/Http/Middleware/SetFolioLocale.php` — locale FO

#### Workflow fix

```bash
# require in Modules/Cms/composer.json → "laravel/folio": "^1.2"
rm -rf laravel/Modules/Cms/vendor
cd laravel && php -d memory_limit=-1 composer.phar update -W
ls laravel/vendor/laravel/folio
```

#### Anti-pattern

- `composer require laravel/folio` nella root Laravel
- Tenere folio in Xot “per comodità” — duplica owner e confonde audit dipendenze

#### GitHub (tracciamento)

| Tipo | URL |
|------|-----|
| Issue | https://github.com/laraxot/base_techplanner_fila5/issues/11 |
| Discussion | https://github.com/laraxot/base_techplanner_fila5/discussions/12 |

#### Collegamenti

- Regola globale: [composer-module-dependency-go.md](../../../../../../docs/wiki/rules/composer-module-dependency-go.md)
- BMAD: [architecture-composer-module-dependency.md](../../../../../../docs/wiki/bmad/architecture-composer-module-dependency.md)


<a id="folio-volt-static-mount-contract-0ba663fa36"></a>

## Folio + Volt — `mount()` e `@volt` statico

Fonte `wiki/concepts/folio-volt-static-mount-contract.md`

#### Scopo (business)

Il modulo Cms non conosce i segmenti URL del tema: riceve solo `:slug` e `:data` da `<x-page>`. Il tema Folio traduce path → stato tipizzato in `mount()`.

#### Contratto tema → CMS

```
URL /{locale}/{container0}/{slug0}/{container1}
  → mount(string $container0, string $slug0, string $container1)
  → $pageSlug (slug CMS, es. services.view)
  → $data = ['container0' => …, 'slug0' => …, 'container1' => …]
  → <x-page side="content" :slug="$pageSlug" :data="$data" />
```

#### Volt nel tema (non nel modulo)

- `new class extends Component` + `@volt('…')` **statico** = `name('…')`
- **Vietato:** `@volt($pageSlug)` — confonde slug CMS con nome componente Livewire

#### Responsabilità

| Layer | Owner | Ruolo |
|-------|-------|-------|
| Folio filename + `mount()` | Theme Sixteen | Params URL, `$data` |
| `@volt` statico | Theme Sixteen | SFC Livewire |
| `<x-page>` | Modulo Cms | Blocchi JSON, widget Filament |
| Business logic | Moduli dominio | Actions, modelli |

#### Verifica cross-repo

- `Themes/Sixteen/tests/Unit/FolioPageMountContractTest.php`
- `rg "request\\(\\)->route\\('container0" Themes/Sixteen/resources/views/pages`

#### Backlink

- [page-component-data-contract.md](../../dominio/components/page-component-data-contract.md)
- [x-page-data-bag-only.md](contenuti-e-blocchi.md#x-page-data-bag-only-191ecc36cc)
- [volt-route-params-mount-contract](../../../../../../docs/wiki/memories/volt-route-params-mount-contract.md)
