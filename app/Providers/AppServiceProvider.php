<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema; // <-- Yeh line add karein
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Yeh line add karein (String length issue fix karne ke liye)
        Schema::defaultStringLength(191); 

        // Admin Gate
        Gate::define('admin', function (User $user) {
            return $user->role === 'admin';
        });

        // Vendor Gate
        Gate::define('vendor', function (User $user) {
            return $user->role === 'vendor';
        });

        // User Gate (Normal customer)
        Gate::define('user', function (User $user) {
            return $user->role === 'user';
        });
    }
}
