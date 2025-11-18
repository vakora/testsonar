<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pages', function (Blueprint $table) {

            if (!Schema::hasColumn('pages', 'slug')) {
                $table->string('slug')->unique()->after('title');
            }
        });
    }

    public function down()
    {
        Schema::table('pages', function (Blueprint $table) {

            if (Schema::hasColumn('pages', 'slug')) {
                $table->dropColumn('slug');
            }
        });
    }
};
