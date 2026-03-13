<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('resolutions', function (Blueprint $table) {
            // Right of Way Specific Fields
            $table->text('row_comments')->nullable(); // Notes regarding land acquisition
            $table->string('row_documents_path')->nullable(); // Deeds of sale, agreements, etc.
            $table->timestamp('row_reviewed_at')->nullable();
        });
    }

    public function down()
    {
        Schema::table('resolutions', function (Blueprint $table) {
            $table->dropColumn(['row_comments', 'row_documents_path', 'row_reviewed_at']);
        });
    }
};