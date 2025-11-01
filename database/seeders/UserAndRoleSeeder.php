<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserAndRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat roles
        $roles = ['admin', 'penguji'];

        foreach ($roles as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }

        // Buat user admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
            ]
        );

        $admin->assignRole('admin');

        // Buat user penguji
        $penguji = User::firstOrCreate(
            ['email' => 'penguji@example.com'],
            [
                'name' => 'Penguji User',
                'password' => bcrypt('password'),
            ]
        );

        $penguji->assignRole('penguji');
    }
}
