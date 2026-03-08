@extends('layouts.public')

@section('title', 'Tentang Kami')

@section('content')
    <!-- Header -->
    <div class="bg-slate-900 pt-40 pb-56 relative overflow-hidden text-center">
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
        
        <div class="max-w-4xl mx-auto px-4 relative z-10 animate-fade-in-up">
            <span class="inline-block px-5 py-2 rounded-full bg-white/5 border border-white/10 text-gitb-yellow text-[10px] font-black tracking-[0.4em] uppercase mb-8">
                {{ \App\Models\WebSetting::get('tentang_badge', 'WHO WE ARE') }}
            </span>
            <h1 class="text-5xl md:text-7xl font-black text-white leading-tight mb-8 tracking-tight">{{ \App\Models\WebSetting::get('tentang_title_1', 'Menghubungkan') }} <span class="text-gitb-blue">{{ \App\Models\WebSetting::get('tentang_title_2', 'Talenta') }}</span> & <span class="text-gitb-red">{{ \App\Models\WebSetting::get('tentang_title_3', 'Industri') }}</span></h1>
            <p class="text-xl text-slate-400 font-bold max-w-2xl mx-auto leading-relaxed">{{ \App\Models\WebSetting::get('tentang_summary', 'Global Institute Pusat Karir adalah jembatan strategis bagi mahasiswa untuk meraih karir impian di perusahaan terkemuka.') }}</p>
        </div>
    </div>

    <!-- Content Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-40 pb-32 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-20">
            <!-- Vision -->
            <div class="bg-white/95 backdrop-blur-2xl p-16 rounded-[60px] shadow-2xl border border-white/20">
                <div class="w-16 h-16 bg-gitb-blue/10 rounded-2xl flex items-center justify-center text-gitb-blue mb-8">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <h3 class="text-3xl font-black text-slate-900 mb-6 uppercase tracking-tight">{{ \App\Models\WebSetting::get('tentang_visi_title', 'Visi Kami') }}</h3>
                <p class="text-slate-600 text-lg font-medium leading-relaxed">{{ \App\Models\WebSetting::get('tentang_visi_desc', 'Menjadi pusat pengembangan karir terdepan yang menghasilkan talenta profesional siap kerja dan kompetitif di era digital global.') }}</p>
            </div>
            <!-- Mission -->
            <div class="bg-white/95 backdrop-blur-2xl p-16 rounded-[60px] shadow-2xl border border-white/20">
                <div class="w-16 h-16 bg-gitb-red/10 rounded-2xl flex items-center justify-center text-gitb-red mb-8">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3 class="text-3xl font-black text-slate-900 mb-6 uppercase tracking-tight">{{ \App\Models\WebSetting::get('tentang_misi_title', 'Misi Kami') }}</h3>
                <ul class="space-y-4 text-slate-600 text-lg font-medium">
                    @foreach(explode("\n", \App\Models\WebSetting::get('tentang_misi_points', "Membangun kemitraan strategis dengan industri nasional & multinasional.\nMemberikan bimbingan karir yang komprehensif dan up-to-date.\nMemfasilitasi penempatan mahasiswa dalam program magang berkualitas.")) as $point)
                    @if(trim($point))
                    <li class="flex items-start gap-4">
                        <span class="w-2 h-2 bg-gitb-red rounded-full mt-3"></span>
                        {{ trim($point) }}
                    </li>
                    @endif
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Values Section -->
        <div class="bg-slate-900 rounded-[80px] p-20 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <svg class="w-full h-full" fill="none" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <path d="M0 10h100M0 30h100M0 50h100M0 70h100M0 90h100" stroke="white" stroke-width="0.05"/>
                </svg>
            </div>
            <div class="relative z-10 text-center mb-20">
                <span class="text-gitb-yellow font-black text-[10px] tracking-[0.4em] mb-4 block">{{ \App\Models\WebSetting::get('tentang_values_badge', 'WHY CHOOSE US') }}</span>
                <h2 class="text-4xl md:text-6xl font-black text-white">{{ \App\Models\WebSetting::get('tentang_values_title_1', 'Komitmen') }} <span class="text-gitb-blue">{{ \App\Models\WebSetting::get('tentang_values_title_2', 'Keunggulan') }}</span></h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 relative z-10">
                <div class="text-center">
                    <div class="w-20 h-20 bg-white/5 rounded-3xl flex items-center justify-center text-gitb-yellow mx-auto mb-8 border border-white/10">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h4 class="text-xl font-black text-white mb-4">{{ \App\Models\WebSetting::get('tentang_value1_title', 'Network Luas') }}</h4>
                    <p class="text-slate-400 font-medium">{{ \App\Models\WebSetting::get('tentang_value1_desc', 'Terhubung dengan ratusan mitra industri dari berbagai sektor.') }}</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-white/5 rounded-3xl flex items-center justify-center text-gitb-blue mx-auto mb-8 border border-white/10">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h4 class="text-xl font-black text-white mb-4">{{ \App\Models\WebSetting::get('tentang_value2_title', 'Fast-Track Career') }}</h4>
                    <p class="text-slate-400 font-medium">{{ \App\Models\WebSetting::get('tentang_value2_desc', 'Bimbingan intensif untuk mempercepat proses penempatan kerja.') }}</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-white/5 rounded-3xl flex items-center justify-center text-gitb-red mx-auto mb-8 border border-white/10">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h4 class="text-xl font-black text-white mb-4">{{ \App\Models\WebSetting::get('tentang_value3_title', 'Kualitas Terjamin') }}</h4>
                    <p class="text-slate-400 font-medium">{{ \App\Models\WebSetting::get('tentang_value3_desc', 'Hanya lowongan terverifikasi untuk perlindungan mahasiswa.') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
