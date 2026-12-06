<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historiques', function (Blueprint $t) {
            $t->id('id_historique');
            $t->foreignId('id_activite')->constrained('activites', 'id_activite')->cascadeOnDelete(); // TRACER
            $t->foreignId('id_utilisateur')->nullable()->constrained('utilisateurs', 'id_utilisateur'); // AGIR
            $t->string('action');
            $t->string('ancien_statut')->nullable();
            $t->string('nouveau_statut')->nullable();
            $t->timestamp('date_action')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historiques');
    }
};
