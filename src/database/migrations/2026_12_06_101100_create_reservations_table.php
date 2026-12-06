<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $t) {
            $t->id('id_reservation');
            $t->foreignId('id_activite')->constrained('activites', 'id_activite')->cascadeOnDelete(); // NECESSITER
            $t->foreignId('id_salle')->constrained('salles', 'id_salle');                            // RESERVER
            $t->foreignId('id_confirmeur')->nullable()->constrained('personnels', 'id_utilisateur'); // CONFIRMER
            $t->date('date_utilisation');
            $t->time('heure_debut');
            $t->time('heure_fin');
            $t->string('statut')->default('EN_ATTENTE');
        });

        DB::statement("ALTER TABLE reservations ADD CONSTRAINT chk_reservation_heures CHECK (heure_fin > heure_debut)");
        DB::statement("ALTER TABLE reservations ADD CONSTRAINT chk_reservation_statut
            CHECK (statut IN ('EN_ATTENTE','CONFIRMEE','REFUSEE'))");
        // R9 : deux réservations confirmées ne se chevauchent pas dans la même salle.
        DB::statement("ALTER TABLE reservations ADD CONSTRAINT pas_de_conflit_salle
            EXCLUDE USING gist (
                id_salle WITH =,
                tsrange(date_utilisation + heure_debut, date_utilisation + heure_fin) WITH &&
            ) WHERE (statut = 'CONFIRMEE')");
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
