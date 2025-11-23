<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Digunakan untuk Auth::user() dan Auth::id()

class UserController extends Controller
{
    public function destroy(User $user)
    {
        // 1. Otorisasi: Hanya admin yang boleh hapus user lain.
        if (!Auth::user()->isAdmin()) {
            abort(403, "Anda tidak berhak menghapus user.");
        }

        // 2. Pencegahan: Admin tidak boleh menghapus akunnya sendiri.
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Admin tidak boleh menghapus dirinya sendiri.');
        }

        // 3. Jika lolos semua cek, hapus user
        $user->delete();
        
        return back()->with('success', 'User berhasil dihapus');
    }
}