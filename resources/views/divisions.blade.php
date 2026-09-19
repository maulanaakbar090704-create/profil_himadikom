@extends('layouts.app')

@section('title', 'Divisi Himpunan')

@section('content')
    <!-- Banner Header -->
    <section class="relative py-20 px-4 sm:px-6 lg:px-8 border-b border-white/[0.08] overflow-hidden">
        <div class="max-w-7xl mx-auto text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-4">
                Pilar Organisasi
            </div>
            <h1 class="text-3xl sm:text-5xl font-black text-white mb-4" style="font-family: 'Outfit', sans-serif;">
                6 Divisi Unggulan <span class="text-gradient-emerald">HIMADIKOM</span>
            </h1>
            <p class="text-slate-400 max-w-2xl mx-auto text-base sm:text-lg">
                Setiap divisi memiliki peran strategis dan bersinergi harmonis dalam menyukseskan aspirasi dan pengembangan potensi mahasiswa Diploma Komputer.
            </p>

            <!-- Filter Tabs Divisi -->
            <div class="flex flex-wrap items-center justify-center gap-2 mt-8">
                <button type="button" class="division-tab-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-emerald-500 text-slate-950 shadow-lg shadow-emerald-500/25 transition-all duration-200" data-division-filter="all">
                    Semua Divisi
                </button>
                @foreach($divisions as $div)
                    <button type="button" class="division-tab-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-white/[0.04] text-slate-300 hover:text-white border border-white/10 hover:border-emerald-500/30 transition-all duration-200" data-division-filter="{{ $div['id'] }}">
                        {{ $div['short_name'] }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Grid Kartu Divisi -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="divisionsContainer">
            @foreach($divisions as $div)
                <div class="division-card glass-card p-8 sm:p-9 rounded-3xl flex flex-col justify-between relative overflow-hidden group border border-white/[0.08] hover:border-emerald-500/40" data-division-id="{{ $div['id'] }}">
                    <div class="absolute -top-12 -right-12 w-36 h-36 bg-emerald-500/[0.06] rounded-full blur-2xl group-hover:bg-emerald-500/[0.12] transition duration-500"></div>
                    
                    <div>
                        <!-- Header Divisi -->
                        <div class="flex items-center justify-between gap-4 mb-5">
                            <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-300 border border-emerald-500/20">
                                {{ $div['badge'] }}
                            </span>
                            <span class="text-xs text-slate-400 font-medium bg-white/[0.04] px-2.5 py-1 rounded-lg border border-white/10">
                                Koor: {{ $div['koordinator'] }}
                            </span>
                        </div>

                        <h2 class="text-2xl font-bold text-white group-hover:text-emerald-400 transition-colors mb-2" style="font-family: 'Outfit', sans-serif;">
                            {{ $div['name'] }}
                        </h2>

                        <p class="text-xs text-emerald-400 font-semibold mb-4">
                            "{{ $div['tagline'] }}"
                        </p>

                        <p class="text-slate-300 text-sm leading-relaxed mb-6">
                            {{ $div['desc'] }}
                        </p>

                        <!-- Tugas Pokok -->
                        <div class="mb-6">
                            <h3 class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                Tugas Pokok & Fungsi:
                            </h3>
                            <ul class="space-y-2.5">
                                @foreach($div['duties'] as $duty)
                                    <li class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-300 leading-relaxed">
                                        <svg class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>{{ $duty }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Highlight Program Kerja -->
                    <div class="pt-5 border-t border-white/[0.08]">
                        <span class="text-xs font-semibold text-slate-400 block mb-2">Program Kerja Unggulan:</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach($div['highlight_proker'] as $proker)
                                <span class="text-xs px-3 py-1 rounded-xl bg-white/[0.04] text-slate-200 border border-white/10">
                                    {{ $proker }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
