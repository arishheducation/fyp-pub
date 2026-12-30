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

    <div class="w-full max-w-7xl mx-auto space-y-6 pb-8">

        <!-- 1. BAHAGIAN ATAS: TEKS SAPAAN + LOGO FSM + PENERANGAN (KIRI) & VIDEO AUTOPLAY (KANAN) -->
        <section aria-label="Sapaan & Video Korporat Fakulti Sains dan Matematik"
                 class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="p-5 sm:p-6 lg:p-7 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-7 items-start">
                <!-- Blok Teks Sapaan, Logo FSM (Float Left Padat) & Aliran Teks Penerangan di Sebelah Kiri (6 Kolum) -->
                <div class="lg:col-span-6 flex flex-col">
                    <h1 class="leading-tight">
                        <span class="block font-greeting-script text-5xl lg:text-[56px] font-bold text-slate-900 tracking-[0.06em] leading-tight">{{ $greeting }},</span>
                        <span class="block font-serif text-3xl lg:text-[42px] font-bold text-[#1B2A4A] tracking-[0.05em] leading-tight mt-1">{{ $user->name }}</span>
                    </h1>

                    <!-- Logo FSM Float-Left Rapat (Sepadan 3 Baris Teks) + Teks Penerangan Justify Padat -->
                    <div class="mt-2.5 max-w-xl text-xs lg:text-[13px] leading-snug text-slate-600 text-justify hyphens-none flow-root">
                        @if($fsmLogoUrl)
                            <img src="{{ $fsmLogoUrl }}"
                                 alt="Fakulti Sains dan Matematik (FSM) UPSI"
                                 class="float-left mr-3 mb-0 pb-0 mt-0.5 block leading-none h-15 lg:h-16 w-auto object-contain mix-blend-multiply">
                        @endif
                        <p>
                            Fakulti Sains dan Matematik (FSM) menawarkan program yang mengintegrasikan sains, matematik, pendidikan, penyelidikan, dan teknologi baharu secara lancar bagi melahirkan graduan dan pendidik yang bersedia menghadapi masa depan dengan daya ingin tahu intelektual, kecemerlangan analitik, serta minat mendalam terhadap pembelajaran sepanjang hayat.
                        </p>
                        <p class="mt-2">
                            Melalui pengajaran inovatif, kolaborasi antara disiplin, penerokaan saintifik, dan penglibatan dunia sebenar, FSM memperkasa pelajar untuk menterjemahkan ilmu kepada penyelesaian bermakna, memajukan pembangunan lestari, serta memberikan sumbangan berpanjangan kepada pendidikan, industri, dan masyarakat sambil membentuk masa depan melalui kecemerlangan dalam sains, teknologi, dan inovasi.
                        </p>
                    </div>
                </div>

                <!-- Pemain Video HTML5 Tempatan Autoplay di Sebelah Kanan (6 Kolum — Seimbang dengan Blok Kiri) -->
                <div class="lg:col-span-6 flex justify-end">
                    <div class="relative w-full aspect-video rounded-2xl overflow-hidden bg-slate-950 shadow-lg ring-1 ring-slate-900/10 group"
                         x-data="{ muted: true }">
                        <video x-ref="facultyVideo"
                               autoplay
                               muted
                               loop
                               playsinline
                               preload="auto"
                               class="w-full h-full object-cover">
                            <source src="{{ $facultyVideoUrl }}" type="video/mp4">
                            Pelayar anda tidak menyokong tayangan video HTML5.
                        </video>

                        <!-- Kawalan Audio Halus di Bucu Bawah Kanan (Muncul Ketika Hover) -->
                        <button type="button"
                                @click="muted = !muted; $refs.facultyVideo.muted = muted"
                                :aria-label="muted ? 'Nyahsenyap video' : 'Senyapkan video'"
                                class="absolute bottom-3 right-3 z-10 px-2.5 py-1.5 rounded-xl bg-slate-900/55 hover:bg-slate-900/80 text-white backdrop-blur-md border border-white/20 text-[11px] font-semibold flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-200 cursor-pointer">
                            <svg x-show="muted" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2" />
                            </svg>
                            <svg x-show="!muted" x-cloak class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                            </svg>
                            <span x-text="muted ? 'Bunyi' : 'Senyap'">Bunyi</span>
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
            $creditBadgeLabel = $creditScore >= 90 ? 'Cemerlang' : ($creditScore >= 70 ? 'Amaran' : 'Berisiko Tinggi');
            $creditBadgeClass = $creditScore >= 90
                ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                : ($creditScore >= 70
                    ? 'bg-amber-50 text-amber-700 border-amber-200'
                    : 'bg-rose-50 text-rose-700 border-rose-200');
            $studentFaculty = $user->faculty ?: ($user->department ?: 'Fakulti Sains dan Matematik');
        @endphp

        <section aria-label="Profil Pelajar, Kredit Skor & Rekod Pinjaman"
                 class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <!-- Lajur Kiri (6 Kolum): Kad Profil Pelajar + Kredit Skor & Graf Keaktifan -->
            <div class="lg:col-span-6 h-full flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <!-- Bahagian Atas: Foto Profil & 4 Baris Ringkas -->
                <div class="flex items-center gap-4">
                    @if($user->profile_photo)
                        <img src="{{ asset($user->profile_photo) }}"
                             alt="{{ $user->name }}"
                             class="w-24 h-24 rounded-xl object-cover object-top shrink-0 border border-slate-200">
                    @else
                        <div class="w-24 h-24 rounded-xl bg-[#1B2A4A] text-white flex items-center justify-center font-bold text-2xl shrink-0">
                            {{ $user->initials }}
                        </div>
                    @endif

                    <div class="min-w-0 flex-1 space-y-1">
                        <div class="text-base sm:text-lg font-extrabold text-[#1B2A4A] leading-snug truncate">
                            {{ $user->name }}
                        </div>
                        <div class="text-xs font-bold text-[#6B1D2F] tracking-wide">
                            {{ $user->matric_no }}
                        </div>
                        <div class="text-xs text-slate-600 truncate">
                            {{ $user->email }}
                        </div>
                        <div class="text-xs text-slate-500 truncate">
                            {{ $studentFaculty }}
                        </div>
                    </div>
                </div>

                <!-- Garis Pemisah Nipis -->
                <div class="border-t border-slate-100 my-5"></div>

                <!-- Bahagian Bawah: Kredit Skor (Tengah di Kiri) + Graf Keaktifan Pelajar (Kanan) -->
                <div class="flex flex-col sm:flex-row items-center gap-6 flex-1">
                    <!-- Kiri: Bulatan Kredit Skor + Badge Status (Tepat di Tengah Ruang Kiri + Animasi Masuk) -->
                    <div class="flex-1 flex flex-col items-center justify-center"
                         x-data="{
                             targetScore: {{ $creditScore }},
                             displayScore: {{ $creditScore }},
                             circumference: {{ number_format($ringCircumference, 2, '.', '') }},
                             dashOffset: {{ number_format($ringOffset, 2, '.', '') }},
                             ringAnimated: false,
                             rafId: null,
                             cubicOut(t) {
                                 // Padanan halus cubic-bezier(0.22, 1, 0.36, 1)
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
                        <div class="relative w-32 h-32 flex items-center justify-center">
                            <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100" aria-hidden="true">
                                <circle cx="50" cy="50" r="42" stroke="#E2E8F0" stroke-width="8" fill="transparent" />
                                <circle cx="50" cy="50" r="42"
                                        stroke="{{ $ringStrokeColor }}"
                                        stroke-width="8"
                                        stroke-linecap="round"
                                        stroke-dasharray="{{ number_format($ringCircumference, 2, '.', '') }}"
                                        stroke-dashoffset="{{ number_format($ringOffset, 2, '.', '') }}"
                                        :stroke-dashoffset="dashOffset"
                                        :style="ringAnimated ? 'transition: stroke-dashoffset 1250ms cubic-bezier(0.22, 1, 0.36, 1);' : 'transition: none;'"
                                        fill="transparent" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                <span class="text-2xl font-black text-slate-900 leading-none tabular-nums"
                                      x-text="displayScore + '%'">{{ $creditScore }}%</span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">KREDIT</span>
                            </div>
                        </div>

                        <span class="mt-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $creditBadgeClass }}">
                            {{ $creditBadgeLabel }}
                        </span>
                    </div>

                    <!-- Kanan: Graf Ringkas Keaktifan Pelajar (SVG Ringan) -->
                    <div class="w-full sm:w-[58%] shrink-0 rounded-xl border border-slate-100 bg-slate-50/70 p-4">
                        <div class="flex items-baseline justify-between gap-2 mb-3">
                            <div class="text-xs font-extrabold text-[#1B2A4A] tracking-tight">
                                Keaktifan Pelajar
                            </div>
                            <span class="text-[11px] font-semibold text-[#6B1D2F]">
                                {{ $activityTotal }} aktiviti · 6 minggu
                            </span>
                        </div>

                        @php
                            $chartWidth = 240;
                            $chartHeight = 94;
                            $barAreaHeight = 64;
                            $topOffset = 14;
                            $barWidth = 22;
                            $slotWidth = $chartWidth / max(1, count($activityWeeks));
                        @endphp

                        <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}"
                             class="w-full h-24 overflow-visible"
                             role="img"
                             aria-label="Graf Keaktifan Pelajar 6 minggu terkini">
                            <!-- Garis panduan mendatar halus -->
                            <line x1="0" y1="{{ $topOffset }}" x2="{{ $chartWidth }}" y2="{{ $topOffset }}" stroke="#E2E8F0" stroke-width="1" stroke-dasharray="3 3" />
                            <line x1="0" y1="{{ $topOffset + ($barAreaHeight / 2) }}" x2="{{ $chartWidth }}" y2="{{ $topOffset + ($barAreaHeight / 2) }}" stroke="#E2E8F0" stroke-width="1" stroke-dasharray="3 3" />
                            <line x1="0" y1="{{ $topOffset + $barAreaHeight }}" x2="{{ $chartWidth }}" y2="{{ $topOffset + $barAreaHeight }}" stroke="#CBD5E1" stroke-width="1" />

                            @foreach($activityWeeks as $idx => $wk)
                                @php
                                    $barH = $wk['count'] > 0
                                        ? max(10, round(($wk['count'] / $activityMax) * $barAreaHeight))
                                        : 4;
                                    $barX = round(($idx * $slotWidth) + (($slotWidth - $barWidth) / 2));
                                    $barY = $topOffset + $barAreaHeight - $barH;
                                    $centerX = round($barX + ($barWidth / 2));
                                    $barFill = $wk['is_current'] ? '#6B1D2F' : ($wk['count'] > 0 ? '#1B2A4A' : '#CBD5E1');
                                @endphp
                                <g>
                                    @if($wk['count'] > 0)
                                        <text x="{{ $centerX }}"
                                              y="{{ $barY - 4 }}"
                                              text-anchor="middle"
                                              fill="{{ $wk['is_current'] ? '#6B1D2F' : '#1B2A4A' }}"
                                              font-size="9"
                                              font-weight="700">{{ $wk['count'] }}</text>
                                    @endif
                                    <rect x="{{ $barX }}"
                                          y="{{ $barY }}"
                                          width="{{ $barWidth }}"
                                          height="{{ $barH }}"
                                          rx="5"
                                          fill="{{ $barFill }}">
                                        <title>{{ $wk['label'] }} ({{ $wk['range'] }}): {{ $wk['count'] }} aktiviti</title>
                                    </rect>
                                    <text x="{{ $centerX }}"
                                          y="{{ $topOffset + $barAreaHeight + 13 }}"
                                          text-anchor="middle"
                                          fill="{{ $wk['is_current'] ? '#6B1D2F' : '#64748B' }}"
                                          font-size="9"
                                          font-weight="{{ $wk['is_current'] ? '700' : '600' }}">{{ $wk['label'] }}</text>
                                </g>
                            @endforeach
                        </svg>

                        <div class="mt-2 flex items-center justify-between text-[10px] text-slate-500">
                            <span>Log masuk, pinjaman &amp; temu janji</span>
                            <span class="font-semibold text-[#6B1D2F]">Minggu ini</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lajur Kanan (6 Kolum): Grid Rekod Pelajar 2x2 Sama Tinggi dengan Kolum Kiri -->
            <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4 h-full auto-rows-fr">
                <!-- 1. SEDANG DIPINJAM -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm h-full flex flex-col justify-between">
                    <div class="text-xs font-bold uppercase tracking-wider text-[#1B2A4A]/70">
                        SEDANG DIPINJAM
                    </div>
                    <div class="my-4 text-4xl font-black text-[#1B2A4A] leading-none">
                        {{ $activeCount }} <span class="text-lg font-bold text-slate-500">unit</span>
                    </div>
                    <div class="text-xs font-semibold text-[#6B1D2F]">
                        {{ $dueSoonCount > 0 ? $dueSoonCount . ' perlu dihantar segera' : 'Dalam tempoh pinjaman' }}
                    </div>
                </div>

                <!-- 2. MENUNGGU KELULUSAN -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm h-full flex flex-col justify-between">
                    <div class="text-xs font-bold uppercase tracking-wider text-[#1B2A4A]/70">
                        MENUNGGU KELULUSAN
                    </div>
                    <div class="my-4 text-4xl font-black text-[#1B2A4A] leading-none">
                        {{ $pendingCount }} <span class="text-lg font-bold text-slate-500">rekod</span>
                    </div>
                    <div class="text-xs font-medium text-slate-500">
                        Dalam semakan staf makmal
                    </div>
                </div>

                <!-- 3. SELESAI DIPULANGKAN -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm h-full flex flex-col justify-between">
                    <div class="text-xs font-bold uppercase tracking-wider text-[#1B2A4A]/70">
                        SELESAI DIPULANGKAN
                    </div>
                    <div class="my-4 text-4xl font-black text-[#1B2A4A] leading-none">
                        {{ $returnedCount }} <span class="text-lg font-bold text-slate-500">rekod</span>
                    </div>
                    <div class="text-xs font-semibold text-emerald-700">
                        Telah disahkan makmal
                    </div>
                </div>

                <!-- 4. LEWAT (OVERDUE) -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm h-full flex flex-col justify-between">
                    <div class="text-xs font-bold uppercase tracking-wider text-[#1B2A4A]/70">
                        LEWAT (OVERDUE)
                    </div>
                    <div class="my-4 text-4xl font-black {{ $overdueCount > 0 ? 'text-[#6B1D2F]' : 'text-[#1B2A4A]' }} leading-none">
                        {{ $overdueCount }} <span class="text-lg font-bold text-slate-500">unit</span>
                    </div>
                    <div class="text-xs font-semibold {{ $overdueCount > 0 ? 'text-[#6B1D2F]' : 'text-slate-500' }}">
                        {{ $overdueCount > 0 ? 'Sila pulangkan segera' : 'Tiada rekod lewat' }}
                    </div>
                </div>
            </div>

        </section>

    </div>
</x-app-layout>
