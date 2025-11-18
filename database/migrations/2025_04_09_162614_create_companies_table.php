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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('ceo_name')->nullable();
            $table->string('national_code')->nullable();
            $table->string('ceo_tel', 20)->nullable();
            $table->string('ceo_fax', 20)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('goods_name')->nullable();
            $table->string('brand_name')->nullable();
            $table->foreignId('product_group_id')->constrained()->onDelete('cascade');
            $table->foreignId('state_id')->constrained()->onDelete('cascade');
            $table->text('address_factory')->nullable();
            $table->text('address_office')->nullable();
            $table->string('tel_factory', 20)->nullable();
            $table->string('tel_office', 20)->nullable();
            $table->string('fax', 20)->nullable();
            $table->string('website')->nullable();
            $table->string('logo')->nullable();
            $table->integer('rank')->nullable();
            $table->integer('rank_group')->nullable();
            $table->text('ads')->nullable();
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('status')->default('pending');
            $table->string('licensing_authority')->nullable();
            $table->string('operating_license_number')->nullable();
            $table->string('hygiene_license_number')->nullable();
            $table->string('registration_location')->nullable();
            $table->date('registration_date')->nullable();
            $table->bigInteger('staff_member')->nullable();
            $table->integer('stock_private')->nullable();
            $table->integer('stock_cooperative')->nullable();
            $table->integer('stock_gov')->nullable();
            $table->integer('stock_other')->nullable();
            $table->string('join_ngo')->nullable();
            $table->string('join_ngo_name')->nullable();
            $table->string('stock_exchange')->nullable();
            $table->bigInteger('production_1402_rate')->nullable();
            $table->bigInteger('nominal_production_capacity')->nullable();
            $table->bigInteger('export_volume')->nullable();
            $table->bigInteger('export_value')->nullable();
            $table->bigInteger('income_forecast_year')->nullable();
            $table->bigInteger('income_realization_rate')->nullable();
            $table->bigInteger('financial_loss')->nullable();
            $table->string('distribution_type')->nullable();
            $table->text('distribution_type_others_names')->nullable();
            $table->string('distribution_area')->nullable();
            $table->string('distribution_area_name')->nullable();
            $table->string('after_sales')->nullable();
            $table->integer('after_sales_units')->nullable();
            $table->text('after_sales_units_names')->nullable();
            $table->string('warranty_own')->nullable();
            $table->string('warranty_type_other')->nullable();
            $table->string('customer_feedback_type')->nullable();
            $table->text('customer_feedback_validator')->nullable();
            $table->string('price_changes')->nullable();
            $table->string('feedback_other_name')->nullable();
            $table->integer('price_changes_1402_rate')->nullable();
            $table->integer('price_changes_1403_rate')->nullable();
            $table->string('standard_certificate_number')->nullable();
            $table->date('standard_certificate_date')->nullable();
            $table->string('is_own_iso')->nullable();
            $table->string('required_license')->nullable();
            $table->string('quality_certificate')->nullable();
            $table->string('environmental_certificate')->nullable();
            $table->text('others_certificate')->nullable();
            $table->string('invoice_sales_type')->nullable();
            $table->string('interaction_customers_type')->nullable();
            $table->string('interaction_customers_year')->nullable();
            $table->string('refer_type')->nullable();
            $table->string('refer_type_other')->nullable();
            $table->text('interaction_customers_info')->nullable();
            $table->string('customer_complaints')->nullable();
            $table->text('customer_complaints_other')->nullable();
            $table->integer('poll_score')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamp('approved_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
