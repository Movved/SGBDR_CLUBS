<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $t) {
            $t->id('id_role');
            $t->string('libelle')->unique();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
