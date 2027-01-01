<x-app-layout>
    <!-- BARISAN LOGO RASMI DI KIRI ATAS HEADER DASHBOARD (KPT, UPSI, 100 TAHUN UPSI — TANPA GARIS PEMISAH) -->
    <x-slot name="headerLogos">
        <div class="flex items-center gap-4 sm:gap-5 overflow-x-auto no-scrollbar">
            @foreach($officialLogos as $logo)
                @if($logo['url'])
                    <div class="flex items-center shrink-0" title="{{ $logo['alt'] }}">
                        <img src="{{ $logo['url'] }}"
                             alt="{{ $logo['alt'] }}"
                             class="{{ match($logo['key']) {
                                 'kpt' => 'h-10 sm:h-11',
                                 'upsi' => 'h-10 sm:h-11',
                                 'upsi100' => 'h-9 sm:h-10 mix-blend-multiply',
                                 default => 'h-9',
                             } }} w-auto object-contain">
                    </div>
                @endif
            @endforeach
        </div>
    </x-slot>

    <div class="w-full max-w-7xl lg:max-w-none lg:px-6 xl:px-8 mx-auto space-y-6 pb-8">

        <!-- 1. BAHAGIAN ATAS: TEKS SAPAAN + LOGO FSM + PENERANGAN (KIRI) & VIDEO AUTOPLAY (KANAN) -->
        <section aria-label="Sapaan & Video Korporat Fakulti Sains dan Matematik"
                 class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="p-5 sm:p-6 lg:p-7 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-5 items-start lg:items-stretch">
                <!-- Blok Teks Sapaan, Logo FSM (Float Left Padat) & Aliran Teks Penerangan di Sebelah Kiri (7 Kolum pada Desktop) -->
                <div class="lg:col-span-7 flex flex-col justify-center">
                    <h1 class="leading-tight">
                        <span class="block font-greeting-script text-5xl lg:text-[56px] font-bold text-slate-900 tracking-[0.06em] leading-tight">{{ __($greeting) }},</span>
                        <span class="block font-serif text-3xl lg:text-[42px] font-bold text-[#1B2A4A] tracking-[0.05em] leading-tight mt-1">{{ $user->name }}</span>
                    </h1>

                    <!-- Logo FSM Float-Left Rapat (Sepadan 3 Baris Teks) + Teks Penerangan Justify Padat -->
                    <div class="mt-2.5 max-w-xl lg:max-w-none text-xs lg:text-[13px] leading-snug text-slate-600 text-justify hyphens-none flow-root">
                        @if($fsmLogoUrl)
                            <img src="{{ $fsmLogoUrl }}"
                                 alt="Fakulti Sains dan Matematik (FSM) UPSI"
                                 class="float-left mr-3 mb-0 pb-0 mt-0.5 block leading-none h-15 lg:h-16 w-auto object-contain mix-blend-multiply">
                        @endif
                        <p>
                            {{ __('Fakulti Sains dan Matematik (FSM) menawarkan program yang mengintegrasikan sains, matematik, pendidikan, penyelidikan, dan teknologi baharu secara lancar bagi melahirkan graduan dan pendidik yang bersedia menghadapi masa depan dengan daya ingin tahu intelektual, kecemerlangan analitik, serta minat mendalam terhadap pembelajaran sepanjang hayat.') }}
                        </p>
                        <p class="mt-2">
                            {{ __('Melalui pengajaran inovatif, kolaborasi antara disiplin, penerokaan saintifik, dan penglibatan dunia sebenar, FSM memperkasa pelajar untuk menterjemahkan ilmu kepada penyelesaian bermakna, memajukan pembangunan lestari, serta memberikan sumbangan berpanjangan kepada pendidikan, industri, dan masyarakat sambil membentuk masa depan melalui kecemerlangan dalam sains, teknologi, dan inovasi.') }}
                        </p>
                    </div>
                </div>

                <!-- Pemain Video HTML5 Tempatan Autoplay di Sebelah Kanan (5 Kolum — Penuh Tinggi Kad pada Desktop) -->
                <div class="lg:col-span-5 flex">
                    <div class="relative w-full aspect-video lg:aspect-auto lg:h-full lg:min-h-[260px] rounded-2xl overflow-hidden bg-slate-950 shadow-lg ring-1 ring-slate-900/10 group"
                         x-data="{ muted: true }">
                        <video x-ref="facultyVideo"
                               autoplay
                               muted
                               loop
                               playsinline
                               preload="auto"
                               class="w-full h-full object-cover">
                            <source src="{{ $facultyVideoUrl }}" type="video/mp4">
                            {{ __('Pelayar anda tidak menyokong tayangan video HTML5.') }}
                        </video>

                        <!-- Kawalan Audio Halus di Bucu Bawah Kanan (Muncul Ketika Hover) -->
                        <button type="button"
                                @click="muted = !muted; $refs.facultyVideo.muted = muted"
                                :aria-label="muted ? @js(__('Nyahsenyap video')) : @js(__('Senyapkan video'))"
                                class="absolute bottom-3 right-3 z-10 px-2.5 py-1.5 rounded-xl bg-slate-900/55 hover:bg-slate-900/80 text-white backdrop-blur-md border border-white/20 text-[11px] font-semibold flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-200 cursor-pointer">
                            <svg x-show="muted" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2" />
                            </svg>
                            <svg x-show="!muted" x-cloak class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                            </svg>
                            <span x-text="muted ? @js(__('Bunyi')) : @js(__('Senyap'))">{{ __('Bunyi') }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. GRID UTAMA 2 LAJUR: PROFIL PELAJAR + KREDIT SKOR (KIRI) & REKOD PINJAMAN 2x2 (KANAN) -->
        @php
            $creditScore = max(0, min(100, (int) ($user->credit_score ?? 100)));
            $ringCircumference = 2 * pi() * 42;
            $ringOffset = $ringCircumference - ($creditScore / 100) * $ringCircumference;
            $ringStrokeColor = $creditScore >= 90 ? '#10B981' : ($creditScore >= 70 ? '#F59E0B' : '#EF4444');
            $creditBadgeLabel = $creditScore >= 90 ? __('Cemerlang') : ($creditScore >= 70 ? __('Amaran') : __('Berisiko Tinggi'));
            $creditBadgeClass = $creditScore >= 90
                ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                : ($creditScore >= 70
                    ? 'bg-amber-50 text-amber-700 border-amber-200'
                    : 'bg-rose-50 text-rose-700 border-rose-200');
            $studentFaculty = \App\Support\PubTranslator::term($user->faculty ?: ($user->department ?: 'Fakulti Sains dan Matematik'));
            $bookingUnitLabel = __('tempahan');
        @endphp

        <section aria-label="Profil Pelajar, Kredit Skor & Rekod Pinjaman"
                 class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-5 items-stretch">

            <!-- Lajur Kiri (7 Kolum pada Desktop): Baris Atas 3 Blok (Foto → Info → Kredit Tengah) + Graf Area Interaktif W1–W14 -->
            <div class="lg:col-span-7 h-full flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <!-- Baris Atas: Mobile (Baris 1: Info Kiri + Foto Kanan, Baris 2: Kredit + Cemerlang Bersebelahan Tengah) | Desktop md: Kekal 3 Blok Mendatar -->
                <div class="flex flex-col md:flex-row items-stretch justify-between gap-4 xl:gap-6 max-w-5xl lg:max-w-none mx-auto md:-ml-[0.5cm] w-full">
                    <!-- Pembungkus Mobile (Bertingkat & Berpusat: Foto di Atas, Info di Bawah) — Telus pada Desktop (md:contents) -->
                    <div class="flex flex-col items-center text-center gap-3 md:contents">
                        <!-- 1. Foto Profil (Atas Tengah di Mobile, Kiri + Anjak ~1cm di Desktop) -->
                        @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}"
                                 alt="{{ $user->name }}"
                                 onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.svg') }}';"
                                 class="order-1 md:order-1 w-28 h-28 md:w-[120px] md:h-[120px] xl:w-[132px] xl:h-[132px] aspect-square object-cover object-top rounded-2xl shrink-0 border border-slate-200 mx-auto md:mx-0 md:ml-[1cm]">
                        @else
                            <div class="order-1 md:order-1 w-28 h-28 md:w-[120px] md:h-[120px] xl:w-[132px] xl:h-[132px] aspect-square rounded-2xl bg-[#1B2A4A] text-white flex items-center justify-center font-bold text-3xl shrink-0 mx-auto md:mx-0 md:ml-[1cm]">
                                {{ $user->initials }}
                            </div>
                        @endif

                        <!-- 2. Info Pelajar (Berpusat di Bawah Foto pada Mobile, Tengah Jajar Kiri di Desktop) -->
                        <div class="order-2 md:order-2 flex-1 min-w-0 flex flex-col justify-center items-center md:items-start text-center md:text-left space-y-0.5">
                            <div class="text-lg xl:text-xl font-extrabold text-[#1B2A4A] leading-tight">
                                {{ $user->name }}
                            </div>
                            <div class="text-xs font-bold text-[#6B1D2F] tracking-wide">
                                {{ $user->matric_no }}
                            </div>
                            <div class="text-xs text-slate-600 truncate max-w-full">
                                {{ $user->email }}
                            </div>
                            <div class="text-xs text-slate-500 leading-snug">
                                {{ $studentFaculty }}
                            </div>
                        </div>
                    </div>

                    <!-- 3. Blok Kredit Skor: Mobile (Bersebelahan & Ditengahkan) | Desktop md: (Bulatan Atas + Lencana Bawah) -->
                    <div class="shrink-0 md:order-3 flex flex-row md:flex-col items-center justify-center md:justify-between gap-3 md:gap-0 mx-auto md:mx-0 md:h-[120px] xl:h-[132px]"
                         x-data="{
                             targetScore: {{ $creditScore }},
                             displayScore: {{ $creditScore }},
                             circumference: {{ number_format($ringCircumference, 2, '.', '') }},
                             dashOffset: {{ number_format($ringOffset, 2, '.', '') }},
                             ringAnimated: false,
                             rafId: null,
                             cubicOut(t) {
                                 return 1 - Math.pow(1 - t, 4);
                             },
                             animateCredit() {
                                 if (this.rafId) {
                                     cancelAnimationFrame(this.rafId);
                                     this.rafId = null;
                                 }
                                 const finalOffset = this.circumference - (this.targetScore / 100) * this.circumference;
                                 if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                                     this.ringAnimated = false;
                                     this.displayScore = this.targetScore;
                                     this.dashOffset = finalOffset;
                                     return;
                                 }
                                 this.ringAnimated = false;
                                 this.displayScore = 0;
                                 this.dashOffset = this.circumference;

                                 requestAnimationFrame(() => {
                                     requestAnimationFrame(() => {
                                         this.ringAnimated = true;
                                         this.dashOffset = finalOffset;

                                         const duration = 1250;
                                         const startTime = performance.now();
                                         const step = (now) => {
                                             const elapsed = now - startTime;
                                             const progress = Math.min(1, elapsed / duration);
                                             const eased = this.cubicOut(progress);
                                             this.displayScore = Math.round(eased * this.targetScore);
                                             if (progress < 1) {
                                                 this.rafId = requestAnimationFrame(step);
                                             } else {
                                                 this.displayScore = this.targetScore;
                                                 this.rafId = null;
                                             }
                                         };
                                         this.rafId = requestAnimationFrame(step);
                                     });
                                 });
                             },
                             initCreditWidget() {
                                 this.animateCredit();
                                 const replay = () => this.animateCredit();
                                 window.addEventListener('pageshow', (e) => { if (e.persisted) replay(); });
                                 document.addEventListener('turbo:load', replay);
                                 document.addEventListener('livewire:navigated', replay);
                             }
                         }"
                         x-init="initCreditWidget()">
                        <div class="relative w-[90px] h-[90px] xl:w-[100px] xl:h-[100px] md:mx-auto flex items-center justify-center shrink-0">
                            <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100" aria-hidden="true">
                                <circle cx="50" cy="50" r="42" stroke="#E2E8F0" stroke-width="8.5" fill="transparent" />
                                <circle cx="50" cy="50" r="42"
                                        stroke="{{ $ringStrokeColor }}"
                                        stroke-width="8.5"
                                        stroke-linecap="round"
                                        stroke-dasharray="{{ number_format($ringCircumference, 2, '.', '') }}"
                                        stroke-dashoffset="{{ number_format($ringOffset, 2, '.', '') }}"
                                        :stroke-dashoffset="dashOffset"
                                        :style="ringAnimated ? 'transition: stroke-dashoffset 1250ms cubic-bezier(0.22, 1, 0.36, 1);' : 'transition: none;'"
                                        fill="transparent" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                <span class="text-xl font-black text-slate-900 leading-none tabular-nums"
                                      x-text="displayScore + '%'">{{ $creditScore }}%</span>
                                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ __('KREDIT') }}</span>
                            </div>
                        </div>

                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border shrink-0 {{ $creditBadgeClass }}">
                            {{ $creditBadgeLabel }}
                        </span>
                    </div>
                </div>

                <!-- Bahagian Bawah (MOBILE SAHAJA < md): Jarak ~0.5cm & Ketinggian Graf Lebih Tinggi (~+1.5cm) -->
                <div class="block md:hidden w-full mt-[0.5cm]"
                     x-data="{
                         points: @js($bookingDemandChartMobile['points']),
                         svgWidth: {{ $bookingDemandChartMobile['width'] }},
                         svgHeight: {{ $bookingDemandChartMobile['height'] }},
                         baseY: {{ $bookingDemandChartMobile['baseY'] }},
                         lineLength: 700,
                         lineOffset: 0,
                         clipWidth: {{ $bookingDemandChartMobile['width'] }},
                         chartAnimated: false,
                         areaRevealed: true,
                         activeIndex: null,
                         get activePoint() {
                             return this.activeIndex !== null ? this.points[this.activeIndex] : null;
                         },
                         get tooltipAlignClass() {
                             if (this.activeIndex === null) return '-translate-x-1/2';
                             if (this.activeIndex <= 2) return '-translate-x-[15%]';
                             if (this.activeIndex >= this.points.length - 3) return '-translate-x-[85%]';
                             return '-translate-x-1/2';
                         },
                         handlePointerMove(event) {
                             const svg = this.$refs.bookingSvgMobile;
                             if (!svg || !this.points.length) return;
                             const rect = svg.getBoundingClientRect();
                             if (!rect.width) return;
                             const clientX = event.touches && event.touches.length ? event.touches[0].clientX : event.clientX;
                             const relX = ((clientX - rect.left) / rect.width) * this.svgWidth;

                             let nearest = 0;
                             let minDist = Infinity;
                             for (let i = 0; i < this.points.length; i++) {
                                 const dist = Math.abs(this.points[i].x - relX);
                                 if (dist < minDist) {
                                     minDist = dist;
                                     nearest = i;
                                 }
                             }
                             this.activeIndex = nearest;
                         },
                         clearHover() {
                             this.activeIndex = null;
                         },
                         animateChart() {
                             const lineEl = this.$refs.bookingLineMobile;
                             const len = lineEl && typeof lineEl.getTotalLength === 'function'
                                 ? Math.ceil(lineEl.getTotalLength())
                                 : 700;
                             this.lineLength = len;

                             if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                                 this.chartAnimated = false;
                                 this.lineOffset = 0;
                                 this.clipWidth = this.svgWidth;
                                 this.areaRevealed = true;
                                 return;
                             }

                             this.chartAnimated = false;
                             this.lineOffset = len;
                             this.clipWidth = 0;
                             this.areaRevealed = false;

                             requestAnimationFrame(() => {
                                 requestAnimationFrame(() => {
                                     this.chartAnimated = true;
                                     this.lineOffset = 0;
                                     this.clipWidth = this.svgWidth;
                                     this.areaRevealed = true;
                                 });
                             });
                         },
                         initChart() {
                             this.animateChart();
                             const replay = () => this.animateChart();
                             window.addEventListener('pageshow', (e) => { if (e.persisted) replay(); });
                             document.addEventListener('turbo:load', replay);
                             document.addEventListener('livewire:navigated', replay);
                         }
                     }"
                     x-init="initChart()">
                    <div class="relative w-full select-none"
                         @mousemove="handlePointerMove($event)"
                         @touchstart.passive="handlePointerMove($event)"
                         @touchmove.passive="handlePointerMove($event)"
                         @mouseleave="clearHover()">

                        <!-- Tooltip Gelap Mobile -->
                        <div x-show="activePoint !== null"
                             x-cloak
                             style="display: none;"
                             class="pointer-events-none absolute z-20 transition-all duration-150 ease-out"
                             :class="tooltipAlignClass"
                             :style="activePoint ? ('left: ' + ((activePoint.x / svgWidth) * 100) + '%; top: ' + Math.max(2, ((activePoint.y / svgHeight) * 100) - 16) + '%;') : ''">
                            <div class="px-3 py-1.5 rounded-xl bg-[#111827] text-white shadow-lg border border-white/10 whitespace-nowrap text-center">
                                <div class="text-xs font-extrabold tracking-tight"
                                     x-text="activePoint ? (activePoint.week + ' · ' + activePoint.value + ' ' + @js($bookingUnitLabel)) : ''"></div>
                            </div>
                        </div>

                        <svg x-ref="bookingSvgMobile"
                             viewBox="0 0 {{ $bookingDemandChartMobile['width'] }} {{ $bookingDemandChartMobile['height'] }}"
                             class="w-full h-[215px] min-h-[215px] overflow-visible cursor-crosshair"
                             role="img"
                             aria-label="Graf interaktif permintaan tempahan makmal W1 hingga W14 (paparan telefon)">
                            <defs>
                                <linearGradient id="pubBookingAreaGradMobile" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#1B2A4A" stop-opacity="0.24" />
                                    <stop offset="55%" stop-color="#6B1D2F" stop-opacity="0.11" />
                                    <stop offset="100%" stop-color="#1B2A4A" stop-opacity="0.00" />
                                </linearGradient>
                                <linearGradient id="pubBookingLineGradMobile" x1="0" y1="0" x2="1" y2="0">
                                    <stop offset="0%" stop-color="#1B2A4A" />
                                    <stop offset="100%" stop-color="#6B1D2F" />
                                </linearGradient>
                                <clipPath id="pubBookingRevealClipMobile">
                                    <rect x="0"
                                          y="0"
                                          :width="clipWidth"
                                          height="{{ $bookingDemandChartMobile['height'] }}"
                                          :style="chartAnimated
                                              ? 'transition: width 1300ms cubic-bezier(0.22, 1, 0.36, 1);'
                                              : 'transition: none;'" />
                                </clipPath>
                            </defs>

                            @foreach($bookingDemandChartMobile['yTicks'] as $tick)
                                <line x1="{{ $bookingDemandChartMobile['padLeft'] }}"
                                      y1="{{ $tick['y'] }}"
                                      x2="{{ $bookingDemandChartMobile['width'] - $bookingDemandChartMobile['padRight'] }}"
                                      y2="{{ $tick['y'] }}"
                                      stroke="#F1F5F9"
                                      stroke-width="1" />
                                <text x="{{ $bookingDemandChartMobile['padLeft'] - 7 }}"
                                      y="{{ $tick['y'] + 3.5 }}"
                                      text-anchor="end"
                                      fill="#64748B"
                                      font-size="9.5"
                                      font-weight="600">{{ $tick['value'] }}</text>
                            @endforeach

                            <line x1="{{ $bookingDemandChartMobile['padLeft'] }}"
                                  y1="{{ $bookingDemandChartMobile['baseY'] }}"
                                  x2="{{ $bookingDemandChartMobile['width'] - $bookingDemandChartMobile['padRight'] }}"
                                  y2="{{ $bookingDemandChartMobile['baseY'] }}"
                                  stroke="#E2E8F0"
                                  stroke-width="1" />

                            <g clip-path="url(#pubBookingRevealClipMobile)">
                                <path d="{{ $bookingDemandChartMobile['areaPath'] }}"
                                      fill="url(#pubBookingAreaGradMobile)"
                                      :style="chartAnimated
                                          ? 'transform-box: fill-box; transform-origin: 50% 100%; transform: scaleY(' + (areaRevealed ? 1 : 0) + '); opacity: ' + (areaRevealed ? 1 : 0.1) + '; transition: transform 1300ms cubic-bezier(0.22, 1, 0.36, 1), opacity 900ms ease-out;'
                                          : 'transform-box: fill-box; transform-origin: 50% 100%; transform: scaleY(' + (areaRevealed ? 1 : 0) + '); opacity: ' + (areaRevealed ? 1 : 0.1) + '; transition: none;'" />
                            </g>

                            <path x-ref="bookingLineMobile"
                                  d="{{ $bookingDemandChartMobile['linePath'] }}"
                                  fill="none"
                                  stroke="url(#pubBookingLineGradMobile)"
                                  stroke-width="2.4"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  :stroke-dasharray="lineLength"
                                  :stroke-dashoffset="lineOffset"
                                  :style="chartAnimated
                                      ? 'transition: stroke-dashoffset 1300ms cubic-bezier(0.22, 1, 0.36, 1);'
                                      : 'transition: none;'" />

                            <g x-show="activePoint !== null" x-cloak style="display: none;">
                                <line :x1="activePoint ? activePoint.x : 0"
                                      :y1="activePoint ? activePoint.y : 0"
                                      :x2="activePoint ? activePoint.x : 0"
                                      y2="{{ $bookingDemandChartMobile['baseY'] }}"
                                      stroke="#1B2A4A"
                                      stroke-opacity="0.45"
                                      stroke-width="1.25"
                                      stroke-dasharray="3 3" />
                                <circle :cx="activePoint ? activePoint.x : 0"
                                        :cy="activePoint ? activePoint.y : 0"
                                        r="7"
                                        fill="#6B1D2F"
                                        fill-opacity="0.16" />
                                <circle :cx="activePoint ? activePoint.x : 0"
                                        :cy="activePoint ? activePoint.y : 0"
                                        r="4"
                                        fill="#1B2A4A"
                                        stroke="#FFFFFF"
                                        stroke-width="2" />
                            </g>

                            @foreach($bookingDemandChartMobile['points'] as $idx => $pt)
                                <text x="{{ $pt['x'] }}"
                                      y="{{ $bookingDemandChartMobile['baseY'] + 16 }}"
                                      text-anchor="middle"
                                      font-size="8"
                                      :fill="activeIndex === {{ $idx }} ? '#6B1D2F' : '#64748B'"
                                      :font-weight="activeIndex === {{ $idx }} ? '800' : '600'">{{ $pt['week'] }}</text>
                            @endforeach
                        </svg>
                    </div>
                </div>

                <!-- Bahagian Bawah (DESKTOP md: KEKAL TIDAK DIUBAH): Smooth Area Chart Interaktif Penuh Lebar -->
                <div class="hidden md:flex w-full flex-1 items-center mt-5"
                     x-data="{
                         points: @js($bookingDemandChart['points']),
                         svgWidth: {{ $bookingDemandChart['width'] }},
                         svgHeight: {{ $bookingDemandChart['height'] }},
                         padLeft: {{ $bookingDemandChart['padLeft'] }},
                         padRight: {{ $bookingDemandChart['padRight'] }},
                         baseY: {{ $bookingDemandChart['baseY'] }},
                         lineLength: 900,
                         lineOffset: 0,
                         clipWidth: {{ $bookingDemandChart['width'] }},
                         chartAnimated: false,
                         areaRevealed: true,
                         activeIndex: null,
                         get activePoint() {
                             return this.activeIndex !== null ? this.points[this.activeIndex] : null;
                         },
                         get tooltipAlignClass() {
                             if (this.activeIndex === null) return '-translate-x-1/2';
                             if (this.activeIndex <= 1) return '-translate-x-[15%]';
                             if (this.activeIndex >= this.points.length - 2) return '-translate-x-[85%]';
                             return '-translate-x-1/2';
                         },
                         handlePointerMove(event) {
                             const svg = this.$refs.bookingSvg;
                             if (!svg || !this.points.length) return;
                             const rect = svg.getBoundingClientRect();
                             if (!rect.width) return;
                             const clientX = event.touches && event.touches.length ? event.touches[0].clientX : event.clientX;
                             const relX = ((clientX - rect.left) / rect.width) * this.svgWidth;

                             let nearest = 0;
                             let minDist = Infinity;
                             for (let i = 0; i < this.points.length; i++) {
                                 const dist = Math.abs(this.points[i].x - relX);
                                 if (dist < minDist) {
                                     minDist = dist;
                                     nearest = i;
                                 }
                             }
                             this.activeIndex = nearest;
                         },
                         clearHover() {
                             this.activeIndex = null;
                         },
                         animateChart() {
                             const lineEl = this.$refs.bookingLine;
                             const len = lineEl && typeof lineEl.getTotalLength === 'function'
                                 ? Math.ceil(lineEl.getTotalLength())
                                 : 900;
                             this.lineLength = len;

                             if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                                 this.chartAnimated = false;
                                 this.lineOffset = 0;
                                 this.clipWidth = this.svgWidth;
                                 this.areaRevealed = true;
                                 return;
                             }

                             this.chartAnimated = false;
                             this.lineOffset = len;
                             this.clipWidth = 0;
                             this.areaRevealed = false;

                             requestAnimationFrame(() => {
                                 requestAnimationFrame(() => {
                                     this.chartAnimated = true;
                                     this.lineOffset = 0;
                                     this.clipWidth = this.svgWidth;
                                     this.areaRevealed = true;
                                 });
                             });
                         },
                         initChart() {
                             this.animateChart();
                             const replay = () => this.animateChart();
                             window.addEventListener('pageshow', (e) => { if (e.persisted) replay(); });
                             document.addEventListener('turbo:load', replay);
                             document.addEventListener('livewire:navigated', replay);
                         }
                     }"
                     x-init="initChart()">

                    <!-- Bekas Graf Interaktif Penuh Lebar (Hover Garis Menegak + Titik Penanda + Tooltip Gelap) -->
                    <div class="relative w-full select-none"
                         @mousemove="handlePointerMove($event)"
                         @touchstart.passive="handlePointerMove($event)"
                         @touchmove.passive="handlePointerMove($event)"
                         @mouseleave="clearHover()">

                        <!-- Tooltip Gelap Terapung Mengikut Titik Minggu -->
                        <div x-show="activePoint !== null"
                             x-cloak
                             style="display: none;"
                             class="pointer-events-none absolute z-20 transition-all duration-150 ease-out"
                             :class="tooltipAlignClass"
                             :style="activePoint ? ('left: ' + ((activePoint.x / svgWidth) * 100) + '%; top: ' + Math.max(4, ((activePoint.y / svgHeight) * 100) - 18) + '%;') : ''">
                            <div class="px-3 py-1.5 rounded-xl bg-[#111827] text-white shadow-lg border border-white/10 whitespace-nowrap text-center">
                                <div class="text-xs font-extrabold tracking-tight"
                                     x-text="activePoint ? (activePoint.week + ' · ' + activePoint.value + ' ' + @js($bookingUnitLabel)) : ''"></div>
                            </div>
                        </div>

                        <svg x-ref="bookingSvg"
                             viewBox="0 0 {{ $bookingDemandChart['width'] }} {{ $bookingDemandChart['height'] }}"
                             class="w-full h-56 lg:h-64 overflow-visible cursor-crosshair"
                             role="img"
                             aria-label="Graf interaktif permintaan tempahan makmal W1 hingga W14">
                            <defs>
                                <linearGradient id="pubBookingAreaGrad" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#1B2A4A" stop-opacity="0.24" />
                                    <stop offset="55%" stop-color="#6B1D2F" stop-opacity="0.11" />
                                    <stop offset="100%" stop-color="#1B2A4A" stop-opacity="0.00" />
                                </linearGradient>
                                <linearGradient id="pubBookingLineGrad" x1="0" y1="0" x2="1" y2="0">
                                    <stop offset="0%" stop-color="#1B2A4A" />
                                    <stop offset="100%" stop-color="#6B1D2F" />
                                </linearGradient>
                                <clipPath id="pubBookingRevealClip">
                                    <rect x="0"
                                          y="0"
                                          :width="clipWidth"
                                          height="{{ $bookingDemandChart['height'] }}"
                                          :style="chartAnimated
                                              ? 'transition: width 1300ms cubic-bezier(0.22, 1, 0.36, 1);'
                                              : 'transition: none;'" />
                                </clipPath>
                            </defs>

                            <!-- Garis Grid Mendatar Nipis & Label Paksi-Y (1 hingga 6) -->
                            @foreach($bookingDemandChart['yTicks'] as $tick)
                                <line x1="{{ $bookingDemandChart['padLeft'] }}"
                                      y1="{{ $tick['y'] }}"
                                      x2="{{ $bookingDemandChart['width'] - $bookingDemandChart['padRight'] }}"
                                      y2="{{ $tick['y'] }}"
                                      stroke="#F1F5F9"
                                      stroke-width="1" />
                                <text x="{{ $bookingDemandChart['padLeft'] - 9 }}"
                                      y="{{ $tick['y'] + 3.5 }}"
                                      text-anchor="end"
                                      fill="#64748B"
                                      font-size="10"
                                      font-weight="600">{{ $tick['value'] }}</text>
                            @endforeach

                            <!-- Garis Paksi-X (Dasar 0) -->
                            <line x1="{{ $bookingDemandChart['padLeft'] }}"
                                  y1="{{ $bookingDemandChart['baseY'] }}"
                                  x2="{{ $bookingDemandChart['width'] - $bookingDemandChart['padRight'] }}"
                                  y2="{{ $bookingDemandChart['baseY'] }}"
                                  stroke="#E2E8F0"
                                  stroke-width="1" />

                            <!-- Kawasan Isian Kecerunan Lembut (Sapu Kiri→Kanan + Menaik Serentak) -->
                            <g clip-path="url(#pubBookingRevealClip)">
                                <path d="{{ $bookingDemandChart['areaPath'] }}"
                                      fill="url(#pubBookingAreaGrad)"
                                      :style="chartAnimated
                                          ? 'transform-box: fill-box; transform-origin: 50% 100%; transform: scaleY(' + (areaRevealed ? 1 : 0) + '); opacity: ' + (areaRevealed ? 1 : 0.1) + '; transition: transform 1300ms cubic-bezier(0.22, 1, 0.36, 1), opacity 900ms ease-out;'
                                          : 'transform-box: fill-box; transform-origin: 50% 100%; transform: scaleY(' + (areaRevealed ? 1 : 0) + '); opacity: ' + (areaRevealed ? 1 : 0.1) + '; transition: none;'" />
                            </g>

                            <!-- Garisan Lengkung Licin (Smooth Spline Melukis Kiri ke Kanan) -->
                            <path x-ref="bookingLine"
                                  d="{{ $bookingDemandChart['linePath'] }}"
                                  fill="none"
                                  stroke="url(#pubBookingLineGrad)"
                                  stroke-width="2.6"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  :stroke-dasharray="lineLength"
                                  :stroke-dashoffset="lineOffset"
                                  :style="chartAnimated
                                      ? 'transition: stroke-dashoffset 1300ms cubic-bezier(0.22, 1, 0.36, 1);'
                                      : 'transition: none;'" />

                            <!-- Garis Panduan Menegak & Titik Penanda Aktif Ketika Hover -->
                            <g x-show="activePoint !== null" x-cloak style="display: none;">
                                <line :x1="activePoint ? activePoint.x : 0"
                                      :y1="activePoint ? activePoint.y : 0"
                                      :x2="activePoint ? activePoint.x : 0"
                                      y2="{{ $bookingDemandChart['baseY'] }}"
                                      stroke="#1B2A4A"
                                      stroke-opacity="0.45"
                                      stroke-width="1.25"
                                      stroke-dasharray="3 3" />
                                <circle :cx="activePoint ? activePoint.x : 0"
                                        :cy="activePoint ? activePoint.y : 0"
                                        r="7.5"
                                        fill="#6B1D2F"
                                        fill-opacity="0.16" />
                                <circle :cx="activePoint ? activePoint.x : 0"
                                        :cy="activePoint ? activePoint.y : 0"
                                        r="4.2"
                                        fill="#1B2A4A"
                                        stroke="#FFFFFF"
                                        stroke-width="2.2" />
                            </g>

                            <!-- Label Paksi-X (W1 – W14) -->
                            @foreach($bookingDemandChart['points'] as $idx => $pt)
                                <text x="{{ $pt['x'] }}"
                                      y="{{ $bookingDemandChart['baseY'] + 17 }}"
                                      text-anchor="middle"
                                      font-size="9.5"
                                      :fill="activeIndex === {{ $idx }} ? '#6B1D2F' : '#64748B'"
                                      :font-weight="activeIndex === {{ $idx }} ? '800' : '600'">{{ $pt['week'] }}</text>
                            @endforeach
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Lajur Kanan (5 Kolum pada Desktop): Grid Rekod Pelajar 2x2 Sama Tinggi dengan Kolum Kiri -->
            <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-4 h-full auto-rows-fr">
                <!-- 1. SEDANG DIPINJAM -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm h-full flex flex-col justify-between">
                    <div class="text-xs font-bold uppercase tracking-wider text-[#1B2A4A]/70">
                        {{ __('SEDANG DIPINJAM') }}
                    </div>
                    <div class="my-4 text-4xl font-black text-[#1B2A4A] leading-none">
                        {{ $activeCount }} <span class="text-lg font-bold text-slate-500">{{ __('unit') }}</span>
                    </div>
                    <div class="text-xs font-semibold text-[#6B1D2F]">
                        {{ $dueSoonCount > 0 ? $dueSoonCount . ' ' . __('perlu dihantar segera') : __('Dalam tempoh pinjaman') }}
                    </div>
                </div>

                <!-- 2. MENUNGGU KELULUSAN -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm h-full flex flex-col justify-between">
                    <div class="text-xs font-bold uppercase tracking-wider text-[#1B2A4A]/70">
                        {{ __('MENUNGGU KELULUSAN') }}
                    </div>
                    <div class="my-4 text-4xl font-black text-[#1B2A4A] leading-none">
                        {{ $pendingCount }} <span class="text-lg font-bold text-slate-500">{{ __('rekod') }}</span>
                    </div>
                    <div class="text-xs font-medium text-slate-500">
                        {{ __('Dalam semakan staf makmal') }}
                    </div>
                </div>

                <!-- 3. SELESAI DIPULANGKAN -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm h-full flex flex-col justify-between">
                    <div class="text-xs font-bold uppercase tracking-wider text-[#1B2A4A]/70">
                        {{ __('SELESAI DIPULANGKAN') }}
                    </div>
                    <div class="my-4 text-4xl font-black text-[#1B2A4A] leading-none">
                        {{ $returnedCount }} <span class="text-lg font-bold text-slate-500">{{ __('rekod') }}</span>
                    </div>
                    <div class="text-xs font-semibold text-emerald-700">
                        {{ __('Telah disahkan makmal') }}
                    </div>
                </div>

                <!-- 4. LEWAT (OVERDUE) -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm h-full flex flex-col justify-between">
                    <div class="text-xs font-bold uppercase tracking-wider text-[#1B2A4A]/70">
                        {{ __('LEWAT (OVERDUE)') }}
                    </div>
                    <div class="my-4 text-4xl font-black {{ $overdueCount > 0 ? 'text-[#6B1D2F]' : 'text-[#1B2A4A]' }} leading-none">
                        {{ $overdueCount }} <span class="text-lg font-bold text-slate-500">{{ __('unit') }}</span>
                    </div>
                    <div class="text-xs font-semibold {{ $overdueCount > 0 ? 'text-[#6B1D2F]' : 'text-slate-500' }}">
                        {{ $overdueCount > 0 ? __('Sila pulangkan segera') : __('Tiada rekod lewat') }}
                    </div>
                </div>
            </div>

        </section>

    </div>
</x-app-layout>
