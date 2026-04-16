<?php

namespace App\Providers;

use App\Models\AdvocacyCommitteeMember;
use App\Models\Notification;
use App\Models\Report;
use App\Models\User;
use App\Policies\AdvocacyCommitteeMemberPolicy;
use App\Policies\NotificationPolicy;
use App\Policies\ReportPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::policy(Report::class, ReportPolicy::class);
        Gate::policy(AdvocacyCommitteeMember::class, AdvocacyCommitteeMemberPolicy::class);
        Gate::policy(Notification::class, NotificationPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }
}
