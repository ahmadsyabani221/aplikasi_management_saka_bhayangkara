<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Tambah Kegiatan</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('kegiatan.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block">Nama Kegiatan</label>
                <input type="text" name="nama" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block">Tanggal</label>
                <input type="date" name="tanggal" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block">Lokasi</label>
                <input type="text" name="lokasi" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block">Deskripsi</label>
                <textarea name="deskripsi" class="w-full border rounded px-3 py-2" rows="4"></textarea>
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
            <a href="{{ route('kegiatan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
        </form>
    </div>
</x-app-layout>
