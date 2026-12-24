<header class="sticky top-0 z-40 border-b border-[#E4DACB] bg-[#F7F3EC]/88 backdrop-blur-xl">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">
        <a href="#top" class="group flex items-center gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#261B15] font-serif text-base text-[#F7F3EC] transition group-hover:bg-[#A85D34]">
                YS
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-serif text-xl leading-none tracking-tight text-[#261B15]">Yoel Siahaan</span>
                    <span class="hidden rounded-full border border-[#DFD3C3] bg-[#EFE8DC] px-2 py-0.5 font-mono text-[10px] text-[#6E5A4B] sm:inline-block">@yoelsiahaan551</span>
                </div>
                <p class="mt-0.5 font-mono text-[10px] uppercase tracking-[0.14em] text-[#8B7564]">Web Dev · Roblox Studio</p>
            </div>
        </a>

        <div class="hidden items-center gap-1 md:flex">
            <a href="#projects" class="rounded-full px-4 py-2 text-sm font-medium text-[#5E4B3E] transition hover:bg-[#EFE8DC] hover:text-[#261B15]">Karya</a>
            <a href="#skills" class="rounded-full px-4 py-2 text-sm font-medium text-[#5E4B3E] transition hover:bg-[#EFE8DC] hover:text-[#261B15]">Keahlian</a>
            <a href="#workflow" class="rounded-full px-4 py-2 text-sm font-medium text-[#5E4B3E] transition hover:bg-[#EFE8DC] hover:text-[#261B15]">Alur Kerja</a>
            <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="rounded-full px-4 py-2 text-sm font-medium text-[#5E4B3E] transition hover:bg-[#EFE8DC] hover:text-[#A85D34]">GitHub ↗</a>
        </div>

        <div class="flex items-center gap-3">
            <div class="hidden items-center gap-2 rounded-full border border-[#495E4F]/25 bg-[#495E4F]/10 px-3 py-1.5 font-mono text-[11px] text-[#3A4D3F] lg:flex">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#495E4F] opacity-60"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-[#495E4F]"></span>
                </span>
                Available for Work ☕🐮
            </div>

            <a href="#contact" class="inline-flex items-center gap-2 rounded-full bg-[#261B15] px-5 py-2.5 text-xs font-semibold text-[#F7F3EC] transition hover:bg-[#A85D34] sm:text-sm">
                <span>Hubungi Saya</span>
                <span>→</span>
            </a>

            <button
                id="mobile-menu-btn"
                type="button"
                aria-expanded="false"
                aria-label="Toggle menu"
                class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#DFD3C3] bg-[#FDFBF7] text-[#261B15] transition hover:border-[#261B15] md:hidden"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>
    </nav>

    {{-- Mobile drawer --}}
    <div id="mobile-menu-drawer" class="hidden border-t border-[#E4DACB] bg-[#FDFBF7] px-6 py-4 md:hidden">
        <div class="flex flex-col gap-1">
            <a href="#projects" class="rounded-xl px-4 py-2.5 text-sm font-medium text-[#261B15] hover:bg-[#EFE8DC]">Karya &amp; Proyek GitHub</a>
            <a href="#skills" class="rounded-xl px-4 py-2.5 text-sm font-medium text-[#261B15] hover:bg-[#EFE8DC]">Keahlian Web &amp; Roblox</a>
            <a href="#workflow" class="rounded-xl px-4 py-2.5 text-sm font-medium text-[#261B15] hover:bg-[#EFE8DC]">Alur Kerja</a>
            <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="rounded-xl px-4 py-2.5 text-sm font-medium text-[#5E4B3E] hover:bg-[#EFE8DC]">GitHub (@yoelsiahaan551) ↗</a>
            <a href="#contact" class="mt-1 rounded-xl bg-[#261B15] px-4 py-2.5 text-center text-sm font-semibold text-[#F7F3EC]">Hubungi &amp; Kolaborasi</a>
        </div>
    </div>
</header>
