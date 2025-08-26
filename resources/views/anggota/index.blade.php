<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Daftar Anggota
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Pesan Sukses --}}
            @if (session('success'))
                <div id="alert-success"
                    class="mb-4 text-green-600 bg-green-100 border border-green-400 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pesan Error --}}
            @if (session('error'))
                <div id="alert-error" class="mb-4 text-red-600 bg-red-100 border border-red-400 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Pencarian --}}
            <div class="mb-4">
                <input type="text" id="search-input" placeholder="Cari nama anggota..."
                    class="border rounded px-3 py-2 w-1/3">
            </div>

            {{-- Tombol tambah anggota --}}
            @if (in_array(auth()->user()->role, ['super_admin', 'admin', 'sekretaris']))
                <div class="flex justify-end mb-4">
                    <a href="{{ route('anggota.create') }}"
                        style="background-color: #2563eb; color: white; padding: 10px 16px; border-radius: 6px; font-weight: bold; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
                        + Tambah Anggota
                    </a>
                </div>
            @endif

            {{-- Tabel --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-4 py-2">No</th>
                            <th class="border px-4 py-2">Nama</th>
                            <th class="border px-4 py-2">No Anggota</th>
                            <th class="border px-4 py-2">Jenis Kelamin</th>
                            <th class="border px-4 py-2">No HP</th>
                            <th class="border px-4 py-2">Angkatan</th>
                            <th class="border px-4 py-2">Ranting</th>
                            <th class="border px-4 py-2">Status</th>
                            @if (in_array(auth()->user()->role, ['super_admin', 'admin', 'sekretaris', 'bendahara']))
                                <th class="border px-4 py-2">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody id="anggota-table-body">
                        @forelse ($anggotas as $anggota)
                            <tr>
                                <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                                <td class="border px-4 py-2">{{ $anggota->nama }}</td>
                                <td class="border px-4 py-2">{{ $anggota->no_anggota }}</td>
                                <td class="border px-4 py-2">{{ $anggota->jenis_kelamin }}</td>
                                <td class="border px-4 py-2">{{ $anggota->no_hp }}</td>
                                <td class="border px-4 py-2">{{ $anggota->angkatan }}</td>
                                <td class="border px-4 py-2">{{ $anggota->ranting }}</td>
                                <td class="border px-4 py-2 capitalize">
                                    {{ str_replace('_', ' ', $anggota->status_keaktifan) }}</td>
                                @if (in_array(auth()->user()->role, ['super_admin', 'admin', 'sekretaris', 'bendahara']))
                                    <td class="border px-4 py-2">
                                        <a href="{{ route('anggota.edit', $anggota) }}"
                                            class="text-blue-500 hover:underline mr-2">Edit</a>
                                        @if (auth()->user()->role === 'super_admin')
                                            <form action="{{ route('anggota.destroy', $anggota) }}" method="POST"
                                                class="inline-block"
                                                onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-500 hover:underline">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="border px-4 py-2 text-center">Belum ada data anggota.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- CSRF Meta Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- AJAX Search + Alert Auto Close --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search-input');
            const tableBody = document.getElementById('anggota-table-body');
            const userRole = "{{ auth()->user()->role }}";
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Auto-hide alert
            setTimeout(() => {
                const successAlert = document.getElementById('alert-success');
                const errorAlert = document.getElementById('alert-error');
                if (successAlert) successAlert.style.display = 'none';
                if (errorAlert) errorAlert.style.display = 'none';
            }, 3000);

            // AJAX Search
            searchInput.addEventListener('input', async function() {
                const keyword = this.value;

                try {
                    const response = await fetch(
                        `/search-anggota?keyword=${encodeURIComponent(keyword)}`);
                    const result = await response.json();

                    tableBody.innerHTML = '';

                    if (result.data.length === 0) {
                        tableBody.innerHTML =
                            `<tr><td colspan="9" class="border px-4 py-2 text-center">Tidak ada hasil.</td></tr>`;
                        return;
                    }

                    result.data.forEach((anggota, index) => {
                        let row =
                            `
                            <tr>
                                <td class="border px-4 py-2">${index + 1}</td>
                                <td class="border px-4 py-2">${anggota.nama}</td>
                                <td class="border px-4 py-2">${anggota.no_anggota ?? '-'}</td>
                                <td class="border px-4 py-2">${anggota.jenis_kelamin ?? '-'}</td>
                                <td class="border px-4 py-2">${anggota.no_hp ?? '-'}</td>
                                <td class="border px-4 py-2">${anggota.angkatan ?? '-'}</td>
                                <td class="border px-4 py-2">${anggota.ranting ?? '-'}</td>
                                <td class="border px-4 py-2">${(anggota.status_keaktifan ?? '-').replace('_', ' ')}</td>`;

                        if (['super_admin', 'admin', 'sekretaris', 'bendahara'].includes(
                                userRole)) {
                            row +=
                                `
                                <td class="border px-4 py-2">
                                    <a href="/anggota/${anggota.id}/edit" class="text-blue-500 hover:underline mr-2">Edit</a>`;
                            if (userRole === 'super_admin') {
                                row += `
                                    <form action="/anggota/${anggota.id}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                        <input type="hidden" name="_token" value="${csrfToken}">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                                    </form>`;
                            }
                            row += `</td>`;
                        }

                        row += `</tr>`;
                        tableBody.innerHTML += row;
                    });
                } catch (error) {
                    console.error('Gagal memuat data:', error);
                }
            });
        });
    </script>
</x-app-layout>
