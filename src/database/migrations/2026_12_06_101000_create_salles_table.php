<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salles', function (Blueprint $t) {
            $t->id('id_salle');
            $t->string('nom')->unique();
            $t->string('type_salle');
            $t->unsignedInteger('capacite');
            $t->string('localisation')->nullable();
            $t->text('equipements')->nullable();
            $t->boolean('actif')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salles');
    }
};
