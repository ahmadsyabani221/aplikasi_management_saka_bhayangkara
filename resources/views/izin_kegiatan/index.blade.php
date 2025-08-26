<!-- resources/views/izin_kegiatan/index.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Izin Kegiatan
        </h2>
    </x-slot>

    <div class="flex justify-end mb-4">
        <a href="{{ route('izin_kegiatan.create') }}"
            style="background-color: #2563eb; color: white; padding: 10px 16px; border-radius: 6px; font-weight: bold; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
            + Tambah Izin Kegiatan
        </a>
    </div>

    <table class="min-w-full bg-white mt-4">
        <thead>
            <tr>
                <th class="py-2 px-4 border-b">No</th>
                <th class="py-2 px-4 border-b">Nama Kegiatan</th>
                <th class="py-2 px-4 border-b">Tanggal</th>
                <th class="py-2 px-4 border-b">Status</th>
                <th class="py-2 px-4 border-b">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($izin_kegiatan as $izin)
                <tr>
                    <td class="py-2 px-4 border-b">{{ $loop->iteration }}</td>
                    <td class="py-2 px-4 border-b">{{ $izin->nama_kegiatan }}</td>
                    <td class="py-2 px-4 border-b">{{ $izin->tanggal }}</td>
                    <td class="py-2 px-4 border-b">{{ $izin->status }}</td>
                    <td class="py-2 px-4 border-b">
                        <a href="{{ route('izin_kegiatan.edit', $izin->id) }}"
                            class="bg-yellow-500 hover:bg-yellow-700 text-white py-1 px-3 rounded">Edit</a>
                        <form action="{{ route('izin_kegiatan.destroy', $izin->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus?')"
                                class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4">Belum ada data izin kegiatan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</x-app-layout>
