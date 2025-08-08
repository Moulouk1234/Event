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
    Schema::table('users', function (Blueprint $table) {
        $table->boolean('isBlocked')->default(0); // Add isBlocked field with default value 0
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('isBlocked');
    });
}

};
