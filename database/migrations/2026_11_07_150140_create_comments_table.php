<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Migration of comments
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            // ID of the user who wrote the comment
            // nullOnDelete: if a user deleted permanently from the system,the comments they left on others
            // will not be deleted
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            // ID of the article to which the comment was added,
            // onDelete('cascade'): if the article is deleted, its comments will also be deleted
            $table->foreignId('article_id')->constrained('articles')->onDelete('cascade');
            $table->text('body');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
