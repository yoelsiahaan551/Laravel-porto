<header class="sticky top-0 z-40 px-4 pt-4 sm:px-6 lg:px-8">
    <nav class="glass-panel mx-auto flex max-w-7xl items-center justify-between rounded-2xl px-4 py-3 shadow-2xl shadow-black/50 sm:px-6">
        <a href="#top" class="group flex items-center gap-3">
            <div class="relative flex h-9 w-9 items-center justify-center overflow-hidden rounded-xl border border-white/15 bg-zinc-900 font-display text-sm font-bold transition group-hover:border-emerald-400/50">
                <span class="text-emerald-400">Y</span><span class="text-amber-400">S</span>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-display text-sm font-bold tracking-tight text-white sm:text-base">Yoel Siahaan</span>
                    <span class="hidden rounded-md border border-white/10 bg-white/5 px-1.5 py-0.5 font-mono text-[10px] text-zinc-400 sm:inline-block">@yoelsiahaan551</span>
                </div>
                <p class="font-mono text-[10px] tracking-wider text-zinc-400">WEB DEV × ROBLOX STUDIO</p>
            </div>
        </a>

        <div class="hidden items-center gap-1 md:flex">
            <a href="#projects" class="rounded-lg px-3.5 py-2 text-sm font-medium text-zinc-300 transition hover:bg-white/5 hover:text-white">Karya</a>
            <a href="#skills" class="rounded-lg px-3.5 py-2 text-sm font-medium text-zinc-300 transition hover:bg-white/5 hover:text-white">Keahlian</a>
            <a href="#workflow" class="rounded-lg px-3.5 py-2 text-sm font-medium text-zinc-300 transition hover:bg-white/5 hover:text-white">Alur Kerja</a>
            <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="rounded-lg px-3.5 py-2 text-sm font-medium text-zinc-300 transition hover:bg-white/5 hover:text-emerald-300">GitHub ↗</a>
        </div>

        <div class="flex items-center gap-3">
            <div class="hidden items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-500/10 px-3 py-1.5 font-mono text-[11px] text-emerald-300 lg:flex">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                </span>
                Open Collaboration
            </div>

            <a href="#contact" class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2 text-xs font-semibold text-zinc-950 transition hover:bg-zinc-200 sm:text-sm">
                <span>Hubungi Saya</span>
                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                </svg>
            </a>

            <button
                id="mobile-menu-btn"
                type="button"
                aria-expanded="false"
                aria-label="Toggle menu"
                class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-white/10 bg-zinc-900 text-zinc-300 transition hover:text-white md:hidden"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>
    </nav>

    {{-- Mobile drawer --}}
    <div id="mobile-menu-drawer" class="glass-panel mx-auto mt-2 hidden max-w-7xl rounded-2xl p-4 md:hidden">
        <div class="flex flex-col gap-1">
            <a href="#projects" class="rounded-xl px-4 py-2.5 text-sm font-medium text-zinc-200 hover:bg-white/5">Karya &amp; Proyek GitHub</a>
            <a href="#skills" class="rounded-xl px-4 py-2.5 text-sm font-medium text-zinc-200 hover:bg-white/5">Keahlian Web &amp; Roblox</a>
            <a href="#workflow" class="rounded-xl px-4 py-2.5 text-sm font-medium text-zinc-200 hover:bg-white/5">Alur Kerja</a>
            <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="rounded-xl px-4 py-2.5 text-sm font-medium text-zinc-200 hover:bg-white/5">GitHub (@yoelsiahaan551) ↗</a>
            <a href="#contact" class="rounded-xl px-4 py-2.5 text-sm font-medium text-emerald-300 hover:bg-emerald-500/10">Hubungi &amp; Kolaborasi</a>
        </div>
    </div>
</header>
