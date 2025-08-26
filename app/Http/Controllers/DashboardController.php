<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Anggota;
use App\Models\User;
use App\Models\Galeri;
use App\Models\Kas;
use App\Models\PengajuanSurat;
use App\Models\Surat;
use App\Models\Kegiatan;
use App\Models\IzinKegiatan;
use App\Models\AbsensiKegiatan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function landing()
    {
        $galeris = Galeri::latest()->take(6)->get();
        return view('landing', compact('galeris'));
    }

    public function index()
    {
        $user = Auth::user();
        $anggota = $user->anggota;

        // Cek kelengkapan data untuk user biasa
        $dataLengkap = true;
        if ($user->role === 'user') {
            $dataLengkap = $anggota
                && $anggota->nama_lengkap
                && $anggota->tempat_lahir
                && $anggota->tanggal_lahir
                && $anggota->alamat
                && $anggota->ranting
                && $anggota->jenis_kelamin
                && $anggota->no_telepon
                && $anggota->jabatan
                && $anggota->golongan
                && $anggota->agama
                && $anggota->golongan_darah
                && $anggota->status_keaktifan;
        }

        if ($user->role === 'super_admin') {
            // Statistik ringkas
            $statistik = [
                'total_users'        => User::count(),
                'total_anggota'      => Anggota::count(),
                'total_surat'        => Surat::count(),
                'total_pengajuan'    => PengajuanSurat::count(),
                'pengajuan_pending'  => PengajuanSurat::where('status', 'pending')->count(),
                'pengajuan_approved' => PengajuanSurat::where('status', 'disetujui')->count(),
                'pengajuan_rejected' => PengajuanSurat::where('status', 'ditolak')->count(),
                'total_kas'          => Kas::sum('jumlah'),
                'kas_masuk'          => Kas::where('jenis', 'masuk')->sum('jumlah'),
                'kas_keluar'         => Kas::where('jenis', 'keluar')->sum('jumlah'),
                'total_galeri'       => Galeri::count(),
                'total_kegiatan'     => Kegiatan::count(),
                'total_izin'         => IzinKegiatan::count(),
                'total_absensi'      => AbsensiKegiatan::count(),
            ];

            // Anggota per ranting
            $rantingCounts = Anggota::select('ranting', DB::raw('count(*) as total'))
                ->groupBy('ranting')
                ->pluck('total', 'ranting');

            // Kas masuk per bulan
            $kasMasuk = Kas::select(DB::raw('MONTH(tanggal) as bulan'), DB::raw('SUM(jumlah) as total'))
                ->where('jenis', 'masuk')
                ->groupBy('bulan')
                ->pluck('total', 'bulan');

            // Kas keluar per bulan
            $kasKeluar = Kas::select(DB::raw('MONTH(tanggal) as bulan'), DB::raw('SUM(jumlah) as total'))
                ->where('jenis', 'keluar')
                ->groupBy('bulan')
                ->pluck('total', 'bulan');

            // 🔹 Aktivitas terbaru otomatis dari DB
            $aktivitas = collect();

            // User baru
            foreach (User::latest()->take(5)->get() as $u) {
                $aktivitas->push([
                    'tanggal' => $u->created_at,
                    'user'    => $u->name,
                    'aksi'    => 'User baru mendaftar',
                ]);
            }

            // Pengajuan surat
            foreach (PengajuanSurat::latest()->take(5)->get() as $p) {
                $aktivitas->push([
                    'tanggal' => $p->created_at,
                    'user'    => $p->user->name ?? 'Unknown',
                    'aksi'    => "Pengajuan surat: {$p->judul} ({$p->status})",
                ]);
            }

            // Kas
            foreach (Kas::latest()->take(5)->get() as $k) {
                $aktivitas->push([
                    'tanggal' => $k->created_at,
                    'user'    => 'Bendahara',
                    'aksi'    => "Kas {$k->jenis} Rp " . number_format($k->jumlah, 0, ',', '.'),
                ]);
            }

            // Galeri
            foreach (Galeri::latest()->take(5)->get() as $g) {
                $aktivitas->push([
                    'tanggal' => $g->created_at,
                    'user'    => 'Admin',
                    'aksi'    => "Galeri baru: {$g->judul}",
                ]);
            }

            // Urutkan aktivitas terbaru
            $aktivitas = $aktivitas->sortByDesc('tanggal')->take(10);

            return view('dashboard.super_admin', compact(
                'user',
                'dataLengkap',
                'statistik',
                'aktivitas',
                'rantingCounts',
                'kasMasuk',
                'kasKeluar'
            ));
        }

        return match ($user->role) {
            'admin'      => view('dashboard.admin', compact('user', 'dataLengkap')),
            'sekretaris' => view('dashboard.sekretaris', compact('user', 'dataLengkap')),
            'bendahara'  => view('dashboard.bendahara', compact('user', 'dataLengkap')),
            default      => view('dashboard.user', compact('user', 'dataLengkap')),
        };
    }
}
