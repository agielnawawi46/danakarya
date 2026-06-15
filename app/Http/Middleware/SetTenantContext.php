<?php

namespace App\Http\Middleware;

use App\Services\TenantService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetTenantContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        if (is_null($user->organization_id)) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Akun Anda tidak memiliki konteks organisasi yang valid. Silakan hubungi administrator.');
        }

        $organization = $user->organization;

        if (is_null($organization)) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Organisasi tidak ditemukan. Silakan hubungi administrator.');
        }

        config([
            'app.current_organization_id' => (int) $user->organization_id,
            'app.current_organization' => $organization,
        ]);

        TenantService::setCurrentOrganization($organization);

        return $next($request);
    }
}
