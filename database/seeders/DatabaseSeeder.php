<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Roles
        $superAdmin = Role::create(['name' => 'Super Admin']);
        $admin = Role::create(['name' => 'Admin']);
        $employee = Role::create(['name' => 'Employee']);

        // Users
        $user1 = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@company.com',
            'password' => Hash::make('password'),
            'department' => 'IT',
        ]);
        $user1->assignRole($superAdmin);

        $user2 = User::create([
            'name' => 'Admin User',
            'email' => 'admin@company.com',
            'password' => Hash::make('password'),
            'department' => 'HR',
        ]);
        $user2->assignRole($admin);

        $user3 = User::create([
            'name' => 'John Employee',
            'email' => 'employee@company.com',
            'password' => Hash::make('password'),
            'department' => 'Sales',
        ]);
        $user3->assignRole($employee);
        
        // Rooms
        \App\Models\Room::create(['name' => 'R. KACA LT 3']);
        \App\Models\Room::create(['name' => 'R. BESAR LT 3']);
        \App\Models\Room::create(['name' => 'R. KACA LT 4']);
        \App\Models\Room::create(['name' => 'R. UJUNG LT 4']);
        \App\Models\Room::create(['name' => 'R. KACA UTAMA LT 4']);

        // Vehicles
        \App\Models\Vehicle::create(['vehicle_name' => 'Toyota Avanza', 'plate_number' => 'B 1234 XYZ']);
        \App\Models\Vehicle::create(['vehicle_name' => 'Honda Innova', 'plate_number' => 'B 5678 ABC']);
    }
}
