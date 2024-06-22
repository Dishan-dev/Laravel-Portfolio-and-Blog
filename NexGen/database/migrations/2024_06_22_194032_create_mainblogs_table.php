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
        Schema::create('mainblogs1', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content1');
            $table->string('subtitle1');
            $table->text('content2');
            $table->text('content3');
            $table->string('subtitle2');
            $table->text('content4');
            $table->string('author');
            $table->string('image');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mainblogs1');
    }
};
