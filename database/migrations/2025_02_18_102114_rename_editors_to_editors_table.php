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
        Schema::table('editors', function (Blueprint $table) {
         Schema::rename('editors', 'master_editors');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('editors', function (Blueprint $table) {
            Schema::rename('master_editors', 'editors');
        });
    }
};
