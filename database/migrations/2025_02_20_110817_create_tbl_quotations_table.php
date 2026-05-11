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
        Schema::create('tbl_quotations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->integer('q_id');
            $table->integer('enquiry_id')->nullable();
            $table->integer('customer_id');
            $table->string('customer_name', 50);
            $table->string('customer_phone', 20);
            $table->string('customer_email', 100);
            $table->string('quotation_type', 50);
            $table->string('event_name', 50);
            $table->decimal('charges', 10, 2);
            $table->string('ceremony_name', 130)->nullable();
            $table->string('package_name', 130)->nullable();
            $table->string('services', 100)->nullable();
            $table->decimal('qty' , 10, 2);
            $table->decimal('price', 10, 2);
            $table->decimal('grand_total', 10, 2);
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
        Schema::dropIfExists('tbl_quotations');
    }
};
