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
        Schema::create('media', function (Blueprint $table) {
            $table->id();

            // The ID of the user who posts the media
            // onDelete('cascade'): if the user is permanently deleted the media that they posted are automatically deleted
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // The id of the article that has the post
            // onDelete('cascade'): if the post deleted from the system, media will be automatically deleted
            $table->foreignId('article_id')->nullable()->constrained('articles')->onDelete('cascade');

            // Path of the media in storage
            $table->string('file_path');

            // Media type (image,video,pdf)
            $table->string('type');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
