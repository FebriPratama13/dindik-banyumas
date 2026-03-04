<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ChatbotController;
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

//route publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita', [HomeController::class, 'berita'])->name('publik.berita');
Route::get('/berita/{slug}', [HomeController::class, 'bacaBerita'])->name('publik.baca-berita');
Route::get('/dokumen', [HomeController::class, 'dokumen'])->name('publik.dokumen');
Route::get('/profil', [App\Http\Controllers\HomeController::class, 'profil'])->name('publik.profil');

// Chatbot dibatasi maksimal 10 request per menit untuk mencegah spam
Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->middleware('throttle:10,1')->name('chatbot.ask');

//route admin (hanya untuk user yang sudah login)
Route::middleware(['auth'])->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // CRUD Berita & Dokumen (Menggunakan Route Resource agar otomatis)
    Route::resource('posts', PostController::class);
    Route::resource('documents', DocumentController::class);
    Route::resource('categories', CategoryController::class);

    // Route bawaan profil Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// File auth.php bawaan Breeze
require __DIR__.'/auth.php';

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        // Mengambil hitungan jumlah data untuk ditampilkan di dashboard
        $count = [
            'posts' => Post::count(),
            'documents' => Document::count(),
            'categories' => Category::count(),
        ];
        
        return view('dashboard', compact('count'));
    })->name('dashboard');

    // Rute Kelola Berita
    Route::resource('posts', PostController::class);
    
    // Rute Kelola Dokumen (Tambahkan baris ini)
    Route::resource('documents', DocumentController::class);
});
