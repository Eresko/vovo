<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\ProductSearchProvider;
use App\Services\ProductServices\Decorators\CachedProductSearchProvider;
use App\Services\ProductServices\Providers\EloquentSearchProvider;
use App\Services\ProductServices\Providers\ElasticSearchProvider;
use Illuminate\Contracts\Cache\Repository;
use App\Models\Product;
use App\Observers\ProductObserver;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ProductSearchProvider::class, function ($app) {
            $driver = config('services.search.driver', 'eloquent');
            $baseProvider =  match ($driver) {
                'elastic' => new ElasticSearchProvider(),
                 default  => new EloquentSearchProvider(),
            };

            if (config('services.search.cache_enabled')) {
                return new CachedProductSearchProvider(
                    $baseProvider,
                    $app->make(Repository::class)
                );
            }

            return $baseProvider;

        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Product::observe(ProductObserver::class);
    }
}
