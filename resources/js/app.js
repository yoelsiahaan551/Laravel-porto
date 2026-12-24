document.addEventListener('DOMContentLoaded', () => {
    initCursorSpotlight();
    initMobileMenu();
    initHeroModeSwitcher();
    initHeroViewportGallery();
    initTiltCards();
    initProjectFilters();
    initProjectModal();
    initScrollReveal();
    initInquiryForm();
});

/**
 * Ambient spotlight following cursor on hero & showcase surfaces
 */
function initCursorSpotlight() {
    const spotlight = document.getElementById('cursor-spotlight');
    if (!spotlight || window.matchMedia('(pointer: coarse)').matches) return;

    let rafId = null;
    window.addEventListener('mousemove', (e) => {
        if (rafId) cancelAnimationFrame(rafId);
        rafId = requestAnimationFrame(() => {
            spotlight.style.background = `radial-gradient(640px circle at ${e.clientX}px ${e.clientY}px, rgba(16, 185, 129, 0.07), rgba(245, 158, 11, 0.04) 38%, transparent 72%)`;
        });
    });
}

/**
 * Mobile navigation drawer toggle
 */
function initMobileMenu() {
    const btn = document.getElementById('mobile-menu-btn');
    const drawer = document.getElementById('mobile-menu-drawer');
    if (!btn || !drawer) return;

    btn.addEventListener('click', () => {
        const isOpen = !drawer.classList.contains('hidden');
        drawer.classList.toggle('hidden');
        btn.setAttribute('aria-expanded', String(!isOpen));
    });

    drawer.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            drawer.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
        });
    });
}

/**
 * Dual-discipline Hero Mode Switcher (Hybrid / Web / Roblox)
 */
function initHeroModeSwitcher() {
    const buttons = document.querySelectorAll('[data-hero-mode]');
    const subtitleEl = document.getElementById('hero-dynamic-subtitle');
    const stageRoblox = document.getElementById('hero-stage-roblox');
    const stageWeb = document.getElementById('hero-stage-web');
    const glowPrimary = document.getElementById('hero-glow-primary');
    const glowSecondary = document.getElementById('hero-glow-secondary');

    if (!buttons.length) return;

    const modeCopy = {
        hybrid: 'Merakit aplikasi web modern (Laravel, Next.js, Express) sekaligus membangun dunia 3D Roblox bernuansa lokal Indonesia—mulai dari horor co-op Setan Panjang: Begu Ganjang hingga map santai Bersantai Sejenak di Danau Toba.',
        web: 'Membangun web full-stack modern yang sudah teruji di GitHub @yoelsiahaan551 & live di Vercel—seperti BradkeryWeb, Pengaduan Masyarakat, TicketWave QR, hingga SmartSchool & Perpustakaan.',
        roblox: 'Mendesain map 3D & sistem Luau modular via Rojo di Roblox Studio (@yoelaseli): horor survival co-op Setan Panjang: Begu Ganjang (KM 20) dan wisata santai Danau Toba Bersantai Sejenak.',
    };

    const setActiveMode = (mode) => {
        buttons.forEach((btn) => {
            const active = btn.dataset.heroMode === mode;
            btn.setAttribute('aria-pressed', String(active));
            btn.classList.toggle('bg-white', active);
            btn.classList.toggle('text-zinc-950', active);
            btn.classList.toggle('shadow-sm', active);
            btn.classList.toggle('text-zinc-400', !active);
            btn.classList.toggle('hover:text-white', !active);
        });

        if (subtitleEl && modeCopy[mode]) {
            subtitleEl.textContent = modeCopy[mode];
        }

        if (stageRoblox && stageWeb) {
            if (mode === 'web') {
                stageRoblox.classList.add('hidden');
                stageWeb.classList.remove('hidden');
            } else {
                stageWeb.classList.add('hidden');
                stageRoblox.classList.remove('hidden');
            }
        }

        if (glowPrimary && glowSecondary) {
            if (mode === 'web') {
                glowPrimary.style.opacity = '0.9';
                glowSecondary.style.opacity = '0.2';
            } else if (mode === 'roblox') {
                glowPrimary.style.opacity = '0.2';
                glowSecondary.style.opacity = '0.95';
            } else {
                glowPrimary.style.opacity = '0.65';
                glowSecondary.style.opacity = '0.65';
            }
        }
    };

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => setActiveMode(btn.dataset.heroMode));
    });
}

/**
 * Interactive Roblox Studio 3D Map viewport camera switcher in Hero
 */
function initHeroViewportGallery() {
    const thumbButtons = document.querySelectorAll('[data-viewport-scene]');
    const mainImg = document.getElementById('hero-viewport-image');
    const titleEl = document.getElementById('hero-viewport-title');
    const coordsEl = document.getElementById('hero-viewport-coords');
    const lightingEl = document.getElementById('hero-viewport-lighting');
    const inspectBtn = document.getElementById('hero-viewport-inspect');

    if (!thumbButtons.length || !mainImg) return;

    thumbButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            thumbButtons.forEach((item) => {
                item.classList.remove('border-amber-400/80', 'bg-amber-500/15', 'text-amber-300');
                item.classList.add('border-white/10', 'bg-zinc-900/80', 'text-zinc-400');
            });
            btn.classList.remove('border-white/10', 'bg-zinc-900/80', 'text-zinc-400');
            btn.classList.add('border-amber-400/80', 'bg-amber-500/15', 'text-amber-300');

            mainImg.style.opacity = '0.35';
            setTimeout(() => {
                mainImg.src = btn.dataset.sceneImage;
                mainImg.alt = btn.dataset.sceneTitle;
                if (titleEl) titleEl.textContent = btn.dataset.sceneTitle;
                if (coordsEl) coordsEl.textContent = btn.dataset.sceneCoords;
                if (lightingEl) lightingEl.textContent = btn.dataset.sceneLighting;
                if (inspectBtn && btn.dataset.sceneSlug) {
                    inspectBtn.dataset.openProject = btn.dataset.sceneSlug;
                }
                mainImg.style.opacity = '1';
            }, 140);
        });
    });
}

/**
 * Subtle 3D perspective tilt on hero stage
 */
function initTiltCards() {
    if (window.matchMedia('(pointer: coarse)').matches) return;

    document.querySelectorAll('[data-tilt-card]').forEach((card) => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            card.style.transform = `rotateY(${(x * 7).toFixed(2)}deg) rotateX(${(-y * 7).toFixed(2)}deg)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'rotateY(0deg) rotateX(0deg)';
        });
    });
}

/**
 * Interactive project filter tabs (All / Roblox Maps / Web Apps)
 */
function initProjectFilters() {
    const filterButtons = document.querySelectorAll('[data-project-filter]');
    const projectCards = document.querySelectorAll('[data-project-card]');
    const counterEl = document.getElementById('visible-projects-count');

    if (!filterButtons.length || !projectCards.length) return;

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const category = btn.dataset.projectFilter;

            filterButtons.forEach((item) => {
                const isActive = item === btn;
                item.setAttribute('aria-pressed', String(isActive));
                item.classList.toggle('bg-white', isActive);
                item.classList.toggle('text-zinc-950', isActive);
                item.classList.toggle('border-white', isActive);
                item.classList.toggle('bg-zinc-900/80', !isActive);
                item.classList.toggle('text-zinc-400', !isActive);
                item.classList.toggle('border-white/10', !isActive);
            });

            let visible = 0;
            projectCards.forEach((card) => {
                const match = category === 'all' || card.dataset.category === category;
                card.classList.toggle('hidden', !match);
                if (match) {
                    visible += 1;
                    card.classList.remove('is-visible');
                    requestAnimationFrame(() => card.classList.add('is-visible'));
                }
            });

            if (counterEl) {
                counterEl.textContent = `${visible} Proyek Ditampilkan`;
            }
        });
    });
}

/**
 * Case study modal for inspecting project details
 */
function initProjectModal() {
    const modal = document.getElementById('project-modal');
    const backdrop = document.getElementById('project-modal-backdrop');
    const closeBtn = document.getElementById('project-modal-close');
    const orderBtn = document.getElementById('modal-order-similar');

    if (!modal) return;

    const projectsMap = window.__PORTFOLIO_PROJECTS__ || {};

    const openModal = (slug) => {
        const project = projectsMap[slug];
        if (!project) return;

        const isRoblox = project.category === 'roblox';

        document.getElementById('modal-badge').textContent = project.badge;
        document.getElementById('modal-badge').className = isRoblox
            ? 'inline-flex items-center gap-1.5 rounded-full border border-amber-400/30 bg-amber-500/15 px-3 py-1 font-mono text-xs font-medium text-amber-300'
            : 'inline-flex items-center gap-1.5 rounded-full border border-emerald-400/30 bg-emerald-500/15 px-3 py-1 font-mono text-xs font-medium text-emerald-300';

        document.getElementById('modal-title').textContent = project.title;
        document.getElementById('modal-subtitle').textContent = project.subtitle;
        document.getElementById('modal-description').textContent = project.description;
        document.getElementById('modal-challenge').textContent = project.challenge;
        document.getElementById('modal-solution').textContent = project.solution;

        const mediaBox = document.getElementById('modal-media');
        if (project.image) {
            mediaBox.innerHTML = `
                <img src="${project.image}" alt="${project.title}" class="h-64 w-full object-cover sm:h-80" />
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent to-transparent"></div>
                <div class="absolute bottom-3 left-4 flex items-center gap-2 rounded-lg border border-white/10 bg-zinc-950/80 px-3 py-1.5 font-mono text-[11px] text-amber-300 backdrop-blur-md">
                    <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                    OFFICIAL ROBLOX EXPERIENCE · @yoelaseli
                </div>
            `;
        } else if (project.preview_type === 'toba') {
            mediaBox.innerHTML = `
                <div class="relative flex h-60 w-full flex-col justify-between overflow-hidden bg-gradient-to-b from-[#1e1b2e] via-[#3a2634] to-[#0b1f2e] p-6 sm:h-68">
                    <div class="flex items-center justify-between">
                        <span class="rounded-md border border-amber-400/30 bg-zinc-950/75 px-3 py-1 font-mono text-[11px] text-amber-300">
                            DANAU TOBA &amp; SAMOSIR · EPSG:32647
                        </span>
                        <span class="rounded-md border border-emerald-400/25 bg-emerald-500/15 px-2.5 py-1 font-mono text-[11px] text-emerald-300">
                            10,240 × 9,472 STUDS
                        </span>
                    </div>
                    <div class="space-y-1.5 font-mono text-xs text-zinc-200">
                        <div class="text-amber-300">-- Bersantai Sejenak · LakeToba GeographicConfig.luau</div>
                        <div class="text-zinc-300">Origin: 2.640338° N, 98.831591° E · Elevasi Danau: 901m ASL</div>
                        <div class="text-zinc-400">Sistem Aktif: BianglalaLights · Fishing · Kite · HighlandWind · ChillMusicPlayer (20 tracks)</div>
                    </div>
                </div>
            `;
        } else {
            mediaBox.innerHTML = `
                <div class="flex h-56 w-full flex-col justify-between bg-zinc-950 bg-architect-grid p-6 sm:h-64">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-rose-500/70"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-500/70"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-500/70"></span>
                        </div>
                        <span class="rounded-md border border-emerald-400/25 bg-emerald-500/10 px-2.5 py-1 font-mono text-[11px] text-emerald-300">
                            GITHUB · @yoelsiahaan551
                        </span>
                    </div>
                    <div class="space-y-2 font-mono text-xs text-zinc-300">
                        <div class="text-emerald-400">$ git remote show ${project.slug}</div>
                        <div class="text-zinc-400">→ Stack: ${(project.tech_stack || []).join(' · ')}</div>
                        <div class="text-zinc-400">→ Repository: <span class="text-emerald-300">${project.secondary_url || project.live_url || 'github.com/yoelsiahaan551'}</span></div>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <div class="h-2 rounded-full bg-emerald-500/40"></div>
                        <div class="h-2 rounded-full bg-emerald-400/25"></div>
                        <div class="h-2 rounded-full bg-amber-400/30"></div>
                    </div>
                </div>
            `;
        }

        const metricsBox = document.getElementById('modal-metrics');
        metricsBox.innerHTML = (project.metrics || [])
            .map(
                (m) => `
                <div class="rounded-xl border border-white/8 bg-zinc-900/70 p-3.5">
                    <div class="font-display text-lg font-bold ${isRoblox ? 'text-amber-300' : 'text-emerald-300'}">${m.value}</div>
                    <div class="mt-0.5 font-mono text-[11px] uppercase tracking-wider text-zinc-500">${m.label}</div>
                </div>
            `
            )
            .join('');

        const stackBox = document.getElementById('modal-tech-stack');
        stackBox.innerHTML = (project.tech_stack || [])
            .map(
                (tag) =>
                    `<span class="rounded-lg border border-white/10 bg-zinc-900 px-3 py-1 font-mono text-xs text-zinc-300">${tag}</span>`
            )
            .join('');

        const linksBox = document.getElementById('modal-links');
        if (linksBox) {
            const links = [];
            if (project.live_url && project.live_url.startsWith('http')) {
                const label = project.live_url.includes('roblox.com')
                    ? 'Main di Roblox ↗'
                    : project.live_url.includes('vercel.app')
                      ? 'Buka Live Website ↗'
                      : 'Lihat Repository GitHub ↗';
                links.push(
                    `<a href="${project.live_url}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-xl border ${isRoblox ? 'border-amber-400/40 bg-amber-500/15 text-amber-200 hover:bg-amber-500/25' : 'border-emerald-400/40 bg-emerald-500/15 text-emerald-200 hover:bg-emerald-500/25'} px-4 py-2.5 font-mono text-xs font-semibold transition">${label}</a>`
                );
            }
            if (project.secondary_url && project.secondary_url.startsWith('http')) {
                const secLabel = project.secondary_url.includes('github.com')
                    ? 'Source Code GitHub ↗'
                    : 'Profil Roblox ↗';
                links.push(
                    `<a href="${project.secondary_url}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-xl border border-white/15 bg-zinc-900 px-4 py-2.5 font-mono text-xs font-medium text-zinc-200 transition hover:border-white/35 hover:text-white">${secLabel}</a>`
                );
            }
            linksBox.innerHTML = links.join('');
        }

        if (orderBtn) {
            orderBtn.dataset.targetService = isRoblox ? 'roblox_map' : 'web_app';
            orderBtn.dataset.targetTitle = project.title;
        }

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-open-project]').forEach((trigger) => {
        trigger.addEventListener('click', () => openModal(trigger.dataset.openProject));
    });

    closeBtn?.addEventListener('click', closeModal);
    backdrop?.addEventListener('click', closeModal);
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });

    orderBtn?.addEventListener('click', () => {
        const service = orderBtn.dataset.targetService;
        const title = orderBtn.dataset.targetTitle;
        closeModal();

        const radio = document.querySelector(`input[name="service_type"][value="${service}"]`);
        if (radio) {
            radio.checked = true;
            radio.dispatchEvent(new Event('change', { bubbles: true }));
        }

        const msgField = document.getElementById('inquiry-message');
        if (msgField && !msgField.value.trim()) {
            msgField.value = `Halo! Saya tertarik membuat proyek dengan kualitas serupa "${title}". Berikut gambaran konsep saya: `;
        }

        document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth' });
        setTimeout(() => msgField?.focus(), 600);
    });
}

/**
 * Scroll-reveal observer for sections & skill progress bars
 */
function initScrollReveal() {
    const revealElement = (el) => {
        el.classList.add('is-visible');
        el.querySelectorAll('.skill-bar-fill').forEach((bar) => {
            const targetWidth = bar.dataset.level;
            if (targetWidth) {
                bar.style.width = `${targetWidth}%`;
            }
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting || entry.boundingClientRect.top < window.innerHeight) {
                    revealElement(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.01, rootMargin: '80px 0px 80px 0px' }
    );

    document.querySelectorAll('.reveal').forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight + 80) {
            revealElement(el);
        } else {
            observer.observe(el);
        }
    });
}

/**
 * AJAX Laravel Inquiry Form with validation feedback & database persistence
 */
function initInquiryForm() {
    const form = document.getElementById('inquiry-form');
    if (!form) return;

    const submitBtn = document.getElementById('inquiry-submit-btn');
    const feedbackBox = document.getElementById('inquiry-feedback');
    const countBadge = document.getElementById('inquiry-count-badge');

    // Sync service card highlight styles
    const serviceRadios = form.querySelectorAll('input[name="service_type"]');
    const syncServiceCards = () => {
        serviceRadios.forEach((radio) => {
            const label = radio.closest('label');
            if (!label) return;
            const active = radio.checked;
            const isAmber = radio.value === 'roblox_map';
            label.classList.toggle('border-emerald-400/70', active && !isAmber);
            label.classList.toggle('bg-emerald-500/10', active && !isAmber);
            label.classList.toggle('border-amber-400/70', active && isAmber);
            label.classList.toggle('bg-amber-500/10', active && isAmber);
            label.classList.toggle('border-white/10', !active);
            label.classList.toggle('bg-zinc-900/60', !active);
        });
    };

    serviceRadios.forEach((r) => r.addEventListener('change', syncServiceCards));
    syncServiceCards();

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Clear previous errors
        form.querySelectorAll('[data-error-for]').forEach((el) => {
            el.textContent = '';
            el.classList.add('hidden');
        });
        feedbackBox.classList.add('hidden');

        const originalBtnHtml = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
            </svg>
            <span>Mengirim Brief ke Server...</span>
        `;

        try {
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                },
                body: formData,
            });

            const data = await response.json();

            if (response.status === 422 && data.errors) {
                Object.entries(data.errors).forEach(([field, messages]) => {
                    const errEl = form.querySelector(`[data-error-for="${field}"]`);
                    if (errEl) {
                        errEl.textContent = messages[0];
                        errEl.classList.remove('hidden');
                    }
                });
                feedbackBox.className = 'rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200';
                feedbackBox.textContent = 'Mohon lengkapi beberapa kolom yang masih ditandai merah di bawah.';
                feedbackBox.classList.remove('hidden');
                return;
            }

            if (!response.ok) {
                throw new Error(data.message || 'Terjadi kendala saat menyimpan brief.');
            }

            feedbackBox.className = 'rounded-xl border border-emerald-400/35 bg-emerald-500/15 px-4 py-3.5 text-sm text-emerald-200';
            feedbackBox.innerHTML = `
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-400/20 text-emerald-300">✓</span>
                    <div>
                        <p class="font-semibold text-white">Brief #${data.inquiry_id} berhasil masuk ke database Laravel!</p>
                        <p class="mt-0.5 text-xs text-emerald-200/80">${data.message}</p>
                    </div>
                </div>
            `;
            feedbackBox.classList.remove('hidden');

            if (countBadge && typeof data.total_inquiries !== 'undefined') {
                countBadge.textContent = `${data.total_inquiries} Brief Tersimpan`;
            }

            form.reset();
            syncServiceCards();
        } catch (err) {
            feedbackBox.className = 'rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200';
            feedbackBox.textContent = err.message || 'Gagal menghubungi server. Coba lagi sesaat lagi.';
            feedbackBox.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;
        }
    });
}
