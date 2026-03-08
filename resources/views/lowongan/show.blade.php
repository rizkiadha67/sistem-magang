@extends('layouts.public')

@section('title', $lowongan->posisi)

@section('content')
    <!-- Header -->
    <div class="bg-slate-900 pt-40 pb-56 relative overflow-hidden">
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
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center animate-fade-in-up">
            <div class="mb-8 flex justify-center gap-3">
                <span class="bg-white/5 text-gitb-yellow border border-white/10 px-6 py-2 rounded-full text-[10px] font-black tracking-[0.4em] uppercase inline-block backdrop-blur-md">
                    DETAIL PENEMPATAN
                </span>
                <div class="px-8 py-2.5 rounded-full bg-gitb-blue text-white text-[10px] font-black uppercase tracking-[0.4em] flex items-center gap-3 shadow-[0_15px_30px_rgba(27,58,140,0.3)]">
                    <div class="w-2 h-2 rounded-full bg-white animate-pulse"></div>
                    {{ $lowongan->kategori }}
                </div>
            </div>
            <h1 class="text-5xl md:text-7xl font-black text-white leading-tight mb-8 tracking-tight">{{ $lowongan->posisi }}</h1>
            <p class="text-2xl text-slate-400 font-bold leading-relaxed max-w-2xl mx-auto">{{ $lowongan->mitra->nama_perusahaan }}</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-40 pb-32 relative z-20">
        <div class="bg-white/95 backdrop-blur-2xl rounded-[60px] shadow-[0_50px_100px_-20px_rgba(0,0,0,0.15)] overflow-hidden border border-white/20">
            <!-- Summary Info Bar (Premium) -->
            <div class="bg-slate-50/50 border-b border-slate-100 px-12 py-10 flex flex-wrap gap-10 justify-between items-center">
                <div class="flex items-center gap-5">
                    <div class="w-14 h-14 bg-gitb-blue/10 rounded-2xl flex items-center justify-center text-gitb-blue shadow-sm">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">LOKASI</p>
                        <p class="text-slate-900 font-black text-lg">{{ $lowongan->lokasi ?: 'Daring' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-5">
                    <div class="w-14 h-14 bg-gitb-red/10 rounded-2xl flex items-center justify-center text-gitb-red shadow-sm">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">TIPE KERJA</p>
                        <p class="text-slate-900 font-black text-lg uppercase">{{ $lowongan->tipe_kerja }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-5">
                    <div class="w-14 h-14 bg-gitb-yellow/10 rounded-2xl flex items-center justify-center text-gitb-yellow shadow-sm">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-1">KUOTA</p>
                        <p class="text-slate-900 font-black text-lg">{{ $lowongan->kuota }} Posisi</p>
                    </div>
                </div>
            </div>

            <div class="p-12 lg:p-20 relative overflow-hidden">
                <!-- Tech Ornament Background -->
                <div class="absolute top-0 right-0 p-10 opacity-[0.03] pointer-events-none">
                    <svg class="w-64 h-64 text-gitb-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                    </svg>
                </div>

                <!-- Description -->
                <div class="mb-20 relative z-10">
                    <div class="flex items-center gap-4 mb-10">
                        <h3 class="text-3xl font-black text-slate-900">Deskripsi Pekerjaan</h3>
                        <div class="h-1.5 w-16 bg-gitb-blue rounded-full"></div>
                    </div>
                    <div class="prose prose-slate prose-xl max-w-none text-slate-600 leading-relaxed font-medium">
                        {!! nl2br(e($lowongan->deskripsi)) !!}
                    </div>
                </div>

                <!-- Mitra Card (Elite Style) -->
                <div class="group bg-slate-50/80 rounded-[50px] p-12 border border-slate-100 mb-20 relative overflow-hidden transition-all duration-500 hover:shadow-xl hover:bg-white">
                    <div class="absolute inset-0 bg-gradient-to-br from-gitb-blue/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="flex flex-col md:flex-row gap-10 items-center md:items-start text-center md:text-left relative z-10">
                        <div class="w-24 h-24 bg-white rounded-[32px] flex items-center justify-center text-gitb-blue font-black text-4xl shadow-sm border border-slate-100 flex-shrink-0 group-hover:scale-110 transition-transform duration-500">
                            @if($lowongan->mitra && $lowongan->mitra->logo)
                                <img src="{{ $lowongan->mitra->logo }}" alt="Logo" class="w-16 h-16 object-contain">
                            @else
                                {{ substr($lowongan->mitra->nama_perusahaan ?? 'G', 0, 1) }}
                            @endif
                        </div>
                        <div class="flex-grow">
                            <span class="text-gitb-blue font-black text-[10px] tracking-[0.4em] uppercase mb-2 block">MITRA INDUSTRI</span>
                            <h4 class="text-3xl font-black text-slate-900 mb-4">{{ $lowongan->mitra->nama_perusahaan }}</h4>
                            <p class="text-slate-500 font-medium mb-8 leading-relaxed text-lg">{{ $lowongan->mitra->deskripsi ?: 'Perusahaan mitra strategis Global Institute yang berkomitmen mengembangkan talenta digital masa depan.' }}</p>
                            <a href="{{ $lowongan->mitra->website ?: '#' }}" target="_blank" class="inline-flex items-center gap-3 bg-white border border-slate-200 text-slate-900 px-8 py-3.5 rounded-full font-black text-sm uppercase tracking-widest hover:border-gitb-blue hover:text-gitb-blue transition-all shadow-sm">
                                Kunjungi Website
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- CTA -->
                <div class="text-center relative z-10">
                    <div class="inline-block p-2 bg-slate-50 rounded-[40px] mb-12">
                        <a href="/admin/login" class="btn-primary px-20 py-6 rounded-[35px] text-2xl font-black inline-flex items-center gap-6 shadow-[0_25px_50px_-12px_rgba(245,166,35,0.4)] hover:scale-105 transition-transform">
                            Lamar Sekarang
                            <svg class="w-8 h-8 animate-bounce-horizontal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                    <p class="text-slate-400 font-bold text-lg max-w-xl mx-auto italic leading-relaxed">Persiapan Karir Dimulai dari Sini. Login sebagai mahasiswa untuk mendaftarkan dirimu pada posisi ini.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
