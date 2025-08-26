<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Ajukan Surat Baru</h2>
    </x-slot>

    <div class="p-6 max-w-3xl mx-auto bg-white rounded shadow">
        <form action="{{ route('pengajuan-surat.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium text-sm text-gray-700">Judul Surat</label>
                <input type="text" name="judul" class="w-full border rounded px-3 py-2 mt-1" required>
            </div>

            <div>
                <label class="block font-medium text-sm text-gray-700">Keperluan</label>
                <textarea name="keperluan" rows="4" class="w-full border rounded px-3 py-2 mt-1" required></textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        style="background-color: #2563eb; color: white; padding: 10px 16px; border-radius: 6px; font-weight: bold; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
                    Kirim Pengajuan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
