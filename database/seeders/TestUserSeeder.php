<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class TestUserSeeder extends Seeder
{
    /**
     * Creates a test user assigned to Branch 2 (store_id = 2).
     * Run ONLY locally for testing: php artisan db:seed --class=TestUserSeeder
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'branch2@example.com'],
            [
                'name'     => 'Branch 2 Staff',
                'password' => bcrypt('password'),
                'store_id' => 2,
            ]
        );

        // Ensure store_id is set even if the user already existed
        if ($user->store_id !== 2) {
            $user->update(['store_id' => 2]);
        }

        $this->command->info("Test user ready: {$user->email} (store_id = {$user->store_id})");
    }
}