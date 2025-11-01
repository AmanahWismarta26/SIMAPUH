<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class PengasuhSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan role "pengasuh" ada
        $role = Role::firstOrCreate(['name' => 'pengasuh']);

        // Buat user baru
        $user = User::updateOrCreate(
            ['email' => 'pengasuh@pondok.test'],
            [
                'name' => 'Kyai Pengasuh',
                'password' => Hash::make('password123'),
            ]
        );

        // Assign role ke user
        $user->assignRole($role);
    }
}
