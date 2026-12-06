<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mandats', function (Blueprint $t) {
            $t->id('id_mandat');
            $t->foreignId('id_organisation')->constrained('organisations', 'id_organisation');
            $t->date('date_debut');
            $t->date('date_fin');
        });

        // R2 : date_fin > date_debut, et pas de chevauchement pour une même organisation.
        DB::statement("ALTER TABLE mandats ADD CONSTRAINT chk_mandat_dates CHECK (date_fin > date_debut)");
        DB::statement("ALTER TABLE mandats ADD CONSTRAINT mandats_sans_chevauchement
            EXCLUDE USING gist (id_organisation WITH =, daterange(date_debut, date_fin, '[]') WITH &&)");
    }

    public function down(): void
    {
        Schema::dropIfExists('mandats');
    }
};
