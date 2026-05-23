@extends('layouts.admin')

@section('title', 'Admin - Portfolio')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">💼 Daftar Portfolio</h1>
        <a href="{{ route('admin.portfolios.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">+ Tambah Portfolio</a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Order</th>
                    <th class="px-6 py-3 text-left">Title</th>
                    <th class="px-6 py-3 text-left">Category</th>
                    <th class="px-6 py-3 text-left">Client</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($portfolios as $portfolio)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-gray-500">{{ $portfolio->order }}</td>
                    <td class="px-6 py-4 font-medium">{{ $portfolio->title }}</td>
                    <td class="px-6 py-4">
                        @if($portfolio->category)
                            <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded-full text-xs">{{ $portfolio->category }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $portfolio->client ?? '-' }}</td>
                    <td class="px-6 py-4">
                        @if($portfolio->is_active)
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Aktif</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 flex gap-2">
                        <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500 text-xs">Edit</a>
                        <form action="{{ route('admin.portfolios.destroy', $portfolio) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus?')" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada data portfolio</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
