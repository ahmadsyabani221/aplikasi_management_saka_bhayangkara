<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Dashboard Sekretaris
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                Selamat datang, {{ Auth::user()->name }}! Anda login sebagai <strong>{{ Auth::user()->role }}</strong>
            </div>
        </div>
    </div>
</x-app-layout>
