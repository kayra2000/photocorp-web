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
        Schema::table('company_master_logs', function (Blueprint $table) {
            $table->string('website_link', 150)->nullable();
            $table->string('insta_link', 150)->nullable();
            $table->string('youtube_link', 150)->nullable();
            $table->string('facebook_link', 150)->nullable();
            $table->string('linkedin_link', 150)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_master_logs', function (Blueprint $table) {
            //
        });
    }
};
