<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Syarat dan Ketentuan Penggunaan Layanan Sahabatku Delivery — Ketentuan hukum yang mengatur hubungan antara Pengguna dan PT Sahabatku Delivery Indonesia.">
    <meta name="keywords" content="syarat ketentuan, terms conditions, sahabatku delivery, perjanjian pengguna, ketentuan layanan">
    <meta name="author" content="Sahabatku Delivery">
    <title>Syarat & Ketentuan — Sahabatku Delivery</title>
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
        /* Legal prose styling */
        .legal-prose h2 {
            scroll-margin-top: 6rem;
        }
        .legal-prose ol > li::marker {
            font-weight: 600;
            color: #374151;
        }
        .legal-prose ul > li::marker {
            color: #2563eb;
        }
        /* Table of contents active indicator */
        .toc-link {
            position: relative;
            transition: all 0.2s ease;
        }
        .toc-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: transparent;
            border-radius: 2px;
            transition: background 0.2s ease;
        }
        .toc-link:hover::before,
        .toc-link.active::before {
            background: #2563eb;
        }
        .toc-link:hover,
        .toc-link.active {
            color: #2563eb;
            background: #eff6ff;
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
    {{-- ║  PAGE HERO / TITLE STRIP                                   ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <section class="relative pt-28 lg:pt-36 pb-12 lg:pb-16 bg-white overflow-hidden">
        {{-- Subtle background decoration --}}
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-50 rounded-full -translate-y-1/2 translate-x-1/3 blur-3xl opacity-50 pointer-events-none"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="fade-up">
                {{-- Breadcrumb --}}
                <nav class="flex items-center gap-2 text-sm mb-6">
                    <a href="/" class="text-gray-400 hover:text-blue-600 transition-colors">
                        <i class="fa-solid fa-house text-xs"></i>
                        <span class="ml-1">Beranda</span>
                    </a>
                    <i class="fa-solid fa-chevron-right text-[10px] text-gray-300"></i>
                    <span class="text-gray-600 font-medium">Syarat & Ketentuan</span>
                </nav>
                {{-- Page Title --}}
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center">
                        <i class="fa-solid fa-file-contract text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight">
                            Syarat & <span class="gradient-text">Ketentuan</span>
                        </h1>
                    </div>
                </div>
                <p class="text-lg text-gray-600 max-w-2xl mt-4">
                    Dokumen ini mengatur ketentuan hukum yang mengikat antara Anda sebagai Pengguna dan PT Sahabatku Delivery Indonesia sebagai penyedia platform layanan.
                </p>
                {{-- Meta info pills --}}
                <div class="flex flex-wrap items-center gap-3 mt-6">
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 border border-blue-100 rounded-full text-xs font-semibold text-blue-700">
                        <i class="fa-regular fa-calendar"></i>
                        Berlaku sejak: 14 Juli 2026
                    </span>
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 border border-gray-200 rounded-full text-xs font-semibold text-gray-600">
                        <i class="fa-regular fa-clock"></i>
                        Terakhir diperbarui: 14 Juli 2026
                    </span>
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 border border-gray-200 rounded-full text-xs font-semibold text-gray-600">
                        <i class="fa-regular fa-file-lines"></i>
                        Versi 3.0
                    </span>
                </div>
            </div>
        </div>
    </section>
    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  MAIN CONTENT: SYARAT & KETENTUAN                          ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <section class="pb-20 lg:pb-28 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-[280px_1fr] gap-8 items-start">
                {{-- ── Sidebar: Table of Contents (Desktop) ── --}}
                <aside class="hidden lg:block sticky top-24 fade-up">
                    <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6">
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Daftar Isi</h3>
                        <nav class="space-y-1" id="toc-nav">
                            <a href="#pasal-1" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                1. Definisi & Interpretasi
                            </a>
                            <a href="#pasal-2" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                2. Ruang Lingkup Layanan
                            </a>
                            <a href="#pasal-3" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                3. Akun Pengguna
                            </a>
                            <a href="#pasal-4" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                4. Tarif & Pembayaran
                            </a>
                            <a href="#pasal-5" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                5. Kebijakan Pembatalan & Refund
                            </a>
                            <a href="#pasal-6" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                6. Kewajiban & Perilaku Pengguna
                            </a>
                            <a href="#pasal-7" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                7. Barang Terlarang & Batasan
                            </a>
                            <a href="#pasal-8" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                8. Ketentuan Mitra Driver
                            </a>
                            <a href="#pasal-9" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                9. Fraud & Sanksi Akun
                            </a>
                            <a href="#pasal-10" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                10. Hak Kekayaan Intelektual
                            </a>
                            <a href="#pasal-11" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                11. Batasan Tanggung Jawab
                            </a>
                            <a href="#pasal-12" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                12. Ganti Rugi & Indemnifikasi
                            </a>
                            <a href="#pasal-13" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                13. Force Majeure
                            </a>
                            <a href="#pasal-14" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                14. Perubahan Ketentuan
                            </a>
                            <a href="#pasal-15" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                15. Hukum & Penyelesaian Sengketa
                            </a>
                            <a href="#pasal-16" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                16. Ketentuan Penutup
                            </a>
                        </nav>
                    </div>
                    {{-- Quick Action Card --}}
                    <div class="bg-blue-600 rounded-2xl p-6 mt-6 text-white">
                        <div class="w-10 h-10 bg-white/15 rounded-xl flex items-center justify-center mb-4">
                            <i class="fa-solid fa-scale-balanced text-white text-lg"></i>
                        </div>
                        <h4 class="font-bold mb-2">Butuh Bantuan Hukum?</h4>
                        <p class="text-blue-100 text-sm leading-relaxed mb-4">Hubungi tim Legal kami untuk pertanyaan seputar syarat layanan.</p>
                        <a href="mailto:legal@sahabatkudelivery.id" class="inline-flex items-center gap-2 px-4 py-2 bg-white text-blue-600 text-sm font-semibold rounded-xl hover:bg-blue-50 transition-colors">
                            <i class="fa-solid fa-envelope text-xs"></i>
                            Hubungi Legal
                        </a>
                    </div>
                </aside>
                {{-- ── Main Legal Content ── --}}
                <main style="transition-delay: 0.1s;">
                    {{-- Mobile ToC Accordion --}}
                    <div class="lg:hidden bg-white rounded-2xl shadow-md border border-gray-100 p-5 mb-6">
                        <button onclick="document.getElementById('mobile-toc').classList.toggle('hidden')" class="flex items-center justify-between w-full text-left">
                            <span class="text-sm font-bold text-gray-700">
                                <i class="fa-solid fa-list-ul text-blue-600 mr-2"></i>
                                Daftar Isi
                            </span>
                            <i class="fa-solid fa-chevron-down text-gray-400 text-xs"></i>
                        </button>
                        <nav id="mobile-toc" class="hidden mt-4 space-y-1 border-t border-gray-100 pt-4">
                            <a href="#pasal-1" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">1. Definisi & Interpretasi</a>
                            <a href="#pasal-2" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">2. Ruang Lingkup Layanan</a>
                            <a href="#pasal-3" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">3. Akun Pengguna</a>
                            <a href="#pasal-4" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">4. Tarif & Pembayaran</a>
                            <a href="#pasal-5" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">5. Kebijakan Pembatalan & Refund</a>
                            <a href="#pasal-6" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">6. Kewajiban & Perilaku Pengguna</a>
                            <a href="#pasal-7" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">7. Barang Terlarang & Batasan</a>
                            <a href="#pasal-8" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">8. Ketentuan Mitra Driver</a>
                            <a href="#pasal-9" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">9. Fraud & Sanksi Akun</a>
                            <a href="#pasal-10" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">10. Hak Kekayaan Intelektual</a>
                            <a href="#pasal-11" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">11. Batasan Tanggung Jawab</a>
                            <a href="#pasal-12" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">12. Ganti Rugi & Indemnifikasi</a>
                            <a href="#pasal-13" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">13. Force Majeure</a>
                            <a href="#pasal-14" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">14. Perubahan Ketentuan</a>
                            <a href="#pasal-15" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">15. Hukum & Penyelesaian Sengketa</a>
                            <a href="#pasal-16" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">16. Ketentuan Penutup</a>
                        </nav>
                    </div>
                    {{-- Legal Content Card --}}
                    <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 sm:p-8 lg:p-10 xl:p-12 legal-prose">
                        {{-- Preamble Notice --}}
                        <div class="bg-blue-50 border border-blue-100 rounded-xl p-5 mb-8">
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-circle-info text-blue-600 mt-0.5"></i>
                                <p class="text-sm text-blue-800 leading-relaxed">
                                    <strong>Penting — Harap Dibaca dengan Seksama:</strong> Syarat dan Ketentuan ini ("Ketentuan") merupakan perjanjian hukum yang mengikat antara Anda dan PT Sahabatku Delivery Indonesia. Dengan mengakses, mengunduh, memasang, dan/atau menggunakan aplikasi atau layanan Sahabatku Delivery, Anda menyatakan telah membaca, memahami, dan menyetujui untuk terikat oleh seluruh ketentuan yang diatur dalam dokumen ini. Apabila Anda tidak menyetujui sebagian atau seluruh ketentuan ini, kami mohon agar Anda menghentikan penggunaan layanan kami.
                                </p>
                            </div>
                        </div>
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 1: DEFINISI & INTERPRETASI           --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-1" class="text-xl lg:text-2xl font-bold text-gray-800 mt-0 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">1</span>
                            Definisi dan Interpretasi
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Dalam Syarat dan Ketentuan ini, kecuali konteks menentukan lain, istilah-istilah berikut memiliki makna sebagai berikut:
                        </p>
                        <div class="overflow-x-auto mb-6">
                            <table class="w-full text-sm text-left border border-gray-200 rounded-xl overflow-hidden">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-5 py-3 font-semibold text-gray-700 border-b border-gray-200 w-1/3">Istilah</th>
                                        <th class="px-5 py-3 font-semibold text-gray-700 border-b border-gray-200">Definisi</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-600">
                                    <tr class="border-b border-gray-100">
                                        <td class="px-5 py-3 font-medium text-gray-700">"Platform"</td>
                                        <td class="px-5 py-3">Aplikasi seluler (mobile application) dan/atau situs web yang dioperasikan oleh Sahabatku Delivery, termasuk seluruh fitur, fungsi, konten, dan layanan yang tersedia di dalamnya.</td>
                                    </tr>
                                    <tr class="border-b border-gray-100 bg-gray-50/50">
                                        <td class="px-5 py-3 font-medium text-gray-700">"Sahabatku" / "Kami"</td>
                                        <td class="px-5 py-3">PT Sahabatku Delivery Indonesia, suatu perseroan terbatas yang didirikan berdasarkan hukum Negara Republik Indonesia, berkedudukan di Jakarta Selatan, termasuk anak perusahaan, afiliasi, direksi, komisaris, karyawan, dan pihak yang diberi kuasa.</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="px-5 py-3 font-medium text-gray-700">"Pengguna" / "Anda"</td>
                                        <td class="px-5 py-3">Setiap individu atau badan hukum yang mengakses, mendaftar, dan/atau menggunakan Platform, baik sebagai Customer, Mitra Driver, maupun Mitra Merchant.</td>
                                    </tr>
                                    <tr class="border-b border-gray-100 bg-gray-50/50">
                                        <td class="px-5 py-3 font-medium text-gray-700">"Customer"</td>
                                        <td class="px-5 py-3">Pengguna terdaftar yang menggunakan Platform untuk memesan layanan transportasi, pengiriman barang, dan/atau pemesanan makanan/minuman.</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="px-5 py-3 font-medium text-gray-700">"Mitra Driver"</td>
                                        <td class="px-5 py-3">Mitra independen (bukan karyawan Sahabatku) yang telah terdaftar dan terverifikasi pada Platform untuk menyediakan jasa transportasi penumpang, pengantaran barang, dan/atau pengantaran pesanan makanan/minuman.</td>
                                    </tr>
                                    <tr class="border-b border-gray-100 bg-gray-50/50">
                                        <td class="px-5 py-3 font-medium text-gray-700">"Mitra Merchant"</td>
                                        <td class="px-5 py-3">Pelaku usaha (restoran, toko, UMKM, atau penyedia barang/jasa lainnya) yang telah terdaftar pada Platform untuk menawarkan produk dan/atau jasa kepada Customer melalui layanan Sahabatku Food atau layanan lainnya.</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="px-5 py-3 font-medium text-gray-700">"Layanan"</td>
                                        <td class="px-5 py-3">Seluruh layanan yang tersedia melalui Platform, termasuk namun tidak terbatas pada Sahabatku Motor, Sahabatku Mobil, Sahabatku Barang, Sahabatku Food, Sahabatku Pay, dan layanan lainnya yang akan dikembangkan dari waktu ke waktu.</td>
                                    </tr>
                                    <tr class="border-b border-gray-100 bg-gray-50/50">
                                        <td class="px-5 py-3 font-medium text-gray-700">"Sahabatku Pay"</td>
                                        <td class="px-5 py-3">Fitur dompet elektronik (e-wallet) yang terintegrasi dalam Platform, yang memungkinkan Pengguna untuk melakukan pembayaran atas Layanan, top-up saldo, transfer saldo, dan transaksi lainnya sesuai ketentuan yang berlaku.</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="px-5 py-3 font-medium text-gray-700">"OTP"</td>
                                        <td class="px-5 py-3">One-Time Password, yaitu kode verifikasi sekali pakai yang dikirimkan melalui SMS, WhatsApp, atau metode lain ke nomor telepon terdaftar Pengguna untuk keperluan autentikasi dan keamanan akun.</td>
                                    </tr>
                                    <tr>
                                        <td class="px-5 py-3 font-medium text-gray-700">"Konten Pengguna"</td>
                                        <td class="px-5 py-3">Seluruh informasi, data, teks, foto, ulasan, rating, komentar, dan materi lainnya yang diunggah, dikirimkan, atau ditampilkan oleh Pengguna melalui Platform.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">1.2 Interpretasi</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Dalam Ketentuan ini, kecuali konteks menentukan lain:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Rujukan pada satu jenis kelamin mencakup semua jenis kelamin;</li>
                            <li>Kata-kata dalam bentuk tunggal mencakup bentuk jamak dan sebaliknya;</li>
                            <li>Rujukan pada "termasuk" atau "termasuk namun tidak terbatas pada" bersifat ilustratif dan tidak membatasi generalitas kata-kata sebelumnya;</li>
                            <li>Rujukan pada pasal, ayat, atau lampiran merujuk pada pasal, ayat, atau lampiran dalam Ketentuan ini;</li>
                            <li>Judul pasal dan sub-pasal hanya untuk kemudahan referensi dan tidak mempengaruhi interpretasi; dan</li>
                            <li>Rujukan pada peraturan perundang-undangan mencakup setiap perubahan, penambahan, atau penggantiannya.</li>
                        </ul>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 2: RUANG LINGKUP LAYANAN             --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-2" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">2</span>
                            Ruang Lingkup Layanan
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sahabatku Delivery merupakan platform teknologi penghubung (technology intermediary platform) yang memfasilitasi koneksi antara Customer yang membutuhkan layanan dengan Mitra Driver dan/atau Mitra Merchant yang menyediakan layanan. Sahabatku <strong class="text-gray-700">bukan</strong> merupakan perusahaan transportasi, perusahaan pengiriman, atau restoran. Sahabatku bertindak sebagai fasilitator teknologi yang menyediakan infrastruktur digital.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">2.1 Sahabatku Motor</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Layanan transportasi penumpang berbasis sepeda motor roda dua yang menghubungkan Customer dengan Mitra Driver untuk perjalanan antar-jemput penumpang. Layanan ini memfasilitasi perjalanan cepat dalam kota dengan tarif yang terjangkau. Customer wajib mengenakan helm yang disediakan oleh Mitra Driver selama perjalanan. Layanan ini hanya mengangkut <strong class="text-gray-700">satu (1) penumpang</strong> per perjalanan, tidak termasuk anak-anak di bawah usia 7 (tujuh) tahun kecuali didampingi oleh orang dewasa yang turut terdaftar sebagai Customer dalam perjalanan yang sama.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">2.2 Sahabatku Mobil</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Layanan transportasi penumpang berbasis kendaraan bermotor roda empat yang menghubungkan Customer dengan Mitra Driver untuk perjalanan antar-jemput penumpang dengan kapasitas maksimal sesuai spesifikasi kendaraan yang digunakan oleh Mitra Driver. Layanan ini tersedia dalam beberapa kelas, termasuk namun tidak terbatas pada: <strong class="text-gray-700">Sahabatku Mobil Ekonomi</strong>, <strong class="text-gray-700">Sahabatku Mobil Comfort</strong>, dan <strong class="text-gray-700">Sahabatku Mobil Premium</strong>, dengan spesifikasi kendaraan dan tarif yang berbeda sesuai kelas yang dipilih. Customer dapat mengangkut barang bawaan yang wajar selama tidak melebihi kapasitas bagasi kendaraan.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">2.3 Sahabatku Barang</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Layanan pengiriman paket, dokumen, dan barang lainnya yang menghubungkan pengirim (Customer) dengan Mitra Driver kurir untuk pengiriman instan (instant delivery) maupun pengiriman terjadwal (scheduled delivery). Batasan berat dan dimensi paket berlaku sesuai jenis kendaraan Mitra Driver yang dipilih: <strong class="text-gray-700">Motor</strong> (maksimal 20 kg, dimensi 40x40x50 cm), <strong class="text-gray-700">Mobil</strong> (maksimal 50 kg, dimensi sesuai kapasitas bagasi). Customer bertanggung jawab atas kebenaran deklarasi isi paket dan wajib mengemas barang dengan layak. Layanan ini tidak menyertakan layanan bongkar-muat di lokasi tujuan kecuali disepakati dan dikenakan biaya tambahan.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">2.4 Sahabatku Food</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Layanan pesan-antar makanan dan minuman yang memfasilitasi Customer untuk memesan produk dari Mitra Merchant yang terdaftar pada Platform, yang kemudian akan diantarkan oleh Mitra Driver ke alamat yang ditentukan oleh Customer. Sahabatku <strong class="text-gray-700">tidak bertanggung jawab</strong> atas kualitas, rasa, kehalalan, porsi, kebersihan, dan keamanan pangan dari produk yang disediakan oleh Mitra Merchant. Keluhan terkait produk makanan/minuman akan diteruskan kepada Mitra Merchant terkait untuk ditindaklanjuti. Customer wajib memeriksa pesanan pada saat penerimaan; klaim atas ketidaksesuaian pesanan harus diajukan dalam waktu <strong class="text-gray-700">2 (dua) jam</strong> setelah pesanan diterima.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">2.5 Ketersediaan Layanan</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sahabatku tidak menjamin bahwa seluruh Layanan akan tersedia di seluruh wilayah dan setiap waktu. Ketersediaan Layanan bergantung pada berbagai faktor, termasuk namun tidak terbatas pada: ketersediaan Mitra Driver/Merchant di area tersebut, kondisi cuaca, kondisi lalu lintas, kebijakan pemerintah daerah setempat, pemeliharaan sistem (scheduled maintenance), dan keadaan kahar (force majeure). Sahabatku berhak untuk menambah, mengubah, menangguhkan, atau menghentikan Layanan tertentu tanpa pemberitahuan terlebih dahulu apabila dipandang perlu.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 3: AKUN PENGGUNA                     --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-3" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">3</span>
                            Akun Pengguna, Registrasi, dan Keamanan
                        </h2>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">3.1 Persyaratan Pendaftaran</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Untuk menggunakan Layanan, Anda wajib membuat akun pada Platform dengan memenuhi persyaratan berikut:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Berusia minimal 17 (tujuh belas) tahun atau telah menikah pada saat pendaftaran, atau memiliki persetujuan tertulis dari orang tua/wali sah apabila berusia antara 15–17 tahun;</li>
                            <li>Memberikan informasi yang benar, akurat, terkini, dan lengkap saat proses pendaftaran, termasuk nama lengkap, alamat email, dan nomor telepon seluler aktif;</li>
                            <li>Memiliki kapasitas hukum yang memadai untuk menyetujui dan terikat oleh Ketentuan ini;</li>
                            <li>Tidak sedang dalam status diblokir, dibekukan, atau ditangguhkan dari Platform karena pelanggaran sebelumnya; dan</li>
                            <li>Mematuhi seluruh persyaratan tambahan yang ditetapkan oleh Sahabatku untuk jenis akun tertentu (Customer, Mitra Driver, Mitra Merchant).</li>
                        </ul>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">3.2 Keamanan Akun dan OTP</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Anda bertanggung jawab sepenuhnya untuk menjaga kerahasiaan kredensial akun Anda, termasuk kata sandi, PIN, dan kode OTP (One-Time Password). Setiap aktivitas yang terjadi melalui akun Anda dianggap sebagai aktivitas yang dilakukan oleh Anda, kecuali Anda telah melaporkan akses tidak sah kepada kami sebelum aktivitas tersebut terjadi.
                        </p>
                        <div class="bg-red-50 border border-red-200 rounded-xl p-5 mb-6">
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-triangle-exclamation text-red-600 mt-0.5"></i>
                                <div>
                                    <p class="text-sm text-red-800 leading-relaxed mb-2">
                                        <strong>PERINGATAN KEAMANAN:</strong>
                                    </p>
                                    <ul class="text-sm text-red-800 leading-relaxed space-y-1">
                                        <li>• <strong>JANGAN PERNAH</strong> membagikan kode OTP, PIN, atau kata sandi Anda kepada siapa pun, termasuk pihak yang mengaku sebagai perwakilan Sahabatku Delivery.</li>
                                        <li>• Karyawan Sahabatku <strong>tidak akan pernah</strong> meminta kode OTP atau PIN Anda melalui telepon, SMS, email, atau media apa pun.</li>
                                        <li>• Segera laporkan jika Anda mencurigai akun Anda telah diakses tanpa izin melalui menu "Keamanan Akun" atau hubungi <strong>cs@sahabatkudelivery.id</strong>.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">3.3 Satu Akun Per Pengguna</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Setiap Pengguna hanya diperkenankan untuk memiliki dan mengoperasikan <strong class="text-gray-700">satu (1) akun aktif</strong> pada Platform. Pembuatan akun ganda (multiple accounts) dengan menggunakan identitas yang sama, identitas palsu, atau identitas orang lain tanpa izin merupakan pelanggaran yang dapat mengakibatkan pembekuan atau penghapusan seluruh akun terkait tanpa pemberitahuan terlebih dahulu dan tanpa kewajiban kompensasi dari Sahabatku.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">3.4 Penangguhan dan Penghapusan Akun</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sahabatku berhak, atas pertimbangan sendiri dan tanpa kewajiban untuk memberikan alasan, untuk menangguhkan (suspend), membatasi (restrict), atau menghapus (terminate) akun Pengguna secara sepihak apabila: (a) terdapat dugaan pelanggaran terhadap Ketentuan ini; (b) terdapat dugaan aktivitas penipuan atau ilegal; (c) akun tidak aktif selama lebih dari 12 (dua belas) bulan berturut-turut; (d) informasi yang diberikan terbukti tidak benar atau menyesatkan; atau (e) atas permintaan otoritas pemerintah atau penegak hukum yang berwenang.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 4: TARIF DAN PEMBAYARAN              --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-4" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">4</span>
                            Tarif, Pembayaran, dan Promosi
                        </h2>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">4.1 Skema Penetapan Tarif</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Tarif Layanan ditentukan oleh algoritma Platform berdasarkan kombinasi faktor-faktor berikut:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li><strong class="text-gray-700">Tarif dasar (base fare):</strong> Biaya minimum yang berlaku untuk setiap pesanan, bervariasi berdasarkan jenis Layanan dan wilayah operasional;</li>
                            <li><strong class="text-gray-700">Tarif per kilometer (distance fare):</strong> Biaya yang dihitung berdasarkan estimasi jarak tempuh dari titik penjemputan ke titik tujuan menggunakan rute optimal;</li>
                            <li><strong class="text-gray-700">Tarif per menit (time fare):</strong> Biaya tambahan yang dihitung berdasarkan estimasi atau aktual durasi perjalanan, berlaku khusus untuk layanan Sahabatku Motor dan Sahabatku Mobil;</li>
                            <li><strong class="text-gray-700">Surge pricing (tarif lonjakan):</strong> Penyesuaian tarif yang berlaku pada saat permintaan tinggi (high demand) relatif terhadap ketersediaan Mitra Driver di area tersebut. Tarif lonjakan akan ditampilkan dan memerlukan konfirmasi Customer sebelum pesanan diproses;</li>
                            <li><strong class="text-gray-700">Biaya platform (platform fee):</strong> Biaya layanan teknologi yang dikenakan oleh Sahabatku atas penggunaan Platform;</li>
                            <li><strong class="text-gray-700">Biaya tol dan parkir:</strong> Biaya tol dan/atau parkir yang timbul selama perjalanan akan dibebankan kepada Customer sesuai tarif yang berlaku; dan</li>
                            <li><strong class="text-gray-700">Pajak:</strong> Seluruh pajak yang berlaku, termasuk Pajak Pertambahan Nilai (PPN), akan ditambahkan sesuai ketentuan perundang-undangan perpajakan.</li>
                        </ul>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Estimasi tarif yang ditampilkan sebelum konfirmasi pesanan bersifat perkiraan dan dapat berubah berdasarkan rute aktual yang dilalui, waktu tunggu, perubahan tujuan, dan/atau faktor lainnya. Tarif akhir yang wajib dibayarkan oleh Customer adalah tarif yang tercatat pada sistem pada saat perjalanan atau pesanan selesai.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">4.2 Metode Pembayaran</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Sahabatku menyediakan beberapa metode pembayaran yang dapat digunakan oleh Customer, meliputi:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li><strong class="text-gray-700">Tunai (Cash):</strong> Pembayaran langsung kepada Mitra Driver pada saat layanan selesai. Customer wajib menyiapkan uang pas atau dengan pecahan yang wajar;</li>
                            <li><strong class="text-gray-700">Sahabatku Pay:</strong> Pembayaran melalui saldo dompet digital yang terintegrasi di dalam Platform;</li>
                            <li><strong class="text-gray-700">Kartu Kredit/Debit:</strong> Pembayaran melalui kartu kredit atau debit berlogo Visa, Mastercard, atau JCB yang terdaftar di akun Customer;</li>
                            <li><strong class="text-gray-700">Transfer Bank Virtual Account:</strong> Pembayaran melalui transfer bank ke nomor virtual account yang dihasilkan oleh sistem;</li>
                            <li><strong class="text-gray-700">QRIS:</strong> Pembayaran melalui pemindaian kode Quick Response Code Indonesian Standard; dan</li>
                            <li><strong class="text-gray-700">Metode lainnya:</strong> Metode pembayaran tambahan yang akan diumumkan dan diaktifkan pada Platform dari waktu ke waktu.</li>
                        </ul>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">4.3 Voucher, Promo, dan Poin Loyalitas</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sahabatku dapat menerbitkan voucher diskon, kode promosi, kupon, cashback, dan/atau poin loyalitas ("Promosi") dari waktu ke waktu dengan syarat dan ketentuan khusus yang melekat pada masing-masing Promosi. Promosi bersifat non-transferable, tidak dapat ditukarkan dengan uang tunai, memiliki masa berlaku terbatas, dan hanya dapat digunakan oleh Pengguna yang berhak. Sahabatku berhak untuk membatalkan, mengubah, atau menghentikan Promosi tanpa pemberitahuan terlebih dahulu apabila terdapat indikasi penyalahgunaan, termasuk namun tidak terbatas pada: penggunaan akun ganda, penggunaan bot atau skrip otomatis, dan manipulasi sistem untuk memperoleh keuntungan yang tidak semestinya.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 5: PEMBATALAN DAN REFUND             --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-5" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">5</span>
                            Kebijakan Pembatalan dan Pengembalian Dana (Refund)
                        </h2>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">5.1 Pembatalan oleh Customer</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Customer dapat membatalkan pesanan yang telah dibuat dengan ketentuan sebagai berikut:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li><strong class="text-gray-700">Pembatalan gratis:</strong> Pembatalan yang dilakukan dalam waktu 2 (dua) menit setelah Mitra Driver menerima pesanan dan sebelum Mitra Driver bergerak menuju titik penjemputan;</li>
                            <li><strong class="text-gray-700">Pembatalan berbiaya:</strong> Pembatalan yang dilakukan setelah batas waktu pembatalan gratis akan dikenakan biaya pembatalan (cancellation fee) yang besarannya ditentukan oleh sistem dan ditampilkan kepada Customer sebelum konfirmasi pembatalan;</li>
                            <li><strong class="text-gray-700">Pembatalan Sahabatku Food:</strong> Pembatalan pesanan Sahabatku Food setelah Mitra Merchant mulai memproses pesanan tidak dapat dilakukan. Customer tetap wajib membayar seluruh biaya pesanan termasuk biaya pengiriman; dan</li>
                            <li><strong class="text-gray-700">Pembatalan berulang:</strong> Pembatalan berulang dalam frekuensi yang tidak wajar dapat mengakibatkan pembatasan fitur, penangguhan akun sementara, atau pengenaan penalti pada akun Customer.</li>
                        </ul>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">5.2 Pembatalan oleh Mitra Driver/Merchant</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Mitra Driver atau Mitra Merchant dapat membatalkan pesanan dalam keadaan tertentu, seperti: Customer tidak ditemukan di titik penjemputan setelah masa tunggu standar (5 menit untuk Motor, 10 menit untuk Mobil), alamat pengiriman tidak dapat dijangkau, item yang dipesan tidak tersedia di Merchant, atau alasan keamanan dan keselamatan. Dalam hal pembatalan oleh Mitra tanpa alasan yang sah, Mitra akan dikenakan penalti berupa pengurangan rating dan/atau sanksi administratif.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">5.3 Pengembalian Dana (Refund)</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Pengembalian dana dapat diberikan dalam situasi berikut, berdasarkan hasil investigasi dan verifikasi oleh tim Sahabatku:
                        </p>
                        <div class="overflow-x-auto mb-6">
                            <table class="w-full text-sm text-left border border-gray-200 rounded-xl overflow-hidden">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-5 py-3 font-semibold text-gray-700 border-b border-gray-200">Situasi</th>
                                        <th class="px-5 py-3 font-semibold text-gray-700 border-b border-gray-200">Besaran Refund</th>
                                        <th class="px-5 py-3 font-semibold text-gray-700 border-b border-gray-200">Metode Pengembalian</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-600">
                                    <tr class="border-b border-gray-100">
                                        <td class="px-5 py-3">Tarif tertagih lebih tinggi dari estimasi tanpa alasan yang sah</td>
                                        <td class="px-5 py-3">Selisih tarif (100%)</td>
                                        <td class="px-5 py-3">Sahabatku Pay / Metode pembayaran asal</td>
                                    </tr>
                                    <tr class="border-b border-gray-100 bg-gray-50/50">
                                        <td class="px-5 py-3">Pesanan Sahabatku Food tidak dikirimkan</td>
                                        <td class="px-5 py-3">100% dari total pesanan</td>
                                        <td class="px-5 py-3">Sahabatku Pay / Metode pembayaran asal</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="px-5 py-3">Item Sahabatku Food tidak sesuai pesanan</td>
                                        <td class="px-5 py-3">Harga item yang salah / kurang</td>
                                        <td class="px-5 py-3">Sahabatku Pay</td>
                                    </tr>
                                    <tr class="border-b border-gray-100 bg-gray-50/50">
                                        <td class="px-5 py-3">Barang hilang/rusak pada layanan Sahabatku Barang</td>
                                        <td class="px-5 py-3">Sesuai nilai deklarasi (maks. Rp2.000.000)</td>
                                        <td class="px-5 py-3">Transfer Bank</td>
                                    </tr>
                                    <tr>
                                        <td class="px-5 py-3">Pembatalan oleh Mitra tanpa alasan sah</td>
                                        <td class="px-5 py-3">100% (jika sudah membayar)</td>
                                        <td class="px-5 py-3">Sahabatku Pay</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Permintaan refund harus diajukan dalam waktu <strong class="text-gray-700">7 (tujuh) hari kalender</strong> sejak transaksi terjadi melalui menu "Pusat Bantuan" di dalam aplikasi. Proses verifikasi dan pencairan refund memerlukan waktu <strong class="text-gray-700">3–14 hari kerja</strong> tergantung metode pengembalian. Sahabatku berhak menolak permintaan refund apabila hasil investigasi menunjukkan bahwa klaim tidak berdasar atau terdapat indikasi penyalahgunaan.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 6: KEWAJIBAN & PERILAKU PENGGUNA     --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-6" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">6</span>
                            Kewajiban dan Perilaku Pengguna
                        </h2>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">6.1 Kewajiban Umum</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Seluruh Pengguna Platform wajib:
                        </p>
                        <ol class="list-decimal list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Mematuhi seluruh ketentuan dalam dokumen ini serta kebijakan turunannya;</li>
                            <li>Memberikan informasi yang benar, akurat, dan tidak menyesatkan dalam setiap interaksi di Platform;</li>
                            <li>Menggunakan Platform hanya untuk tujuan yang sah dan sesuai dengan peraturan perundang-undangan yang berlaku;</li>
                            <li>Menjaga ketertiban, keamanan, dan kenyamanan selama menggunakan Layanan;</li>
                            <li>Memperlakukan Mitra Driver, Mitra Merchant, dan Customer lainnya dengan hormat dan sopan;</li>
                            <li>Tidak melakukan tindakan yang dapat merugikan, mengancam, atau membahayakan keselamatan pihak lain; dan</li>
                            <li>Segera melaporkan setiap pelanggaran, insiden keselamatan, atau keadaan darurat kepada Sahabatku melalui fitur yang tersedia.</li>
                        </ol>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">6.2 Larangan Pengguna</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Pengguna <strong class="text-gray-700">dilarang keras</strong> untuk:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Menggunakan Platform untuk tujuan ilegal, melanggar hukum, atau bertentangan dengan kesusilaan dan ketertiban umum;</li>
                            <li>Melakukan kekerasan fisik, verbal, pelecehan seksual, intimidasi, atau ancaman terhadap pihak mana pun;</li>
                            <li>Mendiskriminasi Pengguna lain berdasarkan ras, suku, agama, jenis kelamin, orientasi seksual, disabilitas, atau alasan lainnya;</li>
                            <li>Menggunakan akun orang lain atau mengizinkan orang lain menggunakan akun Anda;</li>
                            <li>Melakukan reverse engineering, decompiling, disassembling, atau upaya lain untuk mengakses kode sumber Platform;</li>
                            <li>Menggunakan bot, scraper, crawler, atau alat otomatis lainnya untuk mengakses, mengumpulkan, atau memanipulasi data Platform;</li>
                            <li>Menyebarkan virus, malware, atau kode berbahaya lainnya melalui Platform;</li>
                            <li>Mengunggah konten yang bersifat SARA, pornografi, ujaran kebencian, hoaks, atau konten ilegal lainnya;</li>
                            <li>Melakukan transaksi di luar Platform (off-platform transaction) yang dimaksudkan untuk menghindari biaya layanan; dan</li>
                            <li>Melakukan tindakan lain yang secara wajar dianggap oleh Sahabatku sebagai merugikan Platform, Pengguna lain, atau pihak ketiga.</li>
                        </ul>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 7: BARANG TERLARANG & BATASAN        --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-7" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">7</span>
                            Barang Terlarang dan Batasan Pengiriman
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Layanan pengiriman Sahabatku Barang dan layanan lainnya yang melibatkan pengangkutan fisik <strong class="text-gray-700">dilarang keras</strong> digunakan untuk mengirimkan, mengangkut, atau memfasilitasi perpindahan barang-barang berikut:
                        </p>
                        <div class="bg-red-50 border border-red-200 rounded-xl p-5 mb-6">
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-ban text-red-600 mt-0.5"></i>
                                <div>
                                    <p class="text-sm text-red-800 leading-relaxed font-bold mb-3">
                                        DAFTAR BARANG TERLARANG (PROHIBITED ITEMS):
                                    </p>
                                    <ol class="text-sm text-red-800 leading-relaxed space-y-2 list-decimal list-inside">
                                        <li><strong>Narkotika, psikotropika, dan zat adiktif lainnya</strong> (termasuk prekursor narkotika) sebagaimana diatur dalam UU No. 35 Tahun 2009 tentang Narkotika dan peraturan pelaksanaannya;</li>
                                        <li><strong>Senjata api, senjata tajam, amunisi, bahan peledak,</strong> dan benda-benda lain yang termasuk dalam kategori senjata sesuai peraturan perundang-undangan;</li>
                                        <li><strong>Bahan kimia berbahaya dan beracun (B3),</strong> termasuk bahan mudah terbakar, korosif, radioaktif, oksidator, gas bertekanan, dan bahan biologis menular;</li>
                                        <li><strong>Uang tunai, logam mulia, batu permata,</strong> surat berharga, dan instrumen keuangan lainnya yang memiliki nilai nominal;</li>
                                        <li><strong>Dokumen identitas asli milik orang lain</strong> (KTP, Paspor, SIM, Akta) yang tidak disertai surat kuasa yang sah;</li>
                                        <li><strong>Organ tubuh manusia, bagian tubuh manusia,</strong> dan/atau cairan tubuh manusia;</li>
                                        <li><strong>Hewan hidup</strong> tanpa pengemasan dan perizinan yang sesuai;</li>
                                        <li><strong>Barang hasil kejahatan</strong> (stolen goods) atau barang yang diperoleh secara ilegal;</li>
                                        <li><strong>Materi pornografi</strong> dan konten yang melanggar kesusilaan;</li>
                                        <li><strong>Barang-barang yang dilindungi hukum</strong> seperti flora/fauna langka yang dilindungi, artefak budaya, dan benda cagar budaya;</li>
                                        <li><strong>Barang palsu, bajakan, atau yang melanggar hak kekayaan intelektual</strong> pihak ketiga; dan</li>
                                        <li><strong>Barang lainnya</strong> yang dilarang oleh hukum dan peraturan perundang-undangan Republik Indonesia yang berlaku.</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Customer yang mengirimkan barang terlarang bertanggung jawab penuh secara hukum atas segala konsekuensi yang timbul, termasuk tuntutan pidana dan perdata. Sahabatku berhak untuk menghentikan pengiriman, menahan barang, melaporkan kepada pihak berwajib, dan menangguhkan akun Customer yang bersangkutan secara permanen. Mitra Driver berhak menolak pesanan apabila memiliki alasan yang wajar untuk mencurigai bahwa paket berisi barang terlarang.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">7.2 Batasan Nilai Deklarasi</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Untuk layanan Sahabatku Barang, nilai maksimum barang yang direkomendasikan untuk dikirim adalah <strong class="text-gray-700">Rp2.000.000 (dua juta Rupiah)</strong> per pengiriman. Pengiriman barang dengan nilai lebih tinggi dilakukan atas risiko Customer sendiri. Sahabatku sangat menyarankan Customer untuk menggunakan fitur <strong class="text-gray-700">"Asuransi Pengiriman"</strong> (apabila tersedia) untuk perlindungan tambahan atas barang bernilai tinggi.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 8: KETENTUAN MITRA DRIVER            --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-8" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">8</span>
                            Ketentuan Khusus Mitra Driver
                        </h2>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">8.1 Status Hubungan Hukum</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Mitra Driver merupakan <strong class="text-gray-700">mitra independen (independent contractor)</strong> dan bukan karyawan, agen, perwakilan, atau joint venture dari PT Sahabatku Delivery Indonesia. Hubungan antara Sahabatku dan Mitra Driver bersifat kemitraan berdasarkan Perjanjian Kemitraan yang terpisah dari Ketentuan ini. Mitra Driver tidak berhak atas tunjangan karyawan, termasuk namun tidak terbatas pada gaji tetap, tunjangan kesehatan, cuti, pesangon, dan hak-hak ketenagakerjaan lainnya.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">8.2 Persyaratan Mitra Driver</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Untuk menjadi dan tetap menjadi Mitra Driver aktif, setiap calon dan Mitra Driver wajib memenuhi persyaratan berikut:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Warga Negara Indonesia berusia minimal 18 (delapan belas) tahun;</li>
                            <li>Memiliki Surat Izin Mengemudi (SIM) yang sesuai dan masih berlaku (SIM C untuk layanan motor, SIM A untuk layanan mobil);</li>
                            <li>Memiliki kendaraan bermotor yang memenuhi standar kelayakan yang ditetapkan oleh Sahabatku, termasuk tahun produksi minimum, kondisi fisik, dan kelengkapan surat-surat kendaraan (STNK, BPKB, pajak kendaraan yang masih berlaku);</li>
                            <li>Lulus verifikasi identitas, pemeriksaan latar belakang (background check), dan uji kelayakan berkendara;</li>
                            <li>Menggunakan smartphone dengan spesifikasi minimal yang ditetapkan dan koneksi internet yang stabil;</li>
                            <li>Mematuhi standar penampilan, perilaku, dan keselamatan yang ditetapkan oleh Sahabatku; dan</li>
                            <li>Menjaga rating minimum sebagaimana ditentukan oleh Sahabatku untuk terus dapat menerima pesanan.</li>
                        </ul>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">8.3 Komisi dan Pendapatan</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sahabatku mengenakan komisi (service fee) atas setiap transaksi yang berhasil diselesaikan oleh Mitra Driver melalui Platform. Besaran komisi ditetapkan dalam Perjanjian Kemitraan dan dapat berubah dari waktu ke waktu dengan pemberitahuan kepada Mitra Driver. Mitra Driver juga berkesempatan memperoleh pendapatan tambahan melalui program insentif, bonus performa, dan tips dari Customer (apabila fitur tersedia). Pencairan pendapatan Mitra Driver dilakukan secara harian atau sesuai jadwal yang ditetapkan melalui rekening bank yang terdaftar.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 9: FRAUD & SANKSI AKUN               --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-9" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">9</span>
                            Pencegahan Penipuan (Fraud) dan Sanksi Akun
                        </h2>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">9.1 Definisi Perilaku Fraud</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Sahabatku menerapkan sistem deteksi penipuan yang canggih dan komprehensif. Perilaku yang dikategorikan sebagai fraud meliputi namun tidak terbatas pada:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li><strong class="text-gray-700">Fake order (pesanan palsu):</strong> Membuat pesanan fiktif menggunakan akun sendiri atau akun yang dikendalikan untuk mengumpulkan insentif atau bonus;</li>
                            <li><strong class="text-gray-700">GPS spoofing:</strong> Memanipulasi data lokasi GPS perangkat untuk mempengaruhi pencocokan pesanan, penghitungan tarif, atau perolehan insentif;</li>
                            <li><strong class="text-gray-700">Multi-accounting:</strong> Membuat atau mengoperasikan lebih dari satu akun aktif oleh individu yang sama untuk memperoleh keuntungan dari Promosi berulang kali;</li>
                            <li><strong class="text-gray-700">Promo abuse:</strong> Menggunakan voucher, kode promo, atau program loyalitas secara tidak sah, termasuk menggunakan kode yang bukan ditujukan untuk Pengguna tersebut;</li>
                            <li><strong class="text-gray-700">Chargeback fraud:</strong> Mengajukan sengketa pembayaran atau permintaan pengembalian dana kepada bank penerbit kartu kredit/debit atas transaksi yang sah dan telah diterima layanannya;</li>
                            <li><strong class="text-gray-700">Identity fraud:</strong> Menggunakan identitas palsu, identitas orang lain, atau dokumen palsu/dipalsukan untuk mendaftar atau mengoperasikan akun;</li>
                            <li><strong class="text-gray-700">Kolusi:</strong> Kerja sama antara Customer dan Mitra Driver untuk membuat pesanan fiktif atau memanipulasi tarif demi keuntungan bersama; dan</li>
                            <li><strong class="text-gray-700">Manipulasi rating:</strong> Memberikan rating atau ulasan palsu, membeli rating, atau menggunakan taktik lain untuk memanipulasi sistem reputasi.</li>
                        </ul>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">9.2 Sistem Sanksi Bertingkat</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Sahabatku menerapkan sistem sanksi bertingkat terhadap pelaku pelanggaran dan fraud:
                        </p>
                        <div class="overflow-x-auto mb-6">
                            <table class="w-full text-sm text-left border border-gray-200 rounded-xl overflow-hidden">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-5 py-3 font-semibold text-gray-700 border-b border-gray-200">Tingkat</th>
                                        <th class="px-5 py-3 font-semibold text-gray-700 border-b border-gray-200">Jenis Pelanggaran</th>
                                        <th class="px-5 py-3 font-semibold text-gray-700 border-b border-gray-200">Sanksi</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-600">
                                    <tr class="border-b border-gray-100">
                                        <td class="px-5 py-3 font-medium text-yellow-700">Tingkat 1 — Peringatan</td>
                                        <td class="px-5 py-3">Pelanggaran ringan / pertama kali (pembatalan berlebihan, perilaku tidak sopan)</td>
                                        <td class="px-5 py-3">Peringatan tertulis + edukasi ketentuan</td>
                                    </tr>
                                    <tr class="border-b border-gray-100 bg-gray-50/50">
                                        <td class="px-5 py-3 font-medium text-orange-700">Tingkat 2 — Penangguhan</td>
                                        <td class="px-5 py-3">Pelanggaran berulang / sedang (promo abuse skala kecil, rating palsu)</td>
                                        <td class="px-5 py-3">Penangguhan akun 7–30 hari + pencabutan promosi</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="px-5 py-3 font-medium text-red-700">Tingkat 3 — Pembekuan</td>
                                        <td class="px-5 py-3">Pelanggaran berat (GPS spoofing, multi-accounting, fake order)</td>
                                        <td class="px-5 py-3">Pembekuan akun permanen + penyitaan saldo + pelaporan hukum</td>
                                    </tr>
                                    <tr>
                                        <td class="px-5 py-3 font-medium text-red-900">Tingkat 4 — Tindakan Hukum</td>
                                        <td class="px-5 py-3">Tindak pidana (pencurian identitas, penipuan terorganisir)</td>
                                        <td class="px-5 py-3">Penghapusan akun permanen + pelaporan kepada penegak hukum + gugatan perdata</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sahabatku berhak, atas pertimbangan sendiri dan <strong class="text-gray-700">tanpa kewajiban untuk memberikan pemberitahuan terlebih dahulu</strong>, untuk langsung menerapkan sanksi pada tingkat mana pun berdasarkan tingkat keparahan pelanggaran. Keputusan Sahabatku dalam menerapkan sanksi bersifat final dan tidak dapat diganggu gugat, kecuali Pengguna dapat memberikan bukti yang cukup untuk membantah temuan pelanggaran melalui mekanisme banding yang tersedia.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 10: HAK KEKAYAAN INTELEKTUAL         --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-10" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">10</span>
                            Hak Kekayaan Intelektual
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Seluruh hak kekayaan intelektual yang terkait dengan Platform — termasuk namun tidak terbatas pada nama "Sahabatku Delivery", logo, merek dagang, merek layanan, nama dagang, desain, tata letak, kode sumber, algoritma, arsitektur sistem, antarmuka pengguna (UI), pengalaman pengguna (UX), konten editorial, basis data, dokumentasi teknis, dan seluruh materi lainnya — merupakan milik eksklusif PT Sahabatku Delivery Indonesia atau pemberi lisensinya, dan dilindungi oleh Undang-Undang Hak Cipta, Undang-Undang Merek, Undang-Undang Paten, serta perjanjian internasional terkait hak kekayaan intelektual.
                        </p>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Pengguna diberikan lisensi terbatas, non-eksklusif, tidak dapat dipindahtangankan, dan dapat dicabut untuk mengakses dan menggunakan Platform semata-mata untuk tujuan penggunaan Layanan sesuai Ketentuan ini. Lisensi ini tidak memberikan hak kepada Pengguna untuk: mereproduksi, memodifikasi, mendistribusikan, menjual, menyewakan, atau membuat karya turunan dari Platform atau bagian mana pun daripadanya; menggunakan merek dagang, logo, atau identitas visual Sahabatku tanpa persetujuan tertulis; atau mengklaim kepemilikan atas fitur, data, atau teknologi Platform.
                        </p>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Dengan mengunggah Konten Pengguna ke Platform, Anda memberikan kepada Sahabatku lisensi non-eksklusif, bebas royalti, dapat disublisensikan, berlaku di seluruh dunia, dan tanpa batas waktu untuk menggunakan, mereproduksi, memodifikasi, menampilkan, dan mendistribusikan Konten Pengguna tersebut untuk keperluan operasional Platform, pemasaran, dan pengembangan layanan.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 11: BATASAN TANGGUNG JAWAB           --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-11" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">11</span>
                            Batasan Tanggung Jawab
                        </h2>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">11.1 Penyediaan Layanan "As Is"</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Platform dan seluruh Layanan yang tersedia di dalamnya disediakan dalam kondisi <strong class="text-gray-700">"sebagaimana adanya" (as is)</strong> dan <strong class="text-gray-700">"sebagaimana tersedia" (as available)</strong> tanpa jaminan dalam bentuk apa pun, baik tersurat maupun tersirat. Sahabatku tidak memberikan jaminan bahwa: (a) Platform akan berfungsi tanpa gangguan, tanpa kesalahan, atau bebas dari virus dan komponen berbahaya; (b) hasil yang diperoleh dari penggunaan Platform akan akurat atau dapat diandalkan; (c) kualitas Layanan akan memenuhi ekspektasi Anda; atau (d) Mitra Driver/Merchant akan tersedia di area dan waktu yang Anda inginkan.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">11.2 Batasan Tanggung Jawab Sahabatku</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Sepanjang diperkenankan oleh hukum yang berlaku, Sahabatku <strong class="text-gray-700">tidak bertanggung jawab</strong> atas:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Kerugian langsung, tidak langsung, insidental, khusus, konsekuensial, atau punitif yang timbul dari atau sehubungan dengan penggunaan atau ketidakmampuan menggunakan Platform;</li>
                            <li>Tindakan, kelalaian, perilaku, atau kesalahan Mitra Driver dan/atau Mitra Merchant dalam menyediakan layanan, mengingat mereka merupakan mitra independen;</li>
                            <li>Kecelakaan, cedera, kematian, atau kerusakan properti yang terjadi selama atau terkait dengan penggunaan Layanan, kecuali terbukti disebabkan oleh kesalahan atau kelalaian berat Sahabatku;</li>
                            <li>Kehilangan, kerusakan, atau keterlambatan pengiriman barang melalui layanan Sahabatku Barang yang melampaui batas nilai deklarasi;</li>
                            <li>Kualitas, keamanan pangan, kehalalan, atau kesesuaian produk makanan/minuman yang disediakan oleh Mitra Merchant;</li>
                            <li>Kehilangan keuntungan, pendapatan, data, goodwill, atau kerugian ekonomi lainnya; dan</li>
                            <li>Gangguan layanan yang disebabkan oleh pemeliharaan sistem, serangan siber, atau keadaan di luar kendali yang wajar dari Sahabatku.</li>
                        </ul>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">11.3 Perlindungan Asuransi</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sahabatku dapat menyediakan program perlindungan asuransi melalui kerja sama dengan perusahaan asuransi berlisensi untuk jenis layanan tertentu, termasuk namun tidak terbatas pada: asuransi kecelakaan penumpang pada layanan Sahabatku Motor dan Sahabatku Mobil, serta asuransi pengiriman barang pada layanan Sahabatku Barang. Syarat, ketentuan, cakupan, pengecualian, dan prosedur klaim asuransi diatur dalam polis asuransi yang terpisah dan tunduk pada ketentuan perusahaan asuransi mitra. Sahabatku bukan merupakan penanggung (insurer) dan tidak bertanggung jawab atas keputusan klaim yang dibuat oleh perusahaan asuransi.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 12: GANTI RUGI DAN INDEMNIFIKASI     --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-12" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">12</span>
                            Ganti Rugi dan Indemnifikasi
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Anda setuju untuk membebaskan, membela, dan mengganti kerugian (<em>indemnify, defend, and hold harmless</em>) PT Sahabatku Delivery Indonesia, termasuk direksi, komisaris, pejabat, karyawan, agen, afiliasi, penerus, dan pihak yang ditugaskan, dari dan terhadap seluruh klaim, tuntutan, gugatan, kerugian, tanggung jawab, biaya, dan pengeluaran (termasuk namun tidak terbatas pada biaya pengacara yang wajar) yang timbul dari atau sehubungan dengan:
                        </p>
                        <ol class="list-decimal list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Penggunaan atau penyalahgunaan Platform dan/atau Layanan oleh Anda;</li>
                            <li>Pelanggaran Anda terhadap ketentuan dalam dokumen ini atau kebijakan turunannya;</li>
                            <li>Pelanggaran Anda terhadap hak-hak pihak ketiga, termasuk hak kekayaan intelektual, hak privasi, dan hak publisitas;</li>
                            <li>Konten Pengguna yang Anda unggah, kirimkan, atau tampilkan melalui Platform;</li>
                            <li>Pengiriman barang terlarang atau barang yang melanggar hukum melalui layanan Sahabatku Barang;</li>
                            <li>Tindakan ilegal atau pelanggaran hukum yang Anda lakukan dengan menggunakan atau melalui Platform; dan</li>
                            <li>Klaim pajak yang timbul dari aktivitas Anda pada Platform yang seharusnya menjadi kewajiban Anda.</li>
                        </ol>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Kewajiban indemnifikasi ini tetap berlaku setelah pengakhiran Ketentuan ini dan/atau penghapusan akun Anda dari Platform.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 13: FORCE MAJEURE                    --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-13" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">13</span>
                            Keadaan Kahar (Force Majeure)
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sahabatku tidak bertanggung jawab atas keterlambatan atau kegagalan dalam memenuhi kewajiban berdasarkan Ketentuan ini yang disebabkan oleh keadaan di luar kendali yang wajar dari Sahabatku ("Keadaan Kahar" atau <em>"Force Majeure"</em>), termasuk namun tidak terbatas pada:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Bencana alam (gempa bumi, tsunami, banjir, tanah longsor, letusan gunung berapi, angin topan, dan fenomena alam lainnya);</li>
                            <li>Epidemi, pandemi, wabah penyakit menular, dan krisis kesehatan masyarakat;</li>
                            <li>Perang, konflik bersenjata, aksi terorisme, kerusuhan, pemberontakan, dan gangguan keamanan nasional;</li>
                            <li>Perubahan kebijakan pemerintah, pemberlakuan darurat, pembatasan perjalanan, lockdown, dan regulasi baru yang berdampak pada operasional;</li>
                            <li>Pemadaman listrik berskala luas, gangguan telekomunikasi, dan kegagalan infrastruktur internet;</li>
                            <li>Serangan siber (cyber attack), termasuk distributed denial-of-service (DDoS), ransomware, dan peretasan sistem;</li>
                            <li>Pemogokan massal, aksi demonstrasi yang mempengaruhi operasional, dan gangguan rantai pasok; dan</li>
                            <li>Peristiwa atau keadaan lain yang secara wajar tidak dapat diprediksi, dicegah, atau diatasi oleh Sahabatku.</li>
                        </ul>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Dalam hal terjadi Keadaan Kahar, Sahabatku akan berupaya dengan itikad baik untuk meminimalkan dampak terhadap Pengguna dan akan melanjutkan kewajiban segera setelah Keadaan Kahar berakhir atau dapat diatasi. Sahabatku akan memberikan pemberitahuan kepada Pengguna melalui Platform, email, atau kanal komunikasi resmi lainnya mengenai dampak Keadaan Kahar terhadap Layanan.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 14: PERUBAHAN KETENTUAN              --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-14" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">14</span>
                            Perubahan Syarat dan Ketentuan
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sahabatku berhak untuk mengubah, memperbarui, menambahkan, atau menghapus ketentuan dalam dokumen ini dari waktu ke waktu atas pertimbangan sendiri. Perubahan dapat dilakukan untuk mencerminkan: perubahan pada Layanan atau fitur Platform; perkembangan regulasi dan peraturan perundang-undangan; hasil evaluasi operasional; umpan balik dari Pengguna; atau alasan bisnis yang sah lainnya.
                        </p>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Pemberitahuan atas perubahan material akan diberikan melalui satu atau beberapa mekanisme berikut:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Notifikasi dalam aplikasi (in-app notification) yang memerlukan pengakuan dari Anda;</li>
                            <li>Pengiriman pemberitahuan melalui email ke alamat terdaftar;</li>
                            <li>Tampilan banner atau pop-up informasi di halaman utama Platform; dan/atau</li>
                            <li>Publikasi versi terbaru Ketentuan di situs web resmi Sahabatku Delivery.</li>
                        </ul>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Penggunaan Layanan yang berkelanjutan oleh Anda setelah tanggal berlakunya perubahan akan dianggap sebagai penerimaan dan persetujuan Anda terhadap Ketentuan yang telah diperbarui. Apabila Anda tidak menyetujui perubahan tersebut, Anda berhak untuk menghentikan penggunaan Platform dan menutup akun Anda.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 15: HUKUM & PENYELESAIAN SENGKETA    --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-15" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">15</span>
                            Hukum yang Berlaku dan Penyelesaian Sengketa
                        </h2>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">15.1 Hukum yang Berlaku</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Syarat dan Ketentuan ini diatur oleh, ditafsirkan, dan dilaksanakan sesuai dengan hukum Negara Republik Indonesia. Setiap hak dan kewajiban yang timbul dari Ketentuan ini tunduk pada yurisdiksi hukum Republik Indonesia tanpa memandang pertentangan prinsip-prinsip hukum (conflict of laws principles).
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">15.2 Penyelesaian Sengketa Internal</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sahabatku menyediakan mekanisme penyelesaian sengketa internal bagi Pengguna yang mengalami permasalahan terkait Layanan. Pengguna dapat mengajukan keluhan melalui Pusat Bantuan di dalam aplikasi, email ke <strong class="text-gray-700">cs@sahabatkudelivery.id</strong>, atau kanal resmi lainnya. Tim penyelesaian sengketa Sahabatku akan menginvestigasi dan memberikan tanggapan dalam waktu <strong class="text-gray-700">7 (tujuh) hari kerja</strong> sejak keluhan diterima lengkap.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">15.3 Mekanisme Penyelesaian Sengketa Formal</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Apabila penyelesaian sengketa internal tidak menghasilkan kesepakatan, sengketa akan diselesaikan melalui mekanisme bertingkat berikut:
                        </p>
                        <ol class="list-decimal list-inside text-gray-600 leading-relaxed mb-6 space-y-3 pl-4">
                            <li>
                                <strong class="text-gray-700">Musyawarah untuk Mufakat:</strong> Para pihak akan berupaya menyelesaikan sengketa secara damai melalui musyawarah langsung selama 30 (tiga puluh) hari kalender sejak tanggal pemberitahuan tertulis mengenai sengketa.
                            </li>
                            <li>
                                <strong class="text-gray-700">Mediasi:</strong> Apabila musyawarah tidak berhasil, para pihak sepakat untuk menempuh mediasi melalui mediator independen dan netral yang disepakati bersama, dengan biaya mediasi ditanggung secara bersama-sama.
                            </li>
                            <li>
                                <strong class="text-gray-700">Arbitrase:</strong> Apabila mediasi tidak berhasil dalam waktu 60 (enam puluh) hari, sengketa akan diselesaikan secara final melalui arbitrase yang diselenggarakan oleh <strong class="text-gray-700">Badan Arbitrase Nasional Indonesia (BANI)</strong> sesuai dengan Peraturan dan Prosedur BANI yang berlaku pada saat itu. Arbitrase akan dilaksanakan di Jakarta dalam bahasa Indonesia dengan jumlah arbiter ganjil. Putusan arbitrase bersifat final dan mengikat para pihak.
                            </li>
                            <li>
                                <strong class="text-gray-700">Pengadilan:</strong> Tanpa mengesampingkan kewajiban untuk menempuh mekanisme penyelesaian sengketa di atas, untuk sengketa yang tidak dapat diselesaikan melalui arbitrase atau yang memerlukan tindakan sementara (interim measures), para pihak sepakat untuk tunduk pada yurisdiksi eksklusif <strong class="text-gray-700">Pengadilan Negeri Jakarta Selatan</strong>.
                            </li>
                        </ol>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- PASAL 16: KETENTUAN PENUTUP                --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="pasal-16" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">16</span>
                            Ketentuan Penutup
                        </h2>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">16.1 Keterpisahan (Severability)</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Apabila suatu ketentuan dalam dokumen ini dinyatakan tidak sah, tidak berlaku, atau tidak dapat dilaksanakan oleh pengadilan atau lembaga yang berwenang, maka ketidakabsahan tersebut tidak mempengaruhi keberlakuan dan daya laksana ketentuan-ketentuan lainnya dalam dokumen ini. Ketentuan yang tidak sah tersebut akan digantikan dengan ketentuan yang sah yang memiliki maksud dan tujuan ekonomis yang paling mendekati ketentuan yang digantikan.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">16.2 Pengalihan (Assignment)</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Anda tidak boleh mengalihkan atau memindahkan hak dan kewajiban Anda berdasarkan Ketentuan ini kepada pihak mana pun tanpa persetujuan tertulis dari Sahabatku. Sahabatku berhak untuk mengalihkan, mentransfer, atau mensublisensikan sebagian atau seluruh hak dan kewajibannya kepada afiliasi, anak perusahaan, atau pihak ketiga mana pun tanpa persetujuan Anda.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">16.3 Keseluruhan Perjanjian</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Ketentuan ini, bersama dengan Kebijakan Privasi, Perjanjian Kemitraan (untuk Mitra Driver/Merchant), dan seluruh kebijakan turunan yang dipublikasikan di Platform, merupakan keseluruhan perjanjian antara Anda dan Sahabatku sehubungan dengan penggunaan Platform dan Layanan, serta menggantikan seluruh perjanjian, pernyataan, dan pemahaman sebelumnya, baik lisan maupun tertulis, terkait hal yang sama.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">16.4 Tidak Ada Pelepasan Hak (No Waiver)</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Kegagalan atau keterlambatan Sahabatku dalam melaksanakan hak atau upaya hukum berdasarkan Ketentuan ini tidak berarti pelepasan atas hak atau upaya hukum tersebut. Pelepasan atas suatu pelanggaran tidak berarti pelepasan atas pelanggaran berikutnya atau pelanggaran lainnya.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">16.5 Bahasa</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Dalam hal terdapat ketidaksesuaian antara versi bahasa Indonesia dan versi terjemahan dalam bahasa lain dari Ketentuan ini, maka versi bahasa Indonesia yang akan berlaku dan diutamakan.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">16.6 Informasi Kontak</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Untuk pertanyaan, keluhan, atau permintaan informasi terkait Syarat dan Ketentuan ini, Anda dapat menghubungi:
                        </p>
                        <div class="bg-gray-50 rounded-xl border border-gray-200 p-6 mb-6">
                            <h4 class="font-bold text-gray-800 mb-4">PT Sahabatku Delivery Indonesia</h4>
                            <div class="space-y-3">
                                <div class="flex items-start gap-3">
                                    <i class="fa-solid fa-building text-blue-600 text-sm mt-0.5 w-5 text-center"></i>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-700">Kantor Pusat</p>
                                        <p class="text-sm text-gray-600">Jl. Inovasi Digital No. 88, Lantai 15, Gedung Sahabatku Tower, Kebayoran Baru, Jakarta Selatan 12345, Indonesia</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <i class="fa-solid fa-scale-balanced text-blue-600 text-sm mt-0.5 w-5 text-center"></i>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-700">Divisi Legal & Kepatuhan</p>
                                        <p class="text-sm text-gray-600">Email: <a href="mailto:legal@sahabatkudelivery.id" class="text-blue-600 hover:underline">legal@sahabatkudelivery.id</a></p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <i class="fa-solid fa-headset text-blue-600 text-sm mt-0.5 w-5 text-center"></i>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-700">Layanan Pelanggan</p>
                                        <p class="text-sm text-gray-600">Email: <a href="mailto:cs@sahabatkudelivery.id" class="text-blue-600 hover:underline">cs@sahabatkudelivery.id</a></p>
                                        <p class="text-sm text-gray-600">Telepon: <a href="tel:+62211234567" class="text-blue-600 hover:underline">(021) 1234-567</a> (Senin–Jumat, 08.00–17.00 WIB)</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <i class="fa-solid fa-globe text-blue-600 text-sm mt-0.5 w-5 text-center"></i>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-700">Situs Web</p>
                                        <p class="text-sm text-gray-600"><a href="https://www.sahabatkudelivery.id" class="text-blue-600 hover:underline">www.sahabatkudelivery.id</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Final Signature --}}
                        <div class="mt-12 pt-8 border-t border-gray-200">
                            <p class="text-gray-600 leading-relaxed text-justify mb-4">
                                Syarat dan Ketentuan ini terakhir diperbarui pada tanggal <strong class="text-gray-700">14 Juli 2026</strong> dan berlaku efektif sejak tanggal tersebut.
                            </p>
                            <p class="text-gray-600 leading-relaxed text-justify mb-6">
                                Dengan menggunakan Platform dan Layanan Sahabatku Delivery, Anda mengakui bahwa Anda telah membaca, memahami, dan menyetujui untuk terikat oleh seluruh ketentuan dalam dokumen ini.
                            </p>
                            <div class="mt-6">
                                <p class="text-sm font-bold text-gray-800">PT Sahabatku Delivery Indonesia</p>
                                <p class="text-sm text-gray-500 mt-1">Divisi Legal & Kepatuhan</p>
                                <p class="text-sm text-gray-500">Jakarta Selatan, Indonesia</p>
                            </div>
                        </div>
                    </div>
                </main>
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
                        <li><a href="#" class="text-sm text-gray-400 hover:text-white transition-colors duration-200">Media & Pers</a></li>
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
            threshold: 0.1,
            rootMargin: '0px 0px -40px 0px'
        });
        fadeElements.forEach(el => revealObserver.observe(el));
        // ── Table of Contents: Active Section Highlight ──────
        const tocLinks = document.querySelectorAll('#toc-nav .toc-link');
        const legalSections = document.querySelectorAll('.legal-prose h2[id]');
        function updateTocHighlight() {
            let currentSection = '';
            legalSections.forEach(section => {
                const top = section.offsetTop - 120;
                if (window.scrollY >= top) {
                    currentSection = section.getAttribute('id');
                }
            });
            tocLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + currentSection) {
                    link.classList.add('active');
                }
            });
        }
        window.addEventListener('scroll', updateTocHighlight);
        updateTocHighlight();
    </script>
</body>
</html>
