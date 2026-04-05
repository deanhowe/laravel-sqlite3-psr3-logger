<?php

namespace Database\Factories;

use App\Models\TestCase;
use App\Models\TestSuite;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class TestCaseFactory extends Factory
{
    protected $model = TestCase::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'class_name' => $this->faker->name(),
            'file' => $this->faker->word(),
            'line' => $this->faker->randomNumber(),
            'assertions' => $this->faker->randomNumber(),
            'status' => $this->faker->word(),
            'time' => $this->faker->randomFloat(),
            'failure_message' => $this->faker->word(),
            'failure_type' => $this->faker->word(),
            'warning_message' => $this->faker->word(),
            'system_out' => $this->faker->word(),
            'system_err' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'test_suite_id' => TestSuite::factory(),
        ];
    }
}
