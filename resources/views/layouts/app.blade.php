<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HIMADIKOM') - Himpunan Mahasiswa Diploma Komputer SV UNPAK</title>
    <meta name="description" content="@yield('meta_description', 'Website resmi HIMADIKOM Sekolah Vokasi Universitas Pakuan. Wadah aspirasi, kolaborasi teknologi, pengenalan divisi, dan program kerja mahasiswa Diploma Komputer.')">
    <meta name="robots" content="noindex, nofollow">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/himadikom-logo.png') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ambient-atmosphere text-slate-100 selection:bg-emerald-500 selection:text-slate-950 min-h-screen relative overflow-x-hidden antialiased flex flex-col justify-between">

    <!-- Atmospheric Ambient Background Light (Soft & Non-Distracting) -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[900px] h-[450px] rounded-full bg-emerald-500/[0.08] blur-[140px] animate-aura-breathe"></div>
        <div class="absolute top-1/3 -right-32 w-[500px] h-[500px] rounded-full bg-teal-500/[0.05] blur-[150px]"></div>
        <div class="absolute bottom-20 -left-32 w-[600px] h-[600px] rounded-full bg-emerald-600/[0.06] blur-[160px]"></div>
    </div>

    <!-- Navigation Bar -->
    <header id="mainNav" class="fixed top-0 left-0 right-0 z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo & Brand Title -->
                <a href="{{ route('home') }}" class="flex items-center gap-3.5 group focus:outline-none focus:ring-2 focus:ring-emerald-500 rounded-xl p-1">
                    <div class="relative w-11 h-11 flex items-center justify-center">
                        <img src="{{ asset('images/himadikom-logo.png') }}" alt="Logo HIMADIKOM" class="w-full h-full object-contain filter drop-shadow-[0_4px_12px_rgba(16,185,129,0.25)] group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div>
                        <span class="block font-extrabold text-xl tracking-wide text-white group-hover:text-emerald-400 transition-colors" style="font-family: 'Outfit', sans-serif;">
                            HIMA<span class="text-emerald-400">DIKOM</span>
                        </span>
                        <span class="block text-[10px] tracking-wider uppercase font-semibold text-slate-400">
                            SV Universitas Pakuan
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center gap-1.5 p-1.5 rounded-full bg-white/[0.03] border border-white/[0.08] backdrop-blur-md text-sm font-medium">
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded-full transition-all duration-200 {{ request()->routeIs('home') ? 'bg-emerald-500/15 text-emerald-300 font-semibold border border-emerald-500/30' : 'text-slate-300 hover:text-white hover:bg-white/[0.04]' }}">
                        Beranda
                    </a>
                    <a href="{{ route('profile') }}" class="px-4 py-2 rounded-full transition-all duration-200 {{ request()->routeIs('profile') ? 'bg-emerald-500/15 text-emerald-300 font-semibold border border-emerald-500/30' : 'text-slate-300 hover:text-white hover:bg-white/[0.04]' }}">
                        Profil & Filosofi
                    </a>
                    <a href="{{ route('divisions') }}" class="px-4 py-2 rounded-full transition-all duration-200 {{ request()->routeIs('divisions') ? 'bg-emerald-500/15 text-emerald-300 font-semibold border border-emerald-500/30' : 'text-slate-300 hover:text-white hover:bg-white/[0.04]' }}">
                        Divisi
                    </a>
                    <a href="{{ route('programs') }}" class="px-4 py-2 rounded-full transition-all duration-200 {{ request()->routeIs('programs') ? 'bg-emerald-500/15 text-emerald-300 font-semibold border border-emerald-500/30' : 'text-slate-300 hover:text-white hover:bg-white/[0.04]' }}">
                        Program Kerja
                    </a>
                    <a href="{{ route('aspirations') }}" class="px-4 py-2 rounded-full transition-all duration-200 {{ request()->routeIs('aspirations') ? 'bg-emerald-500/15 text-emerald-300 font-semibold border border-emerald-500/30' : 'text-slate-300 hover:text-white hover:bg-white/[0.04]' }}">
                        Kotak Aspirasi
                    </a>
                </nav>

                <!-- Action Button -->
                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('aspirations') }}" class="btn-himadikom px-5 py-2.5 rounded-xl text-sm font-bold flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <span>Kirim Aspirasi</span>
                    </a>
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex md:hidden">
                    <button id="mobileMenuToggle" type="button" class="p-2.5 rounded-xl bg-white/[0.04] border border-white/10 text-slate-300 hover:text-white hover:border-emerald-500/50 transition focus:outline-none" aria-label="Buka Menu Navigasi">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <div id="mobileMenu" class="hidden md:hidden fixed inset-x-0 top-20 bg-[#070B12]/98 backdrop-blur-2xl border-b border-white/10 px-6 py-8 flex flex-col gap-4 shadow-2xl z-40 transition-all">
            <a href="{{ route('home') }}" class="mobile-nav-link text-base font-semibold px-4 py-2.5 rounded-xl {{ request()->routeIs('home') ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/20' : 'text-slate-300 hover:text-white' }} transition">Beranda</a>
            <a href="{{ route('profile') }}" class="mobile-nav-link text-base font-semibold px-4 py-2.5 rounded-xl {{ request()->routeIs('profile') ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/20' : 'text-slate-300 hover:text-white' }} transition">Profil & Filosofi</a>
            <a href="{{ route('divisions') }}" class="mobile-nav-link text-base font-semibold px-4 py-2.5 rounded-xl {{ request()->routeIs('divisions') ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/20' : 'text-slate-300 hover:text-white' }} transition">Divisi Himpunan</a>
            <a href="{{ route('programs') }}" class="mobile-nav-link text-base font-semibold px-4 py-2.5 rounded-xl {{ request()->routeIs('programs') ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/20' : 'text-slate-300 hover:text-white' }} transition">Program Kerja</a>
            <a href="{{ route('aspirations') }}" class="mobile-nav-link text-base font-semibold px-4 py-2.5 rounded-xl {{ request()->routeIs('aspirations') ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/20' : 'text-slate-300 hover:text-white' }} transition">Kotak Aspirasi</a>
            <a href="{{ route('aspirations') }}" class="btn-himadikom w-full text-center py-3 rounded-xl font-bold mt-2">
                Suarakan Aspirasi Anda
            </a>
        </div>
    </header>

    <!-- Main Content Slot -->
    <main class="relative z-10 pt-20 flex-grow">
        @yield('content')
    </main>

    <!-- Shared Footer -->
    <footer class="border-t border-white/[0.08] bg-[#05080F] relative z-10 pt-16 pb-12 mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/[0.07]">
                <!-- Col 1: Brand & Identity -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('images/himadikom-logo.png') }}" alt="Logo HIMADIKOM" class="w-12 h-12 object-contain filter drop-shadow">
                        <div>
                            <span class="block font-extrabold text-2xl text-white tracking-wide" style="font-family: 'Outfit', sans-serif;">
                                HIMA<span class="text-emerald-400">DIKOM</span>
                            </span>
                            <span class="text-xs uppercase font-semibold text-slate-400 tracking-wider">
                                Sekolah Vokasi Universitas Pakuan
                            </span>
                        </div>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed max-w-sm">
                        Wadah sinergi kemahasiswaan, pengembangan riset terapan, kepemimpinan, dan solidaritas mahasiswa Diploma Komputer SV Unpak.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <!-- Instagram -->
                        <a href="https://instagram.com" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/[0.04] border border-white/10 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:border-emerald-500/40 transition" aria-label="Instagram">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <!-- YouTube -->
                        <a href="https://youtube.com" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/[0.04] border border-white/10 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:border-emerald-500/40 transition" aria-label="YouTube">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                        <!-- TikTok -->
                        <a href="https://tiktok.com" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/[0.04] border border-white/10 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:border-emerald-500/40 transition" aria-label="TikTok">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                        </a>
                        <!-- GitHub -->
                        <a href="https://github.com" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/[0.04] border border-white/10 flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:border-emerald-500/40 transition" aria-label="GitHub">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="text-white font-bold text-sm tracking-wide" style="font-family: 'Outfit', sans-serif;">Jelajahi Portal</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-emerald-400 transition">Beranda Utama</a></li>
                        <li><a href="{{ route('profile') }}" class="hover:text-emerald-400 transition">Profil & Filosofi</a></li>
                        <li><a href="{{ route('divisions') }}" class="hover:text-emerald-400 transition">Divisi Himpunan</a></li>
                        <li><a href="{{ route('programs') }}" class="hover:text-emerald-400 transition">Program Kerja</a></li>
                        <li><a href="{{ route('aspirations') }}" class="hover:text-emerald-400 transition">Kotak Aspirasi</a></li>
                    </ul>
                </div>

                <!-- Col 3: Contact & Campus -->
                <div class="lg:col-span-4 space-y-3">
                    <h4 class="text-white font-bold text-sm tracking-wide" style="font-family: 'Outfit', sans-serif;">Sekretariat Himpunan</h4>
                    <div class="space-y-2.5 text-xs sm:text-sm text-slate-400">
                        <p class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Gedung Sekolah Vokasi Universitas Pakuan, Jl. Ciheuleut No. 1, Kota Bogor, Jawa Barat 16143</span>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span>himadikom@unpak.ac.id</span>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Senin - Jumat: 08.00 - 17.00 WIB</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} HIMADIKOM Sekolah Vokasi Universitas Pakuan.</p>
                <p class="flex items-center gap-1.5 text-slate-400">
                    <span>Dikembangkan bersama oleh Mahasiswa Diploma Komputer SV UNPAK</span>
                </p>
            </div>
        </div>
    </footer>

    <!-- Floating Back to Top Button -->
    <button id="backToTopBtn" type="button" class="fixed bottom-6 left-6 z-40 p-3.5 rounded-2xl bg-[#0D1424]/90 border border-white/10 text-emerald-400 hover:bg-emerald-500 hover:text-slate-950 transition-all duration-300 shadow-2xl opacity-0 pointer-events-none focus:outline-none" aria-label="Kembali ke atas">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
        </svg>
    </button>

</body>
</html>
