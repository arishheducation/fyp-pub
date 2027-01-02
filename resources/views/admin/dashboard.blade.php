<x-admin-layout>
    <div x-data="adminDashboard()" class="flex flex-col space-y-6 w-full max-w-7xl lg:max-w-none mx-auto pb-10">

        <!-- BANNER SAPAAN (LATAR BELAKANG BANGUNAN UPSI & TARIKH DI SEBELAH KANAN) -->
        <div class="relative overflow-hidden rounded-2xl text-white px-6 py-6 sm:px-8 sm:py-7 shadow-sm border border-slate-900/15 shrink-0 bg-[#1B2A4A]">
            <img src="{{ asset('images/banners/admin-upsi-hero.jpg') }}"
                 alt="Bangunan Universiti Pendidikan Sultan Idris (UPSI)"
                 class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/75 via-slate-900/55 to-slate-950/45 pointer-events-none"></div>

            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-5">
                <div class="space-y-2 max-w-3xl lg:max-w-4xl">
                    <h1 class="leading-tight">
                        <span class="block font-greeting-script text-5xl lg:text-[56px] font-bold text-white tracking-[0.06em] leading-tight drop-shadow-xs">Selamat datang,</span>
                        <span class="block font-serif text-3xl lg:text-[42px] font-bold text-white tracking-[0.05em] leading-tight mt-1 drop-shadow-xs">{{ auth()->user()->name }}</span>
                    </h1>
                    <p class="text-sm sm:text-base text-slate-100 leading-relaxed pt-1 drop-shadow-xs">
                        @if($pendingCount > 0)
                            <strong class="text-white">{{ $pendingCount }} permohonan pinjaman</strong>
                        @else
                            Tiada permohonan pinjaman baharu
                        @endif
                        @if(($pendingAppointmentsCount ?? 0) > 0)
                            <span class="text-slate-300">·</span> <strong class="text-amber-200">{{ $pendingAppointmentsCount }} borang temu janji</strong> menunggu semakan anda.
                        @else
                            yang memerlukan semakan segera.
                        @endif
                    </p>
                </div>

                <!-- Kanan: Tarikh & Butang Tindakan -->
                <div class="shrink-0 flex flex-col md:items-end gap-3">
                    <div class="text-xs sm:text-sm font-bold uppercase tracking-widest text-slate-200 drop-shadow-xs">
                        {{ date('d M Y') }}
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        @if($pendingReturnCount > 0)
                            <a href="{{ route('admin.loans.index', ['tab' => 'returns']) }}"
                               class="px-4 py-2.5 bg-white/15 hover:bg-white/25 backdrop-blur-xs text-white text-xs sm:text-sm font-bold rounded-xl border border-white/25 transition-colors">
                                Sahkan Pulang ({{ $pendingReturnCount }})
                            </a>
                        @endif
                        <a href="{{ route('admin.loans.index') }}"
                           class="px-5 py-2.5 bg-[#FF6B4A] hover:bg-[#FF5733] text-white text-xs sm:text-sm font-bold rounded-xl shadow-md transition-colors">
                            Semak Permohonan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 KAD STATISTIK MINIMALIS (NOMBOR BESAR & LABEL SAHAJA — TIADA IKON KOTAK / PIL WARNA) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 shrink-0">
            <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs">
                <div class="text-4xl font-black text-slate-900 leading-none tracking-tight">{{ $pendingCount }}</div>
                <div class="text-sm font-semibold text-slate-500 mt-2">Menunggu kelulusan</div>
            </div>

            <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs">
                <div class="text-4xl font-black text-slate-900 leading-none tracking-tight">{{ $availableEquipments }}</div>
                <div class="text-sm font-semibold text-slate-500 mt-2">Alat tersedia</div>
            </div>

            <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs">
                <div class="text-4xl font-black text-slate-900 leading-none tracking-tight">{{ $overdueCount }}</div>
                <div class="text-sm font-semibold text-slate-500 mt-2">Pinjaman overdue</div>
            </div>

            <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs">
                <div class="text-4xl font-black text-slate-900 leading-none tracking-tight">{{ $activeStudentsCount }}</div>
                <div class="text-sm font-semibold text-slate-500 mt-2">Pelajar aktif</div>
            </div>
        </div>

        <!-- SEKSYEN KELULUSAN BORANG / TEMU JANJI MAKMAL (PADAT & MUDAH DIIMBAS) -->
        <section id="permohonan-borang" aria-label="Permohonan Borang Temu Janji Makmal"
                 class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden shrink-0">
            <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                    Permohonan Borang / Temu Janji Makmal
                </h3>

                <!-- Tapisan Status Minimalis -->
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button"
                            @click="appointmentFilter = 'all'"
                            :class="appointmentFilter === 'all' ? 'bg-[#1B2A4A] text-white border-[#1B2A4A]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                            class="px-3 py-1.5 rounded-lg border text-xs font-bold transition-colors cursor-pointer">
                        Semua ({{ $labAppointments->count() }})
                    </button>
                    <button type="button"
                            @click="appointmentFilter = 'Menunggu Kelulusan'"
                            :class="appointmentFilter === 'Menunggu Kelulusan' ? 'bg-[#1B2A4A] text-white border-[#1B2A4A]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                            class="px-3 py-1.5 rounded-lg border text-xs font-bold transition-colors cursor-pointer">
                        Menunggu ({{ $pendingAppointmentsCount }})
                    </button>
                    <button type="button"
                            @click="appointmentFilter = 'Diluluskan'"
                            :class="appointmentFilter === 'Diluluskan' ? 'bg-[#1B2A4A] text-white border-[#1B2A4A]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                            class="px-3 py-1.5 rounded-lg border text-xs font-bold transition-colors cursor-pointer">
                        Diluluskan ({{ $approvedAppointmentsCount }})
                    </button>
                    <button type="button"
                            @click="appointmentFilter = 'Ditolak'"
                            :class="appointmentFilter === 'Ditolak' ? 'bg-[#1B2A4A] text-white border-[#1B2A4A]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                            class="px-3 py-1.5 rounded-lg border text-xs font-bold transition-colors cursor-pointer">
                        Ditolak ({{ $rejectedAppointmentsCount }})
                    </button>
                </div>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($labAppointments as $apt)
                    @php
                        $refNo = 'TJ-' . str_pad($apt->id, 4, '0', STR_PAD_LEFT);
                        $pdfPayload = [
                            'id' => $apt->id,
                            'ref_no' => $refNo,
                            'student_name' => $apt->user->name ?? 'Pelajar',
                            'student_matric' => $apt->user->username ?? '-',
                            'lab_name' => $apt->lab_name,
                            'status' => $apt->status,
                            'pdf_url' => route('admin.appointments.pdf', $apt),
                            'download_url' => route('admin.appointments.pdf', ['appointment' => $apt, 'download' => 1]),
                            'approve_url' => route('admin.appointments.approve', $apt),
                            'reject_url' => route('admin.appointments.reject', $apt),
                        ];
                    @endphp
                    <div x-show="appointmentFilter === 'all' || appointmentFilter === @js($apt->status)"
                         class="px-5 py-4 sm:px-6 hover:bg-slate-50/70 transition-colors flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <!-- Baris Ringkas: Nama Pelajar, Jenis Permohonan, Tarikh/Slot & Status -->
                        <div class="min-w-0 flex-1 space-y-1">
                            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1">
                                <span class="text-sm sm:text-base font-extrabold text-slate-900">
                                    {{ $apt->user->name ?? 'Pelajar' }}
                                </span>
                                <span class="text-xs font-mono text-slate-500">
                                    {{ $apt->user->username ?? '-' }}
                                </span>
                                <span class="text-slate-300">·</span>
                                <span class="text-xs font-bold {{ match($apt->status) {
                                    'Diluluskan' => 'text-emerald-700',
                                    'Ditolak' => 'text-rose-700',
                                    default => 'text-amber-700',
                                } }}">
                                    {{ $apt->status }}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs sm:text-sm text-slate-600">
                                <span class="font-semibold text-slate-800">{{ $apt->lab_name }}</span>
                                @if($apt->equipment)
                                    <span class="text-slate-300">·</span>
                                    <span class="text-[#6B1D2F] font-semibold">
                                        {{ $apt->equipment->name_en }} ({{ $apt->equipment_quantity ?? 1 }} unit)
                                    </span>
                                @endif
                                <span class="text-slate-300">·</span>
                                <span>{{ $apt->appointment_date->format('d M Y') }}, {{ $apt->time_slot }}</span>
                            </div>
                        </div>

                        <!-- Butang Tindakan Ringkas: Lihat Borang (PDF), Lulus & Tolak -->
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <button type="button"
                                    @click="openPdfModal({{ Js::from($pdfPayload) }})"
                                    class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-100 text-[#1B2A4A] border border-slate-300 text-xs font-bold transition-colors cursor-pointer">
                                Lihat Borang (PDF)
                            </button>

                            @if($apt->status !== 'Diluluskan')
                                <form action="{{ route('admin.appointments.approve', $apt) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-colors cursor-pointer">
                                        Lulus
                                    </button>
                                </form>
                            @endif

                            @if($apt->status !== 'Ditolak')
                                <form action="{{ route('admin.appointments.reject', $apt) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition-colors cursor-pointer">
                                        Tolak
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center text-sm text-slate-500">
                        Tiada permohonan borang temu janji makmal diterima buat masa ini.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- MODAL PRATONTON PDF BORANG TEMU JANJI PELAJAR -->
        <div x-show="pdfModalOpen"
             x-cloak
             @keydown.escape.window="closePdfModal()"
             class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6">
            <div class="fixed inset-0 bg-slate-900/70 backdrop-blur-xs" @click="closePdfModal()"></div>

            <div x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="relative z-10 w-full max-w-4xl bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[92vh]">
                <!-- Butang Tutup Bersih di Sudut Kanan Atas -->
                <button type="button"
                        @click="closePdfModal()"
                        aria-label="Tutup"
                        class="absolute top-3 right-3 z-20 w-8 h-8 rounded-full bg-white/95 hover:bg-slate-100 text-slate-700 border border-slate-200 shadow-sm flex items-center justify-center text-lg font-bold transition-colors cursor-pointer">
                    &times;
                </button>

                <!-- Embedded Live PDF Document Viewer -->
                <div class="flex-1 bg-slate-100 min-h-[70vh]">
                    <iframe x-ref="pdfFrame"
                            :src="activePdf ? activePdf.pdf_url : 'about:blank'"
                            class="w-full h-[74vh] border-0 bg-slate-100"></iframe>
                </div>

                <!-- Modal Footer Actions -->
                <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2 shrink-0">
                    <div class="text-xs text-slate-600">
                        Status semasa: <strong class="text-slate-900" x-text="activePdf ? activePdf.status : '-'"></strong>
                    </div>
                    <div class="flex items-center gap-2">
                        <template x-if="activePdf && activePdf.status !== 'Diluluskan'">
                            <form :action="activePdf.approve_url" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold cursor-pointer">
                                    Luluskan Permohonan
                                </button>
                            </form>
                        </template>
                        <template x-if="activePdf && activePdf.status !== 'Ditolak'">
                            <form :action="activePdf.reject_url" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold cursor-pointer">
                                    Tolak Permohonan
                                </button>
                            </form>
                        </template>
                        <button type="button"
                                @click="closePdfModal()"
                                class="px-4 py-2 rounded-xl bg-white hover:bg-slate-100 border border-slate-300 text-slate-700 text-xs font-bold cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        function adminDashboard() {
            return {
                appointmentFilter: 'all',
                pdfModalOpen: false,
                activePdf: null,

                openPdfModal(payload) {
                    this.activePdf = payload;
                    this.pdfModalOpen = true;
                },

                closePdfModal() {
                    this.pdfModalOpen = false;
                    setTimeout(() => {
                        if (!this.pdfModalOpen) {
                            this.activePdf = null;
                        }
                    }, 200);
                },

                printActivePdf() {
                    if (this.$refs.pdfFrame && this.$refs.pdfFrame.contentWindow) {
                        this.$refs.pdfFrame.contentWindow.focus();
                        this.$refs.pdfFrame.contentWindow.print();
                    }
                }
            };
        }
        window.adminDashboard = adminDashboard;
    </script>
    @endpush
</x-admin-layout>
