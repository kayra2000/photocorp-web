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
        Schema::create('tbl_counter_entry_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedInteger('counter_id');
            $table->unsignedInteger('customer_id');
            $table->string('printing_name', 30);
            $table->string('print_size', 50);
            $table->string('print_type', 50);
            $table->decimal('charges', 10,2);
            $table->integer('qty');
            $table->decimal('total_charges', 10,2);
            $table->date('delivered_date');
            $table->string('office_type', 20)->nullable();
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
        Schema::dropIfExists('tbl_counter_entry_details');
    }
};
