<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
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
        // Global school name
    View::composer('*', function ($view) {
        $view->with('school', 'University of Mindanao');
    });

    // Custom Blade directives
    Blade::directive('upper', fn($text) => "<?php echo strtoupper($text); ?>");
    Blade::directive('lower', fn($text) => "<?php echo strtolower($text); ?>");

    }
}
