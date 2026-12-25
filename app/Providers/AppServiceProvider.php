<?php

namespace App\Providers;

use App\Support\Img;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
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
        Paginator::defaultView('pagination.giftory');
        Blade::directive('rp', fn ($expr) => "<?php echo \\App\\Support\\Img::rupiah({$expr}); ?>");
    }
}
