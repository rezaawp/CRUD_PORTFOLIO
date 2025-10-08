<?php

namespace App\Providers;

use App\Models\PlanPICTeam;
use App\Observers\PlanPICTeamObserver;
use Clockwork\Support\Vanilla\Clockwork;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Config::set('app.timezone', 'Asia/Jakarta');
    }
}
