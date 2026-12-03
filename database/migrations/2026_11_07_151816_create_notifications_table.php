<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Default Migration of the notifications
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Notification type (follow,comment,share etc.)
            $table->string('type');

            // creates in background two columns
            // notifiable_type: Stores the model of the receiver
            // notifiable_id: the ID of the specific record
            $table->morphs('notifiable');

            // Stores (JSON) data of the notification
            $table->text('data');

            // If this column is null is unread
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
