<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('resolutions', function (Blueprint $table) {
            $table->id();
            // This captures the Section Headers (e.g., Canal Lining, Access Road)
            $table->string('category');

            // Standard Columns from your Excel
            $table->date('date_received')->nullable();
            $table->date('date_of_resolution')->nullable();
            $table->string('irrigators_association')->nullable();
            $table->string('ia_president')->nullable();
            $table->string('location')->nullable();
            $table->text('remarks')->nullable(); // Project Description

            // Status/Tracking columns
            $table->date('date_visited')->nullable();
            $table->date('date_approved_report')->nullable(); // "Date Approved Back to Office Report"
            $table->string('project_inclusion')->nullable(); // Stores 'x', '/', or 'Verified'
            $table->string('verification_of_funding')->nullable();

            // File Upload
            $table->string('ia_reso_pdf_path')->nullable(); // Path to the uploaded PDF

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('resolutions');
    }
};