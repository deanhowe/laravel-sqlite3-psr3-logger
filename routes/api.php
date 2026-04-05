<?php

use DeanHowe\LaravelSqliteLogDb\Http\Controllers\LogMessageController;
use DeanHowe\LaravelSqliteLogDb\Http\Controllers\TestRunController;
use DeanHowe\LaravelSqliteLogDb\Http\Controllers\TestSuiteController;
use DeanHowe\LaravelSqliteLogDb\Http\Controllers\TestCaseController;
use Illuminate\Support\Facades\Route;

// Define routes without a prefix since the package already adds the 'api' prefix

// Log message routes
Route::prefix('testing-api/logs')
    ->middleware('api')
    ->group(function () {
        Route::get('/', [LogMessageController::class, 'index']);
        Route::get('/{id}', [LogMessageController::class, 'show']);
    });

// Test run routes
Route::prefix('testing-bubbles/test-runs')
    ->middleware('api')
    ->group(function () {
        Route::get('/', [TestRunController::class, 'bubbleIndex']);
        Route::get('/{id}', [TestRunController::class, 'bubbleShow']);
    });

Route::prefix('testing-api/test-runs')
    ->middleware('api')
    ->group(function () {
        Route::get('/', [TestRunController::class, 'index']);
        Route::get('/{id}', [TestRunController::class, 'show']);
    });

// Test suite routes
Route::prefix('testing-api/test-suites')
    ->middleware('api')
    ->group(function () {
        Route::get('/', [TestSuiteController::class, 'index']);
        Route::get('/{id}', [TestSuiteController::class, 'show']);
    });

// Test case routes
Route::prefix('testing-api/test-cases')
    ->middleware('api')
    ->group(function () {
        Route::get('/', [TestCaseController::class, 'index']);
        Route::get('/{id}', [TestCaseController::class, 'show']);
    });
