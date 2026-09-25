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
        Schema::create('instagram_account_user', function (Blueprint $table) {
            $table->id();

            $table->foreignId('instagram_account_id')
                ->constrained('instagram_accounts')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('role', 30)->default('member');

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['instagram_account_id', 'user_id'],
                'instagram_account_user_unique'
            );

            $table->index(['user_id', 'instagram_account_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instagram_account_users');
    }
};
