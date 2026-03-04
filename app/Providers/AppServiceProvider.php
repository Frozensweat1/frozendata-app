<?php

namespace App\Providers;

use App\Models\Bundle;
use App\Models\Network;
use App\Models\Order;
use App\Models\AppSetting;
use App\Models\User;
use App\Policies\BundlePolicy;
use App\Policies\NetworkPolicy;
use App\Policies\OrderPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Schema;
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
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Network::class, NetworkPolicy::class);
        Gate::policy(Bundle::class, BundlePolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        if (! Schema::hasTable('app_settings')) {
            view()->share('appSettings', null);

            return;
        }

        $settings = AppSetting::current();
        if ($settings instanceof AppSetting) {
            config([
                'app.name' => $settings->app_name ?: config('app.name'),
                'services.paystack.currency' => $settings->currency ?: config('services.paystack.currency'),
            ]);
        }

        view()->share('appSettings', $settings);
    }
}
