<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed manager and regular users.
     */
    public function run(): void
    {
        // Create manager account
        User::updateOrCreate(
            ['email' => 'manager@manager.com'],
            [
                'name' => 'Manager',
                'password' => Hash::make('password'),
                'is_manager' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create regular users
        User::factory(10)->create();
    }
}
