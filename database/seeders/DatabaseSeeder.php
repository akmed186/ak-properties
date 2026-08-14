<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(
            ['name' => 'Admin'],
            ['menu_access' => ['dashboard', 'properties', 'tenants', 'payments', 'maintenance', 'reports', 'roles', 'users', 'settings']]
        );

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('admin'),
                'role_id' => $adminRole->id,
            ]
        );

        $adminUser->role_id = $adminRole->id;
        $adminUser->save();
    }
}
