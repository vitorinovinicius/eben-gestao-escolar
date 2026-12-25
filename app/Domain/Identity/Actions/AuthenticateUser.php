<?php

namespace App\Domain\Identity\Actions;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticateUser
{
    public function execute(string $email, string $password, bool $remember = false): User
    {
        if (! Auth::attempt(['email' => $email, 'password' => $password, 'active' => true], $remember)) {
            throw ValidationException::withMessages([
                'email' => 'As credenciais são inválidas ou a conta está inativa.',
            ]);
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->tenants()->where('tenants.status', 'active')->wherePivot('status', 'active')->exists()) {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'Esta conta não possui vínculo ativo com uma escola.',
            ]);
        }

        return $user;
    }
}
