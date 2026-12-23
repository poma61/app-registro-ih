<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('communication_members', function (Blueprint $table) {
            $table->engine = 'InnoDB ROW_FORMAT=DYNAMIC';
            $table->id();
            $table->uuid()->unique();
            $table->string("nombres", 100);
            $table->string("apellidos", 100);
            $table->string("ci", 20);
            $table->string("n_celular", 15);
            $table->string("nombre_concejal", 100);
            $table->string("n_celular_concejal", 10)->nullable();
            $table->string("funcion", 100);
            $table->date("fecha_inicio");
            $table->longText("detalles_comunicacion")->nullable();
            $table->longText("observaciones")->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('communication_members');
    }
};
