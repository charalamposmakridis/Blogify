<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Migration for article likes
     */
    public function up(): void
    {
        Schema::create('article_likes', function (Blueprint $table) {
            $table->id();

            // ID of the article who received the 'like'
            // onDelete('cascade'): if an article deleted, the likes of the article will be automatically deleted.
            $table->foreignId('article_id')->constrained('articles')->onDelete('cascade');

            // ID of the user who clicked 'like'
            // onDelete('cascade'): if a user deleted, the likes that they have given
            // will be automatically deleted.
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Composite Unique Key: it strictly prohibits the same 'user_id' to give a like in 'article_id' second time
            $table->unique(['article_id','user_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('article_likes');
    }
};
