<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Pesan Sukses/Error --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            {{-- BLOK 1: Form Upload Berkas --}}
            <div class="bg-white p-6 rounded-lg shadow-md mt-6">
                <h3 class="text-lg font-semibold mb-4">Upload Berkas</h3>
                
                {{-- WAJIB menggunakan enctype="multipart/form-data" --}}
                <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label for="file" class="block font-medium text-sm text-gray-700">Pilih Berkas</label>
                        <input type="file" name="file" id="file" class="mt-2 border-gray-300 rounded-md shadow-sm w-full">
                    </div>
                    <div>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Upload
                        </button>
                    </div>
                </form>
            </div>

            {{-- BLOK 2: Daftar File --}}
            <div class="bg-white p-6 rounded-lg shadow-md mt-8">
                <h3 class="text-lg font-semibold mb-4">Daftar File</h3>
                <div class="table-responsive">
                    <table class="min-w-full table-auto border-collapse border border-gray-200">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="px-4 py-2 text-left border border-gray-200">Nama File</th>
                                <th class="px-4 py-2 text-left border border-gray-200">Pemilik</th>
                                <th class="px-4 py-2 text-left border border-gray-200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse (Auth::user()->uploads()->with('user')->get() as $file)
                                <tr class="border-b border-gray-200">
                                    <td class="px-4 py-2 border border-gray-200">
                                        {{ $file->filename }}
                                        <div class="text-sm text-gray-500">
                                            {{-- Link untuk melihat/download file --}}
                                            <a href="{{ Storage::url($file->filepath) }}" target="_blank" class="text-blue-500 hover:underline">Lihat</a>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2 border border-gray-200">
                                        {{ $file->user->name }}
                                    </td>
                                    <td class="px-4 py-2 border border-gray-200">
                                        {{-- Otorisasi Hapus File: Hanya pemilik atau admin yang boleh hapus --}}
                                        @if ($file->user_id == Auth::id() || Auth::user()->isAdmin())
                                            <form action="{{ route('upload.destroy', $file->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus file ini?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-500 text-sm">Tidak ada akses</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-2 text-center text-gray-500 border border-gray-200">Belum ada file yang diunggah.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- BLOK 3: Daftar User (Hanya Tampil untuk Admin) --}}
            @if (Auth::user()->isAdmin())
                <div class="bg-white p-6 rounded-lg shadow-md mt-8">
                    <h3 class="text-lg font-semibold mb-4">Daftar User</h3>
                    <div class="table-responsive">
                        <table class="min-w-full table-auto border-collapse border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 text-left border border-gray-200">Name</th>
                                    <th class="px-4 py-2 text-left border border-gray-200">Email</th>
                                    <th class="px-4 py-2 text-left border border-gray-200">Role</th>
                                    <th class="px-4 py-2 text-left border border-gray-200">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (App\Models\User::all() as $user)
                                    <tr class="border-b border-gray-200">
                                        <td class="px-4 py-2 border border-gray-200">{{ $user->name }}</td>
                                        <td class="px-4 py-2 border border-gray-200">{{ $user->email }}</td>
                                        <td class="px-4 py-2 border border-gray-200">{{ $user->role }}</td>
                                        <td class="px-4 py-2 border border-gray-200">
                                            {{-- Pencegahan Hapus Diri Sendiri --}}
                                            @if ($user->id != Auth::id()) 
                                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                                                        Hapus User
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-500 text-sm">Anda</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>