<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pagination aux couleurs de la charte (resources/views/vendor/pagination).
        Paginator::defaultView('vendor.pagination.ea-pagination');

        // Dates affichées en français (« lundi 12 mai 2025 »).
        Carbon::setLocale(config('app.locale'));
    }
}
