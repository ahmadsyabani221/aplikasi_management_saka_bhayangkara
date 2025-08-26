<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Daftar Kegiatan</h2>
    </x-slot>

    <div class="p-6">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-end mb-4">
            <a href="{{ route('kegiatan.create') }}"
                style="background-color: #2563eb; color: white; padding: 10px 16px; border-radius: 6px; font-weight: bold; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
                + Tambah kegiatan
            </a>
        </div>
        <table class="w-full border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Nama Kegiatan</th>
                    <th class="border px-4 py-2">Tanggal</th>
                    <th class="border px-4 py-2">Lokasi</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kegiatan as $kegiatan)
                    <tr>
                        <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="border px-4 py-2">{{ $kegiatan->nama }}</td>
                        <td class="border px-4 py-2">{{ $kegiatan->tanggal }}</td>
                        <td class="border px-4 py-2">{{ $kegiatan->lokasi }}</td>
                        <td class="border px-4 py-2">
                            <a href="{{ route('kegiatan.show', $kegiatan->id) }}"
                                class="bg-green-500 text-white px-2 py-1 rounded">Detail</a>
                            <a href="{{ route('kegiatan.edit', $kegiatan->id) }}"
                                class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                            <form action="{{ route('kegiatan.destroy', $kegiatan->id) }}" method="POST"
                                class="inline-block" onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center p-4">Belum ada kegiatan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
