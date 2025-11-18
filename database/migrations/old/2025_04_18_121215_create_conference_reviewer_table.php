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
        Schema::create('conference_reviewer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('conference_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            // Optional: Add additional fields if needed
            // $table->enum('status', ['pending', 'in_review', 'completed'])->default('pending');
            // $table->text('notes')->nullable();

            // Ensure one user can't be assigned to the same conference multiple times
            $table->unique(['user_id', 'conference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conference_reviewer');
    }
};
