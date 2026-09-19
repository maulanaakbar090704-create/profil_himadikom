<?php

namespace Database\Seeders;

use App\Models\Aspiration;
use Illuminate\Database\Seeder;

class AspirationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $aspirations = [
            [
                'name' => 'Ahmad Fauzi',
                'is_anonymous' => false,
                'study_program' => 'Manajemen Informatika (D3)',
                'category' => 'Akademik & Pelatihan',
                'message' => 'Mohon diadakan lebih banyak workshop coding hands-on seperti framework Laravel dan Flutter dari praktisi industri langsung, agar mahasiswa lebih siap magang.',
                'status' => 'Ditindaklanjuti',
                'likes_count' => 24,
                'response' => 'Terima kasih atas aspirasinya! Divisi Litbang telah merancang program "Dikom Tech Bootcamp" yang akan dilaksanakan pada awal semester genap.',
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            [
                'name' => null,
                'is_anonymous' => true,
                'study_program' => 'Teknik Komputer (D3)',
                'category' => 'Fasilitas Kampus',
                'message' => 'Koneksi Wi-Fi di Lab Komputer Gedung Vokasi lantai 2 kadang melambat saat sesi praktikum barengan. Apakah bisa diajukan upgrade bandwidth ke pihak fakultas?',
                'status' => 'Sedang Ditinjau',
                'likes_count' => 19,
                'response' => 'Aspirasi sudah dihimpun oleh Divisi Humas dan saat ini dalam pembahasan bersama pengelola laboratorium serta pimpinan Sekolah Vokasi.',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'name' => 'Siti Nurhaliza',
                'is_anonymous' => false,
                'study_program' => 'Manajemen Informatika (D3)',
                'category' => 'Kegiatan Himpunan',
                'message' => 'Ajang E-Sport dan UI/UX Design Challenge tahun lalu seru banget! Harapannya tahun ini skalanya bisa diperluas se-Bogor Raya atau Jabodetabek.',
                'status' => 'Ditindaklanjuti',
                'likes_count' => 31,
                'response' => 'Kabar gembira! Di kepengurusan periode ini, Dikom Championship akan hadir dalam skala Nasional sebagai bagian dari IT Fest HIMADIKOM.',
                'created_at' => now()->subDay(),
                'updated_at' => now()->subDay(),
            ],
            [
                'name' => 'Rian Pratama',
                'is_anonymous' => false,
                'study_program' => 'Teknik Komputer (D3)',
                'category' => 'Kewirausahaan',
                'message' => 'Apakah HIMADIKOM bisa membuka PO jaket hoddie atau merchandise resmi himpunan lagi? Banyak mahasiswa baru angkatan 2026 yang berminat membeli.',
                'status' => 'Diterima',
                'likes_count' => 14,
                'response' => 'Divisi KWU sedang menyiapkan katalog merchandise edisi terbaru 2026/2027. Informasi pemesanan akan segera diumumkan di Instagram resmi!',
                'created_at' => now()->subHours(6),
                'updated_at' => now()->subHours(6),
            ],
        ];

        foreach ($aspirations as $aspiration) {
            Aspiration::create($aspiration);
        }
    }
}
