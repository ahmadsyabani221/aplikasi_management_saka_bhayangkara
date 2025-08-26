<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Detail Pengajuan Surat</h2>
    </x-slot>

    <div class="p-6 max-w-3xl mx-auto bg-white rounded shadow">
        {{-- Success Message --}}
        @if (session('success'))
            <div class="mb-4 text-green-600 font-semibold">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-4 text-red-600">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-4">
            <strong>Judul:</strong> {{ $pengajuan->judul }}
        </div>
        <div class="mb-4">
            <strong>Keperluan:</strong> {{ $pengajuan->keperluan }}
        </div>
        <div class="mb-4">
            <strong>Tanggal Pengajuan:</strong> {{ $pengajuan->tanggal_pengajuan }}
        </div>
        <div class="mb-4">
            <strong>Status:</strong> <span class="capitalize">{{ $pengajuan->status }}</span>
        </div>
        <div class="mb-4">
            <strong>Catatan:</strong> {{ $pengajuan->catatan ?? '-' }}
        </div>

        {{-- Tampilkan file jika ada --}}
        @if ($pengajuan->file_surat)
            <div class="mb-4">
                <strong>File Surat:</strong>
                <a href="{{ asset('storage/' . $pengajuan->file_surat) }}" class="text-blue-600 hover:underline" target="_blank">Lihat PDF</a>
            </div>
        @endif

        {{-- Form Acc/Tolak --}}
        @if (in_array(auth()->user()->role, ['super_admin', 'admin', 'sekretaris']) && $pengajuan->status === 'menunggu')
            <form method="POST" action="{{ route('pengajuan-surat.updateStatus', $pengajuan->id) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                {{-- method tidak perlu @method('PUT') karena di route pakai POST --}}
                
                <div>
                    <label class="block font-medium text-sm text-gray-700">Ubah Status</label>
                    <select name="status" id="status" class="w-full border rounded px-3 py-2 mt-1" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="disetujui" {{ old('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak" {{ old('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    @error('status')
                        <div class="text-sm text-red-500 mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-sm text-gray-700">Catatan</label>
                    <textarea name="catatan" rows="3" class="w-full border rounded px-3 py-2 mt-1">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <div class="text-sm text-red-500 mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Upload file hanya jika disetujui --}}
                <div id="uploadPDF" style="display: none;">
                    <label class="block font-medium text-sm text-gray-700">Upload File Surat (PDF)</label>
                    <input type="file" name="file_surat" accept="application/pdf" class="mt-1 border px-3 py-2 rounded w-full">
                    @error('file_surat')
                        <div class="text-sm text-red-500 mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        style="background-color: #2563eb; color: white; padding: 10px 16px; border-radius: 6px; font-weight: bold;">
                        Simpan
                    </button>
                </div>
            </form>

            {{-- Script untuk menampilkan input PDF jika status disetujui --}}
            <script>
                document.getElementById('status').addEventListener('change', function () {
                    let fileField = document.getElementById('uploadPDF');
                    fileField.style.display = this.value === 'disetujui' ? 'block' : 'none';
                });
            </script>
        @endif
    </div>
</x-app-layout>
