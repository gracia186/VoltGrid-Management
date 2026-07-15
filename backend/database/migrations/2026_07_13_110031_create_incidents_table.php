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
    Schema::create('incidents', function (Blueprint $table) {

        $table->id('id_incident');

        $table->string('titre');
        $table->string('localisation');
        $table->string('priorite_incident');
        $table->text('description');
      
        $table->string('image')->nullable();

        $table->string('statut')->default('En attente');

        $table->unsignedBigInteger('id_utilisateur');
        $table->unsignedBigInteger('id_categorie');

        $table->foreign('id_utilisateur')
            ->references('id_utilisateur')
            ->on('utilisateurs')
            ->onDelete('cascade');

        $table->foreign('id_categorie')
            ->references('id_categorie')
            ->on('categories')
            ->onDelete('cascade');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
