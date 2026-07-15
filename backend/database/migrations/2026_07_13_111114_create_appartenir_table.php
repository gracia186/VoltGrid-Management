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
            Schema::create('appartenir', function (Blueprint $table) {
            $table->unsignedBigInteger('id_incident');
            $table->unsignedBigInteger('id_categorie');

            $table->foreign('id_incident')
                ->references('id_incident')
                ->on('incidents')
                ->onDelete('cascade');

            $table->foreign('id_categorie')
                ->references('id_categorie')
                ->on('categories')
                ->onDelete('cascade');

            $table->primary(['id_incident', 'id_categorie']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appartenir');
    }
};
