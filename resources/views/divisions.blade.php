@extends('layouts.app')

@section('title', 'Divisi Himpunan')

@section('content')
    <!-- Banner Header -->
    <section class="relative py-20 px-4 sm:px-6 lg:px-8 border-b border-slate-200 overflow-hidden">
        <div class="max-w-7xl mx-auto text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-black text-xs font-bold uppercase tracking-wider mb-4 shadow-sm">
                Pilar Organisasi
            </div>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 mb-4" style="font-family: 'Outfit', sans-serif;">
                6 Divisi Resmi <span class="text-gradient-brand">HIMADIKOM</span>
            </h1>
            <p class="text-black font-medium max-w-2xl mx-auto text-base sm:text-lg">
                Setiap divisi memiliki peran strategis dan bersinergi harmonis dalam menyukseskan aspirasi dan pengembangan potensi mahasiswa Diploma Tiga Komputer Sekolah Vokasi Universitas Pakuan.
            </p>

            <!-- Filter Tabs Divisi -->
            <div class="flex flex-wrap items-center justify-center gap-2 mt-8">
                <button type="button" class="division-tab-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-gradient-to-r from-blue-600 to-emerald-600 text-white shadow-md shadow-blue-500/20 transition-all duration-200" data-division-filter="all">
                    Semua Divisi (6)
                </button>
                @foreach($divisions as $div)
                    <button type="button" class="division-tab-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-white border border-slate-200 text-black hover:bg-slate-50 transition-all duration-200" data-division-filter="{{ $div['id'] }}">
                        {{ $div['short_name'] }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Daftar Divisi -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="space-y-16" id="divisionsContainer">
            @foreach($divisions as $div)
                <div class="division-card glass-card p-6 sm:p-9 md:p-10 rounded-3xl transition-all duration-300 relative overflow-hidden flex flex-col justify-between" data-division-id="{{ $div['id'] }}">
                    <!-- Ambient Glow -->
                    <div class="absolute -top-16 -right-16 w-56 h-56 bg-white/[0.08] rounded-full blur-3xl pointer-events-none"></div>

                    <div>
                        <!-- Header Divisi: Langsung Judul Divisi & Personalia -->
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-8 pb-5 border-b border-white/20">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-widest text-emerald-200">Personalia Divisi</span>
                                <h2 class="text-2xl sm:text-3xl font-extrabold text-white mt-0.5" style="font-family: 'Outfit', sans-serif;">
                                    {{ $div['name'] }}
                                </h2>
                            </div>
                            <span class="text-xs text-white bg-white/20 px-4 py-1.5 rounded-full font-medium shadow-sm">
                                {{ count($div['members']) }} Anggota
                            </span>
                        </div>

                            <!-- Anggota: Tanpa Box, Langsung Foto & Nama -->
                            @if(count($div['members']) === 3)
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 sm:gap-10 justify-items-center">
                                    @foreach($div['members'] as $member)
                                        <div class="group flex flex-col items-center text-center w-full max-w-[260px] transition-all duration-300">
                                            <!-- Foto langsung tanpa box -->
                                            <div class="w-full h-64 sm:h-72 flex items-end justify-center mb-3">
                                                <img src="{{ $member['photo'] }}" 
                                                     alt="{{ $member['name'] }}" 
                                                     class="max-h-full max-w-full object-contain object-bottom drop-shadow-[0_15px_25px_rgba(0,0,0,0.4)] group-hover:scale-105 transition-transform duration-500 rounded-2xl">
                                            </div>

                                            <!-- Nama & Info langsung -->
                                            <div class="w-full text-center">
                                                <h4 class="text-base sm:text-lg font-black text-white leading-tight drop-shadow-sm">
                                                    {{ $member['name'] }}
                                                </h4>
                                                <p class="text-xs sm:text-sm font-semibold text-emerald-200 mt-1 leading-snug">
                                                    {{ $member['role'] }}
                                                </p>
                                                @if(!empty($member['program']) || !empty($member['nim']))
                                                    <p class="text-xs text-white/80 mt-1 font-medium">
                                                        @if(!empty($member['program']))
                                                            <span>{{ $member['program'] }}</span>
                                                        @endif
                                                        @if(!empty($member['program']) && !empty($member['nim']))
                                                            <span class="text-white/40 mx-1">•</span>
                                                        @endif
                                                        @if(!empty($member['nim']))
                                                            <span class="font-mono text-emerald-100 font-bold">NPM: {{ $member['nim'] }}</span>
                                                        @endif
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <!-- 2 Anggota -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 sm:gap-10 max-w-2xl mx-auto justify-items-center">
                                    @foreach($div['members'] as $member)
                                        <div class="group flex flex-col items-center text-center w-full max-w-[260px] transition-all duration-300">
                                            <!-- Foto langsung tanpa box -->
                                            <div class="w-full h-64 sm:h-72 flex items-end justify-center mb-3">
                                                <img src="{{ $member['photo'] }}" 
                                                     alt="{{ $member['name'] }}" 
                                                     class="max-h-full max-w-full object-contain object-bottom drop-shadow-[0_15px_25px_rgba(0,0,0,0.4)] group-hover:scale-105 transition-transform duration-500 rounded-2xl">
                                            </div>

                                            <!-- Nama & Info langsung -->
                                            <div class="w-full text-center">
                                                <h4 class="text-base sm:text-lg font-black text-white leading-tight drop-shadow-sm">
                                                    {{ $member['name'] }}
                                                </h4>
                                                <p class="text-xs sm:text-sm font-semibold text-emerald-200 mt-1 leading-snug">
                                                    {{ $member['role'] }}
                                                </p>
                                                @if(!empty($member['program']) || !empty($member['nim']))
                                                    <p class="text-xs text-white/80 mt-1 font-medium">
                                                        @if(!empty($member['program']))
                                                            <span>{{ $member['program'] }}</span>
                                                        @endif
                                                        @if(!empty($member['program']) && !empty($member['nim']))
                                                            <span class="text-white/40 mx-1">•</span>
                                                        @endif
                                                        @if(!empty($member['nim']))
                                                            <span class="font-mono text-emerald-100 font-bold">NPM: {{ $member['nim'] }}</span>
                                                        @endif
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection

