---
title: "Cms · Architettura parte a"
type: reference
qmd: "Cms Architettura parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
created: 2026-12-23
updated: 2026-12-24
---

# Cms · Architettura parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Rimando a modular_architecture_update_summary.md](#modular-architecture-update-sumy-371c9b677d) · `modular-architecture-update-sumy.md`
- [NestedSet Migration Best Practices - CMS Module](#nestedset-migration-best-practices-fa92d045a3) · `nestedset-migration-best-practices.md`
- [On-Demand Pattern — Module **Cms**](#on-demand-pattern-1df90351a0) · `on-demand-pattern.md` · stato draft
- [page block data resolution](#page-block-data-resolution-5a027ba864) · `page-block-data-resolution.md`
- [state pattern](#state-pattern-55f03a09d8) · `patterns/state-pattern.md`
- [Pattern State in Laravel](#state-c3b0f832ef) · `patterns/state.md` · stato draft
- [Queueable Actions — Cms Module](#queueable-actions-c2ff2aa791) · `queueable-actions.md`
- [modular architecture update summary 1](#modular-architecture-update-summary-1-2a6cda0291) · `raw/root-import/modular-architecture-update-summary-1.md`
- [modular architecture update summary 2](#modular-architecture-update-summary-2-6ac6086c94) · `raw/root-import/modular-architecture-update-summary-2.md`
- [modular architecture update summary 3](#modular-architecture-update-summary-3-a5f906fcc0) · `raw/root-import/modular-architecture-update-summary-3.md`
- [modular architecture update summary 4](#modular-architecture-update-summary-4-b84b3ec67c) · `raw/root-import/modular-architecture-update-summary-4.md`
- [modular architecture update summary 5](#modular-architecture-update-summary-5-0f1d58f1f4) · `raw/root-import/modular-architecture-update-summary-5.md`
- [modular architecture update summary](#modular-architecture-update-summary-81730de1f6) · `raw/root-import/modular-architecture-update-summary.md`
- [modular architecture update sumy 1](#modular-architecture-update-sumy-1-917a223ac0) · `raw/root-import/modular-architecture-update-sumy-1.md`
- [modular architecture update sumy](#modular-architecture-update-sumy-ba0402c4ce) · `raw/root-import/modular-architecture-update-sumy.md`
- [Architettura del componente Head SEO](#seo-head-architecture-6f556db3bd) · `seo-head-architecture.md`
- [utilizzo modelli user in saluteora](#utilizzo-modelli-user-in-saluteora-09304e9dd8) · `utilizzo-modelli-user-in-saluteora.md`
- [utilizzo modelli user in saluteora](#utilizzo-modelli-user-in-saluteora-c84cf7fc41) · `utilizzo_modelli_user_in_saluteora.md`
- [x page context data rule](#x-page-context-data-rule-e71349fda2) · `x-page-context-data-rule.md`

<a id="modular-architecture-update-sumy-371c9b677d"></a>

## Rimando a modular_architecture_update_summary.md

Fonte `modular-architecture-update-sumy.md` · stato merged

# Documento unificato

Questo file era un duplicato esatto. Il contenuto canonico si trova in [modular_architecture_update_summary.md](raccolta-architettura.md#modular-architecture-update-summary-813286382d).


<a id="nestedset-migration-best-practices-fa92d045a3"></a>

## NestedSet Migration Best Practices - CMS Module

Fonte `nestedset-migration-best-practices.md`

# NestedSet Migration Best Practices - CMS Module

## Overview

Questo documento descrive le best practices per implementare migrazioni con strutture ad albero (nested sets) nel modulo CMS utilizzando il pacchetto `kalnoy/laravel-nestedset`.

## Pattern per Menu di Navigazione

```php
<?php

use Illuminate\Database\Schema\Blueprint;
use Kalnoy\Nestedset\NestedSet;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Cms\Models\Menu::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi navigazione
            $table->string('title');
            $table->string('url')->nullable();
            $table->string('icon')->nullable();
            $table->string('target')->default('_self'); // _self, _blank, _parent

            // NestedSet per gerarchia menu
            NestedSet::columns($table);

            // Campi specifici CMS
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('role')->nullable()->comment('Ruolo richiesto per visualizzare');

            $table->timestamps();
        });

        // -- UPDATE --
        $this->tableUpdate(function (Blueprint $table): void {
            if (!$this->hasColumn('parent_id')) {
                $table->unsignedBigInteger('parent_id')->nullable();
            }

            $this->updateTimestamps($table, true);
        });
    }
};
```

## Pattern per Pagine Gerarchiche

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Cms\Models\Page::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi pagina
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();

            // NestedSet per gerarchia pagine
            NestedSet::columns($table);

            // Metadati SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();

            // Campi CMS
            $table->string('template')->default('default');
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
        });
    }
};
```

## Pattern per Categorie Contenuti

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Cms\Models\Category::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi categoria
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia categorie
            NestedSet::columns($table);

            // Campi specifici CMS
            $table->string('color')->default('#6b7280');
            $table->string('icon')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);

            $table->timestamps();
        });
    }
};
```

## Pattern per Struttura Sito

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Cms\Models\SiteStructure::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi struttura
            $table->string('name');
            $table->string('type'); // page, category, link, section
            $table->string('reference_id')->nullable(); // ID del riferimento
            $table->string('reference_type')->nullable(); // Tipo del riferimento

            // NestedSet per gerarchia sito
            NestedSet::columns($table);

            // Configurazioni
            $table->json('settings')->nullable();
            $table->boolean('is_navigable')->default(true);

            $table->timestamps();
        });
    }
};
```

## Integrazione con BaseTreeModel

```php
<?php

namespace Modules\Cms\Models;

use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\NodeTrait;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;

class Menu extends BaseTreeModel
{
    use NodeTrait;

    protected $fillable = [
        'title',
        'url',
        'icon',
        'target',
        'order',
        'is_active',
        'role',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    // Scopes specifici CMS
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('title');
    }

    public function scopeByRole($query, $role = null)
    {
        if ($role) {
            return $query->where('role', $role);
        }
        return $query->whereNull('role');
    }
}
```

## Best Practices Specifiche per CMS

### 1. Nomenclatura Coerente

- `Menu`: Struttura di navigazione principale
- `Page`: Pagine gerarchiche del sito
- `Category`: Categorizzazione contenuti
- `SiteStructure`: Struttura generale del sito

### 2. Gestione URL Slug

```php
// Esempio di generazione slug gerarchico
public function getFullSlugAttribute(): string
{
    $slugs = $this->ancestors()->pluck('slug')->push($this->slug);
    return implode('/', $slugs->toArray());
}

public function getFullPathAttribute(): string
{
    return '/'.$this->full_slug;
}
```

### 3. Template System

```php
// Ereditarietà template da parent
public function getEffectiveTemplateAttribute(): string
{
    if ($this->template !== 'default') {
        return $this->template;
    }

    return $this->parent?->effective_template ?? 'default';
}
```

### 4. Indici per Performance CMS

```php
// Indici ottimizzati per query CMS
$table->index(['parent_id', 'is_active']);
$table->index(['slug', 'is_published']);
$table->index('order');
$table->index('type');
$table->index(['reference_type', 'reference_id']);
```

## Pattern per Multi-sito

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Cms\Models\SiteMenu::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Multi-sito support
            $table->string('site_id');
            $table->string('title');
            $table->string('url')->nullable();

            // NestedSet per gerarchia menu per sito
            NestedSet::columns($table);

            // Campi specifici
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Indici per multi-sito
            $table->index(['site_id', 'parent_id', 'is_active']);
        });
    }
};
```

## Riferimenti

- [Documentazione principale](/docs/migration/nestedset-best-practices.md)
- [CMS Module Architecture](/docs/architecture/cms-module.md)
- [BaseTreeModel Documentation](/docs/models/base-tree-model.md)


<a id="on-demand-pattern-1df90351a0"></a>

## On-Demand Pattern — Module **Cms**

Fonte `on-demand-pattern.md` · stato draft

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../../../docs/wiki/rules/on-demand-pattern.md)

#### Principio

Questo Module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki** — ../../docs/wiki/
- ✅ **Caricati on-demand** — via trigger map o 
- ❌ **NON pre-caricati** — mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione** — wiki = sorgente di verità unica

#### Perché On-Demand?

1. **Contesto minimo** — Carico solo le regole pertinenti al task corrente
2. **Token efficient** — Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile** — Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile** — Una sola fonte di verità (wiki)

#### Come Funziona

##### Step-by-Step

```bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

# 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
# OPPURE
qmd search "<topic>"

# 4. Applico la regola/skill/command/memory
```

##### Local vs Global

- **Locali** → Usa  (module-specific)
- **Globali** → Usa  (project-wide)

#### Struttura di Questo Modulo

```
./laravel/Modules/Cms/docs/
├── wiki/                    # Knowledge base locale
│   ├── rules/index.md      # Indice rules modulo-specifiche
│   ├── skills/index.md     # Indice skills modulo-specifiche
│   ├── commands/index.md   # Indici commands
│   └── memories/index.md   # Indice memories
└── on-demand-pattern.md     # Questo file
```

#### Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c Cms` |
| Wiki locale | `Read ./laravel/Modules/Cms/docs/wiki/index.md` |

#### Regole Critiche per Module

1. **Nessun bootstrap pesante** — Non elencare rules in AGENTS.md o CLAUDE.md
2. **Carica only what you need** — Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata** — Dopo ogni task, aggiorna ./laravel/Modules/Cms/docs/wiki/log.md
4. **Rispetta la trigger map** — Se esiste, usala; altrimenti usa qmd search

#### Eccezioni

- **Emergency fixes**: Puoi caricare regole aggiuntive se bloccante
- **Cross-module**: Quando un task tocca più moduli, carica i rispettivi local wiki

#### Riferimenti

- [Global On-Demand Pattern](../../../../../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](../index.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


<a id="page-block-data-resolution-5a027ba864"></a>

## page block data resolution

Fonte `page-block-data-resolution.md`

# Page Block Data Resolution

## Issue Description
When resolving dynamic data for blocks (e.g., retrieving events based on a query configuration in `events.json`), the data was being correctly resolved in the `BlockData` constructor but was subsequently lost during the collection creation process.

The `BlockData` class extends `Spatie\LaravelData\Data`. When `BlockData::collection($items)` is called, it triggers `Data::collect($items)`. This method re-hydrates the objects, potentially discarding changes made to properties in the constructor if they don't match the input data structure or if the input data overrides them during the re-hydration process.

Additionally, a strict return type of `DataCollection` on `HasBlocks::getBlocks` was causing runtime errors when an array was returned.

## Solution
To ensure that resolved data (like `events` list) persists and is correctly passed to the view:

1.  **Direct Object Creation**: The `HasBlocks` trait now manually creates `BlockData` instances using `new BlockData(...)`. This ensures the constructor logic, which resolves the dynamic query and merges it into the `data` property, is executed and preserved.
2.  **Bypass Collection Re-hydration**: Instead of calling `BlockData::collection($instances)`, which would re-hydrate and lose the data, `HasBlocks::getBlocks` now returns the array of `BlockData` objects directly.
3.  **Return Type Relaxation**: The return type hint of `HasBlocks::getBlocks` and `HasBlocks::getBlocksBySlug` was relaxed to allow `array` in addition to `DataCollection`.
4.  **Component Property Update**: The `$blocks` property in `Modules/Cms/app/View/Components/Page.php` was updated to accept `DataCollection|array` to match the new return type of `getBlocksBySlug`.

## Implementation Details
- **`Modules/Cms/app/Models/Traits/HasBlocks.php`**: Updated `getBlocks` and `getBlocksBySlug` to return `array`.
- **`Modules/Cms/app/Datas/BlockData.php`**: Retained logic in `__construct` to resolve `query` parameters.
- **`Modules/Cms/app/View/Components/Page.php`**: Updated `$blocks` property type hint.

## Verification
This fix ensures that when `events.json` specifies a `query`, the `GetBlockQueryAction` is executed, the results are merged into the block's data, and this data is available in the Vue/Blade component as `$block->data['events']`.


<a id="state-pattern-55f03a09d8"></a>

## state pattern

Fonte `patterns/state-pattern.md`

# Pattern State in Laravel

## Introduzione

Questa guida illustra l'implementazione del pattern State nel modulo CMS, con particolare attenzione alla gestione degli stati delle entità e alle transizioni tra stati.

## Implementazione Base

### 1. Trait per la Gestione degli Stati

```php
namespace Modules\Cms\Traits;

trait HasStates
{
    public function state()
    {
        return $this->morphOne(State::class, 'stateable');
    }

    public function transitionTo(string $state)
    {
        if (! $this->canTransitionTo($state)) {
            throw new InvalidStateTransitionException(
                "Non è possibile transitare dallo stato {$this->state->name} a {$state}"
            );
        }

        $this->state()->update(['name' => $state]);

        $this->fireStateChangedEvent($state);
    }

    protected function canTransitionTo(string $state): bool
    {
        return in_array($state, $this->allowedTransitions());
    }

    abstract protected function allowedTransitions(): array;

    protected function fireStateChangedEvent(string $newState): void
    {
        event(new StateChanged($this, $newState));
    }
}
```

### 2. Modello State

```php
namespace Modules\Cms\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $fillable = ['name'];

    public function stateable()
    {
        return $this->morphTo();
    }
}
```

### 3. Esempio di Implementazione su Post

```php
namespace Modules\Cms\Models;

use Modules\Cms\Traits\HasStates;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasStates;

    const STATE_DRAFT = 'draft';
    const STATE_REVIEW = 'review';
    const STATE_PUBLISHED = 'published';
    const STATE_ARCHIVED = 'archived';

    protected function allowedTransitions(): array
    {
        return [
            self::STATE_DRAFT => [self::STATE_REVIEW],
            self::STATE_REVIEW => [self::STATE_PUBLISHED, self::STATE_DRAFT],
            self::STATE_PUBLISHED => [self::STATE_ARCHIVED],
            self::STATE_ARCHIVED => [self::STATE_PUBLISHED],
        ];
    }
}
```

## Pattern State con Volt

### 1. Componente di Gestione Stati

```php
<?php

// Resources/views/components/volt/state-manager.blade.php
use function Livewire\Volt\{state, computed};

state(['model' => null, 'currentState' => '']);

$availableTransitions = computed(function () {
    return $this->model->allowedTransitions()[$this->model->state->name] ?? [];
});

$transition = function (string $newState) {
    try {
        $this->model->transitionTo($newState);
        $this->currentState = $newState;

        session()->flash('success', 'Stato aggiornato con successo');
    } catch (\Exception $e) {
        session()->flash('error', $e->getMessage());
    }
};
?>

<div>
    <div class="flex items-center gap-4">
        <span class="text-sm font-medium text-gray-700">
            Stato attuale: {{ $currentState }}
        </span>

        <div class="flex gap-2">
            @foreach($availableTransitions as $transition)
                <x-cms::button
                    wire:click="transition('{{ $transition }}')"
                    size="sm"
                >
                    {{ ucfirst($transition) }}
                </x-cms::button>
            @endforeach
        </div>
    </div>

    @if(session('success'))
        <div class="mt-2 text-sm text-green-600">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mt-2 text-sm text-red-600">
            {{ session('error') }}
        </div>
    @endif
</div>
```

### 2. Utilizzo nel Form di Modifica Post

```php
<?php

// Resources/views/pages/posts/edit.blade.php
use function Livewire\Volt\{state, computed};
use Modules\Cms\Models\Post;

state(['post' => fn () => Post::findOrFail($id)]);

?>

<x-layouts.cms>
    <div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <div class="flex justify-between items-start mb-6">
                <h1 class="text-2xl font-semibold">
                    Modifica Post
                </h1>

                <livewire:volt.state-manager
                    :model="$post"
                    :current-state="$post->state->name"
                />
            </div>

            <!-- Form di modifica -->
        </div>
    </div>
</x-layouts.cms>
```

## Eventi e Notifiche

### 1. Evento State Changed

```php
namespace Modules\Cms\Events;

class StateChanged
{
    public function __construct(
        public $model,
        public string $newState
    ) {}
}
```

### 2. Notifica di Cambio Stato

```php
namespace Modules\Cms\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class StateChangeNotification extends Notification
{
    public function __construct(
        private $model,
        private string $newState
    ) {}

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Cambio di Stato')
            ->line("Lo stato è cambiato in: {$this->newState}")
            ->action('Visualizza', route('cms.posts.show', $this->model));
    }
}
```

## Testing

```php
namespace Modules\Cms\Tests\Unit;

use Tests\TestCase;
use Modules\Cms\Models\Post;
use Modules\Cms\Exceptions\InvalidStateTransitionException;

class StateTest extends TestCase
{
    /** @test */
    public function it_can_transition_to_allowed_state()
    {
        $post = Post::factory()->create();
        $post->state()->create(['name' => Post::STATE_DRAFT]);

        $post->transitionTo(Post::STATE_REVIEW);

        $this->assertEquals(Post::STATE_REVIEW, $post->state->name);
    }

    /** @test */
    public function it_cannot_transition_to_invalid_state()
    {
        $this->expectException(InvalidStateTransitionException::class);

        $post = Post::factory()->create();
        $post->state()->create(['name' => Post::STATE_DRAFT]);

        $post->transitionTo(Post::STATE_PUBLISHED);
    }
}
```

## Best Practices

1. **Definizione degli Stati**
   - Utilizzare costanti per gli stati
   - Documentare chiaramente le transizioni permesse
   - Implementare validazioni per le transizioni

2. **Gestione delle Transizioni**
   - Validare sempre le transizioni prima di eseguirle
   - Emettere eventi per le transizioni di stato
   - Implementare rollback in caso di errori

3. **Testing**
   - Testare tutte le transizioni possibili
   - Verificare le transizioni non permesse
   - Testare gli eventi e le notifiche

## Risorse Utili

- [Laravel Documentation - Events](https://laravel.com/docs/events)
- [Laravel Documentation - Notifications](https://laravel.com/docs/notifications)
- [Design Patterns in PHP](https://refactoring.guru/design-patterns/state/php)


<a id="state-c3b0f832ef"></a>

## Pattern State in Laravel

Fonte `patterns/state.md` · stato draft

Questa documentazione descrive l'implementazione del pattern State in Laravel, basata sulla serie "Laravel Beyond CRUD" e adattata alle esigenze del progetto il progetto.

#### Introduzione

Il pattern State è uno dei modi migliori per aggiungere comportamenti specifici agli stati dei modelli, mantenendo il codice pulito e organizzato. È particolarmente utile quando si ha a che fare con modelli che possono trovarsi in diversi stati e devono comportarsi in modo diverso in base al loro stato corrente.

#### Implementazione Base

##### 1. Classe State Astratta

```php
<?php

namespace Domain\Invoices\States;

abstract class InvoiceState
{
    protected Invoice $invoice;

    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }

    abstract public function label(): string;

    abstract public function color(): string;

    public function canTransitionTo(InvoiceState $state): bool
    {
        return true;
    }
}
```

##### 2. Stati Concreti

```php
<?php

namespace Domain\Invoices\States;

class PendingState extends InvoiceState
{
    public function label(): string
    {
        return 'In Attesa';
    }

    public function color(): string
    {
        return 'yellow';
    }

    public function canTransitionTo(InvoiceState $state): bool
    {
        return $state instanceof PaidState ||
               $state instanceof CancelledState;
    }
}

class PaidState extends InvoiceState
{
    public function label(): string
    {
        return 'Pagata';
    }

    public function color(): string
    {
        return 'green';
    }
}
```

##### 3. Integrazione nel Modello

```php
<?php

namespace Domain\Invoices\Models;

use Domain\Invoices\States\InvoiceState;
use Domain\Invoices\States\PendingState;

class Invoice extends Model
{
    protected $casts = [
        'state' => InvoiceState::class
    ];

    public function state(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => new ($value)($this),
            set: fn (InvoiceState $state) => get_class($state)
        );
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Invoice $invoice) {
            $invoice->state = new PendingState($invoice);
        });
    }
}
```

#### Transizioni di Stato

##### 1. Classe Base per Transizioni

```php
<?php

namespace Domain\Invoices\Transitions;

abstract class InvoiceStateTransition
{
    protected Invoice $invoice;

    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }

    abstract public function handle(): Invoice;

    protected function transitionTo(InvoiceState $state): Invoice
    {
        if (! $this->invoice->state->canTransitionTo($state)) {
            throw new InvalidStateTransition($this->invoice->state, $state);
        }

        $this->invoice->state = $state;
        $this->invoice->save();

        return $this->invoice;
    }
}
```

##### 2. Transizione Specifica

```php
<?php

namespace Domain\Invoices\Transitions;

class PendingToPaidTransition extends InvoiceStateTransition
{
    public function handle(): Invoice
    {
        // Logica pre-transizione
        $this->validatePayment();

        // Esegui la transizione
        $invoice = $this->transitionTo(new PaidState($this->invoice));

        // Logica post-transizione
        event(new InvoicePaid($invoice));

        return $invoice;
    }

    private function validatePayment(): void
    {
        // Validazione del pagamento
    }
}
```

#### Utilizzo

##### 1. Transizione Base

```php
$invoice->state = new PaidState($invoice);
$invoice->save();
```

##### 2. Transizione con Classe Dedicata

```php
$transition = new PendingToPaidTransition($invoice);
$transition->handle();
```

##### 3. Query Builder Personalizzato

```php
<?php

namespace Domain\Invoices\QueryBuilders;

use Domain\Invoices\States\PaidState;
use Illuminate\Database\Eloquent\Builder;

class InvoiceQueryBuilder extends Builder
{
    public function wherePaid(): self
    {
        return $this->whereState('state', PaidState::class);
    }
}
```

#### Best Practices

1. **Separazione delle Responsabilità**
   - Ogni stato dovrebbe essere una classe separata
   - Le transizioni dovrebbero essere classi dedicate
   - Utilizzare eventi per effetti collaterali

2. **Validazione delle Transizioni**
   - Implementare `canTransitionTo()` per ogni stato
   - Validare le condizioni prima della transizione
   - Lanciare eccezioni specifiche per transizioni invalide

3. **Testing**
   - Testare ogni possibile transizione
   - Verificare gli stati invalidi
   - Testare gli eventi correlati

```php
class InvoiceStateTest extends TestCase
{
    /** @test */
    public function it_can_transition_from_pending_to_paid()
    {
        $invoice = Invoice::factory()->create([
            'state' => new PendingState($invoice)
        ]);

        $transition = new PendingToPaidTransition($invoice);
        $invoice = $transition->handle();

        $this->assertInstanceOf(PaidState::class, $invoice->state);
    }

    /** @test */
    public function it_cannot_transition_from_paid_to_pending()
    {
        $this->expectException(InvalidStateTransition::class);

        $invoice = Invoice::factory()->create([
            'state' => new PaidState($invoice)
        ]);

        $invoice->state = new PendingState($invoice);
    }
}
```

#### Vantaggi del Pattern State

1. **Manutenibilità**
   - Codice più organizzato e facile da mantenere
   - Separazione chiara delle responsabilità
   - Facile aggiunta di nuovi stati

2. **Type Safety**
   - Controllo dei tipi a livello di compilazione
   - Autocompletamento IDE
   - Refactoring più sicuro

3. **Business Logic**
   - Rappresentazione chiara del dominio
   - Regole di business esplicite
   - Facile da testare

#### Casi d'Uso in il progetto

1. **Gestione Appuntamenti**
   ```php
   // Stati possibili
   - PrenotationPendingState
   - PrenotationConfirmedState
   - PrenotationCompletedState
   - PrenotationCancelledState
   ```

2. **Gestione Pagamenti**
   ```php
   // Stati possibili
   - PaymentPendingState
   - PaymentAuthorizedState
   - PaymentCompletedState
   - PaymentFailedState
   - PaymentRefundedState
   ```

3. **Gestione Documenti**
   ```php
   // Stati possibili
   - DocumentDraftState
   - DocumentPendingApprovalState
   - DocumentApprovedState
   - DocumentRejectedState
   ```

#### Riferimenti

- [Laravel Beyond CRUD: States](https://stitcher.io/blog/laravel-beyond-crud-05-states)
- [Spatie State Package](https://github.com/spatie/laravel-model-states)
- [Laravel Documentation](https://laravel.com/docs)


<a id="queueable-actions-c2ff2aa791"></a>

## Queueable Actions — Cms Module

Fonte `queueable-actions.md`

# Queueable Actions — Cms Module Doctrine

> The full doctrine lives in `Modules/Xot/docs/queueable-actions.md`.
> This module follows the same rules.

## Rules

1. Every class under `app/Actions/` is a [Spatie Laravel Queueable Action](https://github.com/spatie/laravel-queueable-action).
2. The only public entry point is `execute()`.
3. No repository pattern — no `*Repository` classes, no repository injection.
4. No inline `new ...Action` or `new ...Repository` in constructor default parameters.
5. Retire files by renaming with `.old` suffix; do not `rm` and do not create `archive/` directories.
6. YAGNI: reuse existing code, prefer stdlib/native Laravel, keep it minimal.

## Example

```php
<?php

declare(strict_types=1);

namespace Modules\Cms\Actions;

use Spatie\QueueableAction\QueueableAction;

class DoSomethingAction
{
    use QueueableAction;

    public function execute(): void
    {
        // business logic
    }
}
```

## Calling Convention

```php
app(DoSomethingAction::class)->execute();
```

## Verification

After every change:

```bash
cd laravel
php -d memory_limit=2048M vendor/bin/phpstan analyse Modules/Cms --no-progress
vendor/bin/pint Modules/Cms/app/Actions
```


<a id="modular-architecture-update-summary-1-2a6cda0291"></a>

## modular architecture update summary 1

Fonte `raw/root-import/modular-architecture-update-summary-1.md`

Testo uguale o quasi a [🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari](../argomenti/architettura.md#modular-architecture-update-summary-a8359244d5). Originale: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/reference/raccolta-architettura-parte-a.md`.

Righe presenti solo qui:


**🚨 PROSSIMO STEP CRITICO**

title: "modular architecture update summary 1"
qmd: "modular architecture update summary 1"


<a id="modular-architecture-update-summary-2-6ac6086c94"></a>

## modular architecture update summary 2

Fonte `raw/root-import/modular-architecture-update-summary-2.md`

Testo uguale o quasi a [🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari](../argomenti/architettura.md#modular-architecture-update-summary-a8359244d5). Originale: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/reference/raccolta-architettura-parte-a.md`.

Righe presenti solo qui:


**🚨 PROSSIMO STEP CRITICO**

title: "modular architecture update summary 2"
qmd: "modular architecture update summary 2"


<a id="modular-architecture-update-summary-3-a5f906fcc0"></a>

## modular architecture update summary 3

Fonte `raw/root-import/modular-architecture-update-summary-3.md`

Testo uguale o quasi a [🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari](../argomenti/architettura.md#modular-architecture-update-summary-a8359244d5). Originale: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/reference/raccolta-architettura-parte-a.md`.

Righe presenti solo qui:


**🚨 PROSSIMO STEP CRITICO**

title: "modular architecture update summary 3"
qmd: "modular architecture update summary 3"


<a id="modular-architecture-update-summary-4-b84b3ec67c"></a>

## modular architecture update summary 4

Fonte `raw/root-import/modular-architecture-update-summary-4.md`

Testo uguale o quasi a [🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari](../argomenti/architettura.md#modular-architecture-update-summary-a8359244d5). Originale: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/reference/raccolta-architettura-parte-a.md`.

Righe presenti solo qui:


**🚨 PROSSIMO STEP CRITICO**

title: "modular architecture update summary 4"
qmd: "modular architecture update summary 4"


<a id="modular-architecture-update-summary-5-0f1d58f1f4"></a>

## modular architecture update summary 5

Fonte `raw/root-import/modular-architecture-update-summary-5.md`

Testo uguale o quasi a [🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari](../argomenti/architettura.md#modular-architecture-update-summary-a8359244d5). Originale: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/reference/raccolta-architettura-parte-a.md`.

Righe presenti solo qui:


**🚨 PROSSIMO STEP CRITICO**

title: "modular architecture update summary 5"
qmd: "modular architecture update summary 5"


<a id="modular-architecture-update-summary-81730de1f6"></a>

## modular architecture update summary

Fonte `raw/root-import/modular-architecture-update-summary.md`

Testo uguale o quasi a [🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari](../argomenti/architettura.md#modular-architecture-update-summary-a8359244d5). Originale: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/reference/raccolta-architettura-parte-a.md`.


<a id="modular-architecture-update-sumy-1-917a223ac0"></a>

## modular architecture update sumy 1

Fonte `raw/root-import/modular-architecture-update-sumy-1.md`

Testo uguale o quasi a [🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari](../argomenti/architettura.md#modular-architecture-update-summary-a8359244d5). Originale: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/reference/raccolta-architettura-parte-a.md`.

Righe presenti solo qui:


**🚨 PROSSIMO STEP CRITICO**

title: "modular architecture update sumy 1"
qmd: "modular architecture update sumy 1"


<a id="modular-architecture-update-sumy-ba0402c4ce"></a>

## modular architecture update sumy

Fonte `raw/root-import/modular-architecture-update-sumy.md`

Testo uguale o quasi a [🏗️ RIEPILOGO AGGIORNAMENTO: Regole Architetturali Modulari](../argomenti/architettura.md#modular-architecture-update-summary-a8359244d5). Originale: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/reference/raccolta-architettura-parte-a.md`.


<a id="seo-head-architecture-6f556db3bd"></a>

## Architettura del componente Head SEO

Fonte `seo-head-architecture.md` · stato approved

# Architettura del componente Head SEO

> Il head è una responsabilità di composizione del layout; i valori SEO sono
> responsabilità del modulo Seo e dei resolver CMS che li alimentano.

## Confine

Il modulo Cms espone il componente class-based e la view che produce il markup
HTML. Il modulo Seo conserva il contratto `MetatagData` e le operazioni di merge/
replace; il runtime pubblico usa oggi il DTO condiviso di Xot già consumato dal
CMS. Questa compatibilità evita di introdurre una terza sorgente SEO mentre il
contratto Seo viene progressivamente collegato. I temi che lo usano (TwentyOne, Sixteen) passano soltanto
override semantici (per esempio il titolo della pagina), non ricostruisce meta tag
in ogni layout.

## Integrazione `laravel/head`

La libreria è già installata e offre title, meta, Open Graph, canonical, robots e
Schema.org. Il componente la usa come unica sorgente di rendering tramite `@head`;
non vengono stampati a mano title, description, OG o JSON-LD concorrenti.

La politica robots e le alternate hreflang sono risolte da Action dedicate del Cms.
Le pagine non tradotte ricevono `noindex`; la homepage pubblica `Organization` e
`WebSite`, mentre le pagine interne pubblicano l'entità pagina e `BreadcrumbList`.

## Regole markup

- un charset e un viewport;
- un title e una description per documento pubblico;
- robots solo se il resolver fornisce una direttiva;
- canonical e alternate devono rispettare locale e routing Folio;
- robots deve riflettere indicizzabilità e disponibilità della traduzione;
- JSON-LD deve essere JSON valido e viene serializzato dal renderer Laravel Head;
- nessuno script o stile di un tema specifico dentro il componente: Vite si risolve da `pub_theme` (`themes/<tema>`) e gli
  script/stili propri di un tema (FOUC guard, bootstrap Alpine) entrano con `@push('head')` / `@push('styles')` dal layout.

## Adozione per tema (stato misurato 2026-11-11)

| Tema | Usa `<x-cms::head>` | Dove |
|------|---------------------|------|
| TwentyOne | sì | `resources/views/layouts/base.blade.php:3`, `resources/views/components/layouts/app.blade.php:5` |
| Sixteen | sì: `<x-cms::head>` in `components/layouts/{main,auth,guest}`, `layouts/{base,guest}`, `mobile/layout` | policy tenant in `config/{tenant}/fixcity/head.php`; vedi la [story](../../bmad/stories/head-sixteen-layout-migration.story.md) |
| Barthelemy, Meetup | no | — |

Nel repo non esiste un tema «Two»: le versioni precedenti di questo documento lo citavano per errore (testo copiato da un
altro repo). Il precedente di adozione è TwentyOne.

### Cosa il componente decide al posto del tema

Da sapere prima di adottarlo. Misurato confrontando il render del componente con la testa attuale di Sixteen (tabella completa
nella story); le decisioni D-1…D-6 su questi punti sono ancora aperte:

- il **brand** viene da `pub_theme::header.brand.name`, poi da `metatag.php` (`title`), poi da `config('app.name')`: un `title`
  segnaposto nel tenant finisce in `<title>`, `og:site_name`, `application-name` e nel JSON-LD `Organization`;
- il **titolo** è `Pagina — Brand`, con separatore fisso (`ComposeDocumentTitleAction`);
- i percorsi **`noindex`** sono costanti dentro `ResolveRobotsPolicyAction` (`HIDDEN_SEGMENTS`, `HIDDEN_SLUGS`): né quella Action né
  `ResolveHreflangAlternatesAction` leggono configurazione, e il tema non può aggiungerne;
- **canonical e hreflang** partono da `request()->path()`: la query, `?page=N` compresa, non viene conservata;
- uno `@stack` rende solo ciò che è già stato accumulato: nel layout un `@push('head')` va scritto **prima** del tag
  `<x-cms::head>`, altrimenti si perde senza errori.

## Non-obiettivi

Non si installano nuovi pacchetti Schema.org, non si modificano in massa le copie
legacy/fixture sotto `resources/views/views`, e non si sposta la logica di routing
CMS nel componente head.


<a id="utilizzo-modelli-user-in-saluteora-09304e9dd8"></a>

## utilizzo modelli user in saluteora

Fonte `utilizzo-modelli-user-in-saluteora.md`

# Utilizzo Corretto dei Modelli User in il progetto

## Introduzione

il progetto utilizza un'architettura modulare con Laravel Modules, dove ogni modulo ha la propria struttura e namespace. Questo documento descrive le best practices per l'utilizzo corretto dei modelli User all'interno dell'applicazione.

## Errori Comuni da Evitare

### Errore #1: Utilizzo di App\Models\User

Un errore comune è utilizzare il modello User predefinito di Laravel:

```php
use App\Models\User; // ERRATO
```

Questo approccio è errato perché il progetto utilizza una struttura modulare dove il modello User è definito all'interno del modulo User.

### Errore #2: Utilizzo Diretto del Modello User del Modulo

Un altro errore, seppur meno grave, è utilizzare direttamente il modello User del modulo:

```php
use Modules\User\App\Models\User; // MENO OTTIMALE
```

Questo approccio funziona ma non è ottimale perché crea un accoppiamento stretto tra i componenti e il modello User specifico.

## Approccio Corretto: Utilizzare UserContract

L'approccio corretto è utilizzare l'interfaccia UserContract:

```php
use Modules\Xot\Contracts\UserContract; // CORRETTO
```

Questo approccio offre numerosi vantaggi:

1. **Disaccoppiamento**: I componenti non dipendono dall'implementazione specifica del modello User.
2. **Flessibilità**: L'implementazione di UserContract può cambiare senza influenzare i componenti che la utilizzano.
3. **Testabilità**: È più facile creare mock per i test.
4. **Coerenza**: Garantisce che tutti i componenti utilizzino lo stesso contratto.

## Utilizzo di UserContract nei Componenti

### Esempio di Iniezione di Dipendenze

```php
use Modules\Xot\Contracts\UserContract;

class MioServizio
{
    public function __construct(
        protected UserContract $user
    ) {
    }

    public function eseguiOperazione(): void
    {
        // Utilizzo dell'interfaccia UserContract
        $this->user->assignRole('utente');
    }
}
```

### Esempio di Risoluzione dal Container

```php
use Modules\Xot\Contracts\UserContract;

$user = app(UserContract::class);
```

### Esempio di Creazione di un Nuovo Utente

```php
use Modules\Xot\Contracts\UserContract;
use Illuminate\Support\Facades\Hash;

public function register(array $data): UserContract
{
    $user = app(UserContract::class);

    $user->name = $data['name'];
    $user->email = $data['email'];
    $user->password = Hash::make($data['password']);
    $user->save();

    return $user;
}
```

## Autenticazione in il progetto

### Utilizzo di Passport invece di Sanctum

il progetto utilizza Laravel Passport per l'autenticazione API invece di Sanctum. Questo è importante da ricordare quando si implementano funzionalità di autenticazione:

```php
// ERRATO
use Laravel\Sanctum\HasApiTokens;

// CORRETTO
use Laravel\Passport\HasApiTokens;
```

Passport è preferito in il progetto perché offre:

1. Supporto completo per OAuth 2.0
2. Gestione dei client e dei token più avanzata
3. Scadenza dei token configurabile
4. Supporto per i refresh token

## Best Practices

1. **Utilizzare Sempre UserContract**: Quando possibile, utilizzare sempre l'interfaccia UserContract invece del modello concreto.

2. **Iniettare le Dipendenze**: Utilizzare l'iniezione delle dipendenze per ottenere istanze di UserContract.

3. **Rispettare la Struttura Modulare**: Ricordare che ogni modulo ha la propria struttura e namespace.

4. **Utilizzare Passport per l'Autenticazione**: Ricordare che il progetto utilizza Passport per l'autenticazione API.

5. **Verificare i Namespace**: Controllare sempre che i namespace utilizzati siano corretti e rispettino la struttura modulare di il progetto.

## Conclusione

L'utilizzo corretto dei modelli User in il progetto è fondamentale per mantenere un'architettura pulita e modulare. Seguendo le best practices descritte in questo documento, è possibile evitare errori comuni e garantire che il codice sia manutenibile e scalabile.


<a id="utilizzo-modelli-user-in-saluteora-c84cf7fc41"></a>

## utilizzo modelli user in saluteora

Fonte `utilizzo_modelli_user_in_saluteora.md` · stato stub

See canonical documentation: ../../../Themes/docs/shared-components/utilizzo-modelli-user-in-saluteora.md


<a id="x-page-context-data-rule-e71349fda2"></a>

## x page context data rule

Fonte `x-page-context-data-rule.md`

# X-Page Context Data Rule

## Regola

Il componente `Modules\Cms\View\Components\Page` non deve avere props dedicate per singole variabili di contesto route-specifiche come `container0` o `slug0`.

Il contesto runtime deve passare attraverso:

- `data`

cioe' un array estendibile che puo' contenere oggi:

- `container0`
- `slug0`

e domani anche:

- `container1`
- `slug1`
- `container2`
- `slug2`

senza cambiare la signature del componente.

## Motivazione

- evita accoppiamento del componente `x-page` a uno specifico pattern route;
- mantiene il componente riusabile per pagine a profondita variabile;
- elimina duplicazione tra props dedicate e chiavi gia' presenti in `$data`;
- rispetta DRY e KISS.

## Contratto di render

Il `render()` di `Page` deve passare alla view:

- i parametri interni (`blocks`, `side`, `slug`, `data`);
- lo spread di `...$this->data` per rendere disponibili in view le chiavi contestuali senza introdurre nuove props dedicate.

Le chiavi interne del componente devono avere precedenza sulle chiavi utente in caso di collisione.

## Esempio di collisione gestita

Se `data` contiene:

- `side`
- `slug`

queste chiavi non devono ridefinire il comportamento strutturale del componente.

Il componente puo' esporre `...$data` alla view per comodita', ma i valori canonici di:

- `blocks`
- `side`
- `slug`
- `data`

devono restare quelli costruiti internamente da `Page`.
