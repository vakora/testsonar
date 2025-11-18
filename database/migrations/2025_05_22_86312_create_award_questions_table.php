<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('award_questions')) {
            Schema::create('award_questions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('award_indicator_id')->constrained()->onDelete('cascade');
                $table->text('question_text');
                $table->integer('weight')->nullable();
                $table->integer('order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('award_questions');
    }
};
