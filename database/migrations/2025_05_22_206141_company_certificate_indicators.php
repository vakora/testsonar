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
        Schema::create('company_certificate_indicators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('certificate_indicator_id')->constrained()->onDelete('cascade');
            $table->decimal('total_score', 8, 2)->default(0);
            $table->text('notes')->nullable();
            $table->json('question_answers')->nullable();
            $table->timestamps();

            // Use a shorter name for the unique constraint
            $table->unique(['company_id', 'certificate_indicator_id'], 'comp_cert_ind_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_certificate_indicators');
    }
};
