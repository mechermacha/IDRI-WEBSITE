<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applies the visitor's language (Kiswahili / English) and theme
 * (light / dark / system) from long-lived cookies on every page.
 */
class SetLocaleAndTheme
{
    public const LOCALES = ['en', 'sw'];
    public const THEMES = ['system', 'light', 'dark'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->cookie('idri_locale');
        if (! in_array($locale, self::LOCALES, true)) {
            $locale = 'en';
        }

        $theme = $request->cookie('idri_theme');
        if (! in_array($theme, self::THEMES, true)) {
            $theme = 'system';
        }

        app()->setLocale($locale);
        Carbon::setLocale($locale);
        View::share('locale', $locale);
        View::share('theme', $theme);

        return $next($request);
    }
}
