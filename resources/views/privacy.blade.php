<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Kebijakan Privasi Sahabatku Delivery — Pelajari bagaimana kami mengumpulkan, menggunakan, dan melindungi data pribadi Anda.">
    <meta name="keywords" content="kebijakan privasi, privacy policy, sahabatku delivery, perlindungan data, data pribadi">
    <meta name="author" content="Sahabatku Delivery">
    <title>Kebijakan Privasi — Sahabatku Delivery</title>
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
                    <span class="text-gray-600 font-medium">Kebijakan Privasi</span>
                </nav>
                {{-- Page Title --}}
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center">
                        <i class="fa-solid fa-shield-halved text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight">
                            Kebijakan <span class="gradient-text">Privasi</span>
                        </h1>
                    </div>
                </div>
                <p class="text-lg text-gray-600 max-w-2xl mt-4">
                    Dokumen ini menjelaskan bagaimana PT Sahabatku Delivery Indonesia mengumpulkan, menggunakan, menyimpan, dan melindungi data pribadi Anda.
                </p>
                {{-- Meta info pills --}}
                <div class="flex flex-wrap items-center gap-3 mt-6">
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 border border-blue-100 rounded-full text-xs font-semibold text-blue-700">
                        <i class="fa-regular fa-calendar"></i>
                        Berlaku sejak: 13 Juli 2026
                    </span>
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 border border-gray-200 rounded-full text-xs font-semibold text-gray-600">
                        <i class="fa-regular fa-clock"></i>
                        Terakhir diperbarui: 13 Juli 2026
                    </span>
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 border border-gray-200 rounded-full text-xs font-semibold text-gray-600">
                        <i class="fa-regular fa-file-lines"></i>
                        Versi 2.1
                    </span>
                </div>
            </div>
        </div>
    </section>
    {{-- ╔══════════════════════════════════════════════════════════════╗ --}}
    {{-- ║  MAIN CONTENT: KEBIJAKAN PRIVASI                           ║ --}}
    {{-- ╚══════════════════════════════════════════════════════════════╝ --}}
    <section class="pb-20 lg:pb-28 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-[280px_1fr] gap-8 items-start">
                {{-- ── Sidebar: Table of Contents (Desktop) ── --}}
                <aside class="hidden lg:block sticky top-24 fade-up">
                    <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6">
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Daftar Isi</h3>
                        <nav class="space-y-1" id="toc-nav">
                            <a href="#bab-1" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                1. Pendahuluan
                            </a>
                            <a href="#bab-2" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                2. Data yang Kami Kumpulkan
                            </a>
                            <a href="#bab-3" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                3. Penggunaan Data
                            </a>
                            <a href="#bab-4" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                4. Pembagian Data
                            </a>
                            <a href="#bab-5" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                5. Penyimpanan & Retensi
                            </a>
                            <a href="#bab-6" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                6. Keamanan Data
                            </a>
                            <a href="#bab-7" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                7. Hak Pengguna
                            </a>
                            <a href="#bab-8" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                8. Cookie & Teknologi Pelacakan
                            </a>
                            <a href="#bab-9" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                9. Perlindungan Data Anak
                            </a>
                            <a href="#bab-10" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                10. Transfer Data Internasional
                            </a>
                            <a href="#bab-11" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                11. Perubahan Kebijakan
                            </a>
                            <a href="#bab-12" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                12. Hukum yang Berlaku
                            </a>
                            <a href="#bab-13" class="toc-link block px-3 py-2 text-sm font-medium text-gray-600 rounded-lg">
                                13. Hubungi Kami
                            </a>
                        </nav>
                    </div>
                    {{-- Quick Action Card --}}
                    <div class="bg-blue-600 rounded-2xl p-6 mt-6 text-white">
                        <div class="w-10 h-10 bg-white/15 rounded-xl flex items-center justify-center mb-4">
                            <i class="fa-solid fa-question text-white text-lg"></i>
                        </div>
                        <h4 class="font-bold mb-2">Ada Pertanyaan?</h4>
                        <p class="text-blue-100 text-sm leading-relaxed mb-4">Hubungi tim Data Protection Officer kami untuk pertanyaan seputar privasi.</p>
                        <a href="mailto:privacy@sahabatkudelivery.id" class="inline-flex items-center gap-2 px-4 py-2 bg-white text-blue-600 text-sm font-semibold rounded-xl hover:bg-blue-50 transition-colors">
                            <i class="fa-solid fa-envelope text-xs"></i>
                            Hubungi DPO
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
                            <a href="#bab-1" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">1. Pendahuluan</a>
                            <a href="#bab-2" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">2. Data yang Kami Kumpulkan</a>
                            <a href="#bab-3" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">3. Penggunaan Data</a>
                            <a href="#bab-4" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">4. Pembagian Data</a>
                            <a href="#bab-5" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">5. Penyimpanan & Retensi</a>
                            <a href="#bab-6" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">6. Keamanan Data</a>
                            <a href="#bab-7" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">7. Hak Pengguna</a>
                            <a href="#bab-8" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">8. Cookie & Teknologi Pelacakan</a>
                            <a href="#bab-9" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">9. Perlindungan Data Anak</a>
                            <a href="#bab-10" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">10. Transfer Data Internasional</a>
                            <a href="#bab-11" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">11. Perubahan Kebijakan</a>
                            <a href="#bab-12" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">12. Hukum yang Berlaku</a>
                            <a href="#bab-13" class="block px-3 py-2 text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg">13. Hubungi Kami</a>
                        </nav>
                    </div>
                    {{-- Legal Content Card --}}
                    <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 sm:p-8 lg:p-10 xl:p-12 legal-prose">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- BAB 1: PENDAHULUAN                         --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="bab-1" class="text-xl lg:text-2xl font-bold text-gray-800 mt-0 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">1</span>
                            Pendahuluan
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Kebijakan Privasi ini ("Kebijakan") disusun dan diterbitkan oleh <strong class="text-gray-800">PT Sahabatku Delivery Indonesia</strong> ("Sahabatku", "kami", atau "Perusahaan"), suatu perseroan terbatas yang didirikan berdasarkan hukum Negara Republik Indonesia, berkedudukan di Jakarta Selatan, yang mengoperasikan platform teknologi multi-layanan berbasis aplikasi seluler dan situs web di bawah merek dagang <strong class="text-gray-800">Sahabatku Delivery</strong>.
                        </p>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Kebijakan ini berlaku terhadap seluruh pengguna layanan Sahabatku Delivery, termasuk namun tidak terbatas pada pelanggan ("Customer"), mitra pengemudi ("Driver"), mitra merchant ("Merchant"), serta setiap pihak yang mengakses, mengunduh, atau menggunakan aplikasi dan situs web Sahabatku Delivery (secara kolektif disebut "Pengguna" atau "Anda").
                        </p>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Kami menyadari bahwa data pribadi Anda merupakan aset yang sangat berharga dan wajib dilindungi. Oleh karena itu, Kebijakan Privasi ini disusun untuk memberikan transparansi mengenai praktik pengumpulan, penggunaan, penyimpanan, pengungkapan, dan perlindungan data pribadi Anda sesuai dengan ketentuan peraturan perundang-undangan yang berlaku di Republik Indonesia, termasuk namun tidak terbatas pada:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi ("UU PDP");</li>
                            <li>Peraturan Pemerintah Nomor 71 Tahun 2019 tentang Penyelenggaraan Sistem dan Transaksi Elektronik;</li>
                            <li>Peraturan Menteri Komunikasi dan Informatika Nomor 20 Tahun 2016 tentang Perlindungan Data Pribadi dalam Sistem Elektronik; dan</li>
                            <li>Peraturan perundang-undangan lain yang relevan dan berlaku dari waktu ke waktu.</li>
                        </ul>
                        <div class="bg-blue-50 border border-blue-100 rounded-xl p-5 mb-6">
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-circle-info text-blue-600 mt-0.5"></i>
                                <p class="text-sm text-blue-800 leading-relaxed">
                                    <strong>Penting:</strong> Dengan mengakses, mengunduh, memasang, dan/atau menggunakan aplikasi atau layanan Sahabatku Delivery, Anda menyatakan telah membaca, memahami, dan menyetujui pengumpulan serta penggunaan data pribadi Anda sebagaimana diatur dalam Kebijakan Privasi ini. Apabila Anda tidak menyetujui ketentuan dalam Kebijakan ini, kami mohon agar Anda tidak melanjutkan penggunaan layanan kami.
                                </p>
                            </div>
                        </div>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Kebijakan Privasi ini merupakan bagian yang tidak terpisahkan dari Syarat dan Ketentuan Penggunaan Layanan Sahabatku Delivery. Istilah-istilah yang digunakan dalam Kebijakan ini namun tidak didefinisikan secara khusus, memiliki makna yang sama sebagaimana didefinisikan dalam Syarat dan Ketentuan.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- BAB 2: DATA YANG KAMI KUMPULKAN             --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="bab-2" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">2</span>
                            Data yang Kami Kumpulkan
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Dalam rangka menyediakan layanan yang aman, andal, dan berkualitas tinggi, Sahabatku Delivery mengumpulkan berbagai jenis data pribadi dari Pengguna. Data yang kami kumpulkan bergantung pada jenis layanan yang Anda gunakan, peran Anda sebagai Customer, Driver, atau Merchant, serta interaksi Anda dengan platform kami. Berikut adalah kategori data yang kami kumpulkan:
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">2.1 Data Identitas Pribadi</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Saat Anda membuat akun atau mendaftar pada platform Sahabatku Delivery, kami mengumpulkan data identitas yang diperlukan untuk memverifikasi identitas Anda dan memfasilitasi penggunaan layanan, meliputi:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Nama lengkap sesuai kartu identitas resmi;</li>
                            <li>Alamat surat elektronik (email) yang valid dan aktif;</li>
                            <li>Nomor telepon seluler yang terdaftar dan aktif;</li>
                            <li>Tanggal lahir dan jenis kelamin;</li>
                            <li>Foto profil yang diunggah secara sukarela;</li>
                            <li>Nomor Induk Kependudukan (NIK) untuk mitra Driver dan Merchant;</li>
                            <li>Foto kartu identitas (KTP/SIM/Paspor) untuk keperluan verifikasi mitra;</li>
                            <li>Nomor Surat Izin Mengemudi (SIM) dan Surat Tanda Nomor Kendaraan (STNK) untuk mitra Driver; dan</li>
                            <li>Nomor Pokok Wajib Pajak (NPWP) untuk mitra yang memenuhi ketentuan perpajakan.</li>
                        </ul>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">2.2 Data Lokasi (Geolokasi)</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Layanan Sahabatku Delivery sangat bergantung pada data lokasi untuk menghubungkan Customer dengan Driver terdekat, menghitung estimasi jarak dan tarif, serta memastikan keselamatan seluruh pihak. Data lokasi yang kami kumpulkan meliputi:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li><strong class="text-gray-700">Lokasi real-time (GPS):</strong> Data koordinat geografis perangkat Anda yang diperoleh melalui teknologi Global Positioning System (GPS), Wi-Fi, menara seluler (cell tower triangulation), dan/atau teknologi serupa lainnya;</li>
                            <li><strong class="text-gray-700">Riwayat lokasi perjalanan:</strong> Titik penjemputan (pick-up point), titik tujuan (drop-off point), rute perjalanan yang telah dilalui, dan riwayat alamat yang pernah Anda simpan;</li>
                            <li><strong class="text-gray-700">Lokasi latar belakang (background location):</strong> Khusus untuk mitra Driver, data lokasi dapat dikumpulkan saat aplikasi berjalan di latar belakang (background) untuk memungkinkan pencocokan pesanan secara optimal dan pemantauan keselamatan; dan</li>
                            <li><strong class="text-gray-700">Alamat yang disimpan:</strong> Alamat rumah, kantor, atau alamat favorit yang Anda simpan secara manual di dalam aplikasi.</li>
                        </ul>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">2.3 Data Transaksi dan Keuangan</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Untuk memproses pembayaran dan menyediakan catatan riwayat transaksi, kami mengumpulkan:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Riwayat seluruh pesanan dan transaksi (termasuk tanggal, waktu, jenis layanan, rincian tarif, metode pembayaran, dan status pemesanan);</li>
                            <li>Informasi metode pembayaran yang digunakan (termasuk sebagian nomor kartu kredit/debit yang disamarkan, nama pemegang kartu, dan tanggal kedaluwarsa);</li>
                            <li>Data rekening bank untuk pencairan pendapatan mitra Driver dan Merchant;</li>
                            <li>Saldo dan riwayat transaksi dompet digital Sahabatku Pay (apabila tersedia);</li>
                            <li>Data voucher, kode promo, dan riwayat penggunaan promosi; dan</li>
                            <li>Data tagihan, invoice, dan bukti pembayaran.</li>
                        </ul>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">2.4 Data Perangkat dan Teknis</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Untuk memastikan kompatibilitas aplikasi, mencegah penipuan, dan meningkatkan kinerja layanan, kami secara otomatis mengumpulkan informasi teknis dari perangkat Anda, meliputi:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Jenis dan model perangkat (device model), sistem operasi dan versinya;</li>
                            <li>Pengidentifikasi unik perangkat (device ID, advertising ID, IMEI apabila diizinkan);</li>
                            <li>Alamat IP (Internet Protocol), jenis jaringan, dan operator seluler;</li>
                            <li>Versi aplikasi Sahabatku Delivery yang digunakan;</li>
                            <li>Data log aplikasi (crash logs, performance logs, error logs);</li>
                            <li>Pengaturan bahasa dan zona waktu perangkat; dan</li>
                            <li>Informasi browser (apabila mengakses melalui situs web) termasuk jenis browser, resolusi layar, dan cookie identifier.</li>
                        </ul>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">2.5 Data Komunikasi dan Interaksi</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Kami juga mengumpulkan data yang timbul dari komunikasi dan interaksi Anda di dalam platform, yakni:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Pesan obrolan (chat) antara Customer dan Driver melalui fitur in-app messaging;</li>
                            <li>Rekaman panggilan telepon melalui fitur in-app calling (apabila diaktifkan, dengan pemberitahuan terlebih dahulu);</li>
                            <li>Rating dan ulasan yang Anda berikan terhadap Driver, Merchant, atau layanan;</li>
                            <li>Laporan keluhan, masukan (feedback), dan tiket bantuan yang diajukan melalui pusat bantuan;</li>
                            <li>Respons terhadap survei kepuasan pengguna; dan</li>
                            <li>Korespondensi melalui surat elektronik atau kanal komunikasi resmi lainnya.</li>
                        </ul>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">2.6 Data yang Diperoleh dari Pihak Ketiga</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Dalam keadaan tertentu, kami dapat menerima data pribadi Anda dari pihak ketiga yang sah, termasuk namun tidak terbatas pada: mitra penyedia layanan pembayaran (payment gateway), platform media sosial (apabila Anda memilih untuk masuk menggunakan akun media sosial), mitra asuransi, dan lembaga pemerintah dalam rangka verifikasi identitas. Data dari pihak ketiga akan diperlakukan dengan tingkat perlindungan yang sama sebagaimana data yang Anda berikan secara langsung.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- BAB 3: PENGGUNAAN DATA                      --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="bab-3" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">3</span>
                            Penggunaan Data
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sahabatku Delivery memproses dan menggunakan data pribadi Anda berdasarkan dasar hukum yang sah sebagaimana diatur dalam UU PDP, yaitu: persetujuan Anda, pelaksanaan perjanjian layanan, kewajiban hukum, dan/atau kepentingan sah Perusahaan. Data pribadi Anda digunakan untuk tujuan-tujuan berikut:
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">3.1 Operasional Layanan Inti</h3>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Memfasilitasi pencocokan pesanan antara Customer dan Driver terdekat pada layanan <strong class="text-gray-700">Sahabatku Motor</strong> dan <strong class="text-gray-700">Sahabatku Mobil</strong>;</li>
                            <li>Menghitung estimasi jarak, waktu tempuh, dan tarif perjalanan secara akurat;</li>
                            <li>Memproses pesanan pengiriman barang melalui layanan <strong class="text-gray-700">Sahabatku Barang</strong>, termasuk penentuan ukuran paket dan verifikasi alamat pengirim/penerima;</li>
                            <li>Meneruskan pesanan makanan dan minuman dari Customer ke Merchant dan menugaskan Driver pada layanan <strong class="text-gray-700">Sahabatku Food</strong>;</li>
                            <li>Menyediakan fitur pelacakan perjalanan dan pengiriman secara real-time (live tracking);</li>
                            <li>Memproses pembayaran, pengembalian dana (refund), dan pencairan pendapatan mitra; dan</li>
                            <li>Mengelola akun pengguna, termasuk verifikasi, autentikasi, dan pemulihan akun.</li>
                        </ul>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">3.2 Keselamatan dan Keamanan</h3>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Memverifikasi identitas Pengguna untuk mencegah pembuatan akun palsu dan penipuan (fraud prevention);</li>
                            <li>Mengaktifkan fitur keselamatan seperti tombol darurat (SOS), berbagi perjalanan (share trip), dan deteksi perjalanan abnormal;</li>
                            <li>Mendeteksi, mencegah, dan menyelidiki aktivitas yang melanggar hukum, kecurangan, atau penyalahgunaan platform;</li>
                            <li>Memantau kepatuhan mitra Driver terhadap standar keselamatan berkendara; dan</li>
                            <li>Menyelesaikan sengketa atau perselisihan antara Pengguna.</li>
                        </ul>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">3.3 Peningkatan Layanan dan Riset</h3>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Menganalisis pola penggunaan layanan untuk peningkatan fitur dan pengalaman pengguna (user experience);</li>
                            <li>Melakukan riset dan pengembangan produk, termasuk pengujian fitur baru (A/B testing);</li>
                            <li>Mengoptimalkan algoritma pencocokan, penentuan harga, dan estimasi waktu tiba;</li>
                            <li>Menghasilkan data agregat dan anonim untuk keperluan analisis bisnis dan pelaporan internal; dan</li>
                            <li>Melatih model kecerdasan buatan (AI) dan pembelajaran mesin (machine learning) untuk meningkatkan akurasi layanan.</li>
                        </ul>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">3.4 Komunikasi dan Pemasaran</h3>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Mengirimkan notifikasi terkait layanan, termasuk konfirmasi pesanan, pembaruan status, dan pengingat;</li>
                            <li>Memberikan informasi mengenai promosi, diskon, voucher, dan program loyalitas (dengan persetujuan Anda);</li>
                            <li>Menyajikan konten dan penawaran yang dipersonalisasi berdasarkan preferensi dan riwayat penggunaan Anda;</li>
                            <li>Mengirimkan pemberitahuan mengenai pembaruan kebijakan, syarat dan ketentuan, serta fitur baru; dan</li>
                            <li>Menanggapi pertanyaan, keluhan, dan permintaan informasi dari Pengguna.</li>
                        </ul>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">3.5 Kepatuhan Hukum dan Regulasi</h3>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Memenuhi kewajiban pelaporan kepada otoritas pemerintah yang berwenang;</li>
                            <li>Mematuhi perintah pengadilan, surat perintah, atau permintaan resmi dari penegak hukum;</li>
                            <li>Memenuhi kewajiban perpajakan dan audit keuangan; dan</li>
                            <li>Menjalankan kewajiban hukum lainnya sesuai peraturan yang berlaku.</li>
                        </ul>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- BAB 4: PEMBAGIAN DATA DENGAN PIHAK KETIGA  --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="bab-4" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">4</span>
                            Pembagian Data dengan Pihak Ketiga
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sahabatku Delivery berkomitmen untuk tidak menjual data pribadi Anda kepada pihak ketiga mana pun. Namun, dalam rangka menyediakan layanan yang utuh dan memenuhi kewajiban hukum, kami dapat membagikan data pribadi Anda kepada pihak-pihak berikut dengan dasar hukum yang sah:
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">4.1 Mitra Driver</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Ketika Anda melakukan pemesanan layanan Sahabatku Motor, Sahabatku Mobil, Sahabatku Barang, atau Sahabatku Food, informasi yang diperlukan untuk menyelesaikan pesanan akan dibagikan kepada mitra Driver yang ditugaskan, termasuk: nama Anda (atau nama samaran), titik penjemputan dan tujuan, nomor telepon (melalui masking agar nomor asli tidak terlihat), serta detail pesanan. Mitra Driver terikat oleh perjanjian kemitraan yang mewajibkan mereka menjaga kerahasiaan data Anda.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">4.2 Mitra Merchant</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Pada layanan Sahabatku Food, detail pesanan Anda (termasuk item yang dipesan, catatan khusus, dan alamat pengiriman) akan diteruskan kepada Merchant terkait untuk memproses pesanan. Merchant tidak menerima data pembayaran Anda secara langsung.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">4.3 Penyedia Layanan Pihak Ketiga</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-4">
                            Kami bekerja sama dengan penyedia layanan pihak ketiga yang tepercaya untuk mendukung operasional bisnis kami, termasuk namun tidak terbatas pada:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li><strong class="text-gray-700">Penyedia layanan pembayaran</strong> (payment gateway) untuk memproses transaksi pembayaran secara aman;</li>
                            <li><strong class="text-gray-700">Penyedia layanan peta dan navigasi</strong> untuk memberikan estimasi rute dan waktu tempuh;</li>
                            <li><strong class="text-gray-700">Penyedia layanan cloud computing</strong> untuk penyimpanan dan pemrosesan data;</li>
                            <li><strong class="text-gray-700">Penyedia layanan analitik</strong> untuk menganalisis penggunaan platform dan meningkatkan performa;</li>
                            <li><strong class="text-gray-700">Penyedia layanan verifikasi identitas</strong> (eKYC) untuk memvalidasi dokumen identitas mitra;</li>
                            <li><strong class="text-gray-700">Penyedia layanan asuransi</strong> untuk memproses klaim perlindungan perjalanan dan pengiriman; dan</li>
                            <li><strong class="text-gray-700">Penyedia layanan komunikasi</strong> (SMS gateway, email service, push notification) untuk mengirimkan notifikasi kepada Pengguna.</li>
                        </ul>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Seluruh penyedia layanan pihak ketiga diikat oleh perjanjian pemrosesan data (Data Processing Agreement) yang mewajibkan mereka untuk memproses data Anda hanya sesuai instruksi kami dan dengan standar keamanan yang setara.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">4.4 Otoritas Pemerintah dan Penegak Hukum</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Kami dapat mengungkapkan data pribadi Anda kepada otoritas pemerintah, lembaga penegak hukum, atau pihak berwenang lainnya apabila diwajibkan oleh hukum, perintah pengadilan, atau permintaan resmi yang sah. Hal ini termasuk namun tidak terbatas pada penyelidikan tindak pidana, penyelesaian sengketa hukum, perlindungan hak dan keamanan publik, serta kepatuhan terhadap kewajiban perpajakan.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">4.5 Afiliasi dan Grup Perusahaan</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Data pribadi Anda dapat dibagikan dengan perusahaan afiliasi atau anak perusahaan dalam grup Sahabatku Delivery untuk keperluan operasional bisnis yang sah, pengembangan produk lintas platform, dan peningkatan layanan secara keseluruhan. Pembagian data dalam lingkup grup perusahaan tetap tunduk pada standar perlindungan data yang sama sebagaimana diatur dalam Kebijakan ini.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">4.6 Transaksi Korporasi</h3>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Dalam hal terjadi penggabungan (merger), akuisisi, restrukturisasi, atau penjualan aset perusahaan, data pribadi Anda dapat dialihkan kepada pihak penerus sebagai bagian dari transaksi tersebut. Kami akan memberikan pemberitahuan kepada Anda sebelum data pribadi Anda dialihkan dan tunduk pada Kebijakan Privasi yang berbeda.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- BAB 5: PENYIMPANAN DAN RETENSI DATA         --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="bab-5" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">5</span>
                            Penyimpanan dan Retensi Data
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sahabatku Delivery menyimpan data pribadi Anda selama diperlukan untuk memenuhi tujuan pengumpulan sebagaimana diuraikan dalam Kebijakan ini, atau selama jangka waktu yang diwajibkan oleh peraturan perundang-undangan yang berlaku. Prinsip-prinsip retensi data kami adalah sebagai berikut:
                        </p>
                        <div class="overflow-x-auto mb-6">
                            <table class="w-full text-sm text-left border border-gray-200 rounded-xl overflow-hidden">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-5 py-3 font-semibold text-gray-700 border-b border-gray-200">Kategori Data</th>
                                        <th class="px-5 py-3 font-semibold text-gray-700 border-b border-gray-200">Periode Retensi</th>
                                        <th class="px-5 py-3 font-semibold text-gray-700 border-b border-gray-200">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-600">
                                    <tr class="border-b border-gray-100">
                                        <td class="px-5 py-3">Data akun aktif</td>
                                        <td class="px-5 py-3">Selama akun aktif</td>
                                        <td class="px-5 py-3">Dihapus setelah penghapusan akun + masa tunggu 30 hari</td>
                                    </tr>
                                    <tr class="border-b border-gray-100 bg-gray-50/50">
                                        <td class="px-5 py-3">Data transaksi keuangan</td>
                                        <td class="px-5 py-3">Minimum 10 tahun</td>
                                        <td class="px-5 py-3">Sesuai kewajiban perpajakan dan audit</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="px-5 py-3">Data lokasi perjalanan</td>
                                        <td class="px-5 py-3">3 tahun</td>
                                        <td class="px-5 py-3">Untuk penyelesaian sengketa dan peningkatan layanan</td>
                                    </tr>
                                    <tr class="border-b border-gray-100 bg-gray-50/50">
                                        <td class="px-5 py-3">Log komunikasi (chat/panggilan)</td>
                                        <td class="px-5 py-3">1 tahun</td>
                                        <td class="px-5 py-3">Untuk penanganan keluhan dan keamanan</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="px-5 py-3">Data perangkat dan teknis</td>
                                        <td class="px-5 py-3">2 tahun</td>
                                        <td class="px-5 py-3">Untuk keamanan dan pencegahan penipuan</td>
                                    </tr>
                                    <tr>
                                        <td class="px-5 py-3">Data pemasaran</td>
                                        <td class="px-5 py-3">Hingga pencabutan persetujuan</td>
                                        <td class="px-5 py-3">Anda dapat berhenti berlangganan kapan saja</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Setelah masa retensi berakhir, data pribadi Anda akan dihapus secara permanen atau dianonimkan sehingga tidak lagi dapat dikaitkan dengan identitas Anda. Data yang telah dianonimkan dapat disimpan tanpa batas waktu untuk keperluan statistik dan analisis agregat.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- BAB 6: KEAMANAN DATA                        --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="bab-6" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">6</span>
                            Keamanan Data
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sahabatku Delivery menerapkan langkah-langkah keamanan teknis, administratif, dan fisik yang komprehensif untuk melindungi data pribadi Anda dari akses tidak sah, pengungkapan, perubahan, perusakan, atau kehilangan. Langkah-langkah keamanan yang kami terapkan meliputi, namun tidak terbatas pada:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-4 mb-6">
                            {{-- Security Feature 1 --}}
                            <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-9 h-9 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fa-solid fa-lock text-blue-600 text-sm"></i>
                                    </div>
                                    <h4 class="font-semibold text-gray-800 text-sm">Enkripsi Data</h4>
                                </div>
                                <p class="text-gray-600 text-sm leading-relaxed">Enkripsi end-to-end menggunakan protokol TLS 1.3 untuk data yang ditransmisikan (data in transit), serta enkripsi AES-256 untuk data yang disimpan (data at rest) di server kami.</p>
                            </div>
                            {{-- Security Feature 2 --}}
                            <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-9 h-9 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fa-solid fa-server text-blue-600 text-sm"></i>
                                    </div>
                                    <h4 class="font-semibold text-gray-800 text-sm">Infrastruktur Server</h4>
                                </div>
                                <p class="text-gray-600 text-sm leading-relaxed">Data disimpan di pusat data bersertifikasi ISO 27001 dan SOC 2 Type II dengan redundansi multi-zona, dilengkapi firewall berlapis dan sistem deteksi intrusi (IDS/IPS).</p>
                            </div>
                            {{-- Security Feature 3 --}}
                            <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-9 h-9 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fa-solid fa-user-shield text-blue-600 text-sm"></i>
                                    </div>
                                    <h4 class="font-semibold text-gray-800 text-sm">Kontrol Akses</h4>
                                </div>
                                <p class="text-gray-600 text-sm leading-relaxed">Penerapan prinsip hak akses minimum (principle of least privilege), autentikasi multi-faktor (MFA), dan pencatatan log akses untuk seluruh personel yang menangani data pribadi.</p>
                            </div>
                            {{-- Security Feature 4 --}}
                            <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-9 h-9 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fa-solid fa-bug-slash text-blue-600 text-sm"></i>
                                    </div>
                                    <h4 class="font-semibold text-gray-800 text-sm">Pengujian Keamanan</h4>
                                </div>
                                <p class="text-gray-600 text-sm leading-relaxed">Pelaksanaan pengujian penetrasi (penetration testing), vulnerability assessment, dan audit keamanan secara berkala oleh pihak ketiga independen.</p>
                            </div>
                        </div>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Selain langkah-langkah teknis di atas, kami juga menerapkan prosedur keamanan organisasional, termasuk: pelatihan kesadaran keamanan data berkala bagi seluruh karyawan, kebijakan akses data berdasarkan kebutuhan kerja (need-to-know basis), perjanjian kerahasiaan (Non-Disclosure Agreement) bagi seluruh karyawan dan kontraktor, serta prosedur tanggap insiden keamanan data (incident response plan) yang terstruktur.
                        </p>
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 mb-6">
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-triangle-exclamation text-amber-600 mt-0.5"></i>
                                <p class="text-sm text-amber-800 leading-relaxed">
                                    <strong>Perhatian:</strong> Meskipun kami telah menerapkan langkah-langkah keamanan yang wajar dan sesuai standar industri, tidak ada sistem transmisi atau penyimpanan data elektronik yang dapat dijamin keamanannya secara absolut. Kami mendorong Anda untuk turut menjaga keamanan akun dengan tidak membagikan kata sandi dan kode OTP kepada siapa pun, termasuk pihak yang mengaku sebagai perwakilan Sahabatku Delivery.
                                </p>
                            </div>
                        </div>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- BAB 7: HAK PENGGUNA                         --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="bab-7" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">7</span>
                            Hak Pengguna
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sesuai dengan Undang-Undang Pelindungan Data Pribadi dan peraturan perundang-undangan terkait lainnya, Anda sebagai subjek data memiliki hak-hak berikut atas data pribadi Anda:
                        </p>
                        <ol class="list-decimal list-inside text-gray-600 leading-relaxed mb-6 space-y-4 pl-4">
                            <li>
                                <strong class="text-gray-700">Hak untuk Mengakses (Right of Access):</strong> Anda berhak untuk meminta informasi mengenai data pribadi Anda yang kami simpan, termasuk tujuan pemrosesan, kategori data, dan pihak-pihak yang menerima data tersebut. Kami akan menyediakan salinan data pribadi Anda dalam format yang dapat dibaca mesin (machine-readable format) dalam waktu 14 (empat belas) hari kerja sejak permintaan diterima.
                            </li>
                            <li>
                                <strong class="text-gray-700">Hak untuk Memperbaiki (Right to Rectification):</strong> Anda berhak untuk meminta perbaikan atas data pribadi yang tidak akurat atau tidak lengkap. Anda juga dapat memperbarui informasi profil Anda secara langsung melalui pengaturan akun di dalam aplikasi Sahabatku Delivery.
                            </li>
                            <li>
                                <strong class="text-gray-700">Hak untuk Menghapus (Right to Erasure):</strong> Anda berhak untuk meminta penghapusan data pribadi Anda dari sistem kami, kecuali apabila penyimpanan data tersebut diwajibkan oleh hukum atau diperlukan untuk penyelesaian sengketa yang masih berlangsung. Permintaan penghapusan akun dapat diajukan melalui menu "Hapus Akun" di dalam aplikasi atau dengan menghubungi tim kami di <strong class="text-gray-700">privacy@sahabatkudelivery.id</strong>.
                            </li>
                            <li>
                                <strong class="text-gray-700">Hak untuk Membatasi Pemrosesan (Right to Restrict Processing):</strong> Dalam keadaan tertentu, Anda berhak untuk meminta pembatasan pemrosesan data pribadi Anda, misalnya saat Anda mempersoalkan keakuratan data atau saat Anda mengajukan keberatan terhadap pemrosesan berdasarkan kepentingan sah.
                            </li>
                            <li>
                                <strong class="text-gray-700">Hak atas Portabilitas Data (Right to Data Portability):</strong> Anda berhak untuk menerima data pribadi Anda dalam format terstruktur, umum digunakan, dan dapat dibaca mesin, serta berhak untuk meminta pengiriman data tersebut kepada pengendali data lain, sepanjang secara teknis memungkinkan.
                            </li>
                            <li>
                                <strong class="text-gray-700">Hak untuk Menarik Persetujuan (Right to Withdraw Consent):</strong> Apabila pemrosesan data pribadi Anda didasarkan pada persetujuan, Anda berhak untuk menarik persetujuan tersebut kapan saja tanpa mempengaruhi keabsahan pemrosesan yang telah dilakukan sebelum penarikan persetujuan.
                            </li>
                            <li>
                                <strong class="text-gray-700">Hak untuk Mengajukan Keberatan (Right to Object):</strong> Anda berhak untuk mengajukan keberatan atas pemrosesan data pribadi Anda yang didasarkan pada kepentingan sah Perusahaan, termasuk pemrosesan untuk tujuan pemasaran langsung (direct marketing). Kami akan menghentikan pemrosesan kecuali terdapat alasan sah yang mengesampingkan kepentingan Anda.
                            </li>
                            <li>
                                <strong class="text-gray-700">Hak untuk Mengajukan Pengaduan:</strong> Apabila Anda merasa bahwa hak-hak Anda tidak terpenuhi, Anda berhak untuk mengajukan pengaduan kepada Lembaga Pelindungan Data Pribadi atau otoritas pengawas yang berwenang sebagaimana diatur dalam UU PDP.
                            </li>
                        </ol>
                        <div class="bg-blue-50 border border-blue-100 rounded-xl p-5 mb-6">
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-circle-info text-blue-600 mt-0.5"></i>
                                <div>
                                    <p class="text-sm text-blue-800 leading-relaxed mb-2">
                                        <strong>Cara Mengajukan Permintaan:</strong> Untuk menggunakan hak-hak Anda di atas, Anda dapat menghubungi kami melalui:
                                    </p>
                                    <ul class="text-sm text-blue-800 leading-relaxed space-y-1">
                                        <li>• Email: <strong>privacy@sahabatkudelivery.id</strong></li>
                                        <li>• Menu "Privasi & Data Saya" di pengaturan aplikasi</li>
                                        <li>• Formulir permintaan di situs web kami</li>
                                    </ul>
                                    <p class="text-sm text-blue-800 leading-relaxed mt-2">
                                        Kami akan merespons permintaan Anda dalam waktu paling lambat <strong>14 hari kerja</strong> sejak permintaan diterima dan diverifikasi.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- BAB 8: COOKIE & TEKNOLOGI PELACAKAN         --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="bab-8" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">8</span>
                            Cookie dan Teknologi Pelacakan
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Situs web dan aplikasi Sahabatku Delivery menggunakan cookie dan teknologi pelacakan serupa (seperti web beacon, pixel tag, dan SDK) untuk mengumpulkan informasi secara otomatis guna meningkatkan pengalaman pengguna, menganalisis trafik, dan menyajikan konten yang relevan.
                        </p>
                        <h3 class="text-lg font-bold text-gray-800 mt-8 mb-3">8.1 Jenis Cookie yang Kami Gunakan</h3>
                        <div class="overflow-x-auto mb-6">
                            <table class="w-full text-sm text-left border border-gray-200 rounded-xl overflow-hidden">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-5 py-3 font-semibold text-gray-700 border-b border-gray-200">Jenis Cookie</th>
                                        <th class="px-5 py-3 font-semibold text-gray-700 border-b border-gray-200">Tujuan</th>
                                        <th class="px-5 py-3 font-semibold text-gray-700 border-b border-gray-200">Durasi</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-600">
                                    <tr class="border-b border-gray-100">
                                        <td class="px-5 py-3 font-medium text-gray-700">Cookie Esensial</td>
                                        <td class="px-5 py-3">Diperlukan agar situs berfungsi dengan baik (autentikasi, keamanan, preferensi sesi)</td>
                                        <td class="px-5 py-3">Sesi / 1 tahun</td>
                                    </tr>
                                    <tr class="border-b border-gray-100 bg-gray-50/50">
                                        <td class="px-5 py-3 font-medium text-gray-700">Cookie Analitik</td>
                                        <td class="px-5 py-3">Memahami bagaimana pengguna berinteraksi dengan situs untuk peningkatan layanan</td>
                                        <td class="px-5 py-3">2 tahun</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="px-5 py-3 font-medium text-gray-700">Cookie Fungsional</td>
                                        <td class="px-5 py-3">Menyimpan preferensi pengguna seperti bahasa, wilayah, dan tampilan</td>
                                        <td class="px-5 py-3">1 tahun</td>
                                    </tr>
                                    <tr>
                                        <td class="px-5 py-3 font-medium text-gray-700">Cookie Pemasaran</td>
                                        <td class="px-5 py-3">Menyajikan iklan yang relevan dan mengukur efektivitas kampanye</td>
                                        <td class="px-5 py-3">6 bulan</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Anda dapat mengelola preferensi cookie melalui pengaturan browser Anda. Menonaktifkan cookie tertentu dapat mempengaruhi fungsionalitas situs web dan layanan kami. Untuk informasi lebih lanjut mengenai pengelolaan cookie, silakan merujuk pada dokumentasi browser yang Anda gunakan.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- BAB 9: PERLINDUNGAN DATA ANAK               --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="bab-9" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">9</span>
                            Perlindungan Data Anak
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Layanan Sahabatku Delivery tidak ditujukan untuk anak-anak di bawah usia 17 (tujuh belas) tahun. Kami tidak secara sengaja mengumpulkan data pribadi dari anak-anak di bawah usia tersebut. Apabila kami mengetahui bahwa kami telah mengumpulkan data pribadi dari seorang anak di bawah usia minimum tanpa persetujuan orang tua atau wali yang sah, kami akan mengambil langkah-langkah yang wajar untuk menghapus data tersebut dari sistem kami sesegera mungkin.
                        </p>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Apabila Anda adalah orang tua atau wali dari seorang anak yang telah memberikan data pribadi kepada kami tanpa persetujuan Anda, silakan hubungi kami di <strong class="text-gray-700">privacy@sahabatkudelivery.id</strong> agar kami dapat mengambil tindakan yang diperlukan untuk menghapus data anak Anda.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- BAB 10: TRANSFER DATA INTERNASIONAL         --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="bab-10" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">10</span>
                            Transfer Data Internasional
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Data pribadi Anda pada dasarnya disimpan dan diproses di wilayah Republik Indonesia. Namun, dalam keadaan tertentu, data Anda dapat ditransfer dan diproses di luar wilayah Indonesia, misalnya saat menggunakan layanan infrastruktur cloud yang berlokasi di luar negeri, atau dalam rangka kerja sama dengan mitra internasional.
                        </p>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Dalam hal transfer data lintas batas diperlukan, Sahabatku Delivery akan memastikan bahwa:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Negara atau organisasi tujuan transfer memiliki tingkat perlindungan data pribadi yang setara atau lebih tinggi dari ketentuan UU PDP;</li>
                            <li>Transfer dilakukan berdasarkan perjanjian pengalihan data yang memuat klausul perlindungan data yang memadai (Standard Contractual Clauses atau mekanisme serupa);</li>
                            <li>Transfer telah mendapatkan persetujuan dari Anda atau dilakukan berdasarkan dasar hukum yang sah lainnya; dan</li>
                            <li>Langkah-langkah keamanan teknis dan organisasional yang sesuai diterapkan untuk melindungi data selama proses transfer.</li>
                        </ul>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- BAB 11: PERUBAHAN KEBIJAKAN                 --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="bab-11" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">11</span>
                            Perubahan Kebijakan Privasi
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Sahabatku Delivery berhak untuk mengubah, memperbarui, atau merevisi Kebijakan Privasi ini dari waktu ke waktu untuk mencerminkan perubahan dalam praktik pengumpulan dan penggunaan data kami, perkembangan teknologi, perubahan peraturan perundang-undangan, atau alasan operasional lainnya yang sah.
                        </p>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Apabila terjadi perubahan material terhadap Kebijakan ini yang secara signifikan mempengaruhi hak-hak privasi Anda, kami akan memberikan pemberitahuan melalui satu atau beberapa cara berikut:
                        </p>
                        <ul class="list-disc list-inside text-gray-600 leading-relaxed mb-6 space-y-2 pl-4">
                            <li>Pemberitahuan dalam aplikasi (in-app notification) yang memerlukan pengakuan (acknowledgement) dari Anda sebelum melanjutkan penggunaan layanan;</li>
                            <li>Pengiriman surat elektronik (email) ke alamat email yang terdaftar di akun Anda;</li>
                            <li>Penerbitan pengumuman di situs web resmi Sahabatku Delivery; dan/atau</li>
                            <li>Pembaruan tanggal "Terakhir Diperbarui" di bagian atas Kebijakan ini.</li>
                        </ul>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Kami menyarankan Anda untuk meninjau Kebijakan Privasi ini secara berkala agar selalu mengetahui bagaimana kami melindungi data pribadi Anda. Penggunaan layanan kami yang berkelanjutan setelah berlakunya perubahan Kebijakan akan dianggap sebagai persetujuan Anda terhadap perubahan tersebut.
                        </p>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- BAB 12: HUKUM YANG BERLAKU                  --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="bab-12" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">12</span>
                            Hukum yang Berlaku dan Penyelesaian Sengketa
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Kebijakan Privasi ini diatur oleh dan ditafsirkan sesuai dengan hukum Negara Republik Indonesia. Setiap sengketa, perselisihan, atau klaim yang timbul dari atau sehubungan dengan Kebijakan ini akan diselesaikan melalui mekanisme berikut:
                        </p>
                        <ol class="list-decimal list-inside text-gray-600 leading-relaxed mb-6 space-y-3 pl-4">
                            <li><strong class="text-gray-700">Musyawarah:</strong> Para pihak terlebih dahulu akan berupaya menyelesaikan sengketa secara damai melalui musyawarah untuk mufakat dalam jangka waktu 30 (tiga puluh) hari kalender sejak pemberitahuan sengketa.</li>
                            <li><strong class="text-gray-700">Mediasi:</strong> Apabila musyawarah tidak menghasilkan kesepakatan, para pihak dapat menempuh mediasi melalui mediator independen yang disepakati bersama.</li>
                            <li><strong class="text-gray-700">Arbitrase atau Pengadilan:</strong> Apabila mediasi tidak berhasil, sengketa akan diselesaikan melalui Badan Arbitrase Nasional Indonesia (BANI) atau Pengadilan Negeri Jakarta Selatan yang memiliki yurisdiksi.</li>
                        </ol>
                        <hr class="my-10 border-gray-100">
                        {{-- ═══════════════════════════════════════════ --}}
                        {{-- BAB 13: HUBUNGI KAMI                         --}}
                        {{-- ═══════════════════════════════════════════ --}}
                        <h2 id="bab-13" class="text-xl lg:text-2xl font-bold text-gray-800 mt-8 mb-4 flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 text-sm font-bold">13</span>
                            Hubungi Kami
                        </h2>
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Apabila Anda memiliki pertanyaan, komentar, permintaan, atau keluhan terkait Kebijakan Privasi ini atau praktik pengelolaan data pribadi kami, Anda dapat menghubungi kami melalui saluran berikut:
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
                                    <i class="fa-solid fa-user-tie text-blue-600 text-sm mt-0.5 w-5 text-center"></i>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-700">Data Protection Officer (DPO)</p>
                                        <p class="text-sm text-gray-600">Email: <a href="mailto:dpo@sahabatkudelivery.id" class="text-blue-600 hover:underline">dpo@sahabatkudelivery.id</a></p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <i class="fa-solid fa-envelope text-blue-600 text-sm mt-0.5 w-5 text-center"></i>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-700">Tim Privasi</p>
                                        <p class="text-sm text-gray-600">Email: <a href="mailto:privacy@sahabatkudelivery.id" class="text-blue-600 hover:underline">privacy@sahabatkudelivery.id</a></p>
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
                        <p class="text-gray-600 leading-relaxed text-justify mb-6">
                            Kami berkomitmen untuk menanggapi seluruh pertanyaan dan permintaan terkait privasi dalam waktu paling lambat <strong class="text-gray-700">14 (empat belas) hari kerja</strong> sejak permintaan diterima. Untuk permintaan yang kompleks, kami mungkin memerlukan waktu tambahan, dan kami akan menginformasikan kepada Anda mengenai estimasi waktu penyelesaian.
                        </p>
                        {{-- Final Signature --}}
                        <div class="mt-12 pt-8 border-t border-gray-200">
                            <p class="text-gray-600 leading-relaxed text-justify mb-4">
                                Kebijakan Privasi ini terakhir diperbarui pada tanggal <strong class="text-gray-700">13 Juli 2026</strong> dan berlaku efektif sejak tanggal tersebut.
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