<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use Illuminate\Support\Facades\Auth; // Digunakan untuk pengecekan Auth::user()
use Illuminate\Support\Facades\Storage; // Digunakan untuk operasi file (delete)

class UploadController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            // Hanya menerima format tertentu dan maks 2MB (2048 KB)
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048', 
        ]);

        // 2. Simpan file
        // Menyimpan file ke direktori 'uploads' di dalam 'storage/app/public'
        $path = $request->file('file')->store('uploads', 'public'); 

        // 3. Simpan data ke database
        Upload::create([
            'filename' => $request->file('file')->getClientOriginalName(), // Nama asli file
            'filepath' => $path, // Lokasi penyimpanan di storage
            'user_id' => Auth::id(), // Hubungkan ke user yang sedang login
        ]);

        return back()->with('success', 'File berhasil diupload');
    }

    public function destroy(Upload $upload)
    {
        // 1. Otorisasi: Hanya pemilik file ATAU admin yang boleh hapus
        if ($upload->user_id != Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, "Anda tidak berhak menghapus file ini."); // Tampilkan error 403
        }

        // 2. Hapus file dari storage
        // Menggunakan Storage Facade untuk menghapus file dari disk 'public'
        Storage::disk('public')->delete($upload->filepath);

        // 3. Hapus record dari database
        $upload->delete();

        return back()->with('success', 'File berhasil dihapus');
    }
}