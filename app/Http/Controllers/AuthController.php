<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin() 
                ? redirect()->route('admin.dashboard') 
                : redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $rawMatric = $request->input('matric_no', $request->input('username', ''));

        $request->merge([
            'name' => trim((string) $request->input('name')),
            'matric_no' => strtoupper(trim((string) $rawMatric)),
            'email' => strtolower(trim((string) $request->input('email'))),
            'status' => trim((string) $request->input('status')),
            'faculty' => trim((string) $request->input('faculty')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'matric_no' => ['required', 'string', 'max:50', 'unique:users,matric_no', 'unique:users,username'],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                'unique:users,email',
                'regex:/^[A-Za-z0-9._%+\-]+@siswa\.upsi\.edu\.my$/i',
            ],
            'status' => ['required', 'string', 'max:100'],
            'faculty' => ['required', 'string', 'max:150'],
            'password' => [
                'required',
                'string',
                'min:6',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9]/',
                'confirmed',
            ],
        ], [
            'name.required' => 'Sila masukkan nama penuh anda.',
            'name.min' => 'Nama penuh mestilah sekurang-kurangnya 3 aksara.',
            'matric_no.required' => 'Sila masukkan nombor matrik anda.',
            'matric_no.unique' => 'Nombor matrik ini telah berdaftar dalam sistem PUB.',
            'email.required' => 'Sila masukkan e-mel rasmi siswa UPSI anda.',
            'email.email' => 'Format alamat e-mel tidak sah.',
            'email.unique' => 'Alamat e-mel ini telah berdaftar dalam sistem PUB.',
            'email.regex' => 'Hanya e-mel rasmi siswa UPSI (@siswa.upsi.edu.my) dibenarkan. E-mel peribadi ditolak.',
            'status.required' => 'Sila masukkan status pengajian anda (contoh: Pelajar ISM/ISMP).',
            'faculty.required' => 'Sila masukkan nama fakulti anda (contoh: Fakulti Sains Dan Matematik).',
            'password.required' => 'Sila masukkan kata laluan.',
            'password.min' => 'Kata laluan mestilah sekurang-kurangnya 6 aksara, mengandungi nombor dan simbol.',
            'password.regex' => 'Kata laluan mestilah mengandungi sekurang-kurangnya satu nombor dan satu simbol (cth: @, #, !, $).',
            'password.confirmed' => 'Pengesahan kata laluan tidak sepadan.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['matric_no'],
            'matric_no' => $validated['matric_no'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'student',
            'status' => $validated['status'],
            'credit_score' => 100,
            'department' => $validated['faculty'],
            'faculty' => $validated['faculty'],
            'locale' => 'ms',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Pendaftaran akaun berjaya! Selamat datang ke PUB, ' . $user->name . '.');
    }

    public function showAdminLoginForm(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.admin-login');
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Sila masukkan e-mel rasmi pentadbir anda.',
            'email.email' => 'Format alamat e-mel tidak sah.',
            'password.required' => 'Sila masukkan kata laluan.',
        ]);

        $user = User::whereRaw('LOWER(email) = ?', [$credentials['email']])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'email' => 'E-mel atau kata laluan pentadbir tidak sah.',
            ])->onlyInput('email');
        }

        if (!$user->isAdmin()) {
            return back()->withErrors([
                'email' => 'Akaun ini tidak mempunyai akses pentadbir (admin). Sila gunakan log masuk pelajar.',
            ])->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'))
            ->with('success', 'Selamat datang ke Konsol Pentadbir Makmal Fizik, ' . $user->name . '!');
    }

    public function showAdminRegisterForm(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.admin-register');
    }

    public function adminRegister(Request $request): RedirectResponse
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => strtolower(trim((string) $request->input('email'))),
            'position' => trim((string) $request->input('position')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email', 'unique:users,username'],
            'position' => ['required', 'string', 'max:150'],
            'password' => [
                'required',
                'string',
                'min:6',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9]/',
                'confirmed',
            ],
        ], [
            'name.required' => 'Sila masukkan nama penuh anda.',
            'name.min' => 'Nama penuh mestilah sekurang-kurangnya 3 aksara.',
            'email.required' => 'Sila masukkan e-mel rasmi anda.',
            'email.email' => 'Format alamat e-mel tidak sah.',
            'email.unique' => 'Alamat e-mel ini telah berdaftar dalam sistem PUB.',
            'position.required' => 'Sila masukkan jawatan anda (contoh: Ketua Jabatan Matematik).',
            'password.required' => 'Sila masukkan kata laluan.',
            'password.min' => 'Kata laluan mestilah sekurang-kurangnya 6 aksara, mengandungi nombor dan simbol.',
            'password.regex' => 'Kata laluan mestilah mengandungi sekurang-kurangnya satu nombor dan satu simbol (cth: @, #, !, $).',
            'password.confirmed' => 'Pengesahan kata laluan tidak sepadan.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['email'],
            'matric_no' => null,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
            'position' => $validated['position'],
            'status' => null,
            'credit_score' => 100,
            'department' => $validated['position'],
            'faculty' => null,
            'locale' => 'ms',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Pendaftaran akaun pentadbir berjaya! Selamat datang, ' . $user->name . '.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $input = trim($credentials['username']);

        // Support legacy 'student' alias for demo user D20231106469
        if (strtolower($input) === 'student') {
            $fatinUser = User::where('username', 'D20231106469')->first();
            if ($fatinUser && Hash::check($credentials['password'], $fatinUser->password)) {
                Auth::login($fatinUser, $request->boolean('remember'));
                $request->session()->regenerate();
                return redirect()->intended(route('dashboard'))
                    ->with('success', 'Selamat datang kembali, ' . $fatinUser->name . '!');
            }
        }

        $field = filter_var($input, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$field => $input, 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat datang ke Konsol Pentadbir Makmal Fizik, ' . $user->name . '!');
            }

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return back()->withErrors([
            'username' => 'Nama Pengguna / No. Matrik atau kata laluan tidak sah.',
        ])->onlyInput('username');
    }

    public function quickLogin(string $userKey): RedirectResponse
    {
        $user = is_numeric($userKey) 
            ? User::findOrFail($userKey) 
            : User::where('username', $userKey)->firstOrFail();

        Auth::login($user);
        request()->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Log masuk sebagai Pentadbir: ' . $user->name);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Log masuk sebagai Pelajar: ' . $user->name);
    }

    /**
     * Laluan sedia untuk integrasi OIDC / SSO rasmi MyDigital ID.
     * Jika konfigurasi luar (MYDIGITAL_ID_AUTH_URL) ditetapkan, halakan ke pembekal;
     * jika tidak, buka modal pengesahan MyDigital ID di halaman log masuk.
     */
    public function redirectToMyDigitalId(): RedirectResponse
    {
        $authUrl = env('MYDIGITAL_ID_AUTH_URL');
        if ($authUrl) {
            return redirect()->away($authUrl);
        }

        return redirect()->route('login', ['mydigitalid' => 1]);
    }

    /**
     * Pengesahan log masuk melalui MyDigital ID (simulasi / pautan akaun UPSI).
     */
    public function loginWithMyDigitalId(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mydigital_identity' => ['required', 'string', 'max:100'],
        ], [
            'mydigital_identity.required' => 'Sila pilih akaun UPSI terpaut atau masukkan No. Kad Pengenalan MyDigital ID.',
        ]);

        $identity = trim($validated['mydigital_identity']);
        $digitsOnly = preg_replace('/\D+/', '', $identity);

        // 1. Cari padanan terus melalui No. Matrik / Username atau Emel UPSI
        $user = User::where('username', $identity)
            ->orWhere('email', $identity)
            ->first();

        // 2. Jika pengguna memasukkan No. Kad Pengenalan 12 digit (mod simulasi MyDigital ID)
        if (!$user && strlen($digitsOnly) === 12) {
            $user = User::where('username', 'D20231106469')->first()
                ?? User::where('role', 'student')->first();
        }

        if (!$user) {
            return back()->withErrors([
                'mydigital_identity' => 'Identiti MyDigital ID tidak dapat dipadankan dengan akaun UPSI. Sila masukkan 12 digit No. Kad Pengenalan atau pilih akaun terpaut.',
            ])->withInput();
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Pengesahan MyDigital ID berjaya! Selamat datang, ' . $user->name . '.');
        }

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Pengesahan MyDigital ID berjaya! Selamat datang, ' . $user->name . '.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Anda telah log keluar dengan selamat.');
    }
}
