<x-app-layout>
    <x-slot name="title">{{ __('Isi Borang — Temu Janji Makmal') }}</x-slot>

    @php
        $equipmentStockMap = $availableEquipments->mapWithKeys(fn ($eq) => [
            (string) $eq->id => [
                'name' => $eq->name_en,
                'code' => $eq->code,
                'available' => $eq->available_quantity,
                'total' => $eq->quantity_total,
            ],
        ]);
    @endphp

    <div class="w-full max-w-7xl lg:max-w-none lg:px-6 xl:px-8 mx-auto space-y-5 pb-10">

        <!-- SUSUN ATUR 2 KOLUM: BORANG UTAMA (KIRI) & KAD WAKTU OPERASI (KANAN) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start lg:items-stretch">

            <!-- KIRI (8 Kolum pada Desktop): Borang Permohonan Temu Janji -->
            <div class="lg:col-span-8 lg:h-full bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden flex flex-col">
                <div class="p-7 sm:p-9 space-y-7 flex-1 flex flex-col">
                    <!-- 1. MAKLUMAT PELAJAR AUTOMATIK (READ-ONLY) -->
                    <div class="rounded-2xl bg-slate-50/90 border border-slate-200/80 p-5 sm:p-6 lg:p-5">
                        <div class="flex items-center gap-4 lg:flex-row lg:items-center lg:gap-6">
                            <div class="w-14 h-14 lg:w-28 lg:h-28 aspect-square shrink-0 overflow-hidden rounded-xl lg:rounded-2xl border border-slate-200 shadow-2xs">
                                @if($user->avatar_url)
                                    <img src="{{ $user->avatar_url }}"
                                         alt="{{ $user->name }}"
                                         onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.svg') }}';"
                                         class="w-full h-full object-cover object-top">
                                @else
                                    <div class="w-full h-full bg-[#1B2A4A] text-white flex items-center justify-center font-bold text-base lg:text-2xl">
                                        {{ $user->initials }}
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5 lg:gap-x-8 lg:gap-y-3.5 lg:items-center text-sm sm:text-[15px]">
                                <div class="min-w-0">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 block">{{ __('Nama Penuh') }}</span>
                                    <span class="font-bold text-slate-900 truncate block mt-0.5" title="{{ $user->name }}">{{ $user->name }}</span>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 block">{{ __('Nombor Matrik / ID') }}</span>
                                    <span class="font-bold text-[#6B1D2F] lg:text-slate-800 truncate block mt-0.5">{{ $user->username }}</span>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 block">{{ __('Emel Rasmi') }}</span>
                                    <span class="font-medium text-slate-700 truncate block mt-0.5" title="{{ $user->email }}">{{ $user->email }}</span>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 block">{{ __('Fakulti / Jabatan') }}</span>
                                    <span class="font-medium text-slate-700 truncate block mt-0.5" title="{{ \App\Support\PubTranslator::term($user->department ?? 'Fakulti Sains dan Matematik (FSM)') }}">{{ \App\Support\PubTranslator::term($user->department ?? 'Fakulti Sains dan Matematik (FSM)') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ralat Pengesahan Borang -->
                    @if($errors->any())
                        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-700 space-y-1">
                            <div class="font-bold">{{ __('Sila semak semula maklumat borang anda:') }}</div>
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- BORANG TEMU JANJI (PENERIMA TETAP: ENCIK NOOR MAZLAN) -->
                    <form action="{{ route('appointments.store') }}"
                          method="POST"
                          class="space-y-7"
                          x-data="{
                              labName: @js(old('lab_name', '')),
                              equipmentId: @js((string) old('equipment_id', '')),
                              equipmentQty: @js((int) old('equipment_quantity', 1)),
                              purpose: @js(old('purpose', '')),
                              stocks: @js($equipmentStockMap),
                              get isEquipmentLoan() {
                                  return this.labName === 'Peminjaman Alatan Makmal';
                              },
                              get selectedStockMax() {
                                  const item = this.stocks[this.equipmentId];
                                  return item ? Math.max(1, item.available) : 50;
                              },
                              onEquipmentChange() {
                                  if (this.equipmentQty > this.selectedStockMax) {
                                      this.equipmentQty = this.selectedStockMax;
                                  }
                                  if (this.equipmentQty < 1) {
                                      this.equipmentQty = 1;
                                  }
                              },
                              addPurposePreset(text) {
                                  this.purpose = text;
                              }
                          }">
                        @csrf

                        <!-- 2. Pilihan Makmal Fizik (2 Pilihan Sahaja) -->
                        <div>
                            <label for="lab_name" class="block text-sm sm:text-[15px] font-bold text-slate-800 mb-2">
                                {{ __('Pilihan Makmal Fizik') }} <span class="text-rose-600">*</span>
                            </label>
                            <div class="relative">
                                <select id="lab_name"
                                        name="lab_name"
                                        x-model="labName"
                                        required
                                        class="w-full px-4 py-3.5 pr-11 bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-sm sm:text-base font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] appearance-none cursor-pointer transition-all">
                                    <option value="" disabled>{{ __('-- Pilih Jenis Permohonan Makmal --') }}</option>
                                    @foreach($labs as $lab)
                                        <option value="{{ $lab }}">{{ \App\Support\PubTranslator::term($lab) }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3.5 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- 2B. Dropdown Bersyarat Alatan Makmal (Dipaparkan Apabila 'Peminjaman Alatan Makmal' Dipilih) -->
                        <div x-show="isEquipmentLoan"
                             x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-1"
                             class="rounded-2xl bg-rose-50/50 border border-[#6B1D2F]/20 p-5 space-y-4">
                            <div class="flex items-center justify-between gap-2">
                                <div class="text-sm font-extrabold text-[#6B1D2F] flex items-center gap-1.5">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                    </svg>
                                    <span>{{ __('Butiran Peminjaman Alatan Makmal') }}</span>
                                </div>
                                <span class="text-xs font-bold text-slate-500">
                                    {{ $availableEquipments->count() }} {{ __('alatan tersedia') }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                                <!-- Senarai Alatan Makmal Tersedia -->
                                <div class="sm:col-span-8">
                                    <label for="equipment_id" class="block text-sm font-bold text-slate-800 mb-2">
                                        {{ __('Pilih Alatan Makmal') }} <span class="text-rose-600">*</span>
                                    </label>
                                    <div class="relative">
                                        <select id="equipment_id"
                                                name="equipment_id"
                                                x-model="equipmentId"
                                                @change="onEquipmentChange()"
                                                :required="isEquipmentLoan"
                                                :disabled="!isEquipmentLoan"
                                                class="w-full px-4 py-3.5 pr-11 bg-white border border-slate-200 rounded-xl text-sm sm:text-base font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] appearance-none cursor-pointer transition-all">
                                            <option value="" disabled>{{ __('-- Pilih Alatan Makmal Tersedia --') }}</option>
                                            @foreach($availableEquipments as $eq)
                                                <option value="{{ $eq->id }}">
                                                    {{ $eq->name_en }} ({{ $eq->code }}) — {{ __('Tersedia:') }} {{ $eq->quantity_ratio }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3.5 pointer-events-none text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pilihan Kuantiti -->
                                <div class="sm:col-span-4">
                                    <label for="equipment_quantity" class="block text-sm font-bold text-slate-800 mb-2">
                                        {{ __('Kuantiti (Unit)') }} <span class="text-rose-600">*</span>
                                    </label>
                                    <input type="number"
                                           id="equipment_quantity"
                                           name="equipment_quantity"
                                           x-model.number="equipmentQty"
                                           min="1"
                                           :max="selectedStockMax"
                                           :required="isEquipmentLoan"
                                           :disabled="!isEquipmentLoan"
                                           class="w-full px-4 py-3.5 bg-white border border-slate-200 rounded-xl text-sm sm:text-base font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] transition-all">
                                    <p class="text-xs text-slate-500 mt-1.5" x-show="equipmentId && stocks[equipmentId]">
                                        {{ __('Maksimum stok tersedia:') }} <strong class="text-slate-700" x-text="selectedStockMax"></strong> {{ __('unit') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Tarikh & Slot Masa Penggunaan -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label for="appointment_date" class="block text-sm sm:text-[15px] font-bold text-slate-800 mb-2">
                                    {{ __('Tarikh Penggunaan') }} <span class="text-rose-600">*</span>
                                </label>
                                <input type="date"
                                       id="appointment_date"
                                       name="appointment_date"
                                       value="{{ old('appointment_date', date('Y-m-d')) }}"
                                       min="{{ date('Y-m-d') }}"
                                       required
                                       class="w-full px-4 py-3.5 bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-sm sm:text-base font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] transition-all">
                            </div>

                            <div>
                                <label for="start_time" class="block text-sm sm:text-[15px] font-bold text-slate-800 mb-2">
                                    {{ __('Masa Mula') }} <span class="text-rose-600">*</span>
                                </label>
                                <div class="relative">
                                    <select id="start_time"
                                            name="start_time"
                                            required
                                            class="w-full px-4 py-3.5 pr-10 bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-sm sm:text-base font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] appearance-none cursor-pointer transition-all">
                                        @foreach($timeSlots as $slot)
                                            @if($slot !== '17:00')
                                                <option value="{{ $slot }}" {{ old('start_time', '09:00') === $slot ? 'selected' : '' }}>
                                                    {{ $slot }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3.5 pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="end_time" class="block text-sm sm:text-[15px] font-bold text-slate-800 mb-2">
                                    {{ __('Masa Tamat') }} <span class="text-rose-600">*</span>
                                </label>
                                <div class="relative">
                                    <select id="end_time"
                                            name="end_time"
                                            required
                                            class="w-full px-4 py-3.5 pr-10 bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-sm sm:text-base font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] appearance-none cursor-pointer transition-all">
                                        @foreach($timeSlots as $slot)
                                            @if($slot !== '08:00')
                                                <option value="{{ $slot }}" {{ old('end_time', '11:00') === $slot ? 'selected' : '' }}>
                                                    {{ $slot }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3.5 pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Tujuan Penggunaan Makmal (Textarea) -->
                        <div>
                            <label for="purpose" class="block text-sm sm:text-[15px] font-bold text-slate-800 mb-2">
                                {{ __('Tujuan Penggunaan Makmal') }} <span class="text-rose-600">*</span>
                            </label>
                            <textarea id="purpose"
                                      name="purpose"
                                      x-model="purpose"
                                      rows="5"
                                      required
                                      placeholder="{{ __('Terangkan aktiviti yang ingin dilakukan di makmal (contoh: menjalankan eksperimen amali, projek tahun akhir, ujian & kalibrasi alatan, atau latihan amali)...') }}"
                                      class="w-full min-h-[152px] px-4 py-3.5 bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-sm sm:text-base text-slate-800 placeholder:text-slate-400 leading-relaxed focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] transition-all"></textarea>

                            <!-- Cadangan Pantas Tujuan -->
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 mr-1">{{ __('Cadangan pantas:') }}</span>
                                <button type="button"
                                        @click="addPurposePreset(@js(__('Menjalankan eksperimen amali kursus fizik bersama kumpulan.')))"
                                        class="px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-[13px] font-medium transition-colors cursor-pointer">
                                    {{ __('Eksperimen Amali') }}
                                </button>
                                <button type="button"
                                        @click="addPurposePreset(@js(__('Menjalankan pengumpulan data dan ujian peralatan bagi Projek Tahun Akhir (FYP).')))"
                                        class="px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-[13px] font-medium transition-colors cursor-pointer">
                                    {{ __('Projek Tahun Akhir (FYP)') }}
                                </button>
                                <button type="button"
                                        @click="addPurposePreset(@js(__('Ujian ketepatan, kalibrasi, dan semakan fungsi radas sebelum sesi amali.')))"
                                        class="px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-[13px] font-medium transition-colors cursor-pointer">
                                    {{ __('Ujian & Kalibrasi Alatan') }}
                                </button>
                            </div>
                        </div>

                        <!-- Butang Hantar & Nota Penerima Tetap Encik Noor Mazlan -->
                        <div class="pt-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-slate-100">
                            <p class="text-sm text-slate-500">
                                {{ __('Permohonan akan dihantar terus kepada') }} <strong class="text-slate-900">{{ $coordinator['name'] }}</strong>.
                            </p>
                            <button type="submit"
                                    class="px-7 py-3.5 rounded-xl bg-[#1B2A4A] hover:bg-[#24365D] text-white text-sm sm:text-base font-bold shadow-md hover:shadow-lg transition-all inline-flex items-center justify-center cursor-pointer shrink-0">
                                <span>{{ __('Hantar Temu Janji') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- KANAN (4 Kolum pada Desktop): KAD PROFIL ENCIK NOOR MAZLAN & WAKTU OPERASI MAKMAL FIZIK FSM (PUTIH BERSIH & RASMI) -->
            <div class="lg:col-span-4 lg:h-full">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-7 lg:h-full flex flex-col justify-between space-y-6">
                    <div class="space-y-6">
                        <!-- 1. Profil Encik Noor Mazlan di Bahagian Paling Atas (Gambar Dibesarkan & Berwibawa) -->
                        <div class="flex items-center gap-4 sm:gap-5 pb-6 border-b border-slate-100">
                            @if($coordinator['avatar'])
                                <img src="{{ asset($coordinator['avatar']) }}"
                                     alt="{{ $coordinator['name'] }}"
                                     class="w-24 h-[118px] sm:w-28 sm:h-[138px] rounded-2xl object-cover object-top border border-slate-200 shadow-xs shrink-0">
                            @else
                                <div class="w-24 h-[118px] sm:w-28 sm:h-[138px] rounded-2xl bg-[#1B2A4A] text-white flex items-center justify-center font-extrabold text-xl shrink-0">
                                    {{ $coordinator['initials'] }}
                                </div>
                            @endif
                            <div class="min-w-0 space-y-1">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-[#6B1D2F]">
                                    {{ __('Penerima Permohonan Tetap') }}
                                </div>
                                <div class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-tight">
                                    {{ $coordinator['name'] }}
                                </div>
                                <div class="text-xs sm:text-sm font-semibold text-slate-700 leading-snug">
                                    {{ $coordinator['full_name'] }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    {{ \App\Support\PubTranslator::term($coordinator['role']) }}
                                </div>
                            </div>
                        </div>

                        <!-- 2. Maklumat Waktu Operasi Makmal Fizik FSM (Ringkas & Minimalis) -->
                        <div class="space-y-4">
                            <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">
                                {{ __('Waktu Operasi Makmal Fizik FSM') }}
                            </h2>

                            <dl class="divide-y divide-slate-100 text-sm">
                                <div class="py-3 first:pt-0 space-y-0.5">
                                    <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        {{ __('Hari & Masa Operasi') }}
                                    </dt>
                                    <dd class="font-bold text-slate-900">
                                        {{ __('Isnin – Jumaat') }}
                                    </dd>
                                    <dd class="text-sm font-semibold text-slate-700">
                                        {{ __('8:00 pagi – 5:00 petang') }}
                                    </dd>
                                </div>

                                <div class="py-3 last:pb-0 space-y-1">
                                    <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        {{ __('Waktu Rehat (Makmal Ditutup)') }}
                                    </dt>
                                    <dd class="text-base font-extrabold text-[#6B1D2F]">
                                        {{ __('1:00 – 2:00 petang') }}
                                    </dd>
                                    <dd class="text-xs text-slate-600 leading-relaxed">
                                        {{ __('Elakkan memilih slot temu janji pada waktu rehat. Tiada urusan pengambilan atau penggunaan makmal sepanjang tempoh ini.') }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- 3. Nota Peringatan Ringkas -->
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed pt-4 border-t border-slate-100">
                        <strong class="text-slate-900">{{ __('Peringatan:') }}</strong> {{ __('Sila hadir tepat pada masa slot yang diluluskan dan patuhi semua peraturan keselamatan Makmal Fizik FSM UPSI.') }}
                    </p>
                </div>
            </div>

        </div>

    </div>
</x-app-layout>
