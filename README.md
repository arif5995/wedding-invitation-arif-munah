# 💍 Wedding Invitation — Arif & Munah

Website undangan pernikahan online yang modern, elegan, dan mobile-first.
Dibangun dengan **Laravel** + **Supabase PostgreSQL** + **Tailwind CSS**.

---

## 📋 Requirements

Pastikan environment kamu sudah memiliki:

| Tool | Versi Minimal |
|------|--------------|
| PHP | 8.2+ |
| Composer | 2.x |
| Node.js | 18+ |
| NPM | 9+ |
| PHP extension: pdo_pgsql | enabled |

Cek dengan:
```bash
php --version
composer --version
node --version
npm --version
php -m | grep pgsql
```

---

## 🚀 Installation

### 1. Clone project
```bash
git clone <repo-url> wedding-invitation
cd wedding-invitation
```

### 2. Install PHP dependencies
```bash
composer install
```

### 3. Install Node dependencies
```bash
npm install
```

### 4. Copy file environment
```bash
cp .env.example .env
php artisan key:generate
```

---

## 🗄️ Supabase Setup

### 1. Buat project Supabase
- Buka https://supabase.com
- Klik **New Project**
- Isi nama project, password database, dan pilih region terdekat

### 2. Ambil PostgreSQL credentials
- Buka project Supabase
- Klik **Settings** → **Database**
- Scroll ke bagian **Connection string** → pilih tab **URI**
- Atau ambil dari bagian **Connection parameters**

### 3. Isi file `.env`
```env
DB_CONNECTION=pgsql
DB_HOST=db.xxxxxxxxxxxx.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=your_database_password
DB_SSLMODE=require
```

> **Catatan:** Jangan commit file `.env` ke Git. File ini sudah ada di `.gitignore`.

---

## 🗃️ Database Migration

Setelah `.env` diisi dengan benar:

```bash
php artisan migrate
```

Untuk reset dan jalankan ulang migration + seeder:

```bash
php artisan migrate:fresh --seed
```

---

## 🌱 Seeder

Seeder akan membuat data wedding contoh untuk **Arif & Munah** yang langsung bisa dicoba:

```bash
php artisan db:seed
```

Setelah seeder selesai, buka:
```
http://localhost:8000/arif-munah
```

---

## 💻 Local Development

Jalankan dua terminal secara bersamaan:

**Terminal 1 — Laravel server:**
```bash
php artisan serve
```

**Terminal 2 — Vite (Tailwind + assets):**
```bash
npm run dev
```

Buka browser: http://localhost:8000

---

## 🧪 Testing

Jalankan semua test:
```bash
php artisan test
```

Jalankan test spesifik:
```bash
php artisan test --filter WeddingTest
php artisan test --filter WishTest
```

---

## 🏗️ Build untuk Production

```bash
npm run build
```

---

## 🚢 Deployment

### Persyaratan hosting
- PHP 8.2+ dengan extension `pdo_pgsql`
- Composer
- Support `.htaccess` atau Nginx config
- Document root diarahkan ke `/public`

### Langkah deployment

1. Upload semua file kecuali `vendor/`, `node_modules/`, `.env`
2. Jalankan `composer install --no-dev --optimize-autoloader`
3. Jalankan `npm run build`
4. Set environment variables di hosting panel
5. Jalankan `php artisan migrate --force`
6. Jalankan `php artisan optimize`
7. Pastikan `storage/` dan `bootstrap/cache/` writable

### Environment variables production
```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...
APP_URL=https://yourdomain.com
```

---

## 🔧 Troubleshooting

### Error: `could not find driver` (pgsql)
Extension PHP `pdo_pgsql` belum aktif.

Solusi:
- Di `php.ini`, hilangkan tanda `;` di depan `extension=pdo_pgsql`
- Restart PHP/web server

### Error: koneksi Supabase ditolak
- Pastikan password database benar
- Pastikan `DB_SSLMODE=require` ada di `.env`
- Coba ping host Supabase dari server kamu

### Error: 500 di production
- Set `APP_DEBUG=false` dan cek `storage/logs/laravel.log`
- Jalankan `php artisan optimize:clear`

### Perintah berguna
```bash
# Clear semua cache
php artisan optimize:clear

# Lihat semua route
php artisan route:list

# Lihat semua migration
php artisan migrate:status

# Tinker (REPL Laravel)
php artisan tinker
```

---

## 📁 Struktur Folder

```
app/
├── Http/
│   └── Controllers/
│       ├── WeddingController.php   # Halaman publik undangan
│       ├── WishController.php      # RSVP & ucapan (API)
│       └── Admin/                  # Admin panel (Phase 5)
└── Models/
    ├── Wedding.php
    ├── Event.php
    ├── Gallery.php
    ├── LoveStory.php
    ├── WeddingGift.php
    └── Wish.php

resources/views/
├── layouts/
│   └── app.blade.php               # Layout utama
├── wedding/
│   ├── show.blade.php              # Halaman undangan
│   └── sections/                   # Bagian-bagian undangan
│       ├── cover.blade.php
│       ├── hero.blade.php
│       ├── couple.blade.php
│       ├── countdown.blade.php
│       ├── events.blade.php
│       ├── story.blade.php
│       ├── gallery.blade.php
│       ├── gifts.blade.php
│       └── wishes.blade.php
└── admin/                          # Admin views (Phase 5)

database/
├── migrations/
└── seeders/

routes/
├── web.php
└── api.php
```

---

## 📞 Kontak

Jika ada pertanyaan atau bug, silakan buat issue di repository ini.
