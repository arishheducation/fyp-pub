<x-app-layout>
    <div class="space-y-6 w-full max-w-7xl lg:max-w-none lg:px-6 xl:px-8 mx-auto pb-8" x-data="creditFineManager()">

        <!-- NOTIFIKASI KEJAYAAN PEMBAYARAN DENDA (IN-PAGE TOAST) -->
        <div x-show="successNotification" 
             x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="p-4 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 shadow-sm flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-2xs">
                    ✓
                </div>
                <div>
                    <div class="text-xs font-black uppercase tracking-wider text-emerald-700">{{ __('Pembayaran Berjaya Disahkan') }}</div>
                    <div class="text-xs sm:text-sm font-semibold text-emerald-900" x-text="successNotification"></div>
                </div>
            </div>
            <button @click="successNotification = ''" class="text-emerald-600 hover:text-emerald-900 font-bold text-lg p-1 cursor-pointer">&times;</button>
        </div>

        <!-- SECTION: KREDIT SKOR PELAJAR (CIRCULAR PROGRESS INDICATOR) -->
        @php
            $score = $user->credit_score ?? 100;
            $circumference = 2 * 3.14159 * 42; // radius 42
            $strokeDashoffset = $circumference - ($score / 100) * $circumference;
            $creditStatus = $user->credit_status;
        @endphp

        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                <!-- Circular Percentage SVG Badge -->
                <div class="relative w-28 h-28 shrink-0 flex items-center justify-center">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                        <!-- Background Circle -->
                        <circle cx="50" cy="50" r="42" stroke="#E2E8F0" stroke-width="9" fill="transparent" />
                        <!-- Progress Circle with Dynamic Color -->
                        <circle cx="50" cy="50" r="42" 
                                :stroke="statusHex" 
                                stroke-width="9" 
                                stroke-linecap="round"
                                :stroke-dasharray="circumference"
                                :stroke-dashoffset="dashOffset"
                                fill="transparent"
                                class="transition-all duration-1000 ease-out" />
                    </svg>
                    <!-- Percentage Number Inside -->
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <span class="text-2xl font-black text-slate-900 leading-none" x-text="currentScore + '%'">{{ $score }}%</span>
                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ __('Kredit') }}</span>
                    </div>
                </div>

                <!-- Credit Details -->
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('Status Kedisiplinan Pelajar') }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border transition-colors"
                              :class="statusBg"
                              x-text="statusLabel">
                            {{ $creditStatus['label'] }}
                        </span>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900"
                        x-text="currentScore >= 90 ? @js(__('Akaun Makmal Berdisiplin Penuh')) : (currentScore >= 70 ? @js(__('Perhatian: Kelewatan Dikesan')) : @js(__('Akaun Berisiko: Denda Dikenakan')))">
                        {{ $score >= 90 ? __('Akaun Makmal Berdisiplin Penuh') : ($score >= 70 ? __('Perhatian: Kelewatan Dikesan') : __('Akaun Berisiko: Denda Dikenakan')) }}
                    </h3>
                    <p class="text-xs text-slate-500 max-w-xl lg:max-w-2xl leading-relaxed"
                       x-text="currentScore >= 90 ? @js(__('Kredit skor anda cemerlang. Anda layak memohon sehingga 3 alatan serentak tanpa sekatan masa.')) : (currentScore >= 70 ? @js(__('Terdapat rekod kelewatan atau ketidakpatuhan prosedur. Sila pastikan alatan dipulangkan mengikut jadual.')) : @js(__('Akaun anda berada di bawah 70% akibat pelanggaran peraturan makmal atau kelewatan melampau.')))">
                        @if($score >= 90)
                            {{ __('Kredit skor anda cemerlang. Anda layak memohon sehingga 3 alatan serentak tanpa sekatan masa.') }}
                        @elseif($score >= 70)
                            {{ __('Terdapat rekod kelewatan atau ketidakpatuhan prosedur. Sila pastikan alatan dipulangkan mengikut jadual.') }}
                        @else
                            {{ __('Akaun anda berada di bawah 70% akibat pelanggaran peraturan makmal atau kelewatan melampau.') }}
                        @endif
                    </p>
                </div>
            </div>

            <!-- Action Buttons: Log Pemotongan & Tebus / Pulihkan Skor (Bayar Denda) -->
            <div class="shrink-0 flex flex-wrap items-center gap-3">
                <button type="button" 
                        @click="penaltyModalOpen = true"
                        class="px-4 py-2.5 rounded-xl border border-slate-200 hover:border-[#6B1D2F] text-xs font-bold text-slate-700 hover:text-[#6B1D2F] hover:bg-slate-50 transition-all flex items-center gap-2 shadow-2xs cursor-pointer">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>{{ __('Log Pemotongan') }} (<span x-text="penaltiesList.length">{{ $penalties->count() }}</span>)</span>
                </button>

                <!-- Butang Pulihkan Skor / Bayar Denda (Timbul jika skor < 100%) -->
                <button type="button" 
                        x-show="currentScore < 100"
                        x-transition
                        @click="openPayModal()"
                        class="px-4 py-2.5 rounded-xl bg-[#FF6B4A] hover:bg-[#FF5733] text-white text-xs font-bold shadow-md shadow-[#FF6B4A]/25 transition-all flex items-center gap-2 cursor-pointer transform hover:-translate-y-0.5 active:translate-y-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span>{{ __('Pulihkan Skor / Bayar Denda') }}</span>
                </button>
            </div>
        </div>

        <!-- SUMMARY CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <!-- Pinjaman Aktif -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs">
                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">{{ __('Sedang Dipinjam') }}</div>
                <div class="text-2xl font-black text-slate-900 mt-2">{{ $activeCount }} {{ __('unit') }}</div>
                <div class="text-[11px] text-[#FF6B4A] font-semibold mt-1">{{ $dueSoonCount }} {{ __('perlu dihantar segera') }}</div>
            </div>

            <!-- Menunggu Kelulusan -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs">
                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">{{ __('Menunggu Kelulusan') }}</div>
                <div class="text-2xl font-black text-slate-900 mt-2">{{ $pendingCount }} {{ __('rekod') }}</div>
                <div class="text-[11px] text-amber-600 font-semibold mt-1">{{ __('Dalam semakan staf makmal') }}</div>
            </div>

            <!-- Selesai Dipulangkan -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs">
                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">{{ __('Selesai Dipulangkan') }}</div>
                <div class="text-2xl font-black text-slate-900 mt-2">{{ $returnedCount }} {{ __('rekod') }}</div>
                <div class="text-[11px] text-emerald-600 font-semibold mt-1">{{ __('Selamat & ditentukur') }}</div>
            </div>

            <!-- Lewat -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs">
                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">{{ __('Lewat (Overdue)') }}</div>
                <div class="text-2xl font-black text-slate-900 mt-2">{{ $overdueCount }} {{ __('unit') }}</div>
                <div class="text-[11px] text-rose-600 font-semibold mt-1">{{ __('Mengurangkan skor kredit') }}</div>
            </div>
        </div>

        <!-- FILTER & SEARCH -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200/90 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-4 w-full">
            <form action="{{ route('loans.index') }}" method="GET" class="relative flex-1 max-w-md lg:max-w-xl">
                @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" 
                       name="q" 
                       value="{{ $search }}" 
                       placeholder="{{ __('Cari alatan atau kod inventori...') }}" 
                       class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-1 focus:ring-[#6B1D2F]">
            </form>

            <form action="{{ route('loans.index') }}" method="GET" id="loanStatusFilter">
                @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                <select name="status" 
                        onchange="document.getElementById('loanStatusFilter').submit()" 
                        class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700 font-medium focus:outline-none focus:ring-1 focus:ring-[#6B1D2F]">
                    <option value="">{{ __('Semua Status') }}</option>
                    <option value="Approved" {{ $status === 'Approved' ? 'selected' : '' }}>{{ __('Dalam Pinjaman (Approved)') }}</option>
                    <option value="pending_return" {{ $status === 'pending_return' ? 'selected' : '' }}>{{ __('Menunggu Pengesahan (Pending Return)') }}</option>
                    <option value="Pending" {{ $status === 'Pending' ? 'selected' : '' }}>{{ __('Menunggu Kelulusan (Pending)') }}</option>
                    <option value="Returned" {{ $status === 'Returned' ? 'selected' : '' }}>{{ __('Dipulangkan (Returned)') }}</option>
                    <option value="Overdue" {{ $status === 'Overdue' ? 'selected' : '' }}>{{ __('Lewat (Overdue)') }}</option>
                    <option value="Rejected" {{ $status === 'Rejected' ? 'selected' : '' }}>{{ __('Ditolak (Rejected)') }}</option>
                </select>
            </form>
        </div>

        <!-- SENARAI REKOD PINJAMAN -->
        @if($loans->count() > 0)
            <div class="space-y-4">
                @foreach($loans as $loan)
                    @php $badge = $loan->status_badge; @endphp
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs hover:shadow-md transition-shadow flex flex-col md:flex-row md:items-center justify-between gap-5">
                        
                        <!-- Left: Equipment Info -->
                        <div class="flex items-start gap-4 flex-1">
                            <div class="w-20 h-20 rounded-2xl bg-slate-100 overflow-hidden shrink-0 border border-slate-100 shadow-2xs">
                                <img src="{{ $loan->equipment->image ?? '/images/equipments/micrometer.jpg' }}" 
                                     alt="{{ $loan->equipment->name_en }}" 
                                     class="w-full h-full object-cover">
                            </div>

                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] font-mono font-bold text-slate-400">{{ $loan->equipment->code }}</span>
                                    <span class="text-[10px] uppercase font-bold text-[#6B1D2F]">{{ \App\Support\PubTranslator::category($loan->equipment->category->name) }}</span>
                                    <span class="text-[10px] font-bold text-slate-500">• {{ $loan->quantity }} {{ __('unit') }}</span>
                                </div>
                                <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug">
                                    {{ $loan->equipment->name_en }}
                                </h3>
                                <div class="text-xs text-slate-500 font-medium">
                                    {{ \App\Support\PubTranslator::equipmentSubtitle($loan->equipment->name_ms, $loan->equipment->name_en) }}
                                </div>
                                <div class="text-[11px] text-slate-600 pt-0.5">
                                    {{ __('Tujuan:') }} <span class="font-medium text-slate-800">{{ __($loan->purpose) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Center: Dates & Location -->
                        <div class="flex flex-col sm:flex-row sm:items-center gap-6 text-xs text-slate-600 border-t md:border-t-0 pt-3 md:pt-0 border-slate-100">
                            <div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">{{ __('Tarikh Ambil') }}</div>
                                <div class="font-semibold text-slate-800 mt-0.5">{{ $loan->loan_date->format('d M Y, h:i A') }}</div>
                            </div>

                            <div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                                    {{ $loan->status === 'Returned' ? __('Tarikh Pemulangan') : __('Jangka Hantar') }}
                                </div>
                                <div class="font-semibold {{ $loan->isOverdue() ? 'text-rose-600 font-bold' : 'text-slate-800' }} mt-0.5">
                                    {{ $loan->status === 'Returned' && $loan->actual_return_date ? $loan->actual_return_date->format('d M Y') : $loan->return_date->format('d M Y') }}
                                </div>
                            </div>

                            <div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">{{ __('Lokasi Kotak') }}</div>
                                <div class="font-semibold text-slate-800 mt-0.5">
                                    {{ \App\Support\PubTranslator::location($loan->equipment->location) }}
                                </div>
                            </div>
                        </div>

                        <!-- Right: Status Badge & Action -->
                        <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 border-t md:border-t-0 pt-3 md:pt-0 border-slate-100 shrink-0">
                            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $badge['class'] }}">
                                {{ $badge['label'] }}
                            </span>

                            @if($loan->status === 'pending_return')
                                <div class="p-2 sm:p-2.5 rounded-xl bg-indigo-50 border border-indigo-200/80 text-[11px] text-indigo-900 max-w-xs text-right leading-tight shadow-2xs">
                                    <span class="font-bold flex items-center justify-end gap-1 text-indigo-700 mb-0.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>{{ __('Menunggu Pengesahan') }}</span>
                                    </span>
                                    {{ __('Sila serahkan alatan fizikal di kaunter makmal untuk semakan staf.') }}
                                </div>
                            @elseif($loan->status === 'Approved' || $loan->status === 'Overdue')
                                <form action="{{ route('loans.return', $loan->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="px-3.5 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-2xs transition-colors cursor-pointer">
                                        {{ __('Pulangkan Alat') }}
                                    </button>
                                </form>
                            @elseif($loan->status === 'Returned')
                                @if($loan->return_condition)
                                    <div class="text-[11px] text-slate-500 text-right">
                                        {{ __('Keadaan:') }} <strong class="text-slate-700">{{ \App\Support\PubTranslator::term($loan->return_condition) }}</strong>
                                    </div>
                                @endif
                            @elseif($loan->status === 'Rejected' && $loan->rejection_reason)
                                <div class="text-[11px] text-rose-600 max-w-xs text-right">
                                    {{ __('Sebab:') }} {{ $loan->rejection_reason }}
                                </div>
                            @endif
                        </div>

                    </div>
                @endforeach
            </div>

            <div class="pt-4">
                {{ $loans->links() }}
            </div>
        @else
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/90 shadow-2xs w-full max-w-lg lg:max-w-none mx-auto">
                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-slate-900">{{ __('Tiada rekod pinjaman') }}</h3>
                <p class="text-xs text-slate-500 mt-1">{{ __('Anda belum mempunyai sejarah peminjaman yang sepadan dengan tapisan ini.') }}</p>
                <a href="{{ route('equipments.index') }}" class="mt-5 inline-flex items-center px-4 py-2 bg-[#6B1D2F] text-white text-xs font-bold rounded-xl hover:bg-[#4A0E17]">
                    {{ __('Pinjam Alatan Makmal') }}
                </a>
            </div>
        @endif

        <!-- REKOD STATUS BORANG TEMU JANJI MAKMAL (DISELARASKAN DENGAN KELULUSAN CIK MAZLAN) -->
        @if(isset($labAppointments) && $labAppointments->isNotEmpty())
            <div class="pt-4 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">{{ __('Status Permohonan Borang Temu Janji Makmal') }}</h2>
                        <p class="text-xs text-slate-500">{{ __('Status terkini yang disahkan oleh Encik Noor Mazlan (Penolong Pegawai Sains C5).') }}</p>
                    </div>
                    <a href="{{ route('appointments.index') }}"
                       class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-xs font-bold text-[#1B2A4A] shadow-2xs transition-colors">
                        {{ __('+ Isi Borang Baharu') }}
                    </a>
                </div>

                <div class="space-y-2.5">
                    @foreach($labAppointments as $apt)
                        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="space-y-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-mono text-[11px] font-bold">
                                        TJ-{{ str_pad($apt->id, 4, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <h3 class="text-sm font-bold text-slate-900">{{ \App\Support\PubTranslator::term($apt->lab_name) }}</h3>
                                    @if($apt->equipment)
                                        <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-[#6B1D2F] border border-rose-200 text-[11px] font-bold">
                                            {{ $apt->equipment->name_en }} ({{ $apt->equipment_quantity ?? 1 }} {{ __('unit') }})
                                        </span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-500 flex flex-wrap items-center gap-3">
                                    <span><strong>{{ __('Tarikh:') }}</strong> {{ $apt->appointment_date->format('d M Y') }}</span>
                                    <span><strong>{{ __('Slot:') }}</strong> {{ $apt->time_slot }}</span>
                                    <span><strong>{{ __('Penerima:') }}</strong> {{ $apt->coordinator_name }}</span>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">{{ $apt->purpose }}</p>
                                @if($apt->remarks)
                                    <div class="text-[11px] text-slate-700 bg-slate-50 border border-slate-200/80 rounded-lg px-2.5 py-1.5 inline-block mt-1">
                                        <strong>{{ __('Catatan Encik Noor Mazlan:') }}</strong> {{ $apt->remarks }}
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center md:flex-col md:items-end justify-between gap-2 shrink-0">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $apt->status_badge['class'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $apt->status_badge['dot'] }}"></span>
                                    {{ $apt->status_badge['label'] }}
                                </span>
                                @if($apt->status === 'Menunggu Kelulusan')
                                    <form action="{{ route('appointments.destroy', $apt) }}" method="POST" onsubmit="return confirm(@js(__('Batalkan permohonan temu janji ini?')))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[11px] font-bold text-rose-600 hover:underline cursor-pointer">
                                            {{ __('Batalkan Permohonan') }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- MODAL LOG PEMOTONGAN KREDIT SKOR -->
        <div x-show="penaltyModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" @click="penaltyModalOpen = false"></div>
            
            <div class="relative bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-100 z-10 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base">{{ __('Rekod Pemotongan & Transaksi Kredit') }}</h3>
                        <p class="text-xs text-slate-500">{{ __('Sejarah penalti disiplin dan rekod bayaran pemulihan skor makmal.') }}</p>
                    </div>
                    <button @click="penaltyModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
                </div>

                <!-- Senarai Log Dinamik (Reaktif Alpine) -->
                <div x-show="penaltiesList.length > 0" class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
                    <template x-for="pen in penaltiesList" :key="pen.id">
                        <div class="p-3.5 rounded-2xl flex items-start justify-between gap-3 text-xs transition-all"
                             :class="pen.is_restoration ? 'bg-emerald-50/70 border border-emerald-200' : 'bg-rose-50/60 border border-rose-100'">
                            <div class="space-y-0.5 min-w-0">
                                <div class="font-bold text-slate-900 flex items-center gap-1.5">
                                    <span x-show="pen.is_restoration" class="w-4 h-4 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[10px] shrink-0 font-bold">✓</span>
                                    <span x-show="!pen.is_restoration" class="w-4 h-4 rounded-full bg-rose-600 text-white flex items-center justify-center text-[10px] shrink-0 font-bold">!</span>
                                    <span class="truncate" x-text="pen.reason"></span>
                                </div>
                                <div class="text-[11px] text-slate-500 font-medium pl-5.5" x-text="pen.date"></div>
                            </div>
                            <span class="px-2.5 py-1 font-bold rounded-lg shrink-0 text-[11px]"
                                  :class="pen.is_restoration ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700'"
                                  x-text="pen.is_restoration ? ('+' + Math.abs(pen.points_deducted) + ' ' + @js(__('Mata Dipulihkan'))) : ('-' + pen.points_deducted + ' ' + @js(__('Mata')))">
                            </span>
                        </div>
                    </template>
                </div>

                <!-- Jika Tiada Rekod -->
                <div x-show="penaltiesList.length === 0" class="p-6 text-center text-xs text-slate-500 bg-slate-50 rounded-2xl">
                    🎉 {{ __('Tiada rekod penalti. Skor kredit anda kekal bersih dan berdisiplin penuh!') }}
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="button" @click="penaltyModalOpen = false" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold cursor-pointer transition-colors">
                        {{ __('Tutup') }}
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL PEMBAYARAN DENDA PEMULIHAN SKOR KREDIT (MINIMALIST & SPACIOUS) -->
        <div x-show="payModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="if(!isProcessing) payModalOpen = false"></div>
            
            <!-- Modal Card -->
            <div class="relative bg-white rounded-3xl max-w-xl w-full p-6 sm:p-7 shadow-2xl border border-slate-100 z-10 space-y-5">
                
                <!-- Header (Minimalist, without badge) -->
                <div class="flex items-start justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-lg sm:text-xl">
                            {{ __('Pemulihan Skor Kredit Makmal Fizik') }}
                        </h3>
                        <p class="text-xs text-slate-500 mt-1">
                            {{ __('Selesaikan bayaran denda untuk memulihkan had peminjaman anda kepada 100%.') }}
                        </p>
                    </div>
                    <button @click="if(!isProcessing) payModalOpen = false" 
                            type="button" 
                            class="text-slate-400 hover:text-slate-600 text-2xl font-bold cursor-pointer p-1 -mt-1 -mr-1 transition-colors leading-none">
                        &times;
                    </button>
                </div>

                <!-- Ringkasan Pengiraan Denda (Status Pemulihan Skor & Jumlah Bayaran) -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-4">
                    <!-- Bahagian Kiri (Status Pemulihan Skor) -->
                    <div class="min-w-0">
                        <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                            {{ __('STATUS PEMULIHAN SKOR') }}
                        </div>
                        <div class="flex items-center gap-2.5 sm:gap-3 mt-1 whitespace-nowrap leading-normal">
                            <span class="text-sm sm:text-base text-slate-700">
                                {{ __('Skor Semasa:') }} <span class="font-bold text-red-600" x-text="currentScore + '%'"></span>
                            </span>
                            <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                            <span class="text-sm sm:text-base text-slate-700">
                                {{ __('Skor Baharu:') }} <span class="font-bold text-emerald-600">100%</span>
                            </span>
                        </div>
                    </div>

                    <!-- Bahagian Kanan (Jumlah Perlu Dibayar) -->
                    <div class="text-right shrink-0">
                        <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 text-right">
                            {{ __('JUMLAH PERLU DIBAYAR') }}
                        </div>
                        <div class="text-xl sm:text-2xl font-bold text-[#FF6B4A] text-right mt-1 leading-normal" x-text="'RM ' + fineAmount + '.00'">
                        </div>
                    </div>
                </div>

                <!-- Pilihan Kaedah Pembayaran (Tab + Custom Dropdown with Logos) -->
                <div class="space-y-3.5">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-bold text-slate-700 uppercase tracking-wider">
                            {{ __('Kaedah Pembayaran') }}
                        </label>
                        <span class="text-[11px] text-slate-400 font-medium">FPX / E-Wallet</span>
                    </div>

                    <!-- Segmented Tab Header -->
                    <div class="p-1 bg-slate-100 rounded-xl border border-slate-200/80 flex gap-1">
                        <button type="button" 
                                @click="setCategory('fpx')"
                                class="flex-1 py-2 px-3 rounded-lg text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer"
                                :class="paymentCategory === 'fpx' ? 'bg-white text-slate-900 shadow-xs border border-slate-200/60' : 'text-slate-500 hover:text-slate-800'">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                            <span>Online Banking (FPX)</span>
                        </button>

                        <button type="button" 
                                @click="setCategory('ewallet')"
                                class="flex-1 py-2 px-3 rounded-lg text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer"
                                :class="paymentCategory === 'ewallet' ? 'bg-white text-slate-900 shadow-xs border border-slate-200/60' : 'text-slate-500 hover:text-slate-800'">
                            <svg class="w-4 h-4 text-[#FF6B4A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            <span>E-Wallet</span>
                        </button>
                    </div>

                    <!-- Custom Dropdown Menu with Logos -->
                    <div class="relative" @click.outside="dropdownOpen = false">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5" 
                               x-text="paymentCategory === 'fpx' ? @js(__('Pilih Bank Tempatan:')) : @js(__('Pilih Penyedia E-Dompet:'))">
                        </label>

                        <!-- Custom Select Trigger Button -->
                        <button type="button" 
                                @click="dropdownOpen = !dropdownOpen"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white hover:border-slate-300 focus:outline-hidden focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] flex items-center justify-between transition-all cursor-pointer shadow-2xs">
                            
                            <!-- Selected Item (Logo + Name) -->
                            <div class="flex items-center gap-3 min-w-0" x-show="currentSelected">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 border border-slate-200/80 bg-white shadow-2xs overflow-hidden">
                                    <img :src="currentSelected ? currentSelected.logoUrl : ''" 
                                         :alt="currentSelected ? currentSelected.name : ''" 
                                         class="w-full h-full object-contain">
                                </div>
                                <div class="text-left">
                                    <div class="text-xs sm:text-sm font-bold text-slate-900 truncate" x-text="currentSelected ? currentSelected.name : ''"></div>
                                    <div class="text-[10px] text-slate-400 font-medium" x-text="paymentCategory === 'fpx' ? @js(__('Perbankan Internet FPX')) : @js(__('Dompet Digital Rasmi'))"></div>
                                </div>
                            </div>

                            <!-- Chevron Icon -->
                            <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 shrink-0 ml-2" 
                                 :class="{ 'rotate-180': dropdownOpen }" 
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Dropdown Menu List -->
                        <div x-show="dropdownOpen" 
                             x-cloak
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute left-0 right-0 mt-1.5 bg-white rounded-2xl border border-slate-200 shadow-xl py-1.5 z-30 max-h-56 overflow-y-auto">
                            
                            <template x-for="item in currentOptions" :key="item.name">
                                <button type="button" 
                                        @click="selectedChannel = item.name; dropdownOpen = false"
                                        class="w-full px-3.5 py-2.5 flex items-center justify-between text-left transition-colors cursor-pointer"
                                        :class="selectedChannel === item.name ? 'bg-slate-50 font-bold' : 'hover:bg-slate-50/80 font-normal'">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 border border-slate-200/80 bg-white shadow-2xs overflow-hidden">
                                            <img :src="item.logoUrl" 
                                                 :alt="item.name" 
                                                 class="w-full h-full object-contain">
                                        </div>
                                        <span class="text-xs font-semibold text-slate-800 truncate" x-text="item.name"></span>
                                    </div>
                                    <svg x-show="selectedChannel === item.name" class="w-4 h-4 text-[#6B1D2F] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Security & Simulation Note -->
                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center gap-2 text-[11px] text-slate-500">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <span>{{ __('Simulasi gerbang transaksi selamat. Skor kredit dikemas kini secara automatik sejurus pembayaran berjaya.') }}</span>
                </div>

                <!-- Status Berjaya Disahkan -->
                <div x-show="paymentSuccess" 
                     x-transition
                     class="p-3 bg-emerald-600 text-white rounded-2xl flex items-center justify-center gap-2 text-xs font-bold shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ __('Pembayaran Berjaya Disahkan! Skor kredit telah dikembalikan kepada 100%.') }}</span>
                </div>

                <!-- Modal Action Buttons -->
                <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-100">
                    <button type="button" 
                            :disabled="isProcessing"
                            @click="payModalOpen = false" 
                            class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-colors disabled:opacity-50 cursor-pointer">
                        {{ __('Batal') }}
                    </button>

                    <button type="button" 
                            :disabled="isProcessing || paymentSuccess"
                            @click="processPayment()" 
                            class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-md shadow-emerald-600/25 transition-all flex items-center gap-2 disabled:opacity-75 cursor-pointer transform hover:-translate-y-0.5 active:translate-y-0">
                        <svg x-show="!isProcessing && !paymentSuccess" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        <svg x-show="isProcessing" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span x-show="!isProcessing && !paymentSuccess">{{ __('Bayar Sekarang') }} (RM <span x-text="fineAmount + '.00'"></span>)</span>
                        <span x-show="isProcessing">{{ __('Memproses Pembayaran...') }}</span>
                        <span x-show="paymentSuccess">{{ __('Disahkan!') }}</span>
                    </button>
                </div>

            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        function creditFineManager() {
            return {
                penaltyModalOpen: false,
                payModalOpen: false,
                dropdownOpen: false,
                currentScore: {{ $score }},
                circumference: {{ $circumference }},
                statusLabel: @js($creditStatus['label']),
                statusBg: @js($creditStatus['bg']),
                statusHex: @js($creditStatus['hex']),
                paymentCategory: 'fpx', // 'fpx' or 'ewallet'
                selectedChannel: 'Maybank2u',
                isProcessing: false,
                paymentSuccess: false,
                successNotification: '',
                banksList: [
                    { name: 'Maybank2u', logoUrl: '{{ asset('images/banks/maybank.png') }}' },
                    { name: 'CIMB Clicks', logoUrl: '{{ asset('images/banks/cimb.jpeg') }}' },
                    { name: 'Bank Islam', logoUrl: '{{ asset('images/banks/bankislam.png') }}' },
                    { name: 'RHB Now', logoUrl: '{{ asset('images/banks/rhb.jpeg') }}' },
                    { name: 'Public Bank', logoUrl: '{{ asset('images/banks/publicbank.png') }}' },
                    { name: 'Hong Leong Connect', logoUrl: '{{ asset('images/banks/hongleong.jpeg') }}' },
                    { name: 'AmBank', logoUrl: '{{ asset('images/banks/ambank.jpeg') }}' },
                    { name: 'BSN', logoUrl: '{{ asset('images/banks/bsn.png') }}' }
                ],
                walletsList: [
                    { name: 'Touch \'n Go eWallet', logoUrl: '{{ asset('images/wallets/tng.png') }}' },
                    { name: 'ShopeePay', logoUrl: '{{ asset('images/wallets/shopeepay.jpg') }}' },
                    { name: 'GrabPay', logoUrl: '{{ asset('images/wallets/grabpay.jpg') }}' },
                    { name: 'Boost', logoUrl: '{{ asset('images/wallets/boost.png') }}' }
                ],
                penaltiesList: @js($penalties->map(fn($p) => [
                    'id' => $p->id,
                    'reason' => $p->reason,
                    'points_deducted' => $p->points_deducted,
                    'is_restoration' => $p->points_deducted < 0 || str_contains($p->reason, 'Pemulihan'),
                    'date' => $p->created_at->format('d M Y, h:i A')
                ])),

                get lostPoints() {
                    return Math.max(0, 100 - this.currentScore);
                },

                get fineAmount() {
                    return Math.ceil(this.lostPoints / 10) * 10;
                },

                get dashOffset() {
                    return this.circumference - (this.currentScore / 100) * this.circumference;
                },

                get currentOptions() {
                    return this.paymentCategory === 'fpx' ? this.banksList : this.walletsList;
                },

                get currentSelected() {
                    const list = this.currentOptions;
                    return list.find(item => item.name === this.selectedChannel) || list[0];
                },

                setCategory(cat) {
                    this.paymentCategory = cat;
                    this.selectedChannel = cat === 'fpx' ? 'Maybank2u' : "Touch 'n Go eWallet";
                    this.dropdownOpen = false;
                },

                openPayModal() {
                    if (this.currentScore >= 100) return;
                    this.payModalOpen = true;
                    this.dropdownOpen = false;
                    this.paymentSuccess = false;
                },

                async processPayment() {
                    if (this.isProcessing) return;
                    this.isProcessing = true;
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        const res = await fetch('{{ route('loans.pay-fine') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify({
                                payment_method: this.paymentCategory === 'fpx' ? 'Online Banking (FPX)' : 'E-Wallet / Mobile Payment',
                                payment_channel: this.selectedChannel
                            })
                        });

                        const data = await res.json();
                        if (data.success) {
                            this.paymentSuccess = true;
                            this.currentScore = 100;
                            this.statusLabel = @js(__('Cemerlang / Berdisiplin'));
                            this.statusBg = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                            this.statusHex = '#10B981';
                            this.successNotification = data.message || @js(__('Pembayaran Berjaya Disahkan! Skor kredit telah dikembalikan kepada 100%.'));

                            if (data.new_log) {
                                this.penaltiesList.unshift({
                                    id: data.new_log.id,
                                    reason: data.new_log.reason,
                                    points_deducted: data.new_log.points_deducted,
                                    is_restoration: true,
                                    date: data.new_log.date
                                });
                            }

                            setTimeout(() => {
                                this.payModalOpen = false;
                                this.isProcessing = false;
                                this.paymentSuccess = false;
                            }, 1300);
                        } else {
                            alert(data.message || @js(__('Ralat semasa memproses pembayaran.')));
                            this.isProcessing = false;
                        }
                    } catch (err) {
                        console.error(err);
                        alert(@js(__('Ralat sistem atau sambungan rangkaian. Sila cuba lagi.')));
                        this.isProcessing = false;
                    }
                }
            };
        }
        window.creditFineManager = creditFineManager;
    </script>
    @endpush
</x-app-layout>
