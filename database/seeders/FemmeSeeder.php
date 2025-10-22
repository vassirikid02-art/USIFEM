<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Femme;

class FemmeSeeder extends Seeder
{
    public function run(): void
    {
        $femmes = [
            ['nom_complet' => 'Awa Koné', 'age' => 32, 'activite' => 'Transformation du Manioc'],
            ['nom_complet' => 'Mariame Traoré', 'age' => 28, 'activite' => 'Production de Riz'],
            ['nom_complet' => 'Fanta Coulibaly', 'age' => 40, 'activite' => 'Transformation de Mangue'],
            ['nom_complet' => 'Kouamé Emmanuella', 'age' => 25, 'activite' => 'Transformation du Manioc'],
            ['nom_complet' => 'Diomande Kamissa', 'age' => 30, 'activite' => 'Transformation de Riz'],
        ];

        foreach ($femmes as $femme) {
            Femme::create($femme);
        }
    }
}
