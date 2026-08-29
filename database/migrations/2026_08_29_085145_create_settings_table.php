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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            // Header
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            // Home Page
            $table->string('video_cover')->nullable();
            $table->string('video_url')->nullable();
            // Login
            $table->string('main_background')->nullable();
            // Contact
            $table->string('phone2', 20)->nullable();
            $table->string('tel', 20)->nullable();
            $table->string('email1', 50)->nullable();
            $table->string('email2', 50)->nullable();
            $table->string('google_map_embed_code', 1000)->nullable();
            // Footer
            $table->string('slogan', 150)->nullable();
            $table->string('address', 400)->nullable();
            $table->string('instagram', 50)->nullable();
            $table->string('linkedin', 50)->nullable();
            $table->string('phone1', 20)->nullable();
            // Rows
            $table->tinyInteger('category_rows')->default(16);
            $table->tinyInteger('course_rows')->default(15);
            $table->tinyInteger('event_rows')->default(6);
            $table->tinyInteger('user_rows')->default(12);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
