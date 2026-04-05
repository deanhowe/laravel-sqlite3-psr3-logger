<?php

namespace Database\Factories;

use App\Models\TestSuite;
use DeanHowe\LaravelSqliteLogDb\Models\TestRun;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class TestRunFactory extends Factory
{
    protected $model = TestRun::class;

    public function definition(): array
    {
        return [
            'project_id' => $this->faker->word(),
            'branch' => $this->faker->word(),
            'commit_hash' => $this->faker->word(),
            'timestamp' => Carbon::now(),
            'total_tests' => $this->faker->randomNumber(),
            'passed_tests' => $this->faker->randomNumber(),
            'failed_tests' => $this->faker->randomNumber(),
            'error_tests' => $this->faker->randomNumber(),
            'skipped_tests' => $this->faker->randomNumber(),
            'total_time' => $this->faker->randomFloat(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'test_suite_id' => TestSuite::factory(),
        ];
    }
}
