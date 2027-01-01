<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('PUB - Sistem Pengurusan Makmal Fizik') }} | Universiti Pendidikan Sultan Idris</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    
    <!-- Vite CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        .sidebar-bg { background-color: #1B2A4A; }
        .sidebar-card-bg { background-color: #24365D; }
        .coral-accent { background-color: #FF6B4A; }
        .coral-text { color: #FF6B4A; }
        .coral-border { border-color: #FF6B4A; }
    </style>
</head>
<body class="min-h-dvh lg:h-full bg-[#F8FAFC] text-slate-800 antialiased flex flex-col font-serif"
      x-data="{
          sidebarOpen: (() => { try { return localStorage.getItem('pub_sidebar_open') !== 'false'; } catch (e) { return true; } })(),
          mobileMenuOpen: false,
          searchModalOpen: false,
          helpModalOpen: false,
          toggleSidebar() {
              if (window.innerWidth >= 1024) {
                  this.sidebarOpen = !this.sidebarOpen;
                  try { localStorage.setItem('pub_sidebar_open', this.sidebarOpen); } catch (e) {}
              } else {
                  this.mobileMenuOpen = !this.mobileMenuOpen;
              }
          }
      }"
      @keydown.escape.window="mobileMenuOpen = false; helpModalOpen = false">

    <div class="flex min-h-dvh lg:h-screen lg:overflow-hidden">
        <!-- SIDEBAR (DESKTOP) -->
        <aside :class="sidebarOpen ? 'w-64 translate-x-0' : 'w-0 -translate-x-full overflow-hidden pointer-events-none'" 
               class="hidden lg:flex lg:flex-col sidebar-bg text-white shrink-0 justify-between select-none shadow-xl z-20 transition-all duration-300 ease-in-out">
            <!-- Top Section -->
            <div class="p-6 w-64">
                <!-- Brand Logo PUB -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo_upsi.png') }}" 
                         alt="Logo Rasmi UPSI" 
                         class="w-10 h-10 object-contain rounded-lg shrink-0 drop-shadow-sm group-hover:scale-105 transition-transform">
                    <div>
                        <div class="font-extrabold text-lg tracking-tight leading-none text-white">PUB</div>
                        <div class="text-[10px] tracking-wider font-semibold text-slate-200 uppercase mt-1">{{ __('Pinjam Untuk Belajar') }}</div>
                    </div>
                </a>

                <!-- Mini Profil Pelajar / Pengguna pada Sidebar -->
                <div class="mt-5 p-4 rounded-2xl bg-white/5 border border-white/10 flex flex-col items-center text-center shadow-xs">
                    <!-- Foto Profil Bulat -->
                    @if(auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" 
                             alt="{{ auth()->user()->name }}" 
                             onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.svg') }}';"
                             class="w-16 h-16 rounded-full border-2 border-white/20 object-cover object-top mx-auto shadow-md">
                    @else
                        <div class="w-16 h-16 rounded-full border-2 border-white/20 bg-[#24365D] text-white flex items-center justify-center font-bold text-lg mx-auto shadow-md">
                            {{ auth()->user()->initials ?? 'NA' }}
                        </div>
                    @endif

                    <!-- Nama Penuh Pengguna -->
                    <div class="text-sm font-bold text-white text-center mt-2 font-serif leading-snug line-clamp-2 px-1">
                        {{ auth()->user()->name }}
                    </div>

                    <!-- No. Matrik / ID Pengguna -->
                    <div class="text-xs text-gray-300 text-center tracking-wide font-mono mt-0.5">
                        {{ auth()->user()->username }}
                    </div>
                </div>

                @if(Auth::user()->isAdmin())
                    <div class="mt-4">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold border border-white/15 transition-all group shadow-sm">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#FF6B4A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>{{ __('Konsol Pentadbir') }}</span>
                            </span>
                            <span class="text-[9px] bg-[#FF6B4A] text-white px-2 py-0.5 rounded-md font-bold uppercase tracking-wider">{{ __('Admin') }}</span>
                        </a>
                    </div>
                @endif

                <!-- Navigation Section -->
                @php
                    $activeNavKey = match (true) {
                        request()->routeIs('dashboard') || request()->is('dashboard', '*/dashboard') => 'dashboard',
                        request()->routeIs('tutorials.*', 'equipments.alias', 'equipment.alias') || request()->is('sudut-ilmu*', '*/sudut-ilmu*') => 'sudut-ilmu',
                        request()->routeIs('equipments.*') || request()->is('cari-alat*', '*/cari-alat*', 'alat/*') => 'cari-alat',
                        request()->routeIs('scan.*') || request()->is('imbas-qr*', '*/imbas-qr*') => 'imbas-qr',
                        request()->routeIs('appointments.*') || request()->is('isi-borang*', '*/isi-borang*') => 'isi-borang',
                        request()->routeIs('loans.*') || request()->is('sejarah-pinjam*', '*/sejarah-pinjam*') => 'sejarah-pinjam',
                        request()->routeIs('settings.*') || request()->is('tetapan*', '*/tetapan*') => 'profile',
                        default => '',
                    };
                    $currentRouteName = \Illuminate\Support\Facades\Route::currentRouteName() ?? '';
                @endphp
                <div class="mt-6">
                    <div class="text-[11px] font-bold text-slate-300 uppercase tracking-wider px-3 mb-3">
                        {{ __('Menu Utama') }}
                    </div>
                    <nav id="pubDesktopNav"
                         data-pub-liquid-nav="desktop"
                         data-active-key="{{ $activeNavKey }}"
                         data-route-name="{{ $currentRouteName }}"
                         class="relative flex flex-col gap-1.5">

                        <!-- Floating Liquid Glass Active Indicator (GPU transform sahaja) -->
                        <div data-liquid-pill
                             aria-hidden="true"
                             class="pub-liquid-pill">
                            <div class="pub-liquid-pill-body">
                                <span class="pub-liquid-accent"></span>
                            </div>
                        </div>

                        <!-- Dashboard -->
                        <a href="{{ route('dashboard') }}"
                           data-nav-key="dashboard"
                           @if($activeNavKey === 'dashboard') aria-current="page" @endif
                           class="pub-nav-glass-item group h-11 flex items-center gap-3.5 px-3.5 rounded-xl text-sm {{ $activeNavKey === 'dashboard' ? 'pub-nav-ssr-active is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>{{ __('Dashboard') }}</span>
                            @if($activeNavKey === 'dashboard')
                                <span class="pub-nav-ssr-accent absolute right-1.5 w-1.5 h-6 bg-[#FF6B4A] rounded-full pointer-events-none"></span>
                            @endif
                        </a>

                        <!-- Cari Alat -->
                        <a href="{{ route('equipments.index') }}"
                           data-nav-key="cari-alat"
                           @if($activeNavKey === 'cari-alat') aria-current="page" @endif
                           class="pub-nav-glass-item group h-11 flex items-center gap-3.5 px-3.5 rounded-xl text-sm {{ $activeNavKey === 'cari-alat' ? 'pub-nav-ssr-active is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <span>{{ __('Cari Alat') }}</span>
                            @if($activeNavKey === 'cari-alat')
                                <span class="pub-nav-ssr-accent absolute right-1.5 w-1.5 h-6 bg-[#FF6B4A] rounded-full pointer-events-none"></span>
                            @endif
                        </a>

                        <!-- Sudut Ilmu -->
                        <a href="{{ route('tutorials.index') }}"
                           data-nav-key="sudut-ilmu"
                           @if($activeNavKey === 'sudut-ilmu') aria-current="page" @endif
                           class="pub-nav-glass-item group h-11 flex items-center gap-3.5 px-3.5 rounded-xl text-sm {{ $activeNavKey === 'sudut-ilmu' ? 'pub-nav-ssr-active is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <span>{{ __('Sudut Ilmu') }}</span>
                            @if($activeNavKey === 'sudut-ilmu')
                                <span class="pub-nav-ssr-accent absolute right-1.5 w-1.5 h-6 bg-[#FF6B4A] rounded-full pointer-events-none"></span>
                            @endif
                        </a>

                        <!-- Imbas QR -->
                        <a href="{{ route('scan.index') }}"
                           data-nav-key="imbas-qr"
                           @if($activeNavKey === 'imbas-qr') aria-current="page" @endif
                           class="pub-nav-glass-item group h-11 flex items-center gap-3.5 px-3.5 rounded-xl text-sm {{ $activeNavKey === 'imbas-qr' ? 'pub-nav-ssr-active is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            <span>{{ __('Imbas QR') }}</span>
                            @if($activeNavKey === 'imbas-qr')
                                <span class="pub-nav-ssr-accent absolute right-1.5 w-1.5 h-6 bg-[#FF6B4A] rounded-full pointer-events-none"></span>
                            @endif
                        </a>

                        <!-- Isi Borang (Temu Janji Makmal) -->
                        <a href="{{ route('appointments.index') }}"
                           data-nav-key="isi-borang"
                           @if($activeNavKey === 'isi-borang') aria-current="page" @endif
                           class="pub-nav-glass-item group h-11 flex items-center gap-3.5 px-3.5 rounded-xl text-sm {{ $activeNavKey === 'isi-borang' ? 'pub-nav-ssr-active is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>{{ __('Isi Borang') }}</span>
                            @if($activeNavKey === 'isi-borang')
                                <span class="pub-nav-ssr-accent absolute right-1.5 w-1.5 h-6 bg-[#FF6B4A] rounded-full pointer-events-none"></span>
                            @endif
                        </a>

                        <!-- Sejarah Pinjam -->
                        <a href="{{ route('loans.index') }}"
                           data-nav-key="sejarah-pinjam"
                           @if($activeNavKey === 'sejarah-pinjam') aria-current="page" @endif
                           class="pub-nav-glass-item group h-11 flex items-center gap-3.5 px-3.5 rounded-xl text-sm {{ $activeNavKey === 'sejarah-pinjam' ? 'pub-nav-ssr-active is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ __('Sejarah Pinjam') }}</span>
                            @if($activeNavKey === 'sejarah-pinjam')
                                <span class="pub-nav-ssr-accent absolute right-1.5 w-1.5 h-6 bg-[#FF6B4A] rounded-full pointer-events-none"></span>
                            @endif
                        </a>

                        <!-- Profile -->
                        <a href="{{ route('settings.index') }}"
                           data-nav-key="profile"
                           @if($activeNavKey === 'profile') aria-current="page" @endif
                           class="pub-nav-glass-item group h-11 flex items-center gap-3.5 px-3.5 rounded-xl text-sm {{ $activeNavKey === 'profile' ? 'pub-nav-ssr-active is-active' : '' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ __('Profile') }}</span>
                            @if($activeNavKey === 'profile')
                                <span class="pub-nav-ssr-accent absolute right-1.5 w-1.5 h-6 bg-[#FF6B4A] rounded-full pointer-events-none"></span>
                            @endif
                        </a>
                    </nav>
                    <script>
                        /* Enjin Indikator Liquid Glass Bersepadu (Desktop & Mobile) — Capture-Phase Tracking + Post-DOMContentLoaded Glide */
                        window.initPubLiquidNav = window.initPubLiquidNav || function (nav, scope) {
                            if (!nav) return null;
                            var pill = nav.querySelector('[data-liquid-pill]');
                            if (!pill) return null;

                            var storageKey = 'pub_nav_transition_' + scope;
                            var routeName = nav.getAttribute('data-route-name') || '';
                            var target = nav.querySelector('[aria-current="page"]')
                                || (nav.getAttribute('data-active-key') ? nav.querySelector('[data-nav-key="' + nav.getAttribute('data-active-key') + '"]') : null);

                            if (!target) {
                                console.warn('[PUB LiquidNav] Tiada item data-nav-key yang sepadan untuk laluan semasa:', {
                                    scope: scope,
                                    route: routeName,
                                    pathname: window.location.pathname,
                                    activeKey: nav.getAttribute('data-active-key') || ''
                                });
                                return null;
                            }

                            var toKey = target.getAttribute('data-nav-key') || '';
                            var reduced = function () {
                                return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                            };

                            var getRectRelativeToNav = function (el) {
                                if (!el) return null;
                                var navBox = nav.getBoundingClientRect();
                                var elBox = el.getBoundingClientRect();
                                if (elBox.height > 0 && navBox.height > 0) {
                                    return {
                                        top: Math.round((elBox.top - navBox.top) * 100) / 100,
                                        height: Math.round(elBox.height * 100) / 100
                                    };
                                }
                                if (el.offsetHeight > 0) {
                                    return { top: el.offsetTop, height: el.offsetHeight };
                                }
                                return null;
                            };

                            var saveLeavingState = function () {
                                var rect = getRectRelativeToNav(target);
                                if (!rect || rect.height <= 0) return;
                                try {
                                    sessionStorage.setItem(storageKey, JSON.stringify({
                                        fromKey: toKey,
                                        fromTop: rect.top,
                                        fromHeight: rect.height,
                                        ts: Date.now()
                                    }));
                                } catch (e) {}
                            };

                            var glideTimer = null;
                            var isGlidingNow = false;

                            var snapToTarget = function () {
                                if (isGlidingNow) return;
                                var rect = getRectRelativeToNav(target);
                                if (!rect || rect.height <= 0) return;
                                pill.classList.remove('is-animated', 'is-gliding');
                                pill.style.top = rect.top + 'px';
                                pill.style.height = rect.height + 'px';
                                pill.style.transform = 'translate3d(0, 0, 0) scaleY(1)';
                                nav.classList.add('pub-nav-ready');
                                pill.classList.add('is-visible');
                            };

                            var runMount = function () {
                                var toRect = getRectRelativeToNav(target);
                                if (!toRect || toRect.height <= 0) return false;

                                /* Baca & buang terus dari sessionStorage supaya refresh biasa tidak mengulang animasi */
                                var saved = null;
                                try {
                                    var raw = sessionStorage.getItem(storageKey);
                                    if (raw) {
                                        sessionStorage.removeItem(storageKey);
                                        var parsed = JSON.parse(raw);
                                        if (parsed && parsed.fromKey && typeof parsed.fromTop === 'number' && typeof parsed.fromHeight === 'number' && parsed.fromHeight > 0) {
                                            saved = parsed;
                                        }
                                    }
                                } catch (e) {}

                                var fromKey = saved ? saved.fromKey : null;
                                var shouldGlide = Boolean(saved && fromKey !== toKey && !reduced());
                                var fromItem = shouldGlide ? nav.querySelector('[data-nav-key="' + fromKey + '"]') : null;
                                var liveFromRect = fromItem ? getRectRelativeToNav(fromItem) : null;
                                var fromRect = liveFromRect || (saved ? { top: saved.fromTop, height: saved.fromHeight } : null);

                                /* Tetapkan posisi asas pill pada toRect (top kekal statik, hanya transform berubah 60fps!) */
                                pill.classList.remove('is-animated', 'is-gliding');
                                pill.style.top = toRect.top + 'px';
                                pill.style.height = toRect.height + 'px';

                                if (shouldGlide && fromRect) {
                                    var deltaY = Math.round((fromRect.top - toRect.top) * 100) / 100;
                                    var startScaleY = Math.max(0.75, Math.min(1.35, fromRect.height / toRect.height));

                                    /* Frame 0: letak pill tepat di posisi item lama dengan transition: none (tiada flash/jump) */
                                    pill.style.transform = 'translate3d(0, ' + deltaY + 'px, 0) scaleY(' + startScaleY.toFixed(4) + ')';

                                    target.classList.remove('is-active');
                                    target.classList.add('is-pending-active');
                                    if (fromItem) fromItem.classList.add('is-active');

                                    nav.classList.add('pub-nav-ready');
                                    pill.classList.add('is-visible');
                                    isGlidingNow = true;

                                    var triggerGlide = function () {
                                        /* Ukur semula selepas DOM & Paint Holding selesai supaya deltaY tepat 100% */
                                        var freshToRect = getRectRelativeToNav(target) || toRect;
                                        var freshFromRect = (fromItem && getRectRelativeToNav(fromItem)) || fromRect;
                                        var freshDeltaY = Math.round((freshFromRect.top - freshToRect.top) * 100) / 100;
                                        var freshScaleY = Math.max(0.75, Math.min(1.35, freshFromRect.height / freshToRect.height));

                                        pill.style.top = freshToRect.top + 'px';
                                        pill.style.height = freshToRect.height + 'px';
                                        pill.style.transform = 'translate3d(0, ' + freshDeltaY + 'px, 0) scaleY(' + freshScaleY.toFixed(4) + ')';

                                        /* Paksa reflow sebelum menghidupkan transisi GPU */
                                        void pill.getBoundingClientRect();

                                        console.debug('[PUB LiquidNav] Glide', {
                                            scope: scope,
                                            fromKey: fromKey,
                                            toKey: toKey,
                                            fromRect: freshFromRect,
                                            toRect: freshToRect,
                                            deltaY: freshDeltaY
                                        });

                                        requestAnimationFrame(function () {
                                            requestAnimationFrame(function () {
                                                pill.classList.add('is-animated', 'is-gliding');
                                                pill.style.transform = 'translate3d(0, 0, 0) scaleY(1)';

                                                /* Selaraskan warna teks & ikon serentak dengan pergerakan pill */
                                                if (fromItem) fromItem.classList.remove('is-active');
                                                target.classList.remove('is-pending-active');
                                                target.classList.add('is-active');

                                                clearTimeout(glideTimer);
                                                glideTimer = setTimeout(function () {
                                                    pill.classList.remove('is-gliding');
                                                    isGlidingNow = false;
                                                }, 370);
                                            });
                                        });
                                    };

                                    /* Tunggu DOMContentLoaded supaya animasi dimainkan SELEPAS halaman baharu (cth: Cari Alat) dilepaskan dari Paint Holding */
                                    if (document.readyState === 'loading') {
                                        document.addEventListener('DOMContentLoaded', triggerGlide, { once: true });
                                    } else {
                                        triggerGlide();
                                    }
                                } else {
                                    /* Tiada rekod sebelumnya atau fromKey === toKey: letak terus tanpa flash/jump */
                                    pill.style.transform = 'translate3d(0, 0, 0) scaleY(1)';
                                    nav.classList.add('pub-nav-ready');
                                    pill.classList.add('is-visible');
                                    console.debug('[PUB LiquidNav] Snap (no glide)', {
                                        scope: scope,
                                        fromKey: fromKey,
                                        toKey: toKey,
                                        toRect: toRect
                                    });
                                    if (!reduced()) {
                                        requestAnimationFrame(function () {
                                            pill.classList.add('is-animated');
                                        });
                                    }
                                }

                                return true;
                            };

                            if (!nav.dataset.pubLiquidBound) {
                                nav.dataset.pubLiquidBound = '1';

                                /* Fasa capture pada document memastikan fromKey/fromTop/fromHeight PASTI disimpan sebelum navigasi berlaku */
                                var captureNavigation = function (event) {
                                    var link = event.target && event.target.closest ? event.target.closest('a[href]') : null;
                                    if (!link) return;
                                    if (link.target === '_blank' || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
                                    var href = link.getAttribute('href') || '';
                                    if (!href || href.charAt(0) === '#' || href.indexOf('javascript:') === 0) return;
                                    saveLeavingState();
                                };

                                document.addEventListener('pointerdown', captureNavigation, true);
                                document.addEventListener('click', captureNavigation, true);
                                window.addEventListener('pagehide', saveLeavingState);
                                window.addEventListener('beforeunload', saveLeavingState);
                                window.addEventListener('pageshow', function (e) {
                                    if (e.persisted) snapToTarget();
                                });

                                if (typeof ResizeObserver !== 'undefined') {
                                    var ro = new ResizeObserver(function () {
                                        if (!isGlidingNow && nav.classList.contains('pub-nav-ready')) {
                                            snapToTarget();
                                        }
                                    });
                                    ro.observe(nav);
                                }

                                if (document.fonts && document.fonts.ready) {
                                    document.fonts.ready.then(function () {
                                        if (!isGlidingNow && nav.classList.contains('pub-nav-ready')) {
                                            snapToTarget();
                                        }
                                    });
                                }
                            }

                            runMount();

                            return {
                                sync: runMount,
                                save: saveLeavingState
                            };
                        };

                        /* Jalankan segerak untuk Frame 0 bebas-flicker, kemudian glide selepas DOMContentLoaded */
                        window.pubDesktopLiquidNav = window.initPubLiquidNav(document.getElementById('pubDesktopNav'), 'desktop');
                    </script>
                </div>
            </div>

            <!-- Bottom Section: Help card & Logout -->
            <div class="p-5 space-y-4 w-64">
                <!-- Help Card -->
                <div class="sidebar-card-bg rounded-2xl p-4 border border-white/10 text-white shadow-lg flex flex-col items-start text-left gap-2.5 font-serif">
                    <div class="font-bold text-sm text-white leading-snug tracking-tight">
                        {{ __('Perlukan bantuan?') }}
                    </div>
                    <p class="text-xs text-slate-300 leading-relaxed font-normal">
                        {{ __('Hubungi staf makmal untuk sokongan teknikal & pertanyaan.') }}
                    </p>
                    <button type="button"
                            @click="helpModalOpen = true"
                            class="mt-1 w-full py-2.5 px-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold leading-none transition-colors flex items-center justify-center cursor-pointer">
                        <span>{{ __('Hubungi Kami') }}</span>
                    </button>
                </div>

                <!-- Logout Button -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-2.5 px-3 py-2 text-xs font-medium text-slate-300 hover:text-white hover:bg-white/10 rounded-xl w-full transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>{{ __('Log Keluar') }}</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN LAYOUT AREA -->
        <div class="flex-1 flex flex-col min-h-dvh lg:h-screen lg:overflow-hidden min-w-0 transition-all duration-300">
            <!-- TOP HEADER (matching screenshots) -->
            <header class="sticky top-0 lg:static min-h-16 sm:min-h-18 bg-white border-b border-slate-200/80 px-4 sm:px-8 py-2 flex items-center justify-between gap-4 shrink-0 z-30 shadow-xs">
                <!-- Left: Toggle Sidebar, Official Logos (on Dashboard) & Global Search Bar -->
                <div class="flex items-center gap-3 sm:gap-4 flex-1 min-w-0">
                    <!-- Toggle Sidebar Button (Desktop & Mobile) -->
                    <button @click="toggleSidebar()" 
                            type="button"
                            title="{{ __('Togol Bar Sisi') }}" 
                            class="p-2.5 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition-all cursor-pointer flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    @isset($headerLogos)
                        {{ $headerLogos }}
                    @endisset

                    <!-- Search Input with Keyboard Shortcut ⌘ K -->
                    <div class="relative w-full {{ isset($headerLogos) ? 'max-w-xs hidden xl:block' : 'max-w-md hidden sm:block' }}">
                        <form action="{{ route('equipments.index') }}" method="GET" class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" 
                                   name="q" 
                                   value="{{ request('q') }}"
                                   placeholder="{{ __('Cari alat, tutorial atau ID...') }}" 
                                   class="w-full pl-10 pr-12 py-2 text-xs bg-slate-50 hover:bg-slate-100/70 focus:bg-white border border-slate-200/90 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] transition-all placeholder:text-slate-400 text-slate-800">
                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                                <kbd class="px-1.5 py-0.5 text-[10px] font-medium text-slate-400 bg-white border border-slate-200 rounded shadow-2xs">⌘ K</kbd>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right: Notification Bell -->
                <div class="flex items-center shrink-0">
                    <!-- Notification Bell Button -->
                    <div class="relative" x-data="{ open: false }">
                        <button type="button" @click="open = !open"
                                class="w-10 h-10 rounded-xl border border-slate-200/90 flex items-center justify-center text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors relative touch-manipulation">
                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <!-- Notification Red Dot -->
                            <span class="absolute top-2 right-2 w-2 h-2 bg-[#FF6B4A] rounded-full ring-2 ring-white"></span>
                        </button>

                        <!-- Notification Dropdown Menu -->
                        <div x-show="open" @click.away="open = false" x-cloak style="display: none;"
                             :class="open ? 'pointer-events-auto' : 'hidden pointer-events-none'"
                             class="absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-xl border border-slate-100 py-3 z-50">
                            <div class="px-4 py-2 border-b border-slate-100 flex items-center justify-between">
                                <span class="font-bold text-xs text-slate-900">{{ __('Notifikasi Terkini') }}</span>
                                <span class="text-[10px] bg-coral-light text-[#FF6B4A] px-2 py-0.5 rounded-full font-semibold">{{ __('2 Baru') }}</span>
                            </div>
                            <div class="divide-y divide-slate-50 text-xs">
                                <div class="p-3.5 hover:bg-slate-50/70 transition-colors">
                                    <div class="font-semibold text-slate-800">{{ __('Peringatan Pemulangan') }}</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">{{ __('Arduino Uno R3 perlu dipulangkan sebelum esok.') }}</div>
                                    <div class="text-[9px] text-slate-400 mt-1">{{ __('2 jam yang lalu') }}</div>
                                </div>
                                <div class="p-3.5 hover:bg-slate-50/70 transition-colors">
                                    <div class="font-semibold text-slate-800">{{ __('Tutorial Baru Diterbitkan') }}</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">{{ __('Sudut Ilmu: Kenali fungsi Tolok Skru Mikrometer.') }}</div>
                                    <div class="text-[9px] text-slate-400 mt-1">{{ __('1 hari yang lalu') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- FLASH ALERTS -->
            @if(session('success') || session('error'))
                <div class="px-6 sm:px-8 pt-4 shrink-0">
                    @if(session('success'))
                        <div class="p-3.5 mb-2 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs font-medium flex items-center justify-between shadow-2xs">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>{{ session('success') }}</span>
                            </div>
                            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800">&times;</button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="p-3.5 mb-2 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs font-medium flex items-center justify-between shadow-2xs">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ session('error') }}</span>
                            </div>
                            <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-800">&times;</button>
                        </div>
                    @endif
                </div>
            @endif

            <!-- SCROLLABLE PAGE CONTENT CONTAINER -->
            <main class="flex-1 min-h-0 lg:overflow-y-auto px-4 sm:px-8 py-4 sm:py-5 flex flex-col">
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- MOBILE DRAWER MENU -->
    <div x-show="mobileMenuOpen"
         x-cloak
         style="display: none;"
         :class="mobileMenuOpen ? 'pointer-events-auto' : 'hidden pointer-events-none'"
         :aria-hidden="(!mobileMenuOpen).toString()"
         class="fixed inset-0 z-50 lg:hidden">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"
             :class="mobileMenuOpen ? 'pointer-events-auto' : 'pointer-events-none'"
             @click="mobileMenuOpen = false"></div>
        <div class="fixed inset-y-0 left-0 w-72 max-w-[85vw] sidebar-bg p-6 flex flex-col justify-between text-white shadow-2xl overflow-y-auto z-10">
            <div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo_upsi.png') }}"
                             alt="Logo Rasmi UPSI"
                             class="w-9 h-9 object-contain rounded-lg shrink-0 drop-shadow-sm">
                        <div>
                            <div class="font-extrabold text-white text-base">PUB</div>
                            <div class="text-[10px] text-slate-300 font-semibold">{{ __('PINJAM UNTUK BELAJAR') }}</div>
                        </div>
                    </div>
                    <button type="button" @click="mobileMenuOpen = false" aria-label="{{ __('Tutup Menu') }}" class="p-1.5 text-slate-300 hover:text-white rounded-lg touch-manipulation">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Mini Profil Pelajar (Mobile Drawer) -->
                <div class="mt-4 p-3 rounded-2xl bg-white/5 border border-white/10 flex items-center gap-3">
                    @if(auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}"
                             alt="{{ auth()->user()->name }}"
                             onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.svg') }}';"
                             class="w-12 h-12 rounded-full border-2 border-white/20 object-cover object-top shrink-0 shadow-md">
                    @else
                        <div class="w-12 h-12 rounded-full border-2 border-white/20 bg-[#24365D] text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-md">
                            {{ auth()->user()->initials ?? 'NA' }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-white truncate font-serif">{{ Auth::user()->name }}</div>
                        <div class="text-[10px] text-slate-300 font-mono">{{ Auth::user()->username }}</div>
                    </div>
                </div>

                <nav id="pubMobileNav"
                     data-pub-liquid-nav="mobile"
                     data-active-key="{{ $activeNavKey }}"
                     data-route-name="{{ $currentRouteName }}"
                     class="relative mt-6 flex flex-col gap-2"
                     x-init="$watch('mobileMenuOpen', (open) => { if (open) { $nextTick(() => { window.pubMobileLiquidNav = window.initPubLiquidNav(document.getElementById('pubMobileNav'), 'mobile'); }); } })">

                    <!-- Floating Liquid Glass Indicator (Mobile Drawer, GPU transform sahaja) -->
                    <div data-liquid-pill
                         aria-hidden="true"
                         class="pub-liquid-pill">
                        <div class="pub-liquid-pill-body">
                            <span class="pub-liquid-accent"></span>
                        </div>
                    </div>

                    <a href="{{ route('dashboard') }}" data-nav-key="dashboard" @if($activeNavKey === 'dashboard') aria-current="page" @endif @click="window.pubMobileLiquidNav && window.pubMobileLiquidNav.save(); mobileMenuOpen = false" class="pub-nav-glass-item h-11 flex items-center gap-3 px-3 rounded-xl text-sm {{ $activeNavKey === 'dashboard' ? 'pub-nav-ssr-active is-active' : '' }}">{{ __('Dashboard') }}</a>
                    <a href="{{ route('equipments.index') }}" data-nav-key="cari-alat" @if($activeNavKey === 'cari-alat') aria-current="page" @endif @click="window.pubMobileLiquidNav && window.pubMobileLiquidNav.save(); mobileMenuOpen = false" class="pub-nav-glass-item h-11 flex items-center gap-3 px-3 rounded-xl text-sm {{ $activeNavKey === 'cari-alat' ? 'pub-nav-ssr-active is-active' : '' }}">{{ __('Cari Alat') }}</a>
                    <a href="{{ route('tutorials.index') }}" data-nav-key="sudut-ilmu" @if($activeNavKey === 'sudut-ilmu') aria-current="page" @endif @click="window.pubMobileLiquidNav && window.pubMobileLiquidNav.save(); mobileMenuOpen = false" class="pub-nav-glass-item h-11 flex items-center gap-3 px-3 rounded-xl text-sm {{ $activeNavKey === 'sudut-ilmu' ? 'pub-nav-ssr-active is-active' : '' }}">{{ __('Sudut Ilmu') }}</a>
                    <a href="{{ route('scan.index') }}" data-nav-key="imbas-qr" @if($activeNavKey === 'imbas-qr') aria-current="page" @endif @click="window.pubMobileLiquidNav && window.pubMobileLiquidNav.save(); mobileMenuOpen = false" class="pub-nav-glass-item h-11 flex items-center gap-3 px-3 rounded-xl text-sm {{ $activeNavKey === 'imbas-qr' ? 'pub-nav-ssr-active is-active' : '' }}">{{ __('Imbas QR') }}</a>
                    <a href="{{ route('appointments.index') }}" data-nav-key="isi-borang" @if($activeNavKey === 'isi-borang') aria-current="page" @endif @click="window.pubMobileLiquidNav && window.pubMobileLiquidNav.save(); mobileMenuOpen = false" class="pub-nav-glass-item h-11 flex items-center gap-3 px-3 rounded-xl text-sm {{ $activeNavKey === 'isi-borang' ? 'pub-nav-ssr-active is-active' : '' }}">{{ __('Isi Borang') }}</a>
                    <a href="{{ route('loans.index') }}" data-nav-key="sejarah-pinjam" @if($activeNavKey === 'sejarah-pinjam') aria-current="page" @endif @click="window.pubMobileLiquidNav && window.pubMobileLiquidNav.save(); mobileMenuOpen = false" class="pub-nav-glass-item h-11 flex items-center gap-3 px-3 rounded-xl text-sm {{ $activeNavKey === 'sejarah-pinjam' ? 'pub-nav-ssr-active is-active' : '' }}">{{ __('Sejarah Pinjam') }}</a>
                    <a href="{{ route('settings.index') }}" data-nav-key="profile" @if($activeNavKey === 'profile') aria-current="page" @endif @click="window.pubMobileLiquidNav && window.pubMobileLiquidNav.save(); mobileMenuOpen = false" class="pub-nav-glass-item h-11 flex items-center gap-3 px-3 rounded-xl text-sm {{ $activeNavKey === 'profile' ? 'pub-nav-ssr-active is-active' : '' }}">{{ __('Profile') }}</a>
                </nav>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="mt-6">
                @csrf
                <button type="submit" class="w-full py-2.5 px-3 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-white">{{ __('Log Keluar') }}</button>
            </form>
        </div>
    </div>

    <!-- MODAL HUBUNGI KAMI -->
    <div x-show="helpModalOpen"
         x-cloak
         style="display: none;"
         :class="helpModalOpen ? 'pointer-events-auto' : 'hidden pointer-events-none'"
         :aria-hidden="(!helpModalOpen).toString()"
         class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"
             :class="helpModalOpen ? 'pointer-events-auto' : 'pointer-events-none'"
             @click="helpModalOpen = false"></div>
        <div class="relative bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-[#FF6B4A] text-white flex items-center justify-center font-bold text-sm">?</div>
                    <div class="font-bold text-slate-900 text-sm">{{ __('Pusat Sokongan Makmal Fizik') }}</div>
                </div>
                <button @click="helpModalOpen = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <div class="mt-4 space-y-3.5 text-xs text-slate-600">
                <p>{{ __('Jika anda memerlukan panduan eksperimen, penggantian komponen, atau bantuan sistem:') }}</p>
                <div class="p-3 bg-slate-50 rounded-xl space-y-2 border border-slate-100">
                    <div class="font-semibold text-slate-800">{{ __('Pegawai Makmal Bertugas:') }}</div>
                    <div class="flex items-center gap-3 pt-0.5">
                        <img src="/images/avatars/pegawai_noormazlan.png" 
                             alt="Encik Noor Mazlan Bin Mohamed" 
                             class="w-12 h-16 rounded-xl object-cover border border-slate-900 shadow-xs shrink-0">
                        <div class="space-y-0.5 min-w-0">
                            <div class="font-bold text-slate-900 text-xs sm:text-sm">Encik Noor Mazlan Bin Mohamed</div>
                            <div class="text-[11px] font-medium text-slate-600">{{ \App\Support\PubTranslator::term('Penolong Pegawai Sains C5') }}</div>
                            <div class="text-[11px] text-slate-500">{{ \App\Support\PubTranslator::term('Fakulti Sains Dan Matematik') }}</div>
                            <div class="text-[11px] text-slate-700 font-mono pt-0.5">
                                <a href="mailto:noormazlan@upsi.edu.my" class="text-[#2563EB] hover:underline">noormazlan@upsi.edu.my</a>
                                <span class="text-slate-300 mx-1">|</span>
                                <a href="tel:01548797311" class="hover:underline">015-4879 7311</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl space-y-1.5 border border-slate-100">
                    <div class="font-semibold text-slate-800">{{ __('Waktu Operasi Makmal:') }}</div>
                    <div>{{ __('Isnin – Jumaat: 8:00 Pagi – 5:00 Petang') }}</div>
                    <div>{{ __('Sabtu & Ahad: Tutup (Kecuali Tempahan Khas)') }}</div>
                </div>
                <div class="flex items-center gap-2 text-slate-700 font-medium">
                    <svg class="w-4 h-4 text-[#6B1D2F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>makmalfizik@upsi.edu.my</span>
                </div>
            </div>
            <div class="mt-5">
                <button @click="helpModalOpen = false" class="w-full py-2.5 rounded-xl bg-[#1B2A4A] text-white font-medium text-xs hover:bg-[#24365D] transition-colors">
                    {{ __('Tutup') }}
                </button>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
