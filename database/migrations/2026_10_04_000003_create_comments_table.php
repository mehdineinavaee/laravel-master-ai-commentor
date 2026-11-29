<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('instagram_account_id')
                ->constrained('instagram_accounts')
                ->cascadeOnDelete();

            $table->string('external_id', 150);

            $table->string('media_external_id', 150)
                ->comment('شناسه پست، ریلز یا استوری');

            $table->string('media_type', 30)
                ->default('post')
                ->comment('post, reel, story, live');

            $table->string('parent_external_id', 150)
                ->nullable()
                ->comment('اگر پاسخ به کامنت دیگری باشد');

            $table->string('author_external_id', 150);

            $table->string('author_username', 100)->nullable();

            $table->string('author_name', 150)->nullable();

            $table->text('author_profile_picture')->nullable();

            $table->text('body');

            $table->string('status', 30)
                ->default('pending')
                ->comment('pending, replied, hidden, deleted, spam');

            $table->text('reply_body')->nullable();

            $table->timestamp('replied_at')->nullable();

            $table->boolean('is_ai_reply')->default(false);

            $table->boolean('is_auto_replied')->default(false);

            $table->unsignedInteger('like_count')->default(0);

            $table->timestamp('received_at')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['instagram_account_id', 'external_id'],
                'comments_account_external_unique'
            );

            $table->index([
                'instagram_account_id',
                'status',
            ]);

            $table->index([
                'instagram_account_id',
                'received_at',
            ]);

            $table->index([
                'media_external_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
