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
        Schema::create('other_income_expense_account_logs', function (Blueprint $table) {
            $table->id();
            $table->string('tbl_expenseId');
            $table->unsignedBigInteger('company_id'); 
            $table->enum('type', ['Income', 'Expense']); 
            $table->decimal('amount', 10, 2);
            $table->date('payment_date');
            $table->unsignedBigInteger('event_id');
            $table->boolean('status')->default(1);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('other_income_expense_account_logs');
    }
};
