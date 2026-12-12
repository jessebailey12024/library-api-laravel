<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Library catalog. Adapted from the Lesson 4 students migration.
 * Changes: the table is created fresh inside Docker, so the hasTable() guard
 * is not needed; unique isbn; timestamps added.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('author', 255);
            $table->string('isbn', 50)->nullable()->unique();
            $table->boolean('available')->default(true);
            $table->unsignedInteger('quantity')->default(5);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
