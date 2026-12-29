<!DOCTYPE html>
<html lang="ms" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akaun Pentadbir | Sistem Pengurusan Makmal Fizik (PUB) - UPSI</title>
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

    <div class="w-full max-w-md sm:max-w-xl bg-white rounded-3xl shadow-2xl border border-slate-200/80 px-5 py-7 sm:px-10 sm:py-9">
        <!-- Logo Rasmi Penuh UPSI -->
        <div class="flex justify-center pb-4">
            <img src="{{ asset('images/logos/logo-upsi-full.png') }}"
                 alt="Logo Rasmi Universiti Pendidikan Sultan Idris (UPSI)"
                 class="h-16 sm:h-20 w-auto max-w-full mx-auto object-contain mix-blend-multiply">
        </div>

        <!-- Tajuk & Sub-teks 1 Baris -->
        <div class="text-center space-y-1 mb-6">
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#6B1D2F]">
                Sistem Pengurusan Makmal Fizik (PUB)
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Daftar Akaun Pentadbir
            </h1>
            <p class="text-[10px] sm:text-xs text-slate-500 whitespace-nowrap tracking-tight">
                Lengkapkan maklumat rasmi UPSI anda untuk mencipta akaun pentadbir baharu.
            </p>
        </div>

        <!-- Paparan Ralat Validasi Umum -->
        @if($errors->any())
            <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-700 font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Borang Pendaftaran Admin (4 Medan Wajib: Nama, Email, Jawatan, Kata Laluan) -->
        <form action="{{ route('admin.register.post') }}" method="POST" class="space-y-3.5" novalidate>
            @csrf

            <!-- 1. Nama -->
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Nama <span class="text-rose-600">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Encik Noor Mazlan Bin Mohamed"
                       autocomplete="name"
                       required
                       class="w-full px-3.5 py-2.5 sm:py-3 bg-white border {{ $errors->has('name') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 focus:border-[#6B1D2F] focus:ring-[#6B1D2F]/20' }} rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition-all">
                @error('name')
                    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- 2. Email -->
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Email <span class="text-rose-600">*</span>
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="XXXXXX@fsmt.upsi.edu.my"
                       autocomplete="email"
                       required
                       class="w-full px-3.5 py-2.5 sm:py-3 bg-white border {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 focus:border-[#6B1D2F] focus:ring-[#6B1D2F]/20' }} rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition-all">
                @error('email')
                    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- 3. Jawatan (Input Teks Biasa) -->
            <div>
                <label for="position" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Jawatan <span class="text-rose-600">*</span>
                </label>
                <input type="text"
                       id="position"
                       name="position"
                       value="{{ old('position') }}"
                       placeholder="Ketua Jabatan Matematik"
                       required
                       class="w-full px-3.5 py-2.5 sm:py-3 bg-white border {{ $errors->has('position') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 focus:border-[#6B1D2F] focus:ring-[#6B1D2F]/20' }} rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition-all">
                @error('position')
                    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- 4. Kata Laluan -->
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Kata Laluan <span class="text-rose-600">*</span>
                </label>
                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Minimum 6 aksara, simbol dan nombor"
                       autocomplete="new-password"
                       required
                       class="w-full px-3.5 py-2.5 sm:py-3 bg-white border {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 focus:border-[#6B1D2F] focus:ring-[#6B1D2F]/20' }} rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition-all">
                @error('password')
                    <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- 5. Sahkan Kata Laluan -->
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Sahkan Kata Laluan <span class="text-rose-600">*</span>
                </label>
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       placeholder="Masukkan semula kata laluan"
                       autocomplete="new-password"
                       required
                       class="w-full px-3.5 py-2.5 sm:py-3 bg-white border {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-200 focus:border-[#6B1D2F] focus:ring-[#6B1D2F]/20' }} rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition-all">
            </div>

            <!-- Butang Daftar -->
            <div class="pt-1.5">
                <button type="submit"
                        class="w-full py-3 px-4 bg-[#1B2A4A] hover:bg-[#24365D] active:bg-[#121C32] text-white text-sm font-bold rounded-xl shadow-md hover:shadow-lg transition-all cursor-pointer touch-manipulation">
                    Daftar Akaun
                </button>
            </div>
        </form>

        <!-- Pautan Kembali ke Log Masuk Admin -->
        <div class="mt-6 pt-4 border-t border-slate-100 text-center text-xs text-slate-600">
            Sudah mempunyai akaun?
            <a href="{{ route('admin.login') }}"
               class="font-bold text-[#6B1D2F] hover:text-[#4A0E17] hover:underline ml-1 touch-manipulation">
                Log Masuk
            </a>
        </div>
    </div>

</body>
</html>
