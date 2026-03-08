@extends('layouts.public')

@section('title', 'Daftar Mitra Industri')

@section('content')
    <!-- Header -->
    <div class="bg-slate-900 pt-32 pb-48 relative overflow-hidden">
        <!-- Tech Grid Background -->
        <div class="absolute inset-0 opacity-[0.05] pointer-events-none">
            <svg class="w-full h-full" fill="none" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0 10h100M0 30h100M0 50h100M0 70h100M0 90h100M10 0v100M30 0v100M50 0v100M70 0v100M90 0v100" stroke="white" stroke-width="0.05"/>
            </svg>
        </div>
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-0 right-0 w-1/2 h-1/2 bg-gitb-blue/20 blur-[150px] rounded-full translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 left-0 w-1/3 h-1/3 bg-gitb-red/10 blur-[120px] rounded-full -translate-x-1/3 translate-y-1/3"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center animate-fade-in-up">
                <span class="inline-block px-5 py-2 rounded-full bg-white/5 border border-white/10 text-gitb-yellow text-[10px] font-black tracking-[0.4em] uppercase mb-8">
                    NETWORK INDUSTRI
                </span>
                <h1 class="text-5xl md:text-7xl font-black text-white leading-tight mb-8 tracking-tight">Mitra Strategis <br> <span class="text-gitb-blue">Global Institute</span></h1>
                <p class="text-xl text-slate-400 font-bold max-w-2xl mx-auto leading-relaxed mb-12">Kolaborasi bermakna dengan ratusan perusahaan terkemuka untuk mencetak lulusan yang siap bersaing secara global.</p>
            </div>

            <!-- Stats Mini Cards -->
            <div class="flex flex-wrap justify-center gap-6 mt-4">
                <div class="bg-white/5 border border-white/10 backdrop-blur-xl px-10 py-5 rounded-full flex items-center gap-4">
                    <div class="w-10 h-10 bg-gitb-blue rounded-xl flex items-center justify-center shadow-lg shadow-gitb-blue/20">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-7h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div>
                        <span class="text-2xl font-black text-white">{{ $stats['total_mitra'] }}+</span>
                        <span class="text-slate-400 font-bold text-xs uppercase tracking-widest ml-2">Mitra</span>
                    </div>
                </div>
                <div class="bg-white/5 border border-white/10 backdrop-blur-xl px-10 py-5 rounded-full flex items-center gap-4">
                    <div class="w-10 h-10 bg-gitb-yellow rounded-xl flex items-center justify-center shadow-lg shadow-gitb-yellow/20">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <span class="text-2xl font-black text-white">{{ $stats['total_lowongan'] }}+</span>
                        <span class="text-slate-400 font-bold text-xs uppercase tracking-widest ml-2">Lowongan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Bar (Floating) -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 mb-16 relative z-20">
        <div class="bg-white/80 backdrop-blur-2xl p-4 rounded-full shadow-[0_40px_80px_-20px_rgba(0,0,0,0.1)] border border-white/20">
            <form action="{{ route('mitra.index') }}" method="GET" class="flex gap-3 items-center">
                <div class="flex-grow relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari mitra berdasarkan nama, bidang usaha, atau lokasi..." class="w-full pl-14 pr-6 py-4 rounded-full bg-slate-50 border border-slate-200 focus:border-gitb-blue focus:ring-4 focus:ring-gitb-blue/10 outline-none transition-all font-bold text-slate-900">
                    <svg class="w-6 h-6 text-slate-400 absolute left-5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <button type="submit" class="btn-primary px-10 py-4 rounded-full font-black text-sm uppercase tracking-widest whitespace-nowrap shadow-xl hover:scale-105 transition-transform">
                    Cari
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-32 relative z-10">
        <!-- Results Header -->
        <div class="flex flex-col md:flex-row items-center justify-between mb-16 gap-6">
            <div class="text-center md:text-left">
                <span class="text-gitb-blue font-bold text-sm tracking-[0.4em] uppercase mb-2 block">MITRA INDUSTRI</span>
                <h2 class="text-4xl font-black text-slate-900 leading-tight">
                    @if(request('search'))
                        Hasil Pencarian: "{{ request('search') }}"
                    @else
                        Seluruh Mitra Terverifikasi
                    @endif
                </h2>
            </div>
            <div class="px-6 py-3 bg-slate-100 rounded-2xl border border-slate-200">
                <p class="text-slate-500 font-black text-sm uppercase tracking-widest">Menampilkan {{ $mitras->total() }} Mitra</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse($mitras as $mitra)
            <div class="bg-white rounded-[50px] p-10 border border-slate-100 shadow-sm hover:shadow-[0_40px_80px_-20px_rgba(27,58,140,0.12)] transition-all duration-500 group flex flex-col h-full relative overflow-hidden hover:-translate-y-2">
                <!-- Tech Ornaments -->
                <div class="absolute inset-0 opacity-[0.03] pointer-events-none group-hover:opacity-[0.06] transition-opacity">
                    <svg class="w-full h-full" fill="none" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M0 10h100M0 30h100M0 50h100M0 70h100M0 90h100M10 0v100M30 0v100M50 0v100M70 0v100M90 0v100" stroke="currentColor" stroke-width="0.1"/>
                    </svg>
                </div>
                <!-- Glow accent on hover -->
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-gitb-blue/5 rounded-full blur-3xl group-hover:bg-gitb-blue/10 transition-all duration-500"></div>
                <!-- Circuit-like accent -->
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <svg class="w-20 h-20 text-gitb-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                    </svg>
                </div>

                <div class="relative z-10 flex flex-col h-full">
                    <div class="w-20 h-20 bg-slate-50 rounded-[28px] flex items-center justify-center text-gitb-blue font-black text-3xl mb-8 group-hover:scale-110 group-hover:bg-gitb-blue group-hover:text-white transition-all duration-500 shadow-sm border border-slate-100 overflow-hidden">
                        @if($mitra->logo)
                            <img src="{{ $mitra->logo }}" alt="Logo" class="w-12 h-12 object-contain group-hover:invert-0 transition-all">
                        @else
                            {{ substr($mitra->nama_perusahaan, 0, 1) }}
                        @endif
                    </div>
                    
                    <h4 class="text-xl font-black text-slate-900 mb-4 line-clamp-2 h-14 group-hover:text-gitb-blue transition-colors">{{ $mitra->nama_perusahaan }}</h4>
                    
                    <div class="flex flex-wrap gap-2 mb-8 flex-grow">
                        <span class="px-4 py-1.5 bg-slate-50 text-slate-500 text-[10px] font-black rounded-full border border-slate-100 uppercase tracking-widest">
                            {{ $mitra->bidang_usaha ?: 'Teknologi' }}
                        </span>
                        @if($mitra->is_verified)
                        <span class="px-4 py-1.5 bg-gitb-blue text-white text-[10px] font-black rounded-full uppercase tracking-widest flex items-center gap-1.5 shadow-[0_5px_15px_rgba(27,58,140,0.2)]">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            VERIFIED
                        </span>
                        @endif
                    </div>

                    <div class="pt-6 border-t border-slate-100 mt-auto">
                        <p class="text-[11px] text-slate-400 font-bold flex items-center gap-2 mb-6 uppercase tracking-wider">
                            <svg class="w-4 h-4 text-gitb-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ Str::limit($mitra->alamat, 20) ?: 'Tangerang, Banten' }}
                        </p>
                        <a href="{{ $mitra->website ?: '#' }}" target="_blank" class="inline-flex items-center gap-2 text-gitb-blue font-black text-xs tracking-widest uppercase hover:gap-4 transition-all">
                            Visit Website
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            @empty
                <div class="text-center col-span-full py-32 bg-white rounded-[50px] border border-slate-100 shadow-sm">
                    <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-8">
                        <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <p class="text-slate-400 font-bold text-xl mb-4">Mitra Tidak Ditemukan</p>
                    <p class="text-slate-400 mb-8">Tidak ada mitra yang sesuai dengan pencarian Anda.</p>
                    <a href="{{ route('mitra.index') }}" class="inline-flex items-center gap-2 btn-primary px-8 py-3 rounded-full font-black text-sm uppercase tracking-widest">
                        Lihat Semua Mitra
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Styled Pagination -->
        @if($mitras->hasPages())
        <div class="mt-20 flex justify-center">
            <nav class="flex items-center gap-2">
                {{-- Previous Page Link --}}
                @if ($mitras->onFirstPage())
                    <span class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-300 cursor-not-allowed">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <a href="{{ $mitras->appends(request()->input())->previousPageUrl() }}" class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-gitb-blue hover:text-white hover:border-gitb-blue transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($mitras->appends(request()->input())->getUrlRange(1, $mitras->lastPage()) as $page => $url)
                    @if ($page == $mitras->currentPage())
                        <span class="w-12 h-12 rounded-2xl bg-gitb-blue text-white flex items-center justify-center font-black text-sm shadow-lg shadow-gitb-blue/20">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-600 font-bold text-sm hover:bg-gitb-blue hover:text-white hover:border-gitb-blue transition-all shadow-sm">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($mitras->hasMorePages())
                    <a href="{{ $mitras->appends(request()->input())->nextPageUrl() }}" class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-gitb-blue hover:text-white hover:border-gitb-blue transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <span class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-300 cursor-not-allowed">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </span>
                @endif
            </nav>
        </div>
        @endif
    </div>
@endsection
