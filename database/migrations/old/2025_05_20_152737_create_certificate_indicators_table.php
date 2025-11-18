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
        Schema::create('certificate_indicators', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->boolean('status')->default(true);
            $table->text('guide')->nullable();
            $table->integer('max_score')->default(100);
            $table->integer('min_score')->default(60);
            $table->timestamps();
        });

        // Create the pivot table with explicit constraint names
        Schema::create('certificate_indicator_product_group', function (Blueprint $table) {
            $table->id();
            $table->foreignId('certificate_indicator_id');
            $table->foreignId('product_group_id');

            // Use shorter constraint names
            $table->foreign('certificate_indicator_id', 'ci_pg_ci_id_foreign')
                ->references('id')
                ->on('certificate_indicators')
                ->onDelete('cascade');

            $table->foreign('product_group_id', 'ci_pg_pg_id_foreign')
                ->references('id')
                ->on('product_groups')
                ->onDelete('cascade');

            $table->unique(['certificate_indicator_id', 'product_group_id'], 'ci_pg_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificate_indicator_product_group');
        Schema::dropIfExists('certificate_indicators');
    }
};
