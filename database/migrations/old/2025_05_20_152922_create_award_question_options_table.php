<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('award_question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('award_question_id')->constrained()->onDelete('cascade');
            $table->string('option_text');
            $table->decimal('score', 5, 2);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('award_question_options');
    }
};
