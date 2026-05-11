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
        Schema::create('tbl_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('quotation_id');
            $table->unsignedBigInteger('enquiry_id');
            $table->string('customer_name', 100)->nullable();
            $table->string('customer_phone', 15)->nullable();
            $table->string('event_name', 100);
            $table->decimal('bill_amount', 10, 2)->nullable();
            $table->decimal('advanced_taken', 10, 2)->nullable();
            $table->decimal('discount', 10, 2)->nullable();
            $table->decimal('balance_amount', 10, 2)->nullable();
            $table->string('event_for', 100)->nullable();
            $table->string('event_status', 50);
            $table->text('remark')->nullable();

            // Post Production Preferences
            $table->string('album_type', 50)->nullable();
            $table->integer('no_of_sheets')->nullable();
            $table->integer('photo_print_no')->nullable();
            $table->string('media_print', 50);
            $table->integer('no_of_photos')->nullable();
            $table->text('post_prodction_remarks')->nullable();
            $table->string('cover_type', 50)->nullable();
            $table->string('photo_print_size', 20)->nullable();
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
        Schema::dropIfExists('tbl_events');
    }
};
