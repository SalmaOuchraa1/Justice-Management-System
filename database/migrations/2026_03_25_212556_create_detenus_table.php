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
        Schema::create('detenus', function (Blueprint $table) {
            $table->id();
            $table->string('num_ecrou')->unique();
            $table->string('nom_complet');
            $table->date('date_naissance');
            $table->string('num_dossier');
            $table->text('accusation');
            $table->text('verdict_details');
            $table->date('date_debut_peine');
            $table->date('date_fin_initiale');
            $table->foreignId('user_id')->nullable()->constrained('users','id')->onDelete('set null');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detenus');
    }
};
