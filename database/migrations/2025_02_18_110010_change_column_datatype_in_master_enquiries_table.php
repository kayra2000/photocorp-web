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
        Schema::table('master_enquiries', function (Blueprint $table) {
            $table->string('lead_type', 20)->change();
            $table->unsignedBigInteger('lead_id')->nullable()->change();
            $table->unsignedBigInteger('customer_id')->nullable()->change();
            $table->string('source_of_enquiry', 50)->nullable()->change();
            $table->string('remark_of_source', 150)->change();
            $table->string('is_lead_interested', 20)->nullable()->change();
            $table->string('ivr_no', 20)->nullable()->change();
            $table->string('move_to_opportunity', 10)->nullable()->change();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_enquiries', function (Blueprint $table) {
            $table->enum('lead_type', ['newCustomer', 'existingCustomer'])->change();
            $table->string('lead_id')->nullable()->change();
            $table->string('customer_id')->nullable()->change();
            $table->enum('source_of_enquiry', ['Facebook', 'Instagram', 'Linkedin', 'Website'])->nullable()->change();
            $table->string('remark_of_source')->nullable()->change();
            $table->enum('is_lead_interested', ['Yes', 'No', 'Call Again'])->nullable()->change();
            $table->string('ivr_no')->nullable()->change();
            $table->enum('move_to_opportunity', ['Yes', 'No'])->nullable()->change();
        });
    }
};
