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
use App\Http\Controllers\TranslationController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik Portal CyberPost
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/artikel/{article:slug}', [HomeController::class, 'show'])->name('articles.show');
Route::get('/kategori/{category:slug}', [HomeController::class, 'category'])->name('categories.show');
Route::get('/tag/{tag:slug}', [HomeController::class, 'tag'])->name('tags.show');
Route::post('/artikel/{article:slug}/komentar', [CommentController::class, 'storePublic'])
    ->middleware('throttle:10,1')
    ->name('articles.comments.store');

// Fitur Translate Dua Arah (Bahasa Indonesia <-> Bahasa Inggris)
Route::get('/locale/{locale}', [TranslationController::class, 'switchLocale'])
    ->whereIn('locale', ['id', 'en'])
    ->name('locale.switch');
Route::post('/translate', [TranslationController::class, 'translateText'])
    ->middleware('throttle:10,1')
    ->name('translate.text');

// Live Tech Wire & Reader Internal API
Route::get('/tech-wire', [HomeController::class, 'techWire'])->name('tech-wire');
Route::get('/tech-wire/{source}/{id}', [ApiNewsController::class, 'show'])
    ->whereIn('source', ['devto', 'hn', 'lobsters'])
    ->where('id', '[A-Za-z0-9_-]{1,64}')
    ->name('tech-wire.show');

/*
|--------------------------------------------------------------------------
| Autentikasi Penulis & Redaksi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard Redaksi & Manajemen Konten
|--------------------------------------------------------------------------
*/
Route::middleware('auth')
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        // Manajemen Artikel
        Route::resource('articles', ArticleController::class);

        // Moderasi Komentar
        Route::resource('comments', CommentController::class)->only(['index', 'edit', 'update', 'destroy']);

        // Profil Penulis
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        // Khusus Admin (Kurasi Multi-API, Kategori, & Tag)
        Route::middleware(EnsureUserIsAdmin::class)->group(function () {
            Route::get('/api-news', [ApiNewsController::class, 'index'])->name('api-news.index');
            Route::post('/api-news/import', [ApiNewsController::class, 'import'])->name('api-news.import');
            Route::resource('categories', CategoryController::class)->except(['show']);
            Route::resource('tags', TagController::class)->except(['show']);
        });
    });
