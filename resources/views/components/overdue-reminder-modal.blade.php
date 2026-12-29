<!-- Modal Terapung: Senarai Pelajar Melepasi Tarikh Pulangan (Overdue) -->
<div x-show="overdueModalOpen" 
     x-cloak 
     class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <!-- Backdrop blur -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" 
         @click="overdueModalOpen = false"></div>
    
    <!-- Modal Dialog Window -->
    <div class="relative bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-7 shadow-2xl border border-slate-100 z-10 space-y-4 max-h-[92vh] flex flex-col">
        
        <!-- Header -->
        <div class="flex items-start justify-between pb-3.5 border-b border-slate-100 shrink-0">
            <div>
                <div class="text-[11px] font-extrabold uppercase tracking-widest text-rose-600 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                    <span>Peringatan Pemulangan Radas Lewat</span>
                </div>
                <h3 class="font-extrabold text-slate-900 text-xl leading-tight mt-0.5">
                    Senarai Pelajar Melepasi Tarikh Pulangan (Overdue)
                </h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">
                    Senarai rekod peminjaman alatan yang belum dipulangkan dan melepasi tarikh jangka hantar.
                </p>
            </div>
            <button type="button" 
                    @click="overdueModalOpen = false" 
                    class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center text-lg font-bold transition-colors shrink-0 cursor-pointer">
                &times;
            </button>
        </div>

        <!-- Overdue Summary Alert Banner -->
        <div class="p-3 rounded-2xl bg-rose-50/80 border border-rose-200/80 flex items-center justify-between gap-3 shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <div class="text-[10px] font-extrabold text-rose-500 uppercase tracking-wider">STATUS KELEWATAN RADAS</div>
                    <div class="text-xs font-bold text-rose-800">
                        Sistem mengesan peminjaman lewat. Sila hantar peringatan rasmi untuk mengelakkan penalti kredit berterusan.
                    </div>
                </div>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-rose-600 text-white text-[11px] font-black shadow-2xs shrink-0" 
                  x-text="(overdueList?.length || 0) + ' REKOD LEWAT'">
                1 REKOD LEWAT
            </span>
        </div>

        <!-- Auto-Generated Warning Preview -->
        <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-200/80 shrink-0 space-y-1">
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-amber-800 flex items-center justify-between">
                <span>Mesej Amaran Rasmi Automatik</span>
                <span class="text-[10px] text-emerald-600 font-bold lowercase flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    dijana automatik
                </span>
            </div>
            <div class="text-xs text-slate-700 italic">
                &ldquo;Peringatan Makmal Fizik FSM UPSI: Anda telah lewat memulangkan radas yang dipinjam. Sila pulangkan ke kaunter makmal dengan segera.&rdquo;
            </div>
        </div>

        <!-- Scrollable Student Overdue List -->
        <div class="flex-1 overflow-y-auto space-y-3 pr-1 divide-y divide-slate-100">
            <template x-for="item in overdueList" :key="item.id">
                <div class="pt-3 first:pt-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 p-3 rounded-2xl bg-slate-50/70 border border-slate-200/70 hover:bg-slate-50 transition-colors">
                    
                    <!-- Left: Student Info & Equipment Info -->
                    <div class="space-y-1.5 flex-1 min-w-0">
                        <!-- Student row -->
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-[#1B2A4A] text-white font-extrabold text-xs flex items-center justify-center shrink-0"
                                 x-text="item.student_initials || 'PL'">
                            </div>
                            <div class="truncate">
                                <span class="font-extrabold text-slate-900 text-sm" x-text="item.student_name"></span>
                                <span class="text-xs text-slate-500 font-mono font-medium ml-1.5" x-text="'(' + item.student_matric + ')'"></span>
                            </div>
                        </div>

                        <!-- Equipment & Due Date details -->
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-600 pl-10.5">
                            <div class="flex items-center gap-1 font-semibold">
                                <span class="text-slate-400">Radas:</span>
                                <span class="text-slate-800 font-bold" x-text="item.equipment_name"></span>
                                <span class="text-slate-400 font-mono text-[11px]" x-text="'(' + item.equipment_code + ')'"></span>
                            </div>
                            <div class="flex items-center gap-1">
                                <span class="text-slate-400">• Sepatutnya Hantar:</span>
                                <span class="font-bold text-slate-700" x-text="item.return_date"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Days Overdue Badge & Action Button with Color Transition -->
                    <div class="flex items-center sm:flex-col sm:items-end justify-between sm:justify-center gap-2 shrink-0 sm:pl-3 sm:border-l border-slate-200/80">
                        <!-- Kiraan Lewat Badge -->
                        <span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 text-xs font-black border border-rose-200 shadow-2xs"
                              x-text="'Lewat ' + item.days_overdue + ' Hari'">
                            Lewat 1 Hari
                        </span>

                        <!-- Action Button: Merah -> Hijau (Animated Transition) -->
                        <button type="button" 
                                @click="sendReminder(item)"
                                title="Hantar Notifikasi Amaran"
                                :disabled="sentReminders[item.id] || sendingReminderId === item.id"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-black shadow-xs transition-all duration-300 flex items-center gap-1.5"
                                :class="sentReminders[item.id] 
                                    ? 'bg-emerald-600 text-white cursor-default' 
                                    : 'bg-rose-500 hover:bg-rose-600 active:scale-95 text-white cursor-pointer'">
                            
                            <!-- State 1: Belum dihantar (Red) -->
                            <template x-if="!sentReminders[item.id] && sendingReminderId !== item.id">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                    <span>Hantar Peringatan</span>
                                    <span class="sr-only">Hantar Notifikasi Amaran</span>
                                </span>
                            </template>

                            <!-- State 2: Sedang menghantar (Spinner) -->
                            <template x-if="sendingReminderId === item.id">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span>Menghantar...</span>
                                </span>
                            </template>

                            <!-- State 3: Berjaya dihantar (Green) -->
                            <template x-if="sentReminders[item.id]">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>✓ Dihantar</span>
                                </span>
                            </template>
                        </button>
                    </div>

                </div>
            </template>

            <!-- Empty state if no overdue loans -->
            <template x-if="!overdueList || overdueList.length === 0">
                <div class="py-10 text-center space-y-2">
                    <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="font-bold text-slate-800 text-sm">Tiada Rekod Melepasi Tarikh</div>
                    <p class="text-xs text-slate-500">Semua peminjaman alatan berada dalam tempoh sah atau telah dipulangkan.</p>
                </div>
            </template>
        </div>

        <!-- Footer with Batal / Tutup Button -->
        <div class="pt-3 border-t border-slate-100 flex items-center justify-between shrink-0">
            <div class="text-[11px] text-slate-400 font-medium">
                Peringatan direkodkan dalam log pemantauan sistem.
            </div>
            <button type="button" 
                    @click="overdueModalOpen = false" 
                    class="px-5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-extrabold transition-colors cursor-pointer">
                Batal / Tutup
            </button>
        </div>

    </div>
</div>
