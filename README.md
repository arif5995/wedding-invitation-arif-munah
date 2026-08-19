# 💍 Wedding Invitation — Arif & Munah

Website undangan pernikahan online yang modern, elegan, dan mobile-first.
Dibangun dengan **Laravel 13** + **Supabase PostgreSQL** + **Tailwind CSS 4**.

---

## 📋 Requirements

Pastikan environment kamu sudah memiliki:

| Tool | Versi Minimal |
|------|--------------|
| PHP | 8.3+ |
| Composer | 2.x |
| Node.js | 20+ |
| NPM | 10+ |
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
DB_HOST=aws-0-ap-northeast-1.pooler.supabase.com
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.xxxxxxxxxxxx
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
php artisan optimize
```

---

## 🚢 Deployment

### Persyaratan Hosting
- PHP 8.3+ dengan extension `pdo_pgsql`, `mbstring`, `xml`, `curl`, `zip`, `gd`
- Composer 2.x
- Web server: Apache (mod_rewrite) atau Nginx
- Document root diarahkan ke `/public`
- SSL Certificate (Let's Encrypt recommended)

### File Konfigurasi Web Server

**Apache (.htaccess)** - Sudah tersedia di `public/.htaccess`

**Nginx** - Konfigurasi tersedia di `nginx.conf`

### Langkah Deployment

#### 1. Persiapan Server
```bash
# Install PHP 8.3 dan ekstensi
sudo apt update && sudo apt install -y php8.3 php8.3-fpm php8.3-pgsql php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip php8.3-gd php8.3-bcmath

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js 20
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs

# Install Nginx
sudo apt install -y nginx
```

#### 2. Clone & Setup Project
```bash
# Clone repository
cd /var/www
sudo git clone <repo-url> wedding-invitation
cd wedding-invitation

# Set permissions
sudo chown -R www-data:www-data /var/www/wedding-invitation
sudo chmod -R 775 storage bootstrap/cache

# Install dependencies
composer install --no-dev --optimize-autoloader
npm install --production=false
npm run build

# Setup environment
cp .env.production.example .env
# Edit .env dengan credentials production
php artisan key:generate

# Run migrations
php artisan migrate --force

# Optimize for production
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### 3. Configure Web Server

**Apache (Virtual Host):**
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    Redirect permanent / https://yourdomain.com/
</VirtualHost>

<VirtualHost *:443>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    
    DocumentRoot /var/www/wedding-invitation/public
    
    <Directory /var/www/wedding-invitation/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    # SSL Configuration
    SSLEngine on
    SSLCertificateFile /etc/letsencrypt/live/yourdomain.com/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/yourdomain.com/privkey.pem
    
    # Security Headers
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-XSS-Protection "1; mode=block"
    
    ErrorLog ${APACHE_LOG_DIR}/wedding-error.log
    CustomLog ${APACHE_LOG_DIR}/wedding-access.log combined
</VirtualHost>
```

**Nginx:** Gunakan file `nginx.conf` yang sudah disediakan, sesuaikan `server_name` dan path SSL.

#### 4. SSL Certificate (Let's Encrypt)
```bash
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
# Atau untuk Apache:
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
```

#### 5. Restart Services
```bash
sudo systemctl restart nginx
# atau
sudo systemctl restart apache2
sudo systemctl restart php8.3-fpm
```

### Environment Variables Production

Lihat `.env.production.example` untuk template lengkap. Minimal yang wajib diisi:

```env
APP_NAME="Wedding Invitation"
APP_ENV=production
APP_KEY=base64:YOUR_GENERATED_KEY
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=pgsql
DB_HOST=aws-0-ap-northeast-1.pooler.supabase.com
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.xxxxxxxxxxxx
DB_PASSWORD=your_secure_password
DB_SSLMODE=require

SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

CACHE_STORE=file
QUEUE_CONNECTION=sync

MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Checklist Post-Deployment

- [ ] Website accessible via HTTPS
- [ ] Public invitation page loads: `https://yourdomain.com/arif-munah`
- [ ] Admin login works: `https://yourdomain.com/admin/login`
- [ ] RSVP form submits successfully
- [ ] Gallery lightbox works
- [ ] Countdown timer displays correctly
- [ ] Music player works (if configured)
- [ ] Share buttons work
- [ ] No console errors in browser
- [ ] `storage/logs/laravel.log` writable
- [ ] OPcache enabled for production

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
- Cek firewall Supabase (allow IP server)

### Error: 500 di production
- Set `APP_DEBUG=false` dan cek `storage/logs/laravel.log`
- Jalankan `php artisan optimize:clear`

### Error: Permission denied (storage/logs)
```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Error: Assets not loading (404)
- Pastikan `npm run build` sudah dijalankan
- Pastikan web server config mengarahkan root ke `/public`
- Cek apakah folder `public/build` ada dan berisi manifest.json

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

# Re-run migration fresh (HATI-HATI: hapus data!)
php artisan migrate:fresh --seed --force

# Optimize untuk production
php artisan optimize
```

---

## 📁 Struktur Folder

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── WeddingController.php   # Halaman publik undangan
│   │   ├── WishController.php      # RSVP & ucapan (API)
│   │   └── Admin/                  # Admin panel
│   └── Middleware/
│       ├── AdminMiddleware.php
│       └── ParseJsonRequest.php
├── Models/
│   ├── Wedding.php
│   ├── Event.php
│   ├── Gallery.php
│   ├── LoveStory.php
│   ├── WeddingGift.php
│   ├── Wish.php
│   └── User.php

resources/
├── css/
│   └── app.css                     # Tailwind + custom styles
├── js/
│   └── app.js                      # Minimal JS
├── views/
│   ├── layouts/
│   │   └── app.blade.php           # Layout utama + SEO
│   ├── wedding/
│   │   ├── show.blade.php          # Halaman undangan utama
│   │   └── sections/               # Bagian-bagian undangan
│   │       ├── cover.blade.php
│   │       ├── hero.blade.php
│   │       ├── couple.blade.php
│   │       ├── countdown.blade.php
│   │       ├── events.blade.php
│   │       ├── story.blade.php
│   │       ├── gallery.blade.php
│   │       ├── gifts.blade.php
│   │       └── wishes.blade.php
│   └── admin/                      # Admin panel views
│       ├── layout.blade.php
│       ├── login.blade.php
│       ├── dashboard.blade.php
│       ├── weddings/
│       ├── events/
│       ├── galleries/
│       ├── stories/
│       ├── gifts/
│       └── wishes/

database/
├── migrations/
│   ├── 2014_10_12_000000_create_users_table.php
│   ├── 2026_01_01_000002_create_weddings_table.php
│   ├── 2026_01_01_000003_create_events_table.php
│   ├── 2026_01_01_000004_create_galleries_table.php
│   ├── 2026_01_01_000005_create_love_stories_table.php
│   ├── 2026_01_01_000006_create_wedding_gifts_table.php
│   └── 2026_01_01_000007_create_wishes_table.php
└── seeders/
    ├── DatabaseSeeder.php
    └── WeddingSeeder.php

routes/
├── web.php                         # Public routes
├── api.php                         # API routes (wishes)
└── admin.php                       # Admin routes

public/
├── .htaccess                       # Apache config
├── build/                          # Compiled assets (auto-generated)
└── index.php                       # Entry point

nginx.conf                          # Nginx config template
.env.example                        # Development env template
.env.production.example             # Production env template
```

---

## 🔐 Admin Panel

### Akses Admin
- URL: `https://yourdomain.com/admin/login`
- Email: `admin@example.com`
- Password: `password` (ubah setelah login pertama!)

### Fitur Admin
- Dashboard statistik (total undangan, ucapan, kehadiran)
- CRUD Undangan (Wedding)
- CRUD Acara (Events) per undangan
- CRUD Galeri (Galleries) per undangan
- CRUD Cerita Cinta (Love Stories) per undangan
- CRUD Wedding Gift per undangan
- Kelola Ucapan (Wishes) - filter, hapus

---

## 📞 Kontak

Jika ada pertanyaan atau bug, silakan buat issue di repository ini.