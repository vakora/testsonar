<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('company_evaluation_responses', function (Blueprint $table) {
            // Add user_id if it doesn't exist
            if (!Schema::hasColumn('company_evaluation_responses', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            }

            // Add uploaded_at if it doesn't exist
            if (!Schema::hasColumn('company_evaluation_responses', 'uploaded_at')) {
                $table->timestamp('uploaded_at')->nullable();
            }

            // Update user_id from submitted_by where user_id is null
            // Only update user_id from submitted_by if both columns exist
            $columns = Schema::getColumnListing('company_evaluation_responses');
            if (in_array('submitted_by', $columns) && in_array('user_id', $columns)) {
                DB::statement('UPDATE company_evaluation_responses SET user_id = submitted_by WHERE user_id IS NULL');
            }
        });
    }

    public function down()
    {
        Schema::table('company_evaluation_responses', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'uploaded_at']);
        });
    }
};
