---
title: "Cms · Filament"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, cms, filament]
qmd: "Cms Filament"
---

# Cms · Filament

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Scopo](#filament-blueprint-82c6c23695) · `bmad/filament-blueprint.md` · stato active
- [Filament Blade Components Usage (CMS)](#filament-blade-components-1-26f23d4e4d) · `filament-blade-components_1.md`
  - variante [`filament-blade-components-1.md`](#filament-blade-components-1-d94643f517)
- [Utilizzo dei Componenti Filament in il progetto](#filament-components-1-57d3d388fe) · `filament-components_1.md`
  - variante [`filament-components-1.md`](#filament-components-1-9b31058a5a)
- [Cms Module Filament Resource Guidelines](#filament-resource-guidelines-2983a7c21d) · `filament_resource_guidelines.md`
- [Compatibilità Filament 4.x - Modulo Cms](#filament-4x-compatibility-a63d2a6221) · `wiki/_archive/filament-4x-compatibility.md` · archivio
- [Compatibilità Filament 4.x - Modulo Cms](#filament-4x-compatibility-d8015155ca) · `wiki/legacy/filament-4x-compatibility.md` · archivio

<a id="filament-blueprint-82c6c23695"></a>

## Scopo

Fonte `bmad/filament-blueprint.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Filament Blueprint — Cms"
type: filament-blueprint
status: active
module: Cms
created: 2026-10-16
updated: 2026-10-20
tags: [bmad, filament, blueprint, cms]
qmd: "filament blueprint cms xotbase resource widget"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
~~~

</details>

Contratto Filament del modulo **Cms**: chrome BO e/o widget FO senza violare
i confini di dominio.

#### Regole non negoziabili

1. Estendere solo `XotBaseResource` / `XotBaseWidget` / basi Xot — mai classi Filament dirette.
2. Nessun `->label()` hardcoded: chiavi in `lang/<locale>/` del modulo.
3. Business logic nelle Actions del modulo, non nei form hooks grassi.
4. FO: widget montati esplicitamente; non abusare `discoverWidgets` per chrome.
5. Liste FO via Folio shell del tema + JSON del tenant. La cartella è il contenitore,
   lo slug nel file è l'ultimo pezzo (`pages/services/index.json` → `services.index`,
   `pages/services/view.json` → `services.view`, `pages/area-personale/pratiche.json` →
   `area-personale.pratiche`). `PageResource` edita quei JSON; il tema non reinventa
   match/`@include` nativi.
   Canon: [json-content-slug-uniqueness.md](../reference/raccolta-funzionalita-parte-a.md#json-content-slug-uniqueness-c88e23f91a),
   tema [container0-index-shell-contract.md](../../../../../Themes/Sixteen/docs/bmad/container0-index-shell-contract.md).

#### Resource / widget

- `PageResource`
- `SectionResource`
- `MenuResource`

#### Form / Table / Infolist

Preferire triad schema dedicati (`*Form`, `*Table`, `*Infolist`) quando la Resource
cresce oltre pochi campi. Enum tipizzati al posto di option array.

#### Policy e tenant

Ogni query Filament rispetta tenant + policy del modello owner. Nessun elenco
cross-tenant per comodita admin.

#### PHPStan

Test business e Resource CMS: helper su `TestCase` static, no mix Pest chain che crasha `pest-plugin-phpstan`. Gate unico: `cd laravel && ./vendor/bin/phpstan analyse Modules` a **zero** (`laravel/phpstan.neon` solo; agenti mai ignore/baseline).

Prima del fix: scopo pagina/Resource in questo blueprint → chiamanti → causa tipizzata; **non zittire** l'errore.

Track: [phpstan-modules-zero-standing-order](../../../../Xot/docs/wiki/reference/raccolta-verifiche.md#phpstan-modules-zero-standing-order-470eb105ab), [00-start.md](../../../../../../bashscripts/docs/prompts/00-start.md#ordine-permanente-dellutente), [11-phpstan.md](../../../../../../bashscripts/docs/prompts/11-phpstan.md). Resource: solo [XotBaseResource](../../../../Xot/app/Filament/Resources/XotBaseResource.php) — ratchet [NeverExtendFilamentDirectlyTest.php](../../../../Xot/tests/Unit/Filament/NeverExtendFilamentDirectlyTest.php).

#### Related

- Planning: [bmad-planning.md](../reference/raccolta-storie-e-requisiti.md#bmad-planning-225477bf64)
- Brainstorming: [bmad-brainstorming.md](../reference/raccolta-storie-e-requisiti.md#bmad-brainstorming-e796c49dcf)


<a id="filament-blade-components-1-26f23d4e4d"></a>

## Filament Blade Components Usage (CMS)

Fonte `filament-blade-components_1.md`

#### Collegamenti
- [Documentazione Root](../../../../../../docs/collegamenti-documentazione.md) - Indice centrale dei collegamenti
- [Documentazione in Themes/One](../../../../../../Themes/One/docs/filament-blade-components.md) - Contesto del tema principale

Per le best practice di **Filament** (https://filamentphp.com/docs/3.x/support/blade-components/overview), utilizziamo sempre i componenti Blade di Filament per elementi interattivi e di navigazione.

#### Perché usare `<x-filament::button>`
- **Stile e coerenza**: rispetta il tema e le varianti predefinite.
- **Accessibilità e funzionalità**: supporto integrato per attributi come `size`, `color`, `tag`, e altri.
- **Manutenzione semplificata**: meno markup custom, un’unica API per pulsanti e link.

##### Esempio consigliato
```blade
<x-filament::button 
    size="sm" 
    href="{{ route('register.type', ['type' => $type]) }}" 
    tag="a"
>
    {{ ucfirst($type) }}
</x-filament::button>
```

##### Cosa evitare
```blade
<a href="{{ route('register.type', ['type' => $type]) }}">
    <x-ui.button class="w-full">{{ ucfirst($type) }}</x-ui.button>
</a>
```

#### Collegamenti tra versioni di filament-blade-components.md
* [filament-blade-components.md](../reference/raccolta-interfaccia.md#filament-blade-components-09188d181f)
* [filament-blade-components.md](../reference/raccolta-interfaccia.md#filament-blade-components-09188d181f)

<a id="filament-blade-components-1-d94643f517"></a>

Variante `filament-blade-components-1.md` di `filament-blade-components_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament blade components 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament blade components 1"
issues: []
discussions: []
~~~

</details>


<a id="filament-components-1-57d3d388fe"></a>

## Utilizzo dei Componenti Filament in il progetto

Fonte `filament-components_1.md`

> **Collegamenti correlati**
> - [FILAMENT_COMPONENTS.md tema One](../../../../../../Themes/One/docs/FILAMENT_COMPONENTS.md)

### Utilizzo dei Componenti Filament 

#### Regola Fondamentale

In il progetto, **privilegiare sempre i componenti Blade nativi di Filament** rispetto a componenti UI personalizzati.

> ⚠️ **Collegamenti alla documentazione correlata**:
> - [Indice generale dei collegamenti](../../../../../../docs/collegamenti-documentazione.md)
> - [Documentazione principale](../../../../../../docs/agenti-e-operazioni/rules/filament-components.md)
> - [Documentazione nel tema](../../../../../../Themes/One/docs/FILAMENT_COMPONENTS.md)

#### Motivazione

1. **Coerenza UI/UX**: I componenti Filament garantiscono uniformità visiva tra l'area pubblica e l'area amministrativa
2. **Manutenibilità**: Gli aggiornamenti di Filament si propagano automaticamente a tutti i componenti
3. **Accessibilità**: I componenti Filament sono progettati con standard di accessibilità elevati
4. **Dark Mode**: Supporto nativo per tema chiaro/scuro
5. **Documentazione**: Ampia documentazione ufficiale e community attiva
6. **Sviluppo più rapido**: Meno codice da scrivere e mantenere

#### Esempi Corretti e Incorretti

##### ❌ Non Utilizzare Componenti UI Personalizzati

```blade
<!-- Approccio SCORRETTO -->
<a href="{{ route('register.type', ['type'=>$type]) }}">
    <x-ui.button class="w-full">{{ ucfirst($type) }}</x-ui.button>
</a>
```

##### ✅ Utilizzare Componenti Filament

```blade
<!-- Approccio CORRETTO -->
<x-filament::button size="sm" href="{{ route('register.type', ['type'=>$type]) }}" tag="a">
    {{ ucfirst($type) }}
</x-filament::button>
```

#### Componenti Filament Disponibili

Filament offre una vasta gamma di componenti Blade riutilizzabili. Di seguito i principali:

##### 1. Button

```blade
<x-filament::button>
    Pulsante Base
</x-filament::button>

<x-filament::button 
    color="success"           {{-- primary, secondary, success, warning, danger --}}
    size="md"                {{-- xs, sm, md, lg, xl --}}
    icon="heroicon-o-plus"   {{-- qualsiasi icona Heroicon --}}
    icon-position="before"   {{-- before, after --}}
    href="/path"             {{-- trasforma il bottone in un link --}}
    tag="a"                  {{-- necessario per i link --}}
    outlined                 {{-- stile outline --}}
>
    Pulsante Avanzato
</x-filament::button>
```

##### 2. Badge

```blade
<x-filament::badge>
    Base
</x-filament::badge>

<x-filament::badge 
    color="success"         {{-- primary, secondary, success, warning, danger --}}
    size="md"              {{-- xs, sm, md, lg --}}
    icon="heroicon-o-check" {{-- qualsiasi icona Heroicon --}}
>
    Completato
</x-filament::badge>
```

##### 3. Card

```blade
<x-filament::card>
    <x-slot name="header">
        Intestazione Card
    </x-slot>

    Contenuto Card

    <x-slot name="footer">
        Footer Card
    </x-slot>
</x-filament::card>
```

##### 4. Form Components

```blade
<x-filament::input.wrapper>
    <x-filament::input 
        type="text" 
        wire:model="name" 
        placeholder="Nome" 
    />
</x-filament::input.wrapper>

<x-filament::input.wrapper>
    <x-filament::input.select wire:model="country">
        <option value="IT">Italia</option>
        <option value="US">Stati Uniti</option>
    </x-filament::input.select>
</x-filament::input.wrapper>
```

#### Best Practices

1. **Mai Sovrascrivere gli Stili Base**: Estendere i componenti Filament aggiungendo classi CSS, non sovrascrivendo quelle esistenti
2. **Utilizzare Props Documentate**: Consultare la [documentazione ufficiale](https://filamentphp.com/docs/3.x/support/blade-components/overview) per le props disponibili
3. **Dark Mode**: Utilizzare le funzionalità native di dark mode invece di implementazioni personalizzate
4. **Estensibilità**: Sfruttare gli slot per personalizzare sezioni specifiche dei componenti

#### Riferimenti

- [Documentazione ufficiale Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)
- [Demo dei componenti](https://demo.filamentphp.com/)

#### Collegamenti Bidirezionali
- [README](../../README.md) - Documentazione principale del modulo
- [Integrazione Filament](../reference/raccolta-interfaccia-parte-a.md#filament-integration-565a2b0d77) - Integrazione con Filament
- [Form Filament](../reference/raccolta-interfaccia-parte-a.md#filament-forms-ba84d9ab89) - Sistema di form Filament
- [Widget](../reference/raccolta-interfaccia-parte-a.md#filament-widgets-in-blade-a5311f3e6e) - Utilizzo dei widget in Blade
- [Personalizzazioni](../../filament-personalizzazioni-avanzate.md) - Personalizzazioni avanzate
- [Resources](../reference/raccolta-interfaccia-parte-a.md#filament-resources-6175c283df) - Gestione delle resources
- [Blade Components](../reference/raccolta-interfaccia.md#filament-blade-components-09188d181f) - Componenti Blade personalizzati

#### Vedi Anche
- [Modulo UI](../../../../UI/docs/README.md) - Componenti UI riutilizzabili
- [Modulo Xot](../../../../Xot/docs/README.md) - Classi base Filament personalizzate
- [Modulo Theme](../../../Theme/docs/README.md) - Personalizzazione temi Filament
- [Convenzioni Namespace](../../convenzioni-namespace-filament.md) - Convenzioni di namespace
- [Documentazione Filament](https://filamentphp.com/docs) - Documentazione ufficiale
#### Collegamenti tra versioni di filament-components.md
* [filament-components.md](../../laravel/Modules/User/docs/best-practices/filament-components.md)
* [filament-components.md](../../laravel/Modules/Cms/docs/best-practices/filament-components.md)
* [filament-components.md](../../laravel/Modules/Cms/docs/filament-components.md)
* [filament-components.md](../../laravel/docs/rules/filament-components.md)

<a id="filament-components-1-9b31058a5a"></a>

Variante `filament-components-1.md` di `filament-components_1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament components 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "filament components 1"
issues: []
discussions: []
~~~

</details>


<a id="filament-resource-guidelines-2983a7c21d"></a>

## Cms Module Filament Resource Guidelines

Fonte `filament_resource_guidelines.md`

#### Extension Patterns

All Filament resources in the Cms module follow proper Laraxot extension patterns with multilingual support.

##### ✅ Correct Patterns

###### For Multilingual Resources (extend LangBaseResource):

```php
use Modules\Cms\Models\Page;
use Modules\Lang\Filament\Resources\LangBaseResource;

class PageResource extends LangBaseResource
{
    protected static ?string $model = Page::class;

    public static function getFormSchema(): array
    {
        return [
            // Form schema components with multilingual support
        ];
    }
}
```

###### For Non-Multilingual Resources (extend XotBaseResource):

```php
use Modules\Cms\Models\Menu;
use Modules\Xot\Filament\Resources\XotBaseResource;

class MenuResource extends XotBaseResource
{
    protected static ?string $model = Menu::class;

    public static function getFormSchema(): array
    {
        return [
            // Form schema components
        ];
    }
}
```

##### Current Resource Status

###### ✅ PageResource - CORRECT
- Extends LangBaseResource (for multilingual support) ✓
- Only implements getFormSchema() ✓
- No unnecessary method overrides ✓

###### ✅ PageContentResource - CORRECT  
- Extends LangBaseResource (for multilingual support) ✓
- Only implements getFormSchema() ✓
- No unnecessary method overrides ✓

###### ✅ SectionResource - CORRECT
- Extends LangBaseResource (for multilingual support) ✓
- Only implements getFormSchema() ✓
- No unnecessary method overrides ✓

###### ✅ MenuResource - CORRECT
- Extends XotBaseResource (non-multilingual) ✓
- Only implements getFormSchema() ✓
- No unnecessary method overrides ✓

##### LangBaseResource Benefits

The `LangBaseResource` extends `XotBaseResource` and provides:

1. **Automatic Multilingual Support**:
   - Translatable form fields
   - Language switching UI
   - Translation management

2. **Standard Locale Configuration**:
   ```php
   public static function getTranslatableLocales(): array
   {
       return ['it', 'en'];
   }
   ```

3. **All XotBaseResource Features**:
   - Auto-generated pages
   - Relation manager discovery
   - Standard form/table handling
   - Navigation automation

##### ❌ Forbidden Patterns

**DO NOT implement these methods if they return standard/default values:**

```php
// ❌ WRONG - Don't implement standard methods
public static function getPages(): array { ... }
public static function getRelations(): array { ... }
public static function form(Form $form): Form { ... }
public static function table(Table $table): Table { ... }
```

##### Best Practices for Cms Resources

1. **Use LangBaseResource for translatable content**:
   - Pages, PageContent, Sections should extend LangBaseResource
   - Menus (non-translatable) can extend XotBaseResource directly

2. **Implement only getFormSchema()**:
   - The base classes handle everything else automatically
   - Keep resource classes focused and minimal

3. **Use multilingual form components**:
   ```php
   Forms\Components\TextInput::make('title')
       ->translateLabel()  // For multilingual labels
       ->required(),
   ```

4. **Leverage auto-discovery**:
   - Pages are auto-generated based on naming conventions
   - Relation managers are discovered from RelationManagers directory
   - Navigation is configured automatically

##### Testing Requirements

All Cms resources must be tested to ensure:
1. Correct base class extension (LangBaseResource/XotBaseResource)
2. No unnecessary method implementations
3. Proper multilingual support where required
4. Form schema validation
5. Auto-generated functionality works correctly

##### Related Documentation

- [XotBaseResource Documentation](../../../../xot/docs/filament/resources/xot-base-resource.md)
- [LangBaseResource Documentation](../../../../lang/docs/filament/lang-base-resource.md)
- [Multilingual Best Practices](../../../../lang/docs/translation-best-practices.md)
- [Filament Resource Guidelines](../../../../xot/docs/filament-resource-rules.md)


<a id="filament-4x-compatibility-a63d2a6221"></a>

## Compatibilità Filament 4.x - Modulo Cms

Fonte `wiki/_archive/filament-4x-compatibility.md` · archivio

Testo uguale o quasi a [filament 4x compatibility](../reference/raccolta-interfaccia-parte-a.md#filament-4x-compatibility-38a0b13578). Originale: `git cat-file -p 2115ed53113fbb1ad7dbffc56ba10cd3311e47eb`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/argomenti/filament.md`.


<a id="filament-4x-compatibility-d8015155ca"></a>

## Compatibilità Filament 4.x - Modulo Cms

Fonte `wiki/legacy/filament-4x-compatibility.md` · archivio

Testo uguale o quasi a [filament 4x compatibility](../reference/raccolta-interfaccia-parte-a.md#filament-4x-compatibility-38a0b13578). Originale: `git cat-file -p c909945e3a1631624aad8ee36662350ed7e2000d`. Pagina prima della riduzione: `git show f6c6bfbc93:laravel/Modules/Cms/docs/wiki/argomenti/filament.md`.
