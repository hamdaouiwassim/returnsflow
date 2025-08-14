<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminUsers = [
            [
                'name' => 'Admin Principal',
                'email' => 'admin@returnflow.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Gestionnaire SAV',
                'email' => 'manager@sav.returnflow.com',
                'password' => Hash::make('manager123'),
                'role' => 'manager',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Superviseur Qualité',
                'email' => 'quality@returnflow.com',
                'password' => Hash::make('quality123'),
                'role' => 'supervisor',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Responsable Client',
                'email' => 'customer@returnflow.com',
                'password' => Hash::make('customer123'),
                'role' => 'customer_service',
                'email_verified_at' => now(),
            ]
        ];

        foreach ($adminUsers as $user) {
            User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => $user['password'],
                'email_verified_at' => $user['email_verified_at'],
            ]);
        }

        $this->command->info('Admin users seeded successfully!');
        $this->command->info('Total admin users created: ' . count($adminUsers));
        $this->command->info('Admin credentials:');
        $this->command->info('- admin@returnflow.com / admin123');
        $this->command->info('- manager@sav.returnflow.com / manager123');
        $this->command->info('- quality@returnflow.com / quality123');
        $this->command->info('- customer@returnflow.com / customer123');
    }
} 