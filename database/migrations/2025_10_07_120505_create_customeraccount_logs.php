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
        Schema::create('customeraccount_logs', function (Blueprint $table) {
            $table->id();

            $table->string('tbl_customerAccountId')->unique();
            $table->unsignedBigInteger('company_id');      
            $table->unsignedBigInteger('event_id');    
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('type')->nullable();
            $table->string('ceremony_name')->nullable();
            $table->decimal('amount', 10, 2);
            $table->decimal('balance', 10, 2)->nullable();
            $table->string('payment_type')->nullable();   
            $table->date('payment_date')->nullable();
            $table->text('remarks')->nullable(); 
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
        Schema::dropIfExists('customeraccount_logs');
    }
};
