<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // 1. Menampilkan daftar postingan
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            // Admin melihat SEMUA postingan dari semua orang
            $posts = Post::with(['user', 'category'])->latest()->get();
        } else {
            // Guru HANYA melihat postingannya sendiri
            $posts = Post::with(['category'])->where('user_id', Auth::id())->latest()->get();
        }

        return view('posts.index', compact('posts'));
    }

    // 2. Menampilkan form tambah postingan
    public function create()
    {
        $categories = Category::all();
        return view('posts.create', compact('categories'));
    }

    // 3. Menyimpan postingan baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Atur Status Otomatis
        // Jika Admin: Bebas pilih draft/published (default: published)
        // Jika Guru: Langsung otomatis 'pending'
        $status = 'pending';
        if (Auth::user()->role === 'admin') {
            $status = $request->has('status') ? $request->status : 'published';
        }

        // Proses Upload Gambar (Jika ada)
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        Post::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(), // + time() mencegah slug ganda
            'content' => $request->content,
            'image_path' => $imagePath,
            'status' => $status,
        ]);

        $message = Auth::user()->role === 'admin' 
            ? 'Berita berhasil diterbitkan!' 
            : 'Materi berhasil dikirim dan sedang menunggu persetujuan Admin.';

        return redirect()->route('posts.index')->with('success', $message);
    }

    // 4. (Khusus Admin) Menyetujui Postingan Pending menjadi Published
    public function approve(Post $post)
    {
        // Pastikan hanya admin yang bisa memanggil fungsi ini
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $post->update(['status' => 'published']);
        return back()->with('success', 'Postingan guru berhasil disetujui dan diterbitkan!');
    }

    // 5. Menghapus Postingan
    public function destroy(Post $post)
    {
        // Cek apakah user berhak menghapus (Admin bebas, Guru hanya bisa hapus miliknya sendiri)
        if (Auth::user()->role !== 'admin' && Auth::id() !== $post->user_id) {
            abort(403);
        }

        // Hapus gambar fisik jika ada
        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }

        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Postingan berhasil dihapus.');
    }

    // (Opsional) Fungsi Edit & Update bisa ditambahkan jika ingin user bisa mengedit tulisannya
}