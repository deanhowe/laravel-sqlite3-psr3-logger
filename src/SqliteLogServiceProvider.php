<?php

namespace DeanHowe\LaravelSqliteLogDb;

use DeanHowe\LaravelSqliteLogDb\Commands\StoreTestResultsCommand;
use Illuminate\Support\Facades\Route;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class SqliteLogServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('laravel-log-db')
            ->hasMigration('create_laravel_log_table');
            //->hasMigration('create_test_logger_tables')
            //->hasRoutes('api')
            //->hasCommand(StoreTestResultsCommand::class);
    }

    public function packageBooted()
    {
        //$this->loadRoutesFrom(__DIR__.'/../routes/api.php');
    }
}
