<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);

        // firstOrCreate looks up by email, so running twice creates no duplicate.
        User::firstOrCreate(
            ['email' => 'admin@spamast.edu.ph'],
            [
                'first_name' => 'System',
                'last_name' => 'Administrator',
                'password' => Hash::make('Admin@12345'), // local lab password only
                'is_admin' => true,
                'is_active' => true,
                'role_id' => $adminRole->id,
            ]
        );
    }
}
