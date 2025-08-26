<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Dashboard - {{ Auth::user()->role }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6">
                Selamat datang, {{ Auth::user()->name }}! <br>
                Anda login sebagai <strong>{{ Auth::user()->role }}</strong>
            </div>
        </div>
    </div>
</x-app-layout>
