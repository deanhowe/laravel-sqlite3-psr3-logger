# Testing the PHPUnit Logger Extension

This document provides instructions for testing the PHPUnit Logger Extension, which stores test results in the database.

## Prerequisites

- A Laravel project with this package installed
- PHPUnit configured to use the extension

## Configuration

1. Make sure the package is properly installed in your Laravel project:

```bash
composer require deanhowe/laravel-sqlite-log-db
```

2. Publish and run the migrations:

```bash
php artisan vendor:publish --tag="log-db-migrations"
php artisan migrate
```

3. Configure PHPUnit to use the extension by adding the following to your `phpunit.xml` file:

```xml
<extensions>
    <extension class="DeanHowe\LaravelSqliteLogDb\PhpUnitLoggerExtension"/>
</extensions>
```

## Testing the Extension

1. Run your PHPUnit tests:

```bash
./vendor/bin/phpunit
```

or if you're using Pest:

```bash
./vendor/bin/pest
```

2. The extension will automatically store the test results in the database. You can verify this by checking the database tables:

```bash
php artisan tinker
```

```php
// Check if test runs were recorded
\DeanHowe\LaravelSqliteLogDb\Models\TestRun::all();

// Check if test suites were recorded
\DeanHowe\LaravelSqliteLogDb\Models\TestSuite::all();

// Check if test cases were recorded
\DeanHowe\LaravelSqliteLogDb\Models\TestCase::all();
```

## Troubleshooting

If you encounter issues with the extension, check the following:

1. Make sure PHPUnit is configured to generate an XML report. Add the following to your `phpunit.xml` file if it's not already there:

```xml
<logging>
    <junit outputFile="test-results.xml"/>
</logging>
```

This will generate the XML report at `test-results.xml` in the root directory of your project. You can also specify a custom path using the `PHPUNIT_RESULTS_XML` environment variable.

The extension will look for the XML file in the following locations (in order):
   - The path specified by the `PHPUNIT_RESULTS_XML` environment variable
   - `test-results.xml` in the current directory
   - `build/report.junit.xml` (common PHPUnit default)
   - `junit.xml`
   - `phpunit.xml.dist`
   - `phpunit-result.xml`

2. Check if the artisan command is working correctly:

```bash
php artisan log-db:store-test-results
```

3. If you're seeing errors about the artisan file not being found, make sure you're running the tests from the root directory of your Laravel project.

4. If you're seeing database-related errors, make sure the migrations have been run and the database connection is properly configured.

5. If test runs and test suites are being stored but not test cases, check the database connection configuration in the models. All models should use the same connection, which is determined by the `getConnectionName()` method:

```php
public function getConnectionName(): string
{
    return $this->connection ?: config('logging.channels.db.connection') ?: config('database.default');
}
```

Make sure this method is implemented in all models (TestRun, TestSuite, and TestCase) and that there are no hardcoded connection names that might override it.

6. The extension supports deeply nested testsuites in the XML file. If you have a complex test structure with multiple levels of nested testsuites, all test cases should still be correctly imported.

## Environment Variables

The extension supports the following environment variables:

- `PHPUNIT_RESULTS_XML`: Path to the PHPUnit XML results file (default: `test-results.xml`)
- `CI_PROJECT_ID`: Project identifier (default: `my-project`)
- `CI_COMMIT_BRANCH`: Branch name (default: `main`)
- `CI_COMMIT_SHA`: Commit hash (default: `abcdef1234`)

You can set these variables in your `.env` file or pass them directly when running the tests:

```bash
PHPUNIT_RESULTS_XML=custom-results.xml CI_PROJECT_ID=my-app ./vendor/bin/phpunit
```
