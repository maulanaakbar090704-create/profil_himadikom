<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the Home page (Hero with center logo + About HIMADIKOM).
     */
    public function index(): View
    {
        $profile = $this->getProfileData();
        $divisions = $this->getDivisionsData();
        try {
            $recentAspirations = Aspiration::latest()->take(3)->get();
        } catch (\Throwable) {
            $recentAspirations = collect();
        }

        return view('home', compact('profile', 'divisions', 'recentAspirations'));
    }

    /**
     * Show the dedicated Profile page (Visi, Misi, Filosofi Logo, BPH).
     */
    public function profile(): View
    {
        $profile = $this->getProfileData();
        $leaders = $this->getLeadersData();

        return view('profile', compact('profile', 'leaders'));
    }

    /**
     * Show the dedicated Divisions page (6 Divisi Lengkap).
     */
    public function divisions(): View
    {
        $divisions = $this->getDivisionsData();

        return view('divisions', compact('divisions'));
    }

    /**
     * Show the dedicated Kotak Aspirasi page.
     */
    public function aspirations(): View
    {
        try {
            $aspirations = Aspiration::latest()->get();
        } catch (\Throwable) {
            $aspirations = collect();
        }

        return view('aspirations', compact('aspirations'));
    }

    /**
     * Profile data repository based on official AD/ART KBM HIMADIKOM.
     */
    private function getProfileData(): array
    {
        return [
            'name' => 'HIMADIKOM',
            'full_name' => 'Himpunan Mahasiswa Diploma Komputer',
            'faculty' => 'Sekolah Vokasi Universitas Pakuan',
            'cabinet' => 'Kabinet Sinergi Vokasi',
            'period' => '2026-2027',
            'tagline' => 'Sinergi, Inovasi, & Prestasi dalam Teknologi Vokasi',
            'description' => 'HIMADIKOM merupakan organisasi kemahasiswaan tingkat program studi di Sekolah Vokasi Universitas Pakuan yang menghimpun seluruh mahasiswa Diploma III Komputer (Manajemen Informatika dan Teknik Komputer). Bersifat HIMPUNAN KEPROFESIAN dengan senantiasa menjunjung tinggi nilai-nilai kekeluargaan.',
            'history' => 'HIMADIKOM dibentuk pada hari Senin, 7 Juli 2007 (07-07-2007) dengan angkatan pertama berjumlah 7 orang, dan diresmikan pada hari Sabtu, 13 Juni 2009. Menjadi pilar kemahasiswaan yang menyeimbangkan IPTEK dan IMTAQ.',
            'founded_date' => 'Senin, 7 Juli 2007',
            'inaugurated_date' => 'Sabtu, 13 Juni 2009',
            'nature' => 'Himpunan Keprofesian dengan Nilai Kekeluargaan',
            'tradition' => 'Jaket Himpunan wajib digunakan setiap tanggal 7 untuk memperingati dibentuknya HIMADIKOM',
            'vision' => 'Terwujudnya insan mahasiswa Diploma Komputer yang bertaqwa, cakap, berbudi luhur, berwawasan ilmiah, serta seimbang antara IPTEK dan IMTAQ demi kemajuan almamater dan bangsa.',
            'missions' => [
                'Menjalin persatuan, kesatuan, kerukunan, dan solidaritas antara mahasiswa Program Studi Diploma III Komputer dalam wadah Keluarga Besar Mahasiswa Universitas Pakuan.',
                'Bekerja sama meningkatkan usaha-usaha pembinaan dan pengembangan Ilmu Pengetahuan dan Teknologi Informasi (IPTEK).',
                'Mengembangkan daya pikir ilmiah dan membina kader bangsa yang cakap, bertanggung jawab, berbudi luhur, dan bertaqwa kepada Tuhan YME.',
                'Membina seluruh anggota HIMADIKOM agar responsif dan adaptif terhadap akselerasi kemajuan teknologi informasi modern.',
                'Membentuk anggota himpunan yang memiliki keseimbangan utuh antara IPTEK dan IMTAQ.',
            ],
            'core_values' => [
                [
                    'title' => 'Sinergi & Solidaritas',
                    'desc' => 'Menjalin persatuan dan ikatan kekeluargaan kokoh antar mahasiswa Diploma III Komputer.',
                    'icon' => 'users',
                ],
                [
                    'title' => 'Pengembangan IPTEK',
                    'desc' => 'Membina daya pikir ilmiah, keahlian teknis perangkat lunak, jaringan, dan riset teknologi terapan.',
                    'icon' => 'lightbulb',
                ],
                [
                    'title' => 'Keseimbangan IMTAQ',
                    'desc' => 'Membentuk kader bangsa yang berakhlak mulia, bertanggung jawab, dan berbudi pekerti luhur.',
                    'icon' => 'shield-check',
                ],
                [
                    'title' => 'Keprofesian & Loyalitas',
                    'desc' => 'Membangun dedikasi, integritas keprofesian, dan loyalitas terhadap kemajuan almamater.',
                    'icon' => 'award',
                ],
            ],
            'logo_elements' => [
                [
                    'title' => 'Segilima Bergaris Hitam',
                    'desc' => 'Melambangkan bahwa HIMADIKOM berada dan berkiprah teguh pada bidang pendidikan.',
                    'badge' => 'Pendidikan',
                ],
                [
                    'title' => '7 Mata Rantai',
                    'desc' => 'Angka istimewa keluarnya SK pembentukan pada 7 Juli 2007 (07-07-2007) dengan angkatan pertama berjumlah 7 orang mahasiswa.',
                    'badge' => '07-07-2007',
                ],
                [
                    'title' => '3 Bintang',
                    'desc' => 'Melambangkan pelopor generasi teknologi serta komitmen Tri Dharma Perguruan Tinggi.',
                    'badge' => 'Pelopor',
                ],
                [
                    'title' => 'Sinar Berwarna Kuning',
                    'desc' => 'Melambangkan pencerahan dan transfer ilmu pengetahuan dalam keluarga besar HIMADIKOM.',
                    'badge' => 'Pencerahan',
                ],
                [
                    'title' => 'Sinyal Menjurus ke Atas',
                    'desc' => 'Melambangkan bahwa HIMADIKOM akan senantiasa tumbuh dan lebih berkembang maju ke masa depan.',
                    'badge' => 'Pertumbuhan',
                ],
                [
                    'title' => 'Tulisan Sekolah Vokasi',
                    'desc' => 'Menunjukkan bahwa HIMADIKOM bernaung resmi di Sekolah Vokasi Universitas Pakuan.',
                    'badge' => 'SV UNPAK',
                ],
            ],
            'logo_meanings' => [
                [
                    'title' => 'Bentuk Segilima',
                    'desc' => 'Melambangkan bahwa HIMADIKOM berada pada bidang pendidikan.',
                ],
                [
                    'title' => '7 Mata Rantai',
                    'desc' => 'Melambangkan angka istimewa SK 7 Juli 2007 dan 7 orang mahasiswa angkatan pertama.',
                ],
                [
                    'title' => '3 Bintang Emas',
                    'desc' => 'Melambangkan pelopor dan komitmen pada Tri Dharma Perguruan Tinggi.',
                ],
                [
                    'title' => 'Sinar Kuning & Sinyal',
                    'desc' => 'Melambangkan pencerahan ilmu dan sinyal perkembangan HIMADIKOM ke masa depan.',
                ],
            ],
            'logo_colors' => [
                [
                    'name' => 'Hijau',
                    'hex' => '#2ecc71',
                    'meaning' => 'Ketenangan',
                    'desc' => 'Mengartikan ketenangan dan kedewasaan dalam berorganisasi.',
                ],
                [
                    'name' => 'Biru',
                    'hex' => '#020f24',
                    'meaning' => 'Kesejahteraan',
                    'desc' => 'Mengartikan kesejahteraan dan kedalaman intelektual.',
                ],
                [
                    'name' => 'Merah',
                    'hex' => '#e74c3c',
                    'meaning' => 'Kebenaran',
                    'desc' => 'Mengartikan keberanian dalam menjunjung tinggi kebenaran.',
                ],
                [
                    'name' => 'Kuning',
                    'hex' => '#f1c40f',
                    'meaning' => 'Pendidikan Bermanfaat',
                    'desc' => 'Mengartikan ilmu pengetahuan dan pendidikan yang membawa manfaat.',
                ],
                [
                    'name' => 'Hitam',
                    'hex' => '#1e272e',
                    'meaning' => 'Ketegasan',
                    'desc' => 'Melambangkan ketegasan sikap dan kedisiplinan prinsip.',
                ],
                [
                    'name' => 'Abu-abu',
                    'hex' => '#7f8c8d',
                    'meaning' => 'Pendirian',
                    'desc' => 'Mengartikan keteguhan hati dan ketetapan pendirian.',
                ],
            ],
            'attributes' => [
                [
                    'title' => 'Jaket Himpunan Lapisan 1',
                    'type' => 'Kemeja Lapangan Hijau (#2ecc71)',
                    'desc' => 'Digunakan untuk seluruh kegiatan di dalam kampus dan acara formal himpunan.',
                ],
                [
                    'title' => 'Jaket Himpunan Lapisan 2',
                    'type' => 'Raincoat Parasut Biru (#020f24)',
                    'desc' => 'Digunakan untuk mobilitas dan kegiatan di luar kampus.',
                ],
                [
                    'title' => 'Tradisi Tanggal 7',
                    'type' => 'Peringatan Hari Lahir',
                    'desc' => 'Seluruh anggota wajib mengenakan Jaket HIMADIKOM setiap tanggal 7 setiap bulan untuk memperingati berdirinya himpunan.',
                ],
                [
                    'title' => 'Bendera & Bet Resmi',
                    'type' => 'Atribut Resmi 6x6 cm & Bendera Hijau',
                    'desc' => 'Bet dipasang di lengan kiri atas almamater; bendera berlatar hijau 120x90 cm dengan lambang di tengahnya.',
                ],
            ],
            'cadre_activities' => [
                [
                    'name' => 'DIPLOMAT',
                    'full' => 'Pendidikan dan Pelatihan Organisasi Mahasiswa Diploma III Komputer',
                    'desc' => 'Kegiatan pengkaderisasian wajib bagi anggota baru untuk menanamkan nilai kepemimpinan dan kultur himpunan.',
                ],
                [
                    'name' => 'Pasca DIPLOMAT',
                    'full' => 'Pengabdian Masyarakat & Malam Keakraban (Makrab)',
                    'desc' => 'Implementasi Tri Dharma melalui aksi sosial nyata kepada masyarakat serta mempererat keakraban kader.',
                ],
                [
                    'name' => 'LDO',
                    'full' => 'Latihan Dasar Organisasi',
                    'desc' => 'Latihan dasar kepemimpinan dan manajemen program kerja khusus bagi jajaran pengurus HIMADIKOM.',
                ],
            ],
        ];
    }

    /**
     * Leaders data repository (Birokrasi & BPH Resmi HIMADIKOM).
     */
    private function getLeadersData(): array
    {
        $ketua = [
            'name' => 'Maulana Akbar',
            'role' => 'Ketua Himpunan 2026-2027',
            'short_role' => 'Ketua Himpunan',
            'nim' => '085024010',
            'program' => 'Manajemen Informatika',
            'quote' => 'Memimpin dengan keteladanan, mempererat solidaritas, dan menggerakkan inovasi teknologi vokasi terdepan.',
            'avatar' => asset('images/leaders/ketua_maulana_transparent.png'),
            'full_photo' => asset('images/leaders/ketua_maulana_transparent.png'),
            'official_pdh' => asset('images/leaders/ketua_maulana_transparent.png'),
            'badge' => 'Ketua Himpunan',
        ];

        $sekretaris = [
            [
                'name' => 'Asep Saefudin',
                'role' => 'Sekretaris Umum 1',
                'short_role' => 'Sekum 1',
                'nim' => '084025004',
                'program' => 'Teknik Komputer',
                'quote' => 'Tata kelola birokrasi tertib, persuratan digital presisi, dan sinergi administrasi kepengurusan.',
                'avatar' => asset('images/leaders/sekum_asep_transparent.png').'?v=2',
                'card_photo' => asset('images/leaders/sekum_asep_transparent.png').'?v=2',
                'official_pdh' => asset('images/leaders/sekum_asep_transparent.png').'?v=2',
                'badge' => 'Sekretaris Umum 1',
            ],
            [
                'name' => 'Lereta Lugina Fajrin',
                'role' => 'Sekretaris Umum 2',
                'short_role' => 'Sekum 2',
                'nim' => '084025011',
                'program' => 'Teknik Komputer',
                'quote' => 'Presisi dokumentasi notulensi, kearsipan berkas resmi terpadu, dan kelancaran alur informasi internal.',
                'avatar' => asset('images/leaders/sekum_lereta_transparent.png').'?v=1',
                'card_photo' => asset('images/leaders/sekum_lereta_transparent.png').'?v=1',
                'official_pdh' => asset('images/leaders/sekum_lereta_transparent.png').'?v=1',
                'badge' => 'Sekretaris Umum 2',
            ],
        ];

        $bendahara = [
            [
                'name' => 'M Raflie Alrifali',
                'role' => 'Bendahara Umum 1',
                'short_role' => 'Bedum 1',
                'nim' => '084024008',
                'program' => 'Teknik Komputer',
                'quote' => 'Akuntabilitas finansial, transparansi pembukuan, dan profesionalisme anggaran adalah pilar kepercayaan amanah himpunan.',
                'avatar' => asset('images/leaders/bendahara_raflie_portrait.png'),
                'card_photo' => asset('images/leaders/bendahara_raflie_card.png'),
                'official_pdh' => asset('images/leaders/bendahara_raflie_transparent.png'),
                'badge' => 'Bendahara Umum 1',
            ],
            [
                'name' => 'Julia Gysca Arnezza',
                'role' => 'Bendahara Umum 2',
                'short_role' => 'Bedum 2',
                'nim' => '084024007',
                'program' => 'Teknik Komputer',
                'quote' => 'Manajemen sirkulasi dana yang cermat dan berkeadilan untuk mendukung realisasi seluruh program kerja himpunan.',
                'avatar' => asset('images/leaders/bendahara_nezza_portrait.png'),
                'card_photo' => asset('images/leaders/bendahara_nezza_card.png'),
                'official_pdh' => asset('images/leaders/bendahara_nezza_transparent.png'),
                'badge' => 'Bendahara Umum 2',
            ],
        ];

        $kabid = [
            [
                'name' => 'Hamdan Slamet Riyadi',
                'role' => 'Kepala Bidang 1 (Umum)',
                'short_role' => 'Kabid 1',
                'bidang' => 'Bidang Umum',
                'nim' => '085024007',
                'program' => 'Manajemen Informatika',
                'badge' => 'Bidang Umum',
                'avatar' => asset('images/leaders/kabid_hamdan_transparent.png').'?v=1',
                'quote' => 'Mengkoordinasikan pilar pembinaan karakter organisasi, minat bakat, dan keilmuan akademik seluruh mahasiswa.',
                'divisions' => [
                    ['name' => 'Minat & Bakat', 'koor' => 'Adin', 'anggota' => ['Yuri']],
                    ['name' => 'Kaderisasi', 'koor' => 'Fajar', 'anggota' => ['Hapidh']],
                    ['name' => 'Akademik', 'koor' => 'M Fauzan Assajjad', 'anggota' => ['Fio']],
                ],
            ],
            [
                'name' => 'Rio Dwi Yulian',
                'role' => 'Kepala Bidang 2 (Keprofesian)',
                'short_role' => 'Kabid 2',
                'bidang' => 'Bidang Keprofesian',
                'nim' => '084024015',
                'program' => 'Teknik Komputer',
                'badge' => 'Bidang Keprofesian',
                'avatar' => asset('images/leaders/kabid_rio_transparent.png').'?v=1',
                'quote' => 'Membangun sinergi diplomasi kemitraan strategis eksternal dan memperluas corong transformasi informasi digital.',
                'divisions' => [
                    ['name' => 'Humas', 'koor' => 'Dandi', 'anggota' => ['Ragil', 'Eng']],
                    ['name' => 'Infokom', 'koor' => 'Azka', 'anggota' => ['Azriel', 'Daffa']],
                ],
            ],
        ];

        return [
            'ketua' => $ketua,
            'sekretaris' => $sekretaris,
            'bendahara' => $bendahara,
            'kabid' => $kabid,
            // Backwards compatibility for numeric array indexing
            0 => $ketua,
            1 => $sekretaris[0],
            2 => $sekretaris[1],
            3 => $bendahara[0],
            4 => $bendahara[1],
        ];
    }

    /**
     * Divisions data repository (Resmi HIMADIKOM SV Universitas Pakuan).
     */
    private function getDivisionsData(): array
    {
        return [
            [
                'id' => 'akademik',
                'name' => 'Divisi Akademik',
                'short_name' => 'Akademik',
                'badge' => 'Keilmuan & Riset IT',
                'color' => '#2ecc71',
                'tagline' => 'Eksplorasi Keilmuan, Peningkatan Kompetensi & Riset Terapan',
                'desc' => 'Divisi yang berfokus pada peningkatan kemampuan akademik dan keahlian teknis mahasiswa dalam bidang rekayasa perangkat lunak, AI, cloud computing, IoT, dan teknologi terapan vokasi.',
                'cover_photo' => asset('images/divisions/akademik_hd.png'),
                'duties' => [
                    'Menyelenggarakan workshop koding, bootcamp teknologi, dan sertifikasi keahlian IT.',
                    'Memfasilitasi riset ilmiah mahasiswa dan bimbingan kompetisi lomba nasional.',
                    'Mengelola Study Club Dikom (Web Dev, Mobile Apps, UI/UX, & Networking).',
                ],
                'highlight_proker' => ['Dikom Code Camp', 'Workshop AI & Laravel', 'Study Club Rutin'],
                'koordinator' => 'M Fauzan Assajjad',
                'members_count' => 2,
                'members' => [
                    [
                        'name' => 'M Fauzan Assajjad',
                        'role' => 'Koordinator Divisi Akademik',
                        'nim' => '084024002',
                        'program' => 'Teknik Komputer',
                        'photo' => asset('images/members/akademik_fauzan_transparent.png').'?v=1',
                    ],
                    [
                        'name' => 'Fio',
                        'role' => 'Staff Divisi Akademik',
                        'photo' => asset('images/members/akademik_member_1.png'),
                    ],
                ],
            ],
            [
                'id' => 'kaderisasi',
                'name' => 'Divisi Kaderisasi',
                'short_name' => 'Kaderisasi',
                'badge' => 'Regenerasi & Karakter',
                'color' => '#20bf6b',
                'tagline' => 'Membangun Karakter, Integritas, dan Loyalitas Regenerasi Kader',
                'desc' => 'Divisi yang bertanggung jawab terhadap sistem pembinaan karakter, penanaman nilai ideologi himpunan, pembekalan kepemimpinan, dan regenerasi kepengurusan HIMADIKOM.',
                'cover_photo' => asset('images/divisions/kaderisasi_hd.png'),
                'duties' => [
                    'Merancang dan memimpin prosesi kaderisasi resmi DIPLOMAT mahasiswa baru.',
                    'Menyelenggarakan Latihan Dasar Organisasi (LDO) dan upgrading pengurus.',
                    'Mempererat kohesi sosial, keakraban, dan kedisiplinan keluarga besar Dikom.',
                ],
                'highlight_proker' => ['DIPLOMAT 2026', 'Malam Keakraban (Makrab)', 'Latihan Dasar Organisasi (LDO)'],
                'koordinator' => 'Fajar',
                'members_count' => 2,
                'members' => [
                    [
                        'name' => 'Fajar',
                        'role' => 'Koordinator Divisi Kaderisasi',
                        'photo' => asset('images/members/kaderisasi_member_2.png'),
                    ],
                    [
                        'name' => 'Hapidh',
                        'role' => 'Staff Divisi Kaderisasi',
                        'photo' => asset('images/members/kaderisasi_member_1.png'),
                    ],
                ],
            ],
            [
                'id' => 'minat_bakat',
                'name' => 'Divisi Minat & Bakat',
                'short_name' => 'Minat & Bakat',
                'badge' => 'Sport, Seni & E-Sport',
                'color' => '#38ef7d',
                'tagline' => 'Wadah Penyaluran Bakat Olahraga, Seni, dan Prestasi E-Sport',
                'desc' => 'Divisi yang memfasilitasi dan mengasah potensi non-akademik mahasiswa di bidang olahraga fisik, kompetisi game elektronik kompetitif (E-Sport), dan ekspresi kesenian.',
                'cover_photo' => asset('images/divisions/minat_bakat_hd.png'),
                'duties' => [
                    'Menyelenggarakan turnamen kompetitif E-Sport bergengsi (MLBB, Valorant, PUBG).',
                    'Mengkoordinasikan latihan rutin olahraga futsal, basket, dan badminton.',
                    'Menyiapkan kontingen mahasiswa berprestasi untuk kejuaraan PORSENI kampus.',
                ],
                'highlight_proker' => ['Dikom Esports Championship', 'Sparring Day Futsal', 'Dikom Acoustic Session'],
                'koordinator' => 'Adin',
                'members_count' => 2,
                'members' => [
                    [
                        'name' => 'Adin',
                        'role' => 'Koordinator Divisi Minat & Bakat',
                        'photo' => asset('images/members/minat_bakat_member_2.png'),
                    ],
                    [
                        'name' => 'Yuri',
                        'role' => 'Staff Divisi Minat & Bakat',
                        'photo' => asset('images/members/minat_bakat_member_1.png'),
                    ],
                ],
            ],
            [
                'id' => 'infokom',
                'name' => 'Divisi Infokom (Informasi & Komunikasi)',
                'short_name' => 'Infokom',
                'badge' => 'Media, Kreatif & Desain',
                'color' => '#11998e',
                'tagline' => 'Corong Komunikasi, Kreativitas Desain & Citra Positif Himpunan',
                'desc' => 'Divisi sentral dalam pengelolaan media sosial resmi, branding visual, fotografi, videografi, dan perancangan portal informasi digital HIMADIKOM.',
                'cover_photo' => asset('images/divisions/infokom_hd.png'),
                'duties' => [
                    'Mengelola akun resmi Instagram @himadikom.unpak, TikTok, YouTube, dan Website.',
                    'Merancang feed, story, poster informasi kegiatan, serta bulletin tech edukatif.',
                    'Mendokumentasikan seluruh rangkaian kegiatan resmi dan momen berharga himpunan.',
                ],
                'highlight_proker' => ['Dikom Pods (Podcast)', 'Social Media Management', 'Bulletin Tech Vokasi'],
                'koordinator' => 'Azka',
                'members_count' => 3,
                'members' => [
                    [
                        'name' => 'Azka',
                        'role' => 'Koordinator Divisi Infokom',
                        'photo' => asset('images/members/infokom_member_2.png'),
                    ],
                    [
                        'name' => 'Azriel',
                        'role' => 'Staff Desain Grafis & Multimedia',
                        'photo' => asset('images/members/infokom_member_1.png'),
                    ],
                    [
                        'name' => 'Daffa',
                        'role' => 'Staff Web & Dokumentasi Visual',
                        'photo' => asset('images/members/infokom_member_3.png'),
                    ],
                ],
            ],
            [
                'id' => 'humas',
                'name' => 'Divisi Humas (Hubungan Masyarakat)',
                'short_name' => 'Humas',
                'badge' => 'Kemitraan & Diplomasi',
                'color' => '#00b894',
                'tagline' => 'Menjembatani Sinergi Antara Kampus, Industri, dan Jejaring Alumni',
                'desc' => 'Divisi yang bertugas membangun dan merawat hubungan diplomasi, kemitraan strategis dengan perusahaan industri IT ternama, ormawa eksternal kampus, dan alumni.',
                'cover_photo' => asset('images/divisions/humas_hd.png'),
                'duties' => [
                    'Menginisiasi kemitraan sponsorship, media partner, dan kolaborasi industri.',
                    'Menyelenggarakan Company Visit (kunjungan industri) ke tech unicorn terkemuka.',
                    'Mengelola database serta forum silaturahmi alumni Diploma Komputer SV Unpak.',
                ],
                'highlight_proker' => ['HIMADIKOM Goes to Industry', 'Alumni Sharing Session', 'Kunjungan Antar Himpunan'],
                'koordinator' => 'Dandi',
                'members_count' => 3,
                'members' => [
                    [
                        'name' => 'Dandi',
                        'role' => 'Koordinator Divisi Humas',
                        'photo' => asset('images/members/humas_member_2.png'),
                    ],
                    [
                        'name' => 'Ragil',
                        'role' => 'Staff Diplomasi Eksternal',
                        'photo' => asset('images/members/humas_member_1.png'),
                    ],
                    [
                        'name' => 'Eng',
                        'role' => 'Staff Jejaring Alumni & Kemitraan',
                        'photo' => asset('images/members/humas_member_3.png'),
                    ],
                ],
            ],
            [
                'id' => 'kesdanus',
                'name' => 'Divisi Kesejahteraan dan Danus',
                'short_name' => 'Kesdanus',
                'badge' => 'Bisnis & Kesejahteraan',
                'color' => '#ff7b00',
                'tagline' => 'Kemandirian Finansial Lewat Jiwa Technopreneur & Kesejahteraan Mahasiswa',
                'desc' => 'Divisi yang mengelola unit bisnis mandiri, pencarian dana usaha kreatif, merchandise resmi, serta advokasi kesejahteraan dan fasilitas bagi mahasiswa Diploma Komputer.',
                'cover_photo' => asset('images/divisions/kesdanus_hd.png'),
                'duties' => [
                    'Memproduksi dan memasarkan official merchandise resmi berkualitas HIMADIKOM.',
                    'Menyelenggarakan usaha mandiri dan stand kuliner kreatif pada event kampus.',
                    'Mewadahi advokasi kesejahteraan dan aspirasi finansial mahasiswa.',
                ],
                'highlight_proker' => ['Official Merch Himadikom Store', 'Food Fair Danus Kampus', 'Advokasi Kesejahteraan Mahasiswa'],
                'koordinator' => 'Anisa Tiara Dewi',
                'members_count' => 3,
                'members' => [
                    [
                        'name' => 'Anisa Tiara Dewi',
                        'role' => 'Koordinator Divisi Kesdanus',
                        'photo' => asset('images/members/kesdanus_member_2.png'),
                    ],
                    [
                        'name' => 'Daffa Maulana',
                        'role' => 'Staff Usaha Mandiri & Store',
                        'photo' => asset('images/members/kesdanus_member_1.png'),
                    ],
                    [
                        'name' => 'Yoga Pratama',
                        'role' => 'Staff Logistik & Kesejahteraan Anggota',
                        'photo' => asset('images/members/kesdanus_member_3.png'),
                    ],
                ],
            ],
        ];
    }
}
