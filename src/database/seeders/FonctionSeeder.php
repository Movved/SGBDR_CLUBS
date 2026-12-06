<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FonctionSeeder extends Seeder
{
    // « Président » doit rester identique à la valeur utilisée par les triggers.
    public function run(): void
    {
        foreach (['Président', 'Vice-président', 'Secrétaire', 'Trésorier'] as $libelle) {
            if (! DB::table('fonctions')->where('libelle', $libelle)->exists()) {
                DB::table('fonctions')->insert(['libelle' => $libelle]);
            }
        }
    }
}
