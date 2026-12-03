<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    /**
     * Additional columns to the "users" table for user details.
     * The additional details are "nullable",
     * as they relate to the user's profile rather than their registration/login credentials.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('name');
            $table->string('display_name')->after('password')->nullable();
            $table->text('short_bio')->after('display_name')->nullable();

            // JSON allows you to store multiple links in a single column.
            $table->json('web_links')->after('short_bio')->nullable();

            // Stores the path of the user's profile photo
            $table->string('avatar')->nullable();
        });
    }

    /**
     * In the case of a rollback—since we don’t want to delete the entire `users` table —
     * the `down` method here simply removes (`dropColumn`) only the  specific columns that we added.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username','display_name','short_bio','web_links','avatar']);
        });
    }
};
