<x-app-layout>
    <div class="space-y-6 max-w-7xl mx-auto">
        
        <!-- HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Sudut Ilmu
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Panduan mikro dan tutorial interaktif untuk memahami fungsi, spesifikasi, dan teknik radas makmal fizik.
                </p>
            </div>
            <a href="{{ route('equipments.index') }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-semibold shadow-2xs hover:bg-slate-50 self-start sm:self-auto">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span>Cari Semua Peralatan</span>
            </a>
        </div>

        <!-- SEARCH BAR -->
        <form action="{{ route('tutorials.index') }}" method="GET" class="relative">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <div class="relative flex items-center">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" 
                       name="q" 
                       value="{{ $search }}" 
                       placeholder="Cari topik tutorial, nama modul atau peralatan..." 
                       class="w-full pl-12 pr-28 py-3.5 bg-white border border-slate-200/90 rounded-2xl text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] shadow-xs transition-all">
                
                <div class="absolute right-2 inset-y-2 flex items-center">
                    <button type="submit" 
                            class="px-5 py-2 bg-[#FF6B4A] hover:bg-[#FF5733] text-white text-xs font-bold rounded-xl shadow-xs transition-colors">
                        Cari
                    </button>
                </div>
            </div>
        </form>

        <!-- CATEGORY PILL BADGES -->
        <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none text-xs">
            <a href="{{ route('tutorials.index', array_merge(request()->except(['category', 'page']), ['category' => 'semua'])) }}" 
               class="px-4 py-2 rounded-full font-semibold shrink-0 transition-all shadow-2xs {{ $categorySlug === 'semua' || !$categorySlug ? 'bg-[#6B1D2F] text-white' : 'bg-white hover:bg-slate-100 text-slate-600 border border-slate-200' }}">
                Semua Kategori
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('tutorials.index', array_merge(request()->except(['category', 'page']), ['category' => $cat->slug])) }}" 
                   class="px-4 py-2 rounded-full font-semibold shrink-0 transition-all shadow-2xs {{ $categorySlug === $cat->slug ? 'bg-[#6B1D2F] text-white' : 'bg-white hover:bg-slate-100 text-slate-600 border border-slate-200' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <!-- TUTORIAL CARDS GRID -->
        @if($tutorials->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($tutorials as $tut)
                    <div class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-2xs hover:shadow-lg transition-all group flex flex-col justify-between">
                        <div>
                            <!-- Tutorial Image -->
                            <div class="relative h-48 bg-slate-100 overflow-hidden">
                                <img src="{{ $tut->image ?? ($tut->equipment->image ?? '/images/equipments/micrometer.jpg') }}" 
                                     alt="{{ $tut->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                
                                <span class="absolute top-3 left-3 px-3 py-1 bg-slate-900/80 backdrop-blur-xs text-white text-[10px] font-bold rounded-lg shadow-sm">
                                    {{ $tut->equipment->category->name ?? 'Fizik' }}
                                </span>

                                <span class="absolute top-3 right-3 px-2.5 py-1 bg-white/90 backdrop-blur-xs text-slate-800 text-[10px] font-bold rounded-lg shadow-sm">
                                    {{ $tut->difficulty_level }}
                                </span>
                            </div>

                            <!-- Content -->
                            <div class="p-5 space-y-2">
                                <div class="text-[10px] font-extrabold text-[#6B1D2F] uppercase tracking-wider">
                                    {{ $tut->equipment->inventory_code ?? 'RADAS MAKMA' }}
                                </div>
                                <h3 class="text-base font-bold text-slate-900 group-hover:text-[#6B1D2F] transition-colors leading-snug">
                                    {{ $tut->title }}
                                </h3>
                                <div class="text-xs text-slate-500 font-medium">
                                    {{ $tut->subtitle ?? $tut->equipment->malay_name }}
                                </div>
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed pt-1">
                                    {{ $tut->description }}
                                </p>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="p-5 pt-0">
                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between mb-3 text-xs text-slate-500">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ $tut->read_duration }}</span>
                                </span>
                                <span class="text-emerald-600 font-semibold">Tersedia</span>
                            </div>

                            <a href="{{ route('tutorials.show', $tut->equipment_id ?? $tut->id) }}" 
                               class="w-full py-2.5 px-4 rounded-xl bg-[#6B1D2F] hover:bg-[#4A0E17] text-white text-xs font-bold transition-all flex items-center justify-center gap-1.5 shadow-2xs">
                                <span>Buka Panduan</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- PAGINATION -->
            <div class="pt-6">
                {{ $tutorials->links() }}
            </div>
        @else
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/90 shadow-2xs max-w-lg mx-auto">
                <h3 class="text-base font-bold text-slate-900">Tiada tutorial dijumpai</h3>
                <p class="text-xs text-slate-500 mt-1">Sila cuba kata kunci carian lain atau pilih kategori lain.</p>
                <a href="{{ route('tutorials.index') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-[#6B1D2F] text-white text-xs font-bold rounded-xl hover:bg-[#4A0E17]">
                    Semua Tutorial
                </a>
            </div>
        @endif

    </div>
</x-app-layout>
