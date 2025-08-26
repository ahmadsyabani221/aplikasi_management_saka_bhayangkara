<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Anggota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Halaman pengaturan akun user (edit password, dll).
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update data akun user (kecuali email jika bukan super_admin).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        // Cegah update email jika bukan super_admin
        if ($user->role !== 'super_admin') {
            unset($validated['email']);
        }

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Menghapus akun user (default Laravel).
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Tampilkan halaman profil anggota (data pribadi).
     */
    public function show(): View
    {
        $anggota = Auth::user()->anggota;

        if (!$anggota) {
            abort(404, 'Data anggota tidak ditemukan.');
        }

        return view('profile.anggota', compact('anggota'));
    }

    /**
     * Update data pribadi anggota (profil anggota).
     */
    public function updateAnggota(Request $request): RedirectResponse
    {
        $anggota = Auth::user()->anggota;

        if (!$anggota) {
            abort(404, 'Data anggota tidak ditemukan.');
        }

        $validated = $request->validate([
            'no_anggota' => 'nullable|string|max:50',
            'nama' => 'nullable|string|max:255',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|string',
            'golongan_darah' => 'nullable|string|max:10',
            'alamat' => 'nullable|string|max:500',
            'no_hp' => 'nullable|string|max:20',
            'asal_sekolah' => 'nullable|string|max:255',
            'ranting' => 'nullable|string|max:50',
            'riwayat_penyakit' => 'nullable|string|max:255',
            'jabatan' => 'nullable|string|max:100',
            'golongan' => 'nullable|string|max:50',
            'agama' => 'nullable|string|max:50',
        ]);

        $anggota->update($validated);

        return redirect()->route('profile.anggota')->with('status', 'Profil berhasil diperbarui.');
    }
}
