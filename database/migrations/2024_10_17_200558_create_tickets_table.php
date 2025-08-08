<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketsTable extends Migration
{
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->string('type'); // Cette colonne ne peut pas être NULL
            $table->decimal('price', 8, 2);
            $table->integer('nb_places');
            $table->timestamps();
        });
        
    }

    public function down()
    {
        Schema::dropIfExists('tickets');
    }
}