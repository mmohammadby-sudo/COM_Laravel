<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\ProductRepository;
use App\Repositories\Interface\IProductRepository;
use App\Services;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

        $this->app->bind(IProductRepository::class,ProductRepository::class);
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('viewAllUsers',function($user){
            return $user->userType==='admin';
        });  
    


  
        Gate::define('canEditProfile',function($user,$userEmail)
    {
        return strtoupper($user->email)=== strtoupper($userEmail);
    });
    
    
    }
}
