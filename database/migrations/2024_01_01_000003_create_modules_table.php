<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained('levels')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('prerequisite_module_id')->nullable(); // FK to self
            $table->unsignedInteger('order_index')->default(0);
            $table->timestamps();

            // Self-referential foreign key added after table creation
        });

        // Add self-referential FK separately to avoid circular dependency issues
        Schema::table('modules', function (Blueprint $table) {
            $table->foreign('prerequisite_module_id')
                  ->references('id')
                  ->on('modules')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->dropForeign(['prerequisite_module_id']);
        });
        Schema::dropIfExists('modules');
    }
};
