<?php

namespace App\Http\Controllers\Auth;

use App\Domain\Identity\Actions\AuthenticateUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request, AuthenticateUser $authenticateUser): RedirectResponse
    {
        $data = $request->validated();
        $user = $authenticateUser->execute($data['email'], $data['password'], $data['remember'] ?? false);

        $request->session()->regenerate();
        $tenants = $user->tenants()->where('tenants.status', 'active')->wherePivot('status', 'active')->get();

        if ($tenants->count() === 1) {
            $request->session()->put('active_tenant_id', $tenants->first()->id);
        }

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
