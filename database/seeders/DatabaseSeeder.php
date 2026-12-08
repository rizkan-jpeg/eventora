<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin Demo', 'email' => 'admin@demo.test', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'User Demo', 'email' => 'user@demo.test', 'password' => 'password', 'role' => 'user']);

        // Project-specific demo data.
        if (class_exists(ProjectSeeder::class)) {
            $this->call(ProjectSeeder::class);
        }
    }
}
