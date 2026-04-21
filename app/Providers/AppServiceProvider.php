<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\ProductSearchProvider;
use App\Services\ProductServices\Providers\EloquentSearchProvider;
use App\Services\ProductServices\Providers\ElasticSearchProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ProductSearchProvider::class, function ($app) {
            $driver = config('services.search.driver', 'eloquent');
            return match ($driver) {
                'elastic' => new ElasticSearchProvider(),
                 default  => new EloquentSearchProvider(),
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        
    }
}
