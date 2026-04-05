<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use DeanHowe\LaravelSqliteLogDb\Models\LogMessage;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Create some test log messages
    LogMessage::create([
        'level' => 200,
        'level_name' => 'INFO',
        'message' => 'Test info message',
        'logged_at' => now()->subHour(),
        'context' => ['user_id' => 1],
        'extra' => [],
    ]);

    LogMessage::create([
        'level' => 400,
        'level_name' => 'ERROR',
        'message' => 'Test error message',
        'logged_at' => now()->subMinutes(30),
        'context' => ['user_id' => 2],
        'extra' => [],
    ]);

    LogMessage::create([
        'level' => 300,
        'level_name' => 'WARNING',
        'message' => 'Test warning message',
        'logged_at' => now()->subMinutes(15),
        'context' => ['user_id' => 3],
        'extra' => [],
    ]);
});

it('returns a paginated list of log messages', function () {
    $response = $this->getJson('/testing-api/logs');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data',
            'current_page',
            'per_page',
            'last_page',
            'total',
        ])
        ->assertJsonCount(3, 'data');
});

it('returns a specific log message', function () {
    $logMessage = LogMessage::first();

    $response = $this->getJson("/testing-api/logs/{$logMessage->id}");

    $response->assertStatus(200)
        ->assertJson([
            'id' => $logMessage->id,
            'level_name' => $logMessage->level_name,
            'message' => $logMessage->message,
        ]);
});

it('filters log messages by level', function () {
    $response = $this->getJson('/testing-api/logs?level=error');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.level_name', 'ERROR');
});

it('searches log messages by content', function () {
    $response = $this->getJson('/testing-api/logs?search=warning');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.level_name', 'WARNING');
});

it('orders log messages by specified field', function () {
    $response = $this->getJson('/testing-api/logs?order_by=level&direction=asc');

    $response->assertStatus(200)
        ->assertJsonCount(3, 'data')
        ->assertJsonPath('data.0.level_name', 'INFO');
});

it('paginates log messages with custom per_page', function () {
    // Create additional log messages
    for ($i = 0; $i < 10; $i++) {
        LogMessage::create([
            'level' => 200,
            'level_name' => 'INFO',
            'message' => "Additional message {$i}",
            'logged_at' => now(),
            'context' => [],
            'extra' => [],
        ]);
    }

    $response = $this->getJson('/testing-api/logs?per_page=5');

    $response->assertStatus(200)
        ->assertJsonCount(5, 'data')
        ->assertJsonPath('total', 13)
        ->assertJsonPath('per_page', 5)
        ->assertJsonPath('last_page', 3);
});
