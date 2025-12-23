<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Direktori Cafe Indonesia') - Temukan Tempat Ngopi Terbaik</title>

    <!-- SEO Meta Tags -->
    <meta name="description" content="@yield('description', 'Temukan tempat ngopi terbaik di seluruh Indonesia. Direktori lengkap cafe, kedai kopi, dan tempat nongkrong favorit dengan rating, fasilitas, dan lokasi di Jakarta, Bandung, Surabaya, Yogyakarta, Bali, Medan, Makassar.')">
    <meta name="keywords" content="cafe indonesia, tempat ngopi, kedai kopi, nongkrong, direktori cafe, jakarta, bandung, surabaya, yogyakarta, bali, medan, makassar">

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('title', 'Direktori Cafe Indonesia')">
    <meta property="og:description" content="@yield('description', 'Temukan tempat ngopi terbaik di seluruh Indonesia')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Navigation Enhancements */
        .nav-link {
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #fbbf24, #f59e0b);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::before {
            width: 100%;
        }

        /* Mobile menu animation */
        #mobile-menu {
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Search input focus enhancement */
        #nav-search:focus {
            transform: scale(1.02);
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
        }

        /* Logo hover effect */
        .logo-container:hover .logo-icon {
            transform: rotate(10deg) scale(1.1);
            transition: transform 0.3s ease;
        }

        /* Sticky navigation shadow on scroll */
        .sticky-nav {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>

<body class="antialiased bg-slate-50 text-slate-900 font-sans">
    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-md shadow-lg border-b border-slate-200/50 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group transition-all duration-300">
                        <div class="w-8 h-8 bg-gradient-to-br from-amber-400 to-amber-600 rounded-lg flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow duration-300">
                            <span class="text-white font-bold text-sm">☕</span>
                        </div>
                        <div class="hidden sm:block">
                            <span class="text-lg font-bold text-slate-900 group-hover:text-amber-600 transition-colors duration-300">
                                Direktori Cafe
                            </span>
                            <div class="text-xs text-slate-500 -mt-1">Seluruh Indonesia</div>
                        </div>
                        <div class="sm:hidden">
                            <span class="text-lg font-bold text-slate-900 group-hover:text-amber-600 transition-colors duration-300">
                                Direktori Cafe
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('home') }}" class="nav-link relative px-4 py-2 rounded-lg text-sm font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-50 transition-all duration-300 group">
                        <span class="relative z-10">Beranda</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-amber-400/10 to-amber-500/10 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </a>
                    <a href="{{ route('cafes.index') }}" class="nav-link relative px-4 py-2 rounded-lg text-sm font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-50 transition-all duration-300 group">
                        <span class="relative z-10">Daftar Cafe</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-amber-400/10 to-amber-500/10 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </a>

                    <!-- Search Bar -->
                    <div class="ml-6 pl-6 border-l border-slate-200">
                        <div class="relative">
                            <input
                                type="text"
                                placeholder="Cari cafe..."
                                class="w-48 pl-9 pr-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-amber-400 focus:border-transparent transition-all duration-300"
                                id="nav-search">
                            <svg class="absolute left-3 top-2.5 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>

                    @auth
                    <div class="ml-4 pl-4 border-l border-slate-200">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-slate-900 to-slate-800 text-white px-4 py-2 rounded-lg text-sm font-medium hover:from-slate-800 hover:to-slate-700 transition-all duration-300 shadow-sm hover:shadow-md">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Admin Panel
                        </a>
                    </div>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="p-2 rounded-lg text-slate-700 hover:text-slate-900 hover:bg-slate-50 transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4">
                <div class="pt-4 border-t border-slate-200 space-y-2">
                    <a href="{{ route('home') }}" class="block px-3 py-2 text-base font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-50 rounded-lg transition-colors duration-300">
                        🏠 Beranda
                    </a>
                    <a href="{{ route('cafes.index') }}" class="block px-3 py-2 text-base font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-50 rounded-lg transition-colors duration-300">
                        ☕ Daftar Cafe
                    </a>

                    <!-- Mobile Search -->
                    <div class="px-3 py-2">
                        <div class="relative">
                            <input
                                type="text"
                                placeholder="Cari cafe..."
                                class="w-full pl-9 pr-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-amber-400 focus:border-transparent transition-all duration-300">
                            <svg class="absolute left-3 top-2.5 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>

                    @auth
                    <div class="px-3 pt-2">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 w-full bg-gradient-to-r from-slate-900 to-slate-800 text-white px-4 py-2 rounded-lg text-sm font-medium hover:from-slate-800 hover:to-slate-700 transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Admin Panel
                        </a>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Navigation Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile menu functionality
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            const nav = document.querySelector('nav');

            // Toggle mobile menu
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
            });

            // Close mobile menu when clicking outside
            document.addEventListener('click', function(event) {
                if (!mobileMenuButton.contains(event.target) && !mobileMenu.contains(event.target)) {
                    mobileMenu.classList.add('hidden');
                }
            });

            // Sticky navigation with enhanced shadow
            let lastScrollTop = 0;
            window.addEventListener('scroll', function() {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

                if (scrollTop > 10) {
                    nav.classList.add('sticky-nav');
                } else {
                    nav.classList.remove('sticky-nav');
                }

                lastScrollTop = scrollTop;
            });

            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Navigation search functionality (optional enhancement)
            const navSearch = document.getElementById('nav-search');
            if (navSearch) {
                navSearch.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        const query = this.value.trim();
                        if (query) {
                            window.location.href = `/cafes?search=${encodeURIComponent(query)}`;
                        }
                    }
                });
            }

            // Add loading state for navigation links
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', function() {
                    this.style.opacity = '0.7';
                    setTimeout(() => {
                        this.style.opacity = '1';
                    }, 100);
                });
            });
        });
    </script>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="relative bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-slate-300 overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0" style="background-image: radial-gradient(circle at 25% 25%, rgba(251, 191, 36, 0.1) 0%, transparent 50%), radial-gradient(circle at 75% 75%, rgba(251, 191, 36, 0.1) 0%, transparent 50%);"></div>
        </div>

        <!-- Floating Elements -->
        <div class="absolute top-8 left-8 w-16 h-16 bg-amber-500/10 rounded-full blur-lg animate-pulse"></div>
        <div class="absolute bottom-8 right-8 w-24 h-24 bg-amber-400/5 rounded-full blur-xl animate-bounce"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <!-- Main Footer Content -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <!-- Brand Section -->
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold text-lg">☕</span>
                        </div>
                        <h3 class="text-2xl font-bold text-white">Direktori Cafe Indonesia</h3>
                    </div>
                    <p class="text-slate-400 mb-6 leading-relaxed max-w-md">
                        Direktori lengkap tempat ngopi dan cafe terbaik di seluruh Indonesia. Temukan spot favorit Anda untuk bersantai sambil menikmati kopi berkualitas di Jakarta, Bandung, Surabaya, Yogyakarta, Bali, Medan, Makassar.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold text-white mb-6">Link Cepat</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="footer-link text-slate-400 hover:text-amber-400 transition-colors duration-300 flex items-center gap-2 group">
                                <span class="w-1.5 h-1.5 bg-amber-400 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                                Beranda
                            </a></li>
                        <li><a href="{{ route('cafes.index') }}" class="footer-link text-slate-400 hover:text-amber-400 transition-colors duration-300 flex items-center gap-2 group">
                                <span class="w-1.5 h-1.5 bg-amber-400 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                                Daftar Cafe
                            </a></li>
                        <li><a href="#map" class="footer-link text-slate-400 hover:text-amber-400 transition-colors duration-300 flex items-center gap-2 group">
                                <span class="w-1.5 h-1.5 bg-amber-400 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                                Peta Lokasi
                            </a></li>
                    </ul>
                </div>

                <!-- Contact & Info -->
                <div>
                    <h4 class="text-lg font-semibold text-white mb-6">Informasi</h4>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <div>
                                <p class="text-slate-400 text-sm">Seluruh Indonesia</p>
                                <p class="text-slate-500 text-xs">Jakarta, Bandung, Surabaya, Yogyakarta, Bali, Medan, Makassar</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <div>
                                <p class="text-slate-400 text-sm">info@direktoricafe.id</p>
                                <p class="text-slate-500 text-xs">Kirim saran cafe baru</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Footer -->
            <div class="border-t border-slate-700/50 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 text-sm">© 2025 Direktori Cafe Indonesia.</span>
                        <span class="text-amber-400">♥</span>
                        <span class="text-slate-400 text-sm">Dibuat dengan cinta untuk komunitas pecinta kopi Indonesia.</span>
                    </div>
                    <div class="flex items-center gap-6 text-xs text-slate-500">
                        <a href="#" class="footer-link hover:text-amber-400 transition-colors duration-300">Privacy Policy</a>
                        <a href="#" class="footer-link hover:text-amber-400 transition-colors duration-300">Terms of Service</a>
                        <a href="#" class="footer-link hover:text-amber-400 transition-colors duration-300">Support</a>
                    </div>
                </div>

                <!-- Additional Branding -->
                <div class="mt-6 pt-6 border-t border-slate-700/30">
                    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                        <p class="text-xs text-slate-500">
                            Powered by <span class="text-amber-400 font-medium">Laravel</span> &
                            <span class="text-amber-400 font-medium">Leaflet.js</span>
                        </p>
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <span>Made with</span>
                            <div class="flex gap-1">
                                <span class="animate-pulse">☕</span>
                                <span class="animate-pulse animation-delay-200">🧁</span>
                                <span class="animate-pulse animation-delay-400">🍰</span>
                            </div>
                            <span>for coffee lovers</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
</body>

</html>