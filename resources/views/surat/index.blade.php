<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Daftar Surat
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Pesan Sukses --}}
            @if (session('success'))
                <div id="alert-success" class="mb-4 text-green-700 bg-green-100 border border-green-400 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Input Search --}}
            <div class="mb-4">
                <input type="text" id="search-input" placeholder="Cari judul surat..." class="border rounded px-3 py-2 w-1/3">
            </div>

            {{-- Tombol Buat Surat --}}
            <div class="flex justify-end mb-4">
                <a href="{{ route('surat.create') }}" style="background-color: #2563eb; color: white; padding: 10px 16px; border-radius: 6px; font-weight: bold; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
                    + Buat Surat
                </a>
            </div>

            {{-- Tabel Surat --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full table-auto border-collapse">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-4 py-2">No</th>
                            <th class="border px-4 py-2">No Surat</th>
                            <th class="border px-4 py-2">Judul</th>
                            <th class="border px-4 py-2">Tanggal</th>
                            <th class="border px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="surat-table-body">
                        @forelse ($surats as $surat)
                            <tr class="hover:bg-gray-50">
                                <td class="border px-4 py-2 text-center">{{ $loop->iteration }}</td>
                                <td class="border px-4 py-2">{{ $surat->no_surat }}</td>
                                <td class="border px-4 py-2">{{ $surat->judul }}</td>
                                <td class="border px-4 py-2">{{ $surat->tanggal_surat }}</td>
                                <td class="border px-4 py-2">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('surat.show', $surat->id) }}" class="text-blue-600 hover:underline">Lihat</a>
                                        <a href="{{ route('surat.edit', $surat->id) }}" class="text-yellow-600 hover:underline">Edit</a>
                                        <form action="{{ route('surat.destroy', $surat->id) }}" method="POST" onsubmit="return confirm('Yakin ingin hapus surat ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="border px-4 py-2 text-center text-gray-500">Belum ada surat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- CSRF Meta --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- JS for Alert & Search --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('search-input');
            const tableBody = document.getElementById('surat-table-body');

            // Auto-hide alert
            setTimeout(() => {
                const successAlert = document.getElementById('alert-success');
                if (successAlert) successAlert.style.display = 'none';
            }, 3000);

            // AJAX Search
            searchInput.addEventListener('input', async function () {
                const keyword = this.value;

                try {
                    const response = await fetch(`/search-surat?keyword=${encodeURIComponent(keyword)}`);
                    const result = await response.json();

                    tableBody.innerHTML = '';

                    if (result.data.length === 0) {
                        tableBody.innerHTML = `<tr><td colspan="5" class="border px-4 py-2 text-center text-gray-500">Tidak ada hasil.</td></tr>`;
                        return;
                    }

                    result.data.forEach((surat, index) => {
                        let row = `
                            <tr class="hover:bg-gray-50">
                                <td class="border px-4 py-2 text-center">${index + 1}</td>
                                <td class="border px-4 py-2">${surat.no_surat}</td>
                                <td class="border px-4 py-2">${surat.judul}</td>
                                <td class="border px-4 py-2">${surat.tanggal_surat}</td>
                                <td class="border px-4 py-2">
                                    <div class="flex space-x-2">
                                        <a href="/surat/${surat.id}" class="text-blue-600 hover:underline">Lihat</a>
                                        <a href="/surat/${surat.id}/edit" class="text-yellow-600 hover:underline">Edit</a>
                                        <form action="/surat/${surat.id}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin hapus surat ini?')">
                                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>`;
                        tableBody.innerHTML += row;
                    });
                } catch (error) {
                    console.error('Gagal memuat data:', error);
                }
            });
        });
    </script>
</x-app-layout>
