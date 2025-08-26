<table class="w-full table-auto border-collapse">
    <thead>
        <tr class="bg-gray-100">
            <th class="border px-4 py-2">No</th>
            <th class="border px-4 py-2">Nama</th>
            <th class="border px-4 py-2">No Anggota</th>
            <th class="border px-4 py-2">Jenis Kelamin</th>
            <th class="border px-4 py-2">No HP</th>
            <th class="border px-4 py-2">Angkatan</th>
            <th class="border px-4 py-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($anggotas as $anggota)
            <tr>
                <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                <td class="border px-4 py-2">{{ $anggota->nama }}</td>
                <td class="border px-4 py-2">{{ $anggota->no_anggota }}</td>
                <td class="border px-4 py-2">{{ $anggota->jenis_kelamin }}</td>
                <td class="border px-4 py-2">{{ $anggota->no_hp }}</td>
                <td class="border px-4 py-2">{{ $anggota->angkatan }}</td>
                <td class="border px-4 py-2">
                    @if (auth()->user()->role === 'super_admin' || auth()->user()->role === 'admin')
                        <a href="{{ route('anggota.edit', $anggota) }}" class="text-blue-500 hover:underline mr-2">Edit</a>

                        <form action="{{ route('anggota.destroy', $anggota) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                        </form>
                    @else
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="border px-4 py-2 text-center">Belum ada data anggota.</td>
            </tr>
        @endforelse
    </tbody>
</table>
