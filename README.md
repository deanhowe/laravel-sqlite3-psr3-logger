
# Laravel Database Logger

[![Latest Version on Packagist](https://img.shields.io/packagist/v/deanhowe/laravel-sqlite3-psr3-logger.svg?style=flat-square)](https://packagist.org/packages/deanhowe/laravel-sqlite3-psr3-logger)
[![GitHub Tests Action Status](https://github.com/deanhowe/laravel-sqlite3-psr3-logger/actions/workflows/run-tests.yml/badge.svg)](https://github.com/deanhowe/laravel-sqlite3-psr3-logger/actions/workflows/run-tests.yml)
[![GitHub Code Style Action Status](https://github.com/deanhowe/laravel-sqlite3-psr3-logger/actions/workflows/php-cs-fixer.yml/badge.svg)](https://github.com/deanhowe/laravel-sqlite3-psr3-logger/actions/workflows/php-cs-fixer.yml)
[![Total Downloads](https://img.shields.io/packagist/dt/deanhowe/laravel-sqlite3-psr3-logger.svg?style=flat-square)](https://packagist.org/packages/deanhowe/laravel-sqlite3-psr3-logger)

This package provides:

1. A custom log driver for storing Laravel log messages in the database
2. A PHPUnit extension for storing test results in the database

This release requires Laravel 12 and PHP 8.2 or newer. For SQLite logging, enable the PDO SQLite extension.

```php
use Illuminate\Support\Facades\Log;

Log::channel('db')->info('Your message');
```

## Installation

Install the package via Composer:

```bash
composer require deanhowe/laravel-sqlite3-psr3-logger
```

Publish and run the migrations:

```bash
php artisan vendor:publish --tag="log-db-migrations"
php artisan migrate
```

Next, configure the database channel in `config/logging.php`:

```php
use DeanHowe\LaravelSqliteLogDb\DatabaseLogger;

return [
    'channels' => [
        'db' => [
            'driver'     => 'custom',
            'via'        => DatabaseLogger::class,
            'connection' => env('LOG_DB_CONNECTION'), // Optional, defaults to app's DB connection
            'days'       => 7, // Optional, retention period in days
            'level'      => env('LOG_LEVEL', 'debug'), // Optional
        ],
    ]   
]
```

## Usage

To use the database channel, either:

- Add it to the stack channel for combined logging:
```php
// config/logging.php
return [
    'channels' => [
        'stack' => [
            'channels' => ['single', 'db'],
        ],
        // other channels
    ]
]
```
- Log directly to the database:

```php
use Illuminate\Support\Facades\Log;

Log::channel('db')->info('Your log message');
```

### Fallback channel

If the database is unavailable, you can define a fallback channel to handle logs:

```php
// config/logging.php

return [
    'channels' => [
        'fallback' => [
            'channels' => ['single'],
        ],
    ]   
]
```

If no fallback channel is defined it will default to the `single` channel.

### Pruning the logs
To automatically delete logs older than a specified number of days, set the `days` key in the configuration and schedule log pruning:

```php
$schedule->command('model:prune', [
    '--model' => [
        \DeanHowe\LaravelSqliteLogDb\Models\LogMessage::class,
    ],
])->daily();
```

## API Endpoints

The test application loads the log routes explicitly. Installing the package leaves these routes disabled. Log messages can contain sensitive application data.

### Log Messages API

#### List Log Messages

```
GET /api/testing-api/logs
```

Returns a paginated list of log messages.

##### Query Parameters

| Parameter | Description | Default |
|-----------|-------------|---------|
| per_page | Number of items per page | 15 |
| order_by | Field to order by | logged_at |
| direction | Sort direction (asc or desc) | desc |
| level | Filter by log level (e.g., info, error, warning) | null |
| search | Search in message content | null |

##### Example Response

```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "level_name": "ERROR",
      "level": 400,
      "message": "Error message example",
      "logged_at": "2023-07-28T12:00:00.000000Z",
      "context": {"user_id": 123},
      "extra": {}
    }
  ],
  "per_page": 15,
  "total": 1,
  "last_page": 1
}
```

#### Get Single Log Message

```
GET /api/testing-api/logs/{id}
```

Returns a specific log message by ID.

##### Example Response

```json
{
  "id": 1,
  "level_name": "ERROR",
  "level": 400,
  "message": "Error message example",
  "logged_at": "2023-07-28T12:00:00.000000Z",
  "context": {"user_id": 123},
  "extra": {}
}
```

### Test Results API

The Test Results API leverages Spatie's Laravel Data package for nesting and transformation of data. This allows for efficient loading of related data and customization of the response structure.

#### List Test Runs

```
GET /api/testing-api/test-runs
```

Returns a paginated list of test runs.

##### Query Parameters

| Parameter | Description | Default |
|-----------|-------------|---------|
| per_page | Number of items per page | 15 |
| order_by | Field to order by | created_at |
| direction | Sort direction (asc or desc) | desc |
| project_id | Filter by project ID | null |
| branch | Filter by branch name | null |
| commit_hash | Filter by commit hash | null |
| include_suites | Include test suites in the response | false |
| include_cases | Include test cases in the response (requires include_suites=true) | false |

##### Example Response

```json
{
  "data": [
    {
      "id": 1,
      "project_id": "my-project",
      "branch": "main",
      "commit_hash": "abcdef1234",
      "timestamp": "2023-07-28T12:00:00.000000Z",
      "total_tests": 10,
      "passed_tests": 8,
      "failed_tests": 1,
      "error_tests": 0,
      "skipped_tests": 1,
      "total_time": 1.25,
      "created_at": "2023-07-28T12:00:00.000000Z",
      "updated_at": "2023-07-28T12:00:00.000000Z"
    }
  ],
  "links": {
    "first": "http://example.com/api/testing-api/test-runs?page=1",
    "last": "http://example.com/api/testing-api/test-runs?page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "path": "http://example.com/api/testing-api/test-runs",
    "per_page": 15,
    "to": 1,
    "total": 1
  }
}
```

#### Get Single Test Run

```
GET /api/testing-api/test-runs/{id}
```

Returns a specific test run by ID.

##### Query Parameters

| Parameter | Description | Default |
|-----------|-------------|---------|
| include_suites | Include test suites in the response | false |
| include_cases | Include test cases in the response (requires include_suites=true) | false |

##### Example Response with Nested Data

```json
{
  "id": 1,
  "project_id": "my-project",
  "branch": "main",
  "commit_hash": "abcdef1234",
  "timestamp": "2023-07-28T12:00:00.000000Z",
  "total_tests": 10,
  "passed_tests": 8,
  "failed_tests": 1,
  "error_tests": 0,
  "skipped_tests": 1,
  "total_time": 1.25,
  "suites": [
    {
      "id": 1,
      "test_run_id": 1,
      "name": "Feature Tests",
      "file": "tests/Feature",
      "tests": 5,
      "assertions": 10,
      "errors": 0,
      "failures": 1,
      "skipped": 0,
      "time": 0.75,
      "cases": [
        {
          "id": 1,
          "test_suite_id": 1,
          "name": "test_example",
          "class_name": "Tests\\Feature\\ExampleTest",
          "file": "tests/Feature/ExampleTest.php",
          "line": 10,
          "assertions": 1,
          "status": "passed",
          "time": 0.15
        }
      ]
    }
  ],
  "created_at": "2023-07-28T12:00:00.000000Z",
  "updated_at": "2023-07-28T12:00:00.000000Z"
}
```

#### List Test Suites

```
GET /api/testing-api/test-suites
```

Returns a paginated list of test suites.

##### Query Parameters

| Parameter | Description | Default |
|-----------|-------------|---------|
| per_page | Number of items per page | 15 |
| order_by | Field to order by | created_at |
| direction | Sort direction (asc or desc) | desc |
| test_run_id | Filter by test run ID | null |
| name | Filter by suite name (partial match) | null |
| include_cases | Include test cases in the response | false |

#### Get Single Test Suite

```
GET /api/testing-api/test-suites/{id}
```

Returns a specific test suite by ID.

##### Query Parameters

| Parameter | Description | Default |
|-----------|-------------|---------|
| include_cases | Include test cases in the response | false |

#### List Test Cases

```
GET /api/testing-api/test-cases
```

Returns a paginated list of test cases.

##### Query Parameters

| Parameter | Description | Default |
|-----------|-------------|---------|
| per_page | Number of items per page | 15 |
| order_by | Field to order by | created_at |
| direction | Sort direction (asc or desc) | desc |
| test_suite_id | Filter by test suite ID | null |
| status | Filter by status (passed, failed, error, skipped) | null |
| name | Filter by case name (partial match) | null |
| class_name | Filter by class name (partial match) | null |

#### Get Single Test Case

```
GET /api/testing-api/test-cases/{id}
```

Returns a specific test case by ID.

## PHPUnit Logger Extension

This package includes a PHPUnit extension that stores test results in the database. This allows you to track test runs over time and analyze test performance.

### Installation

1. Configure PHPUnit to use the extension by adding the following to your `phpunit.xml` file:

```xml
<extensions>
    <extension class="DeanHowe\LaravelSqliteLogDb\PhpUnitLoggerExtension"/>
</extensions>
```

2. Make sure the test logger tables are migrated:

```bash
php artisan migrate
```

### Usage

The extension automatically stores test results in the database when you run your tests:

```bash
./vendor/bin/phpunit
```

or if you're using Pest:

```bash
./vendor/bin/pest
```

### Configuration

#### XML Report Configuration

The extension requires PHPUnit to generate an XML report. Add the following to your `phpunit.xml` file:

```xml
<logging>
    <junit outputFile="test-results.xml"/>
</logging>
```

This will generate the XML report at `test-results.xml` in the root directory of your project, which is the default location the extension looks for.

The extension will automatically look for the XML file in several common locations if it's not found at the default path:
- `test-results.xml` (default)
- `build/report.junit.xml` (common PHPUnit default)
- `junit.xml`
- `phpunit.xml.dist`
- `phpunit-result.xml`

#### Environment Variables

The extension supports the following environment variables:

- `PHPUNIT_RESULTS_XML`: Path to the PHPUnit XML results file (default: `test-results.xml`)
- `CI_PROJECT_ID`: Project identifier (default: `my-project`)
- `CI_COMMIT_BRANCH`: Branch name (default: `main`)
- `CI_COMMIT_SHA`: Commit hash (default: `abcdef1234`)

You can set these variables in your `.env` file or pass them directly when running the tests:

```bash
PHPUNIT_RESULTS_XML=custom-results.xml CI_PROJECT_ID=my-app ./vendor/bin/phpunit
```

### Accessing Test Results

You can access the stored test results using the following models:

```php
use DeanHowe\LaravelSqliteLogDb\Models\TestRun;
use DeanHowe\LaravelSqliteLogDb\Models\TestSuite;
use DeanHowe\LaravelSqliteLogDb\Models\TestCase;

// Get all test runs
$testRuns = TestRun::all();

// Get test suites for a specific run
$testSuites = TestRun::find(1)->testSuites;

// Get test cases for a specific suite
$testCases = TestSuite::find(1)->testCases;

// Get failed test cases
$failedTests = TestCase::where('status', 'failed')->get();
```

For more detailed information about testing the extension, see [TESTING.md](TESTING.md).

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](https://github.com/spatie/.github/blob/main/CONTRIBUTING.md) for details.

## Credits

- [Dean Howe](https://x.com/dean_howe)
- Original repo [Yoeri Boven](https://twitter.com/yoeriboven)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

## Security Note

The included `.env` files in `skeleton/` and `workbench/` are for local development and testing only. They do not contain real secrets or API keys. Do not use these files in production environments.


## Security Note

The included `workbench/.env` file is for local development and testing only. It does not contain real secrets or API keys. Do not use this file in production environments.


## Security Note

The included `workbench/.env` file is for local development and testing only. It does not contain real secrets or API keys. Do not use this file in production environments.

