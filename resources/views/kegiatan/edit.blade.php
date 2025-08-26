<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit Kegiatan</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block">Nama Kegiatan</label>
                <input type="text" name="nama" value="{{ $kegiatan->nama }}" class="w-full border rounded px-3 py-2"
                    required>
            </div>

            <div>
                <label class="block">Tanggal</label>
                <input type="date" name="tanggal" value="{{ $kegiatan->tanggal }}"
                    class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block">Lokasi</label>
                <input type="text" name="lokasi" value="{{ $kegiatan->lokasi }}"
                    class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block">Deskripsi</label>
                <textarea name="deskripsi" class="w-full border rounded px-3 py-2" rows="4">{{ $kegiatan->deskripsi }}</textarea>
            </div>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
            <a href="{{ route('kegiatan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
        </form>
    </div>
</x-app-layout>
