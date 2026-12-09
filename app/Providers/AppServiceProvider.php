<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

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
        Gate::define('create-book' ,function(User $user){
            return $user->id === 1;
        });

        Gate::define('set-role',function(User $user){
            return $user->role === "superadmin" || $user->role === "admin";
        });
    }
}
