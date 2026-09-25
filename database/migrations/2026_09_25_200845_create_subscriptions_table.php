<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('plan_id')
                ->constrained('plans')
                ->restrictOnDelete();

            $table->string('status', 30)->default('active');

            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable();

            $table->timestamp('cancelled_at')->nullable();

            $table->string('provider', 50)->nullable();
            $table->string('provider_subscription_id', 150)->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['plan_id', 'status']);
            $table->index('ends_at');

            $table->unique(
                ['provider', 'provider_subscription_id'],
                'subscriptions_provider_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
