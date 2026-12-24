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
    class="reveal editorial-card editorial-card-hover card-sheen group flex w-[85vw] shrink-0 snap-start flex-col overflow-hidden rounded-[26px] sm:w-[360px] lg:w-[372px]"
>
    {{-- Visual Header: Official Roblox Image OR Warm Editorial Bespoke UI Preview --}}
    <div class="relative aspect-[16/10] w-full overflow-hidden border-b border-[#E4DACB] bg-[#EFE8DC]">
        @if ($project->image)
            <img
                src="{{ $project->image }}"
                alt="{{ $project->title }}"
                loading="lazy"
                class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
            >
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#261B15]/75 via-[#261B15]/15 to-transparent"></div>
        @elseif ($project->preview_type === 'toba')
            {{-- Warm Terracotta & Golden-Hour Danau Toba Sunset Illustration for Bersantai Sejenak --}}
            <div class="relative flex h-full flex-col justify-between overflow-hidden bg-gradient-to-b from-[#4A3327] via-[#8F5A3C] to-[#2B201A] px-5 pb-4 pt-14">
                <div class="pointer-events-none absolute right-10 top-6 h-24 w-24 rounded-full bg-[#F5C58B]/40 blur-2xl"></div>
                <svg class="pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 400 250" preserveAspectRatio="none" fill="none">
                    {{-- Warm Setting Sun --}}
                    <circle class="animate-sun-glow" cx="305" cy="94" r="24" fill="#F7D3A2" fill-opacity="0.88" />
                    {{-- Layered Samosir Highland Hills in Warm Olive & Umber --}}
                    <path d="M0 155 Q70 105 145 138 T290 120 T400 148 L400 250 L0 250 Z" fill="#495E4F" fill-opacity="0.72" />
                    <path d="M0 175 Q95 132 195 164 T400 155 L400 250 L0 250 Z" fill="#2E3B32" />
                    {{-- Lake Toba Water --}}
                    <rect x="0" y="176" width="400" height="74" fill="#231E1B" fill-opacity="0.9" />
                    <line x1="255" y1="190" x2="355" y2="190" stroke="#F5C58B" stroke-opacity="0.55" stroke-width="2" stroke-linecap="round" />
                    <line x1="275" y1="202" x2="335" y2="202" stroke="#E09B6B" stroke-opacity="0.38" stroke-width="1.5" stroke-linecap="round" />
                    {{-- Animated Spinning Bianglala (Ferris Wheel) on the hill --}}
                    <g transform="translate(88, 128)">
                        <line x1="0" y1="0" x2="-12" y2="34" stroke="#F7F3EC" stroke-opacity="0.65" stroke-width="1.5" />
                        <line x1="0" y1="0" x2="12" y2="34" stroke="#F7F3EC" stroke-opacity="0.65" stroke-width="1.5" />
                        <g class="animate-ferris-spin">
                            <circle cx="0" cy="0" r="24" stroke="#F7D3A2" stroke-width="1.5" stroke-dasharray="4 3" />
                            <circle cx="0" cy="0" r="14" stroke="#E6DDD0" stroke-opacity="0.55" stroke-width="1" />
                            <line x1="-24" y1="0" x2="24" y2="0" stroke="#F7D3A2" stroke-opacity="0.35" stroke-width="0.9" />
                            <line x1="0" y1="-24" x2="0" y2="24" stroke="#F7D3A2" stroke-opacity="0.35" stroke-width="0.9" />
                            <circle cx="0" cy="-24" r="2.5" fill="#F5C58B" />
                            <circle cx="0" cy="24" r="2.5" fill="#F5C58B" />
                            <circle cx="24" cy="0" r="2.5" fill="#F7F3EC" />
                            <circle cx="-24" cy="0" r="2.5" fill="#F7F3EC" />
                            <circle cx="17" cy="-17" r="2.3" fill="#E09B6B" />
                            <circle cx="-17" cy="-17" r="2.3" fill="#E09B6B" />
                            <circle cx="17" cy="17" r="2.3" fill="#E09B6B" />
                            <circle cx="-17" cy="17" r="2.3" fill="#E09B6B" />
                        </g>
                    </g>
                    {{-- Gently Swaying Kites in Highland Wind --}}
                    <g class="animate-kite-sway">
                        <polygon points="215,62 222,70 215,78 208,70" fill="#F7D3A2" fill-opacity="0.95" />
                        <path d="M215 78 Q210 92 220 102" stroke="#F7F3EC" stroke-opacity="0.55" stroke-width="1" />
                    </g>
                    <g class="animate-kite-sway" style="animation-delay: -1.4s;">
                        <polygon points="248,48 253,54 248,60 243,54" fill="#E09B6B" fill-opacity="0.9" />
                    </g>
                </svg>

                <div class="relative z-10 flex items-center justify-end">
                    <span class="rounded-full border border-[#F7F3EC]/20 bg-[#261B15]/75 px-3 py-1 font-mono text-[10px] text-[#F2D3B3] backdrop-blur-md">
                        2.6403° N, 98.8316° E · 901m
                    </span>
                </div>

                {{-- Frosted Chill Music Player Widget --}}
                <div class="relative z-10 flex items-center justify-between rounded-2xl border border-[#F7F3EC]/20 bg-[#261B15]/82 px-3.5 py-2.5 backdrop-blur-md">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#A85D34]/40 font-mono text-xs text-[#F7D3A2]">♫</span>
                        <div>
                            <div class="font-mono text-[10px] font-semibold text-[#FDFBF7]">Chill Music Player</div>
                            <div class="font-mono text-[9px] text-[#D4C4B2]">Lake Toba · 20 Relaxing Tracks</div>
                        </div>
                    </div>
                    <span class="rounded-full bg-[#F7F3EC]/15 px-2.5 py-0.5 font-mono text-[9px] text-[#F7F3EC]">10.2K Studs</span>
                </div>
            </div>
        @elseif ($project->preview_type === 'commerce')
            {{-- Warm Artisan Bakery Preview for BradkeryWeb --}}
            <div class="flex h-full flex-col justify-between bg-[#F3ECE1] px-5 pb-4 pt-14">
                <div class="flex items-center justify-between">
                    <span class="font-serif text-lg text-[#261B15]">Bradkery<span class="italic text-[#A85D34]">Web</span></span>
                    <span class="rounded-full border border-[#495E4F]/30 bg-[#495E4F]/10 px-2.5 py-0.5 font-mono text-[10px] font-medium text-[#3A4D3F]">VERCEL · LIVE</span>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border border-[#DFD3C3] bg-[#FDFBF7] p-3 shadow-xs">
                        <div class="h-11 rounded-xl bg-gradient-to-br from-[#C88A65]/40 via-[#E8D5C0] to-[#F7F3EC] p-2 font-mono text-[9px] font-semibold text-[#5E3A24]">
                            ARTISAN BAKERY
                        </div>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-[#261B15]">Sourdough Loaf</span>
                            <span class="font-mono text-[10px] text-[#A85D34]">Next 16</span>
                        </div>
                    </div>
                    <div class="flex flex-col justify-between rounded-2xl border border-[#DFD3C3] bg-[#261B15] p-3 text-[#F7F3EC]">
                        <div>
                            <div class="font-mono text-[9px] text-[#C7B8A8]">EXPRESS + MONGO</div>
                            <div class="mt-1 font-mono text-[10px] text-[#F2D3B3]">JWT Auth · Active</div>
                        </div>
                        <div class="rounded-full bg-[#A85D34] py-1.5 text-center font-mono text-[10px] font-semibold text-[#FDFBF7]">
                            bradkery-web ↗
                        </div>
                    </div>
                </div>
            </div>
        @elseif ($project->preview_type === 'dashboard')
            {{-- Warm Editorial Civic Portal Preview for Pengaduan Masyarakat --}}
            <div class="flex h-full flex-col justify-between bg-[#F1E9DD] px-5 pb-4 pt-14">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-[10px] text-[#6E5A4B]">pangaduan-masyarakat.vercel.app</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#495E4F]/30 bg-[#495E4F]/10 px-2.5 py-0.5 font-mono text-[10px] text-[#3A4D3F]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#495E4F]"></span>
                        ONLINE
                    </span>
                </div>

                <div class="grid grid-cols-12 gap-3">
                    <div class="col-span-7 rounded-2xl border border-[#DFD3C3] bg-[#FDFBF7] p-3">
                        <div class="flex items-center justify-between font-mono text-[10px] text-[#8B7564]">
                            <span>STATUS LAPORAN</span>
                            <span class="font-semibold text-[#495E4F]">VERIFIED</span>
                        </div>
                        <div class="mt-2.5 space-y-1.5 font-mono text-[10px]">
                            <div class="flex items-center justify-between gap-2 text-[#261B15]">
                                <span class="truncate">#LP-204 · Jalan Rusak</span>
                                <span class="shrink-0 text-[#495E4F]">Selesai</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 text-[#6E5A4B]">
                                <span class="truncate">#LP-205 · Lampu Jalan</span>
                                <span class="shrink-0 text-[#A85D34]">Proses</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-5 flex flex-col justify-between gap-2">
                        <div class="rounded-2xl border border-[#DFD3C3] bg-[#FDFBF7] p-2.5">
                            <div class="font-mono text-[9px] text-[#8B7564]">UPLOAD BUKTI</div>
                            <div class="mt-0.5 font-mono text-[11px] font-semibold text-[#261B15]">Multer + Cloud</div>
                        </div>
                        <div class="rounded-2xl border border-[#261B15]/15 bg-[#261B15] p-2.5 text-[#F7F3EC]">
                            <div class="font-mono text-[9px] text-[#C7B8A8]">DATABASE</div>
                            <div class="mt-0.5 font-mono text-[10px] font-semibold text-[#F2D3B3]">Supabase + SQL</div>
                        </div>
                    </div>
                </div>
            </div>
        @elseif ($project->preview_type === 'ticket')
            {{-- Warm Archival Concert Pass Preview for TicketWave --}}
            <div class="flex h-full flex-col justify-between bg-[#EFE8DC] px-5 pb-4 pt-14">
                <div class="flex items-center justify-between">
                    <span class="font-serif text-lg text-[#261B15]">Ticket<span class="italic text-[#A85D34]">Wave</span></span>
                    <span class="rounded-full border border-[#A85D34]/30 bg-[#A85D34]/10 px-2.5 py-0.5 font-mono text-[10px] font-medium text-[#8C4924]">QR CHECK-IN</span>
                </div>

                <div class="flex items-center justify-between gap-3 rounded-2xl border border-dashed border-[#C7B6A0] bg-[#FDFBF7] p-3.5 shadow-xs">
                    <div class="space-y-1">
                        <div class="font-mono text-[9px] font-semibold tracking-wider text-[#A85D34]">VIP FESTIVAL PASS</div>
                        <div class="font-serif text-base leading-tight text-[#261B15]">WaveFest Live 2026</div>
                        <div class="font-mono text-[10px] text-[#6E5A4B]">GATE A · html5-qrcode ✓</div>
                    </div>
                    <div class="grid h-12 w-12 shrink-0 grid-cols-4 gap-0.5 rounded-xl border border-[#DFD3C3] bg-[#261B15] p-1.5">
                        @foreach ([1,1,0,1, 1,0,1,0, 0,1,1,1, 1,0,1,1] as $cell)
                            <span class="rounded-[1px] {{ $cell ? 'bg-[#F7F3EC]' : 'bg-[#4E3B30]' }}"></span>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            {{-- Warm Editorial Education Suite Preview for SmartSchool & Perpustakaan --}}
            <div class="flex h-full flex-col justify-between bg-[#F3ECE1] px-5 pb-4 pt-14">
                <div class="flex items-center justify-between font-mono text-[10px]">
                    <span class="rounded-full border border-[#495E4F]/30 bg-[#495E4F]/10 px-2.5 py-0.5 text-[#3A4D3F]">SMARTSCHOOL</span>
                    <span class="text-[#8B7564]">NEXTAUTH + ZOD</span>
                    <span class="rounded-full border border-[#A85D34]/30 bg-[#A85D34]/10 px-2.5 py-0.5 text-[#8C4924]">PERPUSTAKAAN</span>
                </div>

                <div class="relative my-2 h-1 overflow-hidden rounded-full bg-[#DFD3C3]">
                    <div class="animate-pulse-line h-full w-1/3 rounded-full bg-gradient-to-r from-[#A85D34] via-[#495E4F] to-transparent"></div>
                </div>

                <div class="rounded-2xl border border-[#DFD3C3] bg-[#FDFBF7] p-3 font-mono text-[11px] leading-relaxed">
                    <div class="font-semibold text-[#261B15]">Next.js 16 · MySQL · App Router</div>
                    <div class="mt-0.5 text-[#6E5A4B]">Auth Session + Katalog Buku &amp; Dashboard Siswa</div>
                </div>
            </div>
        @endif

        {{-- Top-left Editorial Category Pill --}}
        <div class="absolute left-4 top-4 z-20">
            <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 font-mono text-[10px] font-semibold backdrop-blur-md {{ $project->image || $project->preview_type === 'toba' ? 'border-[#F7F3EC]/25 bg-[#261B15]/85 text-[#F7F3EC]' : 'border-[#DFD3C3] bg-[#FDFBF7]/95 text-[#261B15]' }}">
                <span class="h-1.5 w-1.5 rounded-full {{ $isRoblox ? 'bg-[#D98B5F]' : 'bg-[#495E4F]' }}"></span>
                {{ $project->badge }}
            </span>
        </div>
    </div>

    {{-- Card Body --}}
    <div class="flex flex-1 flex-col p-6">
        <div>
            <h3 class="font-serif text-[1.65rem] leading-tight text-[#261B15] transition group-hover:text-[#A85D34]">
                {{ $project->title }}
            </h3>
            <p class="mt-1 text-xs font-medium text-[#8B7564]">{{ $project->subtitle }}</p>
        </div>

        <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-[#5E4B3E]">
            {{ $project->description }}
        </p>

        {{-- Key Metrics Row --}}
        <div class="mt-5 grid grid-cols-3 gap-2 border-y border-[#E4DACB] py-3.5">
            @foreach ($primaryMetrics as $metric)
                <div>
                    <div class="font-serif text-lg leading-tight {{ $isRoblox ? 'text-[#A85D34]' : 'text-[#261B15]' }}">{{ $metric['value'] }}</div>
                    <div class="mt-0.5 font-mono text-[10px] text-[#8B7564]">{{ $metric['label'] }}</div>
                </div>
            @endforeach
        </div>

        {{-- Tech Stack & Actions --}}
        <div class="mt-5 flex flex-1 flex-col justify-end gap-4">
            <div class="flex flex-wrap gap-1.5">
                @foreach (collect($project->tech_stack)->take(4) as $tag)
                    <span class="rounded-full border border-[#E4DACB] bg-[#F7F3EC] px-2.5 py-1 font-mono text-[10px] text-[#5E4B3E]">
                        {{ $tag }}
                    </span>
                @endforeach
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    data-open-project="{{ $project->slug }}"
                    class="flex flex-1 cursor-pointer items-center justify-between rounded-full border border-[#D8CBB8] bg-[#F7F3EC] px-4 py-2.5 text-xs font-semibold text-[#261B15] transition hover:border-[#261B15] hover:bg-[#261B15] hover:text-[#F7F3EC]"
                >
                    <span>Detail Proyek</span>
                    <span class="font-mono text-xs">→</span>
                </button>

                @if ($isExternalLive)
                    <a
                        href="{{ $project->live_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex shrink-0 items-center gap-1 rounded-full px-4 py-2.5 font-mono text-[11px] font-semibold text-[#FDFBF7] transition {{ $isRoblox ? 'bg-[#A85D34] hover:bg-[#8C4924]' : 'bg-[#495E4F] hover:bg-[#3A4D3F]' }}"
                    >
                        {{ $liveLabel }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</article>
