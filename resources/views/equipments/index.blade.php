<x-app-layout>
    <div class="flex-1 flex flex-col w-full max-w-7xl lg:max-w-none lg:px-6 xl:px-8 mx-auto pb-6"
         x-data="{ filterDrawerOpen: false }"
         @keydown.escape.window="filterDrawerOpen = false">

        <!-- BARIS 1 (MOBILE < lg SAHAJA): BAR CARIAN & BUTANG TAPIS — DISEMBUNYIKAN PADA DESKTOP (GUNA BAR CARIAN HEADER ATAS) -->
        <div class="flex lg:hidden items-stretch gap-2.5 mb-2.5 shrink-0">
            <!-- Search Input Box -->
            <form action="{{ route('equipments.index') }}" method="GET" class="flex-1 min-w-0 relative">
                @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

                <div class="relative flex items-center h-full">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari nama alat, kod PHY, atau lokasi..."
                           class="w-full pl-10 pr-20 py-2.5 bg-white border border-slate-200/90 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] shadow-2xs transition-all">

                    <div class="absolute right-1.5 inset-y-1.5 flex items-center">
                        <button type="submit"
                                class="px-3.5 py-1.5 bg-[#FF6B4A] hover:bg-[#FF5733] active:bg-[#E04A2A] text-white text-xs font-bold rounded-lg shadow-2xs transition-colors flex items-center gap-1 cursor-pointer touch-manipulation">
                            <span>Cari</span>
                        </button>
                    </div>
                </div>
            </form>

            <!-- Tapis Button (Mobile < lg Sahaja) -->
            <button @click="filterDrawerOpen = true"
                    type="button"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 sm:px-4 py-2.5 bg-white hover:bg-slate-50 active:bg-slate-100 border border-slate-200/90 text-slate-700 text-xs font-semibold rounded-xl shadow-2xs transition-colors cursor-pointer touch-manipulation shrink-0">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                <span>Tapis</span>
                @if(request('status'))
                    <span class="w-1.5 h-1.5 rounded-full bg-[#FF6B4A]"></span>
                @endif
            </button>
        </div>

        <!-- BARIS KATEGORI (KIRI) & KAWALAN TAPIS + SUSUNAN (KANAN) -->
        <div class="flex items-center justify-between gap-2.5 lg:gap-4 mb-3 lg:mb-5 shrink-0">
            <!-- Pill Badges: Kategori (Horizontal scroll tanpa teks terpotong di telefon) -->
            <div class="flex-1 min-w-0 flex items-center flex-nowrap gap-2 overflow-x-auto py-0.5 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden touch-pan-x text-xs">
                <!-- Semua Alat -->
                <a href="{{ route('equipments.index', array_merge(request()->except(['category', 'page']), ['category' => 'semua'])) }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-full font-semibold whitespace-nowrap shrink-0 transition-all text-xs shadow-2xs touch-manipulation {{ $categorySlug === 'semua' || !$categorySlug ? 'bg-[#6B1D2F] text-white' : 'bg-white hover:bg-slate-100 text-slate-600 border border-slate-200' }}">
                    Semua Alat
                </a>

                <!-- Category Pills -->
                @foreach($categories as $cat)
                    <a href="{{ route('equipments.index', array_merge(request()->except(['category', 'page']), ['category' => $cat->slug])) }}"
                       class="inline-flex items-center px-3.5 py-2 rounded-full font-semibold whitespace-nowrap shrink-0 transition-all text-xs shadow-2xs touch-manipulation {{ $categorySlug === $cat->slug ? 'bg-[#6B1D2F] text-white' : 'bg-white hover:bg-slate-100 text-slate-600 border border-slate-200' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            <!-- Kanan: Butang Tapis (Desktop lg: Sebelah Kiri Dropdown) + Dropdown Paling Relevan -->
            <div class="flex items-center gap-3 shrink-0">
                <button @click="filterDrawerOpen = true"
                        type="button"
                        class="hidden lg:inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-white hover:bg-slate-50 active:bg-slate-100 border border-slate-200/90 text-slate-700 text-xs font-semibold rounded-xl shadow-2xs transition-colors cursor-pointer shrink-0">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>Tapis</span>
                    @if(request('status'))
                        <span class="w-1.5 h-1.5 rounded-full bg-[#FF6B4A]"></span>
                    @endif
                </button>

                <!-- Sort Dropdown -->
                <form action="{{ route('equipments.index') }}" method="GET" id="sortForm" class="shrink-0">
                    @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif

                    <select name="sort"
                            aria-label="Susunan peralatan"
                            onchange="this.form.submit()"
                            class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700 font-semibold focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] cursor-pointer shadow-2xs touch-manipulation">
                        <option value="relevan" {{ $sort === 'relevan' ? 'selected' : '' }}>Paling relevan</option>
                        <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>Nama A - Z</option>
                        <option value="name_desc" {{ $sort === 'name_desc' ? 'selected' : '' }}>Nama Z - A</option>
                        <option value="code_asc" {{ $sort === 'code_asc' ? 'selected' : '' }}>ID Inventori</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- GRID KATALOG ALAT (1 lajur di telefon, 2 di tablet, 3 lajur x 2 baris di desktop; 6 alat/halaman) -->
        @if($equipments->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-5 my-1">
                @foreach($equipments as $equipment)
                    <article class="h-full flex flex-col justify-between rounded-2xl bg-white border border-slate-200/80 shadow-sm hover:shadow-md transition-all overflow-hidden group">
                        <!-- Top Full-Width Equipment Image (Lebih Tinggi & Penuh tanpa Terpotong pada Desktop lg:/xl:) -->
                        <div class="relative w-full aspect-[16/10] sm:aspect-[4/3] lg:aspect-auto lg:h-52 xl:h-56 overflow-hidden rounded-t-2xl bg-slate-100 lg:bg-slate-50 shrink-0">
                            <img src="{{ $equipment->image ?? '/images/equipments/micrometer.jpg' }}"
                                 alt="{{ $equipment->name_en }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover lg:object-contain lg:p-3 group-hover:scale-105 transition-transform duration-300">

                            <!-- Status Badge (Top-Right) -->
                            @if($equipment->canBeBorrowed())
                                <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold shadow-xs bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Available
                                </span>
                            @else
                                <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold shadow-xs bg-rose-50 text-rose-700 border border-rose-200">
                                    Not Available
                                </span>
                            @endif
                        </div>

                        <!-- Card Body Details (Ruang Info Lebih Selesa pada Desktop lg:p-5) -->
                        <div class="p-4 lg:p-5 bg-white flex-1 flex flex-col justify-between">
                            <div class="space-y-1">
                                <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#6B1D2F]">
                                    {{ $equipment->category->name }}
                                </div>
                                <h3 class="text-base lg:text-lg font-bold text-slate-900 group-hover:text-[#6B1D2F] transition-colors leading-snug line-clamp-1 font-serif">
                                    {{ $equipment->name_en }}
                                </h3>
                                <div class="text-xs lg:text-sm text-slate-500 font-medium truncate">
                                    {{ $equipment->name_ms }}
                                </div>
                            </div>

                            <!-- Info Row: ID & Units -->
                            <div class="flex items-center justify-between text-xs text-slate-500 pt-3 mt-2 lg:pt-3.5 lg:mt-3 border-t border-slate-100 font-mono">
                                <span>ID: {{ $equipment->code }}</span>
                                <span class="font-serif font-bold {{ $equipment->canBeBorrowed() ? 'text-slate-800' : 'text-rose-600' }}">
                                    {{ $equipment->available_quantity }} / {{ $equipment->total_quantity }} unit
                                </span>
                            </div>
                        </div>

                        <!-- Card Full-Width Button "Belajar >" -->
                        <div class="px-4 pb-4 lg:px-5 lg:pb-5 pt-0 bg-white shrink-0">
                            <a href="{{ route('tutorials.show', $equipment->id) }}"
                               class="w-full py-2.5 px-4 rounded-xl bg-[#1B2A4A] hover:bg-[#6B1D2F] active:bg-[#4A0E17] text-sm sm:text-xs font-semibold text-white transition-colors flex items-center justify-center gap-1.5 shadow-2xs touch-manipulation">
                                <span>Belajar &gt;</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- BAHAGIAN BAWAH: PAGINASI (Rounded square buttons, halaman aktif navy blue) -->
            <div class="mt-6 mb-2 flex justify-center items-center shrink-0">
                <nav class="flex flex-wrap items-center justify-center gap-1.5 sm:gap-2" aria-label="Navigasi Halaman">
                    <!-- Prev Button -->
                    <a href="{{ $equipments->previousPageUrl() ?? '#' }}"
                       title="Halaman Sebelumnya"
                       aria-label="Halaman Sebelumnya"
                       class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-bold border transition-colors touch-manipulation {{ $equipments->onFirstPage() ? 'opacity-40 pointer-events-none bg-slate-50 border-slate-200 text-slate-400' : 'bg-white hover:bg-slate-100 active:bg-slate-200 border-slate-200 text-slate-700 shadow-2xs' }}">
                        &lsaquo;
                    </a>

                    <!-- Page Numbers -->
                    @for($p = 1; $p <= $equipments->lastPage(); $p++)
                        @if($equipments->lastPage() <= 9 || abs($p - $equipments->currentPage()) <= 2 || $p == 1 || $p == $equipments->lastPage())
                            <a href="{{ $equipments->url($p) }}"
                               aria-current="{{ $p == $equipments->currentPage() ? 'page' : 'false' }}"
                               class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-bold transition-colors touch-manipulation {{ $p == $equipments->currentPage() ? 'bg-[#1B2A4A] text-white border border-[#1B2A4A] shadow-xs' : 'bg-white hover:bg-slate-100 active:bg-slate-200 border border-slate-200 text-slate-700 shadow-2xs' }}">
                                {{ $p }}
                            </a>
                        @elseif($p == 2 || $p == $equipments->lastPage() - 1)
                            <span class="w-5 text-center text-xs text-slate-400 font-bold">...</span>
                        @endif
                    @endfor

                    <!-- Next Button -->
                    <a href="{{ $equipments->nextPageUrl() ?? '#' }}"
                       title="Halaman Seterusnya"
                       aria-label="Halaman Seterusnya"
                       class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-bold border transition-colors touch-manipulation {{ !$equipments->hasMorePages() ? 'opacity-40 pointer-events-none bg-slate-50 border-slate-200 text-slate-400' : 'bg-white hover:bg-slate-100 active:bg-slate-200 border-slate-200 text-slate-700 shadow-2xs' }}">
                        &rsaquo;
                    </a>
                </nav>
            </div>
        @else
            <!-- EMPTY STATE -->
            <div class="flex-1 flex items-center justify-center p-6">
                <div class="bg-white rounded-2xl p-8 text-center border border-slate-200/80 shadow-xs max-w-md mx-auto">
                    <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Tiada peralatan dijumpai</h3>
                    <p class="text-xs text-slate-500 mt-1">Sila cuba kata kunci carian lain atau pilih kategori yang berbeza.</p>
                    <a href="{{ route('equipments.index') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-[#6B1D2F] text-white text-xs font-bold rounded-xl hover:bg-[#4A0E17] touch-manipulation">
                        Set Semula Carian
                    </a>
                </div>
            </div>
        @endif

        <!-- FILTER DRAWER MODAL (Sentiasa hidden & pointer-events-none bila ditutup) -->
        <div x-show="filterDrawerOpen"
             x-cloak
             style="display: none;"
             :class="filterDrawerOpen ? 'pointer-events-auto' : 'hidden pointer-events-none'"
             :aria-hidden="(!filterDrawerOpen).toString()"
             class="fixed inset-0 z-50 flex justify-end">
            <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs"
                 :class="filterDrawerOpen ? 'pointer-events-auto' : 'pointer-events-none'"
                 @click="filterDrawerOpen = false"></div>

            <div class="relative w-full max-w-sm bg-white h-full shadow-2xl p-6 flex flex-col justify-between overflow-y-auto z-10">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div class="font-bold text-slate-900 text-sm">Tapis Peralatan</div>
                        <button type="button" @click="filterDrawerOpen = false" aria-label="Tutup Panel Tapis" class="p-1.5 text-slate-400 hover:text-slate-600 text-lg leading-none cursor-pointer touch-manipulation">&times;</button>
                    </div>

                    <form action="{{ route('equipments.index') }}" method="GET" class="mt-6 space-y-6">
                        @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                        @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

                        <!-- Filter Status -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">Status Ketersediaan</label>
                            <div class="space-y-2.5 text-xs">
                                <label class="flex items-center gap-2.5 text-slate-700 cursor-pointer py-1">
                                    <input type="radio" name="status" value="" {{ !request('status') ? 'checked' : '' }} class="text-[#6B1D2F]">
                                    <span>Semua Status</span>
                                </label>
                                <label class="flex items-center gap-2.5 text-slate-700 cursor-pointer py-1">
                                    <input type="radio" name="status" value="Available" {{ request('status') === 'Available' ? 'checked' : '' }} class="text-[#6B1D2F]">
                                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Available (Sedia Dipinjam)</span>
                                </label>
                                <label class="flex items-center gap-2.5 text-slate-700 cursor-pointer py-1">
                                    <input type="radio" name="status" value="Not Available" {{ request('status') === 'Not Available' ? 'checked' : '' }} class="text-[#6B1D2F]">
                                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-rose-500"></span> Not Available (Disekat / Habis)</span>
                                </label>
                            </div>
                        </div>

                        <!-- Filter Category -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">Kategori</label>
                            <select name="category" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-xs text-slate-700 font-medium">
                                <option value="semua">Semua Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="pt-4 flex gap-2">
                            <button type="submit" class="flex-1 py-2.5 bg-[#FF6B4A] hover:bg-[#FF5733] text-white font-bold text-xs rounded-xl shadow-xs cursor-pointer touch-manipulation">
                                Terapkan Tapis
                            </button>
                            <a href="{{ route('equipments.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl text-center touch-manipulation">
                                Set Semula
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
