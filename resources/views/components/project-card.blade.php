@props(['project'])

@php
    $isRoblox = $project->category === 'roblox';
    $primaryMetrics = collect($project->metrics)->take(3);
    $isExternalLive = $project->live_url && str_starts_with($project->live_url, 'http');
    $liveLabel = $isRoblox
        ? (str_contains((string) $project->live_url, 'roblox.com') ? 'Main di Roblox ↗' : 'Repo Luau ↗')
        : (str_contains((string) $project->live_url, 'vercel.app') ? 'Live Demo ↗' : 'GitHub ↗');
@endphp

<article
    data-project-card
    data-category="{{ $project->category }}"
    class="reveal glass-panel glass-panel-hover group flex flex-col overflow-hidden rounded-3xl {{ $isRoblox ? 'hover:shadow-2xl hover:shadow-amber-500/10' : 'hover:shadow-2xl hover:shadow-emerald-500/10' }}"
>
    {{-- Visual Header: Either Official 3D Roblox Image OR Bespoke Live Preview --}}
    <div class="relative aspect-[16/10] w-full overflow-hidden border-b border-white/8 bg-zinc-950">
        @if ($project->image)
            <img
                src="{{ $project->image }}"
                alt="{{ $project->title }}"
                loading="lazy"
                class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
            >
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-zinc-950 via-zinc-950/20 to-transparent"></div>
        @elseif ($project->preview_type === 'toba')
            {{-- Bespoke Golden-Hour Danau Toba & Bianglala Sunset Scene for Bersantai Sejenak --}}
            <div class="relative flex h-full flex-col justify-between overflow-hidden bg-gradient-to-b from-[#1e1b2e] via-[#3a2634] to-[#0f172a] px-5 pb-4 pt-14">
                {{-- Sunset glow & SVG Lake Toba Caldera + Bianglala --}}
                <div class="pointer-events-none absolute right-10 top-6 h-24 w-24 rounded-full bg-amber-400/35 blur-2xl"></div>
                <svg class="pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 400 250" preserveAspectRatio="none" fill="none">
                    {{-- Setting sun --}}
                    <circle cx="305" cy="92" r="24" fill="#FBBF24" fill-opacity="0.75" />
                    {{-- Distant Samosir Highland Hills --}}
                    <path d="M0 155 Q70 105 145 138 T290 120 T400 148 L400 250 L0 250 Z" fill="#134E4A" fill-opacity="0.65" />
                    <path d="M0 175 Q95 132 195 164 T400 155 L400 250 L0 250 Z" fill="#0F2E2B" />
                    {{-- Lake Toba Water --}}
                    <rect x="0" y="176" width="400" height="74" fill="#0B1F2E" fill-opacity="0.92" />
                    <line x1="255" y1="190" x2="355" y2="190" stroke="#FBBF24" stroke-opacity="0.45" stroke-width="2" stroke-linecap="round" />
                    <line x1="275" y1="202" x2="335" y2="202" stroke="#F59E0B" stroke-opacity="0.3" stroke-width="1.5" stroke-linecap="round" />
                    {{-- Bianglala (Ferris Wheel) on the hill --}}
                    <g transform="translate(88, 128)">
                        <circle cx="0" cy="0" r="24" stroke="#FCD34D" stroke-width="1.5" stroke-dasharray="4 3" />
                        <circle cx="0" cy="0" r="14" stroke="#34D399" stroke-opacity="0.6" stroke-width="1" />
                        <line x1="0" y1="0" x2="-12" y2="34" stroke="#E4E4E7" stroke-opacity="0.6" stroke-width="1.5" />
                        <line x1="0" y1="0" x2="12" y2="34" stroke="#E4E4E7" stroke-opacity="0.6" stroke-width="1.5" />
                        <circle cx="0" cy="-24" r="2.2" fill="#F59E0B" />
                        <circle cx="24" cy="0" r="2.2" fill="#34D399" />
                        <circle cx="-24" cy="0" r="2.2" fill="#34D399" />
                        <circle cx="17" cy="-17" r="2.2" fill="#FDE68A" />
                        <circle cx="-17" cy="-17" r="2.2" fill="#FDE68A" />
                    </g>
                    {{-- Flying Kites in Highland Wind --}}
                    <polygon points="215,62 222,70 215,78 208,70" fill="#F59E0B" fill-opacity="0.9" />
                    <path d="M215 78 Q210 92 220 102" stroke="#FDE68A" stroke-opacity="0.55" stroke-width="1" />
                    <polygon points="248,48 253,54 248,60 243,54" fill="#34D399" fill-opacity="0.85" />
                </svg>

                <div class="relative z-10 flex items-center justify-end">
                    <span class="rounded-lg border border-white/15 bg-zinc-950/70 px-2.5 py-1 font-mono text-[10px] text-amber-200 backdrop-blur-md">
                        2.6403° N, 98.8316° E · 901m
                    </span>
                </div>

                {{-- Frosted Chill Music Player Widget (from ChillMusicPlayer.client.luau) --}}
                <div class="relative z-10 flex items-center justify-between rounded-xl border border-white/15 bg-zinc-950/80 px-3.5 py-2.5 backdrop-blur-md">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-amber-400/20 font-mono text-xs text-amber-300">♫</span>
                        <div>
                            <div class="font-mono text-[10px] font-semibold text-white">Chill Music Player</div>
                            <div class="font-mono text-[9px] text-zinc-400">Lake Toba · 20 Relaxing Tracks</div>
                        </div>
                    </div>
                    <span class="rounded-md bg-emerald-500/20 px-2 py-0.5 font-mono text-[9px] text-emerald-300">10.2K Studs</span>
                </div>
            </div>
        @elseif ($project->preview_type === 'commerce')
            {{-- Bespoke BradkeryWeb Bakery Store Mini-UI --}}
            <div class="flex h-full flex-col justify-between bg-zinc-950 bg-architect-grid px-5 pb-4 pt-14">
                <div class="flex items-center justify-between">
                    <span class="font-display text-xs font-bold tracking-wide text-white">BRADKERY<span class="text-amber-300">WEB</span></span>
                    <span class="rounded-md border border-emerald-400/30 bg-emerald-500/10 px-2 py-0.5 font-mono text-[10px] text-emerald-300">VERCEL · LIVE</span>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-xl border border-white/10 bg-zinc-900/90 p-3">
                        <div class="h-11 rounded-lg bg-gradient-to-br from-amber-500/35 via-orange-900/40 to-zinc-900 p-2 font-mono text-[9px] text-amber-200">
                            ARTISAN BREAD
                        </div>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-white">Sourdough Loaf</span>
                            <span class="font-mono text-[10px] text-emerald-400">Next 16</span>
                        </div>
                    </div>
                    <div class="flex flex-col justify-between rounded-xl border border-emerald-400/20 bg-zinc-900/90 p-3">
                        <div>
                            <div class="font-mono text-[9px] text-zinc-400">EXPRESS + MONGO</div>
                            <div class="mt-1 font-mono text-[10px] text-emerald-300">JWT Auth · Active</div>
                        </div>
                        <div class="rounded-lg bg-emerald-400 py-1.5 text-center font-mono text-[10px] font-bold text-zinc-950">
                            bradkery-web ↗
                        </div>
                    </div>
                </div>
            </div>
        @elseif ($project->preview_type === 'dashboard')
            {{-- Bespoke Pengaduan Masyarakat Mini-UI --}}
            <div class="flex h-full flex-col justify-between bg-zinc-950 bg-dot-matrix px-5 pb-4 pt-14">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-[10px] text-zinc-400">pangaduan-masyarakat.vercel.app</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/15 px-2.5 py-0.5 font-mono text-[10px] text-emerald-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        ONLINE
                    </span>
                </div>

                <div class="grid grid-cols-12 gap-3">
                    <div class="col-span-7 rounded-xl border border-white/8 bg-zinc-900/90 p-3">
                        <div class="flex items-center justify-between font-mono text-[10px] text-zinc-400">
                            <span>STATUS LAPORAN</span>
                            <span class="text-emerald-400">VERIFIED</span>
                        </div>
                        <div class="mt-2.5 space-y-1.5 font-mono text-[10px]">
                            <div class="flex items-center justify-between text-zinc-300">
                                <span>#LP-204 · Jalan Rusak</span>
                                <span class="text-emerald-400">Selesai</span>
                            </div>
                            <div class="flex items-center justify-between text-zinc-400">
                                <span>#LP-205 · Lampu Jalan</span>
                                <span class="text-amber-300">Proses</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-5 flex flex-col justify-between gap-2">
                        <div class="rounded-xl border border-white/8 bg-zinc-900/90 p-2.5">
                            <div class="font-mono text-[9px] text-zinc-500">UPLOAD BUKTI</div>
                            <div class="mt-0.5 font-mono text-[11px] font-semibold text-white">Multer + Cloud</div>
                        </div>
                        <div class="rounded-xl border border-emerald-400/20 bg-emerald-500/10 p-2.5">
                            <div class="font-mono text-[9px] text-emerald-300/80">DATABASE</div>
                            <div class="mt-0.5 font-mono text-[10px] font-semibold text-emerald-300">Supabase + SQL</div>
                        </div>
                    </div>
                </div>
            </div>
        @elseif ($project->preview_type === 'ticket')
            {{-- Bespoke TicketWave Concert QR E-Ticketing Mini-UI --}}
            <div class="flex h-full flex-col justify-between bg-zinc-950 bg-architect-grid px-5 pb-4 pt-14">
                <div class="flex items-center justify-between">
                    <span class="font-display text-xs font-bold text-white">TICKET<span class="text-emerald-400">WAVE</span></span>
                    <span class="rounded-md border border-amber-400/30 bg-amber-500/10 px-2 py-0.5 font-mono text-[10px] text-amber-300">QR CHECK-IN</span>
                </div>

                <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-zinc-900/95 p-3">
                    <div class="space-y-1">
                        <div class="font-mono text-[9px] text-emerald-400">VIP FESTIVAL PASS</div>
                        <div class="font-display text-xs font-bold text-white">WaveFest Live 2026</div>
                        <div class="font-mono text-[10px] text-zinc-400">GATE A · html5-qrcode ✓</div>
                    </div>
                    {{-- Stylized QR matrix --}}
                    <div class="grid h-12 w-12 shrink-0 grid-cols-4 gap-0.5 rounded-lg bg-white p-1.5">
                        @foreach ([1,1,0,1, 1,0,1,0, 0,1,1,1, 1,0,1,1] as $cell)
                            <span class="rounded-[1px] {{ $cell ? 'bg-zinc-950' : 'bg-zinc-200' }}"></span>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            {{-- Bespoke SmartSchool & Perpustakaan Digital Mini-UI --}}
            <div class="flex h-full flex-col justify-between bg-zinc-950 bg-dot-matrix px-5 pb-4 pt-14">
                <div class="flex items-center justify-between font-mono text-[10px]">
                    <span class="rounded-md border border-emerald-400/30 bg-emerald-500/10 px-2 py-0.5 text-emerald-300">SMARTSCHOOL</span>
                    <span class="text-zinc-500">NEXTAUTH + ZOD</span>
                    <span class="rounded-md border border-amber-400/30 bg-amber-500/10 px-2 py-0.5 text-amber-300">PERPUSTAKAAN</span>
                </div>

                <div class="relative my-2 h-1 overflow-hidden rounded-full bg-zinc-800">
                    <div class="animate-pulse-line h-full w-1/3 rounded-full bg-gradient-to-r from-emerald-400 via-amber-400 to-transparent"></div>
                </div>

                <div class="rounded-xl border border-white/10 bg-zinc-900/95 p-3 font-mono text-[11px] leading-relaxed text-zinc-300">
                    <div class="text-emerald-400">Next.js 16 · MySQL · App Router</div>
                    <div class="mt-0.5 text-zinc-400">Auth Session + Katalog Buku &amp; Dashboard Siswa</div>
                </div>
            </div>
        @endif

        {{-- Top-left Category Badge --}}
        <div class="absolute left-4 top-4 z-20">
            <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 font-mono text-[11px] font-medium backdrop-blur-md {{ $isRoblox ? 'border-amber-400/35 bg-zinc-950/85 text-amber-300' : 'border-emerald-400/35 bg-zinc-950/85 text-emerald-300' }}">
                <span class="h-1.5 w-1.5 rounded-full {{ $isRoblox ? 'bg-amber-400' : 'bg-emerald-400' }}"></span>
                {{ $project->badge }}
            </span>
        </div>
    </div>

    {{-- Card Body --}}
    <div class="flex flex-1 flex-col p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h3 class="font-display text-xl font-bold text-white transition group-hover:{{ $isRoblox ? 'text-amber-300' : 'text-emerald-300' }}">
                    {{ $project->title }}
                </h3>
                <p class="mt-1 text-xs font-medium text-zinc-400">{{ $project->subtitle }}</p>
            </div>
        </div>

        <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-zinc-400">
            {{ $project->description }}
        </p>

        {{-- Key Metrics Row --}}
        <div class="mt-5 grid grid-cols-3 gap-2 border-y border-white/8 py-3.5">
            @foreach ($primaryMetrics as $metric)
                <div>
                    <div class="font-display text-sm font-bold {{ $isRoblox ? 'text-amber-300' : 'text-emerald-300' }}">{{ $metric['value'] }}</div>
                    <div class="font-mono text-[10px] text-zinc-500">{{ $metric['label'] }}</div>
                </div>
            @endforeach
        </div>

        {{-- Tech Stack & Actions --}}
        <div class="mt-5 flex flex-1 flex-col justify-end gap-4">
            <div class="flex flex-wrap gap-1.5">
                @foreach (collect($project->tech_stack)->take(4) as $tag)
                    <span class="rounded-md border border-white/8 bg-zinc-900/90 px-2.5 py-1 font-mono text-[11px] text-zinc-300">
                        {{ $tag }}
                    </span>
                @endforeach
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    data-open-project="{{ $project->slug }}"
                    class="flex flex-1 cursor-pointer items-center justify-between rounded-xl border border-white/10 bg-white/[0.03] px-3.5 py-2.5 text-xs font-semibold text-zinc-200 transition hover:border-white/25 hover:bg-white/[0.08] hover:text-white"
                >
                    <span>Detail Proyek</span>
                    <span class="font-mono text-xs">→</span>
                </button>

                @if ($isExternalLive)
                    <a
                        href="{{ $project->live_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex shrink-0 items-center gap-1 rounded-xl border px-3.5 py-2.5 font-mono text-xs font-semibold transition {{ $isRoblox ? 'border-amber-400/35 bg-amber-500/10 text-amber-300 hover:bg-amber-500/20' : 'border-emerald-400/35 bg-emerald-500/10 text-emerald-300 hover:bg-emerald-500/20' }}"
                    >
                        {{ $liveLabel }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</article>
