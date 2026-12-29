<?php

declare(strict_types=1);

use Modules\Cms\Models\BaseModel;
use Modules\Cms\Models\BaseTreeModel;
use Modules\Cms\Tests\TestCase;
use PHPUnit\Framework\Assert;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;

// Senza questo binding le closure di `test()`/`it()` restano legate a
// PHPUnit\Framework\TestCase, cioe' a un caso di test SENZA applicazione
// Laravel: `app()`, `config()` e le facade non si risolvono. Era la causa di
// 94 fallimenti «Target class [config] does not exist» nel modulo
// (base_quaeris_fila5#228).
uses(TestCase::class);

test('BaseTreeModel is abstract and extends BaseModel', function () {
    $reflection = new ReflectionClass(BaseTreeModel::class);

    Assert::assertTrue($reflection->isAbstract());

    $parent = $reflection->getParentClass();
    Assert::assertInstanceOf(ReflectionClass::class, $parent);
    Assert::assertSame(BaseModel::class, $parent->getName());
});

test('BaseTreeModel implements HasRecursiveRelationships', function () {
    $reflection = new ReflectionClass(BaseTreeModel::class);
    $traits = $reflection->getTraitNames();

    Assert::assertTrue(in_array(HasRecursiveRelationships::class, $traits, true));
});

test('BaseTreeModel has expected fillable fields', function () {
    // Create a concrete implementation for testing
    $model = new class extends BaseTreeModel
    {
        protected $table = 'test';
    };

    $fillable = $model->getFillable();

    Assert::assertContains('title', $fillable);

    Assert::assertContains('items', $fillable);

    Assert::assertContains('parent_id', $fillable);
});

test('BaseTreeModel has expected casts', function () {
    // Create a concrete implementation for testing
    $model = new class extends BaseTreeModel
    {
        protected $table = 'test';
    };

    $casts = $model->getCasts();

    Assert::assertArrayHasKey('items', $casts);

    Assert::assertSame('array', $casts['items']);
});

test('BaseTreeModel documents its string id cast', function () {
    $model = new class extends BaseTreeModel
    {
        protected $table = 'test';
    };

    $model->setRawAttributes(['id' => 42]);

    Assert::assertSame('string', $model->getCasts()['id'] ?? null);
    Assert::assertSame('42', $model->getAttribute('id'));
    Assert::assertStringContainsString('@property string $id', (string) (new ReflectionClass(BaseTreeModel::class))->getDocComment());
});
