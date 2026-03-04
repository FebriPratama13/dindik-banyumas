<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $posts = Post::with(['category', 'user'])->latest()->paginate(10);

        return view('posts.index', compact('posts'));
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::all();
        
        return view('posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Maks 2MB
        ]);

        // 2. Proses Upload Gambar (Jika ada)
        $imagePath = null;
        if ($request->hasFile('image')) {
            // Simpan gambar ke folder storage/app/public/posts
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        // 3. Simpan ke Database
        Post::create([
            'user_id' => auth()->id(), // Otomatis memakai ID Admin yang sedang login
            'category_id' => $request->category_id,
            'title' => $request->title,
            // Membuat slug dari judul dan ditambah kode unik acak agar tidak bentrok
            'slug' => Str::slug($request->title) . '-' . uniqid(), 
            'content' => $request->content,
            'image_path' => $imagePath,
            'status' => $request->status,
        ]);

        // 4. Redirect kembali ke halaman tabel dengan pesan sukses
        return redirect()->route('posts.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // 1. Cari berita berdasarkan ID-nya terlebih dahulu
        $post = Post::findOrFail($id); 
        
        // 2. Ambil data kategori
        $categories = Category::all();

        // 3. Kirim keduanya ke view
        return view('posts.edit', compact('post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // 1. Cari dulu beritanya berdasarkan ID (TAMBAHKAN BARIS INI)
        $post = Post::findOrFail($id);

        // 2. Validasi Input
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $post->image_path;

        // 2. Jika ada gambar baru yang diupload
        if ($request->hasFile('image')) {
            // Hapus gambar lama dari server jika ada
            if ($post->image_path) {
                Storage::disk('public')->delete($post->image_path);
            }
            // Simpan gambar baru
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        // 3. Update data ke database
        $post->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . uniqid(), 
            'content' => $request->content,
            'image_path' => $imagePath,
            'status' => $request->status,
        ]);

        return redirect()->route('posts.index')->with('success', 'Berita berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Cari dulu beritanya berdasarkan ID
        $post = Post::findOrFail($id);

        // Hapus gambar fisik dari server jika ada
        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }
        
        // Hapus data dari database
        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Berita berhasil dihapus!');
    }
}
