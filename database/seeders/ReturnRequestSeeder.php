<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ReturnRequest;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class ReturnRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer quelques produits et utilisateurs pour créer des retours réalistes
        $products = Product::take(20)->get();
        $users = User::take(5)->get();

        if ($products->isEmpty() || $users->isEmpty()) {
            $this->command->warn('No products or users found. Please run ProductSeeder and SavAgentSeeder first.');
            return;
        }

        $returnRequests = [
            [
                'product_id' => $products->where('reference', 'ELEC-001')->first()->id ?? $products->first()->id,
                'order_number' => 'CMD-2024-001',
                'client_name' => 'Jean Dupont',
                'client_email' => 'jean.dupont@email.com',
                'client_phone' => '+33 1 23 45 67 89',
                'reason' => 'Produit défectueux - écran cassé',
                'status' => 'En cours de vérification',
                'advancement_status' => 'En réparation',
                'return_date' => Carbon::now()->subDays(5),
                'assigned_to' => $users->first()->id,
                'sav_agent_id' => $users->where('email', 'marie.dubois@sav.returnflow.com')->first()->id ?? $users->first()->id,
                'internal_notes' => 'Client très insatisfait, demande un remplacement immédiat. Contacté le 15/08/2024.'
            ],
            [
                'product_id' => $products->where('reference', 'VET-001')->first()->id ?? $products->first()->id,
                'order_number' => 'CMD-2024-002',
                'client_name' => 'Marie Martin',
                'client_email' => 'marie.martin@email.com',
                'client_phone' => '+33 6 12 34 56 78',
                'reason' => 'Erreur de livraison - mauvaise taille',
                'status' => 'Accepté',
                'advancement_status' => 'En attente client',
                'return_date' => Carbon::now()->subDays(3),
                'assigned_to' => $users->first()->id,
                'sav_agent_id' => $users->where('email', 'thomas.martin@sav.returnflow.com')->first()->id ?? $users->first()->id,
                'internal_notes' => 'Client souhaite échanger contre la taille 32. Stock disponible confirmé.'
            ],
            [
                'product_id' => $products->where('reference', 'MAI-001')->first()->id ?? $products->first()->id,
                'order_number' => 'CMD-2024-003',
                'client_name' => 'Pierre Durand',
                'client_email' => 'pierre.durand@email.com',
                'client_phone' => '+33 4 56 78 90 12',
                'reason' => 'Produit défectueux - ne s\'allume plus',
                'status' => 'Reçu',
                'advancement_status' => 'Test en cours',
                'return_date' => Carbon::now()->subDays(1),
                'assigned_to' => $users->first()->id,
                'sav_agent_id' => $users->where('email', 'sophie.bernard@sav.returnflow.com')->first()->id ?? $users->first()->id,
                'internal_notes' => 'Test électrique en cours. Vérification des composants internes.'
            ],
            [
                'product_id' => $products->where('reference', 'SPO-001')->first()->id ?? $products->first()->id,
                'order_number' => 'CMD-2024-004',
                'client_name' => 'Sophie Leroy',
                'client_email' => 'sophie.leroy@email.com',
                'client_phone' => '+33 7 89 01 23 45',
                'reason' => 'Produit défectueux - freins défaillants',
                'status' => 'En cours de vérification',
                'advancement_status' => 'En attente fournisseur',
                'return_date' => Carbon::now()->subDays(7),
                'assigned_to' => $users->first()->id,
                'sav_agent_id' => $users->where('email', 'lucas.petit@sav.returnflow.com')->first()->id ?? $users->first()->id,
                'internal_notes' => 'Attente pièces de rechange du fournisseur Trek. Délai estimé : 2-3 semaines.'
            ],
            [
                'product_id' => $products->where('reference', 'LIV-001')->first()->id ?? $products->first()->id,
                'order_number' => 'CMD-2024-005',
                'client_name' => 'Antoine Moreau',
                'client_email' => 'antoine.moreau@email.com',
                'client_phone' => '+33 2 34 56 78 90',
                'reason' => 'Erreur de livraison - livre endommagé',
                'status' => 'Accepté',
                'advancement_status' => 'Résolu',
                'return_date' => Carbon::now()->subDays(10),
                'assigned_to' => $users->first()->id,
                'sav_agent_id' => $users->where('email', 'emma.roux@sav.returnflow.com')->first()->id ?? $users->first()->id,
                'internal_notes' => 'Livre remplacé et expédié le 10/08/2024. Client satisfait.'
            ],
            [
                'product_id' => $products->where('reference', 'BEA-001')->first()->id ?? $products->first()->id,
                'order_number' => 'CMD-2024-006',
                'client_name' => 'Isabelle Roux',
                'client_email' => 'isabelle.roux@email.com',
                'client_phone' => '+33 5 67 89 01 23',
                'reason' => 'Produit défectueux - allergie cutanée',
                'status' => 'Refusé',
                'advancement_status' => 'En attente validation',
                'return_date' => Carbon::now()->subDays(2),
                'assigned_to' => $users->first()->id,
                'sav_agent_id' => $users->where('email', 'antoine.moreau@sav.returnflow.com')->first()->id ?? $users->first()->id,
                'internal_notes' => 'Allergie non liée au produit. Client informé des ingrédients. Retour refusé selon politique.'
            ],
            [
                'product_id' => $products->where('reference', 'ELEC-005')->first()->id ?? $products->first()->id,
                'order_number' => 'CMD-2024-007',
                'client_name' => 'Nicolas Blanc',
                'client_email' => 'nicolas.blanc@email.com',
                'client_phone' => '+33 8 90 12 34 56',
                'reason' => 'Produit défectueux - son déformé',
                'status' => 'En cours de vérification',
                'advancement_status' => 'Test en cours',
                'return_date' => Carbon::now()->subDays(4),
                'assigned_to' => $users->first()->id,
                'sav_agent_id' => $users->where('email', 'marie.dubois@sav.returnflow.com')->first()->id ?? $users->first()->id,
                'internal_notes' => 'Test audio en cours. Vérification des haut-parleurs et du circuit audio.'
            ],
            [
                'product_id' => $products->where('reference', 'VET-005')->first()->id ?? $products->first()->id,
                'order_number' => 'CMD-2024-008',
                'client_name' => 'Camille Petit',
                'client_email' => 'camille.petit@email.com',
                'client_phone' => '+33 9 01 23 45 67',
                'reason' => 'Erreur de livraison - couleur différente',
                'status' => 'Accepté',
                'advancement_status' => 'En attente client',
                'return_date' => Carbon::now()->subDays(6),
                'assigned_to' => $users->first()->id,
                'sav_agent_id' => $users->where('email', 'thomas.martin@sav.returnflow.com')->first()->id ?? $users->first()->id,
                'internal_notes' => 'Client souhaite la couleur noire. Stock disponible confirmé. Expédition prévue demain.'
            ]
        ];

        foreach ($returnRequests as $request) {
            ReturnRequest::create($request);
        }

        $this->command->info('Return requests seeded successfully!');
        $this->command->info('Total return requests created: ' . count($returnRequests));
        $this->command->info('Examples include various statuses, advancement stages, and client scenarios.');
    }
} 