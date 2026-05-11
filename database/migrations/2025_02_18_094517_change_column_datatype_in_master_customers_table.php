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
        Schema::table('master_customers', function (Blueprint $table) {
            $table->string('company_id', 20)->unique()->change();
            $table->string('customer_id', 20)->change();
            $table->string('customer_name', 100)->change();
            $table->string('customer_email', 50)->change();
            $table->string('contact_person', 20)->nullable()->change();
            $table->string('mobile_no', 20)->nullable()->change();
            $table->text('address')->change();
            $table->string('state', 50)->change();
            $table->string('city', 50)->change();
            $table->string('pincode', 20)->change();
            $table->string('gst_no', 20)->nullable()->change();
            $table->date('anniversary_date')->nullable()->change();
            $table->date('date_of_birth')->nullable()->change();
            $table->text('facebook_id')->nullable()->change();
            $table->text('instagram')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_customers', function (Blueprint $table) {
            $table->string('company_id')->change();
            $table->string('customer_id')->change();
            $table->string('customer_name')->change();
            $table->string('customer_email')->change();
            $table->string('contact_person')->nullable()->change();
            $table->string('mobile_no')->nullable()->change();
            $table->string('address')->change();
            $table->string('state')->change();
            $table->string('city')->change();
            $table->string('pincode')->change();
            $table->string('gst_no')->nullable()->change();
            $table->date('anniversary_date')->nullable()->change();
            $table->date('date_of_birth')->nullable()->change();
            $table->string('facebook_id')->nullable()->change();
            $table->string('instagram')->nullable()->change();
        });
    }
};
