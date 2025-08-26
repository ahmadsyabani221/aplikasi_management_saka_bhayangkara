<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Edit Data Anggota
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

            <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Nama --}}
                <div class="mb-4">
                    <label class="block font-medium">Nama</label>
                    <input type="text" name="nama" value="{{ old('nama', $anggota->nama) }}"
                        class="w-full border rounded px-3 py-2" required>
                </div>

                {{-- No Anggota --}}
                @if (in_array(auth()->user()->role, ['super_admin', 'admin', 'sekretaris']))
                    <div class="mb-4">
                        <label class="block font-medium">No Anggota</label>
                        <input type="text" name="no_anggota" value="{{ old('no_anggota', $anggota->no_anggota) }}"
                            class="w-full border rounded px-3 py-2">
                    </div>
                @else
                    <div class="mb-4">
                        <label class="block font-medium">No Anggota</label>
                        <input type="text" value="{{ $anggota->no_anggota }}"
                            class="w-full border rounded px-3 py-2 bg-gray-100 text-gray-600" disabled>
                    </div>
                @endif

                {{-- Tempat Lahir --}}
                <div class="mb-4">
                    <label class="block font-medium">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $anggota->tempat_lahir) }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                {{-- Tanggal Lahir --}}
                <div class="mb-4">
                    <label class="block font-medium">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir"
                        value="{{ old('tanggal_lahir', $anggota->tanggal_lahir) }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                {{-- Jenis Kelamin --}}
                <div class="mb-4">
                    <label class="block font-medium">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full border rounded px-3 py-2">
                        <option value="">-- Pilih --</option>
                        <option value="L"
                            {{ old('jenis_kelamin', $anggota->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki
                        </option>
                        <option value="P"
                            {{ old('jenis_kelamin', $anggota->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan
                        </option>
                    </select>
                </div>

                {{-- Golongan Darah --}}
                <div class="mb-4">
                    <label class="block font-medium">Golongan Darah</label>
                    <input type="text" name="golongan_darah"
                        value="{{ old('golongan_darah', $anggota->golongan_darah) }}"
                        class="w-full border rounded px-3 py-2" required>
                </div>

                {{-- Alamat --}}
                <div class="mb-4">
                    <label class="block font-medium">Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat', $anggota->alamat) }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                {{-- Ranting --}}
                <div class="mb-4">
                    <label class="block font-medium">Ranting</label>
                    <select name="ranting" class="w-full border rounded px-3 py-2" required>
                        <option value="">-- Pilih Ranting --</option>
                        @foreach (['Penjaringan', 'Pademangan', 'Tanjung Priok', 'Kelapa Gading', 'Koja', 'Cilincing'] as $ranting)
                            <option value="{{ $ranting }}"
                                {{ old('ranting', $anggota->ranting) === $ranting ? 'selected' : '' }}>
                                {{ $ranting }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status Keaktifan --}}
                @if (!in_array(auth()->user()->role, ['user']))
                    <div class="mb-4">
                        <label class="block font-medium">Status Keaktifan</label>
                        <select name="status_keaktifan" class="w-full border rounded px-3 py-2" required>
                            <option value="aktif"
                                {{ old('status_keaktifan', $anggota->status_keaktifan) == 'aktif' ? 'selected' : '' }}>
                                Aktif</option>
                            <option value="tidak_aktif"
                                {{ old('status_keaktifan', $anggota->status_keaktifan) == 'tidak_aktif' ? 'selected' : '' }}>
                                Tidak Aktif</option>
                        </select>
                    </div>
                @else
                    <div class="mb-4">
                        <label class="block font-medium">Status Keaktifan</label>
                        <input type="text" value="{{ $anggota->status_keaktifan }}"
                            class="w-full border rounded px-3 py-2 bg-gray-100 text-gray-600" disabled>
                    </div>
                @endif

                {{-- No HP --}}
                <div class="mb-4">
                    <label class="block font-medium">No HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $anggota->no_hp) }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                {{-- Asal Sekolah --}}
                <div class="mb-4">
                    <label class="block font-medium">Asal Sekolah</label>
                    <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah', $anggota->asal_sekolah) }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                {{-- Riwayat Penyakit --}}
                <div class="mb-4">
                    <label class="block font-medium">Riwayat Penyakit</label>
                    <input type="text" name="riwayat_penyakit"
                        value="{{ old('riwayat_penyakit', $anggota->riwayat_penyakit) }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                {{-- Angkatan --}}
                <div class="mb-4">
                    <label class="block font-medium">Angkatan</label>
                    <input type="text" name="angkatan" value="{{ old('angkatan', $anggota->angkatan) }}"
                        class="w-full border rounded px-3 py-2">
                </div>

                {{-- Jabatan --}}
                @if (in_array(auth()->user()->role, ['super_admin', 'admin']))
                    <div class="mb-4">
                        <label class="block font-medium">Jabatan</label>
                        <input type="text" name="jabatan" value="{{ old('jabatan', $anggota->jabatan) }}"
                            class="w-full border rounded px-3 py-2" required>
                    </div>
                @else
                    {{-- Jika bukan admin/super_admin, tampilkan jabatan readonly --}}
                    <div class="mb-4">
                        <label class="block font-medium">Jabatan</label>
                        <input type="text" value="{{ $anggota->jabatan }}"
                            class="w-full border rounded px-3 py-2 bg-gray-100 text-gray-600" disabled>
                    </div>
                @endif

                {{-- Golongan --}}
                <div class="mb-4">
                    <label class="block font-medium">Golongan</label>
                    <input type="text" name="golongan" value="{{ old('golongan', $anggota->golongan) }}"
                        class="w-full border rounded px-3 py-2" required>
                </div>

                {{-- Agama --}}
                <div class="mb-4">
                    <label class="block font-medium">Agama</label>
                    <input type="text" name="agama" value="{{ old('agama', $anggota->agama) }}"
                        class="w-full border rounded px-3 py-2" required>
                </div>

                {{-- Tombol --}}
                <div class="flex justify-end">
                    <a href="{{ route('anggota.index') }}" class="mr-4 text-gray-600 hover:underline">Batal</a>
                    <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
