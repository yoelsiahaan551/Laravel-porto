document.addEventListener('DOMContentLoaded', () => {
    initScrollProgress();
    initMobileMenu();
    initHeroModeSwitcher();
    initHeroViewportGallery();
    initTiltCards();
    initCowCompanion();
    initProjectFilters();
    initProjectCarousel();
    initProjectModal();
    initScrollReveal();
    initInquiryForm();
});

/**
 * Smooth top scroll progress bar
 */
function initScrollProgress() {
    const bar = document.getElementById('scroll-progress-bar');
    if (!bar) return;

    const update = () => {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const pct = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
        bar.style.width = `${pct.toFixed(2)}%`;
    };

    window.addEventListener('scroll', update, { passive: true });
    update();
}

/**
 * Cute floating emoji burst animation at any element or click coordinates
 */
function spawnEmojiBurst(x, y, emojis = ['🐮', '✨', '☕', '🐄', '⭐']) {
    const count = 9;
    for (let i = 0; i < count; i++) {
        const span = document.createElement('span');
        span.className = 'emoji-burst-particle';
        span.textContent = emojis[i % emojis.length];
        span.style.left = `${x}px`;
        span.style.top = `${y}px`;

        const angle = (Math.PI * 2 * i) / count + (Math.random() - 0.5) * 0.45;
        const dist = 42 + Math.random() * 58;
        const tx = Math.cos(angle) * dist;
        const ty = Math.sin(angle) * dist - 34;
        const rot = `${Math.round((Math.random() - 0.5) * 55)}deg`;

        span.style.setProperty('--tx', `${tx.toFixed(1)}px`);
        span.style.setProperty('--ty', `${ty.toFixed(1)}px`);
        span.style.setProperty('--rot', rot);

        document.body.appendChild(span);
        setTimeout(() => span.remove(), 980);
    }
}

/**
 * Interactive Cute Cow Mascot Companion & Moo! Sticker Reactions
 */
function initCowCompanion() {
    const cowTriggers = document.querySelectorAll('[data-cow-trigger]');
    const cornerBtn = document.getElementById('cow-corner-btn');
    const cornerBubble = document.getElementById('cow-corner-bubble');
    const cornerText = document.getElementById('cow-corner-text');

    const lines = [
        'Moo! Jangan lupa ngopi dulu ☕🐮',
        'Berani main Setan Panjang sendirian? 👻🚂',
        'Laravel 13 + Tailwind v4, sat-set anti lemot! 🚀',
        'Capek ngoding? Santai dulu di Danau Toba 🌊🎡',
        '100% bebas bug... kayaknya sih 🐮✨',
        'Halo! Klik kartu proyek buat lihat detailnya ya 💻',
        'Mau kolaborasi web atau map Roblox? Gas kirim brief! 💌',
    ];

    let lineIdx = 0;
    let hideTimer = null;

    const showBubble = (customMsg = null) => {
        if (!cornerBubble || !cornerText) return;
        cornerText.textContent = customMsg || lines[lineIdx % lines.length];
        lineIdx += 1;

        cornerBubble.classList.remove('hidden');
        cornerBubble.classList.remove('animate-bubble-pop');
        void cornerBubble.offsetWidth;
        cornerBubble.classList.add('animate-bubble-pop');

        if (hideTimer) clearTimeout(hideTimer);
        hideTimer = setTimeout(() => {
            cornerBubble.classList.add('hidden');
        }, 4200);
    };

    cowTriggers.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            const rect = btn.getBoundingClientRect();
            const cx = e.clientX || rect.left + rect.width / 2;
            const cy = e.clientY || rect.top + rect.height / 2;
            spawnEmojiBurst(cx, cy);
            showBubble(btn.dataset.cowMessage || null);
        });
    });

    if (cornerBtn) {
        cornerBtn.addEventListener('click', (e) => {
            const rect = cornerBtn.getBoundingClientRect();
            spawnEmojiBurst(rect.left + rect.width / 2, rect.top);
            showBubble();
        });
    }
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
 * Dual-discipline Hero Mode Switcher (Profile / Roblox / Web)
 */
function initHeroModeSwitcher() {
    const pillButtons = document.querySelectorAll('button[data-hero-mode][aria-pressed]');
    const allTriggers = document.querySelectorAll('[data-hero-mode]');
    const subtitleEl = document.getElementById('hero-dynamic-subtitle');
    const stageProfile = document.getElementById('hero-stage-profile');
    const stageRoblox = document.getElementById('hero-stage-roblox');
    const stageWeb = document.getElementById('hero-stage-web');

    if (!allTriggers.length) return;

    const modeCopy = {
        profile: 'Merakit aplikasi web full-stack (Laravel, Next.js, Express) sekaligus membangun dunia 3D Roblox bernuansa lokal Indonesia—mulai dari horor co-op Setan Panjang: Begu Ganjang hingga map santai Bersantai Sejenak di Danau Toba.',
        web: 'Membangun aplikasi web full-stack modern yang terpublikasi di GitHub @yoelsiahaan551 & live di Vercel—seperti BradkeryWeb dan sistem Pengaduan Masyarakat.',
        roblox: 'Mendesain lingkungan 3D & skrip Luau modular berbasis Rojo di Roblox Studio (@yoelaseli): horor survival co-op Setan Panjang: Begu Ganjang (KM 20) dan wisata santai Danau Toba Bersantai Sejenak.',
    };

    const setActiveMode = (mode) => {
        pillButtons.forEach((btn) => {
            const active = btn.dataset.heroMode === mode;
            btn.setAttribute('aria-pressed', String(active));
            btn.classList.toggle('bg-[#261B15]', active);
            btn.classList.toggle('text-[#F7F3EC]', active);
            btn.classList.toggle('shadow-sm', active);
            btn.classList.toggle('text-[#6E5A4B]', !active);
            btn.classList.toggle('hover:text-[#261B15]', !active);
        });

        if (subtitleEl && modeCopy[mode]) {
            subtitleEl.textContent = modeCopy[mode];
        }

        const targets = [
            { el: stageProfile, show: mode === 'profile' },
            { el: stageRoblox, show: mode === 'roblox' },
            { el: stageWeb, show: mode === 'web' },
        ];

        targets.forEach(({ el, show }) => {
            if (!el) return;
            el.classList.toggle('hidden', !show);
            if (show) {
                el.classList.remove('animate-bubble-pop');
                void el.offsetWidth;
                el.classList.add('animate-bubble-pop');
            }
        });
    };

    allTriggers.forEach((btn) => {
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
                item.classList.remove('border-[#261B15]', 'bg-[#261B15]', 'text-[#F7F3EC]');
                item.classList.add('border-[#E4DACB]', 'bg-[#F7F3EC]', 'text-[#5E4B3E]');
            });
            btn.classList.remove('border-[#E4DACB]', 'bg-[#F7F3EC]', 'text-[#5E4B3E]');
            btn.classList.add('border-[#261B15]', 'bg-[#261B15]', 'text-[#F7F3EC]');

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
            card.style.transform = `rotateY(${(x * 5).toFixed(2)}deg) rotateX(${(-y * 5).toFixed(2)}deg)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'rotateY(0deg) rotateX(0deg)';
        });
    });
}

/**
 * Interactive project filter tabs (All / Roblox Maps / Web Projects)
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
                item.classList.toggle('bg-[#261B15]', isActive);
                item.classList.toggle('text-[#F7F3EC]', isActive);
                item.classList.toggle('border-[#261B15]', isActive);
                item.classList.toggle('bg-[#FDFBF7]', !isActive);
                item.classList.toggle('text-[#5E4B3E]', !isActive);
                item.classList.toggle('border-[#E4DACB]', !isActive);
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
                counterEl.textContent = `${visible} Proyek · Geser horizontal →`;
            }

            const track = document.getElementById('projects-carousel');
            if (track) {
                track.scrollTo({ left: 0, behavior: 'smooth' });
                setTimeout(() => track.dispatchEvent(new Event('scroll')), 260);
            }
        });
    });
}

/**
 * Horizontal Carousel Previous / Next buttons & drag-to-scroll for Projects
 */
function initProjectCarousel() {
    const track = document.getElementById('projects-carousel');
    const prevBtn = document.getElementById('carousel-prev');
    const nextBtn = document.getElementById('carousel-next');
    if (!track || !prevBtn || !nextBtn) return;

    const getStep = () => {
        const firstVisible = track.querySelector('[data-project-card]:not(.hidden)');
        return firstVisible ? firstVisible.getBoundingClientRect().width + 24 : 380;
    };

    const updateButtons = () => {
        const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
        prevBtn.disabled = track.scrollLeft <= 4;
        nextBtn.disabled = track.scrollLeft >= maxScroll - 4 || maxScroll <= 4;
    };

    prevBtn.addEventListener('click', () => {
        track.scrollBy({ left: -getStep(), behavior: 'smooth' });
    });

    nextBtn.addEventListener('click', () => {
        track.scrollBy({ left: getStep(), behavior: 'smooth' });
    });

    track.addEventListener('scroll', updateButtons, { passive: true });
    window.addEventListener('resize', updateButtons);
    updateButtons();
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

        const badgeEl = document.getElementById('modal-badge');
        badgeEl.textContent = project.badge;
        badgeEl.className = isRoblox
            ? 'inline-flex items-center gap-1.5 rounded-full border border-[#A85D34]/30 bg-[#A85D34]/10 px-3 py-1 font-mono text-xs font-medium text-[#8C4924]'
            : 'inline-flex items-center gap-1.5 rounded-full border border-[#495E4F]/30 bg-[#495E4F]/10 px-3 py-1 font-mono text-xs font-medium text-[#3B4E40]';

        document.getElementById('modal-title').textContent = project.title;
        document.getElementById('modal-subtitle').textContent = project.subtitle;
        document.getElementById('modal-description').textContent = project.description;
        document.getElementById('modal-challenge').textContent = project.challenge;
        document.getElementById('modal-solution').textContent = project.solution;

        const mediaBox = document.getElementById('modal-media');
        if (project.image) {
            mediaBox.innerHTML = `
                <img src="${project.image}" alt="${project.title}" class="h-64 w-full object-cover sm:h-80" />
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#261B15]/80 via-transparent to-transparent"></div>
                <div class="absolute bottom-3 left-4 flex items-center gap-2 rounded-full border border-[#F7F3EC]/25 bg-[#261B15]/85 px-3.5 py-1.5 font-mono text-[11px] text-[#F7F3EC] backdrop-blur-md">
                    <span class="h-2 w-2 rounded-full bg-[#D98B5F]"></span>
                    OFFICIAL ROBLOX EXPERIENCE · @yoelaseli
                </div>
            `;
        } else if (project.preview_type === 'toba') {
            mediaBox.innerHTML = `
                <div class="relative flex h-60 w-full flex-col justify-between overflow-hidden bg-gradient-to-b from-[#3E2C22] via-[#6F4A33] to-[#2B201A] p-6 sm:h-64">
                    <div class="flex flex-wrap items-center justify-between gap-2 pr-12">
                        <span class="rounded-full border border-[#F7F3EC]/20 bg-[#261B15]/60 px-3 py-1 font-mono text-[11px] text-[#F2D3B3]">
                            DANAU TOBA &amp; SAMOSIR · EPSG:32647
                        </span>
                        <span class="rounded-full border border-[#F7F3EC]/20 bg-[#261B15]/60 px-3 py-1 font-mono text-[11px] text-[#E6DDD0]">
                            10,240 × 9,472 STUDS
                        </span>
                    </div>
                    <div class="space-y-1.5 font-mono text-xs text-[#F7F3EC]">
                        <div class="text-[#F2C69B]">-- Bersantai Sejenak · LakeToba GeographicConfig.luau</div>
                        <div class="text-[#E6DDD0]">Origin: 2.640338° N, 98.831591° E · Elevasi Danau: 901m ASL</div>
                        <div class="text-[#D4C4B2]">Sistem: BianglalaLights · Fishing · Kite · HighlandWind · ChillMusicPlayer (20 tracks)</div>
                    </div>
                </div>
            `;
        } else {
            mediaBox.innerHTML = `
                <div class="flex h-56 w-full flex-col justify-between bg-[#261B15] p-6 sm:h-60">
                    <div class="flex items-center justify-between pr-12">
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#C47A5A]"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-[#D6A672]"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-[#89A08E]"></span>
                        </div>
                        <span class="rounded-full border border-[#F7F3EC]/15 bg-[#F7F3EC]/10 px-3 py-1 font-mono text-[11px] text-[#E9DFD1]">
                            GITHUB · @yoelsiahaan551
                        </span>
                    </div>
                    <div class="space-y-2 font-mono text-xs text-[#E9DFD1]">
                        <div class="text-[#DF9C72]">$ git remote show ${project.slug}</div>
                        <div class="text-[#C7B8A8]">→ Stack: ${(project.tech_stack || []).join(' · ')}</div>
                        <div class="truncate text-[#C7B8A8]">→ URL: <span class="text-[#F7F3EC]">${project.live_url || 'github.com/yoelsiahaan551'}</span></div>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <div class="h-1.5 rounded-full bg-[#A85D34]/70"></div>
                        <div class="h-1.5 rounded-full bg-[#89A08E]/60"></div>
                        <div class="h-1.5 rounded-full bg-[#D6A672]/50"></div>
                    </div>
                </div>
            `;
        }

        const metricsBox = document.getElementById('modal-metrics');
        metricsBox.innerHTML = (project.metrics || [])
            .map(
                (m) => `
                <div class="rounded-2xl border border-[#E4DACB] bg-[#F7F3EC] p-3.5">
                    <div class="font-serif text-2xl leading-none ${isRoblox ? 'text-[#A85D34]' : 'text-[#261B15]'}">${m.value}</div>
                    <div class="mt-1.5 font-mono text-[10px] uppercase tracking-wider text-[#8B7564]">${m.label}</div>
                </div>
            `
            )
            .join('');

        const stackBox = document.getElementById('modal-tech-stack');
        stackBox.innerHTML = (project.tech_stack || [])
            .map(
                (tag) =>
                    `<span class="rounded-full border border-[#E4DACB] bg-[#F7F3EC] px-3 py-1 font-mono text-xs text-[#5E4B3E]">${tag}</span>`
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
                    `<a href="${project.live_url}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-full border ${isRoblox ? 'border-[#A85D34] bg-[#A85D34] text-[#FDFBF7] hover:bg-[#8C4924]' : 'border-[#495E4F] bg-[#495E4F] text-[#FDFBF7] hover:bg-[#3A4D3F]'} px-4 py-2.5 font-mono text-xs font-semibold transition">${label}</a>`
                );
            }
            if (project.secondary_url && project.secondary_url.startsWith('http')) {
                const secLabel = project.secondary_url.includes('github.com')
                    ? 'Source Code GitHub ↗'
                    : 'Profil Roblox ↗';
                links.push(
                    `<a href="${project.secondary_url}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-full border border-[#D8CBB8] bg-[#F7F3EC] px-4 py-2.5 font-mono text-xs font-medium text-[#261B15] transition hover:border-[#261B15]">${secLabel}</a>`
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
            msgField.value = `Halo Yoel! Saya tertarik membuat proyek dengan kualitas serupa "${title}". Berikut gambaran konsep saya: `;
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
        { threshold: 0.01, rootMargin: '120px 0px 120px 0px' }
    );

    document.querySelectorAll('.reveal').forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight + 120) {
            revealElement(el);
        } else {
            observer.observe(el);
        }
    });
}

/**
 * AJAX Laravel Inquiry Form with validation feedback & celebratory emoji burst
 */
function initInquiryForm() {
    const form = document.getElementById('inquiry-form');
    if (!form) return;

    const submitBtn = document.getElementById('inquiry-submit-btn');
    const feedbackBox = document.getElementById('inquiry-feedback');
    const countBadge = document.getElementById('inquiry-count-badge');

    const serviceRadios = form.querySelectorAll('input[name="service_type"]');
    const syncServiceCards = () => {
        serviceRadios.forEach((radio) => {
            const label = radio.closest('label');
            if (!label) return;
            const active = radio.checked;
            label.classList.toggle('border-[#261B15]', active);
            label.classList.toggle('bg-[#EFE8DC]', active);
            label.classList.toggle('shadow-sm', active);
            label.classList.toggle('border-[#E4DACB]', !active);
            label.classList.toggle('bg-[#F7F3EC]/60', !active);
        });
    };

    serviceRadios.forEach((r) => r.addEventListener('change', syncServiceCards));
    syncServiceCards();

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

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
            <span>Mengirim Brief...</span>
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
                feedbackBox.className = 'rounded-2xl border border-[#B84A39]/30 bg-[#B84A39]/10 px-4 py-3 text-sm text-[#8F3223]';
                feedbackBox.textContent = 'Mohon lengkapi beberapa kolom yang masih ditandai merah di bawah.';
                feedbackBox.classList.remove('hidden');
                return;
            }

            if (!response.ok) {
                throw new Error(data.message || 'Terjadi kendala saat menyimpan brief.');
            }

            feedbackBox.className = 'rounded-2xl border border-[#495E4F]/30 bg-[#495E4F]/10 px-4 py-3.5 text-sm text-[#2F4234]';
            feedbackBox.innerHTML = `
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#495E4F] text-xs text-[#FDFBF7]">✓</span>
                    <div>
                        <p class="font-semibold text-[#261B15]">Brief #${data.inquiry_id} berhasil masuk ke database Laravel! 🐮🎉</p>
                        <p class="mt-0.5 text-xs text-[#495E4F]">${data.message}</p>
                    </div>
                </div>
            `;
            feedbackBox.classList.remove('hidden');

            const btnRect = submitBtn.getBoundingClientRect();
            spawnEmojiBurst(btnRect.left + btnRect.width / 2, btnRect.top, ['🎉', '🐮', '✨', '🚀', '☕']);

            if (countBadge && typeof data.total_inquiries !== 'undefined') {
                countBadge.textContent = `${data.total_inquiries} Brief Tersimpan`;
            }

            form.reset();
            syncServiceCards();
        } catch (err) {
            feedbackBox.className = 'rounded-2xl border border-[#B84A39]/30 bg-[#B84A39]/10 px-4 py-3 text-sm text-[#8F3223]';
            feedbackBox.textContent = err.message || 'Gagal menghubungi server. Coba lagi sesaat lagi.';
            feedbackBox.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;
        }
    });
}
