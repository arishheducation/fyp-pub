<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED_LOCALES = ['ms', 'en', 'zh', 'ar', 'ru', 'uz'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale') ?: $request->cookie('pub_locale');

        if (!$locale && Auth::check() && Auth::user()->locale) {
            $locale = Auth::user()->locale;
        }

        if ($locale && in_array($locale, self::SUPPORTED_LOCALES, true)) {
            if (session('locale') !== $locale) {
                session(['locale' => $locale]);
            }
            App::setLocale($locale);
        }

        return $next($request);
    }
}

