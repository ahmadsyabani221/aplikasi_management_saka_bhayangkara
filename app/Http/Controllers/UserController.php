<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Batasi hanya super_admin
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->user()->role !== 'super_admin') {
                abort(403, 'Akses ditolak');
            }
            return $next($request);
        });
    }

    // Tampilkan semua user (termasuk super_admin)
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // Form edit role (tanpa bisa edit super_admin)
    public function edit(User $user)
    {
        if ($user->role === 'super_admin') {
            return redirect()->route('users.index')->with('error', 'Tidak bisa edit super admin');
        }

        return view('users.edit', compact('user'));
    }

    // Update role user
    public function update(Request $request, User $user)
    {
        if ($user->role === 'super_admin') {
            return redirect()->route('users.index')->with('error', 'Tidak bisa ubah role super admin');
        }

        $request->validate([
            'role' => 'required|in:admin,sekretaris,bendahara,user',
        ]);

        $user->update(['role' => $request->role]);

        return redirect()->route('users.index')->with('success', 'Role pengguna diperbarui');
    }

    // Hapus user (kecuali super_admin)
    public function destroy(User $user)
    {
        if ($user->role === 'super_admin') {
            return redirect()->route('users.index')->with('error', 'Tidak bisa hapus super admin');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }
}
