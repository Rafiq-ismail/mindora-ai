<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLanguages = [
            'ms',
            'en',
            'ar',
            'zh',
            'es',
            'fr',
            'ja',
            'ko',
            'id',
        ];

        $userLanguage = auth()->user()?->preferred_language;

        $sessionLanguage = session('locale', 'ms');

        $locale = $userLanguage ?? $sessionLanguage;

        if (!in_array($locale, $supportedLanguages, true)) {
            $locale = 'ms';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
