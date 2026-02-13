<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\ContactRepository;
use App\Repositories\ContactAddressRepository;
use App\Services\ContactService;
use App\Services\ContactAddressService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register Repositories
        $this->app->singleton(ContactRepository::class, function ($app) {
            return new ContactRepository();
        });

        $this->app->singleton(ContactAddressRepository::class, function ($app) {
            return new ContactAddressRepository();
        });

        // Register Services
        $this->app->singleton(ContactAddressService::class, function ($app) {
            return new ContactAddressService(
                $app->make(ContactAddressRepository::class)
            );
        });

        $this->app->singleton(ContactService::class, function ($app) {
            return new ContactService(
                $app->make(ContactRepository::class),
                $app->make(ContactAddressService::class)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
