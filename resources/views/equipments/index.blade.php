<x-app-layout>
    <div class="h-full flex-1 flex flex-col justify-between overflow-hidden max-w-7xl w-full mx-auto" x-data="{ filterDrawerOpen: false }">
        
        <!-- HEADER (Kekalkan saiz standard yang jelas dan selesa) -->
        <div class="flex items-center justify-between gap-3 mb-2 shrink-0">
            <div class="flex items-baseline gap-2.5">
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-none">
                    Cari Alat
                </h1>
                <p class="text-xs text-slate-500 hidden sm:inline font-medium">
                    Terokai dan semak ketersediaan peralatan makmal fizik.
                </p>
            </div>
            
            <!-- Tapis Button (Filter Drawer) -->
            <button @click="filterDrawerOpen = true" 
                    type="button" 
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl shadow-2xs transition-colors cursor-pointer">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                <span>Tapis</span>
                @if(request('status'))
                    <span class="w-1.5 h-1.5 rounded-full bg-[#FF6B4A]"></span>
                @endif
            </button>
        </div>

        <!-- SEARCH INPUT BOX & SORT (Saiz standard, selesa dan jelas) -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-2.5 mb-2 shrink-0 items-center">
            <!-- Search Input Box -->
            <form action="{{ route('equipments.index') }}" method="GET" class="md:col-span-8 lg:col-span-9 relative">
                @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

                <div class="relative flex items-center">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" 
                           name="q" 
                           value="{{ $search }}" 
                           placeholder="Cari nama alat, kod PHY, atau lokasi..." 
                           class="w-full pl-10 pr-20 py-2.5 bg-white border border-slate-200/90 rounded-xl text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] shadow-2xs transition-all">
                    
                    <div class="absolute right-1.5 inset-y-1.5 flex items-center">
                        <button type="submit" 
                                class="px-3.5 py-1.5 bg-[#FF6B4A] hover:bg-[#FF5733] text-white text-xs font-bold rounded-lg shadow-2xs transition-colors flex items-center gap-1 cursor-pointer">
                            <span>Cari</span>
                        </button>
                    </div>
                </div>
            </form>

            <!-- Sort Dropdown -->
            <div class="md:col-span-4 lg:col-span-3 flex items-center justify-between md:justify-end gap-2 text-xs">
                <form action="{{ route('equipments.index') }}" method="GET" id="sortForm" class="w-full md:w-auto">
                    @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif

                    <select name="sort" 
                            onchange="document.getElementById('sortForm').submit()" 
                            class="w-full md:w-auto bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-700 font-medium focus:outline-none focus:ring-1 focus:ring-[#6B1D2F] cursor-pointer shadow-2xs">
                        <option value="relevan" {{ $sort === 'relevan' ? 'selected' : '' }}>Paling relevan</option>
                        <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>Nama A - Z</option>
                        <option value="name_desc" {{ $sort === 'name_desc' ? 'selected' : '' }}>Nama Z - A</option>
                        <option value="code_asc" {{ $sort === 'code_asc' ? 'selected' : '' }}>ID Inventori</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- PILL BADGES: KATEGORI (Standard & Jelas) -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 mb-2 shrink-0 scrollbar-none text-xs">
            <!-- Semua Alat -->
            <a href="{{ route('equipments.index', array_merge(request()->except(['category', 'page']), ['category' => 'semua'])) }}" 
               class="px-3.5 py-1.5 rounded-full font-semibold shrink-0 transition-all text-xs shadow-2xs {{ $categorySlug === 'semua' || !$categorySlug ? 'bg-[#6B1D2F] text-white' : 'bg-white hover:bg-slate-100 text-slate-600 border border-slate-200' }}">
                Semua Alat
            </a>

            <!-- Category Pills -->
            @foreach($categories as $cat)
                <a href="{{ route('equipments.index', array_merge(request()->except(['category', 'page']), ['category' => $cat->slug])) }}" 
                   class="px-3.5 py-1.5 rounded-full font-semibold shrink-0 transition-all text-xs shadow-2xs {{ $categorySlug === $cat->slug ? 'bg-[#6B1D2F] text-white' : 'bg-white hover:bg-slate-100 text-slate-600 border border-slate-200' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <!-- GRID KATALOG ALAT (Auto-grow: 3 Kolum x 2 Baris mengisi ruang tengah / flex-1) -->
        @if($equipments->count() > 0)
            <div class="flex-1 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 grid-rows-2 gap-4 my-2 min-h-0">
                @foreach($equipments as $equipment)
                    <div class="h-full flex flex-col justify-between rounded-2xl bg-white border border-gray-100 shadow-sm hover:shadow-md transition-all overflow-hidden min-h-0 group">
                        <!-- Auto-grow Image Section -->
                        <div class="flex-1 w-full min-h-0 overflow-hidden relative bg-slate-100">
                            <img src="{{ $equipment->image ?? '/images/equipments/micrometer.jpg' }}" 
                                 alt="{{ $equipment->name_en }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            
                            <!-- Status Badge -->
                            @if($equipment->canBeBorrowed())
                                <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-black shadow-xs bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Available
                                </span>
                            @else
                                <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-black shadow-xs bg-rose-50 text-rose-700 border border-rose-200">
                                    Not Available
                                </span>
                            @endif
                        </div>

                        <!-- Card Details (Padding standard p-3.5 atau p-4) -->
                        <div class="p-3.5 sm:p-4 bg-white shrink-0 space-y-1">
                            <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#6B1D2F]">
                                {{ $equipment->category->name }}
                            </div>
                            <h3 class="text-sm sm:text-base font-bold text-slate-900 group-hover:text-[#6B1D2F] transition-colors leading-snug line-clamp-1">
                                {{ $equipment->name_en }}
                            </h3>
                            <div class="text-xs text-slate-500 font-medium truncate">
                                {{ $equipment->name_ms }}
                            </div>
                            <div class="flex items-center justify-between text-xs text-gray-500 pt-1 font-mono">
                                <span>ID: {{ $equipment->code }}</span>
                                <span class="font-serif font-bold {{ $equipment->canBeBorrowed() ? 'text-slate-800' : 'text-rose-600' }}">
                                    {{ $equipment->available_quantity }} / {{ $equipment->total_quantity }} unit
                                </span>
                            </div>
                        </div>

                        <!-- Card Button "Belajar >" (Padding selesa py-2.5 text-xs font-semibold) -->
                        <div class="px-3.5 sm:px-4 pb-3.5 sm:pb-4 pt-0 bg-white shrink-0">
                            <a href="{{ route('tutorials.show', $equipment->id) }}" 
                               class="w-full py-2.5 px-4 rounded-xl bg-[#1B2A4A] hover:bg-[#6B1D2F] text-xs font-semibold text-white transition-all flex items-center justify-center gap-1.5 shadow-2xs group-hover:bg-[#6B1D2F]">
                                <span>Belajar &gt;</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- BAHAGIAN BAWAH: PAGINASI (mt-2 mb-1 flex justify-center) -->
            <div class="mt-2 mb-1 flex justify-center items-center shrink-0">
                <nav class="flex items-center gap-1 sm:gap-1.5" aria-label="Navigasi Halaman">
                    <!-- Prev Button -->
                    <a href="{{ $equipments->previousPageUrl() ?? '#' }}" 
                       title="Halaman Sebelumnya"
                       class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-xs font-bold border transition-colors {{ $equipments->onFirstPage() ? 'opacity-40 pointer-events-none bg-slate-50 border-slate-200 text-slate-400' : 'bg-white hover:bg-slate-100 border-slate-200 text-slate-700 shadow-2xs' }}">
                        &lsaquo;
                    </a>

                    <!-- Numbers (1 - 9) -->
                    @for($p = 1; $p <= $equipments->lastPage(); $p++)
                        @if($equipments->lastPage() <= 9 || abs($p - $equipments->currentPage()) <= 2 || $p == 1 || $p == $equipments->lastPage())
                            <a href="{{ $equipments->url($p) }}"
                               class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-xs font-bold transition-all {{ $p == $equipments->currentPage() ? 'bg-[#1B2A4A] text-white shadow-xs' : 'bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 shadow-2xs' }}">
                                {{ $p }}
                            </a>
                        @elseif($p == 2 || $p == $equipments->lastPage() - 1)
                            <span class="w-4 text-center text-xs text-slate-400 font-bold">...</span>
                        @endif
                    @endfor

                    <!-- Next Button -->
                    <a href="{{ $equipments->nextPageUrl() ?? '#' }}" 
                       title="Halaman Seterusnya"
                       class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-xs font-bold border transition-colors {{ !$equipments->hasMorePages() ? 'opacity-40 pointer-events-none bg-slate-50 border-slate-200 text-slate-400' : 'bg-white hover:bg-slate-100 border-slate-200 text-slate-700 shadow-2xs' }}">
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
                    <a href="{{ route('equipments.index') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-[#6B1D2F] text-white text-xs font-bold rounded-xl hover:bg-[#4A0E17]">
                        Set Semula Carian
                    </a>
                </div>
            </div>
        @endif

        <!-- FILTER DRAWER MODAL -->
        <div x-show="filterDrawerOpen" x-cloak class="fixed inset-0 z-50 flex justify-end">
            <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs" @click="filterDrawerOpen = false"></div>
            
            <div class="relative w-full max-w-sm bg-white h-full shadow-2xl p-6 flex flex-col justify-between overflow-y-auto z-10">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div class="font-bold text-slate-900 text-sm">Tapis Peralatan</div>
                        <button @click="filterDrawerOpen = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">&times;</button>
                    </div>

                    <form action="{{ route('equipments.index') }}" method="GET" class="mt-6 space-y-6">
                        @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif

                        <!-- Filter Status -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">Status Ketersediaan</label>
                            <div class="space-y-2 text-xs">
                                <label class="flex items-center gap-2 text-slate-700 cursor-pointer">
                                    <input type="radio" name="status" value="" {{ !request('status') ? 'checked' : '' }} class="text-[#6B1D2F]">
                                    <span>Semua Status</span>
                                </label>
                                <label class="flex items-center gap-2 text-slate-700 cursor-pointer">
                                    <input type="radio" name="status" value="Available" {{ request('status') === 'Available' ? 'checked' : '' }} class="text-[#6B1D2F]">
                                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Available (Sedia Dipinjam)</span>
                                </label>
                                <label class="flex items-center gap-2 text-slate-700 cursor-pointer">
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
                            <button type="submit" class="flex-1 py-2.5 bg-[#FF6B4A] hover:bg-[#FF5733] text-white font-bold text-xs rounded-xl shadow-xs cursor-pointer">
                                Terapkan Tapis
                            </button>
                            <a href="{{ route('equipments.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl text-center">
                                Set Semula
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
