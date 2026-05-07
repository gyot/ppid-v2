# PPID BPMP NTB Portal

Portal resmi PPID BPMP NTB berbasis `Laravel 11 + Vue 3 + Vite + TailwindCSS` dengan arsitektur REST API, SPA admin dashboard, autentikasi Laravel Sanctum, dan editor konten Tiptap.

## Stack

- Backend: `Laravel 11`, REST API, repository pattern, service layer, API resource, form request, policy
- Frontend: `Vue 3 Composition API`, `Vue Router`, `Pinia`, `Vite`, `TailwindCSS`
- Auth: `Laravel Sanctum` dengan session-based SPA auth
- Role & Permission: `spatie/laravel-permission`
- Editor: `Tiptap` dengan image upload, image layout controls, table, code block, mention, emoji, YouTube, autosave, preview
- Database target: `MySQL` (`.env.example`)
- Local bootstrap default saat ini: `SQLite` (`.env`) untuk verifikasi cepat

## Fitur Utama

- Landing page modern bergaya government dengan visual biru-kuning Kemendikdasmen
- Navbar sticky, mega dropdown profil, footer informatif, dark mode
- Artikel/berita, kategori, pencarian, filter, related articles, share button
- Dokumen publik dengan download route dan preview PDF
- Halaman statis publik: Profil PPID, Profil Pejabat, Profil SDM, Jenis Informasi, Standar Pelayanan, Regulasi, POS, Laporan
- Admin dashboard untuk:
  - CRUD post
  - CRUD kategori
  - CRUD halaman
  - CRUD dokumen
  - CRUD menu
  - CRUD user
  - Media library
  - Settings
  - Activity log
  - Trash / recycle bin
- SEO setup:
  - meta title
  - meta description
  - canonical URL
  - robots.txt
  - sitemap.xml
- Queue-ready image optimization dan thumbnail generation

## Struktur Folder Inti

```text
app/
  Enums/
  Http/
    Controllers/Api/V1/{Admin,Auth,Public}
    Middleware/
    Requests/
    Resources/
  Jobs/
  Models/
  Policies/
  Repositories/
  Services/
  Support/
resources/
  css/
  js/
    components/
    data/
    extensions/
    layouts/
    pages/
    router/
    stores/
    utils/
  views/
database/
  migrations/
  seeders/
```

## Setup Lokal

1. Install dependency backend dan frontend:

```bash
composer install
npm install
```

2. Salin environment lalu sesuaikan database:

```bash
copy .env.example .env
php artisan key:generate
```

3. Untuk MySQL, gunakan nilai pada `.env.example`. Jika ingin mode cepat lokal, Anda bisa memakai SQLite seperti `.env` saat ini.

4. Jalankan migrasi dan dummy seeder:

```bash
php artisan migrate --seed
php artisan storage:link
```

5. Jalankan server dev:

```bash
php artisan serve
npm run dev
php artisan queue:work
```

## Akun Seeder

- `admin@ppid-bpmpntb.test` / `password`
- `editor@ppid-bpmpntb.test` / `password`

## Endpoint Penting

- Public API: `/api/v1/public/*`
- Auth API: `/api/v1/auth/*`
- Admin API: `/api/v1/admin/*`
- Sitemap: `/sitemap.xml`
- Robots: `/robots.txt`
- Download dokumen: `/download/documents/{slug}`

## Verifikasi Yang Sudah Lolos

- `php artisan migrate:fresh --seed --no-interaction`
- `php artisan route:list`
- `php artisan test`
- `npm run build`

## Catatan Deploy

- Set `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` sesuai domain
- Gunakan `DB_CONNECTION=mysql`
- Jalankan:

```bash
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

- Pastikan queue worker aktif untuk job optimasi gambar:

```bash
php artisan queue:work --tries=3
```

- Konfigurasikan web server agar semua route non-API diarahkan ke `public/index.php`

## Catatan Pengembangan Lanjutan

- Media manager saat ini sudah mendukung multi-upload, validasi, folder, dan thumbnail queue; bila dibutuhkan, folder tree visual bisa dilanjutkan di iterasi berikutnya
- Editor Tiptap sudah siap untuk workflow artikel; jika ingin resize handle drag visual penuh, itu bisa ditambahkan sebagai custom node view lanjutan
