<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Remarque : la colonne s'appelle "password" (convention Laravel) et non "mot_de_passe".
    public function up(): void
    {
        Schema::create('utilisateurs', function (Blueprint $t) {
            $t->id('id_utilisateur');
            $t->string('nom');
            $t->string('prenom');
            $t->string('email')->unique();
            $t->string('password');
            $t->string('photo')->nullable();
            $t->string('telephone')->nullable();
            $t->boolean('actif')->default(true);
            $t->foreignId('id_role')->constrained('roles', 'id_role');
            $t->rememberToken();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
