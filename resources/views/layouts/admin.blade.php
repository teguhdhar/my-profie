<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    {{-- SIDEBAR --}}
    <div class="flex min-h-screen">
        <aside class="w-64 bg-gray-800 text-white flex flex-col">
            <div class="px-6 py-5 text-xl font-bold border-b border-gray-700">
                🛠️ Admin Panel
            </div>
            <nav class="flex flex-col gap-1 p-4 text-sm">
                <a href="{{ route('admin.heroes.index') }}" class="px-4 py-2 rounded hover:bg-gray-700">🖼️ Hero</a>
                <a href="{{ route('admin.abouts.index') }}" class="px-4 py-2 rounded hover:bg-gray-700">📄 About</a>
                <a href="{{ route('admin.services.index') }}" class="px-4 py-2 rounded hover:bg-gray-700">⚙️ Services</a>
                <a href="{{ route('admin.portfolios.index') }}" class="px-4 py-2 rounded hover:bg-gray-700">💼 Portfolio</a>
                <a href="{{ route('admin.teams.index') }}" class="px-4 py-2 rounded hover:bg-gray-700">👥 Team</a>
                <a href="{{ route('admin.testimonials.index') }}" class="px-4 py-2 rounded hover:bg-gray-700">⭐ Testimonial</a>
                <a href="{{ route('admin.contacts.index') }}" class="px-4 py-2 rounded hover:bg-gray-700">📧 Pesan Masuk</a>
                <hr class="border-gray-700 my-2">
                <a href="{{ route('home') }}" class="px-4 py-2 rounded hover:bg-gray-700">🌐 Lihat Website</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 rounded hover:bg-red-700 text-red-300 hover:text-white">
                    🚪 Logout
                </button>
            </form>
            </nav>
        </aside>

        {{-- MAIN CONTENT --}}
        <div class="flex-1 p-8">
            @if(session('success'))
                <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

</body>
</html>
