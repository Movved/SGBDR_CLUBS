<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Tous les seeders sont rejouables sans doublons. */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            FonctionSeeder::class,
            SalleSeeder::class,
            DemoSeeder::class,
        ]);
    }
}
