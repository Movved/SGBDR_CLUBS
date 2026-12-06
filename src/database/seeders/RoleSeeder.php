<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'ADMINISTRATEUR', 'RESPONSABLE_VIE_ESTUDIANTINE', 'VICE_DIRECTEUR',
            'SECRETAIRE_GENERALE', 'PARRAIN', 'ETUDIANT',
        ] as $libelle) {
            if (! DB::table('roles')->where('libelle', $libelle)->exists()) {
                DB::table('roles')->insert(['libelle' => $libelle]);
            }
        }
    }
}
