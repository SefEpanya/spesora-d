<?php

if (!function_exists('localized_route')) {
    /**
     * Génère une URL localisée selon la locale active (fr ou en).
     */
    function localized_route(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        $locale = app()->getLocale();
        $targetName = ($locale === 'en') ? "en.{$name}" : $name;

        if (\Illuminate\Support\Facades\Route::has($targetName)) {
            return route($targetName, $parameters, $absolute);
        }

        return route($name, $parameters, $absolute);
    }
}

if (!function_exists('switch_locale_url')) {
    /**
     * Génère l'URL équivalente pour basculer entre FR et EN.
     */
    function switch_locale_url(string $targetLocale): string
    {
        $currentPath = request()->path();
        $queryString = request()->getQueryString() ? '?' . request()->getQueryString() : '';

        // Nettoyer le préfixe en du chemin actuel
        $cleanPath = preg_replace('#^en(/|$)#', '', $currentPath);
        $cleanPath = trim((string) $cleanPath, '/');

        if ($targetLocale === 'en') {
            return url($cleanPath ? "en/{$cleanPath}" : 'en') . $queryString;
        }

        return url($cleanPath ? $cleanPath : '/') . $queryString;
    }
}
