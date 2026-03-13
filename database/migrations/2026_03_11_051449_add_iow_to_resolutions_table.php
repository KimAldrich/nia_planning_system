<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('resolutions', function (Blueprint $table) {
            // Add column for the Items of Work file
            $table->string('programming_iow_path')->nullable();
        });
    }

    public function down()
    {
        Schema::table('resolutions', function (Blueprint $table) {
            $table->dropColumn('programming_iow_path');
        });
    }
};