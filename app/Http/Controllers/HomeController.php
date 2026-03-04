<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Document; // Tambahkan model Document

class HomeController extends Controller
{
    // Halaman Beranda
    public function index()
    {
        $berita = Post::with(['category', 'user'])
                    ->where('status', 'published')
                    ->latest()
                    ->take(3)
                    ->get();

        return view('welcome', compact('berita'));
    }

    // Halaman Daftar Semua Berita
    public function berita()
    {
        // Mengambil semua berita published, dibagi 9 per halaman
        $berita = Post::with(['category', 'user'])
                    ->where('status', 'published')
                    ->latest()
                    ->paginate(9);

        return view('berita', compact('berita'));
    }

    // Halaman Baca Detail Berita
    public function bacaBerita($slug)
    {
        // Mencari berita berdasarkan slug di URL
        $post = Post::with(['category', 'user'])
                    ->where('slug', $slug)
                    ->where('status', 'published')
                    ->firstOrFail();

        return view('baca-berita', compact('post'));
    }

    // Halaman Daftar Dokumen Publik
    public function dokumen()
    {
        // Mengambil semua dokumen untuk publik
        $dokumen = Document::with(['category'])->latest()->paginate(15);

        return view('dokumen', compact('dokumen'));
    }

    public function profil()
    {
        return view('profil');
    }
}