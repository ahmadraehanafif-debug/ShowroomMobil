<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use App\Helpers\PriceHelper;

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
        // Register format price blade directive
        Blade::directive('formatPrice', function ($price) {
            return "<?php echo \App\Helpers\PriceHelper::format($price); ?>";
        });

        // Register format price number blade directive
        Blade::directive('priceNumber', function ($price) {
            return "<?php echo \App\Helpers\PriceHelper::formatNumber($price); ?>";
        });
    }
}
