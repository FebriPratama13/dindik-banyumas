<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard Utama') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-blue-800 rounded-3xl p-8 mb-8 shadow-xl relative overflow-hidden text-white">
                <div class="relative z-10">
                    <h3 class="text-3xl font-bold">Selamat Datang, {{ Auth::user()->name }}! 👋</h3>
                    <p class="mt-2 text-blue-100 opacity-90">Kelola konten informasi pendidikan Kabupaten Banyumas dengan mudah dan efisien hari ini.</p>
                </div>
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L1 21h22L12 2z"/></svg>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Berita</p>
                            <h4 class="text-3xl font-bold text-gray-900 mt-1">{{ $count['posts'] }}</h4>
                        </div>
                        <div class="p-3 bg-blue-100 text-blue-600 rounded-xl">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2zM14 4v5h5"></path></svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm text-blue-600 font-semibold">
                        <a href="{{ route('posts.index') }}" class="hover:underline">Kelola Berita &rarr;</a>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Dokumen Publik</p>
                            <h4 class="text-3xl font-bold text-gray-900 mt-1">{{ $count['documents'] }}</h4>
                        </div>
                        <div class="p-3 bg-yellow-100 text-yellow-600 rounded-xl">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm text-yellow-600 font-semibold">
                        <a href="{{ route('documents.index') }}" class="hover:underline">Kelola Dokumen &rarr;</a>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Kategori Konten</p>
                            <h4 class="text-3xl font-bold text-gray-900 mt-1">{{ $count['categories'] }}</h4>
                        </div>
                        <div class="p-3 bg-purple-100 text-purple-600 rounded-xl">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm text-purple-600 font-semibold">
                        <a href="{{ route('categories.index') }}" class="hover:underline">Lihat Kategori &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h4 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Akses Cepat
                    </h4>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('posts.create') }}" class="flex flex-col items-center p-4 bg-gray-50 rounded-2xl hover:bg-blue-50 hover:text-blue-700 transition border border-transparent hover:border-blue-200">
                            <svg class="w-6 h-6 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            <span class="text-sm font-semibold">Buat Berita</span>
                        </a>
                        <a href="{{ route('documents.create') }}" class="flex flex-col items-center p-4 bg-gray-50 rounded-2xl hover:bg-yellow-50 hover:text-yellow-700 transition border border-transparent hover:border-yellow-200">
                            <svg class="w-6 h-6 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            <span class="text-sm font-semibold">Upload Dokumen</span>
                        </a>
                    </div>
                </div>

                <div class="bg-yellow-50 p-8 rounded-3xl border border-yellow-100 shadow-sm flex items-start gap-4">
                    <div class="text-yellow-600">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-yellow-800 text-lg">Tips Pengelolaan</h4>
                        <p class="text-yellow-700 mt-2 text-sm leading-relaxed">
                            Pastikan setiap berita menyertakan gambar yang relevan dan kategori yang tepat agar Sobat Edu (Masyarakat) lebih mudah mendapatkan informasi di halaman depan.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>