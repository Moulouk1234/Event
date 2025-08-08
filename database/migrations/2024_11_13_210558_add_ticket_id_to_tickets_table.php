<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('panier', function (Blueprint $table) {
            // Ajout de la colonne 'ticket_id' à la table 'tickets'
            $table->unsignedBigInteger('ticket_id')->nullable(); // ou utilisez 'integer' selon votre besoin
        });
    }

    /**
     * Rétrogradez la migration.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('panier', function (Blueprint $table) {
            // Supprimer la colonne 'ticket_id' si la migration est rétrogradée
            $table->dropColumn('ticket_id');
        });
    }
};
