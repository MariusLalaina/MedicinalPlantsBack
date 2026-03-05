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
    Schema::create('plantes', function (Blueprint $table) {
        $table->id();
        $table->string('nom_commun');           // Le nom simple
        $table->string('nom_scientifique')->nullable(); 
        $table->text('description_medicale');   // Text pour les longs contenus
        $table->string('maladies_liees')->nullable();
        $table->string('image_url')->nullable(); // Chemin vers l'image dans storage
        $table->timestamps();                   // created_at et updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plantes');
    }
};
