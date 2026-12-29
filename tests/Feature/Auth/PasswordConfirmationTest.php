<?php

declare(strict_types=1);

namespace Modules\Cms\Tests\Feature\Auth;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;
use Livewire\Livewire;
use Livewire\Volt\FragmentAlias;
use Modules\Cms\Tests\TestCase;

use function Pest\Laravel\actingAs;

uses(TestCase::class);

/** Il frammento Volt della pagina servita: quella del tema se la sostituisce, altrimenti quella del modulo User. */
function cmsConfirmPasswordFragment(): string
{
    $page = 'pages.auth.password.confirm';
    $view = View::exists('pub_theme::'.$page) ? 'pub_theme::'.$page : 'user::'.$page;

    return FragmentAlias::encode('user.auth.password.confirm', View::getFinder()->find($view));
}

test('confirm password screen can be rendered', function () {
    $user = cmsCreateTestUser(['password' => Hash::make('password')]);

    actingAs($user);
    $response = $this->get(route('password.confirm'));

    $response->assertStatus(200);
});

test('password can be confirmed', function () {
    $user = cmsCreateTestUser(['password' => Hash::make('password')]);

    actingAs($user);

    $response = Livewire::test(cmsConfirmPasswordFragment())->set('password', 'password')->call('confirm');

    $response->assertHasNoErrors();
    $response->assertRedirect(url(app()->getLocale()));
});

test('password is not confirmed with invalid password', function () {
    $user = cmsCreateTestUser(['password' => Hash::make('password')]);

    actingAs($user);

    $response = Livewire::test(cmsConfirmPasswordFragment())->set('password', 'wrong-password')->call('confirm');

    $response->assertHasErrors(['password']);
});
