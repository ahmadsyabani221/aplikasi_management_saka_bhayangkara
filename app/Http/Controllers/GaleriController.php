<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $this->authorizeRole();
        $galeri = Galeri::latest()->get();
        return view('galeri.index', compact('galeri'));
    }

    public function create()
    {
        $this->authorizeRole();
        return view('galeri.create');
    }

    public function store(Request $request)
    {
        $this->authorizeRole();
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|image|max:2048',
        ]);

        $path = $request->file('gambar')->store('galeri', 'public');

        Galeri::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'gambar' => $path,
        ]);

        return redirect()->route('galeri.index')->with('success', 'Gambar berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri)
    {
        $this->authorizeRole();
        return view('galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $this->authorizeRole();
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($galeri->gambar);
            $path = $request->file('gambar')->store('galeri', 'public');
            $galeri->gambar = $path;
        }

        $galeri->judul = $request->judul;
        $galeri->deskripsi = $request->deskripsi;
        $galeri->save();

        return redirect()->route('galeri.index')->with('success', 'Galeri diperbarui.');
    }

    public function destroy(Galeri $galeri)
    {
        $this->authorizeRole();
        Storage::disk('public')->delete($galeri->gambar);
        $galeri->delete();
        return redirect()->route('galeri.index')->with('success', 'Gambar dihapus.');
    }

    /**
     * Tampilkan galeri untuk publik di landing page
     */
    public function galeriPublik()
    {
        $galeri = Galeri::latest()->get();
        return view('landing.galeri', compact('galeri'));
    }

    /**
     * Batasi akses modul galeri hanya untuk super_admin dan admin
     */
    private function authorizeRole()
    {
        $user = Auth::user();
        if (!in_array($user->role, ['super_admin', 'admin'])) {
            abort(403);
        }
    }
}
