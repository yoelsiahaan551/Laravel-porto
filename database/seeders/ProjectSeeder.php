<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'slug' => 'setan-panjang-begu-ganjang',
                'title' => 'Setan Panjang: Begu Ganjang',
                'subtitle' => 'Indonesian Co-op Survival Horror · Kereta Terakhir KM 20',
                'category' => 'roblox',
                'badge' => 'Roblox Horror · Published',
                'description' => 'Game horor survival co-op (1–4 pemain) bertema legenda urban Sumatra Utara. Gerbong keretamu terputus di tengah hutan gelap Kilometer 20—investigasi Pos KM 20, basement menara sinyal, dan labirin generator sambil bersembunyi dari sosok tinggi Begu Ganjang.',
                'challenge' => 'Membangun atmosfer horor lokal yang autentik (Stasiun Balige, hutan Sumatra, suara jangkrik & kejar-kejaran mencekam) dengan sinkronisasi party 1–4 pemain sekaligus menjaga FPS tetap halus di berbagai spesifikasi perangkat.',
                'solution' => 'Menggunakan arsitektur modular Luau + Rojo (`map-horor-roblox`), sistem lobby Stasiun Balige (`HorrorPartyPanel`), animasi khusus `BeguGanjangAnimService`, pengaturan grafik otomatis klien, stamina sprint, serta toko lentera eksklusif.',
                'image' => '/images/projects/setan-panjang-begu-ganjang.png',
                'preview_type' => 'image',
                'metrics' => [
                    ['label' => 'Mode Main', 'value' => '1–4 Co-op'],
                    ['label' => 'Chapter', 'value' => 'Ch.1 Live'],
                    ['label' => 'Arsitektur', 'value' => 'Rojo Luau'],
                    ['label' => 'Platform', 'value' => 'Roblox'],
                ],
                'tech_stack' => ['Roblox Studio', 'Luau', 'Rojo', 'Future Lighting', 'Co-op Horror'],
                'live_url' => 'https://www.roblox.com/games/97549284627010/Setan-Panjang-Begu-Ganjang',
                'secondary_url' => 'https://github.com/yoelsiahaan551/map-horor-roblox',
                'featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'bersantai-sejenak-danau-toba',
                'title' => 'Bersantai Sejenak',
                'subtitle' => 'Danau Toba & Pulau Samosir GIS Highland Chill Map',
                'category' => 'roblox',
                'badge' => 'Roblox Chill Map · Lake Toba',
                'description' => 'Map eksplorasi & bersantai bernuansa alam Danau Toba dan Pulau Samosir berskala masif (10.240 × 9.472 studs). Dilengkapi bianglala bercahaya, sistem memancing, menerbangkan layang-layang, angin dataran tinggi, serta pemutar 20 playlist musik santai.',
                'challenge' => 'Memetakan kontur geografis asli Danau Toba & Samosir ke skala Roblox dengan kepadatan pepohonan dan perumahan yang luas tanpa membuat performa klien turun.',
                'solution' => 'Membangun konverter koordinat UTM Zone 47N (`EPSG:32647`, 9.0 m/stud, eksagerasi vertikal 1.65x), sistem `DynamicFoliagePool`, partikel angin (`HighlandWindController`), kontroler layangan & pancing, serta `ChillMusicPlayer` bergaya frosted-slate.',
                'image' => null,
                'preview_type' => 'toba',
                'metrics' => [
                    ['label' => 'Skala Map', 'value' => '10.2K Studs'],
                    ['label' => 'Proyeksi', 'value' => 'UTM 47N'],
                    ['label' => 'Playlist', 'value' => '20 Tracks'],
                    ['label' => 'Aktivitas', 'value' => 'Fish & Kite'],
                ],
                'tech_stack' => ['Roblox Studio', 'Luau', 'GIS / EPSG:32647', 'Dynamic Foliage', 'Audio UI'],
                'live_url' => 'https://github.com/yoelsiahaan551/2-luau',
                'secondary_url' => 'https://www.roblox.com/users/4757974363/profile',
                'featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'bradkery-web',
                'title' => 'BradkeryWeb',
                'subtitle' => 'Full-Stack Artisan Bakery E-Commerce Web Application',
                'category' => 'web',
                'badge' => 'Full-Stack Web · Live Vercel',
                'description' => 'Aplikasi web toko roti modern full-stack dengan antarmuka interaktif berbasis Next.js 16, React 19, dan Framer Motion, didukung REST API Express 5 serta database MongoDB/Mongoose lengkap dengan autentikasi JWT.',
                'challenge' => 'Menghadirkan pengalaman katalog roti yang visual, responsif, dan mulus di animasi sambil memisahkan arsitektur frontend modern dan backend API secara bersih.',
                'solution' => 'Menggabungkan frontend Next.js + Tailwind CSS v4 + Framer Motion dengan backend Express 5, hashing password bcryptjs, serta token autentikasi JWT yang sudah terdeploy live di Vercel.',
                'image' => null,
                'preview_type' => 'commerce',
                'metrics' => [
                    ['label' => 'Status', 'value' => 'Live Prod'],
                    ['label' => 'Frontend', 'value' => 'Next.js 16'],
                    ['label' => 'Backend', 'value' => 'Express 5'],
                    ['label' => 'Database', 'value' => 'MongoDB'],
                ],
                'tech_stack' => ['Next.js 16', 'React 19', 'Tailwind v4', 'Framer Motion', 'Express & Mongoose'],
                'live_url' => 'https://bradkery-web.vercel.app',
                'secondary_url' => 'https://github.com/yoelsiahaan551/BradkeryWeb',
                'featured' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'pengaduan-masyarakat',
                'title' => 'Pengaduan Masyarakat',
                'subtitle' => 'Sistem Pelaporan Publik Multi-Platform & Backend API',
                'category' => 'web',
                'badge' => 'Full-Stack Web · Live Vercel',
                'description' => 'Platform layanan pengaduan masyarakat terintegrasi (Web, Mobile & REST API) agar warga dapat mengirim laporan disertai bukti foto, memantau progres penanganan, dan diverifikasi langsung oleh petugas.',
                'challenge' => 'Mengelola unggahan lampiran bukti gambar, otorisasi peran warga vs petugas, serta sinkronisasi data lintas antarmuka web dan mobile secara aman.',
                'solution' => 'Membangun REST API Express.js dengan upload file Multer, autentikasi JWT + bcryptjs, penyimpanan cloud Supabase & MySQL, serta UI responsif dengan animasi Framer Motion yang live di Vercel.',
                'image' => null,
                'preview_type' => 'dashboard',
                'metrics' => [
                    ['label' => 'Status', 'value' => 'Live Prod'],
                    ['label' => 'Platform', 'value' => 'Web + Mob'],
                    ['label' => 'Storage', 'value' => 'Supabase'],
                    ['label' => 'Auth', 'value' => 'JWT + Role'],
                ],
                'tech_stack' => ['Express.js', 'Supabase', 'MySQL', 'JWT & Multer', 'Framer Motion'],
                'live_url' => 'https://pangaduan-masyarakat.vercel.app',
                'secondary_url' => 'https://github.com/yoelsiahaan551/pangaduanMasyarakat',
                'featured' => false,
                'sort_order' => 4,
            ],
            [
                'slug' => 'ticketwave-fe',
                'title' => 'TicketWave',
                'subtitle' => 'Concert E-Ticketing Platform dengan QR Code & Live Scanner',
                'category' => 'web',
                'badge' => 'Web & Mobile · TypeScript',
                'description' => 'Aplikasi pemesanan tiket konser modern yang mendukung pembuatan e-ticket ber-QR Code otomatis serta pemindaian QR langsung di pintu masuk venue menggunakan kamera perangkat secara real-time.',
                'challenge' => 'Memastikan alur pemesanan tiket hingga validasi check-in QR di gerbang berjalan cepat, akurat, dan bebas bug lintas perangkat web maupun mobile.',
                'solution' => 'Mengembangkan frontend Next.js 16 + TypeScript + React Compiler dengan integrasi `qrcode` generator, `html5-qrcode` live scanner, serta unit test otomatis di jalur lib aplikasi.',
                'image' => null,
                'preview_type' => 'ticket',
                'metrics' => [
                    ['label' => 'Bahasa', 'value' => 'TypeScript'],
                    ['label' => 'Check-In', 'value' => 'Live QR'],
                    ['label' => 'Target', 'value' => 'Web + Mob'],
                    ['label' => 'Engine', 'value' => 'Next.js 16'],
                ],
                'tech_stack' => ['Next.js 16', 'TypeScript', 'Tailwind v4', 'QR Generator', 'HTML5 QR Scanner'],
                'live_url' => 'https://github.com/yoelsiahaan551/TicketWave-FE',
                'secondary_url' => null,
                'featured' => false,
                'sort_order' => 5,
            ],
            [
                'slug' => 'smartschool-perpustakaan',
                'title' => 'SmartSchool & Perpustakaan',
                'subtitle' => 'Suite Sistem Informasi Sekolah & Perpustakaan Digital',
                'category' => 'web',
                'badge' => 'Web Education · Next.js',
                'description' => 'Rangkaian aplikasi web pendidikan terdiri dari SmartSchool Frontend dan Sistem Perpustakaan Digital dengan autentikasi NextAuth, manajemen katalog & peminjaman buku MySQL, serta validasi skema ketat menggunakan Zod.',
                'challenge' => 'Menyederhanakan administrasi sekolah dan sirkulasi perpustakaan dalam antarmuka modern yang mudah dipahami siswa maupun pustakawan.',
                'solution' => 'Menerapkan Next.js App Router, Tailwind CSS v4, NextAuth session middleware, validasi input Zod, dan animasi transisi Framer Motion untuk pengalaman pengguna yang gesit.',
                'image' => null,
                'preview_type' => 'api',
                'metrics' => [
                    ['label' => 'Modul', 'value' => '2 Repos'],
                    ['label' => 'Auth', 'value' => 'NextAuth'],
                    ['label' => 'Validasi', 'value' => 'Zod v4'],
                    ['label' => 'Database', 'value' => 'MySQL'],
                ],
                'tech_stack' => ['Next.js 16', 'React 19', 'NextAuth', 'MySQL', 'Zod & Tailwind v4'],
                'live_url' => 'https://github.com/yoelsiahaan551/SmartSchool-frontend',
                'secondary_url' => 'https://github.com/yoelsiahaan551/Perpustakaan',
                'featured' => false,
                'sort_order' => 6,
            ],
        ];

        $validSlugs = array_column($projects, 'slug');
        Project::whereNotIn('slug', $validSlugs)->delete();

        foreach ($projects as $data) {
            Project::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
