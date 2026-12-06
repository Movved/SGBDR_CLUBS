<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Spécialisation de UTILISATEUR : la clé primaire est aussi la clé étrangère.
    public function up(): void
    {
        Schema::create('etudiants', function (Blueprint $t) {
            $t->foreignId('id_utilisateur')->primary()
                ->constrained('utilisateurs', 'id_utilisateur')->cascadeOnDelete();
            $t->string('cne')->unique();
            $t->string('filiere');
        });

        Schema::create('personnels', function (Blueprint $t) {
            $t->foreignId('id_utilisateur')->primary()
                ->constrained('utilisateurs', 'id_utilisateur')->cascadeOnDelete();
            $t->string('departement')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personnels');
        Schema::dropIfExists('etudiants');
    }
};
