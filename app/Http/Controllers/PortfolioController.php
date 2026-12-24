<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $projects = Project::query()->ordered()->get();

        $stats = [
            ['value' => '14+', 'label' => 'Public GitHub Repositories', 'accent' => 'emerald'],
            ['value' => '10K×9K', 'label' => 'Studs Skala Map Danau Toba', 'accent' => 'amber'],
            ['value' => '1–4 Co-op', 'label' => 'Begu Ganjang Survival Horror', 'accent' => 'amber'],
            ['value' => 'Full-Stack', 'label' => 'Laravel · Next.js · Express', 'accent' => 'emerald'],
        ];

        $skills = [
            'web' => [
                'title' => 'Web & Full-Stack Engineering',
                'tagline' => 'Dari aplikasi Laravel & Tailwind yang cepat hingga web modern Next.js, Express API, dan integrasi database MySQL/MongoDB/Supabase.',
                'accent' => 'emerald',
                'items' => [
                    ['name' => 'Laravel & Modern Frontend', 'level' => 94, 'detail' => 'Laravel Blade, Tailwind CSS v4, Next.js 16, React 19 & Framer Motion'],
                    ['name' => 'Backend REST API & Auth', 'level' => 92, 'detail' => 'Express.js, JWT, NextAuth, Zod Validation, Multer & Webhook Flow'],
                    ['name' => 'Database & Cloud Deploy', 'level' => 90, 'detail' => 'MySQL, MongoDB, SQLite, Supabase & Production Deploy (Vercel)'],
                    ['name' => 'Cross-Platform & QR Systems', 'level' => 88, 'detail' => 'React Native / Expo, E-Ticketing QR Generator & Live Scanner'],
                ],
            ],
            'roblox' => [
                'title' => 'Roblox Studio & Luau World-Building',
                'tagline' => 'Menciptakan dunia 3D bernuansa lokal Indonesia—dari horor mencekam Begu Ganjang hingga wisata santai Danau Toba berskala GIS nyata.',
                'accent' => 'amber',
                'items' => [
                    ['name' => 'Luau & Rojo Architecture', 'level' => 96, 'detail' => 'Modular Client/Server Services, Git-synced Rojo Workflow & Custom Systems'],
                    ['name' => '3D Map, Terrain & GIS Scale', 'level' => 95, 'detail' => 'UTM Coordinate Mapping (Danau Toba), Stasiun Balige & Pos KM 20'],
                    ['name' => 'Horror Atmosphere & Lighting', 'level' => 94, 'detail' => 'Future Lighting, Custom Anim Services, Soundscape Hutan & Auto Graphics'],
                    ['name' => 'Interactive Gameplay Systems', 'level' => 92, 'detail' => 'Co-op Party Lobby, Fishing, Kites, Bianglala FX & Chill Music Player'],
                ],
            ],
        ];

        $workflow = [
            [
                'step' => '01',
                'title' => 'Riset & Arsitektur',
                'web_note' => 'Desain UI responsif, struktur API & relasi database bersih.',
                'roblox_note' => 'Riset referensi lokasi nyata (Sumatra/Danau Toba), alur cerita & blockout.',
            ],
            [
                'step' => '02',
                'title' => 'Build & Scripting',
                'web_note' => 'Implementasi Laravel/Next.js, animasi halus & integrasi backend.',
                'roblox_note' => 'Modeling environment, Luau modular via Rojo, lighting & sistem interaksi.',
            ],
            [
                'step' => '03',
                'title' => 'Optimasi & Uji Coba',
                'web_note' => 'Validasi form, keamanan autentikasi & uji responsivitas desktop/mobile.',
                'roblox_note' => 'Dynamic Foliage Pooling, pengaturan grafik otomatis & playtest co-op.',
            ],
            [
                'step' => '04',
                'title' => 'Push, Publish & Update',
                'web_note' => 'Version control rapi di GitHub & deployment production siap pakai.',
                'roblox_note' => 'Publish Roblox Experience, iterasi Chapter lanjutan & update komunitas.',
            ],
        ];

        $recentInquiriesCount = Inquiry::query()->count();

        return view('portfolio.index', compact(
            'projects',
            'stats',
            'skills',
            'workflow',
            'recentInquiriesCount'
        ));
    }

    public function show(Project $project): JsonResponse
    {
        return response()->json([
            'project' => $project,
        ]);
    }
}
