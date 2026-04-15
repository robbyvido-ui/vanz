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
        // Create tables first
        $this->call(CreateTablesSeeder::class);

        // Create an admin user with known credentials for login testing.
        User::firstOrCreate(
            ['email' => 'admin@sekolah.test'],
            [
                'name' => 'admin sekolah',
                'password' => bcrypt('admin123'),
                'is_admin' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'user@sekolah.test'],
            [
                'name' => 'user sekolah',
                'password' => bcrypt('user123'),
                'is_admin' => false,
            ]
        );
    }
}
