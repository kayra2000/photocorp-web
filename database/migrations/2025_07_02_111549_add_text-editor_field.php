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
            $table->string('title', 100);
            $table->text('header_text')->nullable();
            $table->text('footer_text')->nullable();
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
