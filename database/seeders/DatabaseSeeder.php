<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Food;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 10 fake regular users
        $users = User::factory(10)->create();

        // Create the test user only if it does not already exist
        $testUser = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'is_manager' => false,
            ]
        );

        // Add the test user to the collection
        $users->push($testUser);

        // Create 100 fake foods and distribute them among users
        Food::factory(100)
            ->recycle($users)
            ->create();

        // Create or update the manager account
        User::updateOrCreate(
            ['email' => 'manager@manager.com'],
            [
                'name' => 'The Manager',
                'password' => bcrypt('password'),
                'is_manager' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
