@php
    $siteName = \App\Models\WebSetting::get('site_name', 'Global Institute Pusat Karir');
    $siteLogo = \App\Models\WebSetting::get('site_logo', '/images/logo-gitb-landscape.png');
    $footerText = \App\Models\WebSetting::get('footer_text', 'Jembatan strategis mahasiswa meraih karir gemilang di industri masa depan.');
    $contactAddress = \App\Models\WebSetting::get('contact_address', 'Jl. Raya Karawaci No. 88, Tangerang');
    $contactEmail = \App\Models\WebSetting::get('contact_email', 'karir@global.ac.id');
    $contactPhone = \App\Models\WebSetting::get('contact_phone', '(021) 552 2727');
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | {{ $siteName }}</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ $siteLogo }}">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&family=Outfit:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Alpine JS -->
    <script defer src="https://unpkg.com/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'gitb-blue': '#1b3a8c',
                        'gitb-red': '#cc1e1e',
                        'gitb-yellow': '#f5a623',
                    },
                    fontFamily: {
                        'sans': ['Plus Jakarta Sans', 'sans-serif'],
                        'display': ['Outfit', 'sans-serif'],
                    },
                    animation: {
                        'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'bounce-horizontal': 'bounceHorizontal 1s infinite',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(30px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        bounceHorizontal: {
                            '0%, 100%': { transform: 'translateX(0)' },
                            '50%': { transform: 'translateX(5px)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .btn-primary {
            @apply bg-gitb-yellow text-slate-900 border-none hover:bg-white hover:text-gitb-blue transition-all duration-500;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white font-sans text-slate-900 selection:bg-gitb-blue selection:text-white overflow-x-hidden">
    <!-- Navbar -->
    @php
        $darkHero = $darkHero ?? true;
        $currentPath = request()->path();
    @endphp
    <nav x-data="{ 
            atTop: true, 
            mobileMenu: false, 
            darkHero: {{ $darkHero ? 'true' : 'false' }}
         }" 
         x-init="window.pageYOffset > 50 ? atTop = false : atTop = true"
         @scroll.window="window.pageYOffset > 50 ? atTop = false : atTop = true"
         @keydown.escape.window="mobileMenu = false"
         class="fixed w-full z-[100] transition-all duration-500 py-4 lg:py-5"
         :class="atTop ? 'bg-transparent' : 'bg-white/95 backdrop-blur-xl py-3 lg:py-3.5 shadow-lg shadow-black/5 border-b border-slate-100'">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-14 lg:h-16">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="/" class="flex items-center">
                        <img class="h-9 sm:h-10 lg:h-12 w-auto transition-transform hover:scale-105" src="{{ $siteLogo }}" alt="{{ $siteName }}">
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center space-x-8 xl:space-x-10">
                    <a href="/" 
                       class="font-semibold text-sm transition-all duration-300 {{ $currentPath === '/' ? '!text-gitb-blue' : '' }}"
                       :class="atTop && darkHero ? 'text-white hover:text-gitb-yellow' : 'text-slate-700 hover:text-gitb-blue'">Beranda</a>
                    <a href="/layanan" 
                       class="font-semibold text-sm transition-all duration-300 {{ $currentPath === 'layanan' ? '!text-gitb-blue' : '' }}"
                       :class="atTop && darkHero ? 'text-white hover:text-gitb-yellow' : 'text-slate-700 hover:text-gitb-blue'">Layanan</a>
                    <a href="/lowongan" 
                       class="font-semibold text-sm transition-all duration-300 {{ str_starts_with($currentPath, 'lowongan') ? '!text-gitb-blue' : '' }}"
                       :class="atTop && darkHero ? 'text-white hover:text-gitb-yellow' : 'text-slate-700 hover:text-gitb-blue'">Lowongan</a>
                    <a href="/mitra" 
                       class="font-semibold text-sm transition-all duration-300 {{ $currentPath === 'mitra' ? '!text-gitb-blue' : '' }}"
                       :class="atTop && darkHero ? 'text-white hover:text-gitb-yellow' : 'text-slate-700 hover:text-gitb-blue'">Mitra</a>
                    <a href="/kontak" 
                       class="font-semibold text-sm transition-all duration-300 {{ $currentPath === 'kontak' ? '!text-gitb-blue' : '' }}"
                       :class="atTop && darkHero ? 'text-white hover:text-gitb-yellow' : 'text-slate-700 hover:text-gitb-blue'">Kontak</a>
                </div>

                <!-- Auth Button (Desktop) -->
                <div class="hidden lg:flex items-center">
                    <a href="/admin/login" 
                       class="px-6 xl:px-8 py-2.5 rounded-full font-bold text-xs backdrop-blur-md transition-all duration-300 border"
                       :class="atTop && darkHero 
                           ? 'bg-white/10 hover:bg-white/20 text-white border-white/20 hover:border-white/30' 
                           : 'bg-gitb-blue text-white border-gitb-blue hover:bg-gitb-blue/90'">
                        Login Dashboard
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="lg:hidden">
                    <button @click="mobileMenu = !mobileMenu" 
                            class="relative p-2.5 rounded-xl transition-all duration-300"
                            :class="atTop && darkHero 
                                ? 'text-white hover:bg-white/10' 
                                : 'text-slate-700 hover:bg-slate-100'"
                            aria-label="Toggle navigation menu">
                        <svg class="h-6 w-6 sm:h-7 sm:w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileMenu" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenu" 
             x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             @click.outside="mobileMenu = false"
             class="lg:hidden bg-white border border-slate-100 mt-2 mx-3 sm:mx-4 rounded-2xl shadow-2xl shadow-black/10 overflow-hidden">
            <div class="px-4 sm:px-5 py-4 space-y-1">
                <a href="/" @click="mobileMenu = false"
                   class="flex items-center gap-3 text-slate-700 font-semibold text-sm hover:text-gitb-blue transition-all duration-300 py-3 px-4 rounded-xl {{ $currentPath === '/' ? 'bg-gitb-blue/5 !text-gitb-blue' : 'hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Beranda
                </a>
                <a href="/layanan" @click="mobileMenu = false"
                   class="flex items-center gap-3 text-slate-700 font-semibold text-sm hover:text-gitb-blue transition-all duration-300 py-3 px-4 rounded-xl {{ $currentPath === 'layanan' ? 'bg-gitb-blue/5 !text-gitb-blue' : 'hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    Layanan
                </a>
                <a href="/lowongan" @click="mobileMenu = false"
                   class="flex items-center gap-3 text-slate-700 font-semibold text-sm hover:text-gitb-blue transition-all duration-300 py-3 px-4 rounded-xl {{ str_starts_with($currentPath, 'lowongan') ? 'bg-gitb-blue/5 !text-gitb-blue' : 'hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Lowongan
                </a>
                <a href="/mitra" @click="mobileMenu = false"
                   class="flex items-center gap-3 text-slate-700 font-semibold text-sm hover:text-gitb-blue transition-all duration-300 py-3 px-4 rounded-xl {{ $currentPath === 'mitra' ? 'bg-gitb-blue/5 !text-gitb-blue' : 'hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    Mitra
                </a>
                <a href="/kontak" @click="mobileMenu = false"
                   class="flex items-center gap-3 text-slate-700 font-semibold text-sm hover:text-gitb-blue transition-all duration-300 py-3 px-4 rounded-xl {{ $currentPath === 'kontak' ? 'bg-gitb-blue/5 !text-gitb-blue' : 'hover:bg-slate-50' }}">
                    <svg class="w-5 h-5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Kontak
                </a>
            </div>
            <div class="px-4 sm:px-5 pb-5 pt-2 border-t border-slate-100">
                <a href="/admin/login" @click="mobileMenu = false"
                   class="block w-full text-center bg-gitb-blue py-3.5 rounded-xl text-white font-bold text-sm hover:bg-gitb-blue/90 transition-all">
                    Login Dashboard
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer id="footer" class="bg-slate-950 pt-32 pb-16 relative overflow-hidden">
        <!-- Tech Decoration -->
        <div class="absolute top-0 right-0 w-1/3 h-1/3 bg-gitb-blue/5 blur-[100px] rounded-full translate-x-1/2 -translate-y-1/2"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-20 mb-20 text-slate-400">
                <div class="lg:col-span-1">
                    <img src="{{ $siteLogo }}" alt="{{ $siteName }}" class="h-12 mb-8 brightness-110">
                    <p class="leading-relaxed text-sm font-medium mb-10">{{ $footerText }}</p>
                    <div class="flex space-x-5">
                        <div class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center hover:bg-gitb-blue transition-colors cursor-pointer border border-white/5">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-2.056.925-2.056 1.874v2.249h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </div>
                        <div class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center hover:bg-gitb-blue transition-colors cursor-pointer border border-white/5">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-white font-bold mb-6">Tautan Cepat</h4>
                    <ul class="space-y-4">
                        <li><a href="/" class="hover:text-gitb-yellow transition-colors">Beranda</a></li>
                        <li><a href="/lowongan" class="hover:text-gitb-yellow transition-colors">Daftar Lowongan</a></li>
                        <li><a href="/mitra" class="hover:text-gitb-yellow transition-colors">Mitra Industri</a></li>
                        <li><a href="/layanan" class="hover:text-gitb-yellow transition-colors">Layanan</a></li>
                        <li><a href="/tentang" class="hover:text-gitb-yellow transition-colors">Tentang Kami</a></li>
                        <li><a href="/kontak" class="hover:text-gitb-yellow transition-colors">Kontak</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-bold mb-6">Kontak</h4>
                    <ul class="space-y-4 text-sm">
                        <li class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-gitb-yellow mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>{{ $contactAddress }}</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-gitb-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>{{ $contactEmail }}</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-gitb-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span>{{ $contactPhone }}</span>
                        </li>
                    </ul>
                </div>

                <div class="bg-white/5 p-8 rounded-[40px] border border-white/5 relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gitb-blue/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative z-10 text-center">
                        <h4 class="text-white font-display font-black text-xl mb-6 tracking-tight">Butuh Bantuan?</h4>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\WebSetting::get('contact_whatsapp', '+6281234567890')) }}" class="block bg-gitb-yellow text-slate-900 px-6 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:scale-105 transition-transform">
                            Hubungi Admin
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-white/5 pt-10 text-center">
                <p class="text-slate-500 text-xs font-bold tracking-[0.3em] uppercase">&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</p>
            </div>
        </div>
    </footer>
    @yield('scripts')
</body>
</html>
