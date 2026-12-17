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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 selection:bg-blue-600 selection:text-white min-h-screen relative overflow-x-hidden antialiased flex flex-col justify-between">

    <!-- Subtle Transparent Background (Foto Gedung Sekolah Vokasi & Ambient Glow) -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden" aria-hidden="true">
        <img src="{{ asset('images/gedung-sekolah-vokasi.png') }}" 
             alt="Gedung Sekolah Vokasi Universitas Pakuan" 
             class="w-full h-full object-cover object-center fixed inset-0"
             style="opacity: 0.18; filter: contrast(105%) saturate(110%);">
        <div class="absolute inset-0 bg-gradient-to-b from-white/30 via-transparent to-white/50"></div>
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[900px] h-[450px] rounded-full bg-blue-500/[0.04] blur-[140px] animate-aura-breathe"></div>
        <div class="absolute top-1/3 -right-32 w-[500px] h-[500px] rounded-full bg-emerald-500/[0.03] blur-[150px]"></div>
        <div class="absolute bottom-20 -left-32 w-[600px] h-[600px] rounded-full bg-sky-500/[0.03] blur-[160px]"></div>
    </div>

    <!-- Navigation Bar -->
    <header id="mainNav" class="fixed top-0 left-0 right-0 z-50 glass-nav transition-all duration-300">
        <!-- Ornaments Layer (Decorative Background) -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
            <!-- 1. Ambient Glow Orbs -->
            <div class="absolute -top-12 -left-12 w-80 h-36 bg-cyan-400/25 blur-3xl rounded-full"></div>
            <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-96 h-36 bg-blue-500/20 blur-3xl rounded-full"></div>
            <div class="absolute -top-12 -right-12 w-80 h-36 bg-emerald-400/30 blur-3xl rounded-full"></div>

            <!-- 2. Subtle Tech Geometric Grid Pattern -->
            <svg class="absolute inset-0 w-full h-full opacity-15" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="navPatternGrid" width="28" height="28" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1" fill="#ffffff" opacity="0.5" />
                        <path d="M 28 0 L 0 0 0 28" fill="none" stroke="#ffffff" stroke-width="0.5" opacity="0.15" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#navPatternGrid)" />
            </svg>

            <!-- 3. Dynamic Wave & Circuit Flow Accent Lines -->
            <svg class="absolute inset-0 w-full h-full overflow-hidden" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" viewBox="0 0 1200 80">
                <defs>
                    <linearGradient id="navWaveGlow1" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.6"/>
                        <stop offset="50%" stop-color="#34d399" stop-opacity="0.8"/>
                        <stop offset="100%" stop-color="#10b981" stop-opacity="0.4"/>
                    </linearGradient>
                    <linearGradient id="navWaveGlow2" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#60a5fa" stop-opacity="0.3"/>
                        <stop offset="60%" stop-color="#6ee7b7" stop-opacity="0.5"/>
                        <stop offset="100%" stop-color="#38bdf8" stop-opacity="0.2"/>
                    </linearGradient>
                </defs>
                <path d="M-50,30 Q250,75 550,25 T1150,45 T1300,20" fill="none" stroke="url(#navWaveGlow1)" stroke-width="1.8" opacity="0.4" stroke-dasharray="8 6" />
                <path d="M-50,60 Q350,15 700,65 T1300,35" fill="none" stroke="url(#navWaveGlow2)" stroke-width="1.2" opacity="0.3" />
            </svg>

            <!-- 4. Floating Geometric Ornaments (Sparkles, Rings, Diamonds) -->
            <div class="absolute -top-10 left-16 w-28 h-28 rounded-full border border-white/10 pointer-events-none"></div>
            <div class="absolute top-3 left-[23%] w-2 h-2 rotate-45 border border-cyan-200/60 pointer-events-none"></div>

            <!-- Sparkles -->
            <div class="absolute top-2 left-[31%] text-cyan-200/70 animate-pulse pointer-events-none">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"/>
                </svg>
            </div>
            <div class="absolute bottom-2 right-[28%] text-emerald-200/75 animate-pulse pointer-events-none" style="animation-delay: 1s;">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"/>
                </svg>
            </div>

            <!-- Right Ornament Concentric Rings & Cross -->
            <div class="absolute -bottom-14 right-20 w-36 h-36 rounded-full border border-emerald-300/15 pointer-events-none"></div>
            <div class="absolute top-4 right-[22%] w-2 h-2 rotate-45 border border-emerald-200/50 pointer-events-none"></div>
            <span class="absolute bottom-3 left-[48%] text-white/25 text-xs font-mono select-none pointer-events-none">+</span>
            <span class="absolute top-3 right-[45%] text-white/25 text-xs font-mono select-none pointer-events-none">+</span>

            <!-- 5. Luminous Edge Glow Bar at Bottom -->
            <div class="absolute bottom-0 inset-x-0 h-[2px] bg-gradient-to-r from-blue-400/50 via-emerald-300/80 to-teal-400/50 shadow-[0_0_12px_rgba(52,211,153,0.5)]"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex items-center justify-between h-20">
                <!-- Logo & Brand Title -->
                <a href="{{ route('home') }}" class="flex items-center gap-3.5 group focus:outline-none focus:ring-2 focus:ring-white/40 rounded-xl p-1">
                    <div class="relative w-11 h-11 flex items-center justify-center p-1 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 shadow-sm group-hover:scale-105 group-hover:bg-white/20 transition-all duration-300">
                        <img src="{{ asset('images/himadikom-logo.png') }}" alt="Logo HIMADIKOM" class="w-full h-full object-contain filter drop-shadow-[0_4px_10px_rgba(0,0,0,0.3)]">
                    </div>
                    <div>
                        <span class="block font-extrabold text-xl tracking-wide text-white group-hover:text-emerald-200 transition-colors" style="font-family: 'Outfit', sans-serif;">
                            HIMA<span class="text-emerald-300 drop-shadow-[0_2px_8px_rgba(110,231,183,0.5)]">DIKOM</span>
                        </span>
                        <span class="block text-[10px] tracking-wider uppercase font-bold text-blue-100">
                            SV Universitas Pakuan
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center gap-1.5 p-1.5 rounded-full bg-slate-900/35 border border-white/20 backdrop-blur-xl shadow-inner shadow-black/25 text-sm font-medium">
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded-full transition-all duration-200 {{ request()->routeIs('home') ? 'bg-white text-blue-900 font-extrabold shadow-md shadow-black/20' : 'text-white/90 hover:text-white font-bold hover:bg-white/15' }}">
                        Beranda
                    </a>
                    <a href="{{ route('profile') }}" class="px-4 py-2 rounded-full transition-all duration-200 {{ request()->routeIs('profile') ? 'bg-white text-blue-900 font-extrabold shadow-md shadow-black/20' : 'text-white/90 hover:text-white font-bold hover:bg-white/15' }}">
                        Profil & Filosofi
                    </a>
                    <a href="{{ route('divisions') }}" class="px-4 py-2 rounded-full transition-all duration-200 {{ request()->routeIs('divisions') ? 'bg-white text-blue-900 font-extrabold shadow-md shadow-black/20' : 'text-white/90 hover:text-white font-bold hover:bg-white/15' }}">
                        Divisi
                    </a>
                    <a href="{{ route('aspirations') }}" class="px-4 py-2 rounded-full transition-all duration-200 {{ request()->routeIs('aspirations') ? 'bg-white text-blue-900 font-extrabold shadow-md shadow-black/20' : 'text-white/90 hover:text-white font-bold hover:bg-white/15' }}">
                        Kotak Aspirasi
                    </a>
                </nav>

                <!-- Action Button -->
                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('aspirations') }}" class="px-5 py-2.5 rounded-xl text-sm font-bold flex items-center gap-2 bg-white text-blue-900 hover:text-emerald-700 hover:bg-slate-50 transition-all duration-300 shadow-lg shadow-black/20 hover:shadow-white/20 hover:scale-105 active:scale-95 group">
                        <svg class="w-4 h-4 text-emerald-600 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <span>Kirim Aspirasi</span>
                    </a>
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex md:hidden">
                    <button id="mobileMenuToggle" type="button" class="p-2.5 rounded-xl bg-white/15 border border-white/25 text-white hover:bg-white/25 transition focus:outline-none focus:ring-2 focus:ring-white/40" aria-label="Buka Menu Navigasi">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <div id="mobileMenu" class="hidden md:hidden fixed inset-x-0 top-20 bg-gradient-to-b from-[#1e3a8a]/98 via-[#1d4ed8]/98 to-[#059669]/98 backdrop-blur-2xl border-b border-white/20 px-6 py-8 flex flex-col gap-3 shadow-2xl z-40 transition-all">
            <a href="{{ route('home') }}" class="mobile-nav-link text-base font-bold px-4 py-2.5 rounded-xl {{ request()->routeIs('home') ? 'bg-white text-blue-900 shadow-md font-extrabold' : 'text-white/90 hover:text-white hover:bg-white/15' }} transition">Beranda</a>
            <a href="{{ route('profile') }}" class="mobile-nav-link text-base font-bold px-4 py-2.5 rounded-xl {{ request()->routeIs('profile') ? 'bg-white text-blue-900 shadow-md font-extrabold' : 'text-white/90 hover:text-white hover:bg-white/15' }} transition">Profil & Filosofi</a>
            <a href="{{ route('divisions') }}" class="mobile-nav-link text-base font-bold px-4 py-2.5 rounded-xl {{ request()->routeIs('divisions') ? 'bg-white text-blue-900 shadow-md font-extrabold' : 'text-white/90 hover:text-white hover:bg-white/15' }} transition">Divisi Himpunan</a>
            <a href="{{ route('aspirations') }}" class="mobile-nav-link text-base font-bold px-4 py-2.5 rounded-xl {{ request()->routeIs('aspirations') ? 'bg-white text-blue-900 shadow-md font-extrabold' : 'text-white/90 hover:text-white hover:bg-white/15' }} transition">Kotak Aspirasi</a>
            <a href="{{ route('aspirations') }}" class="bg-white text-blue-900 hover:bg-emerald-50 w-full text-center py-3 rounded-xl font-extrabold mt-2 shadow-lg flex items-center justify-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <span>Suarakan Aspirasi Anda</span>
            </a>
        </div>
    </header>

    <!-- Main Content Slot -->
    <main class="relative z-10 pt-20 flex-grow">
        @yield('content')
    </main>

    <!-- Shared Footer (Solid Navy Blue) -->
    <footer class="border-t border-white/10 bg-[#0b1a30] text-white relative z-10 pt-16 pb-12 mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">
                <!-- Col 1: Brand & Identity -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('images/himadikom-logo.png') }}" alt="Logo HIMADIKOM" class="w-12 h-12 object-contain filter drop-shadow">
                        <div>
                            <span class="block font-extrabold text-2xl text-white tracking-wide" style="font-family: 'Outfit', sans-serif;">
                                HIMA<span class="text-sky-400">DIKOM</span>
                            </span>
                            <span class="text-xs uppercase font-bold text-sky-200 tracking-wider">
                                Sekolah Vokasi Universitas Pakuan
                            </span>
                        </div>
                    </div>
                    <p class="text-slate-200 font-normal text-sm leading-relaxed max-w-sm">
                        Wadah sinergi kemahasiswaan, pengembangan riset terapan, kepemimpinan, dan solidaritas mahasiswa Diploma Komputer SV Unpak.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <!-- Instagram -->
                        <a href="https://instagram.com" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center text-white hover:text-sky-300 hover:bg-white/20 hover:border-sky-400/40 shadow-sm transition" aria-label="Instagram">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <!-- YouTube -->
                        <a href="https://youtube.com" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center text-white hover:text-sky-300 hover:bg-white/20 hover:border-sky-400/40 shadow-sm transition" aria-label="YouTube">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                        <!-- TikTok -->
                        <a href="https://tiktok.com" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center text-white hover:text-sky-300 hover:bg-white/20 hover:border-sky-400/40 shadow-sm transition" aria-label="TikTok">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                        </a>
                        <!-- GitHub -->
                        <a href="https://github.com" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center text-white hover:text-sky-300 hover:bg-white/20 hover:border-sky-400/40 shadow-sm transition" aria-label="GitHub">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="text-white font-bold text-sm tracking-wide" style="font-family: 'Outfit', sans-serif;">Jelajahi Portal</h4>
                    <ul class="space-y-2 text-sm text-slate-300 font-medium">
                        <li><a href="{{ route('home') }}" class="hover:text-sky-300 transition">Beranda Utama</a></li>
                        <li><a href="{{ route('profile') }}" class="hover:text-sky-300 transition">Profil & Filosofi</a></li>
                        <li><a href="{{ route('divisions') }}" class="hover:text-sky-300 transition">Divisi Himpunan</a></li>
                        <li><a href="{{ route('aspirations') }}" class="hover:text-sky-300 transition">Kotak Aspirasi</a></li>
                    </ul>
                </div>

                <!-- Col 3: Contact & Campus -->
                <div class="lg:col-span-4 space-y-3">
                    <h4 class="text-white font-bold text-sm tracking-wide" style="font-family: 'Outfit', sans-serif;">Sekretariat Himpunan</h4>
                    <div class="space-y-2.5 text-xs sm:text-sm text-slate-300 font-medium">
                        <p class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-sky-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="text-slate-200">Gedung Sekolah Vokasi Universitas Pakuan, Jl. Ciheuleut No. 1, Kota Bogor, Jawa Barat 16143</span>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-sky-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-slate-200">himadikom@unpak.ac.id</span>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-sky-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-slate-200">Senin - Jumat: 08.00 - 17.00 WIB</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400 font-medium">
                <p>&copy; {{ date('Y') }} HIMADIKOM Sekolah Vokasi Universitas Pakuan.</p>
                <p class="flex items-center gap-1.5 text-slate-400 font-medium">
                    <span>Dikembangkan bersama oleh Mahasiswa Diploma Komputer SV UNPAK</span>
                </p>
            </div>
        </div>
    </footer>

    <!-- Floating Back to Top Button -->
    <button id="backToTopBtn" type="button" class="fixed bottom-6 left-6 z-40 p-3.5 rounded-2xl bg-white border border-slate-200 text-blue-600 hover:bg-gradient-to-r hover:from-blue-600 hover:to-emerald-500 hover:text-white transition-all duration-300 shadow-xl opacity-0 pointer-events-none focus:outline-none" aria-label="Kembali ke atas">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
        </svg>
    </button>

</body>
</html>
