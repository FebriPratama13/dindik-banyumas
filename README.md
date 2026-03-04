# Portal Informasi & CMS Dinas Pendidikan Kabupaten Banyumas

Sebuah platform web komprehensif yang dirancang untuk mengelola informasi, berita, dan dokumen publik milik Dinas Pendidikan Kabupaten Banyumas. Sistem ini dilengkapi dengan Content Management System (CMS) yang terstruktur dan Asisten AI Virtual cerdas untuk menjawab pertanyaan masyarakat.

## ✨ Fitur Utama

- **Portal Publik Modern:** Tampilan beranda yang responsif dan cepat menggunakan Tailwind CSS.
- **Manajemen Berita (CMS):** Sistem pembuatan, pengeditan, dan publikasi artikel/berita dengan dukungan gambar *thumbnail* dan kategori.
- **Pusat Unduhan Dokumen:** Fitur untuk mengunggah dan mendistribusikan dokumen publik (PDF, Word, Excel) kepada masyarakat.
- **Asisten AI Terintegrasi:** *Widget chatbot* pintar yang ditenagai oleh **Google Gemini API** (versi `gemini-2.5-flash` / `gemini-1.5-flash`) untuk menjawab FAQ (Frequently Asked Questions) masyarakat secara otomatis.
- **Autentikasi Aman:** Sistem *login* admin yang aman menggunakan arsitektur Laravel Breeze.

## 🛠️ Teknologi yang Digunakan

- **Backend:** Laravel 9.x (PHP)
- **Frontend Admin:** Blade Templating, Alpine.js
- **Frontend Publik:** HTML5, Tailwind CSS (via CDN)
- **Database:** MySQL
- **AI Integration:** Google Generative AI (Gemini) via HTTP Client

## 📋 Persyaratan Sistem (Prerequisites)

Sebelum menjalankan aplikasi ini, pastikan komputer Anda telah menginstal:
- PHP >= 8.0.2
- Composer
- Node.js & NPM
- MySQL / MariaDB
- Akun Google AI Studio (untuk mendapatkan API Key Gemini)

## 🚀 Cara Instalasi & Menjalankan Aplikasi Lokal

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di mesin lokal:

1. **Clone Repository**
   ```bash
   git clone [https://github.com/username-kamu/dindik-banyumas.git](https://github.com/username-kamu/dindik-banyumas.git)
   cd dindik-banyumas
Install Dependensi Backend & Frontend

Bash
composer install
npm install && npm run build
Konfigurasi Environment
Salin file .env.example menjadi .env.

Bash
cp .env.example .env
Buka file .env dan sesuaikan konfigurasi database kamu:

Cuplikan kode
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_kamu
DB_USERNAME=root
DB_PASSWORD=
PENTING: Tambahkan API Key Gemini milikmu di baris paling bawah pada file .env:

Cuplikan kode
GEMINI_API_KEY=masukkan_api_key_kamu_di_sini
Generate Application Key

Bash
php artisan key:generate
Migrasi dan Seeding Database
Perintah ini akan membuat struktur tabel dan mengisi data dummy awal, termasuk akun Admin.

Bash
php artisan migrate --seed
(Opsional) Buat symlink untuk folder penyimpanan gambar/dokumen:

Bash
php artisan storage:link
Jalankan Server

Bash
php artisan serve
Aplikasi publik sekarang dapat diakses di http://localhost:8000.

🔐 Akses Admin (Default)
Jika kamu menjalankan perintah seeding (--seed) pada langkah ke-5, kamu bisa masuk ke halaman CMS (/login) menggunakan kredensial berikut:

Email: admin@dindik.banyumaskab.go.id

Password: password123

📷 Cuplikan Layar (Screenshots)
(Tambahkan beberapa gambar screenshot halaman beranda, chatbot, dan dashboard admin di sini agar repository-mu lebih menarik).


### Tips Tambahan:
1. **Screenshots itu Penting:** Jangan lupa mengganti bagian "Cuplikan Layar" dengan gambar asli dari *website*-mu (misal: *screenshot* beranda dan *screenshot chatbot* saat sedang membalas pesan). Ini sangat disukai oleh *recruiter* atau orang yang melihat portofoliomu.
2. **Ubah URL Clone:** Pada langkah instalasi nomor 1, pastikan URL `github.com/username-kamu/...` diubah sesuai dengan alamat *repository* milikmu.

Apakah kamu ingin kita lanjut membahas cara mengunggah (*push*) pembaruan ini beserta kode *chatbot* dan tampilan publik yang baru ke GitHub?
