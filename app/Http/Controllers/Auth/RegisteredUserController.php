<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $organization = Organization::create([
            'name' => 'Koperasi ' . $request->name,
            'company_name' => 'Perusahaan ' . $request->name,
            'email' => $request->email,
            'pokok_amount' => 500000,
            'wajib_amount' => 100000,
            'bunga_rate' => 10,
            'metode' => 'flat',
            'payment_method' => 'bulanan',
        ]);

        $user = User::create([
            'organization_id' => $organization->id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'member_code' => 'USR-'.strtoupper(uniqid()),
        ]);

        $permissions = [
            'manage-organization', 'manage-users', 'manage-payrolls', 'manage-settings',
            'manage-savings-transactions', 'manage-loans', 'input-installments',
            'view-monitoring', 'view-savings', 'view-loans', 'view-installments',
            'view-shu', 'manage-profile', 'view-daily-reports', 'view-monitoring-data',
            'audit-loans', 'audit-savings', 'view-members-data',
            'view-installment-recaps', 'view-shu-reports',
        ];

        $role = Role::findOrCreate('super_admin');

        foreach ($permissions as $perm) {
            Permission::findOrCreate($perm);
        }

        $role->syncPermissions($permissions);
        $user->assignRole($role);

        event(new Registered($user));

        return redirect(route('login'))->with('status', 'Registrasi super admin berhasil! Silakan login.');
    }
}
