@extends('layouts.app')

@section('title', 'Daftar Cafe Indonesia - ' . ($search ? 'Hasil Pencarian: ' . $search : 'Semua Cafe'))
@section('description', 'Daftar lengkap cafe dan tempat ngopi di seluruh Indonesia. Temukan cafe favorit Anda berdasarkan kota, kategori, rating, dan lokasi di Jakarta, Bandung, Surabaya, Yogyakarta, Bali, Medan, Makassar.')

@section('content')
    <!-- Header -->
    <section class="bg-white py-12 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">
                    {{ $search ? 'Hasil Pencarian: ' . $search : 'Daftar Cafe Indonesia' }}
                </h1>
                <p class="text-lg text-slate-600">Temukan cafe dan tempat ngopi terbaik di seluruh Indonesia</p>
            </div>

            <!-- Filters -->
            <div class="bg-slate-50 rounded-xl p-6">
                <form method="GET" action="{{ route('cafes.index') }}" class="grid grid-cols-1 md:grid-cols-6 gap-4">
                    <div class="md:col-span-2">
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari nama cafe atau area..."
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 text-slate-900 placeholder-slate-500 focus:ring-2 focus:ring-amber-400 focus:border-transparent"
                        >
                    </div>
                    <select name="kota" class="px-4 py-3 rounded-lg border border-slate-300 text-slate-900 focus:ring-2 focus:ring-amber-400 focus:border-transparent">
                        <option value="">Semua Kota</option>
                        @foreach($kotas as $k)
                            <option value="{{ $k }}" {{ $kota == $k ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                    <select name="kategori" class="px-4 py-3 rounded-lg border border-slate-300 text-slate-900 focus:ring-2 focus:ring-amber-400 focus:border-transparent">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat }}" {{ $kategori == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                    <select name="rating" class="px-4 py-3 rounded-lg border border-slate-300 text-slate-900 focus:ring-2 focus:ring-amber-400 focus:border-transparent">
                        <option value="">Semua Rating</option>
                        <option value="4.5" {{ $rating == '4.5' ? 'selected' : '' }}>4.5+ ⭐</option>
                        <option value="4.0" {{ $rating == '4.0' ? 'selected' : '' }}>4.0+ ⭐</option>
                        <option value="3.5" {{ $rating == '3.5' ? 'selected' : '' }}>3.5+ ⭐</option>
                    </select>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                            Filter
                        </button>
                        @if($search || $kota || $kategori || $rating)
                            <a href="{{ route('cafes.index') }}" class="bg-slate-500 hover:bg-slate-600 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Cafe Grid -->
    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($cafes->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($cafes as $cafe)
                        <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group">
                            <div class="aspect-video bg-slate-200 relative overflow-hidden">
                                <img src="https://maps.googleapis.com/maps/api/staticmap?center={{ $cafe->latitude }},{{ $cafe->longitude }}&zoom=16&size=400x300&maptype=roadmap&markers=color:red%7C{{ $cafe->latitude }},{{ $cafe->longitude }}&key={{ env('GOOGLE_MAPS_API_KEY') }}" alt="Lokasi {{ $cafe->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy" onerror="this.src='https://picsum.photos/400/300?random={{ $cafe->id }}&coffee'">
                                <div class="absolute top-3 right-3 bg-white px-2 py-1 rounded-full text-sm font-medium text-slate-900 shadow-sm">
                                    ⭐ {{ number_format($cafe->rating, 1) }}
                                </div>
                            </div>
                            <div class="p-5">
                                <h3 class="text-lg font-semibold text-slate-900 mb-2 line-clamp-2">{{ $cafe->nama }}</h3>
                                <p class="text-slate-600 text-sm mb-3 line-clamp-2">{{ $cafe->alamat }}</p>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                                        {{ $cafe->kategori }}
                                    </span>
                                    <span class="text-sm text-slate-500">{{ $cafe->harga }}</span>
                                </div>
                                <a href="{{ route('cafes.show', $cafe->slug) }}" class="w-full bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-lg font-medium text-sm text-center transition-colors block">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-12">
                    {{ $cafes->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <div class="text-slate-400 mb-6">
                        <svg class="w-20 h-20 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-medium text-slate-900 mb-2">Tidak ada cafe ditemukan</h3>
                    <p class="text-slate-600 mb-6">Coba ubah kriteria pencarian atau filter Anda.</p>
                    <a href="{{ route('cafes.index') }}" class="bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                        Lihat Semua Cafe
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection