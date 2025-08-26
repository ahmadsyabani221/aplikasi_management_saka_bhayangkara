<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Pribadi Anggota') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow rounded">
                <form action="{{ route('profile.anggota.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nama Lengkap --}}
                    <div class="mb-4">
                        <x-input-label for="nama" :value="__('Nama Lengkap')" />
                        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full"
                            :value="old('nama', $anggota->nama ?? '')" required />
                        <x-input-error :messages="$errors->get('nama')" class="mt-1" />
                    </div>

                    {{-- Tempat Lahir --}}
                    <div class="mb-4">
                        <x-input-label for="tempat_lahir" :value="__('Tempat Lahir')" />
                        <x-text-input id="tempat_lahir" name="tempat_lahir" type="text" class="mt-1 block w-full"
                            :value="old('tempat_lahir', $anggota->tempat_lahir ?? '')" required />
                        <x-input-error :messages="$errors->get('tempat_lahir')" class="mt-1" />
                    </div>

                    {{-- Tanggal Lahir --}}
                    <div class="mb-4">
                        <x-input-label for="tanggal_lahir" :value="__('Tanggal Lahir')" />
                        <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="mt-1 block w-full"
                            :value="old('tanggal_lahir', $anggota->tanggal_lahir ?? '')" required />
                        <x-input-error :messages="$errors->get('tanggal_lahir')" class="mt-1" />
                    </div>

                    {{-- Jabatan --}}
                    <div class="mb-4">
                        <x-input-label for="jabatan" :value="__('Jabatan')" />

                        @if (Auth::user()->role !== 'user')
                            {{-- Bisa edit untuk admin dan super_admin --}}
                            <x-text-input id="jabatan" name="jabatan" type="text" class="mt-1 block w-full"
                                :value="old('jabatan', $anggota->jabatan ?? '')" required />
                        @else
                            {{-- Readonly untuk user biasa --}}
                            <input type="text" disabled class="mt-1 block w-full bg-gray-100 border-gray-300"
                                value="{{ $anggota->jabatan }}">
                            <input type="hidden" name="jabatan" value="{{ $anggota->jabatan }}">
                        @endif

                        <x-input-error :messages="$errors->get('jabatan')" class="mt-1" />
                    </div>


                    {{-- Golongan --}}
                    <div class="mb-4">
                        <x-input-label for="golongan" :value="__('Golongan')" />
                        <x-text-input id="golongan" name="golongan" type="text" class="mt-1 block w-full"
                            :value="old('golongan', $anggota->golongan ?? '')" required />
                        <x-input-error :messages="$errors->get('golongan')" class="mt-1" />
                    </div>

                    {{-- Agama --}}
                    <div class="mb-4">
                        <x-input-label for="agama" :value="__('Agama')" />
                        <x-text-input id="agama" name="agama" type="text" class="mt-1 block w-full"
                            :value="old('agama', $anggota->agama ?? '')" required />
                        <x-input-error :messages="$errors->get('agama')" class="mt-1" />
                    </div>

                    {{-- Golongan Darah --}}
                    <div class="mb-4">
                        <x-input-label for="golongan_darah" :value="__('Golongan Darah')" />
                        <x-text-input id="golongan_darah" name="golongan_darah" type="text" class="mt-1 block w-full"
                            :value="old('golongan_darah', $anggota->golongan_darah ?? '')" />
                        <x-input-error :messages="$errors->get('golongan_darah')" class="mt-1" />
                    </div>

                    {{-- Ranting --}}
                    <div class="mb-4">
                        <x-input-label for="ranting" :value="__('Ranting')" />
                        <select id="ranting" name="ranting" class="mt-1 block w-full border-gray-300 rounded">
                            @php
                                $rantingList = [
                                    'Penjaringan',
                                    'Pademangan',
                                    'Tanjung Priok',
                                    'Kelapa Gading',
                                    'Koja',
                                    'Cilincing',
                                ];
                            @endphp
                            @foreach ($rantingList as $ranting)
                                <option value="{{ $ranting }}"
                                    {{ old('ranting', $anggota->ranting ?? '') === $ranting ? 'selected' : '' }}>
                                    {{ $ranting }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('ranting')" class="mt-1" />
                    </div>

                    {{-- Alamat --}}
                    <div class="mb-4">
                        <x-input-label for="alamat" :value="__('Alamat Lengkap')" />
                        <textarea id="alamat" name="alamat" rows="3" class="mt-1 block w-full rounded">{{ old('alamat', $anggota->alamat ?? '') }}</textarea>
                        <x-input-error :messages="$errors->get('alamat')" class="mt-1" />
                    </div>

                    <!-- Status Keaktifan -->
                    <div class="mt-4">
                        <x-input-label for="status_keaktifan" value="Status Keaktifan" />

                        @if (Auth::user()->role !== 'user')
                            <select id="status_keaktifan" name="status_keaktifan" class="block mt-1 w-full">
                                <option value="aktif" {{ $anggota->status_keaktifan === 'aktif' ? 'selected' : '' }}>
                                    Aktif</option>
                                <option value="tidak aktif"
                                    {{ $anggota->status_keaktifan === 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif
                                </option>
                            </select>
                        @else
                            <input type="text" disabled class="block mt-1 w-full bg-gray-100 border-gray-300"
                                value="{{ ucfirst($anggota->status_keaktifan) }}">
                            <input type="hidden" name="status_keaktifan" value="{{ $anggota->status_keaktifan }}">
                        @endif

                        <x-input-error :messages="$errors->get('status_keaktifan')" class="mt-2" />
                    </div>

                    {{-- Submit --}}
                    <div class="mt-6">
                        <x-primary-button>{{ __('Simpan Data Pribadi') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
