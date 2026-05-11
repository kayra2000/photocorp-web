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
        Schema::table('company_business_address', function (Blueprint $table) {
            $table->string('bank_name', 50);
            $table->string('account_no', 50);
            $table->string('ifsc_code', 50);
            $table->string('bank_address', 100);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_business_address', function (Blueprint $table) {
            //
        });
    }
};
