<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IzinKegiatan;

class IzinKegiatanController extends Controller
{
    public function index()
    {
        $izin_kegiatan = IzinKegiatan::orderBy('created_at', 'desc')->get();
        return view('izin_kegiatan.index', compact('izin_kegiatan'));
    }

    public function create()
    {
        return view('izin_kegiatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'status' => 'nullable|string'
        ]);

        IzinKegiatan::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal,
            'status' => $request->status ?? 'Menunggu Persetujuan'
        ]);

        return redirect()->route('izin_kegiatan.index')->with('success', 'Izin kegiatan berhasil diajukan.');
    }

    public function show($id)
    {
        $izin_kegiatan = IzinKegiatan::findOrFail($id);
        return view('izin_kegiatan.show', compact('izin_kegiatan'));
    }

    public function edit($id)
    {
        $izin_kegiatan = IzinKegiatan::findOrFail($id);
        return view('izin_kegiatan.edit', compact('izin_kegiatan'));
    }

    public function update(Request $request, $id)
    {
        $izin_kegiatan = IzinKegiatan::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'status' => 'nullable|string'
        ]);

        $izin_kegiatan->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal,
            'status' => $request->status ?? $izin_kegiatan->status
        ]);

        return redirect()->route('izin_kegiatan.index')->with('success', 'Izin kegiatan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $izin_kegiatan = IzinKegiatan::findOrFail($id);
        $izin_kegiatan->delete();

        return redirect()->route('izin_kegiatan.index')->with('success', 'Izin kegiatan berhasil dihapus.');
    }
}
