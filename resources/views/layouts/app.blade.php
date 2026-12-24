<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Yoel Siahaan — Web Developer & Roblox 3D Map Creator')</title>
    <meta name="description" content="Portofolio resmi Yoel Siahaan (@yoelsiahaan551) — Web Developer (Laravel, Next.js, Express) & Roblox Studio Map Creator di balik Setan Panjang: Begu Ganjang dan Bersantai Sejenak Danau Toba.">
    <link rel="canonical" href="https://laravel-porto-eight.vercel.app/">

    {{-- OpenGraph & Social Share Preview (WhatsApp, LinkedIn, Discord, X) --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://laravel-porto-eight.vercel.app/">
    <meta property="og:title" content="Yoel Siahaan — Web Developer & Roblox 3D Map Creator">
    <meta property="og:description" content="Portofolio Web Full-Stack (Laravel, Next.js, Express) & Map Game Roblox (Setan Panjang: Begu Ganjang, Bersantai Sejenak Danau Toba).">
    <meta property="og:image" content="https://laravel-porto-eight.vercel.app/images/yoel-profile-studio.jpg">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Yoel Siahaan — Web Developer & Roblox 3D Map Creator">
    <meta name="twitter:description" content="Portofolio Web Full-Stack & Roblox 3D Map Creator Indonesia.">
    <meta name="twitter:image" content="https://laravel-porto-eight.vercel.app/images/yoel-profile-studio.jpg">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%23261B15'/%3E%3Ctext x='50%25' y='56%25' text-anchor='middle' dominant-baseline='middle' font-family='Georgia,serif' font-size='28' fill='%23F7F3EC'%3EYS%3C/text%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-serif:400,400i|jetbrains-mono:400,500,600|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen bg-[#F7F3EC] text-[#261B15] antialiased selection:bg-[#A85D34]/20 selection:text-[#261B15]">
    {{-- Smooth Top Scroll Progress Indicator --}}
    <div class="pointer-events-none fixed inset-x-0 top-0 z-50 h-[3px] bg-transparent">
        <div id="scroll-progress-bar" class="h-full w-0 bg-gradient-to-r from-[#261B15] via-[#A85D34] to-[#D98B5F] transition-[width] duration-75"></div>
    </div>

    {{-- Fine archival paper grain + subtle drafting grid --}}
    <div class="paper-grain pointer-events-none fixed inset-0 z-10"></div>
    <div class="bg-editorial-grid pointer-events-none fixed inset-0 z-0 [mask-image:radial-gradient(ellipse_at_top,black_35%,transparent_82%)]"></div>

    <div class="relative z-20 flex min-h-screen flex-col">
        <x-navbar />

        <main class="flex-1">
            @yield('content')
        </main>

        <footer class="border-t border-[#E4DACB] bg-[#EFE8DC]/75">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 px-6 py-12 sm:flex-row lg:px-8">
                <div class="flex items-center gap-3.5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#261B15] font-serif text-lg tracking-wide text-[#F7F3EC]">
                        YS
                    </span>
                    <div>
                        <p class="font-serif text-lg leading-tight text-[#261B15]">Yoel Siahaan 🐮</p>
                        <p class="font-mono text-[11px] text-[#7A6555]">Web Engineering &amp; Roblox Studio · Dibangun dengan Laravel 13 ☕</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-6 text-xs font-medium text-[#5E4B3E]">
                    <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="transition hover:text-[#A85D34]">GitHub</a>
                    <a href="https://www.roblox.com/users/4757974363/profile" target="_blank" rel="noopener noreferrer" class="transition hover:text-[#A85D34]">Roblox (@yoelaseli)</a>
                    <a href="#projects" class="transition hover:text-[#261B15]">Karya</a>
                    <a href="#contact" class="transition hover:text-[#261B15]">Kontak</a>
                    <a href="#top" class="inline-flex items-center gap-1 rounded-full border border-[#D8CBB8] bg-[#FDFBF7] px-3.5 py-1.5 font-mono text-[11px] text-[#261B15] transition hover:border-[#261B15]">
                        ↑ Atas
                    </a>
                </div>
            </div>
        </footer>
    </div>

    {{-- Cute Interactive Corner Cow Mascot Companion --}}
    <div class="fixed bottom-5 right-5 z-40 flex flex-col items-end gap-2">
        <div
            id="cow-corner-bubble"
            class="hidden max-w-[240px] rounded-2xl rounded-br-sm border border-[#DFD3C3] bg-[#FDFBF7] px-4 py-2.5 text-xs font-medium leading-relaxed text-[#261B15] shadow-xl shadow-[#261B15]/15"
        >
            <p id="cow-corner-text"></p>
        </div>

        <button
            id="cow-corner-btn"
            type="button"
            aria-label="Sapa maskot sapi lucu Yoel"
            title="Klik aku! Moo~"
            class="group flex h-12 cursor-pointer items-center gap-2 rounded-full border border-[#DFD3C3] bg-[#261B15] px-4 text-sm font-semibold text-[#F7F3EC] shadow-lg shadow-[#261B15]/20 transition hover:-translate-y-1 hover:bg-[#A85D34]"
        >
            <span class="animate-cow-wiggle text-lg">🐮</span>
            <span class="hidden font-mono text-[11px] sm:inline">Moo~</span>
        </button>
    </div>

    @stack('scripts')
</body>
</html>
