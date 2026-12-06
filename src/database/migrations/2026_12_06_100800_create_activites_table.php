<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activites', function (Blueprint $t) {
            $t->id('id_activite');
            $t->foreignId('id_mandat')->constrained('mandats', 'id_mandat');            // PROPOSER
            $t->foreignId('id_deposant')->nullable()->constrained('etudiants', 'id_utilisateur'); // DEPOSER
            $t->string('titre');
            $t->text('description')->nullable();
            $t->text('objectif')->nullable();
            $t->dateTime('date_debut');
            $t->dateTime('date_fin');
            $t->unsignedInteger('nb_participants_prevus')->default(0);
            $t->decimal('budget', 10, 2)->default(0);
            $t->string('statut')->default('BROUILLON');
            $t->string('affiche')->nullable();
            $t->timestamp('date_creation')->useCurrent();
            $t->timestamp('date_depot')->nullable();
        });

        DB::statement("ALTER TABLE activites ADD CONSTRAINT chk_activite_dates CHECK (date_fin >= date_debut)");
        DB::statement("ALTER TABLE activites ADD CONSTRAINT chk_activite_statut CHECK (statut IN
            ('BROUILLON','SOUMISE','VALIDEE_PARRAIN','VALIDEE_RESPONSABLE','VALIDEE','REFUSEE','REALISEE','ARCHIVEE'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('activites');
    }
};
