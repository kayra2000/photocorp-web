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
        Schema::create('editors', function (Blueprint $table) {
            $table->id();
            $table->string('company_id');
            $table->string('editor_id')->unique();
            $table->string('editor_name');
            $table->string('editor_phone');
            $table->string('editor_email')->unique();
            $table->string('address');
            $table->string('state');
            $table->string('city');
            $table->string('pincode');
            $table->date('dob');
            $table->string('gender');
            $table->string('editor_type');
            $table->string('editor_skills');
            $table->string('editor_password');
            $table->string('emergency_contact_person');
            $table->string('emergency_phone');
            $table->string('aadhar_no');
            $table->text('comments')->nullable();
            $table->string('editor_image')->nullable();
            $table->string('editor_doc')->nullable();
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
        Schema::dropIfExists('editors');
    }
};
