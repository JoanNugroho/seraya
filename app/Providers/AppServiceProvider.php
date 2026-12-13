<?php

namespace App\Providers;

use App\Services\Matching\BundleGenerator;
use App\Services\Matching\BundleRanker;
use App\Services\Matching\CompatibilityScorer;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Komponen matching menerima angka dari config/matching.php.
        foreach ([CompatibilityScorer::class, BundleGenerator::class, BundleRanker::class] as $component) {
            $this->app->bind($component, fn () => new $component(config('matching')));
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
