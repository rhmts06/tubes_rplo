<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pemakaian di Blade: @rupiah($angka)
        Blade::directive('rupiah', function (string $expression) {
            return "<?php echo \\App\\Support\\Rupiah::format({$expression}); ?>";
        });
    }
}
