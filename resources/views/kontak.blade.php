@extends('layouts.public')

@section('title', 'Hubungi Kami')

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
                GET IN TOUCH
            </span>
            <h1 class="text-5xl md:text-7xl font-black text-white leading-tight mb-8 tracking-tight">Hubungi <span class="text-gitb-blue">Kami</span></h1>
            <p class="text-xl text-slate-400 font-bold max-w-2xl mx-auto leading-relaxed">Punya pertanyaan atau butuh bantuan lebih lanjut? Tim kami siap mendampingi setiap langkah sukses Anda.</p>
        </div>
    </div>

    <!-- Contact Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-40 pb-32 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Contact Info Cards -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Address Card -->
                <div class="bg-white/95 backdrop-blur-2xl p-10 rounded-[40px] border border-white shadow-2xl group hover:-translate-y-2 transition-all duration-300">
                    <div class="w-14 h-14 bg-gitb-blue/10 rounded-2xl flex items-center justify-center text-gitb-blue mb-8 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h4 class="text-slate-400 font-black text-[10px] tracking-widest uppercase mb-2">Alamat Kantor</h4>
                    <p class="text-slate-900 font-black text-xl leading-relaxed">{{ \App\Models\WebSetting::get('contact_address', 'Jl. Aria Santika No. 43, Margasari, Karawaci, Tangerang') }}</p>
                </div>

                <!-- Phone/Email Card -->
                <div class="bg-white/95 backdrop-blur-2xl p-10 rounded-[40px] border border-white shadow-2xl group hover:-translate-y-2 transition-all duration-300">
                    <div class="w-14 h-14 bg-gitb-red/10 rounded-2xl flex items-center justify-center text-gitb-red mb-8 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h4 class="text-slate-400 font-black text-[10px] tracking-widest uppercase mb-2">Email & Telepon</h4>
                    <p class="text-slate-900 font-black text-xl mb-1">{{ \App\Models\WebSetting::get('contact_email', 'karir@global.ac.id') }}</p>
                    <p class="text-slate-900 font-black text-xl">{{ \App\Models\WebSetting::get('contact_phone', '(021) 552 2727') }}</p>
                </div>

                <!-- WhatsApp Card -->
                <div class="bg-slate-900 p-10 rounded-[40px] border border-white/5 shadow-2xl group hover:-translate-y-2 transition-all duration-300 overflow-hidden relative">
                    <div class="absolute inset-0 bg-gitb-blue/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative z-10 text-center">
                        <h4 class="text-gitb-yellow font-black text-2xl mb-6 font-display">Chat via WhatsApp</h4>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\WebSetting::get('contact_whatsapp', '+6281234567890')) }}" target="_blank" class="block w-full bg-white text-slate-900 py-5 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-gitb-yellow transition-colors shadow-lg shadow-black/20">
                            Hubungi Sekarang
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form & Map -->
            <div class="lg:col-span-2 space-y-10">
                <!-- Contact Form (Mockup) -->
                <div class="bg-white/95 backdrop-blur-2xl p-12 lg:p-16 rounded-[60px] border border-white shadow-2xl">
                    <h3 class="text-3xl font-black text-slate-900 mb-12 flex items-center gap-4">
                        Kirim Pesan
                        <div class="h-1.5 w-16 bg-gitb-blue rounded-full"></div>
                    </h3>
                    <form class="space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-3">
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Nama Lengkap</label>
                                <input type="text" placeholder="Contoh: Andi Wijaya" class="w-full bg-slate-50 border border-slate-100 px-6 py-5 rounded-3xl outline-none focus:border-gitb-blue/30 focus:bg-white transition-all font-bold">
                            </div>
                            <div class="space-y-3">
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Email Aktif</label>
                                <input type="email" placeholder="andi@email.com" class="w-full bg-slate-50 border border-slate-100 px-6 py-5 rounded-3xl outline-none focus:border-gitb-blue/30 focus:bg-white transition-all font-bold">
                            </div>
                        </div>
                        <div class="space-y-3">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-4">Pesan Anda</label>
                            <textarea rows="5" placeholder="Tuliskan pesan atau pertanyaan Anda di sini..." class="w-full bg-slate-50 border border-slate-100 px-6 py-5 rounded-3xl outline-none focus:border-gitb-blue/30 focus:bg-white transition-all font-bold resize-none"></textarea>
                        </div>
                        <button type="button" class="bg-gitb-blue text-white px-12 py-5 rounded-full font-black text-sm uppercase tracking-[0.2em] shadow-xl hover:scale-105 transition-transform flex items-center gap-4">
                            Kirim Sekarang
                            <svg class="w-5 h-5 animate-bounce-horizontal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </button>
                    </form>
                </div>

                <!-- Google Maps (iframe from settings) -->
                <div class="bg-white/95 backdrop-blur-2xl p-6 rounded-[60px] border border-white shadow-2xl relative overflow-hidden h-[400px]">
                    <iframe 
                        src="{{ \App\Models\WebSetting::get('contact_map_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.6183016!3d-6.1944!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69fe01da42a421%3A0x600c0179a61400d3!2sGlobal%20Institute%20of%20Technology%20and%20Business!5e0!3m2!1sen!2sid!4v1709600000000!5m2!1sen!2sid') }}" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade" 
                        class="rounded-[40px] grayscale transition-all duration-700 hover:grayscale-0">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
@endsection
