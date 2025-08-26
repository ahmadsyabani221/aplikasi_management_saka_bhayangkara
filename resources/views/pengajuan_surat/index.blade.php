<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Daftar Pengajuan Surat</h2>
    </x-slot>

    <div class="p-6 max-w-6xl mx-auto bg-white rounded shadow">
        {{-- Tombol ajukan surat --}}
        @if (auth()->user()->role === 'user')
            <div class="flex justify-end mb-4">
                <a href="{{ route('pengajuan-surat.create') }}"
                   style="background-color: #2563eb; color: white; padding: 10px 16px; border-radius: 6px; font-weight: bold; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
                    + Ajukan Surat
                </a>
            </div>
        @endif

        {{-- Pesan sukses --}}
        @if (session('success'))
            <div class="mb-4 text-green-700 bg-green-100 border border-green-400 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tabel pengajuan --}}
        <div class="overflow-x-auto">
            <table class="w-full table-auto border border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2 border">No</th>
                        <th class="p-2 border">Judul</th>
                        <th class="p-2 border">Keperluan</th>
                        <th class="p-2 border">Tanggal</th>
                        <th class="p-2 border">Status</th>
                        <th class="p-2 border">Catatan</th>
                        <th class="p-2 border">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuan as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="p-2 border text-center">{{ $loop->iteration }}</td>
                            <td class="p-2 border">{{ $item->judul }}</td>
                            <td class="p-2 border">{{ $item->keperluan }}</td>
                            <td class="p-2 border">{{ $item->tanggal_pengajuan }}</td>
                            <td class="p-2 border capitalize">{{ $item->status }}</td>
                            <td class="p-2 border">{{ $item->catatan ?? '-' }}</td>
                            <td class="p-2 border text-center">
                                <a href="{{ route('pengajuan-surat.show', $item->id) }}" class="text-blue-600 hover:underline">Lihat</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-4 text-center text-gray-500">Belum ada pengajuan surat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
