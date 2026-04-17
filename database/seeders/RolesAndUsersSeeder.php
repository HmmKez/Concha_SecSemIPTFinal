<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'client']);
        Role::firstOrCreate(['name' => 'freelancer']);

        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@freelance.com'],
            [
                'name'     => 'Admin User',
                'password' => bcrypt('password'),
                'role'     => 'admin',
            ]
        );
        $admin->assignRole('admin');

        // Create a sample client
        $client = User::firstOrCreate(
            ['email' => 'client@freelance.com'],
            [
                'name'     => 'Sample Client',
                'password' => bcrypt('password'),
                'role'     => 'client',
            ]
        );
        $client->assignRole('client');

        // Create a sample freelancer
        $freelancer = User::firstOrCreate(
            ['email' => 'freelancer@freelance.com'],
            [
                'name'     => 'Sample Freelancer',
                'password' => bcrypt('password'),
                'role'     => 'freelancer',
            ]
        );
        $freelancer->assignRole('freelancer');
    }
}