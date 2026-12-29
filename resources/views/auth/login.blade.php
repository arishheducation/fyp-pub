<!DOCTYPE html>
<html lang="ms" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Masuk | Sistem Pengurusan Makmal Fizik (PUB) - UPSI</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    
    <!-- Vite CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        [x-cloak] { display: none !important; }
        .hero-banner-overlay {
            background: linear-gradient(135deg, rgba(27, 42, 74, 0.90) 0%, rgba(107, 29, 47, 0.85) 100%);
        }
    </style>
</head>
<body class="h-full flex items-center justify-center p-4 sm:p-6 lg:p-8 font-serif bg-slate-100/90 antialiased" 
      x-data="{ 
        showPassword: false,
        helpModalOpen: false,
        mydigitalModalOpen: {{ request()->boolean('mydigitalid') || $errors->has('mydigital_identity') ? 'true' : 'false' }},
        mydigitalVerifying: false,
        mydigitalGuideOpen: false,
        mydigitalIdentity: '{{ old('mydigital_identity', '') }}',
        qrSecondsLeft: 120,
        qrTimer: null,
        qrNonce: Date.now(),
        get formattedQrCountdown() {
            const mins = String(Math.floor(this.qrSecondsLeft / 60)).padStart(2, '0');
            const secs = String(this.qrSecondsLeft % 60).padStart(2, '0');
            return `${mins}:${secs}`;
        },
        startQrCountdown() {
            if (this.qrTimer) clearInterval(this.qrTimer);
            this.qrSecondsLeft = 120;
            this.qrTimer = setInterval(() => {
                if (this.qrSecondsLeft > 0) {
                    this.qrSecondsLeft--;
                } else {
                    clearInterval(this.qrTimer);
                    this.qrTimer = null;
                }
            }, 1000);
        },
        openMyDigitalModal() {
            this.mydigitalModalOpen = true;
            this.mydigitalGuideOpen = false;
            this.mydigitalVerifying = false;
            this.qrNonce = Date.now();
            this.startQrCountdown();
        },
        closeMyDigitalModal() {
            if (this.mydigitalVerifying) return;
            this.mydigitalModalOpen = false;
            if (this.qrTimer) {
                clearInterval(this.qrTimer);
                this.qrTimer = null;
            }
        },
        refreshMyDigitalQr() {
            this.qrNonce = Date.now();
            this.startQrCountdown();
        },
        username: '{{ old('username', '') }}',
        password: '',
        fillCredentials(user, pass) {
            this.username = user;
            this.password = pass;
        },
        authenticateMyDigital(identityVal) {
            if (!identityVal || !identityVal.trim() || this.qrSecondsLeft <= 0) return;
            this.mydigitalIdentity = identityVal.trim();
            this.mydigitalVerifying = true;
            if (this.qrTimer) {
                clearInterval(this.qrTimer);
                this.qrTimer = null;
            }
            this.$nextTick(() => {
                setTimeout(() => {
                    this.$refs.mydigitalAuthForm.submit();
                }, 450);
            });
        },
        currentSlide: 0,
        totalSlides: 3,
        slideTimer: null,
        initSlider() {
            this.slideTimer = setInterval(() => {
                this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
            }, 4500);
            if (this.mydigitalModalOpen) {
                this.startQrCountdown();
            }
        },
        goToSlide(index) {
            this.currentSlide = index;
            if (this.slideTimer) {
                clearInterval(this.slideTimer);
            }
            this.initSlider();
        }
      }"
      x-init="initSlider()">

    <!-- Container Card (Split Screen - matches screenshot) -->
    <div class="w-full max-w-6xl h-auto min-h-[640px] bg-white rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden grid grid-cols-1 lg:grid-cols-12 transition-all">
        
        <!-- SISI KIRI: Banner Visual Laboratorium UPSI -->
        <div class="lg:col-span-6 relative overflow-hidden flex flex-col justify-between p-8 sm:p-12 text-white">
            <!-- Background Image Slideshow (3 Different Physics Lab Photos with Smooth Crossfade) -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <img src="/images/banners/upsi_lab_1.jpg" 
                     alt="Makmal Fizik FSM UPSI 1" 
                     class="absolute inset-0 w-full h-full object-cover object-center transition-all duration-1000 ease-in-out filter brightness-90"
                     :class="currentSlide === 0 ? 'opacity-100 scale-105' : 'opacity-0 scale-100'">
                <img src="/images/banners/upsi_lab_2.jpg" 
                     alt="Makmal Fizik FSM UPSI 2" 
                     class="absolute inset-0 w-full h-full object-cover object-center transition-all duration-1000 ease-in-out filter brightness-90"
                     :class="currentSlide === 1 ? 'opacity-100 scale-105' : 'opacity-0 scale-100'">
                <img src="/images/banners/upsi_lab_3.jpg" 
                     alt="Makmal Fizik FSM UPSI 3" 
                     class="absolute inset-0 w-full h-full object-cover object-center transition-all duration-1000 ease-in-out filter brightness-90"
                     :class="currentSlide === 2 ? 'opacity-100 scale-105' : 'opacity-0 scale-100'">
            </div>
            
            <!-- Dark Slate/Teal Gradient Overlay -->
            <div class="absolute inset-0 hero-banner-overlay backdrop-blur-[1px]"></div>

            <!-- Top Header: Official UPSI Branding -->
            <div class="relative z-10 flex items-center gap-4">
                <img src="/images/logo_upsi.png" 
                     alt="Logo Rasmi UPSI" 
                     class="w-16 h-16 object-contain drop-shadow-md shrink-0">
                <div>
                    <div class="text-sm font-bold tracking-wider uppercase text-white/95">Universiti Pendidikan Sultan Idris</div>
                    <div class="text-xs text-slate-300 font-medium mt-0.5">Universiti No. 1 Pendidikan</div>
                </div>
            </div>

            <!-- Center Content: Headline & Subheading -->
            <div class="relative z-10 my-auto py-10 space-y-4">
                <div class="text-xs font-bold text-slate-300 tracking-wider uppercase">
                    MAKMAL FIZIK FSM UPSI
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-[1.1] uppercase">
                    BELAJAR<br>
                    PINJAM<br>
                    TEROKA
                </h1>
                <p class="text-sm sm:text-base text-slate-200 max-w-md font-normal leading-relaxed pt-1">
                    Akses inventori makmal dan panduan mikro di satu tempat yang mudah.
                </p>
            </div>

            <!-- Bottom: Carousel Indicators -->
            <div class="relative z-10 flex items-center gap-2">
                <button type="button" 
                        @click="goToSlide(0)" 
                        class="h-2 rounded-full transition-all duration-300 focus:outline-none cursor-pointer"
                        :class="currentSlide === 0 ? 'w-7 bg-[#FF6B4A]' : 'w-2 bg-white/40 hover:bg-white/70'"
                        aria-label="Slide 1"></button>
                <button type="button" 
                        @click="goToSlide(1)" 
                        class="h-2 rounded-full transition-all duration-300 focus:outline-none cursor-pointer"
                        :class="currentSlide === 1 ? 'w-7 bg-[#FF6B4A]' : 'w-2 bg-white/40 hover:bg-white/70'"
                        aria-label="Slide 2"></button>
                <button type="button" 
                        @click="goToSlide(2)" 
                        class="h-2 rounded-full transition-all duration-300 focus:outline-none cursor-pointer"
                        :class="currentSlide === 2 ? 'w-7 bg-[#FF6B4A]' : 'w-2 bg-white/40 hover:bg-white/70'"
                        aria-label="Slide 3"></button>
            </div>
        </div>

        <!-- SISI KANAN: Form Login -->
        <div class="lg:col-span-6 px-8 pt-6 pb-7 sm:px-11 sm:pt-8 sm:pb-8 lg:px-12 lg:pt-9 lg:pb-8 flex flex-col justify-between bg-white">
            
            <div>
                <!-- Subtitle / Title -->
                <div class="space-y-1 mb-5">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#FF6B4A]">
                        Selamat Datang
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Sistem Pengurusan Makmal Fizik
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500">
                        Log masuk menggunakan akaun UPSI anda.
                    </p>
                </div>

                <!-- Flash Errors / Messages -->
                @if($errors->any())
                    <div class="mb-4 p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-700 font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if(session('info'))
                    <div class="mb-4 p-3.5 bg-sky-50 border border-sky-200 rounded-xl text-xs text-sky-800 font-medium">
                        {{ session('info') }}
                    </div>
                @endif

                <!-- Login Form -->
                <form action="{{ route('login.post') }}" method="POST" class="space-y-3.5">
                    @csrf

                    <!-- Field Nombor Matrik -->
                    <div>
                        <label for="username" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Nombor Matrik
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <input type="text" 
                                   id="username" 
                                   name="username" 
                                   x-model="username" 
                                   placeholder="D20231106469" 
                                   required 
                                   class="w-full pl-10 pr-4 py-3 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] transition-all">
                        </div>
                    </div>

                    <!-- Field Kata Laluan -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-semibold text-slate-700">
                                Kata Laluan
                            </label>
                            <a href="#" class="text-xs font-semibold text-[#6B1D2F] hover:text-[#4A0E17] hover:underline">
                                Lupa kata laluan?
                            </a>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input :type="showPassword ? 'text' : 'password'" 
                                   id="password" 
                                   name="password" 
                                   x-model="password" 
                                   placeholder="Masukkan kata laluan" 
                                   required 
                                   class="w-full pl-10 pr-10 py-3 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] transition-all">
                            <button type="button" 
                                    @click="showPassword = !showPassword" 
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Log Masuk Button (matches screenshot 3) -->
                    <button type="submit" 
                            class="w-full py-3 px-4 bg-[#1B2A4A] hover:bg-[#24365D] text-white text-sm font-bold rounded-xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 group cursor-pointer">
                        <span>Log Masuk</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </form>

                <!-- Pemisah Ringkas "atau" -->
                <div class="relative flex items-center justify-center my-3.5">
                    <div class="w-full border-t border-slate-200/90"></div>
                    <span class="bg-white px-3 text-[11px] font-medium text-slate-400 tracking-wide">
                        atau
                    </span>
                </div>

                <!-- Butang Log Masuk dengan MyDigital ID (Menggunakan Gambar Rasmi Tempatan) -->
                <button type="button"
                        @click="openMyDigitalModal()"
                        aria-label="Log Masuk dengan MyDigital ID"
                        class="w-full py-2.5 px-4 bg-white hover:bg-slate-50/90 border border-slate-200/90 hover:border-[#1B2A4A]/35 rounded-xl shadow-2xs hover:shadow-md transition-all duration-200 flex items-center justify-center group cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]/20">
                    <img src="{{ asset('images/mydigital-id.png') }}"
                         alt="Log Masuk dengan MyDigital ID"
                         class="h-11 sm:h-12 w-auto object-contain mix-blend-multiply group-hover:scale-[1.03] transition-transform duration-200">
                </button>

                <!-- AKAUN DEMO BOX -->
                @php
                    $demoUsers = $demoUsers ?? \App\Models\User::orderByRaw("CASE role WHEN 'admin' THEN 0 WHEN 'student' THEN 1 ELSE 2 END, id ASC")->get();
                @endphp
                <div class="mt-5 pt-4 border-t border-slate-100">
                    <div class="flex items-center justify-between mb-2">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Akaun Demo <span class="text-slate-400 font-normal lowercase">(klik untuk isi pantas)</span>
                        </div>
                        <span class="text-[10px] text-slate-400 font-medium font-mono">
                            {{ $demoUsers->count() }} Akaun
                        </span>
                    </div>

                    <!-- Grid Layout Demo Cards (Scrollable container to prevent vertical overflow) -->
                    <div class="max-h-56 overflow-y-auto pr-1">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @foreach($demoUsers as $demoUser)
                                <button type="button" 
                                        @click="fillCredentials('{{ $demoUser->username }}', '1')"
                                        :class="(username === '{{ $demoUser->username }}') ? 'ring-2 ring-[#6B1D2F] bg-rose-50/50 border-[#6B1D2F]/60 shadow-xs' : 'bg-slate-50 hover:bg-white border-slate-200/80 hover:border-slate-300 hover:shadow-2xs'"
                                        class="col-span-1 p-2.5 rounded-xl border text-left transition-all duration-150 flex flex-col justify-between group cursor-pointer">
                                    
                                    <div class="flex items-center justify-between gap-1.5 w-full">
                                        <!-- User Info: Avatar + Name -->
                                        <div class="flex items-center gap-2 min-w-0">
                                            <div class="w-6 h-6 rounded-lg {{ $demoUser->isAdmin() ? 'bg-[#1B2A4A]' : 'bg-[#24365D]' }} text-white flex items-center justify-center font-bold text-[10px] shrink-0 shadow-2xs overflow-hidden">
                                                @if($demoUser->profile_photo)
                                                    <img src="{{ asset($demoUser->profile_photo) }}" alt="{{ $demoUser->name }}" class="w-full h-full object-cover object-top">
                                                @else
                                                    {{ $demoUser->initials }}
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <div class="text-xs font-bold text-slate-900 truncate group-hover:text-[#6B1D2F] flex items-center gap-1.5">
                                                    <span>{{ $demoUser->name }}</span>
                                                    @if($demoUser->isAdmin())
                                                        <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase tracking-wider bg-[#1B2A4A] text-white shrink-0">
                                                            Admin
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Badge Role / Credit Score -->
                                        @if($demoUser->isAdmin())
                                            <span class="text-[9px] text-slate-400 hidden xl:inline shrink-0 font-medium truncate max-w-[90px]" title="{{ $demoUser->department }}">
                                                {{ $demoUser->username === 'cikmazlan' ? 'PPS C5' : 'Penyelaras' }}
                                            </span>
                                        @else
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold font-mono shrink-0 {{ $demoUser->credit_status['bg'] }}">
                                                Skor {{ $demoUser->credit_score }}
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Bottom Row: Credentials & Action Hint -->
                                    <div class="flex items-center justify-between mt-1.5 pt-1 border-t border-slate-200/50 text-[10px] w-full">
                                        <span class="font-mono text-slate-600 font-medium">
                                            {{ $demoUser->username }} / 1
                                        </span>
                                        <span class="text-[9px] text-[#6B1D2F] font-semibold opacity-0 group-hover:opacity-100 transition-opacity flex items-center gap-0.5">
                                            <span>Pilih</span>
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                            </svg>
                                        </span>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom: Perlukan bantuan? Hubungi penyelaras makmal (Buka Modal Pegawai) -->
            <div class="mt-5 text-center text-xs text-slate-500">
                Perlukan bantuan? <button type="button" @click="helpModalOpen = true" class="font-semibold text-slate-800 hover:text-[#6B1D2F] hover:underline cursor-pointer">Hubungi penyelaras makmal</button>
            </div>

        </div>

    </div>

    <!-- MODAL PROFIL PEGAWAI MAKMAL (SAMA PERSIS DENGAN KAD RUJUKAN) -->
    <div x-show="helpModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <!-- Backdrop Blur -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="helpModalOpen = false"></div>
        
        <!-- Kad Profil Modal Container -->
        <div class="relative bg-white rounded-3xl max-w-md w-full shadow-2xl border border-slate-200/80 overflow-hidden z-10 animate-in fade-in zoom-in-95 duration-150">
            <!-- Butang Tutup (X) di Atas Kanan -->
            <button @click="helpModalOpen = false" 
                    type="button"
                    class="absolute top-4 right-4 z-20 w-8 h-8 rounded-full bg-slate-900/10 hover:bg-slate-900/20 text-slate-700 flex items-center justify-center transition-colors cursor-pointer text-lg font-bold"
                    aria-label="Tutup">
                &times;
            </button>

            <!-- KAD PROFIL: SEKSYEN ATAS (KELABU LEMBUT / OFF-WHITE DENGAN GAMBAR PROFIL) -->
            <div class="bg-[#ECEEF0] pt-7 px-7 pb-6 border-b border-slate-200/60">
                <!-- Gambar Profil Pegawai Berbingkai (Merah & Border Hitam Tebal) -->
                <div class="w-24 h-32 rounded-2xl overflow-hidden border-2 border-slate-950 shadow-md bg-rose-600 mb-4">
                    <img src="/images/avatars/pegawai_noormazlan.png" 
                         alt="Encik Noor Mazlan Bin Mohamed" 
                         class="w-full h-full object-cover">
                </div>

                <!-- Nama & Jawatan Pegawai -->
                <h3 class="text-xl font-bold text-slate-900 tracking-tight leading-snug">
                    Encik Noor Mazlan Bin Mohamed
                </h3>
                <p class="text-sm font-medium text-slate-700 mt-1">
                    Penolong Pegawai Sains C5
                </p>
            </div>

            <!-- KAD PROFIL: SEKSYEN BAWAH (PUTIH BERSIH DENGAN MAKLUMAT HUBUNGAN) -->
            <div class="bg-white p-7 space-y-3.5 text-sm">
                <!-- Baris 1: Lokasi Fakulti -->
                <div class="flex items-center gap-3.5 text-slate-900">
                    <svg class="w-5 h-5 text-slate-900 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                    <span class="font-normal text-slate-900">Fakulti Sains Dan Matematik</span>
                </div>

                <div class="border-t border-slate-100"></div>

                <!-- Baris 2: Emel Rasmi (Warna Biru Khas seperti dalam gambar) -->
                <div class="flex items-center gap-3.5">
                    <svg class="w-5 h-5 text-slate-900 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                    </svg>
                    <a href="mailto:noormazlan@upsi.edu.my" class="text-[#2563EB] hover:underline font-normal">
                        noormazlan@upsi.edu.my
                    </a>
                </div>

                <div class="border-t border-slate-100"></div>

                <!-- Baris 3: No Telefon Rasmi -->
                <div class="flex items-center gap-3.5 text-slate-900">
                    <svg class="w-5 h-5 text-slate-900 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                    </svg>
                    <a href="tel:01548797311" class="text-slate-900 font-mono tracking-tight hover:underline">
                        015 - 4879 7311
                    </a>
                </div>
            </div>

            <!-- Footer Action Button -->
            <div class="px-7 pb-6 pt-1 bg-white">
                <button type="button" 
                        @click="helpModalOpen = false" 
                        class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL LOG MASUK MYDIGITAL ID (SUSUN ATUR RUJUKAN RASMI UPSI + FON SISTEM PUB) -->
    <div x-show="mydigitalModalOpen"
         x-cloak
         @keydown.escape.window="closeMyDigitalModal()"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 font-serif">
        <!-- Latar Belakang Kabur Separa Telus -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
             @click="closeMyDigitalModal()"></div>

        <!-- Kotak Modal Terapung (Floating Modal) -->
        <div class="relative bg-white rounded-2xl max-w-[440px] w-full px-6 sm:px-8 py-7 shadow-2xl border border-slate-200/90 overflow-hidden z-10 animate-in fade-in zoom-in-95 duration-150 font-serif text-center">
            <!-- Butang Tutup (X) -->
            <button type="button"
                    @click="closeMyDigitalModal()"
                    class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition-colors cursor-pointer text-lg font-bold"
                    aria-label="Tutup">
                &times;
            </button>

            <!-- 1. Header Logo: mydigital ID + Logo Rasmi UPSI -->
            <div class="flex items-center justify-center gap-3.5 pt-1">
                <img src="{{ asset('images/mydigital-id-wordmark.png') }}"
                     alt="mydigital ID"
                     class="h-7 sm:h-8 w-auto object-contain mix-blend-multiply shrink-0">
                <div class="h-9 w-px bg-slate-200 shrink-0"></div>
                <div class="flex items-center gap-2 text-left">
                    <img src="{{ asset('images/logo_upsi.png') }}"
                         alt="Logo Rasmi UPSI"
                         class="w-11 h-11 object-contain shrink-0">
                    <div class="leading-tight">
                        <div class="text-[10px] sm:text-[11px] font-bold tracking-wide uppercase text-[#1B2A4A]">
                            Universiti Pendidikan<br>Sultan Idris
                        </div>
                        <div class="text-[8px] font-semibold tracking-wider uppercase text-slate-500 mt-0.5">
                            Sultan Idris Education University
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Tajuk Utama -->
            <h3 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight mt-5">
                Log Masuk MyDigital ID
            </h3>

            <!-- 3. Lencana Bar Pemasa Tamat Tempoh Kod QR -->
            <div class="mt-4 w-full py-2.5 px-4 rounded-xl bg-slate-700 text-white text-xs sm:text-sm font-medium shadow-xs flex items-center justify-center gap-1.5">
                <span x-show="qrSecondsLeft > 0">Kod QR anda akan tamat dalam:</span>
                <strong x-show="qrSecondsLeft > 0" class="font-bold tracking-wide" x-text="formattedQrCountdown">02:00</strong>
                <span x-show="qrSecondsLeft <= 0" x-cloak class="text-amber-300 font-semibold">
                    Kod QR telah tamat tempoh
                </span>
            </div>

            @if($errors->has('mydigital_identity'))
                <div class="mt-3 p-2.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-700 font-medium">
                    {{ $errors->first('mydigital_identity') }}
                </div>
            @endif

            <!-- Borang Tersembunyi Pengesahan MyDigital ID -->
            <form x-ref="mydigitalAuthForm" action="{{ route('login.mydigitalid') }}" method="POST" class="hidden">
                @csrf
                <input type="hidden" name="mydigital_identity" x-model="mydigitalIdentity">
            </form>

            <!-- 4. Kod QR Utama (Besar & Jelas di Tengah) -->
            <div class="mt-5 flex justify-center">
                <div class="relative inline-flex items-center justify-center p-3 bg-white border border-slate-200/90 rounded-2xl shadow-sm">
                    <button type="button"
                            @click="authenticateMyDigital('D20231106469')"
                            :disabled="qrSecondsLeft <= 0 || mydigitalVerifying"
                            title="Klik QR untuk membuka dalam aplikasi MyDigital ID"
                            class="relative block w-52 h-52 sm:w-56 sm:h-56 rounded-lg overflow-hidden focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]/30 transition-transform duration-200"
                            :class="(qrSecondsLeft > 0 && !mydigitalVerifying) ? 'cursor-pointer hover:scale-[1.015]' : 'cursor-not-allowed'">
                        <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=280x280&ecc=M&margin=4&data=' + encodeURIComponent('{{ route('login.mydigitalid.redirect') }}?session=' + qrNonce)"
                             alt="Kod QR Log Masuk MyDigital ID"
                             class="w-full h-full object-contain transition-opacity duration-200"
                             :class="(qrSecondsLeft <= 0 || mydigitalVerifying) ? 'opacity-20 blur-[1px]' : 'opacity-100'">
                    </button>

                    <!-- Overlay Semasa Mengesahkan -->
                    <div x-show="mydigitalVerifying" x-cloak class="absolute inset-0 flex flex-col items-center justify-center bg-white/85 rounded-2xl p-4 space-y-2">
                        <svg class="w-8 h-8 text-[#1B2A4A] animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span class="text-xs font-bold text-[#1B2A4A]">Mengesahkan MyDigital ID...</span>
                    </div>

                    <!-- Overlay Kod QR Tamat Tempoh -->
                    <div x-show="qrSecondsLeft <= 0 && !mydigitalVerifying" x-cloak class="absolute inset-0 flex flex-col items-center justify-center bg-white/90 rounded-2xl p-4 space-y-2.5">
                        <p class="text-xs font-semibold text-slate-700">Sesi Kod QR tamat.</p>
                        <button type="button"
                                @click="refreshMyDigitalQr()"
                                class="px-4 py-2 rounded-xl bg-[#1B2A4A] hover:bg-[#24365D] text-white text-xs font-bold shadow-xs transition-colors cursor-pointer">
                            Jana Semula Kod QR
                        </button>
                    </div>
                </div>
            </div>

            <!-- 5. Catatan Arahan Imbasan / Pelayar Mudah Alih -->
            <div class="mt-5 space-y-1 px-1">
                <p class="text-xs sm:text-[13px] font-semibold text-slate-800 leading-relaxed">
                    <span class="text-rose-600 font-bold">*</span>
                    Jika menggunakan pelayar mudah alih, anda boleh klik QR untuk membuka dalam aplikasi MyDigital ID
                </p>
                <p class="text-[11px] sm:text-xs italic text-slate-500 leading-relaxed">
                    If using mobile browser, you can click QR to open in MyDigital ID apps
                </p>
            </div>

            <!-- Panel Panduan Ringkas (Boleh Buka/Tutup) -->
            <div x-show="mydigitalGuideOpen"
                 x-cloak
                 x-transition
                 class="mt-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 text-left text-xs text-slate-700 space-y-1.5">
                <div class="font-bold text-[#1B2A4A]">Panduan Log Masuk MyDigital ID:</div>
                <ol class="list-decimal list-inside space-y-1 text-[11px] leading-relaxed text-slate-600">
                    <li>Buka aplikasi <strong>MyDigital ID</strong> pada telefon pintar anda.</li>
                    <li>Tekan butang <strong>Imbas QR</strong> dan halakan kamera ke kod QR di atas (atau klik terus kod QR jika menggunakan pelayar mudah alih).</li>
                    <li>Sahkan identiti menggunakan biometrik/PIN untuk log masuk ke sistem PUB.</li>
                </ol>
            </div>

            <!-- 6. Pautan Bawah: Panduan & Kembali ke Halaman Utama -->
            <div class="mt-5 pt-3 border-t border-slate-100 flex flex-col items-center gap-2.5">
                <button type="button"
                        @click="mydigitalGuideOpen = !mydigitalGuideOpen"
                        class="text-xs sm:text-sm font-bold text-[#2563EB] hover:text-[#1D4ED8] hover:underline cursor-pointer">
                    Klik sini untuk Panduan/Guideline
                </button>
                <button type="button"
                        @click="closeMyDigitalModal()"
                        class="text-xs sm:text-sm font-medium text-[#2563EB] hover:text-[#1D4ED8] hover:underline cursor-pointer">
                    Kembali ke halaman utama
                </button>
            </div>
        </div>
    </div>

</body>
</html>
