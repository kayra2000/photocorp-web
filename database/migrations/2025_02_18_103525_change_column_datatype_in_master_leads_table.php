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
        Schema::table('master_leads', function (Blueprint $table) {
            $table->string('company_id', 20)->unique()->change();
            $table->string('name', 100)->change();
            $table->string('email_id', 50)->change();
            $table->string('mobile_no', 15)->change();
            $table->string('contact_person', 15)->nullable()->change();
            $table->string('alternate_contact_no', 15)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_leads', function (Blueprint $table) {
            $table->string('company_id')->change();
            $table->string('name')->change();
            $table->string('email_id')->change();
            $table->string('mobile_no')->change();
            $table->string('contact_person')->change();
            $table->string('alternate_contact_no')->change();
        });
    }
};
