@extends('layouts.public')

@section('title', 'FAQ')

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
            <div class="absolute bottom-0 left-0 w-1/2 h-1/2 bg-gitb-red/10 blur-[150px] rounded-full -translate-x-1/2 translate-y-1/2"></div>
        </div>
        
        <div class="max-w-4xl mx-auto px-4 relative z-10 animate-fade-in-up">
            <span class="inline-block px-5 py-2 rounded-full bg-white/5 border border-white/10 text-gitb-blue text-[10px] font-black tracking-[0.4em] uppercase mb-8">
                HELP CENTER
            </span>
            <h1 class="text-5xl md:text-7xl font-black text-white leading-tight mb-8 tracking-tight">Punya <span class="text-gitb-yellow">Pertanyaan?</span></h1>
            <p class="text-xl text-slate-400 font-bold max-w-2xl mx-auto leading-relaxed">Temukan jawaban cepat untuk pertanyaan yang sering diajukan seputar Pusat Karir Global Institute.</p>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-40 pb-32 relative z-20" x-data="{ active: null }">
        <div class="bg-white/95 backdrop-blur-2xl rounded-[60px] shadow-2xl overflow-hidden border border-white/20 p-8 md:p-16">
            
            <div class="space-y-6">
                <!-- Item 1 -->
                <div class="border border-slate-100 rounded-[30px] overflow-hidden transition-all duration-300" :class="active === 1 ? 'bg-slate-50 border-gitb-blue/20' : 'bg-white'">
                    <button @click="active = active === 1 ? null : 1" class="w-full px-8 py-8 text-left flex items-center justify-between group">
                        <span class="text-xl font-black text-slate-900 group-hover:text-gitb-blue transition-colors">Bagaimana cara mendaftar magang?</span>
                        <svg class="w-6 h-6 text-slate-400 transition-transform duration-300" :class="active === 1 ? 'rotate-180 text-gitb-blue' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="active === 1" x-collapse>
                        <div class="px-8 pb-8 text-slate-600 text-lg font-medium leading-relaxed">
                            Mahasiswa harus login terlebih dahulu menggunakan akun portal Mahasiswa. Setelah login, pilih lowongan yang diinginkan dan klik tombol 'Lamar Sekarang'. Pastikan Profil dan CV Anda sudah lengkap di dashboard Mahasiswa.
                        </div>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="border border-slate-100 rounded-[30px] overflow-hidden transition-all duration-300" :class="active === 2 ? 'bg-slate-50 border-gitb-blue/20' : 'bg-white'">
                    <button @click="active = active === 2 ? null : 2" class="w-full px-8 py-8 text-left flex items-center justify-between group">
                        <span class="text-xl font-black text-slate-900 group-hover:text-gitb-blue transition-colors">Apakah bimbingan karir berbayar?</span>
                        <svg class="w-6 h-6 text-slate-400 transition-transform duration-300" :class="active === 2 ? 'rotate-180 text-gitb-blue' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="active === 2" x-collapse>
                        <div class="px-8 pb-8 text-slate-600 text-lg font-medium leading-relaxed">
                            Layanan bimbingan karir, review CV, dan portofolio disediakan secara GRATIS bagi seluruh mahasiswa aktif dan alumni Global Institute sebagai bentuk komitmen peningkatan kualitas lulusan.
                        </div>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="border border-slate-100 rounded-[30px] overflow-hidden transition-all duration-300" :class="active === 3 ? 'bg-slate-50 border-gitb-blue/20' : 'bg-white'">
                    <button @click="active = active === 3 ? null : 3" class="w-full px-8 py-8 text-left flex items-center justify-between group">
                        <span class="text-xl font-black text-slate-900 group-hover:text-gitb-blue transition-colors">Berapa lama proses seleksi magang?</span>
                        <svg class="w-6 h-6 text-slate-400 transition-transform duration-300" :class="active === 3 ? 'rotate-180 text-gitb-blue' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="active === 3" x-collapse>
                        <div class="px-8 pb-8 text-slate-600 text-lg font-medium leading-relaxed">
                            Proses seleksi bervariasi tergantung pada tiap mitra industri, biasanya memakan waktu 7 hingga 14 hari kerja setelah pendaftaran ditutup. Anda dapat memantau status pendaftaran melalui dashboard admin Mahasiswa.
                        </div>
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="border border-slate-100 rounded-[30px] overflow-hidden transition-all duration-300" :class="active === 4 ? 'bg-slate-50 border-gitb-blue/20' : 'bg-white'">
                    <button @click="active = active === 4 ? null : 4" class="w-full px-8 py-8 text-left flex items-center justify-between group">
                        <span class="text-xl font-black text-slate-900 group-hover:text-gitb-blue transition-colors">Bagaimana jika saya lupa akun login?</span>
                        <svg class="w-6 h-6 text-slate-400 transition-transform duration-300" :class="active === 4 ? 'rotate-180 text-gitb-blue' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="active === 4" x-collapse>
                        <div class="px-8 pb-8 text-slate-600 text-lg font-medium leading-relaxed">
                            Silakan hubungi bagian IT atau Sekretariat Pusat Karir di gedung utama Global Institute dengan membawa kartu mahasiswa (KTM) yang valid untuk proses reset data login.
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-20 text-center p-12 bg-slate-50 rounded-[40px] border border-slate-100">
                <p class="text-slate-500 font-bold mb-6 italic">Masih punya pertanyaan lainnya?</p>
                <a href="#footer" class="inline-flex items-center gap-4 bg-slate-900 text-white px-10 py-5 rounded-full font-black text-sm uppercase tracking-widest hover:bg-gitb-blue transition-all shadow-xl">
                    Hubungi Kami Sekarang
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </a>
            </div>
        </div>
    </div>
@endsection
