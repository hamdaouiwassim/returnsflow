<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SavAgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agents = [
            [
                'name' => 'Marie Dubois',
                'email' => 'marie.dubois@sav.returnflow.com',
                'password' => Hash::make('password123'),
                'role' => 'sav_agent',
                'specialization' => 'Électronique et informatique'
            ],
            [
                'name' => 'Thomas Martin',
                'email' => 'thomas.martin@sav.returnflow.com',
                'password' => Hash::make('password123'),
                'role' => 'sav_agent',
                'specialization' => 'Vêtements et accessoires'
            ],
            [
                'name' => 'Sophie Bernard',
                'email' => 'sophie.bernard@sav.returnflow.com',
                'password' => Hash::make('password123'),
                'role' => 'sav_agent',
                'specialization' => 'Maison et jardin'
            ],
            [
                'name' => 'Lucas Petit',
                'email' => 'lucas.petit@sav.returnflow.com',
                'password' => Hash::make('password123'),
                'role' => 'sav_agent',
                'specialization' => 'Sport et loisirs'
            ],
            [
                'name' => 'Emma Roux',
                'email' => 'emma.roux@sav.returnflow.com',
                'password' => Hash::make('password123'),
                'role' => 'sav_agent',
                'specialization' => 'Livres et médias'
            ],
            [
                'name' => 'Antoine Moreau',
                'email' => 'antoine.moreau@sav.returnflow.com',
                'password' => Hash::make('password123'),
                'role' => 'sav_agent',
                'specialization' => 'Généraliste'
            ],
            [
                'name' => 'Julie Leroy',
                'email' => 'julie.leroy@sav.returnflow.com',
                'password' => Hash::make('password123'),
                'role' => 'sav_supervisor',
                'specialization' => 'Supervision et formation'
            ]
        ];

        foreach ($agents as $agent) {
            User::create([
                'name' => $agent['name'],
                'email' => $agent['email'],
                'password' => $agent['password'],
                'email_verified_at' => now(),
            ]);
        }

        $this->command->info('SAV agents seeded successfully!');
        $this->command->info('Total agents created: ' . count($agents));
        $this->command->info('Default password for all agents: password123');
    }
}
