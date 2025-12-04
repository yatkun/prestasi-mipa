<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::firstOrCreate(
            ['email' => 'admin@fmipa.ac.id'],
            [
                'username' => 'admin',
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Sample users
        User::firstOrCreate(
            ['email' => 'dosen@fmipa.ac.id'],
            [
                'username' => 'dosen',
                'name' => 'Dr. Dosen',
                'password' => Hash::make('password'),
                'role' => 'dosen',
            ]
        );

        User::firstOrCreate(
            ['email' => 'mahasiswa@fmipa.ac.id'],
            [
                'username' => 'mahasiswa',
                'name' => 'Mahasiswa Berprestasi',
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
            ]
        );
    }
}
