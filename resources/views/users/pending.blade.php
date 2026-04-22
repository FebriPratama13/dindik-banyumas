<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Persetujuan Akun Guru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <div class="p-6 text-gray-900">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-6 py-4 font-bold uppercase text-sm text-gray-500 border-b">Nama Guru</th>
                                <th class="px-6 py-4 font-bold uppercase text-sm text-gray-500 border-b">Email</th>
                                <th class="px-6 py-4 font-bold uppercase text-sm text-gray-500 border-b">Waktu Daftar</th>
                                <th class="px-6 py-4 font-bold uppercase text-sm text-gray-500 border-b text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 border-b text-gray-700 font-medium">{{ $user->name }}</td>
                                    <td class="px-6 py-4 border-b text-gray-500">{{ $user->email }}</td>
                                    <td class="px-6 py-4 border-b text-gray-400 text-sm">{{ $user->created_at->diffForHumans() }}</td>
                                    <td class="px-6 py-4 border-b text-center">
                                        <div class="flex justify-center items-center gap-2">
                                            <form action="{{ route('users.approve', $user->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-black px-3 py-1.5 rounded-lg text-sm font-bold transition">Setujui</button>
                                            </form>

                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Tolak dan hapus akun ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-sm font-bold transition">Tolak</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-gray-500 italic">Tidak ada antrean pendaftaran akun baru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>