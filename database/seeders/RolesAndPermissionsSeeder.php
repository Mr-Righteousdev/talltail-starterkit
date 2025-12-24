<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $superAdminRole = \Spatie\Permission\Models\Role::create(['name' => 'super-admin']);
        $adminRole = \Spatie\Permission\Models\Role::create(['name' => 'admin']);

        $superAdmin = \App\Models\User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'super@gmail.com',
        ]);
    }
}
