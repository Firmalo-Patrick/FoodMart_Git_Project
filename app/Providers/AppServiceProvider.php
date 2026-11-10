<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Food;
use App\Policies\V1\FoodPolicy;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Policies\V1\UserPolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Product models are protected by FoodPolicy
        Gate::policy(Food::class, FoodPolicy::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Foods models are protected by FoodPolicy
        Gate::policy(Food::class, FoodPolicy::class);
        // User models are protected by UserPolicy
        Gate::policy(User::class, UserPolicy::class);
    }
}
