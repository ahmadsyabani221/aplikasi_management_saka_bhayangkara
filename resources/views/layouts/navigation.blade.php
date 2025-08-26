@php
    $user = Auth::user();
    $anggota = $user->anggota;
    $dataTidakLengkap = !$anggota || !$anggota->jabatan || !$anggota->golongan || !$anggota->agama;
    $batasiAkses = $user->role === 'user' && $dataTidakLengkap;
@endphp

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- BAGIAN KIRI: Logo, Dashboard, dan Menu -->
            <div class="flex items-center space-x-8">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Dashboard -->
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-nav-link>

                @unless ($batasiAkses)
                    <!-- Manajemen -->
                    @unless ($user->role === 'user')
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700">
                                Manajemen
                                <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.23 7.21a.75.75 0 011.06.02L10 10.95l3.71-3.72a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute mt-2 bg-white border rounded shadow-md z-50">
                                <x-nav-link :href="route('anggota.index')" :active="request()->routeIs('anggota.*')" class="block px-4 py-2">
                                    {{ __('Anggota') }}
                                </x-nav-link>
                                @if ($user->role === 'super_admin')
                                    <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="block px-4 py-2">
                                        {{ __('Kelola User') }}
                                    </x-nav-link>
                                @endif
                            </div>
                        </div>
                    @endunless

                    <!-- Surat -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open"
                            class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700">
                            Surat
                            <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.23 7.21a.75.75 0 011.06.02L10 10.95l3.71-3.72a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false"
                            class="absolute mt-2 bg-white border rounded shadow-md z-50">
                            @if (in_array($user->role, ['super_admin', 'admin', 'sekretaris']))
                                <x-nav-link :href="route('surat.index')" :active="request()->routeIs('surat.*')" class="block px-4 py-2">
                                    {{ __('Surat') }}
                                </x-nav-link>
                            @endif
                            <x-nav-link :href="route('pengajuan-surat.index')" :active="request()->routeIs('pengajuan-surat.*')" class="block px-4 py-2">
                                {{ __('Pengajuan Surat') }}
                            </x-nav-link>
                        </div>
                    </div>

                    <!-- Keuangan -->
                    @if (in_array($user->role, ['super_admin', 'bendahara']))
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700">
                                Keuangan
                                <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.23 7.21a.75.75 0 011.06.02L10 10.95l3.71-3.72a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute mt-2 bg-white border rounded shadow-md z-50">
                                <x-nav-link :href="route('kas.index')" :active="request()->routeIs('kas.*')" class="block px-4 py-2">
                                    {{ __('Data Kas') }}
                                </x-nav-link>
                            </div>
                        </div>
                    @endif

                    <!-- Galeri -->
                    @if (in_array($user->role, ['super_admin', 'admin']))
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700">
                                Galeri
                                <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.23 7.21a.75.75 0 011.06.02L10 10.95l3.71-3.72a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute mt-2 bg-white border rounded shadow-md z-50">
                                <x-nav-link :href="route('galeri.index')" :active="request()->routeIs('galeri.*')" class="block px-4 py-2">
                                    {{ __('Kelola Galeri') }}
                                </x-nav-link>
                            </div>
                        </div>
                    @endif

                    <!-- Kegiatan -->
                    @if (in_array($user->role, ['super_admin', 'admin', 'sekretaris']))
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700">
                                Kegiatan
                                <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.23 7.21a.75.75 0 011.06.02L10 10.95l3.71-3.72a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute mt-2 bg-white border rounded shadow-md z-50">
                                <x-nav-link :href="route('kegiatan.index')" :active="request()->routeIs('kegiatan.*')" class="block px-4 py-2">
                                    {{ __('Kelola Kegiatan') }}
                                </x-nav-link>
                                <x-nav-link :href="route('absensi_kegiatan.index')" :active="request()->routeIs('absensi_kegiatan.*')" class="block px-4 py-2">
                                    {{ __('Absensi Kegiatan') }}
                                </x-nav-link>
                                <x-nav-link :href="route('izin_kegiatan.index')" :active="request()->routeIs('izin_kegiatan.*')" class="block px-4 py-2">
                                    {{ __('Izin Kegiatan') }}
                                </x-nav-link>
                            </div>
                        </div>
                    @endif
                @endunless
            </div>

            <!-- BAGIAN KANAN: Profil -->
            <div class="flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-500 hover:text-gray-700">
                            <div>{{ $user->name }}</div>
                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.23 7.21a.75.75 0 011.06.02L10 10.95l3.71-3.72a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.anggota')">
                            {{ __('Profil Saya') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link href="{{ route('logout') }}"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

        </div>
    </div>
</nav>
