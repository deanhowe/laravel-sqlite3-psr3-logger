<?php

namespace DeanHowe\LaravelSqliteLogDb\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use DeanHowe\LaravelSqliteLogDb\SqliteLogServiceProvider;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpDatabase();
    }

    protected function getPackageProviders($app)
    {
        return [
            SqliteLogServiceProvider::class,
            //\DeanHowe\LaravelSqliteLogDb\LogViewerServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        config()->set('database.default', 'testing');
        $connection = [
            'driver' => 'sqlite',
            'database' => ':memory:',
        ];
        config()->set('database.connections.testing', $connection);
        config()->set('database.connections.custom', $connection);
    }

    protected function defineRoutes($router): void
    {
        // Exercise the package routes only inside Testbench's application.
        require __DIR__ . '/../routes/api.php';
    }

    protected function setUpDatabase()
    {
        $migration = include __DIR__.'/../database/migrations/create_laravel_log_table.php.stub';

        // Migrate default connection
        config()->set('logging.channels.db.connection', null);
        $migration->up();

        // Migrate custom connection
        config()->set('logging.channels.db.connection', 'custom');
        $migration->up();

        // Reset to default connection
        config()->set('logging.channels.db.connection', null);
    }
}
