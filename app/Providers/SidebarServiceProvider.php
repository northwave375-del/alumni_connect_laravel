<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Services\SidebarService;

class SidebarServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Share sidebar data with all admin views
        View::composer('layouts.admin', function ($view) {
            $sidebarData = SidebarService::getSidebarData();
            $view->with('sidebarData', $sidebarData);
        });
    }
}