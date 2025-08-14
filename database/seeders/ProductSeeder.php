<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // ÉLECTRONIQUE ET INFORMATIQUE
            [
                'reference' => 'ELEC-001',
                'name' => 'Smartphone Samsung Galaxy S23',
                'stock' => 45,
                'category' => 'Électronique'
            ],
            [
                'reference' => 'ELEC-002',
                'name' => 'Ordinateur portable Dell Inspiron 15',
                'stock' => 23,
                'category' => 'Informatique'
            ],
            [
                'reference' => 'ELEC-003',
                'name' => 'Tablette Apple iPad Air',
                'stock' => 67,
                'category' => 'Électronique'
            ],
            [
                'reference' => 'ELEC-004',
                'name' => 'Écran 4K LG 27"',
                'stock' => 34,
                'category' => 'Informatique'
            ],
            [
                'reference' => 'ELEC-005',
                'name' => 'Casque audio Sony WH-1000XM4',
                'stock' => 89,
                'category' => 'Électronique'
            ],
            [
                'reference' => 'ELEC-006',
                'name' => 'Clavier mécanique Logitech G Pro',
                'stock' => 56,
                'category' => 'Informatique'
            ],
            [
                'reference' => 'ELEC-007',
                'name' => 'Souris gaming Razer DeathAdder',
                'stock' => 78,
                'category' => 'Informatique'
            ],
            [
                'reference' => 'ELEC-008',
                'name' => 'Enceinte Bluetooth JBL Flip 6',
                'stock' => 42,
                'category' => 'Électronique'
            ],

            // VÊTEMENTS ET ACCESSOIRES
            [
                'reference' => 'VET-001',
                'name' => 'Jean Levi\'s 501 Original',
                'stock' => 156,
                'category' => 'Vêtements'
            ],
            [
                'reference' => 'VET-002',
                'name' => 'T-shirt Nike Dri-FIT',
                'stock' => 234,
                'category' => 'Vêtements'
            ],
            [
                'reference' => 'VET-003',
                'name' => 'Pull en laine Zara',
                'stock' => 89,
                'category' => 'Vêtements'
            ],
            [
                'reference' => 'VET-004',
                'name' => 'Robe cocktail H&M',
                'stock' => 67,
                'category' => 'Vêtements'
            ],
            [
                'reference' => 'VET-005',
                'name' => 'Chaussures Adidas Ultraboost',
                'stock' => 45,
                'category' => 'Chaussures'
            ],
            [
                'reference' => 'VET-006',
                'name' => 'Sac à dos The North Face',
                'stock' => 78,
                'category' => 'Accessoires'
            ],
            [
                'reference' => 'VET-007',
                'name' => 'Montre Fossil Grant',
                'stock' => 34,
                'category' => 'Accessoires'
            ],
            [
                'reference' => 'VET-008',
                'name' => 'Ceinture en cuir Guess',
                'stock' => 123,
                'category' => 'Accessoires'
            ],

            // MAISON ET JARDIN
            [
                'reference' => 'MAI-001',
                'name' => 'Machine à café Nespresso Vertuo',
                'stock' => 56,
                'category' => 'Électroménager'
            ],
            [
                'reference' => 'MAI-002',
                'name' => 'Mixeur KitchenAid Artisan',
                'stock' => 34,
                'category' => 'Électroménager'
            ],
            [
                'reference' => 'MAI-003',
                'name' => 'Casserole Tefal Ingenio',
                'stock' => 89,
                'category' => 'Cuisine'
            ],
            [
                'reference' => 'MAI-004',
                'name' => 'Set de couteaux Wüsthof',
                'stock' => 45,
                'category' => 'Cuisine'
            ],
            [
                'reference' => 'MAI-005',
                'name' => 'Lampe de table Philips Hue',
                'stock' => 67,
                'category' => 'Éclairage'
            ],
            [
                'reference' => 'MAI-006',
                'name' => 'Plante d\'intérieur Monstera',
                'stock' => 23,
                'category' => 'Jardin'
            ],
            [
                'reference' => 'MAI-007',
                'name' => 'Tondeuse à gazon Bosch',
                'stock' => 12,
                'category' => 'Jardin'
            ],
            [
                'reference' => 'MAI-008',
                'name' => 'Barbecue Weber Spirit',
                'stock' => 18,
                'category' => 'Jardin'
            ],

            // SPORT ET LOISIRS
            [
                'reference' => 'SPO-001',
                'name' => 'Vélo de route Trek Domane',
                'stock' => 15,
                'category' => 'Cyclisme'
            ],
            [
                'reference' => 'SPO-002',
                'name' => 'Raquette de tennis Wilson Pro Staff',
                'stock' => 67,
                'category' => 'Tennis'
            ],
            [
                'reference' => 'SPO-003',
                'name' => 'Ballon de football Adidas Champions League',
                'stock' => 89,
                'category' => 'Football'
            ],
            [
                'reference' => 'SPO-004',
                'name' => 'Tapis de yoga Lululemon',
                'stock' => 156,
                'category' => 'Yoga'
            ],
            [
                'reference' => 'SPO-005',
                'name' => 'Haltères ajustables Bowflex',
                'stock' => 34,
                'category' => 'Musculation'
            ],
            [
                'reference' => 'SPO-006',
                'name' => 'Planche de surf Firewire',
                'stock' => 23,
                'category' => 'Surf'
            ],
            [
                'reference' => 'SPO-007',
                'name' => 'Tente de camping Coleman',
                'stock' => 45,
                'category' => 'Camping'
            ],
            [
                'reference' => 'SPO-008',
                'name' => 'Golf club set Callaway',
                'stock' => 28,
                'category' => 'Golf'
            ],

            // LIVRES ET MÉDIAS
            [
                'reference' => 'LIV-001',
                'name' => 'Le Petit Prince - Antoine de Saint-Exupéry',
                'stock' => 234,
                'category' => 'Littérature'
            ],
            [
                'reference' => 'LIV-002',
                'name' => 'Harry Potter à l\'école des sorciers',
                'stock' => 189,
                'category' => 'Fantasy'
            ],
            [
                'reference' => 'LIV-003',
                'name' => 'Le Seigneur des Anneaux - J.R.R. Tolkien',
                'stock' => 156,
                'category' => 'Fantasy'
            ],
            [
                'reference' => 'LIV-004',
                'name' => '1984 - George Orwell',
                'stock' => 98,
                'category' => 'Science-fiction'
            ],
            [
                'reference' => 'LIV-005',
                'name' => 'DVD - Avengers: Endgame',
                'stock' => 67,
                'category' => 'Films'
            ],
            [
                'reference' => 'LIV-006',
                'name' => 'CD - Daft Punk - Random Access Memories',
                'stock' => 45,
                'category' => 'Musique'
            ],
            [
                'reference' => 'LIV-007',
                'name' => 'Jeu vidéo - The Legend of Zelda: Breath of the Wild',
                'stock' => 78,
                'category' => 'Jeux vidéo'
            ],
            [
                'reference' => 'LIV-008',
                'name' => 'Puzzle 1000 pièces - Monet Water Lilies',
                'stock' => 34,
                'category' => 'Loisirs créatifs'
            ],

            // BEAUTÉ ET SANTÉ
            [
                'reference' => 'BEA-001',
                'name' => 'Crème hydratante La Roche-Posay',
                'stock' => 234,
                'category' => 'Soins visage'
            ],
            [
                'reference' => 'BEA-002',
                'name' => 'Parfum Chanel N°5',
                'stock' => 56,
                'category' => 'Parfums'
            ],
            [
                'reference' => 'BEA-003',
                'name' => 'Séchoir à cheveux Dyson Supersonic',
                'stock' => 34,
                'category' => 'Coiffure'
            ],
            [
                'reference' => 'BEA-004',
                'name' => 'Brosse à dents électrique Oral-B',
                'stock' => 189,
                'category' => 'Hygiène bucco-dentaire'
            ],
            [
                'reference' => 'BEA-005',
                'name' => 'Vitamines D3 + K2 - Solgar',
                'stock' => 156,
                'category' => 'Compléments alimentaires'
            ],
            [
                'reference' => 'BEA-006',
                'name' => 'Huile essentielle de lavande',
                'stock' => 89,
                'category' => 'Aromathérapie'
            ],
            [
                'reference' => 'BEA-007',
                'name' => 'Masque facial en tissu Garnier',
                'stock' => 234,
                'category' => 'Soins visage'
            ],
            [
                'reference' => 'BEA-008',
                'name' => 'Tensiomètre automatique Omron',
                'stock' => 45,
                'category' => 'Santé'
            ]
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['reference' => $product['reference']],
                [
                    'name' => $product['name'],
                    'stock' => $product['stock'],
                ]
            );
        }

        $this->command->info('Products seeded successfully!');
        $this->command->info('Total products processed: ' . count($products));
        $this->command->info('Categories included: Électronique, Informatique, Vêtements, Chaussures, Accessoires, Électroménager, Cuisine, Éclairage, Jardin, Cyclisme, Tennis, Football, Yoga, Musculation, Surf, Camping, Golf, Littérature, Fantasy, Science-fiction, Films, Musique, Jeux vidéo, Loisirs créatifs, Soins visage, Parfums, Coiffure, Hygiène bucco-dentaire, Compléments alimentaires, Aromathérapie, Santé');
    }
}