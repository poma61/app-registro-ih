<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('electoral_precincts', function (Blueprint $table) {
            $table->engine = 'InnoDB ROW_FORMAT=DYNAMIC';
            $table->id();
            $table->uuid()->unique();
            $table->string('recinto', 255);
            $table->string('distrito', 255);
            $table->string('macrodistrito', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('electoral_precincts');
    }
};
