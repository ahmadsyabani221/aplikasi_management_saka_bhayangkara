<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Data Kas
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white shadow p-6 rounded">
            @if ($errors->any())
                <div class="mb-4 text-red-600">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('kas.update', $kas->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', $kas->tanggal) }}"
                        class="w-full border px-3 py-2 rounded" required>
                </div>

                <div class="mb-4">
                    <label class="block">Jenis Transaksi</label>
                    <select name="tipe" class="w-full border px-3 py-2 rounded" required>
                        <option value="masuk" {{ $kas->tipe == 'masuk' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="keluar" {{ $kas->tipe == 'keluar' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block">Jumlah</label>
                    <input type="number" name="jumlah" value="{{ old('jumlah', $kas->jumlah) }}"
                        class="w-full border px-3 py-2 rounded" required>
                </div>

                <div class="mb-4">
                    <label class="block">Keterangan</label>
                    <textarea name="keterangan" rows="3" class="w-full border px-3 py-2 rounded">{{ old('keterangan', $kas->keterangan) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="block font-medium">Upload Bukti (opsional)</label>
                    @if ($kas->file_bukti)
                        <p class="mb-2">File saat ini:
                            <a href="{{ asset('storage/' . $kas->file_bukti) }}" target="_blank"
                                class="text-blue-600 underline">Lihat</a>
                        </p>
                    @endif
                    <input type="file" name="file_bukti" class="w-full border rounded px-3 py-2">
                </div>

                <div class="flex justify-end space-x-2">
                    <a href="{{ route('kas.index') }}"
                        class="px-4 py-2 border border-gray-300 rounded text-gray-700 hover:bg-gray-100">
                        Batal
                    </a>
                    <button type="submit"
                        style="background-color: #2563eb; color: white; padding: 10px 16px; border-radius: 6px; font-weight: bold; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
