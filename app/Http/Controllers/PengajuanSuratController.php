<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengajuanSuratController extends Controller
{
    public function index()
    {
        $pengajuan = in_array(Auth::user()->role, ['super_admin', 'admin', 'sekretaris']) 
            ? PengajuanSurat::with('user')->latest()->get()
            : PengajuanSurat::where('user_id', Auth::id())->latest()->get();

        return view('pengajuan_surat.index', compact('pengajuan'));
    }

    public function create()
    {
        return view('pengajuan_surat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'keperluan' => 'required|string',
        ]);

        PengajuanSurat::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'keperluan' => $request->keperluan,
            'tanggal_pengajuan' => now(),
            'status' => 'menunggu',
        ]);

        return redirect()->route('pengajuan-surat.index')->with('success', 'Pengajuan surat berhasil dikirim.');
    }

    public function show(PengajuanSurat $pengajuan)
    {
        return view('pengajuan_surat.show', compact('pengajuan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $pengajuan = PengajuanSurat::findOrFail($id);

        $rules = [
            'status' => 'required|in:disetujui,ditolak',
            'catatan' => 'nullable|string',
        ];

        if ($request->status === 'disetujui') {
            $rules['file_surat'] = 'required|file|mimes:pdf|max:2048';
        }

        $request->validate($rules);

        $updateData = [
            'status' => $request->status,
            'catatan' => $request->catatan,
        ];

        if ($request->hasFile('file_surat')) {
            $filePath = $request->file('file_surat')->store('pengajuan_surat', 'public');
            $updateData['file_surat'] = $filePath;
        }

        $pengajuan->update($updateData);

        return back()->with('success', 'Status pengajuan berhasil diperbarui.');
    }
}
