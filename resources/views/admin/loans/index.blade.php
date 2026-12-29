<x-admin-layout>
    <div x-data="adminLoanManager('{{ request('tab', 'loans') }}')" class="space-y-6 max-w-7xl mx-auto">
        
        <!-- HEADER -->
        <div>
            <div class="text-xs font-extrabold uppercase tracking-widest text-[#FF6B4A] mb-1">
                PENTADBIR / ADMIN MODE
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                Pengesahan Pinjaman & Pemulangan
            </h1>
            <p class="text-base text-slate-600 mt-1 font-medium">
                Semak permohonan pinjaman baharu dan sahkan pemulangan alatan fizikal di kaunter.
            </p>
        </div>

        <!-- TABS SELECTION -->
        <div class="flex items-center gap-3 border-b border-slate-200 pb-3">
            <button type="button" 
                    @click="activeTab = 'loans'" 
                    :class="activeTab === 'loans' ? 'bg-[#6B1D2F] text-white shadow-xs' : 'bg-white text-slate-600 hover:text-slate-900 border border-slate-200 hover:bg-slate-50'"
                    class="px-4 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2.5 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Permohonan Pinjaman</span>
                <span :class="activeTab === 'loans' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800'" class="px-2 py-0.5 rounded-full text-xs font-extrabold">
                    {{ $pendingCount }}
                </span>
            </button>

            <button type="button" 
                    @click="activeTab = 'returns'" 
                    :class="activeTab === 'returns' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:text-slate-900 border border-slate-200 hover:bg-slate-50'"
                    class="px-4 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2.5 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span>Pengesahan Pemulangan Fizikal</span>
                <span :class="activeTab === 'returns' ? 'bg-white/20 text-white' : 'bg-indigo-100 text-indigo-800'" class="px-2 py-0.5 rounded-full text-xs font-extrabold">
                    {{ $pendingReturnCount }}
                </span>
            </button>
        </div>

        <!-- ============================================== -->
        <!-- TAB 1: PENDING LOANS (PERMOHONAN PINJAMAN)    -->
        <!-- ============================================== -->
        <div x-show="activeTab === 'loans'" class="space-y-6">
            @if($pendingLoans->count() > 0)
                <div class="space-y-6">
                    @foreach($pendingLoans as $loan)
                        @php
                            $reqId = 'REQ-' . str_pad($loan->id + 3040, 4, '0', STR_PAD_LEFT);
                        @endphp
                        <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-xs hover:shadow-md transition-shadow space-y-6">
                            
                            <!-- Top Row: Student Profile & REQ ID -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-bold text-base flex items-center justify-center shrink-0">
                                        {{ $loan->user->initials }}
                                    </div>
                                    <div>
                                        <div class="text-xs font-mono font-bold text-slate-400">{{ $reqId }}</div>
                                        <h3 class="text-lg font-bold text-slate-900 leading-tight">
                                            {{ $loan->user->name }}
                                        </h3>
                                        <div class="text-xs text-slate-500 font-medium">
                                            {{ $loan->user->matric_no }}
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                        <span>MEMERLUKAN KELULUSAN</span>
                                    </span>
                                </div>
                            </div>

                            <!-- Middle Row Grid: Equipment details -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-sm">
                                <div>
                                    <div class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-1">
                                        PERALATAN DIMINTA
                                    </div>
                                    <div class="font-bold text-slate-900 text-base">
                                        {{ $loan->equipment->name_en }}
                                    </div>
                                    <div class="text-xs text-slate-500 font-medium">
                                        {{ $loan->equipment->name_ms }}
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-1">
                                        KUANTITI
                                    </div>
                                    <div class="font-bold text-slate-900 text-base">
                                        {{ $loan->quantity }} unit
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        Baki Stok: {{ $loan->equipment->quantity_available }} unit
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-1">
                                        TARIKH / MASA
                                    </div>
                                    <div class="font-bold text-slate-900 text-base">
                                        {{ $loan->loan_date->format('d M Y · h:i pagi') }}
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        Jangka Hantar: {{ $loan->return_date->format('d M Y') }}
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-1">
                                        LOKASI KOTAK
                                    </div>
                                    <div class="font-bold text-slate-900 text-base flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-sky-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                        <span>{{ $loan->equipment->location }}</span>
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        Kod: {{ $loan->equipment->code }}
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Action Row -->
                            <div class="pt-4 border-t border-slate-100 space-y-4">
                                <form action="{{ route('admin.loans.reject', $loan->id) }}" method="POST" id="rejectForm{{ $loan->id }}" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label for="reason_{{ $loan->id }}" class="block text-xs font-bold text-slate-600 mb-1.5">
                                            Sebab penolakan (jika berkenaan):
                                        </label>
                                        <input type="text" 
                                               id="reason_{{ $loan->id }}" 
                                               name="rejection_reason" 
                                               placeholder="Contoh: Stok diperlukan untuk kelas amali..."
                                               class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F]">
                                    </div>
                                </form>

                                <div class="flex items-center gap-4">
                                    <form action="{{ route('admin.loans.approve', $loan->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                class="w-full py-3.5 px-6 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-base shadow-sm transition-all flex items-center justify-center gap-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <span>Luluskan</span>
                                        </button>
                                    </form>

                                    <button type="submit" 
                                            form="rejectForm{{ $loan->id }}"
                                            class="py-3.5 px-8 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-base shadow-sm transition-all flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        <span>Tolak</span>
                                    </button>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/90 shadow-2xs max-w-lg mx-auto">
                    <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Semua Permohonan Pinjaman Selesai</h3>
                    <p class="text-sm text-slate-500 mt-1 font-medium">Tiada permohonan peminjaman pelajar yang menunggu tindakan kelulusan pada masa ini.</p>
                </div>
            @endif
        </div>

        <!-- ============================================== -->
        <!-- TAB 2: PENDING RETURNS (PENGESAHAN PEMULANGAN)-->
        <!-- ============================================== -->
        <div x-show="activeTab === 'returns'" x-cloak class="space-y-6">
            @if($pendingReturns->count() > 0)
                <div class="space-y-6">
                    @foreach($pendingReturns as $loan)
                        @php
                            $reqId = 'REQ-' . str_pad($loan->id + 3040, 4, '0', STR_PAD_LEFT);
                        @endphp
                        <div class="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-8 shadow-xs hover:shadow-md transition-shadow space-y-6">
                            
                            <!-- Top Row: Student Profile & REQ ID -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-indigo-50 border border-indigo-200 text-indigo-700 font-bold text-base flex items-center justify-center shrink-0">
                                        {{ $loan->user->initials }}
                                    </div>
                                    <div>
                                        <div class="text-xs font-mono font-bold text-slate-400">{{ $reqId }}</div>
                                        <h3 class="text-lg font-bold text-slate-900 leading-tight">
                                            {{ $loan->user->name }}
                                        </h3>
                                        <div class="text-xs text-slate-500 font-medium">
                                            {{ $loan->user->matric_no }} • Skor Kredit Semasa: <span class="font-bold text-emerald-600">{{ $loan->user->credit_score }}/100</span>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                                        <span>MENUNGGU PENGESAHAN FIZIKAL</span>
                                    </span>
                                </div>
                            </div>

                            <!-- Middle Row Grid: Equipment details -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-sm">
                                <div>
                                    <div class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-1">
                                        PERALATAN DIPULANGKAN
                                    </div>
                                    <div class="font-bold text-slate-900 text-base">
                                        {{ $loan->equipment->name_en }}
                                    </div>
                                    <div class="text-xs text-slate-500 font-medium">
                                        {{ $loan->equipment->name_ms }}
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-1">
                                        KUANTITI
                                    </div>
                                    <div class="font-bold text-slate-900 text-base">
                                        {{ $loan->quantity }} unit
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        Status: Diserah di kaunter
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-1">
                                        TARIKH PINJAM / DIHANTAR
                                    </div>
                                    <div class="font-bold text-slate-900 text-base">
                                        {{ $loan->loan_date->format('d M Y') }}
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        Permohonan Pulang: {{ $loan->updated_at->format('d M Y · h:i A') }}
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-1">
                                        LOKASI SIMPANAN
                                    </div>
                                    <div class="font-bold text-slate-900 text-base flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-sky-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                        <span>{{ $loan->equipment->location }}</span>
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        Kod: {{ $loan->equipment->code }}
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Action Row: Trigger Verification Modal -->
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-4">
                                <div class="text-xs text-slate-500 font-medium">
                                    Sila semak keadaan fizikal radas di kaunter makmal bersama pelajar sebelum mengesahkan.
                                </div>

                                <button type="button" 
                                        @click="openVerifyModal({{ json_encode([
                                            'id' => $loan->id,
                                            'req_id' => $reqId,
                                            'student_name' => $loan->user->name,
                                            'student_matric' => $loan->user->matric_no,
                                            'student_initials' => $loan->user->initials,
                                            'student_credit' => $loan->user->credit_score,
                                            'equipment_name' => $loan->equipment->name_en,
                                            'equipment_name_ms' => $loan->equipment->name_ms,
                                            'equipment_code' => $loan->equipment->code,
                                            'quantity' => $loan->quantity,
                                            'loan_date' => $loan->loan_date->format('d M Y'),
                                            'expected_return' => $loan->return_date->format('d M Y'),
                                        ]) }})"
                                        class="py-3 px-6 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-sm shadow-sm transition-all flex items-center gap-2 cursor-pointer shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                    </svg>
                                    <span>Periksa Keadaan & Sahkan Pemulangan</span>
                                </button>
                            </div>

                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/90 shadow-2xs max-w-lg mx-auto">
                    <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Tiada Pemulangan Menunggu</h3>
                    <p class="text-sm text-slate-500 mt-1 font-medium">Semua pemulangan fizikal alatan telah disahkan dan dikemas kini.</p>
                </div>
            @endif
        </div>

        <!-- Verification Modal Component Inclusion -->
        <x-verify-return-modal />

    </div>

    @push('scripts')
    <script>
        function adminLoanManager(defaultTab = 'loans') {
            return {
                activeTab: defaultTab,
                verifyModalOpen: false,
                activeLoan: null,
                condition: 'Dalam keadaan baik & berfungsi',
                penalty_points: 0,
                penalty_reason: 'Dalam keadaan baik & berfungsi (0 mata)',
                notes: '',

                openVerifyModal(loan) {
                    this.activeLoan = loan;
                    this.condition = 'Dalam keadaan baik & berfungsi';
                    this.penalty_points = 0;
                    this.penalty_reason = 'Dalam keadaan baik & berfungsi (0 mata)';
                    this.notes = '';
                    this.verifyModalOpen = true;
                },

                mapConditionToPenalty() {
                    if (this.condition === 'Nilai penalti manual') {
                        this.penalty_reason = 'Nilai penalti manual';
                        if (this.penalty_points === 0) {
                            this.penalty_points = 10;
                        }
                    } else {
                        const mapping = {
                            'Dalam keadaan baik & berfungsi': { pts: 0, reason: 'Dalam keadaan baik & berfungsi (0 mata)' },
                            'Rosak & Boleh Dibaiki': { pts: 15, reason: 'Rosak & Boleh Dibaiki (-15 mata)' },
                            'Rosak & Tidak boleh dibaiki': { pts: 25, reason: 'Rosak & Tidak boleh dibaiki (-25 mata)' },
                            'Komponen / Aksesori Tidak Lengkap': { pts: 10, reason: 'Komponen / Aksesori Tidak Lengkap (-10 mata)' },
                            'Hilang': { pts: 30, reason: 'Hilang (-30 mata)' }
                        };
                        const selected = mapping[this.condition] || { pts: 0, reason: '' };
                        this.penalty_points = selected.pts;
                        this.penalty_reason = selected.reason;
                    }
                }
            };
        }
        window.adminLoanManager = adminLoanManager;
    </script>
    @endpush
</x-admin-layout>
