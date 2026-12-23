<?php

namespace App\Providers;

use App\Prototype\Content;
use App\Prototype\State;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Content::class);
        $this->app->singleton(State::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($url = config('academy.static_url')) {
            URL::forceRootUrl($url);
            URL::forceScheme(parse_url($url, PHP_URL_SCHEME));
        }

        View::share([
            'content' => $this->app->make(Content::class),
            'state' => $this->app->make(State::class),
        ]);
    }
}
