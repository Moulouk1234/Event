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
        Schema::create('paniers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // User who owns the cart
            $table->foreignId('event_id')->constrained()->onDelete('cascade'); // Event linked to the cart
            $table->integer('nb_tickets'); // Number of tickets in the cart
            $table->decimal('total_price', 8, 2); // Total price of tickets in the cart
            $table->timestamps();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('paniers');
    }

    /**
     * Reverse the migrations.
     */
   
};
