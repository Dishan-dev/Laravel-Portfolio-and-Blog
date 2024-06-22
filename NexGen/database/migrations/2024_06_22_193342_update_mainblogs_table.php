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
            $table->text('content1')->nullable()->after('content');
            $table->string('subtitle1')->nullable();
            $table->text('content2')->nullable();
            $table->text('content3')->nullable();
            $table->string('subtitle2')->nullable();
            $table->text('content4')->nullable();

            // If you want to migrate existing data from 'content' to 'content1'
            DB::statement('UPDATE mainblogs SET content1 = content');

            // Drop the old content column if needed
            $table->dropColumn('content');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mainblogs', function (Blueprint $table) {
            // Add back the old content column
            $table->text('content')->nullable();

            // If you want to migrate data back from 'content1' to 'content'
            DB::statement('UPDATE mainblogs SET content = content1');

            // Drop the newly added columns
            $table->dropColumn(['content1', 'subtitle1', 'content2', 'content3', 'subtitle2', 'content4']);
        });
    }
};
