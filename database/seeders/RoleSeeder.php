<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'name'        => 'admin',
            'display_name' => 'Administrator',
            'description' => 'Full control of the system',
        ]);

        Role::create([
            'name'        => 'employee',
            'display_name' => 'Employee',
            'description' => 'Manages clients and sales',
        ]);

        Role::create([
            'name'        => 'client',
            'display_name' => 'Client',
            'description' => 'Can view own purchases and invoices',
        ]);
    }
}
