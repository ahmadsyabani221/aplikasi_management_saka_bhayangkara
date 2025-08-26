<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Tambah Transaksi Kas
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded shadow">
            @if ($errors->any())
                <div class="mb-4 text-red-600">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('kas.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="block font-medium">Tanggal</label>
                    <input type="date" name="tanggal" class="w-full border rounded px-3 py-2"
                        value="{{ old('tanggal') }}" required>
                </div>

                <div class="mb-4">
                    <label class="block font-medium">Jenis Transaksi</label>
                    <select name="tipe" class="w-full border rounded px-3 py-2" required>
                        <option value="">-- Pilih Jenis --</option>
                        <option value="masuk" {{ old('tipe') === 'masuk' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="keluar" {{ old('tipe') === 'keluar' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block font-medium">Jumlah (Rp)</label>
                    <input type="number" name="jumlah" class="w-full border rounded px-3 py-2"
                        value="{{ old('jumlah') }}" min="0" required>
                </div>

                <div class="mb-4">
                    <label class="block font-medium">Keterangan</label>
                    <textarea name="keterangan" rows="3" class="w-full border rounded px-3 py-2">{{ old('keterangan') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="block font-medium">Upload Bukti (opsional)</label>
                    <input type="file" name="file_bukti" class="w-full border rounded px-3 py-2">
                </div>

                <div class="flex justify-end space-x-2">
                    <a href="{{ route('kas.index') }}"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-100">
                        Batal
                    </a>
                    <button type="submit"
                        style="background-color: #2563eb; color: white; padding: 10px 16px; border-radius: 6px; font-weight: bold; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
