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
        Schema::create('company_review_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('action_type'); // 'transfer', 'note', 'status_change', etc.
            $table->foreignId('related_user_id')->nullable()->constrained('users')->nullOnDelete(); // For transfers
            $table->string('old_value')->nullable(); // For status changes
            $table->string('new_value')->nullable(); // For status changes
            $table->text('notes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_review_logs');
    }
};
