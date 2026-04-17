<?php

namespace Database\Seeders;

use App\Models\User;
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
        User::query()->updateOrCreate([
            'login' => 'admin',
        ], [
            'firstname' => 'Admin',
            'lastname' => 'UAHB',
            'email' => 'admin@uahb.local',
            'password' => 'uahb2024',
            'classe' => null,
            'niveau' => 'admin',
            'role' => 'admin',
            'xp' => 0,
            'active' => true,
        ]);
    }
}
