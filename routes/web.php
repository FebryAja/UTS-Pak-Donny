<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\ApiNewsController;
use App\Http\Controllers\Dashboard\ArticleController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\CommentController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\TagController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik CyberPost
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tech-wire', [HomeController::class, 'techWire'])->name('tech-wire');
Route::get('/kategori/{category}', [HomeController::class, 'category'])->name('categories.show');
Route::get('/tag/{tag}', [HomeController::class, 'tag'])->name('tags.show');
Route::get('/berita/{article}', [HomeController::class, 'show'])->name('articles.show');
Route::post('/berita/{article}/komentar', [CommentController::class, 'storePublic'])->name('articles.comments.store');

/*
|--------------------------------------------------------------------------
| Autentikasi (Login, Register, Logout)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard Redaksi CyberPost (Wajib Login / Authenticated)
|--------------------------------------------------------------------------
*/
Route::prefix('dashboard')
    ->name('dashboard.')
    ->middleware('auth')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        // CRUD Berita (Policy membatasi Author hanya mengelola berita miliknya)
        Route::resource('articles', ArticleController::class);

        // CRUD Kategori, Tag & Sync API Berita Teknologi (Middleware 'admin' + Gate)
        Route::middleware('admin')->group(function (): void {
            Route::resource('categories', CategoryController::class)->except(['show']);
            Route::resource('tags', TagController::class)->except(['show']);
            Route::get('/api-news', [ApiNewsController::class, 'index'])->name('api-news.index');
            Route::post('/api-news/import', [ApiNewsController::class, 'import'])->name('api-news.import');
        });

        // Moderasi & CRUD Komentar (Gate membatasi Author pada komentar artikelnya)
        Route::resource('comments', CommentController::class)->only(['index', 'edit', 'update', 'destroy']);

        // Pengaturan Profil Pengguna
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });
