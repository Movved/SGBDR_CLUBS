<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalleSeeder extends Seeder
{
    public function run(): void
    {
        $salles = [
            // Amphithéâtres
            ['Grand Amphi', 'Amphithéâtre', 350, 'Bâtiment principal, RDC', 'Vidéoprojecteur HD, sonorisation, scène, climatisation'],
            ['Amphi 1', 'Amphithéâtre', 180, 'Bloc Amphithéâtres, RDC', 'Vidéoprojecteur, sonorisation, tableau blanc'],
            ['Amphi 2', 'Amphithéâtre', 160, 'Bloc Amphithéâtres, RDC', 'Vidéoprojecteur, sonorisation'],
            ['Amphi 3', 'Amphithéâtre', 150, 'Bloc Amphithéâtres, 1er étage', 'Vidéoprojecteur, sonorisation'],
            ['Amphi 4', 'Amphithéâtre', 140, 'Bloc Amphithéâtres, 1er étage', 'Vidéoprojecteur'],
            ['Amphi 5', 'Amphithéâtre', 120, 'Bloc Amphithéâtres, 2e étage', 'Vidéoprojecteur'],
            ['Amphi 6', 'Amphithéâtre', 120, 'Bloc Amphithéâtres, 2e étage', 'Vidéoprojecteur'],

            // Salles de cours / ateliers
            ['Salle 1', 'Salle de cours', 50, 'Bâtiment Mathématiques & Informatique', 'Vidéoprojecteur, tableau blanc, Wi-Fi'],
            ['Salle 2', 'Salle de cours', 50, 'Bâtiment Mathématiques & Informatique', 'Vidéoprojecteur, tableau blanc, Wi-Fi'],
            ['Salle 3', 'Salle de cours', 45, 'Bâtiment Génie Électrique', 'Vidéoprojecteur, prises électriques'],
            ['Salle 4', 'Salle de cours', 45, 'Bâtiment Génie Mécanique', 'Vidéoprojecteur, tableau blanc'],
            ['Salle 5', 'Salle de cours', 40, 'Bâtiment Génie Économie & Gestion', 'Vidéoprojecteur, tableau blanc'],
            ['Salle 6', 'Salle de réunion', 35, 'Bâtiment Communication & Management', 'Écran interactif, visioconférence'],

            // Espaces extérieurs & terrains sportifs
            ['La Cour de l\'École', 'Espace extérieur', 500, 'Campus ENSET Mohammedia', 'Espace ouvert pour stands, forums et journées d\'intégration'],
            ['Terrain de Football 1', 'Terrain sportif', 100, 'Complexe sportif ENSET', 'Gazon synthétique, éclairage nocturne'],
            ['Terrain de Football 2', 'Terrain sportif', 100, 'Complexe sportif ENSET', 'Gazon synthétique'],
            ['Terrain de Volleyball', 'Terrain sportif', 60, 'Complexe sportif ENSET', 'Filet réglementaire, marquage extérieur'],
            ['Terrain de Basketball', 'Terrain sportif', 60, 'Complexe sportif ENSET', 'Panneaux réglementaires, revêtement extérieur'],
        ];

        foreach ($salles as [$nom, $type, $capacite, $loc, $equip]) {
            if (! DB::table('salles')->where('nom', $nom)->exists()) {
                DB::table('salles')->insert([
                    'nom' => $nom,
                    'type_salle' => $type,
                    'capacite' => $capacite,
                    'localisation' => $loc,
                    'equipements' => $equip,
                    'actif' => true,
                ]);
            }
        }
    }
}
