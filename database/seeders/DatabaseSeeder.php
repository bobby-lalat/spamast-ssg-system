<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Only roles here. Run AdminSeeder and DemoDataSeeder with --class.
        $this->call(RoleSeeder::class);
    }
}
