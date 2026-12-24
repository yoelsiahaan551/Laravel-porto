@extends('layouts.app')

@section('title', 'Yoel Siahaan — Web Developer & Roblox 3D Map Creator')

@section('content')
    {{-- 1. EDITORIAL HERO SECTION --}}
    <x-hero :projects="$projects" />

    {{-- 1.5 PLAYFUL INFINITE MARQUEE RIBBON --}}
    <div class="marquee-wrapper overflow-hidden border-y border-[#3B2B22] bg-[#261B15] py-3.5 text-[#F7F3EC]">
        <div class="marquee-track flex items-center gap-8 font-mono text-xs tracking-wide">
            @for ($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                <span class="flex items-center gap-2"><span>🐮</span><span>YOEL SIAHAAN</span></span>
                <span class="text-[#A85D34]">✦</span>
                <span>LARAVEL 13 &amp; TAILWIND V4</span>
                <span class="text-[#A85D34]">✦</span>
                <span class="flex items-center gap-2"><span>🚂</span><span>SETAN PANJANG: BEGU GANJANG</span></span>
                <span class="text-[#A85D34]">✦</span>
                <span class="flex items-center gap-2"><span>🎡</span><span>BERSANTAI SEJENAK · DANAU TOBA</span></span>
                <span class="text-[#A85D34]">✦</span>
                <span>NEXT.JS 16 &amp; EXPRESS</span>
                <span class="text-[#A85D34]">✦</span>
                <span class="flex items-center gap-2"><span>🎮</span><span>ROBLOX STUDIO &amp; ROJO LUAU</span></span>
                <span class="text-[#A85D34]">✦</span>
                <span class="flex items-center gap-2"><span>☕</span><span>OPEN FOR COLLABORATION</span></span>
                <span class="text-[#A85D34] pr-4">✦</span>
            @endfor
        </div>
    </div>

    {{-- 2. ARCHITECTURAL METRICS RIBBON --}}
    <section class="border-y border-[#E4DACB] bg-[#EFE8DC]/70">
        <div class="mx-auto grid max-w-7xl grid-cols-2 divide-x divide-y divide-[#DFD3C3] px-6 lg:grid-cols-4 lg:divide-y-0 lg:px-8">
            @foreach ($stats as $stat)
                <div class="reveal px-4 py-8 sm:px-6 lg:py-10">
                    <div class="font-serif text-4xl leading-none tracking-tight sm:text-5xl {{ $stat['accent'] === 'amber' ? 'text-[#A85D34]' : 'text-[#261B15]' }}">
                        {{ $stat['value'] }}
                    </div>
                    <div class="mt-2 font-mono text-[11px] uppercase tracking-wider text-[#7A6555]">
                        {{ $stat['label'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 3. FILTERABLE SELECTED WORKS --}}
    <section id="projects" class="mx-auto max-w-7xl px-6 py-24 lg:px-8">
        <div class="reveal flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div>
                <span class="inline-flex items-center gap-2.5 font-mono text-xs uppercase tracking-[0.18em] text-[#A85D34]">
                    <span class="h-px w-7 bg-[#A85D34]"></span>
                    01 · Selected Works
                </span>
                <h2 class="mt-3 font-serif text-4xl leading-tight tracking-tight text-[#261B15] sm:text-5xl">
                    Proyek Nyata: <span class="italic text-[#A85D34]">Web &amp; Map Roblox</span>
                </h2>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-[#5E4B3E] sm:text-base">
                    Seluruh karya pilihan ini bersumber langsung dari repositori GitHub
                    <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="font-mono font-medium text-[#A85D34] underline decoration-[#A85D34]/40 underline-offset-4 hover:text-[#261B15]">@yoelsiahaan551</a>
                    serta dunia Roblox Studio yang saya bangun.
                </p>
            </div>

            {{-- Interactive Editorial Filter Pills + Carousel Controls --}}
            <div class="flex flex-col items-start gap-3 md:items-end">
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        data-project-filter="all"
                        aria-pressed="true"
                        class="cursor-pointer rounded-full border border-[#261B15] bg-[#261B15] px-4 py-2 font-mono text-xs font-semibold text-[#F7F3EC] transition"
                    >
                        Semua ({{ $projects->count() }})
                    </button>
                    <button
                        type="button"
                        data-project-filter="roblox"
                        aria-pressed="false"
                        class="cursor-pointer rounded-full border border-[#E4DACB] bg-[#FDFBF7] px-4 py-2 font-mono text-xs font-medium text-[#5E4B3E] transition hover:border-[#A85D34] hover:text-[#A85D34]"
                    >
                        🎮 Roblox Maps ({{ $projects->where('category', 'roblox')->count() }})
                    </button>
                    <button
                        type="button"
                        data-project-filter="web"
                        aria-pressed="false"
                        class="cursor-pointer rounded-full border border-[#E4DACB] bg-[#FDFBF7] px-4 py-2 font-mono text-xs font-medium text-[#5E4B3E] transition hover:border-[#261B15] hover:text-[#261B15]"
                    >
                        💻 Web Projects ({{ $projects->where('category', 'web')->count() }})
                    </button>
                </div>
                <div class="flex items-center gap-3">
                    <span id="visible-projects-count" class="font-mono text-[11px] text-[#8B7564]">
                        {{ $projects->count() }} Proyek · Geser horizontal →
                    </span>
                    <div class="flex items-center gap-1.5">
                        <button
                            id="carousel-prev"
                            type="button"
                            aria-label="Geser proyek ke kiri"
                            class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-[#DFD3C3] bg-[#FDFBF7] text-sm font-semibold text-[#261B15] transition hover:border-[#261B15] hover:bg-[#261B15] hover:text-[#F7F3EC] disabled:cursor-not-allowed disabled:opacity-35"
                        >
                            ←
                        </button>
                        <button
                            id="carousel-next"
                            type="button"
                            aria-label="Geser proyek ke kanan"
                            class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-[#DFD3C3] bg-[#FDFBF7] text-sm font-semibold text-[#261B15] transition hover:border-[#261B15] hover:bg-[#261B15] hover:text-[#F7F3EC] disabled:cursor-not-allowed disabled:opacity-35"
                        >
                            →
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Single-Row Horizontal Sliding Carousel Track --}}
        <div class="relative mt-10">
            <div
                id="projects-carousel"
                class="no-scrollbar flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth pb-4 pt-2"
            >
                @foreach ($projects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. DUAL-DISCIPLINE SKILLS MATRIX & ESPRESSO HYBRID BANNER --}}
    <section id="skills" class="relative border-y border-[#E4DACB] bg-[#EFE8DC]/65 py-24">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="reveal max-w-2xl">
                <span class="inline-flex items-center gap-2.5 font-mono text-xs uppercase tracking-[0.18em] text-[#A85D34]">
                    <span class="h-px w-7 bg-[#A85D34]"></span>
                    02 · Capabilities
                </span>
                <h2 class="mt-3 font-serif text-4xl leading-tight tracking-tight text-[#261B15] sm:text-5xl">
                    Full-Stack Web <span class="italic text-[#A85D34]">×</span> Dunia 3D Roblox.
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-[#5E4B3E] sm:text-base">
                    Menggabungkan disiplin rekayasa perangkat lunak berbasis Git &amp; Rojo dengan kepekaan visual—dari aplikasi web Laravel &amp; Next.js sampai lingkungan 3D Roblox berskala luas.
                </p>
            </div>

            <div class="mt-12 grid gap-7 lg:grid-cols-2">
                @foreach ($skills as $key => $group)
                    @php $isAmber = $group['accent'] === 'amber'; @endphp
                    <div class="reveal editorial-card rounded-[28px] p-7 sm:p-9">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <span class="font-mono text-[11px] uppercase tracking-[0.14em] {{ $isAmber ? 'text-[#A85D34]' : 'text-[#495E4F]' }}">
                                    {{ $isAmber ? '02 / ROBLOX STUDIO & LUAU' : '01 / FULL-STACK WEB' }}
                                </span>
                                <h3 class="mt-1.5 font-serif text-3xl leading-tight text-[#261B15]">{{ $group['title'] }}</h3>
                            </div>
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border {{ $isAmber ? 'border-[#A85D34]/25 bg-[#A85D34]/10 text-[#A85D34]' : 'border-[#495E4F]/25 bg-[#495E4F]/10 text-[#495E4F]' }}">
                                @if ($isAmber)
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                                    </svg>
                                @else
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                                    </svg>
                                @endif
                            </span>
                        </div>

                        <p class="mt-3 text-sm leading-relaxed text-[#5E4B3E]">{{ $group['tagline'] }}</p>

                        <div class="mt-7 space-y-5">
                            @foreach ($group['items'] as $skill)
                                <div>
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="font-semibold text-[#261B15]">{{ $skill['name'] }}</span>
                                        <span class="font-mono text-xs font-medium {{ $isAmber ? 'text-[#A85D34]' : 'text-[#495E4F]' }}">{{ $skill['level'] }}%</span>
                                    </div>
                                    <p class="mt-0.5 text-xs text-[#8B7564]">{{ $skill['detail'] }}</p>
                                    <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-[#EFE8DC]">
                                        <div
                                            class="skill-bar-fill h-full rounded-full {{ $isAmber ? 'bg-[#A85D34]' : 'bg-[#495E4F]' }}"
                                            data-level="{{ $skill['level'] }}"
                                        ></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Signature High-Contrast Deep Espresso Editorial Callout --}}
            <div class="reveal mt-9 overflow-hidden rounded-[28px] border border-[#3B2B22] bg-[#231914] p-8 text-[#F7F3EC] shadow-xl shadow-[#261B15]/15 sm:p-10">
                <div class="grid items-center gap-6 lg:grid-cols-12">
                    <div class="lg:col-span-8">
                        <span class="inline-flex items-center gap-2 rounded-full border border-[#F7F3EC]/20 bg-[#F7F3EC]/10 px-3.5 py-1 font-mono text-[11px] uppercase tracking-wider text-[#F2D3B3]">
                            🐄 The Hybrid Advantage ✨
                        </span>
                        <h3 class="mt-4 font-serif text-3xl leading-tight text-[#FDFBF7] sm:text-4xl">
                            Butuh Website Modern, <span class="italic text-[#E09B6B]">Map Roblox Custom</span>, atau Keduanya?
                        </h3>
                        <p class="mt-3 text-sm leading-relaxed text-[#D4C4B2]">
                            Dari pembuatan landing page &amp; web app Laravel/Next.js hingga pembangunan map Roblox bertema horor, wisata alam lokal, maupun sistem Luau modular—semuanya dikerjakan rapi dengan version control GitHub.
                        </p>
                    </div>
                    <div class="flex lg:col-span-4 lg:justify-end">
                        <a href="#contact" class="inline-flex items-center gap-2 rounded-full bg-[#F7F3EC] px-7 py-3.5 text-sm font-semibold text-[#261B15] transition hover:bg-[#E09B6B] hover:text-[#261B15]">
                            <span>Ajak Kolaborasi</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. FOUR-STEP EDITORIAL WORKFLOW --}}
    <section id="workflow" class="mx-auto max-w-7xl px-6 py-24 lg:px-8">
        <div class="reveal max-w-2xl">
            <span class="inline-flex items-center gap-2.5 font-mono text-xs uppercase tracking-[0.18em] text-[#A85D34]">
                <span class="h-px w-7 bg-[#A85D34]"></span>
                03 · Process
            </span>
            <h2 class="mt-3 font-serif text-4xl leading-tight tracking-tight text-[#261B15] sm:text-5xl">
                Alur Kerja <span class="italic text-[#A85D34]">Terstruktur</span> &amp; Transparan
            </h2>
            <p class="mt-3 text-sm leading-relaxed text-[#5E4B3E] sm:text-base">
                Baik proyek web maupun map Roblox Studio, setiap tahap tersinkron rapi dengan GitHub &amp; Rojo sehingga progres selalu jelas dan terukur.
            </p>
        </div>

        <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($workflow as $item)
                <div class="reveal editorial-card flex flex-col rounded-[26px] p-6">
                    <div class="flex items-center justify-between border-b border-[#E4DACB] pb-4">
                        <span class="font-serif text-4xl leading-none text-[#C7B6A0]">{{ $item['step'] }}</span>
                        <span class="h-2 w-2 rounded-full bg-[#A85D34]"></span>
                    </div>
                    <h3 class="mt-5 font-serif text-2xl leading-tight text-[#261B15]">{{ $item['title'] }}</h3>

                    <div class="mt-5 space-y-3 text-xs leading-relaxed">
                        <div class="rounded-2xl border border-[#495E4F]/20 bg-[#495E4F]/[0.06] p-3.5">
                            <span class="font-mono text-[10px] font-semibold uppercase tracking-wider text-[#3A4D3F]">Web Track</span>
                            <p class="mt-1 text-[#5E4B3E]">{{ $item['web_note'] }}</p>
                        </div>
                        <div class="rounded-2xl border border-[#A85D34]/20 bg-[#A85D34]/[0.06] p-3.5">
                            <span class="font-mono text-[10px] font-semibold uppercase tracking-wider text-[#8C4924]">Roblox Track</span>
                            <p class="mt-1 text-[#5E4B3E]">{{ $item['roblox_note'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 6. EDITORIAL COMMISSION & CONTACT SECTION --}}
    <section id="contact" class="border-t border-[#E4DACB] bg-[#EFE8DC]/75 py-24">
        <div class="mx-auto grid max-w-7xl gap-12 px-6 lg:grid-cols-12 lg:px-8">
            {{-- Left Info Column --}}
            <div class="reveal lg:col-span-5">
                <span class="inline-flex items-center gap-2.5 font-mono text-xs uppercase tracking-[0.18em] text-[#A85D34]">
                    <span class="h-px w-7 bg-[#A85D34]"></span>
                    04 · Contact
                </span>
                <h2 class="mt-3 font-serif text-4xl leading-tight tracking-tight text-[#261B15] sm:text-5xl">
                    Mari Wujudkan <span class="italic text-[#A85D34]">Proyek Berikutnya.</span>
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-[#5E4B3E] sm:text-base">
                    Kirimkan brief website atau map Roblox yang Anda rencanakan. Pesan langsung tersimpan ke database Laravel dan saya akan membalas estimasi serta konsep awal dalam 1×24 jam.
                </p>

                <div class="mt-8 space-y-3.5">
                    <a href="mailto:yoelsiahaan099@gmail.com" class="editorial-card flex items-center gap-4 rounded-2xl p-4 transition hover:border-[#A85D34]">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#261B15] font-mono text-sm font-semibold text-[#F7F3EC]">
                            @
                        </div>
                        <div>
                            <div class="font-mono text-[10px] uppercase tracking-wider text-[#8B7564]">Email Langsung</div>
                            <div class="text-sm font-semibold text-[#261B15]">yoelsiahaan099@gmail.com</div>
                        </div>
                    </a>

                    <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="editorial-card flex items-center gap-4 rounded-2xl p-4 transition hover:border-[#A85D34]">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-[#DFD3C3] bg-[#EFE8DC] font-mono text-xs font-bold text-[#261B15]">
                            GH
                        </div>
                        <div>
                            <div class="font-mono text-[10px] uppercase tracking-wider text-[#8B7564]">GitHub Profile</div>
                            <div class="text-sm font-semibold text-[#261B15]">github.com/yoelsiahaan551 ↗</div>
                        </div>
                    </a>

                    <a href="https://www.roblox.com/users/4757974363/profile" target="_blank" rel="noopener noreferrer" class="editorial-card flex items-center gap-4 rounded-2xl p-4 transition hover:border-[#A85D34]">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#A85D34] font-mono text-xs font-bold text-[#FDFBF7]">
                            RBX
                        </div>
                        <div>
                            <div class="font-mono text-[10px] uppercase tracking-wider text-[#8B7564]">Roblox Creator</div>
                            <div class="text-sm font-semibold text-[#261B15]">@yoelaseli · Setan Panjang Creator ↗</div>
                        </div>
                    </a>
                </div>

                <div class="mt-6 flex items-center gap-3 font-mono text-xs text-[#6E5A4B]">
                    <span class="inline-flex h-2 w-2 rounded-full bg-[#495E4F]"></span>
                    <span id="inquiry-count-badge">{{ $recentInquiriesCount }} Brief Tersimpan</span>
                    <span class="text-[#C7B6A0]">·</span>
                    <span>Laravel Backend Active</span>
                </div>
            </div>

            {{-- Right Interactive Form --}}
            <div class="reveal lg:col-span-7">
                <form
                    id="inquiry-form"
                    action="{{ route('inquiries.store') }}"
                    method="POST"
                    class="editorial-card space-y-6 rounded-[28px] p-6 sm:p-9"
                >
                    @csrf

                    @if (session('inquiry_success'))
                        <div class="rounded-2xl border border-[#495E4F]/30 bg-[#495E4F]/10 px-4 py-3 text-sm text-[#2F4234]">
                            {{ session('inquiry_success') }}
                        </div>
                    @endif

                    <div id="inquiry-feedback" class="hidden"></div>

                    {{-- Service Selector --}}
                    <div>
                        <label class="block font-mono text-[11px] uppercase tracking-wider text-[#8B7564]">Pilih Kategori Proyek</label>
                        <div class="mt-3 grid gap-3 sm:grid-cols-3">
                            <label class="cursor-pointer rounded-2xl border border-[#E4DACB] bg-[#F7F3EC]/60 p-4 transition">
                                <input type="radio" name="service_type" value="web_app" class="sr-only" checked>
                                <div class="font-mono text-[10px] font-semibold text-[#495E4F]">01 · WEB DEV</div>
                                <div class="mt-1 text-sm font-bold text-[#261B15]">Website / App</div>
                                <div class="mt-0.5 text-[11px] text-[#7A6555]">Laravel, Next.js, API</div>
                            </label>

                            <label class="cursor-pointer rounded-2xl border border-[#E4DACB] bg-[#F7F3EC]/60 p-4 transition">
                                <input type="radio" name="service_type" value="roblox_map" class="sr-only">
                                <div class="font-mono text-[10px] font-semibold text-[#A85D34]">02 · 3D STUDIO</div>
                                <div class="mt-1 text-sm font-bold text-[#261B15]">Roblox Map 3D</div>
                                <div class="mt-0.5 text-[11px] text-[#7A6555]">Horror, Chill, Luau</div>
                            </label>

                            <label class="cursor-pointer rounded-2xl border border-[#E4DACB] bg-[#F7F3EC]/60 p-4 transition">
                                <input type="radio" name="service_type" value="hybrid_ecosystem" class="sr-only">
                                <div class="font-mono text-[10px] font-semibold text-[#261B15]">03 · FULL STACK</div>
                                <div class="mt-1 text-sm font-bold text-[#261B15]">Hybrid Paket</div>
                                <div class="mt-0.5 text-[11px] text-[#7A6555]">Web + Map + Integrasi</div>
                            </label>
                        </div>
                        <p data-error-for="service_type" class="mt-1.5 hidden text-xs text-[#B84A39]"></p>
                    </div>

                    {{-- Identity Fields --}}
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="inquiry-name" class="block text-xs font-semibold text-[#261B15]">Nama / Studio</label>
                            <input
                                id="inquiry-name"
                                name="name"
                                type="text"
                                required
                                placeholder="Contoh: Dimas / Nusantara Games"
                                class="mt-1.5 w-full rounded-2xl border border-[#DFD3C3] bg-[#F7F3EC] px-4 py-3 text-sm text-[#261B15] placeholder-[#9E8B7A] outline-none transition focus:border-[#261B15] focus:bg-[#FDFBF7]"
                            >
                            <p data-error-for="name" class="mt-1 hidden text-xs text-[#B84A39]"></p>
                        </div>

                        <div>
                            <label for="inquiry-email" class="block text-xs font-semibold text-[#261B15]">Alamat Email</label>
                            <input
                                id="inquiry-email"
                                name="email"
                                type="email"
                                required
                                placeholder="nama@email.com"
                                class="mt-1.5 w-full rounded-2xl border border-[#DFD3C3] bg-[#F7F3EC] px-4 py-3 text-sm text-[#261B15] placeholder-[#9E8B7A] outline-none transition focus:border-[#261B15] focus:bg-[#FDFBF7]"
                            >
                            <p data-error-for="email" class="mt-1 hidden text-xs text-[#B84A39]"></p>
                        </div>
                    </div>

                    {{-- Discord, Budget & Timeline --}}
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="inquiry-discord" class="block text-xs font-semibold text-[#261B15]">Discord / WA (Opsional)</label>
                            <input
                                id="inquiry-discord"
                                name="discord_handle"
                                type="text"
                                placeholder="@username"
                                class="mt-1.5 w-full rounded-2xl border border-[#DFD3C3] bg-[#F7F3EC] px-4 py-3 text-sm text-[#261B15] placeholder-[#9E8B7A] outline-none transition focus:border-[#261B15] focus:bg-[#FDFBF7]"
                            >
                        </div>

                        <div>
                            <label for="inquiry-budget" class="block text-xs font-semibold text-[#261B15]">Estimasi Budget</label>
                            <select
                                id="inquiry-budget"
                                name="budget_range"
                                class="mt-1.5 w-full rounded-2xl border border-[#DFD3C3] bg-[#F7F3EC] px-3.5 py-3 text-sm text-[#261B15] outline-none transition focus:border-[#261B15] focus:bg-[#FDFBF7]"
                            >
                                <option value="Rp 1.5jt – 3jt">Rp 1.5jt – 3jt</option>
                                <option value="Rp 3jt – 8jt" selected>Rp 3jt – 8jt</option>
                                <option value="Rp 8jt – 20jt">Rp 8jt – 20jt</option>
                                <option value="Rp 20jt+ / Custom Robux">Rp 20jt+ / Robux</option>
                            </select>
                            <p data-error-for="budget_range" class="mt-1 hidden text-xs text-[#B84A39]"></p>
                        </div>

                        <div>
                            <label for="inquiry-timeline" class="block text-xs font-semibold text-[#261B15]">Target Waktu</label>
                            <select
                                id="inquiry-timeline"
                                name="timeline"
                                class="mt-1.5 w-full rounded-2xl border border-[#DFD3C3] bg-[#F7F3EC] px-3.5 py-3 text-sm text-[#261B15] outline-none transition focus:border-[#261B15] focus:bg-[#FDFBF7]"
                            >
                                <option value="1 – 2 Minggu">1 – 2 Minggu</option>
                                <option value="2 – 4 Minggu" selected>2 – 4 Minggu</option>
                                <option value="1 – 2 Bulan">1 – 2 Bulan</option>
                                <option value="Fleksibel">Fleksibel</option>
                            </select>
                        </div>
                    </div>

                    {{-- Brief Message --}}
                    <div>
                        <label for="inquiry-message" class="block text-xs font-semibold text-[#261B15]">Ceritakan Konsep Proyek Anda</label>
                        <textarea
                            id="inquiry-message"
                            name="message"
                            rows="4"
                            required
                            placeholder="Contoh: Saya ingin membuat map Roblox bertema horor lokal atau website full-stack untuk studio/komunitas saya..."
                            class="mt-1.5 w-full rounded-2xl border border-[#DFD3C3] bg-[#F7F3EC] px-4 py-3 text-sm text-[#261B15] placeholder-[#9E8B7A] outline-none transition focus:border-[#261B15] focus:bg-[#FDFBF7]"
                        ></textarea>
                        <p data-error-for="message" class="mt-1 hidden text-xs text-[#B84A39]"></p>
                    </div>

                    <button
                        id="inquiry-submit-btn"
                        type="submit"
                        class="flex w-full cursor-pointer items-center justify-center gap-2.5 rounded-full bg-[#261B15] px-6 py-4 text-sm font-semibold text-[#F7F3EC] shadow-md shadow-[#261B15]/15 transition hover:bg-[#A85D34] disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <span>Kirim Brief ke Yoel</span>
                        <span>→</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- Case Study Inspection Modal --}}
    <x-project-modal />
@endsection

@push('scripts')
    <script>
        window.__PORTFOLIO_PROJECTS__ = @json($projects->keyBy('slug'));
    </script>
@endpush
