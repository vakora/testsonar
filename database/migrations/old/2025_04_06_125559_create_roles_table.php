<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insert default roles
        DB::table('roles')->insert([
            ['name' => 'مدیر کل', 'slug' => 'superadmin', 'description' => 'کاربران ارشد سیستم'],
            ['name' => 'مدیر ', 'slug' => 'admin', 'description' => 'مدیران استانی'],
            ['name' => 'ارزیاب ', 'slug' => 'review', 'description' => 'کاربران ارزیاب'],
            ['name' => 'کاربر عادی', 'slug' => 'user', 'description' => 'کاربران عادی سامانه'],
            ['name' => 'کارگزار', 'slug' => 'broker', 'description' => 'کاربران شرکتهای افکار سنجی'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
