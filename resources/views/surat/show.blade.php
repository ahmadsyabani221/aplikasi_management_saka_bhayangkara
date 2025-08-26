<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Detail Surat</h2>
    </x-slot>

    <div class="p-6 max-w-4xl mx-auto bg-white rounded shadow">
        <div class="space-y-2">
            <p><strong>No Surat:</strong> {{ $surat->no_surat }}</p>
            <p><strong>Judul:</strong> {{ $surat->judul }}</p>
            <p><strong>Tanggal:</strong> {{ $surat->tanggal_surat }}</p>
            <p><strong>Tujuan:</strong> {{ $surat->tujuan }}</p>
            <p><strong>Perihal:</strong> {{ $surat->perihal }}</p>
            <p><strong>Ditandatangani oleh:</strong> {{ $surat->ditandatangani_oleh ?? '-' }}</p>
            <p><strong>Isi Surat:</strong></p>
            <div class="p-3 border rounded bg-gray-50 whitespace-pre-wrap">{{ $surat->isi }}</div>

            @if ($surat->file_pdf)
                <p class="mt-4">
                    <strong>Lampiran PDF:</strong>
                    <a href="{{ asset('storage/' . $surat->file_pdf) }}" target="_blank" class="text-blue-600 hover:underline">Lihat File</a>
                </p>
            @endif
        </div>

        <div class="mt-4">
            <a href="{{ route('surat.index') }}" class="text-gray-600 hover:underline">← Kembali ke daftar</a>
        </div>
    </div>
</x-app-layout>
