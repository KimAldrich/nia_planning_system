<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('resolutions', function (Blueprint $table) {
            $table->string('fs_btor_path')->nullable(); // Back to Office Report
            $table->string('fs_pir_path')->nullable();  // Project ID Report
            $table->text('rp_report_comments')->nullable(); // R&P Feedback on reports
        });
    }

    public function down()
    {
        Schema::table('resolutions', function (Blueprint $table) {
            $table->dropColumn(['fs_btor_path', 'fs_pir_path', 'rp_report_comments']);
        });
    }
};