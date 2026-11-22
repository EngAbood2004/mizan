<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Pick the interface language: the visitor's choice (session), then the
     * language saved on their account, then the browser's preferred language.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locales = config('mizan.locales');

        $locale = $request->session()->get('locale') ?? $request->user()?->locale;

        if (! isset($locales[$locale])) {
            $locale = $request->getPreferredLanguage(array_keys($locales)) ?? 'en';
        }

        app()->setLocale($locale);

        view()->share([
            'locales' => $locales,
            'dir' => $locales[$locale]['dir'],
            'rtl' => $locales[$locale]['dir'] === 'rtl',
        ]);

        return $next($request);
    }
}
