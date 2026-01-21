<?php

namespace Naviisml\Reaper\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;
use Naviisml\Reaper\Jobs\PurgeModels;

class ReaperServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->booted(function () {
            $this->app->make(Schedule::class)
                ->job(new PurgeModels())
                ->hourly()
                ->withoutOverlapping();
        });
    }
}
