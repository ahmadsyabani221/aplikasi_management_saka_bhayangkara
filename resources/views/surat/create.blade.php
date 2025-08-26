<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Buat Surat Baru</h2>
    </x-slot>

    <div class="p-6 max-w-3xl mx-auto bg-white rounded shadow">
        @if ($errors->any())
            <div class="mb-4 text-red-700 bg-red-100 border border-red-400 px-4 py-3 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('surat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block font-semibold">No Surat</label>
                <input type="text" name="no_surat" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block font-semibold">Judul</label>
                <input type="text" name="judul" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block font-semibold">Tanggal Surat</label>
                <input type="date" name="tanggal_surat" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block font-semibold">Tujuan</label>
                <input type="text" name="tujuan" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block font-semibold">Perihal</label>
                <input type="text" name="perihal" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block font-semibold">Isi Surat</label>
                <textarea name="isi" rows="6" class="w-full border rounded p-2" required></textarea>
            </div>

            <div>
                <label class="block font-semibold">Ditandatangani Oleh</label>
                <input type="text" name="ditandatangani_oleh" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold">Upload File PDF (opsional)</label>
                <input type="file" name="file_pdf" accept="application/pdf" class="w-full">
            </div>

            <div class="pt-4">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan Surat</button>
                <a href="{{ route('surat.index') }}" class="ml-4 text-gray-600 hover:underline">← Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
