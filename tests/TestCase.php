<?php

namespace DeanHowe\LaravelSqliteLogDb\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use DeanHowe\LaravelSqliteLogDb\SqliteLogServiceProvider;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        sleep(0.2);
        parent::setUp();

        //$this->setUpDatabase();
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
        config()->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
        ]);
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
