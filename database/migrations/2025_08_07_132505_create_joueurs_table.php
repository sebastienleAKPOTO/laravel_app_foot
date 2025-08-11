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
        Schema::create('joueurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('poste')->nullable();
            $table->integer('age')->nullable();
            $table->float('taille')->nullable(); // en mètres
            $table->float('poids')->nullable();  // en kg
            $table->float('vitesse')->nullable(); // en m/s
            $table->string('pays')->nullable();
            $table->string('photo')->nullable();
            $table->foreignId('equipe_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('joueurs');
    }
};
