<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('award_indicator_product_group')) {
            Schema::create('award_indicator_product_group', function (Blueprint $table) {
                $table->id();
                $table->foreignId('award_indicator_id')->constrained()->onDelete('cascade');
                $table->foreignId('product_group_id')->constrained()->onDelete('cascade');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('award_indicator_product_group');
    }
};
