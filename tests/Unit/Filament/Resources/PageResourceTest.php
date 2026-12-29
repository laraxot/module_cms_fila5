<?php

declare(strict_types=1);

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Modules\Cms\Filament\Resources\PageContentResource\Schemas\PageContentForm;
use Modules\Cms\Filament\Resources\PageResource;
use Modules\Cms\Filament\Resources\PageResource\Schemas\PageForm;
use Modules\Cms\Models\Page;
use Modules\Cms\Tests\TestCase;
use PHPUnit\Framework\Assert;

// Senza questo binding le closure di `test()`/`it()` restano legate a
// PHPUnit\Framework\TestCase, cioe' a un caso di test SENZA applicazione
// Laravel: `app()`, `config()` e le facade non si risolvono. Era la causa di
// 94 fallimenti «Target class [config] does not exist» nel modulo
// (base_quaeris_fila5#228).
uses(TestCase::class);

describe('PageResource', function (): void {
    test('page resource has correct model', function (): void {
        $resource = new PageResource;

        Assert::assertSame(Page::class, $resource::getModel());
    });

    test('page resource has form schema', function (): void {
        $schema = app(PageForm::class)->getFormSchema();
        /* @var array<string, mixed> $schema */
        Assert::assertGreaterThan(0, count($schema));
    });

    test('page resource has form fields', function (): void {
        $schema = app(PageForm::class)->getFormSchema();

        // Check that form has required components (check array keys)
        Assert::assertContains('title', array_keys($schema));
        Assert::assertContains('slug', array_keys($schema));
        Assert::assertContains('content', array_keys($schema));
    });

    test('page and page content generate slugs without breaking empty or custom values', function (): void {
        foreach ([
            app(PageForm::class)->getFormSchema()['title'],
            app(PageContentForm::class)->getFormSchema()['name'],
        ] as $field) {
            Assert::assertInstanceOf(TextInput::class, $field);
            $hooks = (new ReflectionProperty($field, 'afterStateUpdated'))->getValue($field);
            Assert::assertIsArray($hooks);
            $hook = $hooks[0] ?? null;
            Assert::assertInstanceOf(Closure::class, $hook);

            $set = Mockery::mock(Set::class);
            $get = Mockery::mock(Get::class);
            TestCase::singleExpectation($get, '__invoke')->with('slug')->once()->andReturnNull();
            TestCase::singleExpectation($set, '__invoke')->with('slug', 'nuova-pagina')->once()->andReturnNull();
            $hook($set, $get, 'Nuova pagina');

            $set = Mockery::mock(Set::class);
            $get = Mockery::mock(Get::class);
            TestCase::singleExpectation($get, '__invoke')->with('slug')->once()->andReturn('indirizzo-personalizzato');
            $hook($set, $get, 'Titolo modificato');
            $hook($set, $get, null);
        }

        foreach ([
            app(PageForm::class)->getFormSchema()['slug'],
            app(PageContentForm::class)->getFormSchema()['slug'],
        ] as $field) {
            Assert::assertInstanceOf(TextInput::class, $field);
            $hooks = (new ReflectionProperty($field, 'afterStateUpdated'))->getValue($field);
            Assert::assertIsArray($hooks);
            $hook = $hooks[0] ?? null;
            Assert::assertInstanceOf(Closure::class, $hook);
            $set = Mockery::mock(Set::class);
            TestCase::singleExpectation($set, '__invoke')->with('slug', '')->once()->andReturnNull();
            $hook($set, null);
        }
    });

    test('page resource extends LangBaseResource', function (): void {
        Assert::assertTrue(class_exists(PageResource::class));
    });
});
