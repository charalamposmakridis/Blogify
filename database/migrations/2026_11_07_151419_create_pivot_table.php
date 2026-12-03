<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Migration of article tags
     */
    public function up(): void
    {
        Schema::create('article_tags', function (Blueprint $table) {
            $table->id();
            // ID of the article that has the tag
            //onDelete('cascade'): if an article deleted the tag that belongs to the article will be deleted (not for other articles)
            $table->foreignId('article_id')->constrained('articles')->onDelete('cascade');

            // ID of the tag that belongs to the article
            $table->foreignId('tag_id')->constrained('tags')->onDelete('cascade');

            //Composite Unique Key: it strictly prohibits the same 'article_id' to have the 'tag_id' second time
            $table->unique(['article_id','tag_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('article_tags');
    }
};
