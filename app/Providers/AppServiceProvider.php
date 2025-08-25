<?php

namespace App\Providers;
use App\Models\Skin;
use App\Policies\SkinPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AppServiceProvider extends ServiceProvider{

     /**
     * Register any application services.
     */
    protected $policies = [
    Skin::class => SkinPolicy::class,
    ];

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

    }
}