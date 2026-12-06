<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Association OCCUPER (ETUDIANT - MANDAT - FONCTION). date_debut fait partie de la clé :
    // un étudiant peut occuper la même fonction à deux périodes d'un même mandat.
    public function up(): void
    {
        Schema::create('occupations', function (Blueprint $t) {
            $t->foreignId('id_etudiant')->constrained('etudiants', 'id_utilisateur');
            $t->foreignId('id_mandat')->constrained('mandats', 'id_mandat');
            $t->foreignId('id_fonction')->constrained('fonctions', 'id_fonction');
            $t->date('date_debut');
            $t->date('date_fin')->nullable();
            $t->primary(['id_etudiant', 'id_mandat', 'id_fonction', 'date_debut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('occupations');
    }
};
