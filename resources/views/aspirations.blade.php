@extends('layouts.app')

@section('title', 'Kotak Aspirasi')

@section('content')
    <!-- Banner Header -->
    <section class="relative py-20 px-4 sm:px-6 lg:px-8 border-b border-white/[0.08] overflow-hidden">
        <div class="max-w-7xl mx-auto text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-4">
                Suara Mahasiswa
            </div>
            <h1 class="text-3xl sm:text-5xl font-black text-white mb-4" style="font-family: 'Outfit', sans-serif;">
                Kotak Aspirasi <span class="text-gradient-emerald">Mahasiswa</span>
            </h1>
            <p class="text-slate-400 max-w-2xl mx-auto text-base sm:text-lg">
                Sampaikan ide, kritik membangun, kebutuhan fasilitas lab, atau usulan kegiatan. Setiap suara Anda didengar demi kemajuan bersama Diploma Komputer SV Unpak.
            </p>
        </div>
    </section>

    <!-- Main Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left: Form Pengiriman Aspirasi -->
            <div class="lg:col-span-5 lg:sticky lg:top-28">
                <div class="glass-card p-6 sm:p-8 rounded-3xl relative overflow-hidden shadow-2xl border border-white/[0.08]">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 via-teal-400 to-emerald-500"></div>
                    
                    <div class="flex items-center gap-3.5 mb-6">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-white" style="font-family: 'Outfit', sans-serif;">Sampaikan Aspirasi</h2>
                            <p class="text-xs text-slate-400">Responsif, transparan & langsung ke BPH</p>
                        </div>
                    </div>

                    <form id="aspirationForm" action="{{ route('aspirations.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Checkbox Anonim -->
                        <div class="flex items-center justify-between p-3.5 rounded-2xl bg-white/[0.03] border border-white/[0.07]">
                            <div>
                                <span class="block text-xs font-semibold text-slate-200">Kirim sebagai Anonim?</span>
                                <span class="text-[11px] text-slate-400">Identitas nama Anda tidak akan ditampilkan</span>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_anonymous" id="isAnonymousCheckbox" value="1" class="sr-only peer">
                                <div class="w-11 h-6 bg-white/10 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                            </label>
                        </div>

                        <!-- Nama Mahasiswa -->
                        <div id="nameInputGroup" class="space-y-1.5 transition-opacity">
                            <label for="name" class="block text-xs font-semibold text-slate-300">Nama Lengkap</label>
                            <input type="text" name="name" id="name" placeholder="Misal: Maulana Al-Fatih" class="glass-input w-full px-4 py-2.5 rounded-2xl text-sm">
                        </div>

                        <!-- Program Studi -->
                        <div class="space-y-1.5">
                            <label for="study_program" class="block text-xs font-semibold text-slate-300">Program Studi / Status</label>
                            <select name="study_program" id="study_program" required class="glass-input w-full px-4 py-2.5 rounded-2xl text-sm bg-[#0A101C]">
                                <option value="Manajemen Informatika (D3)">Manajemen Informatika (D3)</option>
                                <option value="Teknik Komputer (D3)">Teknik Komputer (D3)</option>
                                <option value="Alumni / Dosen / Civitas">Alumni / Civitas Akademika</option>
                            </select>
                        </div>

                        <!-- Kategori Aspirasi -->
                        <div class="space-y-1.5">
                            <label for="category" class="block text-xs font-semibold text-slate-300">Kategori Aspirasi</label>
                            <select name="category" id="category" required class="glass-input w-full px-4 py-2.5 rounded-2xl text-sm bg-[#0A101C]">
                                <option value="Fasilitas Kampus & Lab">Fasilitas Kampus & Lab Komputer</option>
                                <option value="Akademik & Pelatihan">Akademik & Pelatihan Koding</option>
                                <option value="Kegiatan Himpunan">Kegiatan & Acara Himpunan</option>
                                <option value="Kewirausahaan">Kewirausahaan & Merchandise</option>
                                <option value="Kritik & Masukan Umum">Kritik & Masukan Umum</option>
                            </select>
                        </div>

                        <!-- Pesan Aspirasi -->
                        <div class="space-y-1.5">
                            <label for="message" class="block text-xs font-semibold text-slate-300">Pesan Aspirasi Anda</label>
                            <textarea name="message" id="message" rows="4" required placeholder="Tuliskan aspirasi, ide kegiatan, atau kendala fasilitas secara jelas..." class="glass-input w-full px-4 py-2.5 rounded-2xl text-sm resize-none"></textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="aspirationSubmitBtn" class="btn-himadikom w-full py-3.5 rounded-2xl font-bold text-sm flex items-center justify-center gap-2 mt-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            <span>Kirim Aspirasi Sekarang</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right: Feed Aspirasi Live Board -->
            <div class="lg:col-span-7">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2.5" style="font-family: 'Outfit', sans-serif;">
                            <span>Suara & Aspirasi Terkini</span>
                            <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-300 border border-emerald-500/20 font-medium">
                                Live Board
                            </span>
                        </h2>
                        <p class="text-xs text-slate-400">Dukungan Anda membantu prioritas tindak lanjut oleh pengurus himpunan</p>
                    </div>
                </div>

                <!-- Aspirations List Container -->
                <div id="aspirationsList" class="space-y-4">
                    @forelse($aspirations as $aspiration)
                        <div class="glass-card p-6 rounded-3xl relative overflow-hidden border border-white/[0.08] hover:border-emerald-500/30 transition">
                            <div class="flex items-start justify-between gap-4 mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-emerald-500/10 border border-emerald-500/25 flex items-center justify-center text-emerald-400 font-bold text-sm">
                                        {{ $aspiration->is_anonymous ? '?' : strtoupper(substr($aspiration->display_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-white text-base">{{ $aspiration->display_name }}</h3>
                                        <p class="text-xs text-slate-400">{{ $aspiration->study_program }} • {{ $aspiration->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-300 border border-emerald-500/20 font-medium">
                                    {{ $aspiration->category }}
                                </span>
                            </div>

                            <p class="text-slate-300 text-sm leading-relaxed mb-4 whitespace-pre-line">{{ $aspiration->message }}</p>

                            @if($aspiration->response)
                                <div class="mb-4 p-4 rounded-2xl bg-emerald-950/30 border border-emerald-800/30 text-xs">
                                    <div class="flex items-center gap-1.5 text-emerald-400 font-bold mb-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>Tanggapan Pengurus HIMADIKOM:</span>
                                    </div>
                                    <p class="text-slate-300 leading-relaxed">{{ $aspiration->response }}</p>
                                </div>
                            @endif

                            <div class="flex items-center justify-between pt-3 border-t border-white/[0.08]">
                                <span class="inline-flex items-center gap-1.5 text-xs text-emerald-400 bg-emerald-950/40 px-3 py-1 rounded-full border border-emerald-800/40">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                    Status: {{ $aspiration->status }}
                                </span>

                                <button type="button" class="aspiration-like-btn text-xs inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-white/10 bg-white/[0.04] text-slate-300 hover:text-rose-400 hover:border-rose-500/30 transition" data-id="{{ $aspiration->id }}">
                                    <svg class="w-4 h-4 text-rose-500" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                    </svg>
                                    <span class="like-count">{{ $aspiration->likes_count }}</span> Dukungan
                                </button>
                            </div>
                        </div>
                    @empty
                        <div id="noAspirationsMsg" class="text-center py-12 glass-card rounded-3xl p-8 border border-white/[0.08]">
                            <p class="text-slate-400 text-sm">Belum ada aspirasi yang masuk. Jadilah yang pertama menyampaikan aspirasi Anda!</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
@endsection
