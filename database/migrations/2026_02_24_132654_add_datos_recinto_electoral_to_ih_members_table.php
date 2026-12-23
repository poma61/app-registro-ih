<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('ih_members', function (Blueprint $table) {
            $table->string('n_mesa', 5)->nullable()->after('recinto_electoral');
            $table->string('rec_distrito', 50)->nullable()->after('n_mesa');
            $table->string('rec_macrodistrito', 50)->nullable()->after('rec_distrito');
        });
    }

    public function down(): void
    {
        Schema::table('ih_members', function (Blueprint $table) {
            $table->dropColumn([
                'n_mesa',
                'rec_distrito',
                'rec_macrodistrito'
            ]);
        });
    }
};
