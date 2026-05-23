<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Company Profile')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0d6efd',
                        'primary-dark': '#0a58ca',
                        navy: '#1b3a5c',
                        'navy-dark': '#122840',
                    }
                }
            }
        }
    </script>
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Segoe UI', sans-serif; }
    </style>
</head>
<body class="bg-white text-gray-800 antialiased">

    {{-- NAVBAR --}}
    <nav class="fixed w-full top-0 z-50 bg-white border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-6 py-3 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-1">
                <span class="text-2xl font-black text-navy tracking-tight">company</span>
                <span class="text-2xl font-black text-primary tracking-tight">profile</span>
            </a>
            <ul class="hidden md:flex items-center gap-8 text-sm text-gray-600 font-medium">
                <li><a href="#about" class="hover:text-primary transition">About</a></li>
                <li><a href="#services" class="hover:text-primary transition">Services</a></li>
                <li><a href="#portfolio" class="hover:text-primary transition">Portfolio</a></li>
                <li><a href="#team" class="hover:text-primary transition">Team</a></li>
                <li><a href="#testimonial" class="hover:text-primary transition">Testimoni</a></li>
                <li>
                    <a href="#contact" class="bg-primary text-white px-5 py-2 rounded-lg hover:bg-primary-dark transition text-sm font-semibold">
                        Hubungi Kami
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <main class="pt-16">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="border-t border-gray-200 py-8 bg-white">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-1">
                <span class="text-lg font-black text-navy">company</span>
                <span class="text-lg font-black text-primary">profile</span>
            </div>
            <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} Company Profile. All rights reserved.</p>
            <div class="flex gap-4 text-sm text-gray-400">
                <a href="#" class="hover:text-primary">Terms</a>
                <span>•</span>
                <a href="#" class="hover:text-primary">Privacy</a>
            </div>
        </div>
    </footer>

</body>
</html>
