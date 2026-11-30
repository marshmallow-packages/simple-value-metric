<?php

namespace Marshmallow\SimpleValueMetric;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Laravel\Nova\Events\ServingNova;
use Laravel\Nova\Http\Middleware\Authenticate;
use Laravel\Nova\Http\Middleware\Authorize;
use Laravel\Nova\Nova;

class CardServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->app->booted(function () {
            $this->routes();
        });

        Nova::serving(function (ServingNova $event) {
            Nova::script('simple-value-metric', __DIR__.'/../dist/js/card.js');
            Nova::style('simple-value-metric', __DIR__.'/../dist/css/card.css');
        });
    }

    /**
     * Register the card's routes.
     *
     * @return void
     */
    protected function routes()
    {
        if ($this->app->routesAreCached()) {
            return;
        }

        // The `nova` group holds no authentication since Nova 4. Authenticate
        // and Authorize (the `viewNova` gate) are added explicitly, so the
        // routes do not depend on the `nova.api_middleware` config of a project.
        Route::middleware(['nova', Authenticate::class, Authorize::class])
                ->prefix('nova-vendor/simple-value-metric')
                ->group(__DIR__.'/../routes/api.php');
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
