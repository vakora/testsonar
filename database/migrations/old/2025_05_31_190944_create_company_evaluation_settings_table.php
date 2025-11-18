<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_evaluation_settings', function (Blueprint $table) {
            $table->id();
            $table->string('field_title'); // عنوان فیلد
            $table->string('field_type')->default('file'); // نوع فیلد (file, text, etc.)
            $table->text('description')->nullable(); // توضیحات
            $table->json('allowed_extensions')->nullable(); // پسوندهای مجاز
            $table->integer('max_file_size')->default(2048); // حداکثر حجم فایل (KB)
            $table->boolean('is_required')->default(false); // اجباری بودن
            $table->boolean('is_active')->default(true); // فعال بودن
            $table->integer('sort_order')->default(0); // ترتیب نمایش
            $table->foreignId('created_by')->constrained('users'); // کاربر ایجادکننده
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_evaluation_settings');
    }
};
