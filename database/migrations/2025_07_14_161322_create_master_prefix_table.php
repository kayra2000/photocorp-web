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
        Schema::create('master_prefix', function (Blueprint $table) {
            $table->id();
            $table->string('companyId');
            $table->string('crew_prefix', 100)->nullable();
            $table->string('crew_start_value', 100)->nullable();
            $table->string('customer_prefix', 100)->nullable();
            $table->string('customer_start_value', 100)->nullable();
            $table->string('enquiry_prefix', 100)->nullable();
            $table->string('enquiry_start_value', 100)->nullable();
            $table->string('quotation_prefix', 100)->nullable();
            $table->string('quotation_start_value', 100)->nullable();
            $table->string('invgst_prefix', 100)->nullable();
            $table->string('invgst_start_value', 100)->nullable();
            $table->string('invwithoutgst_prefix', 100)->nullable();
            $table->string('invwithoutgst_start_value', 100)->nullable();
            $table->string('tbl_event_prefix', 100)->nullable();
            $table->string('tbl_event_start_value', 100)->nullable();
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
        Schema::dropIfExists('master_prefix');
    }
};
