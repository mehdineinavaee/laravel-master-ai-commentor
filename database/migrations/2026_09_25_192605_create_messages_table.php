<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('conversation_id')
                ->constrained('conversations')
                ->cascadeOnDelete();

            $table->foreignId('instagram_account_id')
                ->constrained('instagram_accounts')
                ->cascadeOnDelete();

            $table->string('external_id', 150)->nullable();

            $table->string('sender_external_id', 150);
            $table->string('recipient_external_id', 150);

            $table->string('direction', 20);

            $table->string('type', 30)->default('text');

            $table->text('body')->nullable();

            $table->text('media_url')->nullable();

            $table->string('status', 30)->default('received');

            $table->boolean('is_from_webhook')->default(false);

            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('read_at')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->unique(
                ['instagram_account_id', 'external_id'],
                'messages_account_external_unique'
            );

            $table->index([
                'conversation_id',
                'created_at'
            ]);

            $table->index([
                'instagram_account_id',
                'direction',
                'created_at'
            ]);

            $table->index([
                'instagram_account_id',
                'status'
            ]);

            $table->index([
                'sender_external_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
