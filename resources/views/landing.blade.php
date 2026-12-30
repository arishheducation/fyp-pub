<!DOCTYPE html>
<html lang="ms" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Universiti Pendidikan Sultan Idris (UPSI) | Portal Rasmi PUB &amp; STEM FSM</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        .upsi-hero-section {
            min-height: 640px;
        }
        @media (min-width: 1024px) {
            .upsi-hero-section {
                min-height: max(710px, calc(100vh - 80px));
            }
        }
        .upsi-hero-overlay {
            background: linear-gradient(
                104deg,
                rgba(11, 29, 68, 0.94) 0%,
                rgba(19, 44, 94, 0.88) 42%,
                rgba(27, 42, 74, 0.45) 72%,
                rgba(11, 29, 68, 0.18) 100%
            );
        }
        @media (max-width: 1023px) {
            .upsi-hero-overlay {
                background: linear-gradient(
                    180deg,
                    rgba(11, 29, 68, 0.92) 0%,
                    rgba(19, 44, 94, 0.86) 65%,
                    rgba(11, 29, 68, 0.80) 100%
                );
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-white text-slate-900 antialiased font-serif" x-data="{ mobileNavOpen: false }">

    <!-- 1. BAR NAVIGASI ATAS (HEADER) -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            <!-- Kiri: Susunan Logo Rasmi Tanpa Garis Pemisah Menegak -->
            <a href="{{ route('home') }}" class="flex items-center gap-4 sm:gap-5 shrink-0" aria-label="Halaman Utama UPSI">
                <img src="{{ asset('images/logos/logo-kpt.png') }}"
                     alt="Kementerian Pendidikan Tinggi (KPT)"
                     class="h-10 sm:h-12 w-auto object-contain">
                <img src="{{ asset('images/logos/logo-upsi.png') }}"
                     alt="Universiti Pendidikan Sultan Idris (UPSI)"
                     class="h-10 sm:h-12 w-auto object-contain">
                <img src="{{ asset('images/logos/logo-upsi-100.jpeg') }}"
                     alt="100 Tahun UPSI (1922–2022)"
                     class="h-9 sm:h-11 w-auto object-contain mix-blend-multiply hidden xs:block sm:block">
            </a>

            <!-- Kanan: 4 Pautan Navigasi Utama (Desktop — Tanpa Frame/Kotak, Garis Bawah Marun Aktif) -->
            <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-6 lg:gap-8">
                <a href="{{ route('home') }}"
                   aria-current="page"
                   class="relative py-2 text-sm font-bold text-[#1B2A4A] border-b-2 border-[#6B1D2F] transition-colors">
                    <span>Home</span>
                </a>

                <a href="{{ route('pub.entry') }}"
                   class="relative py-2 text-sm font-bold text-slate-700 hover:text-[#6B1D2F] border-b-2 border-transparent hover:border-[#6B1D2F]/40 transition-colors">
                    <span>PUB</span>
                </a>

                <a href="{{ route('tutorials.index') }}"
                   class="relative py-2 text-sm font-bold text-slate-700 hover:text-[#6B1D2F] border-b-2 border-transparent hover:border-[#6B1D2F]/40 transition-colors">
                    <span>Tutorial</span>
                </a>

                <a href="#info-penting"
                   class="relative py-2 text-sm font-bold text-slate-700 hover:text-[#6B1D2F] border-b-2 border-transparent hover:border-[#6B1D2F]/40 transition-colors">
                    <span>Info Penting</span>
                </a>
            </nav>

            <!-- Butang Menu Mudah Alih -->
            <button type="button"
                    @click="mobileNavOpen = !mobileNavOpen"
                    aria-label="Buka Menu Navigasi"
                    class="md:hidden p-2.5 text-slate-700 hover:text-[#6B1D2F] transition-colors cursor-pointer">
                <svg x-show="!mobileNavOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="mobileNavOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Menu Dropdown Mudah Alih -->
        <div x-show="mobileNavOpen"
             x-cloak
             x-transition
             class="md:hidden border-t border-slate-100 bg-white px-5 py-4 space-y-3 shadow-lg">
            <div>
                <a href="{{ route('home') }}"
                   aria-current="page"
                   class="inline-block pb-1 text-sm font-bold text-[#1B2A4A] border-b-2 border-[#6B1D2F]">
                    Home
                </a>
            </div>
            <div>
                <a href="{{ route('pub.entry') }}"
                   class="inline-block pb-1 text-sm font-bold text-slate-700 hover:text-[#6B1D2F] transition-colors">
                    PUB
                </a>
            </div>
            <div>
                <a href="{{ route('tutorials.index') }}"
                   class="inline-block pb-1 text-sm font-bold text-slate-700 hover:text-[#6B1D2F] transition-colors">
                    Tutorial
                </a>
            </div>
            <div>
                <a href="#info-penting"
                   @click="mobileNavOpen = false"
                   class="inline-block pb-1 text-sm font-bold text-slate-700 hover:text-[#6B1D2F] transition-colors">
                    Info Penting
                </a>
            </div>
        </div>
    </header>

    <!-- 2. BAHAGIAN BANNER UTAMA (FULL-WIDTH HERO SECTION — INSPIRASI PORTAL RASMI UPSI) -->
    <main class="flex-1">
        @php
            $heroSlides = [
                ['src' => asset('images/hero/hero-1.jpg'), 'alt' => 'Bangunan Suluh Budiman, Universiti Pendidikan Sultan Idris'],
                ['src' => asset('images/hero/hero-2.jpg'), 'alt' => 'Penerima Anugerah Dekan Universiti Pendidikan Sultan Idris'],
                ['src' => asset('images/hero/hero-3.jpg'), 'alt' => 'Istiadat Konvokesyen ke-25 UPSI'],
                ['src' => asset('images/hero/hero-4.jpg'), 'alt' => 'Pintu Gerbang Utama Universiti Pendidikan Sultan Idris'],
                ['src' => asset('images/hero/hero-5.jpg'), 'alt' => 'Dewan Tuanku Canselor UPSI'],
            ];
            $heroCount = count($heroSlides);
            $loopHeroSlides = $heroCount > 1
                ? array_merge([$heroSlides[$heroCount - 1]], $heroSlides, [$heroSlides[0]])
                : $heroSlides;

            $heritageEras = [
                ['abbr' => 'SITC', 'years' => '1922 – 1957', 'title' => 'Sultan Idris Training College', 'logo' => asset('images/logos/era-sitc.png')],
                ['abbr' => 'MPSI', 'years' => '1957 – 1987', 'title' => 'Maktab Perguruan Sultan Idris', 'logo' => asset('images/logos/era-mpsi.png')],
                ['abbr' => 'IPSI', 'years' => '1987 – 1997', 'title' => 'Institut Perguruan Sultan Idris', 'logo' => asset('images/logos/era-ipsi.png')],
                ['abbr' => 'UPSI', 'years' => '1997 – 2022', 'title' => 'Universiti Pendidikan Sultan Idris', 'logo' => asset('images/logos/era-upsi.png')],
            ];
        @endphp

        <section aria-label="Banner Utama UPSI"
                 class="relative w-full upsi-hero-section min-h-[640px] lg:min-h-[calc(100vh-80px)] flex items-start overflow-hidden bg-[#0B1D44]"
                 x-data="{
                     total: {{ $heroCount }},
                     trackIndex: {{ $heroCount > 1 ? 1 : 0 }},
                     enableTransition: true,
                     isSliding: false,
                     timer: null,
                     safetyTimer: null,
                     startAutoSlide() {
                         if (this.timer) clearInterval(this.timer);
                         if (this.total <= 1) return;
                         this.timer = setInterval(() => {
                             if (!document.hidden) {
                                 this.nextSlide(false);
                             }
                         }, 4000);
                     },
                     armSafetyReset() {
                         if (this.safetyTimer) clearTimeout(this.safetyTimer);
                         this.safetyTimer = setTimeout(() => {
                             if (this.isSliding) this.handleTransitionEnd();
                         }, 950);
                     },
                     nextSlide(resetTimer = true) {
                         if (this.total <= 1 || this.isSliding) return;
                         this.isSliding = true;
                         this.enableTransition = true;
                         this.trackIndex++;
                         this.armSafetyReset();
                         if (resetTimer) this.startAutoSlide();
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
                 x-init="startAutoSlide()">

            <!-- Carousel Latar Belakang 5 Gambar (Auto-Slide Sehala Setiap 4 Saat) -->
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
                <div class="flex w-full h-full"
                     :class="enableTransition ? 'transition-transform duration-800 ease-in-out' : 'transition-none'"
                     :style="'transform: translateX(-' + (trackIndex * 100) + '%)'"
                     @transitionend="handleTransitionEnd()">
                    @foreach($loopHeroSlides as $slide)
                        <div class="w-full h-full min-w-full shrink-0">
                            <img src="{{ $slide['src'] }}"
                                 alt="{{ $slide['alt'] }}"
                                 class="w-full h-full object-cover object-center">
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Tindihan Warna Biru Korporat Moden (Kekal Statik di Atas Semua Slaid) -->
            <div class="absolute inset-0 z-[1] upsi-hero-overlay pointer-events-none"></div>

            <!-- Garis Aksen Emas Halus di Bahagian Atas -->
            <div class="absolute top-0 inset-x-0 z-[2] h-1 bg-gradient-to-r from-[#D97706] via-[#FCD34D] to-transparent opacity-80 pointer-events-none"></div>

            <!-- Kandungan Hero Statik di Hadapan (Sebelah Kiri Atas) -->
            <div class="relative z-10 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-20 pb-16 lg:pt-[90px] lg:pb-20">
                <div class="max-w-4xl space-y-6 text-white">
                    <!-- Tajuk Utama Besar & Tebal -->
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.06] text-white uppercase drop-shadow-sm">
                        PIONEER OF<br>
                        EDUCATIONAL<br>
                        <span class="text-amber-300">EXCELLENCE</span>
                    </h1>

                    <!-- Penerangan Ringkas Rasmi -->
                    <p class="text-sm sm:text-base text-slate-200/95 leading-relaxed max-w-xl">
                        Peneraju kebitaraan pendidikan di Malaysia sejak 1922. Akses sistem pengurusan pinjaman dan pembelajaran makmal fizik <strong class="text-white">PUB (Pinjam Untuk Belajar)</strong> serta portal rasmi <strong class="text-white">Fakulti Sains dan Matematik (FSM)</strong>.
                    </p>

                    <!-- Deretan Logo Evolusi Sejarah UPSI (1922–1957, 1957–1987, 1987–1997, 1997–2022) -->
                    <div class="pt-2">
                        <div class="inline-grid grid-cols-2 sm:grid-cols-4 gap-8 sm:gap-14 md:gap-20 lg:gap-28 items-start">
                            @foreach($heritageEras as $era)
                                <div class="flex flex-col items-center text-center group"
                                     title="{{ $era['title'] }} ({{ $era['years'] }})">
                                    <img src="{{ $era['logo'] }}?v=2"
                                         alt="Logo {{ $era['abbr'] }} ({{ $era['years'] }})"
                                         class="w-[92px] h-[92px] sm:w-[102px] sm:h-[102px] object-contain drop-shadow-[0_6px_14px_rgba(0,0,0,0.45)] transition-transform duration-200 group-hover:scale-105 mb-2">
                                    <div class="text-xs sm:text-sm font-extrabold text-white tracking-wide drop-shadow-sm">{{ $era['abbr'] }}</div>
                                    <div class="text-[11px] font-semibold text-amber-200/95 mt-0.5 drop-shadow-sm">{{ $era['years'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Butang Seruan Tindak (CTA) -->
                    <div class="pt-2 flex flex-wrap sm:flex-nowrap items-center gap-3.5">
                        <a href="{{ route('pub.entry') }}"
                           class="px-6 py-3.5 rounded-xl bg-[#6B1D2F] hover:bg-[#82243A] text-white text-sm font-bold shadow-lg shadow-black/25 border border-white/15 transition-all inline-flex items-center justify-center gap-2.5 whitespace-nowrap group hover:-translate-y-0.5">
                            <span>Masuk Sistem PUB student</span>
                            <svg class="w-4 h-4 shrink-0 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>

                        <a href="{{ route('admin.login') }}"
                           class="px-6 py-3.5 rounded-xl bg-white/12 hover:bg-white/22 backdrop-blur-md text-white text-sm font-bold border border-white/30 transition-all inline-flex items-center justify-center gap-2.5 whitespace-nowrap group hover:-translate-y-0.5">
                            <span>Masuk Sistem PUB admin</span>
                            <svg class="w-4 h-4 shrink-0 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2A. SEKSYEN MENGENAL BARISAN PENTADBIR FSM (PENUH LEBAR, BERSAMBUNG TERUS DI BAWAH HERO) -->
        <section aria-label="Mengenal Barisan Pentadbir FSM"
                 class="relative w-full m-0 p-0 overflow-hidden bg-[#071835] leading-none">
            <img src="{{ asset('images/sepanduk-barisan-pentadbir-fsm-v3.jpg') }}"
                 alt="Mengenal Barisan Pentadbir Fakulti Sains dan Matematik (FSM) UPSI"
                 class="block w-full h-auto m-0 p-0">
        </section>

        <!-- 2B. SEKSYEN PENGENALAN FSM, VIDEO KORPORAT PENUH LEBAR, GALERI SLIDER & PETA LOKASI KAMPUS -->
        @php
            $landingFsmLogoUrl = null;
            foreach (['jpeg', 'jpg', 'png', 'webp', 'svg'] as $ext) {
                if (is_file(public_path("images/logos/logo-fsm.{$ext}"))) {
                    $landingFsmLogoUrl = asset("images/logos/logo-fsm.{$ext}");
                    break;
                }
            }

            $landingVideoUrl = asset('videos/faculty-intro.mp4');
            $bannerDir = public_path('images/banners');
            $matchedBannerFiles = [];
            if (is_dir($bannerDir)) {
                foreach (scandir($bannerDir) as $file) {
                    if (preg_match('/^fsm-banner-\d+\.(jpg|jpeg|png|webp)$/i', $file)) {
                        $matchedBannerFiles[] = $file;
                    }
                }
            }
            natsort($matchedBannerFiles);

            $knownBannerTitles = [
                'fsm-banner-1' => 'Faculty of Science and Mathematics — FSM UPSI — Nurturing Creative Minds',
                'fsm-banner-2' => 'Santun JKPU 2026 — Warga Fakulti Sains & Matematik UPSI',
            ];
            $landingBanners = [];
            foreach ($matchedBannerFiles as $file) {
                $base = pathinfo($file, PATHINFO_FILENAME);
                $landingBanners[] = [
                    'image' => asset("images/banners/{$file}"),
                    'title' => $knownBannerTitles[$base] ?? 'Poster & Hebahan Fakulti Sains dan Matematik UPSI',
                ];
            }
            if (empty($landingBanners)) {
                $landingBanners = [
                    ['image' => asset('images/banners/upsi_lab_1.jpg'), 'title' => 'Faculty of Science and Mathematics — FSM UPSI'],
                ];
            }

            $landingBannerCount = count($landingBanners);
            $landingLoopBanners = $landingBannerCount > 1
                ? array_merge([$landingBanners[$landingBannerCount - 1]], $landingBanners, [$landingBanners[0]])
                : $landingBanners;
            $mapsExternalUrl = 'https://www.google.com/maps/search/?api=1&query=UPSI+Kampus+Sultan+Azlan+Shah,+Proton+City,+35900+Tanjong+Malim,+Perak';
        @endphp

        <section aria-label="Pengenalan Fakulti Sains dan Matematik, Galeri & Lokasi Kampus"
                 class="bg-[#F8FAFC] border-t border-slate-200/80 py-10 lg:py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

                <!-- BARIS 1: LOGO FSM BESAR (KIRI) & TEKS PENERANGAN FSM BERSEBELAHAN (KANAN — TANPA MELILIT BAWAH LOGO) -->
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden">
                    <div class="p-6 sm:p-7 lg:p-8 flex flex-col md:flex-row items-center md:items-start gap-6 lg:gap-8">
                        @if($landingFsmLogoUrl)
                            <div class="shrink-0 flex items-center justify-center">
                                <img src="{{ $landingFsmLogoUrl }}"
                                     alt="Fakulti Sains dan Matematik (FSM) UPSI"
                                     class="w-52 sm:w-60 lg:w-72 h-auto object-contain mix-blend-multiply">
                            </div>
                        @endif

                        <div class="flex-1 min-w-0 space-y-3 text-xs sm:text-sm lg:text-[15px] leading-relaxed text-slate-600 text-justify hyphens-none">
                            <p>
                                Fakulti Sains dan Matematik (FSM) menawarkan program yang mengintegrasikan sains, matematik, pendidikan, penyelidikan, dan teknologi baharu secara lancar bagi melahirkan graduan dan pendidik yang bersedia menghadapi masa depan dengan daya ingin tahu intelektual, kecemerlangan analitik, serta minat mendalam terhadap pembelajaran sepanjang hayat.
                            </p>
                            <p>
                                Melalui pengajaran inovatif, kolaborasi antara disiplin, penerokaan saintifik, dan penglibatan dunia sebenar, FSM memperkasa pelajar untuk menterjemahkan ilmu kepada penyelesaian bermakna, memajukan pembangunan lestari, serta memberikan sumbangan berpanjangan kepada pendidikan, industri, dan masyarakat sambil membentuk masa depan melalui kecemerlangan dalam sains, teknologi, dan inovasi.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- BARIS 2: VIDEO KORPORAT FSM PENUH LEBAR KIRI KE KANAN -->
                <div class="w-full">
                    <div class="relative w-full aspect-video rounded-3xl overflow-hidden bg-slate-950 shadow-lg ring-1 ring-slate-900/10 group"
                         x-data="{ muted: true }">
                        <video x-ref="landingFacultyVideo"
                               autoplay
                               muted
                               loop
                               playsinline
                               preload="auto"
                               poster="{{ asset('images/banners/fsm-banner-1.jpg') }}"
                               class="w-full h-full object-cover">
                            <source src="{{ $landingVideoUrl }}" type="video/mp4">
                            Pelayar anda tidak menyokong tayangan video HTML5.
                        </video>

                        <button type="button"
                                @click="muted = !muted; $refs.landingFacultyVideo.muted = muted"
                                :aria-label="muted ? 'Nyahsenyap video' : 'Senyapkan video'"
                                class="absolute bottom-4 right-4 z-10 px-3 py-1.5 rounded-xl bg-slate-900/60 hover:bg-slate-900/85 text-white backdrop-blur-md border border-white/20 text-xs font-semibold flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-200 cursor-pointer">
                            <svg x-show="muted" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2" />
                            </svg>
                            <svg x-show="!muted" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                            </svg>
                            <span x-text="muted ? 'Bunyi' : 'Senyap'">Bunyi</span>
                        </button>
                    </div>
                </div>

                <!-- BARIS BAWAH: GALERI / SLIDER VISUAL FSM (KIRI — 7 KOLUM) & PETA LOKASI KAMPUS FSM (KANAN — 5 KOLUM) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-stretch">

                    <!-- Kiri: Slider Gambar Banner FSM UPSI (Auto-Slide Sehala 4 Saat + Navigasi < dan >) -->
                    <div class="lg:col-span-7 w-full flex flex-col">
                        <div class="w-full"
                             x-data="{
                                 total: {{ $landingBannerCount }},
                                 trackIndex: {{ $landingBannerCount > 1 ? 1 : 0 }},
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
                            <div class="relative w-full aspect-[992/568] rounded-2xl overflow-hidden border border-slate-200/90 shadow-md group">
                                <div class="flex w-full h-full"
                                     :class="enableTransition ? 'transition-transform duration-700 ease-in-out' : 'transition-none'"
                                     :style="'transform: translateX(-' + (trackIndex * 100) + '%)'"
                                     @transitionend="handleTransitionEnd()">
                                    @foreach($landingLoopBanners as $banner)
                                        <div class="w-full h-full min-w-full shrink-0">
                                            <img src="{{ $banner['image'] }}"
                                                 alt="{{ $banner['title'] }}"
                                                 class="w-full h-full block object-cover object-center">
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Butang Navigasi Kiri (<) -->
                                <button type="button"
                                        @click="prevSlide()"
                                        aria-label="Poster Sebelumnya"
                                        class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-slate-900/45 hover:bg-[#1B2A4A]/85 text-white backdrop-blur-md border border-white/25 flex items-center justify-center shadow-lg transition-all duration-200 cursor-pointer hover:scale-105">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>

                                <!-- Butang Navigasi Kanan (>) -->
                                <button type="button"
                                        @click="nextSlide(true)"
                                        aria-label="Poster Seterusnya"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-slate-900/45 hover:bg-[#1B2A4A]/85 text-white backdrop-blur-md border border-white/25 flex items-center justify-center shadow-lg transition-all duration-200 cursor-pointer hover:scale-105">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>

                                <!-- Penunjuk Titik Halus -->
                                <div class="absolute bottom-2.5 inset-x-0 z-20 flex items-center justify-center">
                                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-900/40 backdrop-blur-md border border-white/20">
                                        @foreach($landingBanners as $idx => $banner)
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
                    </div>

                    <!-- Kanan: Kad Peta Lokasi Kampus FSM UPSI (Google Maps + Butang Open in Maps Atas & Bawah) -->
                    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden flex flex-col justify-between h-full">
                        <div class="relative w-full flex-1 min-h-56 lg:min-h-0 rounded-t-2xl overflow-hidden bg-slate-100">
                            <iframe title="Peta Lokasi UPSI Kampus Sultan Azlan Shah"
                                    src="https://maps.google.com/maps?q=UPSI%20Kampus%20Sultan%20Azlan%20Shah%2C%20Proton%20City%2C%2035900%20Tanjong%20Malim%2C%20Perak&t=&z=15&ie=UTF8&iwloc=&output=embed"
                                    class="w-full h-full border-0"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen></iframe>

                            <!-- Butang Tindakan Open in Maps di Sudut Atas Peta -->
                            <a href="{{ $mapsExternalUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="absolute top-3 right-3 z-10 px-3 py-1.5 rounded-lg bg-white/95 hover:bg-white text-[#1B2A4A] text-[11px] font-bold shadow-md border border-slate-200/90 backdrop-blur-sm inline-flex items-center gap-1.5 transition-all hover:scale-[1.02]">
                                <span>Open in Maps</span>
                                <svg class="w-3 h-3 text-[#6B1D2F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>

                        <!-- Bar Maklumat Alamat & Butang Open in Maps di Bahagian Bawah Kad -->
                        <div class="p-4 pt-3.5 space-y-2.5 bg-slate-50/60 shrink-0">
                            <div class="text-xs text-slate-600 leading-relaxed">
                                <strong class="text-slate-900 block">Fakulti Sains dan Matematik (FSM)</strong>
                                UPSI | Kampus Sultan Azlan Shah, Proton City, 35900 Tanjong Malim, Perak
                            </div>
                            <a href="{{ $mapsExternalUrl }}"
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
        </section>
    </main>

    <!-- 3. BAHAGIAN MAKLUMAT & PAUTAN BAWAH (FOOTER SECTION — 3 KOLUM RASMI UPSI) -->
    <footer id="info-penting" class="bg-[#F3F3F1] border-t border-stone-200/90 text-slate-700 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-14">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-12">

                <!-- KOLUM 1: Address & Hubungi (4 Kolum) -->
                <div class="md:col-span-4 space-y-5 text-xs leading-relaxed">
                    <div>
                        <h2 class="text-sm font-extrabold text-[#1B2A4A] uppercase tracking-wider mb-2">Address</h2>
                        <p class="font-semibold text-slate-800">Sultan Idris Education University,</p>
                        <p class="text-slate-600">35900 Tanjong Malim, Perak</p>
                        <p class="mt-1.5 text-slate-600">
                            <span class="font-semibold text-slate-800">Tel:</span> +605 – 450 6000
                        </p>
                        <p class="text-slate-600">
                            <span class="font-semibold text-slate-800">E-mel:</span>
                            <a href="mailto:ccd@upsi.edu.my" class="text-[#1B2A4A] hover:text-[#6B1D2F] hover:underline">ccd@upsi.edu.my</a>
                        </p>
                    </div>

                    <div class="pt-3 border-t border-stone-200/80">
                        <h3 class="text-xs font-extrabold text-[#1B2A4A] uppercase tracking-wider mb-1.5">Undergraduate</h3>
                        <p class="text-slate-600">
                            <span class="font-semibold text-slate-800">Tel:</span> +605-450 7046 / 7049 / 7048 / 7072 / 7058 / 7092 / 7056
                        </p>
                        <p class="text-slate-600 mt-0.5">
                            <span class="font-semibold text-slate-800">E-mel:</span>
                            <a href="mailto:akademik@upsi.edu.my" class="text-[#1B2A4A] hover:text-[#6B1D2F] hover:underline">akademik@upsi.edu.my</a> /
                            <a href="mailto:kemasukan.bhea@upsi.edu.my" class="text-[#1B2A4A] hover:text-[#6B1D2F] hover:underline">kemasukan.bhea@upsi.edu.my</a>
                        </p>
                    </div>

                    <div class="pt-3 border-t border-stone-200/80">
                        <h3 class="text-xs font-extrabold text-[#1B2A4A] uppercase tracking-wider mb-1.5">Postgraduate</h3>
                        <p class="text-slate-600">
                            <span class="font-semibold text-slate-800">Tel:</span> +605 – 450 5480 / 5482 / 5485
                        </p>
                        <p class="text-slate-600 mt-0.5">
                            <span class="font-semibold text-slate-800">E-mel:</span>
                            <a href="mailto:ips@upsi.edu.my" class="text-[#1B2A4A] hover:text-[#6B1D2F] hover:underline">ips@upsi.edu.my</a> /
                            <a href="mailto:admission.ips@upsi.edu.my" class="text-[#1B2A4A] hover:text-[#6B1D2F] hover:underline">admission.ips@upsi.edu.my</a>
                        </p>
                    </div>

                    <div class="pt-3 border-t border-stone-200/80">
                        <h3 class="text-xs font-extrabold text-[#1B2A4A] uppercase tracking-wider mb-1.5">Security Division</h3>
                        <p class="text-slate-600">
                            <span class="font-semibold text-slate-800">Tel:</span> +605 – 450 6999 / 7599 / 7999
                        </p>
                    </div>
                </div>

                <!-- KOLUM 2: Quick Links & Mall (5 Kolum) -->
                <div class="md:col-span-5 space-y-7 text-xs">
                    <!-- Quick Links (2 Sub-kolum) -->
                    <div>
                        <h2 class="text-sm font-extrabold text-[#1B2A4A] uppercase tracking-wider mb-3 pb-2 border-b border-stone-300/70">
                            Quick Links
                        </h2>
                        <ul class="grid grid-cols-2 gap-x-6 gap-y-2 text-slate-600">
                            @php
                                $quickLinks = [
                                    ['label' => 'Expert@UPSI', 'url' => 'https://expert.upsi.edu.my'],
                                    ['label' => 'LOGIN@UPSI', 'url' => 'https://login.upsi.edu.my'],
                                    ['label' => 'MyUPSI Portal', 'url' => 'https://myupsi.upsi.edu.my'],
                                    ['label' => "Staff's Email", 'url' => 'https://mail.google.com'],
                                    ['label' => 'MyGURU', 'url' => 'https://myguru.upsi.edu.my'],
                                    ['label' => 'e-Maklumbalas', 'url' => 'https://emaklumbalas.upsi.edu.my'],
                                    ['label' => '100 Pakar Runding', 'url' => 'https://www.upsi.edu.my'],
                                    ['label' => '100 Produk Inovasi Bitara', 'url' => 'https://www.upsi.edu.my'],
                                    ['label' => 'UDRep', 'url' => 'https://ir.upsi.edu.my'],
                                    ['label' => 'Library', 'url' => 'https://pustaka.upsi.edu.my'],
                                    ['label' => 'MOOC', 'url' => 'https://mooc.upsi.edu.my'],
                                    ['label' => 'i-Care', 'url' => 'https://www.upsi.edu.my'],
                                ];
                            @endphp
                            @foreach($quickLinks as $qLink)
                                <li>
                                    <a href="{{ $qLink['url'] }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="hover:text-[#6B1D2F] hover:underline transition-colors inline-flex items-center gap-1.5">
                                        <span class="w-1 h-1 rounded-full bg-stone-400 shrink-0"></span>
                                        <span>{{ $qLink['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Mall (2 Sub-kolum) -->
                    <div>
                        <h2 class="text-sm font-extrabold text-[#1B2A4A] uppercase tracking-wider mb-3 pb-2 border-b border-stone-300/70">
                            Mall
                        </h2>
                        <ul class="grid grid-cols-2 gap-x-6 gap-y-2 text-slate-600">
                            @php
                                $mallLinks = [
                                    ['label' => 'e-Payment@UPSI', 'url' => 'https://epayment.upsi.edu.my'],
                                    ['label' => 'Press Mall', 'url' => 'https://www.upsi.edu.my'],
                                    ['label' => 'Merchandise', 'url' => 'https://www.upsi.edu.my'],
                                    ['label' => 'InnoMART', 'url' => 'https://www.upsi.edu.my'],
                                    ['label' => 'Scholars Suites', 'url' => 'https://www.upsi.edu.my'],
                                    ['label' => 'Sport Bowl', 'url' => 'https://www.upsi.edu.my'],
                                    ['label' => 'Adventure Park', 'url' => 'https://www.upsi.edu.my'],
                                    ['label' => 'Glamping Park', 'url' => 'https://www.upsi.edu.my'],
                                    ['label' => 'FTVInc', 'url' => 'https://www.upsi.edu.my'],
                                ];
                            @endphp
                            @foreach($mallLinks as $mLink)
                                <li>
                                    <a href="{{ $mLink['url'] }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="hover:text-[#6B1D2F] hover:underline transition-colors inline-flex items-center gap-1.5">
                                        <span class="w-1 h-1 rounded-full bg-stone-400 shrink-0"></span>
                                        <span>{{ $mLink['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- KOLUM 3: Keep Update & GOV. Links (3 Kolum) -->
                <div class="md:col-span-3 space-y-7 text-xs">
                    <!-- Keep Update -->
                    <div>
                        <h2 class="text-sm font-extrabold text-[#1B2A4A] uppercase tracking-wider mb-3 pb-2 border-b border-stone-300/70">
                            Keep Update
                        </h2>
                        <ul class="space-y-2 text-slate-600">
                            @foreach(['Photo Gallery', 'UPSI TV', 'e-Pena', 'Buletin INSPIRASI', 'Event & Info'] as $updateItem)
                                <li>
                                    <a href="https://www.upsi.edu.my"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="hover:text-[#6B1D2F] hover:underline transition-colors inline-flex items-center gap-1.5">
                                        <span class="w-1 h-1 rounded-full bg-stone-400 shrink-0"></span>
                                        <span>{{ $updateItem }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- GOV. Links -->
                    <div>
                        <h2 class="text-sm font-extrabold text-[#1B2A4A] uppercase tracking-wider mb-3 pb-2 border-b border-stone-300/70">
                            GOV. Links
                        </h2>
                        <ul class="space-y-2 text-slate-600">
                            <li>
                                <a href="https://www.mohe.gov.my"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="hover:text-[#6B1D2F] hover:underline transition-colors inline-flex items-center gap-1.5">
                                    <span class="w-1 h-1 rounded-full bg-stone-400 shrink-0"></span>
                                    <span>KPT</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.malaysia.gov.my"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="hover:text-[#6B1D2F] hover:underline transition-colors inline-flex items-center gap-1.5">
                                    <span class="w-1 h-1 rounded-full bg-stone-400 shrink-0"></span>
                                    <span>MyGOV Portal</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('home') }}"
                                   class="hover:text-[#6B1D2F] hover:underline transition-colors inline-flex items-center gap-1.5">
                                    <span class="w-1 h-1 rounded-full bg-stone-400 shrink-0"></span>
                                    <span>Sitemap</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>

        <!-- Bar Hak Cipta Bawah -->
        <div class="border-t border-stone-200/90 bg-stone-200/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-500">
                <div>&copy; {{ date('Y') }} Universiti Pendidikan Sultan Idris (UPSI). Hak Cipta Terpelihara.</div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('pub.entry') }}" class="font-semibold text-[#1B2A4A] hover:text-[#6B1D2F] hover:underline">Sistem PUB Makmal Fizik</a>
                    <a href="https://fsmt.upsi.edu.my" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#1B2A4A] hover:text-[#6B1D2F] hover:underline">FSM UPSI</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
