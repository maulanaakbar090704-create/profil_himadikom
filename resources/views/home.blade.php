@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <!-- ================= HERO SECTION (LOGO DI TENGAH DENGAN PRESENTASI PRESTISIUS) ================= -->
    <section class="relative min-h-[82vh] flex items-center justify-center overflow-hidden px-4 sm:px-6 lg:px-8 py-16">
        
        <!-- Ambient Spotlight Behind Hero -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none" aria-hidden="true">
            <div class="w-[650px] h-[650px] rounded-full bg-blue-500/[0.05] blur-[140px] animate-aura-breathe"></div>
        </div>

        <div class="max-w-5xl mx-auto w-full relative z-10 flex flex-col items-center text-center">
            
            <!-- Period Pill Badge -->
            <div class="reveal-init inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white border border-slate-200 text-black text-xs sm:text-sm font-bold mb-8 backdrop-blur-md shadow-sm">
                <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse-soft"></span>
                <span>Periode {{ $profile['period'] }}</span>
            </div>

            <!-- HERO LOGO DI TENGAH (PRESTIGE HALO PRESENTATION) -->
            <div class="reveal-init relative mb-10 group" data-delay="150">
                <!-- Soft Backlight Halo -->
                <div class="absolute -inset-10 rounded-full bg-gradient-to-b from-blue-500/20 to-emerald-500/15 opacity-70 blur-3xl group-hover:opacity-100 transition-opacity duration-700 animate-aura-breathe"></div>

                <!-- Logo Utama dengan Gerakan Mengambang Alami -->
                <div class="relative flex items-center justify-center animate-float-gentle">
                    <img src="{{ asset('images/himadikom-logo.png') }}" 
                         alt="Logo Resmi HIMADIKOM SV Universitas Pakuan" 
                         class="w-52 h-52 sm:w-64 sm:h-64 md:w-72 md:h-72 object-contain filter drop-shadow-[0_20px_40px_rgba(37,99,235,0.25)] group-hover:drop-shadow-[0_25px_50px_rgba(37,99,235,0.4)] transition-all duration-500 group-hover:scale-105">
                </div>
            </div>

            <!-- Main Title & Tagline -->
            <h1 class="reveal-init text-3xl sm:text-5xl md:text-6xl font-black tracking-tight mb-4" style="font-family: 'Outfit', sans-serif;" data-delay="300">
                <span class="text-slate-900 block">{{ $profile['full_name'] }}</span>
                <span class="text-gradient-brand block mt-2 text-2xl sm:text-4xl md:text-5xl font-extrabold">
                    {{ $profile['faculty'] }}
                </span>
            </h1>

            <p class="reveal-init max-w-2xl text-black text-base sm:text-lg md:text-xl font-semibold leading-relaxed mb-10" data-delay="450">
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
                <a href="#mars-himadikom" class="px-8 py-3.5 rounded-2xl bg-white hover:bg-slate-50 text-black transition font-bold text-sm sm:text-base flex items-center gap-2 border border-slate-200 shadow-sm">
                    <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                    </svg>
                    <span>Dengarkan Mars</span>
                </a>
                <a href="#jaket-himpunan" class="px-7 py-3.5 rounded-2xl bg-white hover:bg-slate-50 text-black font-bold text-sm sm:text-base flex items-center gap-2 border border-slate-200 shadow-sm transition">
                    <span>Jaket & Atribut</span>
                </a>
            </div>

        </div>
    </section>

    <!-- ================= 1. IDENTITAS, SEJARAH & SIFAT HIMPUNAN (RESMI AD/ART) ================= -->
    <section id="tentang" class="py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-black text-xs font-bold uppercase tracking-wider mb-4 shadow-sm">
                Profil & Identitas Resmi
            </div>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-slate-900 mb-6" style="font-family: 'Outfit', sans-serif;">
                Himpunan Keprofesian & <span class="text-gradient-brand">Kekeluargaan</span>
            </h2>
            <p class="text-black font-medium leading-relaxed text-base sm:text-lg">
                Berpijak teguh pada Anggaran Dasar & Anggaran Rumah Tangga (AD/ART), HIMADIKOM mewadahi seluruh mahasiswa Diploma III Komputer untuk bertumbuh dalam keilmuan, kepemimpinan, dan solidaritas.
            </p>
        </div>

        <!-- Bento Grid: Sejarah, Asas, dan Sifat -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch mb-16">
            <!-- Left Card: Kisah & Tanggal Bersejarah (No Inner Boxes) -->
            <div class="lg:col-span-7 glass-card p-8 sm:p-10 rounded-3xl flex flex-col justify-between relative overflow-hidden">
                <div class="absolute -top-20 -right-20 w-52 h-52 bg-white/[0.08] rounded-full blur-3xl pointer-events-none"></div>
                
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-xs font-bold uppercase tracking-widest text-emerald-200">Tonggak Sejarah</span>
                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-white/20 text-white font-semibold">SK 07-07-2007</span>
                    </div>
                    
                    <h3 class="text-2xl sm:text-3xl font-bold text-white mb-5" style="font-family: 'Outfit', sans-serif;">
                        Lahir dari Semangat 7 Mahasiswa Perintis
                    </h3>

                    <p class="text-white/90 text-sm sm:text-base leading-relaxed mb-6">
                        {{ $profile['description'] }}
                    </p>

                    <!-- Milestone Dates: Clean Borderless Stat Row (No Inner Box, No Side Border Line) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6 pt-4 border-t border-white/20">
                        <div class="bg-white/10 p-4 rounded-2xl">
                            <span class="text-[11px] font-bold text-emerald-200 uppercase tracking-wider block">Tanggal Dibentuk</span>
                            <span class="text-base font-bold text-white block mt-0.5">{{ $profile['founded_date'] }}</span>
                            <span class="text-xs text-white/80 mt-0.5 block">SK pembentukan pertama dengan 7 perintis</span>
                        </div>
                        <div class="bg-white/10 p-4 rounded-2xl">
                            <span class="text-[11px] font-bold text-emerald-200 uppercase tracking-wider block">Tanggal Diresmikan</span>
                            <span class="text-base font-bold text-white block mt-0.5">{{ $profile['inaugurated_date'] }}</span>
                            <span class="text-xs text-white/80 mt-0.5 block">Diresmikan penuh di lingkungan SV Unpak</span>
                        </div>
                    </div>

                    <!-- History Quote: Clean Container (No Side Border Line) -->
                    <div class="bg-white/10 p-4 rounded-2xl my-4">
                        <p class="text-white text-sm leading-relaxed italic">
                            "{{ $profile['history'] }}"
                        </p>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-white/20 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-2 text-xs text-white/90">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-300"></span>
                        <span>Menaungi: D3 Manajemen Informatika & D3 Teknik Komputer</span>
                    </div>
                    <span class="text-xs text-white font-semibold bg-white/20 px-3 py-1 rounded-full">
                        KBM HIMADIKOM
                    </span>
                </div>
            </div>

            <!-- Right Card: Sifat, Asas & Core Values (No Inner Boxes) -->
            <div class="lg:col-span-5 glass-card p-8 rounded-3xl flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-emerald-200 block mb-2">Asas & Landasan Hukum</span>
                    <h3 class="text-2xl font-bold text-white mb-5" style="font-family: 'Outfit', sans-serif;">
                        Pancasila & Tri Dharma
                    </h3>

                    <!-- Sifat Organisasi: Clean Highlight Banner (No Inner Box) -->
                    <div class="mb-6 pb-5 border-b border-white/20">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-emerald-200 mb-1.5">Sifat Organisasi (Pasal 6 AD)</h4>
                        <p class="text-sm font-medium text-white leading-relaxed">
                            Organisasi kemahasiswaan yang bersifat <span class="font-bold underline decoration-white">HIMPUNAN KEPROFESIAN</span> dengan menjunjung tinggi <span class="font-semibold text-emerald-100">nilai-nilai kekeluargaan</span>.
                        </p>
                    </div>

                    <!-- Core Values: Clean High-Contrast List (No Inner Boxes) -->
                    <span class="text-xs font-bold uppercase tracking-widest text-emerald-200 block mb-3">Nilai Utama (Core Values)</span>
                    <div class="divide-y divide-white/15">
                        @foreach($profile['core_values'] as $val)
                            <div class="py-3 first:pt-0 last:pb-0">
                                <h4 class="text-xs font-bold text-white flex items-center gap-2 mb-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                                    <span>{{ $val['title'] }}</span>
                                </h4>
                                <p class="text-xs text-white/90 leading-relaxed pl-3.5">
                                    {{ $val['desc'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-white/20 text-center">
                    <span class="text-xs text-white/80">Keseimbangan utuh antara IPTEK dan IMTAQ</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 2. MARS HIMADIKOM DENGAN PEMUTAR MUSIK INTERAKTIF (BARU) ================= -->
    <section id="mars-himadikom" class="py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative border-t border-slate-200">
        
        <!-- Ambient Glow -->
        <div class="absolute -top-12 left-1/3 w-96 h-96 bg-blue-500/[0.04] rounded-full blur-3xl pointer-events-none"></div>

        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-black text-xs font-bold uppercase tracking-wider mb-4 shadow-sm">
                Lagu Kebangsaan Himpunan
            </div>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-slate-900 mb-4" style="font-family: 'Outfit', sans-serif;">
                Mars <span class="text-gradient-brand">HIMADIKOM</span>
            </h2>
            <p class="text-black font-medium leading-relaxed text-base sm:text-lg">
                Ciptaan: <span class="text-blue-700 font-bold">Reksa Dema Putra</span>. Menggelorakan semangat pantang menyerah dan tekad menjadi insan pemenang bagi seluruh mahasiswa Diploma Komputer.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            <!-- Left: Interactive Audio Player Card -->
            <div class="lg:col-span-6">
                <div class="glass-card p-8 rounded-3xl shadow-xl relative overflow-hidden">

                    <!-- Audio Element (Mars HIMADIKOM) -->
                    <audio id="marsAudio" preload="metadata">
                        <source src="{{ asset('audio/mars.mp3') }}" type="audio/mpeg">
                        <source src="{{ asset('audio/mars-himadikom.wav') }}" type="audio/wav">
                    </audio>

                    <!-- Player Header & Vinyl Graphic -->
                    <div class="flex items-center gap-6 mb-8">
                        <!-- Vinyl Disc with Spinning Class when playing -->
                        <div id="marsVinylDisc" class="vinyl-disc relative w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-[#080E1C] border-4 border-slate-800 shadow-2xl flex items-center justify-center flex-shrink-0">
                            <!-- Grooves -->
                            <div class="absolute inset-2 rounded-full border border-white/5"></div>
                            <div class="absolute inset-4 rounded-full border border-white/5"></div>
                            <div class="absolute inset-6 rounded-full border border-white/10"></div>
                            <!-- Center Label with HIMADIKOM Logo -->
                            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center overflow-hidden p-1">
                                <img src="{{ asset('images/himadikom-logo.png') }}" alt="Logo HIMADIKOM" class="w-full h-full object-contain">
                            </div>
                        </div>

                        <!-- Track Info & Live Equalizer -->
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-white bg-white/20 px-2.5 py-0.5 rounded-full">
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
                            <p class="text-xs text-white/80 mb-1">Cipt : Reksa Dema Putra</p>
                            <p class="text-[11px] text-emerald-100 font-medium">Harmoni & Instrumen Mars Kemahasiswaan</p>
                        </div>
                    </div>

                    <!-- Audio Controls & Progress Bar -->
                    <div class="space-y-4">
                        <!-- Progress Bar Interactive Scrub -->
                        <div>
                            <div id="marsProgressBar" class="w-full h-2 rounded-full bg-white/25 cursor-pointer relative overflow-hidden hover:h-2.5 transition-all">
                                <div id="marsProgressFill" class="h-full bg-white rounded-full w-0 transition-all duration-150"></div>
                            </div>
                            <div class="flex items-center justify-between text-xs font-semibold text-white mt-2">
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
                                <div class="flex items-center gap-2 bg-white/20 px-3 py-2 rounded-xl text-white">
                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>
                                    </svg>
                                    <input type="range" id="marsVolumeSlider" min="0" max="1" step="0.05" value="0.8" class="w-16 h-1.5 accent-white cursor-pointer" aria-label="Volume Mars">
                                </div>

                                <!-- Lihat Naskah Asli Lightbox Button -->
                                <button type="button" 
                                        data-lightbox-src="{{ asset('images/naskah-mars-himadikom.jpg') }}" 
                                        data-lightbox-caption="Naskah Asli Mars HIMADIKOM - Ciptaan Reksa Dema Putra"
                                        class="p-2.5 rounded-xl bg-white/20 text-white hover:bg-white/30 transition" 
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

            <!-- Right: Beautiful Lirik Display (Clean & High Contrast) -->
            <div class="lg:col-span-6">
                <div class="glass-card p-8 sm:p-10 rounded-3xl relative overflow-hidden">
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-white/20">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-emerald-200 block">Lirik Resmi</span>
                            <h4 class="text-xl font-bold text-white mt-0.5">Teks Mars HIMADIKOM</h4>
                        </div>
                        <span class="text-xs text-white bg-white/20 px-3 py-1 rounded-full">
                            Cipt : Reksa Dema Putra
                        </span>
                    </div>

                    <!-- Stanza 1 -->
                    <div class="space-y-1.5 mb-6 text-white text-sm sm:text-base leading-relaxed font-medium">
                        <p class="font-bold tracking-wide">Kami ini mahasiswa DIPLOMA</p>
                        <p class="text-emerald-200 font-semibold">Yang pantang menyerah</p>
                        <p>Siap tuk menghadapi rintangan</p>
                        <p>Yang kan slalu menghadang</p>
                    </div>

                    <!-- Stanza 2 -->
                    <div class="space-y-1.5 mb-6 text-white text-sm sm:text-base leading-relaxed font-medium">
                        <p>Jadikan hidup ini senang</p>
                        <p class="text-emerald-100 font-semibold">Dan tetap slalu jadi pemenang</p>
                        <p>Lakukan yang terbaik tuk</p>
                        <p class="text-xl font-black text-white tracking-wider my-1" style="font-family: 'Outfit', sans-serif;">
                            HIMA<span class="text-emerald-200">DIKOM</span>
                        </p>
                    </div>

                    <!-- Refrain End: Clean Callout (No Inner Box) -->
                    <div class="pt-4 border-t border-white/20 text-center">
                        <p class="text-white font-bold text-sm sm:text-base">"Pasti kita kan slalu dikenang"</p>
                        <p class="text-emerald-200 font-extrabold text-sm sm:text-base mt-0.5">"Pasti kita kan slalu dikenang"</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- ================= 3. FILOSOFI BENTUK LAMBANG HIMADIKOM (PASAL 2 ART) ================= -->
    <section id="filosofi-lambang" class="py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative border-t border-slate-200">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-black text-xs font-bold uppercase tracking-wider mb-4 shadow-sm">
                Filosofi Lambang Resmi (Pasal 2 ART)
            </div>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-slate-900 mb-6" style="font-family: 'Outfit', sans-serif;">
                Makna Bentuk & <span class="text-gradient-brand">Elemen Simbolik</span>
            </h2>
            <p class="text-black font-medium leading-relaxed text-base sm:text-lg">
                "Lambang HIMADIKOM adalah sinyal dalam lingkaran segilima yang bergaris hitam dengan latar belakang biru dan hijau vertikal."
            </p>
        </div>

        <!-- 6 Elemen Bentuk Lambang -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
            @foreach($profile['logo_elements'] as $index => $elem)
                <div class="glass-card p-6 sm:p-7 rounded-3xl relative overflow-hidden group">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-8 h-8 rounded-xl bg-white/20 text-white font-bold text-xs flex items-center justify-center">
                            0{{ $index + 1 }}
                        </span>
                        <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-white/20 text-white">
                            {{ $elem['badge'] }}
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-white group-hover:text-emerald-200 transition-colors mb-2" style="font-family: 'Outfit', sans-serif;">
                        {{ $elem['title'] }}
                    </h3>
                    <p class="text-xs sm:text-sm text-white/90 leading-relaxed">
                        {{ $elem['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ================= 4. HARMONI 6 WARNA RESMI LAMBANG (PASAL 2 AYAT 2 ART) ================= -->
    <section id="warna-lambang" class="py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative border-t border-slate-200">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-black text-xs font-bold uppercase tracking-wider mb-4 shadow-sm">
                Warna Lambang Resmi (Pasal 2 Ayat 2 ART)
            </div>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-slate-900 mb-6" style="font-family: 'Outfit', sans-serif;">
                Filosofi 6 Warna <span class="text-gradient-brand">HIMADIKOM</span>
            </h2>
            <p class="text-black font-medium leading-relaxed text-base sm:text-lg">
                Setiap goresan warna yang tertuang dalam lambang membawa pesan moral luhur yang menjadi cerminan watak mahasiswa Diploma Komputer.
            </p>
        </div>

        <!-- 6 Warna Lambang Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-5 mb-12">
            @foreach($profile['logo_colors'] as $color)
                <div class="glass-card p-5 rounded-3xl text-center group">
                    <!-- Color Swatch Circle -->
                    <div class="w-14 h-14 rounded-2xl mx-auto mb-4 border-2 border-white/20 shadow-xl flex items-center justify-center transition-transform group-hover:scale-110 duration-300"
                         style="background-color: {{ $color['hex'] }};">
                        <span class="w-3 h-3 rounded-full bg-white/40"></span>
                    </div>

                    <span class="text-xs font-bold uppercase tracking-wider text-white block mb-1">
                        {{ $color['name'] }}
                    </span>
                    
                    <span class="inline-block text-[11px] font-extrabold text-white px-2.5 py-0.5 rounded-full bg-white/20 mb-2">
                        {{ $color['meaning'] }}
                    </span>

                    <p class="text-[11px] text-white/90 leading-snug">
                        {{ $color['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ================= 5. JAKET HIMPUNAN DENGAN FOTO ASLI (BARU) ================= -->
    <section id="jaket-himpunan" class="py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative border-t border-slate-200">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-black text-xs font-bold uppercase tracking-wider mb-4 shadow-sm">
                Atribut Kebanggaan (Pasal 3 & 4 ART)
            </div>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-slate-900 mb-6" style="font-family: 'Outfit', sans-serif;">
                Jaket Himpunan & <span class="text-gradient-brand">Atribut Resmi</span>
            </h2>
            <p class="text-black font-medium leading-relaxed text-base sm:text-lg">
                Foto resmi jaket dua lapisan kebanggaan mahasiswa Diploma Komputer SV UNPAK serta atribut resmi himpunan.
            </p>
        </div>

        <!-- 2 Lapisan Jaket Showcase dengan Foto Asli -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-12">
            
            <!-- Lapisan 1: Kemeja Lapangan Hijau -->
            <div class="lg:col-span-6 glass-card p-7 sm:p-8 rounded-3xl flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-white/20 text-white">
                            Lapisan Pertama (Formal & Dalam Kampus)
                        </span>
                        <span class="text-xs font-mono text-white font-semibold bg-white/20 px-2.5 py-1 rounded-lg">
                            #2ecc71
                        </span>
                    </div>

                    <h3 class="text-2xl font-bold text-white mb-2" style="font-family: 'Outfit', sans-serif;">
                        Model Kemeja Lapangan Hijau
                    </h3>
                    <p class="text-xs sm:text-sm text-white/90 leading-relaxed mb-6">
                        Berwarna hijau (#2ecc71) dengan lambang HIMADIKOM di lengan kanan atas dan lambang Universitas Pakuan di lengan kiri atas. Digunakan untuk kegiatan di dalam kampus dan acara-acara formal organisasi.
                    </p>

                    <!-- Foto Asli Jaket Hijau (Clickable Lightbox) -->
                    <div class="relative rounded-2xl overflow-hidden bg-black/25 cursor-pointer group/img"
                         data-lightbox-src="{{ asset('images/jaket-hijau-lapisan1.jpg') }}"
                         data-lightbox-caption="Jaket HIMADIKOM Lapisan 1: Model Kemeja Lapangan Hijau (#2ecc71) - Tampak Depan & Belakang">
                        <img src="{{ asset('images/jaket-hijau-lapisan1.jpg') }}" alt="Jaket Hijau Lapisan 1 HIMADIKOM" class="w-full h-64 sm:h-72 object-contain group-hover/img:scale-105 transition duration-500 p-2">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover/img:opacity-100 transition-opacity flex items-end p-4">
                            <span class="text-xs text-white font-semibold flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                Klik untuk memperbesar foto
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-white/20 flex items-center justify-between text-xs text-white/80">
                    <span>Model: Kemeja Lapangan Formal</span>
                    <span class="text-white font-semibold">Tampak Depan & Belakang</span>
                </div>
            </div>

            <!-- Lapisan 2: Raincoat Parasut Biru Dongker -->
            <div class="lg:col-span-6 glass-card p-7 sm:p-8 rounded-3xl flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-white/20 text-white">
                            Lapisan Kedua (Luar Kampus & Lapangan)
                        </span>
                        <span class="text-xs font-mono text-white font-semibold bg-white/20 px-2.5 py-1 rounded-lg">
                            #020f24
                        </span>
                    </div>

                    <h3 class="text-2xl font-bold text-white mb-2" style="font-family: 'Outfit', sans-serif;">
                        Model Raincoat Parasut Biru
                    </h3>
                    <p class="text-xs sm:text-sm text-white/90 leading-relaxed mb-6">
                        Berwarna biru dongker (#020f24) dari bahan parasut tahan cuaca dengan bordir nama HIMADIKOM di bagian punggung belakang. Digunakan khusus untuk kegiatan di luar kampus.
                    </p>

                    <!-- Foto Asli Jaket Biru (2 Foto Depan & Belakang) -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="relative rounded-2xl overflow-hidden bg-black/25 cursor-pointer group/img"
                             data-lightbox-src="{{ asset('images/jaket-biru-depan.jpg') }}"
                             data-lightbox-caption="Jaket HIMADIKOM Lapisan 2: Raincoat Parasut Biru (#020f24) - Tampak Depan">
                            <img src="{{ asset('images/jaket-biru-depan.jpg') }}" alt="Jaket Biru Depan" class="w-full h-64 sm:h-72 object-contain group-hover/img:scale-105 transition duration-500 p-2">
                            <div class="absolute bottom-2 left-2 right-2 text-center bg-black/70 py-1 rounded-lg text-[11px] text-white">
                                Tampak Depan
                            </div>
                        </div>
                        <div class="relative rounded-2xl overflow-hidden bg-black/25 cursor-pointer group/img"
                             data-lightbox-src="{{ asset('images/jaket-biru-belakang.jpg') }}"
                             data-lightbox-caption="Jaket HIMADIKOM Lapisan 2: Raincoat Parasut Biru - Tampak Belakang dengan Bordir HIMADIKOM">
                            <img src="{{ asset('images/jaket-biru-belakang.jpg') }}" alt="Jaket Biru Belakang" class="w-full h-64 sm:h-72 object-contain group-hover/img:scale-105 transition duration-500 p-2">
                            <div class="absolute bottom-2 left-2 right-2 text-center bg-black/70 py-1 rounded-lg text-[11px] text-white font-semibold">
                                Bordir Belakang
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-white/20 flex items-center justify-between text-xs text-white/80">
                    <span>Bahan: Parasut Tahan Cuaca</span>
                    <span class="text-white font-semibold">Tampak Depan & Belakang</span>
                </div>
            </div>

        </div>

        <!-- Bendera & Bet Himpunan Banner -->
        <div class="glass-card p-6 sm:p-8 rounded-3xl relative overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <!-- Kolom Kiri: Animasi Bendera Berkibar dengan Tiang Bendera -->
                <div class="lg:col-span-5 rounded-2xl overflow-hidden bg-black/25 p-4 relative shadow-xl shadow-black/30">
                    <div class="relative w-full aspect-[4/3] flex items-center justify-center overflow-hidden rounded-xl bg-black/40">
                        <canvas id="cardFlagCanvas" 
                                data-flag-src="{{ asset('images/bendera-himadikom.jpg') }}" 
                                class="w-full h-full object-contain filter drop-shadow-[0_12px_24px_rgba(0,0,0,0.7)]" 
                                width="520" 
                                height="390"></canvas>
                    </div>
                </div>

                <!-- Kolom Kanan: Detail Atribut Bendera & Bet (No Inner Box) -->
                <div class="lg:col-span-7 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="text-xs font-bold uppercase tracking-widest text-white px-3 py-1 rounded-full bg-white/20">Pasal 5 ART</span>
                            <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-white/20 text-white font-bold">Ukuran Resmi: 120 × 90 cm (Rasio 4:3)</span>
                            <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-white/20 text-white font-bold">Model 2 Muka</span>
                        </div>
                        <h4 class="text-2xl sm:text-3xl font-extrabold text-white mb-3" style="font-family: 'Outfit', sans-serif;">
                            Bendera & Bet Himpunan
                        </h4>
                        <p class="text-sm text-white/90 leading-relaxed mb-5">
                            Bendera berlatar hijau kebanggaan berukuran <strong>120 × 90 cm</strong> dengan model dua muka dan lambang HIMADIKOM di tengahnya. Melambangkan kedaulatan, persatuan, dan kehormatan seluruh civitas akademika Diploma Komputer Sekolah Vokasi Universitas Pakuan.
                        </p>
                        
                        <!-- Atribut Bet Lambang: Clean Container (No Side Border Line) -->
                        <div class="bg-white/10 p-4 rounded-2xl text-xs text-white">
                            <strong class="text-white block font-semibold mb-0.5">🛡️ Atribut Bet Lambang (6 × 6 cm)</strong>
                            <span class="text-white/90">Dipasang resmi pada lengan kiri jas almamater untuk menegaskan identitas dan dedikasi mahasiswa Diploma Komputer.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- ================= LEADERSHIP SPOTLIGHT: KETUA HIMPUNAN 2026-2027 ================= -->
    <section id="ketua-himpunan" class="py-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto relative border-t border-slate-200">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-black text-xs font-bold uppercase tracking-wider mb-4 shadow-sm">
                <span class="w-2 h-2 rounded-full bg-blue-600 animate-ping"></span>
                <span>Pimpinan Terpilih Periode 2026/2027</span>
            </div>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-slate-900 mb-4" style="font-family: 'Outfit', sans-serif;">
                Nakhoda Baru <span class="text-gradient-brand">HIMADIKOM</span>
            </h2>
            <p class="text-black font-medium text-base sm:text-lg">
                Membawa semangat kebersamaan, dedikasi tinggi, dan visi kemajuan teknologi vokasi untuk almamater dan seluruh mahasiswa Diploma Tiga Komputer.
            </p>
        </div>

        <!-- Grand Centerpiece Spotlight Card (No Inner Box) -->
        <div class="max-w-4xl mx-auto glass-card rounded-[36px] p-8 sm:p-12 relative overflow-hidden shadow-2xl text-center flex flex-col items-center group transition-all duration-500">
            <!-- Ambient Breathing Aura -->
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none" aria-hidden="true">
                <div class="w-[450px] h-[450px] rounded-full bg-white/10 blur-[100px] animate-aura-breathe"></div>
            </div>

            <!-- Top Pill -->
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/20 text-white text-xs sm:text-sm font-bold uppercase tracking-wider mb-6 shadow-md backdrop-blur-md z-10">
                <span class="w-2 h-2 rounded-full bg-white"></span>
                <span>Ketua Himpunan 2026-2027</span>
            </div>

            <!-- Foto Ketua Tanpa Background Melayang Cantik -->
            <div class="relative mb-6 z-10 flex items-center justify-center">
                <div class="absolute inset-0 bg-white/20 rounded-full filter blur-2xl opacity-60 group-hover:opacity-100 transition-opacity"></div>
                <img src="{{ asset('images/leaders/ketua_maulana_transparent.png') }}" 
                     alt="Maulana Akbar - Ketua Himpunan 2026-2027" 
                     class="relative w-64 sm:w-72 md:w-80 max-h-[380px] object-contain animate-float-president group-hover:scale-105 transition-all duration-500 select-none">
            </div>

            <!-- Informasi Pimpinan (Clean Typography, No Double Box) -->
            <div class="w-full relative z-10">
                <div class="mb-3">
                    <h3 class="text-2xl sm:text-3xl md:text-4xl font-black text-white tracking-tight leading-tight" style="font-family: 'Outfit', sans-serif;">
                        Maulana Akbar
                    </h3>
                    <div class="flex flex-wrap items-center justify-center gap-2 mt-2 text-xs sm:text-sm font-semibold">
                        <span class="text-emerald-100">Manajemen Informatika</span>
                        <span class="text-white/60">•</span>
                        <span class="text-white font-mono tracking-wide">NPM: 085024010</span>
                    </div>
                </div>

                <p class="text-xs sm:text-sm text-white/95 italic max-w-lg mx-auto leading-relaxed mt-2 mb-6">
                    "Memimpin dengan keteladanan, mempererat solidaritas, dan menggerakkan inovasi teknologi vokasi terdepan."
                </p>

                <div class="flex flex-wrap items-center justify-center gap-4">
                    <a href="{{ route('profile') }}#bph" class="btn-himadikom px-6 py-2.5 rounded-xl font-bold text-xs sm:text-sm flex items-center gap-2">
                        <span>Lihat Seluruh Jajaran BPH</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection
