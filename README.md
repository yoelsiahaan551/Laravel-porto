# Yoel Siahaan — Portfolio (`Laravel-porto`) 🐮

[![Live Demo](https://img.shields.io/badge/Live_Demo-laravel--porto--eight.vercel.app-A85D34?style=for-the-badge&logo=vercel&logoColor=white)](https://laravel-porto-eight.vercel.app)
[![Laravel 13](https://img.shields.io/badge/Laravel-13-261B15?style=for-the-badge&logo=laravel&logoColor=F7F3EC)](https://laravel.com)
[![Tailwind CSS v4](https://img.shields.io/badge/Tailwind_CSS-v4-495E4F?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)

> **Live Website:** https://laravel-porto-eight.vercel.app  
> **GitHub:** [@yoelsiahaan551](https://github.com/yoelsiahaan551) · **Roblox:** [@yoelaseli](https://www.roblox.com/users/4757974363/profile)

Portofolio Landing Page pribadi **Yoel Siahaan** — **Web Developer & Roblox 3D Map Creator**, dirancang dengan estetika editorial **Warm Cream & Espresso Brown** (*Instrument Serif*, *Plus Jakarta Sans*, *JetBrains Mono*) di atas **Laravel 13**, **Tailwind CSS v4**, **Vite**, dan **SQLite**.

## Fitur Utama

- **Editorial Hero Interaktif (3 Mode)**:
  - **Perkenalan**: Kartu potret studio berwarna alami dalam bingkai *Architectural Arch*.
  - **Roblox Maps Viewport**: Preview interaktif 3 kamera (*Setan Panjang: Begu Ganjang*, *Stasiun Balige*, *Bersantai Sejenak — Danau Toba*).
  - **Web & GitHub Stack Card**: Ringkasan stack & repositori dalam blok kode espresso kontras tinggi.
- **Showcase Proyek Nyata (Database-Backed)**: Filter instan (`Semua`, `Roblox Maps`, `Web Projects`), kartu proyek dengan preview kustom, dan modal studi kasus lengkap dengan link ke **Roblox**, **Live Vercel**, dan **GitHub**.
- **Dual-Discipline Skills Matrix & Alur Kerja**: Keahlian Web Full-Stack (Laravel, Next.js, Express, Tailwind, MySQL/MongoDB/Supabase) & Roblox Studio (Luau, Rojo, GIS UTM Danau Toba, Future Lighting).
- **Form Kontak / Commission Terintegrasi Laravel**: Validasi `FormRequest`, pengiriman AJAX dengan CSRF protection, dan penyimpanan ke tabel `inquiries`.

## Cara Menjalankan Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Lalu buka `http://127.0.0.1:8000` di browser.

## Testing

```bash
php artisan test
```
