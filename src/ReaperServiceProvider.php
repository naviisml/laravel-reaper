<?php

namespace Naviisml\Reaper;

use Naviisml\Package\Commands\InstallCommand;
use Naviisml\Package\Package;
use Naviisml\Package\PackageServiceProvider;

class ReaperServiceProvider extends PackageServiceProvider
{
    /*
     * This class is a Package Service Provider
     */
    public function configurePackage(Package $package): void
    {
        $package
            ->name('laravel-reaper')
            ->hasCommands([
                Commands\PurgeModelsCommand::class,
            ])
            ->hasMigrations([
                '2024_06_07_114311_create_api_keys_table',
            ])
            ->runsMigrations();
    }

    /**
     * Register the package services.
     */
    public function packageRegistered()
    {
        $this->app->register(Providers\ReaperServiceProvider::class);
    }

    /**
     * Boot the package services.
     */
    public function packageBooted()
    {
        // ...
    }
}
