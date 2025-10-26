<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin and a Regular User
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $user = User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // 2. Create Global Categories (no user_id)
        $globalCategories = collect([
            ['name' => 'Food', 'color' => '#F44336'],
            ['name' => 'Transport', 'color' => '#2196F3'],
            ['name' => 'Shopping', 'color' => '#9C27B0'],
            ['name' => 'Utilities', 'color' => '#FFC107'],
            ['name' => 'Health', 'color' => '#4CAF50'],
            ['name' => 'Other', 'color' => '#795548'],
        ])->map(fn($cat) => Category::factory()->create($cat));

        // 3. Create User-Specific Categories
        $userCategories = Category::factory(3)->create(['user_id' => $user->id]);

        // 4. Generate Expenses for the last 12 months for both users
        $users = collect([$admin, $user]);
        $users->each(function (User $currentUser) use ($globalCategories, $userCategories, $user) {

            // Get all categories available to this user
            $availableCategories = $globalCategories->merge(
                $currentUser->id === $user->id ? $userCategories : collect()
            );

            if ($availableCategories->isEmpty()) return;

            // Loop through the last 12 months
            for ($i = 0; $i < 12; $i++) {
                $currentMonth = Carbon::now()->subMonths($i);

                // Create 15-30 random expenses for this month
                $numExpenses = rand(15, 30);

                Expense::factory($numExpenses)->create([
                    'user_id' => $currentUser->id,
                    'category_id' => $availableCategories->random()->id,
                    'spent_at' => $this->faker->dateTimeBetween(
                        $currentMonth->startOfMonth(),
                        $currentMonth->endOfMonth()
                    ),
                ]);
            }
        });
    }

    // Helper to get a faker instance
    protected function getFaker()
    {
        if (!isset($this->faker)) {
            $this->faker = \Faker\Factory::create();
        }
        return $this->faker;
    }

    public function __get($property)
    {
        if ($property === 'faker') {
            return $this->getFaker();
        }
    }
}
