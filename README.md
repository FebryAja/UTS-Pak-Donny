# CyberPost — Portal Berita Teknologi & Keamanan Siber

**CyberPost** adalah aplikasi web portal berita berbasis **Laravel** yang berfokus pada liputan teknologi, rekayasa perangkat lunak, dan keamanan siber. Aplikasi ini dilengkapi dengan dashboard redaksi untuk pengelolaan konten (CRUD), sistem autentikasi dan pembatasan hak akses, serta fitur **Live Tech Wire** yang mengintegrasikan berbagai sumber API berita teknologi secara *real-time*.

---

## Anggota Kelompok

| No | Nama Lengkap | NIM |
| :-: | :--- | :--- |
| 1 | **Sonjaya Baruna Sugandi** | 10124078 |
| 2 | **Febry Anto Eka Putra** | 10124068 |

---

## Deskripsi Aplikasi

Perkembangan informasi di bidang teknologi dan keamanan siber berlangsung sangat cepat dan tersebar di berbagai platform global. **CyberPost** hadir sebagai portal jurnalisme teknologi terpusat yang memudahkan pembaca memantau berita terbaru sekaligus membantu tim redaksi mengelola publikasi artikel secara terstruktur.

Selain mengelola artikel lokal di dalam database, CyberPost menyediakan fitur kurasi **Multi-API** yang memungkinkan pembaca membaca artikel eksternal langsung di dalam antarmuka CyberPost (*internal reader view*) dan memungkinkan redaksi mengimpor berita pilihan dari API ke database lokal dengan satu klik.

---

## Fitur Utama

### 1. Portal Publik & Pembaca
* **Beranda & Breaking News Ticker:** Menampilkan berita pilihan, artikel terbaru, serta bilah *Breaking News* dinamis yang terhubung ke artikel terpublikasi.
* **Pencarian & Filter:** Pencarian artikel berdasarkan kata kunci, serta penyaringan berdasarkan **Kategori** dan **Tag**.
* **Detail Artikel & Komentar:** Halaman baca artikel lengkap dengan fitur pengiriman komentar oleh pembaca.
* **Live Tech Wire (Multi-API Feed):** Menampilkan berita teknologi *real-time* dari **DEV.to**, **Hacker News**, dan **Lobste.rs** dengan filter sumber, topik, rentang waktu, serta dukungan *caching*.
* **Internal Reader View:** Membaca detail artikel dari API eksternal langsung di dalam halaman CyberPost tanpa harus langsung berpindah tab, dilengkapi tautan ke sumber asli.
* **Dukungan Multibahasa & Responsif:** Fitur pengaturan bahasa/terjemahan dan tampilan antarmuka gelap (*dark mode*) yang responsif untuk desktop maupun perangkat mobile.

### 2. Autentikasi & Hak Akses (Authorization)
* **Login, Register, & Logout:** Sistem autentikasi penuh menggunakan Laravel Authentication dan validasi `FormRequest`.
* **Proteksi Route & Hak Akses:** Halaman dashboard dilindungi oleh middleware `auth`. Pengelolaan **Kategori** dan **Tag** dibatasi khusus untuk peran **Admin** melalui middleware `EnsureUserIsAdmin`, serta pembatasan kepemilikan sunting/hapus artikel menggunakan `ArticlePolicy`.
* **Keamanan Dasar:** Penerapan proteksi **CSRF (`@csrf`)** pada seluruh form serta middleware `SecurityHeaders`.

### 3. Dashboard Redaksi (CRUD Database)
Aplikasi menerapkan operasi **CRUD (Create, Read, Update, Delete)** penuh yang terhubung ke database dengan validasi input menggunakan Laravel Form Request pada tabel-tabel berikut:
* **Manajemen Artikel (`articles`):** Tambah, lihat, ubah, dan hapus artikel lengkap dengan kategori, tag (*many-to-many*), status publikasi, dan unggah/tautan gambar.
* **Manajemen Kategori (`categories`):** Kelola kategori berita (khusus Admin).
* **Manajemen Tag (`tags`):** Kelola label/tag berita (khusus Admin).
* **Moderasi Komentar (`comments`):** Lihat, perbarui/moderasi, dan hapus komentar pembaca.
* **Manajemen Profil (`users`):** Pembaruan data profil dan bio penulis.
* **Kurasi & Impor Multi-API:** Redaksi dapat memilih artikel dari DEV.to, Hacker News, atau Lobste.rs lalu mengimpornya langsung ke database artikel CyberPost.

---

## Struktur Database & Relasi

Aplikasi menggunakan **Eloquent ORM** dengan 5 tabel utama dan 1 tabel pivot:
* `users` — Menyimpan akun pengguna/redaksi beserta `role` dan `bio`.
* `categories` — Menyimpan kategori berita (`hasMany` ke `articles`).
* `tags` — Menyimpan label topik (`belongsToMany` ke `articles` melalui tabel pivot `article_tag`).
* `articles` — Menyimpan konten berita (`belongsTo` ke `users` & `categories`, `belongsToMany` ke `tags`, `hasMany` ke `comments`, serta kolom referensi sumber API).
* `comments` — Menyimpan komentar pembaca pada masing-masing artikel (`belongsTo` ke `articles`).

---

## Teknologi yang Digunakan

* **Backend Framework:** Laravel (PHP 8.2+)
* **Frontend & Styling:** Blade Template Engine, **Bootstrap 5.3**, Custom CSS, Google Fonts & Material Symbols
* **Database:** SQLite (default) / MySQL dengan Laravel Migration, Seeder, & Factory
* **Integrasi API Eksternal:** DEV.to API, Hacker News (Algolia) API, dan Lobste.rs JSON API
* **Testing & Version Control:** PHPUnit (Feature Tests), Git & GitHub

---

## Cara Menjalankan Aplikasi

### Prasyarat
Pastikan perangkat Anda sudah terpasang:
* PHP >= 8.2 (disarankan menggunakan Laragon / XAMPP)
* Composer
* SQLite (bawaan PHP) atau MySQL

### Langkah Instalasi

1. **Clone repository GitHub**
   ```bash
   git clone https://github.com/FebryAja/UTS-Pak-Donny.git
   cd UTS-Pak-Donny
   ```

2. **Install dependensi PHP menggunakan Composer**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi lingkungan (`.env`)**
   ```bash
   cp .env.example .env
   ```
   *(Di Windows Command Prompt gunakan `copy .env.example .env`)*

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Konfigurasi Database**
   * **Opsi A — Menggunakan SQLite (Paling Cepat):**
     Pastikan pada file `.env` tertulis `DB_CONNECTION=sqlite`, lalu buat file kosong `database/database.sqlite` (jika belum ada):
     ```bash
     touch database/database.sqlite
     ```
     *(Di Windows PowerShell: `New-Item database/database.sqlite -ItemType File`)*
   * **Opsi B — Menggunakan MySQL:**
     Buat database baru (misalnya `cyberpost`) lalu sesuaikan `DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di file `.env`.

6. **Jalankan Migration dan Seeder**
   Perintah ini akan membuat seluruh tabel database sekaligus mengisi data awal (kategori, tag, artikel contoh, dan akun bawaan):
   ```bash
   php artisan migrate --seed
   ```

7. **Hubungkan Symbolic Link Storage** *(untuk tampilan file gambar unggahan)*
   ```bash
   php artisan storage:link
   ```

8. **Jalankan server lokal Laravel**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses aplikasi pada alamat: **`http://127.0.0.1:8000`**

---

## Akun Uji Coba (Seeder)

> **Catatan sebelum push:** Sesuaikan email dan password di bawah ini dengan akun yang terdaftar di file `database/seeders/DatabaseSeeder.php` milik proyek Anda.

* **Admin:** `[isi-email-admin@example.com]` | Password: `[isi-password-seeder]`
* **Penulis / User:** `[isi-email-penulis@example.com]` | Password: `[isi-password-seeder]` *(atau daftar akun baru melalui halaman `/register`)*

---

## Menjalankan Automated Test (Opsional)

Untuk memverifikasi fitur autentikasi, CRUD, portal publik, dan integrasi API berjalan dengan baik:
```bash
php artisan test
```