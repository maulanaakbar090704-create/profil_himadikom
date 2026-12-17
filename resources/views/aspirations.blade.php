@extends('layouts.app')

@section('title', 'Kotak Aspirasi')

@section('content')
    <!-- Banner Header -->
    <section class="relative py-20 px-4 sm:px-6 lg:px-8 border-b border-slate-200 overflow-hidden">
        <div class="max-w-7xl mx-auto text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-black text-xs font-bold uppercase tracking-wider mb-4 shadow-sm">
                Suara Mahasiswa
            </div>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 mb-4" style="font-family: 'Outfit', sans-serif;">
                Kotak Aspirasi <span class="text-gradient-brand">Mahasiswa</span>
            </h1>
            <p class="text-black font-medium max-w-2xl mx-auto text-base sm:text-lg">
                Sampaikan ide, kritik membangun, kebutuhan fasilitas lab, atau usulan kegiatan. Setiap suara Anda didengar demi kemajuan bersama Diploma Komputer SV Unpak.
            </p>
        </div>
    </section>

    <!-- Main Container -->
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="glass-card p-6 sm:p-10 rounded-3xl relative overflow-hidden shadow-2xl">
            <!-- Ambient Glow -->
            <div class="absolute -top-16 -right-16 w-56 h-56 bg-white/[0.08] rounded-full blur-3xl pointer-events-none"></div>

            <div class="flex items-center gap-3.5 mb-6">
                <div class="w-10 h-10 rounded-2xl bg-white/20 text-white flex items-center justify-center font-bold shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-white" style="font-family: 'Outfit', sans-serif;">Sampaikan Aspirasi</h2>
                    <p class="text-xs text-white/80">Responsif, transparan & langsung ke BPH</p>
                </div>
            </div>

            <form id="aspirationForm" action="{{ route('aspirations.store') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Checkbox Anonim -->
                <div class="flex items-center justify-between p-3.5 rounded-2xl bg-white/15">
                    <div>
                        <span class="block text-xs font-semibold text-white">Kirim sebagai Anonim?</span>
                        <span class="text-[11px] text-white/80">Identitas nama Anda tidak akan ditampilkan</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_anonymous" id="isAnonymousCheckbox" value="1" class="sr-only peer">
                        <div class="w-11 h-6 bg-white/30 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                    </label>
                </div>

                <!-- Nama Mahasiswa -->
                <div id="nameInputGroup" class="space-y-1.5 transition-opacity">
                    <label for="name" class="block text-xs font-semibold text-white">Nama Lengkap</label>
                    <input type="text" name="name" id="name" placeholder="Misal: Maulana Al-Fatih" class="glass-input w-full px-4 py-2.5 rounded-2xl text-sm placeholder:text-slate-400">
                </div>

                <!-- Program Studi -->
                <div class="space-y-1.5">
                    <label for="study_program" class="block text-xs font-semibold text-white">Program Studi / Status</label>
                    <select name="study_program" id="study_program" required class="glass-input w-full px-4 py-2.5 rounded-2xl text-sm bg-white text-slate-800">
                        <option value="Manajemen Informatika (D3)">Manajemen Informatika (D3)</option>
                        <option value="Teknik Komputer (D3)">Teknik Komputer (D3)</option>
                        <option value="Alumni / Dosen / Civitas">Alumni / Civitas Akademika</option>
                    </select>
                </div>

                <!-- Kategori Aspirasi -->
                <div class="space-y-1.5">
                    <label for="category" class="block text-xs font-semibold text-white">Kategori Aspirasi</label>
                    <select name="category" id="category" required class="glass-input w-full px-4 py-2.5 rounded-2xl text-sm bg-white text-slate-800">
                        <option value="Fasilitas Kampus & Lab">Fasilitas Kampus & Lab Komputer</option>
                        <option value="Akademik & Pelatihan">Akademik & Pelatihan Koding</option>
                        <option value="Kegiatan Himpunan">Kegiatan & Acara Himpunan</option>
                        <option value="Kewirausahaan">Kewirausahaan & Merchandise</option>
                        <option value="Kritik & Masukan Umum">Kritik & Masukan Umum</option>
                    </select>
                </div>

                <!-- Pesan Aspirasi -->
                <div class="space-y-1.5">
                    <label for="message" class="block text-xs font-semibold text-white">Pesan Aspirasi Anda</label>
                    <textarea name="message" id="message" rows="4" required placeholder="Tuliskan aspirasi, ide kegiatan, atau kendala fasilitas secara jelas..." class="glass-input w-full px-4 py-2.5 rounded-2xl text-sm resize-none placeholder:text-slate-400"></textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="aspirationSubmitBtn" class="btn-himadikom w-full py-3.5 rounded-2xl font-bold text-sm flex items-center justify-center gap-2 mt-4 shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    <span>Kirim Aspirasi Sekarang</span>
                </button>
            </form>
        </div>
    </div>
@endsection
