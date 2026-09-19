@extends('layouts.app')

@section('title', 'Program Kerja')

@section('content')
    <!-- Banner Header -->
    <section class="relative py-20 px-4 sm:px-6 lg:px-8 border-b border-white/[0.08] overflow-hidden">
        <div class="max-w-7xl mx-auto text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-4">
                Aksi Nyata & Dedikasi
            </div>
            <h1 class="text-3xl sm:text-5xl font-black text-white mb-4" style="font-family: 'Outfit', sans-serif;">
                Agenda & <span class="text-gradient-emerald">Program Kerja</span>
            </h1>
            <p class="text-slate-400 max-w-2xl mx-auto text-base sm:text-lg">
                Rangkaian inisiatif terencana untuk memperkaya kompetensi teknologi, relasi industri, serta kebersamaan mahasiswa Diploma Komputer SV Unpak.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        
        <!-- Proker Filter & Search Bar -->
        <div class="glass-card p-5 sm:p-6 rounded-3xl mb-12 flex flex-col md:flex-row items-center justify-between gap-4 border border-white/[0.08]">
            <!-- Search Box -->
            <div class="relative w-full md:w-80">
                <input type="text" id="prokerSearchInput" placeholder="Cari program kerja..." class="glass-input w-full pl-10 pr-4 py-2.5 rounded-2xl text-sm placeholder:text-slate-500">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>

            <!-- Status Filters -->
            <div class="flex flex-wrap items-center gap-2 w-full md:w-auto justify-start md:justify-end">
                <button type="button" class="proker-status-filter px-3.5 py-2 rounded-xl text-xs font-semibold bg-emerald-500 text-slate-950 transition-all duration-200" data-status-val="all">
                    Semua Status
                </button>
                <button type="button" class="proker-status-filter px-3.5 py-2 rounded-xl text-xs font-semibold bg-white/[0.04] text-slate-300 hover:text-white border border-white/10 hover:border-emerald-500/30 transition-all duration-200" data-status-val="akan datang">
                    Akan Datang
                </button>
                <button type="button" class="proker-status-filter px-3.5 py-2 rounded-xl text-xs font-semibold bg-white/[0.04] text-slate-300 hover:text-white border border-white/10 hover:border-emerald-500/30 transition-all duration-200" data-status-val="sedang berjalan">
                    Sedang Berjalan
                </button>
                <button type="button" class="proker-status-filter px-3.5 py-2 rounded-xl text-xs font-semibold bg-white/[0.04] text-slate-300 hover:text-white border border-white/10 hover:border-emerald-500/30 transition-all duration-200" data-status-val="terlaksana">
                    Terlaksana
                </button>
            </div>
        </div>

        <!-- Proker Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="prokerListContainer">
            @foreach($programs as $proker)
                <div class="proker-item-card glass-card p-7 rounded-3xl flex flex-col justify-between group border border-white/[0.08] hover:border-emerald-500/40 transition" 
                     data-title="{{ $proker['title'] }}" 
                     data-desc="{{ $proker['description'] }}" 
                     data-div="{{ $proker['division_name'] }}" 
                     data-status="{{ $proker['status'] }}">
                    
                    <div>
                        <!-- Badge Status & Divisi -->
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="text-xs font-bold px-3 py-1 rounded-full border {{ $proker['badge_color'] }}">
                                {{ $proker['status'] }}
                            </span>
                            <span class="text-xs text-slate-400 font-medium bg-white/[0.04] px-2.5 py-1 rounded-lg border border-white/10">
                                {{ $proker['division_name'] }}
                            </span>
                        </div>

                        <h2 class="text-xl font-bold text-white group-hover:text-emerald-400 transition-colors mb-3" style="font-family: 'Outfit', sans-serif;">
                            {{ $proker['title'] }}
                        </h2>

                        <p class="text-slate-300 text-sm leading-relaxed mb-6">
                            {{ $proker['description'] }}
                        </p>

                        <!-- Date & Location -->
                        <div class="space-y-2 mb-6 text-xs text-slate-300">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span>{{ $proker['date'] }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>{{ $proker['location'] }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Bar & Target -->
                    <div class="pt-4 border-t border-white/[0.08]">
                        <div class="flex items-center justify-between text-xs font-semibold mb-2">
                            <span class="text-slate-400">Progres Kesiapan</span>
                            <span class="text-emerald-400">{{ $proker['progress'] }}%</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-white/[0.06] overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-400 transition-all duration-1000" style="width: {{ $proker['progress'] }}%;"></div>
                        </div>
                        <div class="mt-2 text-[11px] text-slate-400 text-right">
                            Target: {{ $proker['target'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- No Results Message -->
        <div id="prokerNoResults" class="hidden text-center py-16">
            <div class="w-16 h-16 rounded-full bg-white/[0.04] border border-white/10 flex items-center justify-center text-slate-400 mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-slate-200 font-semibold text-lg">Program kerja tidak ditemukan</p>
            <p class="text-slate-400 text-sm">Coba ubah kata kunci pencarian atau filter status Anda.</p>
        </div>
    </div>
@endsection
