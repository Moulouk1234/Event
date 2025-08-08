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
    Schema::create('event_speaker', function (Blueprint $table) {
        $table->id(); // ID auto-incrémenté
        $table->unsignedBigInteger('event_id'); // Clé étrangère vers la table events
        $table->unsignedBigInteger('speaker_id'); // Clé étrangère vers la table speakers
        $table->time('start_time'); // Heure de début de l'intervention
        $table->time('end_time'); // Heure de fin de l'intervention
        $table->timestamps(); // Colonnes created_at et updated_at

        // Définition des clés étrangères
        $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
        $table->foreign('speaker_id')->references('id')->on('speakers')->onDelete('cascade');
    });
}

public function down()
{
    Schema::dropIfExists('event_speaker'); // Pour supprimer la table en cas de rollback
}
};
