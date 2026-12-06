<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // AVOIR_BILAN (0,1 - 1,1) : id_activite est unique.
        Schema::create('bilans', function (Blueprint $t) {
            $t->id('id_bilan');
            $t->foreignId('id_activite')->unique()->constrained('activites', 'id_activite')->cascadeOnDelete();
            $t->unsignedInteger('nb_participants_reels');
            $t->unsignedInteger('nb_prix')->default(0);
            $t->text('resume')->nullable();
            $t->text('difficultes')->nullable();
            $t->date('date_bilan')->nullable();
            $t->text('liens_medias')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bilans');
    }
};
