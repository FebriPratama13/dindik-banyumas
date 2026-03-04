<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Berita') }}
            </h2>
            <a href="{{ route('posts.create') }}" class="bg-blue-600 hover:bg-blue-700 text-blue font-bold py-2 px-4 rounded shadow">
                + Tambah Berita
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    
                    <table class="min-w-full border-collapse border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="border border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-600">No</th>
                                <th class="border border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-600">Judul Berita</th>
                                <th class="border border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-600">Kategori</th>
                                <th class="border border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-600">Status</th>
                                <th class="border border-gray-200 px-4 py-3 text-center text-sm font-semibold text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($posts as $index => $post)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="border border-gray-200 px-4 py-3 text-sm text-gray-700">
                                        {{ $posts->firstItem() + $index }}
                                    </td>
                                    <td class="border border-gray-200 px-4 py-3 text-sm text-gray-900 font-medium">
                                        {{ $post->title }}
                                        <div class="text-xs text-gray-500 font-normal mt-1">Ditulis oleh: {{ $post->user->name }} | {{ $post->created_at->format('d M Y') }}</div>
                                    </td>
                                    <td class="border border-gray-200 px-4 py-3 text-sm text-gray-700">
                                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">{{ $post->category->name }}</span>
                                    </td>
                                    <td class="border border-gray-200 px-4 py-3 text-sm">
                                        @if ($post->status == 'published')
                                            <span class="text-green-600 font-semibold">&#10003; Published</span>
                                        @else
                                            <span class="text-gray-500 italic">Draft</span>
                                        @endif
                                    </td>
                                    <td class="border border-gray-200 px-4 py-3 text-sm text-center">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('posts.edit', $post->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-xs">Edit</a>
                                            
                                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus berita ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-red px-3 py-1 rounded text-xs">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="border border-gray-200 px-4 py-8 text-center text-gray-500">
                                        Belum ada berita yang ditambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $posts->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>