<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('resolutions', function (Blueprint $table) {
            // Workflow Tracking
            $table->string('workflow_status')->default('pending_rp'); // Default when FS creates it

            // R&P WSIS Specific Fields
            $table->text('rp_comments')->nullable(); // For revisions/suggestions
            $table->string('rp_permits_path')->nullable(); // Uploaded permits
            $table->timestamp('rp_reviewed_at')->nullable();
        });
    }

    public function down()
    {
        Schema::table('resolutions', function (Blueprint $table) {
            $table->dropColumn(['workflow_status', 'rp_comments', 'rp_permits_path', 'rp_reviewed_at']);
        });
    }
};