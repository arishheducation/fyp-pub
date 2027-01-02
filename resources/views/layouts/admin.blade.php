<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('Konsol Pentadbir') }} | PUB Makmal Fizik UPSI</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    
    <!-- Vite CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        .sidebar-bg { background-color: #1B2A4A; }
        .sidebar-card-bg { background-color: #24365D; }
    </style>
</head>
<body class="h-full bg-[#F8FAFC] text-slate-900 antialiased flex flex-col font-serif text-base" x-data="{ mobileMenuOpen: false }">

    <div class="flex h-screen overflow-hidden">
        <!-- SIDEBAR PENTADBIR (DESKTOP) (matching Screenshot 1 & 2) -->
        <aside class="hidden lg:flex lg:flex-col w-72 sidebar-bg text-white shrink-0 justify-between select-none shadow-xl z-20">
            <!-- Top Section -->
            <div class="p-6">
                <!-- Brand Logo PUB -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3.5 group">
                    <img src="{{ asset('images/logo_upsi.png') }}" 
                         alt="Logo Rasmi UPSI" 
                         class="w-10 h-10 object-contain rounded-lg shrink-0 drop-shadow-sm group-hover:scale-105 transition-transform">
                    <div>
                        <div class="font-extrabold text-xl tracking-tight leading-none text-white">PUB</div>
                        <div class="text-[11px] tracking-wider font-semibold text-slate-200 uppercase mt-1">{{ __('Pinjam Untuk Belajar') }}</div>
                    </div>
                </a>

                <!-- PENTADBIR BADGE -->
                <div class="mt-6 bg-[#24365D] rounded-2xl p-3.5 border border-white/10 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center text-slate-200 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-slate-300 uppercase tracking-widest leading-none">{{ __('PENTADBIR') }}</div>
                        <div class="text-sm font-bold text-white mt-1 leading-tight">{{ Auth::user()->name }}</div>
                    </div>
                </div>

                <!-- Navigation Section -->
                @php
                    $adminActiveNavKey = match (true) {
                        request()->routeIs('admin.dashboard') || request()->is('admin/dashboard') => 'dashboard',
                        request()->routeIs('admin.loans.*') || request()->is('admin/pengesahan*') => 'pengesahan-pinjaman',
                        request()->routeIs('admin.inventory.*') || request()->is('admin/inventori*') => 'senarai-inventori',
                        request()->routeIs('admin.students.*') || request()->is('admin/rekod-pelajar*') => 'sejarah-pelajar',
                        request()->routeIs('admin.qrcode.*') || request()->is('admin/pusat-qr*') => 'pusat-qr',
                        request()->routeIs('admin.maintenance.*') || request()->is('admin/selenggaraan*') => 'selenggaraan-alat',
                        request()->routeIs('admin.settings.*') || request()->is('admin/tetapan*') => 'profile',
                        default => '',
                    };
                    $currentRouteName = \Illuminate\Support\Facades\Route::currentRouteName() ?? '';
                @endphp
                <div class="mt-8">
                    <div class="text-xs font-bold text-slate-300 uppercase tracking-wider px-3 mb-3.5">
                        {{ __('Pengurusan Makmal') }}
                    </div>
                    <nav id="pubAdminDesktopNav"
                         data-pub-liquid-nav="admin-desktop"
                         data-active-key="{{ $adminActiveNavKey }}"
                         data-route-name="{{ $currentRouteName }}"
                         class="relative flex flex-col gap-2">

                        <!-- Floating Liquid Glass Active Indicator (Kongsi modul sama dengan sidebar pelajar) -->
                        <div data-liquid-pill
                             aria-hidden="true"
                             class="pub-liquid-pill pub-liquid-pill--lg">
                            <div class="pub-liquid-pill-body">
                                <span class="pub-liquid-accent"></span>
                            </div>
                        </div>

                        <!-- 1. Dashboard -->
                        <a href="{{ route('admin.dashboard') }}"
                           data-nav-key="dashboard"
                           @if($adminActiveNavKey === 'dashboard') aria-current="page" @endif
                           class="pub-nav-glass-item group h-12 flex items-center gap-3.5 px-4 rounded-2xl text-base {{ $adminActiveNavKey === 'dashboard' ? 'pub-nav-ssr-active is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>{{ __('Dashboard') }}</span>
                            @if($adminActiveNavKey === 'dashboard')
                                <span class="pub-nav-ssr-accent absolute right-1.5 w-1.5 h-7 bg-[#FF6B4A] rounded-full pointer-events-none"></span>
                            @endif
                        </a>

                        <!-- 2. Pengesahan Pinjaman -->
                        <a href="{{ route('admin.loans.index') }}"
                           data-nav-key="pengesahan-pinjaman"
                           @if($adminActiveNavKey === 'pengesahan-pinjaman') aria-current="page" @endif
                           class="pub-nav-glass-item group h-12 flex items-center gap-3.5 px-4 rounded-2xl text-base {{ $adminActiveNavKey === 'pengesahan-pinjaman' ? 'pub-nav-ssr-active is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ __('Pengesahan Pinjaman') }}</span>
                            @if($adminActiveNavKey === 'pengesahan-pinjaman')
                                <span class="pub-nav-ssr-accent absolute right-1.5 w-1.5 h-7 bg-[#FF6B4A] rounded-full pointer-events-none"></span>
                            @endif
                        </a>

                        <!-- 3. Senarai Inventori -->
                        <a href="{{ route('admin.inventory.index') }}"
                           data-nav-key="senarai-inventori"
                           @if($adminActiveNavKey === 'senarai-inventori') aria-current="page" @endif
                           class="pub-nav-glass-item group h-12 flex items-center gap-3.5 px-4 rounded-2xl text-base {{ $adminActiveNavKey === 'senarai-inventori' ? 'pub-nav-ssr-active is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span>{{ __('Senarai Inventori') }}</span>
                            @if($adminActiveNavKey === 'senarai-inventori')
                                <span class="pub-nav-ssr-accent absolute right-1.5 w-1.5 h-7 bg-[#FF6B4A] rounded-full pointer-events-none"></span>
                            @endif
                        </a>

                        <!-- 4. Rekod Pelajar -->
                        <a href="{{ route('admin.students.index') }}"
                           data-nav-key="sejarah-pelajar"
                           @if($adminActiveNavKey === 'sejarah-pelajar') aria-current="page" @endif
                           class="pub-nav-glass-item group h-12 flex items-center gap-3.5 px-4 rounded-2xl text-base {{ $adminActiveNavKey === 'sejarah-pelajar' ? 'pub-nav-ssr-active is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ __('Rekod Pelajar') }}</span>
                            @if($adminActiveNavKey === 'sejarah-pelajar')
                                <span class="pub-nav-ssr-accent absolute right-1.5 w-1.5 h-7 bg-[#FF6B4A] rounded-full pointer-events-none"></span>
                            @endif
                        </a>

                        <!-- 5. Pusat Kod QR -->
                        <a href="{{ route('admin.qrcode.index') }}"
                           data-nav-key="pusat-qr"
                           @if($adminActiveNavKey === 'pusat-qr') aria-current="page" @endif
                           class="pub-nav-glass-item group h-12 flex items-center gap-3.5 px-4 rounded-2xl text-base {{ $adminActiveNavKey === 'pusat-qr' ? 'pub-nav-ssr-active is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            <span>{{ __('Pusat Kod QR') }}</span>
                            @if($adminActiveNavKey === 'pusat-qr')
                                <span class="pub-nav-ssr-accent absolute right-1.5 w-1.5 h-7 bg-[#FF6B4A] rounded-full pointer-events-none"></span>
                            @endif
                        </a>

                        <!-- 5B. Selenggaraan Alat (JF/MB-10) -->
                        <a href="{{ route('admin.maintenance.index') }}"
                           data-nav-key="selenggaraan-alat"
                           @if($adminActiveNavKey === 'selenggaraan-alat') aria-current="page" @endif
                           class="pub-nav-glass-item group h-12 flex items-center gap-3.5 px-4 rounded-2xl text-base {{ $adminActiveNavKey === 'selenggaraan-alat' ? 'pub-nav-ssr-active is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                            <span>{{ __('Selenggaraan Alat') }}</span>
                            @if($adminActiveNavKey === 'selenggaraan-alat')
                                <span class="pub-nav-ssr-accent absolute right-1.5 w-1.5 h-7 bg-[#FF6B4A] rounded-full pointer-events-none"></span>
                            @endif
                        </a>

                        <!-- 6. Profile -->
                        <a href="{{ route('admin.settings.index') }}"
                           data-nav-key="profile"
                           @if($adminActiveNavKey === 'profile') aria-current="page" @endif
                           class="pub-nav-glass-item group h-12 flex items-center gap-3.5 px-4 rounded-2xl text-base {{ $adminActiveNavKey === 'profile' ? 'pub-nav-ssr-active is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ __('Profile') }}</span>
                            @if($adminActiveNavKey === 'profile')
                                <span class="pub-nav-ssr-accent absolute right-1.5 w-1.5 h-7 bg-[#FF6B4A] rounded-full pointer-events-none"></span>
                            @endif
                        </a>
                    </nav>
                    @include('partials.liquid-nav-script')
                    <script>
                        window.pubAdminDesktopLiquidNav = window.initPubLiquidNav(document.getElementById('pubAdminDesktopNav'), 'admin-desktop');
                    </script>
                </div>
            </div>

            <!-- Bottom Section: Security Badge & Logout (matches screenshot) -->
            <div class="p-6 space-y-4">
                <!-- Green Security Badge (matches screenshot 1 & 2) -->
                <div class="bg-emerald-950/40 border border-emerald-500/30 rounded-2xl p-3 flex items-start gap-2.5 text-emerald-300">
                    <svg class="w-4 h-4 shrink-0 text-emerald-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                    <div class="text-[11px] leading-tight font-medium">
                        <strong class="font-bold text-white block">{{ __('Sesi pentadbir selamat') }}</strong>
                        {{ __('Aktiviti direkodkan untuk audit') }}
                    </div>
                </div>

                <!-- Log Keluar -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-2.5 px-3.5 py-2.5 text-sm font-semibold text-slate-300 hover:text-white hover:bg-white/10 rounded-xl w-full transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>{{ __('Log Keluar') }}</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN LAYOUT AREA -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden">
            <!-- TOP HEADER (matching Screenshot 1 & 2) -->
            <header class="h-16 sm:h-18 bg-white border-b border-slate-200/80 px-6 sm:px-10 flex items-center justify-between shrink-0 z-10 shadow-xs">
                <!-- Left: Mobile Toggle & Header Label -->
                <div class="flex items-center gap-4">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 text-slate-700 hover:text-slate-900 rounded-lg">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <div class="text-[11px] font-extrabold uppercase tracking-widest text-[#FF6B4A]">
                            ADMIN CONSOLE
                        </div>
                        <div class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">
                            Makmal Fizik UPSI
                        </div>
                    </div>
                </div>

                <!-- Right: Notification Bell & Profile -->
                <div class="flex items-center gap-5">
                    <!-- Notification Bell -->
                    <a href="{{ route('admin.loans.index') }}" class="w-11 h-11 rounded-xl border border-slate-200 flex items-center justify-center text-slate-700 hover:bg-slate-50 relative transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="absolute top-2.5 right-2.5 w-2.5 h-2.5 bg-[#FF6B4A] rounded-full ring-2 ring-white"></span>
                    </a>

                    <!-- Profile Monogram Badge (matches DH Dr. Haslinda) -->
                    <div class="flex items-center gap-3 pl-3 border-l border-slate-200">
                        @if(auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" 
                                 alt="{{ auth()->user()->name }}" 
                                 onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.svg') }}';"
                                 class="w-11 h-11 rounded-xl object-cover object-top border border-slate-200 shadow-sm">
                        @else
                            <div class="w-11 h-11 rounded-xl bg-[#1B2A4A] text-white flex items-center justify-center font-bold text-sm shadow-sm">
                                {{ auth()->user()->initials ?? 'DH' }}
                            </div>
                        @endif
                        <div class="hidden sm:block">
                            <div class="text-sm font-bold text-slate-900 leading-tight">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-slate-500 mt-0.5 font-medium">{{ auth()->user()->department ?? 'Pentadbir Makmal · Pensyarah' }}</div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- FLASH ALERTS -->
            @if(session('success') || session('info') || session('warning'))
            <div class="px-4 sm:px-8 pt-2.5">
                @if(session('success'))
                    <div class="p-3 mb-2 bg-emerald-50 border border-emerald-300 text-emerald-900 rounded-2xl text-sm font-semibold flex items-center justify-between shadow-2xs">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 font-bold">&times;</button>
                    </div>
                @endif

                @if(session('info'))
                    <div class="p-3 mb-2 bg-sky-50 border border-sky-300 text-sky-900 rounded-2xl text-sm font-semibold flex items-center justify-between shadow-2xs">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-sky-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('info') }}</span>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-sky-500 hover:text-sky-800 font-bold">&times;</button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="p-3 mb-2 bg-amber-50 border border-amber-300 text-amber-900 rounded-2xl text-sm font-semibold flex items-center justify-between shadow-2xs">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span>{{ session('warning') }}</span>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-amber-500 hover:text-amber-800 font-bold">&times;</button>
                    </div>
                @endif
            </div>
            @endif

            <!-- SCROLLABLE CONTENT (SENIOR-FRIENDLY ACCESSIBLE TYPOGRAPHY) -->
            <main class="flex-1 w-full max-w-none overflow-y-auto {{ request()->routeIs('admin.inventory.*') ? 'px-4 sm:px-8 lg:px-5 xl:px-6 py-1.5 sm:py-2 flex flex-col' : (request()->routeIs('admin.dashboard') ? 'px-4 sm:px-8 lg:px-5 xl:px-6 py-4 sm:py-5 flex flex-col' : 'px-4 sm:px-8 lg:px-5 xl:px-6 py-5 lg:py-6') }}">
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- MOBILE DRAWER FOR ADMIN -->
    <div x-show="mobileMenuOpen" x-cloak class="relative z-50 lg:hidden">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" @click="mobileMenuOpen = false"></div>
        <div class="fixed inset-y-0 left-0 w-80 sidebar-bg p-6 flex flex-col justify-between text-white shadow-2xl">
            <div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo_upsi.png') }}" 
                             alt="Logo Rasmi UPSI" 
                             class="w-9 h-9 object-contain rounded-lg shrink-0 drop-shadow-sm">
                        <div>
                            <div class="font-extrabold text-white text-base">PUB ADMIN</div>
                            <div class="text-[10px] text-slate-300">PENTADBIR MAKMAL FIZIK</div>
                        </div>
                    </div>
                    <button @click="mobileMenuOpen = false" class="text-slate-300 hover:text-white">&times;</button>
                </div>

                <nav id="pubAdminMobileNav"
                     data-pub-liquid-nav="admin-mobile"
                     data-active-key="{{ $adminActiveNavKey }}"
                     data-route-name="{{ $currentRouteName }}"
                     class="relative mt-8 flex flex-col gap-2.5"
                     x-init="$watch('mobileMenuOpen', (open) => { if (open) { $nextTick(() => { window.pubAdminMobileLiquidNav = window.initPubLiquidNav(document.getElementById('pubAdminMobileNav'), 'admin-mobile'); }); } })">

                    <!-- Floating Liquid Glass Indicator (Admin Mobile Drawer) -->
                    <div data-liquid-pill
                         aria-hidden="true"
                         class="pub-liquid-pill pub-liquid-pill--lg">
                        <div class="pub-liquid-pill-body">
                            <span class="pub-liquid-accent"></span>
                        </div>
                    </div>

                    <a href="{{ route('admin.dashboard') }}" data-nav-key="dashboard" @if($adminActiveNavKey === 'dashboard') aria-current="page" @endif @click="window.pubAdminMobileLiquidNav && window.pubAdminMobileLiquidNav.save(); mobileMenuOpen = false" class="pub-nav-glass-item h-12 flex items-center gap-3 px-4 rounded-xl text-base {{ $adminActiveNavKey === 'dashboard' ? 'pub-nav-ssr-active is-active' : '' }}">{{ __('Dashboard') }}</a>
                    <a href="{{ route('admin.loans.index') }}" data-nav-key="pengesahan-pinjaman" @if($adminActiveNavKey === 'pengesahan-pinjaman') aria-current="page" @endif @click="window.pubAdminMobileLiquidNav && window.pubAdminMobileLiquidNav.save(); mobileMenuOpen = false" class="pub-nav-glass-item h-12 flex items-center gap-3 px-4 rounded-xl text-base {{ $adminActiveNavKey === 'pengesahan-pinjaman' ? 'pub-nav-ssr-active is-active' : '' }}">{{ __('Pengesahan Pinjaman') }}</a>
                    <a href="{{ route('admin.inventory.index') }}" data-nav-key="senarai-inventori" @if($adminActiveNavKey === 'senarai-inventori') aria-current="page" @endif @click="window.pubAdminMobileLiquidNav && window.pubAdminMobileLiquidNav.save(); mobileMenuOpen = false" class="pub-nav-glass-item h-12 flex items-center gap-3 px-4 rounded-xl text-base {{ $adminActiveNavKey === 'senarai-inventori' ? 'pub-nav-ssr-active is-active' : '' }}">{{ __('Senarai Inventori') }}</a>
                    <a href="{{ route('admin.students.index') }}" data-nav-key="sejarah-pelajar" @if($adminActiveNavKey === 'sejarah-pelajar') aria-current="page" @endif @click="window.pubAdminMobileLiquidNav && window.pubAdminMobileLiquidNav.save(); mobileMenuOpen = false" class="pub-nav-glass-item h-12 flex items-center gap-3 px-4 rounded-xl text-base {{ $adminActiveNavKey === 'sejarah-pelajar' ? 'pub-nav-ssr-active is-active' : '' }}">{{ __('Rekod Pelajar') }}</a>
                    <a href="{{ route('admin.qrcode.index') }}" data-nav-key="pusat-qr" @if($adminActiveNavKey === 'pusat-qr') aria-current="page" @endif @click="window.pubAdminMobileLiquidNav && window.pubAdminMobileLiquidNav.save(); mobileMenuOpen = false" class="pub-nav-glass-item h-12 flex items-center gap-3 px-4 rounded-xl text-base {{ $adminActiveNavKey === 'pusat-qr' ? 'pub-nav-ssr-active is-active' : '' }}">{{ __('Pusat Kod QR') }}</a>
                    <a href="{{ route('admin.maintenance.index') }}" data-nav-key="selenggaraan-alat" @if($adminActiveNavKey === 'selenggaraan-alat') aria-current="page" @endif @click="window.pubAdminMobileLiquidNav && window.pubAdminMobileLiquidNav.save(); mobileMenuOpen = false" class="pub-nav-glass-item h-12 flex items-center gap-3 px-4 rounded-xl text-base {{ $adminActiveNavKey === 'selenggaraan-alat' ? 'pub-nav-ssr-active is-active' : '' }}">{{ __('Selenggaraan Alat') }}</a>
                    <a href="{{ route('admin.settings.index') }}" data-nav-key="profile" @if($adminActiveNavKey === 'profile') aria-current="page" @endif @click="window.pubAdminMobileLiquidNav && window.pubAdminMobileLiquidNav.save(); mobileMenuOpen = false" class="pub-nav-glass-item h-12 flex items-center gap-3 px-4 rounded-xl text-base {{ $adminActiveNavKey === 'profile' ? 'pub-nav-ssr-active is-active' : '' }}">{{ __('Profile') }}</a>
                </nav>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-white/10 text-sm font-bold text-white">{{ __('Log Keluar') }}</button>
            </form>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
