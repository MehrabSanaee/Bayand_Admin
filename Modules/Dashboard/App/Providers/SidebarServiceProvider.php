<?php

namespace Modules\Dashboard\App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Modules\Support\App\Models\Tickets;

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
        // Share pending tickets count with all views
        View::composer('dashboard::layouts.sidebar', function ($view) {
            $pendingTicketsCount = Tickets::where('status', 1)->count();

            // Share pending settlement requests count with all views
            $pendingSettlementsCount = \Modules\CPG\App\Models\BayandFactors::where('settlement_status', 'pending')->whereNot('user_id' , '67')->count();

            $view->with([
                'pendingTicketsCount' => $pendingTicketsCount,
                'pendingSettlementsCount' => $pendingSettlementsCount
            ]);
        });
    }
}
