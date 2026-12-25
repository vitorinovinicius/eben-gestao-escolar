<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Support\CurrentTenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->active) {
            abort(403);
        }

        $membershipQuery = $user->tenants()->where('tenants.status', 'active')->wherePivot('status', 'active');
        $tenantId = $request->session()->get('active_tenant_id');

        $tenant = $tenantId
            ? (clone $membershipQuery)->whereKey($tenantId)->first()
            : (clone $membershipQuery)->first();

        if (! $tenant || (! $tenantId && (clone $membershipQuery)->count() !== 1)) {
            abort(403, 'Selecione uma escola autorizada para continuar.');
        }

        app(CurrentTenant::class)->set($tenant);

        return $next($request);
    }
}
