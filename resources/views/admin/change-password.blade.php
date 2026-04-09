@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <h1 class="text-3xl font-bold text-gray-900 mb-1">Ubah Password</h1>
    <p class="text-gray-600 mb-6">Perbarui password akun admin Anda</p>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-800 rounded-lg">{{ session('success') }}</div>
    @endif

    <!-- Validation Errors -->
    @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-800 rounded-lg">
            <p class="font-semibold mb-2">Terjadi kesalahan:</p>
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('admin.change-password.update') }}" class="bg-white rounded-lg shadow-md p-6">
        @csrf
        
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Password Saat Ini</label>
            <input type="password" name="current_password" placeholder="Masukkan password saat ini" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required />
        </div>

        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Password Baru</label>
            <input type="password" name="password" placeholder="Minimal 8 karakter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required />
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi password baru" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required />
        </div>

        <!-- Buttons -->
        <div class="flex justify-end gap-3">
            <a href="{{ route('filament.admin.pages.dashboard') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">Simpan Password</button>
        </div>
    </form>
</div>
@endsection
