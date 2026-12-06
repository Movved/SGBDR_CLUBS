<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('decisions', function (Blueprint $t) {
            $t->id('id_decision');
            $t->foreignId('id_activite')->constrained('activites', 'id_activite')->cascadeOnDelete(); // FAIRE_OBJET
            $t->foreignId('id_personnel')->constrained('personnels', 'id_utilisateur');               // PRENDRE
            $t->string('etape');
            $t->string('resultat');
            $t->text('motif')->nullable();
            $t->timestamp('date_decision')->useCurrent();
            $t->unique(['id_activite', 'etape']);
        });

        DB::statement("ALTER TABLE decisions ADD CONSTRAINT chk_etape
            CHECK (etape IN ('PARRAIN','RESPONSABLE','VICE_DIRECTEUR','SECRETAIRE_GENERALE'))");
        DB::statement("ALTER TABLE decisions ADD CONSTRAINT chk_resultat
            CHECK (resultat IN ('VALIDEE','REFUSEE'))");
        // R7 : un refus exige un motif.
        DB::statement("ALTER TABLE decisions ADD CONSTRAINT motif_si_refus
            CHECK (resultat <> 'REFUSEE' OR (motif IS NOT NULL AND length(trim(motif)) > 0))");
    }

    public function down(): void
    {
        Schema::dropIfExists('decisions');
    }
};
