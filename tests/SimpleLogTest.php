<?php

use Illuminate\Support\Facades\Log;
use DeanHowe\LaravelSqliteLogDb\DatabaseLogger;
use DeanHowe\LaravelSqliteLogDb\Models\LogMessage;

beforeEach(function () {
    config()->set('logging.channels.db', [
        'driver' => 'custom',
        'via' => DatabaseLogger::class,
    ]);
});

it('can log a simple message with a custom channel', function () {
    // Arrange - Set up a unique message for this test
    $uniqueMessage = 'Simple test message ' . uniqid();

    // Act - Log the message
    Log::channel('db')->info($uniqueMessage);

    // Assert - Check that the message was stored in the database
    $this->assertDatabaseHas('log_messages', [
        'level_name' => 'INFO',
        'message' => $uniqueMessage,
    ]);

    // Additional assertion - Retrieve the log and check its properties
    $log = LogMessage::where('message', $uniqueMessage)->first();
    expect($log)->not->toBeNull();
    expect($log->level_name)->toBe('INFO');
    expect($log->level)->toBe(200); // 200 is the Monolog level for INFO
});
