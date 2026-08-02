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
    Schema::table('incidents', function (Blueprint $table) {
        $table->unsignedBigInteger('id_agent')->nullable()->after('id_utilisateur');

        $table->foreign('id_agent')
              ->references('id_utilisateur')
              ->on('utilisateurs')
              ->nullOnDelete();
    });
}

public function down(): void
{
    Schema::table('incidents', function (Blueprint $table) {
        $table->dropForeign(['id_agent']);
        $table->dropColumn('id_agent');
    });
}
};
