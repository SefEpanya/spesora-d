<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiagnosticController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Admin\DashboardController;

// Sitemap XML multilingue pour le référencement
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

/*
|--------------------------------------------------------------------------
| Routes Web SPESORA Diagnostic Flash & Vitrine Multilingue (FR & EN)
|--------------------------------------------------------------------------
|
| Définition des routes publiques, diagnostiques et administratives
| accessibles en français (racine) et en anglais (préfixe /en).
|
*/

$registerAppRoutes = function (?string $locale = null) {
    $prefix = $locale ?: '';
    $namePrefix = $locale ? "{$locale}." : '';

    Route::group(['prefix' => $prefix, 'as' => $namePrefix], function () {
        // Accueil & Catalogue des Prestations SPESORA GROUP
        Route::get('/', [DiagnosticController::class, 'index'])->name('home');
        Route::get('/services', [DiagnosticController::class, 'services'])->name('services');

        // Parcours Diagnostic Flash & Restitution
        Route::prefix('diagnostic')->name('diagnostic.')->group(function () {
            Route::get('/', [DiagnosticController::class, 'create'])->name('create');
            Route::post('/', [DiagnosticController::class, 'store'])->name('store');
            
            Route::get('/{diagnostic}', [ReportController::class, 'show'])->name('report');
            Route::get('/{diagnostic}/print', [ReportController::class, 'print'])->name('print');
            
            // Actions post-diagnostic : Renvoi d'email et demande d'accompagnement consultant
            Route::post('/{diagnostic}/send-email', [DiagnosticController::class, 'sendEmail'])->name('send-email');
            Route::post('/{diagnostic}/request-consulting', [DiagnosticController::class, 'requestConsulting'])->name('request-consulting');
        });

        // Administration & Suivi des Diagnostics (Consultants SPESORA GROUP)
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
            Route::delete('/diagnostic/{diagnostic}', [DashboardController::class, 'destroy'])->name('diagnostic.destroy');
            Route::get('/mail-preview/{type}/{uuid?}', [DashboardController::class, 'previewMail'])->name('mail-preview');
        });
    });
};

// Routes Françaises par défaut (sans préfixe)
$registerAppRoutes();

// Routes Anglaises (avec préfixe /en)
$registerAppRoutes('en');
