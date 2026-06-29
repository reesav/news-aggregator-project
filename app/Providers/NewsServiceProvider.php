<?php

namespace App\Providers;

use App\Services\News\NewsAggregatorService;
use App\Services\News\Providers\GuardianApiProvider;
use App\Services\News\Providers\NewsApiProvider;
use App\Services\News\Providers\NewYorkTimesProvider;
use Illuminate\Support\ServiceProvider;

class NewsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(NewsAggregatorService::class, function () {

            return new NewsAggregatorService([

                $this->app->make(NewsApiProvider::class),
                $this->app->make(GuardianApiProvider::class),
                $this->app->make(NewYorkTimesProvider::class),
            ]);

        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
