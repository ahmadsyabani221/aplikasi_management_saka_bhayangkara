<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profil Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Form Ubah Nama dan Tampilkan Email --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <section>
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">Informasi Profil</h2>
                        <p class="mt-1 text-sm text-gray-600">
                            Anda hanya dapat mengubah nama. Email hanya dapat diubah oleh Super Admin.
                        </p>
                    </header>

                    @if (session('status') === 'profile-updated')
                        <p class="mt-2 text-sm text-green-600">Profil berhasil diperbarui.</p>
                    @endif

                    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
                        @csrf
                        @method('patch')

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Nama')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                :value="old('name', Auth::user()->name)" required autofocus autocomplete="name" />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <!-- Email (non-editable) -->
                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" name="email" type="email"
                                class="mt-1 block w-full bg-gray-100 cursor-not-allowed" :value="Auth::user()->email" disabled />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Simpan') }}</x-primary-button>
                        </div>
                    </form>
                </section>
            </div>

            {{-- Form Ubah Password --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <section>
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">Ubah Password</h2>
                        <p class="mt-1 text-sm text-gray-600">Pastikan password Anda aman.</p>
                    </header>

                    @include('profile.partials.update-password-form')
                </section>
            </div>

            {{-- Form Hapus Akun --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <section>
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">Hapus Akun</h2>
                        <p class="mt-1 text-sm text-gray-600">Hapus akun secara permanen. Tindakan ini tidak bisa
                            dibatalkan.</p>
                    </header>

                    @include('profile.partials.delete-user-form')
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
