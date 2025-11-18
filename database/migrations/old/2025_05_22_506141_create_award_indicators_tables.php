<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Only create tables if they don't exist
        if (!Schema::hasTable('award_indicators')) {
            Schema::create('award_indicators', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('award_questions')) {
            Schema::create('award_questions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('award_indicator_id')->constrained()->onDelete('cascade');
                $table->text('question_text');
                $table->integer('order')->default(0);
                $table->timestamps();
            });
        }

        // We know this table exists from your provided file
        // if (!Schema::hasTable('award_question_options')) {
        //     Schema::create('award_question_options', function (Blueprint $table) {
        //         $table->id();
        //         $table->foreignId('award_question_id')->constrained()->onDelete('cascade');
        //         $table->string('option_text');
        //         $table->decimal('score', 5, 2);
        //         $table->integer('order')->default(0);
        //         $table->timestamps();
        //     });
        // }

        if (!Schema::hasTable('award_indicator_product_group')) {
            Schema::create('award_indicator_product_group', function (Blueprint $table) {
                $table->id();
                $table->foreignId('award_indicator_id')->constrained()->onDelete('cascade');
                $table->foreignId('product_group_id')->constrained()->onDelete('cascade');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('company_award_indicator')) {
            Schema::create('company_award_indicator', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')->constrained()->onDelete('cascade');
                $table->foreignId('award_indicator_id')->constrained()->onDelete('cascade');
                $table->decimal('total_score', 8, 2)->nullable();
                $table->json('question_answers')->nullable();
                $table->text('notes')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('company_award_indicator');
        Schema::dropIfExists('award_indicator_product_group');
        // Schema::dropIfExists('award_question_options');
        Schema::dropIfExists('award_questions');
        Schema::dropIfExists('award_indicators');
    }
};
