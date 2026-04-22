<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Berita & Materi') }}
            </h2>
            <a href="{{ route('posts.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-blue-700 transition">
                + Tulis Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-max">
                        <thead>
                            <tr class="bg-gray-50 border-b">
                                <th class="px-4 py-4 font-bold uppercase text-sm text-gray-500">Judul Artikel</th>
                                <th class="px-4 py-4 font-bold uppercase text-sm text-gray-500">Kategori</th>
                                <th class="px-4 py-4 font-bold uppercase text-sm text-gray-500">Penulis</th>
                                <th class="px-4 py-4 font-bold uppercase text-sm text-gray-500">Status</th>
                                <th class="px-4 py-4 font-bold uppercase text-sm text-gray-500 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($posts as $post)
                                <tr class="hover:bg-gray-50 transition border-b">
                                    <td class="px-4 py-4 text-gray-800 font-medium max-w-xs truncate" title="{{ $post->title }}">
                                        {{ $post->title }}
                                    </td>
                                    
                                    <td class="px-4 py-4 text-gray-600 text-sm">
                                        {{ $post->category->name }}
                                    </td>
                                    
                                    <td class="px-4 py-4 text-gray-600 text-sm">
                                        {{ $post->user->name }}
                                        @if($post->user->role === 'admin')
                                            <span class="ml-1 text-xs text-blue-600 bg-blue-100 px-2 py-0.5 rounded-full">Admin</span>
                                        @endif
                                    </td>
                                    
                                    <td class="px-4 py-4">
                                        @if($post->status === 'published')
                                            <span class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-1 rounded-full">Dipublikasi</span>
                                        @elseif($post->status === 'pending')
                                            <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2.5 py-1 rounded-full animate-pulse">Menunggu</span>
                                        @else
                                            <span class="bg-gray-100 text-gray-800 text-xs font-bold px-2.5 py-1 rounded-full">Draft</span>
                                        @endif
                                    </td>
                                    
                                    <td class="px-4 py-4 text-center">
                                        <div class="flex justify-center items-center gap-2">
                                            
                                            @if(Auth::user()->role === 'admin' && $post->status === 'pending')
                                                <form action="{{ route('posts.approve', $post->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-black p-1.5 rounded-lg text-sm transition" title="Setujui Postingan">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    </button>
                                                </form>
                                            @endif

                                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:bg-red-100 p-1.5 rounded-lg transition" title="Hapus">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-10 text-center text-gray-500 italic">Belum ada data berita atau materi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>