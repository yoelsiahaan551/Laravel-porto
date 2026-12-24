# Laravel-porto

Portofolio Landing Page **Yoel Siahaan (`@yoelsiahaan551`)** — **Web Developer & Roblox 3D Map Creator**, dibangun menggunakan **Laravel 13**, **Tailwind CSS v4**, **Vite**, dan **SQLite**.

## Fitur Utama

- **Dual-Realm Interactive Hero**: Mode switcher (`Hybrid Creator`, `Web & GitHub`, `Roblox Maps`) + Roblox Studio 3D Viewport interaktif (`Setan Panjang: Begu Ganjang`, `Stasiun Balige`, `Bersantai Sejenak — Danau Toba`).
- **Showcase Proyek Nyata (Database-Backed)**: Filter kategori (`Semua`, `Roblox Maps`, `Web Projects`), kartu proyek dengan preview kustom, serta modal studi kasus lengkap dengan link langsung ke **Roblox**, **Live Vercel**, dan **GitHub**.
- **Dual-Discipline Skills Matrix & Workflow**: Ringkasan keahlian Web Full-Stack (Laravel, Next.js, Express, Tailwind, MySQL/MongoDB/Supabase) & Roblox Studio (Luau, Rojo, GIS UTM Danau Toba, Future Lighting).
- **Form Kontak / Commission Terintegrasi Laravel**: Validasi `FormRequest`, pengiriman AJAX dengan proteksi CSRF, dan penyimpanan ke database `inquiries`.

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
