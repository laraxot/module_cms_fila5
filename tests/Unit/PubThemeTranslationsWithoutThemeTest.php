<?php

declare(strict_types=1);

namespace Modules\Cms\Tests\Unit;

use Modules\Cms\Tests\TestCase;
use Modules\Xot\Datas\XotData;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Le pagine Folio del tema pubblico sono montate anche dove il dominio non registra il
 * tema: senza le sue traduzioni il login mostrava «pub_theme::auth.actions.login.label»
 * (#1315, story 6215).
 */
it('traduce le chiavi pub_theme anche quando il tema pubblico non e\' registrato', function (): void {
    Assert::assertFalse(XotData::make()->register_pub_theme, 'Il dominio dei test deve essere senza tema pubblico registrato');

    $label = __('pub_theme::auth.actions.login.label');

    Assert::assertIsString($label);
    Assert::assertStringNotContainsString('pub_theme::', $label);
    Assert::assertNotSame('', $label);
});
