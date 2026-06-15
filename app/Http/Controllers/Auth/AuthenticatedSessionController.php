<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        $role = $user->getRoleNames()->first();

        $request->session()->put('user_role', $role);

        $roleRoutes = [
            'super_admin' => 'super-admin.dashboard',
            'admin' => 'admin.dashboard',
            'anggota' => 'anggota.dashboard',
            'pengurus' => 'pengurus.dashboard',
            'pengawas' => 'pengawas.dashboard',
        ];

        $route = $roleRoutes[$role] ?? 'dashboard';

        return redirect()->route($route);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
