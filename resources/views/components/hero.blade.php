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

<section id="top" class="relative overflow-hidden pb-16 pt-10 sm:pt-14 lg:pb-24 lg:pt-16">
    {{-- Soft drifting warm sunlight washes --}}
    <div class="animate-ambient-drift pointer-events-none absolute -left-24 top-0 h-[420px] w-[420px] rounded-full bg-[#D8B899]/28 blur-[120px]"></div>
    <div class="animate-ambient-drift pointer-events-none absolute -right-20 top-20 h-[440px] w-[440px] rounded-full bg-[#C78F65]/20 blur-[130px]" style="animation-delay: -4s;"></div>

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 lg:grid-cols-12 lg:gap-10 lg:px-8">
        {{-- Left Column: Editorial Headline & Controls --}}
        <div class="lg:col-span-7">
            {{-- Interactive Stage Switcher --}}
            <div class="hero-enter-1 inline-flex flex-wrap items-center gap-1 rounded-full border border-[#DFD3C3] bg-[#EFE8DC] p-1">
                <button type="button" data-hero-mode="profile" aria-pressed="true" class="cursor-pointer rounded-full bg-[#261B15] px-4 py-1.5 font-mono text-[11px] font-semibold text-[#F7F3EC] shadow-sm transition">
                    🐮 Perkenalan
                </button>
                <button type="button" data-hero-mode="roblox" aria-pressed="false" class="cursor-pointer rounded-full px-4 py-1.5 font-mono text-[11px] font-medium text-[#6E5A4B] transition hover:text-[#261B15]">
                    🎮 Roblox Maps
                </button>
                <button type="button" data-hero-mode="web" aria-pressed="false" class="cursor-pointer rounded-full px-4 py-1.5 font-mono text-[11px] font-medium text-[#6E5A4B] transition hover:text-[#261B15]">
                    💻 Web &amp; GitHub
                </button>
            </div>

            <p class="hero-enter-1 mt-7 font-mono text-xs uppercase tracking-[0.18em] text-[#A85D34]">
                Halo, saya Yoel Siahaan · Indonesia <span class="animate-cow-wiggle">🐄</span> ✨
            </p>

            <h1 class="hero-enter-2 mt-3 font-serif text-5xl font-normal leading-[1.03] tracking-tight text-[#261B15] sm:text-6xl lg:text-[4.3rem]">
                Merancang <span class="italic text-[#A85D34]">Web Modern</span> &amp; <span class="italic text-[#A85D34]">Dunia 3D Roblox</span> dengan Presisi.
            </h1>

            <p id="hero-dynamic-subtitle" class="hero-enter-3 mt-6 max-w-xl text-base leading-relaxed text-[#5E4B3E] sm:text-[1.05rem]">
                Merakit aplikasi web full-stack (Laravel, Next.js, Express) sekaligus membangun dunia 3D Roblox bernuansa lokal Indonesia—mulai dari horor co-op <span class="font-semibold text-[#261B15]">Setan Panjang: Begu Ganjang</span> hingga map santai <span class="font-semibold text-[#261B15]">Bersantai Sejenak</span> di Danau Toba.
            </p>

            {{-- Primary CTAs --}}
            <div class="hero-enter-3 mt-8 flex flex-wrap items-center gap-3.5">
                <a href="#projects" class="group inline-flex items-center gap-2.5 rounded-full bg-[#261B15] px-7 py-3.5 text-sm font-semibold text-[#F7F3EC] shadow-md shadow-[#261B15]/15 transition hover:-translate-y-0.5 hover:bg-[#A85D34]">
                    <span>Eksplorasi Karya</span>
                    <span class="transition-transform group-hover:translate-x-1">→</span>
                </a>
                <a href="https://www.roblox.com/games/97549284627010/Setan-Panjang-Begu-Ganjang" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full border border-[#A85D34]/40 bg-[#FDFBF7] px-6 py-3.5 text-sm font-semibold text-[#8C4924] transition hover:-translate-y-0.5 hover:border-[#A85D34] hover:bg-[#A85D34] hover:text-[#FDFBF7]">
                    <span class="h-2 w-2 rounded-full bg-[#A85D34]"></span>
                    <span>Main Setan Panjang ↗</span>
                </a>
                <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full border border-[#D8CBB8] bg-transparent px-5 py-3.5 text-sm font-medium text-[#5E4B3E] transition hover:-translate-y-0.5 hover:border-[#261B15] hover:text-[#261B15]">
                    <span>GitHub ↗</span>
                </a>
            </div>

            {{-- Refined Stack Line --}}
            <div class="hero-enter-4 mt-10 border-t border-[#E4DACB] pt-6">
                <p class="font-mono text-[11px] uppercase tracking-[0.16em] text-[#8B7564]">Core Craft &amp; Stack</p>
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    @foreach (['Laravel 13', 'Next.js 16', 'Express.js', 'Tailwind CSS v4', 'Roblox Studio', 'Luau + Rojo'] as $pill)
                        <span class="rounded-full border border-[#E4DACB] bg-[#FDFBF7] px-3.5 py-1.5 font-mono text-[11px] text-[#5E4B3E] transition hover:-translate-y-0.5 hover:border-[#A85D34] hover:text-[#261B15]">
                            {{ $pill }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right Column: Uncropped Polaroid-Style Editorial Portrait + Floating Cute Stickers --}}
        <div class="hero-enter-4 perspective-stage relative lg:col-span-5">
            {{-- Stage 1 (Default): Clean Uncropped Editorial Portrait (Zero Arch Hair Clipping!) --}}
            <div id="hero-stage-profile" data-tilt-card class="tilt-card relative mx-auto max-w-[356px]">
                {{-- Floating Cute Sticker 1 (Top-Right Outside Photo — Interactive Moo Burst!) --}}
                <button
                    type="button"
                    data-cow-trigger
                    data-cow-message="Moo!! Halo, kenalan yuk sama Yoel 🐮✨"
                    title="Klik aku buat efek lucu!"
                    class="animate-float-gentle absolute -right-3 -top-3.5 z-30 flex cursor-pointer items-center gap-1.5 rounded-full border border-[#DFD3C3] bg-[#FDFBF7] px-3.5 py-1.5 font-mono text-xs font-semibold text-[#261B15] shadow-lg shadow-[#261B15]/10 transition hover:scale-110 hover:border-[#A85D34]"
                >
                    <span class="animate-cow-wiggle text-sm">🐮</span>
                    <span>Moo!</span>
                </button>

                {{-- Floating Cute Sticker 2 (Upper-Left Margin — Zero Overlap with Caption) --}}
                <div class="animate-float-reverse pointer-events-none absolute -left-8 top-28 z-30 hidden items-center gap-1.5 rounded-full border border-[#DFD3C3] bg-[#261B15] px-3 py-1.5 font-mono text-[10px] font-medium text-[#F7F3EC] shadow-lg shadow-[#261B15]/20 xl:flex">
                    <span>☕</span>
                    <span>Laravel × Roblox</span>
                </div>

                <div class="editorial-card overflow-hidden rounded-[28px] p-3.5">
                    {{-- Top Matte Header --}}
                    <div class="mb-3 flex items-center justify-between rounded-2xl border border-[#E4DACB] bg-[#F7F3EC] px-4 py-2">
                        <div class="flex items-center gap-2">
                            <span class="relative flex h-2 w-2">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#495E4F] opacity-60"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-[#495E4F]"></span>
                            </span>
                            <span class="font-mono text-[11px] font-semibold tracking-wide text-[#261B15]">YOEL SIAHAAN</span>
                        </div>
                        <span class="font-mono text-[11px] text-[#A85D34]">@yoelsiahaan551</span>
                    </div>

                    {{-- Clean Uncropped Portrait Frame (Exact 900:1220 natural aspect, NO text covering face/collar!) --}}
                    <div class="overflow-hidden rounded-[20px] border border-[#DFD3C3] bg-[#EFE8DC]">
                        <img
                            id="hero-portrait-img"
                            src="/images/yoel-profile-studio.jpg"
                            alt="Yoel Siahaan — Web Developer & Roblox 3D Map Creator"
                            class="block h-auto w-full transition duration-500 hover:scale-[1.025]"
                        >
                    </div>

                    {{-- Editorial Polaroid Caption BELOW the photo so 100% of Yoel's photo stays unobstructed --}}
                    <div class="mt-3 flex items-center justify-between px-1.5">
                        <div>
                            <p class="font-serif text-2xl leading-none text-[#261B15]">Yoel Siahaan <span class="animate-cow-wiggle">🐄</span></p>
                            <p class="mt-1 font-mono text-[10px] uppercase tracking-[0.14em] text-[#8B7564]">Web Dev &amp; Roblox 3D Builder</p>
                        </div>
                        <button
                            type="button"
                            data-cow-trigger
                            class="cursor-pointer rounded-full border border-[#DFD3C3] bg-[#F7F3EC] px-3 py-1.5 font-mono text-[11px] font-medium text-[#5E4B3E] transition hover:border-[#A85D34] hover:bg-[#EFE8DC] hover:text-[#261B15]"
                        >
                            Say Hi 👋
                        </button>
                    </div>

                    {{-- Quick Interactive Preview Switcher --}}
                    <div class="mt-3 grid grid-cols-2 gap-2">
                        <button
                            type="button"
                            data-hero-mode="roblox"
                            class="cursor-pointer rounded-2xl border border-[#E4DACB] bg-[#F7F3EC] px-3.5 py-2.5 text-left transition hover:-translate-y-0.5 hover:border-[#A85D34] hover:bg-[#EFE8DC]"
                        >
                            <div class="font-mono text-[10px] text-[#A85D34]">PREVIEW 3D</div>
                            <div class="text-xs font-semibold text-[#261B15]">🎮 Roblox Maps →</div>
                        </button>
                        <button
                            type="button"
                            data-hero-mode="web"
                            class="cursor-pointer rounded-2xl border border-[#E4DACB] bg-[#F7F3EC] px-3.5 py-2.5 text-left transition hover:-translate-y-0.5 hover:border-[#261B15] hover:bg-[#EFE8DC]"
                        >
                            <div class="font-mono text-[10px] text-[#495E4F]">14 REPOS</div>
                            <div class="text-xs font-semibold text-[#261B15]">💻 Web &amp; GitHub →</div>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Stage 2: Roblox Studio Framed Showcase --}}
            <div id="hero-stage-roblox" data-tilt-card class="tilt-card editorial-card relative hidden overflow-hidden rounded-[28px] p-3.5">
                <div class="mb-3 flex items-center justify-between rounded-2xl border border-[#E4DACB] bg-[#F7F3EC] px-4 py-2.5">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-2 w-2 rounded-full bg-[#A85D34]"></span>
                        <span class="font-mono text-[11px] font-semibold tracking-wide text-[#261B15]">ROBLOX STUDIO · @yoelaseli</span>
                    </div>
                    <div class="flex items-center gap-2.5 font-mono text-[11px]">
                        <span id="hero-viewport-lighting" class="font-medium text-[#A85D34]">{{ $heroScenes[0]['lighting'] }}</span>
                        <span class="text-[#C7B6A0]">/</span>
                        <span class="text-[#495E4F]">Rojo Sync</span>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-2xl border border-[#E4DACB] bg-[#261B15]">
                    <img
                        id="hero-viewport-image"
                        src="{{ $heroScenes[0]['image'] }}"
                        alt="{{ $heroScenes[0]['title'] }}"
                        class="aspect-[16/10] w-full object-cover transition-opacity duration-200"
                    >
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#261B15]/90 via-[#261B15]/20 to-transparent"></div>

                    <div class="pointer-events-none absolute left-3 top-3 rounded-full border border-[#F7F3EC]/20 bg-[#261B15]/75 px-3 py-1 font-mono text-[10px] text-[#F7F3EC] backdrop-blur-md">
                        <span id="hero-viewport-coords">{{ $heroScenes[0]['coords'] }}</span>
                    </div>

                    <div class="absolute inset-x-4 bottom-4 flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <p class="font-mono text-[10px] uppercase tracking-[0.14em] text-[#E8B892]">Roblox Experience Showcase</p>
                            <h2 id="hero-viewport-title" class="font-serif text-2xl leading-tight text-[#FDFBF7] sm:text-3xl">
                                {{ $heroScenes[0]['title'] }}
                            </h2>
                        </div>
                        <button
                            id="hero-viewport-inspect"
                            type="button"
                            data-open-project="{{ $heroScenes[0]['slug'] }}"
                            class="cursor-pointer rounded-full border border-[#F7F3EC]/30 bg-[#FDFBF7]/95 px-4 py-2 font-mono text-[11px] font-semibold text-[#261B15] transition hover:bg-[#A85D34] hover:text-[#FDFBF7]"
                        >
                            Inspeksi Detail →
                        </button>
                    </div>
                </div>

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
                            class="cursor-pointer rounded-2xl border px-3 py-2.5 text-left transition {{ $index === 0 ? 'border-[#261B15] bg-[#261B15] text-[#F7F3EC]' : 'border-[#E4DACB] bg-[#F7F3EC] text-[#5E4B3E] hover:border-[#B49F86]' }}"
                        >
                            <div class="font-mono text-[10px] opacity-75">{{ $scene['cam'] }}</div>
                            <div class="truncate text-xs font-semibold">{{ $scene['title'] }}</div>
                        </button>
                    @endforeach
                </div>

                <div class="mt-3 flex items-center justify-between rounded-2xl border border-[#E4DACB] bg-[#EFE8DC]/70 px-4 py-2.5 font-mono text-[11px]">
                    <span class="flex items-center gap-2 text-[#261B15]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#495E4F]"></span>
                        github.com/yoelsiahaan551 · 14 Repos
                    </span>
                    <button type="button" data-hero-mode="profile" class="cursor-pointer text-[#A85D34] hover:underline">← Profil 🐮</button>
                </div>
            </div>

            {{-- Stage 3: Rich Espresso Editorial Code Deck --}}
            <div id="hero-stage-web" data-tilt-card class="tilt-card hidden overflow-hidden rounded-[28px] border border-[#3B2B22] bg-[#231914] p-5 text-[#F7F3EC] shadow-2xl shadow-[#261B15]/20">
                <div class="mb-4 flex items-center justify-between border-b border-[#F7F3EC]/12 pb-3.5">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#C47A5A]"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-[#D6A672]"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-[#89A08E]"></span>
                        <span class="ml-2 font-mono text-xs text-[#C7B8A8]">yoelsiahaan551 / profile.php</span>
                    </div>
                    <button type="button" data-hero-mode="profile" class="cursor-pointer rounded-full border border-[#F7F3EC]/15 bg-[#F7F3EC]/10 px-2.5 py-0.5 font-mono text-[10px] text-[#E9DFD1] transition hover:bg-[#A85D34]">← Profil 🐮</button>
                </div>

                <pre class="overflow-x-auto rounded-2xl border border-[#F7F3EC]/10 bg-[#1B130F] p-4 font-mono text-xs leading-6 text-[#E9DFD1]"><code><span class="text-[#E09B6B]">$creator</span> = [
    <span class="text-[#C7B8A8]">'name'</span>   =&gt; <span class="text-[#F2D3B3]">'Yoel Siahaan 🐮'</span>,
    <span class="text-[#C7B8A8]">'github'</span> =&gt; <span class="text-[#F2D3B3]">'@yoelsiahaan551'</span>,
    <span class="text-[#C7B8A8]">'web'</span>    =&gt; [<span class="text-[#9AB59F]">'Laravel'</span>, <span class="text-[#9AB59F]">'Next.js 16'</span>, <span class="text-[#9AB59F]">'Express'</span>, <span class="text-[#9AB59F]">'Tailwind v4'</span>],
    <span class="text-[#C7B8A8]">'live'</span>   =&gt; [<span class="text-[#E09B6B]">'BradkeryWeb'</span>, <span class="text-[#E09B6B]">'PengaduanMasyarakat'</span>, <span class="text-[#E09B6B]">'SmartSchool'</span>],
    <span class="text-[#C7B8A8]">'roblox'</span> =&gt; [<span class="text-[#F2D3B3]">'Setan Panjang: Begu Ganjang'</span>, <span class="text-[#F2D3B3]">'Bersantai Sejenak'</span>],
];<span class="ml-1 inline-block h-3.5 w-1.5 animate-pulse bg-[#E09B6B] align-middle"></span></code></pre>

                <div class="mt-4 grid grid-cols-3 gap-3">
                    <div class="rounded-2xl border border-[#F7F3EC]/10 bg-[#1B130F] p-3.5">
                        <div class="font-mono text-[10px] text-[#A89584]">GITHUB REPOS</div>
                        <div class="mt-1 font-serif text-2xl text-[#F7F3EC]">14 Public</div>
                    </div>
                    <div class="rounded-2xl border border-[#F7F3EC]/10 bg-[#1B130F] p-3.5">
                        <div class="font-mono text-[10px] text-[#A89584]">LIVE VERCEL</div>
                        <div class="mt-1 font-serif text-2xl text-[#E09B6B]">2 Web Apps</div>
                    </div>
                    <div class="rounded-2xl border border-[#F7F3EC]/10 bg-[#1B130F] p-3.5">
                        <div class="font-mono text-[10px] text-[#A89584]">ROBLOX LUAU</div>
                        <div class="mt-1 font-serif text-2xl text-[#9AB59F]">2 Worlds</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
