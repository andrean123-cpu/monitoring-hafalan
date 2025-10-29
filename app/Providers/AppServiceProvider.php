<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use App\Models\Siswa;
use App\Observers\SiswaObserver;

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
        Blade::component('siswa-layout', \App\View\Components\SiswaLayout::class);

        // Register model observers
        Siswa::observe(SiswaObserver::class);
    }
}
