<!-- Admin Modal: Pengesahan Pemulangan Fizikal Alatan & Integrasi Penalti Kredit -->
<div x-show="verifyModalOpen" 
     x-cloak 
     class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <!-- Backdrop blur -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" 
         @click="verifyModalOpen = false"></div>
    
    <!-- Modal Dialog Window -->
    <div class="relative bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-100 z-10 space-y-4 max-h-[92vh] overflow-y-auto">
        
        <!-- Header -->
        <div class="flex items-start justify-between pb-3 border-b border-slate-100">
            <div>
                <div class="text-[11px] font-extrabold uppercase tracking-widest text-[#FF6B4A]">
                    SEMAKAN PEMULANGAN FIZIKAL
                </div>
                <h3 class="font-extrabold text-slate-900 text-lg sm:text-xl leading-tight mt-0.5">
                    Pengesahan Pemulangan & Keadaan Alat
                </h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">
                    Sahkan keadaan radas fizikal di kaunter dan tetapkan penalti kredit jika berlaku kerosakan atau kehilangan.
                </p>
            </div>
            <button type="button" 
                    @click="verifyModalOpen = false" 
                    class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center text-lg font-bold transition-colors shrink-0">
                &times;
            </button>
        </div>

        <!-- Student & Equipment Details Summary Card -->
        <div class="p-3.5 rounded-2xl bg-slate-50/90 border border-slate-200/90 space-y-2.5">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0"
                         x-text="activeLoan?.student_initials || 'PL'">
                    </div>
                    <div>
                        <div class="font-bold text-slate-900 text-sm leading-tight" x-text="activeLoan?.student_name || 'Nama Pelajar'"></div>
                        <div class="text-[11px] text-slate-500 font-medium" x-text="activeLoan?.student_matric || 'No Matrik'"></div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Skor Kredit Semasa</div>
                    <div class="text-sm font-black text-emerald-600" x-text="(activeLoan?.student_credit ?? 100) + ' / 100'"></div>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-200/80 flex items-center justify-between text-xs">
                <div>
                    <span class="text-slate-500">Radas:</span> 
                    <strong class="text-slate-800" x-text="activeLoan?.equipment_name || 'Nama Peralatan'"></strong>
                    <span class="text-slate-400 font-mono text-[11px]" x-text="'(' + (activeLoan?.equipment_code || '') + ')'"></span>
                </div>
                <div>
                    <span class="text-slate-500">Kuantiti:</span> 
                    <strong class="text-slate-800" x-text="(activeLoan?.quantity || 1) + ' unit'"></strong>
                </div>
            </div>
        </div>

        <!-- Form Submission -->
        <form :action="'/admin/pengesahan/' + (activeLoan ? activeLoan.id : '') + '/sahkan-pulang'" 
              method="POST" 
              class="space-y-4">
            @csrf
            
            <!-- 1. Dropdown: Keadaan Alatan Semasa Pemulangan (6 Pilihan Rasmi) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Keadaan Alatan Semasa Pemulangan <span class="text-rose-500">*</span>
                </label>
                <select name="condition" 
                        x-model="condition" 
                        @change="mapConditionToPenalty()" 
                        required 
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 font-semibold focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F]">
                    <option value="Dalam keadaan baik & berfungsi">1. Dalam keadaan baik & berfungsi (0 mata)</option>
                    <option value="Rosak & Boleh Dibaiki">2. Rosak & Boleh Dibaiki (-15 mata)</option>
                    <option value="Rosak & Tidak boleh dibaiki">3. Rosak & Tidak boleh dibaiki (-25 mata)</option>
                    <option value="Komponen / Aksesori Tidak Lengkap">4. Komponen / Aksesori Tidak Lengkap (-10 mata)</option>
                    <option value="Hilang">5. Hilang (-30 mata)</option>
                    <option value="Nilai penalti manual">6. Nilai penalti manual</option>
                </select>
            </div>

            <!-- 2. Kotak Mata Penalti Kredit (Auto-Tally / Readonly Kunci bagi 1-5, Buka Kunci bagi 6) -->
            <div class="p-3.5 rounded-2xl border transition-all"
                 :class="condition === 'Nilai penalti manual' ? 'bg-amber-50/70 border-amber-300' : 'bg-slate-50 border-slate-200'">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-slate-800">Mata Penalti Kredit:</span>
                            <!-- Lock / Unlock Badge -->
                            <span x-show="condition !== 'Nilai penalti manual'" 
                                  class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-200/80 text-[10px] font-bold text-slate-600">
                                <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <span>Terkunci (Auto-tally)</span>
                            </span>
                            <span x-show="condition === 'Nilai penalti manual'" 
                                  x-cloak
                                  class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-100 text-[10px] font-bold text-amber-800 border border-amber-300">
                                <svg class="w-3 h-3 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                                <span>Boleh Diubah Bebas</span>
                            </span>
                        </div>
                        <div class="text-[11px] text-slate-500 mt-0.5" 
                             x-text="condition === 'Nilai penalti manual' ? 'Taip sebarang jumlah mata penalti yang dikehendaki di sebelah.' : 'Kadar penalti ditetapkan secara automatik berasaskan keadaan alat.'">
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="number" 
                               name="penalty_points" 
                               x-model.number="penalty_points" 
                               min="0" 
                               max="100" 
                               required
                               :readonly="condition !== 'Nilai penalti manual'"
                               :class="condition === 'Nilai penalti manual' 
                                   ? 'bg-white border-amber-400 text-rose-600 focus:ring-2 focus:ring-amber-500/20 shadow-xs ring-1 ring-amber-300 font-black' 
                                   : 'bg-slate-200/60 border-slate-300 text-slate-700 cursor-not-allowed select-none font-black'"
                               class="w-20 px-2.5 py-1.5 rounded-xl border text-sm text-center focus:outline-none transition-all">
                        <span class="text-xs font-bold text-slate-600">mata</span>
                    </div>
                </div>
            </div>

            <input type="hidden" name="penalty_reason" :value="penalty_reason">

            <!-- 3. Textarea: Catatan Pemeriksaan Staf (Pilihan) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Catatan Pemeriksaan Staf (Pilihan)
                </label>
                <textarea name="notes" 
                          x-model="notes" 
                          rows="2" 
                          placeholder="Contoh: Radas diserahkan fizikal dalam keadaan lengkap / calar kecil pada lensa optik..." 
                          class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] font-medium"></textarea>
            </div>

            <!-- Dynamic Inventory Stock Behavior Notice -->
            <div x-show="condition === 'Dalam keadaan baik & berfungsi'" 
                 class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span><strong>Baki Stok:</strong> Unit alatan akan ditambah semula (+1) ke baki tersedia secara automatik.</span>
            </div>

            <div x-show="condition !== 'Dalam keadaan baik & berfungsi'" 
                 x-cloak 
                 class="p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span><strong>Baki Stok:</strong> Alatan rosak/hilang/manual TIDAK akan ditambah ke baki boleh pinjam.</span>
            </div>

            <!-- Action Buttons -->
            <div class="pt-2 flex items-center justify-end gap-3">
                <button type="button" 
                        @click="verifyModalOpen = false" 
                        class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                    Batal
                </button>

                <button type="submit" 
                        :class="penalty_points > 0 ? 'bg-rose-600 hover:bg-rose-700 shadow-rose-600/20' : 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/20'"
                        class="px-6 py-2.5 rounded-xl text-white text-sm font-bold shadow-md transition-all flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span x-text="penalty_points > 0 ? 'Sahkan Pemotongan (-' + penalty_points + ' Mata)' : 'Sahkan Penerimaan'">
                        Sahkan Penerimaan
                    </span>
                </button>
            </div>
        </form>

    </div>
</div>
