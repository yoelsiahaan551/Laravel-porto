<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Yoel Siahaan — Web Developer & Roblox 3D Map Creator')</title>
    <meta name="description" content="Portofolio resmi Yoel Siahaan (@yoelsiahaan551) — Web Developer (Laravel, Next.js, Express) & Roblox Studio Map Creator di balik Setan Panjang: Begu Ganjang dan Bersantai Sejenak Danau Toba.">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%2309090B'/%3E%3Cpath d='M16 44L32 14L48 44H39L32 30L25 44H16Z' fill='%2310B981'/%3E%3Crect x='28' y='38' width='8' height='8' rx='2' fill='%23F59E0B'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=jetbrains-mono:400,500,600|plus-jakarta-sans:400,500,600,700|space-grotesk:500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen bg-[#09090B] text-zinc-100 antialiased selection:bg-emerald-500/30 selection:text-white">
    {{-- Ambient cursor spotlight --}}
    <div id="cursor-spotlight" class="pointer-events-none fixed inset-0 z-10 transition-opacity duration-300"></div>

    {{-- Subtle architectural grid backdrop --}}
    <div class="pointer-events-none fixed inset-0 z-0 bg-architect-grid opacity-70 [mask-image:radial-gradient(ellipse_at_top,black_30%,transparent_80%)]"></div>

    <div class="relative z-20 flex min-h-screen flex-col">
        <x-navbar />

        <main class="flex-1">
            @yield('content')
        </main>

        <footer class="border-t border-white/8 bg-zinc-950/80">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 px-6 py-10 sm:flex-row lg:px-8">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl border border-white/10 bg-zinc-900 font-display text-sm font-bold">
                        <span class="text-emerald-400">Y</span><span class="text-amber-400">S</span>
                    </span>
                    <div>
                        <p class="font-display text-sm font-semibold text-white">Yoel Siahaan · Web &amp; Roblox Creator</p>
                        <p class="font-mono text-xs text-zinc-500">Dibangun dengan Laravel 13 &amp; Tailwind CSS v4</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-5 text-xs text-zinc-400">
                    <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="transition hover:text-emerald-300">GitHub</a>
                    <a href="https://www.roblox.com/users/4757974363/profile" target="_blank" rel="noopener noreferrer" class="transition hover:text-amber-300">Roblox (@yoelaseli)</a>
                    <a href="#projects" class="transition hover:text-white">Karya</a>
                    <a href="#contact" class="transition hover:text-white">Kontak</a>
                    <a href="#top" class="inline-flex items-center gap-1 rounded-full border border-white/10 bg-zinc-900 px-3 py-1 font-mono text-[11px] text-zinc-300 transition hover:border-white/25 hover:text-white">
                        ↑ Atas
                    </a>
                </div>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
