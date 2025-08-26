<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuratController extends Controller
{
    // Cek role di setiap method
    private function authorizeRole()
    {
        if (!in_array(Auth::user()->role, ['super_admin', 'admin', 'sekretaris'])) {
            abort(403, 'Akses ditolak');
        }
    }

    public function index()
    {
        $this->authorizeRole();

        $surats = Surat::where('created_by', Auth::id())->get();
        return view('surat.index', compact('surats'));
    }

    public function create()
    {
        $this->authorizeRole();

        return view('surat.create');
    }

    public function store(Request $request)
    {
        $this->authorizeRole();

        $request->validate([
            'no_surat' => 'required|unique:surats,no_surat',
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'ditandatangani_oleh' => 'nullable|string|max:255',
            'file_pdf' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $data = $request->only([
            'no_surat', 'judul', 'isi', 'tanggal_surat',
            'tujuan', 'perihal', 'ditandatangani_oleh'
        ]);

        if ($request->hasFile('file_pdf')) {
            $data['file_pdf'] = $request->file('file_pdf')->store('surats', 'public');
        }

        $data['created_by'] = Auth::id();

        Surat::create($data);

        return redirect()->route('surat.index')->with('success', 'Surat berhasil dibuat.');
    }

    public function show($id)
    {
        $this->authorizeRole();

        $surat = Surat::findOrFail($id);
        if ($surat->created_by !== Auth::id()) {
            abort(403);
        }

        return view('surat.show', compact('surat'));
    }

    public function edit($id)
    {
        $this->authorizeRole();

        $surat = Surat::findOrFail($id);
        if ($surat->created_by !== Auth::id()) {
            abort(403);
        }

        return view('surat.edit', compact('surat'));
    }

    public function update(Request $request, $id)
    {
        $this->authorizeRole();

        $surat = Surat::findOrFail($id);
        if ($surat->created_by !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'no_surat' => 'required|unique:surats,no_surat,' . $surat->id,
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'ditandatangani_oleh' => 'nullable|string|max:255',
            'file_pdf' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $data = $request->only([
            'no_surat', 'judul', 'isi', 'tanggal_surat',
            'tujuan', 'perihal', 'ditandatangani_oleh'
        ]);

        if ($request->hasFile('file_pdf')) {
            $data['file_pdf'] = $request->file('file_pdf')->store('surats', 'public');
        }

        $surat->update($data);

        return redirect()->route('surat.index')->with('success', 'Surat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->authorizeRole();

        $surat = Surat::findOrFail($id);
        if ($surat->created_by !== Auth::id()) {
            abort(403);
        }

        $surat->delete();
        return redirect()->route('surat.index')->with('success', 'Surat berhasil dihapus.');
    }
}
