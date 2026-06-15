<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $users = User::with('roles')
            ->when($search, fn($q) => $q->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            }))
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        $roles = Role::all();

        $totalUsers = User::count();
        $totalAdmins = User::role('admin')->count();
        $totalPengurus = User::role('pengurus')->count();
        $totalPengawas = User::role('pengawas')->count();
        $totalAnggota = User::role('anggota')->count();

        $organization = $request->user()->organization;

        return view('super-admin.dashboard.index', compact(
            'users', 'roles', 'organization',
            'totalUsers', 'totalAdmins', 'totalPengurus', 'totalPengawas', 'totalAnggota',
            'search'
        ));
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:admin,pengurus,pengawas'],
        ]);

        $user = User::create([
            'organization_id' => $request->user()->organization_id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'member_code' => 'USR-' . strtoupper(uniqid()),
            'status' => 'active',
        ]);

        $role = Role::findOrCreate($request->role);
        $user->assignRole($role);

        $msg = match ($request->role) {
            'admin' => 'Admin berhasil ditambahkan.',
            'pengurus' => 'Pengurus berhasil ditambahkan.',
            'pengawas' => 'Pengawas berhasil ditambahkan.',
            default => 'Pengguna berhasil ditambahkan.',
        };

        return redirect()->route('super-admin.dashboard')->with('status', $msg);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if ($user->hasRole('super_admin') && $request->user()->id !== $user->id) {
            return back()->with('error', 'Tidak dapat mengubah super admin lain.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class . ',email,' . $user->id],
            'role' => ['required', 'string', 'exists:roles,name'],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if (!$user->hasRole('super_admin')) {
            $user->syncRoles([$request->role]);
        }

        return redirect()->route('super-admin.dashboard')->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->hasRole('super_admin')) {
            return back()->with('error', 'Tidak dapat menghapus super admin.');
        }

        $user->delete();

        return redirect()->route('super-admin.dashboard')->with('status', 'Pengguna berhasil dihapus.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $organization = auth()->user()->organization;

        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'website' => 'nullable|string|max:255',
            'logo' => 'nullable|string|max:255',
        ]);

        $organization->update($request->only([
            'name', 'company_name', 'email', 'phone', 'address', 'website', 'logo',
        ]));

        return redirect()->route('super-admin.dashboard')->with('status', 'Pengaturan perusahaan berhasil diperbarui.');
    }
}
