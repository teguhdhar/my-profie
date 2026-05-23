@extends('layouts.app')

@section('title', 'Company Profile')

@section('content')

    {{-- HERO --}}
    @if($hero)
    <section id="hero" style="background: linear-gradient(135deg, #1b3a5c 0%, #0d4a6e 60%, #0d6efd 100%);">
        <div class="max-w-6xl mx-auto px-6 py-28">
            <div class="max-w-2xl">
                <h1 class="text-5xl font-black text-white leading-tight mb-4">
                    {{ $hero->title }}
                </h1>
                @if($hero->subtitle)
                    <p class="text-blue-200 text-lg font-medium mb-4">{{ $hero->subtitle }}</p>
                @endif
                @if($hero->description)
                    <p class="text-blue-100 leading-relaxed mb-8 opacity-80">{{ $hero->description }}</p>
                @endif
                @if($hero->button_text)
                    <a href="{{ $hero->button_link }}"
                        class="inline-block bg-white text-navy font-bold px-8 py-3 rounded-lg hover:bg-blue-50 transition text-sm">
                        {{ $hero->button_text }}
                    </a>
                @endif
            </div>
        </div>
    </section>
    @endif

    {{-- ABOUT --}}
    @if($about)
    <section id="about" class="py-20 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
            <p class="text-primary text-sm font-bold uppercase tracking-widest mb-2">About Us</p>
            <h2 class="text-3xl font-black text-gray-900 mb-3">{{ $about->title }}</h2>
            <p class="text-gray-500 leading-relaxed max-w-2xl mb-10">{{ $about->description }}</p>

            @if($about->vision || $about->mission)
            <div class="grid md:grid-cols-2 gap-4">
                @if($about->vision)
                <div class="bg-white border border-gray-200 rounded-2xl p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center text-base">🎯</div>
                        <h3 class="font-bold text-gray-900">Visi</h3>
                    </div>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $about->vision }}</p>
                </div>
                @endif
                @if($about->mission)
                <div class="bg-white border border-gray-200 rounded-2xl p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center text-base">🚀</div>
                        <h3 class="font-bold text-gray-900">Misi</h3>
                    </div>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $about->mission }}</p>
                </div>
                @endif
            </div>
            @endif
        </div>
    </section>
    @endif

    {{-- SERVICES --}}
    @if($services->count())
    <section id="services" class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <p class="text-primary text-sm font-bold uppercase tracking-widest mb-2">Services</p>
            <h2 class="text-3xl font-black text-gray-900 mb-10">Layanan Kami</h2>
            <div class="grid md:grid-cols-3 gap-4">
                @foreach($services as $service)
                <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 hover:border-primary hover:bg-blue-50 transition group">
                    @if($service->icon)
                        <div class="w-10 h-10 bg-white border border-gray-200 rounded-xl flex items-center justify-center text-xl mb-4 group-hover:border-primary transition">
                            {{ $service->icon }}
                        </div>
                    @endif
                    <h3 class="font-bold text-gray-900 mb-2">{{ $service->title }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $service->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- PORTFOLIO --}}
    @if($portfolios->count())
    <section id="portfolio" class="py-20 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
            <p class="text-primary text-sm font-bold uppercase tracking-widest mb-2">Portfolio</p>
            <h2 class="text-3xl font-black text-gray-900 mb-10">Proyek Kami</h2>
            <div class="grid md:grid-cols-3 gap-4">
                @foreach($portfolios as $portfolio)
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden hover:shadow-md transition">
                    <div class="h-36 bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center">
                        <span class="text-5xl">💻</span>
                    </div>
                    <div class="p-5">
                        @if($portfolio->category)
                            <span class="text-xs text-primary font-bold uppercase tracking-widest">{{ $portfolio->category }}</span>
                        @endif
                        <h3 class="font-bold text-gray-900 mt-1 mb-2">{{ $portfolio->title }}</h3>
                        @if($portfolio->description)
                            <p class="text-gray-500 text-sm leading-relaxed mb-3">{{ Str::limit($portfolio->description, 80) }}</p>
                        @endif
                        <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                            @if($portfolio->client)
                                <span class="text-xs text-gray-400">👤 {{ $portfolio->client }}</span>
                            @endif
                            @if($portfolio->url)
                                <a href="{{ $portfolio->url }}" target="_blank" class="text-primary text-xs font-semibold hover:underline">Lihat →</a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- TEAM --}}
    @if($teams->count())
    <section id="team" class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <p class="text-primary text-sm font-bold uppercase tracking-widest mb-2">Team</p>
            <h2 class="text-3xl font-black text-gray-900 mb-10">Tim Kami</h2>
            <div class="grid md:grid-cols-4 gap-4">
                @foreach($teams as $team)
                <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 text-center hover:border-primary transition">
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-4">
                        👤
                    </div>
                    <h3 class="font-bold text-gray-900 text-sm">{{ $team->name }}</h3>
                    <p class="text-primary text-xs font-semibold mt-1 mb-2">{{ $team->position }}</p>
                    @if($team->bio)
                        <p class="text-gray-400 text-xs leading-relaxed">{{ Str::limit($team->bio, 60) }}</p>
                    @endif
                    @if($team->instagram || $team->linkedin)
                    <div class="flex justify-center gap-3 mt-3 pt-3 border-t border-gray-200">
                        @if($team->instagram)
                            <a href="https://instagram.com/{{ $team->instagram }}" target="_blank"
                                class="text-xs text-gray-400 hover:text-pink-500 font-medium transition">IG</a>
                        @endif
                        @if($team->linkedin)
                            <a href="{{ $team->linkedin }}" target="_blank"
                                class="text-xs text-gray-400 hover:text-primary font-medium transition">in</a>
                        @endif
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- TESTIMONIAL --}}
    @if($testimonials->count())
    <section id="testimonial" class="py-20 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
            <p class="text-primary text-sm font-bold uppercase tracking-widest mb-2">Testimoni</p>
            <h2 class="text-3xl font-black text-gray-900 mb-10">Kata Mereka</h2>
            <div class="grid md:grid-cols-3 gap-4">
                @foreach($testimonials as $testimonial)
                <div class="bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-sm transition">
                    <div class="text-yellow-400 text-sm mb-3">
                        {{ str_repeat('★', $testimonial->rating) }}<span class="text-gray-200">{{ str_repeat('★', 5 - $testimonial->rating) }}</span>
                    </div>
                    <p class="text-gray-600 text-sm leading-relaxed mb-5">"{{ $testimonial->content }}"</p>
                    <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                        <div class="w-9 h-9 bg-blue-100 rounded-full flex items-center justify-center text-sm shrink-0">👤</div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm">{{ $testimonial->name }}</p>
                            @if($testimonial->company)
                                <p class="text-gray-400 text-xs">{{ $testimonial->position }} · {{ $testimonial->company }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- CONTACT --}}
    <section id="contact" class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <p class="text-primary text-sm font-bold uppercase tracking-widest mb-2">Contact</p>
            <h2 class="text-3xl font-black text-gray-900 mb-2">Hubungi Kami</h2>
            <p class="text-gray-500 text-sm mb-10">Ada pertanyaan atau ingin bekerja sama? Kirim pesan ke kami.</p>

            @if(session('success'))
                <div class="bg-blue-50 border border-blue-200 text-primary px-5 py-4 rounded-2xl mb-8 text-sm font-medium">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <div class="max-w-xl bg-gray-50 border border-gray-200 rounded-2xl p-8">
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1 uppercase tracking-wide">Nama *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1 uppercase tracking-wide">Email *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1 uppercase tracking-wide">No. HP</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1 uppercase tracking-wide">Subject</label>
                            <input type="text" name="subject" value="{{ old('subject') }}"
                                class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1 uppercase tracking-wide">Pesan *</label>
                        <textarea name="message" rows="4" required
                            class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent resize-none">{{ old('message') }}</textarea>
                        @error('message') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <button type="submit"
                        class="bg-primary text-white px-6 py-2.5 rounded-xl hover:bg-primary-dark transition font-bold text-sm">
                        Kirim Pesan →
                    </button>
                </form>
            </div>
        </div>
    </section>

@endsection
