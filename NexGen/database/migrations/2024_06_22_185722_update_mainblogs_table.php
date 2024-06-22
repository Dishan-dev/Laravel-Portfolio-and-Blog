<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mainblogs', function (Blueprint $table) {
            // Add new columns
            $table->text('content1')->nullable();
            $table->string('subtitle1')->nullable();
            $table->text('content2')->nullable();
            $table->text('content3')->nullable();
            $table->string('subtitle2')->nullable();
            $table->text('content4')->nullable();

            // Modify existing content column
            $table->renameColumn('content', 'old_content'); // Rename old content column if you need to keep it
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mainblogs', function (Blueprint $table) {
            // Drop the newly added columns
            $table->dropColumn(['content1', 'subtitle1', 'content2', 'content3', 'subtitle2', 'content4']);
            
            // Rename back the old content column
            $table->renameColumn('old_content', 'content'); // Revert the renaming if needed
        });
    }
};
