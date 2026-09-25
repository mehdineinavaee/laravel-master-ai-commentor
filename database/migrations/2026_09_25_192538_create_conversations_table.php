<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('instagram_account_id')
                ->constrained('instagram_accounts')
                ->cascadeOnDelete();

            $table->string('external_id', 150);

            $table->string('participant_external_id', 150);
            $table->string('participant_username', 100)->nullable();
            $table->string('participant_name', 150)->nullable();
            $table->text('participant_profile_picture')->nullable();

            $table->string('status', 30)->default('open');

            $table->timestamp('last_message_at')->nullable();

            $table->text('last_message_preview')->nullable();

            $table->unsignedInteger('unread_count')->default(0);

            $table->json('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['instagram_account_id', 'external_id'],
                'conversations_account_external_unique'
            );

            $table->index([
                'instagram_account_id',
                'status'
            ]);

            $table->index([
                'instagram_account_id',
                'last_message_at'
            ]);

            $table->index([
                'participant_external_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
