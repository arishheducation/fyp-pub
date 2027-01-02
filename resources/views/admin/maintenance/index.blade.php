<x-admin-layout>
    <x-slot name="title">Selenggaraan Alat (JF/MB-10)</x-slot>

    @php
        $checkColumns = $activeInspection->check_columns ?: \App\Models\MaintenanceInspection::DEFAULT_CHECK_COLUMNS;
        $initialItems = is_array($activeInspection->items) ? $activeInspection->items : [];
    @endphp

    <style>
        .vertical-check-header {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            white-space: nowrap;
            line-height: 1.1;
        }
        @media print {
            @page {
                size: A4 landscape;
                margin: 8mm;
            }
            body * {
                visibility: hidden !important;
            }
            #jfm10-print-area,
            #jfm10-print-area * {
                visibility: visible !important;
            }
            #jfm10-print-area {
                position: fixed !important;
                inset: 0 !important;
                width: 100% !important;
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
                background: #ffffff !important;
                overflow: visible !important;
            }
        }
    </style>

    <div x-data="maintenanceManager()" class="w-full max-w-7xl lg:max-w-none mx-auto pb-12">

        <!-- BORANG INTERAKTIF JF/MB-10 (SEMAKAN PERALATAN MAKMAL) -->
        <form action="{{ route('admin.maintenance.update', $activeInspection) }}"
              method="POST"
              @submit="syncItemsJson()"
              class="bg-white rounded-2xl border border-slate-300 shadow-sm overflow-hidden">
            @csrf
            @method('PUT')
            <input type="hidden" name="items_json" x-ref="itemsJsonInput">

            <div class="p-5 sm:p-8 space-y-5">

                <!-- 1. HEADER RASMI BORANG JF/MB-10 -->
                <div class="relative border-b-2 border-slate-900 pb-4">
                    <!-- Kod Dokumen di Sudut Kanan Atas -->
                    <div class="sm:absolute sm:top-0 sm:right-0 mb-3 sm:mb-0 inline-flex items-center border-2 border-slate-900 px-3 py-1 bg-white">
                        <input type="text"
                               name="document_code"
                               x-model="form.document_code"
                               class="w-24 text-center font-mono text-xs sm:text-sm font-black text-slate-900 bg-transparent focus:outline-none">
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-4 sm:pr-32">
                        <div class="flex items-center gap-3 shrink-0">
                            <img src="{{ asset('images/logos/logo-upsi.png') }}"
                                 alt="Logo UPSI"
                                 class="h-12 sm:h-14 w-auto object-contain">
                            @if(is_file(public_path('images/logos/logo-fsm.jpeg')))
                                <img src="{{ asset('images/logos/logo-fsm.jpeg') }}"
                                     alt="Logo FSM UPSI"
                                     class="h-10 sm:h-11 w-auto object-contain mix-blend-multiply">
                            @endif
                        </div>
                        <div class="text-center sm:text-left">
                            <div class="text-xs font-extrabold uppercase tracking-wider text-slate-700">
                                JABATAN FIZIK - FAKULTI SAINS DAN MATEMATIK
                            </div>
                            <h2 class="text-xl sm:text-2xl font-black uppercase tracking-wide text-slate-900 mt-0.5">
                                SEMAKAN PERALATAN MAKMAL
                            </h2>
                        </div>
                    </div>
                </div>

                <!-- 2. BLOK METADATA PERALATAN (GRID 2 KOLUM) -->
                <div class="grid grid-cols-1 md:grid-cols-2 border-2 border-slate-900 text-xs sm:text-sm">
                    <!-- Kiri -->
                    <div class="divide-y divide-slate-900 md:border-r-2 md:border-slate-900">
                        <div class="grid grid-cols-12">
                            <label class="col-span-4 px-3 py-2.5 bg-slate-100 font-bold text-slate-900 border-r border-slate-900 flex items-center">
                                Nama Peralatan
                            </label>
                            <div class="col-span-8 p-1.5">
                                <input type="text"
                                       name="equipment_name"
                                       x-model="form.equipment_name"
                                       required
                                       class="w-full px-2 py-1 font-extrabold uppercase text-slate-900 bg-transparent focus:bg-amber-50/60 rounded focus:outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-12">
                            <label class="col-span-4 px-3 py-2.5 bg-slate-100 font-bold text-slate-900 border-r border-slate-900 flex items-center">
                                Jenama
                            </label>
                            <div class="col-span-8 p-1.5">
                                <input type="text"
                                       name="brand"
                                       x-model="form.brand"
                                       class="w-full px-2 py-1 font-bold uppercase text-slate-900 bg-transparent focus:bg-amber-50/60 rounded focus:outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Kanan -->
                    <div class="divide-y divide-slate-900 border-t border-slate-900 md:border-t-0">
                        <div class="grid grid-cols-12">
                            <label class="col-span-4 px-3 py-2.5 bg-slate-100 font-bold text-slate-900 border-r border-slate-900 flex items-center">
                                Model
                            </label>
                            <div class="col-span-8 p-1.5">
                                <input type="text"
                                       name="model"
                                       x-model="form.model"
                                       class="w-full px-2 py-1 font-bold uppercase text-slate-900 bg-transparent focus:bg-amber-50/60 rounded focus:outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-12">
                            <label class="col-span-4 px-3 py-2.5 bg-slate-100 font-bold text-slate-900 border-r border-slate-900 flex items-center">
                                Lokasi
                            </label>
                            <div class="col-span-8 p-1.5">
                                <input type="text"
                                       name="location"
                                       x-model="form.location"
                                       class="w-full px-2 py-1 font-bold uppercase text-slate-900 bg-transparent focus:bg-amber-50/60 rounded focus:outline-none">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Petunjuk Interaktif -->
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="font-bold text-slate-800">Panduan Semakan (klik petak untuk tukar):</span>
                        <span class="inline-flex items-center gap-1"><strong class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 font-mono">/</strong> Berfungsi / Baik</span>
                        <span class="inline-flex items-center gap-1"><strong class="px-1.5 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200 font-mono">x</strong> Rosak / Perlu Tindakan</span>
                        <span class="inline-flex items-center gap-1"><strong class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 border border-slate-200 font-mono">—</strong> Kosong</span>
                    </div>
                    <button type="button"
                            @click="addRow()"
                            class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition-colors cursor-pointer">
                        + Tambah Baris Unit
                    </button>
                </div>

                <!-- 3. JADUAL SEMAKAN UTAMA -->
                <div class="overflow-x-auto border-2 border-slate-900">
                    <table class="w-full border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-100 text-slate-900 font-extrabold text-center">
                                <th rowspan="2" class="border border-slate-900 px-2 py-2 w-10">BIL</th>
                                <th rowspan="2" class="border border-slate-900 px-3 py-2 min-w-[210px]">
                                    <div>ASET ID / NAMA AKSESORI</div>
                                    <div class="text-[10px] font-semibold text-slate-600">(Sekiranya melibatkan set)</div>
                                </th>
                                <th rowspan="2" class="border border-slate-900 px-2.5 py-2 min-w-[110px]">NO SIRI</th>
                                <th colspan="{{ count($checkColumns) }}" class="border border-slate-900 px-2 py-1.5 uppercase tracking-wider bg-slate-200/80">
                                    SEMAKAN
                                </th>
                                <th rowspan="2" class="border border-slate-900 px-3 py-2 min-w-[200px] lg:min-w-[240px]">CATATAN</th>
                                <th rowspan="2" class="border border-slate-900 px-2 py-2 w-11 whitespace-nowrap"></th>
                            </tr>
                            <tr class="bg-slate-50 text-slate-900 font-extrabold">
                                @foreach($checkColumns as $col)
                                    <th class="border border-slate-900 px-1 py-2 w-10 h-28 align-bottom">
                                        <div class="vertical-check-header mx-auto text-[10px] tracking-tight font-extrabold">
                                            {{ $col }}
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(row, rowIndex) in items" :key="rowIndex">
                                <tr class="hover:bg-slate-50/70">
                                    <td class="border border-slate-900 px-2 py-1.5 text-center font-bold text-slate-800" x-text="rowIndex + 1"></td>
                                    <td class="border border-slate-900 p-1">
                                        <input type="text"
                                               x-model="row.asset_id"
                                               placeholder="023-PO130600067-..."
                                               class="w-full px-2 py-1 font-mono text-xs text-slate-900 bg-transparent focus:bg-amber-50/60 rounded focus:outline-none">
                                    </td>
                                    <td class="border border-slate-900 p-1">
                                        <input type="text"
                                               x-model="row.serial_no"
                                               placeholder="UM1504..."
                                               class="w-full px-2 py-1 font-mono text-xs text-slate-900 text-center bg-transparent focus:bg-amber-50/60 rounded focus:outline-none">
                                    </td>
                                    <template x-for="col in checkColumns" :key="col">
                                        <td class="border border-slate-900 p-0 text-center">
                                            <button type="button"
                                                    @click="toggleCheck(rowIndex, col)"
                                                    :title="col + ': klik untuk tukar status'"
                                                    :class="{
                                                        'text-emerald-700 bg-emerald-50/60 hover:bg-emerald-100/80': row.checks[col] === '/',
                                                        'text-rose-700 bg-rose-50/80 hover:bg-rose-100': row.checks[col] === 'x',
                                                        'text-slate-300 hover:bg-slate-100': !row.checks[col]
                                                    }"
                                                    class="w-full h-9 flex items-center justify-center font-mono text-sm font-black transition-colors cursor-pointer select-none">
                                                <span x-text="row.checks[col] || '—'"></span>
                                            </button>
                                        </td>
                                    </template>
                                    <td class="border border-slate-900 p-1">
                                        <input type="text"
                                               x-model="row.notes"
                                               placeholder="Catatan semakan..."
                                               class="w-full px-2 py-1 text-xs text-slate-800 bg-transparent focus:bg-amber-50/60 rounded focus:outline-none">
                                    </td>
                                    <td class="border border-slate-900 px-1 py-1 text-center">
                                        <button type="button"
                                                @click="removeRow(rowIndex)"
                                                title="Buang baris"
                                                class="text-slate-400 hover:text-rose-600 font-bold text-base leading-none px-1.5 py-0.5 cursor-pointer">
                                            &times;
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- 4. BLOK TANDATANGAN BAWAH (2 KOLUM GELAP/TEGAS: PEMERIKSA & PENGESAHAN) -->
                <div class="grid grid-cols-1 md:grid-cols-2 border-2 border-slate-900 text-xs">
                    <!-- Kiri: PEMERIKSA -->
                    <div class="md:border-r-2 md:border-slate-900">
                        <div class="bg-[#1B2A4A] text-white font-extrabold uppercase tracking-wider text-center py-2 border-b-2 border-slate-900">
                            PEMERIKSA
                        </div>
                        <div class="p-4 space-y-3">
                            <div class="grid grid-cols-12 items-center gap-2">
                                <label class="col-span-3 font-bold text-slate-700">Tarikh :</label>
                                <input type="text"
                                       name="inspected_date"
                                       x-model="form.inspected_date"
                                       class="col-span-9 px-2.5 py-1.5 border border-slate-300 rounded-lg font-bold text-slate-900 focus:outline-none focus:border-[#1B2A4A]">
                            </div>
                            <div class="grid grid-cols-12 items-center gap-2">
                                <label class="col-span-3 font-bold text-slate-700">Nama :</label>
                                <input type="text"
                                       name="inspector_name"
                                       x-model="form.inspector_name"
                                       class="col-span-9 px-2.5 py-1.5 border border-slate-300 rounded-lg font-extrabold uppercase text-slate-900 focus:outline-none focus:border-[#1B2A4A]">
                            </div>
                            <div class="grid grid-cols-12 items-center gap-2">
                                <label class="col-span-3 font-bold text-slate-700">Jawatan :</label>
                                <input type="text"
                                       name="inspector_title"
                                       x-model="form.inspector_title"
                                       class="col-span-9 px-2.5 py-1.5 border border-slate-300 rounded-lg font-semibold uppercase text-slate-700 focus:outline-none focus:border-[#1B2A4A]">
                            </div>
                            <div class="pt-4 mt-2 border-t border-dashed border-slate-300 flex items-end justify-between text-[11px] text-slate-500">
                                <span>Tandatangan &amp; Cop Rasmi</span>
                                <span class="w-40 border-b border-slate-700"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Kanan: PENGESAHAN -->
                    <div class="border-t-2 border-slate-900 md:border-t-0">
                        <div class="bg-[#1B2A4A] text-white font-extrabold uppercase tracking-wider text-center py-2 border-b-2 border-slate-900">
                            PENGESAHAN
                        </div>
                        <div class="p-4 space-y-3">
                            <div class="grid grid-cols-12 items-center gap-2">
                                <label class="col-span-3 font-bold text-slate-700">Tarikh :</label>
                                <input type="text"
                                       name="verified_date"
                                       x-model="form.verified_date"
                                       placeholder="2/4/2025"
                                       class="col-span-9 px-2.5 py-1.5 border border-slate-300 rounded-lg font-bold text-slate-900 focus:outline-none focus:border-[#1B2A4A]">
                            </div>
                            <div class="grid grid-cols-12 items-center gap-2">
                                <label class="col-span-3 font-bold text-slate-700">Nama :</label>
                                <input type="text"
                                       name="verifier_name"
                                       x-model="form.verifier_name"
                                       placeholder="Nama Penyemak / Pengesah"
                                       class="col-span-9 px-2.5 py-1.5 border border-slate-300 rounded-lg font-extrabold uppercase text-slate-900 focus:outline-none focus:border-[#1B2A4A]">
                            </div>
                            <div class="grid grid-cols-12 items-center gap-2">
                                <label class="col-span-3 font-bold text-slate-700">Jawatan :</label>
                                <input type="text"
                                       name="verifier_title"
                                       x-model="form.verifier_title"
                                       placeholder="Jawatan Pengesah"
                                       class="col-span-9 px-2.5 py-1.5 border border-slate-300 rounded-lg font-semibold uppercase text-slate-700 focus:outline-none focus:border-[#1B2A4A]">
                            </div>
                            <div class="pt-4 mt-2 border-t border-dashed border-slate-300 flex items-end justify-between text-[11px] text-slate-500">
                                <span>Tandatangan &amp; Cop Rasmi</span>
                                <span class="w-40 border-b border-slate-700"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BAR SIMPAN PERUBAHAN -->
                <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
                    <div class="text-xs text-slate-500">
                        Jumlah unit dalam borang: <strong class="text-slate-900" x-text="items.length"></strong> unit
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('admin.maintenance.pdf', ['inspection' => $activeInspection, 'download' => 1]) }}"
                           class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-slate-800 text-xs sm:text-sm font-bold transition-colors">
                            Muat Turun PDF
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl bg-[#1B2A4A] hover:bg-[#24365D] text-white text-xs sm:text-sm font-bold shadow-sm transition-colors cursor-pointer">
                            Simpan Borang Semakan
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <!-- MODAL + REKOD SEMAKAN BAHARU -->
        <div x-show="createModalOpen"
             x-cloak
             @keydown.escape.window="createModalOpen = false"
             class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/65 backdrop-blur-xs" @click="createModalOpen = false"></div>
            <div class="relative z-10 w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 bg-[#1B2A4A] text-white flex items-center justify-between">
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-amber-300">Borang Rasmi JF/MB-10</div>
                        <h3 class="text-base font-extrabold">Rekod Semakan Peralatan Baharu</h3>
                    </div>
                    <button type="button" @click="createModalOpen = false" class="text-white/80 hover:text-white text-xl font-bold cursor-pointer">&times;</button>
                </div>

                <form action="{{ route('admin.maintenance.store') }}" method="POST" class="p-6 space-y-4 text-xs sm:text-sm">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-800 mb-1">Nama Peralatan <span class="text-rose-600">*</span></label>
                        <input type="text" name="equipment_name" required placeholder="Contoh: OSILOSKOP DIGITAL / MULTIMETER DIGITAL"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#1B2A4A]">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Jenama</label>
                            <input type="text" name="brand" placeholder="Contoh: GWINSTEK"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#1B2A4A]">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Model</label>
                            <input type="text" name="model" placeholder="Contoh: GDM-451"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#1B2A4A]">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Lokasi Makmal</label>
                            <input type="text" name="location" placeholder="Contoh: ME 3 & ME 4"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#1B2A4A]">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Bilangan Baris Awal</label>
                            <input type="number" name="initial_units" value="5" min="1" max="30"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#1B2A4A]">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Tarikh Pemeriksaan</label>
                            <input type="text" name="inspected_date" value="{{ date('j/n/Y') }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#1B2A4A]">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-800 mb-1">Pemeriksa</label>
                            <input type="text" name="inspector_name" value="NOOR MAZLAN BIN MOHAMED"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#1B2A4A]">
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="button" @click="createModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#6B1D2F] hover:bg-[#521624] text-white font-bold cursor-pointer">
                            Cipta Borang JF/MB-10
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL PRATONTON & CETAK PDF BERFORMAT A4 LANDSKAP (JF/MB-10) -->
        <div x-show="pdfModalOpen"
             x-cloak
             @keydown.escape.window="pdfModalOpen = false"
             class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-5">
            <div class="fixed inset-0 bg-slate-900/75 backdrop-blur-xs" @click="pdfModalOpen = false"></div>

            <div class="relative z-10 w-full max-w-6xl bg-slate-100 rounded-2xl shadow-2xl border border-slate-300 overflow-hidden flex flex-col max-h-[94vh]">
                <!-- Modal Toolbar -->
                <div class="px-5 py-3.5 bg-[#1B2A4A] text-white flex flex-wrap items-center justify-between gap-3 shrink-0">
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-amber-300">
                            Pratonton Cetakan A4 Landskap · <span x-text="form.document_code"></span>
                        </div>
                        <h3 class="text-sm sm:text-base font-extrabold" x-text="'SEMAKAN PERALATAN MAKMAL — ' + form.equipment_name"></h3>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button"
                                @click="window.print()"
                                class="px-3.5 py-1.5 rounded-xl bg-[#FF6B4A] hover:bg-[#FF5733] text-white text-xs font-bold transition-colors cursor-pointer">
                            Cetak / Simpan PDF
                        </button>
                        <a href="{{ route('admin.maintenance.pdf', ['inspection' => $activeInspection, 'download' => 1]) }}"
                           class="px-3.5 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold border border-white/20 transition-colors">
                            Muat Turun Fail PDF
                        </a>
                        <button type="button"
                                @click="pdfModalOpen = false"
                                aria-label="Tutup pratonton"
                                class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/25 text-white flex items-center justify-center text-lg font-bold cursor-pointer">
                            &times;
                        </button>
                    </div>
                </div>

                <!-- A4 Landscape Printable Sheet Replica -->
                <div class="flex-1 overflow-auto p-4 sm:p-6">
                    <div id="jfm10-print-area" class="bg-white text-black mx-auto max-w-[1050px] p-6 sm:p-8 border border-slate-300 shadow-lg space-y-4 font-sans">
                        <!-- Top Header with JF/MB-10 Code Box -->
                        <div class="relative flex items-center justify-between gap-4 border-b-2 border-black pb-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('images/logos/logo-upsi.png') }}" alt="Logo UPSI" class="h-12 w-auto object-contain">
                                @if(is_file(public_path('images/logos/logo-fsm.jpeg')))
                                    <img src="{{ asset('images/logos/logo-fsm.jpeg') }}" alt="Logo FSM" class="h-9 w-auto object-contain mix-blend-multiply">
                                @endif
                                <div>
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-black">
                                        JABATAN FIZIK - FAKULTI SAINS DAN MATEMATIK
                                    </div>
                                    <div class="text-lg font-black uppercase tracking-wide text-black">
                                        SEMAKAN PERALATAN MAKMAL
                                    </div>
                                </div>
                            </div>
                            <div class="border-2 border-black px-3 py-1 font-mono text-xs font-black tracking-wider shrink-0" x-text="form.document_code"></div>
                        </div>

                        <!-- 2-Column Metadata Box -->
                        <table class="w-full border-collapse border-2 border-black text-xs">
                            <tbody>
                                <tr>
                                    <td class="border border-black bg-slate-100 px-2.5 py-1.5 font-bold w-36">Nama Peralatan</td>
                                    <td class="border border-black px-2.5 py-1.5 font-extrabold uppercase" x-text="form.equipment_name"></td>
                                    <td class="border border-black bg-slate-100 px-2.5 py-1.5 font-bold w-24">Model</td>
                                    <td class="border border-black px-2.5 py-1.5 font-extrabold uppercase" x-text="form.model"></td>
                                </tr>
                                <tr>
                                    <td class="border border-black bg-slate-100 px-2.5 py-1.5 font-bold">Jenama</td>
                                    <td class="border border-black px-2.5 py-1.5 font-bold uppercase" x-text="form.brand"></td>
                                    <td class="border border-black bg-slate-100 px-2.5 py-1.5 font-bold">Lokasi</td>
                                    <td class="border border-black px-2.5 py-1.5 font-bold uppercase" x-text="form.location"></td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Main Check Grid -->
                        <table class="w-full border-collapse border-2 border-black text-[11px]">
                            <thead>
                                <tr class="bg-slate-100 font-extrabold text-center">
                                    <th rowspan="2" class="border border-black px-1.5 py-1 w-9">BIL</th>
                                    <th rowspan="2" class="border border-black px-2 py-1">
                                        ASET ID / NAMA AKSESORI<br>
                                        <span class="text-[9px] font-normal">(Sekiranya melibatkan set)</span>
                                    </th>
                                    <th rowspan="2" class="border border-black px-2 py-1 w-28">NO SIRI</th>
                                    <th colspan="{{ count($checkColumns) }}" class="border border-black px-2 py-1 uppercase">SEMAKAN</th>
                                    <th rowspan="2" class="border border-black px-2 py-1 w-48">CATATAN</th>
                                </tr>
                                <tr class="bg-slate-50 font-extrabold text-center">
                                    @foreach($checkColumns as $col)
                                        <th class="border border-black px-1 py-1.5 w-9 h-24 align-bottom">
                                            <div class="vertical-check-header mx-auto text-[9px] font-extrabold">{{ $col }}</div>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(row, idx) in items" :key="idx">
                                    <tr>
                                        <td class="border border-black px-1.5 py-1 text-center font-bold" x-text="idx + 1"></td>
                                        <td class="border border-black px-2 py-1 font-mono" x-text="row.asset_id"></td>
                                        <td class="border border-black px-2 py-1 font-mono text-center" x-text="row.serial_no"></td>
                                        <template x-for="col in checkColumns" :key="col">
                                            <td class="border border-black px-1 py-1 text-center font-mono font-black text-xs"
                                                :class="row.checks[col] === 'x' ? 'text-rose-700' : 'text-black'"
                                                x-text="row.checks[col] || ''"></td>
                                        </template>
                                        <td class="border border-black px-2 py-1" x-text="row.notes"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>

                        <!-- 2-Column Signature Block (PEMERIKSA & PENGESAHAN) -->
                        <table class="w-full border-collapse border-2 border-black text-xs">
                            <thead>
                                <tr class="bg-slate-900 text-white font-extrabold uppercase text-center">
                                    <th class="border border-black py-1.5 w-1/2">PEMERIKSA</th>
                                    <th class="border border-black py-1.5 w-1/2">PENGESAHAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="border border-black p-3 align-top space-y-1.5">
                                        <div><span class="font-bold">Tarikh :</span> <span class="font-bold" x-text="form.inspected_date || '-'"></span></div>
                                        <div class="pt-1 font-black uppercase text-black" x-text="form.inspector_name"></div>
                                        <div class="text-[11px] uppercase text-slate-700" x-text="form.inspector_title"></div>
                                        <div class="pt-7 flex items-end justify-between text-[10px] text-slate-600">
                                            <span>Tandatangan &amp; Cop</span>
                                            <span class="w-44 border-b border-black"></span>
                                        </div>
                                    </td>
                                    <td class="border border-black p-3 align-top space-y-1.5">
                                        <div><span class="font-bold">Tarikh :</span> <span class="font-bold" x-text="form.verified_date || '-'"></span></div>
                                        <div class="pt-1 font-black uppercase text-black" x-text="form.verifier_name || '............................................'"></div>
                                        <div class="text-[11px] uppercase text-slate-700" x-text="form.verifier_title || 'PENYELARAS MAKMAL FIZIK FSM'"></div>
                                        <div class="pt-7 flex items-end justify-between text-[10px] text-slate-600">
                                            <span>Tandatangan &amp; Cop</span>
                                            <span class="w-44 border-b border-black"></span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        function maintenanceManager() {
            const columns = @json($checkColumns);
            const rawItems = @json($initialItems);

            const normalizedItems = (Array.isArray(rawItems) ? rawItems : []).map((row) => {
                const checks = {};
                columns.forEach((col) => {
                    checks[col] = (row.checks && row.checks[col]) ? row.checks[col] : '';
                });
                return {
                    asset_id: row.asset_id || '',
                    serial_no: row.serial_no || '',
                    checks,
                    notes: row.notes || ''
                };
            });

            return {
                checkColumns: columns,
                items: normalizedItems,
                createModalOpen: false,
                pdfModalOpen: false,
                form: {
                    document_code: @js($activeInspection->document_code ?: 'JF/MB-10'),
                    equipment_name: @js($activeInspection->equipment_name),
                    brand: @js($activeInspection->brand ?? ''),
                    model: @js($activeInspection->model ?? ''),
                    location: @js($activeInspection->location ?? ''),
                    inspected_date: @js($activeInspection->inspected_date ?? ''),
                    inspector_name: @js($activeInspection->inspector_name ?? 'NOOR MAZLAN BIN MOHAMED'),
                    inspector_title: @js($activeInspection->inspector_title ?? 'PENOLONG PEGAWAI SAINS'),
                    verified_date: @js($activeInspection->verified_date ?? ''),
                    verifier_name: @js($activeInspection->verifier_name ?? ''),
                    verifier_title: @js($activeInspection->verifier_title ?? ''),
                },

                toggleCheck(rowIndex, col) {
                    const cur = this.items[rowIndex].checks[col] || '';
                    const next = cur === '/' ? 'x' : (cur === 'x' ? '' : '/');
                    this.items[rowIndex].checks[col] = next;
                },

                addRow() {
                    const checks = {};
                    this.checkColumns.forEach((col) => {
                        checks[col] = '/';
                    });
                    this.items.push({
                        asset_id: '',
                        serial_no: '',
                        checks,
                        notes: ''
                    });
                },

                removeRow(rowIndex) {
                    if (this.items.length <= 1) return;
                    this.items.splice(rowIndex, 1);
                },

                syncItemsJson() {
                    if (this.$refs.itemsJsonInput) {
                        this.$refs.itemsJsonInput.value = JSON.stringify(this.items);
                    }
                },

                openAndPrint() {
                    this.pdfModalOpen = true;
                    this.$nextTick(() => {
                        setTimeout(() => window.print(), 220);
                    });
                }
            };
        }
        window.maintenanceManager = maintenanceManager;
    </script>
    @endpush
</x-admin-layout>
