<div class="p-6 rounded-2xl border border-white/20 bg-slate-900/50 backdrop-blur-xl shadow-2xl space-y-4">
    <div class="flex items-center gap-2 mb-4">
        <div class="w-3 h-3 rounded-full bg-blue-500 animate-pulse"></div>
        <span class="text-xs font-bold tracking-widest uppercase text-blue-400">Live Preview: {{ $getRecord()?->label ?? 'Baru' }}</span>
    </div>

    @php
        $value = $getState();
        $record = $getRecord();
        
        // Handle array value (Filament FileUpload usually returns an array)
        if (is_array($value)) {
            $value = !empty($value) ? reset($value) : '';
        }

        // Ensure value is a string for display
        $value = (string) $value;
        $section = $record ? $record->section : '';
    @endphp

    <div class="relative overflow-hidden rounded-xl bg-slate-800/50 p-8 border border-white/10">
        {{-- Background Tech Ornament --}}
        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl -mr-16 -mt-16"></div>
        
        <div class="relative z-10">
            @if(in_array($record->type, ['text', 'textarea']))
                @if(str_contains(strtolower($section), 'hero'))
                    <h1 class="text-3xl font-black tracking-tight text-white mb-2" style="font-family: 'Inter', sans-serif;">
                        {!! str_replace(['[', ']'], ['<span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">', '</span>'], e($value)) !!}
                    </h1>
                @elseif(str_contains(strtolower($section), 'contact') || str_contains(strtolower($section), 'identitas'))
                     <div class="flex items-start gap-4 p-4 rounded-lg bg-white/5 border border-white/10">
                        <div class="p-2 rounded-lg bg-blue-500/20 text-blue-400">
                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-300">{{ $record->label }}</p>
                            <p class="text-lg font-bold text-white">{{ $value }}</p>
                        </div>
                     </div>
                @else
                    <div class="prose prose-invert max-w-none">
                        <p class="text-slate-300 leading-relaxed italic">
                            "{{ $value }}"
                        </p>
                    </div>
                @endif
            @elseif($record->type === 'image')
                <div class="flex flex-col items-center justify-center py-4">
                    @if($value)
                        <img src="{{ asset('storage/' . $value) }}" alt="Preview" class="max-h-40 rounded-lg shadow-lg border border-white/10">
                    @else
                        <div class="flex flex-col items-center text-slate-500">
                            <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span class="text-xs uppercase tracking-widest">Belum ada gambar</span>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
    </style>
</div>
