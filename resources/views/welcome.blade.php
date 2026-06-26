<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SIKEMA - Sistem Informasi Pelaporan Keuangan Multi Cabang</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Tailwind CSS Play CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Plus Jakarta Sans', 'sans-serif'],
                            outfit: ['Outfit', 'sans-serif'],
                        },
                        colors: {
                            brand: {
                                50: '#eff6ff',
                                100: '#dbeafe',
                                500: '#3b82f6',
                                600: '#2563eb',
                                700: '#1d4ed8',
                                900: '#1e3a8a',
                                dark: '#0a121e'
                            }
                        }
                    }
                }
            }
        </script>

        <!-- Custom micro-animations -->
        <style>
            .hover-lift {
                transition: transform 0.2s ease-out, box-shadow 0.2s ease-out;
            }
            .hover-lift:hover {
                transform: translateY(-4px);
                box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.05);
            }
        </style>
    </head>
    <body class="bg-slate-50 font-sans antialiased text-brand-dark overflow-x-hidden">

        <!-- Sticky Header / Navbar -->
        <header class="sticky top-0 w-full bg-white/80 backdrop-blur-md border-b border-gray-100 z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                <!-- Brand Logo -->
                <a href="#" class="flex items-center">
                    <img src="{{ asset('images/logo.jpg') }}" alt="SIKEMA Logo" class="h-12 w-auto object-contain rounded-lg" />
                </a>

                <!-- Centered Desktop Menu -->
                <nav class="hidden md:flex items-center gap-8">
                    <a href="#fitur" class="text-sm font-semibold text-gray-600 hover:text-blue-600 transition">Fitur Utama</a>
                    <a href="#analisis" class="text-sm font-semibold text-gray-600 hover:text-blue-600 transition">Kalkulasi</a>
                    <a href="#faq" class="text-sm font-semibold text-gray-600 hover:text-blue-600 transition">Tanya Jawab</a>
                </nav>

                <!-- Right Action CTA -->
                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider shadow-sm transition">
                                Dashboard →
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="bg-gray-900 hover:bg-gray-800 text-white px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider shadow-sm transition">
                                Log In
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="relative pt-20 pb-24 overflow-hidden bg-white">
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <div class="text-center max-w-4xl mx-auto">
                    <!-- Low-contrast Tagline -->
                    <span class="inline-block text-xs font-bold text-blue-600 uppercase tracking-widest bg-blue-50 px-4 py-1.5 rounded-full mb-6 font-outfit">
                        sistem pelaporan keuangan multi cabang terintegrasi
                    </span>

                    <!-- Main Heading -->
                    <h1 class="text-5xl md:text-6xl font-outfit font-black text-gray-900 tracking-tight leading-none mb-8">
                        Make your branch financial reporting <br class="hidden md:inline">
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">easier and transparent</span>
                    </h1>

                    <!-- Description -->
                    <p class="text-lg md:text-xl text-gray-500 max-w-2xl mx-auto leading-relaxed mb-12">
                        Pantau omzet, pengeluaran belanja stok, gross profit, dan profit margin seluruh cabang secara terpusat, aman, dan real-time tanpa delay.
                    </p>

                    <!-- Dual CTAs -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-bold text-sm uppercase tracking-wider shadow-lg hover:shadow-xl transition duration-150 flex items-center justify-center gap-2">
                                Buka Dashboard SIKEMA
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-bold text-sm uppercase tracking-wider shadow-lg hover:shadow-xl transition duration-150 flex items-center justify-center gap-2">
                                Akses Aplikasi SIKEMA
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        @endauth
                        <a href="#fitur" class="w-full sm:w-auto border border-gray-200 hover:border-gray-300 text-gray-700 px-8 py-4 rounded-xl font-bold text-sm uppercase tracking-wider transition duration-150 flex items-center justify-center">
                            Pelajari Fitur
                        </a>
                    </div>
                </div>
            </div>

            <!-- Subtle background mesh -->
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_80%_80%_at_50%_-20%,rgba(59,130,246,0.1),rgba(255,255,255,0))] pointer-events-none"></div>
        </section>

        <!-- Partner Logo Ribbon -->
        <section class="py-10 bg-slate-50 border-y border-gray-100 overflow-hidden">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-widest block mb-8">official partner with various business scales</span>
                
                <!-- Logo strip -->
                <div class="flex flex-wrap items-center justify-center gap-12 md:gap-20 opacity-40 grayscale hover:grayscale-0 transition duration-300">
                    <!-- Fictional SVG logo 1 -->
                    <div class="flex items-center gap-2">
                        <svg class="w-6 h-6 text-gray-800" fill="currentColor" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="3" rx="4"/></svg>
                        <span class="font-outfit font-black text-lg tracking-tight text-gray-900">sit amet gogo</span>
                    </div>
                    <!-- Fictional SVG logo 2 -->
                    <div class="flex items-center gap-2">
                        <svg class="w-6 h-6 text-gray-800" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/></svg>
                        <span class="font-outfit font-black text-lg tracking-tight text-gray-900">lorem ipsum</span>
                    </div>
                    <!-- Fictional SVG logo 3 -->
                    <div class="flex items-center gap-2">
                        <svg class="w-6 h-6 text-gray-800" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 22h20L12 2z"/></svg>
                        <span class="font-outfit font-black text-lg tracking-tight text-gray-900">consectetur</span>
                    </div>
                    <!-- Fictional SVG logo 4 -->
                    <div class="flex items-center gap-2">
                        <svg class="w-6 h-6 text-gray-800" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l10 10-10 10L2 12z"/></svg>
                        <span class="font-outfit font-black text-lg tracking-tight text-gray-900">adipiscing</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Core Features (Alternating Layout Blocks) -->
        <section id="fitur" class="py-24 bg-white space-y-32">
            <div class="max-w-7xl mx-auto px-6">
                <!-- Row 1: Alternating Left Image / Right Text -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <!-- Visualization Card -->
                    <div class="bg-gradient-to-tr from-blue-50 to-indigo-100/50 p-10 rounded-3xl border border-blue-100 flex flex-col justify-center min-h-[400px] shadow-sm relative overflow-hidden group">
                        <div class="absolute -right-10 -bottom-10 opacity-10 text-blue-600 scale-150 transform group-hover:scale-170 transition duration-500">
                            <svg class="w-96 h-96" fill="currentColor" viewBox="0 0 20 20"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/></svg>
                        </div>
                        <span class="text-xs font-bold text-blue-600 uppercase tracking-widest mb-4 block">Dashboard Konsolidasi</span>
                        <h3 class="text-3xl font-outfit font-extrabold text-gray-900 mb-6">Satu Layar Untuk Semua Cabang</h3>
                        <p class="text-gray-500 leading-relaxed mb-6">
                            Tidak perlu lagi membuka rekapitulasi Excel dari puluhan grup chat. Akses ringkasan performa seluruh cabang toko di bawah kendali Anda langsung dari dashboard utama.
                        </p>
                        <!-- Check Bullet Points -->
                        <ul class="space-y-3 text-sm text-gray-600">
                            <li class="flex items-center gap-3">
                                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs">✓</span>
                                Akumulasi total penjualan per-wilayah cabang
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs">✓</span>
                                Transparansi omzet harian & mingguan
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs">✓</span>
                                Identifikasi cabang performa terbaik instan
                            </li>
                        </ul>
                    </div>

                    <!-- Description Copy -->
                    <div class="space-y-6">
                        <span class="text-xs font-bold text-blue-600 uppercase tracking-widest block font-outfit">fitur utama 01</span>
                        <h2 class="text-4xl font-outfit font-black text-gray-900 tracking-tight leading-tight">
                            Monitoring omzet cabang secara konsolidatif
                        </h2>
                        <p class="text-gray-500 leading-relaxed text-lg">
                            SIKEMA mengumpulkan data penjualan (revenue) dari masing-masing admin cabang dan mengonsolidasikannya ke dalam laporan terpadu untuk Owner. Mengetahui pertumbuhan cabang kini hanya perlu satu klik.
                        </p>
                    </div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-6">
                <!-- Row 2: Alternating Right Image / Left Text -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <!-- Description Copy (Left) -->
                    <div class="space-y-6 lg:order-1">
                        <span class="text-xs font-bold text-blue-600 uppercase tracking-widest block font-outfit">fitur utama 02</span>
                        <h2 class="text-4xl font-outfit font-black text-gray-900 tracking-tight leading-tight">
                            AJAX Polling untuk data near real-time
                        </h2>
                        <p class="text-gray-500 leading-relaxed text-lg">
                            Dashboard SIKEMA memperbarui metrik keuangan secara otomatis setiap 8 detik menggunakan AJAX Polling. Pantau pergerakan transaksi baru dari admin cabang tanpa membebani browser Anda dengan WebSocket berat.
                        </p>
                    </div>

                    <!-- Visualization Card (Right - order 2) -->
                    <div class="bg-gradient-to-tr from-indigo-50 to-purple-100/50 p-10 rounded-3xl border border-indigo-100 flex flex-col justify-center min-h-[400px] shadow-sm relative overflow-hidden group lg:order-2">
                        <div class="absolute -right-10 -bottom-10 opacity-10 text-indigo-600 scale-150 transform group-hover:scale-170 transition duration-500">
                            <svg class="w-96 h-96" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.25.762A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.76-1.251z" clip-rule="evenodd"/></svg>
                        </div>
                        <span class="text-xs font-bold text-indigo-600 uppercase tracking-widest mb-4 block">Near Real-time AJAX</span>
                        <h3 class="text-3xl font-outfit font-extrabold text-gray-900 mb-6">Pembaruan Tanpa Reload</h3>
                        <p class="text-gray-500 leading-relaxed mb-6">
                            Nikmati antarmuka interaktif dengan micro-pulse animation yang menandai masuknya transaksi baru tanpa menginterupsi aktivitas Anda di layar dashboard.
                        </p>
                        <!-- Check Bullet Points -->
                        <ul class="space-y-3 text-sm text-gray-600">
                            <li class="flex items-center gap-3">
                                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs">✓</span>
                                Polling data handal menggunakan native Fetch API
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs">✓</span>
                                Penanda animasi flash transisi pada visual angka
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs">✓</span>
                                Sangat ringan dan hemat konsumsi memori bandwidth
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Capabilities Grid (3 Columns) -->
        <section id="analisis" class="py-24 bg-slate-50 border-y border-gray-100">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <span class="text-xs font-bold text-blue-600 uppercase tracking-widest block mb-4 font-outfit">kapabilitas utama</span>
                    <h2 class="text-4xl font-outfit font-black text-gray-900 tracking-tight leading-tight mb-4">
                        Analisis Keuangan Instan & Terukur
                    </h2>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Kami merangkum formula akuntansi dasar ke dalam sistem otomatis untuk mempermudah identifikasi profitabilitas.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Card 1 -->
                    <div class="bg-white p-8 rounded-2xl border border-gray-100 hover-lift">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 mb-3">Pencatatan Keuangan Presisi</h4>
                        <p class="text-sm text-gray-500 leading-relaxed">
                            Mencatat nominal rupiah pendapatan (revenue) dan pengeluaran belanja stok cabang (stock expense) dengan pembatasan angka negatif.
                        </p>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-white p-8 rounded-2xl border border-gray-100 hover-lift">
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 mb-3">Keamanan Multi-Peran</h4>
                        <p class="text-sm text-gray-500 leading-relaxed">
                            Admin cabang hanya diizinkan mengelola data cabang mereka sendiri, sementara Owner memiliki akses eksklusif laporan konsolidasi seluruh cabang.
                        </p>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-white p-8 rounded-2xl border border-gray-100 hover-lift">
                        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 mb-3">Kategori Kesehatan Otomatis</h4>
                        <p class="text-sm text-gray-500 leading-relaxed">
                            Menghitung persentase profit margin secara instan dan mengelompokkan cabang ke dalam status Sangat Sehat, Stabil, Waspada, atau Rugi.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section (Accordion) -->
        <section id="faq" class="py-24 bg-white">
            <div class="max-w-4xl mx-auto px-6">
                <div class="text-center mb-16">
                    <span class="text-xs font-bold text-blue-600 uppercase tracking-widest block mb-4 font-outfit">pertanyaan umum</span>
                    <h2 class="text-4xl font-outfit font-black text-gray-900 tracking-tight leading-tight">
                        Ada Pertanyaan Mengenai SIKEMA?
                    </h2>
                </div>

                <!-- Accordions Container -->
                <div class="space-y-4">
                    <!-- FAQ 1 -->
                    <div class="border border-gray-100 rounded-2xl overflow-hidden transition-all duration-300">
                        <button onclick="toggleAccordion('faq-1')" class="w-full text-left p-6 bg-slate-50 hover:bg-slate-100/50 flex items-center justify-between font-bold text-gray-800 transition">
                            <span>Bagaimana SIKEMA menghitung profitabilitas cabang?</span>
                            <span id="icon-faq-1" class="text-xl text-gray-400 font-semibold transition duration-300 transform rotate-0">+</span>
                        </button>
                        <div id="faq-1" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out bg-white">
                            <div class="p-6 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                                SIKEMA menghitung gross profit dari formula <code>Total Pendapatan - Belanja Stok</code>, lalu membaginya dengan total pendapatan untuk menemukan profit margin. Dari situ, status kesehatan cabang seperti Sangat Sehat (>20%), Stabil (10-20%), Waspada (0-10%), atau Rugi (<0%) ditentukan secara real-time.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="border border-gray-100 rounded-2xl overflow-hidden transition-all duration-300">
                        <button onclick="toggleAccordion('faq-2')" class="w-full text-left p-6 bg-slate-50 hover:bg-slate-100/50 flex items-center justify-between font-bold text-gray-800 transition">
                            <span>Apakah admin cabang lain bisa melihat data keuangan cabang saya?</span>
                            <span id="icon-faq-2" class="text-xl text-gray-400 font-semibold transition duration-300 transform rotate-0">+</span>
                        </button>
                        <div id="faq-2" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out bg-white">
                            <div class="p-6 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                                Tidak. Berdasarkan aturan otorisasi multi-role Laravel Policy yang kami terapkan, Admin cabang hanya berwenang mencatat dan melihat data dari unit cabang tempat mereka ditugaskan. Hanya Owner yang memegang hak akses konsolidatif untuk memonitor data seluruh cabang secara menyeluruh.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="border border-gray-100 rounded-2xl overflow-hidden transition-all duration-300">
                        <button onclick="toggleAccordion('faq-3')" class="w-full text-left p-6 bg-slate-50 hover:bg-slate-100/50 flex items-center justify-between font-bold text-gray-800 transition">
                            <span>Apakah data dashboard owner terupdate tanpa harus me-refresh browser?</span>
                            <span id="icon-faq-3" class="text-xl text-gray-400 font-semibold transition duration-300 transform rotate-0">+</span>
                        </button>
                        <div id="faq-3" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out bg-white">
                            <div class="p-6 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                                Ya. Kami mengimplementasikan sistem AJAX Polling berkala yang me-fetch data agregat terbaru dari server secara berkala. Ketika terjadi data transaksi baru dari admin di lapangan, dashboard Owner akan memperbarui nilainya dengan efek animasi flash lembut secara otomatis.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bottom CTA -->
        <section class="py-20 bg-slate-900 text-white relative overflow-hidden">
            <div class="max-w-5xl mx-auto px-6 text-center relative z-10 space-y-8">
                <h2 class="text-4xl md:text-5xl font-outfit font-black tracking-tight leading-none">
                    Ready to grow your business control?
                </h2>
                <p class="text-slate-400 text-base md:text-lg max-w-xl mx-auto leading-relaxed">
                    Dapatkan kejelasan laba kotor cabang dan hilangkan hambatan koordinasi keuangan sekarang juga.
                </p>
                <div class="flex justify-center pt-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-bold text-sm uppercase tracking-wider shadow-lg transition flex items-center gap-2">
                            Masuk Ke Dashboard Anda
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-bold text-sm uppercase tracking-wider shadow-lg transition flex items-center gap-2">
                            Coba SIKEMA Sekarang
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Subtle background circle decor -->
            <div class="absolute -left-32 -bottom-32 w-96 h-96 rounded-full bg-blue-600/10 pointer-events-none filter blur-xl"></div>
            <div class="absolute -right-32 -top-32 w-96 h-96 rounded-full bg-indigo-600/10 pointer-events-none filter blur-xl"></div>
        </section>

        <!-- Footer -->
        <footer class="bg-slate-950 text-slate-500 py-16 border-t border-slate-900">
            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-12">
                <!-- Branding column -->
                <div class="space-y-4">
                    <div class="inline-block p-1.5 bg-white rounded-lg shadow-sm">
                        <img src="{{ asset('images/logo.jpg') }}" alt="SIKEMA Logo" class="h-10 w-auto object-contain rounded" />
                    </div>
                    <p class="text-xs text-slate-500">
                        Sistem Informasi Pelaporan Keuangan Multi Cabang. Solusi praktis pemantauan kas konsolidatif.
                    </p>
                </div>

                <!-- Nav links column 1 -->
                <div>
                    <h5 class="text-xs font-bold text-white uppercase tracking-widest mb-4">Fitur</h5>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="#fitur" class="hover:text-white transition">Konsolidasi Cabang</a></li>
                        <li><a href="#fitur" class="hover:text-white transition">AJAX Real-time Polling</a></li>
                        <li><a href="#analisis" class="hover:text-white transition">Analisis Margin</a></li>
                    </ul>
                </div>

                <!-- Nav links column 2 -->
                <div>
                    <h5 class="text-xs font-bold text-white uppercase tracking-widest mb-4">Perusahaan</h5>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="#" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white transition">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-white transition">Syarat & Ketentuan</a></li>
                    </ul>
                </div>

                <!-- Legal/Terms -->
                <div>
                    <h5 class="text-xs font-bold text-white uppercase tracking-widest mb-4">Kontak Support</h5>
                    <p class="text-xs leading-relaxed">
                        Butuh bantuan integrasi? Hubungi tim support kami melalui email di <strong>support@sikema.id</strong>
                    </p>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-6 mt-16 pt-8 border-t border-slate-900 text-center text-xs">
                <p>&copy; 2026 SIKEMA. Hak Cipta Dilindungi Undang-Undang.</p>
            </div>
        </footer>

        <!-- FAQ Toggle JS Script -->
        <script>
            function toggleAccordion(id) {
                const content = document.getElementById(id);
                const icon = document.getElementById('icon-' + id);
                
                if (content.style.maxHeight && content.style.maxHeight !== '0px') {
                    content.style.maxHeight = '0px';
                    icon.style.transform = 'rotate(0deg)';
                    icon.innerText = '+';
                } else {
                    // Close other accordions
                    document.querySelectorAll('[id^="faq-"]').forEach(item => {
                        if(item.id !== id) {
                            item.style.maxHeight = '0px';
                            const otherIcon = document.getElementById('icon-' + item.id);
                            if (otherIcon) {
                                otherIcon.style.transform = 'rotate(0deg)';
                                otherIcon.innerText = '+';
                            }
                        }
                    });

                    content.style.maxHeight = content.scrollHeight + 'px';
                    icon.style.transform = 'rotate(45deg)';
                    icon.innerText = '×';
                }
            }
        </script>
    </body>
</html>
