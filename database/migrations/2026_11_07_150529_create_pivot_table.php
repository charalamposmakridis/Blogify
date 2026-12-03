<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Migration for follows
     */
    public function up(): void
    {
        Schema::create('follows', function (Blueprint $table) {
            $table->id();

            // User who clicks the follow button
            // onDelete('cascade'): if this user deletes their profile,
            // system will automatically delete all records indicating whom they were following.
            $table->foreignId('follower_id')->constrained('users')->onDelete('cascade');

            // The user who receives the follow
            // onDelete('cascade'): if this user is deleted, all records of the individuals who followed them
            // will be automatically destroyed.
            $table->foreignId('followed_id')->constrained('users')->onDelete('cascade');

            // Composite Unique Key: it strictly prohibits the same 'follower_id' from following the same 'followed_id' a second time
            $table->unique(['follower_id','followed_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('follows');
    }
};
