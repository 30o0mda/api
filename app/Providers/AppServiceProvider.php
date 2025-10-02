<?php

namespace App\Providers;

use App\Events\VerifyEmail;
use App\Events\VerifyMobileByCode;
use App\Listeners\TestListener;
use App\Listeners\VerifyEmailFired;
use App\Listeners\VerifyMobileByCodeFired;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Psy\Readline\Hoa\EventListener;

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
        Event::listen(
            VerifyEmail::class ,
            [VerifyEmailFired::class , 'handle']
        );
          Event::listen(
            VerifyMobileByCode::class ,
            [VerifyMobileByCodeFired::class , 'handle']
        );
    }
}
