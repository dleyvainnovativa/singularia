<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Load global helpers (setting(), wa_link()). Also registered in
        // composer.json "autoload.files" — this require is a belt-and-braces
        // fallback so helpers work even before a composer dump-autoload.
        require_once app_path('Support/helpers.php');
    }

    public function boot(): void
    {
        // Admin pagination is rendered with Bootstrap 5 markup.
        Paginator::useBootstrapFive();

        // Settings themselves are read lazily (and cached) via the setting()
        // helper, so there is nothing to eager-load here — which also avoids
        // hitting the DB on a fresh install before migrations have run.
    }
}
