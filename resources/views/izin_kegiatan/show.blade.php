<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Izin Kegiatan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="mb-4">
                    <strong>Nama Kegiatan:</strong> {{ $izin_kegiatan->nama_kegiatan }}
                </div>
                <div class="mb-4">
                    <strong>Tanggal:</strong> {{ $izin_kegiatan->tanggal }}
                </div>
                <div class="mb-4">
                    <strong>Keterangan:</strong> {{ $izin_kegiatan->keterangan }}
                </div>
                <div class="flex justify-end">
                    <a href="{{ route('izin_kegiatan.index') }}"
                        class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
