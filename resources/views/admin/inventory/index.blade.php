<x-admin-layout>
    <div class="space-y-2 sm:space-y-2.5" x-data="inventoryManager()">

        <!-- HEADER & ACTIONS -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">Pengurusan Inventori & Stok</h1>
                <p class="text-xs text-slate-500 font-medium mt-0.5">
                    Kawal ketersediaan alatan, nisbah stok aktif fizikal, dan lokasi rak makmal fizik.
                </p>
            </div>

            <button @click="addModalOpen = true" 
                    type="button" 
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-[#FF6B4A] hover:bg-[#FF5733] text-white text-xs sm:text-sm font-extrabold shadow-sm transition-all transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Alatan Baharu</span>
            </button>
        </div>

        <!-- FILTER & SEARCH TOOLBAR WITH VIEW MODE TOGGLE -->
        <div class="bg-white rounded-2xl py-1.5 px-3.5 sm:px-4 border border-slate-200/90 shadow-2xs flex flex-col lg:flex-row lg:items-center justify-between gap-2">
            <!-- Search Form -->
            <form action="{{ route('admin.inventory.index') }}" method="GET" class="relative flex-1 max-w-md">
                @if(request('category_id')) <input type="hidden" name="category_id" value="{{ request('category_id') }}"> @endif
                @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif

                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" 
                       name="q" 
                       value="{{ $search }}" 
                       placeholder="Cari alatan, kod PHY, atau lokasi rak..." 
                       class="w-full pl-9 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F]">
            </form>

            <!-- Filters & Segmented Toggle Switch -->
            <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
                <form action="{{ route('admin.inventory.index') }}" method="GET" id="invFilterForm" class="flex items-center gap-2">
                    @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif

                    <select name="category_id" 
                            onchange="document.getElementById('invFilterForm').submit()"
                            class="bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1 text-xs text-slate-800 font-bold focus:outline-none focus:ring-1 focus:ring-[#6B1D2F]">
                        <option value="all">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>

                    <select name="status" 
                            onchange="document.getElementById('invFilterForm').submit()"
                            class="bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1 text-xs text-slate-800 font-bold focus:outline-none focus:ring-1 focus:ring-[#6B1D2F]">
                        <option value="all">Semua Status</option>
                        <option value="Available" {{ $status === 'Available' ? 'selected' : '' }}>Available (Sedia)</option>
                        <option value="Not Available" {{ $status === 'Not Available' ? 'selected' : '' }}>Not Available (Disekat)</option>
                    </select>
                </form>

                <!-- Modern Segmented Button: [Mod Halaman (Pagination)] vs [Mod Skrol (Scroll)] -->
                <div class="inline-flex items-center p-0.5 bg-slate-100 rounded-xl border border-slate-200/90 shadow-2xs">
                    <button type="button" 
                            @click="viewMode = 'pagination'" 
                            title="Mod Halaman: Had 6 alatan per muka surat, muat skrin tanpa scrollbar"
                            class="px-2.5 py-1 rounded-lg text-xs font-black transition-all flex items-center gap-1.5 cursor-pointer"
                            :class="viewMode === 'pagination' ? 'bg-[#1B2A4A] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Mod Halaman</span>
                    </button>

                    <button type="button" 
                            @click="viewMode = 'scroll'" 
                            title="Mod Skrol: Paparkan senarai alatan dengan skrol dalaman"
                            class="px-2.5 py-1 rounded-lg text-xs font-black transition-all flex items-center gap-1.5 cursor-pointer"
                            :class="viewMode === 'scroll' ? 'bg-[#1B2A4A] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 13l-7 7-7-7m14-8l-7 7-7-7"/>
                        </svg>
                        <span>Mod Skrol</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- TABLE OF EQUIPMENTS -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto" :class="viewMode === 'scroll' ? 'max-h-[50vh] overflow-y-auto' : ''">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs font-black uppercase tracking-wider text-slate-600">
                            <th class="py-2 px-4 sm:px-5">Kod & Gambar</th>
                            <th class="py-2 px-4 sm:px-5">Nama Alatan (EN / MS)</th>
                            <th class="py-2 px-4 sm:px-5">Kategori</th>
                            <th class="py-2 px-4 sm:px-5">Stok / Lokasi (Nisbah)</th>
                            <th class="py-2 px-4 sm:px-5">STATUS</th>
                            <th class="py-2 px-4 sm:px-5 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($equipments as $index => $item)
                            <tr x-show="isRowVisible({{ $index }})" 
                                class="hover:bg-slate-50/80 transition-colors">
                                <!-- Kod & Gambar (Thumbnail kompak w-11 h-11 / w-12 h-12, rounded-lg) -->
                                <td class="py-2 sm:py-2.5 px-4 sm:px-5 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-lg bg-slate-100 overflow-hidden shrink-0 border border-slate-200 shadow-2xs">
                                            <img src="{{ $item->image }}" alt="{{ $item->name_en }}" class="w-full h-full object-cover">
                                        </div>
                                        <span class="font-mono font-semibold text-sm text-slate-600">{{ $item->code }}</span>
                                    </div>
                                </td>

                                <!-- Nama Alatan (Format: EN di atas, MS di bawah) -->
                                <td class="py-2 sm:py-2.5 px-4 sm:px-5">
                                    <div class="font-bold text-slate-900 text-base leading-snug">
                                        {{ $item->name_en }}
                                    </div>
                                    <div class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">
                                        {{ $item->name_ms }}
                                    </div>
                                </td>

                                <!-- Kategori -->
                                <td class="py-2 sm:py-2.5 px-4 sm:px-5 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#6B1D2F]/10 text-[#6B1D2F] border border-[#6B1D2F]/20">
                                        {{ $item->category->name }}
                                    </span>
                                </td>

                                <!-- Stok / Lokasi (Nisbah: Tersedia / Jumlah unit) -->
                                <td class="py-2 sm:py-2.5 px-4 sm:px-5 whitespace-nowrap">
                                    <div class="flex items-baseline gap-1.5">
                                        <span class="font-bold text-base {{ $item->available_quantity > 0 ? 'text-slate-900' : 'text-rose-600' }}">
                                            {{ $item->available_quantity }} / {{ $item->total_quantity }} unit
                                        </span>
                                    </div>
                                    <div class="text-xs sm:text-sm text-slate-500 font-medium flex items-center gap-1.5 mt-0.5">
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                        <span>{{ $item->location }}</span>
                                    </div>
                                </td>

                                <!-- Status Segmented Toggle (Available & Not Available) -->
                                <td class="py-2 sm:py-2.5 px-4 sm:px-5 whitespace-nowrap">
                                    <div class="inline-flex items-center p-0.5 sm:p-1 bg-slate-100 rounded-xl sm:rounded-2xl border border-slate-200 shadow-2xs">
                                        <!-- Button Available -->
                                        <form action="{{ route('admin.inventory.set-status', $item->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="Available">
                                            <button type="submit" 
                                                    title="Tetapkan status kepada Available (Sedia Dipinjam)"
                                                    class="px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-lg sm:rounded-xl text-xs sm:text-sm font-bold transition-all cursor-pointer flex items-center gap-1.5 {{ $item->status === 'Available' && $item->is_available ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-400 hover:text-emerald-700 hover:bg-white/80' }}">
                                                <span class="w-2 h-2 rounded-full {{ $item->status === 'Available' && $item->is_available ? 'bg-white' : 'bg-slate-300' }}"></span>
                                                <span>Available</span>
                                            </button>
                                        </form>

                                        <!-- Button Not Available -->
                                        <form action="{{ route('admin.inventory.set-status', $item->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="Not Available">
                                            <button type="submit" 
                                                    title="Tetapkan status kepada Not Available (Disekat)"
                                                    class="px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-lg sm:rounded-xl text-xs sm:text-sm font-bold transition-all cursor-pointer flex items-center gap-1.5 {{ $item->status === 'Not Available' || !$item->is_available ? 'bg-rose-600 text-white shadow-xs' : 'text-slate-400 hover:text-rose-700 hover:bg-white/80' }}">
                                                <span class="w-2 h-2 rounded-full {{ $item->status === 'Not Available' || !$item->is_available ? 'bg-white' : 'bg-slate-300' }}"></span>
                                                <span>Not Available</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>

                                <!-- Action Buttons: Edit & Delete -->
                                <td class="py-2 sm:py-2.5 px-4 sm:px-5 whitespace-nowrap text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <!-- Edit Button -->
                                        <button type="button" 
                                                @click="editModalOpen = true; selectedEquip = {{ json_encode($item) }}"
                                                class="px-3 sm:px-3.5 py-1 sm:py-1.5 rounded-xl border border-slate-300 hover:border-[#6B1D2F] text-xs sm:text-sm font-bold text-slate-800 hover:text-[#6B1D2F] hover:bg-slate-50 transition-colors shadow-2xs cursor-pointer">
                                            Edit
                                        </button>

                                        <!-- Delete Button -->
                                        <form action="{{ route('admin.inventory.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Adakah anda pasti ingin memadamkan instrumen {{ $item->name_en }} daripada inventori makmal?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="px-3 sm:px-3.5 py-1 sm:py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs sm:text-sm font-bold transition-colors cursor-pointer">
                                                Padam
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-slate-500 text-base font-semibold">
                                    Tiada alatan makmal ditemui dengan kriteria carian tersebut.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- MOD HALAMAN PAGINATION BAR (10 Items Per Page, Dark Buttons) -->
            <div x-show="viewMode === 'pagination'" 
                 class="py-2 px-4 sm:px-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 bg-white">
                <div class="text-xs sm:text-sm font-bold text-slate-500">
                    Menunjukkan <span class="text-slate-900 font-extrabold" x-text="visibleRangeText"></span>
                </div>

                <div class="flex items-center gap-1.5 self-end sm:self-auto">
                    <!-- Button Prev (<) -->
                    <button type="button" 
                            @click="prevPage()"
                            :disabled="currentPage === 1"
                            title="Muka Surat Sebelumnya"
                            class="w-7.5 h-7.5 sm:w-8 sm:h-8 rounded-xl bg-slate-900 text-white font-black text-xs flex items-center justify-center hover:bg-slate-800 disabled:opacity-30 disabled:cursor-not-allowed transition-colors cursor-pointer shadow-2xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <!-- Numbered Page Buttons ([1], [2], [3], [4], [5]...) -->
                    <template x-for="p in paginationPages" :key="p">
                        <button type="button" 
                                @click="goToPage(p)"
                                class="w-7.5 h-7.5 sm:w-8 sm:h-8 rounded-xl text-xs font-black transition-all cursor-pointer flex items-center justify-center shadow-2xs"
                                :class="currentPage === p ? 'bg-slate-900 text-white shadow-sm ring-2 ring-slate-900/30' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                                x-text="p">
                        </button>
                    </template>

                    <!-- Button Next (>) -->
                    <button type="button" 
                            @click="nextPage()"
                            :disabled="currentPage === totalPages"
                            title="Muka Surat Seterusnya"
                            class="w-7.5 h-7.5 sm:w-8 sm:h-8 rounded-xl bg-slate-900 text-white font-black text-xs flex items-center justify-center hover:bg-slate-800 disabled:opacity-30 disabled:cursor-not-allowed transition-colors cursor-pointer shadow-2xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL TAMBAH ALATAN BAHARU -->
        <div x-show="addModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" @click="addModalOpen = false"></div>
            
            <div class="relative bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-slate-100 z-10 space-y-5 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-xl sm:text-2xl">Daftar Alatan Makmal Baharu</h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Lengkapkan maklumat instrumen dwibahasa, jumlah stok, dan status ketersediaan.</p>
                    </div>
                    <button @click="addModalOpen = false" class="text-slate-400 hover:text-slate-600 text-2xl font-bold cursor-pointer">&times;</button>
                </div>

                <form action="{{ route('admin.inventory.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <!-- Nama Dwibahasa (EN di atas, MS di bawah) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">
                                Nama Alatan (English) *
                            </label>
                            <input type="text" name="name_en" required placeholder="Contoh: Digital Multimeter" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F]">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">
                                Nama Alatan (Bahasa Melayu) *
                            </label>
                            <input type="text" name="name_ms" required placeholder="Contoh: Multimeter Digital" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F]">
                        </div>
                    </div>

                    <!-- Kod, Kategori, Jumlah Stok Keseluruhan, Status -->
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Kod Inventori *</label>
                            <input type="text" name="code" required placeholder="PHY-1051" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-mono font-black text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Kategori *</label>
                            <select name="category_id" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-900">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Jumlah Stok *</label>
                            <input type="number" name="total_quantity" value="10" min="1" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-black text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Status *</label>
                            <select name="status" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-900">
                                <option value="Available" selected>Available</option>
                                <option value="Not Available">Not Available</option>
                            </select>
                        </div>
                    </div>

                    <!-- Lokasi Simpanan & Video Tutorial Link -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Lokasi Kotak / Rak *</label>
                            <input type="text" name="location" required placeholder="Contoh: Rak 2 | Layer 1 | Kotak 3" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Pautan Video Tutorial (YouTube)</label>
                            <input type="url" name="tutorial_link" placeholder="https://www.youtube.com/watch?v=..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-900">
                        </div>
                    </div>

                    <!-- Gambar Alatan -->
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Muat Naik Gambar Alatan</label>
                        <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-600">
                    </div>

                    <!-- Spesifikasi (Spec) & Cara Guna -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Spesifikasi Teknikal</label>
                            <textarea name="spec" rows="2" placeholder="Kejituan, julat pengukuran, piawaian..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Cara Guna & Keselamatan</label>
                            <textarea name="usage_instructions" rows="2" placeholder="Langkah-langkah penggunaan bagi pelajar..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900"></textarea>
                        </div>
                    </div>

                    <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-100">
                        <button type="button" @click="addModalOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#FF6B4A] hover:bg-[#FF5733] text-white text-xs font-extrabold shadow-md shadow-[#FF6B4A]/25 cursor-pointer">
                            Simpan Alatan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL KEMAS KINI (EDIT) ALATAN -->
        <div x-show="editModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" @click="editModalOpen = false"></div>
            
            <div class="relative bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-slate-100 z-10 space-y-5 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-xl sm:text-2xl">Kemaskini Alatan Makmal</h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Kod: <strong class="text-slate-900 font-mono font-bold" x-text="selectedEquip?.code"></strong></p>
                    </div>
                    <button @click="editModalOpen = false" class="text-slate-400 hover:text-slate-600 text-2xl font-bold cursor-pointer">&times;</button>
                </div>

                <form :action="'/admin/inventori/' + selectedEquip?.id + '/kemaskini'" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Nama (English)</label>
                            <input type="text" name="name_en" :value="selectedEquip?.name_en" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Nama (Bahasa Melayu)</label>
                            <input type="text" name="name_ms" :value="selectedEquip?.name_ms" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-900">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Kategori</label>
                            <select name="category_id" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-900">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" :selected="selectedEquip?.category_id == {{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Jumlah Stok Keseluruhan</label>
                            <input type="number" name="total_quantity" :value="selectedEquip?.total_quantity ?? selectedEquip?.stock_quantity" min="0" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-black text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Status Ketersediaan</label>
                            <select name="status" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-900">
                                <option value="Available" :selected="selectedEquip?.status === 'Available' && selectedEquip?.is_available">Available</option>
                                <option value="Not Available" :selected="selectedEquip?.status === 'Not Available' || !selectedEquip?.is_available">Not Available</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Lokasi Kotak / Rak</label>
                        <input type="text" name="location" :value="selectedEquip?.location" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-900">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Pautan Video Tutorial (YouTube)</label>
                        <input type="url" name="tutorial_link" :value="selectedEquip?.tutorial_link" placeholder="https://www.youtube.com/watch?v=..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-900">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Tukar Gambar Alatan (Pilihan)</label>
                        <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-600">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Spesifikasi Teknikal</label>
                            <textarea name="spec" rows="2" :value="selectedEquip?.spec" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-1">Cara Guna & Keselamatan</label>
                            <textarea name="usage_instructions" rows="2" :value="selectedEquip?.usage_instructions" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900"></textarea>
                        </div>
                    </div>

                    <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-100">
                        <button type="button" @click="editModalOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#1B2A4A] hover:bg-[#24365D] text-white text-xs font-extrabold shadow-md cursor-pointer">
                            Kemas Kini Alatan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        function inventoryManager() {
            return {
                addModalOpen: false,
                editModalOpen: false,
                selectedEquip: null,
                viewMode: 'pagination', // 'pagination' or 'scroll'
                currentPage: 1,
                perPage: 10, // 10 baris alatan per muka surat (paparan penuh halaman)
                totalItems: {{ $equipments->count() }},

                get totalPages() {
                    return Math.max(1, Math.ceil(this.totalItems / this.perPage));
                },

                goToPage(p) {
                    if (p >= 1 && p <= this.totalPages) {
                        this.currentPage = p;
                    }
                },

                nextPage() {
                    if (this.currentPage < this.totalPages) {
                        this.currentPage++;
                    }
                },

                prevPage() {
                    if (this.currentPage > 1) {
                        this.currentPage--;
                    }
                },

                isRowVisible(index) {
                    if (this.viewMode === 'scroll') return true;
                    const start = (this.currentPage - 1) * this.perPage;
                    const end = start + this.perPage;
                    return index >= start && index < end;
                },

                get visibleRangeText() {
                    if (this.totalItems === 0) return '0 alatan';
                    if (this.viewMode === 'scroll') {
                        return 'Semua ' + this.totalItems + ' alatan (Mod Skrol)';
                    }
                    const start = (this.currentPage - 1) * this.perPage + 1;
                    const end = Math.min(this.currentPage * this.perPage, this.totalItems);
                    return start + ' \u2013 ' + end + ' daripada ' + this.totalItems + ' alatan';
                },

                get paginationPages() {
                    const pages = [];
                    const total = this.totalPages;
                    const cur = this.currentPage;

                    let start = Math.max(1, cur - 2);
                    let end = Math.min(total, cur + 2);

                    if (cur <= 3) {
                        end = Math.min(total, 5);
                    } else if (cur >= total - 2) {
                        start = Math.max(1, total - 4);
                    }

                    for (let i = start; i <= end; i++) {
                        pages.push(i);
                    }
                    return pages;
                }
            };
        }
        window.inventoryManager = inventoryManager;
    </script>
    @endpush
</x-admin-layout>
