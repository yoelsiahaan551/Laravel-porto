<div id="project-modal" class="fixed inset-0 z-50 hidden overflow-y-auto p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div id="project-modal-backdrop" class="fixed inset-0 bg-black/80 backdrop-blur-md"></div>

    <div class="relative mx-auto my-6 max-w-3xl overflow-hidden rounded-3xl border border-white/15 bg-[#101014] shadow-2xl">
        {{-- Close button --}}
        <button
            id="project-modal-close"
            type="button"
            aria-label="Tutup detail proyek"
            class="absolute right-4 top-4 z-20 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-white/15 bg-zinc-950/85 text-zinc-300 backdrop-blur-md transition hover:border-white/40 hover:text-white"
        >
            ✕
        </button>

        {{-- Dynamic Media Header --}}
        <div id="modal-media" class="relative overflow-hidden border-b border-white/10 bg-zinc-950"></div>

        {{-- Body --}}
        <div class="p-6 sm:p-8">
            <span id="modal-badge" class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 font-mono text-xs font-medium"></span>

            <h3 id="modal-title" class="mt-3 font-display text-2xl font-bold text-white sm:text-3xl"></h3>
            <p id="modal-subtitle" class="mt-1 text-sm text-zinc-400"></p>

            <p id="modal-description" class="mt-5 text-sm leading-relaxed text-zinc-300 sm:text-base"></p>

            {{-- Metrics Grid --}}
            <div id="modal-metrics" class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4"></div>

            {{-- Challenge vs Solution --}}
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-white/8 bg-zinc-900/50 p-4">
                    <p class="font-mono text-[11px] uppercase tracking-wider text-rose-300">Tantangan Teknis</p>
                    <p id="modal-challenge" class="mt-2 text-xs leading-relaxed text-zinc-300 sm:text-sm"></p>
                </div>
                <div class="rounded-2xl border border-white/8 bg-zinc-900/50 p-4">
                    <p class="font-mono text-[11px] uppercase tracking-wider text-emerald-300">Implementasi &amp; Solusi</p>
                    <p id="modal-solution" class="mt-2 text-xs leading-relaxed text-zinc-300 sm:text-sm"></p>
                </div>
            </div>

            {{-- Stack + Action Links --}}
            <div class="mt-6 flex flex-col justify-between gap-5 border-t border-white/10 pt-6">
                <div id="modal-tech-stack" class="flex flex-wrap gap-2"></div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div id="modal-links" class="flex flex-wrap items-center gap-2.5"></div>

                    <button
                        id="modal-order-similar"
                        type="button"
                        class="shrink-0 cursor-pointer rounded-xl bg-white px-5 py-2.5 text-xs font-bold text-zinc-950 transition hover:bg-zinc-200 sm:text-sm"
                    >
                        Diskusi Proyek Serupa →
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
