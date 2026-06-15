<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleRedirect
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        $prefix = request()->segment(1);

        $rolePrefixMap = [
            'super-admin' => 'super_admin',
            'admin' => 'admin',
            'anggota' => 'anggota',
            'pengurus' => 'pengurus',
            'pengawas' => 'pengawas',
        ];

        $expectedRole = $rolePrefixMap[$prefix] ?? null;

        if ($expectedRole) {
            $userRole = session('user_role', fn() => $user->getRoleNames()->first());

            if ($userRole !== $expectedRole) {
                return $this->redirectToRoleDashboard($userRole);
            }
        }

        return $next($request);
    }

    private function redirectToRoleDashboard(?string $role): RedirectResponse
    {
        $roleRoutes = [
            'super_admin' => '/super-admin/dashboard',
            'admin' => '/admin/dashboard',
            'anggota' => '/anggota/dashboard',
            'pengurus' => '/pengurus/dashboard',
            'pengawas' => '/pengawas/dashboard',
        ];

        $path = $roleRoutes[$role] ?? '/dashboard';

        return redirect($path);
    }
}
