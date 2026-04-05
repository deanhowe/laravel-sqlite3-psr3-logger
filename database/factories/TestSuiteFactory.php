<?php

namespace Database\Factories;

use App\Models\TestSuite;
use DeanHowe\LaravelSqliteLogDb\Models\TestRun;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class TestSuiteFactory extends Factory
{
    protected $model = TestSuite::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'file' => $this->faker->word(),
            'tests' => $this->faker->randomNumber(),
            'assertions' => $this->faker->randomNumber(),
            'errors' => $this->faker->randomNumber(),
            'failures' => $this->faker->randomNumber(),
            'skipped' => $this->faker->randomNumber(),
            'time' => $this->faker->randomFloat(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'test_run_id' => TestRun::factory(),
            'test_run_id' => TestRun::factory(),
        ];
    }
}
