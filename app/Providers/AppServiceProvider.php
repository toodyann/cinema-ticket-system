<?php

namespace App\Providers;

use Andyabih\LaravelToUML\LaravelToUMLServiceProvider;
use App\Models\Booking;
use App\Policies\BookingPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if ($this->app->environment('local') && config('app.debug') && class_exists(LaravelToUMLServiceProvider::class)) {
            $this->app->register(LaravelToUMLServiceProvider::class);
        }
    }

    public function boot(): void
    {
        Gate::policy(Booking::class, BookingPolicy::class);

        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(60)
            ->by((string) ($request->user()?->getAuthIdentifier() ?? $request->ip())));
    }
}
