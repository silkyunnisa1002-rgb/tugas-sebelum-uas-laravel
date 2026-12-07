<?php

namespace App\Providers;

use App\Models\ProfilPerusahaan;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Bahasa Indonesia untuk pesan validasi dan tanggal
        app()->setLocale('id');
        Carbon::setLocale('id');

        Paginator::useBootstrapFive();

        // Data profil usaha tersedia di semua halaman (navbar, footer, dll)
        View::composer(['layouts.*', 'partials.*', 'page.*', 'admin.*'], function ($view) {
            $view->with('profil', ProfilPerusahaan::current());
        });
    }
}
