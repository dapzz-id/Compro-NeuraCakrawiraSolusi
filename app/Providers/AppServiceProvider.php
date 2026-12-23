<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

require_once app_path('Support/helpers.php');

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
        Blade::directive('localeNum', function ($expression) {
            return "<?php echo \\App\\Support\\LocaleHelper::formatNumber($expression); ?>";
        });

        \Illuminate\Pagination\Paginator::useTailwind();
    }
}
