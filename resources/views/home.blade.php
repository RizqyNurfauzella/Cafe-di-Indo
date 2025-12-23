@extends('layouts.app')

@section('title', 'Direktori Cafe Indonesia - Temukan Tempat Ngopi Terbaik')
@section('description', 'Temukan cafe dan tempat ngopi terbaik di seluruh Indonesia. Direktori lengkap dengan rating, fasilitas, dan lokasi di Jakarta, Bandung, Surabaya, Yogyakarta, Bali, Medan, Makassar.')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white py-24 overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0 animate-pulse" style="background-image: radial-gradient(circle at 25% 25%, rgba(251, 191, 36, 0.15) 0%, transparent 50%), radial-gradient(circle at 75% 75%, rgba(251, 191, 36, 0.15) 0%, transparent 50%);"></div>
        </div>

        <!-- Floating Elements -->
        <div class="absolute top-20 left-10 w-20 h-20 bg-amber-500/20 rounded-full blur-xl animate-bounce"></div>
        <div class="absolute bottom-20 right-10 w-32 h-32 bg-amber-400/10 rounded-full blur-2xl animate-pulse"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center animate-fade-in-up">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 bg-amber-500/10 border border-amber-500/20 rounded-full px-4 py-2 mb-8 backdrop-blur-sm animate-fade-in">
                    <svg class="w-4 h-4 text-amber-400 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span class="text-sm font-medium text-amber-400">Direktori Cafe Terbaik Indonesia</span>
                </div>

                <!-- Main Title -->
                <h1 class="text-5xl md:text-7xl font-bold mb-6 bg-gradient-to-r from-white via-amber-100 to-amber-200 bg-clip-text text-transparent animate-slide-up">
                    Ngopi di <span class="text-amber-400 animate-pulse">Indonesia</span>
                </h1>

                <p class="text-xl md:text-2xl text-slate-300 mb-12 max-w-4xl mx-auto leading-relaxed animate-fade-in-up animation-delay-200">
                    Temukan tempat ngopi terbaik di seluruh Indonesia menggunakan data dari OpenStreetMap. Peta interaktif menampilkan lokasi cafe di seluruh Indonesia.
                </p>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-20 bg-gradient-to-b from-white to-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-fade-in-up">
                <div class="inline-flex items-center gap-2 bg-slate-100 border border-slate-200 rounded-full px-4 py-2 mb-6">
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                    </svg>
                    <span class="text-sm font-medium text-slate-700">Interactive Map</span>
                </div>

                <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-6">Temukan Cafe Terdekat</h2>
                <p class="text-xl text-slate-600 mb-10 max-w-3xl mx-auto">
                    Jelajahi lokasi cafe di seluruh Indonesia dengan peta interaktif. Klik "Temukan Lokasi Saya" untuk melihat cafe di sekitar Anda.
                </p>

                <!-- Location Button -->
                <div class="mb-8">
                    <button id="locate-btn" class="btn-primary bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white px-8 py-4 rounded-2xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-xl hover:shadow-2xl flex items-center gap-3 mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Temukan Lokasi Saya
                    </button>
                    <p id="location-status" class="text-sm text-slate-500 mt-4 transition-colors duration-300"></p>
                </div>
            </div>

            <!-- Map Container -->
            <div class="map-container bg-white rounded-3xl overflow-hidden shadow-2xl border border-slate-200 relative">
                <!-- Loading Overlay -->
                <div id="map-loading" class="absolute inset-0 bg-white flex items-center justify-center z-10">
                    <div class="text-center">
                        <div class="w-16 h-16 border-4 border-amber-200 border-t-amber-500 rounded-full animate-spin mx-auto mb-4"></div>
                        <p class="text-slate-600 font-medium">Memuat peta...</p>
                        <p class="text-slate-400 text-sm mt-1">Menampilkan lokasi cafe di Indonesia</p>
                    </div>
                </div>
                <div id="map" class="h-96 md:h-[600px] w-full" data-cafes="{{ $mapCafes->toJson() }}"></div>
            </div>

            <!-- Map Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 text-center animate-fade-in-up">
                    <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-2">{{ $mapCafes->count() }}</h3>
                    <p class="text-slate-600">Cafe Terpopuler</p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 text-center animate-fade-in-up animation-delay-200">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-2">Indonesia</h3>
                    <p class="text-slate-600">Area Coverage</p>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 text-center animate-fade-in-up animation-delay-400">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-2">GPS</h3>
                    <p class="text-slate-600">Real-time Location</p>
                </div>
            </div>
        </div>
    </section>


    {{-- Custom CSS for animations and styling --}}
    <style>
        .user-location-marker {
            background: transparent !important;
            border: none !important;
        }

        /* Custom Animations */
        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slide-up {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fade-in-up 0.8s ease-out forwards;
        }

        .animate-slide-up {
            animation: slide-up 1s ease-out forwards;
        }

        .animate-fade-in {
            animation: fade-in 0.6s ease-out forwards;
        }

        .animation-delay-200 {
            animation-delay: 0.2s;
        }

        .animation-delay-400 {
            animation-delay: 0.4s;
        }

        .animation-delay-600 {
            animation-delay: 0.6s;
        }

        /* Search form focus effects */
        .search-input:focus {
            transform: scale(1.02);
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
        }

        /* Button ripple effect */
        .btn-ripple {
            position: relative;
            overflow: hidden;
        }

        .btn-ripple::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-ripple:active::after {
            width: 300px;
            height: 300px;
        }

        /* Footer link animations */
        .footer-link {
            position: relative;
            transition: all 0.3s ease;
        }

        .footer-link::before {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: linear-gradient(90deg, #fbbf24, #f59e0b);
            transition: width 0.3s ease;
        }

        .footer-link:hover::before {
            width: 100%;
        }

        /* Social media button animations */
        .social-btn {
            position: relative;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .social-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(251, 191, 36, 0.3);
        }

        .social-btn:active {
            transform: translateY(0);
        }

        /* Enhanced card hover effects */
        .cafe-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .cafe-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .cafe-card .image-container {
            overflow: hidden;
        }

        .cafe-card:hover .image-container img {
            transform: scale(1.1);
        }

        /* Smooth loading animation for map */
        .map-container {
            animation: fade-in 0.5s ease-out;
        }

        /* Button hover effects */
        .btn-primary {
            position: relative;
            overflow: hidden;
            transform: translateZ(0);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        /* Staggered animation for cafe cards */
        .cafe-card:nth-child(1) { animation-delay: 0.1s; }
        .cafe-card:nth-child(2) { animation-delay: 0.2s; }
        .cafe-card:nth-child(3) { animation-delay: 0.3s; }
        .cafe-card:nth-child(4) { animation-delay: 0.4s; }
        .cafe-card:nth-child(5) { animation-delay: 0.5s; }
        .cafe-card:nth-child(6) { animation-delay: 0.6s; }
        .cafe-card:nth-child(7) { animation-delay: 0.7s; }
        .cafe-card:nth-child(8) { animation-delay: 0.8s; }

        /* Loading skeleton animation */
        @keyframes pulse-skeleton {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }

        .animate-pulse-skeleton {
            animation: pulse-skeleton 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        /* Smooth scroll behavior */
        html {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>

    {{-- Map JavaScript - Display cafe markers with geolocation --}}
    @verbatim
    <script>
        // Initialize map
        const map = L.map('map').setView([-6.2383, 106.9756], 12); // Center on Bekasi

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map).on('load', function() {
            // Hide loading overlay when map is loaded
            setTimeout(() => {
                const loadingOverlay = document.getElementById('map-loading');
                if (loadingOverlay) {
                    loadingOverlay.style.opacity = '0';
                    setTimeout(() => {
                        loadingOverlay.style.display = 'none';
                    }, 300);
                }
            }, 500);
        });

        // User location marker
        let userMarker = null;
        let userCircle = null;

        // Fetch cafe data from API
        let cafeMarkers = [];

        async function loadCafes() {
            try {
                const response = await fetch('/api/cafes');
                const cafesData = await response.json();

                // Clear existing markers
                cafeMarkers.forEach(marker => map.removeLayer(marker));
                cafeMarkers = [];

                cafesData.forEach(function(cafe) {
                    const marker = L.marker([cafe.latitude, cafe.longitude])
                        .addTo(map)
                        .bindPopup(`
                            <div class="text-center">
                                <h3 class="font-semibold">${cafe.name}</h3>
                                <p class="text-sm text-slate-600 mb-2">${cafe.address || 'Alamat tidak tersedia'}</p>
                            </div>
                        `);
                    cafeMarkers.push(marker);
                });

                // Update stats
                const statElements = document.querySelectorAll('.text-slate-900.mb-2');
                if (statElements.length > 0) {
                    statElements[0].textContent = cafesData.length;
                }

            } catch (error) {
                console.error('Error loading cafes:', error);
            }
        }

        // Load cafes on page load
        loadCafes();

        // Geolocation functionality
        const locateBtn = document.getElementById('locate-btn');
        const locationStatus = document.getElementById('location-status');

        locateBtn.addEventListener('click', function() {
            if (!navigator.geolocation) {
                locationStatus.textContent = 'Geolocation tidak didukung oleh browser ini';
                locationStatus.className = 'text-sm text-red-500 mt-2';
                return;
            }

            locationStatus.textContent = 'Mencari lokasi Anda...';
            locationStatus.className = 'text-sm text-blue-500 mt-2';

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    const accuracy = position.coords.accuracy;

                    // Remove existing user marker and circle
                    if (userMarker) {
                        map.removeLayer(userMarker);
                    }
                    if (userCircle) {
                        map.removeLayer(userCircle);
                    }

                    // Add user location marker
                    userMarker = L.marker([lat, lng], {
                        icon: L.divIcon({
                            className: 'user-location-marker',
                            html: '<div style="background-color: #3b82f6; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 10px rgba(59, 130, 246, 0.5);"></div>',
                            iconSize: [20, 20],
                            iconAnchor: [10, 10]
                        })
                    })
                    .addTo(map)
                    .bindPopup('<strong>Lokasi Anda</strong><br>Ini adalah posisi Anda saat ini')
                    .openPopup();

                    // Add accuracy circle
                    userCircle = L.circle([lat, lng], {
                        color: '#3b82f6',
                        fillColor: '#3b82f6',
                        fillOpacity: 0.1,
                        radius: accuracy
                    }).addTo(map);

                    // Center map on user location
                    map.setView([lat, lng], 15);

                    locationStatus.textContent = `Lokasi ditemukan! Akurasi: ±${Math.round(accuracy)} meter`;
                    locationStatus.className = 'text-sm text-green-500 mt-2';
                },
                function(error) {
                    let errorMessage = '';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage = 'Akses lokasi ditolak. Izinkan akses lokasi di browser Anda.';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage = 'Informasi lokasi tidak tersedia.';
                            break;
                        case error.TIMEOUT:
                            errorMessage = 'Waktu pencarian lokasi habis.';
                            break;
                        default:
                            errorMessage = 'Terjadi kesalahan saat mencari lokasi.';
                            break;
                    }
                    locationStatus.textContent = errorMessage;
                    locationStatus.className = 'text-sm text-red-500 mt-2';
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 300000 // 5 minutes
                }
            );
        });

        // Set animation delays for cafe cards
        document.addEventListener('DOMContentLoaded', function() {
            const cafeCards = document.querySelectorAll('.cafe-card');
            cafeCards.forEach((card, index) => {
                const delay = (index % 8 + 1) * 0.1; // Cycle through 0.1s to 0.8s
                card.style.animationDelay = delay + 's';
            });
        });
    </script>
    @endverbatim
@endsection