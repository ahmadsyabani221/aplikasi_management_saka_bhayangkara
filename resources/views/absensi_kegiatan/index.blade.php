<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Data Absensi Kegiatan</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full table-auto border-collapse border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Nama Kegiatan</th>
                    <th class="border px-4 py-2">Nama Anggota</th>
                    <th class="border px-4 py-2">Status Kehadiran</th>
                    <th class="border px-4 py-2">Tanggal</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($absensi as $a)
                    <tr>
                        <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="border px-4 py-2">{{ $a->kegiatan->nama_kegiatan }}</td>
                        <td class="border px-4 py-2">{{ $a->user->name }}</td>
                        <td class="border px-4 py-2 capitalize">{{ $a->status_kehadiran }}</td>
                        <td class="border px-4 py-2">{{ $a->kegiatan->tanggal }}</td>
                        <td class="border px-4 py-2">
                            <a href="{{ route('absensi_kegiatan.edit', $a->id) }}"
                                class="text-blue-600 hover:underline">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
