# UTS Pak Donny — CyberPost (Website Artikel Teknologi)

**CyberPost** adalah aplikasi web portal berita bertema **Teknologi & Cybersecurity** dengan antarmuka **Spotify-inspired Dark UI** (`#121212`, `#181818`, `#1DB954`) yang dibangun menggunakan **Laravel 13**, **Bootstrap 5.3**, **Chart.js**, **Eloquent ORM**, dan **Laragon (PHP 8.3 + MySQL 8)**.

---

## Fitur Utama

1. **Brand & UI Modern Bertema Spotify (`CyberPost`)**
   - Navbar glassmorphism modern, landing hero header yang memperkenalkan CyberPost, kartu berita seamless dark mode, serta halaman detail editorial.
2. **Fokus Tema Teknologi & Cybersecurity**
   - Rubrik terkurasi: *Cybersecurity*, *Kerentanan & Threat Intel*, *AI & Machine Learning*, *Cloud & DevSecOps*, serta *Software & Open Source*.
3. **Integrasi API Berita Teknologi Gratis (Terbaru & Arsip Lama)**
   - **DEV.to Tech & InfoSec API** dan **Hacker News Algolia API** melalui `app/Services/TechNewsApiService.php`.
   - Publik dapat menjelajahi berita teknologi terbaru maupun arsip lama di halaman `/tech-wire` dan widget **CyberPost Tech Wire** di beranda.
   - Administrator dapat mengimpor artikel dari API langsung ke database MySQL melalui menu **Impor API Berita** (`/dashboard/api-news`).
4. **Dashboard Master / Administrator dengan Grafik Analitik**
   - Statistik real-time dan grafik interaktif **Chart.js** (Bar + Line untuk performa tayangan/artikel per kategori, dan Doughnut Chart distribusi rubrik) di `app/Http/Controllers/Dashboard/DashboardController.php`.
5. **Konsep Dasar & Keamanan Laravel Lengkap**
   - Autentikasi (`/login`, `/register`, `/logout`), CRUD lengkap 5+ tabel (`users`, `categories`, `articles`, `tags`, `article_tag`, `comments`), Form Request validation, CSRF protection, serta Authorization menggunakan Middleware (`EnsureUserIsAdmin`), Gates, dan `ArticlePolicy`.

---

## Data Demo & Seeder

`DatabaseSeeder` membuat akun dan artikel demo hanya pada lingkungan `local` atau `testing`; prosesnya akan ditolak pada lingkungan lain. Jangan gunakan akun demo untuk deployment bersama atau produksi. Buat akun administrator produksi melalui proses provisioning yang aman dan ganti kredensial demo lama jika pernah digunakan pada server bersama.

---

## Menjalankan di Laragon (cmder)

```bat
cd /d D:\tugas\sem5\pti\tugas
set PATH=D:\APPDATA\laragon\laragon\bin\php\php-8.3.33-Win32-vs16-x64;%PATH%
php artisan migrate --seed
php artisan serve
```

Lalu buka `http://127.0.0.1:8000`.

> `php artisan migrate:fresh --seed` menghapus seluruh tabel dan data. Gunakan hanya pada database lokal yang memang boleh dikosongkan.
