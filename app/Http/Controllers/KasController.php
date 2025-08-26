<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KasController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Jika user (anggota), hanya lihat data kas miliknya
        if ($user->role === 'user') {
            $kasItems = Kas::where('user_id', $user->id)->orderBy('tanggal', 'desc')->get();
        } else {
            // selain user (bendahara, admin, super_admin) bisa lihat semua
            $kasItems = Kas::orderBy('tanggal', 'desc')->get();
        }

        return view('kas.index', compact('kasItems'));
    }

    public function create()
    {
        $user = Auth::user();

        // User hanya bisa input pembayaran kas (masuk)
        if ($user->role === 'user') {
            return view('kas.create_user'); 
        }

        // Bendahara atau super_admin bisa input umum (masuk/keluar)
        return view('kas.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'file_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];

        // Jika role user, paksa jenis transaksi = masuk
        if ($user->role === 'user') {
            $jenis = 'masuk';
        } else {
            $rules['jenis'] = 'required|in:masuk,keluar';
            $jenis = $request->jenis;
        }

        $request->validate($rules);

        // Upload bukti jika ada
        $filePath = null;
        if ($request->hasFile('file_bukti')) {
            $filePath = $request->file('file_bukti')->store('bukti_kas', 'public');
        }

        Kas::create([
            'tanggal' => $request->tanggal,
            'jenis' => $jenis,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
            'file_bukti' => $filePath,
            'user_id' => $user->id,
        ]);

        return redirect()->route('kas.index')->with('success', 'Transaksi kas berhasil ditambahkan.');
    }

    public function edit(Kas $kas)
    {
        $user = Auth::user();

        // User tidak boleh edit
        if ($user->role === 'user') {
            return redirect()->route('kas.index')->with('error', 'Anda tidak memiliki izin untuk mengedit.');
        }

        return view('kas.edit', compact('kas'));
    }

    public function update(Request $request, Kas $kas)
    {
        $user = Auth::user();

        // User tidak boleh update
        if ($user->role === 'user') {
            return redirect()->route('kas.index')->with('error', 'Anda tidak memiliki izin untuk mengupdate.');
        }

        $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:masuk,keluar',
            'jumlah' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'file_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // upload bukti baru jika ada
        $filePath = $kas->file_bukti;
        if ($request->hasFile('file_bukti')) {
            $filePath = $request->file('file_bukti')->store('bukti_kas', 'public');
        }

        $kas->update([
            'tanggal' => $request->tanggal,
            'jenis' => $request->jenis,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
            'file_bukti' => $filePath,
        ]);

        return redirect()->route('kas.index')->with('success', 'Data kas berhasil diperbarui.');
    }

    public function destroy(Kas $kas)
    {
        $user = Auth::user();

        // hanya bendahara & super_admin yang bisa hapus
        if (!in_array($user->role, ['bendahara', 'super_admin'])) {
            return redirect()->route('kas.index')->with('error', 'Anda tidak memiliki izin untuk menghapus.');
        }

        $kas->delete();
        return redirect()->route('kas.index')->with('success', 'Data kas berhasil dihapus.');
    }
}
