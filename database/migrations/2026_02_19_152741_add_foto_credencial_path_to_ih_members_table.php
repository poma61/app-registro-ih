<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('ih_members', function (Blueprint $table) {
            // agrega esta columna despues de cronograma_actividades
            $table->string('foto_credencial_path', 400)->nullable()->after('cronograma_actividades');
        });
    }

    public function down(): void
    {
        Schema::table('ih_members', function (Blueprint $table) {
            //
        });
    }
};
