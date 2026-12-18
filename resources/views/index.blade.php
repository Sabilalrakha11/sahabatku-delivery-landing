<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sahabatku Delivery — Satu Aplikasi, Segala Solusi Pengiriman Anda. Antar jemput penumpang, kirim barang, pesan makanan, semua dalam satu genggaman.">
    <meta name="keywords" content="sahabatku delivery, ojek online, ride hailing, pengiriman barang, pesan makanan, mitra driver">
    <meta name="author" content="Sahabatku Delivery">
    <meta name="google-site-verification" content="qKSeBkQpdxgdsd6_SAhybCFjdZx56GLMuI3fpM57SnY" />
    <link rel="canonical" href="https://sahabatku-delivery-web.firebaseapp.com/" />
    <title>Sahabatku Delivery — Satu Aplikasi, Segala Solusi Pengiriman Anda</title>

    <!-- Favicon standar Google Search -->
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('images/sahabatku.png') }}">
    <link rel="icon" type="image/png" sizes="300x300" href="{{ asset('images/sahabatku.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/sahabatku.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/sahabatku.png') }}">

    <!-- Open Graph (Nama Situs & Preview Link WA/IG) -->
    <meta property="og:site_name" content="Sahabatku Delivery">
    <meta property="og:title" content="Sahabatku Delivery — Satu Aplikasi, Segala Solusi Pengiriman Anda">
    <meta property="og:description" content="Antar jemput penumpang, kirim barang, pesan makanan di Jatibarang & Indramayu, semua dalam satu genggaman.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://sahabatku-delivery-web.firebaseapp.com/">
    <meta property="og:image" content="https://sahabatku-delivery-web.firebaseapp.com/images/sahabatku.png">

    <!-- Structured Data Google Site Name -->
    @verbatim
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "Sahabatku Delivery",
      "alternateName": ["Sahabatku", "Sahabatku Delivery Indramayu"],
      "url": "https://sahabatku-delivery-web.firebaseapp.com/"
    }
    </script>
    @endverbatim
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Firebase SDK (Compat CDN untuk Firestore Real-Time Rating) -->
    <script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore-compat.js"></script>
    <style>
        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        /* Smooth reveal animations */
        .fade-up {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1), transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
        /* Hero floating animation */
        @keyframes heroFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-16px); }
        }
        .hero-float { animation: heroFloat 4s ease-in-out infinite; }
        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 50%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        /* Pulse dot */
        @keyframes pulseDot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.5); }
        }
        .pulse-dot { animation: pulseDot 2s ease-in-out infinite; }
        /* Card shimmer on hover */
        .card-hover {
            position: relative;
            overflow: hidden;
        }
        .card-hover::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to bottom right,
                rgba(255,255,255,0) 0%,
                rgba(255,255,255,0) 40%,
                rgba(255,255,255,0.1) 50%,
                rgba(255,255,255,0) 60%,
                rgba(255,255,255,0) 100%
            );
            transform: rotate(30deg);
            transition: transform 0.6s;
            pointer-events: none;
        }
        .card-hover:hover::after {
            transform: rotate(30deg) translate(20%, 20%);
        }
        /* Mobile nav animation */
        .mobile-nav {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .mobile-nav.open {
            max-height: 400px;
        }
        /* Navbar scroll shadow */
        .navbar-scrolled {
            box-shadow: 0 1px 3px 0 rgba(0,0,0,0.08), 0 1px 2px -1px rgba(0,0,0,0.04);
        }
        /* Store button hover */
        .store-btn {
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease;
        }
        .store-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body class="bg-white text-gray-900 antialiased">
    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  1. HEADER & NAVBAR                                        ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <header id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md transition-shadow duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                {{-- Logo --}}
                <a href="#beranda" id="logo" class="flex items-center gap-2.5 group">
                    <img
                        src="{{ asset('images/sahabatku.png') }}"
                        alt="Logo Sahabatku Delivery"
                        class="w-9 h-9 rounded-xl object-contain"
                    >
                    <span class="text-xl font-extrabold tracking-tight">
                        <span class="text-blue-600">Sahabatku</span><span class="text-gray-900"> Delivery</span>
                    </span>
                </a>
                {{-- Desktop Navigation --}}
                <nav id="desktop-nav" class="hidden lg:flex items-center gap-1">
                    <a href="#beranda" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all duration-200">Beranda</a>
                    <a href="#layanan" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all duration-200">Layanan</a>
                    <a href="#mitra" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all duration-200">Mitra</a>
                    <a href="#unduh" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all duration-200">Unduh Aplikasi</a>
                </nav>
                {{-- CTA Button Desktop --}}
                <div class="hidden lg:block">
                    <a href="{{ asset('downloads/sahabatku-app.apk') }}" download="Sahabatku_Customer.apk" class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 text-white text-sm font-semibold rounded-full hover:bg-blue-700 transition-colors shadow-md shadow-blue-600/20">
                        <i class="fa-solid fa-download mr-2 text-xs"></i>Download Sekarang
                    </a>
                </div>
                {{-- Hamburger Mobile --}}
                <button id="mobile-toggle" class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl hover:bg-gray-100 transition-colors" onclick="toggleMobileNav()">
                    <i class="fa-solid fa-bars text-gray-700 text-lg" id="menu-icon"></i>
                </button>
            </div>
        </div>
        {{-- Mobile Navigation --}}
        <div id="mobile-nav" class="mobile-nav lg:hidden bg-white border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-4 py-4 space-y-1">
                <a href="#beranda" onclick="closeMobileNav()" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">Beranda</a>
                <a href="#layanan" onclick="closeMobileNav()" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">Layanan</a>
                <a href="#mitra" onclick="closeMobileNav()" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">Mitra</a>
                <a href="#unduh" onclick="closeMobileNav()" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">Unduh Aplikasi</a>
                <div class="pt-2">
                    <a href="{{ asset('downloads/sahabatku-app.apk') }}" download="Sahabatku_Customer.apk" onclick="closeMobileNav()" class="block w-full text-center px-6 py-3 bg-blue-600 text-white text-sm font-semibold rounded-full hover:bg-blue-700 transition-colors">
                        <i class="fa-solid fa-download mr-2 text-xs"></i>Download Sekarang
                    </a>
                </div>
            </div>
        </div>
    </header>

    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  2. HERO SECTION                                           ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <section id="beranda" class="relative pt-24 lg:pt-32 pb-16 lg:pb-24 bg-white overflow-hidden">
        {{-- Subtle background decoration --}}
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-blue-50 rounded-full -translate-y-1/2 translate-x-1/3 blur-3xl opacity-60 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-blue-50 rounded-full translate-y-1/2 -translate-x-1/3 blur-3xl opacity-40 pointer-events-none"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-8 items-center">
                {{-- Left Content --}}
                <div class="max-w-xl lg:max-w-none fade-up">
                    {{-- Badge --}}
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 border border-blue-100 rounded-full mb-6">
                        <span class="w-2 h-2 bg-blue-600 rounded-full pulse-dot"></span>
                        <span class="text-xs font-semibold text-blue-700 tracking-wide uppercase">Tersedia di Indramayu</span>
                    </div>
                    {{-- Headline --}}
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-[1.1] tracking-tight text-gray-900 mb-6">
                        Satu Aplikasi,
                        <span class="gradient-text">Segala Solusi</span>
                        Pengiriman Anda.
                    </h1>
                    {{-- Sub-headline --}}
                    <p class="text-lg sm:text-xl text-gray-600 leading-relaxed mb-10 max-w-lg">
                        Sahabatku Delivery hadir untuk mempermudah keseharianmu. Gabung jadi pelanggan atau mitra kami sekarang.
                    </p>
                    {{-- CTA Buttons --}}
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ asset('downloads/sahabatku-app.apk') }}" download="Sahabatku_Customer.apk" id="cta-hero-customer" class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-blue-600 text-white font-semibold rounded-2xl hover:bg-blue-700 shadow-xl shadow-blue-600/20 hover:shadow-blue-700/30 transition-all duration-300 hover:-translate-y-0.5 text-base">
                            <i class="fa-solid fa-download text-lg"></i>
                            Download Sekarang
                        </a>
                        <button onclick="openDriverModal()" id="cta-hero-driver" class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-white border-2 border-blue-600 text-blue-600 font-semibold rounded-2xl hover:bg-blue-50 transition-all duration-300 hover:-translate-y-0.5 text-base">
                            <i class="fa-solid fa-handshake text-lg"></i>
                            Daftar Mitra Driver
                        </button>
                    </div>
                    {{-- Trust Indicators --}}
                    <div class="flex items-center gap-6 mt-10 pt-8 border-t border-gray-100">
                        <div>
                            <p class="text-2xl font-extrabold text-gray-900">50+</p>
                            <p class="text-xs text-gray-500 font-medium">Pengguna Aktif</p>
                        </div>
                        <div class="w-px h-10 bg-gray-200"></div>
                        <div>
                            <p class="text-2xl font-extrabold text-gray-900">20+</p>
                            <p class="text-xs text-gray-500 font-medium">Mitra Driver</p>
                        </div>
                        <div class="w-px h-10 bg-gray-200"></div>
                        <div onclick="document.getElementById('unduh').scrollIntoView({ behavior: 'smooth' })" class="cursor-pointer group" title="Lihat & beri rating aplikasi">
                            <p class="text-2xl font-extrabold text-gray-900 group-hover:text-blue-600 transition-colors">
                                <span id="hero-avg-rating">4.8</span> <i class="fa-solid fa-star text-yellow-400 text-sm"></i>
                            </p>
                            <p class="text-xs text-gray-500 font-medium">
                                Rating Aplikasi (<span id="hero-total-reviews">0</span> ulasan)
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Right Image / Phone Mockup --}}
                <div class="relative flex items-center justify-center fade-up" style="transition-delay: 0.15s;">
                    <div class="hero-float relative">
                        {{-- Phone Frame --}}
                        <div class="relative w-[280px] sm:w-[310px] lg:w-[340px]">
                            <div class="bg-gray-900 rounded-[3rem] p-3 shadow-2xl shadow-gray-900/30">
                                <div class="bg-white rounded-[2.4rem] overflow-hidden aspect-[9/19.5] relative">
                                    {{-- Status Bar & Notch di atas gambar --}}
                                    <div class="absolute top-0 inset-x-0 z-10 flex items-center justify-between px-6 pt-3 pb-2 bg-white/90 backdrop-blur-sm">
                                        <span class="text-[10px] font-semibold text-gray-800">20:01</span>
                                        <div class="w-20 h-4 bg-gray-900 rounded-full"></div>
                                        <div class="flex items-center gap-1">
                                            <i class="fa-solid fa-signal text-[8px] text-gray-800"></i>
                                            <i class="fa-solid fa-wifi text-[8px] text-gray-800"></i>
                                            <i class="fa-solid fa-battery-full text-[8px] text-gray-800"></i>
                                        </div>
                                    </div>

                                    {{-- Gambar Screenshot Aplikasi Asli --}}
                                    <img
                                        src="{{ asset('images/app-preview.jpg') }}"
                                        alt="Tampilan Aplikasi Sahabatku Delivery"
                                        class="w-full h-full object-cover object-top pt-8"
                                    >
                                </div>
                            </div>

                            {{-- Floating badge 1: Asuransi Perjalanan (Kanan Atas) --}}
                            <div class="absolute -right-3 sm:-right-8 lg:-right-12 top-20 bg-white rounded-2xl shadow-xl shadow-gray-900/10 px-3.5 py-2.5 flex items-center gap-2.5 border border-gray-100 z-20 whitespace-nowrap">
                                <div class="w-9 h-9 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-shield-halved text-green-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-900 leading-tight">Asuransi Perjalanan</p>
                                    <p class="text-[10px] text-gray-500 mt-0.5">Aman & Terlindungi</p>
                                </div>
                            </div>

                            {{-- Floating badge 2: Respon Cepat (Kiri Bawah) --}}
                            <div class="absolute -left-3 sm:-left-8 lg:-left-12 bottom-24 bg-white rounded-2xl shadow-xl shadow-gray-900/10 px-3.5 py-2.5 flex items-center gap-2.5 border border-gray-100 z-20 whitespace-nowrap">
                                <div class="w-9 h-9 bg-yellow-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-bolt text-yellow-500 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-900 leading-tight">Respon Cepat</p>
                                    <p class="text-[10px] text-gray-500 mt-0.5">Rata-rata 3 menit</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  3. SECTION LAYANAN KAMI (3 LAYANAN)                        ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <section id="layanan" class="py-20 lg:py-28 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Section Header --}}
            <div class="text-center max-w-2xl mx-auto mb-16 fade-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 rounded-full mb-4">
                    <i class="fa-solid fa-layer-group text-blue-600 text-xs"></i>
                    <span class="text-xs font-semibold text-blue-700 uppercase tracking-wide">Layanan Kami</span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight mb-4">
                    Layanan <span class="gradient-text">Sahabatku Delivery</span>
                </h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Beragam layanan yang dirancang untuk memenuhi setiap kebutuhan pengiriman dan perjalanan Anda.
                </p>
            </div>

            {{-- Service Cards Grid (3 Kolom) --}}
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 max-w-6xl mx-auto">
                {{-- Card 1: Sahabat Ride --}}
                <div class="fade-up">
                    <div onclick="openServiceModal('ride')" class="cursor-pointer card-hover bg-white rounded-2xl lg:rounded-3xl p-6 lg:p-8 shadow-lg shadow-gray-200/50 border border-gray-100 hover:-translate-y-2 hover:shadow-xl hover:shadow-blue-100/50 transition-all duration-500 group h-full flex flex-col justify-between">
                        <div>
                            <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 transition-colors duration-300">
                                <i class="fa-solid fa-motorcycle text-blue-600 text-xl group-hover:text-white transition-colors duration-300"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Sahabat Ride</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">Antar/jemput penumpang dengan motor. Cepat, lincah, dan bebas macet untuk perjalanan harianmu.</p>
                        </div>
                        <div class="mt-6 flex items-center gap-2 text-blue-600 font-semibold text-sm group-hover:translate-x-1 transition-transform">
                            <span>Pelajari Selengkapnya</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Sahabat Send --}}
                <div class="fade-up" style="transition-delay: 0.1s;">
                    <div onclick="openServiceModal('send')" class="cursor-pointer card-hover bg-white rounded-2xl lg:rounded-3xl p-6 lg:p-8 shadow-lg shadow-gray-200/50 border border-gray-100 hover:-translate-y-2 hover:shadow-xl hover:shadow-blue-100/50 transition-all duration-500 group h-full flex flex-col justify-between">
                        <div>
                            <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-orange-500 transition-colors duration-300">
                                <i class="fa-solid fa-box text-orange-500 text-xl group-hover:text-white transition-colors duration-300"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Sahabat Send</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">Pengiriman paket & dokumen secara instan. Terpercaya dan bisa dilacak secara real-time.</p>
                        </div>
                        <div class="mt-6 flex items-center gap-2 text-orange-500 font-semibold text-sm group-hover:translate-x-1 transition-transform">
                            <span>Pelajari Selengkapnya</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                </div>

                {{-- Card 3: Sahabat Food --}}
                <div class="fade-up" style="transition-delay: 0.2s;">
                    <div onclick="openServiceModal('food')" class="cursor-pointer card-hover bg-white rounded-2xl lg:rounded-3xl p-6 lg:p-8 shadow-lg shadow-gray-200/50 border border-gray-100 hover:-translate-y-2 hover:shadow-xl hover:shadow-blue-100/50 transition-all duration-500 group h-full flex flex-col justify-between">
                        <div>
                            <div class="w-14 h-14 bg-red-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-red-500 transition-colors duration-300">
                                <i class="fa-solid fa-utensils text-red-500 text-xl group-hover:text-white transition-colors duration-300"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Sahabat Food</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">Pesan antar makanan favoritmu. Praktis, cepat, dan banyak promo menarik setiap hari.</p>
                        </div>
                        <div class="mt-6 flex items-center gap-2 text-red-500 font-semibold text-sm group-hover:translate-x-1 transition-transform">
                            <span>Pelajari Selengkapnya</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  4. SPLIT SECTION: CUSTOMER & DRIVER                       ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <section id="mitra" class="py-20 lg:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Section Header --}}
            <div class="text-center max-w-2xl mx-auto mb-16 fade-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 rounded-full mb-4">
                    <i class="fa-solid fa-users text-blue-600 text-xs"></i>
                    <span class="text-xs font-semibold text-blue-700 uppercase tracking-wide">Gabung Bersama Kami</span>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight mb-4">
                    Untuk <span class="gradient-text">Pelanggan</span> & <span class="gradient-text">Mitra</span>
                </h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Apapun peranmu, Sahabatku Delivery selalu punya hal terbaik untukmu.
                </p>
            </div>
            {{-- Bento Grid --}}
            <div class="grid lg:grid-cols-2 gap-6 lg:gap-8">
                {{-- Customer Card --}}
                <div class="fade-up">
                    <div class="bg-gray-50 rounded-3xl p-8 lg:p-10 h-full border border-gray-100 hover:border-gray-200 transition-colors duration-300 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-3 mb-8">
                                <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-600/20">
                                    <i class="fa-solid fa-heart text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-extrabold text-gray-900">Untuk Pelanggan</h3>
                                    <p class="text-sm text-gray-500 font-medium">Kenapa pesan lewat Sahabatku?</p>
                                </div>
                            </div>
                            <div class="space-y-5 mb-10">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm border border-gray-100">
                                        <i class="fa-solid fa-location-crosshairs text-blue-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-1">Tracking Real-Time</h4>
                                        <p class="text-sm text-gray-600 leading-relaxed">Pantau perjalanan & pengirimanmu secara langsung dari aplikasi.</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm border border-gray-100">
                                        <i class="fa-solid fa-shield-halved text-blue-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-1">Keamanan Terjamin</h4>
                                        <p class="text-sm text-gray-600 leading-relaxed">Semua mitra terverifikasi dan dilengkapi asuransi perjalanan.</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm border border-gray-100">
                                        <i class="fa-solid fa-tag text-blue-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-1">Harga Transparan</h4>
                                        <p class="text-sm text-gray-600 leading-relaxed">Tidak ada biaya tersembunyi. Harga ditetapkan sebelum pemesanan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <button onclick="openCustomerModal()" id="cta-customer-more" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white text-sm font-semibold rounded-2xl hover:bg-blue-700 shadow-lg shadow-blue-600/20 transition-all duration-300 hover:-translate-y-0.5">
                                Lihat Selengkapnya
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
                {{-- Driver Card --}}
                <div class="fade-up" style="transition-delay: 0.15s;">
                    <div class="bg-blue-50 rounded-3xl p-8 lg:p-10 h-full border border-blue-100 hover:border-blue-200 transition-colors duration-300 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-3 mb-8">
                                <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-600/20">
                                    <i class="fa-solid fa-handshake text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-extrabold text-gray-900">Untuk Mitra Driver</h3>
                                    <p class="text-sm text-gray-500 font-medium">Kenapa bergabung jadi Mitra?</p>
                                </div>
                            </div>
                            <div class="space-y-5 mb-10">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm border border-blue-100">
                                        <i class="fa-solid fa-clock text-blue-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-1">Waktu Fleksibel</h4>
                                        <p class="text-sm text-gray-600 leading-relaxed">Bekerja kapan saja sesuai jadwalmu sendiri. Kamu yang tentukan waktunya.</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm border border-blue-100">
                                        <i class="fa-solid fa-wallet text-blue-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-1">Pendapatan Menarik</h4>
                                        <p class="text-sm text-gray-600 leading-relaxed">Bonus harian, mingguan, dan berbagai insentif menarik lainnya.</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0 w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm border border-blue-100">
                                        <i class="fa-solid fa-graduation-cap text-blue-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 mb-1">Pelatihan & Support</h4>
                                        <p class="text-sm text-gray-600 leading-relaxed">Dapatkan pelatihan gratis dan support 24/7 dari tim kami.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <button onclick="openDriverModal()" id="cta-driver-register" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-blue-600 text-sm font-semibold rounded-2xl border-2 border-blue-600 hover:bg-blue-600 hover:text-white shadow-sm transition-all duration-300 hover:-translate-y-0.5">
                                Syarat Pendaftaran
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  5. DOWNLOAD APP BANNER + RATING REAL-TIME FIRESTORE       ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <section id="unduh" class="relative py-20 lg:py-28 bg-blue-600 overflow-hidden">
        {{-- Background decorations --}}
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-blue-500 rounded-full -translate-x-1/2 -translate-y-1/2 opacity-40 blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-blue-700 rounded-full translate-x-1/3 translate-y-1/3 opacity-40 blur-3xl pointer-events-none"></div>
        {{-- Grid pattern overlay --}}
        <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 40px 40px;"></div>
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="fade-up">
                {{-- Icon --}}
                <div class="inline-flex items-center justify-center w-16 h-16 bg-white/10 backdrop-blur-sm rounded-2xl mb-8 border border-white/20">
                    <i class="fa-solid fa-download text-white text-2xl"></i>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight mb-4">
                    Siap Untuk Memulai?
                </h2>
                <p class="text-lg sm:text-xl text-blue-100 mb-4 font-medium">
                    Unduh Sekarang!
                </p>
                <p class="text-blue-200 max-w-xl mx-auto mb-10 leading-relaxed">
                    Bergabunglah dengan pengguna di Indramayu yang sudah merasakan kemudahan bersama Sahabatku Delivery.
                </p>
                {{-- Download Button --}}
                <div class="flex items-center justify-center">
                    <a href="{{ asset('downloads/sahabatku-app.apk') }}" download="Sahabatku_Customer.apk" id="btn-download-banner" class="store-btn inline-flex items-center justify-center gap-3 bg-white hover:bg-gray-100 text-blue-600 px-8 py-4 rounded-full font-bold text-base shadow-xl transition-all duration-300">
                        <i class="fa-solid fa-download text-lg"></i>
                        Download Sekarang
                    </a>
                </div>

                {{-- Ratings Real-Time Firestore --}}
                <div class="mt-10 flex flex-col items-center justify-center gap-3 text-blue-100">
                    {{-- Alert dinamis sukses / error --}}
                    <div id="rating-alert" class="hidden px-4 py-2 text-white text-sm rounded-full mb-2"></div>

                    <div class="flex flex-wrap items-center justify-center gap-2">
                        <div class="flex gap-0.5" id="banner-stars">
                            <i class="fa-solid fa-star text-yellow-400 text-sm"></i>
                            <i class="fa-solid fa-star text-yellow-400 text-sm"></i>
                            <i class="fa-solid fa-star text-yellow-400 text-sm"></i>
                            <i class="fa-solid fa-star text-yellow-400 text-sm"></i>
                            <i class="fa-solid fa-star text-yellow-400 text-sm"></i>
                        </div>
                        <span class="text-sm font-medium" id="banner-rating-text">
                            4.8 dari 5 — 0 ulasan
                        </span>
                    </div>

                    {{-- Tombol Beri Rating / Status Sudah Rating --}}
                    <div id="rating-action-container" class="mt-1">
                        <button type="button" onclick="openRatingModal()" class="inline-flex items-center gap-2 px-5 py-2 bg-white/15 hover:bg-white/25 text-white text-xs font-semibold rounded-full border border-white/30 transition-all cursor-pointer">
                            <i class="fa-solid fa-star text-yellow-400"></i>
                            Beri Rating Aplikasi
                        </button>
                    </div>

                    {{-- Preview 3 Ulasan Terbaru dari Firestore --}}
                    <div id="latest-reviews-grid" class="hidden grid sm:grid-cols-3 gap-3 mt-6 w-full text-left"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  6. FOOTER SUPER MODERN                                    ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <footer id="footer" class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 lg:pt-20 pb-8">
            {{-- Footer Grid --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-12 mb-16">
                {{-- Kolom 1: Brand --}}
                <div class="col-span-2 lg:col-span-1">
                    <a href="#beranda" class="inline-flex items-center gap-2.5 mb-5 group">
                        <img
                            src="{{ asset('images/sahabatku.png') }}"
                            alt="Logo Sahabatku Delivery"
                            class="w-9 h-9 rounded-xl object-contain"
                        >
                        <span class="text-xl font-extrabold tracking-tight">
                            <span class="text-blue-400">Sahabatku</span><span class="text-white"> Delivery</span>
                        </span>
                    </a>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6 max-w-xs">
                        Solusi pengiriman dan transportasi terlengkap untuk kebutuhan harianmu. Cepat, aman, dan terpercaya.
                    </p>
                    {{-- Social Media --}}
                    <div class="flex items-center gap-3">
                        <a href="https://www.facebook.com/sahabatkudelivery?locale=id_ID" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-blue-600 transition-all duration-300 hover:-translate-y-0.5" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f text-gray-400 hover:text-white text-sm"></i>
                        </a>
                        <a href="https://www.instagram.com/p/Dc12qQHEi3B/?img_index=1" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-blue-600 transition-all duration-300 hover:-translate-y-0.5" aria-label="Instagram">
                            <i class="fa-brands fa-instagram text-gray-400 hover:text-white text-sm"></i>
                        </a>
                        <a href="https://www.threads.com/@sahabatkudelivery" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-blue-600 transition-all duration-300 hover:-translate-y-0.5" aria-label="Threads">
                            <i class="fa-brands fa-threads text-gray-400 hover:text-white text-sm"></i>
                        </a>
                        <a href="https://www.tiktok.com/@sahabatkudelivery" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-blue-600 transition-all duration-300 hover:-translate-y-0.5" aria-label="TikTok">
                            <i class="fa-brands fa-tiktok text-gray-400 hover:text-white text-sm"></i>
                        </a>
                    </div>
                </div>
                {{-- Kolom 2: Perusahaan --}}
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-5">Perusahaan</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200">Tentang Kami</a></li>
                        <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200">Karir</a></li>
                        <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200">Blog</a></li>
                        <li><a href="/media" class="text-sm text-gray-400 hover:text-white transition-colors duration-200">Media & Pers</a></li>
                    </ul>
                </div>
                {{-- Kolom 3: Layanan --}}
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-5">Layanan</h4>
                    <ul class="space-y-3">
                        <li><button onclick="openServiceModal('ride')" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 text-left">Sahabat Ride</button></li>
                        <li><button onclick="openServiceModal('send')" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 text-left">Sahabat Send</button></li>
                        <li><button onclick="openServiceModal('food')" class="text-sm text-gray-400 hover:text-white transition-colors duration-200 text-left">Sahabat Food</button></li>
                    </ul>
                </div>
                {{-- Kolom 4: Hubungi Kami --}}
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-5">Hubungi Kami</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot text-blue-400 text-sm mt-0.5"></i>
                            <span class="text-sm text-gray-400 leading-relaxed">Jatibarang, Kab. Indramayu, Jawa Barat</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope text-blue-400 text-sm"></i>
                            <a href="mailto:cs@sahabatkudelivery.id" class="text-sm text-gray-400 hover:text-white transition-colors duration-200">cs@sahabatkudelivery.id</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-brands fa-whatsapp text-green-400 text-base"></i>
                            <a href="https://wa.me/628211845415?text=Halo%20Admin%20Sahabatku%20Delivery,%20saya%20ingin%20bertanya" target="_blank" class="text-sm text-gray-400 hover:text-white transition-colors duration-200">0821-1845-415 (WhatsApp)</a>
                        </li>
                    </ul>
                </div>
            </div>
            {{-- Bottom Footer --}}
            <div class="border-t border-gray-800 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-sm text-gray-500">
                    &copy; 2026 Sahabatku Delivery. All rights reserved.
                </p>
                <div class="flex items-center gap-6">
                    <a href="/privacy" class="text-sm text-gray-500 hover:text-white transition-colors duration-200">Kebijakan Privasi</a>
                    <a href="/terms" class="text-sm text-gray-500 hover:text-white transition-colors duration-200">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  MODAL CONTAINER GLOBAL                                    ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <div id="globalModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 transition-opacity">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 lg:p-8 shadow-2xl relative transform transition-all max-h-[90vh] overflow-y-auto">
            <button onclick="closeGlobalModal()" class="absolute top-5 right-5 text-gray-400 hover:text-gray-600 w-8 h-8 rounded-full flex items-center justify-center bg-gray-100 hover:bg-gray-200 transition-colors">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
            <div id="modalContent"></div>
        </div>
    </div>

    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  JAVASCRIPT + FIRESTORE REAL-TIME RATING                   ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <script>
        // ── 1. Konfigurasi Firebase Web (GANTI sesuai Firebase Console -> Project Settings -> Web App) ──
        const firebaseConfig = {
            apiKey: "AIzaSyDoBEMcRdbfE08uMWNG26fsY--9f0wpsNc",
            authDomain: "sahabatku-delivery.firebaseapp.com",
            projectId: "sahabatku-delivery",
            storageBucket: "sahabatku-delivery.firebasestorage.app",
            messagingSenderId: "369914030180",
            appId: "1:369914030180:web:34ff057bdecb50c978d771"
        };

        let db = null;
        const isFirebaseConfigured = !firebaseConfig.apiKey.startsWith("ISI_");

        if (isFirebaseConfigured && typeof firebase !== "undefined") {
            if (!firebase.apps.length) {
                firebase.initializeApp(firebaseConfig);
            }
            db = firebase.firestore();
        } else {
            console.warn("Firebase Web Config belum diisi. Lengkapi firebaseConfig agar rating tersimpan ke Firestore.");
        }

        // ── Helper Escape HTML (Anti-XSS untuk ulasan user) ──
        function escapeHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // ── Navbar scroll shadow ──────────────────────────────
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 10) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });

        // ── Mobile Navigation Toggle ─────────────────────────
        const mobileNav = document.getElementById('mobile-nav');
        const menuIcon = document.getElementById('menu-icon');
        let mobileNavOpen = false;
        function toggleMobileNav() {
            mobileNavOpen = !mobileNavOpen;
            mobileNav.classList.toggle('open');
            if (mobileNavOpen) {
                menuIcon.classList.remove('fa-bars');
                menuIcon.classList.add('fa-xmark');
            } else {
                menuIcon.classList.remove('fa-xmark');
                menuIcon.classList.add('fa-bars');
            }
        }
        function closeMobileNav() {
            mobileNavOpen = false;
            mobileNav.classList.remove('open');
            menuIcon.classList.remove('fa-xmark');
            menuIcon.classList.add('fa-bars');
        }

        // ── Scroll Reveal (IntersectionObserver) ─────────────
        const fadeElements = document.querySelectorAll('.fade-up');
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.15,
            rootMargin: '0px 0px -40px 0px'
        });
        fadeElements.forEach(el => revealObserver.observe(el));

        // ── Active nav link highlight ─────────────────────────
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('#desktop-nav a');
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const top = section.offsetTop - 100;
                if (scrollY >= top) {
                    current = section.getAttribute('id');
                }
            });
            navLinks.forEach(link => {
                link.classList.remove('text-blue-600', 'bg-blue-50');
                link.classList.add('text-gray-600');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('text-blue-600', 'bg-blue-50');
                    link.classList.remove('text-gray-600');
                }
            });
        });

        // ── Modal Helper Functions ────────────────────────────
        function showModal(contentHtml) {
            document.getElementById('modalContent').innerHTML = contentHtml;
            document.getElementById('globalModal').classList.remove('hidden');
        }

        function closeGlobalModal() {
            document.getElementById('globalModal').classList.add('hidden');
        }

        document.getElementById('globalModal').addEventListener('click', (e) => {
            if (e.target === document.getElementById('globalModal')) {
                closeGlobalModal();
            }
        });

        // ── Service Modal Logic ────────────────────────────────
        const serviceData = {
            ride: {
                title: 'Sahabat Ride',
                icon: 'fa-motorcycle',
                badgeBg: 'bg-blue-100',
                textColor: 'text-blue-600',
                btnBg: 'bg-blue-600 hover:bg-blue-700',
                desc: 'Nikmati layanan transportasi roda dua yang cepat, fleksibel, dan terjangkau untuk menembus kemacetan kota.',
                features: [
                    'Mitra driver terlatih dan ramah',
                    'Helm & jas hujan bersih disiapkan',
                    'Asuransi perlindungan perjalanan',
                    'Pelacakan lokasi secara realtime'
                ]
            },
            send: {
                title: 'Sahabat Send',
                icon: 'fa-box',
                badgeBg: 'bg-orange-100',
                textColor: 'text-orange-500',
                btnBg: 'bg-orange-500 hover:bg-orange-600',
                desc: 'Kirim dokumen penting atau paket harian langsung sampai di tujuan secara cepat dan aman.',
                features: [
                    'Pengiriman instan sampai dalam jam yang sama',
                    'Fitur foto bukti penerimaan barang',
                    'Garansi & asuransi barang aman',
                    'Multi-drop (kirim ke beberapa alamat sekaligus)'
                ]
            },
            food: {
                title: 'Sahabat Food',
                icon: 'fa-utensils',
                badgeBg: 'bg-red-100',
                textColor: 'text-red-500',
                btnBg: 'bg-red-500 hover:bg-red-600',
                desc: 'Jelajahi ribuan kuliner favorit dari UMKM hingga resto ternama dengan promo ongkir hemat.',
                features: [
                    'Ribuan pilihan Merchant Resto & UMKM',
                    'Pengantaran cepat dalam keadaan hangat',
                    'Diskon & promo voucher setiap hari',
                    'Pesan dulu, bayar saat makanan tiba'
                ]
            }
        };

        function openServiceModal(type) {
            const data = serviceData[type];
            if (!data) return;

            const html = `
                <div class="w-14 h-14 ${data.badgeBg} rounded-2xl flex items-center justify-center mb-4">
                    <i class="fa-solid ${data.icon} ${data.textColor} text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">${data.title}</h3>
                <p class="text-gray-600 text-sm mb-6 leading-relaxed">${data.desc}</p>
                <div class="space-y-3 mb-8">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-gray-400">Keunggulan Layanan</h4>
                    ${data.features.map(f => `
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check ${data.textColor} text-sm"></i>
                            <span class="text-sm font-medium text-gray-700">${f}</span>
                        </div>
                    `).join('')}
                </div>
                <a href="{{ asset('downloads/sahabatku-app.apk') }}" download="Sahabatku_Customer.apk" onclick="closeGlobalModal()" class="block w-full text-center py-3.5 px-6 ${data.btnBg} text-white font-semibold rounded-xl transition-colors shadow-lg">
                    Download Sekarang
                </a>
            `;
            showModal(html);
        }

        // ── Customer Modal Logic ────────────────────────────────
        function openCustomerModal() {
            const html = `
                <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fa-solid fa-heart text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Keuntungan Pelanggan</h3>
                <p class="text-gray-600 text-sm mb-6 leading-relaxed">Nikmati pengalaman bertransaksi dan perjalanan terbaik dengan berbagai kemudahan yang kami berikan.</p>
                <div class="space-y-4 mb-8">
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-100 flex items-start gap-3">
                        <i class="fa-solid fa-gift text-blue-600 text-lg mt-0.5"></i>
                        <div>
                            <p class="font-bold text-sm text-gray-900">Program SahabatPoin</p>
                            <p class="text-xs text-gray-600">Dapatkan poin dari setiap orderan dan tukarkan voucher diskon menarik.</p>
                        </div>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-100 flex items-start gap-3">
                        <i class="fa-solid fa-headset text-blue-600 text-lg mt-0.5"></i>
                        <div>
                            <p class="font-bold text-sm text-gray-900">Layanan Customer Care 24/7</p>
                            <p class="text-xs text-gray-600">Tim bantuan siap menjawab masalah Anda kapan saja melalui live chat.</p>
                        </div>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-100 flex items-start gap-3">
                        <i class="fa-solid fa-wallet text-blue-600 text-lg mt-0.5"></i>
                        <div>
                            <p class="font-bold text-sm text-gray-900">Bebas Metode Pembayaran</p>
                            <p class="text-xs text-gray-600">Mendukung Tunai, SahabatPay, QRIS & E-Wallet (OVO, GoPay, DANA).</p>
                        </div>
                    </div>
                </div>
                <a href="{{ asset('downloads/sahabatku-app.apk') }}" download="Sahabatku_Customer.apk" onclick="closeGlobalModal()" class="block w-full text-center py-3.5 px-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-colors shadow-lg shadow-blue-600/20">
                    Download Sekarang
                </a>
            `;
            showModal(html);
        }

        // ── Driver Modal Logic ──────────────────────────────────
        function openDriverModal() {
            const html = `
                <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fa-solid fa-id-card text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Syarat & Cara Pendaftaran Driver</h3>
                <p class="text-gray-600 text-sm mb-6 leading-relaxed">Siapkan dokumen berikut untuk mulai bergabung menjadi bagian dari Mitra Driver Sahabatku Delivery:</p>
                <div class="space-y-3 mb-8">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-check-circle text-blue-600 text-sm"></i>
                        <span class="text-sm text-gray-700 font-medium">E-KTP (Usia minimal 18 tahun)</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-check-circle text-blue-600 text-sm"></i>
                        <span class="text-sm text-gray-700 font-medium">SIM C Aktif</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-check-circle text-blue-600 text-sm"></i>
                        <span class="text-sm text-gray-700 font-medium">STNK Kendaraan Pajak Aktif</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-check-circle text-blue-600 text-sm"></i>
                        <span class="text-sm text-gray-700 font-medium">SKCK Terbaru (Bisa menyusul)</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-check-circle text-blue-600 text-sm"></i>
                        <span class="text-sm text-gray-700 font-medium">Smartphone Android min. RAM 3GB</span>
                    </div>
                </div>
                <a href="https://wa.me/628211845415?text=Halo%20Admin,%20saya%20ingin%20mendaftar%20Mitra%20Driver%20Sahabatku" target="_blank" onclick="closeGlobalModal()" class="block w-full text-center py-3.5 px-6 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-xl transition-colors shadow-lg shadow-green-600/20">
                    <i class="fa-brands fa-whatsapp mr-2 text-lg"></i>Chat via WhatsApp (0821-1845-415)
                </a>
            `;
            showModal(html);
        }

        // ── Rating Real-Time Firestore Logic ────────────────────
        const starLabels = {
            1: 'Sangat Kurang',
            2: 'Kurang Memuaskan',
            3: 'Cukup Baik',
            4: 'Bagus!',
            5: 'Sangat Memuaskan!'
        };

        function showRatingAlert(message, isError = false) {
            const alertEl = document.getElementById('rating-alert');
            if (!alertEl) return;
            alertEl.className = isError
                ? 'px-4 py-2 bg-red-500/25 border border-red-300/40 text-white text-sm rounded-full mb-2'
                : 'px-4 py-2 bg-green-500/25 border border-green-300/40 text-white text-sm rounded-full mb-2';
            alertEl.innerHTML = `<i class="fa-solid ${isError ? 'fa-circle-exclamation' : 'fa-circle-check'} mr-1"></i> ${escapeHtml(message)}`;
        }

        function updateRatingActionUI() {
            const container = document.getElementById('rating-action-container');
            if (!container) return;

            if (localStorage.getItem('sahabatku_has_rated') === 'true') {
                container.innerHTML = `
                    <span class="inline-flex items-center gap-2 px-5 py-2 bg-white/10 text-blue-100 text-xs font-medium rounded-full border border-white/20">
                        <i class="fa-solid fa-check text-green-300"></i>
                        Terima kasih, kamu sudah memberi rating
                    </span>
                `;
            } else {
                container.innerHTML = `
                    <button type="button" onclick="openRatingModal()" class="inline-flex items-center gap-2 px-5 py-2 bg-white/15 hover:bg-white/25 text-white text-xs font-semibold rounded-full border border-white/30 transition-all cursor-pointer">
                        <i class="fa-solid fa-star text-yellow-400"></i>
                        Beri Rating Aplikasi
                    </button>
                `;
            }
        }

        function renderBannerStars(avg) {
            const starsEl = document.getElementById('banner-stars');
            if (!starsEl) return;
            let html = '';
            for (let i = 1; i <= 5; i++) {
                if (avg >= i) {
                    html += '<i class="fa-solid fa-star text-yellow-400 text-sm"></i>';
                } else if (avg >= i - 0.5) {
                    html += '<i class="fa-solid fa-star-half-stroke text-yellow-400 text-sm"></i>';
                } else {
                    html += '<i class="fa-regular fa-star text-yellow-400 text-sm"></i>';
                }
            }
            starsEl.innerHTML = html;
        }

        function renderRatingsData(reviews) {
            const total = reviews.length;
            const avg = total > 0
                ? reviews.reduce((sum, item) => sum + (Number(item.rating) || 5), 0) / total
                : 4.8;

            const avgFormatted = avg.toFixed(1);
            const totalFormatted = total.toLocaleString('id-ID');

            const heroAvg = document.getElementById('hero-avg-rating');
            const heroTotal = document.getElementById('hero-total-reviews');
            const bannerText = document.getElementById('banner-rating-text');
            const grid = document.getElementById('latest-reviews-grid');

            if (heroAvg) heroAvg.textContent = avgFormatted;
            if (heroTotal) heroTotal.textContent = totalFormatted;
            if (bannerText) bannerText.textContent = `${avgFormatted} dari 5 — ${totalFormatted} ulasan`;
            renderBannerStars(avg);

            if (grid) {
                if (total === 0) {
                    grid.classList.add('hidden');
                    grid.innerHTML = '';
                } else {
                    const latestThree = reviews.slice(0, 3);
                    grid.classList.remove('hidden');
                    grid.innerHTML = latestThree.map(item => `
                        <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-4">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-xs font-bold text-white truncate">${escapeHtml(item.name || 'Pengguna Sahabatku')}</span>
                                <span class="text-xs text-yellow-300 font-semibold flex-shrink-0 ml-2">
                                    ${Number(item.rating) || 5} <i class="fa-solid fa-star text-[10px]"></i>
                                </span>
                            </div>
                            <p class="text-xs text-blue-100 line-clamp-2">
                                "${escapeHtml(item.review || 'Aplikasi sangat membantu pengiriman harian!')}"
                            </p>
                        </div>
                    `).join('');
                }
            }
        }

        function initRealtimeRatings() {
            updateRatingActionUI();
            if (!db) return;

            db.collection('web_ratings')
                .orderBy('created_at', 'desc')
                .onSnapshot((snapshot) => {
                    const items = [];
                    snapshot.forEach(doc => items.push(doc.data()));
                    renderRatingsData(items);
                }, (err) => {
                    console.error('Gagal memuat rating Firestore:', err);
                });
        }

        function openRatingModal() {
            const html = `
                <div class="w-14 h-14 bg-yellow-100 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fa-solid fa-star text-yellow-500 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-1">Beri Rating Aplikasi</h3>
                <p class="text-gray-600 text-sm mb-6">Bagikan pengalamanmu menggunakan Sahabatku Delivery.</p>

                <form id="ratingForm" onsubmit="submitRatingForm(event)" class="space-y-4">
                    {{-- Honeypot anti-spam bot --}}
                    <div class="hidden" aria-hidden="true">
                        <input type="text" id="honeypotWebsite" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500">Pilih Bintang</label>
                            <span id="starLabelText" class="text-xs font-semibold text-yellow-600">Sangat Memuaskan!</span>
                        </div>
                        <div class="flex items-center gap-2" id="starSelector">
                            ${[1, 2, 3, 4, 5].map(num => `
                                <button type="button" onclick="selectStar(${num})" data-star="${num}" class="star-btn w-11 h-11 rounded-xl border border-gray-200 flex items-center justify-center text-gray-300 hover:border-yellow-400 transition-colors cursor-pointer">
                                    <i class="fa-solid fa-star text-xl"></i>
                                </button>
                            `).join('')}
                        </div>
                        <input type="hidden" name="rating" id="ratingInput" value="5" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Nama Anda (Opsional)</label>
                        <input type="text" id="ratingName" maxlength="50" placeholder="Contoh: Budi Santoso" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-blue-600">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Ulasan Singkat</label>
                        <textarea id="ratingReview" rows="3" maxlength="300" placeholder="Tulis pengalamanmu di sini..." class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-blue-600"></textarea>
                    </div>

                    <p id="ratingFormError" class="hidden text-xs font-semibold text-red-600"></p>

                    <button type="submit" id="btnSubmitRating" class="w-full py-3.5 px-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-colors shadow-lg shadow-blue-600/20 disabled:opacity-60">
                        Kirim Rating
                    </button>
                </form>
            `;
            showModal(html);
            selectStar(5);
        }

        function selectStar(value) {
            const ratingInput = document.getElementById('ratingInput');
            const labelEl = document.getElementById('starLabelText');
            if (ratingInput) ratingInput.value = value;
            if (labelEl) labelEl.textContent = starLabels[value] || '';

            document.querySelectorAll('#starSelector .star-btn').forEach(btn => {
                const starVal = parseInt(btn.getAttribute('data-star'), 10);
                if (starVal <= value) {
                    btn.classList.remove('text-gray-300', 'border-gray-200');
                    btn.classList.add('text-yellow-400', 'border-yellow-400', 'bg-yellow-50');
                } else {
                    btn.classList.add('text-gray-300', 'border-gray-200');
                    btn.classList.remove('text-yellow-400', 'border-yellow-400', 'bg-yellow-50');
                }
            });
        }

        async function submitRatingForm(event) {
            event.preventDefault();

            const honeypot = document.getElementById('honeypotWebsite')?.value || '';
            if (honeypot.trim() !== '') return;

            const errorEl = document.getElementById('ratingFormError');
            const btnSubmit = document.getElementById('btnSubmitRating');

            if (!db) {
                if (errorEl) {
                    errorEl.textContent = 'Konfigurasi Firebase Web belum diisi di index.blade.php.';
                    errorEl.classList.remove('hidden');
                }
                return;
            }

            const ratingVal = Math.min(5, Math.max(1, parseInt(document.getElementById('ratingInput').value, 10) || 5));
            const nameVal = (document.getElementById('ratingName').value || '').trim() || 'Pengguna Sahabatku';
            const reviewVal = (document.getElementById('ratingReview').value || '').trim();

            if (errorEl) errorEl.classList.add('hidden');
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Mengirim...';
            }

            try {
                await db.collection('web_ratings').add({
                    name: nameVal,
                    rating: ratingVal,
                    review: reviewVal,
                    created_at: firebase.firestore.FieldValue.serverTimestamp()
                });

                localStorage.setItem('sahabatku_has_rated', 'true');
                updateRatingActionUI();
                closeGlobalModal();
                showRatingAlert('Terima kasih! Rating & ulasan kamu berhasil tersimpan.');
            } catch (err) {
                console.error('Gagal simpan rating:', err);
                if (errorEl) {
                    errorEl.textContent = 'Gagal mengirim ulasan. Pastikan Firestore Rules mengizinkan akses koleksi web_ratings.';
                    errorEl.classList.remove('hidden');
                }
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.textContent = 'Kirim Rating';
                }
            }
        }

        // Jalankan saat halaman selesai dimuat + tangkap deep-link dari aplikasi Customer
        document.addEventListener('DOMContentLoaded', () => {
            initRealtimeRatings();

            const params = new URLSearchParams(window.location.search);
            if (params.get('rate') === '1') {
                const starsParam = Math.min(5, Math.max(1, parseInt(params.get('stars') || '5', 10) || 5));
                const nameParam = (params.get('name') || '').trim();

                setTimeout(() => {
                    document.getElementById('unduh')?.scrollIntoView({ behavior: 'smooth' });
                    if (localStorage.getItem('sahabatku_has_rated') !== 'true') {
                        openRatingModal();
                        selectStar(starsParam);
                        const nameInput = document.getElementById('ratingName');
                        if (nameInput && nameParam) {
                            nameInput.value = nameParam;
                        }
                    } else {
                        showRatingAlert('Kamu sudah pernah memberi rating di perangkat ini. Terima kasih!');
                    }
                    // Bersihkan parameter URL agar tampilan alamat tetap rapi
                    window.history.replaceState({}, document.title, window.location.pathname + '#unduh');
                }, 400);
            }
        });
    </script>
</body>
</html>