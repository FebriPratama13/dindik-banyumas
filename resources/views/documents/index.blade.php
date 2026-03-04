<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Dokumen Publik') }}
            </h2>
            <a href="{{ route('documents.create') }}" class="bg-blue-600 hover:bg-blue-700 text-black font-bold py-2 px-4 rounded shadow transition">
                + Tambah Dokumen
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
                                <th class="border border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-600 w-12">No</th>
                                <th class="border border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-600">Nama Dokumen</th>
                                <th class="border border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-600">Kategori</th>
                                <th class="border border-gray-200 px-4 py-3 text-center text-sm font-semibold text-gray-600">File</th>
                                <th class="border border-gray-200 px-4 py-3 text-center text-sm font-semibold text-gray-600 w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($documents as $index => $document)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="border border-gray-200 px-4 py-3 text-sm text-gray-700">
                                        {{ $documents->firstItem() + $index }}
                                    </td>
                                    <td class="border border-gray-200 px-4 py-3 text-sm text-gray-900">
                                        <div class="font-bold">{{ $document->title }}</div>
                                        <div class="text-xs text-gray-500 mt-1 line-clamp-1">{{ $document->description ?? 'Tidak ada deskripsi' }}</div>
                                        <div class="text-xs text-gray-400 mt-1">Diunggah oleh: {{ $document->user->name }} | {{ $document->created_at->format('d M Y') }}</div>
                                    </td>
                                    <td class="border border-gray-200 px-4 py-3 text-sm text-gray-700">
                                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">{{ $document->category->name }}</span>
                                    </td>
                                    <td class="border border-gray-200 px-4 py-3 text-sm text-center">
                                        <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline inline-flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            Lihat PDF
                                        </a>
                                    </td>
                                    <td class="border border-gray-200 px-4 py-3 text-sm text-center">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('documents.edit', $document->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-xs transition">Edit</a>
                                            
                                            <form action="{{ route('documents.destroy', $document->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus dokumen ini? File yang ada di server juga akan terhapus secara permanen.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-red px-3 py-1 rounded text-xs transition">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="border border-gray-200 px-4 py-8 text-center text-gray-500">
                                        Belum ada dokumen yang diunggah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $documents->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>