<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('automations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('instagram_account_id')
                ->nullable()
                ->constrained('instagram_accounts')
                ->cascadeOnDelete();

            $table->string('type', 30)
                ->comment('comment, direct, story, mention, keyword, rule');

            $table->string('title', 150);

            $table->string('description', 500)->nullable();

            $table->string('trigger_type', 30)
                ->default('keyword')
                ->comment('keyword, ai, welcome, follow_up, any');

            $table->string('trigger_operator', 30)
                ->default('contains')
                ->comment('contains, equals, starts_with, ends_with, regex, any');

            $table->string('trigger_value', 255)->nullable();

            $table->string('action_type', 30)
                ->default('reply')
                ->comment('reply, send_direct, like, hide, delete, notify');

            $table->json('action_config')->nullable();

            $table->boolean('is_active')->default(false);

            $table->unsignedInteger('priority')->default(0);

            $table->unsignedInteger('run_count')->default(0);

            $table->timestamp('last_run_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index([
                'instagram_account_id',
                'type',
            ]);

            $table->index([
                'instagram_account_id',
                'is_active',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('automations');
    }
};
