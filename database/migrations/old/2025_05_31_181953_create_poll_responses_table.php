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
        Schema::create('poll_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poll_id')->constrained()->onDelete('cascade');
            $table->foreignId('responsed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('response_date')->useCurrent();
            $table->json('answered')->nullable(); // Store question responses as JSON
            $table->string('user_phone', 20)->nullable();
            $table->decimal('score', 3, 1)->nullable(); // Average score (0.0 to 10.0)
            $table->date('purchase_date')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->enum('response_type', ['public', 'private'])->default('public');
            $table->timestamps();

            $table->index(['poll_id', 'response_type']);
            $table->index(['responsed_by']);
            $table->index(['user_phone']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poll_responses');
    }
};
