<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Models\Post;
use App\Models\Document;
use App\Models\Category;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// ==========================================
// ROUTE PUBLIK (Bisa diakses tanpa login)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita', [HomeController::class, 'berita'])->name('publik.berita');
Route::get('/berita/{slug}', [HomeController::class, 'bacaBerita'])->name('publik.baca-berita');
Route::get('/dokumen', [HomeController::class, 'dokumen'])->name('publik.dokumen');
Route::get('/profil', [HomeController::class, 'profil'])->name('publik.profil');

// Chatbot dibatasi maksimal 10 request per menit untuk mencegah spam
Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->middleware('throttle:10,1')->name('chatbot.ask');


// ==========================================
// BISA DIAKSES OLEH ADMIN & GURU
// ==========================================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        // Mengambil hitungan jumlah data untuk ditampilkan di dashboard
        $count = [
            'posts' => Post::count(),
            'documents' => Document::count(),
            'categories' => Category::count(),
        ];
        return view('dashboard', compact('count'));
    })->name('dashboard');

    // Manajemen Berita (Semua bisa buat berita, tapi Guru statusnya otomatis 'pending')
    Route::resource('posts', PostController::class);

    // Profil User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ==========================================
// KHUSUS ADMIN SAJA
// ==========================================
Route::middleware(['auth', 'is_admin'])->group(function () {
    // Manajemen Kategori & Dokumen
    Route::resource('categories', CategoryController::class);
    Route::resource('documents', DocumentController::class);

    // Persetujuan Akun Guru Baru
    Route::get('/users/pending', [UserController::class, 'pending'])->name('users.pending');
    Route::patch('/users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    
    // Persetujuan Postingan Guru
    Route::patch('/posts/{post}/approve', [PostController::class, 'approve'])->name('posts.approve');
});

// File auth.php bawaan Breeze
require __DIR__.'/auth.php';