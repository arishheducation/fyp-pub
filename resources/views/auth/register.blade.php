<!DOCTYPE html>
<html lang="ms" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akaun | Sistem Pengurusan Makmal Fizik (PUB) - UPSI</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <!-- Vite CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-dvh flex items-center justify-center p-4 sm:p-6 lg:p-8 font-serif bg-slate-100/90 antialiased">

    <div class="w-full max-w-md sm:max-w-lg bg-white rounded-3xl shadow-2xl border border-slate-200/80 px-6 py-7 sm:px-10 sm:py-9">
        <!-- Logo Rasmi Penuh UPSI -->
        <div class="flex justify-center pb-4">
            <img src="{{ asset('images/logos/logo-upsi-full.png') }}"
                 alt="Logo Rasmi Universiti Pendidikan Sultan Idris (UPSI)"
                 class="h-16 sm:h-20 w-auto max-w-full mx-auto object-contain mix-blend-multiply">
        </div>

        <!-- Tajuk -->
        <div class="text-center space-y-1 mb-6">
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#6B1D2F]">
                Sistem Pengurusan Makmal Fizik (PUB)
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Daftar Akaun Pelajar
            </h1>
            <p class="text-xs sm:text-sm text-slate-500">
                Lengkapkan maklumat rasmi UPSI anda untuk mencipta akaun baharu.
            </p>
        </div>

        <!-- Paparan Ralat Validasi Umum -->
        @if($errors->any())
            <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-700 font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Borang Pendaftaran -->
        <form action="{{ route('register.post') }}" method="POST" class="space-y-4" novalidate>
            @csrf

            <!-- Nama Penuh -->
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Nama Penuh <span class="text-rose-600">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Ahmad Danial Bin Razak"
                       autocomplete="name"
                       required
                       class="w-full px-3.5 py-2.5 sm:py-3 bg-white border {{ $errors->has('name') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 focus:border-[#6B1D2F] focus:ring-[#6B1D2F]/20' }} rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition-all">
                @error('name')
                    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nombor Matrik -->
            <div>
                <label for="username" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Nombor Matrik <span class="text-rose-600">*</span>
                </label>
                <input type="text"
                       id="username"
                       name="username"
                       value="{{ old('username') }}"
                       placeholder="D20231106XXX"
                       autocomplete="username"
                       required
                       class="w-full px-3.5 py-2.5 sm:py-3 bg-white border {{ $errors->has('username') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 focus:border-[#6B1D2F] focus:ring-[#6B1D2F]/20' }} rounded-xl text-sm text-slate-800 placeholder:text-slate-400 uppercase focus:outline-none focus:ring-2 transition-all">
                @error('username')
                    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- E-mel Siswa UPSI -->
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    E-mel Siswa <span class="text-rose-600">*</span>
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="d20231106xxx@siswa.upsi.edu.my"
                       autocomplete="email"
                       required
                       class="w-full px-3.5 py-2.5 sm:py-3 bg-white border {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 focus:border-[#6B1D2F] focus:ring-[#6B1D2F]/20' }} rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition-all">
                <p class="mt-1 text-[11px] text-slate-500">
                    Gunakan e-mel rasmi berdomain <span class="font-mono font-semibold text-slate-700">@siswa.upsi.edu.my</span> sahaja.
                </p>
                @error('email')
                    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kata Laluan & Sahkan Kata Laluan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Kata Laluan <span class="text-rose-600">*</span>
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Minimum 6 aksara"
                           autocomplete="new-password"
                           required
                           class="w-full px-3.5 py-2.5 sm:py-3 bg-white border {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 focus:border-[#6B1D2F] focus:ring-[#6B1D2F]/20' }} rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition-all">
                    @error('password')
                        <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Sahkan Kata Laluan <span class="text-rose-600">*</span>
                    </label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           placeholder="Ulang kata laluan"
                           autocomplete="new-password"
                           required
                           class="w-full px-3.5 py-2.5 sm:py-3 bg-white border border-slate-200 focus:border-[#6B1D2F] focus:ring-[#6B1D2F]/20 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition-all">
                </div>
            </div>

            <!-- Butang Daftar -->
            <div class="pt-1">
                <button type="submit"
                        class="w-full py-3 px-4 bg-[#1B2A4A] hover:bg-[#24365D] active:bg-[#121C32] text-white text-sm font-bold rounded-xl shadow-md hover:shadow-lg transition-all cursor-pointer touch-manipulation">
                    Daftar Akaun
                </button>
            </div>
        </form>

        <!-- Pautan Kembali ke Log Masuk -->
        <div class="mt-6 pt-4 border-t border-slate-100 text-center text-xs text-slate-600">
            Sudah mempunyai akaun?
            <a href="{{ route('login') }}"
               class="font-bold text-[#6B1D2F] hover:text-[#4A0E17] hover:underline ml-1 touch-manipulation">
                Log Masuk
            </a>
        </div>
    </div>

</body>
</html>
