<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Tambah Data Anggota
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow rounded">

            @if ($errors->any())
                <div class="mb-4 text-red-600">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('anggota.store') }}" method="POST">
                @csrf

                {{-- Nama --}}
                <div class="mb-4">
                    <label class="block font-medium">Nama</label>
                    <input type="text" name="nama" value="{{ old('nama') }}"
                        class="w-full border rounded px-3 py-2" required>
                </div>

                {{-- No Anggota --}}
                <div class="mb-4">
                    <label class="block font-medium">No Anggota</label>
                    <input type="text" name="no_anggota" value="{{ old('no_anggota') }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                {{-- Tempat Lahir --}}
                <div class="mb-4">
                    <label class="block font-medium">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                {{-- Tanggal Lahir --}}
                <div class="mb-4">
                    <label class="block font-medium">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                {{-- Jenis Kelamin --}}
                <div class="mb-4">
                    <label class="block font-medium">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full border rounded px-3 py-2">
                        <option value="">-- Pilih --</option>
                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                {{-- Golongan Darah --}}
                <div class="mb-4">
                    <label class="block font-medium">Golongan Darah</label>
                    <input type="text" name="golongan_darah" value="{{ old('golongan_darah') }}"
                        class="w-full border rounded px-3 py-2" required>
                </div>

                {{-- Alamat --}}
                <div class="mb-4">
                    <label class="block font-medium">Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat') }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                {{-- Ranting --}}
                <div class="mb-4">
                    <label class="block font-medium">Ranting</label>
                    <select name="ranting" class="w-full border rounded px-3 py-2" required>
                        <option value="">-- Pilih Ranting --</option>
                        @foreach (['Penjaringan', 'Pademangan', 'Tanjung Priok', 'Kelapa Gading', 'Koja', 'Cilincing'] as $ranting)
                            <option value="{{ $ranting }}" {{ old('ranting') === $ranting ? 'selected' : '' }}>
                                {{ $ranting }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status Keaktifan --}}
                <div class="mb-4">
                    <label class="block font-medium">Status Keaktifan</label>
                    <select name="status_keaktifan" class="w-full border rounded px-3 py-2" required>
                        <option value="aktif" {{ old('status_keaktifan') == 'aktif' ? 'selected' : '' }}>Aktif
                        </option>
                        <option value="tidak_aktif" {{ old('status_keaktifan') == 'tidak_aktif' ? 'selected' : '' }}>
                            Tidak Aktif</option>
                    </select>
                </div>

                {{-- No HP --}}
                <div class="mb-4">
                    <label class="block font-medium">No HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                {{-- Asal Sekolah --}}
                <div class="mb-4">
                    <label class="block font-medium">Asal Sekolah</label>
                    <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah') }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                {{-- Riwayat Penyakit --}}
                <div class="mb-4">
                    <label class="block font-medium">Riwayat Penyakit</label>
                    <input type="text" name="riwayat_penyakit" value="{{ old('riwayat_penyakit') }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                {{-- Angkatan --}}
                <div class="mb-4">
                    <label class="block font-medium">Angkatan</label>
                    <input type="text" name="angkatan" value="{{ old('angkatan') }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                {{-- Jabatan --}}
                @if (in_array(auth()->user()->role, ['super_admin', 'admin']))
                    <div class="mb-4">
                        <label class="block font-medium">Jabatan</label>
                        <input type="text" name="jabatan" value="{{ old('jabatan', 'Anggota') }}"
                            class="w-full border rounded px-3 py-2" required>
                    </div>
                @else
                    {{-- User selain admin/super_admin tidak bisa input jabatan --}}
                    <input type="hidden" name="jabatan" value="Anggota">
                @endif

                {{-- Golongan --}}
                <div class="mb-4">
                    <label class="block font-medium">Golongan</label>
                    <input type="text" name="golongan" value="{{ old('golongan') }}"
                        class="w-full border rounded px-3 py-2" required>
                </div>

                {{-- Agama --}}
                <div class="mb-4">
                    <label class="block font-medium">Agama</label>
                    <input type="text" name="agama" value="{{ old('agama') }}"
                        class="w-full border rounded px-3 py-2" required>
                </div>

                {{-- Tombol --}}
                <div class="flex justify-end">
                    <a href="{{ route('anggota.index') }}" class="mr-4 text-gray-600 hover:underline">Batal</a>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        Simpan
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
