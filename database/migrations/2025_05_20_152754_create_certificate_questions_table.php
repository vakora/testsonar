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
        Schema::create('certificate_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('certificate_indicator_id')->constrained()->onDelete('cascade');
            $table->string('question_text');
            $table->text('description')->nullable();
            $table->integer('order')->default(0);
            $table->decimal('weight', 5, 2)->default(1);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        Schema::create('certificate_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('certificate_question_id')->constrained()->onDelete('cascade');
            $table->string('option_text');
            $table->integer('score');
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // Create company_certificate_indicator pivot table with explicit constraint names
        Schema::create('company_certificate_indicator', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id');
            $table->foreignId('certificate_indicator_id');
            $table->decimal('total_score', 8, 2)->nullable();
            $table->boolean('passed')->default(false);
            $table->timestamps();

            // Use shorter unique constraint name
            $table->unique(['company_id', 'certificate_indicator_id'], 'cci_company_indicator_unique');

            $table->foreign('company_id', 'cci_company_id_foreign')
                ->references('id')
                ->on('companies')
                ->onDelete('cascade');

            $table->foreign('certificate_indicator_id', 'cci_indicator_id_foreign')
                ->references('id')
                ->on('certificate_indicators')
                ->onDelete('cascade');
        });

        Schema::create('certificate_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('certificate_indicator_id')->constrained()->onDelete('cascade');
            $table->foreignId('certificate_question_id')->constrained()->onDelete('cascade');
            $table->foreignId('certificate_option_id')->nullable()->constrained()->onDelete('set null');
            $table->text('note')->nullable();
            $table->decimal('score', 8, 2)->nullable();
            $table->timestamps();

            // Shorter index name
            $table->index(
                ['company_id', 'certificate_indicator_id', 'certificate_question_id'],
                'ca_company_indicator_question_idx'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificate_answers');
        Schema::dropIfExists('company_certificate_indicator');
        Schema::dropIfExists('certificate_options');
        Schema::dropIfExists('certificate_questions');
    }
};
