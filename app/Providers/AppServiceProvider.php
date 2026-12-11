<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider {
    public function register(): void {}
    public function boot(): void {
        view()->composer('*', function ($view) {
            $settings = \App\Models\SiteSetting::first();
            $view->with('settings', $settings);
        });
    }
}
