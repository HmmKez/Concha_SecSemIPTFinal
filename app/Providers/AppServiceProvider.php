<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\Job;
use App\Models\Portfolio;
use App\Observers\ApplicationObserver;
use App\Policies\JobPolicy;
use App\Policies\PortfolioPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Policies
        Gate::policy(Job::class, JobPolicy::class);
        Gate::policy(Portfolio::class, PortfolioPolicy::class);

        // Observers
        Application::observe(ApplicationObserver::class);
    }
}