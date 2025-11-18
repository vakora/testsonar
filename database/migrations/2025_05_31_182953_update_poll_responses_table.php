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
        Schema::table('poll_responses', function (Blueprint $table) {
            // Add company_id field

            if (!Schema::hasColumn('poll_responses', 'company_id')) {
                $table->foreignId('company_id')->nullable()->after('poll_id')->constrained()->onDelete('cascade');
            }

            // Rename user_id to responsed_by if it doesn't exist already
            if (Schema::hasColumn('poll_responses', 'user_id') && !Schema::hasColumn('poll_responses', 'responsed_by')) {
                $table->renameColumn('user_id', 'responsed_by');
            }

            // Add new fields if they don't exist
            if (!Schema::hasColumn('poll_responses', 'user_phone')) {
                $table->string('user_phone')->nullable()->after('responsed_by');
            }

            if (!Schema::hasColumn('poll_responses', 'response_date')) {
                $table->datetime('response_date')->nullable()->after('user_phone');
            }

            if (!Schema::hasColumn('poll_responses', 'purchase_date')) {
                $table->date('purchase_date')->nullable()->after('response_date');
            }

            if (!Schema::hasColumn('poll_responses', 'answered')) {
                $table->json('answered')->nullable()->after('purchase_date');
            }

            if (!Schema::hasColumn('poll_responses', 'score')) {
                $table->decimal('score', 3, 1)->nullable()->after('answered')->comment('Average score of all answers');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('poll_responses', function (Blueprint $table) {
            // Drop the added columns
            $table->dropForeign(['company_id']);
            $table->dropColumn([
                'company_id',
                'user_phone',
                'response_date',
                'purchase_date',
                'answered',
                'score'
            ]);

            // Rename responsed_by back to user_id if needed
            if (Schema::hasColumn('poll_responses', 'responsed_by') && !Schema::hasColumn('poll_responses', 'user_id')) {
                $table->renameColumn('responsed_by', 'user_id');
            }
        });
    }
};
