<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Tambah Galeri</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('galeri.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="judul" class="block font-medium text-sm text-gray-700">Judul</label>
                <input type="text" name="judul" id="judul" class="w-full mt-1 border rounded px-3 py-2"
                    value="{{ old('judul') }}" required>
            </div>

            <div class="mb-4">
                <label for="deskripsi" class="block font-medium text-sm text-gray-700">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="3" class="w-full mt-1 border rounded px-3 py-2">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="gambar" class="block font-medium text-sm text-gray-700">Gambar</label>
                <input type="file" name="gambar" id="gambar" class="w-full mt-1 border rounded px-3 py-2"
                    required>
            </div>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
        </form>
    </div>
</x-app-layout>
