<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Role
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'dosen']);
        Role::firstOrCreate(['name' => 'mahasiswa']);

        // Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('12345678'),
            ]
        );

        $admin->syncRoles(['admin']);

        // Dosen
        $dosen = User::firstOrCreate(
            ['email' => 'dosen@gmail.com'],
            [
                'name' => 'Budi Santoso',
                'password' => bcrypt('12345678'),
            ]
        );

        $dosen->syncRoles(['dosen']);

        // Mahasiswa
        $mahasiswa = User::firstOrCreate(
            ['email' => 'mahasiswa@gmail.com'],
            [
                'name' => 'Naurah Putri',
                'password' => bcrypt('12345678'),
            ]
        );

        $mahasiswa->syncRoles(['mahasiswa']);
    }
}