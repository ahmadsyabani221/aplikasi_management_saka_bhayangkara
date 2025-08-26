<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Dashboard User
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- Ucapan Selamat Datang -->
                <p>
                    Selamat datang, {{ Auth::user()->name }}! Anda login sebagai
                    <strong>{{ Auth::user()->role }}</strong>
                </p>

                <!-- Peringatan jika data belum lengkap -->
                @php
                    $anggota = Auth::user()->anggota;
                    $fields = ['no_anggota', 'jabatan', 'golongan', 'agama', 'golongan_darah', 'alamat'];
                    $belumLengkap = collect($fields)->filter(fn($field) => empty($anggota?->$field));
                @endphp

                @if ($belumLengkap->isNotEmpty())
                    <div class="mt-4 p-4 bg-yellow-100 text-yellow-800 rounded">
                        <strong>⚠ Data pribadi Anda belum lengkap.</strong><br>
                        Silakan lengkapi data di menu <a href="{{ route('profile.anggota') }}"
                            class="underline text-blue-600">Profil</a>.
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
