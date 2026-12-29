@php
    $isAdminView = $user->isAdmin();
    $homeRoute = $isAdminView ? route('admin.dashboard') : route('dashboard');
    $homeLabel = $isAdminView ? 'Dashboard Pentadbir' : __('Dashboard');
    $langAction = $isAdminView ? route('admin.settings.language.update') : route('settings.language.update');
    $profileAction = $isAdminView ? route('admin.settings.profile.update') : route('settings.profile.update');
    $passwordAction = $isAdminView ? route('admin.settings.password.update') : route('settings.password.update');
@endphp

<div class="space-y-8 max-w-5xl mx-auto pb-12" x-data="settingsManager()">

    <!-- HEADER & BREADCRUMB -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-slate-200/80 pb-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">
                <a href="{{ $homeRoute }}" class="hover:text-slate-600 transition-colors">{{ $homeLabel }}</a>
                <span>/</span>
                <span class="text-[#6B1D2F]">{{ __('Tetapan') }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-3">
                <span class="p-2 rounded-xl bg-[#6B1D2F]/10 text-[#6B1D2F]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
                <span>{{ $isAdminView ? 'Tetapan Pentadbir & Profil' : __('Tetapan Sistem & Profil') }}</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                {{ $isAdminView
                    ? 'Uruskan maklumat profil pentadbir, pilihan bahasa Konsol Pentadbir, dan keselamatan akaun anda.'
                    : __('Uruskan maklumat peribadi, pilihan bahasa antara muka, dan keselamatan akaun makmal anda.') }}
            </p>
        </div>

        <!-- User Quick Status Badge -->
        <div class="flex items-center gap-3 bg-white p-2.5 rounded-2xl border border-slate-200/80 shadow-2xs self-start md:self-auto">
            <div class="text-right hidden sm:block">
                <div class="text-xs font-bold text-slate-900">{{ $user->name }}</div>
                <div class="text-[11px] text-slate-500">
                    @if($isAdminView)
                        <span class="font-bold text-[#6B1D2F]">Pentadbir</span> ·
                    @endif
                    ID: <span class="font-mono text-slate-700">{{ $user->username }}</span>
                </div>
            </div>
            @if($user->profile_photo)
                <img src="{{ asset($user->profile_photo) }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-xl object-cover object-top border border-slate-200 shadow-xs">
            @else
                <div class="w-10 h-10 rounded-xl {{ $isAdminView ? 'bg-[#FF6B4A]' : 'bg-[#1B2A4A]' }} text-white flex items-center justify-center font-bold text-sm shadow-xs">
                    {{ $user->initials ?? 'NA' }}
                </div>
            @endif
        </div>
    </div>

    <!-- NOTIFICATIONS (GLOBAL FLASH) -->
    @if(session('success_profile') || session('success_language') || session('success_password'))
        <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.300ms class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-sm flex items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 mt-0.5 shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div>
                    <div class="font-bold text-sm text-emerald-900">Perubahan Berjaya Disimpan</div>
                    <div class="text-xs text-emerald-700 mt-0.5">
                        {{ session('success_profile') ?? (session('success_language') ?? session('success_password')) }}
                    </div>
                </div>
            </div>
            <button @click="show = false" class="text-emerald-400 hover:text-emerald-700 text-lg leading-none p-1">&times;</button>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div x-data="{ show: true }" x-show="show" class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 shadow-sm flex items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0 mt-0.5 shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <div class="font-bold text-sm text-rose-900">Terdapat Ralat Input</div>
                    <ul class="text-xs text-rose-700 mt-1 list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button @click="show = false" class="text-rose-400 hover:text-rose-700 text-lg leading-none p-1">&times;</button>
        </div>
    @endif

    <!-- ========================================== -->
    <!-- BAHAGIAN 1: TETAPAN BAHASA (DROPDOWN KEMAS)-->
    <!-- ========================================== -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="p-6 sm:p-7 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-[#1B2A4A] text-white flex items-center justify-center shadow-xs shrink-0">
                    <svg class="w-5 h-5 text-[#FF6B4A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 flex items-center gap-2">
                        <span>1. {{ __('Pilihan Bahasa Antara Muka') }}</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ __('Pilih bahasa paparan sistem kegemaran anda') }}
                    </p>
                </div>
            </div>

            <!-- Minimalist Language Dropdown Form -->
            <form action="{{ $langAction }}" method="POST" id="langForm" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                @csrf
                <div class="relative min-w-[240px]">
                    <select name="locale"
                            id="localeSelect"
                            onchange="document.getElementById('langForm').submit()"
                            class="w-full appearance-none pl-4 pr-10 py-2.5 bg-slate-50 hover:bg-slate-100/80 focus:bg-white border-2 border-slate-300 focus:border-[#6B1D2F] rounded-xl text-xs sm:text-sm font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 transition-all cursor-pointer shadow-2xs">
                        <option value="ms" {{ $currentLocale === 'ms' ? 'selected' : '' }}>🇲🇾 Bahasa Melayu (ms)</option>
                        <option value="en" {{ $currentLocale === 'en' ? 'selected' : '' }}>🇬🇧 English (en)</option>
                        <option value="zh" {{ $currentLocale === 'zh' ? 'selected' : '' }}>🇨🇳 中文 / Mandarin (zh)</option>
                        <option value="ar" {{ $currentLocale === 'ar' ? 'selected' : '' }}>🇸🇦 العربية / Arabic (ar)</option>
                        <option value="ru" {{ $currentLocale === 'ru' ? 'selected' : '' }}>🇷🇺 Русский / Russian (ru)</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#6B1D2F] hover:bg-[#541524] text-white text-xs font-bold transition-all shadow-xs shrink-0 cursor-pointer">
                    {{ __('Tukar Bahasa') }}
                </button>
            </form>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- BAHAGIAN 2: KEMAS KINI MAKLUMAT DIRI & FOTO-->
    <!-- ========================================== -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="p-6 sm:p-7 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-[#6B1D2F] text-white flex items-center justify-center shadow-xs shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">2. {{ __('Maklumat Diri & Foto Profil') }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ __('Kemas kini nombor telefon dan foto avatar makmal anda') }}</p>
            </div>
        </div>

        <form action="{{ $profileAction }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-7 space-y-6">
            @csrf

            <!-- FOTO PROFIL SECTION (EDITABLE) -->
            <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200/80 flex flex-col sm:flex-row items-center gap-6">
                <!-- Avatar Preview Box -->
                <div class="relative shrink-0">
                    <template x-if="avatarPreview">
                        <img :src="avatarPreview" alt="Pratonton Avatar" class="w-24 h-24 rounded-full object-cover object-top border-4 border-white shadow-md ring-2 ring-[#6B1D2F]/20">
                    </template>
                    <template x-if="!avatarPreview">
                        @if($user->profile_photo)
                            <img src="{{ asset($user->profile_photo) }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-full object-cover object-top border-4 border-white shadow-md ring-2 ring-[#6B1D2F]/20">
                        @else
                            <div class="w-24 h-24 rounded-full bg-[#1B2A4A] text-white flex items-center justify-center font-bold text-2xl border-4 border-white shadow-md ring-2 ring-[#6B1D2F]/20">
                                {{ $user->initials ?? 'NA' }}
                            </div>
                        @endif
                    </template>

                    <!-- Camera Badge Indicator -->
                    <span class="absolute bottom-0 right-0 w-7 h-7 rounded-full bg-[#FF6B4A] text-white flex items-center justify-center shadow-sm border-2 border-white">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                </div>

                <!-- Upload Controls & Info -->
                <div class="flex-1 text-center sm:text-left space-y-2">
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2.5">
                        <!-- Hidden File Input -->
                        <input type="file"
                               id="avatarInput"
                               name="avatar"
                               accept="image/png,image/jpeg,image/jpg,image/webp"
                               class="hidden"
                               @change="handleAvatarChange($event)">

                        <button type="button"
                                onclick="document.getElementById('avatarInput').click()"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-300 hover:border-[#6B1D2F] hover:text-[#6B1D2F] text-slate-700 text-xs font-bold shadow-2xs transition-all cursor-pointer">
                            <svg class="w-4 h-4 text-[#6B1D2F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span>{{ __('Muat Naik Gambar Baharu') }}</span>
                        </button>

                        <template x-if="avatarPreview">
                            <button type="button"
                                    @click="clearAvatarPreview()"
                                    class="px-3 py-2 text-xs font-semibold text-rose-600 hover:text-rose-800 hover:underline cursor-pointer">
                                {{ __('Batal Pratonton') }}
                            </button>
                        </template>
                    </div>
                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        {{ __('Format disokong: PNG, JPG, JPEG, WEBP (Maksimum 3MB). Nisbah 1:1 disyorkan.') }}
                    </p>
                </div>
            </div>

            <!-- MAKLUMAT AKAUN GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">

                <!-- 1. NAMA PENUH (DIKUNCI / READONLY) -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider">
                            {{ __('Nama Penuh') }}
                        </label>
                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded">
                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            {{ __('Dikunci oleh pihak universiti') }}
                        </span>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input type="text"
                               value="{{ $user->name }}"
                               readonly
                               disabled
                               class="w-full pl-10 pr-4 py-2.5 bg-slate-100 border border-slate-200 text-slate-500 rounded-xl text-xs sm:text-sm font-medium cursor-not-allowed select-none">
                    </div>
                </div>

                <!-- 2. ALAMAT EMEL RASMI (DIKUNCI / READONLY) -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider">
                            {{ __('Alamat Emel Rasmi') }}
                        </label>
                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded">
                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            {{ __('Dikunci oleh pihak universiti') }}
                        </span>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <input type="email"
                               value="{{ $user->email }}"
                               readonly
                               disabled
                               class="w-full pl-10 pr-4 py-2.5 bg-slate-100 border border-slate-200 text-slate-500 rounded-xl text-xs sm:text-sm font-medium cursor-not-allowed select-none">
                    </div>
                </div>

                <!-- 3. NOMBOR TELEFON BIMBIT (BOLEH DIUBAH / EDITABLE) -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider">
                            {{ __('Nombor Telefon Bimbit') }} <span class="text-emerald-600 font-semibold text-[10px] lowercase">({{ __('boleh dikemas kini') }})</span>
                        </label>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4 text-[#6B1D2F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <input type="text"
                               name="phone"
                               value="{{ old('phone', $user->phone) }}"
                               placeholder="+601X-XXXXXXX"
                               class="w-full pl-10 pr-4 py-2.5 bg-white hover:bg-slate-50 focus:bg-white border-2 border-slate-300 focus:border-[#6B1D2F] rounded-xl text-xs sm:text-sm font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 transition-all shadow-2xs">
                    </div>
                </div>

                <!-- 4. USERNAME / NO MATRIK (DIKUNCI / READONLY) -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider">
                            {{ $isAdminView ? 'ID Log Masuk Pentadbir' : __('ID Log Masuk / No. Matrik') }}
                        </label>
                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded">
                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            {{ __('Dikunci oleh pihak universiti') }}
                        </span>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                            </svg>
                        </div>
                        <input type="text"
                               value="{{ $user->username }}"
                               readonly
                               disabled
                               class="w-full pl-10 pr-4 py-2.5 bg-slate-100 border border-slate-200 text-slate-500 rounded-xl text-xs sm:text-sm font-mono cursor-not-allowed select-none">
                    </div>
                </div>

                <!-- 5. JABATAN / FAKULTI (DIKUNCI / READONLY) -->
                <div class="space-y-1.5 md:col-span-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider">
                            {{ $isAdminView ? 'Jawatan / Jabatan' : __('Fakulti / Jabatan') }}
                        </label>
                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded">
                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            {{ __('Dikunci oleh pihak universiti') }}
                        </span>
                    </div>
                    <input type="text"
                           value="{{ $user->department }}"
                           readonly
                           disabled
                           class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 text-slate-500 rounded-xl text-xs sm:text-sm cursor-not-allowed select-none">
                </div>
            </div>

            <!-- Action Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#6B1D2F] hover:bg-[#541524] text-white text-xs sm:text-sm font-bold shadow-md shadow-[#6B1D2F]/20 transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ __('Simpan Profil') }}</span>
                </button>
            </div>
        </form>
    </div>

    <!-- ========================================== -->
    <!-- BAHAGIAN 3: KESELAMATAN & TUKAR KATA LALUAN-->
    <!-- ========================================== -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="p-6 sm:p-7 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-[#1B2A4A] text-white flex items-center justify-center shadow-xs shrink-0">
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">3. {{ __('Keselamatan & Tukar Kata Laluan') }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ __('Lindungi akses akaun anda dengan mengemas kini kata laluan secara berkala') }}</p>
            </div>
        </div>

        <form action="{{ $passwordAction }}" method="POST" class="p-6 sm:p-7 space-y-5">
            @csrf

            <!-- Information Advisory -->
            <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80 text-amber-900 flex items-start gap-3">
                <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-xs leading-relaxed">
                    <strong class="font-bold">Panduan Keselamatan:</strong> Sila gunakan gabungan kata laluan sekurang-kurangnya 6 aksara. Elakkan berkongsi kata laluan anda dengan pengguna lain bagi melindungi integriti rekod makmal.
                </div>
            </div>

            <div class="space-y-4 max-w-xl">
                <!-- Kata Laluan Semasa -->
                <div class="space-y-1.5" x-data="{ show: false }">
                    <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider">
                        {{ __('Kata Laluan Semasa') }} <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'"
                               name="current_password"
                               required
                               placeholder="Masukkan kata laluan semasa anda"
                               class="w-full pl-4 pr-11 py-2.5 bg-slate-50 hover:bg-white focus:bg-white border border-slate-200/90 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] transition-all">
                        <button type="button"
                                @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Kata Laluan Baharu -->
                <div class="space-y-1.5" x-data="{ show: false }">
                    <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider">
                        {{ __('Kata Laluan Baharu') }} <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'"
                               name="password"
                               required
                               placeholder="Minimum 6 aksara"
                               class="w-full pl-4 pr-11 py-2.5 bg-slate-50 hover:bg-white focus:bg-white border border-slate-200/90 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] transition-all">
                        <button type="button"
                                @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Pengesahan Kata Laluan Baharu -->
                <div class="space-y-1.5" x-data="{ show: false }">
                    <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider">
                        {{ __('Sahkan Kata Laluan Baharu') }} <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'"
                               name="password_confirmation"
                               required
                               placeholder="Ulangi kata laluan baharu"
                               class="w-full pl-4 pr-11 py-2.5 bg-slate-50 hover:bg-white focus:bg-white border border-slate-200/90 rounded-xl text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#6B1D2F]/20 focus:border-[#6B1D2F] transition-all">
                        <button type="button"
                                @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Action Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#1B2A4A] hover:bg-[#24365D] text-white text-xs sm:text-sm font-bold shadow-md shadow-[#1B2A4A]/20 transition-all cursor-pointer">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span>{{ __('Kemas Kini Kata Laluan') }}</span>
                </button>
            </div>
        </form>
    </div>

</div>

@push('scripts')
<script>
    function settingsManager() {
        return {
            avatarPreview: null,
            handleAvatarChange(event) {
                const file = event.target.files[0];
                if (!file) return;

                if (!file.type.match('image.*')) {
                    alert('Sila pilih fail imej sahaja (PNG, JPG, JPEG, WEBP).');
                    return;
                }

                if (file.size > 3 * 1024 * 1024) {
                    alert('Saiz imej melebihi had 3MB. Sila pilih fail yang lebih kecil.');
                    return;
                }

                const reader = new FileReader();
                reader.onload = (e) => {
                    this.avatarPreview = e.target.result;
                };
                reader.readAsDataURL(file);
            },
            clearAvatarPreview() {
                this.avatarPreview = null;
                const input = document.getElementById('avatarInput');
                if (input) input.value = '';
            }
        };
    }
</script>
@endpush
