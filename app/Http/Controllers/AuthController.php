<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        $demoUsers = User::orderByRaw("CASE role WHEN 'admin' THEN 0 WHEN 'student' THEN 1 ELSE 2 END, id ASC")->get();

        return view('auth.login', compact('demoUsers'));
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
