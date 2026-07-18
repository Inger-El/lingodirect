<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Replace the old boolean is_completed with a richer status system
     * and add quiz_score tracking.
     */
    public function up(): void
    {
        Schema::table('user_progress', function (Blueprint $table) {
            // Drop old boolean column
            $table->dropColumn('is_completed');
            // Add new status: studying = in progress, passed = quiz >= 80, failed = quiz < 80
            $table->enum('status', ['studying', 'passed', 'failed'])->default('studying')->after('module_id');
            // Store the latest quiz score (0-100)
            $table->unsignedTinyInteger('quiz_score')->nullable()->after('status');
            // Track number of attempts
            $table->unsignedTinyInteger('attempts')->default(0)->after('quiz_score');
        });
    }

    public function down(): void
    {
        Schema::table('user_progress', function (Blueprint $table) {
            $table->dropColumn(['status', 'quiz_score', 'attempts']);
            $table->boolean('is_completed')->default(false);
        });
    }
};
