<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Organization;
use App\Models\Saving;
use App\Models\SavingsTransaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        $users = User::with('roles')
            ->whereHas('roles', fn($q) => $q->where('name', 'anggota'))
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->through(fn($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'status' => $user->status === 'active' ? 'aktif' : 'nonaktif',
                'member_code' => $user->member_code,
            ]);

        return view('admin.pengguna.index', compact('users'));
    }

    public function getData()
    {
        $users = User::with('roles')
            ->whereHas('roles', fn($q) => $q->where('name', 'anggota'))
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->through(fn($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'status' => $user->status === 'active' ? 'aktif' : 'nonaktif',
                'member_code' => $user->member_code,
            ]);

        return response()->json(compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'organization_id' => $request->user()->organization_id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'member_code' => 'AGT-' . str_pad((string) (User::max('id') + 1), 4, '0', STR_PAD_LEFT),
            'status' => 'active',
            'join_date' => now(),
        ]);

        $user->assignRole('anggota');

        $org = $request->user()->organization;
        $pokokAmount = $org?->pokok_amount ?? 500000;

        $saving = Saving::create([
            'organization_id' => $request->user()->organization_id,
            'user_id' => $user->id,
            'type' => 'pokok',
            'balance' => $pokokAmount,
        ]);

        SavingsTransaction::create([
            'organization_id' => $request->user()->organization_id,
            'saving_id' => $saving->id,
            'user_id' => $user->id,
            'type' => 'setor',
            'amount' => $pokokAmount,
            'description' => 'Setoran awal simpanan pokok',
            'transaction_date' => now(),
            'status' => 'approved',
            'payment_method' => 'otomatis',
            'verified_at' => now(),
        ]);

        ActivityLog::create([
            'organization_id' => $request->user()->organization_id,
            'user_id' => $request->user()->id,
            'action' => 'create_user',
            'description' => 'Membuat akun anggota: ' . $request->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.pengguna')
            ->with('success', 'Akun anggota berhasil dibuat!');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class . ',email,' . $user->id],
            'password' => ['nullable', Rules\Password::defaults()],
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $user->syncRoles(['anggota']);

        ActivityLog::create([
            'organization_id' => $request->user()->organization_id,
            'user_id' => $request->user()->id,
            'action' => 'update_user',
            'description' => 'Memperbarui akun: ' . $user->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.pengguna')
            ->with('success', 'Akun berhasil diperbarui!');
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        $user->update([
            'status' => $user->status === 'active' ? 'inactive' : 'active',
        ]);

        ActivityLog::create([
            'organization_id' => request()->user()->organization_id,
            'user_id' => request()->user()->id,
            'action' => 'toggle_user_status',
            'description' => 'Mengubah status akun: ' . $user->email . ' menjadi ' . $user->status,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('admin.pengguna')
            ->with('success', 'Status pengguna berhasil diubah!');
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        ActivityLog::create([
            'organization_id' => request()->user()->organization_id,
            'user_id' => request()->user()->id,
            'action' => 'delete_user',
            'description' => 'Menghapus akun: ' . $user->email,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('admin.pengguna')
            ->with('success', 'Akun berhasil dihapus!');
    }
}
