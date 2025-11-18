<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('award_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('award_question_id')->constrained()->onDelete('cascade');
            $table->foreignId('award_question_option_id')->constrained()->onDelete('cascade');
            $table->decimal('score', 5, 2);
            $table->foreignId('answered_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['company_id', 'award_question_id']);
        });

        
    }

    public function down(): void
    {
        Schema::dropIfExists('company_award_indicator');
        Schema::dropIfExists('award_answers');
    }
};
