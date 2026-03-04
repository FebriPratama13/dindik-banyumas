<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} - Dindik Banyumas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <nav class="bg-blue-800 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ url('/') }}" class="flex items-center gap-3 hover:opacity-90 transition">
                    <div class="w-10 h-10 bg-yellow-400 rounded-full flex items-center justify-center text-blue-900 font-bold">BMS</div>
                    <span class="font-bold text-xl tracking-wide">Dindik Banyumas</span>
                </a>
                <div class="hidden md:flex space-x-6 text-sm font-medium">
                    <a href="{{ url('/') }}" class="hover:text-yellow-300 transition">Beranda</a>
                    <a href="{{ route('publik.berita') }}" class="text-yellow-300 transition">Berita</a>
                    <a href="{{ route('publik.dokumen') }}" class="hover:text-yellow-300 transition">Dokumen</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-4xl mx-auto w-full py-12 px-4 sm:px-6 lg:px-8 bg-white shadow-sm mt-6 rounded-xl">
        <div class="text-sm text-gray-500 mb-6 flex items-center gap-2">
            <a href="{{ url('/') }}" class="hover:text-blue-600">Beranda</a> 
            <span>&rsaquo;</span> 
            <a href="{{ route('publik.berita') }}" class="hover:text-blue-600">Berita</a> 
            <span>&rsaquo;</span> 
            <span class="text-gray-800 font-medium">{{ $post->category->name }}</span>
        </div>

        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 leading-tight">{{ $post->title }}</h1>
        
        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-8 pb-6 border-b border-gray-100">
            <div class="flex items-center gap-1 bg-gray-100 px-3 py-1 rounded-full">
                <span class="font-semibold text-gray-700">Oleh:</span> {{ $post->user->name }}
            </div>
            <div class="flex items-center gap-1 bg-gray-100 px-3 py-1 rounded-full">
                <span class="font-semibold text-gray-700">Rilis:</span> {{ $post->created_at->format('d M Y') }}
            </div>
            <div class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-semibold">
                {{ $post->category->name }}
            </div>
        </div>

        @if($post->image_path)
            <div class="mb-10 rounded-xl overflow-hidden shadow-sm border border-gray-100">
                <img src="{{ asset('storage/' . $post->image_path) }}" alt="{{ $post->title }}" class="w-full h-auto object-cover max-h-[500px]">
            </div>
        @endif

        <article class="text-gray-700 leading-relaxed text-lg space-y-4">
            {!! nl2br(e($post->content)) !!}
        </article>

        <div class="mt-16 pt-8 border-t border-gray-100">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-semibold transition bg-blue-50 px-4 py-2 rounded-lg hover:bg-blue-100">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </main>

    <footer class="bg-gray-900 text-gray-400 py-8 border-t-4 border-yellow-400 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm">
            <p>&copy; {{ date('Y') }} Dinas Pendidikan Kabupaten Banyumas. Dikembangkan untuk Pengabdian Masyarakat.</p>
        </div>
    </footer>

</body>
</html>