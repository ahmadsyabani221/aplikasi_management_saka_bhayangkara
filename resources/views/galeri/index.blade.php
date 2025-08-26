<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">Galeri Kegiatan</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        {{-- Tombol Tambah --}}
        <a href="{{ route('galeri.create') }}"
            class="inline-block bg-blue-600 text-white font-bold py-2 px-4 rounded shadow hover:bg-blue-700 transition">
            + Tambah Galeri
        </a>

        {{-- Notifikasi Sukses --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- List Galeri --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @forelse ($galeri as $item)
                <div class="bg-white rounded shadow overflow-hidden">
                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}"
                        class="w-full h-48 object-cover">

                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-1">{{ $item->judul }}</h3>
                        <p class="text-sm text-gray-600 mb-2">{{ $item->deskripsi }}</p>

                        <div class="flex space-x-3">
                            <a href="{{ route('galeri.edit', $item) }}" class="text-blue-600 hover:underline">Edit</a>

                            <form action="{{ route('galeri.destroy', $item) }}" method="POST"
                                onsubmit="return confirm('Hapus galeri ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center text-gray-500">
                    Belum ada galeri yang ditambahkan.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
