<?php

namespace App\Providers;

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
        \App\Models\Reservasi::observe(\App\Observers\ReservasiObserver::class);
        \App\Models\Pembayaran::observe(\App\Observers\PembayaranObserver::class);

        // Autoload custom helpers
        if (file_exists(app_path('Helpers/index.php'))) {
            require_once app_path('Helpers/index.php');
        }

        // Alias middleware 'admin' jika router tersedia
        if ($this->app->bound('router')) {
            $router = $this->app['router'];
            // register alias only if not exists
            try {
                $router->aliasMiddleware('admin', \App\Http\Middleware\AdminMiddleware::class);
            } catch (\Exception $e) {
                // ignore if already registered
            }
        }
    }
}
