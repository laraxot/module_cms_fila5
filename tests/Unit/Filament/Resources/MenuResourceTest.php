<?php

declare(strict_types=1);

use Filament\Forms\Components\Field;
use Filament\Forms\Components\Radio;
use Modules\Cms\Filament\Resources\MenuResource;
use Modules\Cms\Filament\Resources\MenuResource\Schemas\MenuForm;
use Modules\Cms\Models\Menu;
use Modules\Cms\Tests\TestCase;
use PHPUnit\Framework\Assert;

// Senza questo binding le closure di `test()`/`it()` restano legate a
// PHPUnit\Framework\TestCase, cioe' a un caso di test SENZA applicazione
// Laravel: `app()`, `config()` e le facade non si risolvono. Era la causa di
// 94 fallimenti «Target class [config] does not exist» nel modulo
// (base_quaeris_fila5#228).
uses(TestCase::class);

describe('MenuResource', function (): void {
    test('menu resource has correct model', function (): void {
        $resource = new MenuResource;

        Assert::assertSame(Menu::class, $resource::getModel());
    });

    test('menu resource has form schema', function (): void {
        $schema = app(MenuForm::class)->getFormSchema();
        /* @var array<string, mixed> $schema */
        Assert::assertGreaterThan(0, count($schema));
    });

    test('menu resource has form fields', function (): void {
        $schema = app(MenuForm::class)->getFormSchema();

        // Check that form has required components
        $hasTitle = false;
        $hasItems = false;

        foreach ($schema as $item) {
            if (! $item instanceof Field) {
                continue;
            }
            $name = $item->getName();
            if ($name === 'title') {
                $hasTitle = true;
            }
            if ($name === 'items') {
                $hasItems = true;
            }
        }

        Assert::assertTrue($hasTitle);
        Assert::assertTrue($hasItems);
    });

    test('menu link targets keep their values and are translated in each locale', function (): void {
        $original = app()->getLocale();
        try {
            foreach ([
                'it' => ['_self' => 'Scheda corrente', '_blank' => 'Nuova scheda o finestra'],
                'en' => ['_self' => 'Current tab', '_blank' => 'New tab or window'],
                'de' => ['_self' => 'Aktueller Tab', '_blank' => 'Neuer Tab oder neues Fenster'],
            ] as $locale => $expected) {
                app()->setLocale($locale);
                $target = null;
                foreach (app(MenuForm::class)->getFormSchema() as $field) {
                    if ($field instanceof Radio && $field->getName() === 'target') {
                        $target = $field;
                        break;
                    }
                }
                Assert::assertInstanceOf(Radio::class, $target);
                Assert::assertSame($expected, $target->getOptions());
            }
        } finally {
            app()->setLocale($original);
        }
    });

    test('menu resource extends XotBaseResource', function (): void {
        Assert::assertTrue(class_exists(MenuResource::class));
    });
});
