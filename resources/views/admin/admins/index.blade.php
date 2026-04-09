@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Manajemen Admin</h1>
            <p class="text-gray-600 mt-1">Kelola daftar admin ChillSpace</p>
        </div>
        <a href="{{ route('admin.admins.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg shadow-md transition">+ Tambah Admin</a>
    </div>

    <!-- Messages -->
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-800 rounded-lg">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-800 rounded-lg">{{ session('error') }}</div>
    @endif

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr class="text-left text-sm font-semibold text-gray-700">
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Telepon</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($admins as $admin)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-gray-900">{{ $admin->id }}</td>
                            <td class="px-6 py-4 text-gray-900">{{ $admin->name }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $admin->email }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $admin->phone_number ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.admins.edit', $admin) }}" class="text-blue-600 hover:text-blue-800 font-medium mr-3">Edit</a>
                                <form action="{{ route('admin.admins.destroy', $admin) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus admin ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-6 py-8 text-center text-gray-600" colspan="5">Belum ada admin terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if(isset($admins) && method_exists($admins, 'links'))
        <div class="mt-4">
            {{ $admins->links() }}
        </div>
    @endif
</div>
@endsection
