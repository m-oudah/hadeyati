<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Compatibility shim for spatie/laravel-ignition v2 with Livewire v4
        if (!class_exists('Livewire\Mechanisms\ComponentRegistry')) {
            $this->app->singleton('Livewire\Mechanisms\ComponentRegistry', function () {
                return new class {
                    public function getClass(string $name): ?string
                    {
                        try {
                            if (app()->bound(\Livewire\Finder\Finder::class)) {
                                return app(\Livewire\Finder\Finder::class)->resolveClassComponentClassName($name);
                            }
                        } catch (\Throwable) {
                        }
                        return $name;
                    }
                };
            });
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
