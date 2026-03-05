<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create your Test Admin/User
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // 2. THIS IS THE MISSING LINK: 
        // It tells Laravel to go and run your DoctorSeeder.php file
        $this->call(DoctorSeeder::class);
    }
}