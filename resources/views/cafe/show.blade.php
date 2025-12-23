@extends('layouts.app')

@section('title', $cafe->nama . ' - Cafe di Bekasi')
@section('description', 'Detail cafe ' . $cafe->nama . ' di Bekasi')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-8">
            <!-- Cafe Image -->
            <div class="mb-6">
                <img src="https://maps.googleapis.com/maps/api/staticmap?center={{ $cafe->latitude }},{{ $cafe->longitude }}&zoom=16&size=800x400&maptype=roadmap&markers=color:red%7C{{ $cafe->latitude }},{{ $cafe->longitude }}&key=YOUR_GOOGLE_MAPS_API_KEY" alt="Lokasi {{ $cafe->nama }}" class="w-full h-64 object-cover rounded-lg" loading="lazy" onerror="this.src='https://picsum.photos/800/400?random={{ $cafe->id }}&coffee'">
            </div>

            <h1 class="text-3xl font-bold mb-4">{{ $cafe->nama }}</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h2 class="text-xl font-semibold mb-2">Informasi</h2>
                    <p class="text-gray-600 mb-2"><strong>Alamat:</strong> {{ $cafe->alamat }}</p>
                    <p class="text-gray-600 mb-2"><strong>Kategori:</strong> {{ $cafe->kategori }}</p>
                    <p class="text-gray-600 mb-2"><strong>Rating:</strong> ⭐ {{ number_format($cafe->rating, 1) }}</p>
                    <p class="text-gray-600 mb-2"><strong>Jam Buka:</strong> {{ $cafe->jam_buka }}</p>
                    <p class="text-gray-600 mb-2"><strong>Harga:</strong> {{ $cafe->harga }}</p>
                </div>

                <div>
                    <h2 class="text-xl font-semibold mb-2">Deskripsi</h2>
                    <p class="text-gray-700">{{ $cafe->deskripsi }}</p>
                </div>
            </div>

            @if($cafe->fasilitas)
                <div class="mb-6">
                    <h2 class="text-xl font-semibold mb-2">Fasilitas</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach($cafe->fasilitas as $fasilitas)
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">{{ $fasilitas }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="flex gap-4">
                <a href="https://www.google.com/maps/dir/?api=1&destination={{ $cafe->latitude }},{{ $cafe->longitude }}"
                   target="_blank"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium">
                    🗺️ Arahkan ke Lokasi
                </a>
                <a href="{{ route('cafes.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium">
                    ← Kembali ke Daftar Cafe
                </a>
            </div>
        </div>
    </div>
</div>
@endsection