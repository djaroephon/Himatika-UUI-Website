<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class SuperAdminController extends Controller
{
    // Dashboard Khusus Super Admin (Statistik Pengurus)
    public function dashboard()
    {
        $stats = [
            'total_users'  => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'kahim'        => User::where('role', 'kahim')->first(),
            'wakahim'      => User::where('role', 'wakahim')->first(),
        ];

        return Inertia::render('SuperAdmin/Dashboard', [
            'stats' => $stats,
        ]);
    }

    // List Pengurus & Pencarian
    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return Inertia::render('SuperAdmin/Users/Index', [
            'users'   => $users,
            'filters' => $request->only(['search', 'role']),
        ]);
    }

    // Tambah Pengurus Baru
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'nim'      => 'nullable|string|unique:users,nim',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role'     => 'required|in:super_admin,admin_cms,kahim,wakahim,sekretaris,bendahara,kadiv,anggota',
            'division' => 'nullable|string',
        ]);

        User::create([
            'name'      => $request->name,
            'nim'       => $request->nim,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'division'  => $request->division,
            'is_active' => true,
        ]);

        return redirect()->back()->with('message', 'Pengurus berhasil ditambahkan!');
    }

    // Update Data Pengurus / Role / Status Aktif
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'nim'       => 'nullable|string|unique:users,nim,' . $user->id,
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'role'      => 'required|in:super_admin,admin_cms,kahim,wakahim,sekretaris,bendahara,kadiv,anggota',
            'division'  => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $data = [
            'name'      => $request->name,
            'nim'       => $request->nim,
            'email'     => $request->email,
            'role'      => $request->role,
            'division'  => $request->division,
            'is_active' => $request->is_active,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->back()->with('message', 'Data pengurus berhasil diperbarui!');
    }

    // Hapus Pengurus
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Nggak bisa menghapus akun sendiri!');
        }

        $user->delete();

        return redirect()->back()->with('message', 'Pengurus berhasil dihapus!');
    }
}