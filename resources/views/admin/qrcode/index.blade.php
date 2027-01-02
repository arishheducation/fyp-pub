<x-admin-layout>
    <x-slot name="title">Pusat Kod QR (QR Code Generator)</x-slot>

    <div class="mt-0 pt-2 space-y-5 w-full max-w-7xl lg:max-w-none mx-auto pb-12" x-data="qrcodeCenter()">
        <!-- BUTANG CETAK SEMUA (MOBILE < lg SAHAJA — DESKTOP DIPINDAHKAN KE BAWAH BUTANG TAPIS) -->
        <div class="flex lg:hidden items-center justify-end">
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('admin.qrcode.print', request()->query()) }}" 
                   target="_blank"
                   class="w-fit shrink-0 inline-flex items-center gap-2.5 px-5 py-2.5 rounded-xl bg-[#6B1D2F] hover:bg-[#521624] text-white text-xs sm:text-sm font-bold shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Semua Kod QR (Lembaran A4)</span>
                </a>
            </div>
        </div>

        <!-- SEARCH & CATEGORY FILTER -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-2xs space-y-3">
            <form method="GET" action="{{ route('admin.qrcode.index') }}" class="flex flex-col md:flex-row gap-3">
                <!-- Search Box -->
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" 
                           name="q" 
                           value="{{ $search }}" 
                           placeholder="Cari alatan mengikut nama, kod (cth: PHY-1001) atau lokasi..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F]">
                </div>

                <!-- Category Dropdown Filter -->
                <div class="w-full md:w-64">
                    <select name="category_id" 
                            onchange="this.form.submit()"
                            class="w-full py-2.5 px-3 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] bg-white">
                        <option value="all" {{ empty($categoryId) || $categoryId === 'all' ? 'selected' : '' }}>Semua Kategori ({{ $totalCount }})</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string)$categoryId === (string)$cat->id ? 'selected' : '' }}>
                                {{ $cat->name_ms }} ({{ $cat->equipments_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Submit & Reset Buttons -->
                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-2.5 bg-[#1B2A4A] hover:bg-[#24365D] text-white text-xs sm:text-sm font-bold rounded-xl transition-colors">
                        Tapis
                    </button>
                    @if($search || ($categoryId && $categoryId !== 'all'))
                        <a href="{{ route('admin.qrcode.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs sm:text-sm font-semibold rounded-xl transition-colors">
                            Set Semula
                        </a>
                    @endif
                </div>
            </form>

            <!-- Quick Filter Chips (Kiri) & Butang Cetak Semua Kod QR (Kanan pada Desktop lg:) -->
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 pt-3 border-t border-slate-100">
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Kategori Pantas:</span>
                    <a href="{{ route('admin.qrcode.index') }}" 
                       class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ empty($categoryId) || $categoryId === 'all' ? 'bg-[#1B2A4A] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        Semua
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('admin.qrcode.index', ['category_id' => $cat->id, 'q' => $search]) }}" 
                           class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ (string)$categoryId === (string)$cat->id ? 'bg-[#6B1D2F] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $cat->name_ms }} ({{ $cat->equipments_count }})
                        </a>
                    @endforeach
                </div>

                <a href="{{ route('admin.qrcode.print', request()->query()) }}" 
                   target="_blank"
                   class="hidden lg:inline-flex w-fit shrink-0 items-center gap-2.5 px-5 py-2.5 rounded-xl bg-[#6B1D2F] hover:bg-[#521624] text-white text-xs sm:text-sm font-bold shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Semua Kod QR (Lembaran A4)</span>
                </a>
            </div>
        </div>

        <!-- LIST OF EQUIPMENT QR CARDS -->
        @if($equipments->isEmpty())
            <div class="bg-white p-12 rounded-3xl border border-slate-200 text-center space-y-3">
                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-slate-800">Tiada Alatan Dijumpai</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">
                    Tiada alatan padan dengan kriteria carian atau tapisan kategori anda.
                </p>
                <div class="pt-2">
                    <a href="{{ route('admin.qrcode.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-colors">
                        Lihat Semua Alatan
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($equipments as $item)
                    @php
                        $qrTargetUrl = url('/sudut-ilmu/' . $item->id);
                        $qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=260x260&margin=10&data=' . urlencode($qrTargetUrl);
                    @endphp
                    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs hover:shadow-md transition-all p-5 flex flex-col justify-between group">
                        
                        <!-- Top Info: Equipment details -->
                        <div class="space-y-3.5">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200/80 p-1">
                                        <img src="{{ asset($item->image) }}" 
                                             alt="{{ $item->name_ms }}" 
                                             class="w-full h-full object-contain mix-blend-multiply"
                                             onerror="this.src='{{ asset('images/logo_upsi.png') }}'">
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-1.5">
                                            <span class="px-2 py-0.5 rounded-md bg-slate-900 text-white font-mono text-[11px] font-extrabold tracking-wide">
                                                {{ $item->code }}
                                            </span>
                                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold">
                                                {{ $item->category->name_ms ?? 'Fizik' }}
                                            </span>
                                        </div>
                                        <h3 class="text-sm font-extrabold text-slate-900 mt-1 leading-tight line-clamp-1">
                                            {{ $item->name_ms }}
                                        </h3>
                                        <div class="text-[11px] text-slate-400 italic line-clamp-1">
                                            {{ $item->name_en }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- QR Code Preview Box -->
                            <div class="bg-slate-50 border border-slate-200/70 rounded-2xl p-4 flex flex-col items-center justify-center relative">
                                <div class="bg-white p-2.5 rounded-xl shadow-xs border border-slate-200/80">
                                    <img src="{{ $qrApiUrl }}" 
                                         alt="Kod QR {{ $item->code }}" 
                                         class="w-36 h-36 object-contain"
                                         loading="lazy">
                                </div>
                                <div class="mt-2.5 text-center">
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500">
                                        <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Imbas terus ke Sudut Ilmu
                                    </span>
                                </div>
                            </div>

                            <!-- URL Target Pill -->
                            <div class="bg-slate-100/80 rounded-xl p-2.5 flex items-center justify-between gap-2 text-xs">
                                <div class="truncate text-slate-600 font-mono text-[11px]">
                                    {{ $qrTargetUrl }}
                                </div>
                                <button type="button" 
                                        @click="copyUrl('{{ $qrTargetUrl }}', '{{ $item->code }}')"
                                        title="Salin Pautan" 
                                        class="shrink-0 text-slate-400 hover:text-slate-700 p-1 rounded-md hover:bg-slate-200 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Card Action Buttons -->
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2">
                            <!-- Single Print Button -->
                            <a href="{{ route('admin.qrcode.print', ['id' => $item->id]) }}" 
                               target="_blank"
                               class="flex-1 py-2 px-3 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 hover:text-slate-900 text-xs font-bold transition-colors flex items-center justify-center gap-1.5 shadow-2xs">
                                <svg class="w-3.5 h-3.5 text-[#6B1D2F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                <span>Cetak Pelekat</span>
                            </a>

                            <!-- Download Image Button -->
                            <button type="button" 
                                    @click="downloadQr('{{ $qrApiUrl }}', 'QR-{{ $item->code }}.png')"
                                    class="p-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 hover:text-slate-900 transition-colors shadow-2xs" 
                                    title="Muat Turun Gambar QR (PNG)">
                                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                            </button>

                            <!-- Direct External Link Preview -->
                            <a href="{{ $qrTargetUrl }}" 
                               target="_blank"
                               class="p-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 hover:text-slate-900 transition-colors shadow-2xs" 
                               title="Buka Pautan Sudut Ilmu">
                                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif

        <!-- Toast Notification for Copying -->
        <div x-show="toastShow" 
             x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform translate-y-4"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform translate-y-4"
             class="fixed bottom-6 right-6 z-50 bg-slate-900 text-white px-4 py-3 rounded-2xl shadow-xl flex items-center gap-3 border border-white/10 text-xs">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span x-text="toastMessage"></span>
        </div>
    </div>

    @push('scripts')
    <script>
        function qrcodeCenter() {
            return {
                toastShow: false,
                toastMessage: '',
                copyUrl(url, code) {
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(url).then(() => {
                            this.showToast(`Pautan QR untuk ${code} berjaya disalin!`);
                        }).catch(() => {
                            this.showToast(`Pautan: ${url}`);
                        });
                    } else {
                        this.showToast(`Pautan: ${url}`);
                    }
                },
                showToast(msg) {
                    this.toastMessage = msg;
                    this.toastShow = true;
                    setTimeout(() => {
                        this.toastShow = false;
                    }, 2800);
                },
                downloadQr(apiUrl, filename) {
                    fetch(apiUrl)
                        .then(res => res.blob())
                        .then(blob => {
                            const a = document.createElement('a');
                            a.href = URL.createObjectURL(blob);
                            a.download = filename;
                            document.body.appendChild(a);
                            a.click();
                            document.body.removeChild(a);
                        })
                        .catch(() => {
                            window.open(apiUrl, '_blank');
                        });
                }
            }
        }
    </script>
    @endpush
</x-admin-layout>

