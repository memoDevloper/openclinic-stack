&lt;?php

namespace OpenClinic\Stack;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;

class ClinicStackServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/openclinic.php', 'openclinic'
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(Router $router): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/openclinic.php' => config_path('openclinic.php'),
            ], 'openclinic-config');
        }

        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
    }
}
