<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalleSeeder extends Seeder
{
    public function run(): void
    {
        $salles = [
            ['Amphi A', 'Amphithéâtre', 200, 'Bâtiment principal, RDC', 'Vidéoprojecteur, sonorisation'],
            ['Amphi B', 'Amphithéâtre', 150, 'Bâtiment principal, 1er étage', 'Vidéoprojecteur'],
            ['Salle Info 1', 'Salle informatique', 30, 'Bâtiment informatique', '30 postes, vidéoprojecteur'],
            ['Salle de réunion', 'Salle de réunion', 20, 'Administration', 'Écran, tableau blanc'],
            ['Espace Culturel', 'Espace polyvalent', 80, 'Rez-de-jardin', 'Scène, sonorisation'],
        ];
        foreach ($salles as [$nom, $type, $capacite, $loc, $equip]) {
            if (! DB::table('salles')->where('nom', $nom)->exists()) {
                DB::table('salles')->insert([
                    'nom' => $nom, 'type_salle' => $type, 'capacite' => $capacite,
                    'localisation' => $loc, 'equipements' => $equip, 'actif' => true,
                ]);
            }
        }
    }
}
