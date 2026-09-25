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
        Schema::create('instagram_accounts', function (Blueprint $table) {
            $table->id();

            // مالک اصلی حساب در سیستم
            $table->foreignId('owner_user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Provider
            $table->string('provider', 50)->default('fake');

            // شناسه حساب در Provider / Instagram
            $table->string('external_id', 100)->nullable();

            // اطلاعات عمومی Instagram
            $table->string('username', 100)->nullable();
            $table->string('display_name', 150)->nullable();
            $table->text('profile_picture')->nullable();

            // وضعیت اتصال
            $table->string('status', 30)->default('pending');

            // اطلاعات احراز هویت Provider
            $table->text('access_token')->nullable();
            $table->timestamp('token_expires_at')->nullable();

            // اطلاعات اضافی Provider
            $table->json('provider_data')->nullable();

            $table->timestamp('connected_at')->nullable();
            $table->timestamp('last_synced_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['owner_user_id', 'status']);
            $table->index(['provider', 'external_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instagram_accounts');
    }
};
