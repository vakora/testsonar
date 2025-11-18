<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('poll_question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poll_question_id')->constrained()->onDelete('cascade');
            $table->text('option_text');
            $table->integer('score')->default(0);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('poll_question_options');
    }
};