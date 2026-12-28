<?php

namespace App\Providers;

use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');

        View::composer('components.layouts.public', function ($view) {
            if (! $view->offsetExists('siteSettings')) {
                $settings = Schema::hasTable('settings') ? Setting::allMap() : [];
                $view->with('siteSettings', $settings);
            }
        });
    }
}
