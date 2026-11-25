<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@berita.test'],
            [
                'name' => 'Alya Kusuma',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'bio' => 'Chief Security Editor di CyberPost. Fokus pada Threat Intelligence, AppSec, dan tata kelola redaksi.',
                'email_verified_at' => now(),
            ]
        );

        $author = User::updateOrCreate(
            ['email' => 'penulis@berita.test'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('password'),
                'role' => User::ROLE_AUTHOR,
                'bio' => 'Peneliti keamanan web dan kontributor rubrik DevSecOps serta Open Source di CyberPost.',
                'email_verified_at' => now(),
            ]
        );

        $categoriesData = [
            ['name' => 'Cybersecurity', 'description' => 'Ancaman siber global, ransomware, pertahanan jaringan, dan privasi digital.'],
            ['name' => 'Kerentanan & Threat Intel', 'description' => 'Analisis CVE terbaru, bug bounty, zero-day exploit, dan panduan mitigasi.'],
            ['name' => 'AI & Machine Learning', 'description' => 'Inovasi kecerdasan buatan, keamanan LLM, dan otomasi SOC berbasis AI.'],
            ['name' => 'Cloud & DevSecOps', 'description' => 'Keamanan infrastruktur cloud, container, CI/CD, dan arsitektur Zero Trust.'],
            ['name' => 'Software & Open Source', 'description' => 'Perkembangan framework modern, kernel Linux, dan ekosistem perangkat lunak terbuka.'],
        ];

        $categories = [];
        foreach ($categoriesData as $item) {
            $slug = Str::slug($item['name']);
            $categories[$slug] = Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $item['name'], 'description' => $item['description']]
            );
        }

        $tagNames = [
            'Zero-Day',
            'Ransomware',
            'AppSec',
            'Cloud Security',
            'AI Security',
            'Open Source',
            'Linux',
            'Laravel',
        ];
        $tags = [];
        foreach ($tagNames as $name) {
            $slug = Str::slug($name);
            $tags[$slug] = Tag::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }

        $articlesData = [
            [
                'user_id' => $admin->id,
                'category_id' => $categories['cybersecurity']->id,
                'title' => 'Gelombang Serangan Ransomware Berbasis AI Meningkat di Sektor Cloud Enterprise',
                'excerpt' => 'Pelaku ancaman kini memanfaatkan model generatif untuk mengotomasi pemetaan jaringan dan spear-phishing berkecepatan tinggi.',
                'content' => "Laporan keamanan siber kuartal ini menunjukkan pergeseran taktik kelompok ransomware yang mulai memadukan otomasi kecerdasan buatan dalam fase pengintaian (reconnaissance). Teknik ini mempercepat identifikasi celah konfigurasi pada layanan cloud publik hanya dalam hitungan menit.\n\nTim Security Operations Center (SOC) disarankan menerapkan segmentasi jaringan ketat, pemantauan anomali identitas secara real-time, serta pencadangan data immutable yang terisolasi dari jaringan produksi.\n\nSelain perlindungan infrastruktur, audit berkala terhadap kredensial API dan penerapan Multi-Factor Authentication (MFA) berbasis hardware menjadi garis pertahanan wajib bagi organisasi modern.",
                'thumbnail' => 'https://images.unsplash.com/photo-1614064641938-3bbee52942c7?w=800&q=80',
                'status' => Article::STATUS_PUBLISHED,
                'is_featured' => true,
                'views' => 482,
                'published_at' => now()->subHours(3),
                'tags' => ['ransomware', 'ai-security', 'cloud-security'],
            ],
            [
                'user_id' => $author->id,
                'category_id' => $categories['kerentanan-threat-intel']->id,
                'title' => 'Menutup Celah SSRF, CSRF, dan Broken Access Control pada Aplikasi Web Modern',
                'excerpt' => 'Panduan praktis pengembang dalam menerapkan validasi batas kepercayaan (trust boundary) serta Policy berbasis kepemilikan resource.',
                'content' => "Sebagian besar insiden kebocoran data aplikasi web berawal dari kegagalan memvalidasi input URL eksternal (SSRF) serta lemahnya pemeriksaan otorisasi di sisi server (Broken Access Control).\n\nDengan menerapkan proteksi CSRF token pada setiap form perubahan state, validasi ketat melalui Form Request, serta Gate dan Policy yang memverifikasi kepemilikan data, permukaan serangan dapat ditekan secara signifikan.\n\nPengembang juga perlu membatasi akses metadata cloud internal dan memastikan seluruh query database memanfaatkan ORM parameterized binding untuk mencegah SQL Injection.",
                'thumbnail' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&q=80',
                'status' => Article::STATUS_PUBLISHED,
                'is_featured' => false,
                'views' => 365,
                'published_at' => now()->subHours(10),
                'tags' => ['appsec', 'laravel', 'zero-day'],
            ],
            [
                'user_id' => $admin->id,
                'category_id' => $categories['ai-machine-learning']->id,
                'title' => 'Prompt Injection dan Tantangan Keamanan Aplikasi Berbasis Large Language Model',
                'excerpt' => 'Integrasi AI di produk digital menuntut lapisan sanitasi baru agar model tidak dimanipulasi untuk membocorkan data sensitif.',
                'content' => "Seiring maraknya adopsi Large Language Model (LLM) di aplikasi bisnis, risiko serangan Prompt Injection kini masuk dalam daftar utama OWASP Top 10 for LLM Applications. Penyerang dapat menyisipkan instruksi tersembunyi melalui dokumen eksternal atau input pengguna.\n\nPendekatan pertahanan berlapis meliputi pemisahan hak akses tool AI dengan prinsip least privilege, validasi output sebelum dieksekusi oleh sistem hilir, serta logging audit untuk mendeteksi pola penyalahgunaan.",
                'thumbnail' => 'https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=800&q=80',
                'status' => Article::STATUS_PUBLISHED,
                'is_featured' => false,
                'views' => 294,
                'published_at' => now()->subDay(),
                'tags' => ['ai-security', 'appsec'],
            ],
            [
                'user_id' => $author->id,
                'category_id' => $categories['cloud-devsecops']->id,
                'title' => 'Implementasi Arsitektur Zero Trust dan Supply Chain Security di Pipeline CI/CD',
                'excerpt' => 'Verifikasi artefak build, pemindaian dependensi otomatis, dan rotasi secret menjadi standar baru DevSecOps.',
                'content' => "Serangan rantai pasok perangkat lunak (software supply chain attack) terus mengincar repositori paket terbuka dan pipeline CI/CD. Sekali kredensial deploy bocor, penyerang dapat menyuntikkan backdoor langsung ke rilis produksi.\n\nPenerapan Zero Trust pada pipeline mencakup penandatanganan container image, pemindaian kerentanan dependensi otomatis sebelum merge, serta penggunaan token berumur pendek (ephemeral credentials) tanpa menyimpan static secret di repositori.",
                'thumbnail' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&q=80',
                'status' => Article::STATUS_PUBLISHED,
                'is_featured' => false,
                'views' => 218,
                'published_at' => now()->subDays(2),
                'tags' => ['cloud-security', 'open-source'],
            ],
            [
                'user_id' => $author->id,
                'category_id' => $categories['software-open-source']->id,
                'title' => 'Pembaruan Kernel Linux Perkuat Isolasi Memori dan Mitigasi Side-Channel',
                'excerpt' => 'Rilis pemeliharaan terbaru membawa peningkatan proteksi memori untuk workload server dan container multi-tenant.',
                'content' => "Komunitas pengembang kernel Linux merilis serangkaian patch keamanan yang memperbaiki beberapa celah race condition pada subsistem jaringan dan meningkatkan isolasi memori antar container.\n\nAdministrator server produksi disarankan menjadwalkan pembaruan kernel secara berkala serta mengaktifkan fitur live-patching guna menjaga ketersediaan layanan tanpa downtime berkepanjangan.",
                'thumbnail' => 'https://images.unsplash.com/photo-1629654297299-c8506221ca97?w=800&q=80',
                'status' => Article::STATUS_PUBLISHED,
                'is_featured' => false,
                'views' => 176,
                'published_at' => now()->subDays(3),
                'tags' => ['linux', 'open-source', 'zero-day'],
            ],
            [
                'user_id' => $admin->id,
                'category_id' => $categories['kerentanan-threat-intel']->id,
                'title' => 'Mengenal Mekanisme Responsible Disclosure dan Program Bug Bounty di Indonesia',
                'excerpt' => 'Kolaborasi antara peneliti keamanan independen dan pemilik sistem membantu menutup celah sebelum dieksploitasi pihak jahat.',
                'content' => "Program Vulnerability Disclosure Policy (VDP) dan Bug Bounty menjadi jembatan etis bagi peneliti keamanan untuk melaporkan temuan kerentanan secara bertanggung jawab. Dengan saluran pelaporan yang jelas, tim teknis dapat segera merilis patch sebelum detail celah tersebar luas.",
                'thumbnail' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?w=800&q=80',
                'status' => Article::STATUS_PUBLISHED,
                'is_featured' => false,
                'views' => 142,
                'published_at' => now()->subDays(4),
                'tags' => ['zero-day', 'appsec'],
            ],
            [
                'user_id' => $author->id,
                'category_id' => $categories['cybersecurity']->id,
                'title' => 'Draf: Checklist Audit Keamanan Dasar Sebelum Deploy Aplikasi Laravel ke Produksi',
                'excerpt' => 'Rangkuman langkah verifikasi konfigurasi APP_DEBUG, HTTPS, rate limiting, dan izin direktori storage.',
                'content' => "Artikel ini masih berstatus draf sebagai contoh manajemen status draft vs published di dashboard CyberPost. Pastikan APP_DEBUG=false saat deploy ke server produksi, gunakan HTTPS, dan aktifkan rate limiter pada route login.",
                'thumbnail' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&q=80',
                'status' => Article::STATUS_DRAFT,
                'is_featured' => false,
                'views' => 0,
                'published_at' => null,
                'tags' => ['laravel', 'appsec'],
            ],
        ];

        foreach ($articlesData as $data) {
            $tagSlugs = $data['tags'];
            unset($data['tags']);

            $slug = Str::slug($data['title']);
            $article = Article::updateOrCreate(
                ['slug' => $slug],
                $data
            );

            $tagIds = collect($tagSlugs)->map(fn (string $s) => $tags[$s]->id)->all();
            $article->tags()->sync($tagIds);
        }

        $firstArticle = Article::where('status', Article::STATUS_PUBLISHED)->first();
        if ($firstArticle && $firstArticle->comments()->count() === 0) {
            Comment::create([
                'article_id' => $firstArticle->id,
                'user_id' => $author->id,
                'author_name' => $author->name,
                'author_email' => $author->email,
                'body' => 'Penerapan immutable backup dan MFA hardware memang sangat krusial menghadapi gelombang ransomware saat ini.',
                'is_approved' => true,
            ]);

            Comment::create([
                'article_id' => $firstArticle->id,
                'user_id' => null,
                'author_name' => 'Dina Maharani',
                'author_email' => 'dina@cyberlab.id',
                'body' => 'Artikel CyberPost sangat relevan untuk bahan diskusi keamanan jaringan minggu ini!',
                'is_approved' => true,
            ]);
        }
    }
}
