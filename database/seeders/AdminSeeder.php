<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create the admin user
        $admin = User::create([
            'name'     => 'Admin',
            'email'    => 'admin@crm.com',
            'password' => bcrypt('password123'),
            'phone'    => '0600000000',
            'status'   => 'active',
        ]);

        // Assign the admin role
        $adminRole = Role::where('name', 'admin')->first();
        $admin->addRole($adminRole);
    }
}
