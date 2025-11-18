<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('poll_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poll_response_id')->constrained()->onDelete('cascade');
            $table->foreignId('poll_question_id')->constrained()->onDelete('cascade');
            //$table->foreignId('poll_question_option_id')->nullable()->constrained()->onDelete('cascade');
            $table->text('custom_answer')->nullable();
            $table->integer('score')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('poll_answers');
    }
};
