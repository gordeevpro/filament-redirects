<?php

namespace GordeevPro\FilamentRedirects;

use Illuminate\Support\ServiceProvider;

class RedirectsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/filament-redirects.php', 'filament-redirects');
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'filament-redirects');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/filament-redirects.php' => config_path('filament-redirects.php'),
            ], 'filament-redirects-config');

            $this->publishes([
                __DIR__ . '/../database/migrations/create_redirects_table.php.stub' => database_path('migrations/' . date('Y_m_d_His') . '_create_redirects_table.php'),
            ], 'filament-redirects-migrations');

            $this->publishes([
                __DIR__ . '/../resources/lang' => $this->app->langPath('vendor/filament-redirects'),
            ], 'filament-redirects-translations');
        }
    }
}
