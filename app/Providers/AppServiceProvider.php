<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Services\DendaCalculatorService;
use App\Services\DailyJobServices;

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
        Gate::define('admin', function(User $user) {
            return $user->role_id == 1; // ID 1 itu harus admin
        });

        Gate::define('user', function(User $user) {
            return $user->role_id == 2; // ID 2 itu harus user
        });

        Gate::define('admin-user', function(User $user) {
            return in_array($user->role_id, [1,2]);
        });

        DailyJobServices::run('denda_harian', function () {
            DendaCalculatorService::processDaily();
        });
    }
}
