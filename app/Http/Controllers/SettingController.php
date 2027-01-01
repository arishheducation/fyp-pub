<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Display settings page for authenticated user (redirects admins to Admin Console settings).
     */
    public function index(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user && $user->isAdmin()) {
            return redirect()->route('admin.settings.index');
        }

        return view('settings.index', $this->settingsViewData($user));
    }

    /**
     * Display dedicated Admin Console settings page using AdminLayout.
     */
    public function adminIndex(): View
    {
        $user = Auth::user();

        return view('admin.settings', $this->settingsViewData($user));
    }

    /**
     * Shared view payload for both Admin & Student settings views.
     */
    private function settingsViewData($user): array
    {
        $currentLocale = session('locale', $user->locale ?? App::getLocale());

        $languages = [
            'ms' => [
                'code' => 'ms',
                'name' => 'Bahasa Melayu',
                'native' => 'Bahasa Melayu',
                'flag' => '🇲🇾',
                'description' => 'Bahasa Rasmi Makmal UPSI',
            ],
            'en' => [
                'code' => 'en',
                'name' => 'English',
                'native' => 'English (US/UK)',
                'flag' => '🇬🇧',
                'description' => 'International Standard',
            ],
            'zh' => [
                'code' => 'zh',
                'name' => '中文',
                'native' => '普通话 / 简体中文',
                'flag' => '🇨🇳',
                'description' => 'Mandarin Simplified',
            ],
            'ar' => [
                'code' => 'ar',
                'name' => 'العربية',
                'native' => 'اللغة العربية الفصحى',
                'flag' => '🇸🇦',
                'description' => 'Standard Arabic',
            ],
            'ru' => [
                'code' => 'ru',
                'name' => 'Русский',
                'native' => 'Русский язык',
                'flag' => '🇷🇺',
                'description' => 'Russian Standard',
            ],
            'uz' => [
                'code' => 'uz',
                'name' => 'Oʻzbekcha',
                'native' => 'Oʻzbek tili (Lotin)',
                'flag' => '🇺🇿',
                'description' => 'Uzbek Standard',
            ],
        ];

        return compact('user', 'currentLocale', 'languages');
    }

    /**
     * Update user language preference.
     */
    public function updateLanguage(Request $request): RedirectResponse
    {
        $request->validate([
            'locale' => ['required', 'string', Rule::in(['ms', 'en', 'zh', 'ar', 'ru', 'uz'])],
        ]);

        $locale = $request->input('locale');
        session(['locale' => $locale]);
        App::setLocale($locale);

        $user = Auth::user();
        if ($user) {
            $user->locale = $locale;
            $user->save();
        }

        $messages = [
            'ms' => 'Pilihan bahasa antara muka berjaya dikemas kini kepada Bahasa Melayu.',
            'en' => 'Interface language preference successfully updated to English.',
            'zh' => '界面语言偏好设置已成功更新为中文 (Mandarin)。',
            'ar' => 'تم تحديث تفضيلات لغة الواجهة بنجاح إلى اللغة العربية.',
            'ru' => 'Языковые настройки интерфейса успешно обновлены на Русский.',
            'uz' => 'Interfeys tili Oʻzbek tiliga muvaffaqiyatli yangilandi.',
        ];

        $message = $messages[$locale] ?? __('Pilihan bahasa antara muka berjaya dikemas kini.');

        return back()
            ->withCookie(cookie('pub_locale', $locale, 60 * 24 * 365))
            ->with('success_language', $message);
    }

    /**
     * Update user profile information & avatar.
     * Note: Name and email are locked by university administration. Only avatar and phone can be edited.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'phone' => ['nullable', 'string', 'max:30'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ], [
            'avatar.image' => __('Fail yang dimuat naik mestilah fail imej.'),
            'avatar.mimes' => __('Format imej yang disokong adalah JPEG, PNG, JPG atau WEBP.'),
            'avatar.max' => __('Saiz imej tidak boleh melebihi 3MB.'),
        ]);

        // Handle Avatar upload
        if ($request->hasFile('avatar')) {
            $avatarDir = public_path('images/avatars');
            if (!is_dir($avatarDir)) {
                mkdir($avatarDir, 0755, true);
            }

            $file = $request->file('avatar');
            $extension = $file->getClientOriginalExtension() ?: 'png';
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . strtolower($extension);

            $file->move($avatarDir, $filename);

            // Delete previous custom avatar if exists
            if ($user->profile_photo && str_starts_with(basename($user->profile_photo), 'avatar_')) {
                $oldPath = public_path(ltrim($user->profile_photo, '/'));
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $user->profile_photo = '/images/avatars/' . $filename;
        }

        // Only phone number is updatable (name and email remain permanently locked)
        if (array_key_exists('phone', $validated)) {
            $user->phone = $validated['phone'];
        }

        $user->save();

        return back()->with('success_profile', __('Maklumat profil peribadi anda telah berjaya disimpan.'));
    }

    /**
     * Update user password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => __('Sila masukkan kata laluan semasa anda.'),
            'password.required' => __('Sila masukkan kata laluan baharu.'),
            'password.min' => __('Kata laluan baharu mestilah sekurang-kurangnya 6 aksara.'),
            'password.confirmed' => __('Pengesahan kata laluan baharu tidak sepadan.'),
        ]);

        if (!Hash::check($request->input('current_password'), $user->password)) {
            return back()->withErrors([
                'current_password' => __('Kata laluan semasa yang dimasukkan adalah salah.'),
            ])->withInput();
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        return back()->with('success_password', __('Kata laluan akaun anda telah berjaya dikemas kini. Sila gunakan kata laluan baharu ini pada log masuk seterusnya.'));
    }
}

