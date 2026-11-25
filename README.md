# CyberPost — Tech & Cybersecurity News Portal (Laravel 13 + Bootstrap 5)

**CyberPost** adalah aplikasi web portal berita bertema **Teknologi & Cybersecurity** dengan antarmuka **Spotify-inspired Dark UI** (`#121212`, `#181818`, `#1DB954`) yang dibangun menggunakan **Laravel 13**, **Bootstrap 5.3**, **Chart.js**, **Eloquent ORM**, dan **Laragon (PHP 8.3 + MySQL 8)**.

---

## Fitur Utama

1. **Brand & UI Modern Bertema Spotify (`CyberPost`)**
   - Navbar glassmorphism modern, landing hero header yang memperkenalkan CyberPost, kartu berita seamless dark mode, serta halaman detail editorial.
2. **Fokus Tema Teknologi & Cybersecurity**
   - Rubrik terkurasi: *Cybersecurity*, *Kerentanan & Threat Intel*, *AI & Machine Learning*, *Cloud & DevSecOps*, serta *Software & Open Source*.
3. **Integrasi API Berita Teknologi Gratis (Terbaru & Arsip Lama)**
   - **DEV.to Tech & InfoSec API** dan **Hacker News Algolia API** melalui [TechNewsApiService.php](file:///d:/tugas/sem5/pti/tugas/app/Services/TechNewsApiService.php).
   - Publik dapat menjelajahi berita teknologi terbaru maupun arsip lama di halaman `/tech-wire` dan widget **CyberPost Tech Wire** di beranda.
   - Administrator dapat mengimpor artikel dari API langsung ke database MySQL melalui menu **Impor API Berita** (`/dashboard/api-news`).
4. **Dashboard Master / Administrator dengan Grafik Analitik**
   - Statistik real-time dan grafik interaktif **Chart.js** (Bar + Line untuk performa tayangan/artikel per kategori, dan Doughnut Chart distribusi rubrik) di [DashboardController.php](file:///d:/tugas/sem5/pti/tugas/app/Http/Controllers/Dashboard/DashboardController.php).
5. **Konsep Dasar & Keamanan Laravel Lengkap**
   - Autentikasi (`/login`, `/register`, `/logout`), CRUD lengkap 5+ tabel (`users`, `categories`, `articles`, `tags`, `article_tag`, `comments`), Form Request validation, CSRF protection, serta Authorization menggunakan Middleware (`EnsureUserIsAdmin`), Gates, dan `ArticlePolicy`.

---

## Akun Demo (Hasil Seeder)

| Peran | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@berita.test` | `password` |
| **Penulis** | `penulis@berita.test` | `password` |

---

## Menjalankan di Laragon (cmder)

```bat
cd /d D:\tugas\sem5\pti\tugas
set PATH=D:\APPDATA\laragon\laragon\bin\php\php-8.3.33-Win32-vs16-x64;%PATH%
php artisan migrate:fresh --seed
php artisan serve
```

Lalu buka `http://127.0.0.1:8000`.
