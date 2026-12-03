<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Migration of article reposts.
     */
    public function up(): void
    {
        Schema::create('article_reposts', function (Blueprint $table) {
            $table->id();

            // ID of the user who clicked 'repost'
            //onDelete('cascade'): if a user deleted permanently from the system the saves that they have
            //will be automatically deleted
            $table->foreignId('article_id')->constrained('articles')->onDelete('cascade');

            // ID of the user who clicked 'repost'
            //onDelete('cascade'): if a user deleted permanently from the system the reposts that they have
            //will be automatically deleted
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Composite Unique Key: it strictly prohibits the same 'user_id' to make a repost in 'article_id' second time
            $table->unique(['user_id','article_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('article_reposts');
    }
};
