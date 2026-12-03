<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Migration of article saves
     */
    public function up(): void
    {
        Schema::create('article_saves', function (Blueprint $table) {
            $table->id();

            // ID of the user who clicked 'save'
            // onDelete('cascade'): if a user deleted permanently from the system the saves that they have
            // will be automatically deleted
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // ID of the article who received the 'save'
            //onDelete('cascade'): if an article deleted, the 'saves' of the article will be automatically deleted.
            $table->foreignId('article_id')->constrained('articles')->onDelete('cascade');

            // Composite Unique Key: it strictly prohibits the same 'user_id' to give a save in 'article_id' second time
            $table->unique(['user_id','article_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('article_saves');
    }
};
