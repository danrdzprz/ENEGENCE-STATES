<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('states', function (Blueprint $table) {
            $table->id();
            $table->string('cvegeo', 2)->unique();
            $table->string('cve_ent', 2)->unique();
            $table->string('nomgeo', 100);
            $table->string('nom_abrev', 50);
            $table->bigInteger('pob_total');
            $table->bigInteger('pob_femenina');
            $table->bigInteger('pob_masculina');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('states');
    }
};
