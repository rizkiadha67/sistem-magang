@extends('layouts.public')

@section('title', 'Layanan Karir')

@section('content')
    <!-- Header -->
    <div class="bg-slate-900 pt-40 pb-56 relative overflow-hidden">
        <!-- Tech Grid Background -->
        <div class="absolute inset-0 opacity-[0.05] pointer-events-none">
            <svg class="w-full h-full" fill="none" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0 10h100M0 30h100M0 50h100M0 70h100M0 90h100M10 0v100M30 0v100M50 0v100M70 0v100M90 0v100" stroke="white" stroke-width="0.05"/>
            </svg>
        </div>
        <!-- Dual Mesh Blurs -->
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-0 right-0 w-1/2 h-1/2 bg-gitb-blue/20 blur-[150px] rounded-full translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 left-0 w-1/3 h-1/3 bg-gitb-red/10 blur-[120px] rounded-full -translate-x-1/3 translate-y-1/3"></div>
        </div>
        
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center animate-fade-in-up">
            <span class="inline-block px-5 py-2 rounded-full bg-white/5 border border-white/10 text-gitb-yellow text-[10px] font-black tracking-[0.4em] uppercase mb-8">
                {{ \App\Models\WebSetting::get('layanan_badge', 'PREMIUM SERVICES') }}
            </span>
            <h1 class="text-5xl md:text-7xl font-black text-white leading-tight mb-8 tracking-tight">{{ \App\Models\WebSetting::get('layanan_title_1', 'Layanan Eksklusif') }} <br> <span class="text-gitb-blue">{{ \App\Models\WebSetting::get('layanan_title_2', 'Pusat Karir') }}</span></h1>
            <p class="text-xl text-slate-400 font-bold max-w-2xl mx-auto leading-relaxed">{{ \App\Models\WebSetting::get('layanan_summary', 'Kami menyediakan ekosistem pendukung yang komprehensif untuk mendampingi setiap langkah perjalanan karir profesional mahasiswa.') }}</p>
        </div>
    </div>

    <!-- Features Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-40 pb-32 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Service 1: Penempatan Magang -->
            <div class="bg-white/95 backdrop-blur-2xl rounded-[50px] p-12 border border-white/20 shadow-2xl group hover:-translate-y-4 transition-all duration-500 relative overflow-hidden">
                <!-- Ornament -->
                <div class="absolute top-0 right-0 p-8 opacity-[0.03] group-hover:opacity-[0.08] transition-opacity">
                    <svg class="w-32 h-32 text-gitb-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                
                <div class="relative z-10">
                    <div class="w-20 h-20 bg-gitb-blue rounded-[28px] flex items-center justify-center mb-10 shadow-lg shadow-gitb-blue/20 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-3xl font-black text-slate-900 mb-6">{{ \App\Models\WebSetting::get('layanan_item1_title', 'Penempatan Magang') }}</h3>
                    <p class="text-slate-500 text-lg font-medium leading-relaxed mb-8">{{ \App\Models\WebSetting::get('layanan_item1_desc', 'Akses eksklusif ke berbagai posisi magang strategis di perusahaan mitra terkemuka yang disesuaikan dengan kompetensi dan passion mahasiswa.') }}</p>
                    <ul class="space-y-4 mb-10 text-slate-600 font-bold">
                        @foreach(explode("\n", \App\Models\WebSetting::get('layanan_item1_points', "Koneksi 300+ Mitra Industri\nSinkronisasi Kurikulum & Industri\nPendampingan Administrasi Full")) as $point)
                        @if(trim($point))
                        <li class="flex items-center gap-3">
                            <div class="w-2 h-2 bg-gitb-blue rounded-full"></div>
                            {{ trim($point) }}
                        </li>
                        @endif
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Service 2: Bimbingan Karir -->
            <div class="bg-white/95 backdrop-blur-2xl rounded-[50px] p-12 border border-white/20 shadow-2xl group hover:-translate-y-4 transition-all duration-500 relative overflow-hidden">
                <!-- Ornament -->
                <div class="absolute top-0 right-0 p-8 opacity-[0.03] group-hover:opacity-[0.08] transition-opacity">
                    <svg class="w-32 h-32 text-gitb-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.168.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                
                <div class="relative z-10">
                    <div class="w-20 h-20 bg-gitb-red rounded-[28px] flex items-center justify-center mb-10 shadow-lg shadow-gitb-red/20 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.168.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <h3 class="text-3xl font-black text-slate-900 mb-6">{{ \App\Models\WebSetting::get('layanan_item2_title', 'Bimbingan Karir') }}</h3>
                    <p class="text-slate-500 text-lg font-medium leading-relaxed mb-8">{{ \App\Models\WebSetting::get('layanan_item2_desc', 'Konsultasi personal dengan para mentor berpengalaman untuk merancang peta jalan karir, persiapan mental, dan etika profesional.') }}</p>
                    <ul class="space-y-4 mb-10 text-slate-600 font-bold">
                        @foreach(explode("\n", \App\Models\WebSetting::get('layanan_item2_points', "One-on-One Mentoring\nMock Interview Session\nCareer Interest Discovery")) as $point)
                        @if(trim($point))
                        <li class="flex items-center gap-3">
                            <div class="w-2 h-2 bg-gitb-red rounded-full"></div>
                            {{ trim($point) }}
                        </li>
                        @endif
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Service 3: Review CV & Portofolio -->
            <div class="bg-white/95 backdrop-blur-2xl rounded-[50px] p-12 border border-white/20 shadow-2xl group hover:-translate-y-4 transition-all duration-500 relative overflow-hidden">
                <!-- Ornament -->
                <div class="absolute top-0 right-0 p-8 opacity-[0.03] group-hover:opacity-[0.08] transition-opacity">
                    <svg class="w-32 h-32 text-gitb-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4.879-4.879m0 0a3 3 0 104.243-4.242 3 3 0 00-4.243 4.242z"/>
                    </svg>
                </div>
                
                <div class="relative z-10">
                    <div class="w-20 h-20 bg-gitb-yellow rounded-[28px] flex items-center justify-center mb-10 shadow-lg shadow-gitb-yellow/20 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                        <svg class="w-10 h-10 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4.879-4.879m0 0a3 3 0 104.243-4.242 3 3 0 00-4.243 4.242z"/></svg>
                    </div>
                    <h3 class="text-3xl font-black text-slate-900 mb-6">{{ \App\Models\WebSetting::get('layanan_item3_title', 'Review CV & Porto') }}</h3>
                    <p class="text-slate-500 text-lg font-medium leading-relaxed mb-8">{{ \App\Models\WebSetting::get('layanan_item3_desc', 'Optimalisasi profil profesional mahasiswa agar lolos sistem filter algoritma (ATS) dan menarik perhatian perekrut industri.') }}</p>
                    <ul class="space-y-4 mb-10 text-slate-600 font-bold">
                        @foreach(explode("\n", \App\Models\WebSetting::get('layanan_item3_points', "ATS-Friendly CV Workshop\nDigital Portfolio Shredding\nLinkedIn Profile Branding")) as $point)
                        @if(trim($point))
                        <li class="flex items-center gap-3">
                            <div class="w-2 h-2 bg-gitb-yellow rounded-full"></div>
                            {{ trim($point) }}
                        </li>
                        @endif
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <!-- Detail Content Section -->
        <div class="mt-32 space-y-32">
            <!-- Detailed Row 1 -->
            <div class="flex flex-col lg:flex-row items-center gap-20">
                <div class="lg:w-1/2">
                    <span class="text-gitb-blue font-black text-sm tracking-[0.4em] uppercase mb-6 block">{{ \App\Models\WebSetting::get('layanan_collab_badge', 'KOLABORASI STRATEGIS') }}</span>
                    <h2 class="text-4xl md:text-5xl font-black text-slate-900 leading-tight mb-8">{{ \App\Models\WebSetting::get('layanan_collab_title1', 'Membangun Jembatan Menuju') }} <span class="text-gitb-blue">{{ \App\Models\WebSetting::get('layanan_collab_title2', 'Dunia Profesional') }}</span></h2>
                    <p class="text-xl text-slate-600 leading-relaxed font-medium mb-10">{{ \App\Models\WebSetting::get('layanan_collab_desc', 'Kami tidak hanya memberikan informasi lowongan, namun membangun ekosistem dimana mahasiswa dipersiapkan secara teknis dan mental sebelum diterjunkan ke industri.') }}</p>
                    <div class="grid grid-cols-2 gap-8 mb-12">
                        <div>
                            <p class="text-4xl font-black text-gitb-blue mb-2">{{ \App\Models\WebSetting::get('layanan_collab_stat1_value', '95%') }}</p>
                            <p class="text-slate-500 font-bold uppercase tracking-widest text-xs">{{ \App\Models\WebSetting::get('layanan_collab_stat1_label', 'Penempatan Magang') }}</p>
                        </div>
                        <div>
                            <p class="text-4xl font-black text-gitb-red mb-2">{{ \App\Models\WebSetting::get('layanan_collab_stat2_value', '500+') }}</p>
                            <p class="text-slate-500 font-bold uppercase tracking-widest text-xs">{{ \App\Models\WebSetting::get('layanan_collab_stat2_label', 'Alumni Sukses') }}</p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 relative">
                    <div class="aspect-video bg-slate-900 rounded-[60px] relative overflow-hidden shadow-2xl">
                        <!-- Tech Ornaments Inside "Placeholder" Area -->
                        <div class="absolute inset-0 opacity-[0.05]">
                            <svg class="w-full h-full" fill="none" viewBox="0 0 100 100" preserveAspectRatio="none">
                                <path d="M0 20h100M0 40h100M0 60h100M0 80h100M20 0v100M40 0v100M60 0v100M80 0v100" stroke="white" stroke-width="0.1"/>
                            </svg>
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center p-12 text-center">
                            <h4 class="text-white text-3xl font-black italic opacity-20 capitalize">{{ \App\Models\WebSetting::get('layanan_collab_video_text', 'Transformasi Karir Dimulai Dari Sini') }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Call to Action Card -->
            <div class="bg-slate-900 rounded-[80px] p-12 lg:p-24 relative overflow-hidden text-center shadow-2xl">
                <!-- Abstract Background -->
                <div class="absolute inset-0 opacity-40 pointer-events-none">
                    <div class="absolute top-[-20%] left-[-10%] w-[60%] h-[60%] bg-gitb-blue rounded-full blur-[120px]"></div>
                    <div class="absolute bottom-[-20%] right-[-10%] w-[60%] h-[60%] bg-indigo-600 rounded-full blur-[120px]"></div>
                </div>
                
                <div class="relative z-10 max-w-3xl mx-auto">
                    <h2 class="text-4xl md:text-6xl font-black text-white mb-8 leading-tight tracking-tight">
                        {{ \App\Models\WebSetting::get('layanan_cta_title1', 'Siap Mengoptimalkan') }} <span class="text-gitb-yellow">{{ \App\Models\WebSetting::get('layanan_cta_title2', 'Karirmu?') }}</span>
                    </h2>
                    <p class="text-xl text-slate-300 mb-12 leading-relaxed">
                        {{ \App\Models\WebSetting::get('layanan_cta_desc', 'Daftarkan dirimu sekarang dan akses dashboard pusat karir untuk memulai perjalanan profesionalmu bersama kami.') }}
                    </p>
                    <div class="flex flex-col sm:flex-row gap-6 justify-center">
                        <a href="/admin/login" class="bg-gitb-yellow text-slate-900 px-12 py-5 rounded-full text-xl font-black hover:scale-105 transition-all shadow-[0_20px_40px_-10px_rgba(245,166,35,0.4)]">
                            {{ \App\Models\WebSetting::get('layanan_cta_btn1_text', 'Mulai Sekarang') }}
                        </a>
                        <a href="#footer" class="bg-white/5 border border-white/10 text-white px-12 py-5 rounded-full text-xl font-black hover:bg-white/10 transition-all backdrop-blur-md">
                            {{ \App\Models\WebSetting::get('layanan_cta_btn2_text', 'Konsultasi Dulu') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
