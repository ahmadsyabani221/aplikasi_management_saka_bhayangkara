<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Kas
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            {{-- Tombol Tambah Transaksi --}}
            <div class="mb-4 flex justify-between items-center">
                <a href="{{ route('kas.create') }}"
                    style="background-color: #2563eb; color: white; padding: 10px 16px; border-radius: 6px; font-weight: bold; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
                    + Tambah Transaksi
                </a>

                @php
                    $totalKas = $kasItems->sum(fn($item) => $item->tipe === 'masuk' ? $item->jumlah : -$item->jumlah);
                @endphp
                <span class="text-sm">
                    <strong>Total Saldo Kas:</strong>
                    <span class="font-semibold text-green-600">Rp {{ number_format($totalKas, 0, ',', '.') }}</span>
                </span>
            </div>

            {{-- Tabel Data Kas --}}
            <div class="bg-white shadow rounded overflow-x-auto">
                <table class="table-auto w-full text-sm text-left border border-gray-200">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="border px-3 py-2">No</th>
                            <th class="border px-3 py-2">Tanggal</th>
                            <th class="border px-3 py-2">Tipe</th>
                            <th class="border px-3 py-2">Jumlah</th>
                            <th class="border px-3 py-2">Keterangan</th>
                            <th class="border px-3 py-2">Bukti</th>
                            <th class="border px-3 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kasItems as $index => $item)
                            <tr class="hover:bg-gray-50">
                                <td class="border px-3 py-2">{{ $index + 1 }}</td>
                                <td class="border px-3 py-2">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                </td>
                                <td class="border px-3 py-2 capitalize">{{ $item->tipe }}</td>
                                <td class="border px-3 py-2">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                <td class="border px-3 py-2">{{ $item->keterangan ?? '-' }}</td>
                                <td class="border px-3 py-2">
                                    @if ($item->file_bukti)
                                        <a href="{{ asset('storage/' . $item->file_bukti) }}" target="_blank"
                                            class="text-blue-600 underline">Lihat</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="border px-3 py-2">
                                    <div class="flex justify-center items-center gap-4">
                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('kas.edit', $item->id) }}"
                                            style="background-color: #facc15; color: black; padding: 8px 14px; border-radius: 6px; font-weight: bold; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
                                            Edit
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('kas.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                style="background-color: #dc2626; color: white; padding: 8px 14px; border-radius: 6px; font-weight: bold; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="border px-3 py-4 text-center text-gray-500">
                                    Belum ada data kas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
