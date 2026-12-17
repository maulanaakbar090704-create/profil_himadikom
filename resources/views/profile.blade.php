@extends('layouts.app')

@section('title', 'Profil & Filosofi')

@section('content')
    <!-- Banner Header -->
    <section class="relative py-20 px-4 sm:px-6 lg:px-8 border-b border-slate-200 overflow-hidden">
        <div class="max-w-7xl mx-auto text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-black text-xs font-bold uppercase tracking-wider mb-4 shadow-sm">
                Identitas & Visi
            </div>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 mb-4" style="font-family: 'Outfit', sans-serif;">
                Profil Resmi <span class="text-gradient-brand">HIMADIKOM</span>
            </h1>
            <p class="text-black font-medium max-w-2xl mx-auto text-base sm:text-lg">
                Mengenal komitmen visi-misi, nilai luhur filosofi lambang, serta kepengurusan Badan Pengurus Harian (BPH) SV Universitas Pakuan.
            </p>
        </div>
    </section>

    <!-- Content Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 space-y-24">

        <!-- 1. Visi & Misi Section -->
        <section id="visi-misi" class="reveal-on-scroll">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                <!-- Visi Card (Navy Blue Card with Clear High-Contrast Typography) -->
                <div class="lg:col-span-5 kema-card p-8 sm:p-10 rounded-3xl relative overflow-hidden flex flex-col justify-between shadow-2xl">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-emerald-400 flex items-center justify-center text-white mb-6 shadow-lg shadow-blue-950/60 border border-white/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-black uppercase tracking-widest text-cyan-300 drop-shadow-[0_2px_8px_rgba(103,232,249,0.35)]">Pandangan Jauh ke Depan</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-white mt-1 mb-5" style="font-family: 'Outfit', sans-serif;">
                            Visi Organisasi
                        </h2>
                        <!-- Sleek quote box with high clarity white text -->
                        <div class="p-6 bg-white/10 rounded-2xl backdrop-blur-md border border-white/20 shadow-inner">
                            <p class="text-white leading-relaxed text-base sm:text-lg italic font-bold">
                                "{{ $profile['vision'] }}"
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-white/15 flex items-center gap-3 text-xs text-white font-bold">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse shadow-[0_0_8px_rgba(52,211,153,0.8)]"></span>
                        <span class="text-emerald-300 font-extrabold tracking-wide">Fokus: Sinergi Vokasi & Relevansi Industri Masa Depan</span>
                    </div>
                </div>

                <!-- Misi Card (Navy Blue Card with Clear High-Contrast Typography) -->
                <div class="lg:col-span-7 kema-card p-8 sm:p-10 rounded-3xl relative overflow-hidden shadow-2xl">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-emerald-400 flex items-center justify-center text-white mb-6 shadow-lg shadow-blue-950/60 border border-white/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <span class="text-xs font-black uppercase tracking-widest text-cyan-300 drop-shadow-[0_2px_8px_rgba(103,232,249,0.35)]">Langkah Konkret</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-white mt-1 mb-6" style="font-family: 'Outfit', sans-serif;">
                        Misi Strategis
                    </h2>

                    <!-- Clean non-nested list with subtle dividers -->
                    <div class="divide-y divide-white/15">
                        @foreach($profile['missions'] as $index => $misi)
                            <div class="flex items-start gap-4 py-4 first:pt-0 last:pb-0">
                                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-blue-500 to-emerald-500 text-white font-black flex items-center justify-center flex-shrink-0 text-sm shadow-md border border-white/20">
                                    {{ $index + 1 }}
                                </div>
                                <p class="text-white text-sm sm:text-base leading-relaxed font-semibold">
                                    {{ $misi }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. Makna & Filosofi Lambang HIMADIKOM -->
        <section id="filosofi-lambang" class="kema-card p-8 sm:p-12 rounded-3xl relative overflow-hidden reveal-on-scroll shadow-xl">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold text-white uppercase tracking-widest bg-white/20 px-3.5 py-1.5 rounded-full inline-block">
                    Identitas Visual
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-white mt-3 mb-3" style="font-family: 'Outfit', sans-serif;">
                    Makna & Filosofi Lambang
                </h2>
                <p class="text-white/90 text-sm sm:text-base font-normal">
                    Setiap bentuk, warna, dan elemen menyimpan cita-cita luhur dan nilai perjuangan mahasiswa Diploma Komputer.
                </p>
            </div>

            <!-- Logo Showcase di Tengah -->
            <div class="flex justify-center mb-12">
                <div class="relative group">
                    <div class="absolute -inset-8 rounded-full bg-white/20 blur-2xl opacity-70 group-hover:opacity-100 transition-opacity"></div>
                    <img src="{{ asset('images/himadikom-logo.png') }}" alt="Logo HIMADIKOM" class="relative w-44 h-44 sm:w-56 sm:h-56 object-contain filter drop-shadow-[0_15px_30px_rgba(0,0,0,0.35)] group-hover:scale-105 transition-transform duration-300">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($profile['logo_meanings'] as $item)
                    <div class="kema-subcard p-6 rounded-2xl group reveal-on-scroll shadow-md">
                        <div class="w-10 h-10 rounded-xl bg-white/20 text-white flex items-center justify-center mb-4 group-hover:scale-105 transition-transform shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-white mb-2 group-hover:text-emerald-200 transition-colors">
                            {{ $item['title'] }}
                        </h3>
                        <p class="text-xs sm:text-sm text-white/90 leading-relaxed font-normal">
                            {{ $item['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- 3. Struktur Organisasi & Badan Pengurus Harian (BPH) -->
        <section id="bph" class="relative pt-6">
            
            <!-- Section Master Header -->
            <div class="org-tier-header reveal-on-scroll">
                <div class="inline-flex items-center gap-2 mb-3 px-3.5 py-1.5 rounded-full bg-blue-50 text-blue-700 text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Struktur Organisasi Resmi</span>
                </div>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-slate-900 tracking-tight mb-3" style="font-family: 'Outfit', sans-serif;">
                    Hierarki & Personalia <span class="text-gradient-brand">HIMADIKOM</span>
                </h2>
                <p class="org-tier-desc max-w-2xl mx-auto">
                    Struktur kepengurusan Kabinet Sinergi Vokasi periode 2026-2027 Sekolah Vokasi Universitas Pakuan, berlandaskan prinsip tata kelola birokrasi profesional, transparan, dan berintegritas.
                </p>
            </div>

            <!-- Quick Navigation Filter Bar -->
            <div class="flex justify-center mb-12 reveal-on-scroll">
                <div class="p-2 rounded-full inline-flex flex-wrap items-center justify-center gap-2 bg-slate-100 border border-slate-200 shadow-md">
                    <button type="button" class="org-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-bold active" data-org-target="all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <span>Semua Tingkat</span>
                    </button>
                    <button type="button" class="org-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-bold" data-org-target="tier-leader">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>Pimpinan Inti (Kahim)</span>
                    </button>
                    <button type="button" class="org-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-bold" data-org-target="tier-biro">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>Biro Administrasi & Keuangan</span>
                    </button>
                    <button type="button" class="org-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-bold" data-org-target="tier-bidang">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Kepala Bidang (Kabid)</span>
                    </button>
                    <button type="button" class="org-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-bold" data-org-target="tier-bagan">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                        <span>Bagan Hierarki AD/ART</span>
                    </button>
                </div>
            </div>

            <!-- ================= TIER 1: PIMPINAN LEMBAGA / KAHIM (EXECUTIVE SPOTLIGHT) ================= -->
            <div id="tier-leader" class="org-tier-section mb-14 transition-all duration-300 reveal-on-scroll">
                <div class="org-tier-header mb-8">
                    <div class="inline-flex items-center gap-2 mb-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-black text-xs font-bold shadow-sm">
                        <span>Tier 1 • Pimpinan Tertinggi</span>
                    </div>
                    <h3 class="org-tier-title">Ketua Himpunan</h3>
                    <p class="org-tier-desc">
                        Mandataris tertinggi pemegang amanah komando dan penanggung jawab arah strategis kemahasiswaan HIMADIKOM.
                    </p>
                </div>

                <div class="max-w-3xl mx-auto relative">
                    <!-- Ambient Breathing Halo Behind Leader -->
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none" aria-hidden="true">
                        <div class="w-[420px] h-[420px] rounded-full bg-blue-500/10 blur-[90px] animate-aura-breathe"></div>
                    </div>

                    <!-- Single Blue-to-Green Gradient Card (No Side Lines) -->
                    <div class="kema-card p-8 sm:p-12 text-center flex flex-col items-center group shadow-2xl">
                        
                        <!-- Top Badge: Ketua Himpunan 2026-2027 -->
                        <div class="inline-flex items-center gap-2.5 px-5 py-2 rounded-full bg-white/20 text-white text-xs sm:text-sm font-bold uppercase tracking-wider mb-6 shadow-sm">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse"></span>
                            <span>Ketua Himpunan Periode 2026-2027</span>
                        </div>

                        <!-- Foto Ketua Tanpa Background Dengan Animasi Floating -->
                        <div class="relative mb-6 z-10 flex items-center justify-center">
                            <div class="absolute inset-0 bg-white/10 rounded-full filter blur-2xl opacity-80 group-hover:opacity-100 transition-opacity"></div>
                            
                            <img src="{{ asset('images/leaders/ketua_maulana_transparent.png') }}" 
                                 alt="Maulana Akbar - Ketua Himpunan 2026-2027" 
                                 class="relative w-64 sm:w-72 md:w-80 max-h-[380px] object-contain animate-float-president group-hover:scale-105 transition-all duration-500 select-none">
                        </div>

                        <!-- Leader Name & Identity -->
                        <div class="w-full relative z-10">
                            <h4 class="text-3xl sm:text-4xl md:text-5xl font-black text-white tracking-tight leading-tight mb-2" style="font-family: 'Outfit', sans-serif;">
                                Maulana Akbar
                            </h4>
                            <div class="flex flex-wrap items-center justify-center gap-2 mb-3 text-xs sm:text-sm font-bold">
                                <span class="text-emerald-200">Manajemen Informatika</span>
                                <span class="text-white/60">•</span>
                                <span class="text-sky-200 font-mono tracking-wide">NPM: 085024010</span>
                            </div>

                            <p class="text-xs sm:text-sm text-white/90 italic max-w-lg mx-auto leading-relaxed mt-2 font-medium">
                                "Memimpin dengan keteladanan, mempererat solidaritas, dan menggerakkan inovasi teknologi vokasi terdepan."
                            </p>
                        </div>

                        <!-- Bottom Prestige Accents -->
                        <div class="mt-6 pt-5 border-t border-white/20 w-full flex items-center justify-center gap-4 text-xs text-white/90 font-medium">
                            <span class="flex items-center gap-1.5 text-emerald-200 font-bold">
                                <svg class="w-4 h-4 text-emerald-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <span>Ketua Terpilih Periode 2026/2027</span>
                            </span>
                            <span class="text-white/60">•</span>
                            <span>Sekolah Vokasi Universitas Pakuan</span>
                        </div>
                    </div>
                </div>

                <!-- Hierarchical Stem Connector Down to Tier 2 -->
                <div class="flex flex-col items-center my-8">
                    <div class="org-line-green-blue w-1 h-12 rounded-full"></div>
                    <div class="w-3.5 h-3.5 rounded-full bg-emerald-500 ring-4 ring-blue-500/30"></div>
                </div>
            </div>

            <!-- ================= TIER 2: SEKRETARIAT & KEUANGAN (BIRO PENDUKUNG) ================= -->
            <div id="tier-biro" class="org-tier-section mb-14 transition-all duration-300 reveal-on-scroll">
                <div class="org-tier-header mb-8">
                    <div class="inline-flex items-center gap-2 mb-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-black text-xs font-bold shadow-sm">
                        <span>Tier 2 • Birokrasi & Tata Kelola</span>
                    </div>
                    <h3 class="org-tier-title">Biro Administrasi & Keuangan</h3>
                </div>

                <!-- 2 Biro Columns: Kesekretariatan & Kebendaharaan -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 max-w-6xl mx-auto">
                    
                    <!-- 1. Biro Kesekretariatan Organisasi (Sekum 1 & Sekum 2) -->
                    <div class="kema-card p-6 sm:p-8 flex flex-col justify-between shadow-xl">
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-white/20">
                            <div>
                                <span class="text-xs font-bold text-emerald-200 uppercase tracking-widest block">Biro Kesekretariatan</span>
                                <h4 class="text-lg sm:text-xl font-black text-white mt-0.5" style="font-family: 'Outfit', sans-serif;">
                                    Sekretaris Umum (2 Personil)
                                </h4>
                            </div>
                            <span class="bg-white/20 text-white px-3 py-1 rounded-full text-xs font-bold">
                                Administrasi
                            </span>
                        </div>

                        <!-- 2 Personil Grid: Sekum 1 (Asep) & Sekum 2 (Lereta) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            @foreach($leaders['sekretaris'] as $leader)
                                <div class="kema-subcard overflow-hidden group flex flex-col justify-between shadow-md hover:-translate-y-1 rounded-2xl">
                                    <!-- Photo Presentation -->
                                    <div class="relative w-full aspect-[4/5] overflow-hidden bg-white/10 flex items-center justify-center">
                                        <img src="{{ $leader['avatar'] }}" 
                                             alt="{{ $leader['name'] }}" 
                                             class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-700">
                                        <div class="absolute top-2.5 left-2.5 z-20">
                                            <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-white/25 text-white backdrop-blur-md shadow-md">
                                                {{ $leader['short_role'] ?? $leader['role'] }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Lower Info -->
                                    <div class="p-4 text-center flex flex-col justify-between flex-1 bg-white/15 backdrop-blur-md text-white">
                                        <div>
                                            <div class="mb-2">
                                                <h5 class="text-base font-black text-white tracking-wide leading-tight truncate">
                                                    {{ $leader['name'] }}
                                                </h5>
                                                <p class="text-xs font-bold text-emerald-200 mt-1">
                                                    {{ $leader['role'] }}
                                                </p>
                                            </div>
                                            <p class="text-[11px] text-white/90 font-medium">
                                                {{ $leader['program'] }} • NPM: <span class="font-mono text-sky-200 font-bold">{{ $leader['nim'] }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- 2. Biro Kebendaharaan Organisasi (Bedum 1 & Bedum 2) -->
                    <div class="kema-card p-6 sm:p-8 flex flex-col justify-between shadow-xl">
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-white/20">
                            <div>
                                <span class="text-xs font-bold text-sky-200 uppercase tracking-widest block">Biro Kebendaharaan</span>
                                <h4 class="text-lg sm:text-xl font-black text-white mt-0.5" style="font-family: 'Outfit', sans-serif;">
                                    Bendahara Umum (2 Personil)
                                </h4>
                            </div>
                            <span class="bg-white/20 text-white px-3 py-1 rounded-full text-xs font-bold">
                                Finansial
                            </span>
                        </div>

                        <!-- 2 Personil Grid: Bedum 1 (Rafli) & Bedum 2 (Nezza) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            @foreach($leaders['bendahara'] as $leader)
                                <div class="kema-subcard overflow-hidden group flex flex-col justify-between shadow-md hover:-translate-y-1 rounded-2xl">
                                    <!-- Photo Presentation -->
                                    <div class="relative w-full aspect-[4/5] overflow-hidden bg-white/10 flex items-center justify-center">
                                        <img src="{{ $leader['avatar'] }}" 
                                             alt="{{ $leader['name'] }}" 
                                             class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-700">
                                        <div class="absolute top-2.5 left-2.5 z-20">
                                            <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-white/25 text-white backdrop-blur-md shadow-md">
                                                {{ $leader['short_role'] ?? $leader['role'] }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Lower Info -->
                                    <div class="p-4 text-center flex flex-col justify-between flex-1 bg-white/15 backdrop-blur-md text-white">
                                        <div>
                                            <div class="mb-2">
                                                <h5 class="text-base font-black text-white tracking-wide leading-tight truncate">
                                                    {{ $leader['name'] }}
                                                </h5>
                                                <p class="text-xs font-bold text-sky-200 mt-1">
                                                    {{ $leader['role'] }}
                                                </p>
                                            </div>
                                            <p class="text-[11px] text-white/90 font-medium">
                                                {{ $leader['program'] }} • NPM: <span class="font-mono text-emerald-200 font-bold">{{ $leader['nim'] }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>

                <!-- Hierarchical Stem Connector Down to Tier 3 -->
                <div class="flex flex-col items-center my-8">
                    <div class="org-line-green-blue w-1 h-12 rounded-full"></div>
                    <div class="w-3.5 h-3.5 rounded-full bg-blue-500 ring-4 ring-emerald-500/30"></div>
                </div>
            </div>

            <!-- ================= TIER 3: BIDANG & DEPARTEMEN (KABID 1 & 2) ================= -->
            <div id="tier-bidang" class="org-tier-section mb-14 transition-all duration-300 reveal-on-scroll">
                <div class="org-tier-header mb-8">
                    <div class="inline-flex items-center gap-2 mb-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-black text-xs font-bold shadow-sm">
                        <span>Tier 3 • Koordinasi Departemen</span>
                    </div>
                    <h3 class="org-tier-title">Kepala Bidang (Kabid)</h3>
                    <p class="org-tier-desc">
                        Memimpin arah operasional program kerja, supervisi teknis divisi, dan mengkoordinasikan implementasi kegiatan kemahasiswaan.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                    @foreach($leaders['kabid'] as $kabid)
                        <div class="kema-card p-6 sm:p-8 flex flex-col justify-between group reveal-on-scroll shadow-xl">
                            <div>
                                <!-- Top Bar with Badge -->
                                <div class="flex items-center justify-between mb-5 pb-3 border-b border-white/20">
                                    <span class="bg-white/20 text-white px-3 py-1 rounded-full text-xs font-bold">
                                        {{ $kabid['badge'] }}
                                    </span>
                                    <span class="text-xs text-white/90 font-semibold">
                                        {{ count($kabid['divisions']) }} Divisi Naungan
                                    </span>
                                </div>

                                <!-- Photo and Profile Row -->
                                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5 mb-5">
                                    <div class="w-32 h-32 sm:w-36 sm:h-36 rounded-2xl overflow-hidden bg-white/10 flex-shrink-0 relative shadow-sm">
                                        <img src="{{ $kabid['avatar'] }}" alt="{{ $kabid['name'] }}" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                                    </div>
                                    <div class="flex-1 text-center sm:text-left">
                                        <h4 class="text-xl font-black text-white" style="font-family: 'Outfit', sans-serif;">
                                            {{ $kabid['name'] }}
                                        </h4>
                                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 my-1 text-xs">
                                            <span class="font-bold text-emerald-200">{{ $kabid['role'] }}</span>
                                            @if(!empty($kabid['program']) && !empty($kabid['nim']))
                                                <span class="text-white/60">•</span>
                                                <span class="text-white/90 font-medium text-[11px]">{{ $kabid['program'] }}</span>
                                            @endif
                                        </div>
                                        @if(!empty($kabid['nim']))
                                            <p class="text-[11px] font-mono text-sky-200 font-bold mb-2">
                                                NPM: {{ $kabid['nim'] }}
                                            </p>
                                        @endif
                                        <p class="text-xs text-white/90 italic leading-relaxed font-medium">
                                            "{{ $kabid['quote'] }}"
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Overseeing Divisions without border lines -->
                            <div class="pt-4 border-t border-white/20">
                                <span class="text-[11px] text-white/80 font-bold block mb-2">Divisi & Departemen di Bawah Naungan:</span>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    @foreach($kabid['divisions'] as $d)
                                        <div class="p-2.5 rounded-xl bg-white/15 backdrop-blur-sm flex items-center justify-between text-xs">
                                            <span class="font-black text-white">{{ $d['name'] }}</span>
                                            <span class="text-[10px] text-emerald-200 font-mono font-bold">Koor: {{ $d['koor'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Hierarchical Stem Connector Down to Tier 4 -->
                <div class="flex flex-col items-center my-8">
                    <div class="org-line-green-blue w-1 h-12 rounded-full"></div>
                    <div class="w-3.5 h-3.5 rounded-full bg-emerald-500 ring-4 ring-blue-500/30"></div>
                </div>
            </div>

            <!-- ================= TIER 4: BAGAN HIERARKI AD/ART (ORGANIGRAM BIROKRASI) ================= -->
            <div id="tier-bagan" class="org-tier-section transition-all duration-300 reveal-on-scroll">
                <div class="org-tier-header mb-8">
                    <div class="inline-flex items-center gap-2 mb-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-black text-xs font-bold shadow-sm">
                        <span>Tier 4 • Bagan Alur Birokrasi</span>
                    </div>
                    <h3 class="org-tier-title">Bagan Hierarki AD/ART Resmi</h3>
                    <p class="org-tier-desc">
                        Alur garis koordinasi dan komando kepengurusan periode 2026-2027 Sekolah Vokasi Universitas Pakuan.
                    </p>
                </div>

                <!-- Master Organigram Chart Frame -->
                <div class="kema-card p-6 sm:p-10 relative overflow-hidden shadow-2xl">

                    <!-- Organigram Canvas -->
                    <div class="overflow-x-auto pb-6 pt-2">
                        <div class="min-w-[880px] flex flex-col items-center">
                            
                            <!-- Top Node: KETUA HIMPUNAN -->
                            <div class="relative z-10 flex flex-col items-center">
                                <div class="org-tree-node w-72 p-4 text-center shadow-xl">
                                    <span class="text-[10px] font-black uppercase tracking-widest text-emerald-300 block mb-1">
                                        PIMPINAN TERTINGGI
                                    </span>
                                    <span class="text-lg font-black text-white block tracking-wide" style="font-family: 'Outfit', sans-serif;">
                                        Ketua Himpunan
                                    </span>
                                    <span class="text-xs text-blue-200 font-semibold block mt-1">
                                        Badan Pengurus Harian
                                    </span>
                                </div>

                                <!-- Stem Down from Ketua -->
                                <div class="org-line-green-blue w-1 h-8 rounded-full"></div>
                            </div>

                            <!-- Horizontal Bus for BPH Lateral Staff (Bedum Left, Sekum Right) -->
                            <div class="w-[700px] h-1 org-bus-green-blue rounded-full relative">
                                <div class="absolute left-0 top-0 w-1 h-6 org-line-green-blue rounded-full"></div>
                                <div class="absolute left-1/2 -translate-x-1/2 top-0 w-1 h-20 org-line-green-blue rounded-full z-0"></div>
                                <div class="absolute right-0 top-0 w-1 h-6 org-line-green-blue rounded-full"></div>
                            </div>

                            <!-- Row: Bendahara Umum (Left) & Sekretaris Umum (Right) -->
                            <div class="w-[800px] flex justify-between items-start pt-6 mb-10 relative z-10">
                                
                                <!-- Node: BENDAHARA UMUM -->
                                <div class="org-tree-node w-80 p-4 text-center shadow-xl">
                                    <span class="text-[10px] font-black uppercase tracking-widest text-cyan-300 block mb-1">
                                        KEUANGAN & ANGGARAN
                                    </span>
                                    <span class="text-base sm:text-lg font-black text-white block tracking-wide" style="font-family: 'Outfit', sans-serif;">
                                        Bendahara Umum
                                    </span>
                                    <span class="text-xs text-blue-200 font-semibold block mt-1">
                                        Biro Kebendaharaan
                                    </span>
                                </div>

                                <!-- Node: SEKRETARIS UMUM -->
                                <div class="org-tree-node w-80 p-4 text-center shadow-xl">
                                    <span class="text-[10px] font-black uppercase tracking-widest text-emerald-300 block mb-1">
                                        ADMINISTRASI & KESTARI
                                    </span>
                                    <span class="text-base sm:text-lg font-black text-white block tracking-wide" style="font-family: 'Outfit', sans-serif;">
                                        Sekretaris Umum
                                    </span>
                                    <span class="text-xs text-blue-200 font-semibold block mt-1">
                                        Biro Kesekretariatan
                                    </span>
                                </div>

                            </div>

                            <!-- Connector from Center Stem to Kabid Horizontal Bus -->
                            <div class="org-line-green-blue w-1 h-6 rounded-full"></div>

                            <!-- Kabid Horizontal Bus (Kabid 1 Left, Kabid 2 Right) -->
                            <div class="w-[600px] h-1 org-bus-green-blue rounded-full relative">
                                <div class="absolute left-0 top-0 w-1 h-6 org-line-green-blue rounded-full"></div>
                                <div class="absolute right-0 top-0 w-1 h-6 org-line-green-blue rounded-full"></div>
                            </div>

                            <!-- Row: KABID 1 (UMUM) & KABID 2 (KEPROFESIAN) -->
                            <div class="w-[820px] flex justify-between items-start pt-6 mb-8 relative z-10">
                                
                                <!-- KABID 1 Branch Container -->
                                <div class="flex flex-col items-center">
                                    <div class="org-tree-node w-72 p-3.5 text-center shadow-xl">
                                        <span class="text-[10px] font-black uppercase tracking-widest text-emerald-300 block mb-1">
                                            KOORDINASI INTERNAL
                                        </span>
                                        <span class="text-base font-black text-white block tracking-wide" style="font-family: 'Outfit', sans-serif;">
                                            Bidang 1 (Umum)
                                        </span>
                                        <span class="text-xs text-blue-200 font-semibold block mt-0.5">
                                            Menaungi 3 Divisi
                                        </span>
                                    </div>
                                    <div class="org-line-green-blue w-1 h-6 rounded-full"></div>
                                    
                                    <!-- Divisi Bus under Kabid 1 (Minat Bakat, Kaderisasi, Akademik) -->
                                    <div class="w-[430px] h-1 org-bus-green-blue rounded-full relative">
                                        <div class="absolute left-0 top-0 w-1 h-5 org-line-green-blue rounded-full"></div>
                                        <div class="absolute left-1/2 -translate-x-1/2 top-0 w-1 h-5 org-line-green-blue rounded-full"></div>
                                        <div class="absolute right-0 top-0 w-1 h-5 org-line-green-blue rounded-full"></div>
                                    </div>

                                    <div class="w-[470px] flex justify-between items-start pt-5 gap-2.5">
                                        <!-- 1. Minat & Bakat -->
                                        <div class="org-tree-node w-[145px] p-3 text-center shadow-lg">
                                            <div class="w-8 h-8 mx-auto rounded-xl bg-white/10 text-emerald-300 flex items-center justify-center mb-2 border border-white/20 shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            </div>
                                            <span class="text-xs font-black text-white uppercase block leading-snug">
                                                Divisi Minat & Bakat
                                            </span>
                                        </div>

                                        <!-- 2. Kaderisasi -->
                                        <div class="org-tree-node w-[145px] p-3 text-center shadow-lg">
                                            <div class="w-8 h-8 mx-auto rounded-xl bg-white/10 text-emerald-300 flex items-center justify-center mb-2 border border-white/20 shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                            </div>
                                            <span class="text-xs font-black text-white uppercase block leading-snug">
                                                Divisi Kaderisasi
                                            </span>
                                        </div>

                                        <!-- 3. Akademik -->
                                        <div class="org-tree-node w-[145px] p-3 text-center shadow-lg">
                                            <div class="w-8 h-8 mx-auto rounded-xl bg-white/10 text-emerald-300 flex items-center justify-center mb-2 border border-white/20 shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                            </div>
                                            <span class="text-xs font-black text-white uppercase block leading-snug">
                                                Divisi Akademik
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- KABID 2 Branch Container -->
                                <div class="flex flex-col items-center">
                                    <div class="org-tree-node w-72 p-3.5 text-center shadow-xl">
                                        <span class="text-[10px] font-black uppercase tracking-widest text-cyan-300 block mb-1">
                                            KOORDINASI EKSTERNAL
                                        </span>
                                        <span class="text-base font-black text-white block tracking-wide" style="font-family: 'Outfit', sans-serif;">
                                            Bidang 2 (Keprofesian)
                                        </span>
                                        <span class="text-xs text-blue-200 font-semibold block mt-0.5">
                                            Menaungi 2 Divisi
                                        </span>
                                    </div>
                                    <div class="org-line-green-blue w-1 h-6 rounded-full"></div>

                                    <!-- Divisi Bus under Kabid 2 (Humas, Infokom) -->
                                    <div class="w-[280px] h-1 org-bus-green-blue rounded-full relative">
                                        <div class="absolute left-0 top-0 w-1 h-5 org-line-green-blue rounded-full"></div>
                                        <div class="absolute right-0 top-0 w-1 h-5 org-line-green-blue rounded-full"></div>
                                    </div>

                                    <div class="w-[310px] flex justify-between items-start pt-5 gap-2.5">
                                        <!-- 1. Humas -->
                                        <div class="org-tree-node w-[145px] p-3 text-center shadow-lg">
                                            <div class="w-8 h-8 mx-auto rounded-xl bg-white/10 text-cyan-300 flex items-center justify-center mb-2 border border-white/20 shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                            </div>
                                            <span class="text-xs font-black text-white uppercase block leading-snug">
                                                Divisi Humas
                                            </span>
                                        </div>

                                        <!-- 2. Infokom -->
                                        <div class="org-tree-node w-[145px] p-3 text-center shadow-lg">
                                            <div class="w-8 h-8 mx-auto rounded-xl bg-white/10 text-cyan-300 flex items-center justify-center mb-2 border border-white/20 shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                            </div>
                                            <span class="text-xs font-black text-white uppercase block leading-snug">
                                                Divisi Infokom
                                            </span>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </section>

        <!-- Interactive Tier Filter Script (KEMA UNPAD Style Navigation) -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const filterBtns = document.querySelectorAll('.org-filter-btn');
                const tierSections = document.querySelectorAll('.org-tier-section');

                filterBtns.forEach(btn => {
                    btn.addEventListener('click', function () {
                        const target = this.getAttribute('data-org-target');

                        filterBtns.forEach(b => b.classList.remove('active'));
                        this.classList.add('active');

                        if (target === 'all') {
                            tierSections.forEach(sec => {
                                sec.classList.remove('hidden');
                                sec.style.opacity = '1';
                            });
                            const bphEl = document.getElementById('bph');
                            if (bphEl) {
                                bphEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        } else {
                            tierSections.forEach(sec => {
                                sec.classList.remove('hidden');
                                sec.style.opacity = '1';
                            });
                            const targetEl = document.getElementById(target);
                            if (targetEl) {
                                targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                                targetEl.classList.add('ring-4', 'ring-emerald-400/50');
                                setTimeout(() => targetEl.classList.remove('ring-4', 'ring-emerald-400/50'), 1500);
                            }
                        }
                    });
                });
            });
        </script>

    </div>
@endsection
