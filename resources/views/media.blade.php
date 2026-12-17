<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Media & Pers Sahabatku Delivery — Pusat informasi, siaran pers, dan aset merek untuk kebutuhan jurnalistik dan media.">
    <meta name="keywords" content="media, pers, press release, siaran pers, sahabatku delivery, brand assets, media kit">
    <meta name="author" content="Sahabatku Delivery">
    <title>Media & Pers — Sahabatku Delivery</title>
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
        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 50%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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
                rgba(255,255,255,0.08) 50%,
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
        /* Diagonal pattern */
        .pattern-diagonal {
            background-image: repeating-linear-gradient(
                -45deg,
                transparent,
                transparent 8px,
                rgba(255,255,255,0.03) 8px,
                rgba(255,255,255,0.03) 16px
            );
        }
        /* Logo grid pattern for brand preview */
        .logo-grid {
            background-image:
                linear-gradient(rgba(0,0,0,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,0,0,0.04) 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased">
    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  HEADER & NAVBAR (Identik dengan index.blade.php)          ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <header id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md transition-shadow duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                {{-- Logo --}}
                <a href="/" id="logo" class="flex items-center gap-2 group">
                    <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center shadow-md shadow-blue-600/30 group-hover:shadow-blue-600/50 transition-shadow">
                        <i class="fa-solid fa-paper-plane text-white text-sm -rotate-12"></i>
                    </div>
                    <span class="text-xl font-extrabold tracking-tight">
                        <span class="text-blue-600">Sahabatku</span><span class="text-gray-900"> Delivery</span>
                    </span>
                </a>
                {{-- Desktop Navigation --}}
                <nav id="desktop-nav" class="hidden lg:flex items-center gap-1">
                    <a href="/" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all duration-200">Beranda</a>
                    <a href="/#layanan" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all duration-200">Layanan</a>
                    <a href="/#mitra" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all duration-200">Mitra</a>
                    <a href="/#unduh" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all duration-200">Unduh Aplikasi</a>
                </nav>
                {{-- CTA Button Desktop --}}
                <div class="hidden lg:block">
                    <a href="/#unduh" id="cta-download-nav" class="inline-flex items-center gap-2 px-6 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-full hover:bg-blue-700 shadow-lg shadow-blue-600/25 hover:shadow-blue-700/30 transition-all duration-300 hover:-translate-y-0.5">
                        <i class="fa-solid fa-download text-xs"></i>
                        Download Sekarang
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
                <a href="/" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">Beranda</a>
                <a href="/#layanan" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">Layanan</a>
                <a href="/#mitra" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">Mitra</a>
                <a href="/#unduh" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">Unduh Aplikasi</a>
                <div class="pt-2">
                    <a href="/#unduh" class="block w-full text-center px-6 py-3 bg-blue-600 text-white text-sm font-semibold rounded-full hover:bg-blue-700 transition-colors">
                        <i class="fa-solid fa-download mr-2 text-xs"></i>Download Sekarang
                    </a>
                </div>
            </div>
        </div>
    </header>
    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  HERO SECTION                                              ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <section class="relative pt-28 lg:pt-36 pb-16 lg:pb-20 bg-white overflow-hidden">
        {{-- Background decorations --}}
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-50 rounded-full -translate-y-1/2 translate-x-1/3 blur-3xl opacity-50 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[350px] h-[350px] bg-blue-50 rounded-full translate-y-1/2 -translate-x-1/3 blur-3xl opacity-30 pointer-events-none"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="fade-up">
                {{-- Breadcrumb --}}
                <nav class="flex items-center gap-2 text-sm mb-6">
                    <a href="/" class="text-gray-400 hover:text-blue-600 transition-colors">
                        <i class="fa-solid fa-house text-xs"></i>
                        <span class="ml-1">Beranda</span>
                    </a>
                    <i class="fa-solid fa-chevron-right text-[10px] text-gray-300"></i>
                    <span class="text-gray-600 font-medium">Media & Pers</span>
                </nav>
                {{-- Page Title --}}
                <div class="max-w-3xl">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center">
                            <i class="fa-solid fa-newspaper text-blue-600 text-xl"></i>
                        </div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight">
                            Media & <span class="gradient-text">Pers</span>
                        </h1>
                    </div>
                    <p class="text-lg lg:text-xl text-gray-600 leading-relaxed mt-4 max-w-2xl">
                        Pusat informasi, siaran pers, dan aset merek untuk kebutuhan jurnalistik. Temukan berita terbaru dan unduh materi media resmi Sahabatku Delivery.
                    </p>
                </div>
                {{-- Quick Stats --}}
                <div class="flex flex-wrap items-center gap-6 mt-10 pt-8 border-t border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-bullhorn text-blue-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xl font-extrabold text-gray-900">48+</p>
                            <p class="text-xs text-gray-500 font-medium">Siaran Pers</p>
                        </div>
                    </div>
                    <div class="w-px h-10 bg-gray-200 hidden sm:block"></div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-globe text-blue-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xl font-extrabold text-gray-900">200+</p>
                            <p class="text-xs text-gray-500 font-medium">Liputan Media</p>
                        </div>
                    </div>
                    <div class="w-px h-10 bg-gray-200 hidden sm:block"></div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-city text-blue-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xl font-extrabold text-gray-900">35</p>
                            <p class="text-xs text-gray-500 font-medium">Kota Operasional</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  KONTAK MEDIA (PR Contact Bento Card)                      ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <section class="py-12 lg:py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="fade-up">
                <div class="grid lg:grid-cols-[1fr_auto] gap-6">
                    {{-- PR Contact Card --}}
                    <div class="relative bg-gradient-to-br from-blue-600 via-blue-700 to-blue-800 rounded-3xl p-8 lg:p-10 overflow-hidden">
                        {{-- Decorative pattern --}}
                        <div class="absolute inset-0 pattern-diagonal pointer-events-none"></div>
                        <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-blue-500/30 rounded-full blur-2xl pointer-events-none"></div>
                        <div class="relative flex flex-col sm:flex-row sm:items-center gap-6">
                            <div class="flex-shrink-0">
                                <div class="w-16 h-16 bg-white/15 backdrop-blur-sm rounded-2xl flex items-center justify-center border border-white/20">
                                    <i class="fa-solid fa-envelope-open-text text-white text-2xl"></i>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h2 class="text-xl lg:text-2xl font-extrabold text-white mb-2">Kontak Media & Humas</h2>
                                <p class="text-blue-100 leading-relaxed mb-4 max-w-lg">
                                    Untuk permintaan wawancara, informasi perusahaan, liputan media, dan pertanyaan pers, silakan hubungi tim Public Relations kami.
                                </p>
                                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                                    <a href="mailto:press@sahabatkudelivery.id" class="inline-flex items-center gap-2 px-5 py-3 bg-white text-blue-700 font-bold text-sm rounded-xl hover:bg-blue-50 shadow-lg transition-all duration-300 hover:-translate-y-0.5">
                                        <i class="fa-solid fa-paper-plane text-xs"></i>
                                        press@sahabatkudelivery.id
                                    </a>
                                    <span class="text-blue-200 text-sm">Respons dalam 1×24 jam</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Spokesperson Card --}}
                    <div class="bg-white rounded-3xl p-8 shadow-lg shadow-gray-200/50 border border-gray-100 flex flex-col items-center text-center min-w-[240px]">
                        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fa-solid fa-user-tie text-blue-600 text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-1">Juru Bicara</h3>
                        <p class="text-sm text-gray-500 mb-3">Corporate Communications</p>
                        <p class="text-sm font-semibold text-gray-700">Ahmad Rizki Pratama</p>
                        <p class="text-xs text-gray-400 mt-1">VP of Communications</p>
                        <div class="mt-4 pt-4 border-t border-gray-100 w-full">
                            <a href="tel:+628111234567" class="text-sm text-blue-600 font-medium hover:underline">
                                <i class="fa-solid fa-phone text-xs mr-1"></i>
                                +62 811-1234-567
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  SIARAN PERS (Press Release Grid)                          ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <section id="siaran-pers" class="py-20 lg:py-28 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Section Header --}}
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-12 fade-up">
                <div>
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 rounded-full mb-4">
                        <i class="fa-solid fa-rss text-blue-600 text-xs"></i>
                        <span class="text-xs font-semibold text-blue-700 uppercase tracking-wide">Berita Terbaru</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                        Siaran <span class="gradient-text">Pers</span>
                    </h2>
                    <p class="text-gray-600 mt-2 max-w-lg">Informasi terkini seputar perkembangan bisnis, produk, dan pencapaian Sahabatku Delivery.</p>
                </div>
                <a href="#" class="inline-flex items-center gap-2 px-5 py-2.5 border-2 border-blue-600 text-blue-600 text-sm font-semibold rounded-full hover:bg-blue-600 hover:text-white transition-all duration-300 self-start sm:self-auto">
                    Lihat Semua Berita
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
            {{-- Press Release Cards Grid --}}
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                {{-- Card 1: Featured / Terbaru --}}
                <div class="fade-up md:col-span-2 lg:col-span-1 lg:row-span-2">
                    <div class="card-hover bg-white rounded-2xl lg:rounded-3xl shadow-lg shadow-gray-200/50 border border-gray-100 hover:-translate-y-2 hover:shadow-xl hover:shadow-blue-100/50 transition-all duration-500 group h-full flex flex-col overflow-hidden">
                        {{-- Image placeholder --}}
                        <div class="relative h-56 lg:h-72 bg-gradient-to-br from-blue-500 to-blue-700 overflow-hidden">
                            <div class="absolute inset-0 pattern-diagonal pointer-events-none"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <div class="w-16 h-16 bg-white/15 backdrop-blur-sm rounded-2xl flex items-center justify-center mx-auto mb-3 border border-white/20">
                                        <i class="fa-solid fa-map-location-dot text-white text-2xl"></i>
                                    </div>
                                    <p class="text-white/70 text-sm font-medium">Ekspansi Wilayah</p>
                                </div>
                            </div>
                            {{-- Featured badge --}}
                            <div class="absolute top-4 left-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/20 backdrop-blur-sm text-white text-xs font-bold rounded-full border border-white/20">
                                    <i class="fa-solid fa-fire text-yellow-300 text-[10px]"></i>
                                    Terbaru
                                </span>
                            </div>
                        </div>
                        <div class="p-6 lg:p-8 flex flex-col flex-1">
                            <div class="flex items-center gap-3 mb-4">
                                <span class="inline-flex items-center gap-1 text-xs font-semibold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-lg">
                                    <i class="fa-regular fa-calendar text-[10px]"></i>
                                    12 Juli 2026
                                </span>
                                <span class="text-xs text-gray-400">•</span>
                                <span class="text-xs text-gray-500 font-medium">Ekspansi</span>
                            </div>
                            <h3 class="text-xl lg:text-2xl font-bold text-gray-900 mb-3 leading-snug group-hover:text-blue-600 transition-colors">
                                Sahabatku Delivery Lebarkan Sayap ke Indramayu dan 5 Kota Lainnya di Jawa Barat
                            </h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-6 flex-1">
                                Dalam rangka memperluas jangkauan layanan, Sahabatku Delivery resmi meluncurkan operasionalnya di 6 kota baru di Jawa Barat, termasuk Indramayu, Subang, Majalengka, Kuningan, Sumedang, dan Garut. Langkah ini menjadi bagian dari strategi ekspansi nasional perusahaan.
                            </p>
                            <a href="#" class="inline-flex items-center gap-2 text-blue-600 text-sm font-semibold group/link">
                                Baca Selengkapnya
                                <i class="fa-solid fa-arrow-right text-xs group-hover/link:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                </div>
                {{-- Card 2 --}}
                <div class="fade-up" style="transition-delay: 0.1s;">
                    <div class="card-hover bg-white rounded-2xl lg:rounded-3xl shadow-lg shadow-gray-200/50 border border-gray-100 hover:-translate-y-2 hover:shadow-xl hover:shadow-blue-100/50 transition-all duration-500 group h-full flex flex-col overflow-hidden">
                        {{-- Image placeholder --}}
                        <div class="relative h-44 bg-gradient-to-br from-orange-400 to-orange-600 overflow-hidden">
                            <div class="absolute inset-0 pattern-diagonal pointer-events-none"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <div class="w-14 h-14 bg-white/15 backdrop-blur-sm rounded-2xl flex items-center justify-center mx-auto mb-2 border border-white/20">
                                        <i class="fa-solid fa-box-open text-white text-xl"></i>
                                    </div>
                                    <p class="text-white/70 text-xs font-medium">Fitur Baru</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 flex flex-col flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <span class="inline-flex items-center gap-1 text-xs font-semibold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-lg">
                                    <i class="fa-regular fa-calendar text-[10px]"></i>
                                    28 Juni 2026
                                </span>
                                <span class="text-xs text-gray-400">•</span>
                                <span class="text-xs text-gray-500 font-medium">Produk</span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-3 leading-snug group-hover:text-blue-600 transition-colors">
                                Fitur Baru: Sahabatku Barang dengan Asuransi Penuh Hingga Rp10 Juta
                            </h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-5 flex-1">
                                Sahabatku Delivery meluncurkan fitur perlindungan asuransi komprehensif untuk layanan Sahabatku Barang, menjamin keamanan paket hingga senilai Rp10 juta per pengiriman.
                            </p>
                            <a href="#" class="inline-flex items-center gap-2 text-blue-600 text-sm font-semibold group/link">
                                Baca Selengkapnya
                                <i class="fa-solid fa-arrow-right text-xs group-hover/link:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                </div>
                {{-- Card 3 --}}
                <div class="fade-up" style="transition-delay: 0.2s;">
                    <div class="card-hover bg-white rounded-2xl lg:rounded-3xl shadow-lg shadow-gray-200/50 border border-gray-100 hover:-translate-y-2 hover:shadow-xl hover:shadow-blue-100/50 transition-all duration-500 group h-full flex flex-col overflow-hidden">
                        {{-- Image placeholder --}}
                        <div class="relative h-44 bg-gradient-to-br from-green-500 to-emerald-700 overflow-hidden">
                            <div class="absolute inset-0 pattern-diagonal pointer-events-none"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <div class="w-14 h-14 bg-white/15 backdrop-blur-sm rounded-2xl flex items-center justify-center mx-auto mb-2 border border-white/20">
                                        <i class="fa-solid fa-hand-holding-dollar text-white text-xl"></i>
                                    </div>
                                    <p class="text-white/70 text-xs font-medium">Milestone</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 flex flex-col flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <span class="inline-flex items-center gap-1 text-xs font-semibold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-lg">
                                    <i class="fa-regular fa-calendar text-[10px]"></i>
                                    15 Mei 2026
                                </span>
                                <span class="text-xs text-gray-400">•</span>
                                <span class="text-xs text-gray-500 font-medium">Korporasi</span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-3 leading-snug group-hover:text-blue-600 transition-colors">
                                Sahabatku Delivery Raih Pendanaan Seri B Senilai USD 120 Juta
                            </h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-5 flex-1">
                                Putaran pendanaan Seri B ini dipimpin oleh konsorsium investor global dan akan digunakan untuk memperkuat infrastruktur teknologi serta ekspansi ke 50 kota baru di Indonesia.
                            </p>
                            <a href="#" class="inline-flex items-center gap-2 text-blue-600 text-sm font-semibold group/link">
                                Baca Selengkapnya
                                <i class="fa-solid fa-arrow-right text-xs group-hover/link:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  MEDIA KIT / BRAND ASSETS                                  ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <section id="brand-assets" class="py-20 lg:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Section Header --}}
            <div class="text-center max-w-2xl mx-auto mb-16 fade-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 rounded-full mb-4">
                    <i class="fa-solid fa-palette text-blue-600 text-xs"></i>
                    <span class="text-xs font-semibold text-blue-700 uppercase tracking-wide">Brand Assets</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight mb-4">
                    Media Kit & <span class="gradient-text">Aset Merek</span>
                </h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Unduh logo, panduan merek, dan materi visual resmi untuk keperluan editorial dan publikasi.
                </p>
            </div>
            {{-- Brand Assets Bento Grid --}}
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                {{-- Logo Pack Card --}}
                <div class="fade-up lg:col-span-2">
                    <div class="bg-gray-50 rounded-3xl border border-gray-200 overflow-hidden h-full hover:border-gray-300 transition-colors duration-300">
                        {{-- Logo Preview Area --}}
                        <div class="logo-grid p-8 lg:p-12 flex items-center justify-center min-h-[200px]">
                            <div class="flex flex-wrap items-center justify-center gap-8 lg:gap-14">
                                {{-- Primary Logo --}}
                                <div class="flex items-center gap-3">
                                    <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-600/20">
                                        <i class="fa-solid fa-paper-plane text-white text-xl -rotate-12"></i>
                                    </div>
                                    <div>
                                        <span class="text-2xl font-extrabold tracking-tight">
                                            <span class="text-blue-600">Sahabatku</span><span class="text-gray-900"> Delivery</span>
                                        </span>
                                    </div>
                                </div>
                                {{-- Icon Only --}}
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center">
                                        <i class="fa-solid fa-paper-plane text-white text-lg -rotate-12"></i>
                                    </div>
                                    <div class="w-12 h-12 bg-gray-900 rounded-xl flex items-center justify-center">
                                        <i class="fa-solid fa-paper-plane text-white text-lg -rotate-12"></i>
                                    </div>
                                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center border border-gray-200">
                                        <i class="fa-solid fa-paper-plane text-blue-600 text-lg -rotate-12"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Info & Download --}}
                        <div class="p-6 lg:p-8 border-t border-gray-200 bg-white">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 mb-1">Logo Pack</h3>
                                    <p class="text-sm text-gray-500">Logo utama, ikon, dan variasi warna dalam format PNG, SVG, dan EPS</p>
                                </div>
                                <a href="#" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white text-sm font-semibold rounded-2xl hover:bg-blue-700 shadow-lg shadow-blue-600/20 transition-all duration-300 hover:-translate-y-0.5 flex-shrink-0">
                                    <i class="fa-solid fa-download text-xs"></i>
                                    Unduh Logo (.zip)
                                </a>
                            </div>
                            <div class="flex flex-wrap items-center gap-3 mt-4">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gray-100 rounded-lg text-xs font-medium text-gray-600">
                                    <i class="fa-regular fa-image text-[10px]"></i> PNG
                                </span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gray-100 rounded-lg text-xs font-medium text-gray-600">
                                    <i class="fa-solid fa-bezier-curve text-[10px]"></i> SVG
                                </span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gray-100 rounded-lg text-xs font-medium text-gray-600">
                                    <i class="fa-solid fa-vector-square text-[10px]"></i> EPS
                                </span>
                                <span class="text-xs text-gray-400">• 4.2 MB</span>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Brand Guidelines Card --}}
                <div class="fade-up" style="transition-delay: 0.1s;">
                    <div class="bg-gray-900 rounded-3xl overflow-hidden h-full relative group">
                        <div class="absolute inset-0 pattern-diagonal pointer-events-none"></div>
                        <div class="relative p-8 flex flex-col h-full">
                            <div class="w-14 h-14 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-6 border border-white/10">
                                <i class="fa-solid fa-book-open text-white text-xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">Brand Guidelines</h3>
                            <p class="text-gray-400 text-sm leading-relaxed mb-8 flex-1">
                                Panduan lengkap penggunaan merek, termasuk tipografi, palet warna, tone of voice, dan aturan clear space logo.
                            </p>
                            {{-- Color Swatches Preview --}}
                            <div class="flex items-center gap-2 mb-6">
                                <div class="w-8 h-8 rounded-lg bg-blue-600 border-2 border-white/20"></div>
                                <div class="w-8 h-8 rounded-lg bg-blue-400 border-2 border-white/20"></div>
                                <div class="w-8 h-8 rounded-lg bg-white border-2 border-white/20"></div>
                                <div class="w-8 h-8 rounded-lg bg-gray-900 border-2 border-white/20"></div>
                                <div class="w-8 h-8 rounded-lg bg-gray-600 border-2 border-white/20"></div>
                            </div>
                            <a href="#" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-gray-900 text-sm font-semibold rounded-2xl hover:bg-gray-100 transition-all duration-300 hover:-translate-y-0.5 w-full justify-center">
                                <i class="fa-solid fa-download text-xs"></i>
                                Unduh Guidelines (.pdf)
                            </a>
                            <p class="text-center text-xs text-gray-500 mt-3">PDF • 18 halaman • 8.7 MB</p>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Additional Assets Row --}}
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6 lg:mt-8">
                {{-- Executive Photos --}}
                <div class="fade-up" style="transition-delay: 0.15s;">
                    <div class="bg-white rounded-2xl shadow-lg shadow-gray-200/50 border border-gray-100 p-6 hover:-translate-y-2 hover:shadow-xl hover:shadow-blue-100/50 transition-all duration-500 group h-full">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center group-hover:bg-purple-600 transition-colors duration-300">
                                <i class="fa-solid fa-camera text-purple-600 text-lg group-hover:text-white transition-colors duration-300"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Foto Eksekutif</h3>
                                <p class="text-xs text-gray-500">Hi-res headshot & team photos</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 leading-relaxed mb-5">Koleksi foto resmi jajaran eksekutif dan manajemen dalam resolusi tinggi untuk kebutuhan editorial.</p>
                        <a href="#" class="inline-flex items-center gap-2 text-purple-600 text-sm font-semibold group/link">
                            <i class="fa-solid fa-download text-xs"></i>
                            Unduh Foto (.zip)
                            <i class="fa-solid fa-arrow-right text-xs group-hover/link:translate-x-1 transition-transform ml-1"></i>
                        </a>
                    </div>
                </div>
                {{-- Product Screenshots --}}
                <div class="fade-up" style="transition-delay: 0.2s;">
                    <div class="bg-white rounded-2xl shadow-lg shadow-gray-200/50 border border-gray-100 p-6 hover:-translate-y-2 hover:shadow-xl hover:shadow-blue-100/50 transition-all duration-500 group h-full">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center group-hover:bg-green-600 transition-colors duration-300">
                                <i class="fa-solid fa-mobile-screen text-green-600 text-lg group-hover:text-white transition-colors duration-300"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Screenshot Aplikasi</h3>
                                <p class="text-xs text-gray-500">App UI mockups & screenshots</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 leading-relaxed mb-5">Tangkapan layar resmi tampilan aplikasi Sahabatku Delivery untuk berbagai fitur dan layanan.</p>
                        <a href="#" class="inline-flex items-center gap-2 text-green-600 text-sm font-semibold group/link">
                            <i class="fa-solid fa-download text-xs"></i>
                            Unduh Screenshot (.zip)
                            <i class="fa-solid fa-arrow-right text-xs group-hover/link:translate-x-1 transition-transform ml-1"></i>
                        </a>
                    </div>
                </div>
                {{-- Fact Sheet --}}
                <div class="fade-up" style="transition-delay: 0.25s;">
                    <div class="bg-white rounded-2xl shadow-lg shadow-gray-200/50 border border-gray-100 p-6 hover:-translate-y-2 hover:shadow-xl hover:shadow-blue-100/50 transition-all duration-500 group h-full">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center group-hover:bg-blue-600 transition-colors duration-300">
                                <i class="fa-solid fa-chart-pie text-blue-600 text-lg group-hover:text-white transition-colors duration-300"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Fact Sheet</h3>
                                <p class="text-xs text-gray-500">Company overview & statistics</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 leading-relaxed mb-5">Ringkasan perusahaan, statistik kunci, milestone, dan informasi korporat dalam satu dokumen.</p>
                        <a href="#" class="inline-flex items-center gap-2 text-blue-600 text-sm font-semibold group/link">
                            <i class="fa-solid fa-download text-xs"></i>
                            Unduh Fact Sheet (.pdf)
                            <i class="fa-solid fa-arrow-right text-xs group-hover/link:translate-x-1 transition-transform ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  USAGE GUIDELINES BANNER                                   ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <section class="py-16 lg:py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="fade-up">
                <div class="bg-blue-50 border border-blue-100 rounded-3xl p-8 lg:p-12">
                    <div class="grid lg:grid-cols-[1fr_auto] gap-8 items-center">
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                                    <i class="fa-solid fa-circle-info text-blue-600"></i>
                                </div>
                                <h3 class="text-xl lg:text-2xl font-bold text-gray-900">Pedoman Penggunaan Aset Merek</h3>
                            </div>
                            <p class="text-gray-600 leading-relaxed max-w-2xl">
                                Seluruh aset merek Sahabatku Delivery dilindungi hak cipta. Penggunaan logo, nama merek, dan materi visual harus sesuai dengan Brand Guidelines yang berlaku. Untuk penggunaan di luar konteks editorial dan jurnalistik, silakan hubungi tim kami untuk mendapatkan izin tertulis.
                            </p>
                            <div class="flex flex-wrap gap-4 mt-6">
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <i class="fa-solid fa-check-circle text-blue-600 text-xs"></i>
                                    <span>Editorial & berita</span>
                                </div>
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <i class="fa-solid fa-check-circle text-blue-600 text-xs"></i>
                                    <span>Review & ulasan</span>
                                </div>
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <i class="fa-solid fa-xmark-circle text-red-500 text-xs"></i>
                                    <span>Endorsement tanpa izin</span>
                                </div>
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <i class="fa-solid fa-xmark-circle text-red-500 text-xs"></i>
                                    <span>Modifikasi logo</span>
                                </div>
                            </div>
                        </div>
                        <a href="mailto:press@sahabatkudelivery.id" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white text-sm font-semibold rounded-2xl hover:bg-blue-700 shadow-lg shadow-blue-600/20 transition-all duration-300 hover:-translate-y-0.5 flex-shrink-0">
                            <i class="fa-solid fa-envelope text-xs"></i>
                            Minta Izin Penggunaan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  FOOTER (Identik dengan index.blade.php)                   ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <footer id="footer" class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 lg:pt-20 pb-8">
            {{-- Footer Grid --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-12 mb-16">
                {{-- Kolom 1: Brand --}}
                <div class="col-span-2 lg:col-span-1">
                    <a href="/" class="inline-flex items-center gap-2 mb-5 group">
                        <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-paper-plane text-white text-sm -rotate-12"></i>
                        </div>
                        <span class="text-xl font-extrabold tracking-tight">
                            <span class="text-blue-400">Sahabatku</span><span class="text-white"> Delivery</span>
                        </span>
                    </a>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6 max-w-xs">
                        Solusi pengiriman dan transportasi terlengkap untuk kebutuhan harianmu. Cepat, aman, dan terpercaya.
                    </p>
                    {{-- Social Media --}}
                    <div class="flex items-center gap-3">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-blue-600 transition-all duration-300 hover:-translate-y-0.5" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f text-gray-400 hover:text-white text-sm"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-blue-600 transition-all duration-300 hover:-translate-y-0.5" aria-label="Instagram">
                            <i class="fa-brands fa-instagram text-gray-400 hover:text-white text-sm"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-blue-600 transition-all duration-300 hover:-translate-y-0.5" aria-label="Twitter / X">
                            <i class="fa-brands fa-x-twitter text-gray-400 hover:text-white text-sm"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-blue-600 transition-all duration-300 hover:-translate-y-0.5" aria-label="TikTok">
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
                        <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200">Sahabatku Motor</a></li>
                        <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200">Sahabatku Mobil</a></li>
                        <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200">Sahabatku Barang</a></li>
                        <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200">Sahabatku Food</a></li>
                    </ul>
                </div>
                {{-- Kolom 4: Hubungi Kami --}}
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-5">Hubungi Kami</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot text-blue-400 text-sm mt-0.5"></i>
                            <span class="text-sm text-gray-400 leading-relaxed">Jl. Inovasi Digital No. 88, Jakarta Selatan 12345</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope text-blue-400 text-sm"></i>
                            <a href="mailto:cs@sahabatkudelivery.id" class="text-sm text-gray-400 hover:text-white transition-colors duration-200">cs@sahabatkudelivery.id</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-phone text-blue-400 text-sm"></i>
                            <a href="tel:+62211234567" class="text-sm text-gray-400 hover:text-white transition-colors duration-200">(021) 1234-567</a>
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
    {{-- ║  JAVASCRIPT                                                ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <script>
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
            threshold: 0.1,
            rootMargin: '0px 0px -40px 0px'
        });
        fadeElements.forEach(el => revealObserver.observe(el));
    </script>
</body>
</html>
