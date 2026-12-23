<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('communication_members', function (Blueprint $table) {
            $table->string('foto_credencial_path', 400)->nullable()->after('observaciones');
        });
    }

    public function down(): void
    {
        Schema::table('communication_members', function (Blueprint $table) {
            
        });
    }
};
