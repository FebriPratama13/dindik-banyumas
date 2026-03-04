<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kumpulan Berita - Dindik Banyumas</title>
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
                    <a href="{{ route('publik.berita') }}" class="text-yellow-300 transition border-b-2 border-yellow-300 pb-1">Berita</a>
                    <a href="{{ route('publik.dokumen') }}" class="hover:text-yellow-300 transition">Dokumen</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900">Arsip Berita & Pengumuman</h1>
            <p class="mt-2 text-gray-600">Kumpulan informasi, berita terkini, dan pengumuman resmi dari Dinas Pendidikan Kabupaten Banyumas.</p>
        </div>
    </div>

    <main class="flex-grow max-w-7xl mx-auto w-full py-12 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($berita as $item)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition flex flex-col">
                    
                    <div class="h-48 bg-gray-200 flex items-center justify-center overflow-hidden">
                        @if($item->image_path)
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover transition duration-300 hover:scale-105">
                        @else
                            <div class="text-gray-400 flex flex-col items-center">
                                <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span class="text-xs">Tanpa Gambar</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-6 flex-1 flex flex-col">
                        <div class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-2">
                            {{ $item->category->name }}
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 hover:text-blue-700 transition">
                            <a href="{{ route('publik.baca-berita', $item->slug) }}">
                                {{ $item->title }}
                            </a>
                        </h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3 flex-1">
                            {{ Str::limit($item->content, 120) }}
                        </p>
                        
                        <div class="flex items-center text-xs text-gray-500 mt-auto border-t border-gray-100 pt-4">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <span>{{ $item->user->name }}</span>
                            <span class="mx-2">&bull;</span>
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span>{{ $item->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-xl shadow-sm border border-gray-100">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    <p class="text-gray-500 text-lg">Belum ada berita yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $berita->links() }}
        </div>
    </main>

    <footer class="bg-gray-900 text-gray-400 py-8 border-t-4 border-yellow-400">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm">
            <p>&copy; {{ date('Y') }} Dinas Pendidikan Kabupaten Banyumas. Dikembangkan untuk Pengabdian Masyarakat.</p>
        </div>
    </footer>

</body>
</html>