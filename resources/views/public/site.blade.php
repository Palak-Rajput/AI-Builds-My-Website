<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- SEO Meta Tags -->
    <title>{{ $website->title }}</title>
    <meta name="description" content="{{ $website->meta_description }}">

    <!-- OpenGraph -->
    <meta property="og:title" content="{{ $website->title }}">
    <meta property="og:description" content="{{ $website->meta_description }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('public.site', $website->slug) }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=typography,forms,aspect-ratio"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- JSON-LD Local Business Schema -->
    <script type="application/ld+json">
        {!! json_encode($schemaJson, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>

    @php
        $primary = $website->theme_config['primary_color'] ?? '#2563eb';
        $secondary = $website->theme_config['secondary_color'] ?? '#0ea5e9';
        $font = $website->theme_config['font_family'] ?? 'Inter, sans-serif';
    @endphp

    <style>
        :root {
            --primary: {{ $primary }};
            --secondary: {{ $secondary }};
        }
        body {
            font-family: {!! $font !!};
        }
        .bg-primary { background-color: var(--primary); }
        .text-primary { color: var(--primary); }
        .border-primary { border-color: var(--primary); }
        .hover\:bg-primary:hover { background-color: var(--primary); }
        .bg-secondary { background-color: var(--secondary); }
        .text-secondary { color: var(--secondary); }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased selection:bg-blue-500 selection:text-white" x-data="{ mobileMenuOpen: false }">

    @if($isPreview)
        <div class="bg-indigo-600 text-white text-xs py-1.5 px-4 text-center font-medium sticky top-0 z-50 flex items-center justify-center gap-2">
            <i data-lucide="eye" class="w-3.5 h-3.5"></i>
            <span>Live Builder Preview Mode — Changes update in real-time</span>
        </div>
    @endif

    <!-- Top Info Bar (if phone or address available) -->
    @if($business->phone || $business->address)
        <div class="bg-slate-900 text-slate-300 text-xs py-2 px-4 border-b border-slate-800">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-4">
                    @if($business->phone)
                        <a href="tel:{{ $business->phone }}" class="flex items-center gap-1.5 hover:text-white transition-colors">
                            <i data-lucide="phone" class="w-3 h-3 text-primary"></i>
                            <span>{{ $business->phone }}</span>
                        </a>
                    @endif
                    @if($business->address)
                        <div class="flex items-center gap-1.5 hidden sm:flex">
                            <i data-lucide="map-pin" class="w-3 h-3 text-secondary"></i>
                            <span>{{ $business->address }}</span>
                        </div>
                    @endif
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <span class="inline-flex items-center gap-1 text-emerald-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Open Today
                    </span>
                    @if($business->social_links)
                        <div class="flex items-center gap-2 ml-2">
                            @if(!empty($business->social_links['facebook']))
                                <a href="{{ $business->social_links['facebook'] }}" target="_blank" class="hover:text-white"><i data-lucide="facebook" class="w-3.5 h-3.5"></i></a>
                            @endif
                            @if(!empty($business->social_links['instagram']))
                                <a href="{{ $business->social_links['instagram'] }}" target="_blank" class="hover:text-white"><i data-lucide="instagram" class="w-3.5 h-3.5"></i></a>
                            @endif
                            @if(!empty($business->social_links['linkedin']))
                                <a href="{{ $business->social_links['linkedin'] }}" target="_blank" class="hover:text-white"><i data-lucide="linkedin" class="w-3.5 h-3.5"></i></a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Main Navigation Header -->
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-100 sticky {{ $isPreview ? 'top-8' : 'top-0' }} z-40 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand -->
            <a href="#hero" class="flex items-center gap-3 font-bold text-xl sm:text-2xl tracking-tight text-slate-900 group">
                <div class="w-10 h-10 rounded-xl bg-primary text-white flex items-center justify-center font-extrabold shadow-md shadow-blue-500/10 group-hover:scale-105 transition-transform">
                    {{ strtoupper(substr($business->name, 0, 1)) }}
                </div>
                <span>{{ $business->name }}</span>
            </a>

            <!-- Desktop Nav Links -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                <a href="#about" class="hover:text-primary transition-colors">About</a>
                <a href="#services" class="hover:text-primary transition-colors">Services</a>
                <a href="#why-us" class="hover:text-primary transition-colors">Why Choose Us</a>
                <a href="#gallery" class="hover:text-primary transition-colors">Gallery</a>
                <a href="#hours" class="hover:text-primary transition-colors">Hours</a>
                <a href="#contact" class="hover:text-primary transition-colors">Contact</a>
            </nav>

            <!-- CTA Button -->
            <div class="hidden sm:flex items-center gap-3">
                <a href="#contact" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-sm text-white bg-primary hover:opacity-95 shadow-md shadow-blue-500/20 hover:-translate-y-0.5 transition-all">
                    <span>Get in Touch</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <!-- Mobile Hamburger -->
            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 text-slate-600 hover:text-slate-900">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileMenuOpen" x-cloak class="md:hidden border-b border-slate-200 bg-white px-4 py-4 space-y-3 text-sm font-medium">
            <a href="#about" @click="mobileMenuOpen = false" class="block py-1 text-slate-700">About</a>
            <a href="#services" @click="mobileMenuOpen = false" class="block py-1 text-slate-700">Services</a>
            <a href="#why-us" @click="mobileMenuOpen = false" class="block py-1 text-slate-700">Why Choose Us</a>
            <a href="#gallery" @click="mobileMenuOpen = false" class="block py-1 text-slate-700">Gallery</a>
            <a href="#hours" @click="mobileMenuOpen = false" class="block py-1 text-slate-700">Hours</a>
            <a href="#contact" @click="mobileMenuOpen = false" class="block py-1 text-primary font-bold">Contact Us</a>
        </div>
    </header>

    <!-- Success banner for contact inquiry -->
    @if(session('inquiry_success'))
        <div class="bg-emerald-500 text-white py-3 px-4 text-center font-semibold text-sm">
            {{ session('inquiry_success') }}
        </div>
    @endif

    <!-- Dynamic Section Rendering Engine -->
    <main>
        @foreach($sections as $sec)
            @php
                $content = $sec->content ?? [];
                $type = $sec->section_type;
            @endphp

            {{-- 1. HERO SECTION --}}
            @if($type === 'hero')
                <section id="hero" class="relative overflow-hidden pt-16 pb-20 sm:pt-24 sm:pb-32 bg-gradient-to-b from-slate-50 via-white to-slate-50 border-b border-slate-100">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                        @if(!empty($content['badge']))
                            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-100 border border-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider mb-6">
                                <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                                <span>{{ $content['badge'] }}</span>
                            </div>
                        @endif

                        <h1 class="text-4xl sm:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight max-w-4xl mx-auto mb-6">
                            {{ $sec->title }}
                        </h1>

                        @if($sec->subtitle)
                            <p class="text-lg sm:text-xl text-slate-600 max-w-2xl mx-auto mb-10 leading-relaxed font-light">
                                {{ $sec->subtitle }}
                            </p>
                        @endif

                        <div class="flex flex-wrap items-center justify-center gap-4 mb-16">
                            <a href="{{ $content['primary_cta_link'] ?? '#contact' }}"
                               class="inline-flex items-center gap-2 px-8 py-4 rounded-xl font-bold text-base text-white bg-primary hover:opacity-95 shadow-xl shadow-blue-500/25 hover:-translate-y-0.5 transition-all">
                                <span>{{ $content['primary_cta_text'] ?? 'Get in Touch' }}</span>
                                <i data-lucide="chevron-right" class="w-5 h-5"></i>
                            </a>
                            <a href="{{ $content['secondary_cta_link'] ?? '#services' }}"
                               class="inline-flex items-center gap-2 px-7 py-4 rounded-xl font-bold text-base text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 shadow-sm transition-all">
                                <span>{{ $content['secondary_cta_text'] ?? 'Explore Services' }}</span>
                            </a>
                        </div>

                        <!-- Stats Banner -->
                        @if(!empty($content['stats']))
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 max-w-3xl mx-auto pt-8 border-t border-slate-200/60">
                                @foreach($content['stats'] as $st)
                                    <div>
                                        <div class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $st['value'] ?? '' }}</div>
                                        <div class="text-xs font-medium text-slate-500 uppercase tracking-wider mt-1">{{ $st['label'] ?? '' }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>
            @endif

            {{-- 2. ABOUT SECTION --}}
            @if($type === 'about')
                <section id="about" class="py-20 sm:py-28 bg-white border-b border-slate-100">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-primary mb-2 block">About Our Business</span>
                                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-6">
                                    {{ $sec->title }}
                                </h2>
                                <p class="text-base text-slate-600 leading-relaxed mb-6 font-light">
                                    {{ $content['story'] ?? $sec->subtitle }}
                                </p>

                                @if(!empty($content['values']))
                                    <div class="space-y-3 mb-8">
                                        @foreach($content['values'] as $val)
                                            <div class="flex items-center gap-3">
                                                <div class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                                </div>
                                                <span class="text-sm font-semibold text-slate-800">{{ $val }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <a href="#contact" class="inline-flex items-center gap-2 text-primary font-bold text-sm hover:underline">
                                    <span>Learn more about how we can help</span>
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </a>
                            </div>

                            <div class="relative">
                                <div class="aspect-4/3 rounded-3xl bg-gradient-to-tr from-slate-100 to-slate-200 border border-slate-200 p-8 flex flex-col justify-between shadow-lg">
                                    <div class="w-12 h-12 rounded-2xl bg-primary text-white flex items-center justify-center font-bold text-xl">
                                        <i data-lucide="award" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-2xl font-extrabold text-slate-900 mb-2">Dedicated to Verified Standards</h3>
                                        <p class="text-xs text-slate-600">
                                            Providing consistent, trustworthy, and customer-reviewed excellence across {{ $business->city ?: 'our service area' }}.
                                        </p>
                                    </div>
                                    @if(!empty($content['highlights']))
                                        <div class="pt-4 border-t border-slate-300/60 flex flex-wrap gap-2">
                                            @foreach($content['highlights'] as $hl)
                                                <span class="px-3 py-1 bg-white/80 rounded-full text-xs font-bold text-slate-700 shadow-xs">
                                                    {{ $hl }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            {{-- 3. SERVICES / PRICING SECTION --}}
            @if($type === 'services')
                <section id="services" class="py-20 sm:py-28 bg-slate-50 border-b border-slate-100">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="text-center max-w-2xl mx-auto mb-16">
                            <span class="text-xs font-bold uppercase tracking-wider text-primary mb-2 block">Our Catalog</span>
                            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">
                                {{ $sec->title }}
                            </h2>
                            @if($sec->subtitle)
                                <p class="text-sm sm:text-base text-slate-500 font-light">
                                    {{ $sec->subtitle }}
                                </p>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($content['items'] ?? [] as $item)
                                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md hover:border-primary transition-all flex flex-col justify-between group">
                                    <div>
                                        <div class="flex items-start justify-between mb-4">
                                            <div class="w-10 h-10 rounded-xl bg-slate-50 text-primary border border-slate-100 flex items-center justify-center font-bold group-hover:scale-105 transition-transform">
                                                <i data-lucide="{{ $item['icon'] ?? 'check' }}" class="w-5 h-5"></i>
                                            </div>
                                            @if(!empty($item['price']))
                                                <span class="px-2.5 py-1 rounded-full bg-blue-50 text-primary text-xs font-bold font-mono">
                                                    {{ $item['price'] }}
                                                </span>
                                            @endif
                                        </div>

                                        <h3 class="font-bold text-base text-slate-900 mb-2">
                                            {{ $item['name'] ?? 'Service' }}
                                        </h3>
                                        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed mb-6 font-light">
                                            {{ $item['description'] ?? 'High quality service delivered by our trained team.' }}
                                        </p>
                                    </div>

                                    <a href="#contact" class="inline-flex items-center gap-1.5 text-xs font-bold text-primary group-hover:translate-x-1 transition-transform">
                                        <span>Inquire About This</span>
                                        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            {{-- 4. FEATURES / WHY CHOOSE US --}}
            @if($type === 'features')
                <section id="why-us" class="py-20 sm:py-28 bg-white border-b border-slate-100">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="text-center max-w-2xl mx-auto mb-16">
                            <span class="text-xs font-bold uppercase tracking-wider text-primary mb-2 block">Key Advantages</span>
                            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">
                                {{ $sec->title }}
                            </h2>
                            @if($sec->subtitle)
                                <p class="text-sm sm:text-base text-slate-500 font-light">
                                    {{ $sec->subtitle }}
                                </p>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                            @foreach($content['items'] ?? [] as $feat)
                                <div class="p-6 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:bg-white hover:shadow-md transition-all">
                                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-primary flex items-center justify-center font-bold mb-4 shadow-xs">
                                        <i data-lucide="{{ $feat['icon'] ?? 'star' }}" class="w-5 h-5"></i>
                                    </div>
                                    <h3 class="font-bold text-base text-slate-900 mb-2">{{ $feat['title'] }}</h3>
                                    <p class="text-xs text-slate-500 leading-relaxed font-light">{{ $feat['description'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            {{-- 5. GALLERY SECTION --}}
            @if($type === 'gallery')
                <section id="gallery" class="py-20 sm:py-28 bg-slate-50 border-b border-slate-100">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="text-center max-w-2xl mx-auto mb-16">
                            <span class="text-xs font-bold uppercase tracking-wider text-primary mb-2 block">Visual Showcase</span>
                            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">
                                {{ $sec->title }}
                            </h2>
                            @if($sec->subtitle)
                                <p class="text-sm sm:text-base text-slate-500 font-light">{{ $sec->subtitle }}</p>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($content['images'] ?? [] as $img)
                                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                                    <div class="aspect-4/3 bg-slate-200 flex items-center justify-center text-slate-400">
                                        <i data-lucide="image" class="w-10 h-10"></i>
                                    </div>
                                    <div class="p-4">
                                        <h4 class="font-bold text-sm text-slate-800">{{ $img['title'] ?? 'Gallery View' }}</h4>
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $img['caption'] ?? 'Quality standard in action' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            {{-- 6. TESTIMONIALS SECTION --}}
            @if($type === 'testimonials')
                <section id="testimonials" class="py-20 sm:py-28 bg-white border-b border-slate-100">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="text-center max-w-2xl mx-auto mb-16">
                            <span class="text-xs font-bold uppercase tracking-wider text-primary mb-2 block">Client Feedback</span>
                            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">
                                {{ $sec->title }}
                            </h2>
                            @if($sec->subtitle)
                                <p class="text-sm sm:text-base text-slate-500 font-light">{{ $sec->subtitle }}</p>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                            @foreach($content['items'] ?? [] as $rev)
                                <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200 flex flex-col justify-between">
                                    <div class="mb-6">
                                        <div class="flex items-center gap-1 text-amber-400 mb-4">
                                            @for($i = 0; $i < ($rev['rating'] ?? 5); $i++)
                                                <i data-lucide="star" class="w-4 h-4 fill-amber-400 text-amber-400"></i>
                                            @endfor
                                        </div>
                                        <p class="text-sm sm:text-base text-slate-700 italic leading-relaxed">
                                            "{{ $rev['quote'] }}"
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-3 pt-4 border-t border-slate-200/60">
                                        <div class="w-9 h-9 rounded-full bg-primary text-white font-bold text-xs flex items-center justify-center">
                                            {{ strtoupper(substr($rev['author'] ?? 'C', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-xs text-slate-900">{{ $rev['author'] }}</div>
                                            <div class="text-[11px] text-slate-500">{{ $rev['role'] ?? 'Verified Customer' }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            {{-- 7. BUSINESS HOURS SECTION --}}
            @if($type === 'hours')
                <section id="hours" class="py-20 sm:py-28 bg-slate-50 border-b border-slate-100">
                    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="text-center mb-12">
                            <span class="text-xs font-bold uppercase tracking-wider text-primary mb-2 block">Operating Schedule</span>
                            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">
                                {{ $sec->title }}
                            </h2>
                            @if($sec->subtitle)
                                <p class="text-sm text-slate-500">{{ $sec->subtitle }}</p>
                            @endif
                        </div>

                        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                            <div class="divide-y divide-slate-100">
                                @foreach($content['schedule'] ?? [] as $sched)
                                    <div class="py-3 flex items-center justify-between text-sm">
                                        <span class="font-bold text-slate-800">{{ $sched['day'] ?? '' }}</span>
                                        <span class="text-slate-600 font-mono text-xs">{{ $sched['hours'] ?? '' }}</span>
                                    </div>
                                @endforeach
                            </div>

                            @if(!empty($content['emergency_note']))
                                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center gap-2 text-xs text-slate-500">
                                    <i data-lucide="info" class="w-4 h-4 text-primary shrink-0"></i>
                                    <span>{{ $content['emergency_note'] }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>
            @endif

            {{-- 8. FAQ SECTION --}}
            @if($type === 'faq')
                <section id="faq" class="py-20 sm:py-28 bg-white border-b border-slate-100">
                    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="text-center mb-16">
                            <span class="text-xs font-bold uppercase tracking-wider text-primary mb-2 block">Got Questions?</span>
                            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">
                                {{ $sec->title }}
                            </h2>
                            @if($sec->subtitle)
                                <p class="text-sm text-slate-500">{{ $sec->subtitle }}</p>
                            @endif
                        </div>

                        <div class="space-y-4" x-data="{ openFaq: null }">
                            @foreach($content['items'] ?? [] as $idx => $faq)
                                <div class="border border-slate-200 rounded-2xl overflow-hidden bg-slate-50/50">
                                    <button type="button" @click="openFaq = (openFaq === {{ $idx }} ? null : {{ $idx }})"
                                            class="w-full p-5 text-left font-bold text-sm text-slate-900 flex items-center justify-between">
                                        <span>{{ $faq['question'] }}</span>
                                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 transition-transform" :class="openFaq === {{ $idx }} ? 'rotate-180' : ''"></i>
                                    </button>
                                    <div x-show="openFaq === {{ $idx }}" x-collapse class="px-5 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100/80 pt-3">
                                        {{ $faq['answer'] }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            {{-- 9. CONTACT & LEAD CAPTURE SECTION --}}
            @if($type === 'contact')
                <section id="contact" class="py-20 sm:py-28 bg-slate-900 text-white">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-secondary mb-2 block">Let's Connect</span>
                                <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-6">
                                    {{ $sec->title }}
                                </h2>
                                <p class="text-slate-400 text-sm sm:text-base leading-relaxed mb-8">
                                    {{ $sec->subtitle }}
                                </p>

                                <div class="space-y-4 text-sm text-slate-300 mb-8">
                                    @if($business->phone)
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-primary">
                                                <i data-lucide="phone" class="w-4 h-4"></i>
                                            </div>
                                            <div>
                                                <div class="text-[10px] text-slate-400 uppercase font-bold">Call Us</div>
                                                <a href="tel:{{ $business->phone }}" class="font-semibold text-white hover:underline">{{ $business->phone }}</a>
                                            </div>
                                        </div>
                                    @endif

                                    @if($business->email)
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-primary">
                                                <i data-lucide="mail" class="w-4 h-4"></i>
                                            </div>
                                            <div>
                                                <div class="text-[10px] text-slate-400 uppercase font-bold">Email Us</div>
                                                <a href="mailto:{{ $business->email }}" class="font-semibold text-white hover:underline">{{ $business->email }}</a>
                                            </div>
                                        </div>
                                    @endif

                                    @if($business->address)
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-primary">
                                                <i data-lucide="map-pin" class="w-4 h-4"></i>
                                            </div>
                                            <div>
                                                <div class="text-[10px] text-slate-400 uppercase font-bold">Visit Us</div>
                                                <div class="font-semibold text-white">{{ $business->address }}</div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Working Inquiry Form -->
                            <div class="bg-white text-slate-900 rounded-3xl p-6 sm:p-8 shadow-2xl">
                                <h3 class="font-bold text-xl text-slate-900 mb-1">
                                    {{ $content['form_heading'] ?? 'Send Us a Message' }}
                                </h3>
                                <p class="text-xs text-slate-500 mb-6">
                                    Fill out this quick form and our team will get back to you promptly.
                                </p>

                                <form action="{{ route('public.inquiry', $website->slug) }}" method="POST" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Your Full Name <span class="text-red-500">*</span></label>
                                        <input type="text" name="name" required placeholder="John Doe"
                                               class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Email <span class="text-red-500">*</span></label>
                                            <input type="email" name="email" required placeholder="john@example.com"
                                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Phone</label>
                                            <input type="text" name="phone" placeholder="(555) 000-0000"
                                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Service Interested In</label>
                                        <input type="text" name="service_requested" placeholder="e.g. General Consultation or Specific Service"
                                               class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Message <span class="text-red-500">*</span></label>
                                        <textarea name="message" rows="3" required placeholder="How can we help you?"
                                                  class="w-full text-xs rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm"></textarea>
                                    </div>

                                    <button type="submit" class="w-full py-3.5 bg-primary hover:opacity-95 text-white font-bold rounded-xl text-sm shadow-md transition-all">
                                        {{ $content['submit_button_text'] ?? 'Submit Inquiry' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            {{-- 10. CTA BANNER SECTION --}}
            @if($type === 'cta')
                <section class="py-16 bg-primary text-white text-center">
                    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                        <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight mb-4">
                            {{ $sec->title }}
                        </h2>
                        <p class="text-white/80 text-sm sm:text-base mb-8 max-w-xl mx-auto font-light">
                            {{ $sec->subtitle }}
                        </p>
                        <a href="{{ $content['cta_button_link'] ?? '#contact' }}"
                           class="inline-flex items-center gap-2 px-8 py-3.5 bg-white text-slate-900 font-bold rounded-xl text-sm shadow-lg hover:bg-slate-100 transition-all">
                            <span>{{ $content['cta_button_text'] ?? 'Contact Us Now' }}</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </section>
            @endif

        @endforeach
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 py-12 border-t border-slate-900 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-primary text-white font-bold flex items-center justify-center">
                    {{ strtoupper(substr($business->name, 0, 1)) }}
                </div>
                <div>
                    <div class="font-bold text-white text-sm">{{ $business->name }}</div>
                    <div>{{ $business->city ?: 'Local Service Provider' }}</div>
                </div>
            </div>

            <p>&copy; {{ date('Y') }} {{ $business->name }}. All rights reserved.</p>

            <div class="text-[11px] text-slate-600">
                Created with AI Builds My Website
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
</body>
</html>
