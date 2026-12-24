<div id="project-modal" class="fixed inset-0 z-50 hidden overflow-y-auto p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div id="project-modal-backdrop" class="fixed inset-0 bg-[#261B15]/60 backdrop-blur-md"></div>

    <div class="relative mx-auto my-6 max-w-3xl overflow-hidden rounded-[28px] border border-[#E4DACB] bg-[#FDFBF7] shadow-2xl shadow-[#261B15]/30">
        {{-- Close button --}}
        <button
            id="project-modal-close"
            type="button"
            aria-label="Tutup detail proyek"
            class="absolute right-4 top-4 z-20 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-[#F7F3EC]/30 bg-[#261B15]/85 text-[#F7F3EC] backdrop-blur-md transition hover:bg-[#A85D34]"
        >
            ✕
        </button>

        {{-- Dynamic Media Header --}}
        <div id="modal-media" class="relative overflow-hidden border-b border-[#E4DACB] bg-[#261B15]"></div>

        {{-- Body --}}
        <div class="p-6 sm:p-8">
            <span id="modal-badge" class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 font-mono text-xs font-medium"></span>

            <h3 id="modal-title" class="mt-3 font-serif text-3xl leading-tight text-[#261B15] sm:text-4xl"></h3>
            <p id="modal-subtitle" class="mt-1 text-sm text-[#8B7564]"></p>

            <p id="modal-description" class="mt-5 text-sm leading-relaxed text-[#5E4B3E] sm:text-base"></p>

            {{-- Metrics Grid --}}
            <div id="modal-metrics" class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4"></div>

            {{-- Challenge vs Solution --}}
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-[#E4DACB] bg-[#F7F3EC] p-4">
                    <p class="font-mono text-[11px] font-semibold uppercase tracking-wider text-[#A85D34]">Tantangan Teknis</p>
                    <p id="modal-challenge" class="mt-2 text-xs leading-relaxed text-[#5E4B3E] sm:text-sm"></p>
                </div>
                <div class="rounded-2xl border border-[#E4DACB] bg-[#F7F3EC] p-4">
                    <p class="font-mono text-[11px] font-semibold uppercase tracking-wider text-[#495E4F]">Implementasi &amp; Solusi</p>
                    <p id="modal-solution" class="mt-2 text-xs leading-relaxed text-[#5E4B3E] sm:text-sm"></p>
                </div>
            </div>

            {{-- Stack + Action Links --}}
            <div class="mt-6 flex flex-col justify-between gap-5 border-t border-[#E4DACB] pt-6">
                <div id="modal-tech-stack" class="flex flex-wrap gap-2"></div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div id="modal-links" class="flex flex-wrap items-center gap-2.5"></div>

                    <button
                        id="modal-order-similar"
                        type="button"
                        class="shrink-0 cursor-pointer rounded-full bg-[#261B15] px-5 py-2.5 text-xs font-semibold text-[#F7F3EC] transition hover:bg-[#A85D34] sm:text-sm"
                    >
                        Diskusi Proyek Serupa →
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
