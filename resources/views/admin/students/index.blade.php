<x-admin-layout>
    <div class="space-y-8 max-w-7xl mx-auto" x-data="{ penaltyModalOpen: false, selectedStudent: null }">
        
        <!-- HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="text-xs font-extrabold uppercase tracking-widest text-[#FF6B4A] mb-1">
                    PENTADBIR / ADMIN MODE
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Sejarah & Rekod Pelajar
                </h1>
                <p class="text-base text-slate-600 mt-1 font-medium">
                    Pantau sejarah peminjaman alatan merentas jabatan dan pematuhan skor kredit pelajar.
                </p>
            </div>
        </div>

        <!-- SEARCH BAR -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200/90 shadow-2xs">
            <form action="{{ route('admin.students.index') }}" method="GET" class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" 
                       name="q" 
                       value="{{ $search }}" 
                       placeholder="Cari nama pelajar, nombor matrik, atau jabatan..." 
                       class="w-full pl-12 pr-28 py-3.5 bg-slate-50 border border-slate-200/90 rounded-2xl text-base text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] transition-all font-medium">
                <div class="absolute right-2 inset-y-2 flex items-center">
                    <button type="submit" class="px-5 py-2.5 bg-[#FF6B4A] hover:bg-[#FF5733] text-white text-sm font-bold rounded-xl shadow-xs transition-colors">
                        Cari
                    </button>
                </div>
            </form>
        </div>

        <!-- STUDENTS TABLE / CARDS (Senior-friendly UI) -->
        <div class="space-y-5">
            @foreach($students as $student)
                @php
                    $credit = $student->credit_status;
                    $score = $student->credit_score;
                    $circumference = 2 * 3.14159 * 28;
                    $strokeDashoffset = $circumference - ($score / 100) * $circumference;
                @endphp

                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-xs hover:shadow-md transition-shadow flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    
                    <!-- Left: Profile & Department -->
                    <div class="flex items-start gap-5 flex-1">
                        <!-- Initials circle -->
                        <div class="w-14 h-14 rounded-2xl bg-[#1B2A4A] text-white flex items-center justify-center font-extrabold text-lg shadow-sm shrink-0">
                            {{ $student->initials }}
                        </div>

                        <div class="space-y-1">
                            <div class="flex items-center gap-2.5">
                                <span class="text-xs font-mono font-bold text-slate-500 bg-slate-100 px-2.5 py-0.5 rounded-lg">
                                    {{ $student->matric_no }}
                                </span>
                                <span class="px-3 py-0.5 rounded-full text-xs font-bold border {{ $credit['bg'] }}">
                                    {{ $credit['label'] }}
                                </span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 leading-tight">
                                {{ $student->name }}
                            </h3>
                            <div class="text-sm text-slate-600 font-medium">
                                {{ $student->department }}
                            </div>
                            <div class="text-xs text-slate-400 font-medium pt-0.5">
                                Emel: {{ $student->email }} • Tel: {{ $student->phone ?? 'Tiada rekod telefon' }}
                            </div>
                        </div>
                    </div>

                    <!-- Center: Circular Credit Score Widget (matches specs) -->
                    <div class="flex items-center gap-4 bg-slate-50/70 p-4 rounded-2xl border border-slate-200/70 shrink-0">
                        <div class="relative w-20 h-20 shrink-0 flex items-center justify-center">
                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 70 70">
                                <circle cx="35" cy="35" r="28" stroke="#E2E8F0" stroke-width="7" fill="transparent" />
                                <circle cx="35" cy="35" r="28" 
                                        stroke="{{ $credit['hex'] }}" 
                                        stroke-width="7" 
                                        stroke-linecap="round"
                                        stroke-dasharray="{{ $circumference }}"
                                        stroke-dashoffset="{{ $strokeDashoffset }}"
                                        fill="transparent"
                                        class="transition-all duration-1000 ease-out" />
                            </svg>
                            <span class="absolute inset-0 flex items-center justify-center font-black text-slate-900 text-lg">
                                {{ $score }}%
                            </span>
                        </div>
                        <div>
                            <div class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Kredit Skor</div>
                            <div class="text-base font-bold text-slate-900 mt-0.5">
                                {{ $score }}/100 Mata
                            </div>
                            <div class="text-xs text-slate-500 font-medium">
                                {{ $student->creditPenalties->count() }} penalti direkodkan
                            </div>
                        </div>
                    </div>

                    <!-- Right: Borrowing Summary & Action Buttons -->
                    <div class="flex flex-col sm:flex-row lg:flex-col items-start sm:items-center lg:items-end justify-between gap-3 shrink-0 border-t lg:border-t-0 pt-4 lg:pt-0 border-slate-100">
                        <div class="text-sm text-slate-600">
                            Sedang pinjam: <strong class="text-slate-900 font-bold">{{ $student->active_loans_count }} unit</strong>
                            • Jumlah pinjaman: <strong class="text-slate-900 font-bold">{{ $student->total_loans_count }} kali</strong>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <!-- Button Deduct Penalty -->
                            <button type="button" 
                                    @click="penaltyModalOpen = true; selectedStudent = { id: {{ $student->id }}, name: '{{ addslashes($student->name) }}', score: {{ $student->credit_score }} }"
                                    class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold rounded-xl transition-colors shadow-2xs">
                                Kenakan Penalti
                            </button>

                            <!-- Button Reset Credit -->
                            @if($student->credit_score < 100)
                                <form action="{{ route('admin.students.reset', $student->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-colors shadow-2xs">
                                        Set Semula 100%
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $students->links() }}
        </div>

        <!-- MODAL KENAKAN PENALTI KREDIT -->
        <div x-show="penaltyModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" @click="penaltyModalOpen = false"></div>
            
            <div class="relative bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-100 z-10 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="font-bold text-slate-900 text-lg">Kenakan Penalti Kredit</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Pelajar: <strong class="text-slate-800" x-text="selectedStudent?.name"></strong></p>
                    </div>
                    <button @click="penaltyModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
                </div>

                <form :action="'/admin/rekod-pelajar/' + selectedStudent?.id + '/penalti'" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Jumlah Mata Ditolak
                        </label>
                        <select name="points" required class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 font-semibold focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500">
                            <option value="5">-5 Mata (Kelewatan kecil / cuai ringkas)</option>
                            <option value="10" selected>-10 Mata (Lewat pemulangan 1-2 hari)</option>
                            <option value="15">-15 Mata (Lewat pemulangan > 3 hari)</option>
                            <option value="20">-20 Mata (Kerosakan radas fizikal)</option>
                            <option value="30">-30 Mata (Kehilangan komponen makmal)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Sebab Penalti / Pelanggaran Aturan
                        </label>
                        <textarea name="reason" rows="3" required placeholder="Contoh: Lewat memulangkan radas mikrometer melebihi 2 hari tanpa makluman..." class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 font-medium"></textarea>
                    </div>

                    <div class="pt-3 flex items-center justify-end gap-3">
                        <button type="button" @click="penaltyModalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold shadow-md shadow-rose-600/20">
                            Sahkan Pemotongan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-admin-layout>
