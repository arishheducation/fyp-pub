<x-app-layout>
    <div class="space-y-6 max-w-7xl mx-auto" x-data="{ loanModalOpen: false }">
        
        <!-- TOP BREADCRUMBS -->
        <div>
            <a href="{{ route('equipments.index') }}" 
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-[#6B1D2F] transition-colors mb-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <span>Kembali ke Cari Alat</span>
            </a>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        {{ $equipment->name_en }}
                    </h1>
                    <p class="text-sm font-medium text-slate-600 mt-1">
                        {{ $equipment->name_ms }} • <span class="font-mono text-slate-400">{{ $equipment->code }}</span>
                    </p>
                </div>

                <div>
                    @if($equipment->canBeBorrowed())
                        <button @click="loanModalOpen = true" 
                                type="button" 
                                class="px-6 py-2.5 bg-[#FF6B4A] hover:bg-[#FF5733] text-white text-xs font-bold rounded-xl shadow-md shadow-[#FF6B4A]/25 transition-all flex items-center gap-2 group cursor-pointer">
                            <span>Pinjam Sekarang (Baki: {{ $equipment->available_quantity }} unit)</span>
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    @else
                        <button type="button" 
                                disabled
                                class="px-6 py-2.5 bg-slate-200 text-slate-500 text-xs font-bold rounded-xl shadow-none cursor-not-allowed flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            <span>Tidak Boleh Dipinjam ({{ $equipment->status === 'Not Available' || !$equipment->is_available ? 'Not Available' : 'Habis Stok' }})</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- DETAILS CARD -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Image Slider Carousel -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-xs p-6 space-y-4">
                <div class="relative rounded-2xl overflow-hidden bg-slate-900 aspect-4/3 group select-none shadow-sm"
                     x-data="{
                         currentSlide: 0,
                         totalSlides: 4,
                         isPaused: false,
                         intervalTimer: null,
                         startTimer() {
                             this.stopTimer();
                             this.intervalTimer = setInterval(() => {
                                 if (!this.isPaused) {
                                     this.nextSlide();
                                 }
                             }, 4000);
                         },
                         stopTimer() {
                             if (this.intervalTimer) {
                                 clearInterval(this.intervalTimer);
                                 this.intervalTimer = null;
                             }
                         },
                         nextSlide() {
                             this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
                         },
                         prevSlide() {
                             this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
                         },
                         goToSlide(index) {
                             this.currentSlide = index;
                             this.startTimer();
                         }
                     }"
                     x-init="startTimer()"
                     @mouseenter="isPaused = true"
                     @mouseleave="isPaused = false">

                    <!-- Sliding Images Track (Horizontal Slide) -->
                    <div class="flex h-full w-full transition-transform duration-700 ease-in-out"
                         :style="'transform: translateX(-' + (currentSlide * 100) + '%)'">
                        @foreach($equipment->gallery_images as $index => $imgUrl)
                            <div class="w-full h-full shrink-0 relative bg-slate-100">
                                <img src="{{ $imgUrl }}" 
                                     alt="{{ $equipment->name_en }} - Foto {{ $index + 1 }}" 
                                     class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Lencana Kategori (Top Left) -->
                    <span class="absolute top-3 left-3 z-20 px-3 py-1 bg-slate-900/80 backdrop-blur-xs text-white text-[10px] font-bold rounded-lg shadow-sm">
                        {{ $equipment->category->name }}
                    </span>

                    <!-- Lencana Status (Top Right) -->
                    <span class="absolute top-3 right-3 z-20 px-3 py-1 rounded-lg text-[10px] font-black shadow-xs {{ $equipment->canBeBorrowed() ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                        {{ $equipment->canBeBorrowed() ? 'Available' : 'Not Available' }}
                    </span>

                    <!-- Prev & Next Navigation Arrows (Hover Visible) -->
                    <button type="button" 
                            @click.stop="prevSlide(); startTimer();" 
                            class="absolute left-2.5 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-slate-900/40 hover:bg-slate-900/70 text-white backdrop-blur-xs flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer shadow-md"
                            aria-label="Slaid Sebelumnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button type="button" 
                            @click.stop="nextSlide(); startTimer();" 
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 z-20 w-8 h-8 rounded-full bg-slate-900/40 hover:bg-slate-900/70 text-white backdrop-blur-xs flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer shadow-md"
                            aria-label="Slaid Seterusnya">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <!-- Penunjuk Titik Bulat Kecil (4 Dot Indicators) -->
                    <div class="absolute bottom-3 inset-x-0 z-20 flex items-center justify-center">
                        <div class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-full bg-slate-900/50 backdrop-blur-md border border-white/10 shadow-sm">
                            @for($d = 0; $d < 4; $d++)
                                <button type="button" 
                                        @click.stop="goToSlide({{ $d }})" 
                                        class="h-2 rounded-full transition-all duration-300 focus:outline-none cursor-pointer"
                                        :class="currentSlide === {{ $d }} ? 'w-5 bg-[#FF6B4A]' : 'w-2 bg-white/50 hover:bg-white/90'"
                                        aria-label="Slaid {{ $d + 1 }}">
                                </button>
                            @endfor
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-slate-50 rounded-2xl text-xs space-y-2 border border-slate-100">
                    <div class="flex justify-between items-center text-slate-600">
                        <span>ID Inventori:</span>
                        <strong class="font-mono text-slate-900 font-bold">{{ $equipment->code }}</strong>
                    </div>
                    <div class="flex justify-between items-center text-slate-600">
                        <span>Lokasi Simpanan:</span>
                        <strong class="text-slate-900 font-semibold">{{ $equipment->location ?? 'Makmal Fizik' }}</strong>
                    </div>
                    <div class="flex justify-between items-center text-slate-600">
                        <span>Baki Sedia Dipinjam:</span>
                        <strong class="font-bold text-sm {{ $equipment->available_quantity > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                            {{ $equipment->available_quantity }} / {{ $equipment->total_quantity }} unit
                        </strong>
                    </div>
                    @if($equipment->active_borrowed_quantity > 0)
                        <div class="flex justify-between items-center text-slate-600 pt-1 border-t border-slate-200/60">
                            <span>Sedang Dipinjam Pelajar:</span>
                            <span class="font-semibold text-amber-700">{{ $equipment->active_borrowed_quantity }} unit</span>
                        </div>
                    @endif
                </div>

                <div class="pt-1">
                    <a href="{{ route('tutorials.show', $equipment->id) }}" 
                       class="w-full py-2.5 px-4 rounded-xl border border-slate-200 hover:border-[#6B1D2F] text-xs font-semibold text-slate-700 hover:text-[#6B1D2F] hover:bg-slate-50 transition-all flex items-center justify-center gap-2 shadow-2xs">
                        <svg class="w-4 h-4 text-[#6B1D2F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span>Buka Panduan Sudut Ilmu</span>
                    </a>
                </div>
            </div>

            <!-- Right: Description & Specs -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-xs p-6 sm:p-8 space-y-6">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Perihal Peralatan</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mt-2">
                        {{ $equipment->description ?? ($equipment->name_en . ' (' . $equipment->name_ms . ') disediakan di makmal fizik bagi tujuan praktikal dan amali pelajar.') }}
                    </p>
                </div>

                @if($equipment->spec)
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Spesifikasi Teknikal</h4>
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-xs text-slate-700 leading-relaxed font-mono">
                            {{ $equipment->spec }}
                        </div>
                    </div>
                @endif

                @if($equipment->usage_instructions)
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Panduan Penggunaan & Keselamatan</h4>
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-xs text-slate-700 leading-relaxed">
                            {{ $equipment->usage_instructions }}
                        </div>
                    </div>
                @endif

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">
                        Status Ketersediaan: <strong class="{{ $equipment->canBeBorrowed() ? 'text-emerald-700' : 'text-rose-600' }}">{{ $equipment->canBeBorrowed() ? 'Available' : 'Not Available' }}</strong>
                    </span>
                    @if($equipment->canBeBorrowed())
                        <button @click="loanModalOpen = true" class="px-5 py-2.5 rounded-xl bg-[#FF6B4A] hover:bg-[#FF5733] text-white text-xs font-bold transition-all shadow-sm cursor-pointer">
                            Hantar Permohonan Pinjam
                        </button>
                    @else
                        <button disabled class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-400 text-xs font-semibold cursor-not-allowed">
                            Permohonan Disekat
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- LOAN MODAL -->
        @if($equipment->canBeBorrowed())
            <div x-show="loanModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" @click="loanModalOpen = false"></div>
                
                <div class="relative bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 z-10">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base">Permohonan Pinjaman Radas</h3>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $equipment->name_en }} ({{ $equipment->code }})</p>
                        </div>
                        <button @click="loanModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
                    </div>

                    <form action="{{ route('loans.store') }}" 
                          method="POST" 
                          class="mt-5 space-y-4"
                          x-data="{
                              loanDate: '{{ date('Y-m-d') }}',
                              durationDays: 3,
                              durationDropdownOpen: false,
                              returnDateValue: '{{ date('Y-m-d', strtotime('+3 days')) }}',
                              returnDateFormatted: '{{ date('d/m/Y', strtotime('+3 days')) }}',
                              selectDuration(days) {
                                  this.durationDays = days;
                                  this.durationDropdownOpen = false;
                                  this.calculateReturnDate();
                              },
                              calculateReturnDate() {
                                  if (!this.loanDate) return;
                                  const parts = this.loanDate.split('-');
                                  if (parts.length === 3) {
                                      const y = parseInt(parts[0], 10);
                                      const m = parseInt(parts[1], 10) - 1;
                                      const d = parseInt(parts[2], 10);
                                      const dt = new Date(y, m, d);
                                      const days = parseInt(this.durationDays, 10) || 1;
                                      dt.setDate(dt.getDate() + days);

                                      const resY = dt.getFullYear();
                                      const resM = String(dt.getMonth() + 1).padStart(2, '0');
                                      const resD = String(dt.getDate()).padStart(2, '0');

                                      this.returnDateValue = `${resY}-${resM}-${resD}`;
                                      this.returnDateFormatted = `${resD}/${resM}/${resY}`;
                                  }
                              }
                          }"
                          x-init="calculateReturnDate()">
                        @csrf
                        <input type="hidden" name="equipment_id" value="{{ $equipment->id }}">

                        <div class="p-3 bg-slate-50 rounded-xl text-xs flex items-center justify-between border border-slate-100">
                            <div>
                                <span class="text-slate-400">Pemohon:</span>
                                <strong class="text-slate-800 ml-1">{{ Auth::user()->name }}</strong>
                            </div>
                            <span class="text-slate-500 font-mono">{{ Auth::user()->username }}</span>
                        </div>

                        <!-- Quantity Selector -->
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-xs font-semibold text-slate-700">Kuantiti Dipinjam *</label>
                                <span class="text-[11px] text-slate-500">Baki sedia ada: <strong class="text-slate-800">{{ $equipment->available_quantity }} unit</strong></span>
                            </div>
                            <input type="number" 
                                   name="quantity" 
                                   value="1" 
                                   min="1" 
                                   max="{{ min(5, $equipment->available_quantity) }}" 
                                   required 
                                   class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20">
                            <p class="text-[10px] text-slate-400 mt-1">Maksimum permohonan setiap sesi: {{ min(5, $equipment->available_quantity) }} unit.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tarikh Ambil *</label>
                                <input type="date" 
                                       name="loan_date" 
                                       x-model="loanDate"
                                       @input="calculateReturnDate()"
                                       @change="calculateReturnDate()"
                                       value="{{ date('Y-m-d') }}" 
                                       min="{{ date('Y-m-d') }}"
                                       required 
                                       class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] transition-all">
                                <div class="mt-2 p-2 bg-slate-50/70 border border-slate-200/60 rounded-lg text-[11px] text-slate-500 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>Mula diambil hari ini atau tarikh pilihan.</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tempoh Pinjaman *</label>
                                <div class="relative" @click.outside="durationDropdownOpen = false">
                                    <!-- Hidden input untuk submit borang tempoh pinjaman -->
                                    <input type="hidden" name="duration_days" :value="durationDays" value="3">

                                    <!-- Butang Pencetus Dropdown Tempoh Pinjaman -->
                                    <button type="button" 
                                            @click="durationDropdownOpen = !durationDropdownOpen" 
                                            class="w-full p-2.5 pr-9 bg-slate-50 hover:bg-slate-100/70 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 text-left flex items-center justify-between focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] cursor-pointer transition-all shadow-2xs">
                                        <span x-text="durationDays ? durationDays + ' Hari' : '-- Pilih Tempoh Pinjaman --'">3 Hari</span>
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                                            <svg class="w-4 h-4 transition-transform duration-200" 
                                                 :class="durationDropdownOpen ? 'rotate-180 text-[#6B1D2F]' : ''" 
                                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </div>
                                    </button>

                                    <!-- Kotak Senarai Pilihan Berskrol (Scrollable Dropdown List: max-h-60 & overflow-y-auto) -->
                                    <div x-show="durationDropdownOpen" 
                                         x-cloak
                                         x-transition:enter="transition ease-out duration-150"
                                         x-transition:enter-start="opacity-0 translate-y-1 scale-98"
                                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                         x-transition:leave="transition ease-in duration-100"
                                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                         x-transition:leave-end="opacity-0 translate-y-1 scale-98"
                                         class="absolute left-0 right-0 top-full mt-1.5 z-50 bg-white border border-slate-200 rounded-xl shadow-xl max-h-60 overflow-y-auto p-1.5 space-y-0.5">
                                        @for($d = 1; $d <= 30; $d++)
                                            <button type="button" 
                                                    @click="selectDuration({{ $d }})" 
                                                    class="w-full text-left px-3 py-2 rounded-lg text-xs font-medium transition-colors flex items-center justify-between"
                                                    :class="durationDays === {{ $d }} ? 'bg-[#6B1D2F] text-white font-bold shadow-2xs' : 'text-slate-700 hover:bg-slate-100'">
                                                <span>{{ $d }} Hari</span>
                                                <template x-if="durationDays === {{ $d }}">
                                                    <svg class="w-3.5 h-3.5 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </template>
                                            </button>
                                        @endfor
                                    </div>
                                </div>

                                <!-- Hidden input untuk return_date sebenar -->
                                <input type="hidden" name="return_date" :value="returnDateValue" value="{{ date('Y-m-d', strtotime('+3 days')) }}">

                                <!-- Paparan Automatik Tarikh Penghantaran (Auto-calculated Return Date) -->
                                <div class="mt-2 bg-slate-50/80 border border-slate-200/90 rounded-xl p-2.5 flex items-center justify-between shadow-2xs">
                                    <span class="text-xs font-medium text-slate-600">Tarikh Pemulangan:</span>
                                    <span class="text-xs font-medium text-emerald-700 flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                        <span x-text="returnDateFormatted">{{ date('d/m/Y', strtotime('+3 days')) }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tujuan Pinjaman</label>
                            <div class="relative">
                                <select name="purpose" required class="w-full p-2.5 pr-9 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] appearance-none cursor-pointer transition-all">
                                    <option value="" disabled selected>-- Pilih Tujuan Pinjaman --</option>
                                    <option value="Eksperimen dalam makmal">Eksperimen dalam makmal</option>
                                    <option value="Eksperimen diluar makmal (Nyatakan tempat di Catatan Tambahan)">Eksperimen diluar makmal (Nyatakan tempat di Catatan Tambahan)</option>
                                    <option value="Projek Tahun Akhir (FYP)">Projek Tahun Akhir (FYP)</option>
                                    <option value="Penyelidikan Pascasiswazah / Pensyarah">Penyelidikan Pascasiswazah / Pensyarah</option>
                                    <option value="Latihan Mengajar / Demonstrasi Pengajaran">Latihan Mengajar / Demonstrasi Pengajaran</option>
                                    <option value="Lain-lain (Nyatakan di Catatan Tambahan)">Lain-lain (Nyatakan di Catatan Tambahan)</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan (Pilihan)</label>
                            <textarea name="notes" rows="2" placeholder="Sebarang keperluan aksesori atau kabel sambungan..." class="w-full p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800"></textarea>
                        </div>

                        <div class="pt-3 flex items-center justify-end gap-3">
                            <button type="button" @click="loanModalOpen = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FF6B4A] hover:bg-[#FF5733] text-white text-xs font-bold shadow-md shadow-[#FF6B4A]/25 cursor-pointer">
                                Hantar Permohonan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
