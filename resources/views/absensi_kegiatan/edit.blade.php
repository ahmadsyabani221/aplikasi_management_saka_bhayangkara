<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit Absensi Kegiatan</h2>
    </x-slot>

    <div class="p-6 max-w-xl">
        <form action="{{ route('absensi_kegiatan.update', $absensi->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium text-sm text-gray-700">Nama Kegiatan</label>
                <p class="mt-1 text-gray-900">{{ $absensi->kegiatan->nama_kegiatan }}</p>
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Nama Anggota</label>
                <p class="mt-1 text-gray-900">{{ $absensi->user->name }}</p>
            </div>

            <div>
                <label for="status_kehadiran" class="block font-medium text-sm text-gray-700">Status Kehadiran</label>
                <select name="status_kehadiran" id="status_kehadiran" class="w-full mt-1 border rounded px-3 py-2"
                    required>
                    <option value="hadir" {{ $absensi->status_kehadiran == 'hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="izin" {{ $absensi->status_kehadiran == 'izin' ? 'selected' : '' }}>Izin</option>
                    <option value="tidak_hadir" {{ $absensi->status_kehadiran == 'tidak_hadir' ? 'selected' : '' }}>
                        Tidak Hadir</option>
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
        </form>
    </div>
</x-app-layout>
