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
        Schema::create('reductions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('detenu_id')->constrained('detenus','id')->cascadeOnDelete();
            $table->integer('annees')->default(0);
            $table->integer('mois')->default(0);
            $table->integer('jours')->default(0);
            $table->date('date_sortie_finale');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reductions');
    }
};
