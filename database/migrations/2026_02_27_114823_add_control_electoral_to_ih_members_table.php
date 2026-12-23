<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('ih_members', function (Blueprint $table) {
            $table->string('control_electoral', 50)->nullable()->after('rec_macrodistrito');
        });
    }


    public function down(): void
    {
        Schema::table('ih_members', function (Blueprint $table) {
            //
        });
    }
};
