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
    Schema::table('speakers', function (Blueprint $table) {
        $table->string('photo')->nullable();
        $table->string('job_profile')->nullable();
        $table->string('facebook')->nullable();
        $table->string('twitter')->nullable();
        $table->string('instagram')->nullable();
        $table->string('linkedin')->nullable();
    });
}

public function down()
{
    Schema::table('speakers', function (Blueprint $table) {
        $table->dropColumn(['photo', 'job_profile', 'facebook', 'twitter', 'instagram', 'linkedin']);
    });
}

};
