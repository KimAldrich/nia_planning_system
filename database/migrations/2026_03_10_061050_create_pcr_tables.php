<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        // 1. Dictionary of Constant Items
        Schema::create('items_of_work', function (Blueprint $table) {
            $table->id();
            $table->string('description')->unique(); // Ensures no duplicates
            $table->string('unit')->nullable();
            $table->timestamps();
        });

        // 2. The Actual PCR Rows for a Project
        Schema::create('pcr_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resolution_id')->constrained()->onDelete('cascade');
            $table->string('item_no')->nullable();
            $table->string('description');
            $table->string('unit')->nullable();
            $table->decimal('quantity', 10, 2)->default(0);
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pcr_items');
        Schema::dropIfExists('items_of_work');
    }
};