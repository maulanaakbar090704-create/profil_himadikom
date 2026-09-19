@extends('layouts.app')

@section('title', 'Profil & Filosofi')

@section('content')
    <!-- Banner Header -->
    <section class="relative py-20 px-4 sm:px-6 lg:px-8 border-b border-white/[0.08] overflow-hidden">
        <div class="max-w-7xl mx-auto text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-4">
                Identitas & Visi
            </div>
            <h1 class="text-3xl sm:text-5xl font-black text-white mb-4" style="font-family: 'Outfit', sans-serif;">
                Profil Resmi <span class="text-gradient-emerald">HIMADIKOM</span>
            </h1>
            <p class="text-slate-400 max-w-2xl mx-auto text-base sm:text-lg">
                Mengenal komitmen visi-misi, nilai luhur filosofi lambang, serta kepengurusan Badan Pengurus Harian (BPH) SV Universitas Pakuan.
            </p>
        </div>
    </section>

    <!-- Content Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 space-y-24">

        <!-- 1. Visi & Misi Section -->
        <section id="visi-misi">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                <!-- Visi Card -->
                <div class="lg:col-span-5 glass-card p-8 sm:p-10 rounded-3xl relative overflow-hidden flex flex-col justify-between">
                    <div class="absolute -top-16 -right-16 w-44 h-44 bg-emerald-500/[0.08] rounded-full blur-2xl pointer-events-none"></div>
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 mb-6 shadow-lg shadow-black/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-bold uppercase tracking-widest text-emerald-400">Pandangan Jauh ke Depan</span>
                        <h2 class="text-2xl sm:text-3xl font-bold text-white mt-1 mb-5" style="font-family: 'Outfit', sans-serif;">
                            Visi Organisasi
                        </h2>
                        <div class="p-5 rounded-2xl bg-white/[0.03] border-l-4 border-emerald-400 border-y border-r border-white/[0.06]">
                            <p class="text-slate-300 leading-relaxed text-base italic">
                                "{{ $profile['vision'] }}"
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-white/[0.08] flex items-center gap-3 text-xs text-slate-400">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>Fokus: Sinergi Vokasi & Relevansi Industri Masa Depan</span>
                    </div>
                </div>

                <!-- Misi Card -->
                <div class="lg:col-span-7 glass-card p-8 sm:p-10 rounded-3xl relative overflow-hidden">
                    <div class="w-12 h-12 rounded-2xl bg-teal-500/10 border border-teal-500/20 flex items-center justify-center text-teal-400 mb-6 shadow-lg shadow-black/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-widest text-teal-400">Langkah Konkret</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-white mt-1 mb-6" style="font-family: 'Outfit', sans-serif;">
                        Misi Strategis
                    </h2>

                    <div class="space-y-4">
                        @foreach($profile['missions'] as $index => $misi)
                            <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/[0.03] border border-white/[0.06] hover:border-emerald-500/30 transition">
                                <div class="w-8 h-8 rounded-xl bg-emerald-500/15 text-emerald-400 font-bold flex items-center justify-center flex-shrink-0 text-sm border border-emerald-500/25">
                                    {{ $index + 1 }}
                                </div>
                                <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                                    {{ $misi }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. Makna & Filosofi Lambang HIMADIKOM -->
        <section id="filosofi-lambang" class="glass-card p-8 sm:p-12 rounded-3xl relative overflow-hidden">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Identitas Visual</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white mt-1 mb-3" style="font-family: 'Outfit', sans-serif;">
                    Makna & Filosofi Lambang
                </h2>
                <p class="text-slate-400 text-sm sm:text-base">
                    Setiap bentuk, warna, dan elemen menyimpan cita-cita luhur dan nilai perjuangan mahasiswa Diploma Komputer.
                </p>
            </div>

            <!-- Logo Showcase di Tengah -->
            <div class="flex justify-center mb-14">
                <div class="relative group">
                    <div class="absolute -inset-8 rounded-full bg-emerald-500/[0.15] blur-2xl opacity-60 group-hover:opacity-90 transition-opacity"></div>
                    <img src="{{ asset('images/himadikom-logo.png') }}" alt="Logo HIMADIKOM" class="relative w-44 h-44 sm:w-56 sm:h-56 object-contain filter drop-shadow-[0_15px_30px_rgba(16,185,129,0.3)] group-hover:scale-105 transition-transform duration-300">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($profile['logo_meanings'] as $item)
                    <div class="p-6 rounded-2xl bg-white/[0.03] border border-white/[0.06] hover:border-emerald-500/40 transition-all duration-300 group">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center mb-4 group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-white mb-2 group-hover:text-emerald-400 transition-colors">
                            {{ $item['title'] }}
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                            {{ $item['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- 3. Badan Pengurus Harian (BPH) -->
        <section id="bph">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold text-emerald-400 uppercase tracking-widest">Struktur Kepengurusan</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white mt-1 mb-3" style="font-family: 'Outfit', sans-serif;">
                    Badan Pengurus Harian (BPH)
                </h2>
                <p class="text-slate-400 text-sm sm:text-base">
                    Pimpinan himpunan yang mengemban amanah dalam mengarahkan gerak sinergi kepengurusan 2026/2027.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($leaders as $leader)
                    <div class="glass-card p-6 rounded-3xl text-center group border border-white/[0.08] hover:border-emerald-500/40">
                        <div class="relative w-28 h-28 mx-auto mb-4 rounded-2xl overflow-hidden border border-white/15 group-hover:border-emerald-500/50 transition-all duration-300 shadow-lg shadow-black/40">
                            <img src="{{ $leader['avatar'] }}" alt="{{ $leader['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#070B12]/80 via-transparent to-transparent"></div>
                        </div>
                        <span class="inline-block text-[11px] font-bold px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-300 mb-2 border border-emerald-500/20">
                            {{ $leader['role'] }}
                        </span>
                        <h3 class="text-base sm:text-lg font-bold text-white group-hover:text-emerald-400 transition-colors">
                            {{ $leader['name'] }}
                        </h3>
                        <p class="text-xs text-slate-400 mb-3">{{ $leader['program'] }} • NIM: {{ $leader['nim'] }}</p>
                        <p class="text-xs text-slate-300 italic line-clamp-3">"{{ $leader['quote'] }}"</p>
                    </div>
                @endforeach
            </div>
        </section>

    </div>
@endsection
