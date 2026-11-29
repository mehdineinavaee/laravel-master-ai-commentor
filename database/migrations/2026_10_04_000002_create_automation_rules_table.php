<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('automation_rules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('instagram_account_id')
                ->nullable()
                ->constrained('instagram_accounts')
                ->cascadeOnDelete();

            $table->foreignId('automation_id')
                ->nullable()
                ->constrained('automations')
                ->cascadeOnDelete();

            $table->string('scope', 30)
                ->default('any')
                ->comment('comment, direct, story, mention, any');

            $table->string('title', 150)->nullable();

            $table->string('description', 500)->nullable();

            $table->string('condition', 30)
                ->default('keyword')
                ->comment('keyword, question, sentiment, language, always');

            $table->string('operator', 30)
                ->default('contains')
                ->comment('contains, equals, starts_with, ends_with, regex, any');

            $table->string('value', 255)->nullable();

            $table->string('action', 30)
                ->default('reply')
                ->comment('reply, send_direct, like, hide, delete, notify');

            $table->text('response')->nullable();

            $table->json('config')->nullable();

            $table->boolean('is_active')->default(true);

            $table->unsignedInteger('priority')->default(0);

            $table->unsignedInteger('matched_count')->default(0);

            $table->timestamp('last_matched_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index([
                'instagram_account_id',
                'scope',
                'is_active',
            ]);

            $table->index([
                'automation_id',
                'is_active',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('automation_rules');
    }
};
