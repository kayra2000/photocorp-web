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
        Schema::create('tbl_editing_order_booking_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedInteger('editing_order_id')->nullable();
            $table->unsignedInteger('customer_id')->nullable();
            $table->unsignedInteger('file_no')->nullable();
            $table->string('file_type', 20)->nullable();
            $table->string('file_received_in', 100)->nullable();
            $table->date('file_received_date')->nullable();
            $table->string('file_name', 100)->nullable();
            $table->string('file_location', 500)->nullable();
            $table->string('remarks', 200)->nullable();
            $table->string('service_type', 50)->nullable();
            $table->boolean('status')->default(1);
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
        Schema::dropIfExists('tbl_editing_order_booking_details');
    }
};
