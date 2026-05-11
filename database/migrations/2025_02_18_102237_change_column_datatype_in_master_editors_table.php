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
        Schema::table('master_editors', function (Blueprint $table) {
            $table->string('company_id', 20)->change();
            $table->string('editor_id', 20)->unique()->change();
            $table->string('editor_name',100)->change();
            $table->string('editor_phone', 20)->change();
            $table->string('editor_email', 50)->unique()->change();
            $table->text('address')->change();
            $table->string('state', 50)->change();
            $table->string('city', 50)->change();
            $table->string('pincode', 20)->change();
            $table->string('gender',50)->change();
            $table->string('editor_password',100)->change();
            $table->string('emergency_contact_person',15)->nullable()->change();
            $table->string('emergency_phone', 15)->nullable()->change();
            $table->string('aadhar_no' ,15)->change();
            $table->text('comments')->nullable()->change();
            $table->string('editor_image',100)->change();
            $table->string('editor_doc', 100)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_editors', function (Blueprint $table) {
            $table->string('company_id')->change();
            $table->string('editor_id')->unique()->change();
            $table->string('editor_name')->change();
            $table->string('editor_phone')->change();
            $table->string('editor_email')->unique()->change();
            $table->string('address')->change();
            $table->string('state')->change();
            $table->string('city')->change();
            $table->string('pincode')->change();
            $table->string('gender')->change();
            $table->string('editor_password')->change();
            $table->string('emergency_contact_person')->change();
            $table->string('emergency_phone')->change();
            $table->string('aadhar_no')->change();
            $table->text('comments')->nullable()->change();
            $table->string('editor_image')->nullable()->change();
            $table->string('editor_doc')->nullable()->change();
        });
    }
};
