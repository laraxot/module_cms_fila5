<?php

declare(strict_types=1);

namespace Modules\Cms\Http\Volt;

use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;
use Modules\User\Models\User;

/**
 * @see https://github.com/thedevdojo/genesis/blob/main/stubs/class/resources/views/auth/register.blade.php
 */
#[Layout('cms::layouts.auth')]
class RegisterComponent extends Component
{
    #[Validate('required')]
    public string $name = '';

    #[Validate('required|email|unique:users')]
    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function register(): RedirectResponse
    {
        // Policy unica (PasswordData via Password::defaults()): il solo minimo di 8
        // accettava `12345678` e password compromesse.
        $this->validate([
            'name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'email', 'max:191', 'unique:users'],
            'password' => ['required', 'string', PasswordRule::defaults(), 'same:password_confirmation'],
            'password_confirmation' => ['required'],
        ]);

        /** @var User $user */
        $user = User::create([
            'email' => $this->email,
            'name' => $this->name,
            'password' => Hash::make($this->password),
        ]);

        event(new Registered($user));

        Auth::login($user, true);

        return redirect()->intended('/');
    }
}
