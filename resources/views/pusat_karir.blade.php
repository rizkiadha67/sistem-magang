@extends('layouts.public')

@section('title', 'Beranda')

@php $darkHero = false; @endphp

@section('content')
    <!-- Hero Section -->
    <div class="relative min-h-[90vh] flex items-center overflow-hidden bg-white pt-24 pb-32">
        <!-- Subtle Grid Background -->
        <div class="absolute inset-0 opacity-[0.04] pointer-events-none">
            <svg class="w-full h-full" fill="none" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0 10h100M0 30h100M0 50h100M0 70h100M0 90h100M10 0v100M30 0v100M50 0v100M70 0v100M90 0v100" stroke="#1b3a8c" stroke-width="0.05"/>
            </svg>
        </div>
        
        <!-- Decorative Gradient Orbs -->
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-[-5%] right-[-5%] w-[500px] h-[500px] bg-gitb-blue/[0.06] blur-[100px] rounded-full"></div>
            <div class="absolute bottom-[-10%] left-[-8%] w-[400px] h-[400px] bg-gitb-yellow/[0.06] blur-[100px] rounded-full"></div>
            <div class="absolute top-[40%] right-[20%] w-[200px] h-[200px] bg-gitb-red/[0.04] blur-[80px] rounded-full"></div>
        </div>

        <!-- Decorative Dots Pattern -->
        <div class="absolute top-20 left-10 opacity-10 pointer-events-none hidden lg:block">
            <div class="grid grid-cols-6 gap-4">
                <template x-data x-for="i in 24"><div class="w-1.5 h-1.5 bg-gitb-blue rounded-full"></div></template>
            </div>
        </div>
        <div class="absolute bottom-20 right-10 opacity-10 pointer-events-none hidden lg:block">
            <div class="grid grid-cols-6 gap-4">
                <template x-data x-for="i in 24"><div class="w-1.5 h-1.5 bg-gitb-yellow rounded-full"></div></template>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="animate-fade-in-up">
                    <span class="inline-block px-5 py-2 rounded-full bg-gitb-blue/5 border border-gitb-blue/10 text-gitb-blue text-xs font-bold tracking-widest uppercase mb-8">
                        Pusat Karir Global Institute
                    </span>
                    <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-slate-900 leading-[0.95] mb-10 tracking-tight">
                        {{ \App\Models\WebSetting::get('hero_title_line_1', 'Elevate Your') }} <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-gitb-blue via-indigo-500 to-gitb-red">{{ \App\Models\WebSetting::get('hero_title_accent', 'Professional') }}</span> <br>
                        {{ \App\Models\WebSetting::get('hero_title_line_2', 'Journey') }}
                    </h1>
                    <p class="text-lg text-slate-500 leading-relaxed mb-12 max-w-xl font-medium">
                        {{ \App\Models\WebSetting::get('hero_subtitle', 'Akses peluang magang eksklusif dan lowongan kerja strategis dari mitra industri terkemuka. Persiapkan karirmu bersama Global Institute.') }}
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#lowongan" class="bg-gitb-blue text-white text-center px-10 py-4 rounded-full text-base font-bold shadow-lg shadow-gitb-blue/20 hover:shadow-xl hover:shadow-gitb-blue/30 hover:scale-105 transition-all">
                            Cari Lowongan
                        </a>
                        <a href="/layanan" class="bg-white border border-slate-200 text-slate-700 text-center hover:border-gitb-blue hover:text-gitb-blue px-10 py-4 rounded-full text-base font-bold transition-all">
                            Layanan Karir
                        </a>
                    </div>
                </div>

                <!-- Stats Cards Group -->
                <div class="hidden lg:grid grid-cols-2 gap-8 relative">
                    <!-- Decorative Corner Lines -->
                    <div class="absolute -top-10 -left-10 w-32 h-32 border-t-2 border-l-2 border-gitb-blue/10 rounded-tl-3xl"></div>
                    <div class="absolute -bottom-10 -right-10 w-32 h-32 border-b-2 border-r-2 border-gitb-yellow/15 rounded-br-3xl"></div>

                    <div class="group bg-white border border-slate-100 p-10 rounded-[40px] hover:shadow-xl hover:shadow-gitb-blue/5 transition-all duration-500 hover:-translate-y-3">
                        <div class="w-14 h-14 bg-gitb-blue/10 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-gitb-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <h4 class="text-5xl font-black text-slate-900 mb-2 tracking-tighter">{{ $stats['lowongan_count'] }}+</h4>
                        <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">Lowongan Aktif</p>
                    </div>

                    <div class="group bg-white border border-slate-100 p-10 rounded-[40px] hover:shadow-xl hover:shadow-gitb-red/5 transition-all duration-500 hover:-translate-y-3 mt-16">
                        <div class="w-14 h-14 bg-gitb-red/10 rounded-2xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-gitb-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <h4 class="text-5xl font-black text-slate-900 mb-2 tracking-tighter">{{ $stats['mitra_count'] }}+</h4>
                        <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">Mitra Industri</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section (Layanan) -->
    <section id="layanan" class="py-32 bg-slate-50/80 relative overflow-hidden">
        <!-- Subtle Background Decorations -->
        <div class="absolute top-0 left-0 w-full h-full pointer-events-none opacity-40">
            <div class="absolute top-[-10%] left-[-5%] w-[30%] h-[30%] bg-gitb-blue/5 rounded-full blur-[100px]"></div>
            <div class="absolute bottom-[-10%] right-[-5%] w-[30%] h-[30%] bg-gitb-yellow/5 rounded-full blur-[100px]"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-20">
                <span class="text-gitb-blue font-bold text-sm tracking-[0.4em] uppercase mb-4 inline-block">
                    {{ \App\Models\WebSetting::get('beranda_layanan_label', 'OPTIMALKAN POTENSIMU') }}
                </span>
                <h3 class="text-4xl md:text-6xl font-black text-slate-900 leading-tight">
                    {{ \App\Models\WebSetting::get('beranda_layanan_title', 'Layanan Pusat Karir') }}
                </h3>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <!-- Layanan 1: Penempatan Magang -->
                <div class="group relative p-12 rounded-[50px] bg-slate-50 border border-slate-100 transition-all duration-500 hover:bg-white hover:shadow-[0_40px_80px_-20px_rgba(27,58,140,0.12)] hover:-translate-y-3 overflow-hidden">
                    <!-- Card Ornament -->
                    <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/2 w-40 h-40 bg-gitb-blue/5 rounded-full blur-3xl group-hover:bg-gitb-blue/10 transition-colors"></div>
                    
                    <div class="relative z-10">
                        <div class="w-20 h-20 bg-white rounded-[28px] flex items-center justify-center mb-10 shadow-sm border border-slate-50 group-hover:bg-gitb-blue transition-all duration-500 group-hover:scale-110 group-hover:rotate-6">
                            <svg class="w-10 h-10 text-gitb-blue group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <h4 class="text-2xl font-black text-slate-900 mb-6 font-display">{{ \App\Models\WebSetting::get('beranda_layanan1_title', 'Penempatan Magang') }}</h4>
                        <p class="text-slate-500 leading-relaxed mb-8 text-lg font-medium">{{ \App\Models\WebSetting::get('beranda_layanan1_desc', 'Fasilitas eksklusif bagi mahasiswa untuk mendapatkan penempatan magang resmi di perusahaan mitra strategis sesuai kompetensi.') }}</p>
                        <div class="flex flex-wrap gap-4">
                            <a href="/admin/login" class="inline-flex items-center gap-2 text-gitb-blue font-bold group/link">
                                {{ \App\Models\WebSetting::get('beranda_layanan1_cta', 'Daftar Sekarang') }}
                                <svg class="w-5 h-5 group-hover/link:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                            <a href="/layanan" class="inline-flex items-center gap-2 text-slate-400 font-bold hover:text-gitb-blue transition-colors text-sm">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Layanan 2: Bimbingan Karir -->
                <div class="group relative p-12 rounded-[50px] bg-slate-50 border border-slate-100 transition-all duration-500 hover:bg-white hover:shadow-[0_40px_80px_-20px_rgba(27,58,140,0.12)] hover:-translate-y-3 overflow-hidden">
                    <!-- Card Ornament -->
                    <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/2 w-40 h-40 bg-gitb-red/5 rounded-full blur-3xl group-hover:bg-gitb-red/10 transition-colors"></div>
                    
                    <div class="relative z-10">
                        <div class="w-20 h-20 bg-white rounded-[28px] flex items-center justify-center mb-10 shadow-sm border border-slate-50 group-hover:bg-gitb-red transition-all duration-500 group-hover:scale-110 group-hover:rotate-6">
                            <svg class="w-10 h-10 text-gitb-red group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.168.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.168.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <h4 class="text-2xl font-black text-slate-900 mb-6 font-display">{{ \App\Models\WebSetting::get('beranda_layanan2_title', 'Bimbingan Karir') }}</h4>
                        <p class="text-slate-500 leading-relaxed mb-8 text-lg font-medium">{{ \App\Models\WebSetting::get('beranda_layanan2_desc', 'Konsultasi personal untuk merancang peta karir masa depan, persiapan interview, dan pengembangan soft skills profesional.') }}</p>
                        <div class="flex flex-wrap gap-4">
                            <a href="/admin/login" class="inline-flex items-center gap-2 text-gitb-red font-bold group/link">
                                {{ \App\Models\WebSetting::get('beranda_layanan2_cta', 'Konsultasi Gratis') }}
                                <svg class="w-5 h-5 group-hover/link:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                            <a href="/layanan" class="inline-flex items-center gap-2 text-slate-400 font-bold hover:text-gitb-red transition-colors text-sm">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Layanan 3: Review CV & Portofolio -->
                <div class="group relative p-12 rounded-[50px] bg-slate-50 border border-slate-100 transition-all duration-500 hover:bg-white hover:shadow-[0_40px_80px_-20px_rgba(27,58,140,0.12)] hover:-translate-y-3 overflow-hidden">
                    <!-- Card Ornament -->
                    <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/2 w-40 h-40 bg-gitb-yellow/5 rounded-full blur-3xl group-hover:bg-gitb-yellow/10 transition-colors"></div>
                    
                    <div class="relative z-10">
                        <div class="w-20 h-20 bg-white rounded-[28px] flex items-center justify-center mb-10 shadow-sm border border-slate-50 group-hover:bg-gitb-yellow transition-all duration-500 group-hover:scale-110 group-hover:rotate-6">
                            <svg class="w-10 h-10 text-gitb-yellow group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4.879-4.879m0 0a3 3 0 104.243-4.242 3 3 0 00-4.243 4.242z"/></svg>
                        </div>
                        <h4 class="text-2xl font-black text-slate-900 mb-6 font-display">{{ \App\Models\WebSetting::get('beranda_layanan3_title', 'Review CV & Portofolio') }}</h4>
                        <p class="text-slate-500 leading-relaxed mb-8 text-lg font-medium">{{ \App\Models\WebSetting::get('beranda_layanan3_desc', 'Bedah CV secara profesional agar lolos seleksi ATS dan pembuatan portofolio digital yang menarik bagi recruiter industri.') }}</p>
                        <div class="flex flex-wrap gap-4">
                            <a href="/admin/login" class="inline-flex items-center gap-2 text-gitb-yellow font-bold group/link">
                                {{ \App\Models\WebSetting::get('beranda_layanan3_cta', 'Review Sekarang') }}
                                <svg class="w-5 h-5 group-hover/link:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                            <a href="/layanan" class="inline-flex items-center gap-2 text-slate-400 font-bold hover:text-gitb-yellow transition-colors text-sm">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mitra Section -->
    <section class="py-32 bg-white relative overflow-hidden border-t border-slate-100">
        <!-- Tech Decorative Background -->
        <div class="absolute inset-0 opacity-[0.03] pointer-events-none">
            <svg class="w-full h-full" fill="none" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0 20h100M0 40h100M0 60h100M0 80h100" stroke="currentColor" stroke-width="0.05"/>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col md:flex-row items-center justify-between mb-20 gap-10">
                <div class="max-w-2xl text-center md:text-left">
                    <span class="text-gitb-blue font-bold text-sm tracking-[0.4em] uppercase mb-4 inline-block">{{ \App\Models\WebSetting::get('beranda_mitra_label', 'MITRA INDUSTRI') }}</span>
                    <h3 class="text-4xl md:text-6xl font-black text-slate-900 leading-tight">{{ \App\Models\WebSetting::get('beranda_mitra_title', 'Dipercaya oleh Global Partners') }}</h3>
                </div>
                <a href="/mitra" class="group flex items-center gap-4 bg-slate-900 text-white px-10 py-5 rounded-full font-black text-sm uppercase tracking-widest hover:bg-gitb-blue transition-all shadow-xl">
                    {{ \App\Models\WebSetting::get('beranda_mitra_cta', 'Lihat Seluruh Mitra') }}
                    <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
            
            <!-- Logo Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-8">
                @foreach($mitras as $mitra)
                <div class="group bg-white p-10 rounded-[40px] border border-slate-100 shadow-sm flex items-center justify-center grayscale hover:grayscale-0 transition-all hover:scale-105 hover:shadow-[0_20px_40px_-10px_rgba(27,58,140,0.1)] relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-gitb-blue/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <span class="text-slate-900 font-black text-lg text-center relative z-10">{{ $mitra->nama_perusahaan }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Job Section -->
    <section id="lowongan" class="py-32 bg-slate-50" x-data="{ activeTab: 'magang' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center md:items-end mb-20 gap-10">
                <div class="max-w-2xl text-center md:text-left">
                    <span class="text-gitb-blue font-bold text-sm tracking-[0.4em] uppercase mb-4 inline-block">{{ \App\Models\WebSetting::get('beranda_lowongan_label', 'TEMUKAN PELUANG') }}</span>
                    <h3 class="text-4xl md:text-6xl font-black text-slate-900 leading-tight">{{ \App\Models\WebSetting::get('beranda_lowongan_title', 'Lowongan Magang & Kerja') }}</h3>
                </div>
                
                <!-- Category Tabs (Sleek Capsule Style) -->
                <div class="flex p-2 bg-white rounded-full border border-slate-200 shadow-sm backdrop-blur-sm">
                    <button 
                        @click="activeTab = 'magang'" 
                        :class="activeTab === 'magang' ? 'bg-gitb-yellow text-slate-900 shadow-md' : 'text-slate-500 hover:text-gitb-blue'"
                        class="px-10 py-3.5 rounded-full font-black text-sm uppercase tracking-widest transition-all duration-500 flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-current"></div>
                        Magang
                    </button>
                    <button 
                        @click="activeTab = 'kerja'" 
                        :class="activeTab === 'kerja' ? 'bg-gitb-blue text-white shadow-md' : 'text-slate-500 hover:text-gitb-blue'"
                        class="px-10 py-3.5 rounded-full font-black text-sm uppercase tracking-widest transition-all duration-500 flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-current"></div>
                        Kerja
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 mb-20 min-h-[400px]">
                @foreach($lowongans as $job)
                <div 
                    x-show="activeTab === '{{ $job->kategori }}'"
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 translate-y-10 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    class="bg-white rounded-[50px] p-10 border border-slate-100 shadow-sm hover:shadow-[0_40px_80px_-20px_rgba(27,58,140,0.12)] transition-all duration-500 group relative overflow-hidden">
                    
                    <!-- Tech Ornaments -->
                    <div class="absolute inset-0 opacity-[0.03] pointer-events-none group-hover:opacity-[0.06] transition-opacity">
                        <svg class="w-full h-full" fill="none" viewBox="0 0 100 100" preserveAspectRatio="none">
                            <path d="M0 10h100M0 30h100M0 50h100M0 70h100M0 90h100M10 0v100M30 0v100M50 0v100M70 0v100M90 0v100" stroke="currentColor" stroke-width="0.1"/>
                        </svg>
                    </div>
                    <!-- Circuit-like accent -->
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-gitb-blue/5 rounded-full blur-3xl group-hover:bg-gitb-blue/10 transition-all duration-500"></div>
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                        <svg class="w-20 h-20 text-gitb-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                    </div>
                    
                    <div class="relative z-10 flex flex-col h-full">
                        <!-- Card Header -->
                        <div class="flex justify-between items-start mb-8">
                            <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center border border-slate-100 group-hover:bg-white group-hover:scale-110 transition-all duration-500 shadow-sm overflow-hidden">
                                @if($job->mitra && $job->mitra->logo)
                                    <img src="{{ $job->mitra->logo }}" alt="Logo" class="w-10 h-10 object-contain">
                                @else
                                    <span class="text-gitb-blue font-black text-xl">{{ substr($job->mitra->nama_perusahaan ?? 'G', 0, 1) }}</span>
                                @endif
                            </div>
                            <div class="px-5 py-1.5 rounded-full bg-gitb-blue text-white text-[10px] font-black uppercase tracking-[0.2em] flex items-center gap-2 shadow-sm">
                                <div class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></div>
                                {{ $job->kategori }}
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="flex-grow">
                            <h4 class="text-2xl font-black text-slate-900 group-hover:text-gitb-blue transition-colors mb-2 leading-tight">
                                {{ $job->posisi }}
                            </h4>
                            <p class="text-slate-400 font-bold text-sm mb-6 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-7h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                {{ $job->mitra->nama_perusahaan ?? 'Global Institute' }}
                            </p>
                            
                            <div class="flex flex-wrap gap-3 mb-8">
                                <div class="px-4 py-1.5 rounded-lg bg-slate-50 text-slate-500 text-xs font-bold border border-slate-100 flex items-center gap-2">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ $job->lokasi ?? 'Tangerang' }}
                                </div>
                                <div class="px-4 py-1.5 rounded-lg bg-slate-50 text-slate-500 text-xs font-bold border border-slate-100 flex items-center gap-2">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $job->tipe_kerja ?? 'Full-time' }}
                                </div>
                            </div>
                        </div>

                        <!-- Footer Link -->
                        <div class="pt-8 border-t border-slate-50">
                            <a href="/lowongan/{{ $job->id }}" class="flex items-center justify-between text-slate-900 group/btn">
                                <span class="font-black text-sm uppercase tracking-widest group-hover/btn:text-gitb-blue transition-colors">Lihat Detail</span>
                                <div class="w-10 h-10 rounded-full bg-slate-900 flex items-center justify-center text-white group-hover/btn:bg-gitb-blue group-hover/btn:translate-x-2 transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center">
                <a href="/lowongan" class="inline-flex items-center gap-4 bg-slate-900 text-white px-12 py-5 rounded-full text-lg font-black hover:bg-gitb-blue transition-all shadow-xl hover:shadow-gitb-blue/20">
                    {{ \App\Models\WebSetting::get('beranda_lowongan_cta', 'Lihat Semua Peluang') }}
                    <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section id="testimoni" class="py-32 bg-slate-900 overflow-hidden relative" 
        x-data="{ 
            active: 0, 
            count: {{ count($testimonials) }},
            autoplayInterval: null,
            next() { this.active = (this.active + 1) % this.count },
            prev() { this.active = (this.active - 1 + this.count) % this.count },
            goTo(i) { this.active = i; this.resetAutoplay() },
            resetAutoplay() {
                clearInterval(this.autoplayInterval);
                this.autoplayInterval = setInterval(() => { this.next() }, 5000);
            },
            init() { this.autoplayInterval = setInterval(() => { this.next() }, 5000) }
        }">
        <!-- Abstract Background Ornaments -->
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-[20%] left-[-10%] w-[40%] h-[40%] bg-gitb-blue/20 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-[10%] right-[-5%] w-[30%] h-[30%] bg-gitb-red/10 rounded-full blur-[100px]"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-20 lg:mb-24">
                <span class="text-gitb-yellow font-bold text-sm tracking-[0.3em] uppercase mb-6 inline-block">
                    {{ \App\Models\WebSetting::get('beranda_testimoni_label', 'SUARA ALUMNI & MAHASISWA') }}
                </span>
                <h3 class="text-4xl md:text-6xl font-black text-white leading-tight">
                    {{ \App\Models\WebSetting::get('beranda_testimoni_title', 'Apa Kata Mereka?') }}
                </h3>
                <div class="h-1.5 w-24 bg-gitb-yellow mx-auto mt-8 rounded-full"></div>
            </div>

            <!-- Peek Carousel: Full on mobile, 1/3 | Full | 1/3 on desktop -->
            <div class="relative">
                <!-- Carousel Track -->
                <div class="overflow-hidden">
                    <div class="flex transition-all duration-700 ease-out items-center"
                        :style="window.innerWidth >= 1024 
                            ? `transform: translateX(calc(-${active * 60}% + 20%))` 
                            : `transform: translateX(-${active * 100}%)`">
                        @foreach($testimonials as $index => $t)
                        <div class="flex-shrink-0 px-2 lg:px-4 transition-all duration-700 w-full lg:w-[60%]"
                            :class="active === {{ $index }} ? 'opacity-100 scale-100' : 'lg:opacity-40 lg:scale-90 opacity-100 scale-100'">
                            <div class="group relative p-10 lg:p-12 rounded-[40px] lg:rounded-[50px] border backdrop-blur-xl transition-all duration-500 shadow-2xl"
                                :class="active === {{ $index }} ? 'bg-white/10 border-white/20' : 'bg-white/5 border-white/10'">
                                <!-- Quote Icon -->
                                <div class="absolute top-8 right-10 lg:top-10 lg:right-12 text-gitb-yellow/20">
                                    <svg class="w-12 h-12 lg:w-16 lg:h-16" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H16.017C14.9124 8 14.017 7.10457 14.017 6V5C14.017 3.89543 14.9124 3 16.017 3H19.017C21.2261 3 23.017 4.79086 23.017 7V15C23.017 18.3137 20.3307 21 17.017 21H14.017ZM1.017 21L1.017 18C1.017 16.8954 1.91243 16 3.017 16H6.017C6.56928 16 7.017 15.5523 7.017 15V9C7.017 8.44772 6.56928 8 6.017 8H3.017C1.91243 8 1.017 7.10457 1.017 6V5C1.017 3.89543 1.91243 3 3.017 3H6.017C8.22614 3 10.017 4.79086 10.017 7V15C10.017 18.3137 7.33071 21 4.017 21H1.017Z"/></svg>
                                </div>

                                <div class="mb-10 lg:mb-12 relative flex items-center gap-5 lg:gap-6">
                                    <div class="w-16 h-16 lg:w-20 lg:h-20 bg-gradient-to-br from-gitb-blue to-indigo-600 rounded-2xl flex items-center justify-center font-black text-white text-2xl lg:text-3xl shadow-lg border border-white/10 transition-transform"
                                        :class="active === {{ $index }} ? 'group-hover:rotate-6' : ''">
                                        {{ substr($t->nama, 0, 1) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-xl lg:text-2xl text-white mb-1">{{ $t->nama }}</h4>
                                        <p class="text-blue-300/80 text-xs lg:text-sm font-medium tracking-widest uppercase">{{ $t->posisi }}</p>
                                        <p class="text-gitb-yellow text-xs lg:text-sm font-bold opacity-80">{{ $t->perusahaan_magang }}</p>
                                    </div>
                                </div>

                                <div class="relative">
                                    <p class="text-lg lg:text-2xl leading-relaxed text-slate-100 font-medium italic">
                                        "{{ $t->kutipan }}"
                                    </p>
                                </div>
                                
                                <!-- Decorative line -->
                                <div class="mt-10 lg:mt-12 h-1.5 w-24 bg-gradient-to-r from-gitb-blue to-gitb-yellow rounded-full"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Prev/Next Arrow Buttons -->
                <button @click="prev(); resetAutoplay()" class="absolute left-0 lg:-left-6 top-1/2 -translate-y-1/2 z-20 w-12 h-12 lg:w-14 lg:h-14 rounded-full bg-white/10 border border-white/20 backdrop-blur-xl flex items-center justify-center text-white hover:bg-gitb-blue hover:border-gitb-blue transition-all duration-300 shadow-xl">
                    <svg class="w-5 h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button @click="next(); resetAutoplay()" class="absolute right-0 lg:-right-6 top-1/2 -translate-y-1/2 z-20 w-12 h-12 lg:w-14 lg:h-14 rounded-full bg-white/10 border border-white/20 backdrop-blur-xl flex items-center justify-center text-white hover:bg-gitb-blue hover:border-gitb-blue transition-all duration-300 shadow-xl">
                    <svg class="w-5 h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>

                <!-- Navigation Dots -->
                <div class="flex justify-center items-center gap-3 mt-12">
                    <template x-for="(item, index) in count" :key="index">
                        <button 
                            @click="goTo(index)"
                            :class="active === index ? 'w-10 bg-gitb-yellow' : 'w-3 bg-white/20 hover:bg-white/40'"
                            class="h-3 rounded-full transition-all duration-500">
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-[50px] p-12 lg:p-24 overflow-hidden text-center shadow-2xl bg-slate-900">
                <!-- Premium Mesh Gradient Background -->
                <div class="absolute inset-0 opacity-40 pointer-events-none">
                    <div class="absolute top-[-20%] left-[-10%] w-[60%] h-[60%] bg-gitb-blue rounded-full blur-[120px]"></div>
                    <div class="absolute bottom-[-20%] right-[-10%] w-[60%] h-[60%] bg-indigo-600 rounded-full blur-[120px]"></div>
                    <div class="absolute top-[20%] right-[10%] w-[30%] h-[30%] bg-gitb-red/20 rounded-full blur-[100px]"></div>
                </div>
                
                <!-- Subtle Grid Pattern -->
                <div class="absolute inset-0 opacity-[0.03] bg-[url('https://www.transparenttextures.com/patterns/grid-me.png')] pointer-events-none"></div>

                <div class="relative z-10 max-w-3xl mx-auto">
                    <h2 class="text-4xl md:text-6xl font-black text-white mb-8 leading-tight tracking-tight">
                        {{ \App\Models\WebSetting::get('beranda_cta_title', 'Siap Memulai Karir Cemerlangmu?') }}
                    </h2>
                    <p class="text-xl text-slate-300 mb-12 leading-relaxed">
                        {{ \App\Models\WebSetting::get('beranda_cta_desc', 'Daftarkan dirimu sekarang dan akses ratusan peluang magang di perusahaan impian bersama Global Institute Pusat Karir.') }}
                    </p>
                    <div class="flex flex-col sm:flex-row gap-6 justify-center">
                        <a href="/admin/login" class="bg-gitb-yellow text-slate-900 px-12 py-5 rounded-full text-xl font-black hover:scale-105 transition-all shadow-[0_20px_40px_-10px_rgba(245,166,35,0.4)]">
                            {{ \App\Models\WebSetting::get('beranda_cta_btn1_text', 'Daftar Mahasiswa') }}
                        </a>
                        <a href="/admin/login" class="bg-white/5 border border-white/10 text-white px-12 py-5 rounded-full text-xl font-black hover:bg-white/10 transition-all backdrop-blur-md">
                            {{ \App\Models\WebSetting::get('beranda_cta_btn2_text', 'Portal Mitra') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
