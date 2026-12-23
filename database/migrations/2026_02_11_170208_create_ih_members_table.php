<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('ih_members', function (Blueprint $table) {
            $table->engine = 'InnoDB ROW_FORMAT=DYNAMIC';
            $table->id();
            $table->uuid()->unique();

            $table->string('codigo_persona', 15)->unique();
            $table->string('nombres', 50);
            $table->string('apellidos', 50);
            $table->string('ci', 20);
            $table->date('fecha_nacimiento');

            $table->string('profesion_ocupacion', 150);
            $table->string('n_celular', 10);

            $table->string('zona', 150);
            $table->string('distrito', 50);

            $table->string('apoyo_macrodistrito_grupo', 100);
            $table->string('nombre_responsable', 300);

            $table->string('n_celular_responsable', 100);
            $table->string('rol', 200);

            $table->string('dias_que_colabora', 100);
            $table->string('horarios', 100);

            $table->longText('eventos_participados');
            $table->text('otras_contribuciones')->nullable();
            $table->date('fecha_inicio_ch');

            $table->string("partido");
            $table->string('recinto_electoral');

            $table->text('observaciones')->nullable();
            $table->text('cronograma_actividades')->nullable();

            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ih_members');
    }
};
