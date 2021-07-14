<?php

namespace App\Providers;

use App\Http\Models\PatientPlan;
use Illuminate\Support\ServiceProvider;


class ModelObserverProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     */
    public function boot()
    {
        PatientPlan::observe(\App\Observers\PatientPlanObserver::class);
    }

    public function register()
    {
        # code...
    }
}
