@extends('layouts.app')

@section('title', 'Yoel Siahaan — Web Developer & Roblox 3D Map Creator')

@section('content')
    {{-- 1. DUAL-REALM HERO SECTION --}}
    <x-hero :projects="$projects" />

    {{-- 2. ARCHITECTURAL METRICS RIBBON --}}
    <section class="border-y border-white/8 bg-zinc-950/60">
        <div class="mx-auto grid max-w-7xl grid-cols-2 divide-x divide-y divide-white/8 px-6 lg:grid-cols-4 lg:divide-y-0 lg:px-8">
            @foreach ($stats as $stat)
                <div class="reveal px-4 py-8 sm:px-6 lg:py-10">
                    <div class="font-display text-3xl font-bold tracking-tight sm:text-4xl {{ $stat['accent'] === 'amber' ? 'text-amber-300' : 'text-emerald-300' }}">
                        {{ $stat['value'] }}
                    </div>
                    <div class="mt-1.5 font-mono text-xs text-zinc-400">
                        {{ $stat['label'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 3. FILTERABLE PROJECTS SHOWCASE --}}
    <section id="projects" class="mx-auto max-w-7xl px-6 py-24 lg:px-8">
        <div class="reveal flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div>
                <span class="inline-flex items-center gap-2 font-mono text-xs uppercase tracking-widest text-emerald-400">
                    <span class="h-px w-6 bg-emerald-400"></span>
                    Real GitHub &amp; Roblox Works
                </span>
                <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">
                    Proyek Nyata: Web &amp; Map Roblox
                </h2>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-zinc-400 sm:text-base">
                    Seluruh karya di bawah ini diambil langsung dari repositori GitHub <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="font-mono text-emerald-300 underline decoration-emerald-500/40 underline-offset-4 hover:text-emerald-200">@yoelsiahaan551</a> serta map Roblox Studio yang saya bangun.
                </p>
            </div>

            {{-- Interactive Filter Bar --}}
            <div class="flex flex-col items-start gap-2 md:items-end">
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        data-project-filter="all"
                        aria-pressed="true"
                        class="cursor-pointer rounded-xl border border-white bg-white px-4 py-2 font-mono text-xs font-semibold text-zinc-950 transition"
                    >
                        Semua ({{ $projects->count() }})
                    </button>
                    <button
                        type="button"
                        data-project-filter="roblox"
                        aria-pressed="false"
                        class="cursor-pointer rounded-xl border border-white/10 bg-zinc-900/80 px-4 py-2 font-mono text-xs font-medium text-zinc-400 transition hover:border-amber-400/40 hover:text-amber-300"
                    >
                        Roblox Maps ({{ $projects->where('category', 'roblox')->count() }})
                    </button>
                    <button
                        type="button"
                        data-project-filter="web"
                        aria-pressed="false"
                        class="cursor-pointer rounded-xl border border-white/10 bg-zinc-900/80 px-4 py-2 font-mono text-xs font-medium text-zinc-400 transition hover:border-emerald-400/40 hover:text-emerald-300"
                    >
                        Web Projects ({{ $projects->where('category', 'web')->count() }})
                    </button>
                </div>
                <span id="visible-projects-count" class="font-mono text-[11px] text-zinc-500">
                    {{ $projects->count() }} Proyek Ditampilkan
                </span>
            </div>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                <x-project-card :project="$project" />
            @endforeach
        </div>
    </section>

    {{-- 4. DUAL-DISCIPLINE SKILLS MATRIX & HYBRID ADVANTAGE --}}
    <section id="skills" class="relative border-y border-white/8 bg-zinc-950/70 py-24">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="reveal max-w-2xl">
                <span class="inline-flex items-center gap-2 font-mono text-xs uppercase tracking-widest text-amber-400">
                    <span class="h-px w-6 bg-amber-400"></span>
                    Dual-Discipline Mastery
                </span>
                <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">
                    Full-Stack Web × Dunia 3D Roblox.
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-zinc-400 sm:text-base">
                    Terbiasa menangani workflow modern berbasis Git &amp; Rojo—mulai dari pengembangan aplikasi web Laravel/Next.js/Express sampai scripting Luau dan pembangunan map Roblox berskala besar.
                </p>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-2">
                @foreach ($skills as $key => $group)
                    @php $isAmber = $group['accent'] === 'amber'; @endphp
                    <div class="reveal glass-panel rounded-3xl p-7 sm:p-8">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="font-mono text-xs uppercase tracking-wider {{ $isAmber ? 'text-amber-400' : 'text-emerald-400' }}">
                                    {{ $isAmber ? '02 / ROBLOX STUDIO & LUAU' : '01 / FULL-STACK WEB' }}
                                </span>
                                <h3 class="mt-1 font-display text-2xl font-bold text-white">{{ $group['title'] }}</h3>
                            </div>
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl border {{ $isAmber ? 'border-amber-400/25 bg-amber-500/10 text-amber-300' : 'border-emerald-400/25 bg-emerald-500/10 text-emerald-300' }}">
                                @if ($isAmber)
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                                    </svg>
                                @else
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                                    </svg>
                                @endif
                            </span>
                        </div>

                        <p class="mt-3 text-sm leading-relaxed text-zinc-400">{{ $group['tagline'] }}</p>

                        <div class="mt-7 space-y-5">
                            @foreach ($group['items'] as $skill)
                                <div>
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="font-semibold text-zinc-100">{{ $skill['name'] }}</span>
                                        <span class="font-mono text-xs {{ $isAmber ? 'text-amber-300' : 'text-emerald-300' }}">{{ $skill['level'] }}%</span>
                                    </div>
                                    <p class="mt-0.5 text-xs text-zinc-500">{{ $skill['detail'] }}</p>
                                    <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-zinc-800/90">
                                        <div
                                            class="skill-bar-fill h-full rounded-full {{ $isAmber ? 'bg-gradient-to-r from-amber-500 to-orange-300' : 'bg-gradient-to-r from-emerald-500 to-teal-300' }}"
                                            data-level="{{ $skill['level'] }}"
                                        ></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Signature Hybrid Ecosystem Callout --}}
            <div class="reveal mt-8 overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-r from-emerald-500/[0.08] via-zinc-900/90 to-amber-500/[0.08] p-7 sm:p-9">
                <div class="grid items-center gap-6 lg:grid-cols-12">
                    <div class="lg:col-span-8">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-zinc-950/70 px-3 py-1 font-mono text-[11px] text-zinc-200">
                            ✦ THE HYBRID ADVANTAGE
                        </span>
                        <h3 class="mt-3 font-display text-2xl font-bold text-white">
                            Butuh Website Modern, Map Roblox Custom, atau Keduanya?
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-zinc-300">
                            Dari pembuatan landing page &amp; web app Laravel/Next.js hingga pembangunan map Roblox bertema horor, wisata alam lokal, maupun sistem Luau modular—semuanya dikerjakan rapi dengan version control GitHub.
                        </p>
                    </div>
                    <div class="flex lg:col-span-4 lg:justify-end">
                        <a href="#contact" class="inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-zinc-950 transition hover:bg-zinc-200">
                            <span>Ajak Kolaborasi</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. FOUR-STEP DUAL-TRACK WORKFLOW --}}
    <section id="workflow" class="mx-auto max-w-7xl px-6 py-24 lg:px-8">
        <div class="reveal text-center">
            <span class="font-mono text-xs uppercase tracking-widest text-emerald-400">Production Pipeline</span>
            <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">
                Alur Kerja Terstruktur &amp; Transparan
            </h2>
            <p class="mx-auto mt-3 max-w-2xl text-sm text-zinc-400 sm:text-base">
                Baik proyek web maupun map Roblox Studio, setiap tahap tersinkron rapi dengan GitHub &amp; Rojo sehingga progres selalu terukur.
            </p>
        </div>

        <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($workflow as $item)
                <div class="reveal glass-panel relative flex flex-col rounded-3xl p-6">
                    <div class="flex items-center justify-between">
                        <span class="font-display text-3xl font-bold text-zinc-700">{{ $item['step'] }}</span>
                        <span class="h-2 w-2 rounded-full bg-gradient-to-r from-emerald-400 to-amber-400"></span>
                    </div>
                    <h3 class="mt-4 font-display text-lg font-bold text-white">{{ $item['title'] }}</h3>

                    <div class="mt-5 space-y-3 border-t border-white/8 pt-4 text-xs leading-relaxed">
                        <div class="rounded-xl border border-emerald-400/15 bg-emerald-500/[0.06] p-3">
                            <span class="font-mono text-[10px] font-semibold uppercase text-emerald-300">Web Track</span>
                            <p class="mt-1 text-zinc-300">{{ $item['web_note'] }}</p>
                        </div>
                        <div class="rounded-xl border border-amber-400/15 bg-amber-500/[0.06] p-3">
                            <span class="font-mono text-[10px] font-semibold uppercase text-amber-300">Roblox Track</span>
                            <p class="mt-1 text-zinc-300">{{ $item['roblox_note'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 6. COMMISSION & CONTACT SECTION (REAL LARAVEL DATABASE FORM) --}}
    <section id="contact" class="border-t border-white/8 bg-zinc-950/75 py-24">
        <div class="mx-auto grid max-w-7xl gap-12 px-6 lg:grid-cols-12 lg:px-8">
            {{-- Left Info Column --}}
            <div class="reveal lg:col-span-5">
                <span class="inline-flex items-center gap-2 font-mono text-xs uppercase tracking-widest text-amber-400">
                    <span class="h-px w-6 bg-amber-400"></span>
                    Start a Project
                </span>
                <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">
                    Ingin Kolaborasi Web atau Map Roblox?
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-zinc-400 sm:text-base">
                    Kirimkan brief proyek Anda lewat formulir ini. Pesan langsung tersimpan ke database Laravel dan saya akan menghubungi Anda kembali dalam 1×24 jam.
                </p>

                <div class="mt-8 space-y-3.5">
                    <a href="mailto:yoelsiahaan099@gmail.com" class="glass-panel flex items-center gap-4 rounded-2xl p-4 transition hover:border-emerald-400/40">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-emerald-400/25 bg-emerald-500/10 font-mono text-sm font-bold text-emerald-300">
                            @
                        </div>
                        <div>
                            <div class="font-mono text-[11px] text-zinc-500">EMAIL LANGSUNG</div>
                            <div class="text-sm font-semibold text-white">yoelsiahaan099@gmail.com</div>
                        </div>
                    </a>

                    <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="glass-panel flex items-center gap-4 rounded-2xl p-4 transition hover:border-emerald-400/40">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/15 bg-zinc-900 font-mono text-xs font-bold text-zinc-200">
                            GH
                        </div>
                        <div>
                            <div class="font-mono text-[11px] text-zinc-500">GITHUB PROFILE</div>
                            <div class="text-sm font-semibold text-white">github.com/yoelsiahaan551 ↗</div>
                        </div>
                    </a>

                    <a href="https://www.roblox.com/users/4757974363/profile" target="_blank" rel="noopener noreferrer" class="glass-panel flex items-center gap-4 rounded-2xl p-4 transition hover:border-amber-400/40">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-amber-400/25 bg-amber-500/10 font-mono text-xs font-bold text-amber-300">
                            RBX
                        </div>
                        <div>
                            <div class="font-mono text-[11px] text-zinc-500">ROBLOX CREATOR</div>
                            <div class="text-sm font-semibold text-white">@yoelaseli · Setan Panjang Creator ↗</div>
                        </div>
                    </a>
                </div>

                <div class="mt-6 flex items-center gap-3 font-mono text-xs text-zinc-400">
                    <span class="inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                    <span id="inquiry-count-badge">{{ $recentInquiriesCount }} Brief Tersimpan</span>
                    <span class="text-zinc-600">·</span>
                    <span>Laravel Backend Active</span>
                </div>
            </div>

            {{-- Right Interactive Form --}}
            <div class="reveal lg:col-span-7">
                <form
                    id="inquiry-form"
                    action="{{ route('inquiries.store') }}"
                    method="POST"
                    class="glass-panel space-y-6 rounded-3xl p-6 sm:p-8"
                >
                    @csrf

                    @if (session('inquiry_success'))
                        <div class="rounded-xl border border-emerald-400/35 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-200">
                            {{ session('inquiry_success') }}
                        </div>
                    @endif

                    <div id="inquiry-feedback" class="hidden"></div>

                    {{-- Service Selector --}}
                    <div>
                        <label class="block font-mono text-xs uppercase tracking-wider text-zinc-400">Pilih Kategori Proyek</label>
                        <div class="mt-3 grid gap-3 sm:grid-cols-3">
                            <label class="cursor-pointer rounded-2xl border border-white/10 bg-zinc-900/60 p-3.5 transition">
                                <input type="radio" name="service_type" value="web_app" class="sr-only" checked>
                                <div class="font-mono text-[10px] text-emerald-400">01 · WEB DEV</div>
                                <div class="mt-1 text-sm font-bold text-white">Website / App</div>
                                <div class="mt-0.5 text-[11px] text-zinc-400">Laravel, Next.js, API</div>
                            </label>

                            <label class="cursor-pointer rounded-2xl border border-white/10 bg-zinc-900/60 p-3.5 transition">
                                <input type="radio" name="service_type" value="roblox_map" class="sr-only">
                                <div class="font-mono text-[10px] text-amber-400">02 · 3D STUDIO</div>
                                <div class="mt-1 text-sm font-bold text-white">Roblox Map 3D</div>
                                <div class="mt-0.5 text-[11px] text-zinc-400">Horror, Chill, Luau</div>
                            </label>

                            <label class="cursor-pointer rounded-2xl border border-white/10 bg-zinc-900/60 p-3.5 transition">
                                <input type="radio" name="service_type" value="hybrid_ecosystem" class="sr-only">
                                <div class="font-mono text-[10px] text-emerald-300">03 · FULL STACK</div>
                                <div class="mt-1 text-sm font-bold text-white">Hybrid Paket</div>
                                <div class="mt-0.5 text-[11px] text-zinc-400">Web + Map + Integrasi</div>
                            </label>
                        </div>
                        <p data-error-for="service_type" class="mt-1.5 hidden text-xs text-rose-400"></p>
                    </div>

                    {{-- Identity Fields --}}
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="inquiry-name" class="block text-xs font-medium text-zinc-300">Nama / Studio</label>
                            <input
                                id="inquiry-name"
                                name="name"
                                type="text"
                                required
                                placeholder="Contoh: Dimas / Nusantara Games"
                                class="mt-1.5 w-full rounded-xl border border-white/10 bg-zinc-950/90 px-4 py-3 text-sm text-white placeholder-zinc-600 outline-none transition focus:border-emerald-400/70"
                            >
                            <p data-error-for="name" class="mt-1 hidden text-xs text-rose-400"></p>
                        </div>

                        <div>
                            <label for="inquiry-email" class="block text-xs font-medium text-zinc-300">Alamat Email</label>
                            <input
                                id="inquiry-email"
                                name="email"
                                type="email"
                                required
                                placeholder="nama@email.com"
                                class="mt-1.5 w-full rounded-xl border border-white/10 bg-zinc-950/90 px-4 py-3 text-sm text-white placeholder-zinc-600 outline-none transition focus:border-emerald-400/70"
                            >
                            <p data-error-for="email" class="mt-1 hidden text-xs text-rose-400"></p>
                        </div>
                    </div>

                    {{-- Discord, Budget & Timeline --}}
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="inquiry-discord" class="block text-xs font-medium text-zinc-300">Discord / WA (Opsional)</label>
                            <input
                                id="inquiry-discord"
                                name="discord_handle"
                                type="text"
                                placeholder="@username"
                                class="mt-1.5 w-full rounded-xl border border-white/10 bg-zinc-950/90 px-4 py-3 text-sm text-white placeholder-zinc-600 outline-none transition focus:border-emerald-400/70"
                            >
                        </div>

                        <div>
                            <label for="inquiry-budget" class="block text-xs font-medium text-zinc-300">Estimasi Budget</label>
                            <select
                                id="inquiry-budget"
                                name="budget_range"
                                class="mt-1.5 w-full rounded-xl border border-white/10 bg-zinc-950 px-3.5 py-3 text-sm text-white outline-none transition focus:border-emerald-400/70"
                            >
                                <option value="Rp 1.5jt – 3jt">Rp 1.5jt – 3jt</option>
                                <option value="Rp 3jt – 8jt" selected>Rp 3jt – 8jt</option>
                                <option value="Rp 8jt – 20jt">Rp 8jt – 20jt</option>
                                <option value="Rp 20jt+ / Custom Robux">Rp 20jt+ / Robux</option>
                            </select>
                            <p data-error-for="budget_range" class="mt-1 hidden text-xs text-rose-400"></p>
                        </div>

                        <div>
                            <label for="inquiry-timeline" class="block text-xs font-medium text-zinc-300">Target Waktu</label>
                            <select
                                id="inquiry-timeline"
                                name="timeline"
                                class="mt-1.5 w-full rounded-xl border border-white/10 bg-zinc-950 px-3.5 py-3 text-sm text-white outline-none transition focus:border-emerald-400/70"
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
                        <label for="inquiry-message" class="block text-xs font-medium text-zinc-300">Ceritakan Konsep Proyek Anda</label>
                        <textarea
                            id="inquiry-message"
                            name="message"
                            rows="4"
                            required
                            placeholder="Contoh: Saya ingin membuat map Roblox horor lokal atau website full-stack untuk komunitas game saya..."
                            class="mt-1.5 w-full rounded-xl border border-white/10 bg-zinc-950/90 px-4 py-3 text-sm text-white placeholder-zinc-600 outline-none transition focus:border-emerald-400/70"
                        ></textarea>
                        <p data-error-for="message" class="mt-1 hidden text-xs text-rose-400"></p>
                    </div>

                    <button
                        id="inquiry-submit-btn"
                        type="submit"
                        class="flex w-full cursor-pointer items-center justify-center gap-2.5 rounded-xl bg-gradient-to-r from-emerald-400 via-emerald-500 to-teal-400 px-6 py-3.5 text-sm font-bold text-zinc-950 shadow-lg shadow-emerald-500/20 transition hover:brightness-110 disabled:cursor-not-allowed disabled:opacity-60"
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
