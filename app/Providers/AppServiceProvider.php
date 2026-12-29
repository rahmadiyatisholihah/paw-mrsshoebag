<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Console\ServeCommand;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // "php artisan serve" ikut membaca config/php/upload.ini, jadi batas upload sama di semua laptop
        // tanpa mengubah php.ini. Pengaturan PHP yang sudah ada tetap dipakai.
        if ($this->app->runningInConsole()) {
            $_ENV['PHP_INI_SCAN_DIR'] = getenv('PHP_INI_SCAN_DIR') . PATH_SEPARATOR . config_path('php');
            ServeCommand::$passthroughVariables[] = 'PHP_INI_SCAN_DIR';
        }
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        if ((isset($_ENV['VERCEL']) || getenv('VERCEL')) && config('laundry.auto_migrate_on_boot') && ! $this->app->runningInConsole() && ! file_exists('/tmp/db_ready')) {
            $needsSeed = ! Schema::hasTable('categories');
            Artisan::call('migrate', ['--force' => true]);
            if ($needsSeed) {
                Artisan::call('db:seed', ['--force' => true]);
            }
            @file_put_contents('/tmp/db_ready', '1');
        }

        RateLimiter::for('register', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));
        RateLimiter::for('booking', fn (Request $request) => Limit::perMinute(15)->by($request->ip()));
        RateLimiter::for('payment-init', fn (Request $request) => Limit::perMinute(20)->by($request->ip()));
        RateLimiter::for('order-cancel', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));
        RateLimiter::for('xendit-webhook', fn (Request $request) => Limit::perMinute(60)->by($request->ip()));

        Paginator::defaultView('partials.pagination');

        // Pakai @rupiah($angka) di Blade -> "Rp 50.000"
        Blade::directive('rupiah', function ($expression) {
            return "<?php echo 'Rp&nbsp;' . number_format((int) ($expression), 0, ',', '.'); ?>";
        });
    }
}
