<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExpenseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'amount' => $this->faker->randomFloat(2, 10, 500), // Random amount between 10.00 and 500.00
            'note' => $this->faker->optional()->sentence(),
            'spent_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}