@php
    $isSuperAdmin = Auth::user()->role === 'super_admin';
@endphp

<section x-data="{ editMode: false }">
    <header>
        <h2 class="text-lg font-medium text-gray-900">Informasi Akun</h2>
        <p class="mt-1 text-sm text-gray-600">Perbarui nama dan email akun Anda.</p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- Nama -->
        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :disabled="!editMode"
                x-bind:class="{ 'bg-gray-100': !editMode }" value="{{ old('name', auth()->user()->name) }}" required
                autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email" />
            @if ($isSuperAdmin)
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :disabled="!editMode"
                    x-bind:class="{ 'bg-gray-100': !editMode }" value="{{ old('email', auth()->user()->email) }}"
                    required />
            @else
                <x-text-input id="email" type="email" class="mt-1 block w-full bg-gray-100"
                    value="{{ auth()->user()->email }}" disabled />
                <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                <p class="text-sm text-gray-500 mt-1">Email hanya dapat diubah oleh Super Admin.</p>
            @endif
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <!-- Tombol -->
        <div class="flex items-center gap-4">
            <template x-if="!editMode">
                <x-primary-button type="button" x-on:click="editMode = true">Edit</x-primary-button>
            </template>

            <template x-if="editMode">
                <div class="flex gap-4">
                    <x-primary-button type="submit">Simpan</x-primary-button>
                    <x-secondary-button type="button" x-on:click="editMode = false; window.location.reload()">
                        Batal
                    </x-secondary-button>
                </div>
            </template>
        </div>
    </form>
</section>
