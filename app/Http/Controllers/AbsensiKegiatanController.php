<?php

namespace App\Http\Controllers;

use App\Models\AbsensiKegiatan;
use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiKegiatanController extends Controller
{
    public function index()
    {
        if (in_array(Auth::user()->role, ['super_admin', 'admin', 'sekretaris'])) {
            $absensi = AbsensiKegiatan::with(['user', 'kegiatan'])->orderByDesc('created_at')->get();
        } else {
            $absensi = AbsensiKegiatan::where('user_id', Auth::id())->with('kegiatan')->get();
        }

        return view('absensi_kegiatan.index', compact('absensi'));
    }

    public function create()
    {
        if (!in_array(Auth::user()->role, ['super_admin', 'admin', 'sekretaris'])) {
            abort(403);
        }

        $kegiatan = Kegiatan::orderBy('tanggal', 'desc')->get();
        $users = User::orderBy('name')->get();

        return view('absensi_kegiatan.create', compact('kegiatan', 'users'));
    }

    public function store(Request $request)
    {
        if (!in_array(Auth::user()->role, ['super_admin', 'admin', 'sekretaris'])) {
            abort(403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'kegiatan_id' => 'required|exists:kegiatan,id',
            'status_kehadiran' => 'required|in:hadir,izin,tidak_hadir',
        ]);

        // Hindari duplikat absensi
        $existing = AbsensiKegiatan::where('user_id', $request->user_id)
            ->where('kegiatan_id', $request->kegiatan_id)
            ->first();

        if ($existing) {
            return back()->with('error', 'Absensi untuk user dan kegiatan ini sudah ada.');
        }

        AbsensiKegiatan::create([
            'user_id' => $request->user_id,
            'kegiatan_id' => $request->kegiatan_id,
            'status_kehadiran' => $request->status_kehadiran,
        ]);

        return redirect()->route('absensi-kegiatan.index')->with('success', 'Absensi berhasil ditambahkan.');
    }

    public function destroy(AbsensiKegiatan $absensiKegiatan)
    {
        if (!in_array(Auth::user()->role, ['super_admin', 'admin', 'sekretaris'])) {
            abort(403);
        }

        $absensiKegiatan->delete();

        return redirect()->route('absensi-kegiatan.index')->with('success', 'Absensi berhasil dihapus.');
    }
}
