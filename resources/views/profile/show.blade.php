<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">
            Profil Saya
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto bg-white shadow p-6 rounded">
            <table class="w-full table-auto">
                <tr><td class="font-bold w-1/3">No Anggota</td><td>{{ $anggota->no_anggota ?? '-' }}</td></tr>
                <tr><td class="font-bold w-1/3">Nama</td><td>{{ $anggota->nama }}</td></tr>
                <tr><td class="font-bold">Tempat Lahir</td><td>{{ $anggota->tempat_lahir ?? '-' }}</td></tr>
                <tr><td class="font-bold">Tanggal Lahir</td><td>{{ $anggota->tanggal_lahir ?? '-' }}</td></tr>
                <tr><td class="font-bold">Jenis Kelamin</td><td>{{ $anggota->jenis_kelamin }}</td></tr>
                <tr><td class="font-bold">Golongan Darah</td><td>{{ $anggota->golongan_darah ?? '-' }}</td></tr>
                <tr><td class="font-bold">Alamat</td><td>{{ $anggota->alamat ?? '-' }}</td></tr>
                <tr><td class="font-bold">No HP</td><td>{{ $anggota->no_hp ?? '-' }}</td></tr>
                <tr><td class="font-bold">Asal Sekolah</td><td>{{ $anggota->asal_sekolah ?? '-' }}</td></tr>
                <tr><td class="font-bold">Ranting</td><td>{{ $anggota->ranting ?? '-' }}</td></tr>
                <tr><td class="font-bold">Riwayat Penyakit</td><td>{{ $anggota->riwayat_penyakit ?? '-' }}</td></tr>
            </table>
        </div>
    </div>
</x-app-layout>
