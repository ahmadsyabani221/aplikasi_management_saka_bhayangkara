@extends('landing.layout')

@section('title', 'Galeri Kegiatan')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6 text-center">Galeri Kegiatan</h1>

        @if ($galeri->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach ($galeri as $item)
                    <div class="bg-white rounded shadow p-4">
                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}"
                            class="w-full h-48 object-cover rounded mb-4">
                        <h2 class="text-lg font-semibold">{{ $item->judul }}</h2>
                        <p class="text-sm text-gray-600">{{ $item->deskripsi }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-gray-500">Belum ada galeri yang ditambahkan.</p>
        @endif
    </div>
@endsection
