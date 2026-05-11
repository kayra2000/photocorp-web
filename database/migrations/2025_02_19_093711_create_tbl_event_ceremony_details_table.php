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
        Schema::create('tbl_event_ceremony_details', function (Blueprint $table) {
            $table->id('ceremony_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('event_id');
            $table->string('ceremony_no', 20);
            $table->string('ceremony_name', 100);
            $table->date('ceremony_start_date');
            $table->date('ceremony_end_date')->nullable();
            $table->time('ceremony_start_time')->nullable();
            $table->time('ceremony_end_time')->nullable();
            $table->string('ceremony_location')->nullable();
            $table->string('service_booking_for', 100)->nullable();
            $table->text('ceremony_venue');
            $table->text('ceremony_remark')->nullable();
            // Services
            $table->integer('Videographer');
            $table->integer('Photographer');
            $table->integer('Lightman');
            $table->integer('Candid_Photographer');
            $table->integer('Cinematographer');
            $table->integer('Drone_Pilot');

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
        Schema::dropIfExists('tbl_event_ceremony_details');
    }
};
