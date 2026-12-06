<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // PARRAINER (0,1 - 0,1) : clé étrangère unique et nullable portée par ORGANISATION.
        Schema::create('organisations', function (Blueprint $t) {
            $t->id('id_organisation');
            $t->string('nom')->unique();
            $t->string('type_organisation');
            $t->text('description')->nullable();
            $t->string('logo')->nullable();
            $t->date('date_creation')->nullable();
            $t->boolean('actif')->default(true);
            $t->foreignId('id_parrain')->nullable()->unique()
                ->constrained('personnels', 'id_utilisateur');
        });

        DB::statement("ALTER TABLE organisations ADD CONSTRAINT chk_type_organisation
            CHECK (type_organisation IN ('CLUB','ADE'))");
        // R1 : un CLUB a exactement un parrain, l'ADE n'en a pas.
        DB::statement("ALTER TABLE organisations ADD CONSTRAINT chk_parrain_selon_type
            CHECK ((type_organisation = 'CLUB') = (id_parrain IS NOT NULL))");
        // R1 : une seule ADE.
        DB::statement("CREATE UNIQUE INDEX une_seule_ade ON organisations (type_organisation)
            WHERE type_organisation = 'ADE'");
    }

    public function down(): void
    {
        Schema::dropIfExists('organisations');
    }
};
