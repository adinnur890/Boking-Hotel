<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Pastikan Laravel mengenali komponen Blade kustom
        Blade::component('input', 'components.input');
        Blade::component('select', 'components.select');
        Blade::component('section', 'components.section');
        Blade::component('reservasi-summary', 'components.reservasi-summary');
    }
}
