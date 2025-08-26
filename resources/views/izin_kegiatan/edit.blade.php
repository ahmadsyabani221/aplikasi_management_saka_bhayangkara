<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Izin Kegiatan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('izin_kegiatan.update', $izin_kegiatan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Nama Kegiatan</label>
                        <input type="text" name="nama_kegiatan" value="{{ $izin_kegiatan->nama_kegiatan }}"
                            class="w-full border-gray-300 rounded" required>
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ $izin_kegiatan->tanggal }}"
                            class="w-full border-gray-300 rounded" required>
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Keterangan</label>
                        <textarea name="keterangan" class="w-full border-gray-300 rounded" rows="3">{{ $izin_kegiatan->keterangan }}</textarea>
                    </div>
                    <div class="flex justify-end">
                        <a href="{{ route('izin_kegiatan.index') }}"
                            class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 mr-2">Batal</a>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
