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
        Schema::create('customer_logs', function (Blueprint $table) {
            $table->id();
            $table->string('tbl_customerId');
            $table->string('company_id');
            $table->string('customer_id')->unique();
             $table->string('customer_type', 50); 
            $table->string('customer_name');
            $table->string('customer_email')->unique();
            $table->string('contact_person')->nullable();
            $table->string('mobile_no')->nullable();
            $table->string('alternate_mobile_no');
            $table->string('address');
            $table->string('state');
            $table->string('city');
            $table->string('pincode');
            $table->string('gst_no')->nullable();
            $table->date('anniversary_date')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('facebook_id')->nullable();
            $table->string('instagram')->nullable();
            $table->text('comments')->nullable();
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
        Schema::dropIfExists('customer_logs');
    }
};
