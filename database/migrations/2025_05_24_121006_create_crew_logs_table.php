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
        Schema::create('crew_logs', function (Blueprint $table) {
            $table->id();
            $table->string('tbl_crewId');
            $table->string('company_id');
            $table->string('crew_id')->unique();
            $table->string('crew_name');
            $table->string('crew_phone');
            $table->string('crew_email')->unique();
            $table->string('address');
            $table->string('state');
            $table->string('city');
            $table->string('pincode');
            $table->date('dob');
            $table->string('gender');
            $table->string('crew_skills')->nullable();
            $table->string('crew_type')->nullable();
            $table->decimal('salary')->nullable();
            $table->string('crew_password');
            $table->string('emergency_contact_person');
            $table->string('emergency_phone');
            $table->string('aadhar_no');
            $table->string('creweditor_type', 20);
            $table->text('comments')->nullable();
            $table->string('crew_image')->nullable();
            $table->string('crew_doc')->nullable();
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
        Schema::dropIfExists('crew_logs');
    }
};
