<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();

            $table->string('name', 100);
            $table->string('slug', 100)->unique();

            $table->text('description')->nullable();

            $table->decimal('price', 12, 2)->default(0);
            $table->string('currency', 10)->default('USD');

            $table->enum('billing_period', [
                'monthly',
                'yearly',
            ]);

            $table->json('limits')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['is_active', 'billing_period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
