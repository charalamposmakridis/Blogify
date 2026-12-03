<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Migration for articles
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            // ID of the user who published the article
            // onDelete('cascade'): if a user is permanently deleted from the system,
            // Database will automatically delete all the articles they had written
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // category_id is nullable
            // nullOnDelete: if I decide to delete a category, the articles that belonged to it
            // will not be deleted, 'category_id' be set 'null'.
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('title');

            // The slug is the version of the name that appears in the URL; it must be unique,
            // because if there were two identical titles, the server wouldn't know which page to open.
            $table->string('slug')->unique();
            $table->text('body');

            // String, because we store the file path for thumbnail
            $table->string('thumbnail')->nullable();
            $table->integer('minutes_to_read');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
