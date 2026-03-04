<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Dinas - Dindik Banyumas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-800 font-['Inter']">

    <nav class="bg-blue-800 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo_dindik.jpg') }}" alt="Logo" class="w-10 h-10 object-contain">
                    <span class="font-bold text-xl tracking-wide">Dindik Banyumas</span>
                </div>
                <div class="hidden md:flex space-x-6 text-sm font-medium">
                    <a href="/" class="hover:text-yellow-300 transition">Beranda</a>
                    <a href="/profil" class="text-yellow-300 font-bold">Profil Dinas</a>
                    <a href="/berita" class="hover:text-yellow-300 transition">Berita</a>
                    <a href="/dokumen" class="hover:text-yellow-300 transition">Dokumen</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-blue-900 py-16 text-white text-center">
        <h1 class="text-4xl font-bold">Profil Dinas Pendidikan</h1>
        <p class="mt-4 text-blue-100 max-w-2xl mx-auto px-4">Mengenal lebih dekat visi, misi, dan sejarah perjuangan pendidikan di Kabupaten Banyumas.</p>
    </header>

    <main class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8 bg-white shadow-sm -mt-10 rounded-xl relative z-10">
        
        <section class="mb-12">
            <h2 class="text-2xl font-bold text-blue-900 mb-4 border-l-4 border-yellow-400 pl-3">Sejarah Singkat</h2>
            <p class="leading-relaxed text-gray-700">
                Dinas Pendidikan Kabupaten Banyumas telah berdiri sejak lama sebagai pilar utama pembangunan sumber daya manusia di wilayah Banyumas. Berlokasi di Purwokerto Selatan, dinas ini terus bertransformasi mengikuti perkembangan teknologi dan kebutuhan zaman untuk memberikan pelayanan pendidikan terbaik.
            </p>
        </section>

        <section class="mb-12 grid md:grid-cols-2 gap-8">
            <div class="bg-blue-50 p-6 rounded-xl border border-blue-100">
                <h2 class="text-xl font-bold text-blue-900 mb-4">Visi</h2>
                <p class="italic text-gray-700">"Terwujudnya pendidikan yang merata, berkualitas, relevan, dan berkarakter menuju masyarakat Banyumas yang sejahtera."</p>
            </div>
            <div class="bg-yellow-50 p-6 rounded-xl border border-yellow-100">
                <h2 class="text-xl font-bold text-blue-900 mb-4">Misi</h2>
                <ul class="list-disc list-inside space-y-2 text-gray-700 text-sm">
                    <li>Meningkatkan aksesibilitas layanan pendidikan dasar dan menengah.</li>
                    <li>Meningkatkan mutu tenaga pendidik dan kependidikan.</li>
                    <li>Mengembangkan pendidikan karakter berbasis budaya lokal.</li>
                    <li>Mewujudkan tata kelola dinas yang transparan dan akuntabel.</li>
                </ul>
            </div>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-blue-900 mb-6 border-l-4 border-yellow-400 pl-3">Struktur Organisasi</h2>
            <div class="aspect-video bg-gray-100 rounded-xl flex items-center justify-center border-2 border-dashed border-gray-300">
                 <img src="{{ asset('images/gedung_dindik.jpg') }}" 
                            alt="Gedung Dinas Pendidikan Kabupaten Banyumas" 
                            class="w-full h-full object-cover transform hover:scale-105 transition duration-500">
            </div>
        </section>

        <div class="mt-12 text-center">
            <a href="/" class="bg-blue-800 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition inline-flex items-center gap-2">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </main>

    <footer class="bg-gray-900 text-gray-400 py-8 mt-16 text-center text-sm border-t-4 border-yellow-400">
        <p>&copy; {{ date('Y') }} Dinas Pendidikan Kabupaten Banyumas.</p>
    </footer>

</body>
</html> 