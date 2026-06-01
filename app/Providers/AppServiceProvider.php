<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use App\DeliveryStatus;
use App\Models\Delivery;
use Illuminate\Support\ServiceProvider;
use App\Domain\Notifications\SmsProvider;
use App\Infrastructure\Sms\LogSmsProvider;
use App\Infrastructure\Sms\TwilioSmsProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(SmsProvider::class, TwilioSmsProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.admin', function ($view) {

            if(auth()->check()){

                $assignedDeliveries = auth()->user()
                    ->deliveries()
                    ->where('status', DeliveryStatus::ASSIGNED)
                    ->count();

                $view->with('assignedDeliveries', $assignedDeliveries);
            }

        });
    }
}
