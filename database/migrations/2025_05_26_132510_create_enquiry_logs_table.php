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
        Schema::create('enquiry_logs', function (Blueprint $table) {
            $table->id();
            $table->string('enqId');
            $table->string('company_id');
            $table->string('enquiry_id');
            $table->string('enquiry_type', 50);
            $table->string('event_id', 150);
            $table->string('ceremony_ids');
            $table->date('event_tentative_date')->nullable();
            $table->string('lead_for', 150);
            $table->date('enquiry_date');
            $table->enum('lead_type', ['newCustomer', 'existingCustomer']);
            $table->string('lead_id')->nullable();
            $table->string('customer_id')->nullable();
            $table->enum('source_of_enquiry', ['Facebook', 'Instagram', 'Linkedin', 'Website'])->nullable();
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
        Schema::dropIfExists('enquiry_logs');
    }
};
