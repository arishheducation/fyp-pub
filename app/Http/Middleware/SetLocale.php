<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = ['ms', 'en', 'zh', 'ar', 'ru'];
        
        $locale = session('locale');
        
        if (!$locale && Auth::check() && Auth::user()->locale) {
            $locale = Auth::user()->locale;
            session(['locale' => $locale]);
        }
        
        if ($locale && in_array($locale, $supported)) {
            App::setLocale($locale);
        }
        
        return $next($request);
    }
}

