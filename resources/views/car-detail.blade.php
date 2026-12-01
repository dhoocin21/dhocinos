<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Dark Mode Theme Initialization (FOUC Prevention) -->
    <script>
        try {
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        } catch (e) {
            if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.classList.add('dark');
            }
        }
    </script>
    
    <!-- Critical Anti-FOUC & Asset Priority -->
    <style>
        [x-cloak] { display: none !important; }
        header img, nav img { max-height: 35px !important; height: 30px !important; width: auto !important; }
        header svg, nav svg { max-width: 28px !important; max-height: 28px !important; }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Favicon -->
    @if($logo = \App\Models\Setting::get('site_logo'))
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $logo) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('assets/images/hyundai_logo.png') }}">
    @endif

    @php
        $carPriceFormatted = number_format($car->price, 0, ',', '.');
        $pageTitle = "Harga & Promo Hyundai " . $car->name . " Surabaya " . date('Y') . " - Dealer Resmi HR Muhammad";
        $pageDesc = "Dapatkan promo diskon, simulasi kredit DP mulai 10% & cicilan ringan Hyundai " . $car->name . " OTR Surabaya. Garansi resmi, tukar tambah & test drive dengan Sales Nico 0813-3013-5013.";
        $pageKeywords = "harga hyundai " . strtolower($car->name) . " surabaya, promo hyundai " . strtolower($car->name) . " surabaya, kredit " . strtolower($car->name) . " surabaya, cicilan " . strtolower($car->name) . ", spesifikasi hyundai " . strtolower($car->name) . ", dealer hyundai gowa hr muhammad nico";
        $carImage = $car->hero_image ? asset('storage/' . $car->hero_image) : ($car->image ? asset('storage/' . $car->image) : asset('assets/images/hyundai_logo.png'));
        $currentUrl = route('car.show', $car->slug);

        $dealerAddress = \App\Models\Setting::get('dealer_address', 'Jl. Mayjen HR. Muhammad No.35C, Sonokwijenan, Kec. Sukomanunggal, Surabaya, Jawa Timur 60189');
        $geoCoordinates = \App\Models\Setting::get('geo_coordinates', '-7.2847, 112.7001');
        $coords = array_map('trim', explode(',', $geoCoordinates));
        $latitude = isset($coords[0]) ? (float)$coords[0] : -7.2847;
        $longitude = isset($coords[1]) ? (float)$coords[1] : 112.7001;
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <meta name="keywords" content="{{ $pageKeywords }}">
    <link rel="canonical" href="{{ $currentUrl }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">

    <!-- Local SEO Geo Meta Tags -->
    <meta name="geo.region" content="ID-JI">
    <meta name="geo.placename" content="Surabaya">
    <meta name="geo.position" content="{{ $latitude }};{{ $longitude }}">
    <meta name="ICBM" content="{{ $latitude }}, {{ $longitude }}">

    <!-- Open Graph / Facebook / WhatsApp Preview -->
    <meta property="og:type" content="product">
    <meta property="og:url" content="{{ $currentUrl }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:image" content="{{ $carImage }}">
    <meta property="og:site_name" content="Hyundai Gowa HR Muhammad Surabaya">
    <meta property="og:locale" content="id_ID">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDesc }}">
    <meta name="twitter:image" content="{{ $carImage }}">

    <!-- Structured Data: BreadcrumbList Schema -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Beranda",
          "item": "{{ url('/') }}"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Daftar Harga OTR",
          "item": "{{ route('pricelist') }}"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "{{ $car->name }}",
          "item": "{{ $currentUrl }}"
        }
      ]
    }
    </script>

    <!-- Structured Data: Car / Product Schema -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@type": "Car",
      "name": "Hyundai {{ $car->name }} Surabaya",
      "image": "{{ $carImage }}",
      "description": "{{ addslashes(strip_tags($car->description ?: $pageDesc)) }}",
      "brand": {
        "@type": "Brand",
        "name": "Hyundai"
      },
      "aggregateRating": {
        "@@type": "AggregateRating",
        "ratingValue": "4.9",
        "reviewCount": "184",
        "bestRating": "5",
        "worstRating": "1"
      },
      "vehicleModelDate": "{{ date('Y') }}",
      "offers": {
        "@type": "Offer",
        "url": "{{ $currentUrl }}",
        "priceCurrency": "IDR",
        "price": "{{ $car->price }}",
        "priceValidUntil": "{{ date('Y-12-31') }}",
        "itemCondition": "https://schema.org/NewCondition",
        "availability": "https://schema.org/InStock",
        "seller": {
          "@type": "AutoDealer",
          "name": "Hyundai Gowa HR Muhammad Surabaya - Sales Nico",
          "telephone": "+6281330135013",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "{{ $dealerAddress }}",
            "addressLocality": "Surabaya",
            "addressRegion": "Jawa Timur",
            "postalCode": "60189",
            "addressCountry": "ID"
          }
        }
      }
    }
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Outfit', sans-serif; transition: background-color 0.3s ease, color 0.3s ease; }
        [x-cloak] { display: none !important; }

        /* Dark Mode Overrides for Car Detail */
        .dark body {
            background-color: #070d19 !important;
            color: #f1f5f9 !important;
        }
        .dark .bg-white {
            background-color: #0c1527 !important;
        }
        .dark .bg-gray-50, .dark .bg-slate-50 {
            background-color: #080f1d !important;
        }
        .dark .bg-gray-100 {
            background-color: #0f1c34 !important;
        }
        .dark h1, .dark h2, .dark h3, .dark h4, .dark h5, .dark h6 {
            color: #ffffff !important;
        }
        .dark .text-gray-950, .dark .text-gray-900 {
            color: #ffffff !important;
        }
        .dark .text-gray-800 {
            color: #f1f5f9 !important;
        }
        .dark .text-gray-700, .dark .text-gray-600 {
            color: #e2e8f0 !important;
        }
        .dark .text-gray-500, .dark .text-gray-400 {
            color: #94a3b8 !important;
        }
        .dark .border-gray-100, .dark .border-gray-200 {
            border-color: rgba(255, 255, 255, 0.1) !important;
        }
        .dark [class*="text-[#002c5f]"] {
            color: #38bdf8 !important;
        }
    </style>
    @livewireStyles
    @include('partials.tracking-scripts')
</head>
<body class="bg-white dark:bg-[#070d19] text-gray-900 dark:text-slate-100 antialiased transition-colors duration-300">
    @include('partials.tracking-body')
    
    <x-navbar />

    <!-- Hero Section for Product -->
    <section class="relative h-[60vh] md:h-[70vh] flex items-end overflow-hidden mt-[56px]">
        @if($car->hero_image_url)
            <img src="{{ $car->hero_image_url }}" alt="{{ $car->name }}" class="absolute inset-0 w-full h-full object-cover">
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-[#002c5f] via-[#003d7a] to-[#001a3a]"></div>
            @if($car->image_url)
                <img src="{{ $car->image_url }}" alt="{{ $car->name }}" class="absolute right-0 bottom-0 h-[85%] w-auto object-contain opacity-30">
            @endif
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pb-16">
            <div class="inline-block bg-white/10 backdrop-blur-md border border-white/20 px-4 py-1.5 rounded-full mb-4">
                <span class="text-white text-[11px] font-black uppercase tracking-[0.2em]">{{ $car->category }}</span>
            </div>
            <h1 class="text-5xl md:text-7xl font-black text-white leading-[1.05] mb-4">{{ $car->name }}</h1>
            <p class="text-2xl md:text-3xl font-black text-blue-300">Rp {{ number_format($car->price, 0, ',', '.') }}</p>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            
            <!-- Gallery Section -->
            @php
                $detailImages = $car->detail_images;
            @endphp
            @if(count($detailImages) > 0)
            <div x-data="{ 
                activeIndex: 0,
                images: [
                    @foreach($detailImages as $imgUrl)
                        '{{ $imgUrl }}',
                    @endforeach
                ],
                get activeImage() { return this.images[this.activeIndex]; },
                init() {
                    if (this.images.length > 1) {
                        setInterval(() => {
                            this.activeIndex = (this.activeIndex + 1) % this.images.length;
                        }, 4000);
                    }
                }
            }">
                <div class="aspect-[4/3] rounded-3xl overflow-hidden bg-gray-50 mb-6 shadow-lg relative group flex items-center justify-center p-4">
                    <img :src="activeImage" alt="{{ $car->name }}" class="w-full h-full object-contain transition-all duration-700">
                    
                    @if(count($detailImages) > 1)
                    <!-- Slide Counter -->
                    <div class="absolute top-6 right-6 bg-black/50 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1.5 rounded-full border border-white/10 tracking-widest uppercase">
                         <span x-text="activeIndex + 1"></span> / <span x-text="images.length"></span>
                    </div>

                    <!-- Dot Indicators -->
                    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2 px-3 py-2 bg-black/20 backdrop-blur-sm rounded-full">
                        <template x-for="(img, index) in images" :key="index">
                            <button @click="activeIndex = index" 
                                    class="h-1.5 rounded-full transition-all duration-500"
                                    :class="activeIndex === index ? 'w-6 bg-blue-500' : 'w-1.5 bg-white/50 hover:bg-white'"></button>
                        </template>
                    </div>
                    @endif
                </div>
                
                @if(count($detailImages) > 1)
                <!-- Thumbnails -->
                <div class="grid grid-cols-4 sm:grid-cols-5 gap-3">
                    <template x-for="(img, index) in images" :key="index">
                        <button @click="activeIndex = index" 
                                class="aspect-square rounded-xl overflow-hidden border-2 transition-all p-1 bg-gray-50"
                                :class="activeIndex === index ? 'border-blue-600 scale-95 shadow-inner' : 'border-transparent opacity-60 hover:opacity-100'">
                            <img :src="img" class="w-full h-full object-contain">
                        </button>
                    </template>
                </div>
                @endif
            </div>
            @else
            <div class="flex items-center justify-center bg-gray-50 rounded-3xl aspect-[4/3]">
                <img src="{{ asset('assets/images/hyundai_logo.png') }}" class="h-12 opacity-30" alt="Hyundai">
            </div>
            @endif

            <!-- Content Section -->
            <div x-data="{ 
                hasVariants: {{ ($car->variants && count($car->variants) > 0) ? 'true' : 'false' }},
                selectedVariant: 0,
                variants: [
                    @if($car->variants && count($car->variants) > 0)
                        @foreach($car->variants as $variant)
                            {
                                name: '{{ $variant['name'] }}',
                                price: 'Rp {{ number_format($variant['price'], 0, ',', '.') }}',
                                transmission: '{{ $variant['transmission'] ?? '-' }}',
                                engine: '{{ $variant['engine'] ?? '-' }}',
                                features: [
                                    @if(isset($variant['key_features']) && is_array($variant['key_features']))
                                        @foreach($variant['key_features'] as $f)
                                            '{{ $f }}',
                                        @endforeach
                                    @endif
                                ]
                            }{{ !$loop->last ? ',' : '' }}
                        @endforeach
                    @endif
                ]
            }">
                <h2 class="text-3xl md:text-4xl font-black text-[#002c5f] dark:text-white mb-4">{{ $car->name }}</h2>
                <div class="flex items-center gap-4 mb-8">
                    <span class="bg-blue-50 dark:bg-cyan-500/15 text-blue-700 dark:text-cyan-300 border border-blue-200 dark:border-cyan-400/30 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest">
                        {{ $car->category }}
                    </span>
                    <span class="text-2xl font-extrabold text-[#002c5f] dark:text-cyan-300">
                        <template x-if="hasVariants">
                            <span x-text="variants[selectedVariant].price"></span>
                        </template>
                        <template x-if="!hasVariants">
                            <span>Rp {{ number_format($car->price, 0, ',', '.') }}</span>
                        </template>
                    </span>
                </div>

                <!-- Variant Button Selector -->
                <div x-show="hasVariants" x-cloak class="mb-8 bg-gray-50 dark:bg-[#0c1527] border border-gray-100 dark:border-slate-800 p-6 rounded-3xl">
                    <label class="block text-[10px] font-black uppercase text-gray-500 dark:text-slate-400 mb-3 tracking-widest">Pilih Tipe / Varian</label>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="(v, index) in variants" :key="index">
                            <button @click="selectedVariant = index"
                                    :class="selectedVariant === index 
                                        ? 'bg-[#002c5f] dark:bg-gradient-to-r dark:from-cyan-500 dark:to-blue-600 text-white dark:text-slate-950 font-black border-[#002c5f] dark:border-cyan-400 shadow-lg shadow-blue-900/10 dark:shadow-cyan-500/20' 
                                        : 'bg-white dark:bg-slate-900/90 text-gray-700 dark:text-slate-300 border-gray-200 dark:border-slate-700/80 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white'"
                                    class="px-4 py-2.5 rounded-xl border text-[11px] font-black uppercase tracking-widest transition-all duration-200">
                                <span x-text="v.name"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Variant Specifications Box -->
                <div x-show="hasVariants" x-cloak class="grid grid-cols-2 gap-4 bg-blue-50/70 dark:bg-[#0f1c34] p-5 rounded-2xl border border-blue-100 dark:border-slate-700/80 mb-8"
                     x-transition:enter="transition ease-out duration-300">
                    <div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-blue-900/70 dark:text-cyan-300/90 mb-0.5">Transmisi</p>
                        <p class="text-xs font-bold text-gray-900 dark:text-white" x-text="variants[selectedVariant].transmission"></p>
                    </div>
                    <div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-blue-900/70 dark:text-cyan-300/90 mb-0.5">Mesin / Kapasitas</p>
                        <p class="text-xs font-bold text-gray-900 dark:text-white" x-text="variants[selectedVariant].engine"></p>
                    </div>
                </div>

                <div class="prose max-w-none mb-12 text-gray-600 dark:text-slate-300 leading-relaxed text-sm font-medium">
                    {!! $car->description !!}
                </div>

                <!-- Features -->
                <!-- Dynamic Variant Features -->
                <div x-show="hasVariants" x-cloak class="mb-12">
                    <h3 class="text-xs font-black mb-6 uppercase tracking-widest text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-3">Key Features (Tipe <span class="text-blue-600 dark:text-cyan-400" x-text="variants[selectedVariant].name"></span>)</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <template x-for="(feature, idx) in variants[selectedVariant].features" :key="idx">
                            <div class="flex items-center text-xs text-gray-700 dark:text-slate-200 font-medium" x-transition:enter="transition ease-out duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-green-500 mr-3 flex-shrink-0"><path d="M20 6 9 17l-5-5"/></svg>
                                <span x-text="feature"></span>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Static Features (Fallback) -->
                <div x-show="!hasVariants" class="mb-12">
                    @if($car->features && count($car->features) > 0)
                    <div>
                        <h3 class="text-xs font-black mb-6 uppercase tracking-widest text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-800 pb-3">Key Features</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($car->features as $feature)
                                <div class="flex items-center text-xs text-gray-700 dark:text-slate-200 font-medium">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-green-500 mr-3 flex-shrink-0"><path d="M20 6 9 17l-5-5"/></svg>
                                    {{ $feature }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Actions -->
                <div x-data="{ promoCode: '' }" class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-500 dark:text-slate-400 mb-2 tracking-widest">Punya Kode Promo?</label>
                        <input type="text" x-model="promoCode" placeholder="Masukkan kode promo di sini..." 
                               class="w-full bg-gray-50 dark:bg-[#0c1527] border-2 border-dashed border-gray-200 dark:border-slate-700 rounded-xl p-4 text-sm text-gray-900 dark:text-white placeholder:text-gray-400 dark:placeholder:text-slate-500 focus:border-blue-500 dark:focus:border-cyan-400 focus:ring-0 transition-all uppercase font-mono tracking-widest">
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a :href="'/track-wa?car_id={{ $car->id }}&text=' + encodeURIComponent('Halo, saya tertarik dengan unit {{ $car->name }}.' + (promoCode ? ' Saya memiliki kode promo: ' + promoCode : ''))" 
                           class="flex-1 bg-[#002c5f] dark:bg-gradient-to-r dark:from-cyan-500 dark:to-blue-600 hover:bg-blue-800 dark:hover:from-cyan-400 dark:hover:to-blue-500 text-white dark:text-slate-950 font-black text-center py-4 rounded-2xl transition-all shadow-xl dark:shadow-cyan-500/20 flex items-center justify-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                            Hubungi Sales
                        </a>
                        
                        @if($car->flyer)
                            <a href="{{ asset('storage/' . $car->flyer) }}" target="_blank"
                               class="flex-1 bg-white dark:bg-[#0f1c34] border-2 border-[#002c5f] dark:border-cyan-500/50 text-[#002c5f] dark:text-cyan-300 text-center py-4 rounded-2xl font-bold hover:bg-gray-50 dark:hover:bg-cyan-500/10 transition-all flex items-center justify-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                                Download Flyer (PDF)
                            </a>
                        @else
                            <a href="{{ route('track.wa', ['car_id' => $car->id, 'text' => 'Halo sales Hyundai Surabaya, mohon kirimkan e-brochure / katalog resmi untuk unit ' . $car->name]) }}" target="_blank"
                               class="flex-1 bg-white dark:bg-[#0f1c34] border-2 border-[#002c5f] dark:border-cyan-500/50 text-[#002c5f] dark:text-cyan-300 text-center py-4 rounded-2xl font-bold hover:bg-blue-50/50 dark:hover:bg-cyan-500/10 transition-all flex items-center justify-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                                Minta Brosur (WhatsApp)
                            </a>
                        @endif
                    </div>
        </div>
    </main>

    <!-- Harga On The Road Section -->
    <section class="py-16 bg-white dark:bg-[#070d19] border-t border-gray-100 dark:border-slate-800 pb-8 transition-colors">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left: Car Thumbnail Profile Image -->
                <div class="lg:col-span-5 flex justify-center items-center">
                    <div class="relative w-full max-w-md group">
                        <!-- Soft Radiant Glow -->
                        <div class="absolute -inset-4 bg-gradient-to-tr from-blue-500/10 to-indigo-500/10 rounded-[3rem] blur-2xl group-hover:scale-105 transition-all duration-700"></div>
                        
                        @if($car->image_url)
                            <img src="{{ $car->image_url }}" 
                                 alt="{{ $car->name }}" 
                                 class="relative z-10 w-full h-auto object-contain transform hover:scale-105 hover:-translate-y-2 transition-all duration-700 select-none drop-shadow-[0_20px_50px_rgba(0,44,95,0.15)]">
                        @else
                            <div class="relative z-10 w-full aspect-[4/3] bg-gray-50 dark:bg-[#0c1527] border border-gray-100 dark:border-slate-800 rounded-3xl flex items-center justify-center text-gray-400">
                                No Profile Photo
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Right: OTR Price Table & Disclaimer -->
                <div class="lg:col-span-7">
                    <div class="mb-6">
                        <span class="text-[10px] font-black text-blue-600 dark:text-cyan-400 uppercase tracking-[0.3em] block mb-2">Price List</span>
                        <h3 class="text-3xl font-black text-[#002c5f] dark:text-white uppercase tracking-tight">Harga On The Road</h3>
                        <p class="text-gray-500 dark:text-slate-400 text-xs mt-1 font-semibold">Daftar harga OTR Hyundai {{ $car->name }} terbaru</p>
                    </div>

                    <!-- Price Table -->
                    <div class="bg-white dark:bg-[#0c1527] rounded-[2rem] border border-gray-100 dark:border-slate-800 shadow-xl overflow-hidden mb-8">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#002c5f] dark:bg-[#0f1c34] text-white">
                                    <th class="p-5 text-xs font-black uppercase tracking-wider w-1/2">Type / Varian</th>
                                    <th class="p-5 text-xs font-black uppercase tracking-wider text-left w-1/2">Harga OTR</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($car->variants && count($car->variants) > 0)
                                    @foreach($car->variants as $variant)
                                        <tr class="border-b border-gray-100 dark:border-slate-800 hover:bg-blue-50/40 dark:hover:bg-slate-800/40 transition-colors duration-200">
                                            <td class="p-5 text-xs font-bold text-gray-900 dark:text-white uppercase tracking-wide w-1/2">{{ $variant['name'] }}</td>
                                            <td class="p-5 text-left w-1/2">
                                                <span class="text-sm font-black text-[#002c5f] dark:text-cyan-300">Rp {{ number_format($variant['price'], 0, ',', '.') }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr class="border-b border-gray-100 dark:border-slate-800">
                                        <td class="p-5 text-xs font-bold text-gray-900 dark:text-white uppercase tracking-wide w-1/2">Standard</td>
                                        <td class="p-5 text-left w-1/2">
                                            <span class="text-sm font-black text-[#002c5f] dark:text-cyan-300">Rp {{ number_format($car->price, 0, ',', '.') }}</span>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    <!-- Disclaimer -->
                    <div class="bg-gray-50 dark:bg-[#0c1527] border border-gray-100 dark:border-slate-800 p-6 rounded-3xl">
                        <h4 class="text-[10px] font-black uppercase text-gray-500 dark:text-slate-400 tracking-widest mb-3">Disclaimer / Catatan</h4>
                        <ul class="space-y-2 text-[10px] text-gray-500 dark:text-slate-400 font-semibold leading-relaxed">
                            <li class="flex items-start">
                                <span class="text-blue-500 dark:text-cyan-400 mr-2 flex-shrink-0">•</span>
                                <span>Harga dan spesifikasi dapat berubah sewaktu-waktu tanpa pemberitahuan terlebih dahulu.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-blue-500 dark:text-cyan-400 mr-2 flex-shrink-0">•</span>
                                <span>Harga berlaku On The Road Surabaya, Sidoarjo, Gresik, dan wilayah Jawa Timur.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-blue-500 dark:text-cyan-400 mr-2 flex-shrink-0">•</span>
                                <span>Harga BBN tidak mengikat, apabila terjadi selisih BBN sepenuhnya menjadi beban konsumen.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-blue-500 dark:text-cyan-400 mr-2 flex-shrink-0">•</span>
                                <span>Harga BBN yang tertera hanya berlaku untuk kepemilikan kendaraan pertama (I).</span>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Side-by-Side Comparison Table Section -->
    @if($car->variants && count($car->variants) > 0)
    <section class="py-16 bg-gray-50 dark:bg-[#080f1d] border-t border-gray-100 dark:border-slate-800 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="text-[10px] font-black text-blue-600 dark:text-cyan-400 uppercase tracking-[0.3em] block mb-2">Lineup</span>
                <h3 class="text-3xl font-black text-[#002c5f] dark:text-white">Perbandingan Spesifikasi & Fitur</h3>
                <p class="text-gray-500 dark:text-slate-400 text-xs mt-2 font-medium">Bandingkan harga dan kelengkapan fitur dari setiap tipe {{ $car->name }}</p>
                <div class="h-1 w-16 bg-[#002c5f] dark:bg-cyan-400 mx-auto rounded-full mt-4"></div>
            </div>

            <!-- Comparison Table Container -->
            <div class="bg-white dark:bg-[#0c1527] rounded-[2rem] border border-gray-100 dark:border-slate-800 shadow-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[700px]">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-[#0f1c34] border-b border-gray-100 dark:border-slate-800">
                                <th class="p-6 text-[10px] font-black uppercase tracking-widest text-gray-500 dark:text-slate-400 w-[200px]">Fitur / Spesifikasi</th>
                                @foreach($car->variants as $variant)
                                    <th class="p-6 text-center border-l border-gray-100 dark:border-slate-800 min-w-[150px]" style="width: calc((100% - 200px) / {{ count($car->variants) }})">
                                        <span class="text-[9px] font-black text-blue-600 dark:text-cyan-400 uppercase tracking-widest block mb-1">Tipe</span>
                                        <h4 class="text-base font-black text-gray-900 dark:text-white uppercase">{{ $variant['name'] }}</h4>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Harga OTR -->
                            <tr class="border-b border-gray-100 dark:border-slate-800 hover:bg-gray-50/50 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="p-6 text-[11px] font-bold text-gray-900 dark:text-white uppercase tracking-wider">Harga OTR mulai</td>
                                @foreach($car->variants as $variant)
                                    <td class="p-6 text-center border-l border-gray-100 dark:border-slate-800">
                                        <span class="text-base font-black text-[#002c5f] dark:text-cyan-300">Rp {{ number_format($variant['price'], 0, ',', '.') }}</span>
                                    </td>
                                @endforeach
                            </tr>

                            <!-- Transmisi -->
                            <tr class="border-b border-gray-100 dark:border-slate-800 hover:bg-gray-50/50 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="p-6 text-[11px] font-bold text-gray-900 dark:text-white uppercase tracking-wider">Transmisi</td>
                                @foreach($car->variants as $variant)
                                    <td class="p-6 text-center border-l border-gray-100 dark:border-slate-800 text-xs font-semibold text-gray-600 dark:text-slate-300">
                                        {{ $variant['transmission'] ?? '-' }}
                                    </td>
                                @endforeach
                            </tr>

                            <!-- Mesin -->
                            <tr class="border-b border-gray-100 dark:border-slate-800 hover:bg-gray-50/50 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="p-6 text-[11px] font-bold text-gray-900 dark:text-white uppercase tracking-wider">Mesin / Kapasitas</td>
                                @foreach($car->variants as $variant)
                                    <td class="p-6 text-center border-l border-gray-100 dark:border-slate-800 text-xs font-semibold text-gray-600 dark:text-slate-300">
                                        {{ $variant['engine'] ?? '-' }}
                                    </td>
                                @endforeach
                            </tr>

                            <!-- Fitur Utama -->
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="p-6 text-[11px] font-bold text-gray-900 dark:text-white uppercase tracking-wider align-top">Fitur Unggulan</td>
                                @foreach($car->variants as $variant)
                                    <td class="p-6 border-l border-gray-100 dark:border-slate-800 align-top">
                                        <ul class="space-y-2">
                                            @if(isset($variant['key_features']) && is_array($variant['key_features']))
                                                @foreach($variant['key_features'] as $feature)
                                                    <li class="flex items-start text-[11px] text-gray-600 dark:text-slate-300 text-left">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-green-500 mr-2 flex-shrink-0 mt-0.5"><path d="M20 6 9 17l-5-5"/></svg>
                                                        <span>{{ $feature }}</span>
                                                    </li>
                                                @endforeach
                                            @else
                                                <li class="text-xs text-gray-400 italic text-center">-</li>
                                            @endif
                                        </ul>
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="mt-12 flex justify-center">
                <a href="{{ route('track.wa', ['car_id' => $car->id, 'text' => 'Halo sales Hyundai, saya ingin melakukan pemesanan/tanya tipe Pilihan untuk unit ' . $car->name]) }}" 
                   class="bg-[#002c5f] dark:bg-gradient-to-r dark:from-cyan-500 dark:to-blue-600 hover:bg-blue-800 dark:hover:from-cyan-400 dark:hover:to-blue-500 text-white dark:text-slate-950 px-10 py-4 rounded-2xl font-bold transition-all shadow-xl dark:shadow-cyan-500/20 flex items-center justify-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                    Pesan Tipe Pilihan Sekarang
                </a>
            </div>
        </div>
    </section>
    @endif

    @if($car->slug === 'hyundai-neira-ev')
    <!-- Neira EV FAQ (SEO) -->
    <section class="py-16 bg-white dark:bg-[#070d19] border-t border-gray-100 dark:border-slate-800 transition-colors">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h3 class="text-3xl font-black text-[#002c5f] dark:text-white mb-8 text-center">Pertanyaan Seputar Hyundai NEIRA EV</h3>
            <div class="space-y-6 text-sm leading-relaxed text-gray-600 dark:text-slate-300">
                <div>
                    <h4 class="font-bold text-gray-900 dark:text-white mb-1">Berapa harga Hyundai NEIRA EV OTR Surabaya?</h4>
                    <p>Harga Hyundai NEIRA EV mulai Rp 393.000.000 untuk tipe Essential 7P, Rp 413.000.000 untuk Style 7P, Rp 418.000.000 untuk Style 6P, Rp 453.000.000 untuk Prime 7P, dan Rp 458.000.000 untuk Prime 6P. Harga berlaku On The Road Surabaya, Sidoarjo, Gresik, dan wilayah Jawa Timur.</p>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 dark:text-white mb-1">Berapa jarak tempuh Hyundai NEIRA EV?</h4>
                    <p>Tipe Essential memakai baterai 42 kWh dengan jarak tempuh hingga 356 km, sedangkan tipe Style dan Prime memakai baterai 51,4 kWh dengan jarak tempuh hingga 434 km (NEDC). Keduanya mendukung DC Fast Charging hingga 100 kW.</p>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 dark:text-white mb-1">Apa saja garansi Hyundai NEIRA EV?</h4>
                    <p>NEIRA EV dilengkapi Battery Lifetime Warranty (1000 pembeli pertama), Resale Value Guarantee (RVG) 70%, gratis service berkala 3+1 tahun atau 60.000 km, serta garansi kendaraan 3+1 tahun atau 100.000 km.</p>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 dark:text-white mb-1">NEIRA EV tersedia dalam konfigurasi kursi apa saja?</h4>
                    <p>NEIRA EV adalah SUV listrik keluarga 3 baris yang tersedia dalam konfigurasi 7-Seater dan 6-Seater dengan Captain Seat, diproduksi lokal di Indonesia dengan TKDN sekitar 80%.</p>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 dark:text-white mb-1">Bagaimana cara prebooking atau test drive NEIRA EV di Surabaya?</h4>
                    <p>Hubungi Sales Consultant resmi Hyundai Gowa HR Muhammad Surabaya, Nico, melalui WhatsApp 0813-3013-5013 untuk informasi prebooking, ketersediaan unit, simulasi kredit, dan jadwal test drive.</p>
                </div>
            </div>
        </div>
        <script type="application/ld+json">
        {
          "@@context": "https://schema.org",
          "@@type": "FAQPage",
          "mainEntity": [
            {"@@type": "Question", "name": "Berapa harga Hyundai NEIRA EV OTR Surabaya?", "acceptedAnswer": {"@@type": "Answer", "text": "Harga Hyundai NEIRA EV mulai Rp 393.000.000 untuk tipe Essential 7P, Rp 413.000.000 untuk Style 7P, Rp 418.000.000 untuk Style 6P, Rp 453.000.000 untuk Prime 7P, dan Rp 458.000.000 untuk Prime 6P, berlaku On The Road Surabaya dan Jawa Timur."}},
            {"@@type": "Question", "name": "Berapa jarak tempuh Hyundai NEIRA EV?", "acceptedAnswer": {"@@type": "Answer", "text": "Tipe Essential memakai baterai 42 kWh dengan jarak tempuh hingga 356 km, sedangkan tipe Style dan Prime memakai baterai 51,4 kWh dengan jarak tempuh hingga 434 km (NEDC), dengan dukungan DC Fast Charging hingga 100 kW."}},
            {"@@type": "Question", "name": "Apa saja garansi Hyundai NEIRA EV?", "acceptedAnswer": {"@@type": "Answer", "text": "NEIRA EV dilengkapi Battery Lifetime Warranty (1000 pembeli pertama), Resale Value Guarantee (RVG) 70%, gratis service berkala 3+1 tahun atau 60.000 km, serta garansi kendaraan 3+1 tahun atau 100.000 km."}},
            {"@@type": "Question", "name": "NEIRA EV tersedia dalam konfigurasi kursi apa saja?", "acceptedAnswer": {"@@type": "Answer", "text": "NEIRA EV adalah SUV listrik keluarga 3 baris yang tersedia dalam konfigurasi 7-Seater dan 6-Seater dengan Captain Seat, diproduksi lokal di Indonesia dengan TKDN sekitar 80%."}},
            {"@@type": "Question", "name": "Bagaimana cara prebooking atau test drive NEIRA EV di Surabaya?", "acceptedAnswer": {"@@type": "Answer", "text": "Hubungi Sales Consultant resmi Hyundai Gowa HR Muhammad Surabaya, Nico, melalui WhatsApp 0813-3013-5013 untuk informasi prebooking, ketersediaan unit, simulasi kredit, dan jadwal test drive."}}
          ]
        }
        </script>
    </section>
    @endif

    <!-- Footer -->
    <footer class="bg-gray-50 py-12 border-t border-gray-100 mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-400">
            &copy; {{ date('Y') }} Hyundai Showroom. Semua Hak Dilindungi.
        </div>
    </footer>

    <!-- Floating AI Car Consultant Chatbot -->
    <livewire:ai-chat-widget />

    @livewireScripts
</body>
</html>
