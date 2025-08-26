<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role === 'user') {
            return redirect()->route('profile.anggota');
        }

        $keyword = $request->input('keyword');

        $anggotas = Anggota::whereHas('user', function ($query) {
                $query->where('role', '!=', 'super_admin');
            })
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('nama', 'like', "%{$keyword}%");
            })
            ->get();

        return view('anggota.index', compact('anggotas', 'keyword'));
    }

    public function create()
    {
        if (Auth::user()->role === 'user') {
            return redirect()->route('anggota.index')->with('error', 'Anda tidak diizinkan menambah anggota.');
        }

        return view('anggota.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role === 'user') {
            return redirect()->route('anggota.index')->with('error', 'Anda tidak diizinkan menambah anggota.');
        }

        $request->validate([
            'nama' => 'required',
            'no_anggota' => 'nullable|unique:anggota',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string',
            'angkatan' => 'nullable|string',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'ranting' => 'required|string',
            'status_keaktifan' => 'required|in:aktif,tidak_aktif',
            'golongan' => 'required|string',
            'agama' => 'required|string',
            'golongan_darah' => 'required|string',
            'jabatan' => 'nullable|string',
        ]);

        $data = $request->only([
            'nama', 'no_anggota', 'alamat', 'no_hp', 'angkatan',
            'jenis_kelamin', 'tanggal_lahir', 'ranting', 'status_keaktifan',
            'golongan', 'agama', 'golongan_darah', 'jabatan',
        ]);

        if (empty($data['jabatan'])) {
            $data['jabatan'] = 'Anggota';
        }

        Anggota::create($data);

        return redirect()->route('anggota.index')->with('success', 'Anggota ditambahkan');
    }

    public function edit(Anggota $anggota)
    {
        $user = Auth::user();
        $targetRole = $anggota->user?->role;

        if ($user->role === 'user') {
            return redirect()->route('profile.anggota');
        }

        if (
            $user->role !== 'super_admin' &&
            in_array($targetRole, ['admin', 'sekretaris', 'bendahara', 'super_admin'])
        ) {
            return redirect()->route('anggota.index')->with('error', 'Anda tidak diizinkan mengedit anggota ini.');
        }

        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $user = Auth::user();
        $targetRole = $anggota->user?->role;

        if ($user->role === 'user') {
            return redirect()->route('profile.anggota');
        }

        if (
            $user->role !== 'super_admin' &&
            in_array($targetRole, ['admin', 'sekretaris', 'bendahara', 'super_admin'])
        ) {
            return redirect()->route('anggota.index')->with('error', 'Anda tidak diizinkan memperbarui anggota ini.');
        }

        $rules = [
            'nama' => 'required',
            'no_anggota' => 'nullable|unique:anggota,no_anggota,' . $anggota->id,
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string',
            'angkatan' => 'nullable|string',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'ranting' => 'required|string',
            'status_keaktifan' => 'required|in:aktif,tidak_aktif',
            'golongan' => 'required|string',
            'agama' => 'required|string',
            'golongan_darah' => 'required|string',
        ];

        if ($user->role === 'super_admin' || $user->role === 'admin') {
            $rules['jabatan'] = 'required|string';
        }

        $validated = $request->validate($rules);

        if (!($user->role === 'super_admin' || $user->role === 'admin')) {
            $validated['jabatan'] = $anggota->jabatan;
        }

        $anggota->update($validated);

        return redirect()->route('anggota.index')->with('success', 'Anggota diperbarui');
    }

    public function destroy(Anggota $anggota)
    {
        $user = Auth::user();

        if ($user->role !== 'super_admin') {
            return redirect()->route('anggota.index')->with('error', 'Anda tidak diizinkan menghapus anggota ini.');
        }

        $anggota->delete();

        return redirect()->route('anggota.index')->with('success', 'Anggota dihapus');
    }

    public function search(Request $request)
    {
        if (Auth::user()->role === 'user') {
            return response()->json(['data' => []]);
        }

        $keyword = $request->input('keyword');

        $anggotas = Anggota::whereHas('user', function ($query) {
                $query->where('role', '!=', 'super_admin');
            })
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('nama', 'like', "%{$keyword}%");
            })
            ->get();

        return response()->json(['data' => $anggotas]);
    }
}
