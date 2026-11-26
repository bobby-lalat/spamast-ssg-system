<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Admin', 'Officer', 'Adviser', 'Student'] as $name) {
            Role::firstOrCreate(['name' => $name]); // safe to run twice
        }
    }
}
