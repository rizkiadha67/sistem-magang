@extends('layouts.public')

@section('title', 'Daftar Lowongan')

@section('content')
    <!-- Header -->
    <div class="bg-slate-900 py-32 text-white relative overflow-hidden">
        <!-- Tech Grid Background -->
        <div class="absolute inset-0 opacity-[0.05] pointer-events-none">
            <svg class="w-full h-full" fill="none" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0 10h100M0 30h100M0 50h100M0 70h100M0 90h100M10 0v100M30 0v100M50 0v100M70 0v100M90 0v100" stroke="white" stroke-width="0.05"/>
            </svg>
        </div>
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-0 right-0 w-1/2 h-full bg-gitb-blue/20 blur-[150px] rounded-full translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-1/2 h-1/2 bg-gitb-red/10 blur-[120px] rounded-full -translate-x-1/2 translate-y-1/2"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <span class="inline-block px-5 py-2 rounded-full bg-white/5 border border-white/10 text-gitb-yellow text-[10px] font-black tracking-[0.4em] uppercase mb-8">
                EXPLORE OPPORTUNITIES
            </span>
            <h1 class="text-5xl md:text-7xl font-black mb-6 tracking-tight">Temukan Karir <span class="text-gitb-blue">Impianmu</span></h1>
            <p class="text-xl text-slate-400 max-w-2xl font-medium leading-relaxed">Jelajahi berbagai peluang magang dan kerja dari mitra industri terbaik Global Institute.</p>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 mb-24 relative z-20" x-data="{ 
        search: '{{ request('search') }}',
        kategori: '{{ request('kategori', 'semua') }}'
    }">
        <div class="bg-white/80 backdrop-blur-2xl p-8 rounded-[40px] shadow-[0_40px_80px_-20px_rgba(0,0,0,0.1)] border border-white/20">
            <form action="{{ route('lowongan.index') }}" method="GET" class="flex flex-col lg:flex-row gap-8 items-center">
                <!-- Capsule Tabs (Sleek) -->
                <div class="flex p-1.5 bg-slate-100 rounded-full border border-slate-200 w-full lg:w-auto shadow-inner">
                    <button type="button" @click="kategori = 'semua'; $nextTick(() => $el.closest('form').submit())" :class="kategori === 'semua' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'" class="px-8 py-3 rounded-full font-black text-xs uppercase tracking-widest transition-all transition-all duration-300 flex-grow lg:flex-none">Semua</button>
                    <button type="button" @click="kategori = 'magang'; $nextTick(() => $el.closest('form').submit())" :class="kategori === 'magang' ? 'bg-gitb-yellow text-slate-900 shadow-sm' : 'text-slate-500'" class="px-8 py-3 rounded-full font-black text-xs uppercase tracking-widest transition-all duration-300 flex-grow lg:flex-none">Magang</button>
                    <button type="button" @click="kategori = 'kerja'; $nextTick(() => $el.closest('form').submit())" :class="kategori === 'kerja' ? 'bg-gitb-blue text-white shadow-sm' : 'text-slate-500'" class="px-8 py-3 rounded-full font-black text-xs uppercase tracking-widest transition-all duration-300 flex-grow lg:flex-none">Kerja</button>
                    <input type="hidden" name="kategori" :value="kategori">
                </div>

                <div class="flex-grow relative w-full">
                    <input type="text" name="search" x-model="search" placeholder="Cari posisi atau perusahaan..." class="w-full pl-14 pr-6 py-5 rounded-[30px] bg-slate-50 border border-slate-200 focus:border-gitb-blue focus:ring-4 focus:ring-gitb-blue/10 outline-none transition-all font-bold text-slate-900">
                    <svg class="w-6 h-6 text-slate-400 absolute left-5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                
                <button type="submit" class="btn-primary px-12 py-5 rounded-full font-black text-sm uppercase tracking-widest w-full lg:w-auto whitespace-nowrap shadow-xl hover:scale-105 transition-transform">
                    filter hasil
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-32">
        <div class="flex flex-col md:flex-row items-center justify-between mb-16 gap-6">
            <div class="text-center md:text-left">
                <span class="text-gitb-blue font-bold text-sm tracking-[0.4em] uppercase mb-2 block">HASIL PENCARIAN</span>
                <h2 class="text-4xl font-black text-slate-900 leading-tight">
                    @if(request('kategori') == 'magang')
                        Lowongan Magang Terbaik
                    @elseif(request('kategori') == 'kerja')
                        Lowongan Kerja Profesional
                    @else
                        Semua Peluang Karir
                    @endif
                </h2>
            </div>
            <div class="px-6 py-3 bg-slate-100 rounded-2xl border border-slate-200">
                <p class="text-slate-500 font-black text-sm uppercase tracking-widest">Menampilkan {{ $lowongans->total() }} Hasil</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse($lowongans as $job)
            <div class="bg-white rounded-[50px] p-10 border border-slate-100 shadow-sm hover:shadow-[0_40px_80px_-20px_rgba(27,58,140,0.12)] transition-all duration-500 group relative animate-fade-in overflow-hidden">
                <!-- Tech Ornaments -->
                <div class="absolute inset-0 opacity-[0.03] pointer-events-none group-hover:opacity-[0.06] transition-opacity">
                    <svg class="w-full h-full" fill="none" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M0 10h100M0 30h100M0 50h100M0 70h100M0 90h100M10 0v100M30 0v100M50 0v100M70 0v100M90 0v100" stroke="currentColor" stroke-width="0.1"/>
                    </svg>
                </div>
                <!-- Circuit-like accent -->
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-gitb-blue/5 rounded-full blur-3xl group-hover:bg-gitb-blue/10 transition-all duration-500"></div>
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <svg class="w-16 h-16 text-gitb-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                    </svg>
                </div>
                
                <div class="relative z-10 flex flex-col h-full">
                    <!-- Card Header -->
                    <div class="flex justify-between items-start mb-10">
                        <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center border border-slate-100 group-hover:bg-white group-hover:scale-110 transition-all duration-500 shadow-sm overflow-hidden text-gitb-blue font-black text-2xl">
                            @if($job->mitra && $job->mitra->logo)
                                <img src="{{ $job->mitra->logo }}" alt="Logo" class="w-10 h-10 object-contain">
                            @else
                                {{ substr($job->mitra->nama_perusahaan ?? 'G', 0, 1) }}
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
                        <p class="text-slate-400 font-bold text-sm mb-8 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gitb-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-7h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            {{ $job->mitra->nama_perusahaan ?? 'Global Institute' }}
                        </p>
                        
                        <div class="flex flex-wrap gap-4 mb-10 pt-8 border-t border-slate-50">
                            <div class="flex items-center gap-2 text-slate-400 text-xs font-bold">
                                <svg class="w-4 h-4 text-gitb-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $job->lokasi ?: 'Tangerang' }}
                            </div>
                            <div class="flex items-center gap-2 text-slate-400 text-xs font-bold">
                                <svg class="w-4 h-4 text-gitb-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $job->created_at->format('d M Y') }}
                            </div>
                        </div>
                    </div>

                    <!-- Footer Link -->
                    <a href="{{ route('lowongan.show', $job->id) }}" class="flex items-center justify-center w-full py-5 bg-slate-900 text-white rounded-[25px] font-black text-sm uppercase tracking-widest hover:bg-gitb-blue group-hover:shadow-2xl transition-all duration-300 gap-3">
                        Lihat Detail Pekerjaan
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
            @empty
                <div class="text-center col-span-full py-32 bg-white rounded-[50px] border border-slate-100 shadow-sm">
                    <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-8">
                        <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <p class="text-slate-400 font-bold text-xl mb-4">Maaf, Tidak Ditemukan</p>
                    <p class="text-slate-400">Coba gunakan kata kunci lain atau kategori yang berbeda.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-20">
            {{ $lowongans->appends(request()->input())->links() }}
        </div>
    </div>
@endsection
