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
    // Column already removed, so do nothing
}

public function down()
{
    Schema::table('registers', function (Blueprint $table) {
        $table->string('confirm_password')->nullable();
    });
}


};
