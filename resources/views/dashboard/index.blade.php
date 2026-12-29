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

        <!-- 2. BAHAGIAN BAWAH SEIMBANG: SLIDER GAMBAR (~1.5CM LEBIH KOMPAK) & PETA LOKASI SAMA TINGGI -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-stretch">

            <!-- Slider Gambar Gelongsor Automatik 4 Saat (7 Kolum — Gelung Sehala Tanpa Rewind) -->
            @php
                $bannerCount = count($facultyBanners);
                $loopBanners = $bannerCount > 1
                    ? array_merge([$facultyBanners[$bannerCount - 1]], $facultyBanners, [$facultyBanners[0]])
                    : $facultyBanners;
            @endphp
            <section aria-label="Poster & Hebahan Fakulti Sains dan Matematik" class="lg:col-span-7 w-full flex flex-col">
                <div class="w-full"
                     x-data="{
                         total: {{ $bannerCount }},
                         trackIndex: {{ $bannerCount > 1 ? 1 : 0 }},
                         enableTransition: true,
                         isSliding: false,
                         paused: false,
                         timer: null,
                         safetyTimer: null,
                         get activeSlide() {
                             if (this.total <= 1) return 0;
                             return (this.trackIndex - 1 + this.total) % this.total;
                         },
                         startAutoSlide() {
                             if (this.timer) clearInterval(this.timer);
                             if (this.total <= 1) return;
                             this.timer = setInterval(() => {
                                 if (!this.paused && !document.hidden) {
                                     this.nextSlide(false);
                                 }
                             }, 4000);
                         },
                         armSafetyReset() {
                             if (this.safetyTimer) clearTimeout(this.safetyTimer);
                             this.safetyTimer = setTimeout(() => {
                                 if (this.isSliding) this.handleTransitionEnd();
                             }, 800);
                         },
                         nextSlide(resetTimer = true) {
                             if (this.total <= 1 || this.isSliding) return;
                             this.isSliding = true;
                             this.enableTransition = true;
                             this.trackIndex++;
                             this.armSafetyReset();
                             if (resetTimer) this.startAutoSlide();
                         },
                         prevSlide() {
                             if (this.total <= 1 || this.isSliding) return;
                             this.isSliding = true;
                             this.enableTransition = true;
                             this.trackIndex--;
                             this.armSafetyReset();
                             this.startAutoSlide();
                         },
                         goTo(idx) {
                             if (this.total <= 1 || this.isSliding) return;
                             this.enableTransition = true;
                             this.trackIndex = idx + 1;
                             this.startAutoSlide();
                         },
                         handleTransitionEnd() {
                             if (this.safetyTimer) {
                                 clearTimeout(this.safetyTimer);
                                 this.safetyTimer = null;
                             }
                             this.isSliding = false;
                             if (this.total <= 1) return;
                             if (this.trackIndex >= this.total + 1) {
                                 this.enableTransition = false;
                                 this.trackIndex = 1;
                                 this.$nextTick(() => {
                                     requestAnimationFrame(() => {
                                         requestAnimationFrame(() => {
                                             this.enableTransition = true;
                                         });
                                     });
                                 });
                             } else if (this.trackIndex <= 0) {
                                 this.enableTransition = false;
                                 this.trackIndex = this.total;
                                 this.$nextTick(() => {
                                     requestAnimationFrame(() => {
                                         requestAnimationFrame(() => {
                                             this.enableTransition = true;
                                         });
                                     });
                                 });
                             }
                         }
                     }"
                     x-init="startAutoSlide()"
                     @mouseenter="paused = true"
                     @mouseleave="paused = false">

                    <!-- Bingkai Slider Mengikut Nisbah Asal Gambar (Edge-to-Edge Tanpa Jalur Hitam) -->
                    <div class="relative w-full aspect-[992/568] rounded-2xl overflow-hidden border border-slate-200/90 shadow-md group">
                        <!-- Sliding Poster Track (Seamless Infinite Unidirectional Loop) -->
                        <div class="flex w-full h-full"
                             :class="enableTransition ? 'transition-transform duration-700 ease-in-out' : 'transition-none'"
                             :style="'transform: translateX(-' + (trackIndex * 100) + '%)'"
                             @transitionend="handleTransitionEnd()">
                            @foreach($loopBanners as $banner)
                                <div class="w-full h-full min-w-full shrink-0">
                                    <img src="{{ $banner['image'] }}"
                                         alt="{{ $banner['title'] }}"
                                         class="w-full h-full block object-cover object-center">
                                </div>
                            @endforeach
                        </div>

                        <!-- Butang Navigasi Kiri -->
                        <button type="button"
                                @click="prevSlide()"
                                aria-label="Poster Sebelumnya"
                                class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-slate-900/45 hover:bg-[#1B2A4A]/85 text-white backdrop-blur-md border border-white/25 flex items-center justify-center shadow-lg transition-all duration-200 cursor-pointer hover:scale-105">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>

                        <!-- Butang Navigasi Kanan -->
                        <button type="button"
                                @click="nextSlide(true)"
                                aria-label="Poster Seterusnya"
                                class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-slate-900/45 hover:bg-[#1B2A4A]/85 text-white backdrop-blur-md border border-white/25 flex items-center justify-center shadow-lg transition-all duration-200 cursor-pointer hover:scale-105">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>

                        <!-- Penunjuk Titik Halus di Bahagian Bawah Bingkai Supaya Garis Bawah Selari Tepat dengan Kad Peta -->
                        <div class="absolute bottom-2.5 inset-x-0 z-20 flex items-center justify-center">
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-900/40 backdrop-blur-md border border-white/20">
                                @foreach($facultyBanners as $idx => $banner)
                                    <button type="button"
                                            @click="goTo({{ $idx }})"
                                            aria-label="Papar poster {{ $idx + 1 }}"
                                            class="h-1.5 rounded-full transition-all duration-300 cursor-pointer"
                                            :class="activeSlide === {{ $idx }} ? 'w-6 bg-[#FF6B4A]' : 'w-1.5 bg-white/65 hover:bg-white'"></button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Kad Peta Lokasi Interaktif Google Maps Selari & Sama Tinggi (5 Kolum — Penjuru Kanan Bawah) -->
            <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden flex flex-col justify-between h-full">
                <!-- Google Maps Embed Interaktif Terus dari Bahagian Paling Atas Kad -->
                <div class="relative w-full flex-1 min-h-56 lg:min-h-0 rounded-t-2xl overflow-hidden bg-slate-100">
                    <iframe title="Peta Lokasi UPSI Kampus Sultan Azlan Shah"
                            src="https://maps.google.com/maps?q=UPSI%20Kampus%20Sultan%20Azlan%20Shah%2C%20Proton%20City%2C%2035900%20Tanjong%20Malim%2C%20Perak&t=&z=15&ie=UTF8&iwloc=&output=embed"
                            class="w-full h-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen></iframe>
                </div>

                <!-- Alamat Ringkas & Butang Open in Maps -->
                <div class="p-4 pt-3.5 space-y-2.5 bg-slate-50/60 shrink-0">
                    <div class="text-xs text-slate-600 leading-relaxed">
                        <strong class="text-slate-900 block">Fakulti Sains dan Matematik (FSM)</strong>
                        UPSI | Kampus Sultan Azlan Shah, Proton City, 35900 Tanjong Malim, Perak
                    </div>
                    <a href="https://www.google.com/maps/search/?api=1&query=UPSI+Kampus+Sultan+Azlan+Shah,+Proton+City,+35900+Tanjong+Malim,+Perak"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="w-full py-2.5 px-4 rounded-xl bg-[#1B2A4A] hover:bg-[#24365D] text-white text-xs font-bold shadow-xs hover:shadow-md transition-all flex items-center justify-center gap-2 group">
                        <span>Open in Maps</span>
                        <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </div>
            </div>

        </div>

    </div>
</x-app-layout>
