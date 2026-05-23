@extends('layouts.admin')

@section('title', 'Admin - Testimonial')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">⭐ Daftar Testimonial</h1>
        <a href="{{ route('admin.testimonials.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">+ Tambah Testimonial</a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Nama</th>
                    <th class="px-6 py-3 text-left">Company</th>
                    <th class="px-6 py-3 text-left">Rating</th>
                    <th class="px-6 py-3 text-left">Content</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($testimonials as $testimonial)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $testimonial->name }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $testimonial->company ?? '-' }}</td>
                    <td class="px-6 py-4 text-yellow-400">{{ str_repeat('⭐', $testimonial->rating) }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ Str::limit($testimonial->content, 60) }}</td>
                    <td class="px-6 py-4">
                        @if($testimonial->is_active)
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Aktif</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 flex gap-2">
                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500 text-xs">Edit</a>
                        <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus?')" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada data testimonial</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
