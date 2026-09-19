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
        $recentPrograms = array_slice($this->getProgramsData(), 0, 3);
        try {
            $recentAspirations = Aspiration::latest()->take(3)->get();
        } catch (\Throwable) {
            $recentAspirations = collect();
        }

        return view('home', compact('profile', 'divisions', 'recentPrograms', 'recentAspirations'));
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
     * Show the dedicated Program Kerja (Proker) page.
     */
    public function programs(): View
    {
        $programs = $this->getProgramsData();
        $divisions = $this->getDivisionsData();

        return view('programs', compact('programs', 'divisions'));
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
            'period' => '2026/2027',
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
     * Leaders data repository.
     */
    private function getLeadersData(): array
    {
        return [
            [
                'name' => 'Muhammad Rizky Pratama',
                'role' => 'Ketua Himpunan',
                'nim' => '065123001',
                'program' => 'Manajemen Informatika',
                'quote' => 'Memimpin dengan teladan, berkarya dengan nurani dan teknologi.',
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80',
            ],
            [
                'name' => 'Fadhil Aditya Rahman',
                'role' => 'Wakil Ketua Himpunan',
                'nim' => '065123015',
                'program' => 'Teknik Komputer',
                'quote' => 'Sinergi tanpa batas demi kemajuan bersama Diploma Komputer.',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80',
            ],
            [
                'name' => 'Aulia Rahmadani',
                'role' => 'Sekretaris Umum',
                'nim' => '065123042',
                'program' => 'Manajemen Informatika',
                'quote' => 'Tata kelola tertib menghasilkan gerak organisasi yang terarah.',
                'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=400&q=80',
            ],
            [
                'name' => 'Nabila Putri Azzahra',
                'role' => 'Bendahara Umum',
                'nim' => '065123089',
                'program' => 'Manajemen Informatika',
                'quote' => 'Transparansi dan akuntabilitas adalah kunci kepercayaan amanah.',
                'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=400&q=80',
            ],
        ];
    }

    /**
     * Divisions data repository.
     */
    private function getDivisionsData(): array
    {
        return [
            [
                'id' => 'litbang',
                'name' => 'Litbang (Pendidikan & Riset Teknologi)',
                'short_name' => 'Litbang',
                'badge' => 'Teknologi & Riset',
                'color' => '#2ecc71',
                'tagline' => 'Eksplorasi Teknologi Terdepan & Penguatan Skill Koding',
                'desc' => 'Divisi yang berfokus pada peningkatan kemampuan akademik dan keahlian teknis mahasiswa dalam bidang rekayasa perangkat lunak, AI, cloud computing, IoT, dan jaringan.',
                'duties' => [
                    'Menyelenggarakan workshop, bootcamp, dan sertifikasi keahlian IT.',
                    'Memfasilitasi riset mahasiswa dan kompetisi teknologi tingkat regional/nasional.',
                    'Mengelola Study Club (Web Dev, Mobile Dev, UI/UX, & Networking).',
                ],
                'highlight_proker' => ['Dikom Code Camp', 'Workshop AI & Laravel', 'Study Club Rutin'],
                'koordinator' => 'Dimas Arya Saputra',
            ],
            [
                'id' => 'kominfo',
                'name' => 'Kominfo (Media & Informasi Kreatif)',
                'short_name' => 'Kominfo',
                'badge' => 'Media & Branding',
                'color' => '#38ef7d',
                'tagline' => 'Corong Komunikasi, Kreativitas Desain & Citra Positif Himpunan',
                'desc' => 'Divisi garda depan dalam publikasi informasi, pengelolaan media sosial, dokumentasi multimedia, dan perancangan aset visual kreatif organisasi.',
                'duties' => [
                    'Mengelola kanal resmi media sosial (Instagram, TikTok, YouTube, Website).',
                    'Membuat konten edukatif seputar tren dunia teknologi dan info akademik.',
                    'Mendokumentasikan seluruh rangkaian kegiatan resmi HIMADIKOM.',
                ],
                'highlight_proker' => ['Dikom Pods (Podcast)', 'Social Media Management', 'Bulletin Tech Vokasi'],
                'koordinator' => 'Salsabila Jasmine',
            ],
            [
                'id' => 'humas',
                'name' => 'Humas (Hubungan Masyarakat & Eksternal)',
                'short_name' => 'Humas',
                'badge' => 'Kemitraan & Relasi',
                'color' => '#11998e',
                'tagline' => 'Menjembatani Sinergi Antara Kampus, Industri, dan Masyarakat',
                'desc' => 'Divisi yang bertugas membangun dan merawat hubungan diplomasi, kemitraan strategis dengan perusahaan industri IT, organisasi eksternal kampus, dan jejaring alumni.',
                'duties' => [
                    'Menginisiasi kerja sama kemitraan sponsorship dan media partner.',
                    'Menyelenggarakan Company Visit (kunjungan industri) ke tech company ternama.',
                    'Mengelola database dan silaturahmi alumni Diploma Komputer SV Unpak.',
                ],
                'highlight_proker' => ['HIMADIKOM Goes to Industry', 'Alumni Sharing Session', 'Kunjungan Antar Himpunan'],
                'koordinator' => 'Bintang Mahendra',
            ],
            [
                'id' => 'mikat',
                'name' => 'Mikat (Minat & Bakat Mahasiswa)',
                'short_name' => 'Mikat',
                'badge' => 'Esports & Sport',
                'color' => '#2ecc71',
                'tagline' => 'Wadah Penyaluran Bakat Olahraga, Seni, dan E-Sport',
                'desc' => 'Divisi yang memfasilitasi dan mengasah potensi non-akademik mahasiswa di bidang olahraga fisik, kompetisi game elektronik (E-Sport), dan seni pertunjukan.',
                'duties' => [
                    'Menyelenggarakan turnamen kompetitif E-Sport (MLBB, Valorant, PUBG).',
                    'Mengkoordinasikan latihan rutin futsal, badminton, dan basket.',
                    'Menyiapkan kontingen mahasiswa untuk kejuaraan PORSENI kampus.',
                ],
                'highlight_proker' => ['Dikom Esports Championship', 'Sparring Day Futsal', 'Dikom Acoustic Session'],
                'koordinator' => 'Gilang Ramadhan',
            ],
            [
                'id' => 'kwu',
                'name' => 'Kewirausahaan (KWU & Bisnis Kreatif)',
                'short_name' => 'KWU',
                'badge' => 'Bisnis & Danus',
                'color' => '#00b894',
                'tagline' => 'Menciptakan Kemandirian Finansial Lewat Jiwa Technopreneur',
                'desc' => 'Divisi yang mengelola unit bisnis kreatif, pencarian dana usaha mandiri (danus), serta mengasah mental wirausaha digital mahasiswa Diploma Komputer.',
                'duties' => [
                    'Memproduksi dan memasarkan official merchandise resmi HIMADIKOM.',
                    'Menyediakan layanan percetakan, merchandise custom, dan konsumsi event.',
                    'Mengadakan webinar seputar technopreneurship dan digital business.',
                ],
                'highlight_proker' => ['Official Merch Himadikom Store', 'Food Fair Danus', 'Webinar Technopreneur'],
                'koordinator' => 'Anisa Tiara Dewi',
            ],
            [
                'id' => 'psda',
                'name' => 'PSDA (Pengembangan Sumber Daya Anggota)',
                'short_name' => 'PSDA',
                'badge' => 'Kaderisasi & SDM',
                'color' => '#20bf6b',
                'tagline' => 'Membangun Karakter, Integritas, dan Solidaritas Kader',
                'desc' => 'Divisi yang bertanggung jawab dalam proses kaderisasi, upgrading kepengurusan, pelatihan kepemimpinan, dan menjaga keharmonisan internal pengurus serta anggota.',
                'duties' => [
                    'Menyelenggarakan LDKM (Latihan Dasar Kepemimpinan Mahasiswa).',
                    'Mengadakan Upgrading Pengurus dan Malam Keakraban (Makrab).',
                    'Melakukan evaluasi berkala kinerja dan kesehatan organisasi.',
                ],
                'highlight_proker' => ['LDKM Komputer', 'Malam Keakraban (Makrab)', 'Upgrading Internal BPH'],
                'koordinator' => 'Kevin Alamsyah',
            ],
        ];
    }

    /**
     * Programs data repository.
     */
    private function getProgramsData(): array
    {
        return [
            [
                'title' => 'DIKOM IT FESTIVAL 2026',
                'division' => 'litbang',
                'division_name' => 'Litbang & Humas',
                'category' => 'Seminar & Kompetisi Nasional',
                'status' => 'Akan Datang',
                'date' => '15-17 Oktober 2026',
                'location' => 'Auditorium Vokasi Unpak & Hybrid',
                'description' => 'Pekan teknologi akbar tahunan HIMADIKOM yang menghadirkan Seminar Nasional AI, Hackathon Coding 24 Jam, serta Expo Karya Inovasi Mahasiswa.',
                'progress' => 65,
                'target' => 'Mahasiswa se-Indonesia',
                'badge_color' => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
            ],
            [
                'title' => 'Fullstack Web & Mobile Bootcamp',
                'division' => 'litbang',
                'division_name' => 'Litbang',
                'category' => 'Pelatihan & Workshop',
                'status' => 'Sedang Berjalan',
                'date' => 'Setiap Sabtu (Bulan September - Oktober)',
                'location' => 'Lab Komputer Vokasi 02',
                'description' => 'Program intensif pembelajaran praktis membuat aplikasi modern menggunakan Laravel, Tailwind CSS, dan REST API bersama mentor senior.',
                'progress' => 40,
                'target' => 'Anggota & Mahasiswa Baru',
                'badge_color' => 'bg-cyan-500/20 text-cyan-400 border-cyan-500/30',
            ],
            [
                'title' => 'HIMADIKOM Goes to Industry',
                'division' => 'humas',
                'division_name' => 'Humas',
                'category' => 'Kunjungan Industri',
                'status' => 'Akan Datang',
                'date' => '12 November 2026',
                'location' => 'Unicorn Tech Hub Jakarta',
                'description' => 'Kunjungan studi lapangan langsung ke kantor startup teknologi dan data center terkemuka untuk memahami budaya kerja engineer profesional.',
                'progress' => 50,
                'target' => 'Mahasiswa Tingkat Akhir',
                'badge_color' => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
            ],
            [
                'title' => 'Dikom Esports Championship Season 4',
                'division' => 'mikat',
                'division_name' => 'Mikat',
                'category' => 'Turnamen E-Sport',
                'status' => 'Akan Datang',
                'date' => '5-7 Desember 2026',
                'location' => 'Online & Main Stage SV Unpak',
                'description' => 'Ajang pertarungan kompetitif bergengsi game Mobile Legends dan Valorant antar universitas dan sekolah se-Bogor Raya berhadiah total jutaan rupiah.',
                'progress' => 30,
                'target' => 'Pelajar & Mahasiswa',
                'badge_color' => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
            ],
            [
                'title' => 'LDKM & Makrab Mahasiswa Komputer',
                'division' => 'psda',
                'division_name' => 'PSDA',
                'category' => 'Kaderisasi & Keakraban',
                'status' => 'Terlaksana',
                'date' => '18-19 Agustus 2026',
                'location' => 'Villa Alam Puncak, Bogor',
                'description' => 'Latihan dasar kepemimpinan dan malam keakraban bersama mahasiswa baru untuk menumbuhkan rasa memiliki, kepemimpinan, dan solidaritas keluarga besar Dikom.',
                'progress' => 100,
                'target' => 'Mahasiswa Baru Angkatan 2026',
                'badge_color' => 'bg-teal-500/20 text-teal-400 border-teal-500/30',
            ],
            [
                'title' => 'Himadikom Official Merch Drop 2026',
                'division' => 'kwu',
                'division_name' => 'KWU',
                'category' => 'Kewirausahaan',
                'status' => 'Sedang Berjalan',
                'date' => '10 September - 5 Oktober 2026',
                'location' => 'Himadikom Store & Online Store',
                'description' => 'Pre-order jaket varsity, t-shirt eksklusif bertema IT, lanyard, keychain, dan stiker hologram resmi HIMADIKOM edisi terbatas.',
                'progress' => 75,
                'target' => 'Seluruh Civitas Vokasi',
                'badge_color' => 'bg-cyan-500/20 text-cyan-400 border-cyan-500/30',
            ],
        ];
    }
}
