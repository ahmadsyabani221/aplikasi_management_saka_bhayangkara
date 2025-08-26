<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Detail Kegiatan</h2>
    </x-slot>

    <div class="p-6">
        <div class="mb-4">
            <strong>Nama:</strong> {{ $kegiatan->nama }}
        </div>
        <div class="mb-4">
            <strong>Tanggal:</strong> {{ $kegiatan->tanggal }}
        </div>
        <div class="mb-4">
            <strong>Lokasi:</strong> {{ $kegiatan->lokasi }}
        </div>
        <div class="mb-4">
            <strong>Deskripsi:</strong> {{ $kegiatan->deskripsi }}
        </div>

        <a href="{{ route('kegiatan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
    </div>
</x-app-layout>
