@extends('layouts.admin')

@section('title', 'Admin - About')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">📄 Daftar About</h1>
        <a href="{{ route('admin.abouts.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">+ Tambah About</a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Title</th>
                    <th class="px-6 py-3 text-left">Description</th>
                    <th class="px-6 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($abouts as $about)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $about->title }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ Str::limit($about->description, 80) }}</td>
                    <td class="px-6 py-4 flex gap-2">
                        <a href="{{ route('admin.abouts.edit', $about) }}" class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500 text-xs">Edit</a>
                        <form action="{{ route('admin.abouts.destroy', $about) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus?')" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-8 text-center text-gray-400">Belum ada data about</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
