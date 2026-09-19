@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <!-- ================= HERO SECTION (LOGO DI TENGAH DENGAN PRESENTASI PRESTISIUS) ================= -->
    <section class="relative min-h-[82vh] flex items-center justify-center overflow-hidden px-4 sm:px-6 lg:px-8 py-16">
        
        <!-- Ambient Spotlight Behind Hero -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none" aria-hidden="true">
            <div class="w-[650px] h-[650px] rounded-full bg-emerald-500/[0.09] blur-[140px] animate-aura-breathe"></div>
        </div>

        <div class="max-w-5xl mx-auto w-full relative z-10 flex flex-col items-center text-center">
            
            <!-- Cabinet & Founding Pill Badge -->
            <div class="reveal-init inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/[0.04] border border-emerald-500/30 text-emerald-300 text-xs sm:text-sm font-semibold mb-8 backdrop-blur-md shadow-lg shadow-black/20">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse-soft"></span>
                <span>{{ $profile['cabinet'] }} • Dibentuk 7 Juli 2007 • Periode {{ $profile['period'] }}</span>
            </div>

            <!-- HERO LOGO DI TENGAH (PRESTIGE HALO PRESENTATION) -->
            <div class="reveal-init relative mb-10 group" data-delay="150">
                <!-- Soft Backlight Halo -->
                <div class="absolute -inset-10 rounded-full bg-gradient-to-b from-emerald-500/25 to-teal-500/10 opacity-70 blur-3xl group-hover:opacity-100 transition-opacity duration-700 animate-aura-breathe"></div>

                <!-- Logo Utama dengan Gerakan Mengambang Alami -->
                <div class="relative flex items-center justify-center animate-float-gentle">
                    <img src="{{ asset('images/himadikom-logo.png') }}" 
                         alt="Logo Resmi HIMADIKOM SV Universitas Pakuan" 
                         class="w-52 h-52 sm:w-64 sm:h-64 md:w-72 md:h-72 object-contain filter drop-shadow-[0_20px_40px_rgba(16,185,129,0.35)] group-hover:drop-shadow-[0_25px_50px_rgba(16,185,129,0.5)] transition-all duration-500 group-hover:scale-105">
                </div>
            </div>

            <!-- Main Title & Tagline -->
            <h1 class="reveal-init text-3xl sm:text-5xl md:text-6xl font-black tracking-tight mb-4" style="font-family: 'Outfit', sans-serif;" data-delay="300">
                <span class="text-white block">{{ $profile['full_name'] }}</span>
                <span class="text-gradient-emerald block mt-2 text-2xl sm:text-4xl md:text-5xl font-extrabold">
                    {{ $profile['faculty'] }}
                </span>
            </h1>

            <p class="reveal-init max-w-2xl text-slate-300 text-base sm:text-lg md:text-xl font-normal leading-relaxed mb-10" data-delay="450">
                "{{ $profile['tagline'] }}"
            </p>

            <!-- Human-Crafted CTA Buttons -->
            <div class="reveal-init flex flex-wrap items-center justify-center gap-4" data-delay="600">
                <a href="#tentang" class="btn-himadikom px-8 py-3.5 rounded-2xl font-bold text-sm sm:text-base flex items-center gap-2">
                    <span>Tentang & Sejarah</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                </a>
                <a href="#mars-himadikom" class="px-8 py-3.5 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 hover:bg-emerald-500/20 transition font-bold text-sm sm:text-base flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                    </svg>
                    <span>Dengarkan Mars</span>
                </a>
                <a href="#jaket-himpunan" class="btn-himadikom-outline px-7 py-3.5 rounded-2xl font-bold text-sm sm:text-base flex items-center gap-2">
                    <span>Jaket & Atribut</span>
                </a>
            </div>

        </div>
    </section>

    <!-- ================= 1. IDENTITAS, SEJARAH & SIFAT HIMPUNAN (RESMI AD/ART) ================= -->
    <section id="tentang" class="py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-4">
                Profil & Identitas Resmi
            </div>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white mb-6" style="font-family: 'Outfit', sans-serif;">
                Himpunan Keprofesian & <span class="text-gradient-emerald">Kekeluargaan</span>
            </h2>
            <p class="text-slate-400 leading-relaxed text-base sm:text-lg">
                Berpijak teguh pada Anggaran Dasar & Anggaran Rumah Tangga (AD/ART), HIMADIKOM mewadahi seluruh mahasiswa Diploma III Komputer untuk bertumbuh dalam keilmuan, kepemimpinan, dan solidaritas.
            </p>
        </div>

        <!-- Bento Grid: Sejarah, Asas, dan Sifat -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch mb-16">
            <!-- Left Card: Kisah & Tanggal Bersejarah -->
            <div class="lg:col-span-7 glass-card p-8 sm:p-10 rounded-3xl flex flex-col justify-between relative overflow-hidden">
                <div class="absolute -top-20 -right-20 w-52 h-52 bg-emerald-500/[0.07] rounded-full blur-3xl pointer-events-none"></div>
                
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-xs font-bold uppercase tracking-widest text-emerald-400">Tonggak Sejarah</span>
                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300 border border-emerald-500/25 font-semibold">SK 07-07-2007</span>
                    </div>
                    
                    <h3 class="text-2xl sm:text-3xl font-bold text-white mb-5" style="font-family: 'Outfit', sans-serif;">
                        Lahir dari Semangat 7 Mahasiswa Perintis
                    </h3>

                    <p class="text-slate-300 text-sm sm:text-base leading-relaxed mb-6">
                        {{ $profile['description'] }}
                    </p>

                    <!-- Milestone Dates Box -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                        <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/[0.06]">
                            <span class="text-[11px] font-bold text-emerald-400 uppercase tracking-wider block mb-1">Tanggal Dibentuk</span>
                            <span class="text-base font-bold text-white block">{{ $profile['founded_date'] }}</span>
                            <span class="text-xs text-slate-400 mt-1 block">SK pembentukan pertama dengan 7 perintis</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/[0.06]">
                            <span class="text-[11px] font-bold text-teal-400 uppercase tracking-wider block mb-1">Tanggal Diresmikan</span>
                            <span class="text-base font-bold text-white block">{{ $profile['inaugurated_date'] }}</span>
                            <span class="text-xs text-slate-400 mt-1 block">Diresmikan penuh di lingkungan SV Unpak</span>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-white/[0.03] border-l-4 border-emerald-400 border-y border-r border-white/[0.06]">
                        <p class="text-slate-300 text-sm leading-relaxed italic">
                            "{{ $profile['history'] }}"
                        </p>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-white/[0.08] flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-2 text-xs text-slate-400">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                        <span>Menaungi: D3 Manajemen Informatika & D3 Teknik Komputer</span>
                    </div>
                    <span class="text-xs text-emerald-400 font-semibold bg-emerald-500/10 px-3 py-1 rounded-full border border-emerald-500/20">
                        KBM HIMADIKOM
                    </span>
                </div>
            </div>

            <!-- Right Card: Sifat, Asas & Core Values -->
            <div class="lg:col-span-5 glass-card p-8 rounded-3xl flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-teal-400 block mb-2">Asas & Landasan Hukum</span>
                    <h3 class="text-2xl font-bold text-white mb-5" style="font-family: 'Outfit', sans-serif;">
                        Pancasila & Tri Dharma
                    </h3>

                    <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 mb-6">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-emerald-300 mb-1">Sifat Organisasi (Pasal 6 AD)</h4>
                        <p class="text-sm font-semibold text-white">
                            Organisasi kemahasiswaan yang bersifat <span class="text-emerald-400 underline">HIMPUNAN KEPROFESIAN</span> dengan menjunjung tinggi <span class="text-emerald-400 underline">nilai-nilai kekeluargaan</span>.
                        </p>
                    </div>

                    <span class="text-xs font-bold uppercase tracking-widest text-slate-400 block mb-3">Nilai Utama (Core Values)</span>
                    <div class="space-y-3">
                        @foreach($profile['core_values'] as $val)
                            <div class="p-3.5 rounded-2xl bg-white/[0.03] border border-white/[0.06] hover:border-emerald-500/30 hover:bg-white/[0.05] transition">
                                <h4 class="text-xs font-bold text-white flex items-center gap-2 mb-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    <span>{{ $val['title'] }}</span>
                                </h4>
                                <p class="text-[11px] text-slate-400 leading-relaxed pl-3.5">
                                    {{ $val['desc'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-white/[0.08] text-center">
                    <span class="text-xs text-slate-400">Keseimbangan utuh antara IPTEK dan IMTAQ</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 2. MARS HIMADIKOM DENGAN PEMUTAR MUSIK INTERAKTIF (BARU) ================= -->
    <section id="mars-himadikom" class="py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative border-t border-white/[0.07]">
        
        <!-- Ambient Glow -->
        <div class="absolute -top-12 left-1/3 w-96 h-96 bg-emerald-500/[0.07] rounded-full blur-3xl pointer-events-none"></div>

        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-4">
                Lagu Kebangsaan Himpunan
            </div>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white mb-4" style="font-family: 'Outfit', sans-serif;">
                Mars <span class="text-gradient-emerald">HIMADIKOM</span>
            </h2>
            <p class="text-slate-400 leading-relaxed text-base sm:text-lg">
                Ciptaan: <span class="text-emerald-400 font-semibold">Reksa Dema Putra</span>. Menggelorakan semangat pantang menyerah dan tekad menjadi insan pemenang bagi seluruh mahasiswa Diploma Komputer.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            <!-- Left: Interactive Audio Player Card -->
            <div class="lg:col-span-6">
                <div class="glass-card p-8 rounded-3xl border border-emerald-500/30 shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 via-teal-400 to-emerald-500"></div>

                    <!-- Audio Element (Mars HIMADIKOM) -->
                    <audio id="marsAudio" preload="metadata">
                        <source src="{{ asset('audio/mars.mp3') }}" type="audio/mpeg">
                        <source src="{{ asset('audio/mars-himadikom.wav') }}" type="audio/wav">
                    </audio>

                    <!-- Player Header & Vinyl Graphic -->
                    <div class="flex items-center gap-6 mb-8">
                        <!-- Vinyl Disc with Spinning Class when playing -->
                        <div id="marsVinylDisc" class="vinyl-disc relative w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-[#0B101D] border-4 border-slate-800 shadow-2xl flex items-center justify-center flex-shrink-0">
                            <!-- Grooves -->
                            <div class="absolute inset-2 rounded-full border border-white/5"></div>
                            <div class="absolute inset-4 rounded-full border border-white/5"></div>
                            <div class="absolute inset-6 rounded-full border border-white/10"></div>
                            <!-- Center Label with HIMADIKOM Logo -->
                            <div class="w-10 h-10 rounded-full bg-emerald-500/20 border border-emerald-400/40 flex items-center justify-center overflow-hidden p-1">
                                <img src="{{ asset('images/himadikom-logo.png') }}" alt="Logo HIMADIKOM" class="w-full h-full object-contain">
                            </div>
                        </div>

                        <!-- Track Info & Live Equalizer -->
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-400 bg-emerald-500/10 px-2.5 py-0.5 rounded-full border border-emerald-500/20">
                                    Lagu Resmi
                                </span>
                                <!-- Animated Equalizer Waveform -->
                                <div id="marsEqualizer" class="flex items-end gap-1 h-5 pl-2">
                                    <div class="equalizer-bar"></div>
                                    <div class="equalizer-bar"></div>
                                    <div class="equalizer-bar"></div>
                                    <div class="equalizer-bar"></div>
                                    <div class="equalizer-bar"></div>
                                    <div class="equalizer-bar"></div>
                                    <div class="equalizer-bar"></div>
                                    <div class="equalizer-bar"></div>
                                </div>
                            </div>

                            <h3 class="text-xl font-bold text-white" style="font-family: 'Outfit', sans-serif;">
                                Mars HIMADIKOM
                            </h3>
                            <p class="text-xs text-slate-400 mb-1">Cipt : Reksa Dema Putra</p>
                            <p class="text-[11px] text-emerald-400/90 font-medium">Harmoni & Instrumen Mars Kemahasiswaan</p>
                        </div>
                    </div>

                    <!-- Audio Controls & Progress Bar -->
                    <div class="space-y-4">
                        <!-- Progress Bar Interactive Scrub -->
                        <div>
                            <div id="marsProgressBar" class="w-full h-2 rounded-full bg-white/10 cursor-pointer relative overflow-hidden hover:h-2.5 transition-all">
                                <div id="marsProgressFill" class="h-full bg-gradient-to-r from-emerald-500 to-teal-400 rounded-full w-0 transition-all duration-150"></div>
                            </div>
                            <div class="flex items-center justify-between text-xs font-semibold text-slate-400 mt-2">
                                <span id="marsCurrentTime">0:00</span>
                                <span id="marsDuration">--:--</span>
                            </div>
                        </div>

                        <!-- Play / Pause Button & Volume Bar -->
                        <div class="flex items-center justify-between pt-2">
                            <button type="button" id="marsPlayBtn" class="btn-himadikom px-6 py-3 rounded-2xl font-bold text-sm flex items-center gap-2.5 transition-all duration-300" aria-label="Putar Mars HIMADIKOM">
                                <!-- Play Icon -->
                                <svg id="marsPlayIcon" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                                <!-- Pause Icon (hidden initially) -->
                                <svg id="marsPauseIcon" class="w-5 h-5 hidden" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
                                </svg>
                                <span>Putar Mars</span>
                            </button>

                            <!-- Volume Slider & Naskah Button -->
                            <div class="flex items-center gap-3">
                                <div class="flex items-center gap-2 bg-white/[0.04] px-3 py-2 rounded-xl border border-white/10">
                                    <svg class="w-4 h-4 text-slate-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>
                                    </svg>
                                    <input type="range" id="marsVolumeSlider" min="0" max="1" step="0.05" value="0.8" class="w-16 h-1.5 accent-emerald-400 cursor-pointer" aria-label="Volume Mars">
                                </div>

                                <!-- Lihat Naskah Asli Lightbox Button -->
                                <button type="button" 
                                        data-lightbox-src="{{ asset('images/naskah-mars-himadikom.jpg') }}" 
                                        data-lightbox-caption="Naskah Asli Mars HIMADIKOM - Ciptaan Reksa Dema Putra"
                                        class="p-2.5 rounded-xl bg-white/[0.04] border border-white/10 text-slate-300 hover:text-emerald-400 hover:border-emerald-500/40 transition" 
                                        title="Lihat Naskah Asli">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Beautiful Lirik Display -->
            <div class="lg:col-span-6">
                <div class="glass-card p-8 sm:p-10 rounded-3xl border border-white/[0.08] relative overflow-hidden">
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-white/[0.08]">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-emerald-400 block">Lirik Resmi</span>
                            <h4 class="text-xl font-bold text-white mt-0.5">Teks Mars HIMADIKOM</h4>
                        </div>
                        <span class="text-xs text-slate-400 bg-white/[0.04] px-3 py-1 rounded-full border border-white/10">
                            Cipt : Reksa Dema Putra
                        </span>
                    </div>

                    <!-- Stanza 1 -->
                    <div class="space-y-1.5 mb-6 text-slate-200 text-sm sm:text-base leading-relaxed font-medium">
                        <p class="text-white font-bold tracking-wide">Kami ini mahasiswa DIPLOMA</p>
                        <p class="text-emerald-400 font-semibold">Yang pantang menyerah</p>
                        <p>Siap tuk menghadapi rintangan</p>
                        <p>Yang kan slalu menghadang</p>
                    </div>

                    <!-- Stanza 2 -->
                    <div class="space-y-1.5 mb-6 text-slate-200 text-sm sm:text-base leading-relaxed font-medium">
                        <p>Jadikan hidup ini senang</p>
                        <p class="text-teal-400 font-semibold">Dan tetap slalu jadi pemenang</p>
                        <p>Lakukan yang terbaik tuk</p>
                        <p class="text-xl font-black text-white tracking-wider my-1" style="font-family: 'Outfit', sans-serif;">
                            HIMA<span class="text-emerald-400">DIKOM</span>
                        </p>
                    </div>

                    <!-- Refrain End -->
                    <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-center">
                        <p class="text-emerald-300 font-bold text-sm sm:text-base">"Pasti kita kan slalu dikenang"</p>
                        <p class="text-emerald-400 font-extrabold text-sm sm:text-base mt-0.5">"Pasti kita kan slalu dikenang"</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- ================= 3. FILOSOFI BENTUK LAMBANG HIMADIKOM (PASAL 2 ART) ================= -->
    <section id="filosofi-lambang" class="py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative border-t border-white/[0.07]">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-4">
                Filosofi Lambang Resmi (Pasal 2 ART)
            </div>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white mb-6" style="font-family: 'Outfit', sans-serif;">
                Makna Bentuk & <span class="text-gradient-emerald">Elemen Simbolik</span>
            </h2>
            <p class="text-slate-400 leading-relaxed text-base sm:text-lg">
                "Lambang HIMADIKOM adalah sinyal dalam lingkaran segilima yang bergaris hitam dengan latar belakang biru dan hijau vertikal."
            </p>
        </div>

        <!-- 6 Elemen Bentuk Lambang -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
            @foreach($profile['logo_elements'] as $index => $elem)
                <div class="glass-card p-6 sm:p-7 rounded-3xl relative overflow-hidden group border border-white/[0.08] hover:border-emerald-500/40">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-8 h-8 rounded-xl bg-emerald-500/15 text-emerald-400 font-bold text-xs flex items-center justify-center border border-emerald-500/25">
                            0{{ $index + 1 }}
                        </span>
                        <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-white/[0.04] text-emerald-300 border border-white/10">
                            {{ $elem['badge'] }}
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-white group-hover:text-emerald-400 transition-colors mb-2" style="font-family: 'Outfit', sans-serif;">
                        {{ $elem['title'] }}
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        {{ $elem['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ================= 4. HARMONI 6 WARNA RESMI LAMBANG (PASAL 2 AYAT 2 ART) ================= -->
    <section id="warna-lambang" class="py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative border-t border-white/[0.07]">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-4">
                Warna Lambang Resmi (Pasal 2 Ayat 2 ART)
            </div>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white mb-6" style="font-family: 'Outfit', sans-serif;">
                Filosofi 6 Warna <span class="text-gradient-emerald">HIMADIKOM</span>
            </h2>
            <p class="text-slate-400 leading-relaxed text-base sm:text-lg">
                Setiap goresan warna yang tertuang dalam lambang membawa pesan moral luhur yang menjadi cerminan watak mahasiswa Diploma Komputer.
            </p>
        </div>

        <!-- 6 Warna Lambang Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-5 mb-12">
            @foreach($profile['logo_colors'] as $color)
                <div class="glass-card p-5 rounded-3xl text-center group border border-white/[0.08] hover:border-emerald-500/40">
                    <!-- Color Swatch Circle -->
                    <div class="w-14 h-14 rounded-2xl mx-auto mb-4 border-2 border-white/15 shadow-xl flex items-center justify-center transition-transform group-hover:scale-110 duration-300"
                         style="background-color: {{ $color['hex'] }};">
                        <span class="w-3 h-3 rounded-full bg-white/30"></span>
                    </div>

                    <span class="text-xs font-bold uppercase tracking-wider text-white block mb-1">
                        {{ $color['name'] }}
                    </span>
                    
                    <span class="inline-block text-[11px] font-extrabold text-emerald-400 px-2.5 py-0.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 mb-2">
                        {{ $color['meaning'] }}
                    </span>

                    <p class="text-[11px] text-slate-400 leading-snug">
                        {{ $color['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ================= 5. JAKET HIMPUNAN DENGAN FOTO ASLI (BARU) ================= -->
    <section id="jaket-himpunan" class="py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative border-t border-white/[0.07]">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-4">
                Atribut Kebanggaan (Pasal 3 & 4 ART)
            </div>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white mb-6" style="font-family: 'Outfit', sans-serif;">
                Jaket Himpunan & <span class="text-gradient-emerald">Tradisi Tanggal 7</span>
            </h2>
            <p class="text-slate-400 leading-relaxed text-base sm:text-lg">
                Foto resmi jaket dua lapisan kebanggaan mahasiswa Diploma Komputer SV UNPAK serta tradisi sakral mengenakan jaket setiap tanggal 7.
            </p>
        </div>

        <!-- 2 Lapisan Jaket Showcase dengan Foto Asli -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-12">
            
            <!-- Lapisan 1: Kemeja Lapangan Hijau -->
            <div class="lg:col-span-6 glass-card p-7 sm:p-8 rounded-3xl border border-emerald-500/30 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-500/15 text-emerald-300 border border-emerald-500/25">
                            Lapisan Pertama (Formal & Dalam Kampus)
                        </span>
                        <span class="text-xs font-mono text-emerald-400 font-semibold bg-white/[0.04] px-2.5 py-1 rounded-lg border border-white/10">
                            #2ecc71
                        </span>
                    </div>

                    <h3 class="text-2xl font-bold text-white mb-2" style="font-family: 'Outfit', sans-serif;">
                        Model Kemeja Lapangan Hijau
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed mb-6">
                        Berwarna hijau (#2ecc71) dengan lambang HIMADIKOM di lengan kanan atas dan lambang Universitas Pakuan di lengan kiri atas. Digunakan untuk kegiatan di dalam kampus dan acara-acara formal organisasi.
                    </p>

                    <!-- Foto Asli Jaket Hijau (Clickable Lightbox) -->
                    <div class="relative rounded-2xl overflow-hidden border border-white/10 bg-black/40 cursor-pointer group/img"
                         data-lightbox-src="{{ asset('images/jaket-hijau-lapisan1.jpg') }}"
                         data-lightbox-caption="Jaket HIMADIKOM Lapisan 1: Model Kemeja Lapangan Hijau (#2ecc71) - Tampak Depan & Belakang">
                        <img src="{{ asset('images/jaket-hijau-lapisan1.jpg') }}" alt="Jaket Hijau Lapisan 1 HIMADIKOM" class="w-full h-64 sm:h-72 object-contain group-hover/img:scale-105 transition duration-500 p-2">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover/img:opacity-100 transition-opacity flex items-end p-4">
                            <span class="text-xs text-emerald-300 font-semibold flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                Klik untuk memperbesar foto
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-white/[0.08] flex items-center justify-between text-xs text-slate-400">
                    <span>Model: Kemeja Lapangan Formal</span>
                    <span class="text-emerald-400 font-semibold">Tampak Depan & Belakang</span>
                </div>
            </div>

            <!-- Lapisan 2: Raincoat Parasut Biru Dongker -->
            <div class="lg:col-span-6 glass-card p-7 sm:p-8 rounded-3xl border border-white/15 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-blue-500/15 text-blue-300 border border-blue-500/25">
                            Lapisan Kedua (Luar Kampus & Lapangan)
                        </span>
                        <span class="text-xs font-mono text-blue-400 font-semibold bg-white/[0.04] px-2.5 py-1 rounded-lg border border-white/10">
                            #020f24
                        </span>
                    </div>

                    <h3 class="text-2xl font-bold text-white mb-2" style="font-family: 'Outfit', sans-serif;">
                        Model Raincoat Parasut Biru
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed mb-6">
                        Berwarna biru dongker (#020f24) dari bahan parasut tahan cuaca dengan bordir nama HIMADIKOM di bagian punggung belakang. Digunakan khusus untuk kegiatan di luar kampus.
                    </p>

                    <!-- Foto Asli Jaket Biru (2 Foto Depan & Belakang) -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="relative rounded-2xl overflow-hidden border border-white/10 bg-black/40 cursor-pointer group/img"
                             data-lightbox-src="{{ asset('images/jaket-biru-depan.jpg') }}"
                             data-lightbox-caption="Jaket HIMADIKOM Lapisan 2: Raincoat Parasut Biru (#020f24) - Tampak Depan">
                            <img src="{{ asset('images/jaket-biru-depan.jpg') }}" alt="Jaket Biru Depan" class="w-full h-64 sm:h-72 object-contain group-hover/img:scale-105 transition duration-500 p-2">
                            <div class="absolute bottom-2 left-2 right-2 text-center bg-black/70 py-1 rounded-lg text-[11px] text-slate-300">
                                Tampak Depan
                            </div>
                        </div>
                        <div class="relative rounded-2xl overflow-hidden border border-white/10 bg-black/40 cursor-pointer group/img"
                             data-lightbox-src="{{ asset('images/jaket-biru-belakang.jpg') }}"
                             data-lightbox-caption="Jaket HIMADIKOM Lapisan 2: Raincoat Parasut Biru - Tampak Belakang dengan Bordir HIMADIKOM">
                            <img src="{{ asset('images/jaket-biru-belakang.jpg') }}" alt="Jaket Biru Belakang" class="w-full h-64 sm:h-72 object-contain group-hover/img:scale-105 transition duration-500 p-2">
                            <div class="absolute bottom-2 left-2 right-2 text-center bg-black/70 py-1 rounded-lg text-[11px] text-emerald-400 font-semibold">
                                Bordir Belakang
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-white/[0.08] flex items-center justify-between text-xs text-slate-400">
                    <span>Bahan: Parasut Tahan Cuaca</span>
                    <span class="text-blue-400 font-semibold">Tampak Depan & Belakang</span>
                </div>
            </div>

        </div>

        <!-- Tradisi Tanggal 7 & Bendera Himpunan Banner -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            
            <!-- Tradisi Tanggal 7 Card -->
            <div class="lg:col-span-8 glass-card p-8 rounded-3xl border border-emerald-500/30 bg-gradient-to-r from-emerald-500/[0.08] via-teal-500/[0.04] to-transparent flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-emerald-400 block mb-2">Pasal 4 Ayat 3 ART</span>
                    <h3 class="text-2xl sm:text-3xl font-bold text-white mb-3" style="font-family: 'Outfit', sans-serif;">
                        Tradisi Sakral: Jaket Himpunan Digunakan Setiap Tanggal 7
                    </h3>
                    <p class="text-slate-300 text-sm leading-relaxed mb-4">
                        Untuk menghormati dan mengenang hari pembentukan HIMADIKOM pada 7 Juli 2007 (07-07-2007) oleh 7 pendiri pertama, seluruh anggota HIMADIKOM diwajibkan mengenakan jaket himpunan setiap tanggal 7 setiap bulannya di kampus SV UNPAK.
                    </p>
                </div>
                <div class="flex items-center gap-4 pt-4 border-t border-white/[0.08]">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-sm">
                        07
                    </div>
                    <span class="text-xs text-slate-300 font-semibold">
                        Simbol persaudaraan dan loyalitas kebanggaan almamater Diploma Komputer.
                    </span>
                </div>
            </div>

            <!-- Bendera & Bet Card -->
            <div class="lg:col-span-4 glass-card p-8 rounded-3xl border border-white/[0.08] flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-teal-400 block mb-2">Pasal 5 ART</span>
                    <h4 class="text-lg font-bold text-white mb-3" style="font-family: 'Outfit', sans-serif;">
                        Bendera & Bet Himpunan
                    </h4>
                    <!-- Foto Bendera Resmi -->
                    <div class="rounded-2xl overflow-hidden border border-white/10 mb-4 bg-black/30 cursor-pointer group/flag"
                         data-lightbox-src="{{ asset('images/bendera-himadikom.jpg') }}"
                         data-lightbox-caption="Bendera Resmi HIMADIKOM: Berlatar Hijau 120 x 90 cm dengan Lambang di Tengah">
                        <img src="{{ asset('images/bendera-himadikom.jpg') }}" alt="Bendera HIMADIKOM" class="w-full h-32 object-contain group-hover/flag:scale-105 transition duration-300">
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Bendera berlatar hijau (120 x 90 cm) model 2 muka dengan lambang di tengahnya. Bet lambang (6 x 6 cm) dipasang pada lengan kiri jas almamater.
                    </p>
                </div>
                <div class="pt-3 border-t border-white/[0.08] text-right">
                    <span class="text-[11px] text-emerald-400 font-bold">Ukuran 120 x 90 cm</span>
                </div>
            </div>

        </div>
    </section>

    <!-- ================= 6. KADERISASI & PENGABDIAN MASYARAKAT (PASAL 22 ART) ================= -->
    <section id="kegiatan-pokok" class="py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative border-t border-white/[0.07]">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-4">
                Kegiatan Wajib Himpunan (Pasal 22 ART)
            </div>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white mb-6" style="font-family: 'Outfit', sans-serif;">
                Pengkaderisasian & <span class="text-gradient-emerald">Aksi Pengabdian</span>
            </h2>
            <p class="text-slate-400 leading-relaxed text-base sm:text-lg">
                Jalur pembinaan terstruktur bagi kader mahasiswa untuk menjadi insan akademis yang berdedikasi, kritis, dan berintegritas tinggi.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
            @foreach($profile['cadre_activities'] as $index => $act)
                <div class="glass-card p-8 rounded-3xl flex flex-col justify-between border border-white/[0.08] hover:border-emerald-500/40">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-500/15 text-emerald-400 border border-emerald-500/25">
                                Program Wajib #0{{ $index + 1 }}
                            </span>
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-1" style="font-family: 'Outfit', sans-serif;">
                            {{ $act['name'] }}
                        </h3>
                        <p class="text-xs font-semibold text-emerald-300 mb-4">
                            {{ $act['full'] }}
                        </p>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                            {{ $act['desc'] }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-white/[0.08]">
                        <span class="text-[11px] text-slate-400">Pembinaan Anggota Muda & Pengurus</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ================= 7. EXPLORE NAVIGATION CARDS (PINTU MASUK PORTAL) ================= -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative border-t border-white/[0.07]">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Eksplorasi Portal</span>
            <h3 class="text-2xl sm:text-3xl font-bold text-white mt-1" style="font-family: 'Outfit', sans-serif;">
                Jelajahi Ruang Lingkup HIMADIKOM
            </h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card 1: Profil & Filosofi -->
            <a href="{{ route('profile') }}" class="glass-card p-6 rounded-3xl block group border border-white/[0.08] hover:border-emerald-500/40">
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center mb-5 group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <h4 class="text-lg font-bold text-white group-hover:text-emerald-400 transition-colors mb-2" style="font-family: 'Outfit', sans-serif;">
                    Visi, Misi & BPH
                </h4>
                <p class="text-xs text-slate-400 leading-relaxed mb-4">
                    Pelajari arah gerak visi misi strategis serta jajaran pengurus Badan Pengurus Harian (BPH).
                </p>
                <span class="text-xs font-bold text-emerald-400 flex items-center gap-1">
                    <span>Lihat Struktur BPH</span>
                    <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
            </a>

            <!-- Card 2: Divisi -->
            <a href="{{ route('divisions') }}" class="glass-card p-6 rounded-3xl block group border border-white/[0.08] hover:border-teal-500/40">
                <div class="w-12 h-12 rounded-2xl bg-teal-500/10 text-teal-400 flex items-center justify-center mb-5 group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <h4 class="text-lg font-bold text-white group-hover:text-teal-400 transition-colors mb-2" style="font-family: 'Outfit', sans-serif;">
                    6 Divisi Himpunan
                </h4>
                <p class="text-xs text-slate-400 leading-relaxed mb-4">
                    Kenali Litbang, Kominfo, Humas, Mikat, KWU, dan PSDA beserta rincian tupoksinya.
                </p>
                <span class="text-xs font-bold text-teal-400 flex items-center gap-1">
                    <span>Buka Halaman Divisi</span>
                    <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
            </a>

            <!-- Card 3: Proker -->
            <a href="{{ route('programs') }}" class="glass-card p-6 rounded-3xl block group border border-white/[0.08] hover:border-emerald-500/40">
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center mb-5 group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                </div>
                <h4 class="text-lg font-bold text-white group-hover:text-emerald-400 transition-colors mb-2" style="font-family: 'Outfit', sans-serif;">
                    Program Kerja
                </h4>
                <p class="text-xs text-slate-400 leading-relaxed mb-4">
                    Jelajahi agenda IT Fest, Bootcamp Koding, Kunjungan Industri, dan turnamen E-Sport.
                </p>
                <span class="text-xs font-bold text-emerald-400 flex items-center gap-1">
                    <span>Lihat Agenda Proker</span>
                    <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
            </a>

            <!-- Card 4: Kotak Aspirasi -->
            <a href="{{ route('aspirations') }}" class="glass-card p-6 rounded-3xl block group border border-white/[0.08] hover:border-cyan-500/40">
                <div class="w-12 h-12 rounded-2xl bg-cyan-500/10 text-cyan-400 flex items-center justify-center mb-5 group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <h4 class="text-lg font-bold text-white group-hover:text-cyan-400 transition-colors mb-2" style="font-family: 'Outfit', sans-serif;">
                    Kotak Aspirasi
                </h4>
                <p class="text-xs text-slate-400 leading-relaxed mb-4">
                    Suarakan ide, masukan fasilitas lab komputer, dan dukung aspirasi rekan mahasiswa.
                </p>
                <span class="text-xs font-bold text-cyan-400 flex items-center gap-1">
                    <span>Sampaikan Aspirasi</span>
                    <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
            </a>
        </div>
    </section>
@endsection
