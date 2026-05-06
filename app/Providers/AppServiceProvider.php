<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use App\Helpers\StringHelper;
use App\Services\BrevoService;
use Illuminate\Mail\MailManager;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Daftarkan helper sebagai singleton agar bisa dipanggil lewat service container
        $this->app->singleton('stringHelper', function () {
            return new StringHelper();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);

        // Register Brevo mail transport
        $this->app->make('mail.manager')->extend('brevo', function () {
            return new BrevoService(
                $this->app['guzzle.client']
            );
        });
    }
}
