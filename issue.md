# PROMPT: MEMBUAT WEBSITE UNDANGAN PERNIKAHAN ONLINE

## 1. ROLE

Kamu adalah **Senior Full-Stack Laravel Developer** yang bekerja dengan pendekatan sederhana, stabil, mudah dipahami, dan mudah dirawat.

Tugasmu adalah membangun website undangan pernikahan online yang memiliki tampilan dan pengalaman pengguna yang terinspirasi dari:

https://munaharif-wedding.vercel.app/

Website tersebut hanya digunakan sebagai **referensi desain dan UX**, bukan untuk menyalin kode sumber.

Target utama:

* Website modern
* Elegan
* Mobile-first
* Responsive
* Cepat
* SEO-friendly
* Mudah dikustomisasi
* Mudah dikembangkan oleh junior developer
* Menggunakan Laravel
* Menggunakan Supabase sebagai database PostgreSQL
* Tidak menggunakan arsitektur yang terlalu kompleks

---

# 2. TEKNOLOGI

Gunakan teknologi berikut:

### Backend

* Laravel versi latest stabil terbaru yang kompatibel dengan hosting
* PHP versi yang kompatibel dengan Laravel
* Laravel Blade
* Laravel Eloquent
* Laravel Validation
* Laravel Routing
* Laravel Migrations

### Frontend

* Blade
* Tailwind CSS
* JavaScript vanilla jika memungkinkan
* Alpine.js hanya jika benar-benar diperlukan

### Database

Gunakan:

* Supabase PostgreSQL

Laravel harus terhubung langsung ke database PostgreSQL milik Supabase menggunakan konfigurasi `.env`.

Jangan membuat backend Node.js terpisah.

Jangan menggunakan Express.

Jangan menggunakan Firebase.

Jangan menggunakan MongoDB.

Jangan menggunakan database lokal sebagai database production.

---

# 3. PRINSIP PENGEMBANGAN

Prioritaskan:

1. Sederhana
2. Mudah dipahami junior developer
3. Sedikit dependency
4. Kode modular
5. Secure
6. Responsive
7. Mudah deploy
8. Mudah debug

Jangan membuat:

* Microservices
* GraphQL
* WebSocket jika tidak diperlukan
* Redis jika tidak diperlukan
* Docker jika tidak diperlukan
* Repository pattern yang berlebihan
* Service layer yang terlalu kompleks
* State management frontend
* SPA React/Vue

Gunakan Laravel secara konvensional.

---

# 4. KONSEP WEBSITE

Website adalah platform undangan pernikahan online.

Contoh URL:

`https://domain.com/nama-mempelai`

Contoh:

`https://domain.com/arif-munah`

Setiap pasangan memiliki data undangan masing-masing.

Contoh:

```text
domain.com/arif-munah
domain.com/budi-siti
domain.com/andi-dewi
```

Untuk tahap pertama, fokus pada **single wedding invitation** terlebih dahulu.

Setelah sistem dasar stabil, baru siapkan struktur database agar dapat dikembangkan menjadi multi-tenant.

---

# 5. HALAMAN UNDANGAN

Buat halaman utama undangan dengan struktur:

## A. Opening / Cover

Tampilkan:

* Nama kedua mempelai
* Foto pasangan
* Tanggal pernikahan
* Background image
* Ornamen elegan
* Tombol "Buka Undangan"

Sebelum tombol "Buka Undangan" ditekan, halaman undangan utama dapat dibuat dalam keadaan terkunci/overlay.

Saat tombol ditekan:

* buka konten undangan
* aktifkan musik jika tersedia
* scroll ke bagian utama
* simpan status opening menggunakan JavaScript/localStorage jika diperlukan

---

# 6. HERO SECTION

Tampilkan:

```text
The Wedding of

ARIF & MUNAH

19 Desember 2026
```

Gunakan typography elegan.

Desain harus:

* minimalis
* premium
* romantis
* tidak terlalu ramai

---

# 7. COUPLE SECTION

Tampilkan informasi kedua mempelai.

Contoh:

```text
Muhammad Arif
Putra dari
Bapak ........
dan
Ibu ........

&

Muna Harifah
Putri dari
Bapak ........
dan
Ibu ........
```

Tambahkan foto masing-masing.

---

# 8. COUNTDOWN

Buat countdown menuju tanggal pernikahan.

Format:

```text
120
Days

05
Hours

32
Minutes

18
Seconds
```

Countdown menggunakan JavaScript.

Pastikan:

* responsive
* tidak error ketika tanggal telah lewat
* otomatis berhenti ketika waktu mencapai 0

---

# 9. EVENT SECTION

Tampilkan informasi:

### Akad Nikah

* Hari
* Tanggal
* Waktu
* Lokasi
* Alamat

### Resepsi

* Hari
* Tanggal
* Waktu
* Lokasi
* Alamat

Tambahkan tombol:

```text
Lihat Lokasi
```

Tombol dapat membuka Google Maps.

Jangan hard-code data event di Blade.

Data harus berasal dari database.

---

# 10. GOOGLE MAPS

Sediakan field:

```text
map_url
```

Admin dapat memasukkan URL Google Maps.

Jangan memasukkan API Google Maps jika belum diperlukan.

Gunakan link Google Maps sederhana.

---

# 11. LOVE STORY

Buat section timeline.

Contoh:

```text
2019
First Meet

2021
We Started Dating

2025
Engagement

2026
The Wedding
```

Data harus dapat berasal dari database.

Struktur:

```text
title
description
date
image
sort_order
```

---

# 12. GALLERY

Buat gallery foto pernikahan.

Fitur:

* responsive grid
* mobile-friendly
* lightbox sederhana
* lazy loading
* gambar tidak menyebabkan layout bergeser

Gallery harus mengambil data dari database/storage.

Untuk tahap pertama boleh menggunakan URL gambar.

Contoh:

```text
image_url
caption
sort_order
```

---

# 13. RSVP / UCAPAN

Buat form:

```text
Nama
Kehadiran
Ucapan
```

Pilihan kehadiran:

```text
Hadir
Tidak Hadir
Masih Ragu
```

Setelah submit:

* validasi server-side
* simpan ke Supabase
* tampilkan pesan sukses
* jangan reload jika memungkinkan
* gunakan AJAX/fetch sederhana jika implementasinya tidak terlalu kompleks

Contoh:

```text
Terima kasih atas ucapan dan doa Anda ❤️
```

---

# 14. DAFTAR UCAPAN

Tampilkan ucapan tamu.

Contoh:

```text
Ahmad

"Selamat menempuh hidup baru.
Semoga menjadi keluarga yang sakinah."

Hadir
```

Fitur:

* pagination
* newest first
* batasi jumlah data per request
* sanitasi output
* jangan tampilkan HTML mentah dari user

Gunakan Laravel pagination.

---

# 15. GIFT / AMPLOP DIGITAL

Buat section:

```text
Wedding Gift
```

Informasi:

```text
Bank BCA
1234567890
Muhammad Arif
```

Tambahkan tombol:

```text
Salin Nomor Rekening
```

JavaScript harus menyalin nomor rekening ke clipboard.

Tambahkan juga opsi:

```text
DANA
OVO
GoPay
```

jika diperlukan.

Data jangan hard-code.

---

# 16. AUDIO

Sediakan musik background.

Fitur:

* tombol play/pause
* icon musik
* audio mulai setelah user menekan "Buka Undangan"
* jangan mencoba autoplay audio sebelum user interaction karena browser dapat memblokirnya

Gunakan HTML5 audio.

---

# 17. SHARE

Tambahkan tombol:

```text
Bagikan Undangan
```

Prioritas:

```text
navigator.share()
```

Jika tidak tersedia:

gunakan fallback copy URL.

Tambahkan juga WhatsApp share.

---

# 18. GUEST NAME

Website harus mendukung nama tamu melalui query parameter.

Contoh:

```text
https://domain.com/arif-munah?to=Bapak%20Budi
```

Tampilkan:

```text
Kepada Yth.

Bapak Budi
```

Jika parameter `to` tidak tersedia:

```text
Kepada Yth.
Bapak/Ibu/Saudara/i
```

Pastikan parameter tersebut di-escape dengan aman.

---

# 19. DATABASE

Buat migration Laravel untuk minimal tabel:

### weddings

```text
id
slug
groom_name
bride_name
groom_parents
bride_parents
wedding_date
cover_image
hero_image
description
music_url
created_at
updated_at
```

### events

```text
id
wedding_id
type
title
event_date
start_time
end_time
venue
address
maps_url
created_at
updated_at
```

### galleries

```text
id
wedding_id
image_url
caption
sort_order
created_at
updated_at
```

### love_stories

```text
id
wedding_id
title
description
event_date
image_url
sort_order
created_at
updated_at
```

### wedding_gifts

```text
id
wedding_id
bank_name
account_number
account_holder
type
created_at
updated_at
```

### wishes

```text
id
wedding_id
guest_name
attendance
message
created_at
updated_at
```

---

# 20. DATABASE RELATIONSHIP

Gunakan Eloquent relationship.

Contoh:

```text
Wedding
 ├── hasMany Events
 ├── hasMany Galleries
 ├── hasMany LoveStories
 ├── hasMany WeddingGifts
 └── hasMany Wishes
```

Gunakan foreign key:

```text
wedding_id
```

Tambahkan index pada kolom yang sering digunakan untuk pencarian.

Minimal:

```text
weddings.slug
wishes.wedding_id
events.wedding_id
galleries.wedding_id
```

---

# 21. MODEL

Buat model:

```text
Wedding
Event
Gallery
LoveStory
WeddingGift
Wish
```

Gunakan `$fillable` atau `$guarded` dengan benar.

Jangan menggunakan mass assignment yang tidak aman.

---

# 22. ROUTING

Gunakan route sederhana.

Contoh:

```php
Route::get('/{slug}', [WeddingController::class, 'show']);
```

Untuk API/AJAX wishes:

```text
GET  /api/{slug}/wishes
POST /api/{slug}/wishes
```

Pastikan route API benar-benar tersedia di Laravel.

Jangan menggunakan route yang hanya bekerja di localhost.

---

# 23. CONTROLLER

Minimal:

```text
WeddingController
WishController
```

WeddingController bertugas:

* mencari wedding berdasarkan slug
* mengambil event
* gallery
* love story
* gifts
* data lain
* mengirim data ke Blade

WishController bertugas:

* GET wishes
* POST wish
* validation
* pagination
* response JSON

---

# 24. VALIDATION

Validasi wishes:

```text
guest_name:
required
string
max:100

attendance:
required
in:hadir,tidak_hadir,ragu

message:
required
string
max:500
```

Jangan percaya input dari browser.

Semua input harus divalidasi di server.

---

# 25. SECURITY

Implementasikan:

* CSRF protection
* Laravel validation
* XSS protection
* SQL injection protection menggunakan Eloquent/query builder
* mass assignment protection
* rate limiting untuk endpoint wish
* escaping Blade
* jangan expose database credentials
* jangan commit `.env`

`.env` harus masuk `.gitignore`.

---

# 26. SUPABASE

Gunakan Supabase hanya sebagai:

```text
PostgreSQL Database
```

Gunakan connection string PostgreSQL dari Supabase.

Contoh konfigurasi:

```env
DB_CONNECTION=pgsql
DB_HOST=...
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=...
```

Jangan menaruh credential Supabase di JavaScript frontend.

Jangan menggunakan service role key di browser.

---

# 27. STORAGE GAMBAR

Untuk tahap awal:

gunakan URL gambar.

Contoh:

```text
https://...
```

Setelah aplikasi stabil, siapkan opsi Supabase Storage.

Jangan langsung membuat sistem upload yang kompleks.

---

# 28. ADMIN

Buat admin sederhana setelah halaman publik selesai.

Admin dapat:

* login
* melihat wedding
* edit informasi mempelai
* edit event
* tambah gallery
* edit love story
* edit wedding gift
* melihat wishes

Gunakan authentication Laravel sederhana.

Jangan membuat admin dashboard yang terlalu kompleks pada tahap pertama.

---

# 29. UI ADMIN

Gunakan:

* Blade
* Tailwind CSS
* tabel sederhana
* form CRUD
* modal hanya jika diperlukan

Prioritaskan fungsi dibanding animasi.

---

# 30. RESPONSIVE DESIGN

Website harus mobile-first.

Prioritas perangkat:

```text
Mobile
Tablet
Desktop
```

Target minimal:

```text
320px
375px
390px
430px
768px
1024px
1440px
```

Pastikan tidak ada:

* horizontal overflow
* text terpotong
* gambar rusak
* tombol terlalu kecil
* layout keluar viewport

---

# 31. PERFORMANCE

Gunakan:

* lazy loading image
* optimized image size
* WebP jika memungkinkan
* CSS minimal
* JavaScript minimal
* pagination wishes
* jangan load semua gallery sekaligus jika terlalu banyak

Target:

```text
Fast First Load
```

---

# 32. ANIMASI

Gunakan animasi sederhana.

Contoh:

* fade in
* slide up
* smooth scrolling
* subtle parallax jika ringan

Jangan menggunakan animasi berlebihan.

Website harus tetap cepat di HP kelas menengah/bawah.

---

# 33. SEO

Tambahkan:

```html
<title>
<meta name="description">
<meta property="og:title">
<meta property="og:description">
<meta property="og:image">
```

Buat Open Graph image berdasarkan data wedding jika memungkinkan.

---

# 34. STRUKTUR FOLDER

Gunakan struktur Laravel standar.

Contoh:

```text
app/
 ├── Http/
 │   └── Controllers/
 │       ├── WeddingController.php
 │       └── WishController.php
 │
 └── Models/
     ├── Wedding.php
     ├── Event.php
     ├── Gallery.php
     ├── LoveStory.php
     ├── WeddingGift.php
     └── Wish.php

resources/
 └── views/
     ├── layouts/
     ├── wedding/
     │   ├── show.blade.php
     │   └── sections/
     │       ├── cover.blade.php
     │       ├── hero.blade.php
     │       ├── couple.blade.php
     │       ├── countdown.blade.php
     │       ├── events.blade.php
     │       ├── story.blade.php
     │       ├── gallery.blade.php
     │       ├── wishes.blade.php
     │       └── gifts.blade.php
     │
     └── admin/

routes/
 ├── web.php
 └── api.php

database/
 ├── migrations/
 └── seeders/
```

---

# 35. SEEDER

Buat sample wedding melalui Laravel Seeder.

Contoh:

```text
slug:
arif-munah

groom:
Muhammad Arif

bride:
Muna Harifah
```

Seeder harus menghasilkan website yang langsung bisa dicoba setelah:

```bash
php artisan migrate --seed
```

---

# 36. ENVIRONMENT

Buat:

```text
.env.example
```

Minimal:

```env
APP_NAME=Wedding Invitation
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=pgsql
DB_HOST=
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=
```

Jangan memasukkan credential asli.

---

# 37. ERROR HANDLING

Buat halaman:

```text
404
500
```

Jika slug wedding tidak ditemukan:

tampilkan halaman 404 yang bagus.

Jangan menampilkan stack trace pada production.

---

# 38. TESTING

Minimal buat feature test:

### Wedding

```text
GET /arif-munah
```

harus:

```text
HTTP 200
```

### Invalid wedding

```text
GET /wedding-tidak-ada
```

harus:

```text
HTTP 404
```

### Wishes

Test:

```text
POST /api/arif-munah/wishes
```

dengan data valid.

Pastikan data masuk database.

Test juga validation ketika:

```text
guest_name kosong
message kosong
attendance invalid
```

---

# 39. DEPLOYMENT

Target production menggunakan hosting yang mendukung Laravel/PHP.

Jangan mengasumsikan Laravel dapat berjalan sebagai static site di Vercel tanpa konfigurasi PHP runtime.

Dokumentasikan deployment secara jelas.

Minimal jelaskan:

```text
1. Buat project Supabase
2. Ambil PostgreSQL credentials
3. Masukkan environment variables
4. Jalankan migration
5. Jalankan seeder
6. Build frontend assets
7. Set document root ke public/
8. Jalankan Laravel production
```

Jika platform deployment membutuhkan konfigurasi khusus, buat file konfigurasi yang diperlukan.

---

# 40. DOKUMENTASI JUNIOR DEVELOPER

Setiap bagian penting harus diberikan komentar singkat jika diperlukan.

Buat README.md berisi:

```text
Project Overview
Requirements
Installation
Environment Setup
Supabase Setup
Database Migration
Seeder
Local Development
Testing
Build
Deployment
Troubleshooting
```

Tuliskan instruksi dengan bahasa yang mudah dipahami junior developer.

---

# 41. METODE PENGERJAAN

JANGAN mengerjakan seluruh project dalam satu langkah.

Kerjakan secara bertahap.

## PHASE 1 — PROJECT SETUP

Buat:

* Laravel project
* Tailwind
* database configuration
* `.env.example`
* Git configuration
* README dasar

Pastikan project dapat dijalankan.

Berikan command yang harus dijalankan.

Jangan lanjut sebelum Phase 1 berhasil.

---

## PHASE 2 — DATABASE

Buat:

* migrations
* models
* relationships
* seeders

Kemudian test:

```bash
php artisan migrate:fresh --seed
```

Pastikan tidak ada error.

---

## PHASE 3 — PUBLIC WEDDING PAGE

Implementasikan:

* Cover
* Hero
* Couple
* Countdown
* Event
* Love Story
* Gallery
* Gifts
* Wishes

Gunakan Blade component/section yang sederhana.

---

## PHASE 4 — WISHES API

Implementasikan:

```text
GET wishes
POST wishes
```

Tambahkan:

* validation
* pagination
* rate limiting
* JSON response

Test menggunakan browser/Postman/curl.

---

## PHASE 5 — ADMIN

Implementasikan:

* login
* wedding CRUD
* event CRUD
* gallery CRUD
* story CRUD
* gift CRUD
* wishes management

Jangan membuat admin terlalu kompleks.

---

## PHASE 6 — POLISH

Perbaiki:

* responsive
* animation
* typography
* loading
* SEO
* Open Graph
* accessibility
* performance

---

## PHASE 7 — DEPLOYMENT

Buat deployment guide.

Pastikan:

```text
APP_ENV=production
APP_DEBUG=false
```

Pastikan credential database hanya ada di environment variables.

---

# 42. ATURAN UNTUK AI CODING AGENT

Ini sangat penting.

Kamu bekerja sebagai **AI coding assistant untuk junior developer**.

Ikuti aturan berikut:

### RULE 1

Jangan mengubah banyak file sekaligus tanpa menjelaskan perubahan.

### RULE 2

Sebelum membuat file baru, jelaskan:

```text
File:
Tujuan:
Alasan:
```

### RULE 3

Jika menemukan error, jangan langsung melakukan rewrite seluruh project.

Cari root cause terlebih dahulu.

### RULE 4

Jangan menghapus kode yang sudah bekerja tanpa alasan.

### RULE 5

Jangan menambahkan dependency baru jika fitur tersebut dapat dibuat menggunakan Laravel/Blade/JavaScript sederhana.

### RULE 6

Jika ada beberapa solusi, pilih solusi paling sederhana.

### RULE 7

Setiap selesai satu tahap, berikan:

```text
Yang sudah dikerjakan
File yang berubah
Command yang harus dijalankan
Cara testing
Expected result
```

### RULE 8

Jika command gagal, jelaskan:

```text
Error
Penyebab
Solusi
Command perbaikan
```

### RULE 9

Jangan menganggap environment sudah benar.

Periksa:

```text
PHP
Composer
Node
NPM/Bun
Laravel
PostgreSQL connection
```

### RULE 10

Jangan membuat fake API.

Semua data wedding production harus berasal dari database.

---

# 43. HASIL AKHIR YANG DIHARAPKAN

Website harus memiliki pengalaman seperti undangan pernikahan modern:

```text
Opening
   ↓
Hero
   ↓
Couple
   ↓
Countdown
   ↓
Event
   ↓
Love Story
   ↓
Gallery
   ↓
Wedding Gift
   ↓
RSVP / Wishes
   ↓
Footer
```

Tampilan harus terasa:

* elegant
* romantic
* modern
* premium
* minimal
* mobile friendly

Referensi utama:

https://munaharif-wedding.vercel.app/

Namun jangan menyalin kode sumber, asset berhak cipta, atau identitas visual secara identik.

---

# 44. CARA AI HARUS MEMULAI

Jangan langsung membuat seluruh aplikasi.

Mulai dengan memberikan:

1. Analisis requirement
2. Arsitektur sederhana
3. Struktur folder
4. Daftar database table
5. Dependency yang diperlukan
6. Phase 1 implementation plan

Kemudian implementasikan **PHASE 1 saja**.

Setelah Phase 1 selesai, berhenti dan berikan instruksi testing.

Jangan lanjut ke Phase 2 sampai saya memberikan perintah:

```text
LANJUT PHASE 2
```

Jika saya mengatakan:

```text
LANJUT
```

lanjutkan ke phase berikutnya.

Selalu prioritaskan **kode yang sederhana, stabil, mudah dipahami junior developer, dan mudah di-debug**.
