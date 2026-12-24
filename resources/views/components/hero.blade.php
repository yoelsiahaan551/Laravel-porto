@props(['projects'])

@php
    $heroScenes = [
        [
            'cam' => 'CAM 01',
            'title' => 'Setan Panjang: Begu Ganjang',
            'image' => '/images/projects/setan-panjang-begu-ganjang.png',
            'coords' => 'KM_20 · HUTAN SUMATRA · CH.1',
            'lighting' => 'Horror Future',
            'slug' => 'setan-panjang-begu-ganjang',
        ],
        [
            'cam' => 'CAM 02',
            'title' => 'Stasiun Balige · Lobi Co-op',
            'image' => '/images/projects/setan-panjang-scene-2.png',
            'coords' => 'LOBI_STASIUN · 1–4 PEMAIN',
            'lighting' => 'Lobi Sore FX',
            'slug' => 'setan-panjang-begu-ganjang',
        ],
        [
            'cam' => 'CAM 03',
            'title' => 'Bersantai Sejenak · Toba',
            'image' => '/images/projects/roblox-sky-citadel.jpg',
            'coords' => 'EPSG:32647 · 2.640°N 98.831°E',
            'lighting' => 'Highland Sunset',
            'slug' => 'bersantai-sejenak-danau-toba',
        ],
    ];
@endphp

<section id="top" class="relative overflow-hidden pb-20 pt-10 sm:pt-16 lg:pb-28 lg:pt-20">
    {{-- Dual ambient radial glows --}}
    <div id="hero-glow-primary" class="pointer-events-none absolute -left-32 top-0 h-[440px] w-[440px] rounded-full bg-emerald-500/15 blur-[130px] transition-opacity duration-500"></div>
    <div id="hero-glow-secondary" class="pointer-events-none absolute -right-24 top-16 h-[460px] w-[460px] rounded-full bg-amber-500/15 blur-[130px] transition-opacity duration-500"></div>

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 lg:grid-cols-12 lg:gap-10 lg:px-8">
        {{-- Left Column: Narrative + Mode Switcher --}}
        <div class="lg:col-span-6">
            {{-- Interactive Discipline Mode Switcher --}}
            <div class="inline-flex flex-wrap items-center gap-1 rounded-full border border-white/10 bg-zinc-900/90 p-1 backdrop-blur-md">
                <button type="button" data-hero-mode="hybrid" aria-pressed="true" class="cursor-pointer rounded-full bg-white px-3.5 py-1.5 font-mono text-xs font-semibold text-zinc-950 shadow-sm transition">
                    Hybrid Creator
                </button>
                <button type="button" data-hero-mode="web" aria-pressed="false" class="cursor-pointer rounded-full px-3.5 py-1.5 font-mono text-xs font-medium text-zinc-400 transition hover:text-white">
                    Web &amp; GitHub
                </button>
                <button type="button" data-hero-mode="roblox" aria-pressed="false" class="cursor-pointer rounded-full px-3.5 py-1.5 font-mono text-xs font-medium text-zinc-400 transition hover:text-white">
                    Roblox Maps
                </button>
            </div>

            <h1 class="mt-7 font-display text-4xl font-bold leading-[1.06] tracking-tight text-white sm:text-5xl lg:text-[3.4rem]">
                Halo, saya <span class="text-white">Yoel Siahaan.</span><br>
                Pembuat
                <span class="bg-gradient-to-r from-emerald-300 via-emerald-400 to-teal-300 bg-clip-text text-transparent">Web Full-Stack</span>
                &amp;
                <span class="bg-gradient-to-r from-amber-300 via-orange-400 to-amber-200 bg-clip-text text-transparent">Map Game Roblox</span>.
            </h1>

            <p id="hero-dynamic-subtitle" class="mt-6 max-w-xl text-base leading-relaxed text-zinc-400 sm:text-lg">
                Merakit aplikasi web modern (Laravel, Next.js, Express) sekaligus membangun dunia 3D Roblox bernuansa lokal Indonesia—mulai dari horor co-op <span class="text-zinc-200 font-medium">Setan Panjang: Begu Ganjang</span> hingga map santai <span class="text-zinc-200 font-medium">Bersantai Sejenak</span> di Danau Toba.
            </p>

            {{-- Primary CTAs --}}
            <div class="mt-8 flex flex-wrap items-center gap-3.5">
                <a href="#projects" class="group inline-flex items-center gap-2.5 rounded-xl bg-gradient-to-r from-emerald-400 to-emerald-500 px-6 py-3.5 text-sm font-bold text-zinc-950 shadow-lg shadow-emerald-500/20 transition hover:brightness-110">
                    <span>Lihat Proyek Saya</span>
                    <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="https://www.roblox.com/games/97549284627010/Setan-Panjang-Begu-Ganjang" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2.5 rounded-xl border border-amber-400/35 bg-amber-500/10 px-5 py-3.5 text-sm font-semibold text-amber-200 transition hover:border-amber-400/70 hover:bg-amber-500/20">
                    <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                    <span>Main Setan Panjang ↗</span>
                </a>
                <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-zinc-900/80 px-5 py-3.5 text-sm font-semibold text-zinc-200 transition hover:border-white/35 hover:text-white">
                    <span>GitHub ↗</span>
                </a>
            </div>

            {{-- Signature Stack Pills --}}
            <div class="mt-10 border-t border-white/8 pt-6">
                <p class="font-mono text-[11px] uppercase tracking-widest text-zinc-500">Tech Stack &amp; Studio Tools</p>
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    @foreach (['Laravel 13', 'Next.js 16', 'Express.js', 'Tailwind CSS v4', 'Roblox Studio', 'Luau + Rojo'] as $pill)
                        <span class="rounded-lg border border-white/8 bg-zinc-900/70 px-3 py-1.5 font-mono text-xs text-zinc-300">
                            {{ $pill }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right Column: Interactive 3D Perspective Stage --}}
        <div class="perspective-stage lg:col-span-6">
            {{-- Stage 1: Roblox Studio Live 3D Map Viewport --}}
            <div id="hero-stage-roblox" data-tilt-card class="tilt-card glass-panel relative overflow-hidden rounded-3xl p-3 shadow-2xl shadow-black/70">
                {{-- Top Studio HUD bar --}}
                <div class="mb-3 flex items-center justify-between rounded-2xl border border-white/8 bg-zinc-950/90 px-4 py-2.5">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-2.5 w-2.5 rounded-full bg-amber-400 shadow-[0_0_10px_#F59E0B]"></span>
                        <span class="font-mono text-[11px] font-semibold tracking-wide text-zinc-200">ROBLOX STUDIO · @yoelaseli</span>
                    </div>
                    <div class="flex items-center gap-3 font-mono text-[11px]">
                        <span id="hero-viewport-lighting" class="text-amber-300">{{ $heroScenes[0]['lighting'] }}</span>
                        <span class="text-zinc-600">|</span>
                        <span class="text-emerald-400">Rojo Sync</span>
                    </div>
                </div>

                {{-- Main 3D Render Canvas --}}
                <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-zinc-950">
                    <img
                        id="hero-viewport-image"
                        src="{{ $heroScenes[0]['image'] }}"
                        alt="{{ $heroScenes[0]['title'] }}"
                        class="aspect-[16/10] w-full object-cover transition-opacity duration-200"
                    >
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-zinc-950/90 via-zinc-950/15 to-transparent"></div>

                    {{-- Viewport Crosshair & Coordinates Overlay --}}
                    <div class="pointer-events-none absolute left-3 top-3 rounded-lg border border-white/15 bg-zinc-950/75 px-2.5 py-1 font-mono text-[10px] text-zinc-300 backdrop-blur-md">
                        <span id="hero-viewport-coords">{{ $heroScenes[0]['coords'] }}</span>
                    </div>

                    {{-- Bottom Floating Info inside Viewport --}}
                    <div class="absolute inset-x-3 bottom-3 flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <p class="font-mono text-[10px] uppercase tracking-wider text-amber-300">Roblox Experience Showcase</p>
                            <h2 id="hero-viewport-title" class="font-display text-lg font-bold text-white sm:text-xl">
                                {{ $heroScenes[0]['title'] }}
                            </h2>
                        </div>
                        <button
                            id="hero-viewport-inspect"
                            type="button"
                            data-open-project="{{ $heroScenes[0]['slug'] }}"
                            class="cursor-pointer rounded-lg border border-white/15 bg-zinc-950/80 px-3 py-1.5 font-mono text-[11px] font-medium text-white backdrop-blur-md transition hover:border-amber-400/60 hover:text-amber-300"
                        >
                            Inspeksi Detail →
                        </button>
                    </div>
                </div>

                {{-- Interactive Map Camera Switcher Strip --}}
                <div class="mt-3 grid grid-cols-3 gap-2">
                    @foreach ($heroScenes as $index => $scene)
                        <button
                            type="button"
                            data-viewport-scene
                            data-scene-image="{{ $scene['image'] }}"
                            data-scene-title="{{ $scene['title'] }}"
                            data-scene-coords="{{ $scene['coords'] }}"
                            data-scene-lighting="{{ $scene['lighting'] }}"
                            data-scene-slug="{{ $scene['slug'] }}"
                            class="cursor-pointer rounded-xl border px-3 py-2 text-left transition {{ $index === 0 ? 'border-amber-400/80 bg-amber-500/15 text-amber-300' : 'border-white/10 bg-zinc-900/80 text-zinc-400 hover:border-white/20 hover:text-zinc-200' }}"
                        >
                            <div class="font-mono text-[10px] opacity-80">{{ $scene['cam'] }}</div>
                            <div class="truncate text-xs font-semibold">{{ $scene['title'] }}</div>
                        </button>
                    @endforeach
                </div>

                {{-- Floating GitHub & Roblox Bridge Status Chip --}}
                <div class="mt-3 flex items-center justify-between rounded-xl border border-emerald-400/20 bg-emerald-500/[0.07] px-3.5 py-2 font-mono text-[11px]">
                    <span class="flex items-center gap-2 text-emerald-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        github.com/yoelsiahaan551 · 14 Repos
                    </span>
                    <span class="text-zinc-400">Active Dev</span>
                </div>
            </div>

            {{-- Stage 2: Real GitHub Code & Stack Deck (Shown when Web Mode clicked) --}}
            <div id="hero-stage-web" data-tilt-card class="tilt-card glass-panel relative hidden overflow-hidden rounded-3xl p-4 shadow-2xl shadow-black/70">
                <div class="mb-3 flex items-center justify-between border-b border-white/8 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-rose-500/80"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/80"></span>
                        <span class="ml-2 font-mono text-xs text-zinc-400">yoelsiahaan551 / portfolio-stack.php</span>
                    </div>
                    <span class="rounded-md bg-emerald-500/15 px-2 py-0.5 font-mono text-[10px] text-emerald-300">GitHub Synced</span>
                </div>

                <pre class="overflow-x-auto rounded-2xl border border-white/8 bg-zinc-950 p-4 font-mono text-xs leading-6 text-zinc-300"><code><span class="text-emerald-400">$creator</span> = [
    <span class="text-amber-200">'name'</span>   =&gt; <span class="text-amber-200">'Yoel Siahaan'</span>,
    <span class="text-amber-200">'github'</span> =&gt; <span class="text-amber-200">'@yoelsiahaan551'</span>,
    <span class="text-amber-200">'web'</span>    =&gt; [<span class="text-sky-300">'Laravel'</span>, <span class="text-sky-300">'Next.js 16'</span>, <span class="text-sky-300">'Express'</span>, <span class="text-sky-300">'Tailwind v4'</span>],
    <span class="text-amber-200">'live'</span>   =&gt; [<span class="text-emerald-300">'BradkeryWeb'</span>, <span class="text-emerald-300">'PengaduanMasyarakat'</span>, <span class="text-emerald-300">'TicketWave'</span>],
    <span class="text-amber-200">'roblox'</span> =&gt; [<span class="text-amber-300">'Setan Panjang: Begu Ganjang'</span>, <span class="text-amber-300">'Bersantai Sejenak'</span>],
];</code></pre>

                <div class="mt-4 grid grid-cols-3 gap-3">
                    <div class="rounded-xl border border-white/8 bg-zinc-950/90 p-3">
                        <div class="font-mono text-[10px] text-zinc-500">GITHUB REPOS</div>
                        <div class="mt-1 font-display text-xl font-bold text-emerald-400">14 Public</div>
                    </div>
                    <div class="rounded-xl border border-white/8 bg-zinc-950/90 p-3">
                        <div class="font-mono text-[10px] text-zinc-500">LIVE VERCEL</div>
                        <div class="mt-1 font-display text-xl font-bold text-white">2 Web Apps</div>
                    </div>
                    <div class="rounded-xl border border-white/8 bg-zinc-950/90 p-3">
                        <div class="font-mono text-[10px] text-zinc-500">ROBLOX LUAU</div>
                        <div class="mt-1 font-display text-xl font-bold text-amber-300">2 Worlds</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
