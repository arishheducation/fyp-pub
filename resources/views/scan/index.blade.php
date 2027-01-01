<x-app-layout>
    <div class="space-y-6 max-w-7xl w-full mx-auto">

        <!-- MAIN GRID: CAMERA SCANNER & CARA LAIN -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start" 
             x-data="{
                cameraActive: false,
                isScanning: true,
                selectedCode: '',
                triggerSimulation(code) {
                    this.selectedCode = code;
                    document.getElementById('inventory_code_input').value = code;
                    document.getElementById('manualSearchForm').submit();
                }
             }">

            <!-- SISI KIRI (8 Columns): Scanner Camera Card -->
            <div class="lg:col-span-8 bg-[#1E293B] rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden flex flex-col justify-between min-h-[560px]">
                
                <!-- Top Info Bar (matching screenshot) -->
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex items-center gap-3.5 backdrop-blur-xs">
                    <div class="w-10 h-10 rounded-xl bg-[#FF6B4A] flex items-center justify-center shrink-0 shadow-md">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white leading-tight">
                            {{ __('Imbas dan belajar dengan pantas') }}
                        </div>
                        <div class="text-[11px] text-slate-300 mt-0.5 leading-relaxed">
                            {{ __('Arahkan kamera peranti ke Kod QR pada kotak komponen untuk menyemak inventori atau menonton tutorial.') }}
                        </div>
                    </div>
                </div>

                <!-- CENTER VIEWPORT (matching screenshot: with animated red beam & orange corner brackets) -->
                <div class="my-auto py-10 flex flex-col items-center justify-center relative">
                    
                    <!-- Scanner Box -->
                    <div class="relative w-64 h-64 sm:w-76 sm:h-76 flex flex-col items-center justify-center">
                        
                        <!-- 4 Orange Glowing Corner Brackets [  ] -->
                        <span class="absolute top-0 left-0 w-8 h-8 border-t-4 border-l-4 border-[#FF6B4A] rounded-tl-xl shadow-sm"></span>
                        <span class="absolute top-0 right-0 w-8 h-8 border-t-4 border-r-4 border-[#FF6B4A] rounded-tr-xl shadow-sm"></span>
                        <span class="absolute bottom-0 left-0 w-8 h-8 border-b-4 border-l-4 border-[#FF6B4A] rounded-bl-xl shadow-sm"></span>
                        <span class="absolute bottom-0 right-0 w-8 h-8 border-b-4 border-r-4 border-[#FF6B4A] rounded-br-xl shadow-sm"></span>

                        <!-- Animated Laser Beam Scanner Line -->
                        <div class="absolute left-4 right-4 h-0.5 bg-gradient-to-r from-transparent via-[#FF6B4A] to-transparent shadow-[0_0_12px_#FF6B4A] animate-scanline"></div>

                        <!-- Real Web Camera Video Feed Container (if camera activated) -->
                        <div id="qr-reader" class="w-full h-full rounded-2xl overflow-hidden hidden"></div>

                        <!-- Center Red Status Dot & Label -->
                        <div id="camera-placeholder" class="text-center space-y-3 z-10">
                            <div class="w-2.5 h-2.5 bg-[#FF6B4A] rounded-full mx-auto animate-pulse shadow-[0_0_10px_#FF6B4A]"></div>
                            <div>
                                <div class="text-xs font-bold text-white tracking-wide">{{ __('Kamera sedia') }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ __('Letakkan kod QR di dalam bingkai') }}</div>
                            </div>
                        </div>

                    </div>

                    <!-- Live Camera Toggle Button -->
                    <div class="mt-6 flex items-center gap-3">
                        <button type="button" 
                                id="start-camera-btn"
                                onclick="initCamera()" 
                                class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold border border-white/20 transition-all flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <span id="camera-btn-text">{{ __('Aktifkan Kamera Sebenar') }}</span>
                        </button>
                    </div>
                </div>

                <!-- Bottom Status Label (matching screenshot) -->
                <div class="flex items-center justify-center gap-2 text-[11px] text-slate-400 font-medium">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ __('Imbasan selamat — Imej tidak disimpan') }}</span>
                </div>

            </div>

            <!-- SISI KANAN (4 Columns): Cara Lain (matches screenshot) -->
            <div class="lg:col-span-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xs space-y-6">
                
                <!-- Section Header -->
                <div>
                    <div class="text-[10px] font-extrabold uppercase tracking-widest text-[#6B1D2F]">
                        {{ __('CARA LAIN') }}
                    </div>
                    <h2 class="text-xl font-extrabold text-slate-900 mt-1">
                        {{ __('Tidak dapat mengimbas?') }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        {{ __('Gunakan gambar sedia ada atau masukkan ID inventori secara manual.') }}
                    </p>
                </div>

                <!-- Option 1: Muat Naik Gambar QR -->
                <div>
                    <input type="file" id="qr-image-input" accept="image/*" class="hidden" onchange="handleImageUpload(event)">
                    <button type="button" 
                            onclick="document.getElementById('qr-image-input').click()"
                            class="w-full py-3 px-4 rounded-xl border border-slate-200 hover:border-[#6B1D2F] text-xs font-bold text-slate-700 hover:text-[#6B1D2F] hover:bg-slate-50/70 transition-all flex items-center justify-center gap-2 shadow-2xs">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        <span>{{ __('Muat Naik Gambar QR') }}</span>
                    </button>
                </div>

                <!-- Divider: ATAU (matches screenshot) -->
                <div class="relative flex items-center justify-center">
                    <div class="border-t border-slate-200 w-full"></div>
                    <span class="bg-white px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest absolute">
                        {{ __('ATAU') }}
                    </span>
                </div>

                <!-- Option 2: Input Manual ID Inventori (matches screenshot) -->
                <form action="{{ route('scan.search') }}" method="POST" id="manualSearchForm" class="space-y-2">
                    @csrf
                    <label for="inventory_code_input" class="block text-xs font-bold text-slate-700">
                        {{ __('ID Inventori') }}
                    </label>
                    <div class="flex items-center gap-2">
                        <input type="text" 
                               id="inventory_code_input" 
                               name="inventory_code" 
                               placeholder="{{ __('Contoh: PHY-2048') }}" 
                               required 
                               class="flex-1 px-4 py-3 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F]">
                        <button type="submit" 
                                class="w-12 h-11 bg-[#1B2A4A] hover:bg-[#24365D] text-white rounded-xl flex items-center justify-center transition-colors shadow-2xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- Quick Test Chips -->
                <div class="pt-1">
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">
                        {{ __('ID Demo Untuk Ujian Pantas:') }}
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" @click="triggerSimulation('PHY-1001')" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-mono rounded-lg transition-colors font-semibold">
                            PHY-1001 ({{ \App\Support\PubTranslator::equipmentSubtitle('Tolok Skru', 'Micrometer Screw Gauge') }})
                        </button>
                        <button type="button" @click="triggerSimulation('PHY-1002')" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-mono rounded-lg transition-colors font-semibold">
                            PHY-1002 ({{ \App\Support\PubTranslator::equipmentSubtitle('Vernier', 'Vernier Caliper') }})
                        </button>
                        <button type="button" @click="triggerSimulation('PHY-2048')" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-mono rounded-lg transition-colors font-semibold">
                            PHY-2048 (Arduino)
                        </button>
                    </div>
                </div>

                <!-- Tip Imbasan Card (matches screenshot) -->
                <div class="p-4 bg-slate-50/80 rounded-2xl border border-slate-100 space-y-1">
                    <div class="text-xs font-bold text-slate-800">{{ __('Tip Imbasan') }}</div>
                    <div class="text-[11px] text-slate-500 leading-relaxed">
                        {{ __('Pastikan pencahayaan mencukupi dan kod QR tidak terlindung atau tercalar.') }}
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Script for HTML5 Camera Scanning & Image Upload -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        let html5QrCode = null;
        let isCameraRunning = false;

        function initCamera() {
            const btn = document.getElementById('start-camera-btn');
            const btnText = document.getElementById('camera-btn-text');
            const readerDiv = document.getElementById('qr-reader');
            const placeholder = document.getElementById('camera-placeholder');

            if (!isCameraRunning) {
                html5QrCode = new Html5Qrcode("qr-reader");
                readerDiv.classList.remove('hidden');
                placeholder.classList.add('hidden');

                const config = { fps: 10, qrbox: { width: 240, height: 240 } };

                html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess)
                    .then(() => {
                        isCameraRunning = true;
                        btnText.innerText = @js(__('Hentikan Kamera'));
                    })
                    .catch(err => {
                        console.error("Camera access error:", err);
                        alert(@js(__('Kamera tidak dapat diakses atau kebenaran disekat. Sila gunakan input ID Inventori manual.')));
                        readerDiv.classList.add('hidden');
                        placeholder.classList.remove('hidden');
                    });
            } else {
                html5QrCode.stop().then(() => {
                    isCameraRunning = false;
                    readerDiv.classList.add('hidden');
                    placeholder.classList.remove('hidden');
                    btnText.innerText = @js(__('Aktifkan Kamera Sebenar'));
                });
            }
        }

        function onScanSuccess(decodedText) {
            if (html5QrCode) {
                try { html5QrCode.stop(); } catch(e) {}
            }
            const text = (decodedText || '').trim();
            if (!text) return;

            // Direct jump if URL on same origin or known route
            if (text.startsWith('http://') || text.startsWith('https://')) {
                try {
                    const parsedUrl = new URL(text);
                    if (parsedUrl.origin === window.location.origin) {
                        window.location.href = parsedUrl.href;
                        return;
                    }
                } catch(e) {}
            } else if (text.startsWith('/sudut-ilmu/') || text.startsWith('/equipments/') || text.startsWith('/alat/')) {
                window.location.href = text;
                return;
            }

            // Fallback: submit via form to backend search
            let code = text;
            if (code.includes('/')) {
                const parts = code.split('/').filter(Boolean);
                code = parts[parts.length - 1];
            }
            document.getElementById('inventory_code_input').value = code;
            document.getElementById('manualSearchForm').submit();
        }

        function handleImageUpload(e) {
            const file = e.target.files[0];
            if (!file) return;

            const html5QrCode = new Html5Qrcode("qr-reader");
            html5QrCode.scanFile(file, true)
                .then(decodedText => {
                    onScanSuccess(decodedText);
                })
                .catch(err => {
                    alert(@js(__('Kod QR tidak dapat dikesan dalam gambar ini. Sila cuba gambar lain atau gunakan ID manual.')));
                });
        }
    </script>
</x-app-layout>
