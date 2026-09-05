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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // گیرنده نوتیفیکیشن
            $table->string('type'); // نوع نوتیفیکیشن (classroom, homework, course, event, user)
            $table->string('title'); // عنوان کوتاه نوتیفیکیشن
            $table->text('message'); // متن کامل نوتیفیکیشن
            $table->json('data')->nullable(); // هر داده اضافی مثل لینک، id کلاس و غیره
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
