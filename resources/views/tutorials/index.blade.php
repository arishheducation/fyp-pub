<x-app-layout>
    <div class="space-y-4 sm:space-y-6 max-w-7xl w-full mx-auto pb-6"
         x-data="{ filterDrawerOpen: false }"
         @keydown.escape.window="filterDrawerOpen = false">

        <!-- HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
            <div class="flex items-start justify-between gap-3 sm:block">
                <div class="min-w-0">
                    <h1 class="text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Sudut Ilmu
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Panduan mikro dan tutorial interaktif untuk memahami fungsi, spesifikasi, dan teknik radas makmal fizik.
                    </p>
                </div>

                <!-- Butang Tapis (Mobile Header) -->
                <button @click="filterDrawerOpen = true"
                        type="button"
                        class="sm:hidden inline-flex items-center gap-1.5 px-3.5 py-2 bg-white hover:bg-slate-50 active:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-semibold rounded-xl shadow-2xs transition-colors cursor-pointer touch-manipulation shrink-0">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>Tapis</span>
                    @if(request('difficulty'))
                        <span class="w-1.5 h-1.5 rounded-full bg-[#FF6B4A]"></span>
                    @endif
                </button>
            </div>

            <div class="hidden sm:flex items-center gap-2.5 self-start sm:self-auto shrink-0">
                <button @click="filterDrawerOpen = true"
                        type="button"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-semibold shadow-2xs hover:bg-slate-50 transition-colors cursor-pointer touch-manipulation">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>Tapis</span>
                    @if(request('difficulty'))
                        <span class="w-1.5 h-1.5 rounded-full bg-[#FF6B4A]"></span>
                    @endif
                </button>

                <a href="{{ route('equipments.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-semibold shadow-2xs hover:bg-slate-50 transition-colors touch-manipulation">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span>Cari Semua Peralatan</span>
                </a>
            </div>
        </div>

        <!-- SEARCH BAR & SORT -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-2.5 items-center">
            <form action="{{ route('tutorials.index') }}" method="GET" class="md:col-span-9 relative">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if(request('difficulty'))
                    <input type="hidden" name="difficulty" value="{{ request('difficulty') }}">
                @endif
                @if(request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif

                <div class="relative flex items-center">
                    <div class="absolute inset-y-0 left-0 pl-3.5 sm:pl-4 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari topik tutorial, nama modul atau peralatan..."
                           class="w-full pl-10 sm:pl-12 pr-24 sm:pr-28 py-2.5 sm:py-3.5 bg-white border border-slate-200/90 rounded-xl sm:rounded-2xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] shadow-xs transition-all">

                    <div class="absolute right-1.5 sm:right-2 inset-y-1.5 sm:inset-y-2 flex items-center">
                        <button type="submit"
                                class="px-4 sm:px-5 py-1.5 sm:py-2 bg-[#FF6B4A] hover:bg-[#FF5733] active:bg-[#E04A2A] text-white text-xs font-bold rounded-lg sm:rounded-xl shadow-xs transition-colors cursor-pointer touch-manipulation">
                            Cari
                        </button>
                    </div>
                </div>
            </form>

            <!-- Sort Dropdown -->
            <div class="md:col-span-3 flex items-center justify-end">
                <form action="{{ route('tutorials.index') }}" method="GET" class="w-full">
                    @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    @if(request('difficulty')) <input type="hidden" name="difficulty" value="{{ request('difficulty') }}"> @endif

                    <select name="sort"
                            aria-label="Susunan tutorial"
                            onchange="this.form.submit()"
                            class="w-full bg-white border border-slate-200/90 rounded-xl sm:rounded-2xl px-3.5 py-2.5 sm:py-3.5 text-xs text-slate-700 font-medium focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] cursor-pointer shadow-xs touch-manipulation">
                        <option value="terbaharu" {{ ($sort ?? 'terbaharu') === 'terbaharu' ? 'selected' : '' }}>Terbaharu</option>
                        <option value="title_asc" {{ ($sort ?? '') === 'title_asc' ? 'selected' : '' }}>Tajuk A - Z</option>
                        <option value="title_desc" {{ ($sort ?? '') === 'title_desc' ? 'selected' : '' }}>Tajuk Z - A</option>
                        <option value="code_asc" {{ ($sort ?? '') === 'code_asc' ? 'selected' : '' }}>ID Inventori</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- CATEGORY PILL BADGES (Scrollable horizontal di telefon tanpa potong teks) -->
        <div class="flex items-center flex-nowrap gap-2 overflow-x-auto pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden touch-pan-x text-xs">
            <a href="{{ route('tutorials.index', array_merge(request()->except(['category', 'page']), ['category' => 'semua'])) }}"
               class="inline-flex items-center px-3.5 sm:px-4 py-2 rounded-full font-semibold whitespace-nowrap shrink-0 transition-all shadow-2xs touch-manipulation {{ $categorySlug === 'semua' || !$categorySlug ? 'bg-[#6B1D2F] text-white' : 'bg-white hover:bg-slate-100 text-slate-600 border border-slate-200' }}">
                Semua Kategori
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('tutorials.index', array_merge(request()->except(['category', 'page']), ['category' => $cat->slug])) }}"
                   class="inline-flex items-center px-3.5 sm:px-4 py-2 rounded-full font-semibold whitespace-nowrap shrink-0 transition-all shadow-2xs touch-manipulation {{ $categorySlug === $cat->slug ? 'bg-[#6B1D2F] text-white' : 'bg-white hover:bg-slate-100 text-slate-600 border border-slate-200' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <!-- TUTORIAL CARDS GRID (1 lajur penuh di telefon, kekalkan md:grid-cols-2 lg:grid-cols-3 di desktop) -->
        @if($tutorials->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6">
                @foreach($tutorials as $tut)
                    <article class="bg-white rounded-2xl md:rounded-3xl border border-slate-200/90 overflow-hidden shadow-sm md:shadow-2xs hover:shadow-lg transition-all group flex flex-col justify-between">
                        <div>
                            <!-- Tutorial Image (Full width rounded-t dengan nisbah seimbang di telefon, h-48 di desktop) -->
                            <div class="relative w-full aspect-[16/10] md:aspect-auto md:h-48 bg-slate-100 overflow-hidden rounded-t-2xl md:rounded-t-3xl">
                                <img src="{{ $tut->image ?? ($tut->equipment->image ?? '/images/equipments/micrometer.jpg') }}"
                                     alt="{{ $tut->title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">

                                <span class="absolute top-3 left-3 px-2.5 sm:px-3 py-1 bg-[#1B2A4A]/85 backdrop-blur-xs text-white text-[10px] font-bold rounded-lg shadow-sm">
                                    {{ $tut->equipment->category->name ?? 'Fizik' }}
                                </span>

                                <span class="absolute top-3 right-3 px-2.5 py-0.5 sm:py-1 rounded-full md:rounded-lg text-[11px] md:text-[10px] font-bold shadow-sm {{ ($tut->equipment && !$tut->equipment->canBeBorrowed()) ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200 md:bg-white/90 md:text-slate-800 md:border-transparent' }}">
                                    {{ $tut->difficulty_level }}
                                </span>
                            </div>

                            <!-- Content -->
                            <div class="p-4 md:p-5 space-y-1.5 md:space-y-2">
                                <div class="text-[11px] md:text-[10px] font-extrabold text-[#6B1D2F] uppercase tracking-wider">
                                    {{ $tut->equipment->category->name ?? 'MAKMAL FIZIK' }}
                                </div>
                                <h3 class="text-base font-bold text-slate-900 group-hover:text-[#6B1D2F] transition-colors leading-snug font-serif">
                                    {{ $tut->title }}
                                </h3>
                                <div class="text-xs text-slate-500 font-medium truncate">
                                    {{ $tut->subtitle ?? ($tut->equipment->name_ms ?? '') }}
                                </div>
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed pt-1">
                                    {{ $tut->description }}
                                </p>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="px-4 pb-4 md:p-5 md:pt-0 pt-0">
                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between mb-3 text-xs text-slate-500">
                                <span class="font-mono text-xs text-slate-500">
                                    ID: {{ $tut->equipment->code ?? 'RADAS' }}
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <span class="text-slate-500">{{ $tut->read_duration }}</span>
                                    <span class="text-slate-300">·</span>
                                    <span class="text-emerald-600 font-semibold">Tersedia</span>
                                </span>
                            </div>

                            <a href="{{ route('tutorials.show', $tut->equipment_id ?? $tut->id) }}"
                               class="w-full py-2.5 px-4 rounded-xl bg-[#1B2A4A] hover:bg-[#6B1D2F] active:bg-[#4A0E17] text-white text-sm md:text-xs font-bold transition-colors flex items-center justify-center gap-1.5 shadow-2xs touch-manipulation">
                                <span>Buka Panduan</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- PAGINATION (Kotak melengkung bernombor 1, 2, 3... & anak panah, halaman aktif navy blue) -->
            <div class="pt-4 pb-2 flex justify-center items-center shrink-0">
                <nav class="flex flex-wrap items-center justify-center gap-1.5 sm:gap-2" aria-label="Navigasi Halaman Sudut Ilmu">
                    <!-- Prev Button -->
                    <a href="{{ $tutorials->previousPageUrl() ?? '#' }}"
                       title="Halaman Sebelumnya"
                       aria-label="Halaman Sebelumnya"
                       class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-bold border transition-colors touch-manipulation {{ $tutorials->onFirstPage() ? 'opacity-40 pointer-events-none bg-slate-50 border-slate-200 text-slate-400' : 'bg-white hover:bg-slate-100 active:bg-slate-200 border-slate-200 text-slate-700 shadow-2xs' }}">
                        &lsaquo;
                    </a>

                    <!-- Page Numbers -->
                    @for($p = 1; $p <= $tutorials->lastPage(); $p++)
                        @if($tutorials->lastPage() <= 9 || abs($p - $tutorials->currentPage()) <= 2 || $p == 1 || $p == $tutorials->lastPage())
                            <a href="{{ $tutorials->url($p) }}"
                               aria-current="{{ $p == $tutorials->currentPage() ? 'page' : 'false' }}"
                               class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-bold transition-colors touch-manipulation {{ $p == $tutorials->currentPage() ? 'bg-[#1B2A4A] text-white border border-[#1B2A4A] shadow-xs' : 'bg-white hover:bg-slate-100 active:bg-slate-200 border border-slate-200 text-slate-700 shadow-2xs' }}">
                                {{ $p }}
                            </a>
                        @elseif($p == 2 || $p == $tutorials->lastPage() - 1)
                            <span class="w-5 text-center text-xs text-slate-400 font-bold">...</span>
                        @endif
                    @endfor

                    <!-- Next Button -->
                    <a href="{{ $tutorials->nextPageUrl() ?? '#' }}"
                       title="Halaman Seterusnya"
                       aria-label="Halaman Seterusnya"
                       class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-bold border transition-colors touch-manipulation {{ !$tutorials->hasMorePages() ? 'opacity-40 pointer-events-none bg-slate-50 border-slate-200 text-slate-400' : 'bg-white hover:bg-slate-100 active:bg-slate-200 border-slate-200 text-slate-700 shadow-2xs' }}">
                        &rsaquo;
                    </a>
                </nav>
            </div>
        @else
            <div class="bg-white rounded-2xl md:rounded-3xl p-8 md:p-12 text-center border border-slate-200/90 shadow-2xs max-w-lg mx-auto">
                <h3 class="text-base font-bold text-slate-900">Tiada tutorial dijumpai</h3>
                <p class="text-xs text-slate-500 mt-1">Sila cuba kata kunci carian lain atau pilih kategori lain.</p>
                <a href="{{ route('tutorials.index') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-[#6B1D2F] text-white text-xs font-bold rounded-xl hover:bg-[#4A0E17] touch-manipulation">
                    Semua Tutorial
                </a>
            </div>
        @endif

        <!-- FILTER DRAWER MODAL (Sentiasa hidden & pointer-events-none apabila ditutup) -->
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
                        <div class="font-bold text-slate-900 text-sm">Tapis Sudut Ilmu</div>
                        <button type="button" @click="filterDrawerOpen = false" aria-label="Tutup Panel Tapis" class="p-1.5 text-slate-400 hover:text-slate-600 text-lg leading-none cursor-pointer touch-manipulation">&times;</button>
                    </div>

                    <form action="{{ route('tutorials.index') }}" method="GET" class="mt-6 space-y-6">
                        @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                        @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

                        <!-- Tahap Kesukaran -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">Tahap Panduan</label>
                            <div class="space-y-2.5 text-xs">
                                <label class="flex items-center gap-2.5 text-slate-700 cursor-pointer py-1">
                                    <input type="radio" name="difficulty" value="" {{ !request('difficulty') ? 'checked' : '' }} class="text-[#6B1D2F]">
                                    <span>Semua Tahap</span>
                                </label>
                                @foreach(['Asas', 'Sederhana', 'Lanjutan'] as $lvl)
                                    <label class="flex items-center gap-2.5 text-slate-700 cursor-pointer py-1">
                                        <input type="radio" name="difficulty" value="{{ $lvl }}" {{ request('difficulty') === $lvl ? 'checked' : '' }} class="text-[#6B1D2F]">
                                        <span>{{ $lvl }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Kategori -->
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
                            <a href="{{ route('tutorials.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl text-center touch-manipulation">
                                Set Semula
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
