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
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('company_id');
            $table->date('enquiry_date');
            $table->enum('lead_type', ['newCustomer', 'existingCustomer']);
            $table->string('lead_id')->nullable();
            $table->string('customer_id')->nullable();
            $table->string('source_of_enquiry')->nullable();
            $table->string('remark_of_source')->nullable();
            $table->enum('is_lead_interested', ['Yes', 'No', 'Call Again'])->nullable();
            $table->date('followup_date')->nullable();
            $table->string('ivr_no')->nullable();
            $table->enum('move_to_opportunity', ['Yes', 'No'])->nullable();
            $table->text('remarks')->nullable();
            $table->boolean('status')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
