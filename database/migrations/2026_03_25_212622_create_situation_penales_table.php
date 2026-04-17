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
        Schema::create('situation_penales', function (Blueprint $table) {
            $table->id();
            $table->string('etat_penal');
            $table->string('recidive');
            $table->text('infractions')->nullable();
            $table->foreignId('detenu_id')->constrained('detenus','id')->cascadeOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('situation_penales');
    }
};
