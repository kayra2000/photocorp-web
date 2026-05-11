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
        Schema::table('tbl_quotations', function (Blueprint $table) {
            $table->string('album_type', 150); 
            $table->string('no_of_sheets', 150); 
            $table->string('photo_print_no', 150); 
            $table->string('media_print', 150); 
            $table->string('no_of_photos', 150); 
            $table->string('post_production_remarks', 150); 
            $table->string('cover_type', 150); 
            $table->string('photo_print_size', 150); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_quotations', function (Blueprint $table) {
            //
        });
    }
};
