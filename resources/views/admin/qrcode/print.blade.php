<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Pelekat Kod QR Makmal Fizik UPSI</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    
    <!-- Vite CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @page {
            size: A4 portrait;
            margin: 8mm;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                color: black !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .sticker-card {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                box-shadow: none !important;
                border-color: #cbd5e1 !important;
            }
            .a4-container {
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
        }

        /* Screen Preview Styling */
        body {
            background-color: #0f172a;
        }
        .a4-container {
            width: 210mm;
            min-height: 297mm;
            margin: 20px auto;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            box-sizing: border-box;
            padding: 8mm;
        }
    </style>
</head>
<body class="font-sans antialiased text-slate-900">

    <!-- FLOATING ACTION BAR (HIDDEN IN PRINT) -->
    <div class="no-print sticky top-0 z-50 bg-[#1B2A4A] border-b border-white/10 text-white shadow-xl px-6 py-4">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo_upsi.png') }}" alt="Logo UPSI" class="w-9 h-9 object-contain">
                <div>
                    <div class="text-sm font-extrabold text-white flex items-center gap-2">
                        <span>Pusat Kod QR: Mod Cetakan Pelekat A4</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-bold border border-emerald-400/30">
                            {{ $equipments->count() }} Pelekat
                        </span>
                    </div>
                    <div class="text-xs text-slate-300">
                        Diselaraskan untuk dicetak terus pada kertas pelekat atau kertas A4 piawai.
                    </div>
                </div>
            </div>

            <!-- Controls -->
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.qrcode.index') }}" 
                   class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold border border-white/20 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Kembali ke Senarai</span>
                </a>

                <button onclick="window.print()" 
                        class="px-5 py-2.5 rounded-xl bg-[#6B1D2F] hover:bg-[#8B263E] text-white text-xs font-bold shadow-lg shadow-[#6B1D2F]/40 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Sekarang (Ctrl + P)</span>
                </button>
            </div>
        </div>

        <!-- Print Tip -->
        <div class="max-w-7xl mx-auto mt-2 pt-2 border-t border-white/10 flex items-center justify-between text-[11px] text-slate-300">
            <span>💡 <strong>Tip Cetakan:</strong> Pilih saiz <em>A4</em>, Margins: <em>Default</em> atau <em>Minimum</em>, dan pastikan pilihan <em>Background graphics</em> ditandakan (Checked).</span>
            <span>Destinasi Kod QR: <code>/sudut-ilmu/{id}</code></span>
        </div>
    </div>

    <!-- PRINT CONTAINER (A4 Grid Canvas) -->
    <div class="a4-container">
        
        <!-- Grid of 2 columns for clear, large, legible stickers -->
        <div class="grid grid-cols-2 gap-4">
            @foreach($equipments as $item)
                @php
                    $targetUrl = url('/sudut-ilmu/' . $item->id);
                    $qrImage = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&margin=8&data=' . urlencode($targetUrl);
                @endphp
                <div class="sticker-card border-2 border-slate-300 rounded-2xl p-4 bg-white relative flex flex-col justify-between overflow-hidden">
                    
                    <!-- Cutting Marks / Crosshairs on corners -->
                    <span class="absolute top-1 left-1 text-[8px] text-slate-300 font-mono select-none">+</span>
                    <span class="absolute top-1 right-1 text-[8px] text-slate-300 font-mono select-none">+</span>
                    <span class="absolute bottom-1 left-1 text-[8px] text-slate-300 font-mono select-none">+</span>
                    <span class="absolute bottom-1 right-1 text-[8px] text-slate-300 font-mono select-none">+</span>

                    <!-- Mini Header Banner -->
                    <div class="flex items-center gap-2 pb-2.5 border-b border-slate-200">
                        <img src="{{ asset('images/logo_upsi.png') }}" alt="UPSI" class="w-6 h-6 object-contain shrink-0">
                        <div class="leading-none">
                            <div class="text-[9px] font-black uppercase tracking-wider text-[#1B2A4A]">UNIVERSITI PENDIDIKAN SULTAN IDRIS</div>
                            <div class="text-[8px] font-bold text-[#6B1D2F] uppercase tracking-tight mt-0.5">MAKMAL FIZIK FSM — PINJAM UNTUK BELAJAR (PUB)</div>
                        </div>
                    </div>

                    <!-- Main Label Body: QR Code + Text Details -->
                    <div class="flex items-center gap-3.5 my-3">
                        <!-- QR Code Frame -->
                        <div class="shrink-0 w-28 h-28 border border-slate-200 rounded-xl p-1 bg-white flex items-center justify-center">
                            <img src="{{ $qrImage }}" 
                                 alt="QR {{ $item->code }}" 
                                 class="w-full h-full object-contain">
                        </div>

                        <!-- Apparatus Details -->
                        <div class="flex-1 min-w-0 space-y-1">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="px-2 py-0.5 rounded-md bg-[#1B2A4A] text-white font-mono text-[12px] font-black tracking-wider">
                                    {{ $item->code }}
                                </span>
                                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 text-[9px] font-bold">
                                    {{ $item->category->name_ms ?? 'Fizik' }}
                                </span>
                            </div>

                            <div class="text-xs font-black text-slate-900 leading-snug line-clamp-2 pt-0.5">
                                {{ $item->name_ms }}
                            </div>

                            <div class="text-[10px] text-slate-500 italic line-clamp-1">
                                {{ $item->name_en }}
                            </div>

                            <div class="text-[9px] font-semibold text-slate-600 flex items-center gap-1 pt-0.5">
                                <svg class="w-2.5 h-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>Lokasi: {{ $item->location ?? 'Makmal Fizik FSM' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer: Scan Instruction & URL Reference -->
                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[9px]">
                        <span class="font-bold text-[#6B1D2F] flex items-center gap-1">
                            <svg class="w-3 h-3 text-[#6B1D2F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            Imbas untuk panduan & video amali
                        </span>
                        <span class="text-slate-400 font-mono text-[8px] truncate max-w-[140px]">
                            {{ $targetUrl }}
                        </span>
                    </div>

                </div>
            @endforeach
        </div>

    </div>

</body>
</html>

