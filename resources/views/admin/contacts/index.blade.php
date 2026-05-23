@extends('layouts.admin')

@section('title', 'Admin - Pesan Masuk')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">📧 Pesan Masuk</h1>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-left">Nama</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Subject</th>
                    <th class="px-6 py-3 text-left">Tanggal</th>
                    <th class="px-6 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($contacts as $contact)
                <tr class="hover:bg-gray-50 {{ !$contact->is_read ? 'font-semibold bg-blue-50' : '' }}">
                    <td class="px-6 py-4">
                        @if(!$contact->is_read)
                            <span class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs">🔴 Baru</span>
                        @else
                            <span class="bg-gray-100 text-gray-500 px-2 py-1 rounded-full text-xs">✅ Dibaca</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">{{ $contact->name }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $contact->email }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $contact->subject ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-400 text-xs">{{ $contact->created_at->format('d M Y H:i') }}</td>
                    <td class="px-6 py-4 flex gap-2">
                        <a href="{{ route('admin.contacts.show', $contact) }}" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-xs">Lihat</a>
                        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus?')" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada pesan masuk</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
