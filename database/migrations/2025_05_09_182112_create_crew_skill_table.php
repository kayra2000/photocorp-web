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
        Schema::create('crew_skill', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedBigInteger('crew_type'); // Foreign key for crew_id
            $table->string('skill_name'); // Skill name field
            $table->tinyInteger('status')->default(1)->comment('0=Inactive, 1=Active, 2=Deleted, 3=All Selected'); // Status column
            $table->unsignedBigInteger('created_by')->nullable(); // Created by user (nullable)
            $table->unsignedBigInteger('updated_by')->nullable(); // Updated by user (nullable)
            $table->unsignedBigInteger('deleted_by')->nullable(); // Deleted by user (nullable)
            
            // Timestamps columns for created_at and updated_at
            $table->timestamps(); 

            // SoftDeletes column for deleted_at
            $table->softDeletes(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crew_skill');
    }
};
