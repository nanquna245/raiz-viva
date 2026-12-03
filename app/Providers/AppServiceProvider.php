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
        \Illuminate\Pagination\Paginator::useBootstrapFive();

        // No servidor com HTTPS ativo: garante que todos os links saem em https://
        // (ativar com FORCE_HTTPS=true no .env só depois de o certificado SSL estar a funcionar)
        if (filter_var(env('FORCE_HTTPS', false), FILTER_VALIDATE_BOOL)) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
    }
}
