<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('product_groups', function (Blueprint $table) {
            if (!Schema::hasColumn('product_groups', 'slug')) {
                $table->string('slug')->unique()->after('name');
            }
            if (!Schema::hasColumn('product_groups', 'icon')) {
                $table->string('icon')->nullable()->unique()->after('name');
            }
        });
    }

    public function down()
    {
        Schema::table('product_groups', function (Blueprint $table) {
            if (Schema::hasColumn('product_groups', 'slug')) {
                $table->dropColumn('slug');
            }
            if (Schema::hasColumn('product_groups', 'icon')) {
                $table->dropColumn('icon');
            }
        });
    }
};
