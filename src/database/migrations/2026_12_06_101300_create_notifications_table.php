<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $t) {
            $t->id('id_notification');
            $t->foreignId('id_destinataire')->constrained('utilisateurs', 'id_utilisateur')->cascadeOnDelete(); // RECEVOIR
            $t->foreignId('id_activite')->nullable()->constrained('activites', 'id_activite')->cascadeOnDelete(); // CONCERNER
            $t->text('message');
            $t->boolean('lue')->default(false);
            $t->timestamp('date_envoi')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
