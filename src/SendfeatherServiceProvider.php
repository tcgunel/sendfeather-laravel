<?php

namespace Sendfeather\Laravel;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;

class SendfeatherServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/sendfeather.php', 'sendfeather');

        $this->app->singleton(SendfeatherClient::class, function () {
            return new SendfeatherClient(
                apiKey: config('sendfeather.api_key'),
                endpoint: config('sendfeather.endpoint'),
                timeout: (int) config('sendfeather.timeout', 15),
            );
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/sendfeather.php' => config_path('sendfeather.php'),
        ], 'sendfeather-config');

        Mail::extend('sendfeather', function () {
            return new SendfeatherTransport($this->app->make(SendfeatherClient::class));
        });
    }
}
