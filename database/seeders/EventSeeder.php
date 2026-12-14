<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $catSeminar = Category::where('slug', 'seminar-webinar')->first();
        $catWorkshop = Category::where('slug', 'workshop-pelatihan')->first();
        $catIslamic = Category::where('slug', 'seni-budaya-keislaman')->first();
        $catCompetitions = Category::where('slug', 'kompetisi-lomba')->first();
        $catInformationSystem = Category::where('slug', 'sistem-informasi-teknologi')->first();
        $catSportsEsports = Category::where('slug', 'olahraga-esport')->first();
        $catExpoJobFair = Category::where('slug', 'expo-job-fair')->first();

        // 1. National Tech Summit 2026
        $event1 = Event::firstOrCreate(
            ['slug' => 'uinsi-national-tech-summit-2026'],
            [
                'category_id' => $catSeminar->id,
                'user_id' => $admin->id,
                'title' => 'UINSI National Tech Summit 2026: AI & Islamic Civilization',
                'description' => "Bergabunglah dalam konferensi teknologi tahunan terbesar di UINSI Samarinda yang mengangkat tema integrasi Artificial Intelligence dengan nilai-nilai peradaban Islam dan etika digital modern. Menghadirkan keynote speaker dari industri teknologi nasional, akademisi terkemuka, serta workshop interaktif bagi mahasiswa se-Kalimantan Timur.\n\nFasilitas Peserta:\n- E-Sertifikat Nasional ber-SKPI\n- Goodie Bag & Seminar Kit\n- Lunch & Coffee Break\n- Networking Session dengan praktisi AI",
                'short_description' => 'Konferensi teknologi tahunan terbesar di UINSI Samarinda membahas sinergi AI dan peradaban digital modern.',
                'poster' => null,
                'location_type' => 'hybrid',
                'location_name' => 'Auditorium 22 Dzulhijjah Kampus 2 UINSI Samarinda',
                'location_address' => 'Jl. H.A.M. Rifaddin, Harapan Baru, Loa Janan Ilir, Kota Samarinda, Kalimantan Timur 75131',
                'maps_url' => 'https://maps.google.com/?q=UINSI+Samarinda+Kampus+2',
                'meeting_link' => 'https://zoom.us/j/uinsi-tech-summit-2026',
                'start_date' => now()->addDays(14)->setTime(8, 30),
                'end_date' => now()->addDays(14)->setTime(16, 0),
                'registration_start' => now()->subDays(5),
                'registration_end' => now()->addDays(13),
                'organizer_name' => 'Dewan Eksekutif Mahasiswa (DEMA) UINSI Samarinda',
                'organizer_contact' => 'kontak@dema.uinsi.ac.id | 0812-3456-7890',
                'status' => 'published',
                'is_featured' => true,
            ]
        );

        TicketType::firstOrCreate(
            ['event_id' => $event1->id, 'name' => 'Mahasiswa UINSI (Free Pass)'],
            [
                'description' => 'Gratis khusus mahasiswa aktif UINSI Samarinda (Wajib verifikasi NIM). Akses penuh sesi hybrid.',
                'price' => 0,
                'quota' => 250,
                'remaining_quota' => 248,
                'max_tickets_per_order' => 1,
                'is_active' => true,
                'sales_start' => now()->subDays(5),
                'sales_end' => now()->addDays(13),
            ]
        );

        TicketType::firstOrCreate(
            ['event_id' => $event1->id, 'name' => 'Umum / Non-UINSI'],
            [
                'description' => 'Tiket reguler untuk mahasiswa luar kampus dan umum. Termasuk materi dan e-sertifikat.',
                'price' => 25000,
                'quota' => 100,
                'remaining_quota' => 99,
                'max_tickets_per_order' => 2,
                'is_active' => true,
                'sales_start' => now()->subDays(5),
                'sales_end' => now()->addDays(13),
            ]
        );

        TicketType::firstOrCreate(
            ['event_id' => $event1->id, 'name' => 'VIP Session + Exclusive Kit'],
            [
                'description' => 'Akses baris depan VIP, exclusive merchandise jacket, networking dinner bersama pembicara.',
                'price' => 75000,
                'quota' => 30,
                'remaining_quota' => 30,
                'max_tickets_per_order' => 1,
                'is_active' => true,
                'sales_start' => now()->subDays(5),
                'sales_end' => now()->addDays(12),
            ]
        );

        // 2. Workshop UI/UX & Modern Web
        $event2 = Event::firstOrCreate(
            ['slug' => 'workshop-uiux-modern-web-uinsi-2026'],
            [
                'category_id' => $catWorkshop->id,
                'user_id' => $admin->id,
                'title' => 'Bootcamp UI/UX & Modern Web Development dengan Tailwind CSS',
                'description' => 'Tingkatkan keterampilan desain produk digital Anda! Workshop intensif 2 hari yang memandu mahasiswa dari dasar User Interface (UI), wireframing di Figma, hingga implementasi front-end modern menggunakan Tailwind CSS dan Alpine.js.',
                'short_description' => 'Workshop intensif praktik langsung mendesain antarmuka modern dan coding web responsif.',
                'poster' => null,
                'location_type' => 'offline',
                'location_name' => 'Laboratorium Komputer Terpadu Gedung C Kampus 2 UINSI',
                'location_address' => 'Jl. H.A.M. Rifaddin, Kampus 2 UINSI Samarinda',
                'maps_url' => 'https://maps.google.com/?q=UINSI+Samarinda+Kampus+2',
                'meeting_link' => null,
                'start_date' => now()->addDays(20)->setTime(9, 0),
                'end_date' => now()->addDays(21)->setTime(15, 30),
                'registration_start' => now()->subDays(2),
                'registration_end' => now()->addDays(19),
                'organizer_name' => 'Himpunan Mahasiswa Program Studi (HMPS)',
                'organizer_contact' => 'hmps@uinsi.ac.id',
                'status' => 'published',
                'is_featured' => true,
            ]
        );

        TicketType::firstOrCreate(
            ['event_id' => $event2->id, 'name' => 'Free Pass Mahasiswa'],
            [
                'description' => 'Kapasitas terbatas 40 mahasiswa. Akses lab komputer dan instalasi software.',
                'price' => 0,
                'quota' => 40,
                'remaining_quota' => 39,
                'max_tickets_per_order' => 1,
                'is_active' => true,
                'sales_start' => now()->subDays(2),
                'sales_end' => now()->addDays(19),
            ]
        );

        // 3. MTQ & Syarhil Qur'an Tingkat Kampus
        $event3 = Event::firstOrCreate(
            ['slug' => 'mtq-syarhil-quran-uinsi-2026'],
            [
                'category_id' => $catIslamic->id,
                'user_id' => $admin->id,
                'title' => 'Musabaqah Tilawatil Qur\'an (MTQ) & Syarhil Qur\'an UINSI 2026',
                'description' => "Ajang tahunan pencarian bakat qari-qariah dan da'i muda mahasiswa UINSI Samarinda. Pemenang akan didelegasikan mewakili universitas pada ajang OASE dan MTQ Mahasiswa Nasional.",
                'short_description' => 'Festival lomba seni membaca dan memahami isi kandungan Al-Qur\'an tingkat universitas.',
                'poster' => null,
                'location_type' => 'offline',
                'location_name' => 'Masjid Kampus Sultan Aji Muhammad Sulaiman UINSI',
                'location_address' => 'Jl. H.A.M. Rifaddin, Kampus 2 UINSI Samarinda',
                'maps_url' => 'https://maps.google.com/?q=UINSI+Samarinda+Kampus+2',
                'meeting_link' => null,
                'start_date' => now()->addDays(28)->setTime(8, 0),
                'end_date' => now()->addDays(30)->setTime(17, 0),
                'registration_start' => now()->subDays(1),
                'registration_end' => now()->addDays(25),
                'organizer_name' => 'Unit Kegiatan Khusus (UKK) LPTQ UINSI',
                'organizer_contact' => 'lptq@uinsi.ac.id',
                'status' => 'published',
                'is_featured' => false,
            ]
        );

        TicketType::firstOrCreate(
            ['event_id' => $event3->id, 'name' => 'Pendaftaran Kafilah / Peserta (Gratis)'],
            [
                'description' => 'Pendaftaran resmi peserta cabang Tilawah, Tartil, Hifzhil, dan Syarhil Qur\'an.',
                'price' => 0,
                'quota' => 120,
                'remaining_quota' => 119,
                'max_tickets_per_order' => 1,
                'is_active' => true,
                'sales_start' => now()->subDays(1),
                'sales_end' => now()->addDays(25),
            ]
        );

        // 4. FinTech Syariah di IKN
        $event4 = Event::firstOrCreate(
            ['slug' => 'seminar-fintech-syariah-ikn-2026'],
            [
                'category_id' => $catSeminar->id,
                'user_id' => $admin->id,
                'title' => 'Seminar Nasional: Masa Depan Ekonomi & FinTech Syariah di Ibu Kota Nusantara',
                'description' => 'Diskusi strategis mengenai peran Kalimantan Timur dan IKN Nusantara sebagai episentrum ekonomi syariah baru di Asia Tenggara. Menghadirkan narasumber dari OJK Kalimantan Timur, Bank Indonesia, dan praktisi perbankan syariah.',
                'short_description' => 'Diskusi komprehensif mengupas peluang dan inovasi industri keuangan syariah menyambut IKN.',
                'poster' => null,
                'location_type' => 'hybrid',
                'location_name' => 'Auditorium FEBI UINSI Samarinda & Live Streaming',
                'location_address' => 'Gedung FEBI Kampus 2 UINSI Samarinda',
                'maps_url' => 'https://maps.google.com/?q=UINSI+Samarinda+Kampus+2',
                'meeting_link' => 'https://zoom.us/j/uinsi-fintech-ikn',
                'start_date' => now()->addDays(35)->setTime(9, 0),
                'end_date' => now()->addDays(35)->setTime(13, 0),
                'registration_start' => now(),
                'registration_end' => now()->addDays(34),
                'organizer_name' => 'Fakultas Ekonomi dan Bisnis Islam (FEBI)',
                'organizer_contact' => 'febi@uinsi.ac.id',
                'status' => 'published',
                'is_featured' => true,
            ]
        );

        TicketType::firstOrCreate(
            ['event_id' => $event4->id, 'name' => 'Mahasiswa Civitas Akademika'],
            [
                'description' => 'Akses gratis untuk mahasiswa, dosen, dan tendik UINSI.',
                'price' => 0,
                'quota' => 300,
                'remaining_quota' => 300,
                'max_tickets_per_order' => 1,
                'is_active' => true,
                'sales_start' => now(),
                'sales_end' => now()->addDays(34),
            ]
        );

        TicketType::firstOrCreate(
            ['event_id' => $event4->id, 'name' => 'Peserta Umum / Korporat'],
            [
                'description' => 'Akses seminar, seminar kit digital, dan sertifikat ber-SKP.',
                'price' => 35000,
                'quota' => 100,
                'remaining_quota' => 100,
                'max_tickets_per_order' => 2,
                'is_active' => true,
                'sales_start' => now(),
                'sales_end' => now()->addDays(34),
            ]
        );

        $this->createAdditionalEvent(
            $admin,
            $catIslamic,
            [
                'title' => 'Kajian Kampus: Menjaga Adab dan Amanah di Ruang Digital',
                'slug' => 'kajian-adab-amanah-ruang-digital-2026',
                'description' => "Kajian terbuka tentang adab bermedia, tanggung jawab menyebarkan informasi, dan menjaga amanah dalam kehidupan digital berdasarkan nilai-nilai Islam. Sesi dilanjutkan dengan diskusi bersama pemateri dan refleksi praktis bagi mahasiswa.\n\nPeserta akan mendapatkan:\n- E-sertifikat keikutsertaan\n- Ringkasan materi kajian\n- Sesi tanya jawab bersama pemateri",
                'short_description' => 'Membahas adab bermedia dan amanah dalam menggunakan teknologi dari perspektif Islam.',
                'location_type' => 'offline',
                'location_name' => 'Auditorium Kampus 2 UINSI Samarinda',
                'location_address' => 'Jl. H.A.M. Rifaddin, Kampus 2 UINSI Samarinda',
                'maps_url' => 'https://maps.google.com/?q=UINSI+Samarinda+Kampus+2',
                'meeting_link' => null,
                'start_date' => now()->addDays(8)->setTime(9, 0),
                'end_date' => now()->addDays(8)->setTime(12, 0),
                'registration_start' => now(),
                'registration_end' => now()->addDays(7),
                'organizer_name' => 'Lembaga Dakwah Kampus UINSI',
                'organizer_contact' => 'ldk@uinsi.ac.id',
                'status' => 'published',
                'is_featured' => true,
            ],
            [
                'name' => 'Peserta Mahasiswa',
                'description' => 'Tiket gratis untuk mahasiswa. Kuota terbatas.',
                'price' => 0,
                'quota' => 150,
                'remaining_quota' => 150,
                'max_tickets_per_order' => 1,
                'is_active' => true,
                'sales_start' => now(),
                'sales_end' => now()->addDays(7),
            ]
        );

        $this->createAdditionalEvent(
            $admin,
            $catIslamic,
            [
                'title' => 'Seminar Islam dan Kecerdasan Buatan: Etika, Ilmu, dan Kemaslahatan',
                'slug' => 'seminar-islam-etika-kecerdasan-buatan-2026',
                'description' => "Seminar lintas disiplin yang mengajak mahasiswa memahami perkembangan kecerdasan buatan melalui perspektif etika Islam, tanggung jawab keilmuan, dan kemaslahatan masyarakat. Sesi menghadirkan dialog akademisi bidang keislaman dan teknologi.\n\nAgenda:\n- Pengantar etika teknologi dan prinsip tanggung jawab\n- Diskusi pemanfaatan AI untuk pendidikan dan layanan masyarakat\n- Tanya jawab lintas bidang",
                'short_description' => 'Dialog akademisi keislaman dan teknologi tentang pemanfaatan AI yang bertanggung jawab.',
                'location_type' => 'hybrid',
                'location_name' => 'Gedung FEBI UINSI Samarinda & siaran daring',
                'location_address' => 'Kampus 2 UINSI Samarinda',
                'maps_url' => 'https://maps.google.com/?q=UINSI+Samarinda+Kampus+2',
                'meeting_link' => 'https://zoom.us/',
                'start_date' => now()->addDays(16)->setTime(9, 0),
                'end_date' => now()->addDays(16)->setTime(12, 30),
                'registration_start' => now(),
                'registration_end' => now()->addDays(15),
                'organizer_name' => 'Kolaborasi Fakultas Ushuluddin dan Fakultas Teknologi Informasi',
                'organizer_contact' => 'event@uinsi.ac.id',
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'name' => 'Tiket Mahasiswa',
                'description' => 'Akses seminar dan e-sertifikat untuk mahasiswa.',
                'price' => 0,
                'quota' => 180,
                'remaining_quota' => 180,
                'max_tickets_per_order' => 1,
                'is_active' => true,
                'sales_start' => now(),
                'sales_end' => now()->addDays(15),
            ]
        );

        $this->createAdditionalEvent(
            $admin,
            $catInformationSystem,
            [
                'title' => 'Seminar Sistem Informasi: Merancang Layanan Digital yang Berpusat pada Pengguna',
                'slug' => 'seminar-sistem-informasi-layanan-digital-2026',
                'description' => "Seminar praktis mengenai peran sistem informasi dalam meningkatkan kualitas layanan digital. Peserta akan mempelajari cara memahami kebutuhan pengguna, memetakan proses bisnis, dan menerjemahkannya menjadi solusi yang aman serta mudah digunakan.\n\nTopik utama:\n- Analisis kebutuhan dan pemodelan proses bisnis\n- Pengalaman pengguna pada layanan digital\n- Keamanan, tata kelola, dan kualitas data",
                'short_description' => 'Belajar merancang sistem informasi dan layanan digital yang aman, berguna, serta berpusat pada pengguna.',
                'location_type' => 'hybrid',
                'location_name' => 'Laboratorium Komputer Gedung C Kampus 2 UINSI',
                'location_address' => 'Kampus 2 UINSI Samarinda',
                'maps_url' => 'https://maps.google.com/?q=UINSI+Samarinda+Kampus+2',
                'meeting_link' => 'https://zoom.us/',
                'start_date' => now()->addDays(10)->setTime(9, 0),
                'end_date' => now()->addDays(10)->setTime(13, 0),
                'registration_start' => now(),
                'registration_end' => now()->addDays(9),
                'organizer_name' => 'Himpunan Mahasiswa Sistem Informasi UINSI',
                'organizer_contact' => 'hmps.si@uinsi.ac.id',
                'status' => 'published',
                'is_featured' => true,
            ],
            [
                'name' => 'Peserta Mahasiswa',
                'description' => 'Tiket gratis termasuk materi seminar dan e-sertifikat.',
                'price' => 0,
                'quota' => 120,
                'remaining_quota' => 120,
                'max_tickets_per_order' => 1,
                'is_active' => true,
                'sales_start' => now(),
                'sales_end' => now()->addDays(9),
            ]
        );

        $this->createAdditionalEvent(
            $admin,
            $catInformationSystem,
            [
                'title' => 'Workshop Analisis Data dan Dashboard untuk Pengambilan Keputusan',
                'slug' => 'workshop-analisis-data-dashboard-2026',
                'description' => "Workshop pengantar analisis data bagi mahasiswa Sistem Informasi dan peserta lintas program studi. Peserta berlatih membersihkan data, menyusun metrik sederhana, dan membuat dashboard yang membantu menyampaikan temuan secara jelas.\n\nPeserta disarankan membawa laptop. Dataset latihan dan materi akan disediakan panitia.",
                'short_description' => 'Praktik mengolah data dan membuat dashboard informatif untuk membantu pengambilan keputusan.',
                'location_type' => 'offline',
                'location_name' => 'Laboratorium Komputer Terpadu Gedung C Kampus 2 UINSI',
                'location_address' => 'Kampus 2 UINSI Samarinda',
                'maps_url' => 'https://maps.google.com/?q=UINSI+Samarinda+Kampus+2',
                'meeting_link' => null,
                'start_date' => now()->addDays(18)->setTime(9, 0),
                'end_date' => now()->addDays(18)->setTime(15, 0),
                'registration_start' => now(),
                'registration_end' => now()->addDays(17),
                'organizer_name' => 'Program Studi Sistem Informasi UINSI',
                'organizer_contact' => 'hmps.si@uinsi.ac.id',
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'name' => 'Peserta Workshop',
                'description' => 'Tiket workshop termasuk dataset latihan dan e-sertifikat.',
                'price' => 15000,
                'quota' => 60,
                'remaining_quota' => 60,
                'max_tickets_per_order' => 1,
                'is_active' => true,
                'sales_start' => now(),
                'sales_end' => now()->addDays(17),
            ]
        );

        $this->createAdditionalEvent(
            $admin,
            $catCompetitions,
            [
                'title' => 'Lomba Karya Tulis Ilmiah Mahasiswa UINSI 2026',
                'slug' => 'lomba-karya-tulis-ilmiah-uinsi-2026',
                'description' => "Kompetisi karya tulis ilmiah untuk mahasiswa yang ingin mengangkat solusi berbasis riset bagi tantangan masyarakat Kalimantan Timur.\n\nTahapan lomba:\n- Pendaftaran tim beranggotakan 2-3 mahasiswa\n- Seleksi proposal dan naskah final\n- Presentasi finalis di hadapan dewan juri\n\nFinalis memperoleh sertifikat dan kesempatan mempresentasikan risetnya di forum kampus.",
                'short_description' => 'Kompetisi riset mahasiswa dengan tema inovasi dan solusi untuk masyarakat Kalimantan Timur.',
                'location_type' => 'offline',
                'location_name' => 'Auditorium Kampus 2 UINSI Samarinda',
                'location_address' => 'Kampus 2 UINSI Samarinda',
                'maps_url' => 'https://maps.google.com/?q=UINSI+Samarinda+Kampus+2',
                'meeting_link' => null,
                'start_date' => now()->addDays(6)->setTime(8, 30),
                'end_date' => now()->addDays(6)->setTime(16, 0),
                'registration_start' => now(),
                'registration_end' => now()->addDays(5),
                'organizer_name' => 'Badan Eksekutif Mahasiswa UINSI Samarinda',
                'organizer_contact' => 'dema@uinsi.ac.id',
                'status' => 'published',
                'is_featured' => true,
            ],
            [
                'name' => 'Tim Peserta',
                'description' => 'Registrasi satu tim berisi 2-3 mahasiswa.',
                'price' => 0,
                'quota' => 40,
                'remaining_quota' => 40,
                'max_tickets_per_order' => 1,
                'is_active' => true,
                'sales_start' => now(),
                'sales_end' => now()->addDays(5),
            ]
        );

        $this->createAdditionalEvent(
            $admin,
            $catCompetitions,
            [
                'title' => 'Business Plan Competition: Wirausaha Muda Berdaya',
                'slug' => 'business-plan-competition-wirausaha-muda-2026',
                'description' => "Tantang ide bisnis tim Anda dalam kompetisi rencana usaha yang mendorong inovasi, dampak sosial, dan model bisnis berkelanjutan. Peserta akan mengikuti pengarahan, mengumpulkan pitch deck, dan mempresentasikan rencana usaha pada babak final.\n\nKompetisi terbuka untuk tim mahasiswa lintas program studi. Pitch deck dan presentasi disiapkan oleh peserta.",
                'short_description' => 'Ajang ide bisnis mahasiswa dengan sesi pitching, masukan praktisi, dan apresiasi bagi finalis.',
                'location_type' => 'hybrid',
                'location_name' => 'Gedung FEBI Kampus 2 UINSI Samarinda',
                'location_address' => 'Kampus 2 UINSI Samarinda',
                'maps_url' => 'https://maps.google.com/?q=UINSI+Samarinda+Kampus+2',
                'meeting_link' => 'https://zoom.us/',
                'start_date' => now()->addDays(13)->setTime(9, 0),
                'end_date' => now()->addDays(13)->setTime(15, 0),
                'registration_start' => now(),
                'registration_end' => now()->addDays(12),
                'organizer_name' => 'Fakultas Ekonomi dan Bisnis Islam UINSI',
                'organizer_contact' => 'febi@uinsi.ac.id',
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'name' => 'Tim Kompetisi',
                'description' => 'Registrasi satu tim mahasiswa untuk babak penyisihan.',
                'price' => 10000,
                'quota' => 30,
                'remaining_quota' => 30,
                'max_tickets_per_order' => 1,
                'is_active' => true,
                'sales_start' => now(),
                'sales_end' => now()->addDays(12),
            ]
        );

        $this->createAdditionalEvent(
            $admin,
            $catSportsEsports,
            [
                'title' => 'Liga Futsal Antar Fakultas UINSI 2026',
                'slug' => 'liga-futsal-antar-fakultas-uinsi-2026',
                'description' => "Turnamen futsal antarfakultas untuk mempererat kebersamaan dan menjunjung sportivitas. Setiap tim mengikuti fase grup dan babak gugur sesuai jadwal yang dibagikan panitia.\n\nKapten tim mendaftarkan skuad dan memastikan seluruh pemain membawa kartu identitas mahasiswa saat verifikasi.",
                'short_description' => 'Kompetisi futsal antarfakultas dengan fase grup, babak final, dan dukungan suporter kampus.',
                'location_type' => 'offline',
                'location_name' => 'Lapangan Futsal Kampus 2 UINSI Samarinda',
                'location_address' => 'Kampus 2 UINSI Samarinda',
                'maps_url' => 'https://maps.google.com/?q=UINSI+Samarinda+Kampus+2',
                'meeting_link' => null,
                'start_date' => now()->addDays(20)->setTime(8, 0),
                'end_date' => now()->addDays(20)->setTime(17, 0),
                'registration_start' => now(),
                'registration_end' => now()->addDays(18),
                'organizer_name' => 'Unit Kegiatan Mahasiswa Olahraga UINSI',
                'organizer_contact' => 'ukm.olahraga@uinsi.ac.id',
                'status' => 'published',
                'is_featured' => true,
            ],
            [
                'name' => 'Tim Futsal',
                'description' => 'Registrasi satu tim futsal antar fakultas.',
                'price' => 50000,
                'quota' => 16,
                'remaining_quota' => 16,
                'max_tickets_per_order' => 1,
                'is_active' => true,
                'sales_start' => now(),
                'sales_end' => now()->addDays(18),
            ]
        );

        $this->createAdditionalEvent(
            $admin,
            $catSportsEsports,
            [
                'title' => 'UINSI Esports Championship: Mobile Legends',
                'slug' => 'uinsi-esports-championship-mobile-legends-2026',
                'description' => "Turnamen esports Mobile Legends untuk mahasiswa UINSI. Tim peserta akan menjalani technical meeting, babak kualifikasi, dan pertandingan final dengan format yang diumumkan panitia.\n\nSetiap anggota tim wajib menggunakan akun sendiri dan mengikuti aturan pertandingan serta fair play.",
                'short_description' => 'Turnamen esports antarmahasiswa dengan babak kualifikasi dan final di area kampus.',
                'location_type' => 'hybrid',
                'location_name' => 'Student Center Kampus 2 UINSI Samarinda',
                'location_address' => 'Kampus 2 UINSI Samarinda',
                'maps_url' => 'https://maps.google.com/?q=UINSI+Samarinda+Kampus+2',
                'meeting_link' => null,
                'start_date' => now()->addDays(27)->setTime(9, 0),
                'end_date' => now()->addDays(27)->setTime(18, 0),
                'registration_start' => now(),
                'registration_end' => now()->addDays(25),
                'organizer_name' => 'Komunitas Esports Mahasiswa UINSI',
                'organizer_contact' => 'event@uinsi.ac.id',
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'name' => 'Tim Esports',
                'description' => 'Registrasi satu tim sesuai ketentuan jumlah pemain turnamen.',
                'price' => 25000,
                'quota' => 32,
                'remaining_quota' => 32,
                'max_tickets_per_order' => 1,
                'is_active' => true,
                'sales_start' => now(),
                'sales_end' => now()->addDays(25),
            ]
        );

        $this->createAdditionalEvent(
            $admin,
            $catExpoJobFair,
            [
                'title' => 'UINSI Career & Internship Fair 2026',
                'slug' => 'uinsi-career-internship-fair-2026',
                'description' => "Temukan peluang magang dan karier melalui pameran perusahaan, sesi berbagi profesi, dan konsultasi persiapan kerja. Peserta dapat mengenal kebutuhan rekrutmen, meninjau jalur karier, serta menyiapkan CV untuk dibawa saat berkunjung.\n\nPeriksa jadwal sesi dan persyaratan lowongan yang disampaikan masing-masing mitra.",
                'short_description' => 'Bursa karier dan magang dengan sesi perusahaan, informasi rekrutmen, dan konsultasi karier.',
                'location_type' => 'offline',
                'location_name' => 'Auditorium Utama Kampus 2 UINSI Samarinda',
                'location_address' => 'Kampus 2 UINSI Samarinda',
                'maps_url' => 'https://maps.google.com/?q=UINSI+Samarinda+Kampus+2',
                'meeting_link' => null,
                'start_date' => now()->addDays(34)->setTime(9, 0),
                'end_date' => now()->addDays(34)->setTime(16, 0),
                'registration_start' => now(),
                'registration_end' => now()->addDays(33),
                'organizer_name' => 'Pusat Pengembangan Karier UINSI Samarinda',
                'organizer_contact' => 'career@uinsi.ac.id',
                'status' => 'published',
                'is_featured' => true,
            ],
            [
                'name' => 'Pengunjung Mahasiswa',
                'description' => 'Akses gratis ke area pameran dan sesi karier.',
                'price' => 0,
                'quota' => 300,
                'remaining_quota' => 300,
                'max_tickets_per_order' => 1,
                'is_active' => true,
                'sales_start' => now(),
                'sales_end' => now()->addDays(33),
            ]
        );

        $this->createAdditionalEvent(
            $admin,
            $catExpoJobFair,
            [
                'title' => 'Expo Inovasi dan Kewirausahaan Mahasiswa',
                'slug' => 'expo-inovasi-kewirausahaan-mahasiswa-2026',
                'description' => "Pameran karya dan produk mahasiswa yang mempertemukan komunitas kampus, calon pengguna, serta pelaku usaha lokal. Pengunjung dapat melihat demonstrasi prototipe, mencicipi produk, dan berdiskusi langsung dengan tim pengembang.\n\nMahasiswa yang ingin membuka booth dapat mengikuti proses seleksi dan membawa perlengkapan demonstrasi masing-masing.",
                'short_description' => 'Pameran prototipe, produk kreatif, dan ide usaha mahasiswa untuk komunitas kampus.',
                'location_type' => 'offline',
                'location_name' => 'Plaza Kampus 2 UINSI Samarinda',
                'location_address' => 'Kampus 2 UINSI Samarinda',
                'maps_url' => 'https://maps.google.com/?q=UINSI+Samarinda+Kampus+2',
                'meeting_link' => null,
                'start_date' => now()->addDays(41)->setTime(9, 0),
                'end_date' => now()->addDays(41)->setTime(16, 0),
                'registration_start' => now(),
                'registration_end' => now()->addDays(39),
                'organizer_name' => 'Inkubator Bisnis dan HMPS UINSI Samarinda',
                'organizer_contact' => 'expo@uinsi.ac.id',
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'name' => 'Pengunjung Expo',
                'description' => 'Akses gratis ke area expo dan seluruh booth terbuka.',
                'price' => 0,
                'quota' => 250,
                'remaining_quota' => 250,
                'max_tickets_per_order' => 1,
                'is_active' => true,
                'sales_start' => now(),
                'sales_end' => now()->addDays(39),
            ]
        );
    }

    /**
     * Add an idempotent sample event with its ticket type.
     *
     * @param  array<string, mixed>  $eventAttributes
     * @param  array<string, mixed>  $ticketAttributes
     */
    private function createAdditionalEvent(
        User $admin,
        ?Category $category,
        array $eventAttributes,
        array $ticketAttributes
    ): void {
        if (! $category) {
            return;
        }

        $event = Event::firstOrCreate(
            ['slug' => $eventAttributes['slug']],
            array_merge($eventAttributes, [
                'category_id' => $category->id,
                'user_id' => $admin->id,
            ])
        );

        TicketType::firstOrCreate(
            ['event_id' => $event->id, 'name' => $ticketAttributes['name']],
            $ticketAttributes
        );
    }
}
