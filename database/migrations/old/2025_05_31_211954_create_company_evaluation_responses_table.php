<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('company_evaluation_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('evaluation_setting_id')->constrained('company_evaluation_settings')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // This is the user who submitted
            $table->foreignId('submitted_by')->nullable()->constrained('users')->onDelete('cascade'); // This is the user who submitted
            $table->string('file_path');
            $table->string('file_name');
            $table->bigInteger('file_size')->nullable();
            $table->bigInteger('file_size')->nullable();
            $table->timestamp('uploaded_at')->nullable();
            $table->timestamps();

            // Ensure one response per user per setting per company
            $table->unique(['company_id', 'user_id', 'evaluation_setting_id'], 'unique_company_eval_response');

            // Add index with a shorter custom name
            $table->index(['company_id', 'user_id', 'evaluation_setting_id'], 'idx_company_eval_responses');
        });
    }

    public function down()
    {
        Schema::dropIfExists('company_evaluation_responses');
    }
};
