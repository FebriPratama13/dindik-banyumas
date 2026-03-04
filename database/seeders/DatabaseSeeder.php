<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use App\Models\Document;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun Pegawai / Admin
        $admin = User::create([
            'name' => 'Admin Dindik Banyumas',
            'email' => 'admin@dindik.banyumaskab.go.id',
            'password' => Hash::make('password123'), // Jangan lupa passwordnya: password123
        ]);

        // 2. Buat Kategori Konten
        $kategoriBerita = Category::create([
            'name' => 'Berita Utama',
            'slug' => 'berita-utama'
        ]);

        $kategoriPengumuman = Category::create([
            'name' => 'Pengumuman',
            'slug' => 'pengumuman'
        ]);

        $kategoriDokumen = Category::create([
            'name' => 'Juknis & Peraturan',
            'slug' => 'juknis-peraturan'
        ]);

        // 3. Buat Data Artikel (Post) Dummy
        Post::create([
            'user_id' => $admin->id,
            'category_id' => $kategoriBerita->id,
            'title' => 'Kompetisi Teknologi Informasi (Web & Animasi) Tingkat Kabupaten',
            'slug' => 'kompetisi-teknologi-informasi-tingkat-kabupaten',
            'content' => 'Dinas Pendidikan mendukung penuh pelaksanaan lomba teknologi informasi dengan kategori web development, 2D animation, dan short movie untuk menggali potensi talenta muda di Banyumas.',
            'status' => 'published',
        ]);

        Post::create([
            'user_id' => $admin->id,
            'category_id' => $kategoriPengumuman->id,
            'title' => 'Pengumuman Libur Awal Ramadhan',
            'slug' => 'pengumuman-libur-awal-ramadhan',
            'content' => 'Diberitahukan kepada seluruh instansi dan sekolah bahwa penyesuaian jam belajar selama bulan Ramadhan akan diatur sesuai edaran berikut...',
            'status' => 'published',
        ]);

        // 4. Buat Data Dokumen Dummy
        Document::create([
            'user_id' => $admin->id,
            'category_id' => $kategoriDokumen->id,
            'title' => 'Juknis PPDB SD/SMP Kabupaten Banyumas',
            'description' => 'Petunjuk Teknis Penerimaan Peserta Didik Baru tingkat SD dan SMP.',
            'file_path' => 'uploads/dokumen/dummy-juknis.pdf',
        ]);
    }
}