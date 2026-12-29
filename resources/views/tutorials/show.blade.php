<x-app-layout>
    <div class="w-full max-w-7xl mx-auto space-y-4 sm:space-y-5" 
         x-data="{ 
             loanModalOpen: false, 
             activeTab: 'fungsi',
             videoModalOpen: false,
             openVideoModal() {
                 this.videoModalOpen = true;
                 this.$nextTick(() => {
                     if (this.$refs.videoPlayer) {
                         this.$refs.videoPlayer.play().catch(() => {});
                     }
                 });
             },
             closeVideoModal() {
                 this.videoModalOpen = false;
                 if (this.$refs.videoPlayer) {
                     this.$refs.videoPlayer.pause();
                 }
             }
         }">
        
        <!-- TOP NAVIGATION & HEADER -->
        <div>
            <a href="{{ route('equipments.index') }}" 
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-[#6B1D2F] transition-colors mb-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <span>Kembali ke Cari Alat</span>
            </a>

            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    Sudut Ilmu & Perincian Instrumen
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Panduan terperinci fungsi amali, spesifikasi teknikal, dan langkah keselamatan penggunaan makmal.
                </p>
            </div>
        </div>

        <!-- MAIN 2-COLUMN SECTION (EQUAL HEIGHT ALIGNMENT - SOLID PROPORTIONS) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-stretch">
            
            <!-- SISI KIRI: Foto & Maklumat Alat (5 Columns - Height Matched to Right Card) -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/90 shadow-sm p-5 sm:p-6 flex flex-col justify-between h-full space-y-4">
                
                <div class="space-y-4">
                    <!-- Kad Mini Video Interaktif (Pratonton Video dengan Estetik iOS Clear Glassmorphism) -->
                    <div @click="openVideoModal()" 
                         role="button"
                         tabindex="0"
                         @keydown.enter="openVideoModal()"
                         @keydown.space.prevent="openVideoModal()"
                         title="Tonton Video Tutorial - {{ $equipment->name_en }}"
                         class="relative rounded-2xl overflow-hidden bg-slate-950 h-56 sm:h-64 w-full shrink-0 shadow-md group cursor-pointer select-none transition-all duration-300 hover:shadow-2xl ring-1 ring-slate-900/10 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]">
                        
                        <!-- Poster Imej Video Alatan -->
                        <img src="{{ $equipment->image ?? ($tutorial->image ?? '/images/equipments/micrometer.jpg') }}" 
                             alt="Poster Video {{ $equipment->name_en }}" 
                             class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-106">

                        <!-- Lapisan Gelap Lembut Sinematik (Pusat Lutsinar Supaya Objek Alat Tidak Terlindung) -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-transparent to-black/30 group-hover:from-black/75 transition-colors duration-300"></div>

                        <!-- Kategori Lencana (Atas Kiri) -->
                        <span class="absolute top-3 left-3 z-20 px-3 py-1 bg-black/40 backdrop-blur-xl text-white text-xs font-bold rounded-lg shadow-md border border-white/15 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#FF6B4A]"></span>
                            <span>{{ $equipment->category->name ?? 'Pengukuran' }}</span>
                        </span>

                        <!-- Status Ketersediaan Lencana (Atas Kanan) -->
                        @if($equipment && $equipment->canBeBorrowed())
                            <span class="absolute top-3 right-3 z-20 px-3 py-1 rounded-lg text-xs font-black shadow-md bg-emerald-500/85 text-white backdrop-blur-xl border border-white/20">
                                Available
                            </span>
                        @else
                            <span class="absolute top-3 right-3 z-20 px-3 py-1 rounded-lg text-xs font-black shadow-md bg-rose-500/85 text-white backdrop-blur-xl border border-white/20">
                                Not Available
                            </span>
                        @endif

                        <!-- Ikon Play Kaca Lutsinar Ultra-Transparent 3D Gaya iOS Clear (Terapung Bersih di Tengah) -->
                        <div class="absolute inset-0 z-20 flex items-center justify-center pointer-events-none">
                            <div class="relative w-16 h-16 sm:w-18 sm:h-18 rounded-full bg-white/10 backdrop-blur-md border border-white/30 shadow-xl shadow-black/25 flex items-center justify-center transition-all duration-300 ease-out group-hover:scale-110 group-hover:bg-white/20 group-hover:border-white/50 group-active:scale-95 overflow-hidden">
                                <!-- Inner Specular Highlight / Sorotan Cahaya Kaca Bahagian Atas -->
                                <div class="absolute inset-x-0 top-0 h-1/2 bg-gradient-to-b from-white/35 to-transparent rounded-t-full pointer-events-none"></div>
                                <div class="absolute inset-0 rounded-full ring-1 ring-inset ring-white/25 pointer-events-none"></div>
                                <!-- Ikon Play Putih -->
                                <svg class="w-6 h-6 sm:w-7 sm:h-7 text-white fill-current ml-0.5 drop-shadow-md relative z-10 transition-transform duration-300 group-hover:scale-105" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                            </div>
                        </div>

                        <!-- Sudut Bawah Kanan: Butang Kapsul Kaca Lutsinar 3D "Tonton Video Tutorial >" -->
                        <div class="absolute bottom-3 right-3 z-20">
                            <div class="px-3.5 py-1.5 rounded-full bg-black/40 group-hover:bg-black/55 backdrop-blur-xl border border-white/25 group-hover:border-white/45 text-white text-xs font-semibold shadow-xl shadow-black/35 flex items-center gap-2 transition-all duration-300 ring-1 ring-inset ring-white/10">
                                <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                                <span>Tonton Video Tutorial</span>
                                <svg class="w-3.5 h-3.5 text-white/80 group-hover:text-white group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Title & Descriptions -->
                    <div class="space-y-1.5">
                        <div class="text-xs font-extrabold uppercase tracking-wider text-[#FF6B4A]">
                            {{ $equipment->category->name ?? 'Pengukuran' }}
                        </div>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-snug">
                            {{ $equipment->name_en ?? ($equipment->name ?? $tutorial->title) }}
                        </h2>
                        <div class="text-sm font-semibold text-slate-500">
                            {{ $equipment->name_ms ?? ($equipment->malay_name ?? $tutorial->subtitle) }}
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed pt-1 line-clamp-2">
                            {{ $tutorial->description ?? $equipment->description }}
                        </p>
                    </div>
                </div>

                <!-- STOK & LOKASI SUMMARY BOX -->
                <div class="p-4 bg-slate-50 rounded-2xl text-xs sm:text-sm space-y-2.5 border border-slate-100">
                    <div class="flex justify-between items-center text-slate-600">
                        <span>ID Inventori:</span>
                        <strong class="font-mono text-slate-900 font-bold">{{ $equipment->code ?? '-' }}</strong>
                    </div>

                    <!-- Nisbah Baki Stok / Total Kuantiti -->
                    <div class="flex justify-between items-center text-slate-600">
                        <span>Nisbah Ketersediaan Stok:</span>
                        <span class="font-extrabold {{ ($equipment && $equipment->available_quantity > 0) ? 'text-emerald-700' : 'text-rose-600' }}">
                            {{ $equipment->available_quantity ?? 0 }} / {{ $equipment->total_quantity ?? 0 }} unit
                        </span>
                    </div>

                    @if($equipment && $equipment->active_borrowed_quantity > 0)
                        <div class="flex justify-between items-center text-slate-600 pt-2 border-t border-slate-200/60">
                            <span>Sedang Dipinjam:</span>
                            <span class="font-semibold text-amber-700">{{ $equipment->active_borrowed_quantity }} unit</span>
                        </div>
                    @endif


        

                    <!-- Lokasi Rak Simpanan -->
                    <div class="flex justify-between items-center text-slate-600 pt-2 border-t border-slate-200/60">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-[#6B1D2F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Lokasi Rak Simpanan:</span>
                        </span>
                        <strong class="text-slate-900 font-bold">{{ $equipment->location ?? 'Makmal Fizik 1, Rak A' }}</strong>
                    </div>

                    <div class="flex justify-between items-center text-slate-500 pt-2 border-t border-slate-200/60 text-xs">
                        <span>Kesukaran Amali: <strong class="text-slate-800">{{ $tutorial->difficulty_level ?? 'Asas' }}</strong></span>
                        <span>Masa Bacaan: <strong class="text-slate-800">{{ $tutorial->read_duration ?? '3 min' }}</strong></span>
                    </div>
                </div>

            </div>

            <!-- SISI KANAN: 2 KAD BERASINGAN (KAD TAB KANDUNGAN & KAD STATUS/PINJAM DI BAWAHNYA) -->
            <div class="lg:col-span-7 flex flex-col justify-between h-full gap-4">
                
                <!-- KAD 1 (ATAS): TAB KANDUNGAN FUNGSI / SPESIFIKASI / PROSEDUR -->
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm flex flex-col flex-1 overflow-hidden min-h-0">
                    
                    <!-- TAB HEADERS MENDATAR -->
                    <div class="flex items-center border-b border-slate-200/90 px-6 sm:px-7 pt-3.5 sm:pt-4 gap-6 sm:gap-8 overflow-x-auto text-sm font-bold shrink-0 bg-white">
                        <!-- Tab 1: FUNGSI -->
                        <button type="button" 
                                @click="activeTab = 'fungsi'" 
                                class="pb-3 border-b-2 transition-all relative whitespace-nowrap cursor-pointer uppercase tracking-wide"
                                :class="activeTab === 'fungsi' ? 'border-[#6B1D2F] text-slate-900 font-extrabold' : 'border-transparent text-slate-400 hover:text-slate-600'">
                            FUNGSI
                        </button>
                        
                        <!-- Tab 2: SPESIFIKASI -->
                        <button type="button" 
                                @click="activeTab = 'spesifikasi'" 
                                class="pb-3 border-b-2 transition-all relative whitespace-nowrap cursor-pointer uppercase tracking-wide"
                                :class="activeTab === 'spesifikasi' ? 'border-[#6B1D2F] text-slate-900 font-extrabold' : 'border-transparent text-slate-400 hover:text-slate-600'">
                            SPESIFIKASI
                        </button>

                        <!-- Tab 3: PROSEDUR PENGGUNAAN & LANGKAH KESELAMATAN -->
                        <button type="button" 
                                @click="activeTab = 'prosedur'" 
                                class="pb-3 border-b-2 transition-all relative whitespace-nowrap cursor-pointer uppercase tracking-wide"
                                :class="activeTab === 'prosedur' ? 'border-[#6B1D2F] text-slate-900 font-extrabold' : 'border-transparent text-slate-400 hover:text-slate-600'">
                            PROSEDUR PENGGUNAAN & LANGKAH KESELAMATAN
                        </button>
                    </div>

                    <!-- TAB CONTENT AREA -->
                    <div class="p-4 sm:p-5 space-y-3.5 flex-1 overflow-y-auto">
                        
                        <!-- TAB 1: FUNGSI -->
                        <div x-show="activeTab === 'fungsi'" class="space-y-4 animate-in fade-in duration-150">
                            <div>
                                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                                    {{ $tutorial->title }}
                                </h3>
                                <p class="text-sm sm:text-base text-slate-600 mt-1.5 leading-relaxed">
                                    {{ $tutorial->description ?? $equipment->description }}
                                </p>
                            </div>

                            <!-- Senarai Poin Fungsi Utama dengan Ikon Semakan Hijau (p-3.5 sm:p-4) -->
                            <div class="space-y-3 pt-1">
                                @if(is_array($tutorial->content_main_function))
                                    @foreach($tutorial->content_main_function as $point)
                                        <div class="flex items-start gap-3.5 p-3.5 sm:p-4 rounded-2xl bg-slate-50 border border-slate-100 hover:bg-slate-50/80 transition-colors">
                                            <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                            <div class="space-y-0.5">
                                                <div class="text-base font-bold text-slate-900">
                                                    {{ $point['title'] ?? '' }}
                                                </div>
                                                <div class="text-sm text-slate-600 leading-relaxed">
                                                    {{ $point['desc'] ?? '' }}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 text-sm text-slate-700 leading-relaxed">
                                        Instrumen fizik ini direka khas untuk tujuan eksperimen dan amali pelajar Fakulti Sains & Matematik.
                                    </div>
                                @endif


        
                            </div>
                        </div>

                        <!-- TAB 2: SPESIFIKASI (HANYA PARAMETER TEKNIKAL - TIADA KOD, KATEGORI, LOKASI, STOK) -->
                        <div x-show="activeTab === 'spesifikasi'" x-cloak class="space-y-4 animate-in fade-in duration-150">
                            <div>
                                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                                    Parameter & Kejituan Makmal
                                </h3>
                                <p class="text-sm text-slate-500 mt-1 leading-relaxed">
                                    Parameter teknikal, toleransi dan piawaian kalibrasi peralatan fizik ini.
                                </p>
                            </div>

                            @php
                                $duplicateLabels = [
                                    'id / kod inventori', 'kod inventori', 'kod',
                                    'kategori peralatan', 'kategori makmal', 'kategori',
                                    'lokasi simpanan rak', 'lokasi simpanan', 'lokasi',
                                    'nisbah baki / jumlah stok', 'nisbah baki', 'jumlah stok makmal', 'jumlah stok',
                                    'status ketersediaan', 'status'
                                ];
                                $technicalSpecs = [];
                                if (is_array($tutorial->content_specifications)) {
                                    foreach ($tutorial->content_specifications as $spec) {
                                        $label = strtolower(trim($spec['label'] ?? ''));
                                        if (!in_array($label, $duplicateLabels)) {
                                            $technicalSpecs[] = $spec;
                                        }
                                    }
                                }
                            @endphp

                            <div class="border border-slate-200/90 rounded-2xl overflow-hidden divide-y divide-slate-100 text-sm">
                                @if(count($technicalSpecs) > 0)
                                    @foreach($technicalSpecs as $spec)
                                        <div class="grid grid-cols-1 sm:grid-cols-2 p-3.5 sm:p-4 bg-white hover:bg-slate-50/80 transition-colors gap-1 sm:gap-4">
                                            <span class="font-semibold text-slate-600">{{ $spec['label'] ?? '' }}</span>
                                            <span class="text-slate-900 font-bold">{{ $spec['value'] ?? '' }}</span>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="grid grid-cols-1 sm:grid-cols-2 p-3.5 sm:p-4 bg-white hover:bg-slate-50/80 transition-colors gap-1 sm:gap-4">
                                        <span class="font-semibold text-slate-600">Kejituan / Ketepatan</span>
                                        <span class="text-slate-900 font-bold">±0.01 unit skala amali</span>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 p-3.5 sm:p-4 bg-white hover:bg-slate-50/80 transition-colors gap-1 sm:gap-4">
                                        <span class="font-semibold text-slate-600">Piawaian Makmal</span>
                                        <span class="text-slate-900 font-bold">Piawaian Makmal Fizik FSM UPSI</span>
                                    </div>
                                @endif


        
                            </div>

                            @if($equipment && $equipment->spec)
                                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-sm text-slate-800 leading-relaxed font-mono">
                                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1 font-serif">
                                        Spesifikasi Teknikal Radas
                                    </div>
                                    {{ $equipment->spec }}
                                </div>
                            @endif


        
                        </div>

                        <!-- TAB 3: PROSEDUR PENGGUNAAN & LANGKAH KESELAMATAN -->
                        <div x-show="activeTab === 'prosedur'" x-cloak class="space-y-3 animate-in fade-in duration-150">
                            <div class="pb-2 border-b border-slate-100">
                                <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">
                                    Langkah Amali Berurutan & Pencegahan Ralat
                                </h3>
                                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                                    Ikuti tatacara pengendalian amali demi keselamatan diri serta mengelakkan ralat sukatan.
                                </p>
                            </div>

                            <div class="space-y-2">
                                @if(is_array($tutorial->content_usage))
                                    @foreach($tutorial->content_usage as $step)
                                        <div class="py-2 px-3 sm:py-2.5 sm:px-3.5 rounded-xl border border-slate-200/90 bg-slate-50/70 space-y-0.5 hover:bg-slate-50 transition-colors">
                                            <div class="font-semibold text-xs sm:text-sm text-[#6B1D2F] flex items-center gap-2.5">
                                                <span class="w-5 h-5 rounded-md bg-[#6B1D2F]/10 text-[#6B1D2F] flex items-center justify-center text-[10px] font-mono font-bold shrink-0">
                                                    {{ $loop->iteration }}
                                                </span>
                                                <span>{{ $step['step'] ?? '' }}</span>
                                            </div>
                                            <p class="text-xs text-slate-600 pl-7 leading-relaxed">
                                                {{ $step['detail'] ?? '' }}
                                            </p>
                                        </div>
                                    @endforeach
                                @endif


        

                                @if($equipment && $equipment->usage_instructions)
                                    <div class="py-2.5 px-3 bg-slate-50 rounded-xl border border-slate-100 text-xs text-slate-700 leading-relaxed">
                                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5 font-serif">
                                            Panduan Keselamatan Tambahan
                                        </div>
                                        {{ $equipment->usage_instructions }}
                                    </div>
                                @endif


        
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KAD 2 (BAWAH): KAD BERASINGAN UNTUK STATUS & PINJAM SEKARANG -->
                <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 shadow-sm p-4 sm:px-6 sm:py-4 flex flex-col sm:flex-row items-center justify-between gap-4 shrink-0">
                    <!-- Bahagian Kiri: Status, Baki Stok & Lokasi Simpanan Rak -->
                    <div class="flex flex-wrap items-center gap-2.5 sm:gap-4 text-center sm:text-left justify-center sm:justify-start">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Status:</span>
                            @if($equipment && $equipment->canBeBorrowed())
                                <span class="px-3 py-1 rounded-full text-xs font-black bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">
                                    Available
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-black bg-rose-50 text-rose-700 border border-rose-200 shadow-2xs">
                                    Not Available
                                </span>
                            @endif


        
                        </div>

                        <span class="text-slate-300 hidden sm:inline">•</span>

                        <div class="text-xs sm:text-sm font-bold text-slate-800">
                            Baki: <span class="{{ ($equipment && $equipment->available_quantity > 0) ? 'text-emerald-700 font-extrabold' : 'text-rose-600 font-extrabold' }}">{{ $equipment->available_quantity ?? 0 }} / {{ $equipment->total_quantity ?? 0 }} unit</span>
                        </div>

                        <span class="text-slate-300 hidden sm:inline">•</span>

                        <!-- Jangka Pulang Terdekat (2 rekod pinjaman aktif disusun terawal) -->
                        <div class="flex items-center gap-1.5 text-xs">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Jangka Pulang Terdekat:</span>
                            @php
                                $returnsList = $upcomingReturns ?? ($equipment ? $equipment->upcoming_returns : collect());
                            @endphp
                            @if($returnsList && $returnsList->isNotEmpty())
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    @foreach($returnsList as $index => $item)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200/90 shadow-2xs font-mono">
                                            <span class="text-amber-600/80 font-serif font-semibold text-[10px]">Tarikh {{ $index + 1 }}:</span>
                                            <span>{{ $item->return_date ? $item->return_date->format('d/m/Y') : '-' }}</span>
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-xs text-slate-400 font-medium">Tiada giliran menunggu</span>
                            @endif


        
                        </div>

                        <span class="text-slate-300 hidden sm:inline">•</span>

                        <div class="flex items-center gap-1.5 text-xs text-slate-500">
                            <svg class="w-3.5 h-3.5 text-[#6B1D2F] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Rak: <strong class="text-slate-800 font-semibold">{{ $equipment->location ?? 'Makmal Fizik 1, Rak A' }}</strong></span>
                        </div>
                    </div>

                    {{-- Bahagian Kanan: Butang Utama Pinjam Sekarang --}}
                    <div class="shrink-0 w-full sm:w-auto">
                        @if($equipment && $equipment->canBeBorrowed())
                            <button @click="loanModalOpen = true" 
                                    type="button" 
                                    class="w-full sm:w-auto px-6 sm:px-7 py-3 bg-[#FF6B4A] hover:bg-[#FF5733] text-white text-xs sm:text-sm font-extrabold rounded-2xl shadow-md shadow-[#FF6B4A]/25 transition-all flex items-center justify-center gap-2 cursor-pointer group hover:scale-[1.02]">
                                <svg class="w-4 h-4 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4" />
                                </svg>
                                <span>Pinjam Sekarang</span>
                            </button>
                        @else
                            <button type="button" 
                                    disabled
                                    class="w-full sm:w-auto px-6 py-3 bg-slate-200 text-slate-400 text-xs sm:text-sm font-bold rounded-2xl cursor-not-allowed">
                                Permohonan Disekat
                            </button>
                        @endif


        
                    </div>
                </div>

            </div>

        </div>

        {{-- Loan Application Modal --}}
        @if($equipment && $equipment->canBeBorrowed())
            <div x-show="loanModalOpen"
                 x-cloak
                 style="display: none;"
                 :class="loanModalOpen ? 'pointer-events-auto' : 'hidden pointer-events-none'"
                 :aria-hidden="(!loanModalOpen).toString()"
                 @keydown.escape.window="loanModalOpen = false"
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto">
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"
                     :class="loanModalOpen ? 'pointer-events-auto' : 'pointer-events-none'"
                     @click="loanModalOpen = false"></div>

                <div class="relative bg-white rounded-3xl max-w-lg w-full max-h-[90dvh] overflow-y-auto p-6 sm:p-7 shadow-2xl border border-slate-100 z-10 animate-in fade-in zoom-in-95 duration-150">
                    <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">Permohonan Pinjaman Radas</h3>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $equipment->name_en }} ({{ $equipment->code }})</p>
                        </div>
                        <button @click="loanModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
                    </div>

                    <form action="{{ route('loans.store') }}" 
                          method="POST" 
                          class="mt-4 space-y-3.5"
                          x-data="{
                              loanDate: '{{ date('Y-m-d') }}',
                              durationDays: 3,
                              durationDropdownOpen: false,
                              returnDateValue: '{{ date('Y-m-d', strtotime('+3 days')) }}',
                              returnDateFormatted: '{{ date('d/m/Y', strtotime('+3 days')) }}',
                              selectDuration(days) {
                                  this.durationDays = days;
                                  this.durationDropdownOpen = false;
                                  this.calculateReturnDate();
                              },
                              calculateReturnDate() {
                                  if (!this.loanDate) return;
                                  const parts = this.loanDate.split('-');
                                  if (parts.length === 3) {
                                      const y = parseInt(parts[0], 10);
                                      const m = parseInt(parts[1], 10) - 1;
                                      const d = parseInt(parts[2], 10);
                                      const dt = new Date(y, m, d);
                                      const days = parseInt(this.durationDays, 10) || 1;
                                      dt.setDate(dt.getDate() + days);

                                      const resY = dt.getFullYear();
                                      const resM = String(dt.getMonth() + 1).padStart(2, '0');
                                      const resD = String(dt.getDate()).padStart(2, '0');

                                      this.returnDateValue = `${resY}-${resM}-${resD}`;
                                      this.returnDateFormatted = `${resD}/${resM}/${resY}`;
                                  }
                              }
                          }"
                          x-init="calculateReturnDate()">
                        @csrf
                        <input type="hidden" name="equipment_id" value="{{ $equipment->id }}">

                        <div class="p-3 bg-slate-50 rounded-xl text-xs flex items-center justify-between border border-slate-100">
                            <div>
                                <span class="text-slate-400">Pemohon:</span>
                                <strong class="text-slate-800 ml-1">{{ Auth::user()->name }}</strong>
                            </div>
                            <span class="text-slate-500 font-mono">{{ Auth::user()->username }}</span>
                        </div>

                        <!-- Quantity Selector -->
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-xs font-semibold text-slate-700">Kuantiti Dipinjam *</label>
                                <span class="text-[11px] text-slate-500">Baki sedia ada: <strong class="text-slate-800">{{ $equipment->available_quantity }} unit</strong></span>
                            </div>
                            <input type="number" 
                                   name="quantity" 
                                   value="1" 
                                   min="1" 
                                   max="{{ min(5, $equipment->available_quantity) }}" 
                                   required 
                                   class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20">
                            <p class="text-[10px] text-slate-400 mt-1">Maksimum permohonan setiap sesi: {{ min(5, $equipment->available_quantity) }} unit.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tarikh Ambil *</label>
                                <input type="date" 
                                       name="loan_date" 
                                       x-model="loanDate"
                                       @input="calculateReturnDate()"
                                       @change="calculateReturnDate()"
                                       value="{{ date('Y-m-d') }}" 
                                       min="{{ date('Y-m-d') }}"
                                       required 
                                       class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] transition-all">
                                <div class="mt-2 p-2 bg-slate-50/70 border border-slate-200/60 rounded-lg text-[11px] text-slate-500 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>Mula diambil hari ini atau tarikh pilihan.</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tempoh Pinjaman *</label>
                                <div class="relative" @click.outside="durationDropdownOpen = false">
                                    <!-- Hidden input untuk submit borang tempoh pinjaman -->
                                    <input type="hidden" name="duration_days" :value="durationDays" value="3">

                                    <!-- Butang Pencetus Dropdown Tempoh Pinjaman -->
                                    <button type="button" 
                                            @click="durationDropdownOpen = !durationDropdownOpen" 
                                            class="w-full p-2.5 pr-9 bg-slate-50 hover:bg-slate-100/70 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 text-left flex items-center justify-between focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] cursor-pointer transition-all shadow-2xs">
                                        <span x-text="durationDays ? durationDays + ' Hari' : '-- Pilih Tempoh Pinjaman --'">3 Hari</span>
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                                            <svg class="w-4 h-4 transition-transform duration-200" 
                                                 :class="durationDropdownOpen ? 'rotate-180 text-[#6B1D2F]' : ''" 
                                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </div>
                                    </button>

                                    <!-- Kotak Senarai Pilihan Berskrol (Scrollable Dropdown List: max-h-60 & overflow-y-auto) -->
                                    <div x-show="durationDropdownOpen" 
                                         x-cloak
                                         x-transition:enter="transition ease-out duration-150"
                                         x-transition:enter-start="opacity-0 translate-y-1 scale-98"
                                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                         x-transition:leave="transition ease-in duration-100"
                                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                         x-transition:leave-end="opacity-0 translate-y-1 scale-98"
                                         class="absolute left-0 right-0 top-full mt-1.5 z-50 bg-white border border-slate-200 rounded-xl shadow-xl max-h-60 overflow-y-auto p-1.5 space-y-0.5">
                                        @for($d = 1; $d <= 30; $d++)
                                            <button type="button" 
                                                    @click="selectDuration({{ $d }})" 
                                                    class="w-full text-left px-3 py-2 rounded-lg text-xs font-medium transition-colors flex items-center justify-between"
                                                    :class="durationDays === {{ $d }} ? 'bg-[#6B1D2F] text-white font-bold shadow-2xs' : 'text-slate-700 hover:bg-slate-100'">
                                                <span>{{ $d }} Hari</span>
                                                <template x-if="durationDays === {{ $d }}">
                                                    <svg class="w-3.5 h-3.5 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </template>
                                            </button>
                                        @endfor
                                    </div>
                                </div>

                                <!-- Hidden input untuk return_date sebenar -->
                                <input type="hidden" name="return_date" :value="returnDateValue" value="{{ date('Y-m-d', strtotime('+3 days')) }}">

                                <!-- Paparan Automatik Tarikh Penghantaran (Auto-calculated Return Date) -->
                                <div class="mt-2 bg-slate-50/80 border border-slate-200/90 rounded-xl p-2.5 flex items-center justify-between shadow-2xs">
                                    <span class="text-xs font-medium text-slate-600">Tarikh Pemulangan:</span>
                                    <span class="text-xs font-medium text-emerald-700 flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                        <span x-text="returnDateFormatted">{{ date('d/m/Y', strtotime('+3 days')) }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tujuan Pinjaman</label>
                            <div class="relative">
                                <select name="purpose" required class="w-full p-2.5 pr-9 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] appearance-none cursor-pointer transition-all">
                                    <option value="" disabled selected>-- Pilih Tujuan Pinjaman --</option>
                                    <option value="Eksperimen dalam makmal">Eksperimen dalam makmal</option>
                                    <option value="Eksperimen diluar makmal (Nyatakan tempat di Catatan Tambahan)">Eksperimen diluar makmal (Nyatakan tempat di Catatan Tambahan)</option>
                                    <option value="Projek Tahun Akhir (FYP)">Projek Tahun Akhir (FYP)</option>
                                    <option value="Penyelidikan Pascasiswazah / Pensyarah">Penyelidikan Pascasiswazah / Pensyarah</option>
                                    <option value="Latihan Mengajar / Demonstrasi Pengajaran">Latihan Mengajar / Demonstrasi Pengajaran</option>
                                    <option value="Lain-lain (Nyatakan di Catatan Tambahan)">Lain-lain (Nyatakan di Catatan Tambahan)</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan (Pilihan)</label>
                            <textarea name="notes" rows="2" placeholder="Sebarang keperluan aksesori atau kabel sambungan..." class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800"></textarea>
                        </div>

                        <div class="pt-2 flex items-center justify-end gap-3">
                            <button type="button" @click="loanModalOpen = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FF6B4A] hover:bg-[#FF5733] text-white text-xs font-bold shadow-md shadow-[#FF6B4A]/25 cursor-pointer">
                                Hantar Permohonan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- MODAL TONTON VIDEO TUTORIAL (REKA BENTUK FLOATING CARD MINIMALIS) -->
        <div x-show="videoModalOpen"
             x-cloak
             style="display: none;"
             :class="videoModalOpen ? 'pointer-events-auto' : 'hidden pointer-events-none'"
             :aria-hidden="(!videoModalOpen).toString()"
             class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6"
             @keydown.escape.window="closeVideoModal()">

            <!-- Backdrop Blur Separa Telus Gelap Mendalam -->
            <div class="fixed inset-0 bg-black/60 backdrop-blur-md transition-opacity"
                 :class="videoModalOpen ? 'pointer-events-auto' : 'pointer-events-none'"
                 x-show="videoModalOpen"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeVideoModal()"></div>

            <!-- Modal Dialog Container (Floating Tab Kaca Lutsinar Frosted Glass) -->
            <div class="relative bg-slate-950/80 backdrop-blur-2xl text-white rounded-2xl max-w-4xl w-full shadow-2xl shadow-black/70 border border-white/20 ring-1 ring-white/10 overflow-hidden z-10 flex flex-col"
                 x-show="videoModalOpen"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-2">
                
                <!-- Modal Floating Header (Kaca Lutsinar Frosted Glass) -->
                <div class="flex items-center justify-between px-5 py-3.5 sm:px-6 sm:py-4 bg-white/5 backdrop-blur-md border-b border-white/10">
                    <div class="flex items-center gap-3 min-w-0">
                        <!-- Ikon Bulat Tona Warna Blue Black + Maroon (Tema Rasmi PUB) -->
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#0F172A]/90 via-[#1B2A4A]/90 to-[#6B1D2F]/90 text-white flex items-center justify-center shadow-md border border-white/20 ring-1 ring-inset ring-white/15 shrink-0">
                            <svg class="w-3.5 h-3.5 fill-current ml-0.5 text-white" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <!-- Tajuk Modal Dinamik: "Cara penggunaan [Nama Alatan]" -->
                            <h3 class="font-bold text-white text-sm sm:text-base tracking-tight truncate">
                                Cara penggunaan {{ $equipment->name_en }}
                            </h3>
                            <p class="text-[11px] sm:text-xs text-slate-400 truncate mt-0.5">
                                {{ $equipment->name_ms }} • <span class="font-mono text-slate-300">{{ $equipment->code }}</span>
                            </p>
                        </div>
                    </div>

                    <!-- Butang Tutup (X) Terapung Kaca Lutsinar -->
                    <button type="button" 
                            @click="closeVideoModal()" 
                            class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 active:scale-95 text-slate-300 hover:text-white flex items-center justify-center transition-all cursor-pointer shrink-0 ml-3 border border-white/20 backdrop-blur-md shadow-sm"
                            title="Tutup (Esc)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Video Player Container (Pemain Video Tempatan HTML5 Sahaja) -->
                <div class="bg-black/90 w-full relative flex items-center justify-center overflow-hidden">
                    <video x-ref="videoPlayer" 
                           controls 
                           autoplay 
                           playsinline 
                           class="w-full aspect-video object-contain bg-black">
                        <source src="{{ asset('videos/equipments/' . $equipment->slug . '.mp4') }}" type="video/mp4">
                        Pelayar web anda tidak menyokong tag video HTML5.
                    </video>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
