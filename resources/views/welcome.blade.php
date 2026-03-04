<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dinas Pendidikan Kab. Banyumas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="bg-blue-800 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-yellow-400 rounded-full flex items-center justify-center text-blue-900 font-bold">BMS</div>
                    <span class="font-bold text-xl tracking-wide">Dindik Banyumas</span>
                </div>
                <div class="hidden md:flex space-x-6 text-sm font-medium">
                    <a href="#" class="hover:text-yellow-300 transition">Beranda</a>
                    <a href="#profil" class="hover:text-yellow-300 transition">Profil Dinas</a>
                    <a href="#layanan" class="hover:text-yellow-300 transition">Layanan</a>
                    <a href="#berita" class="hover:text-yellow-300 transition">Berita</a>
                    <a href="{{ route('publik.dokumen') }}" class="hover:text-yellow-300 transition">Dokumen</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-gradient-to-br from-blue-900 to-blue-700 text-white">
        <div class="max-w-7xl mx-auto py-20 px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">Mewujudkan Pendidikan Banyumas <br><span class="text-yellow-400">Berkualitas & Berkarakter</span></h1>
            <p class="text-lg text-blue-100 max-w-2xl mx-auto mb-10">Pusat informasi, layanan administrasi, dan dokumentasi resmi Dinas Pendidikan Kabupaten Banyumas yang transparan dan akuntabel.</p>
            <div class="flex justify-center gap-4">
                <a href="#layanan" class="bg-yellow-400 text-blue-900 px-8 py-3 rounded-lg font-bold hover:bg-yellow-300 transition shadow-lg">Layanan Publik</a>
                <a href="{{ route('publik.dokumen') }}" class="bg-transparent border border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-900 transition">Cari Dokumen</a>
            </div>
        </div>
    </header>

    <section id="profil" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row gap-12 items-center">
                <div class="md:w-1/2">
                    <div class="aspect-video bg-gray-200 rounded-xl overflow-hidden flex items-center justify-center text-gray-500 shadow-inner">
                        [Foto Gedung Dinas Pendidikan]
                    </div>
                </div>
                <div class="md:w-1/2">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Tentang Dinas Pendidikan</h2>
                    <div class="w-16 h-1 bg-yellow-400 mb-6"></div>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        Dinas Pendidikan Kabupaten Banyumas adalah unsur pelaksana urusan pemerintahan bidang pendidikan yang menjadi kewenangan daerah. Kami berkomitmen untuk terus meningkatkan akses, mutu, relevansi, dan daya saing pendidikan di wilayah Banyumas.
                    </p>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">&check;</span> Pembinaan SD, SMP, dan PAUD</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">&check;</span> Pengembangan Karir Pendidik & Tenaga Kependidikan</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">&check;</span> Pengelolaan Dana Bantuan Operasional Sekolah (BOS)</li>
                    </ul>
                    <a href="#" class="inline-block mt-8 text-blue-700 font-semibold hover:underline">Baca Profil Lengkap &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    <section id="layanan" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Layanan Utama</h2>
            <p class="text-gray-500 mb-12">Akses cepat menuju portal layanan pendidikan</p>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <a href="#" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition group">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Info PPDB</h3>
                    <p class="text-sm text-gray-500">Penerimaan Peserta Didik Baru Online</p>
                </a>
                
                <a href="#" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition group">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Layanan GTK</h3>
                    <p class="text-sm text-gray-500">Info Guru dan Tenaga Kependidikan</p>
                </a>

                <a href="{{ route('publik.dokumen') }}" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition group">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Dokumen Publik</h3>
                    <p class="text-sm text-gray-500">Unduh Juknis, Edaran, dan Peraturan</p>
                </a>

                <a href="#" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition group">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Pengaduan</h3>
                    <p class="text-sm text-gray-500">Layanan aspirasi dan pengaduan masyarakat</p>
                </a>
            </div>
        </div>
    </section>

    <main id="berita" class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800 border-l-4 border-yellow-400 pl-3">Kabar Terbaru</h2>
            <a href="{{ route('publik.berita') }}" class="text-blue-600 font-semibold hover:underline">Lihat Semua Berita &rarr;</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse ($berita as $item)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition flex flex-col">
                    <div class="h-48 bg-gray-200 flex items-center justify-center overflow-hidden">
                        @if($item->image_path)
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-gray-400 text-sm">Tanpa Gambar</span>
                        @endif
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-2">
                            {{ $item->category->name }}
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 hover:text-blue-700">
                            <a href="{{ route('publik.baca-berita', $item->slug) }}">{{ $item->title }}</a>
                        </h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3 flex-1">
                            {{ Str::limit($item->content, 120) }}
                        </p>
                        <div class="flex items-center text-xs text-gray-400 mt-auto border-t pt-4">
                            <span>Admin Dindik</span>
                            <span class="mx-2">&bull;</span>
                            <span>{{ $item->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                    <p class="text-gray-500">Belum ada publikasi terbaru.</p>
                </div>
            @endforelse
        </div>
    </main>

    <footer class="bg-gray-900 text-gray-400 py-12 border-t-4 border-yellow-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h4 class="text-white text-lg font-bold mb-4">Dinas Pendidikan Kab. Banyumas</h4>
                <p class="text-sm leading-relaxed">Jl. Perintis Kemerdekaan No.75, Purwokerto Selatan, Kabupaten Banyumas, Jawa Tengah.</p>
            </div>
            <div>
                <h4 class="text-white text-lg font-bold mb-4">Tautan Penting</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition">Kementerian Pendidikan</a></li>
                    <li><a href="#" class="hover:text-white transition">Pemerintah Kab. Banyumas</a></li>
                    <li><a href="#" class="hover:text-white transition">Data Pokok Pendidikan (Dapodik)</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white text-lg font-bold mb-4">Kontak Kami</h4>
                <ul class="space-y-2 text-sm">
                    <li>Email: dindik@banyumaskab.go.id</li>
                    <li>Telp: (0281) 636198</li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 mt-12 pt-8 border-t border-gray-800 text-center text-sm">
            <p>&copy; {{ date('Y') }} Dinas Pendidikan Kabupaten Banyumas. Dikembangkan untuk Pengabdian Masyarakat.</p>
        </div>
    </footer>

</body>
</html>