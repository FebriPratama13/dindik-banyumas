<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Menampilkan daftar guru yang belum disetujui
    public function pending()
    {
        // Hanya ambil user guru yang is_approved = false
        $users = User::where('role', 'guru')->where('is_approved', false)->latest()->get();
        return view('users.pending', compact('users'));
    }

    // Menyetujui akun guru
    public function approve(User $user)
    {
        $user->update(['is_approved' => true]);
        return back()->with('success', 'Akun guru ' . $user->name . ' berhasil disetujui dan sekarang bisa login!');
    }

    // Menolak (menghapus) akun guru
    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'Akun pendaftar berhasil ditolak/dihapus.');
    }
}