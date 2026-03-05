<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Doctor; // This is the one your Clerk Dashboard needs!
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data to avoid "Email already exists" errors
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::where('role', 'doctor')->delete();
        Doctor::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $doctors = [
            ['name' => 'Dr. Paul Anthony Bansil', 'spec' => 'Pediatrician'],
            ['name' => 'Dr. Erica Cortez', 'spec' => 'OB-GYN'], 
            ['name' => 'Dr. Benedict Torres', 'spec' => 'Midwife'],
            ['name' => 'Dr. Gloria Pineda', 'spec' => 'Midwife'],
            ['name' => 'Dr. Mardie Concepcion', 'spec' => 'OB-SONO'],
            ['name' => 'Dr. Anna Marie Cagalaban', 'spec' => 'OB-GYN'],
            ['name' => 'Dr. Princess May Aquino', 'spec' => 'OB-GYN'],
        ];

        foreach ($doctors as $doc) {
            // 1. Create the User (for Login)
            $user = User::create([
                'name' => $doc['name'],
                'email' => strtolower(str_replace([' ', '.'], '', $doc['name'])) . '@clinic.com',
                'password' => Hash::make('password123'),
                'role' => 'doctor',
                'specialization' => $doc['spec'], 
            ]);

            // 2. Create the Doctor record (for the Clerk Dashboard Sidebar)
            Doctor::create([
                'id' => $user->id, // Matching IDs makes life easier later
                'name' => $doc['name'],
                'specialization' => $doc['spec'],
            ]);
        }
    }
}