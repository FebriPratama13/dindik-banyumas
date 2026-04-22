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
        // ==========================================
        // 1. BUAT AKUN USERS
        // ==========================================
        $admin = User::create([
            'name' => 'Admin Dindik Banyumas',
            'email' => 'admin@dindik.banyumaskab.go.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',         // Peran sebagai admin
            'is_approved' => true,     // Langsung aktif
        ]);

        // Akun Guru 1 (Sudah disetujui Admin, bisa login dan posting)
        $guruAktif = User::create([
            'name' => 'Budi Santoso, S.Pd',
            'email' => 'budiguru@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'guru',
            'is_approved' => true,
        ]);

        // Akun Guru 2 (Baru daftar, belum disetujui Admin, tidak bisa login)
        $guruPending = User::create([
            'name' => 'Siti Aminah, M.Pd',
            'email' => 'sitiguru@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'guru',
            'is_approved' => false,
        ]);


        // ==========================================
        // 2. BUAT KATEGORI KONTEN
        // ==========================================
        $kategoriBerita = Category::create(['name' => 'Berita Utama', 'slug' => 'berita-utama']);
        $kategoriPengumuman = Category::create(['name' => 'Pengumuman', 'slug' => 'pengumuman']);
        $kategoriDokumen = Category::create(['name' => 'Juknis & Peraturan', 'slug' => 'juknis-peraturan']);
        
        // Kategori khusus untuk fitur Kolaborasi Guru
        $kategoriMateri = Category::create(['name' => 'Materi Pembelajaran', 'slug' => 'materi-pembelajaran']);


        // ==========================================
        // 3. BUAT DATA ARTIKEL (POST) DUMMY
        // ==========================================
        
        // Postingan Admin (Langsung Published)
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

        // Postingan Guru (Status masih Pending, menunggu persetujuan Admin)
        Post::create([
            'user_id' => $guruAktif->id,
            'category_id' => $kategoriMateri->id,
            'title' => 'Modul Pemrograman Interaktif untuk Siswa SMP/SMA',
            'slug' => 'modul-pemrograman-interaktif',
            'content' => 'Berikut adalah modul yang saya buat untuk mempermudah siswa memahami logika dasar pemrograman. Mohon admin dapat meninjaunya agar bisa dibagikan ke sekolah lain.',
            'status' => 'pending', 
        ]);


        // ==========================================
        // 4. BUAT DATA DOKUMEN DUMMY
        // ==========================================
        Document::create([
            'user_id' => $admin->id,
            'category_id' => $kategoriDokumen->id,
            'title' => 'Juknis PPDB SD/SMP Kabupaten Banyumas',
            'description' => 'Petunjuk Teknis Penerimaan Peserta Didik Baru tingkat SD dan SMP.',
            'file_path' => 'uploads/dokumen/dummy-juknis.pdf',
        ]);
    }
}