@extends('layouts.admin')

@section('title', 'Detail Pesan')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">📧 Detail Pesan</h1>
        <a href="{{ route('admin.contacts.index') }}" class="text-gray-500 hover:text-gray-700">← Kembali</a>
    </div>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <div class="divide-y divide-gray-100">
            <div class="py-3 flex gap-4">
                <span class="text-gray-400 w-24 shrink-0">Nama</span>
                <span class="font-medium">{{ $contact->name }}</span>
            </div>
            <div class="py-3 flex gap-4">
                <span class="text-gray-400 w-24 shrink-0">Email</span>
                <span>{{ $contact->email }}</span>
            </div>
            <div class="py-3 flex gap-4">
                <span class="text-gray-400 w-24 shrink-0">No. HP</span>
                <span>{{ $contact->phone ?? '-' }}</span>
            </div>
            <div class="py-3 flex gap-4">
                <span class="text-gray-400 w-24 shrink-0">Subject</span>
                <span>{{ $contact->subject ?? '-' }}</span>
            </div>
            <div class="py-3 flex gap-4">
                <span class="text-gray-400 w-24 shrink-0">Pesan</span>
                <span class="text-gray-700 leading-relaxed">{{ $contact->message }}</span>
            </div>
            <div class="py-3 flex gap-4">
                <span class="text-gray-400 w-24 shrink-0">Tanggal</span>
                <span>{{ $contact->created_at->format('d M Y H:i') }}</span>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm">
                📧 Balas via Email
            </a>
            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Yakin hapus pesan ini?')"
                    class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 text-sm">
                    🗑️ Hapus Pesan
                </button>
            </form>
        </div>
    </div>
@endsection
